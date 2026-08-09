<?php
//
class form_io_caja_mob_apl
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
                                'navPage'           => array(),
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
   var $id_caja;
   var $fecha;
   var $fecha_hora;
   var $centro_costo;
   var $tercero;
   var $valor;
   var $mov_inventario;
   var $prefijo;
   var $documento;
   var $movimiento;
   var $estado;
   var $tipo_tercero;
   var $tipo_tercero_1;
   var $serial;
   var $usuario;
   var $observacion;
   var $tot_retefuente;
   var $tot_reteiva;
   var $tot_reteica;
   var $tot_desc;
   var $tot_abono;
   var $total;
   var $tot_saldo;
   var $tipo_cuenta;
   var $tipo_cuenta_1;
   var $tot_gmf;
   var $caja_detalle;
   var $caja_pagos;
   var $pagar;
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
          if (isset($this->NM_ajax_info['param']['caja_detalle']))
          {
              $this->caja_detalle = $this->NM_ajax_info['param']['caja_detalle'];
          }
          if (isset($this->NM_ajax_info['param']['caja_pagos']))
          {
              $this->caja_pagos = $this->NM_ajax_info['param']['caja_pagos'];
          }
          if (isset($this->NM_ajax_info['param']['centro_costo']))
          {
              $this->centro_costo = $this->NM_ajax_info['param']['centro_costo'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['fecha']))
          {
              $this->fecha = $this->NM_ajax_info['param']['fecha'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_hora']))
          {
              $this->fecha_hora = $this->NM_ajax_info['param']['fecha_hora'];
          }
          if (isset($this->NM_ajax_info['param']['id_caja']))
          {
              $this->id_caja = $this->NM_ajax_info['param']['id_caja'];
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
          if (isset($this->NM_ajax_info['param']['observacion']))
          {
              $this->observacion = $this->NM_ajax_info['param']['observacion'];
          }
          if (isset($this->NM_ajax_info['param']['pagar']))
          {
              $this->pagar = $this->NM_ajax_info['param']['pagar'];
          }
          if (isset($this->NM_ajax_info['param']['prefijo']))
          {
              $this->prefijo = $this->NM_ajax_info['param']['prefijo'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['serial']))
          {
              $this->serial = $this->NM_ajax_info['param']['serial'];
          }
          if (isset($this->NM_ajax_info['param']['tercero']))
          {
              $this->tercero = $this->NM_ajax_info['param']['tercero'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_cuenta']))
          {
              $this->tipo_cuenta = $this->NM_ajax_info['param']['tipo_cuenta'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_tercero']))
          {
              $this->tipo_tercero = $this->NM_ajax_info['param']['tipo_tercero'];
          }
          if (isset($this->NM_ajax_info['param']['tot_abono']))
          {
              $this->tot_abono = $this->NM_ajax_info['param']['tot_abono'];
          }
          if (isset($this->NM_ajax_info['param']['tot_desc']))
          {
              $this->tot_desc = $this->NM_ajax_info['param']['tot_desc'];
          }
          if (isset($this->NM_ajax_info['param']['tot_retefuente']))
          {
              $this->tot_retefuente = $this->NM_ajax_info['param']['tot_retefuente'];
          }
          if (isset($this->NM_ajax_info['param']['tot_reteica']))
          {
              $this->tot_reteica = $this->NM_ajax_info['param']['tot_reteica'];
          }
          if (isset($this->NM_ajax_info['param']['tot_reteiva']))
          {
              $this->tot_reteiva = $this->NM_ajax_info['param']['tot_reteiva'];
          }
          if (isset($this->NM_ajax_info['param']['tot_saldo']))
          {
              $this->tot_saldo = $this->NM_ajax_info['param']['tot_saldo'];
          }
          if (isset($this->NM_ajax_info['param']['total']))
          {
              $this->total = $this->NM_ajax_info['param']['total'];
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
      if (isset($this->id_caja) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['id_caja'] = $this->id_caja;
      }
      if (isset($this->sqlcc) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['sqlcc'] = $this->sqlcc;
      }
      if (isset($this->sqlpref) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['sqlpref'] = $this->sqlpref;
      }
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->datos) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['datos'] = $this->datos;
      }
      if (isset($this->concepto) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['concepto'] = $this->concepto;
      }
      if (isset($this->usr_centrocostos) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($this->sql_tercero) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['sql_tercero'] = $this->sql_tercero;
      }
      if (isset($_POST["id_caja"]) && isset($this->id_caja)) 
      {
          $_SESSION['id_caja'] = $this->id_caja;
      }
      if (isset($_POST["sqlcc"]) && isset($this->sqlcc)) 
      {
          $_SESSION['sqlcc'] = $this->sqlcc;
      }
      if (isset($_POST["sqlpref"]) && isset($this->sqlpref)) 
      {
          $_SESSION['sqlpref'] = $this->sqlpref;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["datos"]) && isset($this->datos)) 
      {
          $_SESSION['datos'] = $this->datos;
      }
      if (isset($_POST["concepto"]) && isset($this->concepto)) 
      {
          $_SESSION['concepto'] = $this->concepto;
      }
      if (isset($_POST["usr_centrocostos"]) && isset($this->usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["sql_tercero"]) && isset($this->sql_tercero)) 
      {
          $_SESSION['sql_tercero'] = $this->sql_tercero;
      }
      if (isset($_GET["id_caja"]) && isset($this->id_caja)) 
      {
          $_SESSION['id_caja'] = $this->id_caja;
      }
      if (isset($_GET["sqlcc"]) && isset($this->sqlcc)) 
      {
          $_SESSION['sqlcc'] = $this->sqlcc;
      }
      if (isset($_GET["sqlpref"]) && isset($this->sqlpref)) 
      {
          $_SESSION['sqlpref'] = $this->sqlpref;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["datos"]) && isset($this->datos)) 
      {
          $_SESSION['datos'] = $this->datos;
      }
      if (isset($_GET["concepto"]) && isset($this->concepto)) 
      {
          $_SESSION['concepto'] = $this->concepto;
      }
      if (isset($_GET["usr_centrocostos"]) && isset($this->usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["sql_tercero"]) && isset($this->sql_tercero)) 
      {
          $_SESSION['sql_tercero'] = $this->sql_tercero;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['embutida_parms']);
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
                 nm_limpa_str_form_io_caja_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->id_caja)) 
          {
              $_SESSION['id_caja'] = $this->id_caja;
          }
          if (isset($this->sqlcc)) 
          {
              $_SESSION['sqlcc'] = $this->sqlcc;
          }
          if (isset($this->sqlpref)) 
          {
              $_SESSION['sqlpref'] = $this->sqlpref;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->datos)) 
          {
              $_SESSION['datos'] = $this->datos;
          }
          if (isset($this->concepto)) 
          {
              $_SESSION['concepto'] = $this->concepto;
          }
          if (isset($this->usr_centrocostos)) 
          {
              $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->sql_tercero)) 
          {
              $_SESSION['sql_tercero'] = $this->sql_tercero;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->id_caja)) 
          {
              $_SESSION['id_caja'] = $this->id_caja;
          }
          if (isset($this->sqlcc)) 
          {
              $_SESSION['sqlcc'] = $this->sqlcc;
          }
          if (isset($this->sqlpref)) 
          {
              $_SESSION['sqlpref'] = $this->sqlpref;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->datos)) 
          {
              $_SESSION['datos'] = $this->datos;
          }
          if (isset($this->concepto)) 
          {
              $_SESSION['concepto'] = $this->concepto;
          }
          if (isset($this->usr_centrocostos)) 
          {
              $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->sql_tercero)) 
          {
              $_SESSION['sql_tercero'] = $this->sql_tercero;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_io_caja_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_io_caja_mob']['upload_field_info'] = array();

      $this->Ini->Init_apl_lig = array();
      $this->List_apl_lig = array('io_caja_documento'=>array('type'=>'blank', 'lab'=>'Recibo ingreso de caja', 'hint'=>'', 'img_on'=>'', 'img_off'=>''));
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_outra_jan'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_modal']))
      {
          foreach ($this->List_apl_lig as $apl_name => $Lig_parms)
          {
              if (!isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name]))
              {
                  $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name] = rand(2, 10000);
              }
              $this->Ini->Init_apl_lig[$apl_name]['ini']     = "&script_case_init=" . $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name];
              $this->Ini->Init_apl_lig[$apl_name]['type']    = $Lig_parms['type'];
              $this->Ini->Init_apl_lig[$apl_name]['lab']     = $Lig_parms['lab'];
              $this->Ini->Init_apl_lig[$apl_name]['hint']    = $Lig_parms['hint'];
              $this->Ini->Init_apl_lig[$apl_name]['img_on']  = $Lig_parms['img_on'];
              $this->Ini->Init_apl_lig[$apl_name]['img_off'] = $Lig_parms['img_off'];
          }
      }
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_io_caja_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_io_caja_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_io_caja_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_io_caja_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_io_caja_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_io_caja_mob']['label'] = "Nuevo Ingreso de caja";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_io_caja_mob")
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


      $this->arr_buttons['btn_finalizar']['hint']             = "";
      $this->arr_buttons['btn_finalizar']['type']             = "button";
      $this->arr_buttons['btn_finalizar']['value']            = "REGISTRAR INGRESO +";
      $this->arr_buttons['btn_finalizar']['display']          = "only_text";
      $this->arr_buttons['btn_finalizar']['display_position'] = "text_right";
      $this->arr_buttons['btn_finalizar']['style']            = "default";
      $this->arr_buttons['btn_finalizar']['image']            = "";

      $this->arr_buttons['btn_imprimir']['hint']             = "";
      $this->arr_buttons['btn_imprimir']['type']             = "button";
      $this->arr_buttons['btn_imprimir']['value']            = "Imprimir recibo";
      $this->arr_buttons['btn_imprimir']['display']          = "only_text";
      $this->arr_buttons['btn_imprimir']['display_position'] = "text_right";
      $this->arr_buttons['btn_imprimir']['style']            = "default";
      $this->arr_buttons['btn_imprimir']['image']            = "";


      $_SESSION['scriptcase']['error_icon']['form_io_caja_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_io_caja_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['qsearch'] = "on";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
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
      $this->nmgp_botoes['btn_finalizar'] = "on";
      $this->nmgp_botoes['btn_imprimir'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_orig'] = " where id_caja = " . $_SESSION['id_caja'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_pesq'] = " where id_caja = " . $_SESSION['id_caja'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_io_caja_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_io_caja_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_io_caja_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_form'];
          if (!isset($this->id_caja)){$this->id_caja = $this->nmgp_dados_form['id_caja'];} 
          if (!isset($this->valor)){$this->valor = $this->nmgp_dados_form['valor'];} 
          if (!isset($this->mov_inventario)){$this->mov_inventario = $this->nmgp_dados_form['mov_inventario'];} 
          if (!isset($this->documento)){$this->documento = $this->nmgp_dados_form['documento'];} 
          if (!isset($this->movimiento)){$this->movimiento = $this->nmgp_dados_form['movimiento'];} 
          if (!isset($this->estado)){$this->estado = $this->nmgp_dados_form['estado'];} 
          if (!isset($this->usuario)){$this->usuario = $this->nmgp_dados_form['usuario'];} 
          if (!isset($this->tot_gmf)){$this->tot_gmf = $this->nmgp_dados_form['tot_gmf'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_io_caja_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_io_caja/form_io_caja_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_io_caja_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_io_caja_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_io_caja_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_io_caja/form_io_caja_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_io_caja_mob_erro.class.php"); 
      }
      $this->Erro      = new form_io_caja_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao']))
         { 
             if ($this->id_caja != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_io_caja_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['btn_finalizar'] = "off";
          $this->nmgp_botoes['btn_imprimir'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['btn_finalizar'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['botoes']['btn_finalizar'];
          $this->nmgp_botoes['btn_imprimir'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['botoes']['btn_imprimir'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_io_caja_detalle_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_io_caja_detalle_mob') . "/form_io_caja_detalle_mob_apl.php");
          $this->form_io_caja_detalle_mob = new form_io_caja_detalle_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_io_caja_pagos_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_io_caja_pagos_mob') . "/form_io_caja_pagos_mob_apl.php");
          $this->form_io_caja_pagos_mob = new form_io_caja_pagos_mob_apl;
      }
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->centro_costo)) { $this->nm_limpa_alfa($this->centro_costo); }
      if (isset($this->tercero)) { $this->nm_limpa_alfa($this->tercero); }
      if (isset($this->prefijo)) { $this->nm_limpa_alfa($this->prefijo); }
      if (isset($this->tipo_tercero)) { $this->nm_limpa_alfa($this->tipo_tercero); }
      if (isset($this->serial)) { $this->nm_limpa_alfa($this->serial); }
      if (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
      if (isset($this->tot_retefuente)) { $this->nm_limpa_alfa($this->tot_retefuente); }
      if (isset($this->tot_reteiva)) { $this->nm_limpa_alfa($this->tot_reteiva); }
      if (isset($this->tot_reteica)) { $this->nm_limpa_alfa($this->tot_reteica); }
      if (isset($this->tot_desc)) { $this->nm_limpa_alfa($this->tot_desc); }
      if (isset($this->tot_abono)) { $this->nm_limpa_alfa($this->tot_abono); }
      if (isset($this->total)) { $this->nm_limpa_alfa($this->total); }
      if (isset($this->tot_saldo)) { $this->nm_limpa_alfa($this->tot_saldo); }
      if (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
      if (isset($this->caja_detalle)) { $this->nm_limpa_alfa($this->caja_detalle); }
      if (isset($this->caja_pagos)) { $this->nm_limpa_alfa($this->caja_pagos); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "btn_finalizar")
          { 
              $this->sc_btn_btn_finalizar();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_select'];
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
      $this->field_config['fecha']['date_display'] = "ddmmaaaa;hhii";
      $this->new_date_format('DH', 'fecha');
      //-- centro_costo
      $this->field_config['centro_costo']               = array();
      $this->field_config['centro_costo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['centro_costo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['centro_costo']['symbol_dec'] = '';
      $this->field_config['centro_costo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['centro_costo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tercero
      $this->field_config['tercero']               = array();
      $this->field_config['tercero']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tercero']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tercero']['symbol_dec'] = '';
      $this->field_config['tercero']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tercero']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tot_retefuente
      $this->field_config['tot_retefuente']               = array();
      $this->field_config['tot_retefuente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot_retefuente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot_retefuente']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot_retefuente']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot_retefuente']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot_retefuente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tot_reteiva
      $this->field_config['tot_reteiva']               = array();
      $this->field_config['tot_reteiva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot_reteiva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot_reteiva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot_reteiva']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot_reteiva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot_reteiva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tot_reteica
      $this->field_config['tot_reteica']               = array();
      $this->field_config['tot_reteica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot_reteica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot_reteica']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot_reteica']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot_reteica']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot_reteica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tot_desc
      $this->field_config['tot_desc']               = array();
      $this->field_config['tot_desc']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot_desc']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot_desc']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot_desc']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot_desc']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot_desc']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tot_abono
      $this->field_config['tot_abono']               = array();
      $this->field_config['tot_abono']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot_abono']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot_abono']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot_abono']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot_abono']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot_abono']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total
      $this->field_config['total']               = array();
      $this->field_config['total']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['total']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tot_saldo
      $this->field_config['tot_saldo']               = array();
      $this->field_config['tot_saldo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot_saldo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot_saldo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot_saldo']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot_saldo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot_saldo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- id_caja
      $this->field_config['id_caja']               = array();
      $this->field_config['id_caja']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_caja']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_caja']['symbol_dec'] = '';
      $this->field_config['id_caja']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_caja']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor
      $this->field_config['valor']               = array();
      $this->field_config['valor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['valor']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- mov_inventario
      $this->field_config['mov_inventario']               = array();
      $this->field_config['mov_inventario']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['mov_inventario']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['mov_inventario']['symbol_dec'] = '';
      $this->field_config['mov_inventario']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['mov_inventario']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- documento
      $this->field_config['documento']               = array();
      $this->field_config['documento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['documento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['documento']['symbol_dec'] = '';
      $this->field_config['documento']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['documento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- movimiento
      $this->field_config['movimiento']               = array();
      $this->field_config['movimiento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['movimiento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['movimiento']['symbol_dec'] = '';
      $this->field_config['movimiento']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['movimiento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tot_gmf
      $this->field_config['tot_gmf']               = array();
      $this->field_config['tot_gmf']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['tot_gmf']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['tot_gmf']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['tot_gmf']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['tot_gmf']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['tot_gmf']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Gera_log_access'] = false;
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
          if ('validate_fecha' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha');
          }
          if ('validate_centro_costo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'centro_costo');
          }
          if ('validate_prefijo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'prefijo');
          }
          if ('validate_serial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'serial');
          }
          if ('validate_tipo_tercero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_tercero');
          }
          if ('validate_tercero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tercero');
          }
          if ('validate_tipo_cuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_cuenta');
          }
          if ('validate_observacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observacion');
          }
          if ('validate_pagar' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pagar');
          }
          if ('validate_caja_detalle' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'caja_detalle');
          }
          if ('validate_tot_retefuente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tot_retefuente');
          }
          if ('validate_tot_reteiva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tot_reteiva');
          }
          if ('validate_tot_reteica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tot_reteica');
          }
          if ('validate_tot_desc' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tot_desc');
          }
          if ('validate_tot_abono' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tot_abono');
          }
          if ('validate_total' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'total');
          }
          if ('validate_tot_saldo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tot_saldo');
          }
          if ('validate_caja_pagos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'caja_pagos');
          }
          form_io_caja_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_prefijo_onchange' == $this->NM_ajax_opcao)
          {
              $this->prefijo_onChange();
          }
          if ('event_tercero_onchange' == $this->NM_ajax_opcao)
          {
              $this->tercero_onChange();
          }
          if ('event_tipo_tercero_onchange' == $this->NM_ajax_opcao)
          {
              $this->tipo_tercero_onChange();
          }
          form_io_caja_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_centro_costo' == $this->NM_ajax_opcao)
          {
              $this->centro_costo = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("centro_costo");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE razonsocial LIKE '%" . substr($this->Db->qstr($this->centro_costo), 1, -1) . "%' ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
          if ('autocomp_tercero' == $this->NM_ajax_opcao)
          {
              $this->tercero = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT id, concat(if(tipo=1,'CLIENTE','PROVEEDOR'),' - ',razonsocial) FROM terceros WHERE concat(if(tipo=1,'CLIENTE','PROVEEDOR'),' - ',razonsocial) LIKE '%" . substr($this->Db->qstr($this->tercero), 1, -1) . "%' ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero'][] = $rs->fields[0];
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
          if ('autocomp_prefijo' == $this->NM_ajax_opcao)
          {
              $this->prefijo = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo + ' - ' + descripcion LIKE '%" . substr($this->Db->qstr($this->prefijo), 1, -1) . "%' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND concat(prefijo,' - ',descripcion) LIKE '%" . substr($this->Db->qstr($this->prefijo), 1, -1) . "%' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo&' - '&descripcion LIKE '%" . substr($this->Db->qstr($this->prefijo), 1, -1) . "%' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo||' - '||descripcion LIKE '%" . substr($this->Db->qstr($this->prefijo), 1, -1) . "%' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo + ' - ' + descripcion LIKE '%" . substr($this->Db->qstr($this->prefijo), 1, -1) . "%' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo||' - '||descripcion LIKE '%" . substr($this->Db->qstr($this->prefijo), 1, -1) . "%' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo||' - '||descripcion LIKE '%" . substr($this->Db->qstr($this->prefijo), 1, -1) . "%' ORDER BY prefijo, descripcion";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
          form_io_caja_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              form_io_caja_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_io_caja_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_io_caja_mob_pack_ajax_response();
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
          form_io_caja_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_io_caja_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_io_caja_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_io_caja_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_io_caja_mob_pack_ajax_response();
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
   function sc_btn_btn_finalizar() 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "form_io_caja_mob.php";
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      nm_limpa_hora($this->fecha_hora, $this->field_config['fecha']['time_sep']) ; 
      nm_limpa_numero($this->centro_costo, $this->field_config['centro_costo']['symbol_grp']) ; 
      nm_limpa_numero($this->tercero, $this->field_config['tercero']['symbol_grp']) ; 
      if (!empty($this->field_config['tot_retefuente']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp'], $this->field_config['tot_retefuente']['symbol_mon']); 
          nm_limpa_valor($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot_reteiva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp'], $this->field_config['tot_reteiva']['symbol_mon']); 
          nm_limpa_valor($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot_reteica']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp'], $this->field_config['tot_reteica']['symbol_mon']); 
          nm_limpa_valor($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot_desc']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp'], $this->field_config['tot_desc']['symbol_mon']); 
          nm_limpa_valor($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot_abono']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp'], $this->field_config['tot_abono']['symbol_mon']); 
          nm_limpa_valor($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['total']['symbol_dec']))
      {
          $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']); 
          nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['tot_saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp'], $this->field_config['tot_saldo']['symbol_mon']); 
          nm_limpa_valor($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp']) ; 
      }
      $this->nm_converte_datas();
      $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_id_caja)) {$this->sc_temp_id_caja = (isset($_SESSION['id_caja'])) ? $_SESSION['id_caja'] : "";}
                                                                                                                         $this->mov_inv = 0;
$momento_actual = date("Y-m-d H:i:s");

 
      $nm_select = "SELECT idtipo FROM terceros WHERE id=$this->tercero "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipoter = array();
     if ($this->tercero != "")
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
                      $this->ds_tipoter[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipoter = false;
          $this->ds_tipoter_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty($this->ds_tipoter )){
	$prove = $this->ds_tipoter[0][0];
}else{
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se encontró id del tercero";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se encontró id del tercero";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_btn_finalizar();
    return;
}
}
$tercero_id = $this->tercero ;

 
      $nm_select = "SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo='$this->prefijo' and id_formulario=9"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->mov_inv = array();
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
                      $this->mov_inv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->mov_inv = false;
          $this->mov_inv_erro = $this->Db->ErrorMsg();
      } 
;
$movi = $this->mov_inv[0][0];

if($movi == 19){
	
	$sql = "SELECT sum(vlr_abono), (SELECT sum(monto) FROM io_caja_pagos WHERE id_caja=$this->id_caja ) FROM io_caja_detalle WHERE (id_caja=$this->id_caja ) GROUP BY id_caja";
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->total_ant = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->total_ant[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->total_ant = false;
          $this->total_ant_erro = $this->Db->ErrorMsg();
      } 
;

	$tot_ingreso = $this->total_ant[0][1];
	$tot_abonos = $this->total_ant[0][0];
	
	if((int)$tot_abonos > (int)$tot_ingreso){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Lo sentimos las cantidades de los abonos superan el total a ingresar";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Lo sentimos las cantidades de los abonos superan el total a ingresar";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_btn_finalizar();
    return;
}
}
	elseif((int)$tot_abonos < (int)$tot_ingreso){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "ERROR: Aun falta dinero por asignar a los abonos. CANT RESTANTE: ".abs($tot_ingreso-$tot_abonos);
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "ERROR: Aun falta dinero por asignar a los abonos. CANT RESTANTE: ".abs($tot_ingreso-$tot_abonos);
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_btn_finalizar();
    return;
}
}else{
		
		$puede_pagar = true;
				
		if($puede_pagar == true){
			
			if(empty($this->prefijo )){
				$array_conse =$this->obtener_consecutivo(9);	
				$new_conse = $array_conse["consecutivo"]+1;
				$this->serial = $new_conse;
				$fuente_pref = $array_conse["fuente"];
				$this->mov_inv = 0;
			}else{
				$array_conse =$this->obtener_consecutivo_pref(9,$this->prefijo );
				$new_conse = $array_conse["consecutivo"]+1;
				$this->serial = $array_conse["prefijo"].$new_conse;
				$fuente_pref = $array_conse["prefijo"];
				$this->mov_inv = $array_conse["movimiento"];
			}
			
			if(!empty($this->prefijo )){
				 
      $nm_select = "SELECT descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9 and prefijo='$this->prefijo')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nom_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->nom_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nom_pref = false;
          $this->nom_pref_erro = $this->Db->ErrorMsg();
      } 
;
				if(!empty($this->nom_pref )){
					$mov_desc = $this->nom_pref[0][0];
				}
			}
			
			
     $nm_select ="UPDATE io_caja SET serial='$this->serial' WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

			 
      $nm_select = "SELECT *, (SELECT saldo_credito FROM factura_caja WHERE id_t=documento),(SELECT doc_factura FROM factura_caja WHERE id_t=documento) FROM io_caja_detalle WHERE id_caja = $this->id_caja "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_facturas = array();
     if ($this->id_caja != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_facturas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_facturas = false;
          $this->ds_facturas_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			
			if(!empty($this->ds_facturas )){
				$detalle_facturas = [];
				foreach($this->ds_facturas  as $fact){
					$id_fact = $fact[2];
					$vlr_total = $fact[8];
					$saldo_act = $fact[9];
					$cod_fact = $fact[11];
					array_push($detalle_facturas,$cod_fact);
					$sql_detalle = "";
					if($vlr_total > 0){
						if(($saldo_act - $vlr_total) < 0){
							
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "ADVERTENCIA: La cantidad abonada a la factura $cod_fact sobrepasa el saldo. NO PUEDE QUEDAR SALDO A FAVOR! Saldo actual: $saldo_act / Valor abono: $vlr_total";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "ADVERTENCIA: La cantidad abonada a la factura $cod_fact sobrepasa el saldo. NO PUEDE QUEDAR SALDO A FAVOR! Saldo actual: $saldo_act / Valor abono: $vlr_total";
 }
;
							if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_btn_finalizar();
    return;
}
}else{
							$sql_detalle = "UPDATE factura_caja SET saldo_credito = ".($saldo_act - $vlr_total)." WHERE id_t=$id_fact";
							
     $nm_select = $sql_detalle; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
							$vlr_neg = abs($vlr_total)*-1;
							$sql_mov = "INSERT INTO mov_cliente (fecha,fecha_vence,cliente,tipo,valor,factura,descripcion,id_caja_mov) VALUES('$momento_actual','$momento_actual',$prove,$this->mov_inv,$vlr_neg,$id_fact,'$mov_desc',$this->id_caja )";
							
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
							
						}	
					}else{ 
						$sql_detalle = "DELETE FROM io_caja_detalle WHERE documento=$id_fact";
						
     $nm_select = $sql_detalle; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
					}
				}
				
				$otro_detalle .= ". ".implode(",",$detalle_facturas);
			
				 
      $nm_select = "SELECT * FROM io_caja_pagos WHERE id_caja=$this->id_caja "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->medios2 = array();
     if ($this->id_caja != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->medios2[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->medios2 = false;
          $this->medios2_erro = $this->Db->ErrorMsg();
      } 
     } 
;
				if(!empty($this->medios2 )){
					foreach($this->medios2  as $med2){
						$id_medio2 = $med2[2];
						$monto2 = $med2[3];
						 
      $nm_select = "SELECT tipo_medio FROM medios_pago WHERE id_medio=$id_medio2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo_med = array();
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
                      $this->ds_tipo_med[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo_med = false;
          $this->ds_tipo_med_erro = $this->Db->ErrorMsg();
      } 
;
						$tipo_medio = $this->ds_tipo_med[0][0];
						$operador2 = $med2[4];
						if($monto2 > 0){
							switch($tipo_medio){
								case 2:
							$this->guardar_movimiento_banco($monto2,0,$this->mov_inv,$operador2,$this->serial,0,$prove,$otro_detalle);
							$this->guardar_movimiento_caja(0,$monto2,$id_medio2,$this->mov_inv,$this->serial);
								break;
								case 4:
							$this->guardar_movimiento_banco($monto2,0,$this->mov_inv,$operador2,$this->serial,0,$prove,$otro_detalle);
							$this->guardar_movimiento_caja(0,$monto2,$id_medio2,$this->mov_inv,$this->serial);
								break;
								case 1:
							$this->guardar_movimiento_caja(0,$monto2,$id_medio2,$this->mov_inv,$this->serial);
								break;
							}
						}	
					}
				}else{
				$this->guardar_movimiento_caja($id_fact, $vlr_neg,1,$this->mov_inv,$this->serial);
				}

				
     $nm_select ="UPDATE io_caja SET estado=2 WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				
     $nm_select ="DELETE FROM io_caja_detalle WHERE (id_caja=$this->id_caja  and vlr_abono = 0 and vlr_total=0)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				
     $nm_select ="DELETE FROM io_caja_pagos WHERE (id_caja=$this->id_caja  and monto = 0)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			$this->actualizar_consecutivo(9,$array_conse["tipo"],$new_conse, $fuente_pref);
			}
			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

			 if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('form_io_caja') . "/", $this->nm_location, "id_caja?#?" . NM_encode_input($this->sc_temp_id_caja) . "?@?","_self", '', 440, 630);
 };
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "ocurrió un problema no se pueden hacer los pagos";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "ocurrió un problema no se pueden hacer los pagos";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_btn_finalizar();
    return;
}
if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

			
		}
		
	}
}else{
	
	$sql = "SELECT sum(monto) FROM io_caja_pagos WHERE id_caja=$this->id_caja ";
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->total_ant = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->total_ant[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->total_ant = false;
          $this->total_ant_erro = $this->Db->ErrorMsg();
      } 
;

	$tot_ingreso = $this->total_ant[0][0];
			
	if(empty($this->prefijo )){
		$array_conse =$this->obtener_consecutivo(9);	
		$new_conse = $array_conse["consecutivo"]+1;
		$this->serial = $new_conse;
		$fuente_pref = $array_conse["fuente"];
		$this->mov_inv = 0;
	}else{
		$array_conse =$this->obtener_consecutivo_pref(9,$this->prefijo );
		$new_conse = $array_conse["consecutivo"]+1;
		$this->serial = $array_conse["prefijo"].$new_conse;
		$fuente_pref = $array_conse["prefijo"];
		$this->mov_inv = $array_conse["movimiento"];
	}

	if(!empty($this->prefijo )){
		 
      $nm_select = "SELECT descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9 and prefijo='$this->prefijo')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->nom_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->nom_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->nom_pref = false;
          $this->nom_pref_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->nom_pref )){
			$mov_desc = $this->nom_pref[0][0];
		}
	}

	
     $nm_select ="UPDATE io_caja SET serial='$this->serial' WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	$vlr_neg = abs($tot_ingreso) * -1;
	if($this->tipo_tercero  == 1){
		$sql_mov = "INSERT INTO mov_cliente (fecha,fecha_vence,cliente,tipo,valor,factura,descripcion,id_caja_mov) VALUES('$momento_actual','$momento_actual',$prove,$this->mov_inv,$vlr_neg,0,'$mov_desc',$this->id_caja )";
	}else{
		$sql_mov = "INSERT INTO mov_proveedor (fecha_mov,fecha_documento,fecha_vence,provee,tipo,valor,id_causacion,descripcion,id_caja_mov) VALUES('$momento_actual','$momento_actual','$momento_actual',$prove,$this->mov_inv,$vlr_neg,0,'$mov_desc',$this->id_caja )";
	}
	
	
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;	

	 
      $nm_select = "SELECT * FROM io_caja_pagos WHERE id_caja=$this->id_caja "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->medios = array();
     if ($this->id_caja != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->medios[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->medios = false;
          $this->medios_erro = $this->Db->ErrorMsg();
      } 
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
				$this->guardar_movimiento_banco($monto,0,$this->mov_inv,$operador,$this->serial,0,$prove);
				$this->guardar_movimiento_caja(0,$monto,$id_medio,$this->mov_inv,$this->serial);
					break;
					case 4:
				$this->guardar_movimiento_banco($monto,0,$this->mov_inv,$operador,$this->serial,0,$prove);
				$this->guardar_movimiento_caja(0,$monto,$id_medio,$this->mov_inv,$this->serial);
					break;
					case 1:
				$this->guardar_movimiento_caja(0,$monto,$id_medio,$this->mov_inv,$this->serial);
					break;
				}
			}	
		}
	}else{
	$this->guardar_movimiento_caja(0, $tot_ingreso,1,$this->mov_inv,$this->serial);
	}
		
	

	
     $nm_select ="UPDATE io_caja SET estado=2 WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
     $nm_select ="DELETE FROM io_caja_pagos WHERE (id_caja=$this->id_caja  and monto = 0)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->actualizar_consecutivo(9,$array_conse["tipo"],$new_conse, $fuente_pref);

	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

	 if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('form_io_caja') . "/", $this->nm_location, "id_caja?#?" . NM_encode_input($this->sc_temp_id_caja) . "?@?","_self", '', 440, 630);
 };
	
}
if (isset($this->sc_temp_id_caja)) { $_SESSION['id_caja'] = $this->sc_temp_id_caja;}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off'; 
       $this->SC_exit_btn_finalizar(); 
   }
   function SC_exit_btn_finalizar() 
   {
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>"/>
      <input type=hidden name="id_caja" value="<?php echo $this->form_encode_input($this->id_caja) ?>"/>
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
           case 'fecha':
               return "Fecha";
               break;
           case 'centro_costo':
               return "Centro de costo";
               break;
           case 'prefijo':
               return "Tipo de movimiento";
               break;
           case 'serial':
               return "Serial";
               break;
           case 'tipo_tercero':
               return "Tipo Tercero";
               break;
           case 'tercero':
               return "Tercero";
               break;
           case 'tipo_cuenta':
               return "Tipo cuenta compras";
               break;
           case 'observacion':
               return "Observación:";
               break;
           case 'pagar':
               return "Registrar cant. a pagar";
               break;
           case 'caja_detalle':
               return "";
               break;
           case 'tot_retefuente':
               return "Tot Retefuente:";
               break;
           case 'tot_reteiva':
               return "Tot Reteiva:";
               break;
           case 'tot_reteica':
               return "Tot Reteica:";
               break;
           case 'tot_desc':
               return "Total Descuento:";
               break;
           case 'tot_abono':
               return "Total abonado:";
               break;
           case 'total':
               return "Total transacción:";
               break;
           case 'tot_saldo':
               return "Saldo pendiente estimado";
               break;
           case 'caja_pagos':
               return "";
               break;
           case 'id_caja':
               return "Id Caja";
               break;
           case 'valor':
               return "Valor";
               break;
           case 'mov_inventario':
               return "Mov Inventario";
               break;
           case 'documento':
               return "Documento";
               break;
           case 'movimiento':
               return "Movimiento";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'usuario':
               return "Usuario";
               break;
           case 'tot_gmf':
               return "Total gravamen";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_io_caja_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_io_caja_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_io_caja_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_io_caja_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha' == $filtro)
        $this->ValidateField_fecha($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'centro_costo' == $filtro)
        $this->ValidateField_centro_costo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'prefijo' == $filtro)
        $this->ValidateField_prefijo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'serial' == $filtro)
        $this->ValidateField_serial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_tercero' == $filtro)
        $this->ValidateField_tipo_tercero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tercero' == $filtro)
        $this->ValidateField_tercero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_cuenta' == $filtro)
        $this->ValidateField_tipo_cuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observacion' == $filtro)
        $this->ValidateField_observacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pagar' == $filtro)
        $this->ValidateField_pagar($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'caja_detalle' == $filtro)
        $this->ValidateField_caja_detalle($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tot_retefuente' == $filtro)
        $this->ValidateField_tot_retefuente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tot_reteiva' == $filtro)
        $this->ValidateField_tot_reteiva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tot_reteica' == $filtro)
        $this->ValidateField_tot_reteica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tot_desc' == $filtro)
        $this->ValidateField_tot_desc($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tot_abono' == $filtro)
        $this->ValidateField_tot_abono($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total' == $filtro)
        $this->ValidateField_total($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tot_saldo' == $filtro)
        $this->ValidateField_tot_saldo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'caja_pagos' == $filtro)
        $this->ValidateField_caja_pagos($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_fecha(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['fecha']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['fecha'] == "on") 
           { 
              $Campos_Falta[] = "Fecha" ; 
              if (!isset($Campos_Erros['fecha']))
              {
                  $Campos_Erros['fecha'] = array();
              }
              $Campos_Erros['fecha'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha']) || !is_array($this->NM_ajax_info['errList']['fecha']))
                  {
                      $this->NM_ajax_info['errList']['fecha'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha']['date_format'] = $guarda_datahora; 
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['fecha_hora']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['fecha_hora'] == "on") 
           { 
              $Campos_Falta[] = "Fecha" ; 
              if (!isset($Campos_Erros['fecha_hora']))
              {
                  $Campos_Erros['fecha_hora'] = array();
              }
              $Campos_Erros['fecha_hora'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha']) || !is_array($this->NM_ajax_info['errList']['fecha']))
                  {
                      $this->NM_ajax_info['errList']['fecha'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_fecha_hora

    function ValidateField_centro_costo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->centro_costo, $this->field_config['centro_costo']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->centro_costo != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->centro_costo) > $iTestSize)  
              { 
                  $Campos_Crit .= "Centro de costo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['centro_costo']))
                  {
                      $Campos_Erros['centro_costo'] = array();
                  }
                  $Campos_Erros['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['centro_costo']) || !is_array($this->NM_ajax_info['errList']['centro_costo']))
                  {
                      $this->NM_ajax_info['errList']['centro_costo'] = array();
                  }
                  $this->NM_ajax_info['errList']['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->centro_costo, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Centro de costo; " ; 
                  if (!isset($Campos_Erros['centro_costo']))
                  {
                      $Campos_Erros['centro_costo'] = array();
                  }
                  $Campos_Erros['centro_costo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['centro_costo']) || !is_array($this->NM_ajax_info['errList']['centro_costo']))
                  {
                      $this->NM_ajax_info['errList']['centro_costo'] = array();
                  }
                  $this->NM_ajax_info['errList']['centro_costo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['centro_costo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['centro_costo'] == "on") 
           { 
              $Campos_Falta[] = "Centro de costo" ; 
              if (!isset($Campos_Erros['centro_costo']))
              {
                  $Campos_Erros['centro_costo'] = array();
              }
              $Campos_Erros['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['centro_costo']) || !is_array($this->NM_ajax_info['errList']['centro_costo']))
                  {
                      $this->NM_ajax_info['errList']['centro_costo'] = array();
                  }
                  $this->NM_ajax_info['errList']['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_centro_costo

    function ValidateField_prefijo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['prefijo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['prefijo'] == "on")) 
      { 
          if ($this->prefijo == "")  
          { 
              $Campos_Falta[] =  "Tipo de movimiento" ; 
              if (!isset($Campos_Erros['prefijo']))
              {
                  $Campos_Erros['prefijo'] = array();
              }
              $Campos_Erros['prefijo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['prefijo']) || !is_array($this->NM_ajax_info['errList']['prefijo']))
                  {
                      $this->NM_ajax_info['errList']['prefijo'] = array();
                  }
                  $this->NM_ajax_info['errList']['prefijo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->prefijo) > 5) 
          { 
              $Campos_Crit .= "Tipo de movimiento " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['prefijo']))
              {
                  $Campos_Erros['prefijo'] = array();
              }
              $Campos_Erros['prefijo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['prefijo']) || !is_array($this->NM_ajax_info['errList']['prefijo']))
              {
                  $this->NM_ajax_info['errList']['prefijo'] = array();
              }
              $this->NM_ajax_info['errList']['prefijo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 5 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_prefijo

    function ValidateField_serial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->serial) > 100) 
          { 
              $Campos_Crit .= "Serial " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['serial']))
              {
                  $Campos_Erros['serial'] = array();
              }
              $Campos_Erros['serial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['serial']) || !is_array($this->NM_ajax_info['errList']['serial']))
              {
                  $this->NM_ajax_info['errList']['serial'] = array();
              }
              $this->NM_ajax_info['errList']['serial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_serial

    function ValidateField_tipo_tercero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipo_tercero == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['tipo_tercero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['tipo_tercero'] == "on")
        { 
          $Campos_Falta[] = "Tipo Tercero" ;
          if (!isset($Campos_Erros['tipo_tercero']))
          {
              $Campos_Erros['tipo_tercero'] = array();
          }
          $Campos_Erros['tipo_tercero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_tercero']) || !is_array($this->NM_ajax_info['errList']['tipo_tercero']))
                  {
                      $this->NM_ajax_info['errList']['tipo_tercero'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_tercero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_tipo_tercero

    function ValidateField_tercero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->tercero, $this->field_config['tercero']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tercero != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->tercero) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tercero: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tercero']))
                  {
                      $Campos_Erros['tercero'] = array();
                  }
                  $Campos_Erros['tercero'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tercero']) || !is_array($this->NM_ajax_info['errList']['tercero']))
                  {
                      $this->NM_ajax_info['errList']['tercero'] = array();
                  }
                  $this->NM_ajax_info['errList']['tercero'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tercero, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Tercero; " ; 
                  if (!isset($Campos_Erros['tercero']))
                  {
                      $Campos_Erros['tercero'] = array();
                  }
                  $Campos_Erros['tercero'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tercero']) || !is_array($this->NM_ajax_info['errList']['tercero']))
                  {
                      $this->NM_ajax_info['errList']['tercero'] = array();
                  }
                  $this->NM_ajax_info['errList']['tercero'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['tercero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['tercero'] == "on") 
           { 
              $Campos_Falta[] = "Tercero" ; 
              if (!isset($Campos_Erros['tercero']))
              {
                  $Campos_Erros['tercero'] = array();
              }
              $Campos_Erros['tercero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tercero']) || !is_array($this->NM_ajax_info['errList']['tercero']))
                  {
                      $this->NM_ajax_info['errList']['tercero'] = array();
                  }
                  $this->NM_ajax_info['errList']['tercero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_tercero

    function ValidateField_tipo_cuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipo_cuenta == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['tipo_cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['php_cmp_required']['tipo_cuenta'] == "on"))
      {
          $Campos_Falta[] = "Tipo cuenta compras" ; 
          if (!isset($Campos_Erros['tipo_cuenta']))
          {
              $Campos_Erros['tipo_cuenta'] = array();
          }
          $Campos_Erros['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['tipo_cuenta']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta']))
          {
              $this->NM_ajax_info['errList']['tipo_cuenta'] = array();
          }
          $this->NM_ajax_info['errList']['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->tipo_cuenta) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']) && !in_array($this->tipo_cuenta, $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_cuenta']))
              {
                  $Campos_Erros['tipo_cuenta'] = array();
              }
              $Campos_Erros['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_cuenta']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta']))
              {
                  $this->NM_ajax_info['errList']['tipo_cuenta'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_tipo_cuenta

    function ValidateField_observacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observacion) > 32767) 
          { 
              $Campos_Crit .= "Observación: " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observacion']))
              {
                  $Campos_Erros['observacion'] = array();
              }
              $Campos_Erros['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observacion']) || !is_array($this->NM_ajax_info['errList']['observacion']))
              {
                  $this->NM_ajax_info['errList']['observacion'] = array();
              }
              $this->NM_ajax_info['errList']['observacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_observacion

    function ValidateField_pagar(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->pagar) != "")  
          { 
          } 
      } 
    } // ValidateField_pagar

    function ValidateField_caja_detalle(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->caja_detalle) != "")  
          { 
          } 
      } 
    } // ValidateField_caja_detalle

    function ValidateField_tot_retefuente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tot_retefuente == "")  
      { 
          $this->tot_retefuente = 0;
          $this->sc_force_zero[] = 'tot_retefuente';
      } 
      if (!empty($this->field_config['tot_retefuente']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp'], $this->field_config['tot_retefuente']['symbol_mon']); 
          nm_limpa_valor($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp']) ; 
          if ('.' == substr($this->tot_retefuente, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->tot_retefuente, 1)))
              {
                  $this->tot_retefuente = '';
              }
              else
              {
                  $this->tot_retefuente = '0' . $this->tot_retefuente;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tot_retefuente != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->tot_retefuente) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tot Retefuente:: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tot_retefuente']))
                  {
                      $Campos_Erros['tot_retefuente'] = array();
                  }
                  $Campos_Erros['tot_retefuente'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tot_retefuente']) || !is_array($this->NM_ajax_info['errList']['tot_retefuente']))
                  {
                      $this->NM_ajax_info['errList']['tot_retefuente'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_retefuente'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tot_retefuente, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "Tot Retefuente:; " ; 
                  if (!isset($Campos_Erros['tot_retefuente']))
                  {
                      $Campos_Erros['tot_retefuente'] = array();
                  }
                  $Campos_Erros['tot_retefuente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tot_retefuente']) || !is_array($this->NM_ajax_info['errList']['tot_retefuente']))
                  {
                      $this->NM_ajax_info['errList']['tot_retefuente'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_retefuente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tot_retefuente

    function ValidateField_tot_reteiva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tot_reteiva == "")  
      { 
          $this->tot_reteiva = 0;
          $this->sc_force_zero[] = 'tot_reteiva';
      } 
      if (!empty($this->field_config['tot_reteiva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp'], $this->field_config['tot_reteiva']['symbol_mon']); 
          nm_limpa_valor($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp']) ; 
          if ('.' == substr($this->tot_reteiva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->tot_reteiva, 1)))
              {
                  $this->tot_reteiva = '';
              }
              else
              {
                  $this->tot_reteiva = '0' . $this->tot_reteiva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tot_reteiva != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->tot_reteiva) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tot Reteiva:: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tot_reteiva']))
                  {
                      $Campos_Erros['tot_reteiva'] = array();
                  }
                  $Campos_Erros['tot_reteiva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tot_reteiva']) || !is_array($this->NM_ajax_info['errList']['tot_reteiva']))
                  {
                      $this->NM_ajax_info['errList']['tot_reteiva'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_reteiva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tot_reteiva, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "Tot Reteiva:; " ; 
                  if (!isset($Campos_Erros['tot_reteiva']))
                  {
                      $Campos_Erros['tot_reteiva'] = array();
                  }
                  $Campos_Erros['tot_reteiva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tot_reteiva']) || !is_array($this->NM_ajax_info['errList']['tot_reteiva']))
                  {
                      $this->NM_ajax_info['errList']['tot_reteiva'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_reteiva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tot_reteiva

    function ValidateField_tot_reteica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tot_reteica == "")  
      { 
          $this->tot_reteica = 0;
          $this->sc_force_zero[] = 'tot_reteica';
      } 
      if (!empty($this->field_config['tot_reteica']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp'], $this->field_config['tot_reteica']['symbol_mon']); 
          nm_limpa_valor($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp']) ; 
          if ('.' == substr($this->tot_reteica, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->tot_reteica, 1)))
              {
                  $this->tot_reteica = '';
              }
              else
              {
                  $this->tot_reteica = '0' . $this->tot_reteica;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tot_reteica != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->tot_reteica) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tot Reteica:: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tot_reteica']))
                  {
                      $Campos_Erros['tot_reteica'] = array();
                  }
                  $Campos_Erros['tot_reteica'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tot_reteica']) || !is_array($this->NM_ajax_info['errList']['tot_reteica']))
                  {
                      $this->NM_ajax_info['errList']['tot_reteica'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_reteica'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tot_reteica, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "Tot Reteica:; " ; 
                  if (!isset($Campos_Erros['tot_reteica']))
                  {
                      $Campos_Erros['tot_reteica'] = array();
                  }
                  $Campos_Erros['tot_reteica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tot_reteica']) || !is_array($this->NM_ajax_info['errList']['tot_reteica']))
                  {
                      $this->NM_ajax_info['errList']['tot_reteica'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_reteica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tot_reteica

    function ValidateField_tot_desc(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tot_desc == "")  
      { 
          $this->tot_desc = 0;
          $this->sc_force_zero[] = 'tot_desc';
      } 
      if (!empty($this->field_config['tot_desc']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp'], $this->field_config['tot_desc']['symbol_mon']); 
          nm_limpa_valor($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp']) ; 
          if ('.' == substr($this->tot_desc, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->tot_desc, 1)))
              {
                  $this->tot_desc = '';
              }
              else
              {
                  $this->tot_desc = '0' . $this->tot_desc;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tot_desc != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->tot_desc, 0, 1))
              {
                  $iTestSize++;
              }
              if (strlen($this->tot_desc) > $iTestSize)  
              { 
                  $Campos_Crit .= "Total Descuento:: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tot_desc']))
                  {
                      $Campos_Erros['tot_desc'] = array();
                  }
                  $Campos_Erros['tot_desc'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tot_desc']) || !is_array($this->NM_ajax_info['errList']['tot_desc']))
                  {
                      $this->NM_ajax_info['errList']['tot_desc'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_desc'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tot_desc, 18, 2, 0, 0, "S") == false)  
              { 
                  $Campos_Crit .= "Total Descuento:; " ; 
                  if (!isset($Campos_Erros['tot_desc']))
                  {
                      $Campos_Erros['tot_desc'] = array();
                  }
                  $Campos_Erros['tot_desc'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tot_desc']) || !is_array($this->NM_ajax_info['errList']['tot_desc']))
                  {
                      $this->NM_ajax_info['errList']['tot_desc'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_desc'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tot_desc

    function ValidateField_tot_abono(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tot_abono == "")  
      { 
          $this->tot_abono = 0;
          $this->sc_force_zero[] = 'tot_abono';
      } 
      if (!empty($this->field_config['tot_abono']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp'], $this->field_config['tot_abono']['symbol_mon']); 
          nm_limpa_valor($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp']) ; 
          if ('.' == substr($this->tot_abono, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->tot_abono, 1)))
              {
                  $this->tot_abono = '';
              }
              else
              {
                  $this->tot_abono = '0' . $this->tot_abono;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tot_abono != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->tot_abono, 0, 1))
              {
                  $iTestSize++;
              }
              if (strlen($this->tot_abono) > $iTestSize)  
              { 
                  $Campos_Crit .= "Total abonado:: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tot_abono']))
                  {
                      $Campos_Erros['tot_abono'] = array();
                  }
                  $Campos_Erros['tot_abono'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tot_abono']) || !is_array($this->NM_ajax_info['errList']['tot_abono']))
                  {
                      $this->NM_ajax_info['errList']['tot_abono'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_abono'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tot_abono, 18, 2, 0, 0, "S") == false)  
              { 
                  $Campos_Crit .= "Total abonado:; " ; 
                  if (!isset($Campos_Erros['tot_abono']))
                  {
                      $Campos_Erros['tot_abono'] = array();
                  }
                  $Campos_Erros['tot_abono'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tot_abono']) || !is_array($this->NM_ajax_info['errList']['tot_abono']))
                  {
                      $this->NM_ajax_info['errList']['tot_abono'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_abono'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tot_abono

    function ValidateField_total(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->total == "")  
      { 
          $this->total = 0;
          $this->sc_force_zero[] = 'total';
      } 
      if (!empty($this->field_config['total']['symbol_dec']))
      {
          $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']); 
          nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']) ; 
          if ('.' == substr($this->total, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->total, 1)))
              {
                  $this->total = '';
              }
              else
              {
                  $this->total = '0' . $this->total;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->total != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->total) > $iTestSize)  
              { 
                  $Campos_Crit .= "Total transacción:: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['total']))
                  {
                      $Campos_Erros['total'] = array();
                  }
                  $Campos_Erros['total'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['total']) || !is_array($this->NM_ajax_info['errList']['total']))
                  {
                      $this->NM_ajax_info['errList']['total'] = array();
                  }
                  $this->NM_ajax_info['errList']['total'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->total, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "Total transacción:; " ; 
                  if (!isset($Campos_Erros['total']))
                  {
                      $Campos_Erros['total'] = array();
                  }
                  $Campos_Erros['total'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['total']) || !is_array($this->NM_ajax_info['errList']['total']))
                  {
                      $this->NM_ajax_info['errList']['total'] = array();
                  }
                  $this->NM_ajax_info['errList']['total'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_total

    function ValidateField_tot_saldo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tot_saldo == "")  
      { 
          $this->tot_saldo = 0;
          $this->sc_force_zero[] = 'tot_saldo';
      } 
      if (!empty($this->field_config['tot_saldo']['symbol_dec']))
      {
          $this->sc_remove_currency($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp'], $this->field_config['tot_saldo']['symbol_mon']); 
          nm_limpa_valor($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp']) ; 
          if ('.' == substr($this->tot_saldo, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->tot_saldo, 1)))
              {
                  $this->tot_saldo = '';
              }
              else
              {
                  $this->tot_saldo = '0' . $this->tot_saldo;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tot_saldo != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->tot_saldo) > $iTestSize)  
              { 
                  $Campos_Crit .= "Saldo pendiente estimado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tot_saldo']))
                  {
                      $Campos_Erros['tot_saldo'] = array();
                  }
                  $Campos_Erros['tot_saldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tot_saldo']) || !is_array($this->NM_ajax_info['errList']['tot_saldo']))
                  {
                      $this->NM_ajax_info['errList']['tot_saldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_saldo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tot_saldo, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $Campos_Crit .= "Saldo pendiente estimado; " ; 
                  if (!isset($Campos_Erros['tot_saldo']))
                  {
                      $Campos_Erros['tot_saldo'] = array();
                  }
                  $Campos_Erros['tot_saldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tot_saldo']) || !is_array($this->NM_ajax_info['errList']['tot_saldo']))
                  {
                      $this->NM_ajax_info['errList']['tot_saldo'] = array();
                  }
                  $this->NM_ajax_info['errList']['tot_saldo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tot_saldo

    function ValidateField_caja_pagos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->caja_pagos) != "")  
          { 
          } 
      } 
    } // ValidateField_caja_pagos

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
    $this->nmgp_dados_form['centro_costo'] = $this->centro_costo;
    $this->nmgp_dados_form['prefijo'] = $this->prefijo;
    $this->nmgp_dados_form['serial'] = $this->serial;
    $this->nmgp_dados_form['tipo_tercero'] = $this->tipo_tercero;
    $this->nmgp_dados_form['tercero'] = $this->tercero;
    $this->nmgp_dados_form['tipo_cuenta'] = $this->tipo_cuenta;
    $this->nmgp_dados_form['observacion'] = $this->observacion;
    $this->nmgp_dados_form['pagar'] = $this->pagar;
    $this->nmgp_dados_form['caja_detalle'] = $this->caja_detalle;
    $this->nmgp_dados_form['tot_retefuente'] = $this->tot_retefuente;
    $this->nmgp_dados_form['tot_reteiva'] = $this->tot_reteiva;
    $this->nmgp_dados_form['tot_reteica'] = $this->tot_reteica;
    $this->nmgp_dados_form['tot_desc'] = $this->tot_desc;
    $this->nmgp_dados_form['tot_abono'] = $this->tot_abono;
    $this->nmgp_dados_form['total'] = $this->total;
    $this->nmgp_dados_form['tot_saldo'] = $this->tot_saldo;
    $this->nmgp_dados_form['caja_pagos'] = $this->caja_pagos;
    $this->nmgp_dados_form['id_caja'] = $this->id_caja;
    $this->nmgp_dados_form['valor'] = $this->valor;
    $this->nmgp_dados_form['mov_inventario'] = $this->mov_inventario;
    $this->nmgp_dados_form['documento'] = $this->documento;
    $this->nmgp_dados_form['movimiento'] = $this->movimiento;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    $this->nmgp_dados_form['tot_gmf'] = $this->tot_gmf;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_data($this->fecha, $this->field_config['fecha']['date_sep']) ; 
      nm_limpa_hora($this->fecha_hora, $this->field_config['fecha']['time_sep']) ; 
      nm_limpa_numero($this->centro_costo, $this->field_config['centro_costo']['symbol_grp']) ; 
      nm_limpa_numero($this->tercero, $this->field_config['tercero']['symbol_grp']) ; 
      if (!empty($this->field_config['tot_retefuente']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp'], $this->field_config['tot_retefuente']['symbol_mon']);
         nm_limpa_valor($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp']);
      }
      if (!empty($this->field_config['tot_reteiva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp'], $this->field_config['tot_reteiva']['symbol_mon']);
         nm_limpa_valor($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp']);
      }
      if (!empty($this->field_config['tot_reteica']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp'], $this->field_config['tot_reteica']['symbol_mon']);
         nm_limpa_valor($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp']);
      }
      if (!empty($this->field_config['tot_desc']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp'], $this->field_config['tot_desc']['symbol_mon']);
         nm_limpa_valor($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp']);
      }
      if (!empty($this->field_config['tot_abono']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp'], $this->field_config['tot_abono']['symbol_mon']);
         nm_limpa_valor($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp']);
      }
      if (!empty($this->field_config['total']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']);
         nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']);
      }
      if (!empty($this->field_config['tot_saldo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp'], $this->field_config['tot_saldo']['symbol_mon']);
         nm_limpa_valor($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp']);
      }
      nm_limpa_numero($this->id_caja, $this->field_config['id_caja']['symbol_grp']) ; 
      if (!empty($this->field_config['valor']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp'], $this->field_config['valor']['symbol_mon']);
         nm_limpa_valor($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp']);
      }
      nm_limpa_numero($this->mov_inventario, $this->field_config['mov_inventario']['symbol_grp']) ; 
      nm_limpa_numero($this->documento, $this->field_config['documento']['symbol_grp']) ; 
      nm_limpa_numero($this->movimiento, $this->field_config['movimiento']['symbol_grp']) ; 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      if (!empty($this->field_config['tot_gmf']['symbol_dec']))
      {
         $this->sc_remove_currency($this->tot_gmf, $this->field_config['tot_gmf']['symbol_dec'], $this->field_config['tot_gmf']['symbol_grp'], $this->field_config['tot_gmf']['symbol_mon']);
         nm_limpa_valor($this->tot_gmf, $this->field_config['tot_gmf']['symbol_dec'], $this->field_config['tot_gmf']['symbol_grp']);
      }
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
      if ($Nome_Campo == "centro_costo")
      {
          nm_limpa_numero($this->centro_costo, $this->field_config['centro_costo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tercero")
      {
          nm_limpa_numero($this->tercero, $this->field_config['tercero']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tot_retefuente")
      {
          if (!empty($this->field_config['tot_retefuente']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp'], $this->field_config['tot_retefuente']['symbol_mon']);
             nm_limpa_valor($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_dec'], $this->field_config['tot_retefuente']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tot_reteiva")
      {
          if (!empty($this->field_config['tot_reteiva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp'], $this->field_config['tot_reteiva']['symbol_mon']);
             nm_limpa_valor($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_dec'], $this->field_config['tot_reteiva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tot_reteica")
      {
          if (!empty($this->field_config['tot_reteica']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp'], $this->field_config['tot_reteica']['symbol_mon']);
             nm_limpa_valor($this->tot_reteica, $this->field_config['tot_reteica']['symbol_dec'], $this->field_config['tot_reteica']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tot_desc")
      {
          if (!empty($this->field_config['tot_desc']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp'], $this->field_config['tot_desc']['symbol_mon']);
             nm_limpa_valor($this->tot_desc, $this->field_config['tot_desc']['symbol_dec'], $this->field_config['tot_desc']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tot_abono")
      {
          if (!empty($this->field_config['tot_abono']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp'], $this->field_config['tot_abono']['symbol_mon']);
             nm_limpa_valor($this->tot_abono, $this->field_config['tot_abono']['symbol_dec'], $this->field_config['tot_abono']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total")
      {
          if (!empty($this->field_config['total']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']);
             nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tot_saldo")
      {
          if (!empty($this->field_config['tot_saldo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp'], $this->field_config['tot_saldo']['symbol_mon']);
             nm_limpa_valor($this->tot_saldo, $this->field_config['tot_saldo']['symbol_dec'], $this->field_config['tot_saldo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_caja")
      {
          nm_limpa_numero($this->id_caja, $this->field_config['id_caja']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor")
      {
          if (!empty($this->field_config['valor']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp'], $this->field_config['valor']['symbol_mon']);
             nm_limpa_valor($this->valor, $this->field_config['valor']['symbol_dec'], $this->field_config['valor']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "mov_inventario")
      {
          nm_limpa_numero($this->mov_inventario, $this->field_config['mov_inventario']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "documento")
      {
          nm_limpa_numero($this->documento, $this->field_config['documento']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "movimiento")
      {
          nm_limpa_numero($this->movimiento, $this->field_config['movimiento']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tot_gmf")
      {
          if (!empty($this->field_config['tot_gmf']['symbol_dec']))
          {
             $this->sc_remove_currency($this->tot_gmf, $this->field_config['tot_gmf']['symbol_dec'], $this->field_config['tot_gmf']['symbol_grp'], $this->field_config['tot_gmf']['symbol_mon']);
             nm_limpa_valor($this->tot_gmf, $this->field_config['tot_gmf']['symbol_dec'], $this->field_config['tot_gmf']['symbol_grp']);
          }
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
      if ('' !== $this->centro_costo || (!empty($format_fields) && isset($format_fields['centro_costo'])))
      {
          nmgp_Form_Num_Val($this->centro_costo, $this->field_config['centro_costo']['symbol_grp'], $this->field_config['centro_costo']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['centro_costo']['symbol_fmt']) ; 
      }
      if ('' !== $this->tercero || (!empty($format_fields) && isset($format_fields['tercero'])))
      {
          nmgp_Form_Num_Val($this->tercero, $this->field_config['tercero']['symbol_grp'], $this->field_config['tercero']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['tercero']['symbol_fmt']) ; 
      }
      if ('' !== $this->tot_retefuente || (!empty($format_fields) && isset($format_fields['tot_retefuente'])))
      {
          nmgp_Form_Num_Val($this->tot_retefuente, $this->field_config['tot_retefuente']['symbol_grp'], $this->field_config['tot_retefuente']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['tot_retefuente']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['tot_retefuente']['symbol_mon'];
          $this->sc_add_currency($this->tot_retefuente, $sMonSymb, $this->field_config['tot_retefuente']['format_pos']); 
      }
      if ('' !== $this->tot_reteiva || (!empty($format_fields) && isset($format_fields['tot_reteiva'])))
      {
          nmgp_Form_Num_Val($this->tot_reteiva, $this->field_config['tot_reteiva']['symbol_grp'], $this->field_config['tot_reteiva']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['tot_reteiva']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['tot_reteiva']['symbol_mon'];
          $this->sc_add_currency($this->tot_reteiva, $sMonSymb, $this->field_config['tot_reteiva']['format_pos']); 
      }
      if ('' !== $this->tot_reteica || (!empty($format_fields) && isset($format_fields['tot_reteica'])))
      {
          nmgp_Form_Num_Val($this->tot_reteica, $this->field_config['tot_reteica']['symbol_grp'], $this->field_config['tot_reteica']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['tot_reteica']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['tot_reteica']['symbol_mon'];
          $this->sc_add_currency($this->tot_reteica, $sMonSymb, $this->field_config['tot_reteica']['format_pos']); 
      }
      if ('' !== $this->tot_desc || (!empty($format_fields) && isset($format_fields['tot_desc'])))
      {
          nmgp_Form_Num_Val($this->tot_desc, $this->field_config['tot_desc']['symbol_grp'], $this->field_config['tot_desc']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['tot_desc']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['tot_desc']['symbol_mon'];
          $this->sc_add_currency($this->tot_desc, $sMonSymb, $this->field_config['tot_desc']['format_pos']); 
      }
      if ('' !== $this->tot_abono || (!empty($format_fields) && isset($format_fields['tot_abono'])))
      {
          nmgp_Form_Num_Val($this->tot_abono, $this->field_config['tot_abono']['symbol_grp'], $this->field_config['tot_abono']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['tot_abono']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['tot_abono']['symbol_mon'];
          $this->sc_add_currency($this->tot_abono, $sMonSymb, $this->field_config['tot_abono']['format_pos']); 
      }
      if ('' !== $this->total || (!empty($format_fields) && isset($format_fields['total'])))
      {
          nmgp_Form_Num_Val($this->total, $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['total']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['total']['symbol_mon'];
          $this->sc_add_currency($this->total, $sMonSymb, $this->field_config['total']['format_pos']); 
      }
      if ('' !== $this->tot_saldo || (!empty($format_fields) && isset($format_fields['tot_saldo'])))
      {
          nmgp_Form_Num_Val($this->tot_saldo, $this->field_config['tot_saldo']['symbol_grp'], $this->field_config['tot_saldo']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['tot_saldo']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['tot_saldo']['symbol_mon'];
          $this->sc_add_currency($this->tot_saldo, $sMonSymb, $this->field_config['tot_saldo']['format_pos']); 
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
          $this->ajax_return_values_fecha();
          $this->ajax_return_values_centro_costo();
          $this->ajax_return_values_prefijo();
          $this->ajax_return_values_serial();
          $this->ajax_return_values_tipo_tercero();
          $this->ajax_return_values_tercero();
          $this->ajax_return_values_tipo_cuenta();
          $this->ajax_return_values_observacion();
          $this->ajax_return_values_pagar();
          $this->ajax_return_values_caja_detalle();
          $this->ajax_return_values_tot_retefuente();
          $this->ajax_return_values_tot_reteiva();
          $this->ajax_return_values_tot_reteica();
          $this->ajax_return_values_tot_desc();
          $this->ajax_return_values_tot_abono();
          $this->ajax_return_values_total();
          $this->ajax_return_values_tot_saldo();
          $this->ajax_return_values_caja_pagos();
          $this->ajax_return_values_id_caja();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_caja']['keyVal'] = form_io_caja_mob_pack_protect_string($this->nmgp_dados_form['id_caja']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['foreign_key']['id_caja'] = $this->nmgp_dados_form['id_caja'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['where_filter'] = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['where_detal']  = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['foreign_key']['id_caja'] = $this->nmgp_dados_form['id_caja'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['where_filter'] = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['where_detal']  = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['total']);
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
               'valList' => array($sTmpValue),
              );
          $this->NM_ajax_info['fldList']['fecha_hora'] = array(
               'type'    => 'label',
               'valList' => array($this->fecha_hora),
              );
          }
   }

          //----- centro_costo
   function ajax_return_values_centro_costo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("centro_costo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->centro_costo);
              $aLookup = array();
              $this->_tmp_lookup_centro_costo = $this->centro_costo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("centro_costo");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->centro_costo), 1, -1) . " ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   if ('' != $this->centro_costo)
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
              $aLookup[] = array(form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['centro_costo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['centro_costo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['centro_costo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['centro_costo']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_centro_costo))]) ? $aLookup[0][form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_centro_costo))] : "";
          $this->NM_ajax_info['fldList']['centro_costo_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- prefijo
   function ajax_return_values_prefijo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("prefijo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->prefijo);
              $aLookup = array();
              $this->_tmp_lookup_prefijo = $this->prefijo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['prefijo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['prefijo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['prefijo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['prefijo']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($this->prefijo))]) ? $aLookup[0][form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($this->prefijo))] : "";
          $this->NM_ajax_info['fldList']['prefijo_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- serial
   function ajax_return_values_serial($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("serial", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->serial);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['serial'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tipo_tercero
   function ajax_return_values_tipo_tercero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_tercero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_tercero);
              $aLookup = array();
              $this->_tmp_lookup_tipo_tercero = $this->tipo_tercero;

$aLookup[] = array(form_io_caja_mob_pack_protect_string('1') => form_io_caja_mob_pack_protect_string("CLIENTE"));
$aLookup[] = array(form_io_caja_mob_pack_protect_string('2') => form_io_caja_mob_pack_protect_string("PROVEEDOR"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_tercero'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_tercero'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_tercero\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_tercero']) && !empty($this->NM_ajax_info['select_html']['tipo_tercero']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_tercero'];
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

                  if ($this->tipo_tercero == $sValue)
                  {
                      $this->_tmp_lookup_tipo_tercero = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_tercero'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_tercero']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_tercero']['valList'][$i] = form_io_caja_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_tercero']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_tercero']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_tercero']['labList'] = $aLabel;
          }
   }

          //----- tercero
   function ajax_return_values_tercero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tercero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tercero);
              $aLookup = array();
              $this->_tmp_lookup_tercero = $this->tercero;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT id, concat(if(tipo=1,'CLIENTE','PROVEEDOR'),' - ',razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   if ('' != $this->tercero)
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
              $aLookup[] = array(form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tercero'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['tercero'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tercero']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tercero']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tercero']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_tercero))]) ? $aLookup[0][form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_tercero))] : "";
          $this->NM_ajax_info['fldList']['tercero_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- tipo_cuenta
   function ajax_return_values_tipo_cuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_cuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_cuenta);
              $aLookup = array();
              $this->_tmp_lookup_tipo_cuenta = $this->tipo_cuenta;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT id_t, tipo  FROM tipo_cuenta  ORDER BY tipo";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_io_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_cuenta\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_cuenta']) && !empty($this->NM_ajax_info['select_html']['tipo_cuenta']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_cuenta'];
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

                  if ($this->tipo_cuenta == $sValue)
                  {
                      $this->_tmp_lookup_tipo_cuenta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_cuenta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_cuenta']['valList'][$i] = form_io_caja_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_cuenta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_cuenta']['labList'] = $aLabel;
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

          //----- pagar
   function ajax_return_values_pagar($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pagar", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pagar);
              $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__money_bill_32.png"))
          { 
              $pagar = "&nbsp;" ;  
          } 
          elseif ($this->Ini->Gd_missing) 
          { 
              $pagar = "<span class=\"scFormErrorMessage\">" . $this->Ini->Nm_lang['lang_errm_gd'] . "</span>"; 
          } 
          else 
          { 
              $in_pagar = $this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__money_bill_32.png"; 
              $img_time = filemtime($this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__money_bill_32.png"); 
              $out_pagar = str_replace("/", "_", $this->Ini->path_imag_cab); 
              $out_pagar = $this->Ini->path_imag_temp . "/sc_" . $out_pagar . "_pagar_4040_" . $img_time . "_scriptcase__NM__ico__NM__money_bill_32.png";
              if (!is_file($this->Ini->root . $out_pagar)) 
              {  
                  $sc_obj_img = new nm_trata_img($in_pagar);
                  $sc_obj_img->setWidth(40);
                  $sc_obj_img->setHeight(40);
                  $sc_obj_img->setManterAspecto(true);
                  $sc_obj_img->createImg($this->Ini->root . $out_pagar);
              } 
              $pagar = "<img border=\"0\" src=\"" . $out_pagar . "\"/>" ; 
          } 
    $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_io_pagos_edit . "', '$this->nm_location', 'variable_caja*scin" . $this->nmgp_dados_form['id_caja'] . "*scoutNM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_io_pagos')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $pagar . "</font></a>";
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['pagar'] = array(
                       'row'    => '',
               'type'    => 'imagehtml',
               'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
              );
          }
   }

          //----- caja_detalle
   function ajax_return_values_caja_detalle($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("caja_detalle", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->caja_detalle);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['caja_detalle'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tot_retefuente
   function ajax_return_values_tot_retefuente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tot_retefuente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tot_retefuente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tot_retefuente'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tot_reteiva
   function ajax_return_values_tot_reteiva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tot_reteiva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tot_reteiva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tot_reteiva'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tot_reteica
   function ajax_return_values_tot_reteica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tot_reteica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tot_reteica);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tot_reteica'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tot_desc
   function ajax_return_values_tot_desc($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tot_desc", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tot_desc);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tot_desc'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tot_abono
   function ajax_return_values_tot_abono($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tot_abono", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tot_abono);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tot_abono'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- total
   function ajax_return_values_total($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("total", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->total);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['total'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tot_saldo
   function ajax_return_values_tot_saldo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tot_saldo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tot_saldo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tot_saldo'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- caja_pagos
   function ajax_return_values_caja_pagos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("caja_pagos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->caja_pagos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['caja_pagos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- id_caja
   function ajax_return_values_id_caja($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_caja", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_caja);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_caja'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['upload_dir'][$fieldName][] = $newName;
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
       $this->NM_ajax_info['btnVars']['var_btn_btn_imprimir_id_caja'] = $this->form_encode_input($this->nmgp_dados_form['id_caja']);
   } // ajax_add_parameters
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_centro_costo = $this->centro_costo;
    $original_pagar = $this->pagar;
    $original_prefijo = $this->prefijo;
    $original_tercero = $this->tercero;
    $original_tipo_cuenta = $this->tipo_cuenta;
}
if (!isset($this->sc_temp_sqlpref)) {$this->sc_temp_sqlpref = (isset($_SESSION['sqlpref'])) ? $_SESSION['sqlpref'] : "";}
if (!isset($this->sc_temp_sqlcc)) {$this->sc_temp_sqlcc = (isset($_SESSION['sqlcc'])) ? $_SESSION['sqlcc'] : "";}
                                                                                                                         $this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';
$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
$this->nmgp_cmp_hidden["pagar"] = "off"; $this->NM_ajax_info['fieldDisplay']['pagar'] = 'off';
$this->NM_ajax_info['buttonDisplay']['btn_imprimir'] = $this->nmgp_botoes["btn_imprimir"] = "off";;

if(!empty($this->sc_temp_sqlcc)){
	$this->sc_field_readonly("centro_costo", 'on');
}

if(!empty($this->sc_temp_sqlpref)){
	$this->sc_field_readonly("prefijo", 'on');
}

 
      $nm_select = "SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo='$this->prefijo' and id_formulario=9"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->mov_inv = array();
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
                      $this->mov_inv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->mov_inv = false;
          $this->mov_inv_erro = $this->Db->ErrorMsg();
      } 
;
if(($this->estado  == 1) && ($this->prefijo  != "")){
	$this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes["update"] = "off";;
	if(!empty($this->mov_inv )){
		if($this->mov_inv[0][0] == 19 && ($this->hay_pagos($this->id_caja )) ){
			$this->Ini->nm_hidden_blocos[2] = "on"; $this->NM_ajax_info['blockDisplay']['2'] = 'on';
		}else{
			$this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';
		}
	}
}
$this->habilitar_terminar();

if($this->estado  == 2){
	
	$this->Ini->nm_hidden_blocos[4] = "on"; $this->NM_ajax_info['blockDisplay']['4'] = 'on';
	$this->nmgp_cmp_hidden["pagar"] = "off"; $this->NM_ajax_info['fieldDisplay']['pagar'] = 'off';
	$this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes["update"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['btn_finalizar'] = $this->nmgp_botoes["btn_finalizar"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['btn_imprimir'] = $this->nmgp_botoes["btn_imprimir"] = "on";;
	$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "off";;
	
	if(!empty($this->mov_inv )){
		if($this->mov_inv[0][0] == 19){
			$this->Ini->nm_hidden_blocos[2] = "on"; $this->NM_ajax_info['blockDisplay']['2'] = 'on';
		}else{
			$this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';
		}
	}else{
		$this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';	
	}
	$this->sc_field_readonly("centro_costo", 'on');
	$this->sc_field_readonly("tercero", 'on');
	$this->sc_field_readonly("prefijo", 'on');
	$this->sc_field_readonly("tipo_cuenta", 'on');
}
if (isset($this->sc_temp_sqlcc)) { $_SESSION['sqlcc'] = $this->sc_temp_sqlcc;}
if (isset($this->sc_temp_sqlpref)) { $_SESSION['sqlpref'] = $this->sc_temp_sqlpref;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_centro_costo != $this->centro_costo || (isset($bFlagRead_centro_costo) && $bFlagRead_centro_costo)))
    {
        $this->ajax_return_values_centro_costo(true);
    }
    if (($original_pagar != $this->pagar || (isset($bFlagRead_pagar) && $bFlagRead_pagar)))
    {
        $this->ajax_return_values_pagar(true);
    }
    if (($original_prefijo != $this->prefijo || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo)))
    {
        $this->ajax_return_values_prefijo(true);
    }
    if (($original_tercero != $this->tercero || (isset($bFlagRead_tercero) && $bFlagRead_tercero)))
    {
        $this->ajax_return_values_tercero(true);
    }
    if (($original_tipo_cuenta != $this->tipo_cuenta || (isset($bFlagRead_tipo_cuenta) && $bFlagRead_tipo_cuenta)))
    {
        $this->ajax_return_values_tipo_cuenta(true);
    }
}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off'; 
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
      $this->tot_retefuente = str_replace($sc_parm1, $sc_parm2, $this->tot_retefuente); 
      $this->tot_reteiva = str_replace($sc_parm1, $sc_parm2, $this->tot_reteiva); 
      $this->tot_reteica = str_replace($sc_parm1, $sc_parm2, $this->tot_reteica); 
      $this->tot_desc = str_replace($sc_parm1, $sc_parm2, $this->tot_desc); 
      $this->tot_abono = str_replace($sc_parm1, $sc_parm2, $this->tot_abono); 
      $this->total = str_replace($sc_parm1, $sc_parm2, $this->total); 
      $this->tot_saldo = str_replace($sc_parm1, $sc_parm2, $this->tot_saldo); 
      $this->valor = str_replace($sc_parm1, $sc_parm2, $this->valor); 
      $this->tot_gmf = str_replace($sc_parm1, $sc_parm2, $this->tot_gmf); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->tot_retefuente = "'" . $this->tot_retefuente . "'";
      $this->tot_reteiva = "'" . $this->tot_reteiva . "'";
      $this->tot_reteica = "'" . $this->tot_reteica . "'";
      $this->tot_desc = "'" . $this->tot_desc . "'";
      $this->tot_abono = "'" . $this->tot_abono . "'";
      $this->total = "'" . $this->total . "'";
      $this->tot_saldo = "'" . $this->tot_saldo . "'";
      $this->valor = "'" . $this->valor . "'";
      $this->tot_gmf = "'" . $this->tot_gmf . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->tot_retefuente = str_replace("'", "", $this->tot_retefuente); 
      $this->tot_reteiva = str_replace("'", "", $this->tot_reteiva); 
      $this->tot_reteica = str_replace("'", "", $this->tot_reteica); 
      $this->tot_desc = str_replace("'", "", $this->tot_desc); 
      $this->tot_abono = str_replace("'", "", $this->tot_abono); 
      $this->total = str_replace("'", "", $this->total); 
      $this->tot_saldo = str_replace("'", "", $this->tot_saldo); 
      $this->valor = str_replace("'", "", $this->valor); 
      $this->tot_gmf = str_replace("'", "", $this->tot_gmf); 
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
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_centro_costo = $this->centro_costo;
    $original_prefijo = $this->prefijo;
    $original_tercero = $this->tercero;
}
                                                                                                                          
      $nm_select = "SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo='$this->prefijo' and id_formulario=9"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->mov_inv = array();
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
                      $this->mov_inv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->mov_inv = false;
          $this->mov_inv_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->mov_inv )){
	if((int)$this->mov_inv[0][0] == 19){
		$deudas =$this->tiene_deudas($this->centro_costo );
		if($deudas == false){
			$this->tercero  = "";
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "ERROR: el tercero no presenta deudas para registrar abonos";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "ERROR: el tercero no presenta deudas para registrar abonos";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}	
	}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_centro_costo != $this->centro_costo || (isset($bFlagRead_centro_costo) && $bFlagRead_centro_costo)))
    {
        $this->ajax_return_values_centro_costo(true);
    }
    if (($original_prefijo != $this->prefijo || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo)))
    {
        $this->ajax_return_values_prefijo(true);
    }
    if (($original_tercero != $this->tercero || (isset($bFlagRead_tercero) && $bFlagRead_tercero)))
    {
        $this->ajax_return_values_tercero(true);
    }
}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                                     /* io_caja_detalle */
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_detalle WHERE id_caja = " . $this->id_caja ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_detalle WHERE id_caja = " . $this->id_caja ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_detalle WHERE id_caja = " . $this->id_caja ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_detalle WHERE id_caja = " . $this->id_caja ;
      }
      else
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_detalle WHERE id_caja = " . $this->id_caja ;
      }
      
     $nm_select = $sc_cmd_dependency; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
            /* io_caja_pagos */
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_pagos WHERE id_caja = " . $this->id_caja ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_pagos WHERE id_caja = " . $this->id_caja ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_pagos WHERE id_caja = " . $this->id_caja ;
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_pagos WHERE id_caja = " . $this->id_caja ;
      }
      else
      {
          $sc_cmd_dependency = "DELETE FROM io_caja_pagos WHERE id_caja = " . $this->id_caja ;
      }
      
     $nm_select = $sc_cmd_dependency; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['fecha'] = $this->fecha;
      $NM_val_form['centro_costo'] = $this->centro_costo;
      $NM_val_form['prefijo'] = $this->prefijo;
      $NM_val_form['serial'] = $this->serial;
      $NM_val_form['tipo_tercero'] = $this->tipo_tercero;
      $NM_val_form['tercero'] = $this->tercero;
      $NM_val_form['tipo_cuenta'] = $this->tipo_cuenta;
      $NM_val_form['observacion'] = $this->observacion;
      $NM_val_form['pagar'] = $this->pagar;
      $NM_val_form['caja_detalle'] = $this->caja_detalle;
      $NM_val_form['tot_retefuente'] = $this->tot_retefuente;
      $NM_val_form['tot_reteiva'] = $this->tot_reteiva;
      $NM_val_form['tot_reteica'] = $this->tot_reteica;
      $NM_val_form['tot_desc'] = $this->tot_desc;
      $NM_val_form['tot_abono'] = $this->tot_abono;
      $NM_val_form['total'] = $this->total;
      $NM_val_form['tot_saldo'] = $this->tot_saldo;
      $NM_val_form['caja_pagos'] = $this->caja_pagos;
      $NM_val_form['id_caja'] = $this->id_caja;
      $NM_val_form['valor'] = $this->valor;
      $NM_val_form['mov_inventario'] = $this->mov_inventario;
      $NM_val_form['documento'] = $this->documento;
      $NM_val_form['movimiento'] = $this->movimiento;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['tot_gmf'] = $this->tot_gmf;
      if ($this->id_caja == "")  
      { 
          $this->id_caja = 0;
      } 
      if ($this->centro_costo == "")  
      { 
          $this->centro_costo = 0;
          $this->sc_force_zero[] = 'centro_costo';
      } 
      if ($this->tercero == "")  
      { 
          $this->tercero = 0;
          $this->sc_force_zero[] = 'tercero';
      } 
      if ($this->valor == "")  
      { 
          $this->valor = 0;
          $this->sc_force_zero[] = 'valor';
      } 
      if ($this->mov_inventario == "")  
      { 
          $this->mov_inventario = 0;
          $this->sc_force_zero[] = 'mov_inventario';
      } 
      if ($this->documento == "")  
      { 
          $this->documento = 0;
          $this->sc_force_zero[] = 'documento';
      } 
      if ($this->movimiento == "")  
      { 
          $this->movimiento = 0;
          $this->sc_force_zero[] = 'movimiento';
      } 
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->tipo_tercero == "")  
      { 
          $this->tipo_tercero = 0;
          $this->sc_force_zero[] = 'tipo_tercero';
      } 
      if ($this->tot_retefuente == "")  
      { 
          $this->tot_retefuente = 0;
          $this->sc_force_zero[] = 'tot_retefuente';
      } 
      if ($this->tot_reteiva == "")  
      { 
          $this->tot_reteiva = 0;
          $this->sc_force_zero[] = 'tot_reteiva';
      } 
      if ($this->tot_reteica == "")  
      { 
          $this->tot_reteica = 0;
          $this->sc_force_zero[] = 'tot_reteica';
      } 
      if ($this->tot_desc == "")  
      { 
          $this->tot_desc = 0;
          $this->sc_force_zero[] = 'tot_desc';
      } 
      if ($this->tot_abono == "")  
      { 
          $this->tot_abono = 0;
          $this->sc_force_zero[] = 'tot_abono';
      } 
      if ($this->total == "")  
      { 
          $this->total = 0;
          $this->sc_force_zero[] = 'total';
      } 
      if ($this->tot_saldo == "")  
      { 
          $this->tot_saldo = 0;
          $this->sc_force_zero[] = 'tot_saldo';
      } 
      if ($this->tipo_cuenta == "")  
      { 
          $this->tipo_cuenta = 0;
          $this->sc_force_zero[] = 'tipo_cuenta';
      } 
      if ($this->tot_gmf == "")  
      { 
          $this->tot_gmf = 0;
          $this->sc_force_zero[] = 'tot_gmf';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['decimal_db'] == ",") 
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
          $this->prefijo_before_qstr = $this->prefijo;
          $this->prefijo = substr($this->Db->qstr($this->prefijo), 1, -1); 
          if ($this->prefijo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->prefijo = "null"; 
              $NM_val_null[] = "prefijo";
          } 
          $this->serial_before_qstr = $this->serial;
          $this->serial = substr($this->Db->qstr($this->serial), 1, -1); 
          if ($this->serial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->serial = "null"; 
              $NM_val_null[] = "serial";
          } 
          $this->usuario_before_qstr = $this->usuario;
          $this->usuario = substr($this->Db->qstr($this->usuario), 1, -1); 
          if ($this->usuario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario = "null"; 
              $NM_val_null[] = "usuario";
          } 
          $this->observacion_before_qstr = $this->observacion;
          $this->observacion = substr($this->Db->qstr($this->observacion), 1, -1); 
          if ($this->observacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion = "null"; 
              $NM_val_null[] = "observacion";
          } 
          $this->caja_detalle_before_qstr = $this->caja_detalle;
          $this->caja_detalle = substr($this->Db->qstr($this->caja_detalle), 1, -1); 
          if ($this->caja_detalle == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->caja_detalle = "null"; 
              $NM_val_null[] = "caja_detalle";
          } 
          $this->caja_pagos_before_qstr = $this->caja_pagos;
          $this->caja_pagos = substr($this->Db->qstr($this->caja_pagos), 1, -1); 
          if ($this->caja_pagos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->caja_pagos = "null"; 
              $NM_val_null[] = "caja_pagos";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_io_caja_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = #$this->fecha#, centro_costo = $this->centro_costo, tercero = $this->tercero, prefijo = '$this->prefijo', tipo_tercero = $this->tipo_tercero, serial = '$this->serial', observacion = '$this->observacion', tot_retefuente = $this->tot_retefuente, tot_reteiva = $this->tot_reteiva, tot_reteica = $this->tot_reteica, tot_desc = $this->tot_desc, tot_abono = $this->tot_abono, total = $this->total, tot_saldo = $this->tot_saldo, tipo_cuenta = $this->tipo_cuenta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", centro_costo = $this->centro_costo, tercero = $this->tercero, prefijo = '$this->prefijo', tipo_tercero = $this->tipo_tercero, serial = '$this->serial', observacion = '$this->observacion', tot_retefuente = $this->tot_retefuente, tot_reteiva = $this->tot_reteiva, tot_reteica = $this->tot_reteica, tot_desc = $this->tot_desc, tot_abono = $this->tot_abono, total = $this->total, tot_saldo = $this->tot_saldo, tipo_cuenta = $this->tipo_cuenta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", centro_costo = $this->centro_costo, tercero = $this->tercero, prefijo = '$this->prefijo', tipo_tercero = $this->tipo_tercero, serial = '$this->serial', observacion = '$this->observacion', tot_retefuente = $this->tot_retefuente, tot_reteiva = $this->tot_reteiva, tot_reteica = $this->tot_reteica, tot_desc = $this->tot_desc, tot_abono = $this->tot_abono, total = $this->total, tot_saldo = $this->tot_saldo, tipo_cuenta = $this->tipo_cuenta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = EXTEND('$this->fecha', YEAR TO FRACTION), centro_costo = $this->centro_costo, tercero = $this->tercero, prefijo = '$this->prefijo', tipo_tercero = $this->tipo_tercero, serial = '$this->serial', observacion = '$this->observacion', tot_retefuente = $this->tot_retefuente, tot_reteiva = $this->tot_reteiva, tot_reteica = $this->tot_reteica, tot_desc = $this->tot_desc, tot_abono = $this->tot_abono, total = $this->total, tot_saldo = $this->tot_saldo, tipo_cuenta = $this->tipo_cuenta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", centro_costo = $this->centro_costo, tercero = $this->tercero, prefijo = '$this->prefijo', tipo_tercero = $this->tipo_tercero, serial = '$this->serial', observacion = '$this->observacion', tot_retefuente = $this->tot_retefuente, tot_reteiva = $this->tot_reteiva, tot_reteica = $this->tot_reteica, tot_desc = $this->tot_desc, tot_abono = $this->tot_abono, total = $this->total, tot_saldo = $this->tot_saldo, tipo_cuenta = $this->tipo_cuenta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", centro_costo = $this->centro_costo, tercero = $this->tercero, prefijo = '$this->prefijo', tipo_tercero = $this->tipo_tercero, serial = '$this->serial', observacion = '$this->observacion', tot_retefuente = $this->tot_retefuente, tot_reteiva = $this->tot_reteiva, tot_reteica = $this->tot_reteica, tot_desc = $this->tot_desc, tot_abono = $this->tot_abono, total = $this->total, tot_saldo = $this->tot_saldo, tipo_cuenta = $this->tipo_cuenta";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET fecha = " . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", centro_costo = $this->centro_costo, tercero = $this->tercero, prefijo = '$this->prefijo', tipo_tercero = $this->tipo_tercero, serial = '$this->serial', observacion = '$this->observacion', tot_retefuente = $this->tot_retefuente, tot_reteiva = $this->tot_reteiva, tot_reteica = $this->tot_reteica, tot_desc = $this->tot_desc, tot_abono = $this->tot_abono, total = $this->total, tot_saldo = $this->tot_saldo, tipo_cuenta = $this->tipo_cuenta";  
              } 
              if (isset($NM_val_form['valor']) && $NM_val_form['valor'] != $this->nmgp_dados_select['valor']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " valor = $this->valor"; 
                  $comando_oracle        .= " valor = $this->valor"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['mov_inventario']) && $NM_val_form['mov_inventario'] != $this->nmgp_dados_select['mov_inventario']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " mov_inventario = $this->mov_inventario"; 
                  $comando_oracle        .= " mov_inventario = $this->mov_inventario"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['documento']) && $NM_val_form['documento'] != $this->nmgp_dados_select['documento']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " documento = $this->documento"; 
                  $comando_oracle        .= " documento = $this->documento"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['movimiento']) && $NM_val_form['movimiento'] != $this->nmgp_dados_select['movimiento']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " movimiento = $this->movimiento"; 
                  $comando_oracle        .= " movimiento = $this->movimiento"; 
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
              if (isset($NM_val_form['usuario']) && $NM_val_form['usuario'] != $this->nmgp_dados_select['usuario']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " usuario = '$this->usuario'"; 
                  $comando_oracle        .= " usuario = '$this->usuario'"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['tot_gmf']) && $NM_val_form['tot_gmf'] != $this->nmgp_dados_select['tot_gmf']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " tot_gmf = $this->tot_gmf"; 
                  $comando_oracle        .= " tot_gmf = $this->tot_gmf"; 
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
                  $comando .= " WHERE id_caja = $this->id_caja ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_caja = $this->id_caja ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_caja = $this->id_caja ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_caja = $this->id_caja ";  
              }  
              else  
              {
                  $comando .= " WHERE id_caja = $this->id_caja ";  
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
                                  form_io_caja_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
          $this->prefijo = $this->prefijo_before_qstr;
          $this->serial = $this->serial_before_qstr;
          $this->usuario = $this->usuario_before_qstr;
          $this->observacion = $this->observacion_before_qstr;
          $this->caja_detalle = $this->caja_detalle_before_qstr;
          $this->caja_pagos = $this->caja_pagos_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_caja'])) { $this->id_caja = $NM_val_form['id_caja']; }
              elseif (isset($this->id_caja)) { $this->nm_limpa_alfa($this->id_caja); }
              if     (isset($NM_val_form) && isset($NM_val_form['centro_costo'])) { $this->centro_costo = $NM_val_form['centro_costo']; }
              elseif (isset($this->centro_costo)) { $this->nm_limpa_alfa($this->centro_costo); }
              if     (isset($NM_val_form) && isset($NM_val_form['tercero'])) { $this->tercero = $NM_val_form['tercero']; }
              elseif (isset($this->tercero)) { $this->nm_limpa_alfa($this->tercero); }
              if     (isset($NM_val_form) && isset($NM_val_form['prefijo'])) { $this->prefijo = $NM_val_form['prefijo']; }
              elseif (isset($this->prefijo)) { $this->nm_limpa_alfa($this->prefijo); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_tercero'])) { $this->tipo_tercero = $NM_val_form['tipo_tercero']; }
              elseif (isset($this->tipo_tercero)) { $this->nm_limpa_alfa($this->tipo_tercero); }
              if     (isset($NM_val_form) && isset($NM_val_form['serial'])) { $this->serial = $NM_val_form['serial']; }
              elseif (isset($this->serial)) { $this->nm_limpa_alfa($this->serial); }
              if     (isset($NM_val_form) && isset($NM_val_form['observacion'])) { $this->observacion = $NM_val_form['observacion']; }
              elseif (isset($this->observacion)) { $this->nm_limpa_alfa($this->observacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['tot_retefuente'])) { $this->tot_retefuente = $NM_val_form['tot_retefuente']; }
              elseif (isset($this->tot_retefuente)) { $this->nm_limpa_alfa($this->tot_retefuente); }
              if     (isset($NM_val_form) && isset($NM_val_form['tot_reteiva'])) { $this->tot_reteiva = $NM_val_form['tot_reteiva']; }
              elseif (isset($this->tot_reteiva)) { $this->nm_limpa_alfa($this->tot_reteiva); }
              if     (isset($NM_val_form) && isset($NM_val_form['tot_reteica'])) { $this->tot_reteica = $NM_val_form['tot_reteica']; }
              elseif (isset($this->tot_reteica)) { $this->nm_limpa_alfa($this->tot_reteica); }
              if     (isset($NM_val_form) && isset($NM_val_form['tot_desc'])) { $this->tot_desc = $NM_val_form['tot_desc']; }
              elseif (isset($this->tot_desc)) { $this->nm_limpa_alfa($this->tot_desc); }
              if     (isset($NM_val_form) && isset($NM_val_form['tot_abono'])) { $this->tot_abono = $NM_val_form['tot_abono']; }
              elseif (isset($this->tot_abono)) { $this->nm_limpa_alfa($this->tot_abono); }
              if     (isset($NM_val_form) && isset($NM_val_form['total'])) { $this->total = $NM_val_form['total']; }
              elseif (isset($this->total)) { $this->nm_limpa_alfa($this->total); }
              if     (isset($NM_val_form) && isset($NM_val_form['tot_saldo'])) { $this->tot_saldo = $NM_val_form['tot_saldo']; }
              elseif (isset($this->tot_saldo)) { $this->nm_limpa_alfa($this->tot_saldo); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_cuenta'])) { $this->tipo_cuenta = $NM_val_form['tipo_cuenta']; }
              elseif (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
              if     (isset($NM_val_form) && isset($NM_val_form['caja_detalle'])) { $this->caja_detalle = $NM_val_form['caja_detalle']; }
              elseif (isset($this->caja_detalle)) { $this->nm_limpa_alfa($this->caja_detalle); }
              if     (isset($NM_val_form) && isset($NM_val_form['caja_pagos'])) { $this->caja_pagos = $NM_val_form['caja_pagos']; }
              elseif (isset($this->caja_pagos)) { $this->nm_limpa_alfa($this->caja_pagos); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha', 'centro_costo', 'prefijo', 'serial', 'tipo_tercero', 'tercero', 'tipo_cuenta', 'observacion', 'pagar', 'caja_detalle', 'tot_retefuente', 'tot_reteiva', 'tot_reteica', 'tot_desc', 'tot_abono', 'total', 'tot_saldo', 'caja_pagos'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_caja, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_io_caja_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf) VALUES (#$this->fecha#, $this->centro_costo, $this->tercero, $this->valor, $this->mov_inventario, '$this->prefijo', $this->documento, $this->movimiento, $this->estado, $this->tipo_tercero, '$this->serial', '$this->usuario', '$this->observacion', $this->tot_retefuente, $this->tot_reteiva, $this->tot_reteica, $this->tot_desc, $this->tot_abono, $this->total, $this->tot_saldo, $this->tipo_cuenta, $this->tot_gmf)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->centro_costo, $this->tercero, $this->valor, $this->mov_inventario, '$this->prefijo', $this->documento, $this->movimiento, $this->estado, $this->tipo_tercero, '$this->serial', '$this->usuario', '$this->observacion', $this->tot_retefuente, $this->tot_reteiva, $this->tot_reteica, $this->tot_desc, $this->tot_abono, $this->total, $this->tot_saldo, $this->tipo_cuenta, $this->tot_gmf)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->centro_costo, $this->tercero, $this->valor, $this->mov_inventario, '$this->prefijo', $this->documento, $this->movimiento, $this->estado, $this->tipo_tercero, '$this->serial', '$this->usuario', '$this->observacion', $this->tot_retefuente, $this->tot_reteiva, $this->tot_reteica, $this->tot_desc, $this->tot_abono, $this->total, $this->tot_saldo, $this->tipo_cuenta, $this->tot_gmf)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->centro_costo, $this->tercero, $this->valor, $this->mov_inventario, '$this->prefijo', $this->documento, $this->movimiento, $this->estado, $this->tipo_tercero, '$this->serial', '$this->usuario', '$this->observacion', $this->tot_retefuente, $this->tot_reteiva, $this->tot_reteica, $this->tot_desc, $this->tot_abono, $this->total, $this->tot_saldo, $this->tipo_cuenta, $this->tot_gmf)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf) VALUES (" . $NM_seq_auto . "EXTEND('$this->fecha', YEAR TO FRACTION), $this->centro_costo, $this->tercero, $this->valor, $this->mov_inventario, '$this->prefijo', $this->documento, $this->movimiento, $this->estado, $this->tipo_tercero, '$this->serial', '$this->usuario', '$this->observacion', $this->tot_retefuente, $this->tot_reteiva, $this->tot_reteica, $this->tot_desc, $this->tot_abono, $this->total, $this->tot_saldo, $this->tipo_cuenta, $this->tot_gmf)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->centro_costo, $this->tercero, $this->valor, $this->mov_inventario, '$this->prefijo', $this->documento, $this->movimiento, $this->estado, $this->tipo_tercero, '$this->serial', '$this->usuario', '$this->observacion', $this->tot_retefuente, $this->tot_reteiva, $this->tot_reteica, $this->tot_desc, $this->tot_abono, $this->total, $this->tot_saldo, $this->tipo_cuenta, $this->tot_gmf)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf) VALUES (" . $NM_seq_auto . "" . $this->Ini->date_delim . $this->fecha . $this->Ini->date_delim1 . ", $this->centro_costo, $this->tercero, $this->valor, $this->mov_inventario, '$this->prefijo', $this->documento, $this->movimiento, $this->estado, $this->tipo_tercero, '$this->serial', '$this->usuario', '$this->observacion', $this->tot_retefuente, $this->tot_reteiva, $this->tot_reteica, $this->tot_desc, $this->tot_abono, $this->total, $this->tot_saldo, $this->tipo_cuenta, $this->tot_gmf)"; 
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
                              form_io_caja_mob_pack_ajax_response();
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
                          form_io_caja_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_caja =  $rsy->fields[0];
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
                  $this->id_caja = $rsy->fields[0];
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
                  $this->id_caja = $rsy->fields[0];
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
                  $this->id_caja = $rsy->fields[0];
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
                  $this->id_caja = $rsy->fields[0];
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
                  $this->id_caja = $rsy->fields[0];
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
                  $this->id_caja = $rsy->fields[0];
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
                  $this->id_caja = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['btn_finalizar'] = "on";
              $this->nmgp_botoes['btn_imprimir'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_caja = substr($this->Db->qstr($this->id_caja), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_caja = " . $this->id_caja . "";
              $this->form_io_caja_detalle_mob->ini_controle();
              if ($this->form_io_caja_detalle_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_caja = " . $this->id_caja . "";
              $this->form_io_caja_pagos_mob->ini_controle();
              if ($this->form_io_caja_pagos_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_caja = $this->id_caja "); 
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
                          form_io_caja_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']);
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(",", ".");
   }
      $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                          if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_io_caja') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['parms'] = "id_caja?#?$this->id_caja?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_caja = substr($this->Db->qstr($this->id_caja), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_caja)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_caja) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = trim("id_caja = " . $_SESSION['id_caja'] . "");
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_io_caja_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'] = $qt_geral_reg_form_io_caja_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_caja))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_caja < $this->id_caja "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_caja < $this->id_caja "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_caja < $this->id_caja "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_caja < $this->id_caja "; 
              }
              else  
              {
                  $Key_Where = "id_caja < $this->id_caja "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_io_caja_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] > $qt_geral_reg_form_io_caja_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = $qt_geral_reg_form_io_caja_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = $qt_geral_reg_form_io_caja_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_io_caja_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_caja, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_caja, convert(char(23),fecha,121), centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_caja, fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_caja, EXTEND(fecha, YEAR TO FRACTION), centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_caja, fecha, centro_costo, tercero, valor, mov_inventario, prefijo, documento, movimiento, estado, tipo_tercero, serial, usuario, observacion, tot_retefuente, tot_reteiva, tot_reteica, tot_desc, tot_abono, total, tot_saldo, tipo_cuenta, tot_gmf from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "id_caja = " . $_SESSION['id_caja'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "id_caja = $this->id_caja"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "id_caja = $this->id_caja"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "id_caja = $this->id_caja"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "id_caja = $this->id_caja"; 
                  }  
                  else  
                  {
                     $aWhere[] = "id_caja = $this->id_caja"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_caja";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['btn_finalizar'] = $this->nmgp_botoes['btn_finalizar'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['btn_imprimir'] = $this->nmgp_botoes['btn_imprimir'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes['update'] = "off";
              $this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes['delete'] = "off";
              return; 
          } 
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_nfnd_extr'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          if ($this->nmgp_opcao != "novo") 
          { 
              $this->id_caja = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_caja'] = $this->id_caja;
              $this->fecha = $rs->fields[1] ; 
              if (substr($this->fecha, 10, 1) == "-") 
              { 
                 $this->fecha = substr($this->fecha, 0, 10) . " " . substr($this->fecha, 11);
              } 
              if (substr($this->fecha, 13, 1) == ".") 
              { 
                 $this->fecha = substr($this->fecha, 0, 13) . ":" . substr($this->fecha, 14, 2) . ":" . substr($this->fecha, 17);
              } 
              $this->nmgp_dados_select['fecha'] = $this->fecha;
              $this->centro_costo = $rs->fields[2] ; 
              $this->nmgp_dados_select['centro_costo'] = $this->centro_costo;
              $this->tercero = $rs->fields[3] ; 
              $this->nmgp_dados_select['tercero'] = $this->tercero;
              $this->valor = trim($rs->fields[4]) ; 
              $this->nmgp_dados_select['valor'] = $this->valor;
              $this->mov_inventario = $rs->fields[5] ; 
              $this->nmgp_dados_select['mov_inventario'] = $this->mov_inventario;
              $this->prefijo = $rs->fields[6] ; 
              $this->nmgp_dados_select['prefijo'] = $this->prefijo;
              $this->documento = $rs->fields[7] ; 
              $this->nmgp_dados_select['documento'] = $this->documento;
              $this->movimiento = $rs->fields[8] ; 
              $this->nmgp_dados_select['movimiento'] = $this->movimiento;
              $this->estado = $rs->fields[9] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->tipo_tercero = $rs->fields[10] ; 
              $this->nmgp_dados_select['tipo_tercero'] = $this->tipo_tercero;
              $this->serial = $rs->fields[11] ; 
              $this->nmgp_dados_select['serial'] = $this->serial;
              $this->usuario = $rs->fields[12] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->observacion = $rs->fields[13] ; 
              $this->nmgp_dados_select['observacion'] = $this->observacion;
              $this->tot_retefuente = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['tot_retefuente'] = $this->tot_retefuente;
              $this->tot_reteiva = trim($rs->fields[15]) ; 
              $this->nmgp_dados_select['tot_reteiva'] = $this->tot_reteiva;
              $this->tot_reteica = trim($rs->fields[16]) ; 
              $this->nmgp_dados_select['tot_reteica'] = $this->tot_reteica;
              $this->tot_desc = trim($rs->fields[17]) ; 
              $this->nmgp_dados_select['tot_desc'] = $this->tot_desc;
              $this->tot_abono = trim($rs->fields[18]) ; 
              $this->nmgp_dados_select['tot_abono'] = $this->tot_abono;
              $this->total = trim($rs->fields[19]) ; 
              $this->nmgp_dados_select['total'] = $this->total;
              $this->tot_saldo = trim($rs->fields[20]) ; 
              $this->nmgp_dados_select['tot_saldo'] = $this->tot_saldo;
              $this->tipo_cuenta = $rs->fields[21] ; 
              $this->nmgp_dados_select['tipo_cuenta'] = $this->tipo_cuenta;
              $this->tot_gmf = trim($rs->fields[22]) ; 
              $this->nmgp_dados_select['tot_gmf'] = $this->tot_gmf;
              $this->caja_detalle = $rs->fields[23] ; 
              $this->nmgp_dados_select['caja_detalle'] = $this->caja_detalle;
              $this->caja_pagos = $rs->fields[24] ; 
              $this->nmgp_dados_select['caja_pagos'] = $this->caja_pagos;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_caja = (string)$this->id_caja; 
              $this->centro_costo = (string)$this->centro_costo; 
              $this->tercero = (string)$this->tercero; 
              $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
              $this->valor = (string)$this->valor; 
              $this->mov_inventario = (string)$this->mov_inventario; 
              $this->documento = (string)$this->documento; 
              $this->movimiento = (string)$this->movimiento; 
              $this->estado = (string)$this->estado; 
              $this->tipo_tercero = (string)$this->tipo_tercero; 
              $this->tot_retefuente = (strpos(strtolower($this->tot_retefuente), "e")) ? (float)$this->tot_retefuente : $this->tot_retefuente; 
              $this->tot_retefuente = (string)$this->tot_retefuente; 
              $this->tot_reteiva = (strpos(strtolower($this->tot_reteiva), "e")) ? (float)$this->tot_reteiva : $this->tot_reteiva; 
              $this->tot_reteiva = (string)$this->tot_reteiva; 
              $this->tot_reteica = (strpos(strtolower($this->tot_reteica), "e")) ? (float)$this->tot_reteica : $this->tot_reteica; 
              $this->tot_reteica = (string)$this->tot_reteica; 
              $this->tot_desc = (strpos(strtolower($this->tot_desc), "e")) ? (float)$this->tot_desc : $this->tot_desc; 
              $this->tot_desc = (string)$this->tot_desc; 
              $this->tot_abono = (strpos(strtolower($this->tot_abono), "e")) ? (float)$this->tot_abono : $this->tot_abono; 
              $this->tot_abono = (string)$this->tot_abono; 
              $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
              $this->total = (string)$this->total; 
              $this->tot_saldo = (strpos(strtolower($this->tot_saldo), "e")) ? (float)$this->tot_saldo : $this->tot_saldo; 
              $this->tot_saldo = (string)$this->tot_saldo; 
              $this->tipo_cuenta = (string)$this->tipo_cuenta; 
              $this->tot_gmf = (strpos(strtolower($this->tot_gmf), "e")) ? (float)$this->tot_gmf : $this->tot_gmf; 
              $this->tot_gmf = (string)$this->tot_gmf; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['parms'] = "id_caja?#?$this->id_caja?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] < $qt_geral_reg_form_io_caja_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao']   = '';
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
              $this->id_caja = "";  
              $this->nmgp_dados_form["id_caja"] = $this->id_caja;
              $this->fecha =  date('Y') . "-" . date('m')  . "-" . date('d') . " " . date('H') . ":" . date('i') . ":" . date('s');
              $this->fecha_hora =  date('Y') . "-" . date('m')  . "-" . date('d') . " " . date('H') . ":" . date('i') . ":" . date('s');
              $this->nmgp_dados_form["fecha"] = $this->fecha;
              $this->centro_costo = "" . $_SESSION['sqlcc'] . "";  
              $this->nmgp_dados_form["centro_costo"] = $this->centro_costo;
              $this->tercero = "";  
              $this->nmgp_dados_form["tercero"] = $this->tercero;
              $this->valor = "";  
              $this->nmgp_dados_form["valor"] = $this->valor;
              $this->mov_inventario = "";  
              $this->nmgp_dados_form["mov_inventario"] = $this->mov_inventario;
              $this->prefijo = "" . $_SESSION['sqlpref'] . "";  
              $this->nmgp_dados_form["prefijo"] = $this->prefijo;
              $this->documento = "";  
              $this->nmgp_dados_form["documento"] = $this->documento;
              $this->movimiento = "9";  
              $this->nmgp_dados_form["movimiento"] = $this->movimiento;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->tipo_tercero = "";  
              $this->nmgp_dados_form["tipo_tercero"] = $this->tipo_tercero;
              $this->serial = "";  
              $this->nmgp_dados_form["serial"] = $this->serial;
              $this->usuario = "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->observacion = "";  
              $this->nmgp_dados_form["observacion"] = $this->observacion;
              $this->tot_retefuente = "";  
              $this->nmgp_dados_form["tot_retefuente"] = $this->tot_retefuente;
              $this->tot_reteiva = "";  
              $this->nmgp_dados_form["tot_reteiva"] = $this->tot_reteiva;
              $this->tot_reteica = "";  
              $this->nmgp_dados_form["tot_reteica"] = $this->tot_reteica;
              $this->tot_desc = "";  
              $this->nmgp_dados_form["tot_desc"] = $this->tot_desc;
              $this->tot_abono = "";  
              $this->nmgp_dados_form["tot_abono"] = $this->tot_abono;
              $this->total = "";  
              $this->nmgp_dados_form["total"] = $this->total;
              $this->tot_saldo = "";  
              $this->nmgp_dados_form["tot_saldo"] = $this->tot_saldo;
              $this->tipo_cuenta = "";  
              $this->nmgp_dados_form["tipo_cuenta"] = $this->tipo_cuenta;
              $this->tot_gmf = "";  
              $this->nmgp_dados_form["tot_gmf"] = $this->tot_gmf;
              $this->caja_detalle = "";  
              $this->nmgp_dados_form["caja_detalle"] = $this->caja_detalle;
              $this->caja_pagos = "";  
              $this->nmgp_dados_form["caja_pagos"] = $this->caja_pagos;
              $this->pagar = "";  
              $this->nmgp_dados_form["pagar"] = $this->pagar;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_parms'] = "variable_caja*scin" . $this->nmgp_dados_form['id_caja'] . "*scoutNM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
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
       $this->SC_log_arr['keys']['id_caja'] =  $this->id_caja;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dados_select'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha'];
           $this->SC_log_arr['fields']['centro_costo']['0'] =  $nmgp_dados_select['centro_costo'];
           $this->SC_log_arr['fields']['tercero']['0'] =  $nmgp_dados_select['tercero'];
           $this->SC_log_arr['fields']['valor']['0'] =  $nmgp_dados_select['valor'];
           $this->SC_log_arr['fields']['mov_inventario']['0'] =  $nmgp_dados_select['mov_inventario'];
           $this->SC_log_arr['fields']['prefijo']['0'] =  $nmgp_dados_select['prefijo'];
           $this->SC_log_arr['fields']['documento']['0'] =  $nmgp_dados_select['documento'];
           $this->SC_log_arr['fields']['movimiento']['0'] =  $nmgp_dados_select['movimiento'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['tipo_tercero']['0'] =  $nmgp_dados_select['tipo_tercero'];
           $this->SC_log_arr['fields']['serial']['0'] =  $nmgp_dados_select['serial'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion'];
           $this->SC_log_arr['fields']['tot_retefuente']['0'] =  $nmgp_dados_select['tot_retefuente'];
           $this->SC_log_arr['fields']['tot_reteiva']['0'] =  $nmgp_dados_select['tot_reteiva'];
           $this->SC_log_arr['fields']['tot_reteica']['0'] =  $nmgp_dados_select['tot_reteica'];
           $this->SC_log_arr['fields']['tot_desc']['0'] =  $nmgp_dados_select['tot_desc'];
           $this->SC_log_arr['fields']['tot_abono']['0'] =  $nmgp_dados_select['tot_abono'];
           $this->SC_log_arr['fields']['total']['0'] =  $nmgp_dados_select['total'];
           $this->SC_log_arr['fields']['tot_saldo']['0'] =  $nmgp_dados_select['tot_saldo'];
           $this->SC_log_arr['fields']['tipo_cuenta']['0'] =  $nmgp_dados_select['tipo_cuenta'];
           $this->SC_log_arr['fields']['tot_gmf']['0'] =  $nmgp_dados_select['tot_gmf'];
           $this->SC_log_arr['fields']['caja_detalle']['0'] =  $nmgp_dados_select['caja_detalle'];
           $this->SC_log_arr['fields']['caja_pagos']['0'] =  $nmgp_dados_select['caja_pagos'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha;
       $this->SC_log_arr['fields']['centro_costo']['1'] =  $this->centro_costo;
       $this->SC_log_arr['fields']['tercero']['1'] =  $this->tercero;
       $this->SC_log_arr['fields']['valor']['1'] =  $this->valor;
       $this->SC_log_arr['fields']['mov_inventario']['1'] =  $this->mov_inventario;
       $this->SC_log_arr['fields']['prefijo']['1'] =  $this->prefijo;
       $this->SC_log_arr['fields']['documento']['1'] =  $this->documento;
       $this->SC_log_arr['fields']['movimiento']['1'] =  $this->movimiento;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['tipo_tercero']['1'] =  $this->tipo_tercero;
       $this->SC_log_arr['fields']['serial']['1'] =  $this->serial;
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion;
       $this->SC_log_arr['fields']['tot_retefuente']['1'] =  $this->tot_retefuente;
       $this->SC_log_arr['fields']['tot_reteiva']['1'] =  $this->tot_reteiva;
       $this->SC_log_arr['fields']['tot_reteica']['1'] =  $this->tot_reteica;
       $this->SC_log_arr['fields']['tot_desc']['1'] =  $this->tot_desc;
       $this->SC_log_arr['fields']['tot_abono']['1'] =  $this->tot_abono;
       $this->SC_log_arr['fields']['total']['1'] =  $this->total;
       $this->SC_log_arr['fields']['tot_saldo']['1'] =  $this->tot_saldo;
       $this->SC_log_arr['fields']['tipo_cuenta']['1'] =  $this->tipo_cuenta;
       $this->SC_log_arr['fields']['tot_gmf']['1'] =  $this->tot_gmf;
       $this->SC_log_arr['fields']['caja_detalle']['1'] =  $this->caja_detalle;
       $this->SC_log_arr['fields']['caja_pagos']['1'] =  $this->caja_pagos;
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
   function NM_gera_nav_page() 
   {
       $this->SC_nav_page = "";
       $Arr_result        = array();
       $Ind_result        = 0;
       $Reg_Page   = 1;
       $Max_link   = 5;
       $Mid_link   = ceil($Max_link / 2);
       $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function guardar_movimiento_banco($valor_in, $valor_iva, $tipo_mov, $tarjeta, $fact, $doc, $id_clientes, $otro_det)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($this->sc_temp_concepto)) {$this->sc_temp_concepto = (isset($_SESSION['concepto'])) ? $_SESSION['concepto'] : "";}
if (!isset($this->sc_temp_datos)) {$this->sc_temp_datos = (isset($_SESSION['datos'])) ? $_SESSION['datos'] : "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
                                                                                                                         
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
$momento_actual = date("Y-m-d H:i:s");

 
      $nm_select = "SELECT id FROM terceros WHERE idtipo=$id_clientes and tipo=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->data_tercero = array();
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
                      $this->data_tercero[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->data_tercero = false;
          $this->data_tercero_erro = $this->Db->ErrorMsg();
      } 
;
$tercero_id = (!empty($this->data_tercero )) ? $this->data_tercero[0][0] : 0 ;

$valor_siniva = $valor_in-$valor_iva;

 
      $nm_select = "select nombre from tipos_movimiento where id_mov=$tipo_mov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmov = array();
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
                      $this->dsmov[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dstercero[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dstarjeta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstarjeta = false;
          $this->dstarjeta_erro = $this->Db->ErrorMsg();
      } 
;

$t_cuenta=$this->dstarjeta[0][0];

 
      $nm_select = "SELECT id FROM terceros WHERE idtipo = (SELECT banco FROM cuentas_bancarias WHERE id_cuenta = $t_cuenta) and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->banco_id = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->banco_id[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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


$this->sc_temp_datos[0]=$valor_in;
$this->sc_temp_datos[1]=($valor_siniva*($tasa/100))*-1; 
$this->sc_temp_datos[2]=($valor_siniva*($fuente/100))*-1;
$this->sc_temp_datos[3]=($valor_siniva*($ica/100))*-1;
$this->sc_temp_datos[4]=($valor_iva*($iva/100))*-1;

$this->sc_temp_concepto[0]="CONSIGNACION - ".$otro_det;
$this->sc_temp_concepto[1]="COMISION"; 
$this->sc_temp_concepto[2]="RETEFUENTE";
$this->sc_temp_concepto[3]="RETEICA";
$this->sc_temp_concepto[4]="RETEIVA";


for($m=0;$m<5;$m++){
	
	$inser_valor=$this->sc_temp_datos[$m];
	$texto=$this->sc_temp_concepto[$m]." - $fact";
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
		'cod_documento' => "'$fact'"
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_datos)) { $_SESSION['datos'] = $this->sc_temp_datos;}
if (isset($this->sc_temp_concepto)) { $_SESSION['concepto'] = $this->sc_temp_concepto;}
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function guardar_movimiento_caja($id_fact, $valor, $medio_pago, $movimiento, $cod_doc)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                                         
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
$momento_actual=date("Y-m-d H:i:s");

$insert_table  = 'caja';      
$insert_fields = array(   
     'fecha' => "'$momento_actual'",
     'factura' => "'$id_fact'",
	 'usuario' => "'$this->sc_temp_usr_login'",
	 'tipo_mov' => "$movimiento",
	 'valor' => "$valor",
	 'centro_costo' => "'$this->centro_costo'",
	 'medio' => "$medio_pago",
	 'cod_documento' => "'$cod_doc'"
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function habilitar_terminar()
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
if(($this->estado  == 1) && ($this->tercero  > 0) && !empty($this->prefijo ) && ($this->centro_costo  > 0) ){
	if(($this->hay_pagos($this->id_caja ) == true )){
		$this->NM_ajax_info['buttonDisplay']['btn_finalizar'] = $this->nmgp_botoes["btn_finalizar"] = "on";;
	}
	$this->NM_ajax_info['buttonDisplay']['btn_imprimir'] = $this->nmgp_botoes["btn_imprimir"] = "off";;
	$this->nmgp_cmp_hidden["pagar"] = "on"; $this->NM_ajax_info['fieldDisplay']['pagar'] = 'on';
	$this->sc_field_readonly("centro_costo", 'on');
	$this->sc_field_readonly("tercero", 'on');
	$this->sc_field_readonly("prefijo", 'on');
	$this->sc_field_readonly("tipo_cuenta", 'on');
}else{
	$this->nmgp_cmp_hidden["pagar"] = "off"; $this->NM_ajax_info['fieldDisplay']['pagar'] = 'off';
	$this->NM_ajax_info['buttonDisplay']['btn_finalizar'] = $this->nmgp_botoes["btn_finalizar"] = "off";;
}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function hay_pagos($param_caja)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
 
      $nm_select = "SELECT count(id_caja) FROM io_caja_pagos WHERE id_caja=$param_caja and monto > 0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pagos = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_pagos[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pagos = false;
          $this->ds_pagos_erro = $this->Db->ErrorMsg();
      } 
;
if($this->ds_pagos[0][0] > 0){
	return true;
}else{
	return false;
}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function prefijo_onChange()
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
$original_prefijo = $this->prefijo;
$original_tercero = $this->tercero;
$original_centro_costo = $this->centro_costo;

 
      $nm_select = "SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo='$this->prefijo' and id_formulario=9"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->mov_inv = array();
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
                      $this->mov_inv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->mov_inv = false;
          $this->mov_inv_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->mov_inv )){
	if($this->mov_inv[0][0] == 19){
		if(!empty($this->tercero )){
			 
      $nm_select = "SELECT tipo, idtipo FROM terceros WHERE id=$this->tercero "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_idter = array();
     if ($this->tercero != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_idter[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_idter = false;
          $this->ds_idter_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			$terceros = $this->ds_idter[0][1];
			 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM factura_caja WHERE (centrocost=$this->centro_costo  and tipo_venta=2 and (saldo_credito > 0) and cliente = $terceros)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM factura_caja WHERE (centrocost=$this->centro_costo  and tipo_venta=2 and (saldo_credito > 0) and cliente = $terceros)"; 
      }
      else
      { 
          $nm_select = "SELECT * FROM factura_caja WHERE (centrocost=$this->centro_costo  and tipo_venta=2 and (saldo_credito > 0) and cliente = $terceros)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fac_pendientes = array();
     if ($this->centro_costo != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[14] = str_replace(',', '.', $rx->fields[14]);
                 $rx->fields[15] = str_replace(',', '.', $rx->fields[15]);
                 $rx->fields[16] = str_replace(',', '.', $rx->fields[16]);
                 $rx->fields[17] = str_replace(',', '.', $rx->fields[17]);
                 $rx->fields[18] = str_replace(',', '.', $rx->fields[18]);
                 $rx->fields[20] = str_replace(',', '.', $rx->fields[20]);
                 $rx->fields[21] = str_replace(',', '.', $rx->fields[21]);
                 $rx->fields[22] = str_replace(',', '.', $rx->fields[22]);
                 $rx->fields[23] = str_replace(',', '.', $rx->fields[23]);
                 $rx->fields[25] = str_replace(',', '.', $rx->fields[25]);
                 $rx->fields[26] = str_replace(',', '.', $rx->fields[26]);
                 $rx->fields[27] = str_replace(',', '.', $rx->fields[27]);
                 $rx->fields[28] = str_replace(',', '.', $rx->fields[28]);
                 $rx->fields[29] = str_replace(',', '.', $rx->fields[29]);
                 $rx->fields[30] = str_replace(',', '.', $rx->fields[30]);
                 $rx->fields[31] = str_replace(',', '.', $rx->fields[31]);
                 $rx->fields[32] = str_replace(',', '.', $rx->fields[32]);
                 $rx->fields[33] = str_replace(',', '.', $rx->fields[33]);
                 $rx->fields[34] = str_replace(',', '.', $rx->fields[34]);
                 $rx->fields[35] = str_replace(',', '.', $rx->fields[35]);
                 $rx->fields[36] = str_replace(',', '.', $rx->fields[36]);
                 $rx->fields[37] = str_replace(',', '.', $rx->fields[37]);
                 $rx->fields[38] = str_replace(',', '.', $rx->fields[38]);
                 $rx->fields[39] = str_replace(',', '.', $rx->fields[39]);
                 $rx->fields[40] = str_replace(',', '.', $rx->fields[40]);
                 $rx->fields[41] = str_replace(',', '.', $rx->fields[41]);
                 $rx->fields[42] = str_replace(',', '.', $rx->fields[42]);
                 $rx->fields[43] = str_replace(',', '.', $rx->fields[43]);
                 $rx->fields[44] = str_replace(',', '.', $rx->fields[44]);
                 $rx->fields[46] = str_replace(',', '.', $rx->fields[46]);
                 $rx->fields[48] = str_replace(',', '.', $rx->fields[48]);
                 $rx->fields[49] = str_replace(',', '.', $rx->fields[49]);
                 $rx->fields[50] = str_replace(',', '.', $rx->fields[50]);
                 $rx->fields[53] = str_replace(',', '.', $rx->fields[53]);
                 $rx->fields[54] = str_replace(',', '.', $rx->fields[54]);
                 $rx->fields[55] = str_replace(',', '.', $rx->fields[55]);
                 $rx->fields[56] = str_replace(',', '.', $rx->fields[56]);
                 $rx->fields[57] = str_replace(',', '.', $rx->fields[57]);
                 $rx->fields[58] = str_replace(',', '.', $rx->fields[58]);
                 $rx->fields[59] = str_replace(',', '.', $rx->fields[59]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 $rx->fields[14] = (strpos(strtolower($rx->fields[14]), "e")) ? (float)$rx->fields[14] : $rx->fields[14];
                 $rx->fields[14] = (string)$rx->fields[14];
                 $rx->fields[15] = (strpos(strtolower($rx->fields[15]), "e")) ? (float)$rx->fields[15] : $rx->fields[15];
                 $rx->fields[15] = (string)$rx->fields[15];
                 $rx->fields[16] = (strpos(strtolower($rx->fields[16]), "e")) ? (float)$rx->fields[16] : $rx->fields[16];
                 $rx->fields[16] = (string)$rx->fields[16];
                 $rx->fields[17] = (strpos(strtolower($rx->fields[17]), "e")) ? (float)$rx->fields[17] : $rx->fields[17];
                 $rx->fields[17] = (string)$rx->fields[17];
                 $rx->fields[18] = (strpos(strtolower($rx->fields[18]), "e")) ? (float)$rx->fields[18] : $rx->fields[18];
                 $rx->fields[18] = (string)$rx->fields[18];
                 $rx->fields[20] = (strpos(strtolower($rx->fields[20]), "e")) ? (float)$rx->fields[20] : $rx->fields[20];
                 $rx->fields[20] = (string)$rx->fields[20];
                 $rx->fields[21] = (strpos(strtolower($rx->fields[21]), "e")) ? (float)$rx->fields[21] : $rx->fields[21];
                 $rx->fields[21] = (string)$rx->fields[21];
                 $rx->fields[22] = (strpos(strtolower($rx->fields[22]), "e")) ? (float)$rx->fields[22] : $rx->fields[22];
                 $rx->fields[22] = (string)$rx->fields[22];
                 $rx->fields[23] = (strpos(strtolower($rx->fields[23]), "e")) ? (float)$rx->fields[23] : $rx->fields[23];
                 $rx->fields[23] = (string)$rx->fields[23];
                 $rx->fields[25] = (strpos(strtolower($rx->fields[25]), "e")) ? (float)$rx->fields[25] : $rx->fields[25];
                 $rx->fields[25] = (string)$rx->fields[25];
                 $rx->fields[26] = (strpos(strtolower($rx->fields[26]), "e")) ? (float)$rx->fields[26] : $rx->fields[26];
                 $rx->fields[26] = (string)$rx->fields[26];
                 $rx->fields[27] = (strpos(strtolower($rx->fields[27]), "e")) ? (float)$rx->fields[27] : $rx->fields[27];
                 $rx->fields[27] = (string)$rx->fields[27];
                 $rx->fields[28] = (strpos(strtolower($rx->fields[28]), "e")) ? (float)$rx->fields[28] : $rx->fields[28];
                 $rx->fields[28] = (string)$rx->fields[28];
                 $rx->fields[29] = (strpos(strtolower($rx->fields[29]), "e")) ? (float)$rx->fields[29] : $rx->fields[29];
                 $rx->fields[29] = (string)$rx->fields[29];
                 $rx->fields[30] = (strpos(strtolower($rx->fields[30]), "e")) ? (float)$rx->fields[30] : $rx->fields[30];
                 $rx->fields[30] = (string)$rx->fields[30];
                 $rx->fields[31] = (strpos(strtolower($rx->fields[31]), "e")) ? (float)$rx->fields[31] : $rx->fields[31];
                 $rx->fields[31] = (string)$rx->fields[31];
                 $rx->fields[32] = (strpos(strtolower($rx->fields[32]), "e")) ? (float)$rx->fields[32] : $rx->fields[32];
                 $rx->fields[32] = (string)$rx->fields[32];
                 $rx->fields[33] = (strpos(strtolower($rx->fields[33]), "e")) ? (float)$rx->fields[33] : $rx->fields[33];
                 $rx->fields[33] = (string)$rx->fields[33];
                 $rx->fields[34] = (strpos(strtolower($rx->fields[34]), "e")) ? (float)$rx->fields[34] : $rx->fields[34];
                 $rx->fields[34] = (string)$rx->fields[34];
                 $rx->fields[35] = (strpos(strtolower($rx->fields[35]), "e")) ? (float)$rx->fields[35] : $rx->fields[35];
                 $rx->fields[35] = (string)$rx->fields[35];
                 $rx->fields[36] = (strpos(strtolower($rx->fields[36]), "e")) ? (float)$rx->fields[36] : $rx->fields[36];
                 $rx->fields[36] = (string)$rx->fields[36];
                 $rx->fields[37] = (strpos(strtolower($rx->fields[37]), "e")) ? (float)$rx->fields[37] : $rx->fields[37];
                 $rx->fields[37] = (string)$rx->fields[37];
                 $rx->fields[38] = (strpos(strtolower($rx->fields[38]), "e")) ? (float)$rx->fields[38] : $rx->fields[38];
                 $rx->fields[38] = (string)$rx->fields[38];
                 $rx->fields[39] = (strpos(strtolower($rx->fields[39]), "e")) ? (float)$rx->fields[39] : $rx->fields[39];
                 $rx->fields[39] = (string)$rx->fields[39];
                 $rx->fields[40] = (strpos(strtolower($rx->fields[40]), "e")) ? (float)$rx->fields[40] : $rx->fields[40];
                 $rx->fields[40] = (string)$rx->fields[40];
                 $rx->fields[41] = (strpos(strtolower($rx->fields[41]), "e")) ? (float)$rx->fields[41] : $rx->fields[41];
                 $rx->fields[41] = (string)$rx->fields[41];
                 $rx->fields[42] = (strpos(strtolower($rx->fields[42]), "e")) ? (float)$rx->fields[42] : $rx->fields[42];
                 $rx->fields[42] = (string)$rx->fields[42];
                 $rx->fields[43] = (strpos(strtolower($rx->fields[43]), "e")) ? (float)$rx->fields[43] : $rx->fields[43];
                 $rx->fields[43] = (string)$rx->fields[43];
                 $rx->fields[44] = (strpos(strtolower($rx->fields[44]), "e")) ? (float)$rx->fields[44] : $rx->fields[44];
                 $rx->fields[44] = (string)$rx->fields[44];
                 $rx->fields[46] = (strpos(strtolower($rx->fields[46]), "e")) ? (float)$rx->fields[46] : $rx->fields[46];
                 $rx->fields[46] = (string)$rx->fields[46];
                 $rx->fields[48] = (strpos(strtolower($rx->fields[48]), "e")) ? (float)$rx->fields[48] : $rx->fields[48];
                 $rx->fields[48] = (string)$rx->fields[48];
                 $rx->fields[49] = (strpos(strtolower($rx->fields[49]), "e")) ? (float)$rx->fields[49] : $rx->fields[49];
                 $rx->fields[49] = (string)$rx->fields[49];
                 $rx->fields[50] = (strpos(strtolower($rx->fields[50]), "e")) ? (float)$rx->fields[50] : $rx->fields[50];
                 $rx->fields[50] = (string)$rx->fields[50];
                 $rx->fields[53] = (strpos(strtolower($rx->fields[53]), "e")) ? (float)$rx->fields[53] : $rx->fields[53];
                 $rx->fields[53] = (string)$rx->fields[53];
                 $rx->fields[54] = (strpos(strtolower($rx->fields[54]), "e")) ? (float)$rx->fields[54] : $rx->fields[54];
                 $rx->fields[54] = (string)$rx->fields[54];
                 $rx->fields[55] = (strpos(strtolower($rx->fields[55]), "e")) ? (float)$rx->fields[55] : $rx->fields[55];
                 $rx->fields[55] = (string)$rx->fields[55];
                 $rx->fields[56] = (strpos(strtolower($rx->fields[56]), "e")) ? (float)$rx->fields[56] : $rx->fields[56];
                 $rx->fields[56] = (string)$rx->fields[56];
                 $rx->fields[57] = (strpos(strtolower($rx->fields[57]), "e")) ? (float)$rx->fields[57] : $rx->fields[57];
                 $rx->fields[57] = (string)$rx->fields[57];
                 $rx->fields[58] = (strpos(strtolower($rx->fields[58]), "e")) ? (float)$rx->fields[58] : $rx->fields[58];
                 $rx->fields[58] = (string)$rx->fields[58];
                 $rx->fields[59] = (strpos(strtolower($rx->fields[59]), "e")) ? (float)$rx->fields[59] : $rx->fields[59];
                 $rx->fields[59] = (string)$rx->fields[59];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->fac_pendientes[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fac_pendientes = false;
          $this->fac_pendientes_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			if(!empty($this->fac_pendientes )){
				
     $nm_select ="DELETE FROM io_caja_detalle WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				foreach($this->fac_pendientes  as $fact){
					$obj_ingreso = [
						"id_caja" => $this->id_caja ,
						"documento" => $fact[0],
						"saldo_pendiente" => $fact[46]
					];
					$sql = "INSERT INTO io_caja_detalle(".implode(",",array_keys($obj_ingreso)).") VALUES(".implode(",",array_values($obj_ingreso)).")";
					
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}
			}else{
				$this->sc_ajax_message("El tercero no presenta deudas registradas en este centro de costos", "ERROR");
			}	
		}else{
			$this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';		
		}
	}else{
		
     $nm_select ="DELETE FROM io_caja_detalle WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
}else{
	
     $nm_select ="DELETE FROM io_caja_detalle WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}


$modificado_prefijo = $this->prefijo;
$modificado_tercero = $this->tercero;
$modificado_centro_costo = $this->centro_costo;
$this->nm_formatar_campos('prefijo', 'tercero', 'centro_costo');
if ($original_prefijo !== $modificado_prefijo || isset($this->nmgp_cmp_readonly['prefijo']) || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo))
{
    $this->ajax_return_values_prefijo(true);
}
if ($original_tercero !== $modificado_tercero || isset($this->nmgp_cmp_readonly['tercero']) || (isset($bFlagRead_tercero) && $bFlagRead_tercero))
{
    $this->ajax_return_values_tercero(true);
}
if ($original_centro_costo !== $modificado_centro_costo || isset($this->nmgp_cmp_readonly['centro_costo']) || (isset($bFlagRead_centro_costo) && $bFlagRead_centro_costo))
{
    $this->ajax_return_values_centro_costo(true);
}
form_io_caja_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function tablas_tercero($tipo_tercero)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
if($this->tipo_tercero == 1){
	$tablas = [
		"facturas" => "factura_caja",
		"detalles" => "factura_detalle_caja",
		"movimientos" => "mov_cliente",
	];
}else{
	$tablas = [
		"facturas" => "_tmp_orden_compra",
		"detalles" => "_tmp_detalle_orden_compra",
		"movimientos" => "mov_proveedor"
	];
}

return $tablas;

$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function tercero_onChange()
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
$original_tercero = $this->tercero;
$original_tipo_tercero = $this->tipo_tercero;
$original_tipo_cuenta = $this->tipo_cuenta;
$original_prefijo = $this->prefijo;
$original_centro_costo = $this->centro_costo;

 
      $nm_select = "SELECT tipo,idtipo FROM terceros WHERE id=$this->tercero "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
     if ($this->tercero != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_tipo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo = false;
          $this->ds_tipo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty($this->ds_tipo )){
	$this->tipo_tercero  = $this->ds_tipo[0][0];
	$terceros = $this->ds_tipo[0][1];
}
if($this->tipo_tercero  == 1){
	 
      $nm_select = "SELECT tipocuenta FROM clientes WHERE id_cliente=".$this->ds_tipo[0][1] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tipo_cuentas = array();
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
                      $this->tipo_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tipo_cuentas = false;
          $this->tipo_cuentas_erro = $this->Db->ErrorMsg();
      } 
;		
}else{
	 
      $nm_select = "SELECT tipo_cuenta_compra FROM proveedores WHERE idproveedores=".$this->ds_tipo[0][1] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->tipo_cuentas = array();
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
                      $this->tipo_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->tipo_cuentas = false;
          $this->tipo_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
}
if(!empty($this->tipo_cuentas )){
	$this->tipo_cuenta  = $this->tipo_cuentas[0][0];
}else{
	$this->sc_ajax_message("El tercero no tiene un tipo de cuenta asignado", "ERROR:");
}

if(!empty($this->prefijo )){
	 
      $nm_select = "SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo='$this->prefijo' and id_formulario=9"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->mov_inv = array();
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
                      $this->mov_inv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->mov_inv = false;
          $this->mov_inv_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->mov_inv )){
		if($this->mov_inv[0][0] == 19){
			 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT * FROM factura_caja WHERE (centrocost=$this->centro_costo  and tipo_venta=2 and (saldo_credito > 0) and cliente = $terceros)"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT * FROM factura_caja WHERE (centrocost=$this->centro_costo  and tipo_venta=2 and (saldo_credito > 0) and cliente = $terceros)"; 
      }
      else
      { 
          $nm_select = "SELECT * FROM factura_caja WHERE (centrocost=$this->centro_costo  and tipo_venta=2 and (saldo_credito > 0) and cliente = $terceros)"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fac_pendientes = array();
     if ($this->centro_costo != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[14] = str_replace(',', '.', $rx->fields[14]);
                 $rx->fields[15] = str_replace(',', '.', $rx->fields[15]);
                 $rx->fields[16] = str_replace(',', '.', $rx->fields[16]);
                 $rx->fields[17] = str_replace(',', '.', $rx->fields[17]);
                 $rx->fields[18] = str_replace(',', '.', $rx->fields[18]);
                 $rx->fields[20] = str_replace(',', '.', $rx->fields[20]);
                 $rx->fields[21] = str_replace(',', '.', $rx->fields[21]);
                 $rx->fields[22] = str_replace(',', '.', $rx->fields[22]);
                 $rx->fields[23] = str_replace(',', '.', $rx->fields[23]);
                 $rx->fields[25] = str_replace(',', '.', $rx->fields[25]);
                 $rx->fields[26] = str_replace(',', '.', $rx->fields[26]);
                 $rx->fields[27] = str_replace(',', '.', $rx->fields[27]);
                 $rx->fields[28] = str_replace(',', '.', $rx->fields[28]);
                 $rx->fields[29] = str_replace(',', '.', $rx->fields[29]);
                 $rx->fields[30] = str_replace(',', '.', $rx->fields[30]);
                 $rx->fields[31] = str_replace(',', '.', $rx->fields[31]);
                 $rx->fields[32] = str_replace(',', '.', $rx->fields[32]);
                 $rx->fields[33] = str_replace(',', '.', $rx->fields[33]);
                 $rx->fields[34] = str_replace(',', '.', $rx->fields[34]);
                 $rx->fields[35] = str_replace(',', '.', $rx->fields[35]);
                 $rx->fields[36] = str_replace(',', '.', $rx->fields[36]);
                 $rx->fields[37] = str_replace(',', '.', $rx->fields[37]);
                 $rx->fields[38] = str_replace(',', '.', $rx->fields[38]);
                 $rx->fields[39] = str_replace(',', '.', $rx->fields[39]);
                 $rx->fields[40] = str_replace(',', '.', $rx->fields[40]);
                 $rx->fields[41] = str_replace(',', '.', $rx->fields[41]);
                 $rx->fields[42] = str_replace(',', '.', $rx->fields[42]);
                 $rx->fields[43] = str_replace(',', '.', $rx->fields[43]);
                 $rx->fields[44] = str_replace(',', '.', $rx->fields[44]);
                 $rx->fields[46] = str_replace(',', '.', $rx->fields[46]);
                 $rx->fields[48] = str_replace(',', '.', $rx->fields[48]);
                 $rx->fields[49] = str_replace(',', '.', $rx->fields[49]);
                 $rx->fields[50] = str_replace(',', '.', $rx->fields[50]);
                 $rx->fields[53] = str_replace(',', '.', $rx->fields[53]);
                 $rx->fields[54] = str_replace(',', '.', $rx->fields[54]);
                 $rx->fields[55] = str_replace(',', '.', $rx->fields[55]);
                 $rx->fields[56] = str_replace(',', '.', $rx->fields[56]);
                 $rx->fields[57] = str_replace(',', '.', $rx->fields[57]);
                 $rx->fields[58] = str_replace(',', '.', $rx->fields[58]);
                 $rx->fields[59] = str_replace(',', '.', $rx->fields[59]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 $rx->fields[14] = (strpos(strtolower($rx->fields[14]), "e")) ? (float)$rx->fields[14] : $rx->fields[14];
                 $rx->fields[14] = (string)$rx->fields[14];
                 $rx->fields[15] = (strpos(strtolower($rx->fields[15]), "e")) ? (float)$rx->fields[15] : $rx->fields[15];
                 $rx->fields[15] = (string)$rx->fields[15];
                 $rx->fields[16] = (strpos(strtolower($rx->fields[16]), "e")) ? (float)$rx->fields[16] : $rx->fields[16];
                 $rx->fields[16] = (string)$rx->fields[16];
                 $rx->fields[17] = (strpos(strtolower($rx->fields[17]), "e")) ? (float)$rx->fields[17] : $rx->fields[17];
                 $rx->fields[17] = (string)$rx->fields[17];
                 $rx->fields[18] = (strpos(strtolower($rx->fields[18]), "e")) ? (float)$rx->fields[18] : $rx->fields[18];
                 $rx->fields[18] = (string)$rx->fields[18];
                 $rx->fields[20] = (strpos(strtolower($rx->fields[20]), "e")) ? (float)$rx->fields[20] : $rx->fields[20];
                 $rx->fields[20] = (string)$rx->fields[20];
                 $rx->fields[21] = (strpos(strtolower($rx->fields[21]), "e")) ? (float)$rx->fields[21] : $rx->fields[21];
                 $rx->fields[21] = (string)$rx->fields[21];
                 $rx->fields[22] = (strpos(strtolower($rx->fields[22]), "e")) ? (float)$rx->fields[22] : $rx->fields[22];
                 $rx->fields[22] = (string)$rx->fields[22];
                 $rx->fields[23] = (strpos(strtolower($rx->fields[23]), "e")) ? (float)$rx->fields[23] : $rx->fields[23];
                 $rx->fields[23] = (string)$rx->fields[23];
                 $rx->fields[25] = (strpos(strtolower($rx->fields[25]), "e")) ? (float)$rx->fields[25] : $rx->fields[25];
                 $rx->fields[25] = (string)$rx->fields[25];
                 $rx->fields[26] = (strpos(strtolower($rx->fields[26]), "e")) ? (float)$rx->fields[26] : $rx->fields[26];
                 $rx->fields[26] = (string)$rx->fields[26];
                 $rx->fields[27] = (strpos(strtolower($rx->fields[27]), "e")) ? (float)$rx->fields[27] : $rx->fields[27];
                 $rx->fields[27] = (string)$rx->fields[27];
                 $rx->fields[28] = (strpos(strtolower($rx->fields[28]), "e")) ? (float)$rx->fields[28] : $rx->fields[28];
                 $rx->fields[28] = (string)$rx->fields[28];
                 $rx->fields[29] = (strpos(strtolower($rx->fields[29]), "e")) ? (float)$rx->fields[29] : $rx->fields[29];
                 $rx->fields[29] = (string)$rx->fields[29];
                 $rx->fields[30] = (strpos(strtolower($rx->fields[30]), "e")) ? (float)$rx->fields[30] : $rx->fields[30];
                 $rx->fields[30] = (string)$rx->fields[30];
                 $rx->fields[31] = (strpos(strtolower($rx->fields[31]), "e")) ? (float)$rx->fields[31] : $rx->fields[31];
                 $rx->fields[31] = (string)$rx->fields[31];
                 $rx->fields[32] = (strpos(strtolower($rx->fields[32]), "e")) ? (float)$rx->fields[32] : $rx->fields[32];
                 $rx->fields[32] = (string)$rx->fields[32];
                 $rx->fields[33] = (strpos(strtolower($rx->fields[33]), "e")) ? (float)$rx->fields[33] : $rx->fields[33];
                 $rx->fields[33] = (string)$rx->fields[33];
                 $rx->fields[34] = (strpos(strtolower($rx->fields[34]), "e")) ? (float)$rx->fields[34] : $rx->fields[34];
                 $rx->fields[34] = (string)$rx->fields[34];
                 $rx->fields[35] = (strpos(strtolower($rx->fields[35]), "e")) ? (float)$rx->fields[35] : $rx->fields[35];
                 $rx->fields[35] = (string)$rx->fields[35];
                 $rx->fields[36] = (strpos(strtolower($rx->fields[36]), "e")) ? (float)$rx->fields[36] : $rx->fields[36];
                 $rx->fields[36] = (string)$rx->fields[36];
                 $rx->fields[37] = (strpos(strtolower($rx->fields[37]), "e")) ? (float)$rx->fields[37] : $rx->fields[37];
                 $rx->fields[37] = (string)$rx->fields[37];
                 $rx->fields[38] = (strpos(strtolower($rx->fields[38]), "e")) ? (float)$rx->fields[38] : $rx->fields[38];
                 $rx->fields[38] = (string)$rx->fields[38];
                 $rx->fields[39] = (strpos(strtolower($rx->fields[39]), "e")) ? (float)$rx->fields[39] : $rx->fields[39];
                 $rx->fields[39] = (string)$rx->fields[39];
                 $rx->fields[40] = (strpos(strtolower($rx->fields[40]), "e")) ? (float)$rx->fields[40] : $rx->fields[40];
                 $rx->fields[40] = (string)$rx->fields[40];
                 $rx->fields[41] = (strpos(strtolower($rx->fields[41]), "e")) ? (float)$rx->fields[41] : $rx->fields[41];
                 $rx->fields[41] = (string)$rx->fields[41];
                 $rx->fields[42] = (strpos(strtolower($rx->fields[42]), "e")) ? (float)$rx->fields[42] : $rx->fields[42];
                 $rx->fields[42] = (string)$rx->fields[42];
                 $rx->fields[43] = (strpos(strtolower($rx->fields[43]), "e")) ? (float)$rx->fields[43] : $rx->fields[43];
                 $rx->fields[43] = (string)$rx->fields[43];
                 $rx->fields[44] = (strpos(strtolower($rx->fields[44]), "e")) ? (float)$rx->fields[44] : $rx->fields[44];
                 $rx->fields[44] = (string)$rx->fields[44];
                 $rx->fields[46] = (strpos(strtolower($rx->fields[46]), "e")) ? (float)$rx->fields[46] : $rx->fields[46];
                 $rx->fields[46] = (string)$rx->fields[46];
                 $rx->fields[48] = (strpos(strtolower($rx->fields[48]), "e")) ? (float)$rx->fields[48] : $rx->fields[48];
                 $rx->fields[48] = (string)$rx->fields[48];
                 $rx->fields[49] = (strpos(strtolower($rx->fields[49]), "e")) ? (float)$rx->fields[49] : $rx->fields[49];
                 $rx->fields[49] = (string)$rx->fields[49];
                 $rx->fields[50] = (strpos(strtolower($rx->fields[50]), "e")) ? (float)$rx->fields[50] : $rx->fields[50];
                 $rx->fields[50] = (string)$rx->fields[50];
                 $rx->fields[53] = (strpos(strtolower($rx->fields[53]), "e")) ? (float)$rx->fields[53] : $rx->fields[53];
                 $rx->fields[53] = (string)$rx->fields[53];
                 $rx->fields[54] = (strpos(strtolower($rx->fields[54]), "e")) ? (float)$rx->fields[54] : $rx->fields[54];
                 $rx->fields[54] = (string)$rx->fields[54];
                 $rx->fields[55] = (strpos(strtolower($rx->fields[55]), "e")) ? (float)$rx->fields[55] : $rx->fields[55];
                 $rx->fields[55] = (string)$rx->fields[55];
                 $rx->fields[56] = (strpos(strtolower($rx->fields[56]), "e")) ? (float)$rx->fields[56] : $rx->fields[56];
                 $rx->fields[56] = (string)$rx->fields[56];
                 $rx->fields[57] = (strpos(strtolower($rx->fields[57]), "e")) ? (float)$rx->fields[57] : $rx->fields[57];
                 $rx->fields[57] = (string)$rx->fields[57];
                 $rx->fields[58] = (strpos(strtolower($rx->fields[58]), "e")) ? (float)$rx->fields[58] : $rx->fields[58];
                 $rx->fields[58] = (string)$rx->fields[58];
                 $rx->fields[59] = (strpos(strtolower($rx->fields[59]), "e")) ? (float)$rx->fields[59] : $rx->fields[59];
                 $rx->fields[59] = (string)$rx->fields[59];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->fac_pendientes[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fac_pendientes = false;
          $this->fac_pendientes_erro = $this->Db->ErrorMsg();
      } 
     } 
;
			if(!empty($this->fac_pendientes )){
				
     $nm_select ="DELETE FROM io_caja_detalle WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				foreach($this->fac_pendientes  as $fact){
					$obj_ingreso = [
						"id_caja" => $this->id_caja ,
						"documento" => $fact[0],
						"saldo_pendiente" => $fact[46]
					];
					$sql = "INSERT INTO io_caja_detalle(".implode(",",array_keys($obj_ingreso)).") VALUES(".implode(",",array_values($obj_ingreso)).")";
					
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}
			}else{
				$this->sc_ajax_message("El tercero no presenta deudas registradas en este centro de costos", "ERROR");
			}	
		}
	}else{
		
     $nm_select ="DELETE FROM io_caja_detalle WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
}else{
	$this->sc_ajax_message("Seleccione un tipo de movimiento para el tercero", "Advertencia");
}


$modificado_tercero = $this->tercero;
$modificado_tipo_tercero = $this->tipo_tercero;
$modificado_tipo_cuenta = $this->tipo_cuenta;
$modificado_prefijo = $this->prefijo;
$modificado_centro_costo = $this->centro_costo;
$this->nm_formatar_campos('tercero', 'tipo_tercero', 'tipo_cuenta', 'prefijo', 'centro_costo');
if ($original_tercero !== $modificado_tercero || isset($this->nmgp_cmp_readonly['tercero']) || (isset($bFlagRead_tercero) && $bFlagRead_tercero))
{
    $this->ajax_return_values_tercero(true);
}
if ($original_tipo_tercero !== $modificado_tipo_tercero || isset($this->nmgp_cmp_readonly['tipo_tercero']) || (isset($bFlagRead_tipo_tercero) && $bFlagRead_tipo_tercero))
{
    $this->ajax_return_values_tipo_tercero(true);
}
if ($original_tipo_cuenta !== $modificado_tipo_cuenta || isset($this->nmgp_cmp_readonly['tipo_cuenta']) || (isset($bFlagRead_tipo_cuenta) && $bFlagRead_tipo_cuenta))
{
    $this->ajax_return_values_tipo_cuenta(true);
}
if ($original_prefijo !== $modificado_prefijo || isset($this->nmgp_cmp_readonly['prefijo']) || (isset($bFlagRead_prefijo) && $bFlagRead_prefijo))
{
    $this->ajax_return_values_prefijo(true);
}
if ($original_centro_costo !== $modificado_centro_costo || isset($this->nmgp_cmp_readonly['centro_costo']) || (isset($bFlagRead_centro_costo) && $bFlagRead_centro_costo))
{
    $this->ajax_return_values_centro_costo(true);
}
form_io_caja_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function tiene_deudas($cc)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
 
      $nm_select = "SELECT tipo, idtipo FROM terceros WHERE id=$this->tercero "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_idter = array();
     if ($this->tercero != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_idter[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_idter = false;
          $this->ds_idter_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$terceros = $this->ds_idter[0][1];
 
      $nm_select = "SELECT count(*) FROM factura_caja WHERE (centrocost=$cc and tipo_venta=2 and (saldo_credito > 0) and cliente = $terceros)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fac_pendientes = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->fac_pendientes[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fac_pendientes = false;
          $this->fac_pendientes_erro = $this->Db->ErrorMsg();
      } 
;
if($this->fac_pendientes[0][0] > 0){
	return true;
}else{
	return false;
}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function tipo_tercero_onChange()
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_sql_tercero)) {$this->sc_temp_sql_tercero = (isset($_SESSION['sql_tercero'])) ? $_SESSION['sql_tercero'] : "";}
                                                                                                                         
$original_tipo_tercero = $this->tipo_tercero;

if($this->tipo_tercero  == 1){
	$sql_ter = "SELECT id, razonsocial FROM terceros WHERE idtipo=1 ORDER BY razonsocial";
}else{
	$sql_ter = "SELECT id, razonsocial FROM terceros WHERE idtipo=2 ORDER BY razonsocial";
}

$this->sc_temp_sql_tercero = $sql_ter;


if (isset($this->sc_temp_sql_tercero)) { $_SESSION['sql_tercero'] = $this->sc_temp_sql_tercero;}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
$modificado_tipo_tercero = $this->tipo_tercero;
$this->nm_formatar_campos('tipo_tercero');
if ($original_tipo_tercero !== $modificado_tipo_tercero || isset($this->nmgp_cmp_readonly['tipo_tercero']) || (isset($bFlagRead_tipo_tercero) && $bFlagRead_tipo_tercero))
{
    $this->ajax_return_values_tipo_tercero(true);
}
form_io_caja_mob_pack_ajax_response();
exit;
}
function totalizar()
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
 
      $nm_select = "SELECT mov_inventario FROM tipo_formulario_prefijo WHERE prefijo='$this->prefijo' and id_formulario=9"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->mov_inv = array();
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
                      $this->mov_inv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->mov_inv = false;
          $this->mov_inv_erro = $this->Db->ErrorMsg();
      } 
;

if($this->mov_inv[0][0] == 19){
	
	 
      $nm_select = "SELECT sum(vlr_retefuente), sum(vlr_reteiva), sum(vlr_reteica), sum(vlr_dscto), sum(vlr_abono), sum(vlr_total), sum(saldo_pendiente-vlr_total),(SELECT tot_gmf FROM io_caja WHERE id_caja=$this->id_caja ) FROM io_caja_detalle WHERE id_caja=$this->id_caja "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->detalles = array();
     if ($this->id_caja != "" && $this->id_caja != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->detalles[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->detalles = false;
          $this->detalles_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	

	$this->tot_retefuente = (isset($this->detalles[0][0])) ? $this->detalles[0][0] : 0 ;
	$this->tot_reteiva = (isset($this->detalles[0][1])) ? $this->detalles[0][1] : 0 ;
	$this->tot_reteica = (isset($this->detalles[0][2])) ? $this->detalles[0][2] : 0 ;
	$tot_dscto = (isset($this->detalles[0][3])) ? $this->detalles[0][3] : 0 ;
	$this->tot_abono = (isset($this->detalles[0][4])) ? $this->detalles[0][4] : 0 ;
	$saldo = (isset($this->detalles[0][6])) ? $this->detalles[0][6] : 0 ;
	$gmf = (isset($this->detalles[0][7])) ? $this->detalles[0][7] : 0 ;
	$this->total = (isset($this->detalles[0][5])) ? ($this->detalles[0][5] + $gmf) : 0 ;
	
	if($saldo < 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Lo sentimos no puede quedar saldo a favor, verifique que la cantidad abonada no sobrepasa el saldo de las facturas";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Lo sentimos no puede quedar saldo a favor, verifique que la cantidad abonada no sobrepasa el saldo de las facturas";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
	 
      $nm_select = "SELECT sum(monto) FROM io_caja_pagos WHERE id_caja=$this->id_caja "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->total_pagos = array();
     if ($this->id_caja != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->total_pagos[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->total_pagos = false;
          $this->total_pagos_erro = $this->Db->ErrorMsg();
      } 
     } 
;

	if(empty($this->total_pagos )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Error: No se han encontrado montos registrados para pagar";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Error: No se han encontrado montos registrados para pagar";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}else{
		if($this->total_pagos[0][0] < $this->total){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Error: El total a pagar ".nmgp_Form_Num_Val($this->total_pagos[0][0], '.', ',',  0,  'S',  '1',  '$')." es menor que el total abonado: ".nmgp_Form_Num_Val($this->total, '.', ',',  0,  'S',  '1',  '$');
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Error: El total a pagar ".nmgp_Form_Num_Val($this->total_pagos[0][0], '.', ',',  0,  'S',  '1',  '$')." es menor que el total abonado: ".nmgp_Form_Num_Val($this->total, '.', ',',  0,  'S',  '1',  '$');
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}elseif($this->total_pagos[0][0] > $this->total){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Error: El total a pagar ".nmgp_Form_Num_Val($this->total_pagos[0][0], '.', ',',  0,  'S',  '1',  '$')." es mayor que el total abonado: ".nmgp_Form_Num_Val($this->total, '.', ',',  0,  'S',  '1',  '$');
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Error: El total a pagar ".nmgp_Form_Num_Val($this->total_pagos[0][0], '.', ',',  0,  'S',  '1',  '$')." es mayor que el total abonado: ".nmgp_Form_Num_Val($this->total, '.', ',',  0,  'S',  '1',  '$');
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}else{
			
     $nm_select ="UPDATE io_caja SET estado=2 WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			
     $nm_select ="DELETE FROM io_caja_detalle WHERE (id_caja=$this->id_caja  and vlr_abono = 0 and vlr_total=0)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
			
     $nm_select ="DELETE FROM io_caja_pagos WHERE (id_caja=$this->id_caja  and monto = 0)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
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
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_io_caja') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
		}
	}
	
}else{
	
	 
      $nm_select = "SELECT sum(monto) FROM io_caja_pagos WHERE id_caja=$this->id_caja "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->total_pagos = array();
     if ($this->id_caja != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->total_pagos[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->total_pagos = false;
          $this->total_pagos_erro = $this->Db->ErrorMsg();
      } 
     } 
;

	if(empty($this->total_pagos )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Error: No se han encontrado montos registrados para pagar";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Error: No se han encontrado montos registrados para pagar";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
     $nm_select ="UPDATE io_caja SET estado=2 WHERE id_caja=$this->id_caja "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
     $nm_select ="DELETE FROM io_caja_pagos WHERE (id_caja=$this->id_caja  and monto = 0)"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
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
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_io_caja') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
	
}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';


	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indiceret group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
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
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsrete[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
					$total_rete=round($base_gru*$ret);
					$cta_ret=$this->traer_cuenta_puc($this->ds_cuentas[0][2]);
					$observ_final=$observ_rete.' '."Retefuente del ".$this->ds_cuentas[0][0].'%';
					$result_natu=$this->debito_credito($tipo_ret,$total_rete);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fecrete,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
												  $sede_rete,$prov_rete,$id_mov_rete,$fuente_ret,$movimiento_ret,1,$subrete,$tipo_asi
												  ,$indiceret,NULL,$this->ds_cuentas[0][3],NULL,NULL,NULL,NULL,$base_gru);

				}

			}
		}
	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	 
      $nm_select = "select articulo,total from _tmp_detalle_orden_compra where grupo_art=$grupoart and idcausacion=$indice_serv 		group by articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_art = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_art[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
			and movimiento=1)  and servicio_art=$art_id and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
			or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by servicio_art ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_serv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_serv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_serv = false;
          $this->ds_serv_erro = $this->Db->ErrorMsg();
      } 
;

			$serv_cuenta=$this->ds_serv[0][0];


			if($variable_ser==6 and $por_ser > 0)
			{

				if($iva_ser==2){

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice_serv and iva>0 and articulo=$art_id "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dsconiva[0][0]);
				}
				else{

					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice_serv and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dsconiva[0][0]);
				}


			}

			if($variable_ser==25 and $por_ser == 0)
			{

				if($iva_ser==2){
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and iva=0 and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dssiniva[0][0]);
				}else{
					 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice_serv and articulo=$art_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
					$valor_iva=round($this->dssiniva[0][0]);

				}
			}


			if($por_ser > 0){
				$valor_base=0;
			}
			else{
				$valor_base=$valor_iva;
			}				

			if($serv_cuenta > 0){

				$cta_con=$this->traer_cuenta_puc($serv_cuenta);
				$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
											  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc,$tipo_asi_serv,$indice_serv,
											  $comprasiva,NULL,NULL,NULL,NULL,NULL,$valor_base);

			}


		}


	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc , $fecha_grupo, $indice){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	 
      $nm_select = "SELECT exento_iva FROM proveedores where idproveedores=(select proveedorid from _tmp_orden_compra 
	where id=$indice)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
			where id=iva_compra),grupo_tipo,iva_compra from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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





		if($variable_case==6 and $por_base > 0)
		{

			if($resuliva==2){

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 											idcausacion=$indice and iva>0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dsconiva[0][0]);
			}
			else{

				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra 													where idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsconiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconiva = false;
          $this->dsconiva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dsconiva[0][0]);
			}


		}

		if($variable_case==25 and $por_base == 0)
		{

			if($resuliva==2){
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and iva=0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dssiniva[0][0]);
			}else{
				 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0) from _tmp_detalle_orden_compra where 										idcausacion=$indice and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssiniva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssiniva = false;
          $this->dssiniva_erro = $this->Db->ErrorMsg();
      } 
;
				$valor_iva=round($this->dssiniva[0][0]);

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


			$cta_con=$this->traer_cuenta_puc($basegra);
			$result_natu=$this->debito_credito($tipo_con,$valor_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
										  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
										  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);

		}
		else
		{

			if($tipo_grupo==3)
			{
			$this->servicio_compra($grup,$tipo_con,$observ_con,$sede_con,$prov_con,$movimiento_con,
								$id_mov_con,$fuente_con,$variable_case,$por_base,$resuliva,$tipo_asi,$subc,
								$fecha_grupo,$indice,$ivacompras);

			}
			else
			{
				$cta_con=$this->traer_cuenta_puc($cta_dafault);
				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
											  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
											  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         


	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$indicec group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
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
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		$grup=$this->ds_grup[$g][0];
		 
      $nm_select = "select aux_iva_compras,(select porcentaje from tabla_iva where id=iva_grupo),iva_compra  
			from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas = false;
          $this->ds_cuentas_erro = $this->Db->ErrorMsg();
      } 
;
		$iva_comp=$this->ds_cuentas[0][0];


		 
      $nm_select = "select  ROUND(COALESCE(SUM(iva),0)),COALESCE(SUM((recibida*valor)-dscto),0) 
			from _tmp_detalle_orden_compra 	where idcausacion=$indicec and  grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivagru = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivagru[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivagru = false;
          $this->ds_ivagru_erro = $this->Db->ErrorMsg();
      } 
;
		$tot_iva=$this->ds_ivagru[0][0];
		$base_iva=$this->ds_ivagru[0][1];




		if($iva_comp > 0)
		{


			$cta_ivag=$this->traer_cuenta_puc($iva_comp);
			$observ_finalivag=$observ_ivag.' '."IVA del ".$this->ds_cuentas[0][1].'%';
			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fec_ivag,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $this->ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);



		}
		else
		{


			$result_natu=$this->debito_credito($tipo_ivag,$tot_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fec_ivag,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub_ivag,$tipo_asi,$indicec,
										  $this->ds_cuentas[0][2],NULL,NULL,NULL,NULL,NULL,$base_iva);

		}



	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= round(($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= round(($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	 
      $nm_select = "select porcentaje,cta_contable,base from tipo_retenciones where id=$id_conceptorete"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retetabla = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_retetabla[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	 
      $nm_select = "select porcentaje,cta_contable from tabla_iva where id=$id_concept"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivatabla = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivatabla[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	$total_rete=0;

	 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$causa group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup = array();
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
                      $this->ds_grup[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cuentas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsrete[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_codigo)) {$this->sc_temp_codigo = (isset($_SESSION['codigo'])) ? $_SESSION['codigo'] : "";}
if (!isset($this->sc_temp_razon_prov)) {$this->sc_temp_razon_prov = (isset($_SESSION['razon_prov'])) ? $_SESSION['razon_prov'] : "";}
if (!isset($this->sc_temp_valor_minimo)) {$this->sc_temp_valor_minimo = (isset($_SESSION['valor_minimo'])) ? $_SESSION['valor_minimo'] : "";}
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	 
      $nm_select = "select dscto,cod_provee,codigoarti from articulo_proveedor where codarticulo_interno=$articu and cod_provee=$cod_prov"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsprov[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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


				$this->sc_temp_valor_minimo[$p]=$val-$resultado;

				$this->sc_temp_razon_prov[$p]=$this->dsprov[0][1];

				$this->sc_temp_codigo[$p]=$this->dsprov[0][2];	
			}


		}
	}


	$c= min($this->sc_temp_valor_minimo);

	$clave = array_search($c, $this->sc_temp_valor_minimo); 

	$idp=$this->sc_temp_razon_prov[$clave];	

	$cod_art=$this->sc_temp_codigo[$clave];	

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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_prim[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_prim = false;
          $this->ds_prim_erro = $this->Db->ErrorMsg();
      } 
;
		$cod_art=$this->ds_prim[0][0];
	}

	$this->sc_temp_valor_minimo = "";
	$this->sc_temp_razon_prov =  "";

	$c='';
	$idp='';


	return $cod_art;
if (isset($this->sc_temp_valor_minimo)) { $_SESSION['valor_minimo'] = $this->sc_temp_valor_minimo;}
if (isset($this->sc_temp_razon_prov)) { $_SESSION['razon_prov'] = $this->sc_temp_razon_prov;}
if (isset($this->sc_temp_codigo)) { $_SESSION['codigo'] = $this->sc_temp_codigo;}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
                                                                                                                         
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		 
      $nm_select = "SELECT id_pro, valor FROM promociones_detalle WHERE (articulo=$idarti and (SELECT estado FROM promociones WHERE id = id_pro) = 1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->promos_arti = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->promos_arti[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->promos_arti = false;
          $this->promos_arti_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->promos_arti )){
			$array_promos = [];
			$array_valores = [];
			foreach($this->promos_arti  as $promo){
				array_push($array_promos,$promo[0]);
				array_push($array_valores,$promo[1]);
			}
			$ids = implode(",",$array_promos);
			
			 
      $nm_select = "SELECT *, IF(INSTR(dias,'$dia')>0,1,0) as valido_hoy, TIME_TO_SEC(TIMEDIFF(hora_final,'$hora_actual')) as tiempo_restante FROM promociones WHERE ( id IN($ids) and INSTR(dias,'$dia') > 0 and ('$fecha_actual' >= fecha_inicio and '$fecha_actual' <= fecha_final) and FIND_IN_SET('$this->sc_temp_usr_centrocostos', sede) > 0 and estado = 1) HAVING tiempo_restante > 0 and valido_hoy = 1 ORDER BY fecha_final, hora_final ASC, tiempo_restante ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->promo_infoo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->promo_infoo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->promo_infoo = false;
          $this->promo_infoo_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->promo_infoo )){
				$array_promociones = [];
				foreach($this->promo_infoo  as $promo_obj){
					$val_porcen = 0;
					 
      $nm_select = "SELECT valor FROM promociones_detalle WHERE id_pro=".$promo_obj[0]." and articulo=$idarti"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_porce_promo = array();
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
                      $this->ds_porce_promo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_porce_promo = false;
          $this->ds_porce_promo_erro = $this->Db->ErrorMsg();
      } 
;
					$val_porcen = (!empty($this->ds_porce_promo )) ? $this->ds_porce_promo[0][0] : 0;
					$obj_prom = [
						"id" => $promo_obj[0],
						"nombre" => $promo_obj[1],
						"tipo" => $promo_obj[4],
						"valor_tope" => $promo_obj[7],
						"val_porcentaje" => $val_porcen,
						"dias" => $promo_obj[11],
						"fecha_final" => $promo_obj[3],
						"hora_final" => $promo_obj[10]
					];
					array_push($array_promociones,$obj_prom);
				}
				$res["hay_errores"] = false;
				$res["message"] = "El articulo tiene vigente las siguintes promociones";
				$res["promociones_vigentes"] = $array_promociones;
			}else{
				$res["hay_errores"] = false;
				$res["message"] = "No se encontraron promociones vigentes para este articulo";
			}
		}else{
			$res["hay_errores"] = false;
			$res["message"] = "No existen promociones activas para este articulo.";
		}
	}else{
		$res["hay_errores"] = true;
		$res["error_message"] = $log_errores;
	}
	return $res;
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         



	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinvdev = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinvdev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinvdev = false;
          $this->dsinvdev_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsinvdev ))
	{

		$inv_id_libinternadev=$this->dsinvdev[0][0];
		$cant_antigua_libinternadev=$this->dsinvdev[0][10];
		$valor_antiguo_libinternadev=$this->dsinvdev[0][11];
		$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
		$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev) / 											$cantidades_inv_libinternadev);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinternadev, 																c_saldo=$valor_antiguo_libinternadev,total_saldop=$total_antiguo_libinternadev, 													cantidad_nueva=$cantidad_1_libinternadev, c_nuevo=$valorinv_inicial_libinternadev, 													total_nuevop=$total_nuevo_libinternadev, total_unidades=$cantidades_inv_libinternadev, 												costo_promedioinv=$costo_promedio_nuevo_libinternadev  WHERE id_inv = $inv_id_libinternadev"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
	else
	{

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and 										ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC 								LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv1dev = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv1dev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv1dev = false;
          $this->dsinv1dev_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($this->dsinv1dev ))
		{
			$cant_antigua_libinternadev=0;
			$valor_antiguo_libinternadev=0;
			$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
			$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
			$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

			$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

		$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

		}
		else
		{


			$fultimo_libinternadev=$this->dsinv1dev[0][1];

			if($fultimo_libinternadev<$fec_libinternadev)	
			{		    

				$inv_id_libinternadev=$this->dsinv1dev[0][0];
				$cant_antigua_libinternadev=$this->dsinv1dev[0][10];
				$valor_antiguo_libinternadev=$this->dsinv1dev[0][11];
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

			}
			else
			{

				$cant_antigua_libinternadev=0;
				$valor_antiguo_libinternadev=0;
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);


			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 







			}


		}
	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
	if($indice_puc >0){
		 
      $nm_select = "select concat(cuenta_cmp,cuenta) from puc where id_puc=$indice_puc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstraer_ctapuc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dstraer_ctapuc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	

	$res_df = [];
	 
      $nm_select = "SELECT FM.id_formulario, (SELECT F.formulario FROM tipo_formularios as F WHERE F.id=FM.id_formulario), FM.id_fuente, FM.id_mov,(SELECT count(FP.id_pref) FROM tipo_formulario_prefijo as FP WHERE FP.id_formulario=FM.id_formulario),(SELECT count(I.movimiento) FROM relacion_tcuenta_tmovimiento as I WHERE I.movimiento = FM.id_formulario) FROM tipo_formulario_maestro as FM WHERE FM.id_formulario=$id_form"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->lib_ds_form = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->lib_ds_form[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$detalles_form =$this->detalles_formulario($id_formulario);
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->lib_ds_nommov[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function proceso_inventario_interno($articulo_proc, $fecha_var_proc, $sitio_proc, $tipo_cont_pro_proc){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv_proc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv_proc = false;
          $this->dsinv_proc_erro = $this->Db->ErrorMsg();
      } 
;

	$contar_proc = count($this->dsinv_proc );



	for($inv_proc=0;$inv_proc<$contar_proc;$inv_proc++)
	{

		$inv_id_proc=$this->dsinv_proc[$inv_proc][0];
		$fec_proc=$this->dsinv_proc[$inv_proc][1];

		 
      $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 							fecha<'$fec_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfecha_proc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsfecha_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfecha_proc = false;
          $this->dsfecha_proc_erro = $this->Db->ErrorMsg();
      } 
;

		if(empty($this->dsfecha_proc ))
		{
			$cant_antigua_proc=$this->dsinv_proc[$inv_proc][4];
			$valor_antiguo_proc=$this->dsinv_proc[$inv_proc][5];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$this->dsinv_proc[$inv_proc][7];
			$costoinser_proc=$this->dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;



		}
		else
		{	
			$cant_antigua_proc=$this->dsfecha_proc[0][10];
			$valor_antiguo_proc=$this->dsfecha_proc[0][11];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$this->dsinv_proc[$inv_proc][7];
			$costoinser_proc=$this->dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;


		}
		if($cantidades_inv_proc==0)
			$costo_promedio_nuevo_proc=0;
		else
			$costo_promedio_nuevo_proc=(($total_antiguo_proc+$total_nuevo_proc)/$cantidades_inv_proc);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_proc, c_saldo=$valor_antiguo_proc, 									total_saldop=$total_antiguo_proc, cantidad_nueva=$rec_proc, c_nuevo=$costoinser_proc, 												total_nuevop=$total_nuevo_proc,total_unidades=$cantidades_inv_proc, 																costo_promedioinv=$costo_promedio_nuevo_proc  WHERE id_inv = $inv_id_proc"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 												$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         



	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv = false;
          $this->dsinv_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsinv ))
	{

		$inv_id_libinterna=$this->dsinv[0][0];
		$cant_antigua_libinterna=$this->dsinv[0][10];
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna) / 											$cantidades_inv_libinterna);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinterna, 																c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 															cantidad_nueva=$cantidad_1_libinterna, c_nuevo=$valorinv_inicial_libinterna, 														total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 													costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;





	}
	else
	{

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and 														ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv1 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv1 = false;
          $this->dsinv1_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($this->dsinv1 ))
		{
			$cant_antigua_libinterna=0;
			$valor_antiguo_libinterna=0;
			$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
			$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
			$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

			$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 



		}
		else
		{


			$fultimo_libinterna=$this->dsinv1[0][1];

			if($fultimo_libinterna<$fec_libinterna)	
			{		    

				$inv_id_libinterna=$this->dsinv1[0][0];
				$cant_antigua_libinterna=$this->dsinv1[0][10];
				$valor_antiguo_libinterna=$this->dsinv1[0][11];
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 


			}
			else
			{

				$cant_antigua_libinterna=0;
				$valor_antiguo_libinterna=0;
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);


			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 






			}


		}
	}



$this->proceso_inventario_interno($cauarticulo_libinterna,$fec_libinterna,$sede_libinterna,$tipocontabilidad_libinterna);  

	if($tipocontabilidad_libinterna==1)	
	{
	$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0) FROM 
			existencia_x_cc where articulos =$cant_art_pro and  tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cant_verifica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cant_verifica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsult_costo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='')
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$momento_actual_kardex=date('Y-m-d h:i:s');

	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardex"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscaract = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscaract[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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

	$insert_table_kardex  = 'existencia_x_cc';      
	$insert_fields__kardex = array(   
		'fecha' => "'$momento_actual_kardex'",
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
	 
      $nm_select = "select id_inv,total_unidades from inv_costopromedio where art=$cauarticulo and ccosto=$sede and 					tipo_contabilidad = $libro_cont order by id_inv DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cant_cp[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	

	$obj_consecutivo = [];
	$log_errores = "";
	if($pref == null){
		$obj_consecutivo["con_prefijo"] = false;
		 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto='')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conse = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_conse[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conse = false;
          $this->ds_conse_erro = $this->Db->ErrorMsg();
      } 
;

	}else{
		$obj_consecutivo["con_prefijo"] = true;
		 
      $nm_select = "SELECT id, descripcion, coalesce(fuente,0) FROM movimientos_form where(formulario=$formulario and mov_inventario=$mov_inve and subcentrocosto=$subcen and pref='$pref')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_conse = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_conse[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_conse = false;
          $this->ds_conse_erro = $this->Db->ErrorMsg();
      } 
;

	}

	if(!empty($this->ds_conse )){

		$obj_consecutivo["mov_dinamico"] = $this->ds_conse[0][0];
		$obj_consecutivo["descripcion"] = $this->ds_conse[0][1];
		$obj_consecutivo["fuente_contable"] = $this->ds_conse[0][2];
		$obj_consecutivo["formulario"] = $formulario;
		$obj_consecutivo["mov_inventario"] = $mov_inve;
		$obj_consecutivo["subcentro"] = $subcen;

		if($pref == null){
			if(!empty($this->ds_conse[0][2])){
				 
      $nm_select = "SELECT consecutivo FROM fuentes_contables WHERE id=".$this->ds_conse[0][2] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consecutivo = array();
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
                      $this->ds_consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consecutivo = false;
          $this->ds_consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
				$obj_consecutivo["conse_actual"] = (int)$this->ds_consecutivo[0][0];
				$obj_consecutivo["estado"] = "ok";
			}else{
				$log_errores .= "El movimiento no tiene fuente contable.";
				$obj_consecutivo["estado"] = "error";
			}
		}else{
			$obj_consecutivo["prefijo"] = $pref;
			 
      $nm_select = "SELECT id_pref,consecutivo FROM tipo_formulario_prefijo WHERE(id_formulario=$formulario and subcentro=$subcen and mov_inventario=$mov_inve and prefijo='$pref')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consecutivo = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consecutivo = false;
          $this->ds_consecutivo_erro = $this->Db->ErrorMsg();
      } 
;
			if(!empty($this->ds_consecutivo )){
				$obj_consecutivo["id_pref"] = $this->ds_consecutivo[0][0];
				$obj_consecutivo["conse_actual"] = $this->ds_consecutivo[0][1];
				$obj_consecutivo["estado"] = "ok";
			}else{
				$log_errores .= "No se encontró consecutivo para el prefijo $pref";
				$obj_consecutivo["estado"] = "error" ;
			}
		}

	}else{
		$log_errores .= "No se encontró movimiento dinámico. para formulario=$formulario, movinve=$mov_inve, subcen=$subcen";
		$obj_consecutivo["estado"] = "error";
	}

	if($log_errores != ""){
		$obj_consecutivo["errores"] = $log_errores;
	}

	return $obj_consecutivo;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	

	$realizado = false;
	if($objconse != null){
		if($objconse["con_prefijo"] == false){
			$new_conse = $objconse["conse_actual"] + 1;
			
     $nm_select ="UPDATE fuentes_contables SET consecutivo=$new_conse WHERE id=".$objconse["fuente_contable"]; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}else{
			$new_conse = ($objconse["conse_actual"] + 1);
			
     $nm_select ="UPDATE tipo_formulario_prefijo SET consecutivo=$new_conse WHERE id_pref=".$objconse["id_pref"]; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario),mov_inventario,fuente_con FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario and subcentro=$subcen and prefijo='$this->prefijo')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consecutivo_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consecutivo_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$res_conse = [];
	if($movimiento_lib != 0){
		 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario_lib),mov_inventario FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario_lib and mov_inventario=$movimiento_lib)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->consecutivo_pref = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consecutivo_pref[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->consecutivo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	 
      $nm_select = "select porcentaje from tabla_otros_impuestos where id = 
		(select otros_imp_ventas from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivart[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         


	$insert_table  = 'trazabilidad_seriales';      
	$insert_fields = array(   
		'serial' => "'$cod'",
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$sql_resol = "SELECT * FROM factura_parametros WHERE id_factp=$id";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_resolid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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

		$result_res["conse_actual"] = $conse_actual;
		$result_res["conse_inicial"] = $this->ds_resolid[0][6];
		$result_res["conse_final"] = $this->ds_resolid[0][7];
		$result_res["prefijo"] = $this->ds_resolid[0][2];
		$result_res["centro_costo"] = $this->ds_resolid[0][1];
		$result_res["observacion"] = $this->ds_resolid[0][9];
		$result_res["resolucion"] = $this->ds_resolid[0][3]." de ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][6]." a ".$this->ds_resolid[0][2]." ".$this->ds_resolid[0][7];

	}else{
		$result_res = null;
	}

	return $result_res;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$sql_resol = "select * from factura_parametros where idcentrocosto=$centroc and movimiento in($mov,99)";
	$result_res = [];
	 
      $nm_select = $sql_resol; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_resolid = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_resolid[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_resol[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	 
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

	return array ($pre,$consecutivo,$identifica);
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_valido[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	 
      $nm_select = "SELECT COALESCE(sum(cantidad),0),(select nombre from articulo where idarticulo=$art_pro) FROM 
			existencia_x_cc where articulos =$art_pro and centro_costo=	$centro_verifica and tipo_contabilidad=1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsverifica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsverifica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
      $nm_select = "select utilidad,id,automatico from lista_precios_venta where id_articulo=$idproducto and centro_costo=$centro"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsutil = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsutil[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsutil = false;
          $this->dsutil_erro = $this->Db->ErrorMsg();
      } 
;

	$auto=$this->dsutil[0][2];

	if($auto==1)
	{

		if(!empty ($this->dsutil ))
		{
			$util=$this->dsutil[0][0];
			$identifica=$this->dsutil[0][1];

			$porcentaje_iva=$this->iva_articulo($idproducto,'iva_grupo');

			$valor_utilidad=round(($costo_p*$util)/100); 

			$valor_iva=round((($valor_utilidad+$costo_p)*$porcentaje_iva)/100);

			$valor_venta=round($costo_p+$valor_utilidad+$valor_iva); 

			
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
                form_io_caja_mob_pack_ajax_response();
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

			$valor_iva=round((($valor_utilidad+$costo_p)*$porcentaje_iva)/100);

			$costo_mas_iva=$costo_p+$valor_iva;

			$valor_venta=round($costo_p+$valor_utilidad+$valor_iva); 


			$insert_table  = 'lista_precios_venta';      
			$insert_fields = array(   
				'id_articulo' => "'$idproducto'", 	
				'centro_costo' => "'$centro '",
				'utilidad' => "'$util'",
				'valor_venta' => "'$valor_venta'",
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		}

	}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	 
      $nm_select = "select * from tipo_cuenta where id_t=$tipo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstipocuenta = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[9] = str_replace(',', '.', $rx->fields[9]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[2] = (strpos(strtolower($rx->fields[2]), "e")) ? (float)$rx->fields[2] : $rx->fields[2];
                 $rx->fields[2] = (string)$rx->fields[2];
                 $rx->fields[3] = (strpos(strtolower($rx->fields[3]), "e")) ? (float)$rx->fields[3] : $rx->fields[3];
                 $rx->fields[3] = (string)$rx->fields[3];
                 $rx->fields[4] = (strpos(strtolower($rx->fields[4]), "e")) ? (float)$rx->fields[4] : $rx->fields[4];
                 $rx->fields[4] = (string)$rx->fields[4];
                 $rx->fields[5] = (strpos(strtolower($rx->fields[5]), "e")) ? (float)$rx->fields[5] : $rx->fields[5];
                 $rx->fields[5] = (string)$rx->fields[5];
                 $rx->fields[6] = (strpos(strtolower($rx->fields[6]), "e")) ? (float)$rx->fields[6] : $rx->fields[6];
                 $rx->fields[6] = (string)$rx->fields[6];
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 $rx->fields[8] = (strpos(strtolower($rx->fields[8]), "e")) ? (float)$rx->fields[8] : $rx->fields[8];
                 $rx->fields[8] = (string)$rx->fields[8];
                 $rx->fields[9] = (strpos(strtolower($rx->fields[9]), "e")) ? (float)$rx->fields[9] : $rx->fields[9];
                 $rx->fields[9] = (string)$rx->fields[9];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dstipocuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstipocuenta = false;
          $this->dstipocuenta_erro = $this->Db->ErrorMsg();
      } 
;

	$id_reteiva=$this->dstipocuenta[0][3];
	if($id_reteiva > 0){
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteiva"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retiva = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_retiva[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ret[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteica"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_retica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_retica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
	 
      $nm_select = "SELECT IF(($librocp = 1),costoprom,costoprom_niif) FROM exist_cc_consolidado WHERE articulo=$articulo1 and 
	centro_costo=$centro LIMIT 1"; 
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
	

	$costo_p= (!empty($this->ds ) && !empty($this->ds[0][0])) ? $this->ds[0][0] : 0 ;

	return $costo_p;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         	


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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
	
	 
      $nm_select = "select porcentaje from tabla_iva where id = 
		(select $iva_tipo from grupo where idgrupo= 
		(select grupo from articulo where idarticulo=$productoart))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_ivart[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=NULL,
								   $por_ret_ica=NULL,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                                         
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';

	if($tipo_as==NULL){	

		 
      $nm_select = "SELECT `id_puc` FROM `puc` WHERE concat(TRIM(`cuenta_cmp`),`cuenta`) =$cuenta_cont_as"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctaas = array();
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
                      $this->dsctaas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
	else{
		$insert_table_det  = 'asientos_detalles_formularios';      
		$insert_fields_det = array(   
			'maestro_asi' => "'$identificacion_as'",
			'idformulario_asi' => "'$tipomov_as'",	
			'cuenta_asi' => "'$cuenta_cont_as'",
			'debito_asi' => "'$valor_debito_as'",
			'credito_asi' => "'$valor_credito_as'",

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
                form_io_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         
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

$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                         

	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
	 
      $nm_select = "select * from smtpcorreo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmtp = array();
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
                      $this->dsmtp[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsmail[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		$mail_to             =  $this->dsmail[0][0];
		$mail_subject		= $asunto;
		$mail_message        = $mensaje; 
		$mail_format         = 'H';                       
		$mail_copies         = $lista[0];                        
		$mail_tp_copies      = 'BCC';                        
		$mail_port           = $this->dsmtp[0][6];
		$mail_tp_connection  = 'S';                       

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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_io_caja_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
        form_io_caja_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	return $resultado;
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                          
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
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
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
							$xsub =$this->subfijo($xaux); 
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
							$xsub =$this->subfijo($xaux);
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
						$xsub =$this->subfijo($xaux);
						$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
					} 
					break;
				} 
			} 
			$xi = $xi + 3;
		} 
		$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'on';
                                                                                                                          
	$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['form_io_caja_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_io_caja_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_io_caja_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['csrf_token'];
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

   function Form_lookup_tipo_tercero()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "CLIENTE?#?1?#?N?@?";
       $nmgp_def_dados .= "PROVEEDOR?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipo_cuenta()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_tercero = $this->tercero;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT id_t, tipo  FROM tipo_cuenta  ORDER BY tipo";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->centro_costo = $old_value_centro_costo;
   $this->tercero = $old_value_tercero;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_io_caja_mob_pack_ajax_response();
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
      {
          $this->SC_monta_condicao($comando, "fecha", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "centro_costo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tercero", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "valor", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "mov_inventario", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "prefijo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "documento", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "movimiento", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "estado", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "serial", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "usuario", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "observacion", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tot_retefuente", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tot_reteiva", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tot_reteica", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tot_desc", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tot_abono", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "total", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tot_saldo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_tipo_cuenta($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "tipo_cuenta", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tot_gmf", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter_form'] . " and (id_caja = " . $_SESSION['id_caja'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where id_caja = " . $_SESSION['id_caja'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_io_caja_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['total'] = $qt_geral_reg_form_io_caja_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_io_caja_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_io_caja_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_caja";$nm_numeric[] = "centro_costo";$nm_numeric[] = "tercero";$nm_numeric[] = "valor";$nm_numeric[] = "mov_inventario";$nm_numeric[] = "documento";$nm_numeric[] = "movimiento";$nm_numeric[] = "estado";$nm_numeric[] = "tipo_tercero";$nm_numeric[] = "tot_retefuente";$nm_numeric[] = "tot_reteiva";$nm_numeric[] = "tot_reteica";$nm_numeric[] = "tot_desc";$nm_numeric[] = "tot_abono";$nm_numeric[] = "total";$nm_numeric[] = "tot_saldo";$nm_numeric[] = "tipo_cuenta";$nm_numeric[] = "tot_gmf";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha'] = "datetime";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['SC_sep_date1'];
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
   function SC_lookup_centro_costo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT razonsocial, codigoempresa FROM centrocostos WHERE (razonsocial LIKE '%$campo%')" ; 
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
   function SC_lookup_tercero($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT concat(if(tipo=1,'CLIENTE','PROVEEDOR'),' - ',razonsocial), id FROM terceros WHERE (concat(if(tipo=1,'CLIENTE','PROVEEDOR'),' - ',razonsocial) LIKE '%$campo%')" ; 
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
   function SC_lookup_prefijo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT prefijo + ' - ' + descripcion, prefijo FROM tipo_formulario_prefijo WHERE (prefijo + ' - ' + descripcion LIKE '%$campo%') AND (id_formulario=9)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(prefijo,' - ',descripcion), prefijo FROM tipo_formulario_prefijo WHERE (concat(prefijo,' - ',descripcion) LIKE '%$campo%') AND (id_formulario=9)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT prefijo&' - '&descripcion, prefijo FROM tipo_formulario_prefijo WHERE (prefijo&' - '&descripcion LIKE '%$campo%') AND (id_formulario=9)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT prefijo||' - '||descripcion, prefijo FROM tipo_formulario_prefijo WHERE (prefijo||' - '||descripcion LIKE '%$campo%') AND (id_formulario=9)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT prefijo + ' - ' + descripcion, prefijo FROM tipo_formulario_prefijo WHERE (prefijo + ' - ' + descripcion LIKE '%$campo%') AND (id_formulario=9)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_con_conn_mysql['tpbanco']), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT prefijo||' - '||descripcion, prefijo FROM tipo_formulario_prefijo WHERE (prefijo||' - '||descripcion LIKE '%$campo%') AND (id_formulario=9)" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT prefijo||' - '||descripcion, prefijo FROM tipo_formulario_prefijo WHERE (prefijo||' - '||descripcion LIKE '%$campo%') AND (id_formulario=9)" ; 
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
   function SC_lookup_tipo_cuenta($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT tipo, id_t FROM tipo_cuenta WHERE (tipo LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "form_io_caja_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_io_caja_mob_fim.php";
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
       form_io_caja_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_detalle_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_detalle_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_pagos_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_pagos_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_io_caja_mob_pack_ajax_response();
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
       form_io_caja_mob_pack_ajax_response();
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
    function sc_ajax_message($sMessage, $sTitle = '', $sParam = '', $sRedirPar = '')
    {
        if ($this->NM_ajax_flag)
        {
            if ('' != $sParam)
            {
                $aParamList = explode('&', $sParam);
                foreach ($aParamList as $sParamItem)
                {
                    $aParamData = explode('=', $sParamItem);
                    if (2 == sizeof($aParamData) &&
                        in_array($aParamData[0], array('modal', 'timeout', 'button', 'button_label', 'top', 'left', 'width', 'height', 'redir', 'redir_target', 'show_close', 'body_icon')))
                    {
                        $this->NM_ajax_info['ajaxMessage'][$aParamData[0]] = NM_charset_to_utf8($aParamData[1]);
                    }
                }
            }
            if (isset($this->NM_ajax_info['ajaxMessage']['redir']) && '' != $this->NM_ajax_info['ajaxMessage']['redir'] && '.php' == substr($this->NM_ajax_info['ajaxMessage']['redir'], -4) && 'http' != substr($this->NM_ajax_info['ajaxMessage']['redir'], 0, 4))
            {
                $this->NM_ajax_info['ajaxMessage']['redir'] = $this->Ini->path_link . SC_dir_app_name(substr($this->NM_ajax_info['ajaxMessage']['redir'], 0, -4)) . '/' . $this->NM_ajax_info['ajaxMessage']['redir'];
            }
            if ('' != $sRedirPar)
            {
                $this->NM_ajax_info['ajaxMessage']['redir_par'] = str_replace('=', '?#?', str_replace(';', '?@?', $sRedirPar));
            }
            else
            {
                $this->NM_ajax_info['ajaxMessage']['redir_par'] = '';
            }
            $this->NM_ajax_info['ajaxMessage']['message'] = NM_charset_to_utf8($sMessage);
            $this->NM_ajax_info['ajaxMessage']['title']   = NM_charset_to_utf8($sTitle);
        }
    } // sc_ajax_message
    function sc_field_readonly($sField, $sStatus, $iSeq = '')
    {
        if ('on' != $sStatus && 'off' != $sStatus)
        {
            return;
        }

        $sFieldDateTime = '';
        if ('fecha' == $sField)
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

<?php
//
class form_entrega_parcial_factura_caja_mob_apl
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
   var $id_t;
   var $cliente;
   var $identificacion;
   var $fecha_fact;
   var $fecha_fact_hora;
   var $fecha_vence;
   var $fecha_vence_hora;
   var $doc_factura;
   var $centrocost;
   var $usuario;
   var $subtotal;
   var $dscto;
   var $valor_iva;
   var $form;
   var $valor_neto;
   var $valor_pagado;
   var $valor_cambio;
   var $tipo_pago;
   var $reteiva;
   var $reteica;
   var $retefuente;
   var $vf_letras;
   var $tipo_venta;
   var $aux_sub;
   var $pronto_pago;
   var $estado;
   var $observanulacion;
   var $concepto;
   var $cant_total;
   var $flete;
   var $base;
   var $base_sin_iva;
   var $valor_bruto;
   var $base_calculo;
   var $base_con_iva;
   var $bruto_sin_iva;
   var $otros_dscto_excento;
   var $otros_dscto_gravado;
   var $tipo_cuenta;
   var $plazo_dias;
   var $costo_mcia_gravada;
   var $costo_mcia_excenta;
   var $costo_inv_gravado;
   var $costo_inv_excenta;
   var $cree;
   var $descuento_pronto;
   var $factura_enviada;
   var $fecha_envio;
   var $fecha_envio_hora;
   var $saldo_credito;
   var $observacion;
   var $subcentro;
   var $anticipo;
   var $id_ptv;
   var $resolucion_dian;
   var $usu_ventas;
   var $comision_bancaria;
   var $total_adm;
   var $total_imp;
   var $total_uti;
   var $iva_aiu;
   var $propina;
   var $impo_consumo;
   var $impo_consumo2;
   var $ajuste;
   var $tipo_res;
   var $mandante;
   var $id_sucursal;
   var $municipio;
   var $idcaja;
   var $auuix;
   var $despacho;
   var $datos_adicionales;
   var $bodega_entrega;
   var $observacion_entrega;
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
          if (isset($this->NM_ajax_info['param']['bodega_entrega']))
          {
              $this->bodega_entrega = $this->NM_ajax_info['param']['bodega_entrega'];
          }
          if (isset($this->NM_ajax_info['param']['cliente']))
          {
              $this->cliente = $this->NM_ajax_info['param']['cliente'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['doc_factura']))
          {
              $this->doc_factura = $this->NM_ajax_info['param']['doc_factura'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_fact']))
          {
              $this->fecha_fact = $this->NM_ajax_info['param']['fecha_fact'];
          }
          if (isset($this->NM_ajax_info['param']['id_t']))
          {
              $this->id_t = $this->NM_ajax_info['param']['id_t'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['observacion_entrega']))
          {
              $this->observacion_entrega = $this->NM_ajax_info['param']['observacion_entrega'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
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
      if (isset($this->ep_maestro_id) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['ep_maestro_id'] = $this->ep_maestro_id;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["ep_maestro_id"]) && isset($this->ep_maestro_id)) 
      {
          $_SESSION['ep_maestro_id'] = $this->ep_maestro_id;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["ep_maestro_id"]) && isset($this->ep_maestro_id)) 
      {
          $_SESSION['ep_maestro_id'] = $this->ep_maestro_id;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['embutida_parms']);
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
                 nm_limpa_str_form_entrega_parcial_factura_caja_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->ep_maestro_id)) 
          {
              $_SESSION['ep_maestro_id'] = $this->ep_maestro_id;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->ep_maestro_id)) 
          {
              $_SESSION['ep_maestro_id'] = $this->ep_maestro_id;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['nm_run_menu'] = 1;
      } 
      if (($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao) || (isset($this->nmgp_opcao) && $this->nmgp_opcao == "igual"))
      { }
      else
      {
          $aDtParts = explode(' ', $this->fecha_fact);
          $this->fecha_fact      = $aDtParts[0];
          $this->fecha_fact_hora = $aDtParts[1];
      }
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_entrega_parcial_factura_caja_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_entrega_parcial_factura_caja_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_entrega_parcial_factura_caja_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_entrega_parcial_factura_caja_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_entrega_parcial_factura_caja_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_entrega_parcial_factura_caja_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_entrega_parcial_factura_caja_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_entrega_parcial_factura_caja_mob']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " entrega parcial factura";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_entrega_parcial_factura_caja_mob")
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


      $this->arr_buttons['finalizar_enviar_a_bodega']['hint']             = "";
      $this->arr_buttons['finalizar_enviar_a_bodega']['type']             = "button";
      $this->arr_buttons['finalizar_enviar_a_bodega']['value']            = "Finalizar y enviar a bodega";
      $this->arr_buttons['finalizar_enviar_a_bodega']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['finalizar_enviar_a_bodega']['display_position'] = "text_right";
      $this->arr_buttons['finalizar_enviar_a_bodega']['style']            = "ok";
      $this->arr_buttons['finalizar_enviar_a_bodega']['image']            = "";
      $this->arr_buttons['finalizar_enviar_a_bodega']['has_fa']            = "true";
      $this->arr_buttons['finalizar_enviar_a_bodega']['fontawesomeicon']            = "";


      $_SESSION['scriptcase']['error_icon']['form_entrega_parcial_factura_caja_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_entrega_parcial_factura_caja_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
      $this->nmgp_botoes['update'] = "off";
      $this->nmgp_botoes['delete'] = "off";
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "on";
      $this->nmgp_botoes['forward'] = "on";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "on";
      $this->nmgp_botoes['goto'] = "on";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      $this->nmgp_botoes['finalizar_enviar_a_bodega'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_orig'] = " where id_t=" . $_SESSION['ep_maestro_id'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_pesq'] = " where id_t=" . $_SESSION['ep_maestro_id'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_entrega_parcial_factura_caja_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_entrega_parcial_factura_caja_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_entrega_parcial_factura_caja_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_form'];
          if (!isset($this->id_t)){$this->id_t = $this->nmgp_dados_form['id_t'];} 
          if (!isset($this->identificacion)){$this->identificacion = $this->nmgp_dados_form['identificacion'];} 
          if (!isset($this->fecha_vence)){$this->fecha_vence = $this->nmgp_dados_form['fecha_vence'];} 
          if (!isset($this->centrocost)){$this->centrocost = $this->nmgp_dados_form['centrocost'];} 
          if (!isset($this->usuario)){$this->usuario = $this->nmgp_dados_form['usuario'];} 
          if (!isset($this->subtotal)){$this->subtotal = $this->nmgp_dados_form['subtotal'];} 
          if (!isset($this->dscto)){$this->dscto = $this->nmgp_dados_form['dscto'];} 
          if (!isset($this->valor_iva)){$this->valor_iva = $this->nmgp_dados_form['valor_iva'];} 
          if (!isset($this->form)){$this->form = $this->nmgp_dados_form['form'];} 
          if (!isset($this->valor_neto)){$this->valor_neto = $this->nmgp_dados_form['valor_neto'];} 
          if (!isset($this->valor_pagado)){$this->valor_pagado = $this->nmgp_dados_form['valor_pagado'];} 
          if (!isset($this->valor_cambio)){$this->valor_cambio = $this->nmgp_dados_form['valor_cambio'];} 
          if (!isset($this->tipo_pago)){$this->tipo_pago = $this->nmgp_dados_form['tipo_pago'];} 
          if (!isset($this->reteiva)){$this->reteiva = $this->nmgp_dados_form['reteiva'];} 
          if (!isset($this->reteica)){$this->reteica = $this->nmgp_dados_form['reteica'];} 
          if (!isset($this->retefuente)){$this->retefuente = $this->nmgp_dados_form['retefuente'];} 
          if (!isset($this->vf_letras)){$this->vf_letras = $this->nmgp_dados_form['vf_letras'];} 
          if (!isset($this->tipo_venta)){$this->tipo_venta = $this->nmgp_dados_form['tipo_venta'];} 
          if (!isset($this->aux_sub)){$this->aux_sub = $this->nmgp_dados_form['aux_sub'];} 
          if (!isset($this->pronto_pago)){$this->pronto_pago = $this->nmgp_dados_form['pronto_pago'];} 
          if (!isset($this->estado)){$this->estado = $this->nmgp_dados_form['estado'];} 
          if (!isset($this->observanulacion)){$this->observanulacion = $this->nmgp_dados_form['observanulacion'];} 
          if (!isset($this->concepto)){$this->concepto = $this->nmgp_dados_form['concepto'];} 
          if (!isset($this->cant_total)){$this->cant_total = $this->nmgp_dados_form['cant_total'];} 
          if (!isset($this->flete)){$this->flete = $this->nmgp_dados_form['flete'];} 
          if (!isset($this->base)){$this->base = $this->nmgp_dados_form['base'];} 
          if (!isset($this->base_sin_iva)){$this->base_sin_iva = $this->nmgp_dados_form['base_sin_iva'];} 
          if (!isset($this->valor_bruto)){$this->valor_bruto = $this->nmgp_dados_form['valor_bruto'];} 
          if (!isset($this->base_calculo)){$this->base_calculo = $this->nmgp_dados_form['base_calculo'];} 
          if (!isset($this->base_con_iva)){$this->base_con_iva = $this->nmgp_dados_form['base_con_iva'];} 
          if (!isset($this->bruto_sin_iva)){$this->bruto_sin_iva = $this->nmgp_dados_form['bruto_sin_iva'];} 
          if (!isset($this->otros_dscto_excento)){$this->otros_dscto_excento = $this->nmgp_dados_form['otros_dscto_excento'];} 
          if (!isset($this->otros_dscto_gravado)){$this->otros_dscto_gravado = $this->nmgp_dados_form['otros_dscto_gravado'];} 
          if (!isset($this->tipo_cuenta)){$this->tipo_cuenta = $this->nmgp_dados_form['tipo_cuenta'];} 
          if (!isset($this->plazo_dias)){$this->plazo_dias = $this->nmgp_dados_form['plazo_dias'];} 
          if (!isset($this->costo_mcia_gravada)){$this->costo_mcia_gravada = $this->nmgp_dados_form['costo_mcia_gravada'];} 
          if (!isset($this->costo_mcia_excenta)){$this->costo_mcia_excenta = $this->nmgp_dados_form['costo_mcia_excenta'];} 
          if (!isset($this->costo_inv_gravado)){$this->costo_inv_gravado = $this->nmgp_dados_form['costo_inv_gravado'];} 
          if (!isset($this->costo_inv_excenta)){$this->costo_inv_excenta = $this->nmgp_dados_form['costo_inv_excenta'];} 
          if (!isset($this->cree)){$this->cree = $this->nmgp_dados_form['cree'];} 
          if (!isset($this->descuento_pronto)){$this->descuento_pronto = $this->nmgp_dados_form['descuento_pronto'];} 
          if (!isset($this->factura_enviada)){$this->factura_enviada = $this->nmgp_dados_form['factura_enviada'];} 
          if (!isset($this->fecha_envio)){$this->fecha_envio = $this->nmgp_dados_form['fecha_envio'];} 
          if (!isset($this->saldo_credito)){$this->saldo_credito = $this->nmgp_dados_form['saldo_credito'];} 
          if (!isset($this->observacion)){$this->observacion = $this->nmgp_dados_form['observacion'];} 
          if (!isset($this->subcentro)){$this->subcentro = $this->nmgp_dados_form['subcentro'];} 
          if (!isset($this->anticipo)){$this->anticipo = $this->nmgp_dados_form['anticipo'];} 
          if (!isset($this->id_ptv)){$this->id_ptv = $this->nmgp_dados_form['id_ptv'];} 
          if (!isset($this->resolucion_dian)){$this->resolucion_dian = $this->nmgp_dados_form['resolucion_dian'];} 
          if (!isset($this->usu_ventas)){$this->usu_ventas = $this->nmgp_dados_form['usu_ventas'];} 
          if (!isset($this->comision_bancaria)){$this->comision_bancaria = $this->nmgp_dados_form['comision_bancaria'];} 
          if (!isset($this->total_adm)){$this->total_adm = $this->nmgp_dados_form['total_adm'];} 
          if (!isset($this->total_imp)){$this->total_imp = $this->nmgp_dados_form['total_imp'];} 
          if (!isset($this->total_uti)){$this->total_uti = $this->nmgp_dados_form['total_uti'];} 
          if (!isset($this->iva_aiu)){$this->iva_aiu = $this->nmgp_dados_form['iva_aiu'];} 
          if (!isset($this->propina)){$this->propina = $this->nmgp_dados_form['propina'];} 
          if (!isset($this->impo_consumo)){$this->impo_consumo = $this->nmgp_dados_form['impo_consumo'];} 
          if (!isset($this->impo_consumo2)){$this->impo_consumo2 = $this->nmgp_dados_form['impo_consumo2'];} 
          if (!isset($this->ajuste)){$this->ajuste = $this->nmgp_dados_form['ajuste'];} 
          if (!isset($this->tipo_res)){$this->tipo_res = $this->nmgp_dados_form['tipo_res'];} 
          if (!isset($this->mandante)){$this->mandante = $this->nmgp_dados_form['mandante'];} 
          if (!isset($this->id_sucursal)){$this->id_sucursal = $this->nmgp_dados_form['id_sucursal'];} 
          if (!isset($this->municipio)){$this->municipio = $this->nmgp_dados_form['municipio'];} 
          if (!isset($this->idcaja)){$this->idcaja = $this->nmgp_dados_form['idcaja'];} 
          if (!isset($this->auuix)){$this->auuix = $this->nmgp_dados_form['auuix'];} 
          if (!isset($this->despacho)){$this->despacho = $this->nmgp_dados_form['despacho'];} 
          if (!isset($this->datos_adicionales)){$this->datos_adicionales = $this->nmgp_dados_form['datos_adicionales'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_entrega_parcial_factura_caja_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_entrega_parcial_factura_caja/form_entrega_parcial_factura_caja_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_entrega_parcial_factura_caja_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_entrega_parcial_factura_caja_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_entrega_parcial_factura_caja_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_entrega_parcial_factura_caja/form_entrega_parcial_factura_caja_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_entrega_parcial_factura_caja_mob_erro.class.php"); 
      }
      $this->Erro      = new form_entrega_parcial_factura_caja_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao']))
         { 
             if ($this->id_t != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_entrega_parcial_factura_caja_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['finalizar_enviar_a_bodega'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['finalizar_enviar_a_bodega'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['botoes']['finalizar_enviar_a_bodega'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_entrega_parcial_factura_detalle_caja_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_entrega_parcial_factura_detalle_caja_mob') . "/form_entrega_parcial_factura_detalle_caja_mob_apl.php");
          $this->form_entrega_parcial_factura_detalle_caja_mob = new form_entrega_parcial_factura_detalle_caja_mob_apl;
      }
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->cliente)) { $this->nm_limpa_alfa($this->cliente); }
      if (isset($this->doc_factura)) { $this->nm_limpa_alfa($this->doc_factura); }
      if (isset($this->bodega_entrega)) { $this->nm_limpa_alfa($this->bodega_entrega); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "finalizar_enviar_a_bodega")
          { 
              $this->sc_btn_finalizar_enviar_a_bodega();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_fact
      $this->field_config['fecha_fact']                 = array();
      $this->field_config['fecha_fact']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha_fact']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_fact']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha_fact']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fecha_fact');
      //-- cliente
      $this->field_config['cliente']               = array();
      $this->field_config['cliente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cliente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cliente']['symbol_dec'] = '';
      $this->field_config['cliente']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cliente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_t
      $this->field_config['id_t']               = array();
      $this->field_config['id_t']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_t']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_t']['symbol_dec'] = '';
      $this->field_config['id_t']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_t']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_vence
      $this->field_config['fecha_vence']                 = array();
      $this->field_config['fecha_vence']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha_vence']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_vence']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha_vence']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fecha_vence');
      //-- centrocost
      $this->field_config['centrocost']               = array();
      $this->field_config['centrocost']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['centrocost']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['centrocost']['symbol_dec'] = '';
      $this->field_config['centrocost']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['centrocost']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- subtotal
      $this->field_config['subtotal']               = array();
      $this->field_config['subtotal']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['subtotal']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['subtotal']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['subtotal']['symbol_mon'] = '';
      $this->field_config['subtotal']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['subtotal']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dscto
      $this->field_config['dscto']               = array();
      $this->field_config['dscto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dscto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dscto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dscto']['symbol_mon'] = '';
      $this->field_config['dscto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dscto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_iva
      $this->field_config['valor_iva']               = array();
      $this->field_config['valor_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_iva']['symbol_mon'] = '';
      $this->field_config['valor_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- form
      $this->field_config['form']               = array();
      $this->field_config['form']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['form']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['form']['symbol_dec'] = '';
      $this->field_config['form']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['form']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor_neto
      $this->field_config['valor_neto']               = array();
      $this->field_config['valor_neto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_neto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_neto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_neto']['symbol_mon'] = '';
      $this->field_config['valor_neto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_neto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_pagado
      $this->field_config['valor_pagado']               = array();
      $this->field_config['valor_pagado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_pagado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_pagado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_pagado']['symbol_mon'] = '';
      $this->field_config['valor_pagado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_pagado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_cambio
      $this->field_config['valor_cambio']               = array();
      $this->field_config['valor_cambio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_cambio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_cambio']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_cambio']['symbol_mon'] = '';
      $this->field_config['valor_cambio']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_cambio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tipo_pago
      $this->field_config['tipo_pago']               = array();
      $this->field_config['tipo_pago']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_pago']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_pago']['symbol_dec'] = '';
      $this->field_config['tipo_pago']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_pago']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- reteiva
      $this->field_config['reteiva']               = array();
      $this->field_config['reteiva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['reteiva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['reteiva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['reteiva']['symbol_mon'] = '';
      $this->field_config['reteiva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['reteiva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- reteica
      $this->field_config['reteica']               = array();
      $this->field_config['reteica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['reteica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['reteica']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['reteica']['symbol_mon'] = '';
      $this->field_config['reteica']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['reteica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- retefuente
      $this->field_config['retefuente']               = array();
      $this->field_config['retefuente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['retefuente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['retefuente']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['retefuente']['symbol_mon'] = '';
      $this->field_config['retefuente']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['retefuente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tipo_venta
      $this->field_config['tipo_venta']               = array();
      $this->field_config['tipo_venta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_venta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_venta']['symbol_dec'] = '';
      $this->field_config['tipo_venta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_venta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- aux_sub
      $this->field_config['aux_sub']               = array();
      $this->field_config['aux_sub']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['aux_sub']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['aux_sub']['symbol_dec'] = '';
      $this->field_config['aux_sub']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['aux_sub']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- concepto
      $this->field_config['concepto']               = array();
      $this->field_config['concepto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['concepto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['concepto']['symbol_dec'] = '';
      $this->field_config['concepto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['concepto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cant_total
      $this->field_config['cant_total']               = array();
      $this->field_config['cant_total']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['cant_total']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['cant_total']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['cant_total']['symbol_mon'] = '';
      $this->field_config['cant_total']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['cant_total']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- flete
      $this->field_config['flete']               = array();
      $this->field_config['flete']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['flete']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['flete']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['flete']['symbol_mon'] = '';
      $this->field_config['flete']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['flete']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base
      $this->field_config['base']               = array();
      $this->field_config['base']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base']['symbol_mon'] = '';
      $this->field_config['base']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_sin_iva
      $this->field_config['base_sin_iva']               = array();
      $this->field_config['base_sin_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_sin_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_sin_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_sin_iva']['symbol_mon'] = '';
      $this->field_config['base_sin_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_sin_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_bruto
      $this->field_config['valor_bruto']               = array();
      $this->field_config['valor_bruto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_bruto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_bruto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_bruto']['symbol_mon'] = '';
      $this->field_config['valor_bruto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_bruto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_calculo
      $this->field_config['base_calculo']               = array();
      $this->field_config['base_calculo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_calculo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_calculo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_calculo']['symbol_mon'] = '';
      $this->field_config['base_calculo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_calculo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- base_con_iva
      $this->field_config['base_con_iva']               = array();
      $this->field_config['base_con_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['base_con_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['base_con_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['base_con_iva']['symbol_mon'] = '';
      $this->field_config['base_con_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['base_con_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- bruto_sin_iva
      $this->field_config['bruto_sin_iva']               = array();
      $this->field_config['bruto_sin_iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['bruto_sin_iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['bruto_sin_iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['bruto_sin_iva']['symbol_mon'] = '';
      $this->field_config['bruto_sin_iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['bruto_sin_iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- otros_dscto_excento
      $this->field_config['otros_dscto_excento']               = array();
      $this->field_config['otros_dscto_excento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['otros_dscto_excento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['otros_dscto_excento']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['otros_dscto_excento']['symbol_mon'] = '';
      $this->field_config['otros_dscto_excento']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['otros_dscto_excento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- otros_dscto_gravado
      $this->field_config['otros_dscto_gravado']               = array();
      $this->field_config['otros_dscto_gravado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['otros_dscto_gravado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['otros_dscto_gravado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['otros_dscto_gravado']['symbol_mon'] = '';
      $this->field_config['otros_dscto_gravado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['otros_dscto_gravado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tipo_cuenta
      $this->field_config['tipo_cuenta']               = array();
      $this->field_config['tipo_cuenta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_cuenta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_cuenta']['symbol_dec'] = '';
      $this->field_config['tipo_cuenta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_cuenta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- plazo_dias
      $this->field_config['plazo_dias']               = array();
      $this->field_config['plazo_dias']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['plazo_dias']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['plazo_dias']['symbol_dec'] = '';
      $this->field_config['plazo_dias']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['plazo_dias']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- costo_mcia_gravada
      $this->field_config['costo_mcia_gravada']               = array();
      $this->field_config['costo_mcia_gravada']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_mcia_gravada']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_mcia_gravada']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_mcia_gravada']['symbol_mon'] = '';
      $this->field_config['costo_mcia_gravada']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_mcia_gravada']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- costo_mcia_excenta
      $this->field_config['costo_mcia_excenta']               = array();
      $this->field_config['costo_mcia_excenta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_mcia_excenta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_mcia_excenta']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_mcia_excenta']['symbol_mon'] = '';
      $this->field_config['costo_mcia_excenta']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_mcia_excenta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- costo_inv_gravado
      $this->field_config['costo_inv_gravado']               = array();
      $this->field_config['costo_inv_gravado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_inv_gravado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_inv_gravado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_inv_gravado']['symbol_mon'] = '';
      $this->field_config['costo_inv_gravado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_inv_gravado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- costo_inv_excenta
      $this->field_config['costo_inv_excenta']               = array();
      $this->field_config['costo_inv_excenta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_inv_excenta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_inv_excenta']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_inv_excenta']['symbol_mon'] = '';
      $this->field_config['costo_inv_excenta']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_inv_excenta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- cree
      $this->field_config['cree']               = array();
      $this->field_config['cree']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['cree']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['cree']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['cree']['symbol_mon'] = '';
      $this->field_config['cree']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['cree']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- descuento_pronto
      $this->field_config['descuento_pronto']               = array();
      $this->field_config['descuento_pronto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['descuento_pronto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['descuento_pronto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['descuento_pronto']['symbol_mon'] = '';
      $this->field_config['descuento_pronto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['descuento_pronto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- factura_enviada
      $this->field_config['factura_enviada']               = array();
      $this->field_config['factura_enviada']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['factura_enviada']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['factura_enviada']['symbol_dec'] = '';
      $this->field_config['factura_enviada']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['factura_enviada']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_envio
      $this->field_config['fecha_envio']                 = array();
      $this->field_config['fecha_envio']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'] . ';' . $_SESSION['scriptcase']['reg_conf']['time_format'];
      $this->field_config['fecha_envio']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_envio']['time_sep']     = $_SESSION['scriptcase']['reg_conf']['time_sep'];
      $this->field_config['fecha_envio']['date_display'] = "ddmmaaaa;hhiiss";
      $this->new_date_format('DH', 'fecha_envio');
      //-- saldo_credito
      $this->field_config['saldo_credito']               = array();
      $this->field_config['saldo_credito']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['saldo_credito']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['saldo_credito']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['saldo_credito']['symbol_mon'] = '';
      $this->field_config['saldo_credito']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['saldo_credito']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- subcentro
      $this->field_config['subcentro']               = array();
      $this->field_config['subcentro']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['subcentro']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['subcentro']['symbol_dec'] = '';
      $this->field_config['subcentro']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['subcentro']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- anticipo
      $this->field_config['anticipo']               = array();
      $this->field_config['anticipo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['anticipo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['anticipo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['anticipo']['symbol_mon'] = '';
      $this->field_config['anticipo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['anticipo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- id_ptv
      $this->field_config['id_ptv']               = array();
      $this->field_config['id_ptv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_ptv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_ptv']['symbol_dec'] = '';
      $this->field_config['id_ptv']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_ptv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- comision_bancaria
      $this->field_config['comision_bancaria']               = array();
      $this->field_config['comision_bancaria']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['comision_bancaria']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['comision_bancaria']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['comision_bancaria']['symbol_mon'] = '';
      $this->field_config['comision_bancaria']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['comision_bancaria']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total_adm
      $this->field_config['total_adm']               = array();
      $this->field_config['total_adm']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total_adm']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total_adm']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total_adm']['symbol_mon'] = '';
      $this->field_config['total_adm']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total_adm']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total_imp
      $this->field_config['total_imp']               = array();
      $this->field_config['total_imp']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total_imp']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total_imp']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total_imp']['symbol_mon'] = '';
      $this->field_config['total_imp']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total_imp']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total_uti
      $this->field_config['total_uti']               = array();
      $this->field_config['total_uti']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total_uti']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total_uti']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total_uti']['symbol_mon'] = '';
      $this->field_config['total_uti']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total_uti']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- iva_aiu
      $this->field_config['iva_aiu']               = array();
      $this->field_config['iva_aiu']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['iva_aiu']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['iva_aiu']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['iva_aiu']['symbol_mon'] = '';
      $this->field_config['iva_aiu']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['iva_aiu']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- propina
      $this->field_config['propina']               = array();
      $this->field_config['propina']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['propina']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['propina']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['propina']['symbol_mon'] = '';
      $this->field_config['propina']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['propina']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- impo_consumo
      $this->field_config['impo_consumo']               = array();
      $this->field_config['impo_consumo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['impo_consumo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['impo_consumo']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['impo_consumo']['symbol_mon'] = '';
      $this->field_config['impo_consumo']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['impo_consumo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- impo_consumo2
      $this->field_config['impo_consumo2']               = array();
      $this->field_config['impo_consumo2']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['impo_consumo2']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['impo_consumo2']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['impo_consumo2']['symbol_mon'] = '';
      $this->field_config['impo_consumo2']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['impo_consumo2']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- ajuste
      $this->field_config['ajuste']               = array();
      $this->field_config['ajuste']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['ajuste']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['ajuste']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['ajuste']['symbol_mon'] = '';
      $this->field_config['ajuste']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['ajuste']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tipo_res
      $this->field_config['tipo_res']               = array();
      $this->field_config['tipo_res']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_res']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_res']['symbol_dec'] = '';
      $this->field_config['tipo_res']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_res']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- mandante
      $this->field_config['mandante']               = array();
      $this->field_config['mandante']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['mandante']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['mandante']['symbol_dec'] = '';
      $this->field_config['mandante']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['mandante']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_sucursal
      $this->field_config['id_sucursal']               = array();
      $this->field_config['id_sucursal']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_sucursal']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_sucursal']['symbol_dec'] = '';
      $this->field_config['id_sucursal']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_sucursal']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- municipio
      $this->field_config['municipio']               = array();
      $this->field_config['municipio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['municipio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['municipio']['symbol_dec'] = '';
      $this->field_config['municipio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['municipio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- idcaja
      $this->field_config['idcaja']               = array();
      $this->field_config['idcaja']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idcaja']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idcaja']['symbol_dec'] = '';
      $this->field_config['idcaja']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idcaja']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- despacho
      $this->field_config['despacho']               = array();
      $this->field_config['despacho']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['despacho']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['despacho']['symbol_dec'] = '';
      $this->field_config['despacho']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['despacho']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Gera_log_access'] = false;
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
          if ('validate_fecha_fact' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_fact');
          }
          if ('validate_doc_factura' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_factura');
          }
          if ('validate_cliente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cliente');
          }
          if ('validate_observacion_entrega' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observacion_entrega');
          }
          if ('validate_bodega_entrega' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'bodega_entrega');
          }
          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_scajaxbutton_finalizar_enviar_a_bodega_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_finalizar_enviar_a_bodega_onClick();
          }
          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_fecha_fact = $this->fecha_fact;
   $old_value_fecha_fact_hora = $this->fecha_fact_hora;
   $old_value_cliente = $this->cliente;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente");

   $unformatted_value_fecha_fact = $this->fecha_fact;
   $unformatted_value_fecha_fact_hora = $this->fecha_fact_hora;
   $unformatted_value_cliente = $this->cliente;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion + ' - ' + razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE concat(identificacion, ' - ', razon_social) LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE identificacion&' - '&razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion + ' - ' + razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }

   $this->fecha_fact = $old_value_fecha_fact;
   $this->fecha_fact_hora = $old_value_fecha_fact_hora;
   $this->cliente = $old_value_cliente;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_entrega_parcial_factura_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_entrega_parcial_factura_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_entrega_parcial_factura_caja_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_entrega_parcial_factura_caja_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " entrega parcial factura") ?></TITLE>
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
<form name="Fdown" method="get" action="form_entrega_parcial_factura_caja_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_entrega_parcial_factura_caja_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_entrega_parcial_factura_caja_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_entrega_parcial_factura_caja_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_entrega_parcial_factura_caja_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_entrega_parcial_factura_caja_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
           case 'fecha_fact':
               return "Fecha";
               break;
           case 'doc_factura':
               return "Número";
               break;
           case 'cliente':
               return "Cliente";
               break;
           case 'observacion_entrega':
               return "Observación de la entrega";
               break;
           case 'bodega_entrega':
               return "Articulos para entregar";
               break;
           case 'id_t':
               return "Id T";
               break;
           case 'identificacion':
               return "Identificacion";
               break;
           case 'fecha_vence':
               return "Fecha Vence";
               break;
           case 'centrocost':
               return "Centrocost";
               break;
           case 'usuario':
               return "Usuario";
               break;
           case 'subtotal':
               return "Subtotal";
               break;
           case 'dscto':
               return "Dscto";
               break;
           case 'valor_iva':
               return "Valor Iva";
               break;
           case 'form':
               return "Form";
               break;
           case 'valor_neto':
               return "Total";
               break;
           case 'valor_pagado':
               return "Valor Pagado";
               break;
           case 'valor_cambio':
               return "Valor Cambio";
               break;
           case 'tipo_pago':
               return "Tipo Pago";
               break;
           case 'reteiva':
               return "Reteiva";
               break;
           case 'reteica':
               return "Reteica";
               break;
           case 'retefuente':
               return "Retefuente";
               break;
           case 'vf_letras':
               return "Vf Letras";
               break;
           case 'tipo_venta':
               return "Tipo Venta";
               break;
           case 'aux_sub':
               return "Aux Sub";
               break;
           case 'pronto_pago':
               return "Pronto Pago";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'observanulacion':
               return "Observanulacion";
               break;
           case 'concepto':
               return "Concepto";
               break;
           case 'cant_total':
               return "Cant Total";
               break;
           case 'flete':
               return "Flete";
               break;
           case 'base':
               return "Base";
               break;
           case 'base_sin_iva':
               return "Base Sin Iva";
               break;
           case 'valor_bruto':
               return "Valor Bruto";
               break;
           case 'base_calculo':
               return "Base Calculo";
               break;
           case 'base_con_iva':
               return "Base Con Iva";
               break;
           case 'bruto_sin_iva':
               return "Bruto Sin Iva";
               break;
           case 'otros_dscto_excento':
               return "Otros Dscto Excento";
               break;
           case 'otros_dscto_gravado':
               return "Otros Dscto Gravado";
               break;
           case 'tipo_cuenta':
               return "Tipo Cuenta";
               break;
           case 'plazo_dias':
               return "Plazo Dias";
               break;
           case 'costo_mcia_gravada':
               return "Costo Mcia Gravada";
               break;
           case 'costo_mcia_excenta':
               return "Costo Mcia Excenta";
               break;
           case 'costo_inv_gravado':
               return "Costo Inv Gravado";
               break;
           case 'costo_inv_excenta':
               return "Costo Inv Excenta";
               break;
           case 'cree':
               return "Cree";
               break;
           case 'descuento_pronto':
               return "Descuento Pronto";
               break;
           case 'factura_enviada':
               return "Factura Enviada";
               break;
           case 'fecha_envio':
               return "Fecha Envio";
               break;
           case 'saldo_credito':
               return "Saldo Credito";
               break;
           case 'observacion':
               return "Observacion";
               break;
           case 'subcentro':
               return "Subcentro";
               break;
           case 'anticipo':
               return "Anticipo";
               break;
           case 'id_ptv':
               return "Id Ptv";
               break;
           case 'resolucion_dian':
               return "Resolucion Dian";
               break;
           case 'usu_ventas':
               return "Usu Ventas";
               break;
           case 'comision_bancaria':
               return "Comision Bancaria";
               break;
           case 'total_adm':
               return "Total Adm";
               break;
           case 'total_imp':
               return "Total Imp";
               break;
           case 'total_uti':
               return "Total Uti";
               break;
           case 'iva_aiu':
               return "Iva Aiu";
               break;
           case 'propina':
               return "Propina";
               break;
           case 'impo_consumo':
               return "Impo Consumo";
               break;
           case 'impo_consumo2':
               return "Impo Consumo 2";
               break;
           case 'ajuste':
               return "Ajuste";
               break;
           case 'tipo_res':
               return "Tipo Res";
               break;
           case 'mandante':
               return "Mandante";
               break;
           case 'id_sucursal':
               return "Id Sucursal";
               break;
           case 'municipio':
               return "Municipio";
               break;
           case 'idcaja':
               return "Idcaja";
               break;
           case 'auuix':
               return "Auuix";
               break;
           case 'despacho':
               return "Despacho";
               break;
           case 'datos_adicionales':
               return "Datos Adicionales";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_entrega_parcial_factura_caja_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_entrega_parcial_factura_caja_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_entrega_parcial_factura_caja_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_entrega_parcial_factura_caja_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'fecha_fact' == $filtro)
        $this->ValidateField_fecha_fact($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'doc_factura' == $filtro)
        $this->ValidateField_doc_factura($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cliente' == $filtro)
        $this->ValidateField_cliente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observacion_entrega' == $filtro)
        $this->ValidateField_observacion_entrega($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'bodega_entrega' == $filtro)
        $this->ValidateField_bodega_entrega($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_fecha_fact(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_fact, $this->field_config['fecha_fact']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao == "incluir")
      { 
          $guarda_datahora = $this->field_config['fecha_fact']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_fact']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_fact']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_fact']['date_sep']) ; 
          if (trim($this->fecha_fact) != "")  
          { 
              if ($teste_validade->Data($this->fecha_fact, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha_fact']))
                  {
                      $Campos_Erros['fecha_fact'] = array();
                  }
                  $Campos_Erros['fecha_fact'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_fact']) || !is_array($this->NM_ajax_info['errList']['fecha_fact']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fact'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fact'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['fecha_fact']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['fecha_fact'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha" ; 
              if (!isset($Campos_Erros['fecha_fact']))
              {
                  $Campos_Erros['fecha_fact'] = array();
              }
              $Campos_Erros['fecha_fact'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_fact']) || !is_array($this->NM_ajax_info['errList']['fecha_fact']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fact'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fact'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_fact']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_fact';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
      nm_limpa_hora($this->fecha_fact_hora, $this->field_config['fecha_fact_hora']['time_sep']) ; 
      if ($this->nmgp_opcao == "incluir")
      {
          $Format_Hora = $this->field_config['fecha_fact_hora']['date_format']; 
          nm_limpa_hora($Format_Hora, $this->field_config['fecha_fact_hora']['time_sep']) ; 
          if (trim($this->fecha_fact_hora) != "")  
          { 
              if ($teste_validade->Hora($this->fecha_fact_hora, $Format_Hora) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha_fact_hora']))
                  {
                      $Campos_Erros['fecha_fact_hora'] = array();
                  }
                  $Campos_Erros['fecha_fact_hora'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_fact']) || !is_array($this->NM_ajax_info['errList']['fecha_fact']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fact'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fact'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['fecha_fact_hora']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['fecha_fact_hora'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha" ; 
              if (!isset($Campos_Erros['fecha_fact_hora']))
              {
                  $Campos_Erros['fecha_fact_hora'] = array();
              }
              $Campos_Erros['fecha_fact_hora'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_fact']) || !is_array($this->NM_ajax_info['errList']['fecha_fact']))
                  {
                      $this->NM_ajax_info['errList']['fecha_fact'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_fact'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
      if (isset($Campos_Erros['fecha_fact']) && isset($Campos_Erros['fecha_fact_hora']))
      {
          $this->removeDuplicateDttmError($Campos_Erros['fecha_fact'], $Campos_Erros['fecha_fact_hora']);
          if (empty($Campos_Erros['fecha_fact_hora']))
          {
              unset($Campos_Erros['fecha_fact_hora']);
          }
          if (isset($this->NM_ajax_info['errList']['fecha_fact']))
          {
              $this->NM_ajax_info['errList']['fecha_fact'] = array_unique($this->NM_ajax_info['errList']['fecha_fact']);
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_fact_hora';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_fact_hora

    function ValidateField_doc_factura(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['doc_factura']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['doc_factura'] == "on")) 
      { 
          if ($this->doc_factura == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Número" ; 
              if (!isset($Campos_Erros['doc_factura']))
              {
                  $Campos_Erros['doc_factura'] = array();
              }
              $Campos_Erros['doc_factura'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['doc_factura']) || !is_array($this->NM_ajax_info['errList']['doc_factura']))
                  {
                      $this->NM_ajax_info['errList']['doc_factura'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_factura'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao == "incluir")
      { 
          if (NM_utf8_strlen($this->doc_factura) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Número " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['doc_factura']))
              {
                  $Campos_Erros['doc_factura'] = array();
              }
              $Campos_Erros['doc_factura'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['doc_factura']) || !is_array($this->NM_ajax_info['errList']['doc_factura']))
              {
                  $this->NM_ajax_info['errList']['doc_factura'] = array();
              }
              $this->NM_ajax_info['errList']['doc_factura'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_factura';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_factura

    function ValidateField_cliente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->cliente != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cliente) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cliente: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
                  $Campos_Crit .= "Cliente; " ; 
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['cliente']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['php_cmp_required']['cliente'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Cliente" ; 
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

    function ValidateField_observacion_entrega(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observacion_entrega) > 100) 
          { 
              $hasError = true;
              $Campos_Crit .= "Observación de la entrega " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observacion_entrega']))
              {
                  $Campos_Erros['observacion_entrega'] = array();
              }
              $Campos_Erros['observacion_entrega'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observacion_entrega']) || !is_array($this->NM_ajax_info['errList']['observacion_entrega']))
              {
                  $this->NM_ajax_info['errList']['observacion_entrega'] = array();
              }
              $this->NM_ajax_info['errList']['observacion_entrega'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'observacion_entrega';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_observacion_entrega

    function ValidateField_bodega_entrega(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->bodega_entrega) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'bodega_entrega';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_bodega_entrega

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
    $this->nmgp_dados_form['fecha_fact'] = (strlen(trim($this->fecha_fact)) > 19) ? str_replace(".", ":", $this->fecha_fact) : trim($this->fecha_fact);
    $this->nmgp_dados_form['doc_factura'] = $this->doc_factura;
    $this->nmgp_dados_form['cliente'] = $this->cliente;
    $this->nmgp_dados_form['observacion_entrega'] = $this->observacion_entrega;
    $this->nmgp_dados_form['bodega_entrega'] = $this->bodega_entrega;
    $this->nmgp_dados_form['id_t'] = $this->id_t;
    $this->nmgp_dados_form['identificacion'] = $this->identificacion;
    $this->nmgp_dados_form['fecha_vence'] = $this->fecha_vence;
    $this->nmgp_dados_form['centrocost'] = $this->centrocost;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    $this->nmgp_dados_form['subtotal'] = $this->subtotal;
    $this->nmgp_dados_form['dscto'] = $this->dscto;
    $this->nmgp_dados_form['valor_iva'] = $this->valor_iva;
    $this->nmgp_dados_form['form'] = $this->form;
    $this->nmgp_dados_form['valor_neto'] = $this->valor_neto;
    $this->nmgp_dados_form['valor_pagado'] = $this->valor_pagado;
    $this->nmgp_dados_form['valor_cambio'] = $this->valor_cambio;
    $this->nmgp_dados_form['tipo_pago'] = $this->tipo_pago;
    $this->nmgp_dados_form['reteiva'] = $this->reteiva;
    $this->nmgp_dados_form['reteica'] = $this->reteica;
    $this->nmgp_dados_form['retefuente'] = $this->retefuente;
    $this->nmgp_dados_form['vf_letras'] = $this->vf_letras;
    $this->nmgp_dados_form['tipo_venta'] = $this->tipo_venta;
    $this->nmgp_dados_form['aux_sub'] = $this->aux_sub;
    $this->nmgp_dados_form['pronto_pago'] = $this->pronto_pago;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['observanulacion'] = $this->observanulacion;
    $this->nmgp_dados_form['concepto'] = $this->concepto;
    $this->nmgp_dados_form['cant_total'] = $this->cant_total;
    $this->nmgp_dados_form['flete'] = $this->flete;
    $this->nmgp_dados_form['base'] = $this->base;
    $this->nmgp_dados_form['base_sin_iva'] = $this->base_sin_iva;
    $this->nmgp_dados_form['valor_bruto'] = $this->valor_bruto;
    $this->nmgp_dados_form['base_calculo'] = $this->base_calculo;
    $this->nmgp_dados_form['base_con_iva'] = $this->base_con_iva;
    $this->nmgp_dados_form['bruto_sin_iva'] = $this->bruto_sin_iva;
    $this->nmgp_dados_form['otros_dscto_excento'] = $this->otros_dscto_excento;
    $this->nmgp_dados_form['otros_dscto_gravado'] = $this->otros_dscto_gravado;
    $this->nmgp_dados_form['tipo_cuenta'] = $this->tipo_cuenta;
    $this->nmgp_dados_form['plazo_dias'] = $this->plazo_dias;
    $this->nmgp_dados_form['costo_mcia_gravada'] = $this->costo_mcia_gravada;
    $this->nmgp_dados_form['costo_mcia_excenta'] = $this->costo_mcia_excenta;
    $this->nmgp_dados_form['costo_inv_gravado'] = $this->costo_inv_gravado;
    $this->nmgp_dados_form['costo_inv_excenta'] = $this->costo_inv_excenta;
    $this->nmgp_dados_form['cree'] = $this->cree;
    $this->nmgp_dados_form['descuento_pronto'] = $this->descuento_pronto;
    $this->nmgp_dados_form['factura_enviada'] = $this->factura_enviada;
    $this->nmgp_dados_form['fecha_envio'] = $this->fecha_envio;
    $this->nmgp_dados_form['saldo_credito'] = $this->saldo_credito;
    $this->nmgp_dados_form['observacion'] = $this->observacion;
    $this->nmgp_dados_form['subcentro'] = $this->subcentro;
    $this->nmgp_dados_form['anticipo'] = $this->anticipo;
    $this->nmgp_dados_form['id_ptv'] = $this->id_ptv;
    $this->nmgp_dados_form['resolucion_dian'] = $this->resolucion_dian;
    $this->nmgp_dados_form['usu_ventas'] = $this->usu_ventas;
    $this->nmgp_dados_form['comision_bancaria'] = $this->comision_bancaria;
    $this->nmgp_dados_form['total_adm'] = $this->total_adm;
    $this->nmgp_dados_form['total_imp'] = $this->total_imp;
    $this->nmgp_dados_form['total_uti'] = $this->total_uti;
    $this->nmgp_dados_form['iva_aiu'] = $this->iva_aiu;
    $this->nmgp_dados_form['propina'] = $this->propina;
    $this->nmgp_dados_form['impo_consumo'] = $this->impo_consumo;
    $this->nmgp_dados_form['impo_consumo2'] = $this->impo_consumo2;
    $this->nmgp_dados_form['ajuste'] = $this->ajuste;
    $this->nmgp_dados_form['tipo_res'] = $this->tipo_res;
    $this->nmgp_dados_form['mandante'] = $this->mandante;
    $this->nmgp_dados_form['id_sucursal'] = $this->id_sucursal;
    $this->nmgp_dados_form['municipio'] = $this->municipio;
    $this->nmgp_dados_form['idcaja'] = $this->idcaja;
    $this->nmgp_dados_form['auuix'] = $this->auuix;
    $this->nmgp_dados_form['despacho'] = $this->despacho;
    $this->nmgp_dados_form['datos_adicionales'] = $this->datos_adicionales;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_fact'] = $this->fecha_fact;
      $this->Before_unformat['fecha_fact_hora'] = $this->fecha_fact_hora;
      nm_limpa_data($this->fecha_fact, $this->field_config['fecha_fact']['date_sep']) ; 
      nm_limpa_hora($this->fecha_fact_hora, $this->field_config['fecha_fact']['time_sep']) ; 
      $this->Before_unformat['cliente'] = $this->cliente;
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      $this->Before_unformat['id_t'] = $this->id_t;
      nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
      $this->Before_unformat['fecha_vence'] = $this->fecha_vence;
      $this->Before_unformat['fecha_vence_hora'] = $this->fecha_vence_hora;
      nm_limpa_data($this->fecha_vence, $this->field_config['fecha_vence']['date_sep']) ; 
      nm_limpa_hora($this->fecha_vence_hora, $this->field_config['fecha_vence']['time_sep']) ; 
      $this->Before_unformat['centrocost'] = $this->centrocost;
      nm_limpa_numero($this->centrocost, $this->field_config['centrocost']['symbol_grp']) ; 
      $this->Before_unformat['subtotal'] = $this->subtotal;
      if (!empty($this->field_config['subtotal']['symbol_dec']))
      {
         $this->sc_remove_currency($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_mon']);
         nm_limpa_valor($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp']);
      }
      $this->Before_unformat['dscto'] = $this->dscto;
      if (!empty($this->field_config['dscto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp'], $this->field_config['dscto']['symbol_mon']);
         nm_limpa_valor($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp']);
      }
      $this->Before_unformat['valor_iva'] = $this->valor_iva;
      if (!empty($this->field_config['valor_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_iva, $this->field_config['valor_iva']['symbol_dec'], $this->field_config['valor_iva']['symbol_grp'], $this->field_config['valor_iva']['symbol_mon']);
         nm_limpa_valor($this->valor_iva, $this->field_config['valor_iva']['symbol_dec'], $this->field_config['valor_iva']['symbol_grp']);
      }
      $this->Before_unformat['form'] = $this->form;
      nm_limpa_numero($this->form, $this->field_config['form']['symbol_grp']) ; 
      $this->Before_unformat['valor_neto'] = $this->valor_neto;
      if (!empty($this->field_config['valor_neto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp'], $this->field_config['valor_neto']['symbol_mon']);
         nm_limpa_valor($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp']);
      }
      $this->Before_unformat['valor_pagado'] = $this->valor_pagado;
      if (!empty($this->field_config['valor_pagado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_pagado, $this->field_config['valor_pagado']['symbol_dec'], $this->field_config['valor_pagado']['symbol_grp'], $this->field_config['valor_pagado']['symbol_mon']);
         nm_limpa_valor($this->valor_pagado, $this->field_config['valor_pagado']['symbol_dec'], $this->field_config['valor_pagado']['symbol_grp']);
      }
      $this->Before_unformat['valor_cambio'] = $this->valor_cambio;
      if (!empty($this->field_config['valor_cambio']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_cambio, $this->field_config['valor_cambio']['symbol_dec'], $this->field_config['valor_cambio']['symbol_grp'], $this->field_config['valor_cambio']['symbol_mon']);
         nm_limpa_valor($this->valor_cambio, $this->field_config['valor_cambio']['symbol_dec'], $this->field_config['valor_cambio']['symbol_grp']);
      }
      $this->Before_unformat['tipo_pago'] = $this->tipo_pago;
      nm_limpa_numero($this->tipo_pago, $this->field_config['tipo_pago']['symbol_grp']) ; 
      $this->Before_unformat['reteiva'] = $this->reteiva;
      if (!empty($this->field_config['reteiva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']);
         nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']);
      }
      $this->Before_unformat['reteica'] = $this->reteica;
      if (!empty($this->field_config['reteica']['symbol_dec']))
      {
         $this->sc_remove_currency($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_mon']);
         nm_limpa_valor($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp']);
      }
      $this->Before_unformat['retefuente'] = $this->retefuente;
      if (!empty($this->field_config['retefuente']['symbol_dec']))
      {
         $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']);
         nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']);
      }
      $this->Before_unformat['tipo_venta'] = $this->tipo_venta;
      nm_limpa_numero($this->tipo_venta, $this->field_config['tipo_venta']['symbol_grp']) ; 
      $this->Before_unformat['aux_sub'] = $this->aux_sub;
      nm_limpa_numero($this->aux_sub, $this->field_config['aux_sub']['symbol_grp']) ; 
      $this->Before_unformat['estado'] = $this->estado;
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      $this->Before_unformat['concepto'] = $this->concepto;
      nm_limpa_numero($this->concepto, $this->field_config['concepto']['symbol_grp']) ; 
      $this->Before_unformat['cant_total'] = $this->cant_total;
      if (!empty($this->field_config['cant_total']['symbol_dec']))
      {
         $this->sc_remove_currency($this->cant_total, $this->field_config['cant_total']['symbol_dec'], $this->field_config['cant_total']['symbol_grp'], $this->field_config['cant_total']['symbol_mon']);
         nm_limpa_valor($this->cant_total, $this->field_config['cant_total']['symbol_dec'], $this->field_config['cant_total']['symbol_grp']);
      }
      $this->Before_unformat['flete'] = $this->flete;
      if (!empty($this->field_config['flete']['symbol_dec']))
      {
         $this->sc_remove_currency($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_mon']);
         nm_limpa_valor($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp']);
      }
      $this->Before_unformat['base'] = $this->base;
      if (!empty($this->field_config['base']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_mon']);
         nm_limpa_valor($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp']);
      }
      $this->Before_unformat['base_sin_iva'] = $this->base_sin_iva;
      if (!empty($this->field_config['base_sin_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_mon']);
         nm_limpa_valor($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp']);
      }
      $this->Before_unformat['valor_bruto'] = $this->valor_bruto;
      if (!empty($this->field_config['valor_bruto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp'], $this->field_config['valor_bruto']['symbol_mon']);
         nm_limpa_valor($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp']);
      }
      $this->Before_unformat['base_calculo'] = $this->base_calculo;
      if (!empty($this->field_config['base_calculo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp'], $this->field_config['base_calculo']['symbol_mon']);
         nm_limpa_valor($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp']);
      }
      $this->Before_unformat['base_con_iva'] = $this->base_con_iva;
      if (!empty($this->field_config['base_con_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_mon']);
         nm_limpa_valor($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp']);
      }
      $this->Before_unformat['bruto_sin_iva'] = $this->bruto_sin_iva;
      if (!empty($this->field_config['bruto_sin_iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp'], $this->field_config['bruto_sin_iva']['symbol_mon']);
         nm_limpa_valor($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp']);
      }
      $this->Before_unformat['otros_dscto_excento'] = $this->otros_dscto_excento;
      if (!empty($this->field_config['otros_dscto_excento']['symbol_dec']))
      {
         $this->sc_remove_currency($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_mon']);
         nm_limpa_valor($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp']);
      }
      $this->Before_unformat['otros_dscto_gravado'] = $this->otros_dscto_gravado;
      if (!empty($this->field_config['otros_dscto_gravado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp'], $this->field_config['otros_dscto_gravado']['symbol_mon']);
         nm_limpa_valor($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp']);
      }
      $this->Before_unformat['tipo_cuenta'] = $this->tipo_cuenta;
      nm_limpa_numero($this->tipo_cuenta, $this->field_config['tipo_cuenta']['symbol_grp']) ; 
      $this->Before_unformat['plazo_dias'] = $this->plazo_dias;
      nm_limpa_numero($this->plazo_dias, $this->field_config['plazo_dias']['symbol_grp']) ; 
      $this->Before_unformat['costo_mcia_gravada'] = $this->costo_mcia_gravada;
      if (!empty($this->field_config['costo_mcia_gravada']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_mcia_gravada, $this->field_config['costo_mcia_gravada']['symbol_dec'], $this->field_config['costo_mcia_gravada']['symbol_grp'], $this->field_config['costo_mcia_gravada']['symbol_mon']);
         nm_limpa_valor($this->costo_mcia_gravada, $this->field_config['costo_mcia_gravada']['symbol_dec'], $this->field_config['costo_mcia_gravada']['symbol_grp']);
      }
      $this->Before_unformat['costo_mcia_excenta'] = $this->costo_mcia_excenta;
      if (!empty($this->field_config['costo_mcia_excenta']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_mcia_excenta, $this->field_config['costo_mcia_excenta']['symbol_dec'], $this->field_config['costo_mcia_excenta']['symbol_grp'], $this->field_config['costo_mcia_excenta']['symbol_mon']);
         nm_limpa_valor($this->costo_mcia_excenta, $this->field_config['costo_mcia_excenta']['symbol_dec'], $this->field_config['costo_mcia_excenta']['symbol_grp']);
      }
      $this->Before_unformat['costo_inv_gravado'] = $this->costo_inv_gravado;
      if (!empty($this->field_config['costo_inv_gravado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_inv_gravado, $this->field_config['costo_inv_gravado']['symbol_dec'], $this->field_config['costo_inv_gravado']['symbol_grp'], $this->field_config['costo_inv_gravado']['symbol_mon']);
         nm_limpa_valor($this->costo_inv_gravado, $this->field_config['costo_inv_gravado']['symbol_dec'], $this->field_config['costo_inv_gravado']['symbol_grp']);
      }
      $this->Before_unformat['costo_inv_excenta'] = $this->costo_inv_excenta;
      if (!empty($this->field_config['costo_inv_excenta']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_inv_excenta, $this->field_config['costo_inv_excenta']['symbol_dec'], $this->field_config['costo_inv_excenta']['symbol_grp'], $this->field_config['costo_inv_excenta']['symbol_mon']);
         nm_limpa_valor($this->costo_inv_excenta, $this->field_config['costo_inv_excenta']['symbol_dec'], $this->field_config['costo_inv_excenta']['symbol_grp']);
      }
      $this->Before_unformat['cree'] = $this->cree;
      if (!empty($this->field_config['cree']['symbol_dec']))
      {
         $this->sc_remove_currency($this->cree, $this->field_config['cree']['symbol_dec'], $this->field_config['cree']['symbol_grp'], $this->field_config['cree']['symbol_mon']);
         nm_limpa_valor($this->cree, $this->field_config['cree']['symbol_dec'], $this->field_config['cree']['symbol_grp']);
      }
      $this->Before_unformat['descuento_pronto'] = $this->descuento_pronto;
      if (!empty($this->field_config['descuento_pronto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->descuento_pronto, $this->field_config['descuento_pronto']['symbol_dec'], $this->field_config['descuento_pronto']['symbol_grp'], $this->field_config['descuento_pronto']['symbol_mon']);
         nm_limpa_valor($this->descuento_pronto, $this->field_config['descuento_pronto']['symbol_dec'], $this->field_config['descuento_pronto']['symbol_grp']);
      }
      $this->Before_unformat['factura_enviada'] = $this->factura_enviada;
      nm_limpa_numero($this->factura_enviada, $this->field_config['factura_enviada']['symbol_grp']) ; 
      $this->Before_unformat['fecha_envio'] = $this->fecha_envio;
      $this->Before_unformat['fecha_envio_hora'] = $this->fecha_envio_hora;
      nm_limpa_data($this->fecha_envio, $this->field_config['fecha_envio']['date_sep']) ; 
      nm_limpa_hora($this->fecha_envio_hora, $this->field_config['fecha_envio']['time_sep']) ; 
      $this->Before_unformat['saldo_credito'] = $this->saldo_credito;
      if (!empty($this->field_config['saldo_credito']['symbol_dec']))
      {
         $this->sc_remove_currency($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp'], $this->field_config['saldo_credito']['symbol_mon']);
         nm_limpa_valor($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp']);
      }
      $this->Before_unformat['subcentro'] = $this->subcentro;
      nm_limpa_numero($this->subcentro, $this->field_config['subcentro']['symbol_grp']) ; 
      $this->Before_unformat['anticipo'] = $this->anticipo;
      if (!empty($this->field_config['anticipo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp'], $this->field_config['anticipo']['symbol_mon']);
         nm_limpa_valor($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp']);
      }
      $this->Before_unformat['id_ptv'] = $this->id_ptv;
      nm_limpa_numero($this->id_ptv, $this->field_config['id_ptv']['symbol_grp']) ; 
      $this->Before_unformat['comision_bancaria'] = $this->comision_bancaria;
      if (!empty($this->field_config['comision_bancaria']['symbol_dec']))
      {
         $this->sc_remove_currency($this->comision_bancaria, $this->field_config['comision_bancaria']['symbol_dec'], $this->field_config['comision_bancaria']['symbol_grp'], $this->field_config['comision_bancaria']['symbol_mon']);
         nm_limpa_valor($this->comision_bancaria, $this->field_config['comision_bancaria']['symbol_dec'], $this->field_config['comision_bancaria']['symbol_grp']);
      }
      $this->Before_unformat['total_adm'] = $this->total_adm;
      if (!empty($this->field_config['total_adm']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_adm, $this->field_config['total_adm']['symbol_dec'], $this->field_config['total_adm']['symbol_grp'], $this->field_config['total_adm']['symbol_mon']);
         nm_limpa_valor($this->total_adm, $this->field_config['total_adm']['symbol_dec'], $this->field_config['total_adm']['symbol_grp']);
      }
      $this->Before_unformat['total_imp'] = $this->total_imp;
      if (!empty($this->field_config['total_imp']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_imp, $this->field_config['total_imp']['symbol_dec'], $this->field_config['total_imp']['symbol_grp'], $this->field_config['total_imp']['symbol_mon']);
         nm_limpa_valor($this->total_imp, $this->field_config['total_imp']['symbol_dec'], $this->field_config['total_imp']['symbol_grp']);
      }
      $this->Before_unformat['total_uti'] = $this->total_uti;
      if (!empty($this->field_config['total_uti']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_uti, $this->field_config['total_uti']['symbol_dec'], $this->field_config['total_uti']['symbol_grp'], $this->field_config['total_uti']['symbol_mon']);
         nm_limpa_valor($this->total_uti, $this->field_config['total_uti']['symbol_dec'], $this->field_config['total_uti']['symbol_grp']);
      }
      $this->Before_unformat['iva_aiu'] = $this->iva_aiu;
      if (!empty($this->field_config['iva_aiu']['symbol_dec']))
      {
         $this->sc_remove_currency($this->iva_aiu, $this->field_config['iva_aiu']['symbol_dec'], $this->field_config['iva_aiu']['symbol_grp'], $this->field_config['iva_aiu']['symbol_mon']);
         nm_limpa_valor($this->iva_aiu, $this->field_config['iva_aiu']['symbol_dec'], $this->field_config['iva_aiu']['symbol_grp']);
      }
      $this->Before_unformat['propina'] = $this->propina;
      if (!empty($this->field_config['propina']['symbol_dec']))
      {
         $this->sc_remove_currency($this->propina, $this->field_config['propina']['symbol_dec'], $this->field_config['propina']['symbol_grp'], $this->field_config['propina']['symbol_mon']);
         nm_limpa_valor($this->propina, $this->field_config['propina']['symbol_dec'], $this->field_config['propina']['symbol_grp']);
      }
      $this->Before_unformat['impo_consumo'] = $this->impo_consumo;
      if (!empty($this->field_config['impo_consumo']['symbol_dec']))
      {
         $this->sc_remove_currency($this->impo_consumo, $this->field_config['impo_consumo']['symbol_dec'], $this->field_config['impo_consumo']['symbol_grp'], $this->field_config['impo_consumo']['symbol_mon']);
         nm_limpa_valor($this->impo_consumo, $this->field_config['impo_consumo']['symbol_dec'], $this->field_config['impo_consumo']['symbol_grp']);
      }
      $this->Before_unformat['impo_consumo2'] = $this->impo_consumo2;
      if (!empty($this->field_config['impo_consumo2']['symbol_dec']))
      {
         $this->sc_remove_currency($this->impo_consumo2, $this->field_config['impo_consumo2']['symbol_dec'], $this->field_config['impo_consumo2']['symbol_grp'], $this->field_config['impo_consumo2']['symbol_mon']);
         nm_limpa_valor($this->impo_consumo2, $this->field_config['impo_consumo2']['symbol_dec'], $this->field_config['impo_consumo2']['symbol_grp']);
      }
      $this->Before_unformat['ajuste'] = $this->ajuste;
      if (!empty($this->field_config['ajuste']['symbol_dec']))
      {
         $this->sc_remove_currency($this->ajuste, $this->field_config['ajuste']['symbol_dec'], $this->field_config['ajuste']['symbol_grp'], $this->field_config['ajuste']['symbol_mon']);
         nm_limpa_valor($this->ajuste, $this->field_config['ajuste']['symbol_dec'], $this->field_config['ajuste']['symbol_grp']);
      }
      $this->Before_unformat['tipo_res'] = $this->tipo_res;
      nm_limpa_numero($this->tipo_res, $this->field_config['tipo_res']['symbol_grp']) ; 
      $this->Before_unformat['mandante'] = $this->mandante;
      nm_limpa_numero($this->mandante, $this->field_config['mandante']['symbol_grp']) ; 
      $this->Before_unformat['id_sucursal'] = $this->id_sucursal;
      nm_limpa_numero($this->id_sucursal, $this->field_config['id_sucursal']['symbol_grp']) ; 
      $this->Before_unformat['municipio'] = $this->municipio;
      nm_limpa_numero($this->municipio, $this->field_config['municipio']['symbol_grp']) ; 
      $this->Before_unformat['idcaja'] = $this->idcaja;
      nm_limpa_numero($this->idcaja, $this->field_config['idcaja']['symbol_grp']) ; 
      $this->Before_unformat['despacho'] = $this->despacho;
      nm_limpa_numero($this->despacho, $this->field_config['despacho']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_t")
      {
          nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "centrocost")
      {
          nm_limpa_numero($this->centrocost, $this->field_config['centrocost']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "subtotal")
      {
          if (!empty($this->field_config['subtotal']['symbol_dec']))
          {
             $this->sc_remove_currency($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp'], $this->field_config['subtotal']['symbol_mon']);
             nm_limpa_valor($this->subtotal, $this->field_config['subtotal']['symbol_dec'], $this->field_config['subtotal']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dscto")
      {
          if (!empty($this->field_config['dscto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp'], $this->field_config['dscto']['symbol_mon']);
             nm_limpa_valor($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_iva")
      {
          if (!empty($this->field_config['valor_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_iva, $this->field_config['valor_iva']['symbol_dec'], $this->field_config['valor_iva']['symbol_grp'], $this->field_config['valor_iva']['symbol_mon']);
             nm_limpa_valor($this->valor_iva, $this->field_config['valor_iva']['symbol_dec'], $this->field_config['valor_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "form")
      {
          nm_limpa_numero($this->form, $this->field_config['form']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor_neto")
      {
          if (!empty($this->field_config['valor_neto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp'], $this->field_config['valor_neto']['symbol_mon']);
             nm_limpa_valor($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_pagado")
      {
          if (!empty($this->field_config['valor_pagado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_pagado, $this->field_config['valor_pagado']['symbol_dec'], $this->field_config['valor_pagado']['symbol_grp'], $this->field_config['valor_pagado']['symbol_mon']);
             nm_limpa_valor($this->valor_pagado, $this->field_config['valor_pagado']['symbol_dec'], $this->field_config['valor_pagado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_cambio")
      {
          if (!empty($this->field_config['valor_cambio']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_cambio, $this->field_config['valor_cambio']['symbol_dec'], $this->field_config['valor_cambio']['symbol_grp'], $this->field_config['valor_cambio']['symbol_mon']);
             nm_limpa_valor($this->valor_cambio, $this->field_config['valor_cambio']['symbol_dec'], $this->field_config['valor_cambio']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tipo_pago")
      {
          nm_limpa_numero($this->tipo_pago, $this->field_config['tipo_pago']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "reteiva")
      {
          if (!empty($this->field_config['reteiva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp'], $this->field_config['reteiva']['symbol_mon']);
             nm_limpa_valor($this->reteiva, $this->field_config['reteiva']['symbol_dec'], $this->field_config['reteiva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "reteica")
      {
          if (!empty($this->field_config['reteica']['symbol_dec']))
          {
             $this->sc_remove_currency($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp'], $this->field_config['reteica']['symbol_mon']);
             nm_limpa_valor($this->reteica, $this->field_config['reteica']['symbol_dec'], $this->field_config['reteica']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "retefuente")
      {
          if (!empty($this->field_config['retefuente']['symbol_dec']))
          {
             $this->sc_remove_currency($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp'], $this->field_config['retefuente']['symbol_mon']);
             nm_limpa_valor($this->retefuente, $this->field_config['retefuente']['symbol_dec'], $this->field_config['retefuente']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tipo_venta")
      {
          nm_limpa_numero($this->tipo_venta, $this->field_config['tipo_venta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "aux_sub")
      {
          nm_limpa_numero($this->aux_sub, $this->field_config['aux_sub']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "concepto")
      {
          nm_limpa_numero($this->concepto, $this->field_config['concepto']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cant_total")
      {
          if (!empty($this->field_config['cant_total']['symbol_dec']))
          {
             $this->sc_remove_currency($this->cant_total, $this->field_config['cant_total']['symbol_dec'], $this->field_config['cant_total']['symbol_grp'], $this->field_config['cant_total']['symbol_mon']);
             nm_limpa_valor($this->cant_total, $this->field_config['cant_total']['symbol_dec'], $this->field_config['cant_total']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "flete")
      {
          if (!empty($this->field_config['flete']['symbol_dec']))
          {
             $this->sc_remove_currency($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp'], $this->field_config['flete']['symbol_mon']);
             nm_limpa_valor($this->flete, $this->field_config['flete']['symbol_dec'], $this->field_config['flete']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "base")
      {
          if (!empty($this->field_config['base']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp'], $this->field_config['base']['symbol_mon']);
             nm_limpa_valor($this->base, $this->field_config['base']['symbol_dec'], $this->field_config['base']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "base_sin_iva")
      {
          if (!empty($this->field_config['base_sin_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp'], $this->field_config['base_sin_iva']['symbol_mon']);
             nm_limpa_valor($this->base_sin_iva, $this->field_config['base_sin_iva']['symbol_dec'], $this->field_config['base_sin_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_bruto")
      {
          if (!empty($this->field_config['valor_bruto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp'], $this->field_config['valor_bruto']['symbol_mon']);
             nm_limpa_valor($this->valor_bruto, $this->field_config['valor_bruto']['symbol_dec'], $this->field_config['valor_bruto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "base_calculo")
      {
          if (!empty($this->field_config['base_calculo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp'], $this->field_config['base_calculo']['symbol_mon']);
             nm_limpa_valor($this->base_calculo, $this->field_config['base_calculo']['symbol_dec'], $this->field_config['base_calculo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "base_con_iva")
      {
          if (!empty($this->field_config['base_con_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp'], $this->field_config['base_con_iva']['symbol_mon']);
             nm_limpa_valor($this->base_con_iva, $this->field_config['base_con_iva']['symbol_dec'], $this->field_config['base_con_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "bruto_sin_iva")
      {
          if (!empty($this->field_config['bruto_sin_iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp'], $this->field_config['bruto_sin_iva']['symbol_mon']);
             nm_limpa_valor($this->bruto_sin_iva, $this->field_config['bruto_sin_iva']['symbol_dec'], $this->field_config['bruto_sin_iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "otros_dscto_excento")
      {
          if (!empty($this->field_config['otros_dscto_excento']['symbol_dec']))
          {
             $this->sc_remove_currency($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp'], $this->field_config['otros_dscto_excento']['symbol_mon']);
             nm_limpa_valor($this->otros_dscto_excento, $this->field_config['otros_dscto_excento']['symbol_dec'], $this->field_config['otros_dscto_excento']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "otros_dscto_gravado")
      {
          if (!empty($this->field_config['otros_dscto_gravado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp'], $this->field_config['otros_dscto_gravado']['symbol_mon']);
             nm_limpa_valor($this->otros_dscto_gravado, $this->field_config['otros_dscto_gravado']['symbol_dec'], $this->field_config['otros_dscto_gravado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tipo_cuenta")
      {
          nm_limpa_numero($this->tipo_cuenta, $this->field_config['tipo_cuenta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "plazo_dias")
      {
          nm_limpa_numero($this->plazo_dias, $this->field_config['plazo_dias']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "costo_mcia_gravada")
      {
          if (!empty($this->field_config['costo_mcia_gravada']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_mcia_gravada, $this->field_config['costo_mcia_gravada']['symbol_dec'], $this->field_config['costo_mcia_gravada']['symbol_grp'], $this->field_config['costo_mcia_gravada']['symbol_mon']);
             nm_limpa_valor($this->costo_mcia_gravada, $this->field_config['costo_mcia_gravada']['symbol_dec'], $this->field_config['costo_mcia_gravada']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "costo_mcia_excenta")
      {
          if (!empty($this->field_config['costo_mcia_excenta']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_mcia_excenta, $this->field_config['costo_mcia_excenta']['symbol_dec'], $this->field_config['costo_mcia_excenta']['symbol_grp'], $this->field_config['costo_mcia_excenta']['symbol_mon']);
             nm_limpa_valor($this->costo_mcia_excenta, $this->field_config['costo_mcia_excenta']['symbol_dec'], $this->field_config['costo_mcia_excenta']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "costo_inv_gravado")
      {
          if (!empty($this->field_config['costo_inv_gravado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_inv_gravado, $this->field_config['costo_inv_gravado']['symbol_dec'], $this->field_config['costo_inv_gravado']['symbol_grp'], $this->field_config['costo_inv_gravado']['symbol_mon']);
             nm_limpa_valor($this->costo_inv_gravado, $this->field_config['costo_inv_gravado']['symbol_dec'], $this->field_config['costo_inv_gravado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "costo_inv_excenta")
      {
          if (!empty($this->field_config['costo_inv_excenta']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_inv_excenta, $this->field_config['costo_inv_excenta']['symbol_dec'], $this->field_config['costo_inv_excenta']['symbol_grp'], $this->field_config['costo_inv_excenta']['symbol_mon']);
             nm_limpa_valor($this->costo_inv_excenta, $this->field_config['costo_inv_excenta']['symbol_dec'], $this->field_config['costo_inv_excenta']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "cree")
      {
          if (!empty($this->field_config['cree']['symbol_dec']))
          {
             $this->sc_remove_currency($this->cree, $this->field_config['cree']['symbol_dec'], $this->field_config['cree']['symbol_grp'], $this->field_config['cree']['symbol_mon']);
             nm_limpa_valor($this->cree, $this->field_config['cree']['symbol_dec'], $this->field_config['cree']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "descuento_pronto")
      {
          if (!empty($this->field_config['descuento_pronto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->descuento_pronto, $this->field_config['descuento_pronto']['symbol_dec'], $this->field_config['descuento_pronto']['symbol_grp'], $this->field_config['descuento_pronto']['symbol_mon']);
             nm_limpa_valor($this->descuento_pronto, $this->field_config['descuento_pronto']['symbol_dec'], $this->field_config['descuento_pronto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "factura_enviada")
      {
          nm_limpa_numero($this->factura_enviada, $this->field_config['factura_enviada']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "saldo_credito")
      {
          if (!empty($this->field_config['saldo_credito']['symbol_dec']))
          {
             $this->sc_remove_currency($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp'], $this->field_config['saldo_credito']['symbol_mon']);
             nm_limpa_valor($this->saldo_credito, $this->field_config['saldo_credito']['symbol_dec'], $this->field_config['saldo_credito']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "subcentro")
      {
          nm_limpa_numero($this->subcentro, $this->field_config['subcentro']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "anticipo")
      {
          if (!empty($this->field_config['anticipo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp'], $this->field_config['anticipo']['symbol_mon']);
             nm_limpa_valor($this->anticipo, $this->field_config['anticipo']['symbol_dec'], $this->field_config['anticipo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_ptv")
      {
          nm_limpa_numero($this->id_ptv, $this->field_config['id_ptv']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "comision_bancaria")
      {
          if (!empty($this->field_config['comision_bancaria']['symbol_dec']))
          {
             $this->sc_remove_currency($this->comision_bancaria, $this->field_config['comision_bancaria']['symbol_dec'], $this->field_config['comision_bancaria']['symbol_grp'], $this->field_config['comision_bancaria']['symbol_mon']);
             nm_limpa_valor($this->comision_bancaria, $this->field_config['comision_bancaria']['symbol_dec'], $this->field_config['comision_bancaria']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total_adm")
      {
          if (!empty($this->field_config['total_adm']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total_adm, $this->field_config['total_adm']['symbol_dec'], $this->field_config['total_adm']['symbol_grp'], $this->field_config['total_adm']['symbol_mon']);
             nm_limpa_valor($this->total_adm, $this->field_config['total_adm']['symbol_dec'], $this->field_config['total_adm']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total_imp")
      {
          if (!empty($this->field_config['total_imp']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total_imp, $this->field_config['total_imp']['symbol_dec'], $this->field_config['total_imp']['symbol_grp'], $this->field_config['total_imp']['symbol_mon']);
             nm_limpa_valor($this->total_imp, $this->field_config['total_imp']['symbol_dec'], $this->field_config['total_imp']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total_uti")
      {
          if (!empty($this->field_config['total_uti']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total_uti, $this->field_config['total_uti']['symbol_dec'], $this->field_config['total_uti']['symbol_grp'], $this->field_config['total_uti']['symbol_mon']);
             nm_limpa_valor($this->total_uti, $this->field_config['total_uti']['symbol_dec'], $this->field_config['total_uti']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "iva_aiu")
      {
          if (!empty($this->field_config['iva_aiu']['symbol_dec']))
          {
             $this->sc_remove_currency($this->iva_aiu, $this->field_config['iva_aiu']['symbol_dec'], $this->field_config['iva_aiu']['symbol_grp'], $this->field_config['iva_aiu']['symbol_mon']);
             nm_limpa_valor($this->iva_aiu, $this->field_config['iva_aiu']['symbol_dec'], $this->field_config['iva_aiu']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "propina")
      {
          if (!empty($this->field_config['propina']['symbol_dec']))
          {
             $this->sc_remove_currency($this->propina, $this->field_config['propina']['symbol_dec'], $this->field_config['propina']['symbol_grp'], $this->field_config['propina']['symbol_mon']);
             nm_limpa_valor($this->propina, $this->field_config['propina']['symbol_dec'], $this->field_config['propina']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "impo_consumo")
      {
          if (!empty($this->field_config['impo_consumo']['symbol_dec']))
          {
             $this->sc_remove_currency($this->impo_consumo, $this->field_config['impo_consumo']['symbol_dec'], $this->field_config['impo_consumo']['symbol_grp'], $this->field_config['impo_consumo']['symbol_mon']);
             nm_limpa_valor($this->impo_consumo, $this->field_config['impo_consumo']['symbol_dec'], $this->field_config['impo_consumo']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "impo_consumo2")
      {
          if (!empty($this->field_config['impo_consumo2']['symbol_dec']))
          {
             $this->sc_remove_currency($this->impo_consumo2, $this->field_config['impo_consumo2']['symbol_dec'], $this->field_config['impo_consumo2']['symbol_grp'], $this->field_config['impo_consumo2']['symbol_mon']);
             nm_limpa_valor($this->impo_consumo2, $this->field_config['impo_consumo2']['symbol_dec'], $this->field_config['impo_consumo2']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "ajuste")
      {
          if (!empty($this->field_config['ajuste']['symbol_dec']))
          {
             $this->sc_remove_currency($this->ajuste, $this->field_config['ajuste']['symbol_dec'], $this->field_config['ajuste']['symbol_grp'], $this->field_config['ajuste']['symbol_mon']);
             nm_limpa_valor($this->ajuste, $this->field_config['ajuste']['symbol_dec'], $this->field_config['ajuste']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tipo_res")
      {
          nm_limpa_numero($this->tipo_res, $this->field_config['tipo_res']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "mandante")
      {
          nm_limpa_numero($this->mandante, $this->field_config['mandante']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_sucursal")
      {
          nm_limpa_numero($this->id_sucursal, $this->field_config['id_sucursal']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "municipio")
      {
          nm_limpa_numero($this->municipio, $this->field_config['municipio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "idcaja")
      {
          nm_limpa_numero($this->idcaja, $this->field_config['idcaja']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "despacho")
      {
          nm_limpa_numero($this->despacho, $this->field_config['despacho']['symbol_grp']) ; 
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
      if ((!empty($this->fecha_fact) && 'null' != $this->fecha_fact) || (!empty($format_fields) && isset($format_fields['fecha_fact'])))
      {
          $nm_separa_data = strpos($this->field_config['fecha_fact']['date_format'], ";") ;
          $guarda_format_hora = $this->field_config['fecha_fact']['date_format'];
          $this->field_config['fecha_fact']['date_format'] = substr($this->field_config['fecha_fact']['date_format'], 0, $nm_separa_data) ;
          $separador = strpos($this->fecha_fact, " ") ; 
          $this->fecha_fact_hora = substr($this->fecha_fact, $separador + 1) ; 
          $this->fecha_fact = substr($this->fecha_fact, 0, $separador) ; 
          nm_volta_data($this->fecha_fact, $this->field_config['fecha_fact']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_fact, $this->field_config['fecha_fact']['date_format'], $this->field_config['fecha_fact']['date_sep']) ;  
          $this->field_config['fecha_fact']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_volta_hora($this->fecha_fact_hora, $this->field_config['fecha_fact']['date_format']) ; 
          nmgp_Form_Hora($this->fecha_fact_hora, $this->field_config['fecha_fact']['date_format'], $this->field_config['fecha_fact']['time_sep']) ;  
          $this->field_config['fecha_fact']['date_format'] = $guarda_format_hora ;
      }
      elseif ('null' == $this->fecha_fact || '' == $this->fecha_fact)
      {
          $this->fecha_fact_hora = '';
          $this->fecha_fact = '';
      }
      if ('' !== $this->cliente || (!empty($format_fields) && isset($format_fields['cliente'])))
      {
          nmgp_Form_Num_Val($this->cliente, $this->field_config['cliente']['symbol_grp'], $this->field_config['cliente']['symbol_dec'], "0", "S", $this->field_config['cliente']['format_neg'], "", "", "-", $this->field_config['cliente']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_fact']['date_format'];
      if ($this->fecha_fact != "")  
      { 
          $nm_separa_data = strpos($this->field_config['fecha_fact']['date_format'], ";") ;
          $this->field_config['fecha_fact']['date_format'] = substr($this->field_config['fecha_fact']['date_format'], 0, $nm_separa_data) ;
          nm_conv_data($this->fecha_fact, $this->field_config['fecha_fact']['date_format']) ; 
          if ('pdo_sqlsrv' == strtolower($this->Ini->nm_tpbanco) || 'pdo_dblib' == strtolower($this->Ini->nm_tpbanco))
          {
              $this->fecha_fact = str_replace('-', '', $this->fecha_fact);
          }
          $this->field_config['fecha_fact']['date_format'] = substr($guarda_format_hora, $nm_separa_data + 1) ;
          nm_conv_hora($this->fecha_fact_hora, $this->field_config['fecha_fact']['date_format']) ; 
          if ($this->fecha_fact_hora == "" )  
          { 
              $this->fecha_fact_hora = "00:00:00:000" ; 
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          {
              $this->fecha_fact_hora = substr($this->fecha_fact_hora, 0, -4) . "." . substr($this->fecha_fact_hora, -3);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha_fact_hora = substr($this->fecha_fact_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha_fact_hora = substr($this->fecha_fact_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha_fact_hora = substr($this->fecha_fact_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha_fact_hora = substr($this->fecha_fact_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha_fact_hora = substr($this->fecha_fact_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $this->fecha_fact_hora = substr($this->fecha_fact_hora, 0, -4);
          }
          if ($this->fecha_fact != "")  
          { 
              $this->fecha_fact .= " " . $this->fecha_fact_hora ; 
          }
      } 
      if ($this->fecha_fact == "" && $use_null)  
      { 
          $this->fecha_fact = "null" ; 
      } 
      $this->field_config['fecha_fact']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_fecha_fact();
          $this->ajax_return_values_doc_factura();
          $this->ajax_return_values_cliente();
          $this->ajax_return_values_observacion_entrega();
          $this->ajax_return_values_bodega_entrega();
          $this->ajax_return_values_id_t();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_t']['keyVal'] = form_entrega_parcial_factura_caja_mob_pack_protect_string($this->nmgp_dados_form['id_t']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['foreign_key']['id_factura'] = $this->nmgp_dados_form['id_t'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['where_filter'] = "id_factura = " . $this->nmgp_dados_form['id_t'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['where_detal']  = "id_factura = " . $this->nmgp_dados_form['id_t'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['form_entrega_parcial_factura_detalle_caja_mob_script_case_init'] ]['form_entrega_parcial_factura_detalle_caja_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- fecha_fact
   function ajax_return_values_fecha_fact($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_fact", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->fecha_fact);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['fecha_fact'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($this->fecha_fact . ' ' . $this->fecha_fact_hora),
               'labList' => array($this->form_format_readonly("fecha_fact", $this->form_encode_input($sTmpValue))),
              );
          }
   }

          //----- doc_factura
   function ajax_return_values_doc_factura($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_factura", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_factura);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_factura'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($this->form_encode_input($sTmpValue)),
               'labList' => array($this->form_format_readonly("doc_factura", $this->form_encode_input($sTmpValue))),
              );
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_fecha_fact = $this->fecha_fact;
   $old_value_fecha_fact_hora = $this->fecha_fact_hora;
   $old_value_cliente = $this->cliente;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente");

   $unformatted_value_fecha_fact = $this->fecha_fact;
   $unformatted_value_fecha_fact_hora = $this->fecha_fact_hora;
   $unformatted_value_cliente = $this->cliente;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->fecha_fact = $old_value_fecha_fact;
   $this->fecha_fact_hora = $old_value_fecha_fact_hora;
   $this->cliente = $old_value_cliente;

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
              $aLookup[] = array(form_entrega_parcial_factura_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_entrega_parcial_factura_caja_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          $Nm_tp_obj = (isset($this->nmgp_refresh_fields) && in_array("cliente", $this->nmgp_refresh_fields)) ? 'text' : 'text';
          $this->NM_ajax_info['fldList']['cliente'] = array(
                       'row'    => '',
               'type'    => $Nm_tp_obj,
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
          $val_output = isset($aLookup[0][form_entrega_parcial_factura_caja_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cliente))]) ? $aLookup[0][form_entrega_parcial_factura_caja_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cliente))] : "";
          $this->NM_ajax_info['fldList']['cliente_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- observacion_entrega
   function ajax_return_values_observacion_entrega($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("observacion_entrega", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->observacion_entrega);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['observacion_entrega'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- bodega_entrega
   function ajax_return_values_bodega_entrega($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("bodega_entrega", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->bodega_entrega);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['bodega_entrega'] = array(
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
               'labList' => array($this->form_format_readonly("id_t", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['upload_dir'][$fieldName][] = $newName;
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
      $this->subtotal = str_replace($sc_parm1, $sc_parm2, $this->subtotal); 
      $this->dscto = str_replace($sc_parm1, $sc_parm2, $this->dscto); 
      $this->valor_iva = str_replace($sc_parm1, $sc_parm2, $this->valor_iva); 
      $this->valor_neto = str_replace($sc_parm1, $sc_parm2, $this->valor_neto); 
      $this->valor_pagado = str_replace($sc_parm1, $sc_parm2, $this->valor_pagado); 
      $this->valor_cambio = str_replace($sc_parm1, $sc_parm2, $this->valor_cambio); 
      $this->reteiva = str_replace($sc_parm1, $sc_parm2, $this->reteiva); 
      $this->reteica = str_replace($sc_parm1, $sc_parm2, $this->reteica); 
      $this->retefuente = str_replace($sc_parm1, $sc_parm2, $this->retefuente); 
      $this->cant_total = str_replace($sc_parm1, $sc_parm2, $this->cant_total); 
      $this->flete = str_replace($sc_parm1, $sc_parm2, $this->flete); 
      $this->base = str_replace($sc_parm1, $sc_parm2, $this->base); 
      $this->base_sin_iva = str_replace($sc_parm1, $sc_parm2, $this->base_sin_iva); 
      $this->valor_bruto = str_replace($sc_parm1, $sc_parm2, $this->valor_bruto); 
      $this->base_calculo = str_replace($sc_parm1, $sc_parm2, $this->base_calculo); 
      $this->base_con_iva = str_replace($sc_parm1, $sc_parm2, $this->base_con_iva); 
      $this->bruto_sin_iva = str_replace($sc_parm1, $sc_parm2, $this->bruto_sin_iva); 
      $this->otros_dscto_excento = str_replace($sc_parm1, $sc_parm2, $this->otros_dscto_excento); 
      $this->otros_dscto_gravado = str_replace($sc_parm1, $sc_parm2, $this->otros_dscto_gravado); 
      $this->costo_mcia_gravada = str_replace($sc_parm1, $sc_parm2, $this->costo_mcia_gravada); 
      $this->costo_mcia_excenta = str_replace($sc_parm1, $sc_parm2, $this->costo_mcia_excenta); 
      $this->costo_inv_gravado = str_replace($sc_parm1, $sc_parm2, $this->costo_inv_gravado); 
      $this->costo_inv_excenta = str_replace($sc_parm1, $sc_parm2, $this->costo_inv_excenta); 
      $this->cree = str_replace($sc_parm1, $sc_parm2, $this->cree); 
      $this->descuento_pronto = str_replace($sc_parm1, $sc_parm2, $this->descuento_pronto); 
      $this->saldo_credito = str_replace($sc_parm1, $sc_parm2, $this->saldo_credito); 
      $this->anticipo = str_replace($sc_parm1, $sc_parm2, $this->anticipo); 
      $this->comision_bancaria = str_replace($sc_parm1, $sc_parm2, $this->comision_bancaria); 
      $this->total_adm = str_replace($sc_parm1, $sc_parm2, $this->total_adm); 
      $this->total_imp = str_replace($sc_parm1, $sc_parm2, $this->total_imp); 
      $this->total_uti = str_replace($sc_parm1, $sc_parm2, $this->total_uti); 
      $this->iva_aiu = str_replace($sc_parm1, $sc_parm2, $this->iva_aiu); 
      $this->propina = str_replace($sc_parm1, $sc_parm2, $this->propina); 
      $this->impo_consumo = str_replace($sc_parm1, $sc_parm2, $this->impo_consumo); 
      $this->impo_consumo2 = str_replace($sc_parm1, $sc_parm2, $this->impo_consumo2); 
      $this->ajuste = str_replace($sc_parm1, $sc_parm2, $this->ajuste); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->subtotal = "'" . $this->subtotal . "'";
      $this->dscto = "'" . $this->dscto . "'";
      $this->valor_iva = "'" . $this->valor_iva . "'";
      $this->valor_neto = "'" . $this->valor_neto . "'";
      $this->valor_pagado = "'" . $this->valor_pagado . "'";
      $this->valor_cambio = "'" . $this->valor_cambio . "'";
      $this->reteiva = "'" . $this->reteiva . "'";
      $this->reteica = "'" . $this->reteica . "'";
      $this->retefuente = "'" . $this->retefuente . "'";
      $this->cant_total = "'" . $this->cant_total . "'";
      $this->flete = "'" . $this->flete . "'";
      $this->base = "'" . $this->base . "'";
      $this->base_sin_iva = "'" . $this->base_sin_iva . "'";
      $this->valor_bruto = "'" . $this->valor_bruto . "'";
      $this->base_calculo = "'" . $this->base_calculo . "'";
      $this->base_con_iva = "'" . $this->base_con_iva . "'";
      $this->bruto_sin_iva = "'" . $this->bruto_sin_iva . "'";
      $this->otros_dscto_excento = "'" . $this->otros_dscto_excento . "'";
      $this->otros_dscto_gravado = "'" . $this->otros_dscto_gravado . "'";
      $this->costo_mcia_gravada = "'" . $this->costo_mcia_gravada . "'";
      $this->costo_mcia_excenta = "'" . $this->costo_mcia_excenta . "'";
      $this->costo_inv_gravado = "'" . $this->costo_inv_gravado . "'";
      $this->costo_inv_excenta = "'" . $this->costo_inv_excenta . "'";
      $this->cree = "'" . $this->cree . "'";
      $this->descuento_pronto = "'" . $this->descuento_pronto . "'";
      $this->saldo_credito = "'" . $this->saldo_credito . "'";
      $this->anticipo = "'" . $this->anticipo . "'";
      $this->comision_bancaria = "'" . $this->comision_bancaria . "'";
      $this->total_adm = "'" . $this->total_adm . "'";
      $this->total_imp = "'" . $this->total_imp . "'";
      $this->total_uti = "'" . $this->total_uti . "'";
      $this->iva_aiu = "'" . $this->iva_aiu . "'";
      $this->propina = "'" . $this->propina . "'";
      $this->impo_consumo = "'" . $this->impo_consumo . "'";
      $this->impo_consumo2 = "'" . $this->impo_consumo2 . "'";
      $this->ajuste = "'" . $this->ajuste . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->subtotal = str_replace("'", "", $this->subtotal); 
      $this->dscto = str_replace("'", "", $this->dscto); 
      $this->valor_iva = str_replace("'", "", $this->valor_iva); 
      $this->valor_neto = str_replace("'", "", $this->valor_neto); 
      $this->valor_pagado = str_replace("'", "", $this->valor_pagado); 
      $this->valor_cambio = str_replace("'", "", $this->valor_cambio); 
      $this->reteiva = str_replace("'", "", $this->reteiva); 
      $this->reteica = str_replace("'", "", $this->reteica); 
      $this->retefuente = str_replace("'", "", $this->retefuente); 
      $this->cant_total = str_replace("'", "", $this->cant_total); 
      $this->flete = str_replace("'", "", $this->flete); 
      $this->base = str_replace("'", "", $this->base); 
      $this->base_sin_iva = str_replace("'", "", $this->base_sin_iva); 
      $this->valor_bruto = str_replace("'", "", $this->valor_bruto); 
      $this->base_calculo = str_replace("'", "", $this->base_calculo); 
      $this->base_con_iva = str_replace("'", "", $this->base_con_iva); 
      $this->bruto_sin_iva = str_replace("'", "", $this->bruto_sin_iva); 
      $this->otros_dscto_excento = str_replace("'", "", $this->otros_dscto_excento); 
      $this->otros_dscto_gravado = str_replace("'", "", $this->otros_dscto_gravado); 
      $this->costo_mcia_gravada = str_replace("'", "", $this->costo_mcia_gravada); 
      $this->costo_mcia_excenta = str_replace("'", "", $this->costo_mcia_excenta); 
      $this->costo_inv_gravado = str_replace("'", "", $this->costo_inv_gravado); 
      $this->costo_inv_excenta = str_replace("'", "", $this->costo_inv_excenta); 
      $this->cree = str_replace("'", "", $this->cree); 
      $this->descuento_pronto = str_replace("'", "", $this->descuento_pronto); 
      $this->saldo_credito = str_replace("'", "", $this->saldo_credito); 
      $this->anticipo = str_replace("'", "", $this->anticipo); 
      $this->comision_bancaria = str_replace("'", "", $this->comision_bancaria); 
      $this->total_adm = str_replace("'", "", $this->total_adm); 
      $this->total_imp = str_replace("'", "", $this->total_imp); 
      $this->total_uti = str_replace("'", "", $this->total_uti); 
      $this->iva_aiu = str_replace("'", "", $this->iva_aiu); 
      $this->propina = str_replace("'", "", $this->propina); 
      $this->impo_consumo = str_replace("'", "", $this->impo_consumo); 
      $this->impo_consumo2 = str_replace("'", "", $this->impo_consumo2); 
      $this->ajuste = str_replace("'", "", $this->ajuste); 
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
      $NM_val_form['fecha_fact'] = $this->fecha_fact;
      $NM_val_form['doc_factura'] = $this->doc_factura;
      $NM_val_form['cliente'] = $this->cliente;
      $NM_val_form['observacion_entrega'] = $this->observacion_entrega;
      $NM_val_form['bodega_entrega'] = $this->bodega_entrega;
      $NM_val_form['id_t'] = $this->id_t;
      $NM_val_form['identificacion'] = $this->identificacion;
      $NM_val_form['fecha_vence'] = $this->fecha_vence;
      $NM_val_form['centrocost'] = $this->centrocost;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['subtotal'] = $this->subtotal;
      $NM_val_form['dscto'] = $this->dscto;
      $NM_val_form['valor_iva'] = $this->valor_iva;
      $NM_val_form['form'] = $this->form;
      $NM_val_form['valor_neto'] = $this->valor_neto;
      $NM_val_form['valor_pagado'] = $this->valor_pagado;
      $NM_val_form['valor_cambio'] = $this->valor_cambio;
      $NM_val_form['tipo_pago'] = $this->tipo_pago;
      $NM_val_form['reteiva'] = $this->reteiva;
      $NM_val_form['reteica'] = $this->reteica;
      $NM_val_form['retefuente'] = $this->retefuente;
      $NM_val_form['vf_letras'] = $this->vf_letras;
      $NM_val_form['tipo_venta'] = $this->tipo_venta;
      $NM_val_form['aux_sub'] = $this->aux_sub;
      $NM_val_form['pronto_pago'] = $this->pronto_pago;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['observanulacion'] = $this->observanulacion;
      $NM_val_form['concepto'] = $this->concepto;
      $NM_val_form['cant_total'] = $this->cant_total;
      $NM_val_form['flete'] = $this->flete;
      $NM_val_form['base'] = $this->base;
      $NM_val_form['base_sin_iva'] = $this->base_sin_iva;
      $NM_val_form['valor_bruto'] = $this->valor_bruto;
      $NM_val_form['base_calculo'] = $this->base_calculo;
      $NM_val_form['base_con_iva'] = $this->base_con_iva;
      $NM_val_form['bruto_sin_iva'] = $this->bruto_sin_iva;
      $NM_val_form['otros_dscto_excento'] = $this->otros_dscto_excento;
      $NM_val_form['otros_dscto_gravado'] = $this->otros_dscto_gravado;
      $NM_val_form['tipo_cuenta'] = $this->tipo_cuenta;
      $NM_val_form['plazo_dias'] = $this->plazo_dias;
      $NM_val_form['costo_mcia_gravada'] = $this->costo_mcia_gravada;
      $NM_val_form['costo_mcia_excenta'] = $this->costo_mcia_excenta;
      $NM_val_form['costo_inv_gravado'] = $this->costo_inv_gravado;
      $NM_val_form['costo_inv_excenta'] = $this->costo_inv_excenta;
      $NM_val_form['cree'] = $this->cree;
      $NM_val_form['descuento_pronto'] = $this->descuento_pronto;
      $NM_val_form['factura_enviada'] = $this->factura_enviada;
      $NM_val_form['fecha_envio'] = $this->fecha_envio;
      $NM_val_form['saldo_credito'] = $this->saldo_credito;
      $NM_val_form['observacion'] = $this->observacion;
      $NM_val_form['subcentro'] = $this->subcentro;
      $NM_val_form['anticipo'] = $this->anticipo;
      $NM_val_form['id_ptv'] = $this->id_ptv;
      $NM_val_form['resolucion_dian'] = $this->resolucion_dian;
      $NM_val_form['usu_ventas'] = $this->usu_ventas;
      $NM_val_form['comision_bancaria'] = $this->comision_bancaria;
      $NM_val_form['total_adm'] = $this->total_adm;
      $NM_val_form['total_imp'] = $this->total_imp;
      $NM_val_form['total_uti'] = $this->total_uti;
      $NM_val_form['iva_aiu'] = $this->iva_aiu;
      $NM_val_form['propina'] = $this->propina;
      $NM_val_form['impo_consumo'] = $this->impo_consumo;
      $NM_val_form['impo_consumo2'] = $this->impo_consumo2;
      $NM_val_form['ajuste'] = $this->ajuste;
      $NM_val_form['tipo_res'] = $this->tipo_res;
      $NM_val_form['mandante'] = $this->mandante;
      $NM_val_form['id_sucursal'] = $this->id_sucursal;
      $NM_val_form['municipio'] = $this->municipio;
      $NM_val_form['idcaja'] = $this->idcaja;
      $NM_val_form['auuix'] = $this->auuix;
      $NM_val_form['despacho'] = $this->despacho;
      $NM_val_form['datos_adicionales'] = $this->datos_adicionales;
      if ($this->id_t === "" || is_null($this->id_t))  
      { 
          $this->id_t = 0;
      } 
      if ($this->cliente === "" || is_null($this->cliente))  
      { 
          $this->cliente = 0;
          $this->sc_force_zero[] = 'cliente';
      } 
      if ($this->centrocost === "" || is_null($this->centrocost))  
      { 
          $this->centrocost = 0;
          $this->sc_force_zero[] = 'centrocost';
      } 
      if ($this->subtotal === "" || is_null($this->subtotal))  
      { 
          $this->subtotal = 0;
          $this->sc_force_zero[] = 'subtotal';
      } 
      if ($this->dscto === "" || is_null($this->dscto))  
      { 
          $this->dscto = 0;
          $this->sc_force_zero[] = 'dscto';
      } 
      if ($this->valor_iva === "" || is_null($this->valor_iva))  
      { 
          $this->valor_iva = 0;
          $this->sc_force_zero[] = 'valor_iva';
      } 
      if ($this->form === "" || is_null($this->form))  
      { 
          $this->form = 0;
          $this->sc_force_zero[] = 'form';
      } 
      if ($this->valor_neto === "" || is_null($this->valor_neto))  
      { 
          $this->valor_neto = 0;
          $this->sc_force_zero[] = 'valor_neto';
      } 
      if ($this->valor_pagado === "" || is_null($this->valor_pagado))  
      { 
          $this->valor_pagado = 0;
          $this->sc_force_zero[] = 'valor_pagado';
      } 
      if ($this->valor_cambio === "" || is_null($this->valor_cambio))  
      { 
          $this->valor_cambio = 0;
          $this->sc_force_zero[] = 'valor_cambio';
      } 
      if ($this->tipo_pago === "" || is_null($this->tipo_pago))  
      { 
          $this->tipo_pago = 0;
          $this->sc_force_zero[] = 'tipo_pago';
      } 
      if ($this->reteiva === "" || is_null($this->reteiva))  
      { 
          $this->reteiva = 0;
          $this->sc_force_zero[] = 'reteiva';
      } 
      if ($this->reteica === "" || is_null($this->reteica))  
      { 
          $this->reteica = 0;
          $this->sc_force_zero[] = 'reteica';
      } 
      if ($this->retefuente === "" || is_null($this->retefuente))  
      { 
          $this->retefuente = 0;
          $this->sc_force_zero[] = 'retefuente';
      } 
      if ($this->tipo_venta === "" || is_null($this->tipo_venta))  
      { 
          $this->tipo_venta = 0;
          $this->sc_force_zero[] = 'tipo_venta';
      } 
      if ($this->aux_sub === "" || is_null($this->aux_sub))  
      { 
          $this->aux_sub = 0;
          $this->sc_force_zero[] = 'aux_sub';
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->concepto === "" || is_null($this->concepto))  
      { 
          $this->concepto = 0;
          $this->sc_force_zero[] = 'concepto';
      } 
      if ($this->cant_total === "" || is_null($this->cant_total))  
      { 
          $this->cant_total = 0;
          $this->sc_force_zero[] = 'cant_total';
      } 
      if ($this->flete === "" || is_null($this->flete))  
      { 
          $this->flete = 0;
          $this->sc_force_zero[] = 'flete';
      } 
      if ($this->base === "" || is_null($this->base))  
      { 
          $this->base = 0;
          $this->sc_force_zero[] = 'base';
      } 
      if ($this->base_sin_iva === "" || is_null($this->base_sin_iva))  
      { 
          $this->base_sin_iva = 0;
          $this->sc_force_zero[] = 'base_sin_iva';
      } 
      if ($this->valor_bruto === "" || is_null($this->valor_bruto))  
      { 
          $this->valor_bruto = 0;
          $this->sc_force_zero[] = 'valor_bruto';
      } 
      if ($this->base_calculo === "" || is_null($this->base_calculo))  
      { 
          $this->base_calculo = 0;
          $this->sc_force_zero[] = 'base_calculo';
      } 
      if ($this->base_con_iva === "" || is_null($this->base_con_iva))  
      { 
          $this->base_con_iva = 0;
          $this->sc_force_zero[] = 'base_con_iva';
      } 
      if ($this->bruto_sin_iva === "" || is_null($this->bruto_sin_iva))  
      { 
          $this->bruto_sin_iva = 0;
          $this->sc_force_zero[] = 'bruto_sin_iva';
      } 
      if ($this->otros_dscto_excento === "" || is_null($this->otros_dscto_excento))  
      { 
          $this->otros_dscto_excento = 0;
          $this->sc_force_zero[] = 'otros_dscto_excento';
      } 
      if ($this->otros_dscto_gravado === "" || is_null($this->otros_dscto_gravado))  
      { 
          $this->otros_dscto_gravado = 0;
          $this->sc_force_zero[] = 'otros_dscto_gravado';
      } 
      if ($this->tipo_cuenta === "" || is_null($this->tipo_cuenta))  
      { 
          $this->tipo_cuenta = 0;
          $this->sc_force_zero[] = 'tipo_cuenta';
      } 
      if ($this->plazo_dias === "" || is_null($this->plazo_dias))  
      { 
          $this->plazo_dias = 0;
          $this->sc_force_zero[] = 'plazo_dias';
      } 
      if ($this->costo_mcia_gravada === "" || is_null($this->costo_mcia_gravada))  
      { 
          $this->costo_mcia_gravada = 0;
          $this->sc_force_zero[] = 'costo_mcia_gravada';
      } 
      if ($this->costo_mcia_excenta === "" || is_null($this->costo_mcia_excenta))  
      { 
          $this->costo_mcia_excenta = 0;
          $this->sc_force_zero[] = 'costo_mcia_excenta';
      } 
      if ($this->costo_inv_gravado === "" || is_null($this->costo_inv_gravado))  
      { 
          $this->costo_inv_gravado = 0;
          $this->sc_force_zero[] = 'costo_inv_gravado';
      } 
      if ($this->costo_inv_excenta === "" || is_null($this->costo_inv_excenta))  
      { 
          $this->costo_inv_excenta = 0;
          $this->sc_force_zero[] = 'costo_inv_excenta';
      } 
      if ($this->cree === "" || is_null($this->cree))  
      { 
          $this->cree = 0;
          $this->sc_force_zero[] = 'cree';
      } 
      if ($this->descuento_pronto === "" || is_null($this->descuento_pronto))  
      { 
          $this->descuento_pronto = 0;
          $this->sc_force_zero[] = 'descuento_pronto';
      } 
      if ($this->factura_enviada === "" || is_null($this->factura_enviada))  
      { 
          $this->factura_enviada = 0;
          $this->sc_force_zero[] = 'factura_enviada';
      } 
      if ($this->saldo_credito === "" || is_null($this->saldo_credito))  
      { 
          $this->saldo_credito = 0;
          $this->sc_force_zero[] = 'saldo_credito';
      } 
      if ($this->subcentro === "" || is_null($this->subcentro))  
      { 
          $this->subcentro = 0;
          $this->sc_force_zero[] = 'subcentro';
      } 
      if ($this->anticipo === "" || is_null($this->anticipo))  
      { 
          $this->anticipo = 0;
          $this->sc_force_zero[] = 'anticipo';
      } 
      if ($this->id_ptv === "" || is_null($this->id_ptv))  
      { 
          $this->id_ptv = 0;
          $this->sc_force_zero[] = 'id_ptv';
      } 
      if ($this->comision_bancaria === "" || is_null($this->comision_bancaria))  
      { 
          $this->comision_bancaria = 0;
          $this->sc_force_zero[] = 'comision_bancaria';
      } 
      if ($this->total_adm === "" || is_null($this->total_adm))  
      { 
          $this->total_adm = 0;
          $this->sc_force_zero[] = 'total_adm';
      } 
      if ($this->total_imp === "" || is_null($this->total_imp))  
      { 
          $this->total_imp = 0;
          $this->sc_force_zero[] = 'total_imp';
      } 
      if ($this->total_uti === "" || is_null($this->total_uti))  
      { 
          $this->total_uti = 0;
          $this->sc_force_zero[] = 'total_uti';
      } 
      if ($this->iva_aiu === "" || is_null($this->iva_aiu))  
      { 
          $this->iva_aiu = 0;
          $this->sc_force_zero[] = 'iva_aiu';
      } 
      if ($this->propina === "" || is_null($this->propina))  
      { 
          $this->propina = 0;
          $this->sc_force_zero[] = 'propina';
      } 
      if ($this->impo_consumo === "" || is_null($this->impo_consumo))  
      { 
          $this->impo_consumo = 0;
          $this->sc_force_zero[] = 'impo_consumo';
      } 
      if ($this->impo_consumo2 === "" || is_null($this->impo_consumo2))  
      { 
          $this->impo_consumo2 = 0;
          $this->sc_force_zero[] = 'impo_consumo2';
      } 
      if ($this->ajuste === "" || is_null($this->ajuste))  
      { 
          $this->ajuste = 0;
          $this->sc_force_zero[] = 'ajuste';
      } 
      if ($this->tipo_res === "" || is_null($this->tipo_res))  
      { 
          $this->tipo_res = 0;
          $this->sc_force_zero[] = 'tipo_res';
      } 
      if ($this->mandante === "" || is_null($this->mandante))  
      { 
          $this->mandante = 0;
          $this->sc_force_zero[] = 'mandante';
      } 
      if ($this->id_sucursal === "" || is_null($this->id_sucursal))  
      { 
          $this->id_sucursal = 0;
          $this->sc_force_zero[] = 'id_sucursal';
      } 
      if ($this->municipio === "" || is_null($this->municipio))  
      { 
          $this->municipio = 0;
          $this->sc_force_zero[] = 'municipio';
      } 
      if ($this->idcaja === "" || is_null($this->idcaja))  
      { 
          $this->idcaja = 0;
          $this->sc_force_zero[] = 'idcaja';
      } 
      if ($this->despacho === "" || is_null($this->despacho))  
      { 
          $this->despacho = 0;
          $this->sc_force_zero[] = 'despacho';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->identificacion_before_qstr = $this->identificacion;
          $this->identificacion = substr($this->Db->qstr($this->identificacion), 1, -1); 
          if ($this->identificacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->identificacion = "null"; 
              $NM_val_null[] = "identificacion";
          } 
          if ($this->fecha_fact == "")  
          { 
              $this->fecha_fact = "null"; 
              $NM_val_null[] = "fecha_fact";
          } 
          if ($this->fecha_vence == "")  
          { 
              $this->fecha_vence = "null"; 
              $NM_val_null[] = "fecha_vence";
          } 
          $this->doc_factura_before_qstr = $this->doc_factura;
          $this->doc_factura = substr($this->Db->qstr($this->doc_factura), 1, -1); 
          if ($this->doc_factura == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_factura = "null"; 
              $NM_val_null[] = "doc_factura";
          } 
          $this->usuario_before_qstr = $this->usuario;
          $this->usuario = substr($this->Db->qstr($this->usuario), 1, -1); 
          if ($this->usuario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usuario = "null"; 
              $NM_val_null[] = "usuario";
          } 
          $this->vf_letras_before_qstr = $this->vf_letras;
          $this->vf_letras = substr($this->Db->qstr($this->vf_letras), 1, -1); 
          if ($this->vf_letras == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->vf_letras = "null"; 
              $NM_val_null[] = "vf_letras";
          } 
          $this->pronto_pago_before_qstr = $this->pronto_pago;
          $this->pronto_pago = substr($this->Db->qstr($this->pronto_pago), 1, -1); 
          if ($this->pronto_pago == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pronto_pago = "null"; 
              $NM_val_null[] = "pronto_pago";
          } 
          $this->observanulacion_before_qstr = $this->observanulacion;
          $this->observanulacion = substr($this->Db->qstr($this->observanulacion), 1, -1); 
          if ($this->observanulacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observanulacion = "null"; 
              $NM_val_null[] = "observanulacion";
          } 
          if ($this->fecha_envio == "")  
          { 
              $this->fecha_envio = "null"; 
              $NM_val_null[] = "fecha_envio";
          } 
          $this->observacion_before_qstr = $this->observacion;
          $this->observacion = substr($this->Db->qstr($this->observacion), 1, -1); 
          if ($this->observacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion = "null"; 
              $NM_val_null[] = "observacion";
          } 
          $this->resolucion_dian_before_qstr = $this->resolucion_dian;
          $this->resolucion_dian = substr($this->Db->qstr($this->resolucion_dian), 1, -1); 
          if ($this->resolucion_dian == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resolucion_dian = "null"; 
              $NM_val_null[] = "resolucion_dian";
          } 
          $this->usu_ventas_before_qstr = $this->usu_ventas;
          $this->usu_ventas = substr($this->Db->qstr($this->usu_ventas), 1, -1); 
          if ($this->usu_ventas == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->usu_ventas = "null"; 
              $NM_val_null[] = "usu_ventas";
          } 
          $this->auuix_before_qstr = $this->auuix;
          $this->auuix = substr($this->Db->qstr($this->auuix), 1, -1); 
          if ($this->auuix == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->auuix = "null"; 
              $NM_val_null[] = "auuix";
          } 
          $this->datos_adicionales_before_qstr = $this->datos_adicionales;
          $this->datos_adicionales = substr($this->Db->qstr($this->datos_adicionales), 1, -1); 
          if ($this->datos_adicionales == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->datos_adicionales = "null"; 
              $NM_val_null[] = "datos_adicionales";
          } 
          $this->bodega_entrega_before_qstr = $this->bodega_entrega;
          $this->bodega_entrega = substr($this->Db->qstr($this->bodega_entrega), 1, -1); 
          if ($this->bodega_entrega == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->bodega_entrega = "null"; 
              $NM_val_null[] = "bodega_entrega";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['decimal_db'] == ",") 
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
                 form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              if (isset($NM_val_form['cliente']) && $NM_val_form['cliente'] != $this->nmgp_dados_select['cliente']) 
              { 
                  $SC_fields_update[] = "cliente = $this->cliente"; 
              } 
              if (isset($NM_val_form['identificacion']) && $NM_val_form['identificacion'] != $this->nmgp_dados_select['identificacion']) 
              { 
                  $SC_fields_update[] = "identificacion = '$this->identificacion'"; 
              } 
              if (isset($NM_val_form['fecha_fact']) && $NM_val_form['fecha_fact'] != $this->nmgp_dados_select['fecha_fact']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_fact = #$this->fecha_fact#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_fact = EXTEND('" . $this->fecha_fact . "', YEAR TO FRACTION)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_fact = " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['fecha_vence']) && $NM_val_form['fecha_vence'] != $this->nmgp_dados_select['fecha_vence']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_vence = #$this->fecha_vence#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_vence = EXTEND('" . $this->fecha_vence . "', YEAR TO FRACTION)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_vence = " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['doc_factura']) && $NM_val_form['doc_factura'] != $this->nmgp_dados_select['doc_factura']) 
              { 
                  $SC_fields_update[] = "doc_factura = '$this->doc_factura'"; 
              } 
              if (isset($NM_val_form['centrocost']) && $NM_val_form['centrocost'] != $this->nmgp_dados_select['centrocost']) 
              { 
                  $SC_fields_update[] = "centrocost = $this->centrocost"; 
              } 
              if (isset($NM_val_form['usuario']) && $NM_val_form['usuario'] != $this->nmgp_dados_select['usuario']) 
              { 
                  $SC_fields_update[] = "usuario = '$this->usuario'"; 
              } 
              if (isset($NM_val_form['subtotal']) && $NM_val_form['subtotal'] != $this->nmgp_dados_select['subtotal']) 
              { 
                  $SC_fields_update[] = "subtotal = $this->subtotal"; 
              } 
              if (isset($NM_val_form['dscto']) && $NM_val_form['dscto'] != $this->nmgp_dados_select['dscto']) 
              { 
                  $SC_fields_update[] = "dscto = $this->dscto"; 
              } 
              if (isset($NM_val_form['valor_iva']) && $NM_val_form['valor_iva'] != $this->nmgp_dados_select['valor_iva']) 
              { 
                  $SC_fields_update[] = "valor_iva = $this->valor_iva"; 
              } 
              if (isset($NM_val_form['form']) && $NM_val_form['form'] != $this->nmgp_dados_select['form']) 
              { 
                  $SC_fields_update[] = "form = $this->form"; 
              } 
              if (isset($NM_val_form['valor_neto']) && $NM_val_form['valor_neto'] != $this->nmgp_dados_select['valor_neto']) 
              { 
                  $SC_fields_update[] = "valor_neto = $this->valor_neto"; 
              } 
              if (isset($NM_val_form['valor_pagado']) && $NM_val_form['valor_pagado'] != $this->nmgp_dados_select['valor_pagado']) 
              { 
                  $SC_fields_update[] = "valor_pagado = $this->valor_pagado"; 
              } 
              if (isset($NM_val_form['valor_cambio']) && $NM_val_form['valor_cambio'] != $this->nmgp_dados_select['valor_cambio']) 
              { 
                  $SC_fields_update[] = "valor_cambio = $this->valor_cambio"; 
              } 
              if (isset($NM_val_form['tipo_pago']) && $NM_val_form['tipo_pago'] != $this->nmgp_dados_select['tipo_pago']) 
              { 
                  $SC_fields_update[] = "tipo_pago = $this->tipo_pago"; 
              } 
              if (isset($NM_val_form['reteiva']) && $NM_val_form['reteiva'] != $this->nmgp_dados_select['reteiva']) 
              { 
                  $SC_fields_update[] = "reteiva = $this->reteiva"; 
              } 
              if (isset($NM_val_form['reteica']) && $NM_val_form['reteica'] != $this->nmgp_dados_select['reteica']) 
              { 
                  $SC_fields_update[] = "reteica = $this->reteica"; 
              } 
              if (isset($NM_val_form['retefuente']) && $NM_val_form['retefuente'] != $this->nmgp_dados_select['retefuente']) 
              { 
                  $SC_fields_update[] = "retefuente = $this->retefuente"; 
              } 
              if (isset($NM_val_form['vf_letras']) && $NM_val_form['vf_letras'] != $this->nmgp_dados_select['vf_letras']) 
              { 
                  $SC_fields_update[] = "vf_letras = '$this->vf_letras'"; 
              } 
              if (isset($NM_val_form['tipo_venta']) && $NM_val_form['tipo_venta'] != $this->nmgp_dados_select['tipo_venta']) 
              { 
                  $SC_fields_update[] = "tipo_venta = $this->tipo_venta"; 
              } 
              if (isset($NM_val_form['aux_sub']) && $NM_val_form['aux_sub'] != $this->nmgp_dados_select['aux_sub']) 
              { 
                  $SC_fields_update[] = "aux_sub = $this->aux_sub"; 
              } 
              if (isset($NM_val_form['pronto_pago']) && $NM_val_form['pronto_pago'] != $this->nmgp_dados_select['pronto_pago']) 
              { 
                  $SC_fields_update[] = "pronto_pago = '$this->pronto_pago'"; 
              } 
              if (isset($NM_val_form['estado']) && $NM_val_form['estado'] != $this->nmgp_dados_select['estado']) 
              { 
                  $SC_fields_update[] = "estado = $this->estado"; 
              } 
              if (isset($NM_val_form['observanulacion']) && $NM_val_form['observanulacion'] != $this->nmgp_dados_select['observanulacion']) 
              { 
                  $SC_fields_update[] = "observanulacion = '$this->observanulacion'"; 
              } 
              if (isset($NM_val_form['concepto']) && $NM_val_form['concepto'] != $this->nmgp_dados_select['concepto']) 
              { 
                  $SC_fields_update[] = "concepto = $this->concepto"; 
              } 
              if (isset($NM_val_form['cant_total']) && $NM_val_form['cant_total'] != $this->nmgp_dados_select['cant_total']) 
              { 
                  $SC_fields_update[] = "cant_total = $this->cant_total"; 
              } 
              if (isset($NM_val_form['flete']) && $NM_val_form['flete'] != $this->nmgp_dados_select['flete']) 
              { 
                  $SC_fields_update[] = "flete = $this->flete"; 
              } 
              if (isset($NM_val_form['base']) && $NM_val_form['base'] != $this->nmgp_dados_select['base']) 
              { 
                  $SC_fields_update[] = "base = $this->base"; 
              } 
              if (isset($NM_val_form['base_sin_iva']) && $NM_val_form['base_sin_iva'] != $this->nmgp_dados_select['base_sin_iva']) 
              { 
                  $SC_fields_update[] = "base_sin_iva = $this->base_sin_iva"; 
              } 
              if (isset($NM_val_form['valor_bruto']) && $NM_val_form['valor_bruto'] != $this->nmgp_dados_select['valor_bruto']) 
              { 
                  $SC_fields_update[] = "valor_bruto = $this->valor_bruto"; 
              } 
              if (isset($NM_val_form['base_calculo']) && $NM_val_form['base_calculo'] != $this->nmgp_dados_select['base_calculo']) 
              { 
                  $SC_fields_update[] = "base_calculo = $this->base_calculo"; 
              } 
              if (isset($NM_val_form['base_con_iva']) && $NM_val_form['base_con_iva'] != $this->nmgp_dados_select['base_con_iva']) 
              { 
                  $SC_fields_update[] = "base_con_iva = $this->base_con_iva"; 
              } 
              if (isset($NM_val_form['bruto_sin_iva']) && $NM_val_form['bruto_sin_iva'] != $this->nmgp_dados_select['bruto_sin_iva']) 
              { 
                  $SC_fields_update[] = "bruto_sin_iva = $this->bruto_sin_iva"; 
              } 
              if (isset($NM_val_form['otros_dscto_excento']) && $NM_val_form['otros_dscto_excento'] != $this->nmgp_dados_select['otros_dscto_excento']) 
              { 
                  $SC_fields_update[] = "otros_dscto_excento = $this->otros_dscto_excento"; 
              } 
              if (isset($NM_val_form['otros_dscto_gravado']) && $NM_val_form['otros_dscto_gravado'] != $this->nmgp_dados_select['otros_dscto_gravado']) 
              { 
                  $SC_fields_update[] = "otros_dscto_gravado = $this->otros_dscto_gravado"; 
              } 
              if (isset($NM_val_form['tipo_cuenta']) && $NM_val_form['tipo_cuenta'] != $this->nmgp_dados_select['tipo_cuenta']) 
              { 
                  $SC_fields_update[] = "tipo_cuenta = $this->tipo_cuenta"; 
              } 
              if (isset($NM_val_form['plazo_dias']) && $NM_val_form['plazo_dias'] != $this->nmgp_dados_select['plazo_dias']) 
              { 
                  $SC_fields_update[] = "plazo_dias = $this->plazo_dias"; 
              } 
              if (isset($NM_val_form['costo_mcia_gravada']) && $NM_val_form['costo_mcia_gravada'] != $this->nmgp_dados_select['costo_mcia_gravada']) 
              { 
                  $SC_fields_update[] = "costo_mcia_gravada = $this->costo_mcia_gravada"; 
              } 
              if (isset($NM_val_form['costo_mcia_excenta']) && $NM_val_form['costo_mcia_excenta'] != $this->nmgp_dados_select['costo_mcia_excenta']) 
              { 
                  $SC_fields_update[] = "costo_mcia_excenta = $this->costo_mcia_excenta"; 
              } 
              if (isset($NM_val_form['costo_inv_gravado']) && $NM_val_form['costo_inv_gravado'] != $this->nmgp_dados_select['costo_inv_gravado']) 
              { 
                  $SC_fields_update[] = "costo_inv_gravado = $this->costo_inv_gravado"; 
              } 
              if (isset($NM_val_form['costo_inv_excenta']) && $NM_val_form['costo_inv_excenta'] != $this->nmgp_dados_select['costo_inv_excenta']) 
              { 
                  $SC_fields_update[] = "costo_inv_excenta = $this->costo_inv_excenta"; 
              } 
              if (isset($NM_val_form['cree']) && $NM_val_form['cree'] != $this->nmgp_dados_select['cree']) 
              { 
                  $SC_fields_update[] = "cree = $this->cree"; 
              } 
              if (isset($NM_val_form['descuento_pronto']) && $NM_val_form['descuento_pronto'] != $this->nmgp_dados_select['descuento_pronto']) 
              { 
                  $SC_fields_update[] = "descuento_pronto = $this->descuento_pronto"; 
              } 
              if (isset($NM_val_form['factura_enviada']) && $NM_val_form['factura_enviada'] != $this->nmgp_dados_select['factura_enviada']) 
              { 
                  $SC_fields_update[] = "factura_enviada = $this->factura_enviada"; 
              } 
              if (isset($NM_val_form['fecha_envio']) && $NM_val_form['fecha_envio'] != $this->nmgp_dados_select['fecha_envio']) 
              { 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $SC_fields_update[] = "fecha_envio = #$this->fecha_envio#"; 
                  } 
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $SC_fields_update[] = "fecha_envio = EXTEND('" . $this->fecha_envio . "', YEAR TO FRACTION)"; 
                  } 
                  else
                  { 
                      $SC_fields_update[] = "fecha_envio = " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ""; 
                  } 
              } 
              if (isset($NM_val_form['saldo_credito']) && $NM_val_form['saldo_credito'] != $this->nmgp_dados_select['saldo_credito']) 
              { 
                  $SC_fields_update[] = "saldo_credito = $this->saldo_credito"; 
              } 
              if (isset($NM_val_form['observacion']) && $NM_val_form['observacion'] != $this->nmgp_dados_select['observacion']) 
              { 
                  $SC_fields_update[] = "observacion = '$this->observacion'"; 
              } 
              if (isset($NM_val_form['subcentro']) && $NM_val_form['subcentro'] != $this->nmgp_dados_select['subcentro']) 
              { 
                  $SC_fields_update[] = "subcentro = $this->subcentro"; 
              } 
              if (isset($NM_val_form['anticipo']) && $NM_val_form['anticipo'] != $this->nmgp_dados_select['anticipo']) 
              { 
                  $SC_fields_update[] = "anticipo = $this->anticipo"; 
              } 
              if (isset($NM_val_form['id_ptv']) && $NM_val_form['id_ptv'] != $this->nmgp_dados_select['id_ptv']) 
              { 
                  $SC_fields_update[] = "id_ptv = $this->id_ptv"; 
              } 
              if (isset($NM_val_form['resolucion_dian']) && $NM_val_form['resolucion_dian'] != $this->nmgp_dados_select['resolucion_dian']) 
              { 
                  $SC_fields_update[] = "resolucion_dian = '$this->resolucion_dian'"; 
              } 
              if (isset($NM_val_form['usu_ventas']) && $NM_val_form['usu_ventas'] != $this->nmgp_dados_select['usu_ventas']) 
              { 
                  $SC_fields_update[] = "usu_ventas = '$this->usu_ventas'"; 
              } 
              if (isset($NM_val_form['comision_bancaria']) && $NM_val_form['comision_bancaria'] != $this->nmgp_dados_select['comision_bancaria']) 
              { 
                  $SC_fields_update[] = "comision_bancaria = $this->comision_bancaria"; 
              } 
              if (isset($NM_val_form['total_adm']) && $NM_val_form['total_adm'] != $this->nmgp_dados_select['total_adm']) 
              { 
                  $SC_fields_update[] = "total_adm = $this->total_adm"; 
              } 
              if (isset($NM_val_form['total_imp']) && $NM_val_form['total_imp'] != $this->nmgp_dados_select['total_imp']) 
              { 
                  $SC_fields_update[] = "total_imp = $this->total_imp"; 
              } 
              if (isset($NM_val_form['total_uti']) && $NM_val_form['total_uti'] != $this->nmgp_dados_select['total_uti']) 
              { 
                  $SC_fields_update[] = "total_uti = $this->total_uti"; 
              } 
              if (isset($NM_val_form['iva_aiu']) && $NM_val_form['iva_aiu'] != $this->nmgp_dados_select['iva_aiu']) 
              { 
                  $SC_fields_update[] = "iva_aiu = $this->iva_aiu"; 
              } 
              if (isset($NM_val_form['propina']) && $NM_val_form['propina'] != $this->nmgp_dados_select['propina']) 
              { 
                  $SC_fields_update[] = "propina = $this->propina"; 
              } 
              if (isset($NM_val_form['impo_consumo']) && $NM_val_form['impo_consumo'] != $this->nmgp_dados_select['impo_consumo']) 
              { 
                  $SC_fields_update[] = "impo_consumo = $this->impo_consumo"; 
              } 
              if (isset($NM_val_form['impo_consumo2']) && $NM_val_form['impo_consumo2'] != $this->nmgp_dados_select['impo_consumo2']) 
              { 
                  $SC_fields_update[] = "impo_consumo2 = $this->impo_consumo2"; 
              } 
              if (isset($NM_val_form['ajuste']) && $NM_val_form['ajuste'] != $this->nmgp_dados_select['ajuste']) 
              { 
                  $SC_fields_update[] = "ajuste = $this->ajuste"; 
              } 
              if (isset($NM_val_form['tipo_res']) && $NM_val_form['tipo_res'] != $this->nmgp_dados_select['tipo_res']) 
              { 
                  $SC_fields_update[] = "tipo_res = $this->tipo_res"; 
              } 
              if (isset($NM_val_form['mandante']) && $NM_val_form['mandante'] != $this->nmgp_dados_select['mandante']) 
              { 
                  $SC_fields_update[] = "mandante = $this->mandante"; 
              } 
              if (isset($NM_val_form['id_sucursal']) && $NM_val_form['id_sucursal'] != $this->nmgp_dados_select['id_sucursal']) 
              { 
                  $SC_fields_update[] = "id_sucursal = $this->id_sucursal"; 
              } 
              if (isset($NM_val_form['municipio']) && $NM_val_form['municipio'] != $this->nmgp_dados_select['municipio']) 
              { 
                  $SC_fields_update[] = "municipio = $this->municipio"; 
              } 
              if (isset($NM_val_form['idcaja']) && $NM_val_form['idcaja'] != $this->nmgp_dados_select['idcaja']) 
              { 
                  $SC_fields_update[] = "idcaja = $this->idcaja"; 
              } 
              if (isset($NM_val_form['auuix']) && $NM_val_form['auuix'] != $this->nmgp_dados_select['auuix']) 
              { 
                  $SC_fields_update[] = "auuix = '$this->auuix'"; 
              } 
              if (isset($NM_val_form['despacho']) && $NM_val_form['despacho'] != $this->nmgp_dados_select['despacho']) 
              { 
                  $SC_fields_update[] = "despacho = $this->despacho"; 
              } 
              if (isset($NM_val_form['datos_adicionales']) && $NM_val_form['datos_adicionales'] != $this->nmgp_dados_select['datos_adicionales']) 
              { 
                  $SC_fields_update[] = "datos_adicionales = '$this->datos_adicionales'"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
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
                                  form_entrega_parcial_factura_caja_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->identificacion = $this->identificacion_before_qstr;
              $this->doc_factura = $this->doc_factura_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->vf_letras = $this->vf_letras_before_qstr;
              $this->pronto_pago = $this->pronto_pago_before_qstr;
              $this->observanulacion = $this->observanulacion_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              $this->resolucion_dian = $this->resolucion_dian_before_qstr;
              $this->usu_ventas = $this->usu_ventas_before_qstr;
              $this->auuix = $this->auuix_before_qstr;
              $this->datos_adicionales = $this->datos_adicionales_before_qstr;
              $this->bodega_entrega = $this->bodega_entrega_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_t'])) { $this->id_t = $NM_val_form['id_t']; }
              elseif (isset($this->id_t)) { $this->nm_limpa_alfa($this->id_t); }
              if     (isset($NM_val_form) && isset($NM_val_form['cliente'])) { $this->cliente = $NM_val_form['cliente']; }
              elseif (isset($this->cliente)) { $this->nm_limpa_alfa($this->cliente); }
              if     (isset($NM_val_form) && isset($NM_val_form['doc_factura'])) { $this->doc_factura = $NM_val_form['doc_factura']; }
              elseif (isset($this->doc_factura)) { $this->nm_limpa_alfa($this->doc_factura); }
              if     (isset($NM_val_form) && isset($NM_val_form['bodega_entrega'])) { $this->bodega_entrega = $NM_val_form['bodega_entrega']; }
              elseif (isset($this->bodega_entrega)) { $this->nm_limpa_alfa($this->bodega_entrega); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('fecha_fact', 'doc_factura', 'cliente', 'observacion_entrega', 'bodega_entrega'), $aDoNotUpdate);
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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['decimal_db'] == ",") 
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
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_entrega_parcial_factura_caja_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES ($this->cliente, '$this->identificacion', #$this->fecha_fact#, #$this->fecha_vence#, '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, #$this->fecha_envio#, $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ", '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ", $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ", '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ", $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ", '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ", $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', EXTEND('$this->fecha_fact', YEAR TO FRACTION), EXTEND('$this->fecha_vence', YEAR TO FRACTION), '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, EXTEND('$this->fecha_envio', YEAR TO FRACTION), $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ", '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ", $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ", '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ", $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ", '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ", $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales) VALUES (" . $NM_seq_auto . "$this->cliente, '$this->identificacion', " . $this->Ini->date_delim . $this->fecha_fact . $this->Ini->date_delim1 . ", " . $this->Ini->date_delim . $this->fecha_vence . $this->Ini->date_delim1 . ", '$this->doc_factura', $this->centrocost, '$this->usuario', $this->subtotal, $this->dscto, $this->valor_iva, $this->form, $this->valor_neto, $this->valor_pagado, $this->valor_cambio, $this->tipo_pago, $this->reteiva, $this->reteica, $this->retefuente, '$this->vf_letras', $this->tipo_venta, $this->aux_sub, '$this->pronto_pago', $this->estado, '$this->observanulacion', $this->concepto, $this->cant_total, $this->flete, $this->base, $this->base_sin_iva, $this->valor_bruto, $this->base_calculo, $this->base_con_iva, $this->bruto_sin_iva, $this->otros_dscto_excento, $this->otros_dscto_gravado, $this->tipo_cuenta, $this->plazo_dias, $this->costo_mcia_gravada, $this->costo_mcia_excenta, $this->costo_inv_gravado, $this->costo_inv_excenta, $this->cree, $this->descuento_pronto, $this->factura_enviada, " . $this->Ini->date_delim . $this->fecha_envio . $this->Ini->date_delim1 . ", $this->saldo_credito, '$this->observacion', $this->subcentro, $this->anticipo, $this->id_ptv, '$this->resolucion_dian', '$this->usu_ventas', $this->comision_bancaria, $this->total_adm, $this->total_imp, $this->total_uti, $this->iva_aiu, $this->propina, $this->impo_consumo, $this->impo_consumo2, $this->ajuste, $this->tipo_res, $this->mandante, $this->id_sucursal, $this->municipio, $this->idcaja, '$this->auuix', $this->despacho, '$this->datos_adicionales')"; 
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
                              form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
                          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
              $this->identificacion = $this->identificacion_before_qstr;
              $this->doc_factura = $this->doc_factura_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->vf_letras = $this->vf_letras_before_qstr;
              $this->pronto_pago = $this->pronto_pago_before_qstr;
              $this->observanulacion = $this->observanulacion_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              $this->resolucion_dian = $this->resolucion_dian_before_qstr;
              $this->usu_ventas = $this->usu_ventas_before_qstr;
              $this->auuix = $this->auuix_before_qstr;
              $this->datos_adicionales = $this->datos_adicionales_before_qstr;
              $this->bodega_entrega = $this->bodega_entrega_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->identificacion = $this->identificacion_before_qstr;
              $this->doc_factura = $this->doc_factura_before_qstr;
              $this->usuario = $this->usuario_before_qstr;
              $this->vf_letras = $this->vf_letras_before_qstr;
              $this->pronto_pago = $this->pronto_pago_before_qstr;
              $this->observanulacion = $this->observanulacion_before_qstr;
              $this->observacion = $this->observacion_before_qstr;
              $this->resolucion_dian = $this->resolucion_dian_before_qstr;
              $this->usu_ventas = $this->usu_ventas_before_qstr;
              $this->auuix = $this->auuix_before_qstr;
              $this->datos_adicionales = $this->datos_adicionales_before_qstr;
              $this->bodega_entrega = $this->bodega_entrega_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['finalizar_enviar_a_bodega'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['decimal_db'] == ",") 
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
              $sDetailWhere = "id_factura = " . $this->id_t . "";
              $this->form_entrega_parcial_factura_detalle_caja_mob->ini_controle();
              if ($this->form_entrega_parcial_factura_detalle_caja_mob->temRegistros($sDetailWhere))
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
                          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['parms'] = "id_t?#?$this->id_t?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_t = null === $this->id_t ? null : substr($this->Db->qstr($this->id_t), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['iframe_evento'] = $this->sc_evento; 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = trim("id_t=" . $_SESSION['ep_maestro_id'] . "");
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_entrega_parcial_factura_caja_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total'] = $qt_geral_reg_form_entrega_parcial_factura_caja_mob;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_entrega_parcial_factura_caja_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] > $qt_geral_reg_form_entrega_parcial_factura_caja_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = $qt_geral_reg_form_entrega_parcial_factura_caja_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = $qt_geral_reg_form_entrega_parcial_factura_caja_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_entrega_parcial_factura_caja_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_t, cliente, identificacion, str_replace (convert(char(10),fecha_fact,102), '.', '-') + ' ' + convert(char(8),fecha_fact,20), str_replace (convert(char(10),fecha_vence,102), '.', '-') + ' ' + convert(char(8),fecha_vence,20), doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, str_replace (convert(char(10),fecha_envio,102), '.', '-') + ' ' + convert(char(8),fecha_envio,20), saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_t, cliente, identificacion, convert(char(23),fecha_fact,121), convert(char(23),fecha_vence,121), doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, convert(char(23),fecha_envio,121), saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_t, cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_t, cliente, identificacion, EXTEND(fecha_fact, YEAR TO FRACTION), EXTEND(fecha_vence, YEAR TO FRACTION), doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, EXTEND(fecha_envio, YEAR TO FRACTION), saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_t, cliente, identificacion, fecha_fact, fecha_vence, doc_factura, centrocost, usuario, subtotal, dscto, valor_iva, form, valor_neto, valor_pagado, valor_cambio, tipo_pago, reteiva, reteica, retefuente, vf_letras, tipo_venta, aux_sub, pronto_pago, estado, observanulacion, concepto, cant_total, flete, base, base_sin_iva, valor_bruto, base_calculo, base_con_iva, bruto_sin_iva, otros_dscto_excento, otros_dscto_gravado, tipo_cuenta, plazo_dias, costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado, costo_inv_excenta, cree, descuento_pronto, factura_enviada, fecha_envio, saldo_credito, observacion, subcentro, anticipo, id_ptv, resolucion_dian, usu_ventas, comision_bancaria, total_adm, total_imp, total_uti, iva_aiu, propina, impo_consumo, impo_consumo2, ajuste, tipo_res, mandante, id_sucursal, municipio, idcaja, auuix, despacho, datos_adicionales from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "id_t=" . $_SESSION['ep_maestro_id'] . "";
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['finalizar_enviar_a_bodega'] = $this->nmgp_botoes['finalizar_enviar_a_bodega'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter'] = true;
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
              $this->id_t = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_t'] = $this->id_t;
              $this->cliente = $rs->fields[1] ; 
              $this->nmgp_dados_select['cliente'] = $this->cliente;
              $this->identificacion = $rs->fields[2] ; 
              $this->nmgp_dados_select['identificacion'] = $this->identificacion;
              $this->fecha_fact = $rs->fields[3] ; 
              if (substr($this->fecha_fact, 10, 1) == "-") 
              { 
                 $this->fecha_fact = substr($this->fecha_fact, 0, 10) . " " . substr($this->fecha_fact, 11);
              } 
              if (substr($this->fecha_fact, 13, 1) == ".") 
              { 
                 $this->fecha_fact = substr($this->fecha_fact, 0, 13) . ":" . substr($this->fecha_fact, 14, 2) . ":" . substr($this->fecha_fact, 17);
              } 
              $this->nmgp_dados_select['fecha_fact'] = $this->fecha_fact;
              $this->fecha_vence = $rs->fields[4] ; 
              if (substr($this->fecha_vence, 10, 1) == "-") 
              { 
                 $this->fecha_vence = substr($this->fecha_vence, 0, 10) . " " . substr($this->fecha_vence, 11);
              } 
              if (substr($this->fecha_vence, 13, 1) == ".") 
              { 
                 $this->fecha_vence = substr($this->fecha_vence, 0, 13) . ":" . substr($this->fecha_vence, 14, 2) . ":" . substr($this->fecha_vence, 17);
              } 
              $this->nmgp_dados_select['fecha_vence'] = $this->fecha_vence;
              $this->doc_factura = $rs->fields[5] ; 
              $this->nmgp_dados_select['doc_factura'] = $this->doc_factura;
              $this->centrocost = $rs->fields[6] ; 
              $this->nmgp_dados_select['centrocost'] = $this->centrocost;
              $this->usuario = $rs->fields[7] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->subtotal = trim($rs->fields[8]) ; 
              $this->nmgp_dados_select['subtotal'] = $this->subtotal;
              $this->dscto = trim($rs->fields[9]) ; 
              $this->nmgp_dados_select['dscto'] = $this->dscto;
              $this->valor_iva = trim($rs->fields[10]) ; 
              $this->nmgp_dados_select['valor_iva'] = $this->valor_iva;
              $this->form = $rs->fields[11] ; 
              $this->nmgp_dados_select['form'] = $this->form;
              $this->valor_neto = trim($rs->fields[12]) ; 
              $this->nmgp_dados_select['valor_neto'] = $this->valor_neto;
              $this->valor_pagado = trim($rs->fields[13]) ; 
              $this->nmgp_dados_select['valor_pagado'] = $this->valor_pagado;
              $this->valor_cambio = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['valor_cambio'] = $this->valor_cambio;
              $this->tipo_pago = $rs->fields[15] ; 
              $this->nmgp_dados_select['tipo_pago'] = $this->tipo_pago;
              $this->reteiva = trim($rs->fields[16]) ; 
              $this->nmgp_dados_select['reteiva'] = $this->reteiva;
              $this->reteica = trim($rs->fields[17]) ; 
              $this->nmgp_dados_select['reteica'] = $this->reteica;
              $this->retefuente = trim($rs->fields[18]) ; 
              $this->nmgp_dados_select['retefuente'] = $this->retefuente;
              $this->vf_letras = $rs->fields[19] ; 
              $this->nmgp_dados_select['vf_letras'] = $this->vf_letras;
              $this->tipo_venta = $rs->fields[20] ; 
              $this->nmgp_dados_select['tipo_venta'] = $this->tipo_venta;
              $this->aux_sub = $rs->fields[21] ; 
              $this->nmgp_dados_select['aux_sub'] = $this->aux_sub;
              $this->pronto_pago = $rs->fields[22] ; 
              $this->nmgp_dados_select['pronto_pago'] = $this->pronto_pago;
              $this->estado = $rs->fields[23] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->observanulacion = $rs->fields[24] ; 
              $this->nmgp_dados_select['observanulacion'] = $this->observanulacion;
              $this->concepto = $rs->fields[25] ; 
              $this->nmgp_dados_select['concepto'] = $this->concepto;
              $this->cant_total = trim($rs->fields[26]) ; 
              $this->nmgp_dados_select['cant_total'] = $this->cant_total;
              $this->flete = trim($rs->fields[27]) ; 
              $this->nmgp_dados_select['flete'] = $this->flete;
              $this->base = trim($rs->fields[28]) ; 
              $this->nmgp_dados_select['base'] = $this->base;
              $this->base_sin_iva = trim($rs->fields[29]) ; 
              $this->nmgp_dados_select['base_sin_iva'] = $this->base_sin_iva;
              $this->valor_bruto = trim($rs->fields[30]) ; 
              $this->nmgp_dados_select['valor_bruto'] = $this->valor_bruto;
              $this->base_calculo = trim($rs->fields[31]) ; 
              $this->nmgp_dados_select['base_calculo'] = $this->base_calculo;
              $this->base_con_iva = trim($rs->fields[32]) ; 
              $this->nmgp_dados_select['base_con_iva'] = $this->base_con_iva;
              $this->bruto_sin_iva = trim($rs->fields[33]) ; 
              $this->nmgp_dados_select['bruto_sin_iva'] = $this->bruto_sin_iva;
              $this->otros_dscto_excento = trim($rs->fields[34]) ; 
              $this->nmgp_dados_select['otros_dscto_excento'] = $this->otros_dscto_excento;
              $this->otros_dscto_gravado = trim($rs->fields[35]) ; 
              $this->nmgp_dados_select['otros_dscto_gravado'] = $this->otros_dscto_gravado;
              $this->tipo_cuenta = $rs->fields[36] ; 
              $this->nmgp_dados_select['tipo_cuenta'] = $this->tipo_cuenta;
              $this->plazo_dias = $rs->fields[37] ; 
              $this->nmgp_dados_select['plazo_dias'] = $this->plazo_dias;
              $this->costo_mcia_gravada = trim($rs->fields[38]) ; 
              $this->nmgp_dados_select['costo_mcia_gravada'] = $this->costo_mcia_gravada;
              $this->costo_mcia_excenta = trim($rs->fields[39]) ; 
              $this->nmgp_dados_select['costo_mcia_excenta'] = $this->costo_mcia_excenta;
              $this->costo_inv_gravado = trim($rs->fields[40]) ; 
              $this->nmgp_dados_select['costo_inv_gravado'] = $this->costo_inv_gravado;
              $this->costo_inv_excenta = trim($rs->fields[41]) ; 
              $this->nmgp_dados_select['costo_inv_excenta'] = $this->costo_inv_excenta;
              $this->cree = trim($rs->fields[42]) ; 
              $this->nmgp_dados_select['cree'] = $this->cree;
              $this->descuento_pronto = trim($rs->fields[43]) ; 
              $this->nmgp_dados_select['descuento_pronto'] = $this->descuento_pronto;
              $this->factura_enviada = $rs->fields[44] ; 
              $this->nmgp_dados_select['factura_enviada'] = $this->factura_enviada;
              $this->fecha_envio = $rs->fields[45] ; 
              if (substr($this->fecha_envio, 10, 1) == "-") 
              { 
                 $this->fecha_envio = substr($this->fecha_envio, 0, 10) . " " . substr($this->fecha_envio, 11);
              } 
              if (substr($this->fecha_envio, 13, 1) == ".") 
              { 
                 $this->fecha_envio = substr($this->fecha_envio, 0, 13) . ":" . substr($this->fecha_envio, 14, 2) . ":" . substr($this->fecha_envio, 17);
              } 
              $this->nmgp_dados_select['fecha_envio'] = $this->fecha_envio;
              $this->saldo_credito = trim($rs->fields[46]) ; 
              $this->nmgp_dados_select['saldo_credito'] = $this->saldo_credito;
              $this->observacion = $rs->fields[47] ; 
              $this->nmgp_dados_select['observacion'] = $this->observacion;
              $this->subcentro = $rs->fields[48] ; 
              $this->nmgp_dados_select['subcentro'] = $this->subcentro;
              $this->anticipo = trim($rs->fields[49]) ; 
              $this->nmgp_dados_select['anticipo'] = $this->anticipo;
              $this->id_ptv = $rs->fields[50] ; 
              $this->nmgp_dados_select['id_ptv'] = $this->id_ptv;
              $this->resolucion_dian = $rs->fields[51] ; 
              $this->nmgp_dados_select['resolucion_dian'] = $this->resolucion_dian;
              $this->usu_ventas = $rs->fields[52] ; 
              $this->nmgp_dados_select['usu_ventas'] = $this->usu_ventas;
              $this->comision_bancaria = trim($rs->fields[53]) ; 
              $this->nmgp_dados_select['comision_bancaria'] = $this->comision_bancaria;
              $this->total_adm = trim($rs->fields[54]) ; 
              $this->nmgp_dados_select['total_adm'] = $this->total_adm;
              $this->total_imp = trim($rs->fields[55]) ; 
              $this->nmgp_dados_select['total_imp'] = $this->total_imp;
              $this->total_uti = trim($rs->fields[56]) ; 
              $this->nmgp_dados_select['total_uti'] = $this->total_uti;
              $this->iva_aiu = trim($rs->fields[57]) ; 
              $this->nmgp_dados_select['iva_aiu'] = $this->iva_aiu;
              $this->propina = trim($rs->fields[58]) ; 
              $this->nmgp_dados_select['propina'] = $this->propina;
              $this->impo_consumo = trim($rs->fields[59]) ; 
              $this->nmgp_dados_select['impo_consumo'] = $this->impo_consumo;
              $this->impo_consumo2 = trim($rs->fields[60]) ; 
              $this->nmgp_dados_select['impo_consumo2'] = $this->impo_consumo2;
              $this->ajuste = trim($rs->fields[61]) ; 
              $this->nmgp_dados_select['ajuste'] = $this->ajuste;
              $this->tipo_res = $rs->fields[62] ; 
              $this->nmgp_dados_select['tipo_res'] = $this->tipo_res;
              $this->mandante = $rs->fields[63] ; 
              $this->nmgp_dados_select['mandante'] = $this->mandante;
              $this->id_sucursal = $rs->fields[64] ; 
              $this->nmgp_dados_select['id_sucursal'] = $this->id_sucursal;
              $this->municipio = $rs->fields[65] ; 
              $this->nmgp_dados_select['municipio'] = $this->municipio;
              $this->idcaja = $rs->fields[66] ; 
              $this->nmgp_dados_select['idcaja'] = $this->idcaja;
              $this->auuix = $rs->fields[67] ; 
              $this->nmgp_dados_select['auuix'] = $this->auuix;
              $this->despacho = $rs->fields[68] ; 
              $this->nmgp_dados_select['despacho'] = $this->despacho;
              $this->datos_adicionales = $rs->fields[69] ; 
              $this->nmgp_dados_select['datos_adicionales'] = $this->datos_adicionales;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_t = (string)$this->id_t; 
              $this->cliente = (string)$this->cliente; 
              $this->centrocost = (string)$this->centrocost; 
              $this->subtotal = (strpos(strtolower($this->subtotal), "e")) ? (float)$this->subtotal : $this->subtotal; 
              $this->subtotal = (string)$this->subtotal; 
              $this->dscto = (strpos(strtolower($this->dscto), "e")) ? (float)$this->dscto : $this->dscto; 
              $this->dscto = (string)$this->dscto; 
              $this->valor_iva = (strpos(strtolower($this->valor_iva), "e")) ? (float)$this->valor_iva : $this->valor_iva; 
              $this->valor_iva = (string)$this->valor_iva; 
              $this->form = (string)$this->form; 
              $this->valor_neto = (strpos(strtolower($this->valor_neto), "e")) ? (float)$this->valor_neto : $this->valor_neto; 
              $this->valor_neto = (string)$this->valor_neto; 
              $this->valor_pagado = (strpos(strtolower($this->valor_pagado), "e")) ? (float)$this->valor_pagado : $this->valor_pagado; 
              $this->valor_pagado = (string)$this->valor_pagado; 
              $this->valor_cambio = (strpos(strtolower($this->valor_cambio), "e")) ? (float)$this->valor_cambio : $this->valor_cambio; 
              $this->valor_cambio = (string)$this->valor_cambio; 
              $this->tipo_pago = (string)$this->tipo_pago; 
              $this->reteiva = (strpos(strtolower($this->reteiva), "e")) ? (float)$this->reteiva : $this->reteiva; 
              $this->reteiva = (string)$this->reteiva; 
              $this->reteica = (strpos(strtolower($this->reteica), "e")) ? (float)$this->reteica : $this->reteica; 
              $this->reteica = (string)$this->reteica; 
              $this->retefuente = (strpos(strtolower($this->retefuente), "e")) ? (float)$this->retefuente : $this->retefuente; 
              $this->retefuente = (string)$this->retefuente; 
              $this->tipo_venta = (string)$this->tipo_venta; 
              $this->aux_sub = (string)$this->aux_sub; 
              $this->estado = (string)$this->estado; 
              $this->concepto = (string)$this->concepto; 
              $this->cant_total = (strpos(strtolower($this->cant_total), "e")) ? (float)$this->cant_total : $this->cant_total; 
              $this->cant_total = (string)$this->cant_total; 
              $this->flete = (strpos(strtolower($this->flete), "e")) ? (float)$this->flete : $this->flete; 
              $this->flete = (string)$this->flete; 
              $this->base = (strpos(strtolower($this->base), "e")) ? (float)$this->base : $this->base; 
              $this->base = (string)$this->base; 
              $this->base_sin_iva = (strpos(strtolower($this->base_sin_iva), "e")) ? (float)$this->base_sin_iva : $this->base_sin_iva; 
              $this->base_sin_iva = (string)$this->base_sin_iva; 
              $this->valor_bruto = (strpos(strtolower($this->valor_bruto), "e")) ? (float)$this->valor_bruto : $this->valor_bruto; 
              $this->valor_bruto = (string)$this->valor_bruto; 
              $this->base_calculo = (strpos(strtolower($this->base_calculo), "e")) ? (float)$this->base_calculo : $this->base_calculo; 
              $this->base_calculo = (string)$this->base_calculo; 
              $this->base_con_iva = (strpos(strtolower($this->base_con_iva), "e")) ? (float)$this->base_con_iva : $this->base_con_iva; 
              $this->base_con_iva = (string)$this->base_con_iva; 
              $this->bruto_sin_iva = (strpos(strtolower($this->bruto_sin_iva), "e")) ? (float)$this->bruto_sin_iva : $this->bruto_sin_iva; 
              $this->bruto_sin_iva = (string)$this->bruto_sin_iva; 
              $this->otros_dscto_excento = (strpos(strtolower($this->otros_dscto_excento), "e")) ? (float)$this->otros_dscto_excento : $this->otros_dscto_excento; 
              $this->otros_dscto_excento = (string)$this->otros_dscto_excento; 
              $this->otros_dscto_gravado = (strpos(strtolower($this->otros_dscto_gravado), "e")) ? (float)$this->otros_dscto_gravado : $this->otros_dscto_gravado; 
              $this->otros_dscto_gravado = (string)$this->otros_dscto_gravado; 
              $this->tipo_cuenta = (string)$this->tipo_cuenta; 
              $this->plazo_dias = (string)$this->plazo_dias; 
              $this->costo_mcia_gravada = (strpos(strtolower($this->costo_mcia_gravada), "e")) ? (float)$this->costo_mcia_gravada : $this->costo_mcia_gravada; 
              $this->costo_mcia_gravada = (string)$this->costo_mcia_gravada; 
              $this->costo_mcia_excenta = (strpos(strtolower($this->costo_mcia_excenta), "e")) ? (float)$this->costo_mcia_excenta : $this->costo_mcia_excenta; 
              $this->costo_mcia_excenta = (string)$this->costo_mcia_excenta; 
              $this->costo_inv_gravado = (strpos(strtolower($this->costo_inv_gravado), "e")) ? (float)$this->costo_inv_gravado : $this->costo_inv_gravado; 
              $this->costo_inv_gravado = (string)$this->costo_inv_gravado; 
              $this->costo_inv_excenta = (strpos(strtolower($this->costo_inv_excenta), "e")) ? (float)$this->costo_inv_excenta : $this->costo_inv_excenta; 
              $this->costo_inv_excenta = (string)$this->costo_inv_excenta; 
              $this->cree = (strpos(strtolower($this->cree), "e")) ? (float)$this->cree : $this->cree; 
              $this->cree = (string)$this->cree; 
              $this->descuento_pronto = (strpos(strtolower($this->descuento_pronto), "e")) ? (float)$this->descuento_pronto : $this->descuento_pronto; 
              $this->descuento_pronto = (string)$this->descuento_pronto; 
              $this->factura_enviada = (string)$this->factura_enviada; 
              $this->saldo_credito = (strpos(strtolower($this->saldo_credito), "e")) ? (float)$this->saldo_credito : $this->saldo_credito; 
              $this->saldo_credito = (string)$this->saldo_credito; 
              $this->subcentro = (string)$this->subcentro; 
              $this->anticipo = (strpos(strtolower($this->anticipo), "e")) ? (float)$this->anticipo : $this->anticipo; 
              $this->anticipo = (string)$this->anticipo; 
              $this->id_ptv = (string)$this->id_ptv; 
              $this->comision_bancaria = (strpos(strtolower($this->comision_bancaria), "e")) ? (float)$this->comision_bancaria : $this->comision_bancaria; 
              $this->comision_bancaria = (string)$this->comision_bancaria; 
              $this->total_adm = (strpos(strtolower($this->total_adm), "e")) ? (float)$this->total_adm : $this->total_adm; 
              $this->total_adm = (string)$this->total_adm; 
              $this->total_imp = (strpos(strtolower($this->total_imp), "e")) ? (float)$this->total_imp : $this->total_imp; 
              $this->total_imp = (string)$this->total_imp; 
              $this->total_uti = (strpos(strtolower($this->total_uti), "e")) ? (float)$this->total_uti : $this->total_uti; 
              $this->total_uti = (string)$this->total_uti; 
              $this->iva_aiu = (strpos(strtolower($this->iva_aiu), "e")) ? (float)$this->iva_aiu : $this->iva_aiu; 
              $this->iva_aiu = (string)$this->iva_aiu; 
              $this->propina = (strpos(strtolower($this->propina), "e")) ? (float)$this->propina : $this->propina; 
              $this->propina = (string)$this->propina; 
              $this->impo_consumo = (strpos(strtolower($this->impo_consumo), "e")) ? (float)$this->impo_consumo : $this->impo_consumo; 
              $this->impo_consumo = (string)$this->impo_consumo; 
              $this->impo_consumo2 = (strpos(strtolower($this->impo_consumo2), "e")) ? (float)$this->impo_consumo2 : $this->impo_consumo2; 
              $this->impo_consumo2 = (string)$this->impo_consumo2; 
              $this->ajuste = (strpos(strtolower($this->ajuste), "e")) ? (float)$this->ajuste : $this->ajuste; 
              $this->ajuste = (string)$this->ajuste; 
              $this->tipo_res = (string)$this->tipo_res; 
              $this->mandante = (string)$this->mandante; 
              $this->id_sucursal = (string)$this->id_sucursal; 
              $this->municipio = (string)$this->municipio; 
              $this->idcaja = (string)$this->idcaja; 
              $this->despacho = (string)$this->despacho; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['parms'] = "id_t?#?$this->id_t?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] < $qt_geral_reg_form_entrega_parcial_factura_caja_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao']   = '';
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
              $this->cliente = "";  
              $this->nmgp_dados_form["cliente"] = $this->cliente;
              $this->identificacion = "";  
              $this->nmgp_dados_form["identificacion"] = $this->identificacion;
              $this->fecha_fact = "";  
              $this->fecha_fact_hora = "" ;  
              $this->nmgp_dados_form["fecha_fact"] = $this->fecha_fact;
              $this->fecha_vence = "";  
              $this->fecha_vence_hora = "" ;  
              $this->nmgp_dados_form["fecha_vence"] = $this->fecha_vence;
              $this->doc_factura = "";  
              $this->nmgp_dados_form["doc_factura"] = $this->doc_factura;
              $this->centrocost = "";  
              $this->nmgp_dados_form["centrocost"] = $this->centrocost;
              $this->usuario = "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->subtotal = "";  
              $this->nmgp_dados_form["subtotal"] = $this->subtotal;
              $this->dscto = "";  
              $this->nmgp_dados_form["dscto"] = $this->dscto;
              $this->valor_iva = "";  
              $this->nmgp_dados_form["valor_iva"] = $this->valor_iva;
              $this->form = "";  
              $this->nmgp_dados_form["form"] = $this->form;
              $this->valor_neto = "";  
              $this->nmgp_dados_form["valor_neto"] = $this->valor_neto;
              $this->valor_pagado = "";  
              $this->nmgp_dados_form["valor_pagado"] = $this->valor_pagado;
              $this->valor_cambio = "";  
              $this->nmgp_dados_form["valor_cambio"] = $this->valor_cambio;
              $this->tipo_pago = "";  
              $this->nmgp_dados_form["tipo_pago"] = $this->tipo_pago;
              $this->reteiva = "";  
              $this->nmgp_dados_form["reteiva"] = $this->reteiva;
              $this->reteica = "";  
              $this->nmgp_dados_form["reteica"] = $this->reteica;
              $this->retefuente = "";  
              $this->nmgp_dados_form["retefuente"] = $this->retefuente;
              $this->vf_letras = "";  
              $this->nmgp_dados_form["vf_letras"] = $this->vf_letras;
              $this->tipo_venta = "";  
              $this->nmgp_dados_form["tipo_venta"] = $this->tipo_venta;
              $this->aux_sub = "";  
              $this->nmgp_dados_form["aux_sub"] = $this->aux_sub;
              $this->pronto_pago = "";  
              $this->nmgp_dados_form["pronto_pago"] = $this->pronto_pago;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->observanulacion = "";  
              $this->nmgp_dados_form["observanulacion"] = $this->observanulacion;
              $this->concepto = "";  
              $this->nmgp_dados_form["concepto"] = $this->concepto;
              $this->cant_total = "";  
              $this->nmgp_dados_form["cant_total"] = $this->cant_total;
              $this->flete = "";  
              $this->nmgp_dados_form["flete"] = $this->flete;
              $this->base = "";  
              $this->nmgp_dados_form["base"] = $this->base;
              $this->base_sin_iva = "";  
              $this->nmgp_dados_form["base_sin_iva"] = $this->base_sin_iva;
              $this->valor_bruto = "";  
              $this->nmgp_dados_form["valor_bruto"] = $this->valor_bruto;
              $this->base_calculo = "";  
              $this->nmgp_dados_form["base_calculo"] = $this->base_calculo;
              $this->base_con_iva = "";  
              $this->nmgp_dados_form["base_con_iva"] = $this->base_con_iva;
              $this->bruto_sin_iva = "";  
              $this->nmgp_dados_form["bruto_sin_iva"] = $this->bruto_sin_iva;
              $this->otros_dscto_excento = "";  
              $this->nmgp_dados_form["otros_dscto_excento"] = $this->otros_dscto_excento;
              $this->otros_dscto_gravado = "";  
              $this->nmgp_dados_form["otros_dscto_gravado"] = $this->otros_dscto_gravado;
              $this->tipo_cuenta = "";  
              $this->nmgp_dados_form["tipo_cuenta"] = $this->tipo_cuenta;
              $this->plazo_dias = "";  
              $this->nmgp_dados_form["plazo_dias"] = $this->plazo_dias;
              $this->costo_mcia_gravada = "";  
              $this->nmgp_dados_form["costo_mcia_gravada"] = $this->costo_mcia_gravada;
              $this->costo_mcia_excenta = "";  
              $this->nmgp_dados_form["costo_mcia_excenta"] = $this->costo_mcia_excenta;
              $this->costo_inv_gravado = "";  
              $this->nmgp_dados_form["costo_inv_gravado"] = $this->costo_inv_gravado;
              $this->costo_inv_excenta = "";  
              $this->nmgp_dados_form["costo_inv_excenta"] = $this->costo_inv_excenta;
              $this->cree = "";  
              $this->nmgp_dados_form["cree"] = $this->cree;
              $this->descuento_pronto = "";  
              $this->nmgp_dados_form["descuento_pronto"] = $this->descuento_pronto;
              $this->factura_enviada = "";  
              $this->nmgp_dados_form["factura_enviada"] = $this->factura_enviada;
              $this->fecha_envio = "";  
              $this->fecha_envio_hora = "" ;  
              $this->nmgp_dados_form["fecha_envio"] = $this->fecha_envio;
              $this->saldo_credito = "";  
              $this->nmgp_dados_form["saldo_credito"] = $this->saldo_credito;
              $this->observacion = "";  
              $this->nmgp_dados_form["observacion"] = $this->observacion;
              $this->subcentro = "";  
              $this->nmgp_dados_form["subcentro"] = $this->subcentro;
              $this->anticipo = "";  
              $this->nmgp_dados_form["anticipo"] = $this->anticipo;
              $this->id_ptv = "";  
              $this->nmgp_dados_form["id_ptv"] = $this->id_ptv;
              $this->resolucion_dian = "";  
              $this->nmgp_dados_form["resolucion_dian"] = $this->resolucion_dian;
              $this->usu_ventas = "";  
              $this->nmgp_dados_form["usu_ventas"] = $this->usu_ventas;
              $this->comision_bancaria = "";  
              $this->nmgp_dados_form["comision_bancaria"] = $this->comision_bancaria;
              $this->total_adm = "";  
              $this->nmgp_dados_form["total_adm"] = $this->total_adm;
              $this->total_imp = "";  
              $this->nmgp_dados_form["total_imp"] = $this->total_imp;
              $this->total_uti = "";  
              $this->nmgp_dados_form["total_uti"] = $this->total_uti;
              $this->iva_aiu = "";  
              $this->nmgp_dados_form["iva_aiu"] = $this->iva_aiu;
              $this->propina = "";  
              $this->nmgp_dados_form["propina"] = $this->propina;
              $this->impo_consumo = "";  
              $this->nmgp_dados_form["impo_consumo"] = $this->impo_consumo;
              $this->impo_consumo2 = "";  
              $this->nmgp_dados_form["impo_consumo2"] = $this->impo_consumo2;
              $this->ajuste = "";  
              $this->nmgp_dados_form["ajuste"] = $this->ajuste;
              $this->tipo_res = "";  
              $this->nmgp_dados_form["tipo_res"] = $this->tipo_res;
              $this->mandante = "";  
              $this->nmgp_dados_form["mandante"] = $this->mandante;
              $this->id_sucursal = "";  
              $this->nmgp_dados_form["id_sucursal"] = $this->id_sucursal;
              $this->municipio = "";  
              $this->nmgp_dados_form["municipio"] = $this->municipio;
              $this->idcaja = "";  
              $this->nmgp_dados_form["idcaja"] = $this->idcaja;
              $this->auuix = "";  
              $this->nmgp_dados_form["auuix"] = $this->auuix;
              $this->despacho = "";  
              $this->nmgp_dados_form["despacho"] = $this->despacho;
              $this->datos_adicionales = "";  
              $this->nmgp_dados_form["datos_adicionales"] = $this->datos_adicionales;
              $this->bodega_entrega = "";  
              $this->nmgp_dados_form["bodega_entrega"] = $this->bodega_entrega;
              $this->observacion_entrega = "";  
              $this->nmgp_dados_form["observacion_entrega"] = $this->observacion_entrega;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_detalle_caja_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dados_select'];
           $this->SC_log_arr['fields']['cliente']['0'] =  $nmgp_dados_select['cliente'];
           $this->SC_log_arr['fields']['identificacion']['0'] =  $nmgp_dados_select['identificacion'];
           $this->SC_log_arr['fields']['fecha_fact']['0'] =  $nmgp_dados_select['fecha_fact'];
           $this->SC_log_arr['fields']['fecha_vence']['0'] =  $nmgp_dados_select['fecha_vence'];
           $this->SC_log_arr['fields']['doc_factura']['0'] =  $nmgp_dados_select['doc_factura'];
           $this->SC_log_arr['fields']['centrocost']['0'] =  $nmgp_dados_select['centrocost'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['subtotal']['0'] =  $nmgp_dados_select['subtotal'];
           $this->SC_log_arr['fields']['dscto']['0'] =  $nmgp_dados_select['dscto'];
           $this->SC_log_arr['fields']['valor_iva']['0'] =  $nmgp_dados_select['valor_iva'];
           $this->SC_log_arr['fields']['form']['0'] =  $nmgp_dados_select['form'];
           $this->SC_log_arr['fields']['valor_neto']['0'] =  $nmgp_dados_select['valor_neto'];
           $this->SC_log_arr['fields']['valor_pagado']['0'] =  $nmgp_dados_select['valor_pagado'];
           $this->SC_log_arr['fields']['valor_cambio']['0'] =  $nmgp_dados_select['valor_cambio'];
           $this->SC_log_arr['fields']['tipo_pago']['0'] =  $nmgp_dados_select['tipo_pago'];
           $this->SC_log_arr['fields']['reteiva']['0'] =  $nmgp_dados_select['reteiva'];
           $this->SC_log_arr['fields']['reteica']['0'] =  $nmgp_dados_select['reteica'];
           $this->SC_log_arr['fields']['retefuente']['0'] =  $nmgp_dados_select['retefuente'];
           $this->SC_log_arr['fields']['vf_letras']['0'] =  $nmgp_dados_select['vf_letras'];
           $this->SC_log_arr['fields']['tipo_venta']['0'] =  $nmgp_dados_select['tipo_venta'];
           $this->SC_log_arr['fields']['aux_sub']['0'] =  $nmgp_dados_select['aux_sub'];
           $this->SC_log_arr['fields']['pronto_pago']['0'] =  $nmgp_dados_select['pronto_pago'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['observanulacion']['0'] =  $nmgp_dados_select['observanulacion'];
           $this->SC_log_arr['fields']['concepto']['0'] =  $nmgp_dados_select['concepto'];
           $this->SC_log_arr['fields']['cant_total']['0'] =  $nmgp_dados_select['cant_total'];
           $this->SC_log_arr['fields']['flete']['0'] =  $nmgp_dados_select['flete'];
           $this->SC_log_arr['fields']['base']['0'] =  $nmgp_dados_select['base'];
           $this->SC_log_arr['fields']['base_sin_iva']['0'] =  $nmgp_dados_select['base_sin_iva'];
           $this->SC_log_arr['fields']['valor_bruto']['0'] =  $nmgp_dados_select['valor_bruto'];
           $this->SC_log_arr['fields']['base_calculo']['0'] =  $nmgp_dados_select['base_calculo'];
           $this->SC_log_arr['fields']['base_con_iva']['0'] =  $nmgp_dados_select['base_con_iva'];
           $this->SC_log_arr['fields']['bruto_sin_iva']['0'] =  $nmgp_dados_select['bruto_sin_iva'];
           $this->SC_log_arr['fields']['otros_dscto_excento']['0'] =  $nmgp_dados_select['otros_dscto_excento'];
           $this->SC_log_arr['fields']['otros_dscto_gravado']['0'] =  $nmgp_dados_select['otros_dscto_gravado'];
           $this->SC_log_arr['fields']['tipo_cuenta']['0'] =  $nmgp_dados_select['tipo_cuenta'];
           $this->SC_log_arr['fields']['plazo_dias']['0'] =  $nmgp_dados_select['plazo_dias'];
           $this->SC_log_arr['fields']['costo_mcia_gravada']['0'] =  $nmgp_dados_select['costo_mcia_gravada'];
           $this->SC_log_arr['fields']['costo_mcia_excenta']['0'] =  $nmgp_dados_select['costo_mcia_excenta'];
           $this->SC_log_arr['fields']['costo_inv_gravado']['0'] =  $nmgp_dados_select['costo_inv_gravado'];
           $this->SC_log_arr['fields']['costo_inv_excenta']['0'] =  $nmgp_dados_select['costo_inv_excenta'];
           $this->SC_log_arr['fields']['cree']['0'] =  $nmgp_dados_select['cree'];
           $this->SC_log_arr['fields']['descuento_pronto']['0'] =  $nmgp_dados_select['descuento_pronto'];
           $this->SC_log_arr['fields']['factura_enviada']['0'] =  $nmgp_dados_select['factura_enviada'];
           $this->SC_log_arr['fields']['fecha_envio']['0'] =  $nmgp_dados_select['fecha_envio'];
           $this->SC_log_arr['fields']['saldo_credito']['0'] =  $nmgp_dados_select['saldo_credito'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion'];
           $this->SC_log_arr['fields']['subcentro']['0'] =  $nmgp_dados_select['subcentro'];
           $this->SC_log_arr['fields']['anticipo']['0'] =  $nmgp_dados_select['anticipo'];
           $this->SC_log_arr['fields']['id_ptv']['0'] =  $nmgp_dados_select['id_ptv'];
           $this->SC_log_arr['fields']['resolucion_dian']['0'] =  $nmgp_dados_select['resolucion_dian'];
           $this->SC_log_arr['fields']['usu_ventas']['0'] =  $nmgp_dados_select['usu_ventas'];
           $this->SC_log_arr['fields']['comision_bancaria']['0'] =  $nmgp_dados_select['comision_bancaria'];
           $this->SC_log_arr['fields']['total_adm']['0'] =  $nmgp_dados_select['total_adm'];
           $this->SC_log_arr['fields']['total_imp']['0'] =  $nmgp_dados_select['total_imp'];
           $this->SC_log_arr['fields']['total_uti']['0'] =  $nmgp_dados_select['total_uti'];
           $this->SC_log_arr['fields']['iva_aiu']['0'] =  $nmgp_dados_select['iva_aiu'];
           $this->SC_log_arr['fields']['propina']['0'] =  $nmgp_dados_select['propina'];
           $this->SC_log_arr['fields']['impo_consumo']['0'] =  $nmgp_dados_select['impo_consumo'];
           $this->SC_log_arr['fields']['impo_consumo2']['0'] =  $nmgp_dados_select['impo_consumo2'];
           $this->SC_log_arr['fields']['ajuste']['0'] =  $nmgp_dados_select['ajuste'];
           $this->SC_log_arr['fields']['tipo_res']['0'] =  $nmgp_dados_select['tipo_res'];
           $this->SC_log_arr['fields']['mandante']['0'] =  $nmgp_dados_select['mandante'];
           $this->SC_log_arr['fields']['id_sucursal']['0'] =  $nmgp_dados_select['id_sucursal'];
           $this->SC_log_arr['fields']['municipio']['0'] =  $nmgp_dados_select['municipio'];
           $this->SC_log_arr['fields']['idcaja']['0'] =  $nmgp_dados_select['idcaja'];
           $this->SC_log_arr['fields']['auuix']['0'] =  $nmgp_dados_select['auuix'];
           $this->SC_log_arr['fields']['despacho']['0'] =  $nmgp_dados_select['despacho'];
           $this->SC_log_arr['fields']['datos_adicionales']['0'] =  $nmgp_dados_select['datos_adicionales'];
           $this->SC_log_arr['fields']['bodega_entrega']['0'] =  $nmgp_dados_select['bodega_entrega'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['cliente']['1'] =  $this->cliente;
       $this->SC_log_arr['fields']['identificacion']['1'] =  $this->identificacion;
       $this->SC_log_arr['fields']['fecha_fact']['1'] =  $this->fecha_fact;
       $this->SC_log_arr['fields']['fecha_vence']['1'] =  $this->fecha_vence;
       $this->SC_log_arr['fields']['doc_factura']['1'] =  $this->doc_factura;
       $this->SC_log_arr['fields']['centrocost']['1'] =  $this->centrocost;
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['subtotal']['1'] =  $this->subtotal;
       $this->SC_log_arr['fields']['dscto']['1'] =  $this->dscto;
       $this->SC_log_arr['fields']['valor_iva']['1'] =  $this->valor_iva;
       $this->SC_log_arr['fields']['form']['1'] =  $this->form;
       $this->SC_log_arr['fields']['valor_neto']['1'] =  $this->valor_neto;
       $this->SC_log_arr['fields']['valor_pagado']['1'] =  $this->valor_pagado;
       $this->SC_log_arr['fields']['valor_cambio']['1'] =  $this->valor_cambio;
       $this->SC_log_arr['fields']['tipo_pago']['1'] =  $this->tipo_pago;
       $this->SC_log_arr['fields']['reteiva']['1'] =  $this->reteiva;
       $this->SC_log_arr['fields']['reteica']['1'] =  $this->reteica;
       $this->SC_log_arr['fields']['retefuente']['1'] =  $this->retefuente;
       $this->SC_log_arr['fields']['vf_letras']['1'] =  $this->vf_letras;
       $this->SC_log_arr['fields']['tipo_venta']['1'] =  $this->tipo_venta;
       $this->SC_log_arr['fields']['aux_sub']['1'] =  $this->aux_sub;
       $this->SC_log_arr['fields']['pronto_pago']['1'] =  $this->pronto_pago;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['observanulacion']['1'] =  $this->observanulacion;
       $this->SC_log_arr['fields']['concepto']['1'] =  $this->concepto;
       $this->SC_log_arr['fields']['cant_total']['1'] =  $this->cant_total;
       $this->SC_log_arr['fields']['flete']['1'] =  $this->flete;
       $this->SC_log_arr['fields']['base']['1'] =  $this->base;
       $this->SC_log_arr['fields']['base_sin_iva']['1'] =  $this->base_sin_iva;
       $this->SC_log_arr['fields']['valor_bruto']['1'] =  $this->valor_bruto;
       $this->SC_log_arr['fields']['base_calculo']['1'] =  $this->base_calculo;
       $this->SC_log_arr['fields']['base_con_iva']['1'] =  $this->base_con_iva;
       $this->SC_log_arr['fields']['bruto_sin_iva']['1'] =  $this->bruto_sin_iva;
       $this->SC_log_arr['fields']['otros_dscto_excento']['1'] =  $this->otros_dscto_excento;
       $this->SC_log_arr['fields']['otros_dscto_gravado']['1'] =  $this->otros_dscto_gravado;
       $this->SC_log_arr['fields']['tipo_cuenta']['1'] =  $this->tipo_cuenta;
       $this->SC_log_arr['fields']['plazo_dias']['1'] =  $this->plazo_dias;
       $this->SC_log_arr['fields']['costo_mcia_gravada']['1'] =  $this->costo_mcia_gravada;
       $this->SC_log_arr['fields']['costo_mcia_excenta']['1'] =  $this->costo_mcia_excenta;
       $this->SC_log_arr['fields']['costo_inv_gravado']['1'] =  $this->costo_inv_gravado;
       $this->SC_log_arr['fields']['costo_inv_excenta']['1'] =  $this->costo_inv_excenta;
       $this->SC_log_arr['fields']['cree']['1'] =  $this->cree;
       $this->SC_log_arr['fields']['descuento_pronto']['1'] =  $this->descuento_pronto;
       $this->SC_log_arr['fields']['factura_enviada']['1'] =  $this->factura_enviada;
       $this->SC_log_arr['fields']['fecha_envio']['1'] =  $this->fecha_envio;
       $this->SC_log_arr['fields']['saldo_credito']['1'] =  $this->saldo_credito;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion;
       $this->SC_log_arr['fields']['subcentro']['1'] =  $this->subcentro;
       $this->SC_log_arr['fields']['anticipo']['1'] =  $this->anticipo;
       $this->SC_log_arr['fields']['id_ptv']['1'] =  $this->id_ptv;
       $this->SC_log_arr['fields']['resolucion_dian']['1'] =  $this->resolucion_dian;
       $this->SC_log_arr['fields']['usu_ventas']['1'] =  $this->usu_ventas;
       $this->SC_log_arr['fields']['comision_bancaria']['1'] =  $this->comision_bancaria;
       $this->SC_log_arr['fields']['total_adm']['1'] =  $this->total_adm;
       $this->SC_log_arr['fields']['total_imp']['1'] =  $this->total_imp;
       $this->SC_log_arr['fields']['total_uti']['1'] =  $this->total_uti;
       $this->SC_log_arr['fields']['iva_aiu']['1'] =  $this->iva_aiu;
       $this->SC_log_arr['fields']['propina']['1'] =  $this->propina;
       $this->SC_log_arr['fields']['impo_consumo']['1'] =  $this->impo_consumo;
       $this->SC_log_arr['fields']['impo_consumo2']['1'] =  $this->impo_consumo2;
       $this->SC_log_arr['fields']['ajuste']['1'] =  $this->ajuste;
       $this->SC_log_arr['fields']['tipo_res']['1'] =  $this->tipo_res;
       $this->SC_log_arr['fields']['mandante']['1'] =  $this->mandante;
       $this->SC_log_arr['fields']['id_sucursal']['1'] =  $this->id_sucursal;
       $this->SC_log_arr['fields']['municipio']['1'] =  $this->municipio;
       $this->SC_log_arr['fields']['idcaja']['1'] =  $this->idcaja;
       $this->SC_log_arr['fields']['auuix']['1'] =  $this->auuix;
       $this->SC_log_arr['fields']['despacho']['1'] =  $this->despacho;
       $this->SC_log_arr['fields']['datos_adicionales']['1'] =  $this->datos_adicionales;
       $this->SC_log_arr['fields']['bodega_entrega']['1'] =  $this->bodega_entrega;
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
       $Log_labels['cliente'] =  "Cliente";
       $Log_labels['identificacion'] =  "Identificacion";
       $Log_labels['fecha_fact'] =  "Fecha";
       $Log_labels['fecha_vence'] =  "Fecha Vence";
       $Log_labels['doc_factura'] =  "Número";
       $Log_labels['centrocost'] =  "Centrocost";
       $Log_labels['usuario'] =  "Usuario";
       $Log_labels['subtotal'] =  "Subtotal";
       $Log_labels['dscto'] =  "Dscto";
       $Log_labels['valor_iva'] =  "Valor Iva";
       $Log_labels['form'] =  "Form";
       $Log_labels['valor_neto'] =  "Total";
       $Log_labels['valor_pagado'] =  "Valor Pagado";
       $Log_labels['valor_cambio'] =  "Valor Cambio";
       $Log_labels['tipo_pago'] =  "Tipo Pago";
       $Log_labels['reteiva'] =  "Reteiva";
       $Log_labels['reteica'] =  "Reteica";
       $Log_labels['retefuente'] =  "Retefuente";
       $Log_labels['vf_letras'] =  "Vf Letras";
       $Log_labels['tipo_venta'] =  "Tipo Venta";
       $Log_labels['aux_sub'] =  "Aux Sub";
       $Log_labels['pronto_pago'] =  "Pronto Pago";
       $Log_labels['estado'] =  "Estado";
       $Log_labels['observanulacion'] =  "Observanulacion";
       $Log_labels['concepto'] =  "Concepto";
       $Log_labels['cant_total'] =  "Cant Total";
       $Log_labels['flete'] =  "Flete";
       $Log_labels['base'] =  "Base";
       $Log_labels['base_sin_iva'] =  "Base Sin Iva";
       $Log_labels['valor_bruto'] =  "Valor Bruto";
       $Log_labels['base_calculo'] =  "Base Calculo";
       $Log_labels['base_con_iva'] =  "Base Con Iva";
       $Log_labels['bruto_sin_iva'] =  "Bruto Sin Iva";
       $Log_labels['otros_dscto_excento'] =  "Otros Dscto Excento";
       $Log_labels['otros_dscto_gravado'] =  "Otros Dscto Gravado";
       $Log_labels['tipo_cuenta'] =  "Tipo Cuenta";
       $Log_labels['plazo_dias'] =  "Plazo Dias";
       $Log_labels['costo_mcia_gravada'] =  "Costo Mcia Gravada";
       $Log_labels['costo_mcia_excenta'] =  "Costo Mcia Excenta";
       $Log_labels['costo_inv_gravado'] =  "Costo Inv Gravado";
       $Log_labels['costo_inv_excenta'] =  "Costo Inv Excenta";
       $Log_labels['cree'] =  "Cree";
       $Log_labels['descuento_pronto'] =  "Descuento Pronto";
       $Log_labels['factura_enviada'] =  "Factura Enviada";
       $Log_labels['fecha_envio'] =  "Fecha Envio";
       $Log_labels['saldo_credito'] =  "Saldo Credito";
       $Log_labels['observacion'] =  "Observacion";
       $Log_labels['subcentro'] =  "Subcentro";
       $Log_labels['anticipo'] =  "Anticipo";
       $Log_labels['id_ptv'] =  "Id Ptv";
       $Log_labels['resolucion_dian'] =  "Resolucion Dian";
       $Log_labels['usu_ventas'] =  "Usu Ventas";
       $Log_labels['comision_bancaria'] =  "Comision Bancaria";
       $Log_labels['total_adm'] =  "Total Adm";
       $Log_labels['total_imp'] =  "Total Imp";
       $Log_labels['total_uti'] =  "Total Uti";
       $Log_labels['iva_aiu'] =  "Iva Aiu";
       $Log_labels['propina'] =  "Propina";
       $Log_labels['impo_consumo'] =  "Impo Consumo";
       $Log_labels['impo_consumo2'] =  "Impo Consumo 2";
       $Log_labels['ajuste'] =  "Ajuste";
       $Log_labels['tipo_res'] =  "Tipo Res";
       $Log_labels['mandante'] =  "Mandante";
       $Log_labels['id_sucursal'] =  "Id Sucursal";
       $Log_labels['municipio'] =  "Municipio";
       $Log_labels['idcaja'] =  "Idcaja";
       $Log_labels['auuix'] =  "Auuix";
       $Log_labels['despacho'] =  "Despacho";
       $Log_labels['datos_adicionales'] =  "Datos Adicionales";
       $Log_labels['bodega_entrega'] =  "Articulos para entregar";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function scajaxbutton_finalizar_enviar_a_bodega_onClick()
{
$_SESSION['scriptcase']['form_entrega_parcial_factura_caja_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
$original_cliente = $this->cliente;
$original_observacion_entrega = $this->observacion_entrega;

$adicion_term = '"entrega_parcial_de_articulos":"FINALIZADA"';

 
      $nm_select = "
	SELECT 
		fc.doc_factura 
	FROM 
		factura_caja fc 
	WHERE 
		fc.id_t = '".$this->id_t ."' AND 
		(fc.estado > 1 OR fc.datos_adicionales LIKE '%" . $adicion_term . "%')
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_facturacja = array();
     if ($this->id_t != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_facturacja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_facturacja = false;
          $this->ds_facturacja_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if (!empty($this->ds_facturacja )) {
	$this->nm_mens_alert[] = "La factura " . $this->ds_facturacja[0][0] . " ya fue entregada anteriormente o se encuentra anulada"; $this->nm_params_alert[] = [
		'title' => 'Error al finalizar',
		'type' => 'error'
	]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("La factura " . $this->ds_facturacja[0][0] . " ya fue entregada anteriormente o se encuentra anulada", [
		'title' => 'Error al finalizar',
		'type' => 'error'
	]); }return;
}

 
      $nm_select = "
	SELECT 
		fdc.nombre,
		(fdc.cant - fdc.devolucion),
		fdc.devolucion
	FROM 
		factura_caja fc 
		JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t
	WHERE 
		fc.id_t = '".$this->id_t ."' AND 
		((fdc.cant - fdc.devolucion) < fdc.serial_articulo OR (fdc.cant - fdc.devolucion) = 0) AND 
		fdc.serial_articulo != 0
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_facturacja_detael = array();
     if ($this->id_t != "")
     { 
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
                      $this->ds_facturacja_detael[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_facturacja_detael = false;
          $this->ds_facturacja_detael_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if (!empty($this->ds_facturacja_detael )) {
	$prods_devul = [];
	foreach ($this->ds_facturacja_detael  as $item) {
		$cantdisp = (int) $item[1];
		$cantdev = (int) $item[2];
		
		$prods_devul[] = "<li>" . $item[0] . ", Cant.Disp. (" . $cantdisp . "), Dev. (" . $cantdev . ")</li>";
	}
	$listprods = implode(",", $prods_devul);
	$listprods = "<ul>" . $listprods . "</ul>";
	
	$this->nm_mens_alert[] = "Los siguientes productos tienen devolución <br>" . $listprods; $this->nm_params_alert[] = [
		'title' => 'Error al finalizar',
		'type' => 'error'
	]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Los siguientes productos tienen devolución <br>" . $listprods, [
		'title' => 'Error al finalizar',
		'type' => 'error'
	]); }return;
}




     $nm_select =" 	INSERT INTO factura_caja_bodega_entrega_parcial ( 		cliente_id, 		factura_id,  		articulo_id,  		cantidad_facturada,  		cantidad_entregada,  		usuario, 		tipo, 		documento,  		factura_detalle_id, 		cantidad_disponible, 		cantidad_devuelta 	)  	(SELECT  		fc.cliente, 		fdc.id_factura,  		fdc.articulo,  		fdc.cant,  		fdc.serial_articulo, 		'".$this->sc_temp_usr_login."', 		'FACTURA', 		fc.doc_factura, 		fdc.id, 		(fdc.cant - fdc.serial_articulo - fdc.devolucion), 		fdc.devolucion 	FROM  		factura_detalle_caja fdc  		JOIN factura_caja fc ON fc.id_t = fdc.id_factura 		JOIN articulo a ON a.idarticulo = fdc.articulo 	WHERE  		NOT EXISTS ( 			SELECT *  			FROM factura_caja_bodega_entrega_parcial b  			WHERE  				b.cliente_id = fc.cliente AND  				b.factura_id = fdc.id_factura AND  				b.articulo_id = fdc.articulo AND  				b.cantidad_facturada = fdc.cant AND 				b.tipo = 'FACTURA' 		) AND  		fc.estado <= 1 AND 		a.tipo_articulo = 1 AND 		fdc.id_factura = '".$this->id_t ."' AND  		fdc.serial_articulo < fdc.cant AND 		(fdc.cant - fdc.devolucion) > 0 	) "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_entrega_parcial_factura_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

$adicionales = json_decode($this->datos_adicionales , true);
$adicionales['entrega_parcial_de_articulos'] = "FINALIZADA";
$adicionales_encoded = json_encode($adicionales, JSON_UNESCAPED_UNICODE );

$this->NM_ajax_info['buttonDisplay']['finalizar_enviar_a_bodega'] = $this->nmgp_botoes["finalizar_enviar_a_bodega"] = "off";;

$update_table  = 'factura_caja';
$update_where  = "id_t = '".$this->id_t ."'";
$update_fields = array(
     "datos_adicionales = '".$adicionales_encoded."'",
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
                form_entrega_parcial_factura_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

if (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && !$this->Ini->sc_tem_trans_banco)
{
    $this->Ini->sc_tem_trans_banco = $this->Db->BeginTrans();
}

$insert_table  = 'factura_caja_entrega_articulos_maestro';
$insert_fields = [
     'cliente_id' 	=> "'" . $this->cliente  . "'",
     'factura_id' 	=> "'" . $this->id_t  . "'",
	 'observacion' 	=> "'" . $this->observacion_entrega . "'",
	 'usuario'		=> "'" . $this->sc_temp_usr_login. "'",
	 'estado'		=> "'SIN_FINALIZAR'",
	 'tipo'			=> "'FACTURA'",
];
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
                form_entrega_parcial_factura_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_maestroid = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_maestroid[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_maestroid = false;
          $this->ds_maestroid_erro = $this->Db->ErrorMsg();
      } 
;

if (!empty($this->ds_maestroid )) {
	$maestroId = $this->ds_maestroid[0][0];
	
	
     $nm_select =" 		INSERT INTO factura_caja_entrega_articulos_detalle ( 			maestro_id, 			bodega_id, 			factura_id, 			articulo_id, 			cantidad_disponible, 			cantidad_entregada, 			tipo, 			documento 		)  		(SELECT  			'" . $maestroId . "', 			id, 			factura_id,  			articulo_id, 			cantidad_facturada, 			cantidad_entregada, 			tipo, 			documento 		FROM  			factura_caja_bodega_entrega_parcial  		WHERE  			factura_id = '". $this->id_t  ."' AND  			cantidad_entregada > 0 AND  			tipo = 'FACTURA') 		UNION 		(SELECT  			'" . $maestroId . "', 			0, 			fdc.id_factura,  			fdc.articulo,  			fdc.cant,  			fdc.serial_articulo, 			'FACTURA', 			fc.doc_factura 		FROM  			factura_detalle_caja fdc  			JOIN factura_caja fc ON fc.id_t = fdc.id_factura 			JOIN articulo a ON a.idarticulo = fdc.articulo 		WHERE 			fc.estado <= 1 AND 			a.tipo_articulo = 1 AND 			fdc.id_factura = '".$this->id_t ."' AND  			fdc.serial_articulo = fdc.cant AND 			(fdc.cant - fdc.devolucion) > 0 		) 	"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_entrega_parcial_factura_caja_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	
	 
      $nm_select = "SELECT * FROM factura_caja_entrega_articulos_detalle WHERE maestro_id = '" . $maestroId . "' LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bodega = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_bodega[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bodega = false;
          $this->ds_bodega_erro = $this->Db->ErrorMsg();
      } 
;

	if (!empty($this->ds_bodega )) {
		
     $nm_select ="UPDATE factura_caja_entrega_articulos_maestro SET estado = 'FINALIZADO' WHERE id = '" . $maestroId . "'"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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

		
		$this->nm_mens_alert[] = "Entrega finalizada"; $this->nm_params_alert[] = [
			'title' => 'Proceso exitoso',
			'type' => 'success'
		]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Entrega finalizada", [
			'title' => 'Proceso exitoso',
			'type' => 'success'
		]); } if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('almacen_entrega_de_articulos_pdf') . "/", $this->nm_location, "maestro_id?#?" . NM_encode_input($maestroId) . "?@?", "_self", "ret_self", 440, 630);
 };
	} else {
		
		
			
			$this->nm_mens_alert[] = "los articulos fueron movidos a la bodega de pendientes"; $this->nm_params_alert[] = [
				'title' => 'Proceso exitoso',
				'type' => 'success'
			]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("los articulos fueron movidos a la bodega de pendientes", [
				'title' => 'Proceso exitoso',
				'type' => 'success'
			]); }if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->RollbackTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

	}
}

sleep(2);
 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_entrega_parcial_factura_caja') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };



if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_entrega_parcial_factura_caja_mob']['contr_erro'] = 'off';
$modificado_cliente = $this->cliente;
$modificado_observacion_entrega = $this->observacion_entrega;
$this->nm_formatar_campos('cliente', 'observacion_entrega');
if ($original_cliente !== $modificado_cliente || isset($this->nmgp_cmp_readonly['cliente']) || (isset($bFlagRead_cliente) && $bFlagRead_cliente))
{
    $this->ajax_return_values_cliente(true);
}
if ($original_observacion_entrega !== $modificado_observacion_entrega || isset($this->nmgp_cmp_readonly['observacion_entrega']) || (isset($bFlagRead_observacion_entrega) && $bFlagRead_observacion_entrega))
{
    $this->ajax_return_values_observacion_entrega(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
form_entrega_parcial_factura_caja_mob_pack_ajax_response();
exit;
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_entrega_parcial_factura_caja_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_entrega_parcial_factura_caja_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_t", "cliente", "identificacion", "fecha_fact", "fecha_vence", "doc_factura", "centrocost", "usuario", "subtotal", "dscto", "valor_iva", "form", "valor_neto", "valor_pagado", "valor_cambio", "tipo_pago", "reteiva", "reteica", "retefuente", "vf_letras", "tipo_venta", "aux_sub", "pronto_pago", "estado", "observanulacion", "concepto", "cant_total", "flete", "base", "base_sin_iva", "valor_bruto", "base_calculo", "base_con_iva", "bruto_sin_iva", "otros_dscto_excento", "otros_dscto_gravado", "tipo_cuenta", "plazo_dias", "costo_mcia_gravada", "costo_mcia_excenta", "costo_inv_gravado", "costo_inv_excenta", "cree", "descuento_pronto", "factura_enviada", "fecha_envio", "saldo_credito", "observacion", "subcentro", "anticipo", "id_ptv", "resolucion_dian", "usu_ventas", "comision_bancaria", "total_adm", "total_imp", "total_uti", "iva_aiu", "propina", "impo_consumo", "impo_consumo2", "ajuste", "tipo_res", "mandante", "id_sucursal", "municipio", "idcaja", "auuix", "despacho", "datos_adicionales"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['csrf_token'];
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

   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_t", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_cliente($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cliente", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "identificacion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_fact", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_vence", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "doc_factura", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "centrocost", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "usuario", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "subtotal", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "dscto", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "valor_iva", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "form", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "valor_neto", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "valor_pagado", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "valor_cambio", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "tipo_pago", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "reteiva", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "reteica", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "retefuente", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "vf_letras", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "tipo_venta", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "aux_sub", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "pronto_pago", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "estado", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "observanulacion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "concepto", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "cant_total", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "flete", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "base", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "base_sin_iva", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "valor_bruto", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "base_calculo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "base_con_iva", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "bruto_sin_iva", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "otros_dscto_excento", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "otros_dscto_gravado", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "tipo_cuenta", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "plazo_dias", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "costo_mcia_gravada", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "costo_mcia_excenta", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "costo_inv_gravado", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "costo_inv_excenta", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "cree", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "descuento_pronto", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "factura_enviada", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "fecha_envio", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "saldo_credito", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "observacion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "subcentro", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "anticipo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "id_ptv", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "resolucion_dian", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "usu_ventas", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "comision_bancaria", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "total_adm", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "total_imp", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "total_uti", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "iva_aiu", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "propina", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "impo_consumo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "impo_consumo2", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "ajuste", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "tipo_res", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "mandante", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "id_sucursal", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "municipio", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "idcaja", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "auuix", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "despacho", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "datos_adicionales", $arg_search, $data_search);
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter_form'] . " and (id_t=" . $_SESSION['ep_maestro_id'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where id_t=" . $_SESSION['ep_maestro_id'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_entrega_parcial_factura_caja_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['total'] = $qt_geral_reg_form_entrega_parcial_factura_caja_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_t";$nm_numeric[] = "cliente";$nm_numeric[] = "centrocost";$nm_numeric[] = "subtotal";$nm_numeric[] = "dscto";$nm_numeric[] = "valor_iva";$nm_numeric[] = "form";$nm_numeric[] = "valor_neto";$nm_numeric[] = "valor_pagado";$nm_numeric[] = "valor_cambio";$nm_numeric[] = "tipo_pago";$nm_numeric[] = "reteiva";$nm_numeric[] = "reteica";$nm_numeric[] = "retefuente";$nm_numeric[] = "tipo_venta";$nm_numeric[] = "aux_sub";$nm_numeric[] = "estado";$nm_numeric[] = "concepto";$nm_numeric[] = "cant_total";$nm_numeric[] = "flete";$nm_numeric[] = "base";$nm_numeric[] = "base_sin_iva";$nm_numeric[] = "valor_bruto";$nm_numeric[] = "base_calculo";$nm_numeric[] = "base_con_iva";$nm_numeric[] = "bruto_sin_iva";$nm_numeric[] = "otros_dscto_excento";$nm_numeric[] = "otros_dscto_gravado";$nm_numeric[] = "tipo_cuenta";$nm_numeric[] = "plazo_dias";$nm_numeric[] = "costo_mcia_gravada";$nm_numeric[] = "costo_mcia_excenta";$nm_numeric[] = "costo_inv_gravado";$nm_numeric[] = "costo_inv_excenta";$nm_numeric[] = "cree";$nm_numeric[] = "descuento_pronto";$nm_numeric[] = "factura_enviada";$nm_numeric[] = "saldo_credito";$nm_numeric[] = "subcentro";$nm_numeric[] = "anticipo";$nm_numeric[] = "id_ptv";$nm_numeric[] = "comision_bancaria";$nm_numeric[] = "total_adm";$nm_numeric[] = "total_imp";$nm_numeric[] = "total_uti";$nm_numeric[] = "iva_aiu";$nm_numeric[] = "propina";$nm_numeric[] = "impo_consumo";$nm_numeric[] = "impo_consumo2";$nm_numeric[] = "ajuste";$nm_numeric[] = "tipo_res";$nm_numeric[] = "mandante";$nm_numeric[] = "id_sucursal";$nm_numeric[] = "municipio";$nm_numeric[] = "idcaja";$nm_numeric[] = "despacho";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['decimal_db'] == ".")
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
      $Nm_datas['fecha_fact'] = "datetime";$Nm_datas['fecha_vence'] = "datetime";$Nm_datas['fecha_envio'] = "datetime";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['SC_sep_date1'];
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
          $nm_comando = "SELECT identificacion + ' - ' + razon_social, id_cliente FROM clientes WHERE (identificacion + ' - ' + razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(identificacion,' - ',razon_social), id_cliente FROM clientes WHERE (concat(identificacion,' - ',razon_social) LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT identificacion&' - '&razon_social, id_cliente FROM clientes WHERE (identificacion&' - '&razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT identificacion||' - '||razon_social, id_cliente FROM clientes WHERE (identificacion||' - '||razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT identificacion + ' - ' + razon_social, id_cliente FROM clientes WHERE (identificacion + ' - ' + razon_social LIKE '%$campo%')" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT identificacion||' - '||razon_social, id_cliente FROM clientes WHERE (identificacion||' - '||razon_social LIKE '%$campo%')" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT identificacion||' - '||razon_social, id_cliente FROM clientes WHERE (identificacion||' - '||razon_social LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "form_entrega_parcial_factura_caja_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_entrega_parcial_factura_caja_mob_fim.php";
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
       form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_detalle_caja_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_detalle_caja_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_entrega_parcial_factura_caja_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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
       form_entrega_parcial_factura_caja_mob_pack_ajax_response();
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

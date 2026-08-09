<?php
//
class form_devolucion_venta_detalle_apl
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
   var $id_;
   var $id_devolucion_;
   var $articulo_;
   var $cant_;
   var $precio_venta_;
   var $dscto_apli_;
   var $iva_valor_;
   var $preciofinal_;
   var $nombre_;
   var $refe_;
   var $costo_pro_;
   var $tipovta_;
   var $cant_vendida_;
   var $id_art_det_factura_;
   var $costo_proniif_;
   var $dsctosiniva_;
   var $dscto_por_unidad_;
   var $grupo_art_;
   var $impo_valor_;
   var $impo_valor2_;
   var $basepor_;
   var $utiva_;
   var $gratis_;
   var $ivaobs_;
   var $incobs_;
   var $otrobs_;
   var $pre_real_;
   var $unidad_;
   var $cant_aux_;
   var $codigo_barra_;
   var $ser_;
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
   var $sc_max_reg = 10; 
   var $sc_max_reg_incl = 10; 
   var $form_vert_form_devolucion_venta_detalle = array();
   var $form_paginacao = 'total';
   var $lig_edit_lookup      = false;
   var $lig_edit_lookup_call = false;
   var $lig_edit_lookup_cb   = '';
   var $lig_edit_lookup_row  = '';
   var $is_calendar_app = false;
   var $Embutida_call  = false;
   var $Embutida_ronly = false;
   var $Embutida_proc  = false;
   var $Embutida_form  = true;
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
          if (isset($this->NM_ajax_info['param']['articulo_']))
          {
              $this->articulo_ = $this->NM_ajax_info['param']['articulo_'];
          }
          if (isset($this->NM_ajax_info['param']['basepor_']))
          {
              $this->basepor_ = $this->NM_ajax_info['param']['basepor_'];
          }
          if (isset($this->NM_ajax_info['param']['cant_']))
          {
              $this->cant_ = $this->NM_ajax_info['param']['cant_'];
          }
          if (isset($this->NM_ajax_info['param']['cant_vendida_']))
          {
              $this->cant_vendida_ = $this->NM_ajax_info['param']['cant_vendida_'];
          }
          if (isset($this->NM_ajax_info['param']['codigo_barra_']))
          {
              $this->codigo_barra_ = $this->NM_ajax_info['param']['codigo_barra_'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['dscto_apli_']))
          {
              $this->dscto_apli_ = $this->NM_ajax_info['param']['dscto_apli_'];
          }
          if (isset($this->NM_ajax_info['param']['dscto_por_unidad_']))
          {
              $this->dscto_por_unidad_ = $this->NM_ajax_info['param']['dscto_por_unidad_'];
          }
          if (isset($this->NM_ajax_info['param']['dsctosiniva_']))
          {
              $this->dsctosiniva_ = $this->NM_ajax_info['param']['dsctosiniva_'];
          }
          if (isset($this->NM_ajax_info['param']['gratis_']))
          {
              $this->gratis_ = $this->NM_ajax_info['param']['gratis_'];
          }
          if (isset($this->NM_ajax_info['param']['grupo_art_']))
          {
              $this->grupo_art_ = $this->NM_ajax_info['param']['grupo_art_'];
          }
          if (isset($this->NM_ajax_info['param']['id_']))
          {
              $this->id_ = $this->NM_ajax_info['param']['id_'];
          }
          if (isset($this->NM_ajax_info['param']['id_art_det_factura_']))
          {
              $this->id_art_det_factura_ = $this->NM_ajax_info['param']['id_art_det_factura_'];
          }
          if (isset($this->NM_ajax_info['param']['id_devolucion_']))
          {
              $this->id_devolucion_ = $this->NM_ajax_info['param']['id_devolucion_'];
          }
          if (isset($this->NM_ajax_info['param']['impo_valor2_']))
          {
              $this->impo_valor2_ = $this->NM_ajax_info['param']['impo_valor2_'];
          }
          if (isset($this->NM_ajax_info['param']['impo_valor_']))
          {
              $this->impo_valor_ = $this->NM_ajax_info['param']['impo_valor_'];
          }
          if (isset($this->NM_ajax_info['param']['incobs_']))
          {
              $this->incobs_ = $this->NM_ajax_info['param']['incobs_'];
          }
          if (isset($this->NM_ajax_info['param']['iva_valor_']))
          {
              $this->iva_valor_ = $this->NM_ajax_info['param']['iva_valor_'];
          }
          if (isset($this->NM_ajax_info['param']['ivaobs_']))
          {
              $this->ivaobs_ = $this->NM_ajax_info['param']['ivaobs_'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_row']))
          {
              $this->nmgp_refresh_row = $this->NM_ajax_info['param']['nmgp_refresh_row'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['nombre_']))
          {
              $this->nombre_ = $this->NM_ajax_info['param']['nombre_'];
          }
          if (isset($this->NM_ajax_info['param']['otrobs_']))
          {
              $this->otrobs_ = $this->NM_ajax_info['param']['otrobs_'];
          }
          if (isset($this->NM_ajax_info['param']['pre_real_']))
          {
              $this->pre_real_ = $this->NM_ajax_info['param']['pre_real_'];
          }
          if (isset($this->NM_ajax_info['param']['precio_venta_']))
          {
              $this->precio_venta_ = $this->NM_ajax_info['param']['precio_venta_'];
          }
          if (isset($this->NM_ajax_info['param']['preciofinal_']))
          {
              $this->preciofinal_ = $this->NM_ajax_info['param']['preciofinal_'];
          }
          if (isset($this->NM_ajax_info['param']['refe_']))
          {
              $this->refe_ = $this->NM_ajax_info['param']['refe_'];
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
          if (isset($this->NM_ajax_info['param']['ser_']))
          {
              $this->ser_ = $this->NM_ajax_info['param']['ser_'];
          }
          if (isset($this->NM_ajax_info['param']['utiva_']))
          {
              $this->utiva_ = $this->NM_ajax_info['param']['utiva_'];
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
      $this->sc_conv_var['id'] = "id_";
      $this->sc_conv_var['id_devolucion'] = "id_devolucion_";
      $this->sc_conv_var['articulo'] = "articulo_";
      $this->sc_conv_var['cant'] = "cant_";
      $this->sc_conv_var['precio_venta'] = "precio_venta_";
      $this->sc_conv_var['dscto_apli'] = "dscto_apli_";
      $this->sc_conv_var['iva_valor'] = "iva_valor_";
      $this->sc_conv_var['preciofinal'] = "preciofinal_";
      $this->sc_conv_var['nombre'] = "nombre_";
      $this->sc_conv_var['refe'] = "refe_";
      $this->sc_conv_var['costo_pro'] = "costo_pro_";
      $this->sc_conv_var['tipovta'] = "tipovta_";
      $this->sc_conv_var['cant_vendida'] = "cant_vendida_";
      $this->sc_conv_var['id_art_det_factura'] = "id_art_det_factura_";
      $this->sc_conv_var['costo_proniif'] = "costo_proniif_";
      $this->sc_conv_var['dsctosiniva'] = "dsctosiniva_";
      $this->sc_conv_var['dscto_por_unidad'] = "dscto_por_unidad_";
      $this->sc_conv_var['grupo_art'] = "grupo_art_";
      $this->sc_conv_var['impo_valor'] = "impo_valor_";
      $this->sc_conv_var['impo_valor2'] = "impo_valor2_";
      $this->sc_conv_var['basepor'] = "basepor_";
      $this->sc_conv_var['utiva'] = "utiva_";
      $this->sc_conv_var['gratis'] = "gratis_";
      $this->sc_conv_var['ivaobs'] = "ivaobs_";
      $this->sc_conv_var['incobs'] = "incobs_";
      $this->sc_conv_var['otrobs'] = "otrobs_";
      $this->sc_conv_var['pre_real'] = "pre_real_";
      $this->sc_conv_var['unidad'] = "unidad_";
      $this->sc_conv_var['cant_aux'] = "cant_aux_";
      $this->sc_conv_var['codigo_barra'] = "codigo_barra_";
      $this->sc_conv_var['ser'] = "ser_";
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
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->new_mod_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['new_mod_emp'] = $this->new_mod_emp;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["new_mod_emp"]) && isset($this->new_mod_emp)) 
      {
          $_SESSION['new_mod_emp'] = $this->new_mod_emp;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["new_mod_emp"]) && isset($this->new_mod_emp)) 
      {
          $_SESSION['new_mod_emp'] = $this->new_mod_emp;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['embutida_parms']);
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
                 nm_limpa_str_form_devolucion_venta_detalle($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 if ($cadapar[0] == "id_")
                 {
                     $this->NM_where_filter .= (empty($this->NM_where_filter)) ? "(" : " and ";
                     $this->NM_where_filter .= "id = " . $this->id_;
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
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->new_mod_emp)) 
          {
              $_SESSION['new_mod_emp'] = $this->new_mod_emp;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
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
              $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->new_mod_emp)) 
          {
              $_SESSION['new_mod_emp'] = $this->new_mod_emp;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_devolucion_venta_detalle_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['initialize'])
          {
              $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  ?>
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
<style>
	*:not(i){
		font-family: 'Play', sans-serif !important;
	}
</style>
<?php
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_devolucion_venta_detalle']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_devolucion_venta_detalle']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_devolucion_venta_detalle'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_devolucion_venta_detalle']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_devolucion_venta_detalle']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_devolucion_venta_detalle') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_devolucion_venta_detalle']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - cotiza_detalle";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_devolucion_venta_detalle")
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



      $_SESSION['scriptcase']['error_icon']['form_devolucion_venta_detalle']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_devolucion_venta_detalle'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['qsearch'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_devolucion_venta_detalle']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_devolucion_venta_detalle'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_devolucion_venta_detalle'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_devolucion_venta_detalle", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_devolucion_venta_detalle_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_devolucion_venta_detalle_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_devolucion_venta_detalle/form_devolucion_venta_detalle_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_devolucion_venta_detalle_erro.class.php"); 
      }
      $this->Erro      = new form_devolucion_venta_detalle_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao']))
         { 
             if ($this->id_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['final'];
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
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- precio_venta_
      $this->field_config['precio_venta_']               = array();
      $this->field_config['precio_venta_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['precio_venta_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['precio_venta_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['precio_venta_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['precio_venta_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cant_
      $this->field_config['cant_']               = array();
      $this->field_config['cant_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cant_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cant_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['cant_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cant_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dscto_apli_
      $this->field_config['dscto_apli_']               = array();
      $this->field_config['dscto_apli_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dscto_apli_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dscto_apli_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dscto_apli_']['symbol_mon'] = '';
      $this->field_config['dscto_apli_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dscto_apli_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- iva_valor_
      $this->field_config['iva_valor_']               = array();
      $this->field_config['iva_valor_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['iva_valor_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['iva_valor_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['iva_valor_']['symbol_mon'] = '';
      $this->field_config['iva_valor_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['iva_valor_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- preciofinal_
      $this->field_config['preciofinal_']               = array();
      $this->field_config['preciofinal_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['preciofinal_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['preciofinal_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['preciofinal_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['preciofinal_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- articulo_
      $this->field_config['articulo_']               = array();
      $this->field_config['articulo_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['articulo_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['articulo_']['symbol_dec'] = '';
      $this->field_config['articulo_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['articulo_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_devolucion_
      $this->field_config['id_devolucion_']               = array();
      $this->field_config['id_devolucion_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_devolucion_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_devolucion_']['symbol_dec'] = '';
      $this->field_config['id_devolucion_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_devolucion_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cant_vendida_
      $this->field_config['cant_vendida_']               = array();
      $this->field_config['cant_vendida_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cant_vendida_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cant_vendida_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['cant_vendida_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cant_vendida_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dsctosiniva_
      $this->field_config['dsctosiniva_']               = array();
      $this->field_config['dsctosiniva_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dsctosiniva_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dsctosiniva_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dsctosiniva_']['symbol_mon'] = '';
      $this->field_config['dsctosiniva_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dsctosiniva_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dscto_por_unidad_
      $this->field_config['dscto_por_unidad_']               = array();
      $this->field_config['dscto_por_unidad_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dscto_por_unidad_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dscto_por_unidad_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dscto_por_unidad_']['symbol_mon'] = '';
      $this->field_config['dscto_por_unidad_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dscto_por_unidad_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- grupo_art_
      $this->field_config['grupo_art_']               = array();
      $this->field_config['grupo_art_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['grupo_art_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['grupo_art_']['symbol_dec'] = '';
      $this->field_config['grupo_art_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['grupo_art_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- impo_valor_
      $this->field_config['impo_valor_']               = array();
      $this->field_config['impo_valor_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['impo_valor_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['impo_valor_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['impo_valor_']['symbol_mon'] = '';
      $this->field_config['impo_valor_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['impo_valor_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- impo_valor2_
      $this->field_config['impo_valor2_']               = array();
      $this->field_config['impo_valor2_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['impo_valor2_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['impo_valor2_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['impo_valor2_']['symbol_mon'] = '';
      $this->field_config['impo_valor2_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['impo_valor2_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- id_art_det_factura_
      $this->field_config['id_art_det_factura_']               = array();
      $this->field_config['id_art_det_factura_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_art_det_factura_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_art_det_factura_']['symbol_dec'] = '';
      $this->field_config['id_art_det_factura_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_art_det_factura_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- basepor_
      $this->field_config['basepor_']               = array();
      $this->field_config['basepor_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['basepor_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['basepor_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['basepor_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['basepor_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- utiva_
      $this->field_config['utiva_']               = array();
      $this->field_config['utiva_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['utiva_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['utiva_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['utiva_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['utiva_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- gratis_
      $this->field_config['gratis_']               = array();
      $this->field_config['gratis_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['gratis_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['gratis_']['symbol_dec'] = '';
      $this->field_config['gratis_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['gratis_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ivaobs_
      $this->field_config['ivaobs_']               = array();
      $this->field_config['ivaobs_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ivaobs_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ivaobs_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['ivaobs_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ivaobs_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- incobs_
      $this->field_config['incobs_']               = array();
      $this->field_config['incobs_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['incobs_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['incobs_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['incobs_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['incobs_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- otrobs_
      $this->field_config['otrobs_']               = array();
      $this->field_config['otrobs_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['otrobs_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['otrobs_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['otrobs_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['otrobs_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- pre_real_
      $this->field_config['pre_real_']               = array();
      $this->field_config['pre_real_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['pre_real_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['pre_real_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['pre_real_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['pre_real_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_
      $this->field_config['id_']               = array();
      $this->field_config['id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_']['symbol_dec'] = '';
      $this->field_config['id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- costo_pro_
      $this->field_config['costo_pro_']               = array();
      $this->field_config['costo_pro_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_pro_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_pro_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_pro_']['symbol_mon'] = '';
      $this->field_config['costo_pro_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_pro_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- tipovta_
      $this->field_config['tipovta_']               = array();
      $this->field_config['tipovta_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipovta_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipovta_']['symbol_dec'] = '';
      $this->field_config['tipovta_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipovta_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- costo_proniif_
      $this->field_config['costo_proniif_']               = array();
      $this->field_config['costo_proniif_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['costo_proniif_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['costo_proniif_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['costo_proniif_']['symbol_mon'] = '';
      $this->field_config['costo_proniif_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['costo_proniif_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- cant_aux_
      $this->field_config['cant_aux_']               = array();
      $this->field_config['cant_aux_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cant_aux_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cant_aux_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['cant_aux_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cant_aux_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['Gera_log_access'] = false;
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_max_reg'] = $this->nmgp_max_line;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opc_edit'] = true;  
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
         form_devolucion_venta_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         form_devolucion_venta_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_devolucion_)) { $this->nm_limpa_alfa($this->id_devolucion_); }
         if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
         if (isset($this->cant_)) { $this->nm_limpa_alfa($this->cant_); }
         if (isset($this->precio_venta_)) { $this->nm_limpa_alfa($this->precio_venta_); }
         if (isset($this->dscto_apli_)) { $this->nm_limpa_alfa($this->dscto_apli_); }
         if (isset($this->iva_valor_)) { $this->nm_limpa_alfa($this->iva_valor_); }
         if (isset($this->preciofinal_)) { $this->nm_limpa_alfa($this->preciofinal_); }
         if (isset($this->nombre_)) { $this->nm_limpa_alfa($this->nombre_); }
         if (isset($this->refe_)) { $this->nm_limpa_alfa($this->refe_); }
         if (isset($this->cant_vendida_)) { $this->nm_limpa_alfa($this->cant_vendida_); }
         if (isset($this->id_art_det_factura_)) { $this->nm_limpa_alfa($this->id_art_det_factura_); }
         if (isset($this->dsctosiniva_)) { $this->nm_limpa_alfa($this->dsctosiniva_); }
         if (isset($this->dscto_por_unidad_)) { $this->nm_limpa_alfa($this->dscto_por_unidad_); }
         if (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
         if (isset($this->impo_valor_)) { $this->nm_limpa_alfa($this->impo_valor_); }
         if (isset($this->impo_valor2_)) { $this->nm_limpa_alfa($this->impo_valor2_); }
         if (isset($this->basepor_)) { $this->nm_limpa_alfa($this->basepor_); }
         if (isset($this->utiva_)) { $this->nm_limpa_alfa($this->utiva_); }
         if (isset($this->gratis_)) { $this->nm_limpa_alfa($this->gratis_); }
         if (isset($this->ivaobs_)) { $this->nm_limpa_alfa($this->ivaobs_); }
         if (isset($this->incobs_)) { $this->nm_limpa_alfa($this->incobs_); }
         if (isset($this->otrobs_)) { $this->nm_limpa_alfa($this->otrobs_); }
         if (isset($this->pre_real_)) { $this->nm_limpa_alfa($this->pre_real_); }
         if (isset($this->codigo_barra_)) { $this->nm_limpa_alfa($this->codigo_barra_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert];
             $this->id_ = $this->nmgp_dados_form['id_']; 
             $this->costo_pro_ = $this->nmgp_dados_form['costo_pro_']; 
             $this->tipovta_ = $this->nmgp_dados_form['tipovta_']; 
             $this->costo_proniif_ = $this->nmgp_dados_form['costo_proniif_']; 
             $this->unidad_ = $this->nmgp_dados_form['unidad_']; 
             $this->cant_aux_ = $this->nmgp_dados_form['cant_aux_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle'][] = $this->Campos_Mens_erro;
                  }
                  $this->NM_gera_nav_page(); 
                  $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_atualiz'] == "ok")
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
         form_devolucion_venta_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_refe_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'refe_');
          }
          if ('validate_nombre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_');
          }
          if ('validate_precio_venta_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'precio_venta_');
          }
          if ('validate_cant_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cant_');
          }
          if ('validate_dscto_apli_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dscto_apli_');
          }
          if ('validate_iva_valor_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva_valor_');
          }
          if ('validate_preciofinal_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'preciofinal_');
          }
          if ('validate_articulo_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'articulo_');
          }
          if ('validate_id_devolucion_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_devolucion_');
          }
          if ('validate_cant_vendida_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cant_vendida_');
          }
          if ('validate_codigo_barra_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codigo_barra_');
          }
          if ('validate_ser_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ser_');
          }
          if ('validate_dsctosiniva_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dsctosiniva_');
          }
          if ('validate_dscto_por_unidad_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dscto_por_unidad_');
          }
          if ('validate_grupo_art_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'grupo_art_');
          }
          if ('validate_impo_valor_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'impo_valor_');
          }
          if ('validate_impo_valor2_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'impo_valor2_');
          }
          if ('validate_id_art_det_factura_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_art_det_factura_');
          }
          if ('validate_basepor_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'basepor_');
          }
          if ('validate_utiva_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'utiva_');
          }
          if ('validate_gratis_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'gratis_');
          }
          if ('validate_ivaobs_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ivaobs_');
          }
          if ('validate_incobs_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'incobs_');
          }
          if ('validate_otrobs_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otrobs_');
          }
          if ('validate_pre_real_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pre_real_');
          }
          form_devolucion_venta_detalle_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->refe_ = $GLOBALS["refe_" . $sc_seq_vert]; 
         $this->nombre_ = $GLOBALS["nombre_" . $sc_seq_vert]; 
         $this->precio_venta_ = $GLOBALS["precio_venta_" . $sc_seq_vert]; 
         $this->cant_ = $GLOBALS["cant_" . $sc_seq_vert]; 
         $this->dscto_apli_ = $GLOBALS["dscto_apli_" . $sc_seq_vert]; 
         $this->iva_valor_ = $GLOBALS["iva_valor_" . $sc_seq_vert]; 
         $this->preciofinal_ = $GLOBALS["preciofinal_" . $sc_seq_vert]; 
         $this->articulo_ = $GLOBALS["articulo_" . $sc_seq_vert]; 
         $this->id_devolucion_ = $GLOBALS["id_devolucion_" . $sc_seq_vert]; 
         $this->cant_vendida_ = $GLOBALS["cant_vendida_" . $sc_seq_vert]; 
         $this->codigo_barra_ = $GLOBALS["codigo_barra_" . $sc_seq_vert]; 
         $this->ser_ = $GLOBALS["ser_" . $sc_seq_vert]; 
         $this->dsctosiniva_ = $GLOBALS["dsctosiniva_" . $sc_seq_vert]; 
         $this->dscto_por_unidad_ = $GLOBALS["dscto_por_unidad_" . $sc_seq_vert]; 
         $this->grupo_art_ = $GLOBALS["grupo_art_" . $sc_seq_vert]; 
         $this->impo_valor_ = $GLOBALS["impo_valor_" . $sc_seq_vert]; 
         $this->impo_valor2_ = $GLOBALS["impo_valor2_" . $sc_seq_vert]; 
         $this->id_art_det_factura_ = $GLOBALS["id_art_det_factura_" . $sc_seq_vert]; 
         $this->basepor_ = $GLOBALS["basepor_" . $sc_seq_vert]; 
         $this->utiva_ = $GLOBALS["utiva_" . $sc_seq_vert]; 
         $this->gratis_ = $GLOBALS["gratis_" . $sc_seq_vert]; 
         $this->ivaobs_ = $GLOBALS["ivaobs_" . $sc_seq_vert]; 
         $this->incobs_ = $GLOBALS["incobs_" . $sc_seq_vert]; 
         $this->otrobs_ = $GLOBALS["otrobs_" . $sc_seq_vert]; 
         $this->pre_real_ = $GLOBALS["pre_real_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert];
             $this->id_ = $this->nmgp_dados_form['id_']; 
             $this->costo_pro_ = $this->nmgp_dados_form['costo_pro_']; 
             $this->tipovta_ = $this->nmgp_dados_form['tipovta_']; 
             $this->costo_proniif_ = $this->nmgp_dados_form['costo_proniif_']; 
             $this->unidad_ = $this->nmgp_dados_form['unidad_']; 
             $this->cant_aux_ = $this->nmgp_dados_form['cant_aux_']; 
         }
         if (isset($this->id_devolucion_)) { $this->nm_limpa_alfa($this->id_devolucion_); }
         if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
         if (isset($this->cant_)) { $this->nm_limpa_alfa($this->cant_); }
         if (isset($this->precio_venta_)) { $this->nm_limpa_alfa($this->precio_venta_); }
         if (isset($this->dscto_apli_)) { $this->nm_limpa_alfa($this->dscto_apli_); }
         if (isset($this->iva_valor_)) { $this->nm_limpa_alfa($this->iva_valor_); }
         if (isset($this->preciofinal_)) { $this->nm_limpa_alfa($this->preciofinal_); }
         if (isset($this->nombre_)) { $this->nm_limpa_alfa($this->nombre_); }
         if (isset($this->refe_)) { $this->nm_limpa_alfa($this->refe_); }
         if (isset($this->cant_vendida_)) { $this->nm_limpa_alfa($this->cant_vendida_); }
         if (isset($this->id_art_det_factura_)) { $this->nm_limpa_alfa($this->id_art_det_factura_); }
         if (isset($this->dsctosiniva_)) { $this->nm_limpa_alfa($this->dsctosiniva_); }
         if (isset($this->dscto_por_unidad_)) { $this->nm_limpa_alfa($this->dscto_por_unidad_); }
         if (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
         if (isset($this->impo_valor_)) { $this->nm_limpa_alfa($this->impo_valor_); }
         if (isset($this->impo_valor2_)) { $this->nm_limpa_alfa($this->impo_valor2_); }
         if (isset($this->basepor_)) { $this->nm_limpa_alfa($this->basepor_); }
         if (isset($this->utiva_)) { $this->nm_limpa_alfa($this->utiva_); }
         if (isset($this->gratis_)) { $this->nm_limpa_alfa($this->gratis_); }
         if (isset($this->ivaobs_)) { $this->nm_limpa_alfa($this->ivaobs_); }
         if (isset($this->incobs_)) { $this->nm_limpa_alfa($this->incobs_); }
         if (isset($this->otrobs_)) { $this->nm_limpa_alfa($this->otrobs_); }
         if (isset($this->pre_real_)) { $this->nm_limpa_alfa($this->pre_real_); }
         if (isset($this->codigo_barra_)) { $this->nm_limpa_alfa($this->codigo_barra_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_disabled'] = array();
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
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['refe_'] =  $this->refe_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['nombre_'] =  $this->nombre_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['precio_venta_'] =  $this->precio_venta_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_'] =  $this->cant_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_apli_'] =  $this->dscto_apli_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['iva_valor_'] =  $this->iva_valor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['preciofinal_'] =  $this->preciofinal_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_devolucion_'] =  $this->id_devolucion_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_vendida_'] =  $this->cant_vendida_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['codigo_barra_'] =  $this->codigo_barra_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ser_'] =  $this->ser_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dsctosiniva_'] =  $this->dsctosiniva_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_por_unidad_'] =  $this->dscto_por_unidad_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['grupo_art_'] =  $this->grupo_art_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor_'] =  $this->impo_valor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor2_'] =  $this->impo_valor2_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_art_det_factura_'] =  $this->id_art_det_factura_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['basepor_'] =  $this->basepor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['utiva_'] =  $this->utiva_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['gratis_'] =  $this->gratis_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ivaobs_'] =  $this->ivaobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['incobs_'] =  $this->incobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['otrobs_'] =  $this->otrobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['pre_real_'] =  $this->pre_real_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_pro_'] =  $this->costo_pro_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['tipovta_'] =  $this->tipovta_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_proniif_'] =  $this->costo_proniif_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['unidad_'] =  $this->unidad_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_aux_'] =  $this->cant_aux_; 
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
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && (!$this->NM_ajax_flag || 'event_' != substr($this->NM_ajax_opcao, 0, 6))) 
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
          form_devolucion_venta_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_devolucion_venta_detalle);
          $this->NM_ajax_info['fldList']['id_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_']);
          $this->NM_close_db();
          form_devolucion_venta_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_cant__onchange' == $this->NM_ajax_opcao)
          {
              $this->cant__onChange();
          }
          if ('event_dscto_apli__onchange' == $this->NM_ajax_opcao)
          {
              $this->dscto_apli__onChange();
          }
          $this->NM_close_db();
          form_devolucion_venta_detalle_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_devolucion_venta_detalle_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_devolucion_venta_detalle.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - cotiza_detalle") ?></TITLE>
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
<form name="Fdown" method="get" action="form_devolucion_venta_detalle_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_devolucion_venta_detalle"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_devolucion_venta_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_devolucion_venta_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_devolucion_venta_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_devolucion_venta_detalle_pack_ajax_response();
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
           case 'refe_':
               return "Ref.";
               break;
           case 'nombre_':
               return "Nombre";
               break;
           case 'precio_venta_':
               return "pvp";
               break;
           case 'cant_':
               return "Cant";
               break;
           case 'dscto_apli_':
               return "Dscto.($)";
               break;
           case 'iva_valor_':
               return "IVA";
               break;
           case 'preciofinal_':
               return "Vr.final";
               break;
           case 'articulo_':
               return "articulo";
               break;
           case 'id_devolucion_':
               return "Id Devolucion";
               break;
           case 'cant_vendida_':
               return "Cant. Vendida";
               break;
           case 'codigo_barra_':
               return "Codigo Barra";
               break;
           case 'ser_':
               return "Captura Serial";
               break;
           case 'dsctosiniva_':
               return "Dsctosiniva";
               break;
           case 'dscto_por_unidad_':
               return "Dscto Por Unidad";
               break;
           case 'grupo_art_':
               return "Grupo Art";
               break;
           case 'impo_valor_':
               return "Impo Valor";
               break;
           case 'impo_valor2_':
               return "Impo Valor 2";
               break;
           case 'id_art_det_factura_':
               return "Id Art Det Factura";
               break;
           case 'basepor_':
               return "Basepor";
               break;
           case 'utiva_':
               return "Utiva";
               break;
           case 'gratis_':
               return "Gratis";
               break;
           case 'ivaobs_':
               return "Ivaobs";
               break;
           case 'incobs_':
               return "Incobs";
               break;
           case 'otrobs_':
               return "Otrobs";
               break;
           case 'pre_real_':
               return "Pre Real";
               break;
           case 'id_':
               return "Id";
               break;
           case 'costo_pro_':
               return "Costo Pro";
               break;
           case 'tipovta_':
               return "Tipovta";
               break;
           case 'costo_proniif_':
               return "Costo Proniif";
               break;
           case 'unidad_':
               return "Unidad";
               break;
           case 'cant_aux_':
               return "Cant Aux";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle']))
              {
                  $this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_devolucion_venta_detalle'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'refe_' == $filtro)
        $this->ValidateField_refe_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_' == $filtro)
        $this->ValidateField_nombre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'precio_venta_' == $filtro)
        $this->ValidateField_precio_venta_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cant_' == $filtro)
        $this->ValidateField_cant_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dscto_apli_' == $filtro)
        $this->ValidateField_dscto_apli_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva_valor_' == $filtro)
        $this->ValidateField_iva_valor_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'preciofinal_' == $filtro)
        $this->ValidateField_preciofinal_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'articulo_' == $filtro)
        $this->ValidateField_articulo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_devolucion_' == $filtro)
        $this->ValidateField_id_devolucion_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cant_vendida_' == $filtro)
        $this->ValidateField_cant_vendida_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'codigo_barra_' == $filtro)
        $this->ValidateField_codigo_barra_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ser_' == $filtro)
        $this->ValidateField_ser_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dsctosiniva_' == $filtro)
        $this->ValidateField_dsctosiniva_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dscto_por_unidad_' == $filtro)
        $this->ValidateField_dscto_por_unidad_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'grupo_art_' == $filtro)
        $this->ValidateField_grupo_art_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'impo_valor_' == $filtro)
        $this->ValidateField_impo_valor_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'impo_valor2_' == $filtro)
        $this->ValidateField_impo_valor2_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_art_det_factura_' == $filtro)
        $this->ValidateField_id_art_det_factura_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'basepor_' == $filtro)
        $this->ValidateField_basepor_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'utiva_' == $filtro)
        $this->ValidateField_utiva_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'gratis_' == $filtro)
        $this->ValidateField_gratis_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ivaobs_' == $filtro)
        $this->ValidateField_ivaobs_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'incobs_' == $filtro)
        $this->ValidateField_incobs_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otrobs_' == $filtro)
        $this->ValidateField_otrobs_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pre_real_' == $filtro)
        $this->ValidateField_pre_real_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_refe_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->refe_) > 10) 
          { 
              $hasError = true;
              $Campos_Crit .= "Ref. " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['refe_']))
              {
                  $Campos_Erros['refe_'] = array();
              }
              $Campos_Erros['refe_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['refe_']) || !is_array($this->NM_ajax_info['errList']['refe_']))
              {
                  $this->NM_ajax_info['errList']['refe_'] = array();
              }
              $this->NM_ajax_info['errList']['refe_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'refe_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_refe_

    function ValidateField_nombre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre_']))
              {
                  $Campos_Erros['nombre_'] = array();
              }
              $Campos_Erros['nombre_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre_']) || !is_array($this->NM_ajax_info['errList']['nombre_']))
              {
                  $this->NM_ajax_info['errList']['nombre_'] = array();
              }
              $this->NM_ajax_info['errList']['nombre_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombre_

    function ValidateField_precio_venta_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['precio_venta_']['symbol_dec']))
      {
          nm_limpa_valor($this->precio_venta_, $this->field_config['precio_venta_']['symbol_dec'], $this->field_config['precio_venta_']['symbol_grp']) ; 
          if ('.' == substr($this->precio_venta_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->precio_venta_, 1)))
              {
                  $this->precio_venta_ = '';
              }
              else
              {
                  $this->precio_venta_ = '0' . $this->precio_venta_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->precio_venta_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->precio_venta_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "pvp: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['precio_venta_']))
                  {
                      $Campos_Erros['precio_venta_'] = array();
                  }
                  $Campos_Erros['precio_venta_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['precio_venta_']) || !is_array($this->NM_ajax_info['errList']['precio_venta_']))
                  {
                      $this->NM_ajax_info['errList']['precio_venta_'] = array();
                  }
                  $this->NM_ajax_info['errList']['precio_venta_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->precio_venta_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "pvp; " ; 
                  if (!isset($Campos_Erros['precio_venta_']))
                  {
                      $Campos_Erros['precio_venta_'] = array();
                  }
                  $Campos_Erros['precio_venta_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['precio_venta_']) || !is_array($this->NM_ajax_info['errList']['precio_venta_']))
                  {
                      $this->NM_ajax_info['errList']['precio_venta_'] = array();
                  }
                  $this->NM_ajax_info['errList']['precio_venta_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['precio_venta_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['precio_venta_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "pvp" ; 
              if (!isset($Campos_Erros['precio_venta_']))
              {
                  $Campos_Erros['precio_venta_'] = array();
              }
              $Campos_Erros['precio_venta_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['precio_venta_']) || !is_array($this->NM_ajax_info['errList']['precio_venta_']))
                  {
                      $this->NM_ajax_info['errList']['precio_venta_'] = array();
                  }
                  $this->NM_ajax_info['errList']['precio_venta_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'precio_venta_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_precio_venta_

    function ValidateField_cant_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['cant_']['symbol_dec']))
      {
          nm_limpa_valor($this->cant_, $this->field_config['cant_']['symbol_dec'], $this->field_config['cant_']['symbol_grp']) ; 
          if ('.' == substr($this->cant_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->cant_, 1)))
              {
                  $this->cant_ = '';
              }
              else
              {
                  $this->cant_ = '0' . $this->cant_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cant_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->cant_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cant_']))
                  {
                      $Campos_Erros['cant_'] = array();
                  }
                  $Campos_Erros['cant_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cant_']) || !is_array($this->NM_ajax_info['errList']['cant_']))
                  {
                      $this->NM_ajax_info['errList']['cant_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cant_, 8, 3, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant; " ; 
                  if (!isset($Campos_Erros['cant_']))
                  {
                      $Campos_Erros['cant_'] = array();
                  }
                  $Campos_Erros['cant_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cant_']) || !is_array($this->NM_ajax_info['errList']['cant_']))
                  {
                      $this->NM_ajax_info['errList']['cant_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['cant_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['cant_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Cant" ; 
              if (!isset($Campos_Erros['cant_']))
              {
                  $Campos_Erros['cant_'] = array();
              }
              $Campos_Erros['cant_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['cant_']) || !is_array($this->NM_ajax_info['errList']['cant_']))
                  {
                      $this->NM_ajax_info['errList']['cant_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cant_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cant_

    function ValidateField_dscto_apli_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dscto_apli_ === "" || is_null($this->dscto_apli_))  
      { 
          $this->dscto_apli_ = 0;
          $this->sc_force_zero[] = 'dscto_apli_';
      } 
      if (!empty($this->field_config['dscto_apli_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dscto_apli_, $this->field_config['dscto_apli_']['symbol_dec'], $this->field_config['dscto_apli_']['symbol_grp'], $this->field_config['dscto_apli_']['symbol_mon']); 
          nm_limpa_valor($this->dscto_apli_, $this->field_config['dscto_apli_']['symbol_dec'], $this->field_config['dscto_apli_']['symbol_grp']) ; 
          if ('.' == substr($this->dscto_apli_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dscto_apli_, 1)))
              {
                  $this->dscto_apli_ = '';
              }
              else
              {
                  $this->dscto_apli_ = '0' . $this->dscto_apli_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dscto_apli_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dscto_apli_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto.($): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dscto_apli_']))
                  {
                      $Campos_Erros['dscto_apli_'] = array();
                  }
                  $Campos_Erros['dscto_apli_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dscto_apli_']) || !is_array($this->NM_ajax_info['errList']['dscto_apli_']))
                  {
                      $this->NM_ajax_info['errList']['dscto_apli_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_apli_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dscto_apli_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto.($); " ; 
                  if (!isset($Campos_Erros['dscto_apli_']))
                  {
                      $Campos_Erros['dscto_apli_'] = array();
                  }
                  $Campos_Erros['dscto_apli_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dscto_apli_']) || !is_array($this->NM_ajax_info['errList']['dscto_apli_']))
                  {
                      $this->NM_ajax_info['errList']['dscto_apli_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_apli_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dscto_apli_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dscto_apli_

    function ValidateField_iva_valor_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['iva_valor_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva_valor_, $this->field_config['iva_valor_']['symbol_dec'], $this->field_config['iva_valor_']['symbol_grp'], $this->field_config['iva_valor_']['symbol_mon']); 
          nm_limpa_valor($this->iva_valor_, $this->field_config['iva_valor_']['symbol_dec'], $this->field_config['iva_valor_']['symbol_grp']) ; 
          if ('.' == substr($this->iva_valor_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->iva_valor_, 1)))
              {
                  $this->iva_valor_ = '';
              }
              else
              {
                  $this->iva_valor_ = '0' . $this->iva_valor_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->iva_valor_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->iva_valor_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "IVA: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['iva_valor_']))
                  {
                      $Campos_Erros['iva_valor_'] = array();
                  }
                  $Campos_Erros['iva_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['iva_valor_']) || !is_array($this->NM_ajax_info['errList']['iva_valor_']))
                  {
                      $this->NM_ajax_info['errList']['iva_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->iva_valor_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "IVA; " ; 
                  if (!isset($Campos_Erros['iva_valor_']))
                  {
                      $Campos_Erros['iva_valor_'] = array();
                  }
                  $Campos_Erros['iva_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['iva_valor_']) || !is_array($this->NM_ajax_info['errList']['iva_valor_']))
                  {
                      $this->NM_ajax_info['errList']['iva_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['iva_valor_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['iva_valor_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "IVA" ; 
              if (!isset($Campos_Erros['iva_valor_']))
              {
                  $Campos_Erros['iva_valor_'] = array();
              }
              $Campos_Erros['iva_valor_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['iva_valor_']) || !is_array($this->NM_ajax_info['errList']['iva_valor_']))
                  {
                      $this->NM_ajax_info['errList']['iva_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva_valor_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'iva_valor_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_iva_valor_

    function ValidateField_preciofinal_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['preciofinal_']['symbol_dec']))
      {
          nm_limpa_valor($this->preciofinal_, $this->field_config['preciofinal_']['symbol_dec'], $this->field_config['preciofinal_']['symbol_grp']) ; 
          if ('.' == substr($this->preciofinal_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->preciofinal_, 1)))
              {
                  $this->preciofinal_ = '';
              }
              else
              {
                  $this->preciofinal_ = '0' . $this->preciofinal_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->preciofinal_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->preciofinal_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vr.final: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['preciofinal_']))
                  {
                      $Campos_Erros['preciofinal_'] = array();
                  }
                  $Campos_Erros['preciofinal_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['preciofinal_']) || !is_array($this->NM_ajax_info['errList']['preciofinal_']))
                  {
                      $this->NM_ajax_info['errList']['preciofinal_'] = array();
                  }
                  $this->NM_ajax_info['errList']['preciofinal_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->preciofinal_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vr.final; " ; 
                  if (!isset($Campos_Erros['preciofinal_']))
                  {
                      $Campos_Erros['preciofinal_'] = array();
                  }
                  $Campos_Erros['preciofinal_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['preciofinal_']) || !is_array($this->NM_ajax_info['errList']['preciofinal_']))
                  {
                      $this->NM_ajax_info['errList']['preciofinal_'] = array();
                  }
                  $this->NM_ajax_info['errList']['preciofinal_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['preciofinal_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['preciofinal_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Vr.final" ; 
              if (!isset($Campos_Erros['preciofinal_']))
              {
                  $Campos_Erros['preciofinal_'] = array();
              }
              $Campos_Erros['preciofinal_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['preciofinal_']) || !is_array($this->NM_ajax_info['errList']['preciofinal_']))
                  {
                      $this->NM_ajax_info['errList']['preciofinal_'] = array();
                  }
                  $this->NM_ajax_info['errList']['preciofinal_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'preciofinal_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_preciofinal_

    function ValidateField_articulo_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->articulo_, $this->field_config['articulo_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->articulo_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->articulo_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "articulo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['articulo_']))
                  {
                      $Campos_Erros['articulo_'] = array();
                  }
                  $Campos_Erros['articulo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['articulo_']) || !is_array($this->NM_ajax_info['errList']['articulo_']))
                  {
                      $this->NM_ajax_info['errList']['articulo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['articulo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->articulo_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "articulo; " ; 
                  if (!isset($Campos_Erros['articulo_']))
                  {
                      $Campos_Erros['articulo_'] = array();
                  }
                  $Campos_Erros['articulo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['articulo_']) || !is_array($this->NM_ajax_info['errList']['articulo_']))
                  {
                      $this->NM_ajax_info['errList']['articulo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['articulo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['articulo_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['php_cmp_required']['articulo_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "articulo" ; 
              if (!isset($Campos_Erros['articulo_']))
              {
                  $Campos_Erros['articulo_'] = array();
              }
              $Campos_Erros['articulo_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['articulo_']) || !is_array($this->NM_ajax_info['errList']['articulo_']))
                  {
                      $this->NM_ajax_info['errList']['articulo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['articulo_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'articulo_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_articulo_

    function ValidateField_id_devolucion_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_devolucion_ === "" || is_null($this->id_devolucion_))  
      { 
          $this->id_devolucion_ = 0;
          $this->sc_force_zero[] = 'id_devolucion_';
      } 
      nm_limpa_numero($this->id_devolucion_, $this->field_config['id_devolucion_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_devolucion_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_devolucion_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Devolucion: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_devolucion_']))
                  {
                      $Campos_Erros['id_devolucion_'] = array();
                  }
                  $Campos_Erros['id_devolucion_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_devolucion_']) || !is_array($this->NM_ajax_info['errList']['id_devolucion_']))
                  {
                      $this->NM_ajax_info['errList']['id_devolucion_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_devolucion_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_devolucion_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Devolucion; " ; 
                  if (!isset($Campos_Erros['id_devolucion_']))
                  {
                      $Campos_Erros['id_devolucion_'] = array();
                  }
                  $Campos_Erros['id_devolucion_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_devolucion_']) || !is_array($this->NM_ajax_info['errList']['id_devolucion_']))
                  {
                      $this->NM_ajax_info['errList']['id_devolucion_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_devolucion_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_devolucion_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_devolucion_

    function ValidateField_cant_vendida_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cant_vendida_ === "" || is_null($this->cant_vendida_))  
      { 
          $this->cant_vendida_ = 0;
          $this->sc_force_zero[] = 'cant_vendida_';
      } 
      if (!empty($this->field_config['cant_vendida_']['symbol_dec']))
      {
          nm_limpa_valor($this->cant_vendida_, $this->field_config['cant_vendida_']['symbol_dec'], $this->field_config['cant_vendida_']['symbol_grp']) ; 
          if ('.' == substr($this->cant_vendida_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->cant_vendida_, 1)))
              {
                  $this->cant_vendida_ = '';
              }
              else
              {
                  $this->cant_vendida_ = '0' . $this->cant_vendida_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cant_vendida_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->cant_vendida_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant. Vendida: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cant_vendida_']))
                  {
                      $Campos_Erros['cant_vendida_'] = array();
                  }
                  $Campos_Erros['cant_vendida_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cant_vendida_']) || !is_array($this->NM_ajax_info['errList']['cant_vendida_']))
                  {
                      $this->NM_ajax_info['errList']['cant_vendida_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant_vendida_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cant_vendida_, 8, 3, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant. Vendida; " ; 
                  if (!isset($Campos_Erros['cant_vendida_']))
                  {
                      $Campos_Erros['cant_vendida_'] = array();
                  }
                  $Campos_Erros['cant_vendida_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cant_vendida_']) || !is_array($this->NM_ajax_info['errList']['cant_vendida_']))
                  {
                      $this->NM_ajax_info['errList']['cant_vendida_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cant_vendida_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cant_vendida_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cant_vendida_

    function ValidateField_codigo_barra_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->codigo_barra_) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Codigo Barra " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['codigo_barra_']))
              {
                  $Campos_Erros['codigo_barra_'] = array();
              }
              $Campos_Erros['codigo_barra_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['codigo_barra_']) || !is_array($this->NM_ajax_info['errList']['codigo_barra_']))
              {
                  $this->NM_ajax_info['errList']['codigo_barra_'] = array();
              }
              $this->NM_ajax_info['errList']['codigo_barra_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'codigo_barra_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_codigo_barra_

    function ValidateField_ser_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->ser_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ser_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ser_

    function ValidateField_dsctosiniva_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dsctosiniva_ === "" || is_null($this->dsctosiniva_))  
      { 
          $this->dsctosiniva_ = 0;
          $this->sc_force_zero[] = 'dsctosiniva_';
      } 
      if (!empty($this->field_config['dsctosiniva_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dsctosiniva_, $this->field_config['dsctosiniva_']['symbol_dec'], $this->field_config['dsctosiniva_']['symbol_grp'], $this->field_config['dsctosiniva_']['symbol_mon']); 
          nm_limpa_valor($this->dsctosiniva_, $this->field_config['dsctosiniva_']['symbol_dec'], $this->field_config['dsctosiniva_']['symbol_grp']) ; 
          if ('.' == substr($this->dsctosiniva_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dsctosiniva_, 1)))
              {
                  $this->dsctosiniva_ = '';
              }
              else
              {
                  $this->dsctosiniva_ = '0' . $this->dsctosiniva_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dsctosiniva_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dsctosiniva_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dsctosiniva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dsctosiniva_']))
                  {
                      $Campos_Erros['dsctosiniva_'] = array();
                  }
                  $Campos_Erros['dsctosiniva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dsctosiniva_']) || !is_array($this->NM_ajax_info['errList']['dsctosiniva_']))
                  {
                      $this->NM_ajax_info['errList']['dsctosiniva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dsctosiniva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dsctosiniva_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dsctosiniva; " ; 
                  if (!isset($Campos_Erros['dsctosiniva_']))
                  {
                      $Campos_Erros['dsctosiniva_'] = array();
                  }
                  $Campos_Erros['dsctosiniva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dsctosiniva_']) || !is_array($this->NM_ajax_info['errList']['dsctosiniva_']))
                  {
                      $this->NM_ajax_info['errList']['dsctosiniva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dsctosiniva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dsctosiniva_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dsctosiniva_

    function ValidateField_dscto_por_unidad_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dscto_por_unidad_ === "" || is_null($this->dscto_por_unidad_))  
      { 
          $this->dscto_por_unidad_ = 0;
          $this->sc_force_zero[] = 'dscto_por_unidad_';
      } 
      if (!empty($this->field_config['dscto_por_unidad_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dscto_por_unidad_, $this->field_config['dscto_por_unidad_']['symbol_dec'], $this->field_config['dscto_por_unidad_']['symbol_grp'], $this->field_config['dscto_por_unidad_']['symbol_mon']); 
          nm_limpa_valor($this->dscto_por_unidad_, $this->field_config['dscto_por_unidad_']['symbol_dec'], $this->field_config['dscto_por_unidad_']['symbol_grp']) ; 
          if ('.' == substr($this->dscto_por_unidad_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dscto_por_unidad_, 1)))
              {
                  $this->dscto_por_unidad_ = '';
              }
              else
              {
                  $this->dscto_por_unidad_ = '0' . $this->dscto_por_unidad_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dscto_por_unidad_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->dscto_por_unidad_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto Por Unidad: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dscto_por_unidad_']))
                  {
                      $Campos_Erros['dscto_por_unidad_'] = array();
                  }
                  $Campos_Erros['dscto_por_unidad_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dscto_por_unidad_']) || !is_array($this->NM_ajax_info['errList']['dscto_por_unidad_']))
                  {
                      $this->NM_ajax_info['errList']['dscto_por_unidad_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_por_unidad_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dscto_por_unidad_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto Por Unidad; " ; 
                  if (!isset($Campos_Erros['dscto_por_unidad_']))
                  {
                      $Campos_Erros['dscto_por_unidad_'] = array();
                  }
                  $Campos_Erros['dscto_por_unidad_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dscto_por_unidad_']) || !is_array($this->NM_ajax_info['errList']['dscto_por_unidad_']))
                  {
                      $this->NM_ajax_info['errList']['dscto_por_unidad_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_por_unidad_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dscto_por_unidad_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dscto_por_unidad_

    function ValidateField_grupo_art_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->grupo_art_ === "" || is_null($this->grupo_art_))  
      { 
          $this->grupo_art_ = 0;
          $this->sc_force_zero[] = 'grupo_art_';
      } 
      nm_limpa_numero($this->grupo_art_, $this->field_config['grupo_art_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->grupo_art_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->grupo_art_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Grupo Art: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['grupo_art_']))
                  {
                      $Campos_Erros['grupo_art_'] = array();
                  }
                  $Campos_Erros['grupo_art_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['grupo_art_']) || !is_array($this->NM_ajax_info['errList']['grupo_art_']))
                  {
                      $this->NM_ajax_info['errList']['grupo_art_'] = array();
                  }
                  $this->NM_ajax_info['errList']['grupo_art_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->grupo_art_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Grupo Art; " ; 
                  if (!isset($Campos_Erros['grupo_art_']))
                  {
                      $Campos_Erros['grupo_art_'] = array();
                  }
                  $Campos_Erros['grupo_art_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['grupo_art_']) || !is_array($this->NM_ajax_info['errList']['grupo_art_']))
                  {
                      $this->NM_ajax_info['errList']['grupo_art_'] = array();
                  }
                  $this->NM_ajax_info['errList']['grupo_art_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'grupo_art_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_grupo_art_

    function ValidateField_impo_valor_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->impo_valor_ === "" || is_null($this->impo_valor_))  
      { 
          $this->impo_valor_ = 0;
          $this->sc_force_zero[] = 'impo_valor_';
      } 
      if (!empty($this->field_config['impo_valor_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->impo_valor_, $this->field_config['impo_valor_']['symbol_dec'], $this->field_config['impo_valor_']['symbol_grp'], $this->field_config['impo_valor_']['symbol_mon']); 
          nm_limpa_valor($this->impo_valor_, $this->field_config['impo_valor_']['symbol_dec'], $this->field_config['impo_valor_']['symbol_grp']) ; 
          if ('.' == substr($this->impo_valor_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->impo_valor_, 1)))
              {
                  $this->impo_valor_ = '';
              }
              else
              {
                  $this->impo_valor_ = '0' . $this->impo_valor_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->impo_valor_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->impo_valor_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Impo Valor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['impo_valor_']))
                  {
                      $Campos_Erros['impo_valor_'] = array();
                  }
                  $Campos_Erros['impo_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['impo_valor_']) || !is_array($this->NM_ajax_info['errList']['impo_valor_']))
                  {
                      $this->NM_ajax_info['errList']['impo_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['impo_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->impo_valor_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Impo Valor; " ; 
                  if (!isset($Campos_Erros['impo_valor_']))
                  {
                      $Campos_Erros['impo_valor_'] = array();
                  }
                  $Campos_Erros['impo_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['impo_valor_']) || !is_array($this->NM_ajax_info['errList']['impo_valor_']))
                  {
                      $this->NM_ajax_info['errList']['impo_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['impo_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'impo_valor_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_impo_valor_

    function ValidateField_impo_valor2_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->impo_valor2_ === "" || is_null($this->impo_valor2_))  
      { 
          $this->impo_valor2_ = 0;
          $this->sc_force_zero[] = 'impo_valor2_';
      } 
      if (!empty($this->field_config['impo_valor2_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->impo_valor2_, $this->field_config['impo_valor2_']['symbol_dec'], $this->field_config['impo_valor2_']['symbol_grp'], $this->field_config['impo_valor2_']['symbol_mon']); 
          nm_limpa_valor($this->impo_valor2_, $this->field_config['impo_valor2_']['symbol_dec'], $this->field_config['impo_valor2_']['symbol_grp']) ; 
          if ('.' == substr($this->impo_valor2_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->impo_valor2_, 1)))
              {
                  $this->impo_valor2_ = '';
              }
              else
              {
                  $this->impo_valor2_ = '0' . $this->impo_valor2_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->impo_valor2_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->impo_valor2_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Impo Valor 2: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['impo_valor2_']))
                  {
                      $Campos_Erros['impo_valor2_'] = array();
                  }
                  $Campos_Erros['impo_valor2_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['impo_valor2_']) || !is_array($this->NM_ajax_info['errList']['impo_valor2_']))
                  {
                      $this->NM_ajax_info['errList']['impo_valor2_'] = array();
                  }
                  $this->NM_ajax_info['errList']['impo_valor2_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->impo_valor2_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Impo Valor 2; " ; 
                  if (!isset($Campos_Erros['impo_valor2_']))
                  {
                      $Campos_Erros['impo_valor2_'] = array();
                  }
                  $Campos_Erros['impo_valor2_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['impo_valor2_']) || !is_array($this->NM_ajax_info['errList']['impo_valor2_']))
                  {
                      $this->NM_ajax_info['errList']['impo_valor2_'] = array();
                  }
                  $this->NM_ajax_info['errList']['impo_valor2_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'impo_valor2_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_impo_valor2_

    function ValidateField_id_art_det_factura_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_art_det_factura_ === "" || is_null($this->id_art_det_factura_))  
      { 
          $this->id_art_det_factura_ = 0;
          $this->sc_force_zero[] = 'id_art_det_factura_';
      } 
      nm_limpa_numero($this->id_art_det_factura_, $this->field_config['id_art_det_factura_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_art_det_factura_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_art_det_factura_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Art Det Factura: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_art_det_factura_']))
                  {
                      $Campos_Erros['id_art_det_factura_'] = array();
                  }
                  $Campos_Erros['id_art_det_factura_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_art_det_factura_']) || !is_array($this->NM_ajax_info['errList']['id_art_det_factura_']))
                  {
                      $this->NM_ajax_info['errList']['id_art_det_factura_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_art_det_factura_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_art_det_factura_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Art Det Factura; " ; 
                  if (!isset($Campos_Erros['id_art_det_factura_']))
                  {
                      $Campos_Erros['id_art_det_factura_'] = array();
                  }
                  $Campos_Erros['id_art_det_factura_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_art_det_factura_']) || !is_array($this->NM_ajax_info['errList']['id_art_det_factura_']))
                  {
                      $this->NM_ajax_info['errList']['id_art_det_factura_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_art_det_factura_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_art_det_factura_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_art_det_factura_

    function ValidateField_basepor_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->basepor_ === "" || is_null($this->basepor_))  
      { 
          $this->basepor_ = 0;
          $this->sc_force_zero[] = 'basepor_';
      } 
      if (!empty($this->field_config['basepor_']['symbol_dec']))
      {
          nm_limpa_valor($this->basepor_, $this->field_config['basepor_']['symbol_dec'], $this->field_config['basepor_']['symbol_grp']) ; 
          if ('.' == substr($this->basepor_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->basepor_, 1)))
              {
                  $this->basepor_ = '';
              }
              else
              {
                  $this->basepor_ = '0' . $this->basepor_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->basepor_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->basepor_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Basepor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['basepor_']))
                  {
                      $Campos_Erros['basepor_'] = array();
                  }
                  $Campos_Erros['basepor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['basepor_']) || !is_array($this->NM_ajax_info['errList']['basepor_']))
                  {
                      $this->NM_ajax_info['errList']['basepor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['basepor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->basepor_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Basepor; " ; 
                  if (!isset($Campos_Erros['basepor_']))
                  {
                      $Campos_Erros['basepor_'] = array();
                  }
                  $Campos_Erros['basepor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['basepor_']) || !is_array($this->NM_ajax_info['errList']['basepor_']))
                  {
                      $this->NM_ajax_info['errList']['basepor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['basepor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'basepor_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_basepor_

    function ValidateField_utiva_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->utiva_ === "" || is_null($this->utiva_))  
      { 
          $this->utiva_ = 0;
          $this->sc_force_zero[] = 'utiva_';
      } 
      if (!empty($this->field_config['utiva_']['symbol_dec']))
      {
          nm_limpa_valor($this->utiva_, $this->field_config['utiva_']['symbol_dec'], $this->field_config['utiva_']['symbol_grp']) ; 
          if ('.' == substr($this->utiva_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->utiva_, 1)))
              {
                  $this->utiva_ = '';
              }
              else
              {
                  $this->utiva_ = '0' . $this->utiva_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->utiva_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->utiva_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Utiva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['utiva_']))
                  {
                      $Campos_Erros['utiva_'] = array();
                  }
                  $Campos_Erros['utiva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['utiva_']) || !is_array($this->NM_ajax_info['errList']['utiva_']))
                  {
                      $this->NM_ajax_info['errList']['utiva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['utiva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->utiva_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Utiva; " ; 
                  if (!isset($Campos_Erros['utiva_']))
                  {
                      $Campos_Erros['utiva_'] = array();
                  }
                  $Campos_Erros['utiva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['utiva_']) || !is_array($this->NM_ajax_info['errList']['utiva_']))
                  {
                      $this->NM_ajax_info['errList']['utiva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['utiva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'utiva_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_utiva_

    function ValidateField_gratis_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->gratis_ === "" || is_null($this->gratis_))  
      { 
          $this->gratis_ = 0;
          $this->sc_force_zero[] = 'gratis_';
      } 
      nm_limpa_numero($this->gratis_, $this->field_config['gratis_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->gratis_ != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->gratis_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Gratis: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['gratis_']))
                  {
                      $Campos_Erros['gratis_'] = array();
                  }
                  $Campos_Erros['gratis_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['gratis_']) || !is_array($this->NM_ajax_info['errList']['gratis_']))
                  {
                      $this->NM_ajax_info['errList']['gratis_'] = array();
                  }
                  $this->NM_ajax_info['errList']['gratis_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->gratis_, 3, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Gratis; " ; 
                  if (!isset($Campos_Erros['gratis_']))
                  {
                      $Campos_Erros['gratis_'] = array();
                  }
                  $Campos_Erros['gratis_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['gratis_']) || !is_array($this->NM_ajax_info['errList']['gratis_']))
                  {
                      $this->NM_ajax_info['errList']['gratis_'] = array();
                  }
                  $this->NM_ajax_info['errList']['gratis_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'gratis_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_gratis_

    function ValidateField_ivaobs_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->ivaobs_ === "" || is_null($this->ivaobs_))  
      { 
          $this->ivaobs_ = 0;
          $this->sc_force_zero[] = 'ivaobs_';
      } 
      if (!empty($this->field_config['ivaobs_']['symbol_dec']))
      {
          nm_limpa_valor($this->ivaobs_, $this->field_config['ivaobs_']['symbol_dec'], $this->field_config['ivaobs_']['symbol_grp']) ; 
          if ('.' == substr($this->ivaobs_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->ivaobs_, 1)))
              {
                  $this->ivaobs_ = '';
              }
              else
              {
                  $this->ivaobs_ = '0' . $this->ivaobs_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ivaobs_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->ivaobs_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ivaobs: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ivaobs_']))
                  {
                      $Campos_Erros['ivaobs_'] = array();
                  }
                  $Campos_Erros['ivaobs_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ivaobs_']) || !is_array($this->NM_ajax_info['errList']['ivaobs_']))
                  {
                      $this->NM_ajax_info['errList']['ivaobs_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ivaobs_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ivaobs_, 14, 6, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ivaobs; " ; 
                  if (!isset($Campos_Erros['ivaobs_']))
                  {
                      $Campos_Erros['ivaobs_'] = array();
                  }
                  $Campos_Erros['ivaobs_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ivaobs_']) || !is_array($this->NM_ajax_info['errList']['ivaobs_']))
                  {
                      $this->NM_ajax_info['errList']['ivaobs_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ivaobs_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ivaobs_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ivaobs_

    function ValidateField_incobs_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->incobs_ === "" || is_null($this->incobs_))  
      { 
          $this->incobs_ = 0;
          $this->sc_force_zero[] = 'incobs_';
      } 
      if (!empty($this->field_config['incobs_']['symbol_dec']))
      {
          nm_limpa_valor($this->incobs_, $this->field_config['incobs_']['symbol_dec'], $this->field_config['incobs_']['symbol_grp']) ; 
          if ('.' == substr($this->incobs_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->incobs_, 1)))
              {
                  $this->incobs_ = '';
              }
              else
              {
                  $this->incobs_ = '0' . $this->incobs_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->incobs_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->incobs_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Incobs: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['incobs_']))
                  {
                      $Campos_Erros['incobs_'] = array();
                  }
                  $Campos_Erros['incobs_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['incobs_']) || !is_array($this->NM_ajax_info['errList']['incobs_']))
                  {
                      $this->NM_ajax_info['errList']['incobs_'] = array();
                  }
                  $this->NM_ajax_info['errList']['incobs_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->incobs_, 14, 6, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Incobs; " ; 
                  if (!isset($Campos_Erros['incobs_']))
                  {
                      $Campos_Erros['incobs_'] = array();
                  }
                  $Campos_Erros['incobs_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['incobs_']) || !is_array($this->NM_ajax_info['errList']['incobs_']))
                  {
                      $this->NM_ajax_info['errList']['incobs_'] = array();
                  }
                  $this->NM_ajax_info['errList']['incobs_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'incobs_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_incobs_

    function ValidateField_otrobs_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->otrobs_ === "" || is_null($this->otrobs_))  
      { 
          $this->otrobs_ = 0;
          $this->sc_force_zero[] = 'otrobs_';
      } 
      if (!empty($this->field_config['otrobs_']['symbol_dec']))
      {
          nm_limpa_valor($this->otrobs_, $this->field_config['otrobs_']['symbol_dec'], $this->field_config['otrobs_']['symbol_grp']) ; 
          if ('.' == substr($this->otrobs_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->otrobs_, 1)))
              {
                  $this->otrobs_ = '';
              }
              else
              {
                  $this->otrobs_ = '0' . $this->otrobs_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->otrobs_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->otrobs_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otrobs: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['otrobs_']))
                  {
                      $Campos_Erros['otrobs_'] = array();
                  }
                  $Campos_Erros['otrobs_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['otrobs_']) || !is_array($this->NM_ajax_info['errList']['otrobs_']))
                  {
                      $this->NM_ajax_info['errList']['otrobs_'] = array();
                  }
                  $this->NM_ajax_info['errList']['otrobs_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->otrobs_, 14, 6, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otrobs; " ; 
                  if (!isset($Campos_Erros['otrobs_']))
                  {
                      $Campos_Erros['otrobs_'] = array();
                  }
                  $Campos_Erros['otrobs_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['otrobs_']) || !is_array($this->NM_ajax_info['errList']['otrobs_']))
                  {
                      $this->NM_ajax_info['errList']['otrobs_'] = array();
                  }
                  $this->NM_ajax_info['errList']['otrobs_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otrobs_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otrobs_

    function ValidateField_pre_real_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->pre_real_ === "" || is_null($this->pre_real_))  
      { 
          $this->pre_real_ = 0;
          $this->sc_force_zero[] = 'pre_real_';
      } 
      if (!empty($this->field_config['pre_real_']['symbol_dec']))
      {
          nm_limpa_valor($this->pre_real_, $this->field_config['pre_real_']['symbol_dec'], $this->field_config['pre_real_']['symbol_grp']) ; 
          if ('.' == substr($this->pre_real_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->pre_real_, 1)))
              {
                  $this->pre_real_ = '';
              }
              else
              {
                  $this->pre_real_ = '0' . $this->pre_real_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->pre_real_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->pre_real_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Pre Real: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['pre_real_']))
                  {
                      $Campos_Erros['pre_real_'] = array();
                  }
                  $Campos_Erros['pre_real_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['pre_real_']) || !is_array($this->NM_ajax_info['errList']['pre_real_']))
                  {
                      $this->NM_ajax_info['errList']['pre_real_'] = array();
                  }
                  $this->NM_ajax_info['errList']['pre_real_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->pre_real_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Pre Real; " ; 
                  if (!isset($Campos_Erros['pre_real_']))
                  {
                      $Campos_Erros['pre_real_'] = array();
                  }
                  $Campos_Erros['pre_real_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['pre_real_']) || !is_array($this->NM_ajax_info['errList']['pre_real_']))
                  {
                      $this->NM_ajax_info['errList']['pre_real_'] = array();
                  }
                  $this->NM_ajax_info['errList']['pre_real_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'pre_real_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_pre_real_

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
    $this->nmgp_dados_form['refe_'] = $this->refe_;
    $this->nmgp_dados_form['nombre_'] = $this->nombre_;
    $this->nmgp_dados_form['precio_venta_'] = $this->precio_venta_;
    $this->nmgp_dados_form['cant_'] = $this->cant_;
    $this->nmgp_dados_form['dscto_apli_'] = $this->dscto_apli_;
    $this->nmgp_dados_form['iva_valor_'] = $this->iva_valor_;
    $this->nmgp_dados_form['preciofinal_'] = $this->preciofinal_;
    $this->nmgp_dados_form['articulo_'] = $this->articulo_;
    $this->nmgp_dados_form['id_devolucion_'] = $this->id_devolucion_;
    $this->nmgp_dados_form['cant_vendida_'] = $this->cant_vendida_;
    $this->nmgp_dados_form['codigo_barra_'] = $this->codigo_barra_;
    $this->nmgp_dados_form['ser_'] = $this->ser_;
    $this->nmgp_dados_form['dsctosiniva_'] = $this->dsctosiniva_;
    $this->nmgp_dados_form['dscto_por_unidad_'] = $this->dscto_por_unidad_;
    $this->nmgp_dados_form['grupo_art_'] = $this->grupo_art_;
    $this->nmgp_dados_form['impo_valor_'] = $this->impo_valor_;
    $this->nmgp_dados_form['impo_valor2_'] = $this->impo_valor2_;
    $this->nmgp_dados_form['id_art_det_factura_'] = $this->id_art_det_factura_;
    $this->nmgp_dados_form['basepor_'] = $this->basepor_;
    $this->nmgp_dados_form['utiva_'] = $this->utiva_;
    $this->nmgp_dados_form['gratis_'] = $this->gratis_;
    $this->nmgp_dados_form['ivaobs_'] = $this->ivaobs_;
    $this->nmgp_dados_form['incobs_'] = $this->incobs_;
    $this->nmgp_dados_form['otrobs_'] = $this->otrobs_;
    $this->nmgp_dados_form['pre_real_'] = $this->pre_real_;
    $this->nmgp_dados_form['id_'] = $this->id_;
    $this->nmgp_dados_form['costo_pro_'] = $this->costo_pro_;
    $this->nmgp_dados_form['tipovta_'] = $this->tipovta_;
    $this->nmgp_dados_form['costo_proniif_'] = $this->costo_proniif_;
    $this->nmgp_dados_form['unidad_'] = $this->unidad_;
    $this->nmgp_dados_form['cant_aux_'] = $this->cant_aux_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['precio_venta_'] = $this->precio_venta_;
      if (!empty($this->field_config['precio_venta_']['symbol_dec']))
      {
         nm_limpa_valor($this->precio_venta_, $this->field_config['precio_venta_']['symbol_dec'], $this->field_config['precio_venta_']['symbol_grp']);
      }
      $this->Before_unformat['cant_'] = $this->cant_;
      if (!empty($this->field_config['cant_']['symbol_dec']))
      {
         nm_limpa_valor($this->cant_, $this->field_config['cant_']['symbol_dec'], $this->field_config['cant_']['symbol_grp']);
      }
      $this->Before_unformat['dscto_apli_'] = $this->dscto_apli_;
      if (!empty($this->field_config['dscto_apli_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto_apli_, $this->field_config['dscto_apli_']['symbol_dec'], $this->field_config['dscto_apli_']['symbol_grp'], $this->field_config['dscto_apli_']['symbol_mon']);
         nm_limpa_valor($this->dscto_apli_, $this->field_config['dscto_apli_']['symbol_dec'], $this->field_config['dscto_apli_']['symbol_grp']);
      }
      $this->Before_unformat['iva_valor_'] = $this->iva_valor_;
      if (!empty($this->field_config['iva_valor_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->iva_valor_, $this->field_config['iva_valor_']['symbol_dec'], $this->field_config['iva_valor_']['symbol_grp'], $this->field_config['iva_valor_']['symbol_mon']);
         nm_limpa_valor($this->iva_valor_, $this->field_config['iva_valor_']['symbol_dec'], $this->field_config['iva_valor_']['symbol_grp']);
      }
      $this->Before_unformat['preciofinal_'] = $this->preciofinal_;
      if (!empty($this->field_config['preciofinal_']['symbol_dec']))
      {
         nm_limpa_valor($this->preciofinal_, $this->field_config['preciofinal_']['symbol_dec'], $this->field_config['preciofinal_']['symbol_grp']);
      }
      $this->Before_unformat['articulo_'] = $this->articulo_;
      nm_limpa_numero($this->articulo_, $this->field_config['articulo_']['symbol_grp']) ; 
      $this->Before_unformat['id_devolucion_'] = $this->id_devolucion_;
      nm_limpa_numero($this->id_devolucion_, $this->field_config['id_devolucion_']['symbol_grp']) ; 
      $this->Before_unformat['cant_vendida_'] = $this->cant_vendida_;
      if (!empty($this->field_config['cant_vendida_']['symbol_dec']))
      {
         nm_limpa_valor($this->cant_vendida_, $this->field_config['cant_vendida_']['symbol_dec'], $this->field_config['cant_vendida_']['symbol_grp']);
      }
      $this->Before_unformat['dsctosiniva_'] = $this->dsctosiniva_;
      if (!empty($this->field_config['dsctosiniva_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dsctosiniva_, $this->field_config['dsctosiniva_']['symbol_dec'], $this->field_config['dsctosiniva_']['symbol_grp'], $this->field_config['dsctosiniva_']['symbol_mon']);
         nm_limpa_valor($this->dsctosiniva_, $this->field_config['dsctosiniva_']['symbol_dec'], $this->field_config['dsctosiniva_']['symbol_grp']);
      }
      $this->Before_unformat['dscto_por_unidad_'] = $this->dscto_por_unidad_;
      if (!empty($this->field_config['dscto_por_unidad_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto_por_unidad_, $this->field_config['dscto_por_unidad_']['symbol_dec'], $this->field_config['dscto_por_unidad_']['symbol_grp'], $this->field_config['dscto_por_unidad_']['symbol_mon']);
         nm_limpa_valor($this->dscto_por_unidad_, $this->field_config['dscto_por_unidad_']['symbol_dec'], $this->field_config['dscto_por_unidad_']['symbol_grp']);
      }
      $this->Before_unformat['grupo_art_'] = $this->grupo_art_;
      nm_limpa_numero($this->grupo_art_, $this->field_config['grupo_art_']['symbol_grp']) ; 
      $this->Before_unformat['impo_valor_'] = $this->impo_valor_;
      if (!empty($this->field_config['impo_valor_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->impo_valor_, $this->field_config['impo_valor_']['symbol_dec'], $this->field_config['impo_valor_']['symbol_grp'], $this->field_config['impo_valor_']['symbol_mon']);
         nm_limpa_valor($this->impo_valor_, $this->field_config['impo_valor_']['symbol_dec'], $this->field_config['impo_valor_']['symbol_grp']);
      }
      $this->Before_unformat['impo_valor2_'] = $this->impo_valor2_;
      if (!empty($this->field_config['impo_valor2_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->impo_valor2_, $this->field_config['impo_valor2_']['symbol_dec'], $this->field_config['impo_valor2_']['symbol_grp'], $this->field_config['impo_valor2_']['symbol_mon']);
         nm_limpa_valor($this->impo_valor2_, $this->field_config['impo_valor2_']['symbol_dec'], $this->field_config['impo_valor2_']['symbol_grp']);
      }
      $this->Before_unformat['id_art_det_factura_'] = $this->id_art_det_factura_;
      nm_limpa_numero($this->id_art_det_factura_, $this->field_config['id_art_det_factura_']['symbol_grp']) ; 
      $this->Before_unformat['basepor_'] = $this->basepor_;
      if (!empty($this->field_config['basepor_']['symbol_dec']))
      {
         nm_limpa_valor($this->basepor_, $this->field_config['basepor_']['symbol_dec'], $this->field_config['basepor_']['symbol_grp']);
      }
      $this->Before_unformat['utiva_'] = $this->utiva_;
      if (!empty($this->field_config['utiva_']['symbol_dec']))
      {
         nm_limpa_valor($this->utiva_, $this->field_config['utiva_']['symbol_dec'], $this->field_config['utiva_']['symbol_grp']);
      }
      $this->Before_unformat['gratis_'] = $this->gratis_;
      nm_limpa_numero($this->gratis_, $this->field_config['gratis_']['symbol_grp']) ; 
      $this->Before_unformat['ivaobs_'] = $this->ivaobs_;
      if (!empty($this->field_config['ivaobs_']['symbol_dec']))
      {
         nm_limpa_valor($this->ivaobs_, $this->field_config['ivaobs_']['symbol_dec'], $this->field_config['ivaobs_']['symbol_grp']);
      }
      $this->Before_unformat['incobs_'] = $this->incobs_;
      if (!empty($this->field_config['incobs_']['symbol_dec']))
      {
         nm_limpa_valor($this->incobs_, $this->field_config['incobs_']['symbol_dec'], $this->field_config['incobs_']['symbol_grp']);
      }
      $this->Before_unformat['otrobs_'] = $this->otrobs_;
      if (!empty($this->field_config['otrobs_']['symbol_dec']))
      {
         nm_limpa_valor($this->otrobs_, $this->field_config['otrobs_']['symbol_dec'], $this->field_config['otrobs_']['symbol_grp']);
      }
      $this->Before_unformat['pre_real_'] = $this->pre_real_;
      if (!empty($this->field_config['pre_real_']['symbol_dec']))
      {
         nm_limpa_valor($this->pre_real_, $this->field_config['pre_real_']['symbol_dec'], $this->field_config['pre_real_']['symbol_grp']);
      }
      $this->Before_unformat['id_'] = $this->id_;
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      $this->Before_unformat['costo_pro_'] = $this->costo_pro_;
      if (!empty($this->field_config['costo_pro_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_pro_, $this->field_config['costo_pro_']['symbol_dec'], $this->field_config['costo_pro_']['symbol_grp'], $this->field_config['costo_pro_']['symbol_mon']);
         nm_limpa_valor($this->costo_pro_, $this->field_config['costo_pro_']['symbol_dec'], $this->field_config['costo_pro_']['symbol_grp']);
      }
      $this->Before_unformat['tipovta_'] = $this->tipovta_;
      nm_limpa_numero($this->tipovta_, $this->field_config['tipovta_']['symbol_grp']) ; 
      $this->Before_unformat['costo_proniif_'] = $this->costo_proniif_;
      if (!empty($this->field_config['costo_proniif_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->costo_proniif_, $this->field_config['costo_proniif_']['symbol_dec'], $this->field_config['costo_proniif_']['symbol_grp'], $this->field_config['costo_proniif_']['symbol_mon']);
         nm_limpa_valor($this->costo_proniif_, $this->field_config['costo_proniif_']['symbol_dec'], $this->field_config['costo_proniif_']['symbol_grp']);
      }
      $this->Before_unformat['cant_aux_'] = $this->cant_aux_;
      if (!empty($this->field_config['cant_aux_']['symbol_dec']))
      {
         nm_limpa_valor($this->cant_aux_, $this->field_config['cant_aux_']['symbol_dec'], $this->field_config['cant_aux_']['symbol_grp']);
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
      if ($Nome_Campo == "precio_venta_")
      {
          if (!empty($this->field_config['precio_venta_']['symbol_dec']))
          {
             nm_limpa_valor($this->precio_venta_, $this->field_config['precio_venta_']['symbol_dec'], $this->field_config['precio_venta_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "cant_")
      {
          if (!empty($this->field_config['cant_']['symbol_dec']))
          {
             nm_limpa_valor($this->cant_, $this->field_config['cant_']['symbol_dec'], $this->field_config['cant_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dscto_apli_")
      {
          if (!empty($this->field_config['dscto_apli_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dscto_apli_, $this->field_config['dscto_apli_']['symbol_dec'], $this->field_config['dscto_apli_']['symbol_grp'], $this->field_config['dscto_apli_']['symbol_mon']);
             nm_limpa_valor($this->dscto_apli_, $this->field_config['dscto_apli_']['symbol_dec'], $this->field_config['dscto_apli_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "iva_valor_")
      {
          if (!empty($this->field_config['iva_valor_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->iva_valor_, $this->field_config['iva_valor_']['symbol_dec'], $this->field_config['iva_valor_']['symbol_grp'], $this->field_config['iva_valor_']['symbol_mon']);
             nm_limpa_valor($this->iva_valor_, $this->field_config['iva_valor_']['symbol_dec'], $this->field_config['iva_valor_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "preciofinal_")
      {
          if (!empty($this->field_config['preciofinal_']['symbol_dec']))
          {
             nm_limpa_valor($this->preciofinal_, $this->field_config['preciofinal_']['symbol_dec'], $this->field_config['preciofinal_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "articulo_")
      {
          nm_limpa_numero($this->articulo_, $this->field_config['articulo_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_devolucion_")
      {
          nm_limpa_numero($this->id_devolucion_, $this->field_config['id_devolucion_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cant_vendida_")
      {
          if (!empty($this->field_config['cant_vendida_']['symbol_dec']))
          {
             nm_limpa_valor($this->cant_vendida_, $this->field_config['cant_vendida_']['symbol_dec'], $this->field_config['cant_vendida_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dsctosiniva_")
      {
          if (!empty($this->field_config['dsctosiniva_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dsctosiniva_, $this->field_config['dsctosiniva_']['symbol_dec'], $this->field_config['dsctosiniva_']['symbol_grp'], $this->field_config['dsctosiniva_']['symbol_mon']);
             nm_limpa_valor($this->dsctosiniva_, $this->field_config['dsctosiniva_']['symbol_dec'], $this->field_config['dsctosiniva_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dscto_por_unidad_")
      {
          if (!empty($this->field_config['dscto_por_unidad_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dscto_por_unidad_, $this->field_config['dscto_por_unidad_']['symbol_dec'], $this->field_config['dscto_por_unidad_']['symbol_grp'], $this->field_config['dscto_por_unidad_']['symbol_mon']);
             nm_limpa_valor($this->dscto_por_unidad_, $this->field_config['dscto_por_unidad_']['symbol_dec'], $this->field_config['dscto_por_unidad_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "grupo_art_")
      {
          nm_limpa_numero($this->grupo_art_, $this->field_config['grupo_art_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "impo_valor_")
      {
          if (!empty($this->field_config['impo_valor_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->impo_valor_, $this->field_config['impo_valor_']['symbol_dec'], $this->field_config['impo_valor_']['symbol_grp'], $this->field_config['impo_valor_']['symbol_mon']);
             nm_limpa_valor($this->impo_valor_, $this->field_config['impo_valor_']['symbol_dec'], $this->field_config['impo_valor_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "impo_valor2_")
      {
          if (!empty($this->field_config['impo_valor2_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->impo_valor2_, $this->field_config['impo_valor2_']['symbol_dec'], $this->field_config['impo_valor2_']['symbol_grp'], $this->field_config['impo_valor2_']['symbol_mon']);
             nm_limpa_valor($this->impo_valor2_, $this->field_config['impo_valor2_']['symbol_dec'], $this->field_config['impo_valor2_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_art_det_factura_")
      {
          nm_limpa_numero($this->id_art_det_factura_, $this->field_config['id_art_det_factura_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "basepor_")
      {
          if (!empty($this->field_config['basepor_']['symbol_dec']))
          {
             nm_limpa_valor($this->basepor_, $this->field_config['basepor_']['symbol_dec'], $this->field_config['basepor_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "utiva_")
      {
          if (!empty($this->field_config['utiva_']['symbol_dec']))
          {
             nm_limpa_valor($this->utiva_, $this->field_config['utiva_']['symbol_dec'], $this->field_config['utiva_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "gratis_")
      {
          nm_limpa_numero($this->gratis_, $this->field_config['gratis_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ivaobs_")
      {
          if (!empty($this->field_config['ivaobs_']['symbol_dec']))
          {
             nm_limpa_valor($this->ivaobs_, $this->field_config['ivaobs_']['symbol_dec'], $this->field_config['ivaobs_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "incobs_")
      {
          if (!empty($this->field_config['incobs_']['symbol_dec']))
          {
             nm_limpa_valor($this->incobs_, $this->field_config['incobs_']['symbol_dec'], $this->field_config['incobs_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "otrobs_")
      {
          if (!empty($this->field_config['otrobs_']['symbol_dec']))
          {
             nm_limpa_valor($this->otrobs_, $this->field_config['otrobs_']['symbol_dec'], $this->field_config['otrobs_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "pre_real_")
      {
          if (!empty($this->field_config['pre_real_']['symbol_dec']))
          {
             nm_limpa_valor($this->pre_real_, $this->field_config['pre_real_']['symbol_dec'], $this->field_config['pre_real_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_")
      {
          nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "costo_pro_")
      {
          if (!empty($this->field_config['costo_pro_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_pro_, $this->field_config['costo_pro_']['symbol_dec'], $this->field_config['costo_pro_']['symbol_grp'], $this->field_config['costo_pro_']['symbol_mon']);
             nm_limpa_valor($this->costo_pro_, $this->field_config['costo_pro_']['symbol_dec'], $this->field_config['costo_pro_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tipovta_")
      {
          nm_limpa_numero($this->tipovta_, $this->field_config['tipovta_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "costo_proniif_")
      {
          if (!empty($this->field_config['costo_proniif_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->costo_proniif_, $this->field_config['costo_proniif_']['symbol_dec'], $this->field_config['costo_proniif_']['symbol_grp'], $this->field_config['costo_proniif_']['symbol_mon']);
             nm_limpa_valor($this->costo_proniif_, $this->field_config['costo_proniif_']['symbol_dec'], $this->field_config['costo_proniif_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "cant_aux_")
      {
          if (!empty($this->field_config['cant_aux_']['symbol_dec']))
          {
             nm_limpa_valor($this->cant_aux_, $this->field_config['cant_aux_']['symbol_dec'], $this->field_config['cant_aux_']['symbol_grp']);
          }
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->precio_venta_ || (!empty($format_fields) && isset($format_fields['precio_venta_'])))
      {
          nmgp_Form_Num_Val($this->precio_venta_, $this->field_config['precio_venta_']['symbol_grp'], $this->field_config['precio_venta_']['symbol_dec'], "2", "S", $this->field_config['precio_venta_']['format_neg'], "", "", "-", $this->field_config['precio_venta_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cant_ || (!empty($format_fields) && isset($format_fields['cant_'])))
      {
          nmgp_Form_Num_Val($this->cant_, $this->field_config['cant_']['symbol_grp'], $this->field_config['cant_']['symbol_dec'], "3", "S", $this->field_config['cant_']['format_neg'], "", "", "-", $this->field_config['cant_']['symbol_fmt']) ; 
      }
      if ('' !== $this->dscto_apli_ || (!empty($format_fields) && isset($format_fields['dscto_apli_'])))
      {
          nmgp_Form_Num_Val($this->dscto_apli_, $this->field_config['dscto_apli_']['symbol_grp'], $this->field_config['dscto_apli_']['symbol_dec'], "2", "S", $this->field_config['dscto_apli_']['format_neg'], "", "", "-", $this->field_config['dscto_apli_']['symbol_fmt']) ; 
      }
      if ('' !== $this->iva_valor_ || (!empty($format_fields) && isset($format_fields['iva_valor_'])))
      {
          nmgp_Form_Num_Val($this->iva_valor_, $this->field_config['iva_valor_']['symbol_grp'], $this->field_config['iva_valor_']['symbol_dec'], "2", "S", $this->field_config['iva_valor_']['format_neg'], "", "", "-", $this->field_config['iva_valor_']['symbol_fmt']) ; 
      }
      if ('' !== $this->preciofinal_ || (!empty($format_fields) && isset($format_fields['preciofinal_'])))
      {
          nmgp_Form_Num_Val($this->preciofinal_, $this->field_config['preciofinal_']['symbol_grp'], $this->field_config['preciofinal_']['symbol_dec'], "2", "S", $this->field_config['preciofinal_']['format_neg'], "", "", "-", $this->field_config['preciofinal_']['symbol_fmt']) ; 
      }
      if ('' !== $this->articulo_ || (!empty($format_fields) && isset($format_fields['articulo_'])))
      {
          nmgp_Form_Num_Val($this->articulo_, $this->field_config['articulo_']['symbol_grp'], $this->field_config['articulo_']['symbol_dec'], "0", "S", $this->field_config['articulo_']['format_neg'], "", "", "-", $this->field_config['articulo_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_devolucion_ || (!empty($format_fields) && isset($format_fields['id_devolucion_'])))
      {
          nmgp_Form_Num_Val($this->id_devolucion_, $this->field_config['id_devolucion_']['symbol_grp'], $this->field_config['id_devolucion_']['symbol_dec'], "0", "S", $this->field_config['id_devolucion_']['format_neg'], "", "", "-", $this->field_config['id_devolucion_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cant_vendida_ || (!empty($format_fields) && isset($format_fields['cant_vendida_'])))
      {
          nmgp_Form_Num_Val($this->cant_vendida_, $this->field_config['cant_vendida_']['symbol_grp'], $this->field_config['cant_vendida_']['symbol_dec'], "3", "S", $this->field_config['cant_vendida_']['format_neg'], "", "", "-", $this->field_config['cant_vendida_']['symbol_fmt']) ; 
      }
      if ('' !== $this->dsctosiniva_ || (!empty($format_fields) && isset($format_fields['dsctosiniva_'])))
      {
          nmgp_Form_Num_Val($this->dsctosiniva_, $this->field_config['dsctosiniva_']['symbol_grp'], $this->field_config['dsctosiniva_']['symbol_dec'], "2", "S", $this->field_config['dsctosiniva_']['format_neg'], "", "", "-", $this->field_config['dsctosiniva_']['symbol_fmt']) ; 
      }
      if ('' !== $this->dscto_por_unidad_ || (!empty($format_fields) && isset($format_fields['dscto_por_unidad_'])))
      {
          nmgp_Form_Num_Val($this->dscto_por_unidad_, $this->field_config['dscto_por_unidad_']['symbol_grp'], $this->field_config['dscto_por_unidad_']['symbol_dec'], "2", "S", $this->field_config['dscto_por_unidad_']['format_neg'], "", "", "-", $this->field_config['dscto_por_unidad_']['symbol_fmt']) ; 
      }
      if ('' !== $this->grupo_art_ || (!empty($format_fields) && isset($format_fields['grupo_art_'])))
      {
          nmgp_Form_Num_Val($this->grupo_art_, $this->field_config['grupo_art_']['symbol_grp'], $this->field_config['grupo_art_']['symbol_dec'], "0", "S", $this->field_config['grupo_art_']['format_neg'], "", "", "-", $this->field_config['grupo_art_']['symbol_fmt']) ; 
      }
      if ('' !== $this->impo_valor_ || (!empty($format_fields) && isset($format_fields['impo_valor_'])))
      {
          nmgp_Form_Num_Val($this->impo_valor_, $this->field_config['impo_valor_']['symbol_grp'], $this->field_config['impo_valor_']['symbol_dec'], "2", "S", $this->field_config['impo_valor_']['format_neg'], "", "", "-", $this->field_config['impo_valor_']['symbol_fmt']) ; 
      }
      if ('' !== $this->impo_valor2_ || (!empty($format_fields) && isset($format_fields['impo_valor2_'])))
      {
          nmgp_Form_Num_Val($this->impo_valor2_, $this->field_config['impo_valor2_']['symbol_grp'], $this->field_config['impo_valor2_']['symbol_dec'], "2", "S", $this->field_config['impo_valor2_']['format_neg'], "", "", "-", $this->field_config['impo_valor2_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_art_det_factura_ || (!empty($format_fields) && isset($format_fields['id_art_det_factura_'])))
      {
          nmgp_Form_Num_Val($this->id_art_det_factura_, $this->field_config['id_art_det_factura_']['symbol_grp'], $this->field_config['id_art_det_factura_']['symbol_dec'], "0", "S", $this->field_config['id_art_det_factura_']['format_neg'], "", "", "-", $this->field_config['id_art_det_factura_']['symbol_fmt']) ; 
      }
      if ('' !== $this->basepor_ || (!empty($format_fields) && isset($format_fields['basepor_'])))
      {
          nmgp_Form_Num_Val($this->basepor_, $this->field_config['basepor_']['symbol_grp'], $this->field_config['basepor_']['symbol_dec'], "2", "S", $this->field_config['basepor_']['format_neg'], "", "", "-", $this->field_config['basepor_']['symbol_fmt']) ; 
      }
      if ('' !== $this->utiva_ || (!empty($format_fields) && isset($format_fields['utiva_'])))
      {
          nmgp_Form_Num_Val($this->utiva_, $this->field_config['utiva_']['symbol_grp'], $this->field_config['utiva_']['symbol_dec'], "2", "S", $this->field_config['utiva_']['format_neg'], "", "", "-", $this->field_config['utiva_']['symbol_fmt']) ; 
      }
      if ('' !== $this->gratis_ || (!empty($format_fields) && isset($format_fields['gratis_'])))
      {
          nmgp_Form_Num_Val($this->gratis_, $this->field_config['gratis_']['symbol_grp'], $this->field_config['gratis_']['symbol_dec'], "0", "S", $this->field_config['gratis_']['format_neg'], "", "", "-", $this->field_config['gratis_']['symbol_fmt']) ; 
      }
      if ('' !== $this->ivaobs_ || (!empty($format_fields) && isset($format_fields['ivaobs_'])))
      {
          nmgp_Form_Num_Val($this->ivaobs_, $this->field_config['ivaobs_']['symbol_grp'], $this->field_config['ivaobs_']['symbol_dec'], "6", "S", $this->field_config['ivaobs_']['format_neg'], "", "", "-", $this->field_config['ivaobs_']['symbol_fmt']) ; 
      }
      if ('' !== $this->incobs_ || (!empty($format_fields) && isset($format_fields['incobs_'])))
      {
          nmgp_Form_Num_Val($this->incobs_, $this->field_config['incobs_']['symbol_grp'], $this->field_config['incobs_']['symbol_dec'], "6", "S", $this->field_config['incobs_']['format_neg'], "", "", "-", $this->field_config['incobs_']['symbol_fmt']) ; 
      }
      if ('' !== $this->otrobs_ || (!empty($format_fields) && isset($format_fields['otrobs_'])))
      {
          nmgp_Form_Num_Val($this->otrobs_, $this->field_config['otrobs_']['symbol_grp'], $this->field_config['otrobs_']['symbol_dec'], "6", "S", $this->field_config['otrobs_']['format_neg'], "", "", "-", $this->field_config['otrobs_']['symbol_fmt']) ; 
      }
      if ('' !== $this->pre_real_ || (!empty($format_fields) && isset($format_fields['pre_real_'])))
      {
          nmgp_Form_Num_Val($this->pre_real_, $this->field_config['pre_real_']['symbol_grp'], $this->field_config['pre_real_']['symbol_dec'], "2", "S", $this->field_config['pre_real_']['format_neg'], "", "", "-", $this->field_config['pre_real_']['symbol_fmt']) ; 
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
              $this->NM_ajax_info['fldList']['id_']['keyVal'] = form_devolucion_venta_detalle_pack_protect_string($this->nmgp_dados_form['id_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['refe_']) && $this->NM_ajax_changed['refe_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['refe_'] = $this->refe_;
                  }
                  if (isset($this->NM_ajax_changed['nombre_']) && $this->NM_ajax_changed['nombre_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['nombre_'] = $this->nombre_;
                  }
                  if (isset($this->NM_ajax_changed['precio_venta_']) && $this->NM_ajax_changed['precio_venta_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['precio_venta_'] = $this->precio_venta_;
                  }
                  if (isset($this->NM_ajax_changed['cant_']) && $this->NM_ajax_changed['cant_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['cant_'] = $this->cant_;
                  }
                  if (isset($this->NM_ajax_changed['dscto_apli_']) && $this->NM_ajax_changed['dscto_apli_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['dscto_apli_'] = $this->dscto_apli_;
                  }
                  if (isset($this->NM_ajax_changed['iva_valor_']) && $this->NM_ajax_changed['iva_valor_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['iva_valor_'] = $this->iva_valor_;
                  }
                  if (isset($this->NM_ajax_changed['preciofinal_']) && $this->NM_ajax_changed['preciofinal_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['preciofinal_'] = $this->preciofinal_;
                  }
                  if (isset($this->NM_ajax_changed['articulo_']) && $this->NM_ajax_changed['articulo_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['articulo_'] = $this->articulo_;
                  }
                  if (isset($this->NM_ajax_changed['id_devolucion_']) && $this->NM_ajax_changed['id_devolucion_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['id_devolucion_'] = $this->id_devolucion_;
                  }
                  if (isset($this->NM_ajax_changed['cant_vendida_']) && $this->NM_ajax_changed['cant_vendida_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['cant_vendida_'] = $this->cant_vendida_;
                  }
                  if (isset($this->NM_ajax_changed['codigo_barra_']) && $this->NM_ajax_changed['codigo_barra_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['codigo_barra_'] = $this->codigo_barra_;
                  }
                  if (isset($this->NM_ajax_changed['ser_']) && $this->NM_ajax_changed['ser_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['ser_'] = $this->ser_;
                  }
                  if (isset($this->NM_ajax_changed['dsctosiniva_']) && $this->NM_ajax_changed['dsctosiniva_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['dsctosiniva_'] = $this->dsctosiniva_;
                  }
                  if (isset($this->NM_ajax_changed['dscto_por_unidad_']) && $this->NM_ajax_changed['dscto_por_unidad_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['dscto_por_unidad_'] = $this->dscto_por_unidad_;
                  }
                  if (isset($this->NM_ajax_changed['grupo_art_']) && $this->NM_ajax_changed['grupo_art_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['grupo_art_'] = $this->grupo_art_;
                  }
                  if (isset($this->NM_ajax_changed['impo_valor_']) && $this->NM_ajax_changed['impo_valor_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['impo_valor_'] = $this->impo_valor_;
                  }
                  if (isset($this->NM_ajax_changed['impo_valor2_']) && $this->NM_ajax_changed['impo_valor2_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['impo_valor2_'] = $this->impo_valor2_;
                  }
                  if (isset($this->NM_ajax_changed['id_art_det_factura_']) && $this->NM_ajax_changed['id_art_det_factura_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['id_art_det_factura_'] = $this->id_art_det_factura_;
                  }
                  if (isset($this->NM_ajax_changed['basepor_']) && $this->NM_ajax_changed['basepor_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['basepor_'] = $this->basepor_;
                  }
                  if (isset($this->NM_ajax_changed['utiva_']) && $this->NM_ajax_changed['utiva_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['utiva_'] = $this->utiva_;
                  }
                  if (isset($this->NM_ajax_changed['gratis_']) && $this->NM_ajax_changed['gratis_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['gratis_'] = $this->gratis_;
                  }
                  if (isset($this->NM_ajax_changed['ivaobs_']) && $this->NM_ajax_changed['ivaobs_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['ivaobs_'] = $this->ivaobs_;
                  }
                  if (isset($this->NM_ajax_changed['incobs_']) && $this->NM_ajax_changed['incobs_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['incobs_'] = $this->incobs_;
                  }
                  if (isset($this->NM_ajax_changed['otrobs_']) && $this->NM_ajax_changed['otrobs_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['otrobs_'] = $this->otrobs_;
                  }
                  if (isset($this->NM_ajax_changed['pre_real_']) && $this->NM_ajax_changed['pre_real_'])
                  {
                      $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['pre_real_'] = $this->pre_real_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['refe_'] = $this->refe_;
              $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['nombre_'] = $this->nombre_;
              $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['codigo_barra_'] = $this->codigo_barra_;
              $this->form_vert_form_devolucion_venta_detalle[$this->nmgp_refresh_row]['ser_'] = $this->ser_;
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_devolucion_venta_detalle);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_devolucion_venta_detalle as $sc_seq_vert => $aRecData)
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("refe_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['refe_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['refe_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['nombre_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['nombre_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("precio_venta_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['precio_venta_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['precio_venta_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cant_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cant_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['cant_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dscto_apli_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['dscto_apli_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['dscto_apli_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("iva_valor_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['iva_valor_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['iva_valor_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("preciofinal_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['preciofinal_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['preciofinal_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("articulo_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['articulo_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['articulo_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_devolucion_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_devolucion_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_devolucion_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cant_vendida_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cant_vendida_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['cant_vendida_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("codigo_barra_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['codigo_barra_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['codigo_barra_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ser_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['ser_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png"))
          { 
              $ser_ = "&nbsp;" ;  
          } 
          else 
          { 
              $ser_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_barr_devueltos_edit . "', '$this->nm_location', 'ingdevolucion*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]['id_devolucion_'] . "*scoutingreart*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]['articulo_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_cod_barr_devueltos')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $ser_ . "</font></a>";
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['ser_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagehtml',
                       'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dsctosiniva_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['dsctosiniva_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['dsctosiniva_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dscto_por_unidad_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['dscto_por_unidad_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['dscto_por_unidad_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("grupo_art_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['grupo_art_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['grupo_art_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("impo_valor_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['impo_valor_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['impo_valor_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("impo_valor2_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['impo_valor2_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['impo_valor2_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_art_det_factura_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_art_det_factura_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_art_det_factura_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("basepor_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['basepor_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['basepor_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("utiva_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['utiva_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['utiva_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("gratis_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['gratis_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['gratis_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ivaobs_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['ivaobs_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['ivaobs_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("incobs_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['incobs_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['incobs_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otrobs_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['otrobs_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['otrobs_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pre_real_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['pre_real_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['pre_real_' . $sc_seq_vert] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['upload_dir'][$fieldName][] = $newName;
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
          $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codigo_barra_ = $this->codigo_barra_;
    $original_id_devolucion_ = $this->id_devolucion_;
}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  if(empty($this->codigo_barra_ )){
	$this->nmgp_cmp_hidden["codigo_barra_"] = "off"; $this->NM_ajax_info['fieldDisplay']['codigo_barra_'] = 'off';
	
}

 
      $nm_select = "select estado from devolucion_venta WHERE id_t = $this->id_devolucion_  and estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_finalizada = array();
     if ($this->id_devolucion_ != "")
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
                      $this->ds_finalizada[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_finalizada = false;
          $this->ds_finalizada_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty($this->ds_finalizada )){
	$this->NM_ajax_info['buttonDisplay']['new'] = $this->nmgp_botoes["new"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['insert'] = $this->nmgp_botoes["insert"] = "off";;
	$this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes["update"] = "off";;
}

$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "off";;



$id_maestro = $this->id_devolucion_ ; 
$usuario_actual = $this->sc_temp_usr_login;
$session_actual = session_id();
$tabla = 'devolucion_venta'; 

$sql_check = "SELECT usuario, session_id 
              FROM registros_bloqueados 
              WHERE tabla = '$tabla' 
              AND id_registro = $id_maestro";

 
      $nm_select = $sql_check; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->rs = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->rs[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->rs = false;
          $this->rs_erro = $this->Db->ErrorMsg();
      } 
;

if (!empty($this->rs[0][0])) {
	$usuario_bloqueador = $this->rs[0][0];
	$session_bloqueador = $this->rs[0][1];

	if ($usuario_bloqueador != $usuario_actual || $session_bloqueador != $session_actual) {


		$this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "off";;
		$this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes["update"] = "off";;
		$this->NM_ajax_info['buttonDisplay']['insert'] = $this->nmgp_botoes["insert"] = "off";;
	}
}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_codigo_barra_ != $this->codigo_barra_ || (isset($bFlagRead_codigo_barra_) && $bFlagRead_codigo_barra_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['codigo_barra_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['codigo_barra_' . $this->nmgp_refresh_row]['valList'] = array($this->codigo_barra_);
        $this->NM_ajax_changed['codigo_barra_'] = true;
    }
    if (($original_id_devolucion_ != $this->id_devolucion_ || (isset($bFlagRead_id_devolucion_) && $bFlagRead_id_devolucion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['valList'] = array($this->id_devolucion_);
        $this->NM_ajax_changed['id_devolucion_'] = true;
    }
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
echo "<style>
.scFormLabelOddMult:hover {
	border-style: none !important;
}
.scFormBorder {	
	box-shadow: none !important;
	moz-border-radius: 0px !important;
    -webkit-border-radius: 0px !important;
    border-radius: 0px !important;
}
.scFormPage {
	margin-top: 0px !important;
}
</style>";

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off'; 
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
      $this->precio_venta_ = str_replace($sc_parm1, $sc_parm2, $this->precio_venta_); 
      $this->cant_ = str_replace($sc_parm1, $sc_parm2, $this->cant_); 
      $this->dscto_apli_ = str_replace($sc_parm1, $sc_parm2, $this->dscto_apli_); 
      $this->iva_valor_ = str_replace($sc_parm1, $sc_parm2, $this->iva_valor_); 
      $this->preciofinal_ = str_replace($sc_parm1, $sc_parm2, $this->preciofinal_); 
      $this->cant_vendida_ = str_replace($sc_parm1, $sc_parm2, $this->cant_vendida_); 
      $this->dsctosiniva_ = str_replace($sc_parm1, $sc_parm2, $this->dsctosiniva_); 
      $this->dscto_por_unidad_ = str_replace($sc_parm1, $sc_parm2, $this->dscto_por_unidad_); 
      $this->impo_valor_ = str_replace($sc_parm1, $sc_parm2, $this->impo_valor_); 
      $this->impo_valor2_ = str_replace($sc_parm1, $sc_parm2, $this->impo_valor2_); 
      $this->basepor_ = str_replace($sc_parm1, $sc_parm2, $this->basepor_); 
      $this->utiva_ = str_replace($sc_parm1, $sc_parm2, $this->utiva_); 
      $this->ivaobs_ = str_replace($sc_parm1, $sc_parm2, $this->ivaobs_); 
      $this->incobs_ = str_replace($sc_parm1, $sc_parm2, $this->incobs_); 
      $this->otrobs_ = str_replace($sc_parm1, $sc_parm2, $this->otrobs_); 
      $this->pre_real_ = str_replace($sc_parm1, $sc_parm2, $this->pre_real_); 
      $this->costo_pro_ = str_replace($sc_parm1, $sc_parm2, $this->costo_pro_); 
      $this->costo_proniif_ = str_replace($sc_parm1, $sc_parm2, $this->costo_proniif_); 
      $this->cant_aux_ = str_replace($sc_parm1, $sc_parm2, $this->cant_aux_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->precio_venta_ = "'" . $this->precio_venta_ . "'";
      $this->cant_ = "'" . $this->cant_ . "'";
      $this->dscto_apli_ = "'" . $this->dscto_apli_ . "'";
      $this->iva_valor_ = "'" . $this->iva_valor_ . "'";
      $this->preciofinal_ = "'" . $this->preciofinal_ . "'";
      $this->cant_vendida_ = "'" . $this->cant_vendida_ . "'";
      $this->dsctosiniva_ = "'" . $this->dsctosiniva_ . "'";
      $this->dscto_por_unidad_ = "'" . $this->dscto_por_unidad_ . "'";
      $this->impo_valor_ = "'" . $this->impo_valor_ . "'";
      $this->impo_valor2_ = "'" . $this->impo_valor2_ . "'";
      $this->basepor_ = "'" . $this->basepor_ . "'";
      $this->utiva_ = "'" . $this->utiva_ . "'";
      $this->ivaobs_ = "'" . $this->ivaobs_ . "'";
      $this->incobs_ = "'" . $this->incobs_ . "'";
      $this->otrobs_ = "'" . $this->otrobs_ . "'";
      $this->pre_real_ = "'" . $this->pre_real_ . "'";
      $this->costo_pro_ = "'" . $this->costo_pro_ . "'";
      $this->costo_proniif_ = "'" . $this->costo_proniif_ . "'";
      $this->cant_aux_ = "'" . $this->cant_aux_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->precio_venta_ = str_replace("'", "", $this->precio_venta_); 
      $this->cant_ = str_replace("'", "", $this->cant_); 
      $this->dscto_apli_ = str_replace("'", "", $this->dscto_apli_); 
      $this->iva_valor_ = str_replace("'", "", $this->iva_valor_); 
      $this->preciofinal_ = str_replace("'", "", $this->preciofinal_); 
      $this->cant_vendida_ = str_replace("'", "", $this->cant_vendida_); 
      $this->dsctosiniva_ = str_replace("'", "", $this->dsctosiniva_); 
      $this->dscto_por_unidad_ = str_replace("'", "", $this->dscto_por_unidad_); 
      $this->impo_valor_ = str_replace("'", "", $this->impo_valor_); 
      $this->impo_valor2_ = str_replace("'", "", $this->impo_valor2_); 
      $this->basepor_ = str_replace("'", "", $this->basepor_); 
      $this->utiva_ = str_replace("'", "", $this->utiva_); 
      $this->ivaobs_ = str_replace("'", "", $this->ivaobs_); 
      $this->incobs_ = str_replace("'", "", $this->incobs_); 
      $this->otrobs_ = str_replace("'", "", $this->otrobs_); 
      $this->pre_real_ = str_replace("'", "", $this->pre_real_); 
      $this->costo_pro_ = str_replace("'", "", $this->costo_pro_); 
      $this->costo_proniif_ = str_replace("'", "", $this->costo_proniif_); 
      $this->cant_aux_ = str_replace("'", "", $this->cant_aux_); 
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
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_articulo_ = $this->articulo_;
    $original_basepor_ = $this->basepor_;
    $original_cant_ = $this->cant_;
    $original_cant_vendida_ = $this->cant_vendida_;
    $original_dscto_apli_ = $this->dscto_apli_;
    $original_dscto_por_unidad_ = $this->dscto_por_unidad_;
    $original_dsctosiniva_ = $this->dsctosiniva_;
    $original_id_art_det_factura_ = $this->id_art_det_factura_;
    $original_id_devolucion_ = $this->id_devolucion_;
    $original_impo_valor2_ = $this->impo_valor2_;
    $original_impo_valor_ = $this->impo_valor_;
    $original_incobs_ = $this->incobs_;
    $original_iva_valor_ = $this->iva_valor_;
    $original_ivaobs_ = $this->ivaobs_;
    $original_otrobs_ = $this->otrobs_;
    $original_pre_real_ = $this->pre_real_;
    $original_preciofinal_ = $this->preciofinal_;
    $original_utiva_ = $this->utiva_;
}
  $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';


 
      $nm_select = "select estado from devolucion_venta where id_t=$this->id_devolucion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_devolucion_ != "")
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
$est=$this->ds[0][0];

if($est==2){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "La Devolución se encuentra finalizada y no puede ser modificada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_devolucion_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "La Devolución se encuentra finalizada y no puede ser modificada";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
        form_devolucion_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}


if($this->cant_ >$this->cant_vendida_ ){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Cantidad para devolución excede la cantidad Vendida";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_devolucion_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Cantidad para devolución excede la cantidad Vendida";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
        form_devolucion_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
$this->calculos_registros($this->articulo_ ,$this->id_art_det_factura_ );
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_articulo_ != $this->articulo_ || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['articulo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['articulo_' . $this->nmgp_refresh_row]['valList'] = array($this->articulo_);
        $this->NM_ajax_changed['articulo_'] = true;
    }
    if (($original_basepor_ != $this->basepor_ || (isset($bFlagRead_basepor_) && $bFlagRead_basepor_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['basepor_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['basepor_' . $this->nmgp_refresh_row]['valList'] = array($this->basepor_);
        $this->NM_ajax_changed['basepor_'] = true;
    }
    if (($original_cant_ != $this->cant_ || (isset($bFlagRead_cant_) && $bFlagRead_cant_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['cant_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['cant_' . $this->nmgp_refresh_row]['valList'] = array($this->cant_);
        $this->NM_ajax_changed['cant_'] = true;
    }
    if (($original_cant_vendida_ != $this->cant_vendida_ || (isset($bFlagRead_cant_vendida_) && $bFlagRead_cant_vendida_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['cant_vendida_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['cant_vendida_' . $this->nmgp_refresh_row]['valList'] = array($this->cant_vendida_);
        $this->NM_ajax_changed['cant_vendida_'] = true;
    }
    if (($original_dscto_apli_ != $this->dscto_apli_ || (isset($bFlagRead_dscto_apli_) && $bFlagRead_dscto_apli_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dscto_apli_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['dscto_apli_' . $this->nmgp_refresh_row]['valList'] = array($this->dscto_apli_);
        $this->NM_ajax_changed['dscto_apli_'] = true;
    }
    if (($original_dscto_por_unidad_ != $this->dscto_por_unidad_ || (isset($bFlagRead_dscto_por_unidad_) && $bFlagRead_dscto_por_unidad_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dscto_por_unidad_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['dscto_por_unidad_' . $this->nmgp_refresh_row]['valList'] = array($this->dscto_por_unidad_);
        $this->NM_ajax_changed['dscto_por_unidad_'] = true;
    }
    if (($original_dsctosiniva_ != $this->dsctosiniva_ || (isset($bFlagRead_dsctosiniva_) && $bFlagRead_dsctosiniva_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dsctosiniva_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['dsctosiniva_' . $this->nmgp_refresh_row]['valList'] = array($this->dsctosiniva_);
        $this->NM_ajax_changed['dsctosiniva_'] = true;
    }
    if (($original_id_art_det_factura_ != $this->id_art_det_factura_ || (isset($bFlagRead_id_art_det_factura_) && $bFlagRead_id_art_det_factura_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_art_det_factura_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['id_art_det_factura_' . $this->nmgp_refresh_row]['valList'] = array($this->id_art_det_factura_);
        $this->NM_ajax_changed['id_art_det_factura_'] = true;
    }
    if (($original_id_devolucion_ != $this->id_devolucion_ || (isset($bFlagRead_id_devolucion_) && $bFlagRead_id_devolucion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['valList'] = array($this->id_devolucion_);
        $this->NM_ajax_changed['id_devolucion_'] = true;
    }
    if (($original_impo_valor2_ != $this->impo_valor2_ || (isset($bFlagRead_impo_valor2_) && $bFlagRead_impo_valor2_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['impo_valor2_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['impo_valor2_' . $this->nmgp_refresh_row]['valList'] = array($this->impo_valor2_);
        $this->NM_ajax_changed['impo_valor2_'] = true;
    }
    if (($original_impo_valor_ != $this->impo_valor_ || (isset($bFlagRead_impo_valor_) && $bFlagRead_impo_valor_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['impo_valor_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['impo_valor_' . $this->nmgp_refresh_row]['valList'] = array($this->impo_valor_);
        $this->NM_ajax_changed['impo_valor_'] = true;
    }
    if (($original_incobs_ != $this->incobs_ || (isset($bFlagRead_incobs_) && $bFlagRead_incobs_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['incobs_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['incobs_' . $this->nmgp_refresh_row]['valList'] = array($this->incobs_);
        $this->NM_ajax_changed['incobs_'] = true;
    }
    if (($original_iva_valor_ != $this->iva_valor_ || (isset($bFlagRead_iva_valor_) && $bFlagRead_iva_valor_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['iva_valor_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['iva_valor_' . $this->nmgp_refresh_row]['valList'] = array($this->iva_valor_);
        $this->NM_ajax_changed['iva_valor_'] = true;
    }
    if (($original_ivaobs_ != $this->ivaobs_ || (isset($bFlagRead_ivaobs_) && $bFlagRead_ivaobs_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['ivaobs_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['ivaobs_' . $this->nmgp_refresh_row]['valList'] = array($this->ivaobs_);
        $this->NM_ajax_changed['ivaobs_'] = true;
    }
    if (($original_otrobs_ != $this->otrobs_ || (isset($bFlagRead_otrobs_) && $bFlagRead_otrobs_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['otrobs_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['otrobs_' . $this->nmgp_refresh_row]['valList'] = array($this->otrobs_);
        $this->NM_ajax_changed['otrobs_'] = true;
    }
    if (($original_pre_real_ != $this->pre_real_ || (isset($bFlagRead_pre_real_) && $bFlagRead_pre_real_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['pre_real_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['pre_real_' . $this->nmgp_refresh_row]['valList'] = array($this->pre_real_);
        $this->NM_ajax_changed['pre_real_'] = true;
    }
    if (($original_preciofinal_ != $this->preciofinal_ || (isset($bFlagRead_preciofinal_) && $bFlagRead_preciofinal_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['preciofinal_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['preciofinal_' . $this->nmgp_refresh_row]['valList'] = array($this->preciofinal_);
        $this->NM_ajax_changed['preciofinal_'] = true;
    }
    if (($original_utiva_ != $this->utiva_ || (isset($bFlagRead_utiva_) && $bFlagRead_utiva_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['utiva_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['utiva_' . $this->nmgp_refresh_row]['valList'] = array($this->utiva_);
        $this->NM_ajax_changed['utiva_'] = true;
    }
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
      if ($this->nmgp_opcao == "alterar")
      {
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['refe_'] == $this->refe_ &&
              $this->nmgp_dados_select['nombre_'] == $this->nombre_ &&
              $this->nmgp_dados_select['precio_venta_'] == $this->precio_venta_ &&
              $this->nmgp_dados_select['cant_'] == $this->cant_ &&
              $this->nmgp_dados_select['dscto_apli_'] == $this->dscto_apli_ &&
              $this->nmgp_dados_select['iva_valor_'] == $this->iva_valor_ &&
              $this->nmgp_dados_select['preciofinal_'] == $this->preciofinal_ &&
              $this->nmgp_dados_select['articulo_'] == $this->articulo_ &&
              $this->nmgp_dados_select['id_devolucion_'] == $this->id_devolucion_ &&
              $this->nmgp_dados_select['cant_vendida_'] == $this->cant_vendida_ &&
              $this->nmgp_dados_select['codigo_barra_'] == $this->codigo_barra_ &&
              $this->nmgp_dados_select['dsctosiniva_'] == $this->dsctosiniva_ &&
              $this->nmgp_dados_select['dscto_por_unidad_'] == $this->dscto_por_unidad_ &&
              $this->nmgp_dados_select['grupo_art_'] == $this->grupo_art_ &&
              $this->nmgp_dados_select['impo_valor_'] == $this->impo_valor_ &&
              $this->nmgp_dados_select['impo_valor2_'] == $this->impo_valor2_ &&
              $this->nmgp_dados_select['id_art_det_factura_'] == $this->id_art_det_factura_ &&
              $this->nmgp_dados_select['basepor_'] == $this->basepor_ &&
              $this->nmgp_dados_select['utiva_'] == $this->utiva_ &&
              $this->nmgp_dados_select['gratis_'] == $this->gratis_ &&
              $this->nmgp_dados_select['ivaobs_'] == $this->ivaobs_ &&
              $this->nmgp_dados_select['incobs_'] == $this->incobs_ &&
              $this->nmgp_dados_select['otrobs_'] == $this->otrobs_ &&
              $this->nmgp_dados_select['pre_real_'] == $this->pre_real_)
          { }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['refe_'] = $this->refe_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['nombre_'] = $this->nombre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['precio_venta_'] = $this->precio_venta_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['cant_'] = $this->cant_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['dscto_apli_'] = $this->dscto_apli_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['iva_valor_'] = $this->iva_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['preciofinal_'] = $this->preciofinal_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['articulo_'] = $this->articulo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['id_devolucion_'] = $this->id_devolucion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['cant_vendida_'] = $this->cant_vendida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['codigo_barra_'] = $this->codigo_barra_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['dsctosiniva_'] = $this->dsctosiniva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['dscto_por_unidad_'] = $this->dscto_por_unidad_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['grupo_art_'] = $this->grupo_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['impo_valor_'] = $this->impo_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['impo_valor2_'] = $this->impo_valor2_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['id_art_det_factura_'] = $this->id_art_det_factura_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['basepor_'] = $this->basepor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['utiva_'] = $this->utiva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['gratis_'] = $this->gratis_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['ivaobs_'] = $this->ivaobs_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['incobs_'] = $this->incobs_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['otrobs_'] = $this->otrobs_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['pre_real_'] = $this->pre_real_;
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
      $NM_val_form['refe_'] = $this->refe_;
      $NM_val_form['nombre_'] = $this->nombre_;
      $NM_val_form['precio_venta_'] = $this->precio_venta_;
      $NM_val_form['cant_'] = $this->cant_;
      $NM_val_form['dscto_apli_'] = $this->dscto_apli_;
      $NM_val_form['iva_valor_'] = $this->iva_valor_;
      $NM_val_form['preciofinal_'] = $this->preciofinal_;
      $NM_val_form['articulo_'] = $this->articulo_;
      $NM_val_form['id_devolucion_'] = $this->id_devolucion_;
      $NM_val_form['cant_vendida_'] = $this->cant_vendida_;
      $NM_val_form['codigo_barra_'] = $this->codigo_barra_;
      $NM_val_form['ser_'] = $this->ser_;
      $NM_val_form['dsctosiniva_'] = $this->dsctosiniva_;
      $NM_val_form['dscto_por_unidad_'] = $this->dscto_por_unidad_;
      $NM_val_form['grupo_art_'] = $this->grupo_art_;
      $NM_val_form['impo_valor_'] = $this->impo_valor_;
      $NM_val_form['impo_valor2_'] = $this->impo_valor2_;
      $NM_val_form['id_art_det_factura_'] = $this->id_art_det_factura_;
      $NM_val_form['basepor_'] = $this->basepor_;
      $NM_val_form['utiva_'] = $this->utiva_;
      $NM_val_form['gratis_'] = $this->gratis_;
      $NM_val_form['ivaobs_'] = $this->ivaobs_;
      $NM_val_form['incobs_'] = $this->incobs_;
      $NM_val_form['otrobs_'] = $this->otrobs_;
      $NM_val_form['pre_real_'] = $this->pre_real_;
      $NM_val_form['id_'] = $this->id_;
      $NM_val_form['costo_pro_'] = $this->costo_pro_;
      $NM_val_form['tipovta_'] = $this->tipovta_;
      $NM_val_form['costo_proniif_'] = $this->costo_proniif_;
      $NM_val_form['unidad_'] = $this->unidad_;
      $NM_val_form['cant_aux_'] = $this->cant_aux_;
      if ($this->id_ === "" || is_null($this->id_))  
      { 
          $this->id_ = 0;
      } 
      if ($this->id_devolucion_ === "" || is_null($this->id_devolucion_))  
      { 
          $this->id_devolucion_ = 0;
          $this->sc_force_zero[] = 'id_devolucion_';
      } 
      if ($this->articulo_ === "" || is_null($this->articulo_))  
      { 
          $this->articulo_ = 0;
          $this->sc_force_zero[] = 'articulo_';
      } 
      if ($this->cant_ === "" || is_null($this->cant_))  
      { 
          $this->cant_ = 0;
          $this->sc_force_zero[] = 'cant_';
      } 
      if ($this->precio_venta_ === "" || is_null($this->precio_venta_))  
      { 
          $this->precio_venta_ = 0;
          $this->sc_force_zero[] = 'precio_venta_';
      } 
      if ($this->dscto_apli_ === "" || is_null($this->dscto_apli_))  
      { 
          $this->dscto_apli_ = 0;
          $this->sc_force_zero[] = 'dscto_apli_';
      } 
      if ($this->iva_valor_ === "" || is_null($this->iva_valor_))  
      { 
          $this->iva_valor_ = 0;
          $this->sc_force_zero[] = 'iva_valor_';
      } 
      if ($this->preciofinal_ === "" || is_null($this->preciofinal_))  
      { 
          $this->preciofinal_ = 0;
          $this->sc_force_zero[] = 'preciofinal_';
      } 
      if ($this->costo_pro_ === "" || is_null($this->costo_pro_))  
      { 
          $this->costo_pro_ = 0;
          $this->sc_force_zero[] = 'costo_pro_';
      } 
      if ($this->tipovta_ === "" || is_null($this->tipovta_))  
      { 
          $this->tipovta_ = 0;
          $this->sc_force_zero[] = 'tipovta_';
      } 
      if ($this->cant_vendida_ === "" || is_null($this->cant_vendida_))  
      { 
          $this->cant_vendida_ = 0;
          $this->sc_force_zero[] = 'cant_vendida_';
      } 
      if ($this->id_art_det_factura_ === "" || is_null($this->id_art_det_factura_))  
      { 
          $this->id_art_det_factura_ = 0;
          $this->sc_force_zero[] = 'id_art_det_factura_';
      } 
      if ($this->costo_proniif_ === "" || is_null($this->costo_proniif_))  
      { 
          $this->costo_proniif_ = 0;
          $this->sc_force_zero[] = 'costo_proniif_';
      } 
      if ($this->dsctosiniva_ === "" || is_null($this->dsctosiniva_))  
      { 
          $this->dsctosiniva_ = 0;
          $this->sc_force_zero[] = 'dsctosiniva_';
      } 
      if ($this->dscto_por_unidad_ === "" || is_null($this->dscto_por_unidad_))  
      { 
          $this->dscto_por_unidad_ = 0;
          $this->sc_force_zero[] = 'dscto_por_unidad_';
      } 
      if ($this->grupo_art_ === "" || is_null($this->grupo_art_))  
      { 
          $this->grupo_art_ = 0;
          $this->sc_force_zero[] = 'grupo_art_';
      } 
      if ($this->impo_valor_ === "" || is_null($this->impo_valor_))  
      { 
          $this->impo_valor_ = 0;
          $this->sc_force_zero[] = 'impo_valor_';
      } 
      if ($this->impo_valor2_ === "" || is_null($this->impo_valor2_))  
      { 
          $this->impo_valor2_ = 0;
          $this->sc_force_zero[] = 'impo_valor2_';
      } 
      if ($this->basepor_ === "" || is_null($this->basepor_))  
      { 
          $this->basepor_ = 0;
          $this->sc_force_zero[] = 'basepor_';
      } 
      if ($this->utiva_ === "" || is_null($this->utiva_))  
      { 
          $this->utiva_ = 0;
          $this->sc_force_zero[] = 'utiva_';
      } 
      if ($this->gratis_ === "" || is_null($this->gratis_))  
      { 
          $this->gratis_ = 0;
          $this->sc_force_zero[] = 'gratis_';
      } 
      if ($this->ivaobs_ === "" || is_null($this->ivaobs_))  
      { 
          $this->ivaobs_ = 0;
          $this->sc_force_zero[] = 'ivaobs_';
      } 
      if ($this->incobs_ === "" || is_null($this->incobs_))  
      { 
          $this->incobs_ = 0;
          $this->sc_force_zero[] = 'incobs_';
      } 
      if ($this->otrobs_ === "" || is_null($this->otrobs_))  
      { 
          $this->otrobs_ = 0;
          $this->sc_force_zero[] = 'otrobs_';
      } 
      if ($this->pre_real_ === "" || is_null($this->pre_real_))  
      { 
          $this->pre_real_ = 0;
          $this->sc_force_zero[] = 'pre_real_';
      } 
      if ($this->cant_aux_ === "" || is_null($this->cant_aux_))  
      { 
          $this->cant_aux_ = 0;
          $this->sc_force_zero[] = 'cant_aux_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->nombre__before_qstr = $this->nombre_;
          $this->nombre_ = substr($this->Db->qstr($this->nombre_), 1, -1); 
          if ($this->nombre_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_ = "null"; 
              $NM_val_null[] = "nombre_";
          } 
          $this->refe__before_qstr = $this->refe_;
          $this->refe_ = substr($this->Db->qstr($this->refe_), 1, -1); 
          if ($this->refe_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->refe_ = "null"; 
              $NM_val_null[] = "refe_";
          } 
          $this->unidad__before_qstr = $this->unidad_;
          $this->unidad_ = substr($this->Db->qstr($this->unidad_), 1, -1); 
          if ($this->unidad_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->unidad_ = "null"; 
              $NM_val_null[] = "unidad_";
          } 
          $this->codigo_barra__before_qstr = $this->codigo_barra_;
          $this->codigo_barra_ = substr($this->Db->qstr($this->codigo_barra_), 1, -1); 
          if ($this->codigo_barra_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->codigo_barra_ = "null"; 
              $NM_val_null[] = "codigo_barra_";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_devolucion_venta_detalle_pack_ajax_response();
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
                  $SC_fields_update[] = "id_devolucion = $this->id_devolucion_, articulo = $this->articulo_, cant = $this->cant_, precio_venta = $this->precio_venta_, dscto_apli = $this->dscto_apli_, iva_valor = $this->iva_valor_, preciofinal = $this->preciofinal_, nombre = '$this->nombre_', refe = '$this->refe_', cant_vendida = $this->cant_vendida_, id_art_det_factura = $this->id_art_det_factura_, dsctosiniva = $this->dsctosiniva_, dscto_por_unidad = $this->dscto_por_unidad_, grupo_art = $this->grupo_art_, impo_valor = $this->impo_valor_, impo_valor2 = $this->impo_valor2_, basepor = $this->basepor_, utiva = $this->utiva_, gratis = $this->gratis_, ivaobs = $this->ivaobs_, incobs = $this->incobs_, otrobs = $this->otrobs_, pre_real = $this->pre_real_, codigo_barra = '$this->codigo_barra_'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_devolucion = $this->id_devolucion_, articulo = $this->articulo_, cant = $this->cant_, precio_venta = $this->precio_venta_, dscto_apli = $this->dscto_apli_, iva_valor = $this->iva_valor_, preciofinal = $this->preciofinal_, nombre = '$this->nombre_', refe = '$this->refe_', cant_vendida = $this->cant_vendida_, id_art_det_factura = $this->id_art_det_factura_, dsctosiniva = $this->dsctosiniva_, dscto_por_unidad = $this->dscto_por_unidad_, grupo_art = $this->grupo_art_, impo_valor = $this->impo_valor_, impo_valor2 = $this->impo_valor2_, basepor = $this->basepor_, utiva = $this->utiva_, gratis = $this->gratis_, ivaobs = $this->ivaobs_, incobs = $this->incobs_, otrobs = $this->otrobs_, pre_real = $this->pre_real_, codigo_barra = '$this->codigo_barra_'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_devolucion = $this->id_devolucion_, articulo = $this->articulo_, cant = $this->cant_, precio_venta = $this->precio_venta_, dscto_apli = $this->dscto_apli_, iva_valor = $this->iva_valor_, preciofinal = $this->preciofinal_, nombre = '$this->nombre_', refe = '$this->refe_', cant_vendida = $this->cant_vendida_, id_art_det_factura = $this->id_art_det_factura_, dsctosiniva = $this->dsctosiniva_, dscto_por_unidad = $this->dscto_por_unidad_, grupo_art = $this->grupo_art_, impo_valor = $this->impo_valor_, impo_valor2 = $this->impo_valor2_, basepor = $this->basepor_, utiva = $this->utiva_, gratis = $this->gratis_, ivaobs = $this->ivaobs_, incobs = $this->incobs_, otrobs = $this->otrobs_, pre_real = $this->pre_real_, codigo_barra = '$this->codigo_barra_'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_devolucion = $this->id_devolucion_, articulo = $this->articulo_, cant = $this->cant_, precio_venta = $this->precio_venta_, dscto_apli = $this->dscto_apli_, iva_valor = $this->iva_valor_, preciofinal = $this->preciofinal_, nombre = '$this->nombre_', refe = '$this->refe_', cant_vendida = $this->cant_vendida_, id_art_det_factura = $this->id_art_det_factura_, dsctosiniva = $this->dsctosiniva_, dscto_por_unidad = $this->dscto_por_unidad_, grupo_art = $this->grupo_art_, impo_valor = $this->impo_valor_, impo_valor2 = $this->impo_valor2_, basepor = $this->basepor_, utiva = $this->utiva_, gratis = $this->gratis_, ivaobs = $this->ivaobs_, incobs = $this->incobs_, otrobs = $this->otrobs_, pre_real = $this->pre_real_, codigo_barra = '$this->codigo_barra_'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_devolucion = $this->id_devolucion_, articulo = $this->articulo_, cant = $this->cant_, precio_venta = $this->precio_venta_, dscto_apli = $this->dscto_apli_, iva_valor = $this->iva_valor_, preciofinal = $this->preciofinal_, nombre = '$this->nombre_', refe = '$this->refe_', cant_vendida = $this->cant_vendida_, id_art_det_factura = $this->id_art_det_factura_, dsctosiniva = $this->dsctosiniva_, dscto_por_unidad = $this->dscto_por_unidad_, grupo_art = $this->grupo_art_, impo_valor = $this->impo_valor_, impo_valor2 = $this->impo_valor2_, basepor = $this->basepor_, utiva = $this->utiva_, gratis = $this->gratis_, ivaobs = $this->ivaobs_, incobs = $this->incobs_, otrobs = $this->otrobs_, pre_real = $this->pre_real_, codigo_barra = '$this->codigo_barra_'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_devolucion = $this->id_devolucion_, articulo = $this->articulo_, cant = $this->cant_, precio_venta = $this->precio_venta_, dscto_apli = $this->dscto_apli_, iva_valor = $this->iva_valor_, preciofinal = $this->preciofinal_, nombre = '$this->nombre_', refe = '$this->refe_', cant_vendida = $this->cant_vendida_, id_art_det_factura = $this->id_art_det_factura_, dsctosiniva = $this->dsctosiniva_, dscto_por_unidad = $this->dscto_por_unidad_, grupo_art = $this->grupo_art_, impo_valor = $this->impo_valor_, impo_valor2 = $this->impo_valor2_, basepor = $this->basepor_, utiva = $this->utiva_, gratis = $this->gratis_, ivaobs = $this->ivaobs_, incobs = $this->incobs_, otrobs = $this->otrobs_, pre_real = $this->pre_real_, codigo_barra = '$this->codigo_barra_'"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_devolucion = $this->id_devolucion_, articulo = $this->articulo_, cant = $this->cant_, precio_venta = $this->precio_venta_, dscto_apli = $this->dscto_apli_, iva_valor = $this->iva_valor_, preciofinal = $this->preciofinal_, nombre = '$this->nombre_', refe = '$this->refe_', cant_vendida = $this->cant_vendida_, id_art_det_factura = $this->id_art_det_factura_, dsctosiniva = $this->dsctosiniva_, dscto_por_unidad = $this->dscto_por_unidad_, grupo_art = $this->grupo_art_, impo_valor = $this->impo_valor_, impo_valor2 = $this->impo_valor2_, basepor = $this->basepor_, utiva = $this->utiva_, gratis = $this->gratis_, ivaobs = $this->ivaobs_, incobs = $this->incobs_, otrobs = $this->otrobs_, pre_real = $this->pre_real_, codigo_barra = '$this->codigo_barra_'"; 
              } 
              if (isset($NM_val_form['costo_pro_']) && $NM_val_form['costo_pro_'] != $this->nmgp_dados_select['costo_pro_']) 
              { 
                  $SC_fields_update[] = "costo_pro = $this->costo_pro_"; 
              } 
              if (isset($NM_val_form['tipovta_']) && $NM_val_form['tipovta_'] != $this->nmgp_dados_select['tipovta_']) 
              { 
                  $SC_fields_update[] = "tipovta = $this->tipovta_"; 
              } 
              if (isset($NM_val_form['costo_proniif_']) && $NM_val_form['costo_proniif_'] != $this->nmgp_dados_select['costo_proniif_']) 
              { 
                  $SC_fields_update[] = "costo_proniif = $this->costo_proniif_"; 
              } 
              if (isset($NM_val_form['unidad_']) && $NM_val_form['unidad_'] != $this->nmgp_dados_select['unidad_']) 
              { 
                  $SC_fields_update[] = "unidad = '$this->unidad_'"; 
              } 
              if (isset($NM_val_form['cant_aux_']) && $NM_val_form['cant_aux_'] != $this->nmgp_dados_select['cant_aux_']) 
              { 
                  $SC_fields_update[] = "cant_aux = $this->cant_aux_"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id = $this->id_ ";  
              }  
              else  
              {
                  $comando .= " WHERE id = $this->id_ ";  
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
                                  form_devolucion_venta_detalle_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->nombre_ = $this->nombre__before_qstr;
              $this->refe_ = $this->refe__before_qstr;
              $this->unidad_ = $this->unidad__before_qstr;
              $this->codigo_barra_ = $this->codigo_barra__before_qstr;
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
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_devolucion_'])) { $this->id_devolucion_ = $NM_val_form['id_devolucion_']; }
              elseif (isset($this->id_devolucion_)) { $this->nm_limpa_alfa($this->id_devolucion_); }
              if     (isset($NM_val_form) && isset($NM_val_form['articulo_'])) { $this->articulo_ = $NM_val_form['articulo_']; }
              elseif (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cant_'])) { $this->cant_ = $NM_val_form['cant_']; }
              elseif (isset($this->cant_)) { $this->nm_limpa_alfa($this->cant_); }
              if     (isset($NM_val_form) && isset($NM_val_form['precio_venta_'])) { $this->precio_venta_ = $NM_val_form['precio_venta_']; }
              elseif (isset($this->precio_venta_)) { $this->nm_limpa_alfa($this->precio_venta_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dscto_apli_'])) { $this->dscto_apli_ = $NM_val_form['dscto_apli_']; }
              elseif (isset($this->dscto_apli_)) { $this->nm_limpa_alfa($this->dscto_apli_); }
              if     (isset($NM_val_form) && isset($NM_val_form['iva_valor_'])) { $this->iva_valor_ = $NM_val_form['iva_valor_']; }
              elseif (isset($this->iva_valor_)) { $this->nm_limpa_alfa($this->iva_valor_); }
              if     (isset($NM_val_form) && isset($NM_val_form['preciofinal_'])) { $this->preciofinal_ = $NM_val_form['preciofinal_']; }
              elseif (isset($this->preciofinal_)) { $this->nm_limpa_alfa($this->preciofinal_); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_'])) { $this->nombre_ = $NM_val_form['nombre_']; }
              elseif (isset($this->nombre_)) { $this->nm_limpa_alfa($this->nombre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['refe_'])) { $this->refe_ = $NM_val_form['refe_']; }
              elseif (isset($this->refe_)) { $this->nm_limpa_alfa($this->refe_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cant_vendida_'])) { $this->cant_vendida_ = $NM_val_form['cant_vendida_']; }
              elseif (isset($this->cant_vendida_)) { $this->nm_limpa_alfa($this->cant_vendida_); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_art_det_factura_'])) { $this->id_art_det_factura_ = $NM_val_form['id_art_det_factura_']; }
              elseif (isset($this->id_art_det_factura_)) { $this->nm_limpa_alfa($this->id_art_det_factura_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dsctosiniva_'])) { $this->dsctosiniva_ = $NM_val_form['dsctosiniva_']; }
              elseif (isset($this->dsctosiniva_)) { $this->nm_limpa_alfa($this->dsctosiniva_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dscto_por_unidad_'])) { $this->dscto_por_unidad_ = $NM_val_form['dscto_por_unidad_']; }
              elseif (isset($this->dscto_por_unidad_)) { $this->nm_limpa_alfa($this->dscto_por_unidad_); }
              if     (isset($NM_val_form) && isset($NM_val_form['grupo_art_'])) { $this->grupo_art_ = $NM_val_form['grupo_art_']; }
              elseif (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
              if     (isset($NM_val_form) && isset($NM_val_form['impo_valor_'])) { $this->impo_valor_ = $NM_val_form['impo_valor_']; }
              elseif (isset($this->impo_valor_)) { $this->nm_limpa_alfa($this->impo_valor_); }
              if     (isset($NM_val_form) && isset($NM_val_form['impo_valor2_'])) { $this->impo_valor2_ = $NM_val_form['impo_valor2_']; }
              elseif (isset($this->impo_valor2_)) { $this->nm_limpa_alfa($this->impo_valor2_); }
              if     (isset($NM_val_form) && isset($NM_val_form['basepor_'])) { $this->basepor_ = $NM_val_form['basepor_']; }
              elseif (isset($this->basepor_)) { $this->nm_limpa_alfa($this->basepor_); }
              if     (isset($NM_val_form) && isset($NM_val_form['utiva_'])) { $this->utiva_ = $NM_val_form['utiva_']; }
              elseif (isset($this->utiva_)) { $this->nm_limpa_alfa($this->utiva_); }
              if     (isset($NM_val_form) && isset($NM_val_form['gratis_'])) { $this->gratis_ = $NM_val_form['gratis_']; }
              elseif (isset($this->gratis_)) { $this->nm_limpa_alfa($this->gratis_); }
              if     (isset($NM_val_form) && isset($NM_val_form['ivaobs_'])) { $this->ivaobs_ = $NM_val_form['ivaobs_']; }
              elseif (isset($this->ivaobs_)) { $this->nm_limpa_alfa($this->ivaobs_); }
              if     (isset($NM_val_form) && isset($NM_val_form['incobs_'])) { $this->incobs_ = $NM_val_form['incobs_']; }
              elseif (isset($this->incobs_)) { $this->nm_limpa_alfa($this->incobs_); }
              if     (isset($NM_val_form) && isset($NM_val_form['otrobs_'])) { $this->otrobs_ = $NM_val_form['otrobs_']; }
              elseif (isset($this->otrobs_)) { $this->nm_limpa_alfa($this->otrobs_); }
              if     (isset($NM_val_form) && isset($NM_val_form['pre_real_'])) { $this->pre_real_ = $NM_val_form['pre_real_']; }
              elseif (isset($this->pre_real_)) { $this->nm_limpa_alfa($this->pre_real_); }
              if     (isset($NM_val_form) && isset($NM_val_form['codigo_barra_'])) { $this->codigo_barra_ = $NM_val_form['codigo_barra_']; }
              elseif (isset($this->codigo_barra_)) { $this->nm_limpa_alfa($this->codigo_barra_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('refe_', 'nombre_', 'precio_venta_', 'cant_', 'dscto_apli_', 'iva_valor_', 'preciofinal_', 'articulo_', 'id_devolucion_', 'cant_vendida_', 'codigo_barra_', 'ser_', 'dsctosiniva_', 'dscto_por_unidad_', 'grupo_art_', 'impo_valor_', 'impo_valor2_', 'id_art_det_factura_', 'basepor_', 'utiva_', 'gratis_', 'ivaobs_', 'incobs_', 'otrobs_', 'pre_real_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['refe_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['nombre_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['precio_venta_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cant_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dscto_apli_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['iva_valor_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['preciofinal_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['articulo_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_devolucion_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cant_vendida_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['codigo_barra_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['ser_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dsctosiniva_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dscto_por_unidad_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['grupo_art_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['impo_valor_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['impo_valor2_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_art_det_factura_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['basepor_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['utiva_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['gratis_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['ivaobs_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['incobs_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['otrobs_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['pre_real_' . $this->nmgp_refresh_row] = 'on';


                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['decimal_db'] == ",") 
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
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES ($this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra) VALUES (" . $NM_seq_auto . "$this->id_devolucion_, $this->articulo_, $this->cant_, $this->precio_venta_, $this->dscto_apli_, $this->iva_valor_, $this->preciofinal_, '$this->nombre_', '$this->refe_', $this->costo_pro_, $this->tipovta_, $this->cant_vendida_, $this->id_art_det_factura_, $this->costo_proniif_, $this->dsctosiniva_, $this->dscto_por_unidad_, $this->grupo_art_, $this->impo_valor_, $this->impo_valor2_, $this->basepor_, $this->utiva_, $this->gratis_, $this->ivaobs_, $this->incobs_, $this->otrobs_, $this->pre_real_, '$this->unidad_', $this->cant_aux_, '$this->codigo_barra_')"; 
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
                              form_devolucion_venta_detalle_pack_ajax_response();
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
                          form_devolucion_venta_detalle_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_ =  $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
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
                  $this->id_ = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->nombre_ = $this->nombre__before_qstr;
              $this->refe_ = $this->refe__before_qstr;
              $this->unidad_ = $this->unidad__before_qstr;
              $this->codigo_barra_ = $this->codigo_barra__before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->nombre_ = $this->nombre__before_qstr;
              $this->refe_ = $this->refe__before_qstr;
              $this->unidad_ = $this->unidad__before_qstr;
              $this->codigo_barra_ = $this->codigo_barra__before_qstr;
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['refe_'] = $this->refe_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['nombre_'] = $this->nombre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['precio_venta_'] = $this->precio_venta_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['cant_'] = $this->cant_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['dscto_apli_'] = $this->dscto_apli_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['iva_valor_'] = $this->iva_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['preciofinal_'] = $this->preciofinal_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['articulo_'] = $this->articulo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['id_devolucion_'] = $this->id_devolucion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['cant_vendida_'] = $this->cant_vendida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['codigo_barra_'] = $this->codigo_barra_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['dsctosiniva_'] = $this->dsctosiniva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['dscto_por_unidad_'] = $this->dscto_por_unidad_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['grupo_art_'] = $this->grupo_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['impo_valor_'] = $this->impo_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['impo_valor2_'] = $this->impo_valor2_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['id_art_det_factura_'] = $this->id_art_det_factura_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['basepor_'] = $this->basepor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['utiva_'] = $this->utiva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['gratis_'] = $this->gratis_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['ivaobs_'] = $this->ivaobs_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['incobs_'] = $this->incobs_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['otrobs_'] = $this->otrobs_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert]['pre_real_'] = $this->pre_real_;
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
              if (isset($this->id_devolucion_)) { $this->nm_limpa_alfa($this->id_devolucion_); }
              if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
              if (isset($this->cant_)) { $this->nm_limpa_alfa($this->cant_); }
              if (isset($this->precio_venta_)) { $this->nm_limpa_alfa($this->precio_venta_); }
              if (isset($this->dscto_apli_)) { $this->nm_limpa_alfa($this->dscto_apli_); }
              if (isset($this->iva_valor_)) { $this->nm_limpa_alfa($this->iva_valor_); }
              if (isset($this->preciofinal_)) { $this->nm_limpa_alfa($this->preciofinal_); }
              if (isset($this->nombre_)) { $this->nm_limpa_alfa($this->nombre_); }
              if (isset($this->refe_)) { $this->nm_limpa_alfa($this->refe_); }
              if (isset($this->cant_vendida_)) { $this->nm_limpa_alfa($this->cant_vendida_); }
              if (isset($this->id_art_det_factura_)) { $this->nm_limpa_alfa($this->id_art_det_factura_); }
              if (isset($this->dsctosiniva_)) { $this->nm_limpa_alfa($this->dsctosiniva_); }
              if (isset($this->dscto_por_unidad_)) { $this->nm_limpa_alfa($this->dscto_por_unidad_); }
              if (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
              if (isset($this->impo_valor_)) { $this->nm_limpa_alfa($this->impo_valor_); }
              if (isset($this->impo_valor2_)) { $this->nm_limpa_alfa($this->impo_valor2_); }
              if (isset($this->basepor_)) { $this->nm_limpa_alfa($this->basepor_); }
              if (isset($this->utiva_)) { $this->nm_limpa_alfa($this->utiva_); }
              if (isset($this->gratis_)) { $this->nm_limpa_alfa($this->gratis_); }
              if (isset($this->ivaobs_)) { $this->nm_limpa_alfa($this->ivaobs_); }
              if (isset($this->incobs_)) { $this->nm_limpa_alfa($this->incobs_); }
              if (isset($this->otrobs_)) { $this->nm_limpa_alfa($this->otrobs_); }
              if (isset($this->pre_real_)) { $this->nm_limpa_alfa($this->pre_real_); }
              if (isset($this->codigo_barra_)) { $this->nm_limpa_alfa($this->codigo_barra_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

                  $tmpLabel_refe_ = $this->refe_;
                  $this->NM_ajax_info['fldList']['refe_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['refe_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->refe_)));
                  $this->NM_ajax_info['fldList']['refe_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_refe_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['refe_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['refe_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['refe_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['refe_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_nombre_ = $this->nombre_;
                  $this->NM_ajax_info['fldList']['nombre_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['nombre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->nombre_)));
                  $this->NM_ajax_info['fldList']['nombre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_nombre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['nombre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['nombre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['nombre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['nombre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_precio_venta_ = $this->precio_venta_;
                  $this->NM_ajax_info['fldList']['precio_venta_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['precio_venta_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->precio_venta_)));
                  $this->NM_ajax_info['fldList']['precio_venta_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_precio_venta_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['precio_venta_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['precio_venta_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['precio_venta_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['precio_venta_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['cant_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['cant_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cant_)));
                  $this->NM_ajax_info['fldList']['cant_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cant_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cant_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cant_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cant_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cant_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_dscto_apli_ = $this->dscto_apli_;
                  $this->NM_ajax_info['fldList']['dscto_apli_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['dscto_apli_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->dscto_apli_)));
                  $this->NM_ajax_info['fldList']['dscto_apli_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_dscto_apli_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dscto_apli_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dscto_apli_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dscto_apli_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dscto_apli_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_iva_valor_ = $this->iva_valor_;
                  $this->NM_ajax_info['fldList']['iva_valor_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['iva_valor_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->iva_valor_)));
                  $this->NM_ajax_info['fldList']['iva_valor_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_iva_valor_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['iva_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['iva_valor_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['iva_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['iva_valor_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_preciofinal_ = $this->preciofinal_;
                  $this->NM_ajax_info['fldList']['preciofinal_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['preciofinal_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->preciofinal_)));
                  $this->NM_ajax_info['fldList']['preciofinal_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_preciofinal_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['preciofinal_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['preciofinal_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['preciofinal_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['preciofinal_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['articulo_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['articulo_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->articulo_)));
                  $this->NM_ajax_info['fldList']['articulo_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_articulo_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['articulo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['articulo_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['articulo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['articulo_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_devolucion_)));
                  $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_devolucion_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_devolucion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_devolucion_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_devolucion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_devolucion_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_cant_vendida_ = $this->cant_vendida_;
                  $this->NM_ajax_info['fldList']['cant_vendida_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['cant_vendida_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cant_vendida_)));
                  $this->NM_ajax_info['fldList']['cant_vendida_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cant_vendida_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cant_vendida_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cant_vendida_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cant_vendida_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cant_vendida_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_codigo_barra_ = $this->codigo_barra_;
                  $this->NM_ajax_info['fldList']['codigo_barra_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['codigo_barra_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->codigo_barra_)));
                  $this->NM_ajax_info['fldList']['codigo_barra_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_codigo_barra_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codigo_barra_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codigo_barra_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codigo_barra_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codigo_barra_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png"))
          { 
              $ser_ = "&nbsp;" ;  
          } 
          else 
          { 
              $ser_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_barr_devueltos_edit . "', '$this->nm_location', 'ingdevolucion*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]['id_devolucion_'] . "*scoutingreart*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_form'][$sc_seq_vert]['articulo_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_cod_barr_devueltos')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $ser_ . "</font></a>";
                  $this->NM_ajax_info['fldList']['ser_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
                  $this->NM_ajax_info['fldList']['ser_' . $this->nmgp_refresh_row]['imgHtml'] = $sTmpImgHtml;
                  $this->NM_ajax_info['fldList']['ser_' . $this->nmgp_refresh_row]['valList'] = array();
                  $this->NM_ajax_info['fldList']['ser_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_ser_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ser_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ser_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ser_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ser_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['dsctosiniva_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['dsctosiniva_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->dsctosiniva_)));
                  $this->NM_ajax_info['fldList']['dsctosiniva_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_dsctosiniva_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dsctosiniva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dsctosiniva_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dsctosiniva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dsctosiniva_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['dscto_por_unidad_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['dscto_por_unidad_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->dscto_por_unidad_)));
                  $this->NM_ajax_info['fldList']['dscto_por_unidad_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_dscto_por_unidad_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dscto_por_unidad_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dscto_por_unidad_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dscto_por_unidad_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dscto_por_unidad_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['grupo_art_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['grupo_art_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->grupo_art_)));
                  $this->NM_ajax_info['fldList']['grupo_art_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_grupo_art_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['grupo_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['grupo_art_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['grupo_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['grupo_art_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_impo_valor_ = $this->impo_valor_;
                  $this->NM_ajax_info['fldList']['impo_valor_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['impo_valor_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->impo_valor_)));
                  $this->NM_ajax_info['fldList']['impo_valor_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_impo_valor_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['impo_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['impo_valor_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['impo_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['impo_valor_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_impo_valor2_ = $this->impo_valor2_;
                  $this->NM_ajax_info['fldList']['impo_valor2_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['impo_valor2_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->impo_valor2_)));
                  $this->NM_ajax_info['fldList']['impo_valor2_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_impo_valor2_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['impo_valor2_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['impo_valor2_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['impo_valor2_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['impo_valor2_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['id_art_det_factura_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['id_art_det_factura_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_art_det_factura_)));
                  $this->NM_ajax_info['fldList']['id_art_det_factura_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_art_det_factura_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_art_det_factura_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_art_det_factura_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_art_det_factura_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_art_det_factura_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['basepor_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['basepor_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->basepor_)));
                  $this->NM_ajax_info['fldList']['basepor_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_basepor_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['basepor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['basepor_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['basepor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['basepor_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['utiva_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['utiva_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->utiva_)));
                  $this->NM_ajax_info['fldList']['utiva_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_utiva_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['utiva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['utiva_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['utiva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['utiva_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['gratis_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['gratis_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->gratis_)));
                  $this->NM_ajax_info['fldList']['gratis_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_gratis_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['gratis_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['gratis_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['gratis_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['gratis_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['ivaobs_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['ivaobs_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->ivaobs_)));
                  $this->NM_ajax_info['fldList']['ivaobs_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_ivaobs_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ivaobs_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ivaobs_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ivaobs_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ivaobs_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['incobs_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['incobs_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->incobs_)));
                  $this->NM_ajax_info['fldList']['incobs_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_incobs_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['incobs_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['incobs_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['incobs_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['incobs_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['otrobs_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['otrobs_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->otrobs_)));
                  $this->NM_ajax_info['fldList']['otrobs_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_otrobs_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['otrobs_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['otrobs_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['otrobs_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['otrobs_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['pre_real_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['pre_real_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->pre_real_)));
                  $this->NM_ajax_info['fldList']['pre_real_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_pre_real_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['pre_real_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['pre_real_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['pre_real_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['pre_real_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_id_ = $this->id_;
                  $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_)));
                  $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row] = "on";
                      }
                  }


                  $this->nm_tira_formatacao();

                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_ = substr($this->Db->qstr($this->id_), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id_ "); 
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
                          form_devolucion_venta_detalle_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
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
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['decimal_db'] == ",")
        {
           $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_devolucion_ = $this->id_devolucion_;
}
  
$this->calculo_maestro();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_devolucion_ != $this->id_devolucion_ || (isset($bFlagRead_id_devolucion_) && $bFlagRead_id_devolucion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['id_devolucion_' . $this->nmgp_refresh_row]['valList'] = array($this->id_devolucion_);
        $this->NM_ajax_changed['id_devolucion_'] = true;
    }
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['parms'] = "id_?#?$this->id_?@?"; 
      }
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_ = null === $this->id_ ? null : substr($this->Db->qstr($this->id_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_devolucion_venta_detalle']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_devolucion_venta_detalle = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter'] . ")";
          }
      }
      $sc_where = "";
      if ('' != $sc_where_filter)
      {
          $sc_where = (isset($sc_where) && '' != $sc_where) ? $sc_where . ' and (' . $sc_where_filter . ')' : ' where ' . $sc_where_filter;
      }
      if (((isset($this->NM_ajax_opcao) && 'backup_line' == $this->NM_ajax_opcao) || (isset($this->NM_btn_navega) && 'N' == $this->NM_btn_navega)) && !$this->has_where_params && 'novo' != $this->nmgp_opcao)
      {
          $aNewWhereCond = array();
          if (null != $this->id_)
          {
              $aNewWhereCond[] = "id = " . $this->id_;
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_devolucion_venta_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] = $qt_geral_reg_form_devolucion_venta_detalle;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = 0; 
          } 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id < $this->id_ "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id < $this->id_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id < $this->id_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id < $this->id_ "; 
              }
              else  
              {
                  $Key_Where = "id < $this->id_ "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_devolucion_venta_detalle = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_devolucion_venta_detalle) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] > $qt_geral_reg_form_devolucion_venta_detalle)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = $qt_geral_reg_form_devolucion_venta_detalle - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = ($qt_geral_reg_form_devolucion_venta_detalle + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_I_E'] = 0; 
      }
      $Cmps_ord_def = array();
      $Cmps_ord_def[] = "refe";
      $Cmps_ord_def[] = "nombre";
      $Cmps_ord_def[] = "precio_venta";
      $Cmps_ord_def[] = "cant";
      $Cmps_ord_def[] = "dscto_apli";
      $Cmps_ord_def[] = "iva_valor";
      $Cmps_ord_def[] = "preciofinal";
      $Cmps_ord_def[] = "articulo";
      $Cmps_ord_def[] = "id_devolucion";
      $Cmps_ord_def[] = "cant_vendida";
      $Cmps_ord_def[] = "dsctosiniva";
      $Cmps_ord_def[] = "dscto_por_unidad";
      $Cmps_ord_def[] = "grupo_art";
      $Cmps_ord_def[] = "impo_valor";
      $Cmps_ord_def[] = "impo_valor2";
      $Cmps_ord_def[] = "id_art_det_factura";
      $Cmps_ord_def[] = "basepor";
      $Cmps_ord_def[] = "utiva";
      $Cmps_ord_def[] = "gratis";
      $Cmps_ord_def[] = "ivaobs";
      $Cmps_ord_def[] = "incobs";
      $Cmps_ord_def[] = "otrobs";
      $Cmps_ord_def[] = "pre_real";
      $sc_order_by  = "";
      $sc_order_by = "id";
      $sc_order_by = str_replace("order by ", "", $sc_order_by);
      $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
      if (!empty($sc_order_by))
      {
          $sc_order_by = " order by $sc_order_by "; 
      }
      if ($this->nmgp_opcao == "ordem" && in_array($this->nmgp_ordem, $Cmps_ord_def)) 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id, id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, id_devolucion, articulo, cant, precio_venta, dscto_apli, iva_valor, preciofinal, nombre, refe, costo_pro, tipovta, cant_vendida, id_art_det_factura, costo_proniif, dsctosiniva, dscto_por_unidad, grupo_art, impo_valor, impo_valor2, basepor, utiva, gratis, ivaobs, incobs, otrobs, pre_real, unidad, cant_aux, codigo_barra from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start']) ;  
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
          if ($rs->EOF && !$this->proc_fast_search && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter'])) 
          { 
              $this->nm_flag_saida_novo = "S"; 
              $this->nmgp_opcao = "novo"; 
              $this->sc_evento  = "novo"; 
              if ($this->aba_iframe)
              {
                  $this->nmgp_botoes['exit'] = 'off';
              }
          } 
          if ($rs->EOF && $this->nmgp_botoes['new'] != "on" && !$this->proc_fast_search)
          {
              $this->nmgp_form_empty = true;
          }
          if ($rs->EOF)
          {
              $sc_seq_vert = 0; 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter'] = true;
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
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
              $this->nm_proc_onload(false);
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_'] = $this->id_;
              $this->id_devolucion_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_devolucion_'] = $this->id_devolucion_;
              $this->articulo_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['articulo_'] = $this->articulo_;
              $this->cant_ = trim($rs->fields[3]) ; 
              $this->nmgp_dados_select['cant_'] = $this->cant_;
              $this->precio_venta_ = trim($rs->fields[4]) ; 
              $this->nmgp_dados_select['precio_venta_'] = $this->precio_venta_;
              $this->dscto_apli_ = trim($rs->fields[5]) ; 
              $this->nmgp_dados_select['dscto_apli_'] = $this->dscto_apli_;
              $this->iva_valor_ = trim($rs->fields[6]) ; 
              $this->nmgp_dados_select['iva_valor_'] = $this->iva_valor_;
              $this->preciofinal_ = trim($rs->fields[7]) ; 
              $this->nmgp_dados_select['preciofinal_'] = $this->preciofinal_;
              $this->nombre_ = $rs->fields[8] ; 
              $this->nmgp_dados_select['nombre_'] = $this->nombre_;
              $this->refe_ = $rs->fields[9] ; 
              $this->nmgp_dados_select['refe_'] = $this->refe_;
              $this->costo_pro_ = trim($rs->fields[10]) ; 
              $this->nmgp_dados_select['costo_pro_'] = $this->costo_pro_;
              $this->tipovta_ = $rs->fields[11] ; 
              $this->nmgp_dados_select['tipovta_'] = $this->tipovta_;
              $this->cant_vendida_ = trim($rs->fields[12]) ; 
              $this->nmgp_dados_select['cant_vendida_'] = $this->cant_vendida_;
              $this->id_art_det_factura_ = $rs->fields[13] ; 
              $this->nmgp_dados_select['id_art_det_factura_'] = $this->id_art_det_factura_;
              $this->costo_proniif_ = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['costo_proniif_'] = $this->costo_proniif_;
              $this->dsctosiniva_ = trim($rs->fields[15]) ; 
              $this->nmgp_dados_select['dsctosiniva_'] = $this->dsctosiniva_;
              $this->dscto_por_unidad_ = trim($rs->fields[16]) ; 
              $this->nmgp_dados_select['dscto_por_unidad_'] = $this->dscto_por_unidad_;
              $this->grupo_art_ = $rs->fields[17] ; 
              $this->nmgp_dados_select['grupo_art_'] = $this->grupo_art_;
              $this->impo_valor_ = trim($rs->fields[18]) ; 
              $this->nmgp_dados_select['impo_valor_'] = $this->impo_valor_;
              $this->impo_valor2_ = trim($rs->fields[19]) ; 
              $this->nmgp_dados_select['impo_valor2_'] = $this->impo_valor2_;
              $this->basepor_ = trim($rs->fields[20]) ; 
              $this->nmgp_dados_select['basepor_'] = $this->basepor_;
              $this->utiva_ = trim($rs->fields[21]) ; 
              $this->nmgp_dados_select['utiva_'] = $this->utiva_;
              $this->gratis_ = $rs->fields[22] ; 
              $this->nmgp_dados_select['gratis_'] = $this->gratis_;
              $this->ivaobs_ = trim($rs->fields[23]) ; 
              $this->nmgp_dados_select['ivaobs_'] = $this->ivaobs_;
              $this->incobs_ = trim($rs->fields[24]) ; 
              $this->nmgp_dados_select['incobs_'] = $this->incobs_;
              $this->otrobs_ = trim($rs->fields[25]) ; 
              $this->nmgp_dados_select['otrobs_'] = $this->otrobs_;
              $this->pre_real_ = trim($rs->fields[26]) ; 
              $this->nmgp_dados_select['pre_real_'] = $this->pre_real_;
              $this->unidad_ = $rs->fields[27] ; 
              $this->nmgp_dados_select['unidad_'] = $this->unidad_;
              $this->cant_aux_ = trim($rs->fields[28]) ; 
              $this->nmgp_dados_select['cant_aux_'] = $this->cant_aux_;
              $this->codigo_barra_ = $rs->fields[29] ; 
              $this->nmgp_dados_select['codigo_barra_'] = $this->codigo_barra_;
              $this->ser_ = isset($GLOBALS['ser_' . $sc_seq_vert]) ? $GLOBALS['ser_' . $sc_seq_vert] : '';
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_ = (string)$this->id_; 
              $this->id_devolucion_ = (string)$this->id_devolucion_; 
              $this->articulo_ = (string)$this->articulo_; 
              $this->cant_ = (strpos(strtolower($this->cant_), "e")) ? (float)$this->cant_ : $this->cant_; 
              $this->cant_ = (string)$this->cant_; 
              $this->precio_venta_ = (strpos(strtolower($this->precio_venta_), "e")) ? (float)$this->precio_venta_ : $this->precio_venta_; 
              $this->precio_venta_ = (string)$this->precio_venta_; 
              $this->dscto_apli_ = (strpos(strtolower($this->dscto_apli_), "e")) ? (float)$this->dscto_apli_ : $this->dscto_apli_; 
              $this->dscto_apli_ = (string)$this->dscto_apli_; 
              $this->iva_valor_ = (strpos(strtolower($this->iva_valor_), "e")) ? (float)$this->iva_valor_ : $this->iva_valor_; 
              $this->iva_valor_ = (string)$this->iva_valor_; 
              $this->preciofinal_ = (strpos(strtolower($this->preciofinal_), "e")) ? (float)$this->preciofinal_ : $this->preciofinal_; 
              $this->preciofinal_ = (string)$this->preciofinal_; 
              $this->costo_pro_ = (strpos(strtolower($this->costo_pro_), "e")) ? (float)$this->costo_pro_ : $this->costo_pro_; 
              $this->costo_pro_ = (string)$this->costo_pro_; 
              $this->tipovta_ = (string)$this->tipovta_; 
              $this->cant_vendida_ = (strpos(strtolower($this->cant_vendida_), "e")) ? (float)$this->cant_vendida_ : $this->cant_vendida_; 
              $this->cant_vendida_ = (string)$this->cant_vendida_; 
              $this->id_art_det_factura_ = (string)$this->id_art_det_factura_; 
              $this->costo_proniif_ = (strpos(strtolower($this->costo_proniif_), "e")) ? (float)$this->costo_proniif_ : $this->costo_proniif_; 
              $this->costo_proniif_ = (string)$this->costo_proniif_; 
              $this->dsctosiniva_ = (strpos(strtolower($this->dsctosiniva_), "e")) ? (float)$this->dsctosiniva_ : $this->dsctosiniva_; 
              $this->dsctosiniva_ = (string)$this->dsctosiniva_; 
              $this->dscto_por_unidad_ = (strpos(strtolower($this->dscto_por_unidad_), "e")) ? (float)$this->dscto_por_unidad_ : $this->dscto_por_unidad_; 
              $this->dscto_por_unidad_ = (string)$this->dscto_por_unidad_; 
              $this->grupo_art_ = (string)$this->grupo_art_; 
              $this->impo_valor_ = (strpos(strtolower($this->impo_valor_), "e")) ? (float)$this->impo_valor_ : $this->impo_valor_; 
              $this->impo_valor_ = (string)$this->impo_valor_; 
              $this->impo_valor2_ = (strpos(strtolower($this->impo_valor2_), "e")) ? (float)$this->impo_valor2_ : $this->impo_valor2_; 
              $this->impo_valor2_ = (string)$this->impo_valor2_; 
              $this->basepor_ = (strpos(strtolower($this->basepor_), "e")) ? (float)$this->basepor_ : $this->basepor_; 
              $this->basepor_ = (string)$this->basepor_; 
              $this->utiva_ = (strpos(strtolower($this->utiva_), "e")) ? (float)$this->utiva_ : $this->utiva_; 
              $this->utiva_ = (string)$this->utiva_; 
              $this->gratis_ = (string)$this->gratis_; 
              $this->ivaobs_ = (strpos(strtolower($this->ivaobs_), "e")) ? (float)$this->ivaobs_ : $this->ivaobs_; 
              $this->ivaobs_ = (string)$this->ivaobs_; 
              $this->incobs_ = (strpos(strtolower($this->incobs_), "e")) ? (float)$this->incobs_ : $this->incobs_; 
              $this->incobs_ = (string)$this->incobs_; 
              $this->otrobs_ = (strpos(strtolower($this->otrobs_), "e")) ? (float)$this->otrobs_ : $this->otrobs_; 
              $this->otrobs_ = (string)$this->otrobs_; 
              $this->pre_real_ = (strpos(strtolower($this->pre_real_), "e")) ? (float)$this->pre_real_ : $this->pre_real_; 
              $this->pre_real_ = (string)$this->pre_real_; 
              $this->cant_aux_ = (strpos(strtolower($this->cant_aux_), "e")) ? (float)$this->cant_aux_ : $this->cant_aux_; 
              $this->cant_aux_ = (string)$this->cant_aux_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['parms'] = "id_?#?$this->id_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['refe_'] =  $this->refe_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['nombre_'] =  $this->nombre_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['precio_venta_'] =  $this->precio_venta_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_'] =  $this->cant_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_apli_'] =  $this->dscto_apli_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['iva_valor_'] =  $this->iva_valor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['preciofinal_'] =  $this->preciofinal_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_devolucion_'] =  $this->id_devolucion_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_vendida_'] =  $this->cant_vendida_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['codigo_barra_'] =  $this->codigo_barra_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ser_'] =  $this->ser_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dsctosiniva_'] =  $this->dsctosiniva_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_por_unidad_'] =  $this->dscto_por_unidad_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['grupo_art_'] =  $this->grupo_art_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor_'] =  $this->impo_valor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor2_'] =  $this->impo_valor2_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_art_det_factura_'] =  $this->id_art_det_factura_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['basepor_'] =  $this->basepor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['utiva_'] =  $this->utiva_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['gratis_'] =  $this->gratis_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ivaobs_'] =  $this->ivaobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['incobs_'] =  $this->incobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['otrobs_'] =  $this->otrobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['pre_real_'] =  $this->pre_real_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_pro_'] =  $this->costo_pro_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['tipovta_'] =  $this->tipovta_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_proniif_'] =  $this->costo_proniif_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['unidad_'] =  $this->unidad_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_aux_'] =  $this->cant_aux_; 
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
          ksort ($this->form_vert_form_devolucion_venta_detalle); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] < (($qt_geral_reg_form_devolucion_venta_detalle + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opcao'] = '';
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
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['embutida_multi']) 
          { 
          } 
          else 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->id_devolucion_ = "";  
              $this->articulo_ = "";  
              $this->cant_ = "";  
              $this->precio_venta_ = "";  
              $this->dscto_apli_ = "";  
              $this->iva_valor_ = "";  
              $this->preciofinal_ = "";  
              $this->nombre_ = "";  
              $this->refe_ = "";  
              $this->cant_vendida_ = "";  
              $this->id_art_det_factura_ = "";  
              $this->dsctosiniva_ = "";  
              $this->dscto_por_unidad_ = "";  
              $this->grupo_art_ = "";  
              $this->impo_valor_ = "";  
              $this->impo_valor2_ = "";  
              $this->basepor_ = "";  
              $this->utiva_ = "";  
              $this->gratis_ = "";  
              $this->ivaobs_ = "";  
              $this->incobs_ = "";  
              $this->otrobs_ = "";  
              $this->pre_real_ = "";  
              $this->codigo_barra_ = "";  
              $this->ser_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['refe_'] =  $this->refe_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['nombre_'] =  $this->nombre_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['precio_venta_'] =  $this->precio_venta_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_'] =  $this->cant_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_apli_'] =  $this->dscto_apli_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['iva_valor_'] =  $this->iva_valor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['preciofinal_'] =  $this->preciofinal_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_devolucion_'] =  $this->id_devolucion_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_vendida_'] =  $this->cant_vendida_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['codigo_barra_'] =  $this->codigo_barra_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ser_'] =  $this->ser_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dsctosiniva_'] =  $this->dsctosiniva_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['dscto_por_unidad_'] =  $this->dscto_por_unidad_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['grupo_art_'] =  $this->grupo_art_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor_'] =  $this->impo_valor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['impo_valor2_'] =  $this->impo_valor2_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_art_det_factura_'] =  $this->id_art_det_factura_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['basepor_'] =  $this->basepor_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['utiva_'] =  $this->utiva_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['gratis_'] =  $this->gratis_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['ivaobs_'] =  $this->ivaobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['incobs_'] =  $this->incobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['otrobs_'] =  $this->otrobs_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['pre_real_'] =  $this->pre_real_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_pro_'] =  $this->costo_pro_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['tipovta_'] =  $this->tipovta_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['costo_proniif_'] =  $this->costo_proniif_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['unidad_'] =  $this->unidad_; 
             $this->form_vert_form_devolucion_venta_detalle[$sc_seq_vert]['cant_aux_'] =  $this->cant_aux_; 
              $sc_seq_vert++; 
          } 
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
              $this->nm_proc_onload(false);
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
       $this->SC_log_arr['keys']['id'] =  $this->id_;
   }
// 
   function NM_gera_log_old($sc_seq_vert) 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['id_devolucion']['0'] =  $nmgp_dados_select['id_devolucion_'];
           $this->SC_log_arr['fields']['articulo']['0'] =  $nmgp_dados_select['articulo_'];
           $this->SC_log_arr['fields']['cant']['0'] =  $nmgp_dados_select['cant_'];
           $this->SC_log_arr['fields']['precio_venta']['0'] =  $nmgp_dados_select['precio_venta_'];
           $this->SC_log_arr['fields']['dscto_apli']['0'] =  $nmgp_dados_select['dscto_apli_'];
           $this->SC_log_arr['fields']['iva_valor']['0'] =  $nmgp_dados_select['iva_valor_'];
           $this->SC_log_arr['fields']['preciofinal']['0'] =  $nmgp_dados_select['preciofinal_'];
           $this->SC_log_arr['fields']['nombre']['0'] =  $nmgp_dados_select['nombre_'];
           $this->SC_log_arr['fields']['refe']['0'] =  $nmgp_dados_select['refe_'];
           $this->SC_log_arr['fields']['costo_pro']['0'] =  $nmgp_dados_select['costo_pro_'];
           $this->SC_log_arr['fields']['tipovta']['0'] =  $nmgp_dados_select['tipovta_'];
           $this->SC_log_arr['fields']['cant_vendida']['0'] =  $nmgp_dados_select['cant_vendida_'];
           $this->SC_log_arr['fields']['id_art_det_factura']['0'] =  $nmgp_dados_select['id_art_det_factura_'];
           $this->SC_log_arr['fields']['costo_proniif']['0'] =  $nmgp_dados_select['costo_proniif_'];
           $this->SC_log_arr['fields']['dsctosiniva']['0'] =  $nmgp_dados_select['dsctosiniva_'];
           $this->SC_log_arr['fields']['dscto_por_unidad']['0'] =  $nmgp_dados_select['dscto_por_unidad_'];
           $this->SC_log_arr['fields']['grupo_art']['0'] =  $nmgp_dados_select['grupo_art_'];
           $this->SC_log_arr['fields']['impo_valor']['0'] =  $nmgp_dados_select['impo_valor_'];
           $this->SC_log_arr['fields']['impo_valor2']['0'] =  $nmgp_dados_select['impo_valor2_'];
           $this->SC_log_arr['fields']['basepor']['0'] =  $nmgp_dados_select['basepor_'];
           $this->SC_log_arr['fields']['utiva']['0'] =  $nmgp_dados_select['utiva_'];
           $this->SC_log_arr['fields']['gratis']['0'] =  $nmgp_dados_select['gratis_'];
           $this->SC_log_arr['fields']['ivaobs']['0'] =  $nmgp_dados_select['ivaobs_'];
           $this->SC_log_arr['fields']['incobs']['0'] =  $nmgp_dados_select['incobs_'];
           $this->SC_log_arr['fields']['otrobs']['0'] =  $nmgp_dados_select['otrobs_'];
           $this->SC_log_arr['fields']['pre_real']['0'] =  $nmgp_dados_select['pre_real_'];
           $this->SC_log_arr['fields']['unidad']['0'] =  $nmgp_dados_select['unidad_'];
           $this->SC_log_arr['fields']['cant_aux']['0'] =  $nmgp_dados_select['cant_aux_'];
           $this->SC_log_arr['fields']['codigo_barra']['0'] =  $nmgp_dados_select['codigo_barra_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_devolucion']['1'] =  $this->id_devolucion_;
       $this->SC_log_arr['fields']['articulo']['1'] =  $this->articulo_;
       $this->SC_log_arr['fields']['cant']['1'] =  $this->cant_;
       $this->SC_log_arr['fields']['precio_venta']['1'] =  $this->precio_venta_;
       $this->SC_log_arr['fields']['dscto_apli']['1'] =  $this->dscto_apli_;
       $this->SC_log_arr['fields']['iva_valor']['1'] =  $this->iva_valor_;
       $this->SC_log_arr['fields']['preciofinal']['1'] =  $this->preciofinal_;
       $this->SC_log_arr['fields']['nombre']['1'] =  $this->nombre_;
       $this->SC_log_arr['fields']['refe']['1'] =  $this->refe_;
       $this->SC_log_arr['fields']['costo_pro']['1'] =  $this->costo_pro_;
       $this->SC_log_arr['fields']['tipovta']['1'] =  $this->tipovta_;
       $this->SC_log_arr['fields']['cant_vendida']['1'] =  $this->cant_vendida_;
       $this->SC_log_arr['fields']['id_art_det_factura']['1'] =  $this->id_art_det_factura_;
       $this->SC_log_arr['fields']['costo_proniif']['1'] =  $this->costo_proniif_;
       $this->SC_log_arr['fields']['dsctosiniva']['1'] =  $this->dsctosiniva_;
       $this->SC_log_arr['fields']['dscto_por_unidad']['1'] =  $this->dscto_por_unidad_;
       $this->SC_log_arr['fields']['grupo_art']['1'] =  $this->grupo_art_;
       $this->SC_log_arr['fields']['impo_valor']['1'] =  $this->impo_valor_;
       $this->SC_log_arr['fields']['impo_valor2']['1'] =  $this->impo_valor2_;
       $this->SC_log_arr['fields']['basepor']['1'] =  $this->basepor_;
       $this->SC_log_arr['fields']['utiva']['1'] =  $this->utiva_;
       $this->SC_log_arr['fields']['gratis']['1'] =  $this->gratis_;
       $this->SC_log_arr['fields']['ivaobs']['1'] =  $this->ivaobs_;
       $this->SC_log_arr['fields']['incobs']['1'] =  $this->incobs_;
       $this->SC_log_arr['fields']['otrobs']['1'] =  $this->otrobs_;
       $this->SC_log_arr['fields']['pre_real']['1'] =  $this->pre_real_;
       $this->SC_log_arr['fields']['unidad']['1'] =  $this->unidad_;
       $this->SC_log_arr['fields']['cant_aux']['1'] =  $this->cant_aux_;
       $this->SC_log_arr['fields']['codigo_barra']['1'] =  $this->codigo_barra_;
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
       $Log_labels['id_devolucion'] =  "Id Devolucion";
       $Log_labels['articulo'] =  "articulo";
       $Log_labels['cant'] =  "Cant";
       $Log_labels['precio_venta'] =  "pvp";
       $Log_labels['dscto_apli'] =  "Dscto.($)";
       $Log_labels['iva_valor'] =  "IVA";
       $Log_labels['preciofinal'] =  "Vr.final";
       $Log_labels['nombre'] =  "Nombre";
       $Log_labels['refe'] =  "Ref.";
       $Log_labels['costo_pro'] =  "Costo Pro";
       $Log_labels['tipovta'] =  "Tipovta";
       $Log_labels['cant_vendida'] =  "Cant. Vendida";
       $Log_labels['id_art_det_factura'] =  "Id Art Det Factura";
       $Log_labels['costo_proniif'] =  "Costo Proniif";
       $Log_labels['dsctosiniva'] =  "Dsctosiniva";
       $Log_labels['dscto_por_unidad'] =  "Dscto Por Unidad";
       $Log_labels['grupo_art'] =  "Grupo Art";
       $Log_labels['impo_valor'] =  "Impo Valor";
       $Log_labels['impo_valor2'] =  "Impo Valor 2";
       $Log_labels['basepor'] =  "Basepor";
       $Log_labels['utiva'] =  "Utiva";
       $Log_labels['gratis'] =  "Gratis";
       $Log_labels['ivaobs'] =  "Ivaobs";
       $Log_labels['incobs'] =  "Incobs";
       $Log_labels['otrobs'] =  "Otrobs";
       $Log_labels['pre_real'] =  "Pre Real";
       $Log_labels['unidad'] =  "Unidad";
       $Log_labels['cant_aux'] =  "Cant Aux";
       $Log_labels['codigo_barra'] =  "Codigo Barra";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function asientos_contables($id_fact, $fuente, $saldo, $bandera_saldo, $valor_tot)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
$momento_actual=date("Y-m-d");

if($bandera_saldo==1){
	if(($saldo-$valor_tot) < 0){
		$dinero = abs($saldo-$valor_tot);
		}
}else{
	  $dinero=0;
	  $saldo=0; 
	}


 
      $nm_select = "select anticipo_cree,(select cta_contable from tipo_retenciones where id=retencion_cree),retencion_cree from empresa where codigoempresa=$this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscreecont = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscreecont[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscreecont = false;
          $this->dscreecont_erro = $this->Db->ErrorMsg();
      } 
;

$anti_cree= (!empty($this->dscreecont )) ? $this->dscreecont[0][0] : 0;
$rete_creetmp= (!empty($this->dscreecont )) ? $this->dscreecont[0][1] : 0;

$rete_cree=$this->traer_cuenta_puc($rete_creetmp);


 
      $nm_select = "select consecutivo,round(retefuente),round(reteiva),round(reteica),base,descuento,base_con_iva,ROUND(iva,2),(valor-$dinero),bruto_sin_iva,cliente,centro_costo,
id_t,base_sin_iva,valor_bruto,otros_dscto_excento,otros_dscto_gravado,base_calculo,costo_mcia_gravada, costo_mcia_excenta, costo_inv_gravado,costo_inv_excenta,cree,descuento_pronto,(select p.doc_factura from factura_caja as p where p.id_t=factura),(subtotal-descuento),impo_consumo,impo_consumo2,ajuste,tipo_devolucion_venta, (select p.aux_sub from factura_caja as p where p.id_t=factura) ,factura, mov_inventario,tipocuenta, (select p.municipio from factura_caja as p where p.id_t=factura) from devolucion_venta where id_t=$id_fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsvta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvta = false;
          $this->dsvta_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id from relacion_tcuenta_tmovimiento where tipo_cuenta=(select tipocuenta from devolucion_venta where id_t=$id_fact) and movimiento=5)  and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
or cuenta_trib_deb <>0 or cuenta_trib_cre <>0) order by interfaz ASC"; 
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


$movimiento_inv=5;

$iden_mov=$this->dsvta[0][0];
$prove_causa=$this->dsvta[0][10];
$tipodevol=$this->dsvta[0][29];
$fact_venta=$this->dsvta[0][31];

$tipo_dev_new=$this->dsvta[0][32];
if($tipo_dev_new==7){
	$tip_vta_fact=16;
	$intefaz_new_vta=468;
	}else{
	$tip_vta_fact=2;
	$intefaz_new_vta=469;
	}

$tipo_ct=$this->dsvta[0][33];

$munic=$this->dsvta[0][34];

$sede=$centro_costo ;
$sub_centro=$subcentro ;
$observ='DEV.VENTA - FACT - '.$this->dsvta[0][24];
 
      $nm_select = "select id from terceros where identificacion=(select identificacion from clientes where id_cliente=$prove_causa) limit 1"; 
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

$prov=$this->dstercero[0][0];


if($this->dsvta[0][30]>0){
	$sub_consumo=$this->dsvta[0][30];
	 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_consumo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dcon = array();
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
                      $this->dcon[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dcon = false;
          $this->dcon_erro = $this->Db->ErrorMsg();
      } 
;
	$sede_consumo=$this->dcon[0][0];
	}



 
      $nm_select = "select total_concepto,rete_fuente,iva_rete,indu_come,iva,porce_iva_modelo from tipo_cuenta where id_t=(select tipo_cuenta from factura_caja where id_t=$fact_venta)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ret = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
$tot_con=$this->ds_ret[0][0];
$retefuente_cuenta=$this->ds_ret[0][1];
$reteiva_cuenta=$this->ds_ret[0][2];
$reteica_cuenta=$this->ds_ret[0][3];
$asiento_iva_cuenta=$this->ds_ret[0][4];
$cta_iva_modelo=$this->ds_ret[0][5];
 
      $nm_select = "select porcentaje from tabla_iva where id=$cta_iva_modelo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_p = array();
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
                      $this->ds_p[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_p = false;
          $this->ds_p_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_p )){
	$porcentaje_tan = $this->ds_p[0][0];
}




 
      $nm_select = "select COALESCE(cta_contable,0) from tabla_iva where id=$reteiva_cuenta"; 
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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
if(!empty ($this->ds_retiva )){
	$cta_iva=$this->traer_cuenta_puc($this->ds_retiva[0][0]);
}
else{
	$cta_iva=0;
}
 
      $nm_select = "select COALESCE(cta_contable,0) from tabla_otros_impuestos where id=$reteica_cuenta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_reteica = array();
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
                      $this->ds_reteica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_reteica = false;
          $this->ds_reteica_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty ($this->ds_reteica )){
	$cta_ica=$this->traer_cuenta_puc($this->ds_reteica[0][0]);
	
	 
      $nm_select = "select COALESCE(cta_contable,0) from tabla_otros_impuestos where 
	municipio = $munic and sw_reteica = 1 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_munretica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_munretica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_munretica = false;
          $this->ds_munretica_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty ($this->ds_munretica )){
		$cta_ica = $this->traer_cuenta_puc($this->ds_munretica[0][0]); 
		}
	
}
else{
	$cta_ica=0;
}



 
      $nm_select = "select  COALESCE(cta_contable,0) from tabla_iva where id=$cta_iva_modelo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivamodelo = array();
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
                      $this->ds_ivamodelo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivamodelo = false;
          $this->ds_ivamodelo_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty ($this->ds_ivamodelo )){
	$cta_modeloiva=$this->traer_cuenta_puc($this->ds_ivamodelo[0][0]);
}
else{
	$cta_modeloiva=0;
}

 
      $nm_select = "select cta_contable from tipo_retenciones where id = $retefuente_cuenta "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsrt = array();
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
                      $this->dsrt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsrt = false;
          $this->dsrt_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty ($this->dsrt )){
	$cta_retefuentenew=$this->traer_cuenta_puc($this->dsrt[0][0]);
}
else{
	$cta_retefuentenew=0;
}












if(!empty($this->ds )){

	$contar = count($this->ds );
	for($i=0;$i<$contar;$i++){
		$dato=$this->ds[$i][2];
		$cta= $this->traer_cuenta_puc($this->ds[$i][3]);
		$tipo=$this->ds[$i][4];
		$cta_nif_deb= $this->ds[$i][6];
		$cta_nif_cre=$this->ds[$i][7];

		$cta_tribu_deb=$this->traer_cuenta_puc($this->ds[$i][8]);
		$cta_tribu_cre=$this->traer_cuenta_puc($this->ds[$i][9]);

		$tribu_por=$this->ds[$i][10]/100;
		
			$change_sub=$this->ds[$i][11];
			if($change_sub==1 and $this->dsvta[0][30]>0 ){
				$sub_centro=$sub_consumo;	
				$sede=$sede_consumo;
				}else{
				$sede=$centro_costo ;
				$sub_centro=$subcentro ;
				}


		switch($dato){
			case 77:
				
				 
      $nm_select = "select regimen from clientes where id_cliente=$prove_causa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rt = array();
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
                      $this->ds_rt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rt = false;
          $this->ds_rt_erro = $this->Db->ErrorMsg();
      } 
;	
				$regimen_cli_new=$this->ds_rt[0][0];
				
				
			if($cta_retefuentenew<>0){
				$cta=$cta_retefuentenew;
			}	
		
			if(($cta<>0)){
				$retcero=$this->dsvta[0][1];
				if($tot_con==1){
					if($retcero > 0){
					$result_natu=$this->debito_credito($tipo,$this->dsvta[0][1]);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
						$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,
						$retefuente_cuenta,$dato,NULL,NULL,NULL,$this->dsvta[0][25]);
						}else{
						
								if($regimen_cli_new==5){
								 
      $nm_select = "select idasiento from asientos as d where d.tipo_movimiento=$tip_vta_fact 
								and d.iddocumento=$fact_venta and d.por_reteica=$intefaz_new_vta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnew = array();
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
                      $this->dsnew[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnew = false;
          $this->dsnew_erro = $this->Db->ErrorMsg();
      } 
;
								$contar_ret=count($this->dsnew );
										if($contar_ret >0){
									$prov_matriz=$this->tercero_empresa_matriz();
									$result_rete_total=$this->calcular_retencion_totales($tipo_ct,$this->dsvta[0][25]);
									$result_natu_rst=$this->debito_credito($tipo,$result_rete_total);
									if(($result_natu_rst[0]<>0) or ($result_natu_rst[1]<>0))				
											$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu_rst[0], 												$result_natu_rst[1], $sede, $prov_matriz, $iden_mov, $fuente, $movimiento_inv, 1, 
											$sub_centro, $movimiento_inv, $id_fact, NULL, $retefuente_cuenta, 
											$dato, NULL,NULL,NULL,$this->dsvta[0][25]);
									
									 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id 									from relacion_tcuenta_tmovimiento where tipo_cuenta=(select tipocuenta from 												devolucion_venta where id_t=$id_fact) and movimiento=5) and interfaz=470 and 												(cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
									or cuenta_trib_deb <>0 or cuenta_trib_cre <>0) order by interfaz ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rst = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_rst[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rst = false;
          $this->ds_rst_erro = $this->Db->ErrorMsg();
      } 
;
									
									$dato_rst=$this->ds_rst[0][2];
									$cta_rst=$this->traer_cuenta_puc($this->ds_rst[0][3]);
									$tipo_rst=$this->ds_rst[0][4];
									
									$result_natu_ret=$this->debito_credito($tipo_rst,$result_rete_total);
									if(($result_natu_ret[0]<>0) or ($result_natu_ret[1]<>0))				
									$this->insertar_asiento_contable($momento_actual,$cta_rst,$observ,$result_natu_ret[0],
									$result_natu_ret[1],$sede, $prov_matriz, $iden_mov, $fuente, $movimiento_inv, 1, 											$sub_centro, $movimiento_inv, $id_fact, NULL, $retefuente_cuenta, $dato_rst, NULL, 
									NULL, NULL, ($this->dsvta[0][25]));
									}
								}
						
						}

				}else{
					
					if($retcero > 0){
						$this->retefuente_asientos_dev($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$id_fact,
												$momento_actual,$sub_centro,$dato,$tipodevol);
					}else{
						if($regimen_cli_new==5){
								 
      $nm_select = "select idasiento from asientos as d where d.tipo_movimiento=$tip_vta_fact 
								and d.iddocumento=$fact_venta and d.por_reteica=$intefaz_new_vta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsnew = array();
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
                      $this->dsnew[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsnew = false;
          $this->dsnew_erro = $this->Db->ErrorMsg();
      } 
;
								$contar_ret=count($this->dsnew );
								if($contar_ret >0){
									$prov_matriz=$this->tercero_empresa_matriz();
									$this->retefuente_asientos_dev($tipo, $observ, $sede, $prov, $iden_mov, $fuente, $movimiento_inv, 										$id_fact,$momento_actual,$sub_centro,$dato,$tipodevol,5);
									}
								}
						
						}
				}
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][1]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][1]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][1]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);


			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][1]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 78:
			
			if($cta_iva<>0){
					$cta=$cta_iva;
				}

			if(($cta<>0)){				
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][2]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
					$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,$reteiva_cuenta,NULL,
					$dato,NULL,NULL,NULL,$this->dsvta[0][7]);

			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][2]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
					$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][2]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][2]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][2]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 79:
			
			if($cta_ica<>0){
					$cta=$cta_ica;
				}

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][3]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
					$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,
					$dato,$reteica_cuenta,NULL,NULL,$this->dsvta[0][25]);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][3]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][3]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);

			}
			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][3]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0) ){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][3]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 80:
			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][4]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][4]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}


			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][4]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][4]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][4]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 81:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][5]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][5]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][5]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][5]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);


			}

			if(($cta_tribu_cre<>0) ){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][5]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 82:
			if(($cta<>0)){
				
				if($asiento_iva_cuenta==1){
					$procen=($porcentaje_tan/100)+1;
						 
      $nm_select = "select (COALESCE(sum(pre_real),0)/$procen) as p, 
						(COALESCE(sum(dscto_apli),0)/$procen) as i,
						(COALESCE(sum(ivaobs),0)) as k
						from devolucion_venta_detalle 
						where id_devolucion=$id_fact and utiva >0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsd = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsd[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsd = false;
          $this->dsd_erro = $this->Db->ErrorMsg();
      } 
;
						$pv=$this->dsd[0][0];
						$dst=$this->dsd[0][1];
						
						$result_natu=$this->debito_credito($tipo,ROUND(($pv-$dst),2));
						if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
						 $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
						
					}else{
				
				$this->cta_grupo_iva_dev($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
								  $this->ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$dato,$tipodevol,$prove_causa);
					}
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][6]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][6]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][6]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][6]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}


			break;

			case 83:
			if(($cta<>0)){

				if($asiento_iva_cuenta==2){
					$this->iva_asientos_vta($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
								 $id_fact,$momento_actual,$sub_centro,$dato,$tipodevol);
					}else{
							if($cta_modeloiva<>0){
								$cta=$cta_modeloiva;	
								
							}
							$result_natu=$this->debito_credito($tipo,$this->dsvta[0][7]);
							if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					 		$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
							$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,
							$cta_iva_modelo,NULL,$dato,NULL,NULL,NULL,($this->dsvta[0][4]-$this->dsvta[0][5])); 
						
						}
				
			}

			if(($cta_nif_deb<>0)){

				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][7]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][7]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][7]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][7]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 84:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][8]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
					$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][8]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][8]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][8]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][8]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 86:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][9]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][9]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][9]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][9]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][9]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;

			case 87:

			if(($cta<>0)){
				$this->cta_grupo_iva_dev($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
								  $this->ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$dato,$tipodevol,$prove_causa);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][13]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][13]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][13]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][13]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			break;
			case 88:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][14]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][14]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][14]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][14]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][14]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;

			case 89:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][15]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][15]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][15]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][15]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][15]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;

			case 90:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][16]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][16]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][16]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][16]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][16]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;

			case 91:

			if(($cta<>0)){
				$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
								$this->ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$tipodevol);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][18]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][18]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][18]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][18]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;

			case 92:

			if(($cta<>0)){
				$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
								$this->ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$tipodevol);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][19]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][19]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][19]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][19]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;

			case 93:

			if(($cta<>0)){
				$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
								$this->ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$tipodevol);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][20]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][20]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][20]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][20]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;

			case 94:

			if(($cta<>0)){
				$this->mcia_inventario($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
								$this->ds[$i][3],$dato,$id_fact,$momento_actual,$sub_centro,$tipodevol);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][21]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][21]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][21]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][21]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;
			case 96:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$this->dsvta[0][23]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][23]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][23]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][23]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0) ){
				$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][23]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;
			
			case 236:

			if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,$dinero);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$dinero);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$dinero);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($dinero*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}

			if(($cta_tribu_cre<>0) ){
				$result_natu_trib=$this->debito_credito(2,($dinero*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
			break;
			case 240:
				
				if(($cta<>0)){
					
					$this->impoconsumo_dev($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
										 $id_fact,$momento_actual,$sub_centro,$dato,$tipodevol);
				}

				if(($cta_nif_deb<>0)){
					$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][26]);
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}

				if(($cta_nif_cre<>0))
				{

					$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][26]);
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				if(($cta_tribu_deb<>0))
				{
					$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][26]*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);


				}

				if(($cta_tribu_cre<>0) )
				{
					$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][26]*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				
				
				break;
				case 302:
				
				if(($cta<>0)){
					
					$this->impoconsumo_dev2($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
										 $id_fact,$momento_actual,$sub_centro,$dato,$tipodevol);
				}

				if(($cta_nif_deb<>0)){
					$result_natu_nif=$this->debito_credito(1,$this->dsvta[0][27]);
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}

				if(($cta_nif_cre<>0))
				{

					$result_natu_nif=$this->debito_credito(2,$this->dsvta[0][27]);
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				if(($cta_tribu_deb<>0))
				{
					$result_natu_trib=$this->debito_credito(1,($this->dsvta[0][27]*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);


				}

				if(($cta_tribu_cre<>0) )
				{
					$result_natu_trib=$this->debito_credito(2,($this->dsvta[0][27]*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				
				
				break;
				
				
				
				case 357:
				if($this->dsvta[0][28] > 0){
				if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,abs($this->dsvta[0][28]));
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
				if(($cta_nif_deb<>0)){
					$result_natu_nif=$this->debito_credito(1,abs($this->dsvta[0][28]));
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}

				if(($cta_nif_cre<>0))
				{

					$result_natu_nif=$this->debito_credito(2,abs($this->dsvta[0][28]));
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				if(($cta_tribu_deb<>0))
				{
					$result_natu_trib=$this->debito_credito(1,(abs($this->dsvta[0][28])*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);


				}

				if(($cta_tribu_cre<>0) )
				{
					$result_natu_trib=$this->debito_credito(2,(abs($this->dsvta[0][28])*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				}
				
				break;
				
				
				
				case 358:
				if($this->dsvta[0][28] < 0){
				if(($cta<>0)){
				$result_natu=$this->debito_credito($tipo,abs($this->dsvta[0][28]));
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($momento_actual,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
			}
				if(($cta_nif_deb<>0)){
					$result_natu_nif=$this->debito_credito(1,abs($this->dsvta[0][28]));
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}

				if(($cta_nif_cre<>0))
				{

					$result_natu_nif=$this->debito_credito(2,abs($this->dsvta[0][28]));
					if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
						$this->insertar_asiento_contable($cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
												  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				if(($cta_tribu_deb<>0))
				{
					$result_natu_trib=$this->debito_credito(1,(abs($this->dsvta[0][28])*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);


				}

				if(($cta_tribu_cre<>0) )
				{
					$result_natu_trib=$this->debito_credito(2,(abs($this->dsvta[0][28])*$tribu_por));
					if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
						$this->insertar_asiento_contable($momento_actual,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
												  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub_centro,$movimiento_inv,$id_fact,NULL,NULL,$dato);
				}
				
				}
				break;



		}	
	}	




$retecree_conc=$this->dscreecont[0][2];
	
	if(($anti_cree<>0))
		{
				
			$result_natu=$this->debito_credito(2,$this->dsvta[0][22]);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento_actual,$anti_cree,$observ,$result_natu[0],$result_natu[1],$sede,
			$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,
			NULL,0,NULL,NULL,NULL,$this->dsvta[0][25]);
		}
	
	if(($rete_cree<>0))
		{
				
			$result_natu=$this->debito_credito(1,$this->dsvta[0][22]);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento_actual,$rete_cree,$observ,$result_natu[0],$result_natu[1],$sede,
			$prov,$iden_mov,$fuente,$movimiento_inv,1,$sub_centro,$movimiento_inv,$id_fact,NULL,
			$retecree_conc,0,NULL,NULL,NULL,$this->dsvta[0][25]);
		}		
				
}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calcular_retencion_totales($tipo, $valor_base)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$rfuente=0;
 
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

if($valor_base>=$ret_base){                            
	$rfuente=($valor_base*$ret_por)/100;
}

return $rfuente;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calculo_maestro()
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (!isset($this->sc_temp_new_mod_emp)) {$this->sc_temp_new_mod_emp = (isset($_SESSION['new_mod_emp'])) ? $_SESSION['new_mod_emp'] : "";}
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
$descuento_new=0;
$vlr_redondeado=0;

$moduloexpres= strpos($this->sc_temp_new_mod_emp,'9');
if($moduloexpres === false){
	$bandera_cont=0;
}else{
	$bandera_cont=1;
}

 
      $nm_select = "select COALESCE(sum(cant),0), (sum(preciofinal)+sum(impo_valor)+sum(impo_valor2)),
COALESCE(sum(if(gratis=0,(((pre_real/cant)+dscto_apli)/basepor)*cant,0)),0), COALESCE(sum((dscto_apli/basepor)*cant),0),
COALESCE(sum(
	if((select g.excluido from grupo as g where g.idgrupo=grupo_art) = 0 and gratis=0,(((pre_real/cant)+dscto_apli)/basepor)*cant,0)
),0),
COALESCE(sum(ivaobs),0),COALESCE(sum(incobs),0),COALESCE(sum(otrobs),0),
COALESCE(SUM(if(gratis=3,(ivaobs+incobs+otrobs),0)),0) , COALESCE(sum(precio_venta),0)
from devolucion_venta_detalle where id_devolucion=$this->id_devolucion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
     if ($this->id_devolucion_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
     } 
;

 
      $nm_select = "select factura,tipo_devolucion_venta from devolucion_venta where id_t=$this->id_devolucion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
     if ($this->id_devolucion_ != "")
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
     } 
;
$fact=$this->dsf[0][0];
$tipdev=$this->dsf[0][1];

$dscto_realizado=$this->verificar_dscto_pronto_pago($fact);
if($dscto_realizado[1] > 0)
	$porc_fin=($dscto_realizado[1]/100);
else
	$porc_fin=0;






if(!empty($this->dataset )){
	$cant_items = ($this->dataset[0][0]);
	$total_iva     = ($this->dataset[0][5]);
	$total_impo    = ($this->dataset[0][6]);
	$total_impo2   = ($this->dataset[0][7]); 
	$total_vrfinal = ($this->dataset[0][1]);
	$cant_pre = $this->dataset[0][2]; 
	$total_dscto = $this->dataset[0][3];
	$baserete = round($this->dataset[0][4],2); 
	$dsct = round($this->dataset[0][8],2); 
	$base_new = round($this->dataset[0][9],2); 

	$valor_base_rete = $baserete-$total_dscto;	

	 
      $nm_select = "select d.cliente,f.tipo_cuenta, d.id_sucursal
	from devolucion_venta d join factura_caja f on (f.id_t=d.factura)
	where d.id_t = $this->id_devolucion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_devolucion_ != "")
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

	if(!empty ($this->ds )){
		$cliente_id=$this->ds[0][0];
		$tipo_c=$this->ds[0][1]; 
		$ica_sucur=$this->ds[0][2]; 
		$imp_c=$this->verificar_retenciones($fact);

		 
      $nm_select = "SELECT 
		if($ica_sucur > 0, (SELECT ciudad FROM clientes_sucursales WHERE idt = $ica_sucur limit 1), municipio)
		FROM clientes WHERE id_cliente=$cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_surica = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_surica[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_surica = false;
          $this->ds_surica_erro = $this->Db->ErrorMsg();
      } 
;

		$id_reteica=$this->ds_surica[0][0];

		if(!empty ($imp_c)){
			$vector_imp = explode(",", $imp_c);
			$contar_v= count($vector_imp);

			for($num_imp=0;$num_imp<$contar_v;$num_imp++){
				$recibe_imp=$vector_imp[$num_imp];
				$impuestos_vector=$this->calc_impuestos($recibe_imp,$valor_base_rete,$tipo_c,$total_iva,$valor_base_rete);
				$reteiva_f=round($reteiva_f+$impuestos_vector[0]);
				$reteica_f=round($reteica_f+$impuestos_vector[1]);
				$retefuente_f=round($retefuente_f+$impuestos_vector[2]);
				$t_concepto=$impuestos_vector[3];

				if($id_reteica > 0 and $recibe_imp = 5){

					 
      $nm_select = "select porcentaje,base from tabla_otros_impuestos where sw_reteica = 1 and municipio=$id_reteica"; 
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
					if(!empty($this->ds_retica )){
						$ret_icapor=$this->ds_retica[0][0];
						$ret_baseica=$this->ds_retica[0][1];

						if($valor_base_rete>=$ret_baseica){                            
							$reteica_f=($valor_base_rete*$ret_icapor)/100;
						}else{
							$reteica_f = 0;
						}
					}
				}
			}
			if($t_concepto==1){
				$retefuente_f=round($retefuente_f);
			}else{
				$retefuente_f=round($this->retefuente_conceptos_dev($this->id_devolucion_ ));
			}	
		}else{
			$reteiva_f=0;
			$reteica_f=0;
			$retefuente_f=0;
		}
	}else{
		$reteiva_f=0;
		$reteica_f=0;
		$retefuente_f=0;
	}	
	$totdsto=($reteiva_f + $reteica_f + $retefuente_f + $dsct + $total_dscto);

	$total_vrfinal1 = $cant_pre + ($total_iva + $total_impo + $total_impo2);

	if($dscto_realizado[0] > 0 ){	
		$descuento_new=round($total_vrfinal1-$totdsto)*$porc_fin;
	}

	$vlr_redondeado= round($total_vrfinal1-$totdsto-$descuento_new);

	$ajus = round((($total_vrfinal1-$totdsto-$descuento_new) - $vlr_redondeado),2); 

	$ajus = ((int)($ajus * 100)) /100; 

	$total_vrfinal2 = round($total_vrfinal1-$totdsto-$descuento_new);	


	$letras=$this->numtoletras($total_vrfinal2);

	 
      $nm_select = "select saldo_credito from factura_caja where id_t=$fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfv = array();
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
                      $this->dsfv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfv = false;
          $this->dsfv_erro = $this->Db->ErrorMsg();
      } 
;	
	$saldo_act=$this->dsfv[0][0];
	if(($saldo_act-$total_vrfinal2) < 0 and $tipdev !=5 ){
		$var_saldo=1;
		$total_cont=$total_vrfinal2;
	}else{
		$var_saldo=2;
		$total_cont=$total_vrfinal2;
	}

	if($dsct == 0){
		 
      $nm_select = "select (valor_neto+otros_dscto_excento),otros_dscto_excento from factura_caja where id_t=$fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsvx = array();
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
                      $this->dsvx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsvx = false;
          $this->dsvx_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->dsvx )){
			$dsct = ((($total_vrfinal2)/$this->dsvx[0][0])*$this->dsvx[0][1]);
			$total_vrfinal2 -= $dsct; 
		}
	}

	$cree_det=$this->detalle_retencion_cree($fact,$cant_pre,$total_dscto);

	
     $nm_select ="UPDATE devolucion_venta SET cantitems=$cant_items, descuento = $total_dscto, descuento_pronto=$descuento_new, iva=$total_iva,subtotal=$cant_pre, valor=$total_vrfinal2, v_letras=\"$letras\", reteiva=$reteiva_f, reteica=$reteica_f,retefuente=$retefuente_f, impo_consumo=$total_impo,impo_consumo2=$total_impo2, ajuste=$ajus, otros_dscto_excento=$dsct ,  base=$base_new, cree= $cree_det WHERE id_t= $this->id_devolucion_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 

	$dscto_tot=$total_dscto;


	nmgp_Form_Num_Val($cant_items, '.', ',',  2,  'S',  '1',  '');
	nmgp_Form_Num_Val($cant_pre, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($dscto_tot, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($total_iva, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($total_vrfinal2, '.', ',',  0,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($retefuente_f, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($reteiva_f, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($reteica_f, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($letras, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($total_impo, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($total_impo2, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($dsct, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($descuento_new, '.', ',',  2,  'S',  '1',  '$');

	$this->sc_master_value('cantitems',$cant_items);
	$this->sc_master_value('descuento',$dscto_tot);
	$this->sc_master_value('iva', $total_iva);
	$this->sc_master_value('subtotal',$cant_pre);
	$this->sc_master_value('retefuente',$retefuente_f);	
	$this->sc_master_value('reteiva',$reteiva_f);
	$this->sc_master_value('reteica',$reteica_f);						   
	$this->sc_master_value('valor',$total_vrfinal2);	
	$this->sc_master_value('v_letras',$letras);
	$this->sc_master_value('impo_consumo',$total_impo);
	$this->sc_master_value('impo_consumo2',$total_impo2);
	$this->sc_master_value('otros_dscto_excento',$dsct);
	$this->sc_master_value('descuento_pronto',$descuento_new);



	if($bandera_cont==1){
		
     $nm_select ="DELETE FROM `asientos_detalles_formularios` WHERE maestro_asi=$this->id_devolucion_  and idformulario_asi=5"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		$this->asientos_contables($this->id_devolucion_ ,0,$saldo_act,$var_saldo,$total_cont);

		 
      $nm_select = "select COALESCE(sum(debito_asi),0),COALESCE(sum(credito_asi),0) from asientos_detalles_formularios where 
	maestro_asi=$this->id_devolucion_  and idformulario_asi=5"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_suma = array();
     if ($this->id_devolucion_ != "")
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
     } 
;

		$tot_deb=$this->ds_suma[0][0];
		$tot_cre=$this->ds_suma[0][1];

		
     $nm_select ="UPDATE devolucion_venta SET total_debito=truncate($tot_deb,2),total_credito=truncate($tot_cre,2)  	where id_t=$this->id_devolucion_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		nmgp_Form_Num_Val($tot_deb, '.', ',',  2,  'S',  '1',  '');
		nmgp_Form_Num_Val($tot_cre, '.', ',',  2,  'S',  '1',  '');

		$this->sc_master_value('total_debito',$tot_deb);
		$this->sc_master_value('total_credito',$tot_cre);
	}
}
if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calculos($idd)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
$summa = [];
$summ = 0;
$aux1 = 0;
$aux2 = 0;
 
      $nm_select = "SELECT articulo,cant,dscto_apli,((preciofinal/cant)+dscto_apli),(if(iva_valor>0,0,1)),grupo_art,
(select g.impuesto_bolsa from grupo g where g.idgrupo=grupo_art),
basepor,
utiva
FROM devolucion_venta_detalle WHERE id_devolucion= $idd "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dat1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dat1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dat1 = false;
          $this->dat1_erro = $this->Db->ErrorMsg();
      } 
;


foreach($this->dat1  as $valor){
	
	$exento =  $valor[4];

	$imp_cons2 = $this->impuesto_otro_articulo_devx($valor[0]);

	$verimp1 = $valor[6];
	$grupp = $valor[5];

	$vr_iva= ($exento == 1) ? 0 : $this->iva_articulo($valor[0],'iva_dev');
	$vr_iva= ($valor[8] == 0) ? $vr_iva : ($valor[8]);

	$iva_art=($vr_iva/100)+1;
	$base = $this->base_articulo($grupp,'DV');
	$base = ($valor[7] == 0) ? $this->base_articulo($valor[0],'DV') : $valor[7];
	$subtotal = (($valor[3]*$valor[1])-($valor[1]*$valor[2])); 

	$impodin1 = (float)$imp_cons2["diner"];
	$impodin2 = (float)$imp_cons2["diner2"];
	$impopor1 = (float)$imp_cons2["porcc"];
	$impopor2 = (float)$imp_cons2["porcc2"];

	if($verimp1 == 1){
		$aux1 = $aux1 + ($valor[1] * $impodin1);
		$aux2 += 0;
	}else{
		$aux1 += ($impopor1 > 0) ? ($subtotal/($base))*$impopor1 : ($valor[1]*$impodin1);
		$aux2 += ($impopor2 > 0) ? ($subtotal/($base))*$impopor2 : ($valor[1]*$impodin2);
	}

	$summ = $summ + (($subtotal/($base))*($iva_art-1));

}

$summa["ivaa"]= round($summ,2);
$summa["impo"]= round($aux1,2);
$summa["impo2"]=round($aux2,2);
return $summa;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calculos_registros($art, $iddet)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

 
      $nm_select = "SELECT ((pre_real/cant)+dscto_apli),(if(iva_valor>0,0,1)),porbase,apliva,(if(precio_venta=0,1,0)),grupo_art,gratis,
coalesce(cant_aux,1) FROM factura_detalle_caja WHERE id=$iddet and articulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dat = array();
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
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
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
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 $SCrx->fields[7] = (strpos(strtolower($SCrx->fields[7]), "e")) ? (float)$SCrx->fields[7] : $SCrx->fields[7];
                 $SCrx->fields[7] = (string)$SCrx->fields[7];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dat = false;
          $this->dat_erro = $this->Db->ErrorMsg();
      } 
;

  
      $nm_select = "SELECT IF(FIND_IN_SET('7',replace(c.impuestos,';',',')) > 0,1,0) FROM devolucion_venta d join clientes c 
 ON (c.id_cliente=d.cliente) WHERE d.id_t=".$this->id_devolucion_ ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_aplx = array();
     if ($this->id_devolucion_ != "")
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
                      $this->ds_aplx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_aplx = false;
          $this->ds_aplx_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$apl_inc   = (!empty($this->ds_aplx )) ? $this->ds_aplx[0][0] : 0;



$vlr_venta = (!empty($this->dat )) ? $this->dat[0][0] : 0;
$exento    = (!empty($this->dat )) ? $this->dat[0][1] : 0;
$verimp    = (!empty($this->dat )) ? $this->dat[0][4] : 0;
$grupp     = (!empty($this->dat )) ? $this->dat[0][5] : 0;
$gra       = (!empty($this->dat )) ? $this->dat[0][6] : 0;
$eqv       = (!empty($this->dat )) ? $this->dat[0][7] : 0;
$imp_cons  = $this->impuesto_otro_articulo_devx($art);

$impodin1 = ($verimp != 1 and $apl_inc == 0) ? 0 : (float)$imp_cons["diner"];
$impodin2 = ($verimp != 1 and $apl_inc == 0) ? 0 : (float)$imp_cons["diner2"];
$impopor1 = (float)$imp_cons["porcc"];
$impopor2 = (float)$imp_cons["porcc2"];

$vr_iva = ($exento == 1) ? 0 : $this->iva_articulo($art,'iva_dev');
$vr_iva = ($this->dat[0][3] == 0) ? $vr_iva : ($this->dat[0][3]);
if($this->dat[0][3] == 0 and $vr_iva>0){
	$this->utiva_  = $vr_iva;
}

$iva_art=($vr_iva/100)+1;
$base = ($this->dat[0][2] == 0) ? $this->base_articulox($art,'DV') : $this->dat[0][2];
$subtotal = (($vlr_venta*$this->cant_ )-($this->cant_ *$this->dscto_por_unidad_ )); 
if($this->dat[0][2] == 0){
	$this->basepor_  = $base;
}

if($verimp == 1){
	$impcon1  = ($this->cant_ *$impodin1);
	$impcon2 = 0;
}else{
	$impcon1  = ($impopor1 > 0) ? ($subtotal/($base))*$impopor1 : ($this->cant_ *$impodin1*$eqv);
	$impcon2  = ($impopor2 > 0) ? ($subtotal/($base))*$impopor2 : ($this->cant_ *$impodin2*$eqv);
}

$this->impo_valor_   = $impcon1;
$this->impo_valor2_  = $impcon2;
$this->iva_valor_    = (($subtotal/($base))*($iva_art-1));

$this->dsctosiniva_  = ($this->dscto_apli_ /$base);

$this->ivaobs_  = (($subtotal/($base))*($iva_art-1));
$this->incobs_  = $impcon1;
$this->otrobs_  = $impcon2;
$this->pre_real_  = $subtotal;

if($gra>0){
	$this->preciofinal_  = (($subtotal/($base))*($iva_art-1));
}else{
	$this->preciofinal_  = $subtotal;
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function cant__onChange()
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$original_articulo_ = $this->articulo_;
$original_id_art_det_factura_ = $this->id_art_det_factura_;
$original_id_devolucion_ = $this->id_devolucion_;
$original_utiva_ = $this->utiva_;
$original_cant_ = $this->cant_;
$original_dscto_por_unidad_ = $this->dscto_por_unidad_;
$original_basepor_ = $this->basepor_;
$original_impo_valor_ = $this->impo_valor_;
$original_impo_valor2_ = $this->impo_valor2_;
$original_iva_valor_ = $this->iva_valor_;
$original_dsctosiniva_ = $this->dsctosiniva_;
$original_dscto_apli_ = $this->dscto_apli_;
$original_ivaobs_ = $this->ivaobs_;
$original_incobs_ = $this->incobs_;
$original_otrobs_ = $this->otrobs_;
$original_pre_real_ = $this->pre_real_;
$original_preciofinal_ = $this->preciofinal_;

$this->calculos_registros($this->articulo_ ,$this->id_art_det_factura_ );

$modificado_articulo_ = $this->articulo_;
$modificado_id_art_det_factura_ = $this->id_art_det_factura_;
$modificado_id_devolucion_ = $this->id_devolucion_;
$modificado_utiva_ = $this->utiva_;
$modificado_cant_ = $this->cant_;
$modificado_dscto_por_unidad_ = $this->dscto_por_unidad_;
$modificado_basepor_ = $this->basepor_;
$modificado_impo_valor_ = $this->impo_valor_;
$modificado_impo_valor2_ = $this->impo_valor2_;
$modificado_iva_valor_ = $this->iva_valor_;
$modificado_dsctosiniva_ = $this->dsctosiniva_;
$modificado_dscto_apli_ = $this->dscto_apli_;
$modificado_ivaobs_ = $this->ivaobs_;
$modificado_incobs_ = $this->incobs_;
$modificado_otrobs_ = $this->otrobs_;
$modificado_pre_real_ = $this->pre_real_;
$modificado_preciofinal_ = $this->preciofinal_;
$this->nm_formatar_campos('articulo_', 'id_art_det_factura_', 'id_devolucion_', 'utiva_', 'cant_', 'dscto_por_unidad_', 'basepor_', 'impo_valor_', 'impo_valor2_', 'iva_valor_', 'dsctosiniva_', 'dscto_apli_', 'ivaobs_', 'incobs_', 'otrobs_', 'pre_real_', 'preciofinal_');
$this->nmgp_refresh_fields = array();
if ($original_articulo_ !== $modificado_articulo_ || isset($this->nmgp_cmp_readonly['articulo_']) || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))
{
    $this->nmgp_refresh_fields[] = 'articulo_';
    $this->NM_ajax_changed['articulo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_art_det_factura_ !== $modificado_id_art_det_factura_ || isset($this->nmgp_cmp_readonly['id_art_det_factura_']) || (isset($bFlagRead_id_art_det_factura_) && $bFlagRead_id_art_det_factura_))
{
    $this->nmgp_refresh_fields[] = 'id_art_det_factura_';
    $this->NM_ajax_changed['id_art_det_factura_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_devolucion_ !== $modificado_id_devolucion_ || isset($this->nmgp_cmp_readonly['id_devolucion_']) || (isset($bFlagRead_id_devolucion_) && $bFlagRead_id_devolucion_))
{
    $this->nmgp_refresh_fields[] = 'id_devolucion_';
    $this->NM_ajax_changed['id_devolucion_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_utiva_ !== $modificado_utiva_ || isset($this->nmgp_cmp_readonly['utiva_']) || (isset($bFlagRead_utiva_) && $bFlagRead_utiva_))
{
    $this->nmgp_refresh_fields[] = 'utiva_';
    $this->NM_ajax_changed['utiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cant_ !== $modificado_cant_ || isset($this->nmgp_cmp_readonly['cant_']) || (isset($bFlagRead_cant_) && $bFlagRead_cant_))
{
    $this->nmgp_refresh_fields[] = 'cant_';
    $this->NM_ajax_changed['cant_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_por_unidad_ !== $modificado_dscto_por_unidad_ || isset($this->nmgp_cmp_readonly['dscto_por_unidad_']) || (isset($bFlagRead_dscto_por_unidad_) && $bFlagRead_dscto_por_unidad_))
{
    $this->nmgp_refresh_fields[] = 'dscto_por_unidad_';
    $this->NM_ajax_changed['dscto_por_unidad_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_basepor_ !== $modificado_basepor_ || isset($this->nmgp_cmp_readonly['basepor_']) || (isset($bFlagRead_basepor_) && $bFlagRead_basepor_))
{
    $this->nmgp_refresh_fields[] = 'basepor_';
    $this->NM_ajax_changed['basepor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_impo_valor_ !== $modificado_impo_valor_ || isset($this->nmgp_cmp_readonly['impo_valor_']) || (isset($bFlagRead_impo_valor_) && $bFlagRead_impo_valor_))
{
    $this->nmgp_refresh_fields[] = 'impo_valor_';
    $this->NM_ajax_changed['impo_valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_impo_valor2_ !== $modificado_impo_valor2_ || isset($this->nmgp_cmp_readonly['impo_valor2_']) || (isset($bFlagRead_impo_valor2_) && $bFlagRead_impo_valor2_))
{
    $this->nmgp_refresh_fields[] = 'impo_valor2_';
    $this->NM_ajax_changed['impo_valor2_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_iva_valor_ !== $modificado_iva_valor_ || isset($this->nmgp_cmp_readonly['iva_valor_']) || (isset($bFlagRead_iva_valor_) && $bFlagRead_iva_valor_))
{
    $this->nmgp_refresh_fields[] = 'iva_valor_';
    $this->NM_ajax_changed['iva_valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dsctosiniva_ !== $modificado_dsctosiniva_ || isset($this->nmgp_cmp_readonly['dsctosiniva_']) || (isset($bFlagRead_dsctosiniva_) && $bFlagRead_dsctosiniva_))
{
    $this->nmgp_refresh_fields[] = 'dsctosiniva_';
    $this->NM_ajax_changed['dsctosiniva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_apli_ !== $modificado_dscto_apli_ || isset($this->nmgp_cmp_readonly['dscto_apli_']) || (isset($bFlagRead_dscto_apli_) && $bFlagRead_dscto_apli_))
{
    $this->nmgp_refresh_fields[] = 'dscto_apli_';
    $this->NM_ajax_changed['dscto_apli_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ivaobs_ !== $modificado_ivaobs_ || isset($this->nmgp_cmp_readonly['ivaobs_']) || (isset($bFlagRead_ivaobs_) && $bFlagRead_ivaobs_))
{
    $this->nmgp_refresh_fields[] = 'ivaobs_';
    $this->NM_ajax_changed['ivaobs_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_incobs_ !== $modificado_incobs_ || isset($this->nmgp_cmp_readonly['incobs_']) || (isset($bFlagRead_incobs_) && $bFlagRead_incobs_))
{
    $this->nmgp_refresh_fields[] = 'incobs_';
    $this->NM_ajax_changed['incobs_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_otrobs_ !== $modificado_otrobs_ || isset($this->nmgp_cmp_readonly['otrobs_']) || (isset($bFlagRead_otrobs_) && $bFlagRead_otrobs_))
{
    $this->nmgp_refresh_fields[] = 'otrobs_';
    $this->NM_ajax_changed['otrobs_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_pre_real_ !== $modificado_pre_real_ || isset($this->nmgp_cmp_readonly['pre_real_']) || (isset($bFlagRead_pre_real_) && $bFlagRead_pre_real_))
{
    $this->nmgp_refresh_fields[] = 'pre_real_';
    $this->NM_ajax_changed['pre_real_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_preciofinal_ !== $modificado_preciofinal_ || isset($this->nmgp_cmp_readonly['preciofinal_']) || (isset($bFlagRead_preciofinal_) && $bFlagRead_preciofinal_))
{
    $this->nmgp_refresh_fields[] = 'preciofinal_';
    $this->NM_ajax_changed['preciofinal_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'cant';
form_devolucion_venta_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function cta_grupo_iva_dev($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, $cta_dafault, $variable_case, $identifica, $momento, $sub, $dato_caso, $tipodev, $cliente_dev)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

 
      $nm_select = "SELECT exento_iva FROM clientes where id_cliente=$cliente_dev"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsivacli = array();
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
                      $this->dsivacli[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsivacli = false;
          $this->dsivacli_erro = $this->Db->ErrorMsg();
      } 
;
$resuliva=$this->dsivacli[0][0]; 

$valor_iva=0;

 
      $nm_select = "select grupo_art from devolucion_venta_detalle where id_devolucion=$identifica group by grupo_art"; 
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

for($g=0;$g<$contar;$g++){
	$grup=$this->ds_grup[$g][0];
	
	if($tipodev < 4){
	 
      $nm_select = "select base_grav_ventasdev,COALESCE((select porcentaje from tabla_iva where id=iva_dev),0),
	iva_dev from grupo where idgrupo=$grup"; 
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
		}else{
		 
      $nm_select = "select base_grav_ventas,COALESCE((select porcentaje from tabla_iva where id=iva_grupo),0),
	iva_grupo,grupo_tipo from grupo where idgrupo=$grup"; 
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

		}
	
	$basegra=$this->ds_cuentas[0][0];
	
	if($resuliva==1){
		$por_base=0;
	}else{		
		$por_base=$this->ds_cuentas[0][1];
	}
	
	if($variable_case==82 )
	{
		 
      $nm_select = "select (COALESCE(SUM(pre_real),0)/basepor) from 
		devolucion_venta_detalle where id_devolucion=$identifica and iva_valor>0 and gratis=0 and grupo_art=$grup"; 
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

	if($variable_case==87 )
	{
		 
      $nm_select = "select (COALESCE(SUM(pre_real),0)/basepor) from 
		devolucion_venta_detalle where id_devolucion=$identifica and iva_valor=0 and gratis=0 and grupo_art=$grup"; 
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
	
	if($por_base > 0){
		$valor_base=0;
	}else{
		$valor_base=$valor_iva;
	}


	if($basegra > 0 ){
		$cta_con=$this->traer_cuenta_puc($basegra);
		$result_natu=$this->debito_credito($tipo_con,ROUND($valor_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0)){			
			$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,5,
									  $identifica,$this->ds_cuentas[0][2],NULL,$dato_caso,NULL,NULL,NULL,$valor_base);
		}
	}else{
		$cta_con=$this->traer_cuenta_puc($cta_dafault);
		$result_natu=$this->debito_credito($tipo_con,ROUND($valor_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0)){			
			$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
									  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,5,
									  $identifica,$this->ds_cuentas[0][2],NULL,$dato_caso,NULL,NULL,NULL,$valor_base);
		}
	}

	$valor_iva=0;	
	$basegra=0;
	$por_base=0;
	$por_divisor=0;
	$valor_base=0;

}

$variable_case=0;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function detalle_retencion_cree($iddfact, $sub_det, $dscto_det)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

 
      $nm_select = "select cree from factura_caja where id_t=$iddfact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->fcree = array();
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
                      $this->fcree[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->fcree = false;
          $this->fcree_erro = $this->Db->ErrorMsg();
      } 
;
$vlrcree=$this->fcree[0][0];
if($vlrcree > 0){
	 
      $nm_select = "select autoretenedor_cree from empresa_matriz"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->empcree = array();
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
                      $this->empcree[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->empcree = false;
          $this->empcree_erro = $this->Db->ErrorMsg();
      } 
;
	$resu_cree=$this->empcree[0][0];

	if($resu_cree==0){
		 
      $nm_select = "select (porcentaje/100) from tipo_retenciones where id=(select retencion_cree from empresa 
		where codigoempresa=$this->sc_temp_usr_empresa)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsval = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsval[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsval = false;
          $this->dsval_erro = $this->Db->ErrorMsg();
      } 
;
		echo "oscar";
		$porcentaje_cree= (!empty($this->dsval ) and $this->dsval[0][0] != NULL) ? $this->dsval[0][0] : 0;
	}else{
		$porcentaje_cree=0;
	}

	$valor_cree=(($sub_det-$dscto_det)*$porcentaje_cree);
	
}else{
	 $valor_cree=0;
}

return $valor_cree;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function dscto_apli__onChange()
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$original_articulo_ = $this->articulo_;
$original_id_art_det_factura_ = $this->id_art_det_factura_;

calculos_registro($this->articulo_ ,$this->id_art_det_factura_ );

$modificado_articulo_ = $this->articulo_;
$modificado_id_art_det_factura_ = $this->id_art_det_factura_;
$this->nm_formatar_campos('articulo_', 'id_art_det_factura_');
$this->nmgp_refresh_fields = array();
if ($original_articulo_ !== $modificado_articulo_ || isset($this->nmgp_cmp_readonly['articulo_']) || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))
{
    $this->nmgp_refresh_fields[] = 'articulo_';
    $this->NM_ajax_changed['articulo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_art_det_factura_ !== $modificado_id_art_det_factura_ || isset($this->nmgp_cmp_readonly['id_art_det_factura_']) || (isset($bFlagRead_id_art_det_factura_) && $bFlagRead_id_art_det_factura_))
{
    $this->nmgp_refresh_fields[] = 'id_art_det_factura_';
    $this->NM_ajax_changed['id_art_det_factura_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'dscto';
form_devolucion_venta_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function impoconsumo_dev($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dato_caso, $tipodev)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
 
      $nm_select = "
SELECT  
	g.otros_imp_ventas,
	ROUND(((COALESCE(SUM(d.pre_real/d.basepor),0))*(a.inc_porcentaje/100)),2) prx, 
	ROUND((COALESCE(SUM(d.pre_real/d.basepor),0)),2) basse,
	SUM(if(a.inc_valor>0,d.incobs,0)),
	a.inc_porcentaje
FROM 
	devolucion_venta_detalle d 
	JOIN articulo a ON (d.articulo=a.idarticulo)
	LEFT JOIN grupo g ON (a.grupo=g.idgrupo) 
WHERE 
	d.id_devolucion=$identifica AND FIND_IN_SET('1',replace(g.impuestos_venta,';',',')) > 0
GROUP BY a.grupo, if(a.inc_porcentaje>0, a.inc_porcentaje, a.inc_valor)
"; 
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

for($g=0;$g<$contar;$g++){
	
	$cta_impo 	= $this->ds_grup[$g][0];
	$din 		= $this->ds_grup[$g][3];
	$prxx 		= $this->ds_grup[$g][4];
	$valor_impo = ($din > 0) ? $din : $this->ds_grup[$g][1];
	$base_iva 	= $this->ds_grup[$g][2];

	if($cta_impo > 0){

		$cta_ivag=$this->traer_cuenta_puc($cta_impo);
		$observ_finalivag=$observ_ivag.' '."INC del ".$prxx.'%';
		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
									  $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 1,$sub,5,$identifica,
									  $prxx,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}else{

		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
									  $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 1,$sub,5,$identifica,
									  $prxx,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function impoconsumo_dev2($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dato_caso, $tipodev)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
 
      $nm_select = "
SELECT  
	g.otros_imp_ventas2,
	SUM(d.otrobs)
FROM 
	devolucion_venta_detalle d 
	JOIN articulo a ON (d.articulo=a.idarticulo)
	LEFT JOIN grupo g ON (a.grupo=g.idgrupo) 
WHERE 
	d.id_devolucion=$identifica AND FIND_IN_SET('2',replace(g.impuestos_venta,';',',')) > 0
GROUP BY a.grupo, a.sobretasa 
"; 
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
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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

for($g=0;$g<$contar;$g++){

	$cta_impo	=$this->ds_grup[$g][0];
	$valor_impo	=$this->ds_grup[$g][1];

	if($cta_impo > 0){

		$cta_ivag=$this->traer_cuenta_puc($cta_impo);
		$observ_finalivag=$observ_ivag;
		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],$sede_ivag, $prov_ivag, 
			$id_mov_ivag, $fuente_ivag, $movimiento_ivag, 1,$sub,5,$identifica,0,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}else{

		$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],$sede_ivag, $prov_ivag, 
			$id_mov_ivag, $fuente_ivag,$movimiento_ivag,1,$sub,5,$identifica,0,NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function iva_asientos_vta($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $dato_caso, $tipodev)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

 
      $nm_select = "select grupo_art from devolucion_venta_detalle where id_devolucion=$identifica group by grupo_art"; 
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
	$grup=$this->ds_grup[$g][0];
	if($tipodev < 4){
	 
      $nm_select = "select aux_iva_devventas,COALESCE((select porcentaje from tabla_iva where id=iva_dev),0),iva_dev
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
	}else{
	 
      $nm_select = "select aux_iva_ventas,COALESCE((select porcentaje from tabla_iva where id=iva_grupo),0), iva_grupo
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
		}
	
	$iva_comp=$this->ds_cuentas[0][0];

	 
      $nm_select = "select  COALESCE(SUM((pre_real/basepor)*(utiva/100)),0),COALESCE(SUM(pre_real/basepor),0),utiva
	from devolucion_venta_detalle where id_devolucion=$identifica and iva_valor>0 and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivagru = array();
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
	$tot_iva=($this->ds_ivagru[0][0]);
	$base_iva=ROUND($this->ds_ivagru[0][1],2);
					
	if($iva_comp > 0){

		$cta_ivag=$this->traer_cuenta_puc($iva_comp);
		$observ_finalivag=$observ_ivag.' '."IVA del ".$this->ds_ivagru[0][2].'%';
		$result_natu=$this->debito_credito($tipo_ivag,ROUND($tot_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
			$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,5,$identifica,
			$this->ds_cuentas[0][2],NULL,$dato_caso,NULL,NULL,NULL,$base_iva);
	}else{
		$result_natu=$this->debito_credito($tipo_ivag,ROUND($tot_iva,2));
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
			$sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,5,$identifica,
			$this->ds_cuentas[0][2],NULL,$dato_caso,NULL,NULL,NULL,$base_iva);

	}
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function mcia_inventario($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, $cta_dafault, $variable_case, $identifica, $momento, $sub, $tipodev)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

$bandera_inv=0;
$bandera_mcia=0;
$mcia_grav=0;
$cuenta_cont=0;

 
      $nm_select = "select grupo_art from devolucion_venta_detalle where id_devolucion=$identifica group by grupo_art"; 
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
	$grup=$this->ds_grup[$g][0];
	if($tipodev < 4){
	 
      $nm_select = "select (select porcentaje from tabla_iva where id=iva_dev), costos_grava_ventasdev, 
		inv_costvta_gravdev,iva_dev from grupo 
		where idgrupo=$grup"; 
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
		}else{
		 
      $nm_select = "select (select porcentaje from tabla_iva where id=iva_grupo),costos_grava_ventas,inv_costvta_grav,iva_grupo 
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

		
		}
	$por_base=$this->ds_cuentas[0][0];
	$costo_vta=$this->ds_cuentas[0][1];
	$inven_vta=$this->ds_cuentas[0][2]; 


	if($variable_case==91  )
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*costo_pro),0) from devolucion_venta_detalle where 														id_devolucion=$identifica and iva_valor>0 and grupo_art=$grup"; 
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
		$mcia_grav=$this->dssiniva[0][0];
		$bandera_mcia=1;
	}


	if(($variable_case==92 ) )
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*costo_pro),0) from devolucion_venta_detalle where 														id_devolucion=$identifica and iva_valor=0 and grupo_art=$grup"; 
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
		$mcia_grav=$this->dssiniva[0][0];
		$bandera_mcia=1;
	}

	if(($variable_case==93 ) )
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*costo_pro),0) from devolucion_venta_detalle where 										id_devolucion=$identifica and iva_valor > 0 and grupo_art=$grup"; 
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
		$mcia_grav=$this->dssiniva[0][0];
		$bandera_inv=1;

	}
	if(($variable_case==94 ) )
	{
		 
      $nm_select = "select  COALESCE(SUM(cant*costo_pro),0) from devolucion_venta_detalle where 										id_devolucion=$identifica and iva_valor=0 and grupo_art=$grup"; 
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
		$mcia_grav=$this->dssiniva[0][0];
		$bandera_inv=1;

	}


	if($bandera_mcia==1){
		$cuenta_cont=$costo_vta;
	}

	if($bandera_inv==1){
		$cuenta_cont= $inven_vta;
	}

	if( $cuenta_cont > 0 ){
		$cta_con=$this->traer_cuenta_puc($cuenta_cont);
		$result_natu=$this->debito_credito($tipo_con,$mcia_grav);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
			$sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,5,
			$identifica,$this->ds_cuentas[0][3],NULL,$variable_case,NULL,NULL,NULL);
	}else{

		$cta_con=$this->traer_cuenta_puc($cta_dafault);
		$result_natu=$this->debito_credito($tipo_con,$mcia_grav);
		if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($momento,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
			$sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$sub,5,
			$identifica,$this->ds_cuentas[0][3],NULL,$variable_case,NULL,NULL,NULL);
	}

	$bandera_inv=0;
	$bandera_mcia=0;
	$mcia_grav=0;
	$cuenta_cont=0;	

}

$variable_case=0;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function retefuente_asientos_dev($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, $identifica, $momento, $sub, $datos, $tipodev, $parametro_rst=0)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
if($tipodev < 4){
	 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo_dev),
 (select base from tipo_retenciones where id=retegrupo_dev),GROUP_CONCAT(idgrupo),retefuente_vtadev,retegrupo_dev 
 from grupo where idgrupo in (select  
 grupo_art from devolucion_venta_detalle
  where id_devolucion=$identifica group by grupo_art) and excluido=0 group by retegrupo_dev"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->drete = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->drete[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->drete = false;
          $this->drete_erro = $this->Db->ErrorMsg();
      } 
;
}else{
	 
      $nm_select = "select (select porcentaje from tipo_retenciones where id=retegrupo_dev),
 (select base from tipo_retenciones where id=retegrupo_vta),GROUP_CONCAT(idgrupo),retefuente_vta,retegrupo_vta 
 from grupo where idgrupo in (select  
 grupo_art from devolucion_venta_detalle
  where id_devolucion=$identifica group by grupo_art) and excluido=0  group by retegrupo_vta"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->drete = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->drete[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->drete = false;
          $this->drete_erro = $this->Db->ErrorMsg();
      } 
;
}
$contar=count($this->drete );
if(!empty ($this->drete ))
{
	for($g=0;$g<$contar;$g++)
	{
		$ret=$this->drete[$g][0]/100;
		$baseret=$this->drete[$g][1];
		$gruposs=$this->drete[$g][2];

		 
      $nm_select = "select  COALESCE(SUM((cant*precio_venta)-(cant*dsctosiniva)),0) from devolucion_venta_detalle 
		where id_devolucion=$identifica and grupo_art IN ($gruposs) and gratis=0"; 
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


		if($base_gru >= $baseret){
			$total_rete=round($base_gru*$ret);
			$cta_ret=$this->traer_cuenta_puc($this->drete[$g][3]);
			$observ_final=$observ_rete.' '."Retefuente del ".$this->drete[$g][0].'%';
			$result_natu=$this->debito_credito($tipo_ret,$total_rete);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($momento,$cta_ret,$observ_final,$result_natu[0],$result_natu[1],
				$sede_rete,$prov_rete,$id_mov_rete,$fuente_ret,$movimiento_ret,1,$sub,5,$identifica,NULL,
				$this->drete[$g][4],$datos,NULL,NULL,NULL,$base_gru);

			if($parametro_rst==5){

				 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id from 									relacion_tcuenta_tmovimiento where tipo_cuenta=(select tipocuenta from devolucion_venta where id_t=$identifica) 				and movimiento=5) and interfaz=470 and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
				or cuenta_trib_deb <>0 or cuenta_trib_cre <>0) order by interfaz ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rst = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_rst[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rst = false;
          $this->ds_rst_erro = $this->Db->ErrorMsg();
      } 
;

				$dato_rst=$this->ds_rst[0][2];
				$cta_rst=$this->traer_cuenta_puc($this->ds_rst[0][3]);
				$tipo_rst=$this->ds_rst[0][4];

				$result_natu_rst=$this->debito_credito($tipo_rst,$total_rete);
				if(($result_natu_rst[0]<>0) or ($result_natu_rst[1]<>0))				
					$this->insertar_asiento_contable($momento,$cta_rst,$observ_final,$result_natu_rst[0],$result_natu_rst[1],
					$sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 1, $sub, 5, $identifica,NULL,
					$this->drete[$g][4],$dato_rst,NULL,NULL,NULL,$base_gru);

			}









		}

	}
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function retefuente_conceptos_dev($causa)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

$total_rete=0;

$badd = " ((cant*precio_venta)-(cant*dsctosiniva)) ";

 
      $nm_select = "SELECT sum((r.BT * r.porcentaje)/100) FROM (
SELECT t.base,(GROUP_CONCAT(gr.idgrupo)) grp, t.porcentaje,
SUM((SELECT SUM($badd) FROM devolucion_venta_detalle where id_devolucion=$causa AND grupo_art=gr.idgrupo)) as BT
FROM grupo gr JOIN tipo_retenciones t 
ON (t.id=gr.retegrupo_vta) 
WHERE gr.idgrupo IN 
(select grupo_art from devolucion_venta_detalle where id_devolucion=$causa group by grupo_art) 
GROUP BY gr.retegrupo_vta) r where r.BT>r.base"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dgru2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dgru2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dgru2 = false;
          $this->dgru2_erro = $this->Db->ErrorMsg();
      } 
;


$total_rete = (!empty($this->dgru2 )) ?  $this->dgru2[0][0] : 0;



return $total_rete;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function tercero_empresa_matriz()
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
 
      $nm_select = "select v.id from terceros as v where v.identificacion=(select  nit from empresa_matriz as d)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsmatriz = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsmatriz[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsmatriz = false;
          $this->dsmatriz_erro = $this->Db->ErrorMsg();
      } 
;
$nit_mat=$this->dsmatriz[0][0];

return $nit_mat;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function verificar_dscto_pronto_pago($docid)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
 
      $nm_select = "select saldo_credito,valor_neto from factura_caja where id_t=$docid"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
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
                      $this->dsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsv = false;
          $this->dsv_erro = $this->Db->ErrorMsg();
      } 
;
$sald=$this->dsv[0][0];
$v_neto=$this->dsv[0][1];

if($sald==0 and $v_neto>0){

	 
      $nm_select = "select COALESCE(sum(f.ds),0) from (select COALESCE(sum(p.vlr_dscto),0) as ds from bancos_detalle as p 
	where p.band = 1 and p.documento=$docid and (select e.estado from bancos as e where e.id_banco=p.id_bancos)=2
	union
	select COALESCE(sum(k.vlr_dscto),0) as ds from io_caja_detalle as k where k.band=1 and k.documento=$docid
	and (select c.estado from io_caja as c where c.id_caja=k.id_caja )=2) as f"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssc1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dssc1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssc1 = false;
          $this->dssc1_erro = $this->Db->ErrorMsg();
      } 
;
	$descuento_realizado=$this->dssc1[0][0];
	$por_desc=($descuento_realizado*100)/$v_neto;
	
	
}else{
	$descuento_realizado=0;
	$por_desc=0;
}

return array ($descuento_realizado,$por_desc);
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function verificar_retenciones($fact)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
 
      $nm_select = "select reteiva,reteica,retefuente from factura_caja where id_t=$fact"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsr = array();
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
                      $this->dsr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsr = false;
          $this->dsr_erro = $this->Db->ErrorMsg();
      } 
;
$fact_reteiva=$this->dsr[0][0];
$fact_reteica=$this->dsr[0][1];
$fact_retefuente=$this->dsr[0][2];



 
      $nm_select = "select sum(f.ds),sum(f.ds1),sum(f.ds2) from (select COALESCE(sum(p.vlr_reteiva),0) as ds, COALESCE(sum(p.vlr_reteiva),0) as ds1,COALESCE(sum(p.vlr_retefuente),0) as ds2 from bancos_detalle as p where p.band = 1 and p.documento=$fact and (select e.estado from bancos as e where e.id_banco=p.id_bancos)=2
		union
		select COALESCE(sum(k.vlr_reteiva),0) as ds, COALESCE(sum(k.vlr_reteiva),0) as ds1,COALESCE(sum(k.vlr_retefuente),0) as ds2  from io_caja_detalle as k where k.band=1 and k.documento=$fact
		and (select c.estado from io_caja as c where c.id_caja=k.id_caja )=2) as f"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssc1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dssc1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssc1 = false;
          $this->dssc1_erro = $this->Db->ErrorMsg();
      } 
;
$ing_reteiva=$this->dssc1[0][0];
$ing_reteica=$this->dssc1[0][1];
$ing_retefuente=$this->dssc1[0][2];


if($fact_reteiva >0 or $ing_reteiva>0){
	$bandera_iva=3;
}else{
	$bandera_iva=0;
}
if($fact_reteica >0 or $ing_reteica>0){
	$bandera_ica=5;
}else{
	$bandera_ica=0;
}
if($fact_retefuente >0 or $ing_retefuente>0){
	$bandera_rete=4;
}else{
	$bandera_rete=0;
}

$matriz= array($bandera_iva, $bandera_ica, $bandera_rete);

$array = array_filter($matriz);

$comma_separated = implode(",", $array);


return $comma_separated;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function validar_cierre_mensual_cont($fec_docu){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function control_inv_grupo($id_grupo_new){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calcular_inc_otro_imp_lib($grupo_articulo){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calc_impuestos_compras($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica,$retecausa=0)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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


	if($retecausa > 0 ){
		$id_reteica=$retecausa;
	}else{
		$id_reteica=$this->dstipocuenta[0][5];
	}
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function buscar_matriz($sede_func){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function validar_cierre_contable($fec_doc){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_devolucion_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "NO ES POSIBLE PROCESAR ESTE DOCUMENTO, LA FECHA PERTENECE A UN AÑO CONTABLE CERRADO";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
        form_devolucion_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function servicio_compra_af ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function insertar_vehiculo_a_historial($vehiculo_1, $conductori_1, $estado_1, $kilometraje_1, $fecha_creacion_1, $observacion) {
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function actualizar_historial_ultimo_vehiculo($vehiculo_id, $fecha_actual) {
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden, $desc_mov, $obser_mov, $f_doc, $f_movi, $f_vence=NULL, $movi_inv, $mov_ban=0,$tar=0,$id_notasprov=0,$sald=0){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret,$caso=0){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';


	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc1 , $fecha_grupo, $indice,
								 $bandera_gastos,$bandera_edit){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec,$caso=0,$pror, $bandera_gastos_iva,
							 $bandera_editar){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= (($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= (($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo, $centrox, $tipo_venta = 1, $promocion_id = 0){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function art_fidelizacion($prm_articulo, $sed, $ope){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  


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
                form_devolucion_venta_detalle_pack_ajax_response();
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
                form_devolucion_venta_detalle_pack_ajax_response();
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna,$precioventa=0){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
                form_devolucion_venta_detalle_pack_ajax_response();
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
                form_devolucion_venta_detalle_pack_ajax_response();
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='',$fechaop=NULL,$valor_new_niff=0, $mmedida=0, $c_mmedida=0, $atributo_id = 0)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
	 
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	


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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
                form_devolucion_venta_detalle_pack_ajax_response();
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  	
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  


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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_devolucion_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
        form_devolucion_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_devolucion_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
        form_devolucion_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
      $nm_select = "select redondear,calculo_rent from empresa  where codigoempresa=(SELECT idmatriz FROM centrocostos 
	WHERE codigoempresa=$centro)"; 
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
                form_devolucion_venta_detalle_pack_ajax_response();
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
						'centro_costo' => "'$centro '",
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}

			}

		}
	}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
	 
      $nm_select = "SELECT IF(($librocp = 1),costoprom,costoprom_niif) FROM exist_cc_consolidado WHERE articulo=$articulo1 and 
	centro_costo=$centro LIMIT 1"; 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  	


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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=0,
								   $por_ret_ica=0,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';

	 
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
                form_devolucion_venta_detalle_pack_ajax_response();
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
                form_devolucion_venta_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_devolucion_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_devolucion_venta_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
        form_devolucion_venta_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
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
		$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function base_articulo($grup,$iva_tipo){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_dev($grupart)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function base_articulox($art,$iva_tipo){
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_devx($art)
{
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['form_devolucion_venta_detalle']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_devolucion_venta_detalle_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['table_refresh'] = true;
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_", "id_consecutivo", "articulo_", "cant_", "precio_venta_", "dscto_apli_", "iva", "iva_valor_", "preciofinal_", "concepto", "usuario", "centroc", "tipodescuento", "pesos_dolar", "costo_cotizado", "garantia", "parte_num", "caracteristicas", "utilidad", "utilidadxart", "descuento_reg"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['table_refresh'])
        {
            return NM_encode_input(NM_encode_input($string));
        }
        else
        {
            return NM_encode_input($string);
        }
    } // form_encode_input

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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['csrf_token'];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_devolucion_venta_detalle_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "articulo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "cant", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "precio_venta", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "dscto_apli", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "iva_valor", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "preciofinal", $arg_search, str_replace(",", ".", $data_search));
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_devolucion_venta_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['total'] = $qt_geral_reg_form_devolucion_venta_detalle;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_devolucion_venta_detalle_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_devolucion_venta_detalle_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "id_devolucion";$nm_numeric[] = "articulo";$nm_numeric[] = "cant";$nm_numeric[] = "precio_venta";$nm_numeric[] = "dscto_apli";$nm_numeric[] = "iva_valor";$nm_numeric[] = "preciofinal";$nm_numeric[] = "costo_pro";$nm_numeric[] = "tipovta";$nm_numeric[] = "cant_vendida";$nm_numeric[] = "id_art_det_factura";$nm_numeric[] = "costo_proniif";$nm_numeric[] = "dsctosiniva";$nm_numeric[] = "dscto_por_unidad";$nm_numeric[] = "grupo_art";$nm_numeric[] = "impo_valor";$nm_numeric[] = "impo_valor2";$nm_numeric[] = "basepor";$nm_numeric[] = "utiva";$nm_numeric[] = "gratis";$nm_numeric[] = "ivaobs";$nm_numeric[] = "incobs";$nm_numeric[] = "otrobs";$nm_numeric[] = "pre_real";$nm_numeric[] = "cant_aux";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['decimal_db'] == ".")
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
       $nmgp_saida_form = "form_devolucion_venta_detalle_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_devolucion_venta_detalle_fim.php";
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
       form_devolucion_venta_detalle_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue']);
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
    function sc_master_value($sIndex, $sValue)
    {
        $sIndex = strtolower($sIndex);
        $this->NM_ajax_info['masterValue'][$sIndex] = $sValue;
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_devolucion_venta_detalle']['masterValue'] = $this->NM_ajax_info['masterValue'];
    } // sc_master_value
}
?>

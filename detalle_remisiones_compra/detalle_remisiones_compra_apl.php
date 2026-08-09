<?php
//
class detalle_remisiones_compra_apl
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
   var $idcausacion_;
   var $articulo_;
   var $cantidad_;
   var $valor_;
   var $iva_;
   var $dscto_;
   var $total_;
   var $observacion_;
   var $recibida_;
   var $faltante_;
   var $sobrante_;
   var $consecutivotmp_;
   var $genera_;
   var $nombre_art_;
   var $ref_pro_;
   var $dpp_art_;
   var $id_ordenc_;
   var $un_medida_;
   var $un_medida__1;
   var $grupo_art_;
   var $comparado_;
   var $devolucion_;
   var $valor_devolucion_;
   var $vr_costopromedio_;
   var $dscto_siniva_devolucion_;
   var $porcentaje_dscto_;
   var $imp_consumo_valor_;
   var $sobretasa_valor_;
   var $idencaucompra_;
   var $color_new_;
   var $color_new__1;
   var $codbar_;
   var $codlote_;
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
   var $form_vert_detalle_remisiones_compra = array();
   var $form_paginacao = 'total';
   var $lig_edit_lookup      = false;
   var $lig_edit_lookup_call = false;
   var $lig_edit_lookup_cb   = '';
   var $lig_edit_lookup_row  = '';
   var $is_calendar_app = false;
   var $Embutida_call  = false;
   var $Embutida_ronly = false;
   var $Embutida_proc  = false;
   var $Embutida_form  = false;
   var $Grid_editavel  = true;
   var $url_webhelp = '';
   var $nm_todas_criticas;
   var $Campos_Mens_erro;
   var $nm_new_label = array();
   var $record_insert_ok = false;
   var $record_delete_ok = false;
   var $NM_case_insensitive;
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
          if (isset($this->NM_ajax_info['param']['codbar_']))
          {
              $this->codbar_ = $this->NM_ajax_info['param']['codbar_'];
          }
          if (isset($this->NM_ajax_info['param']['codlote_']))
          {
              $this->codlote_ = $this->NM_ajax_info['param']['codlote_'];
          }
          if (isset($this->NM_ajax_info['param']['color_new_']))
          {
              $this->color_new_ = $this->NM_ajax_info['param']['color_new_'];
          }
          if (isset($this->NM_ajax_info['param']['comparado_']))
          {
              $this->comparado_ = $this->NM_ajax_info['param']['comparado_'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['dpp_art_']))
          {
              $this->dpp_art_ = $this->NM_ajax_info['param']['dpp_art_'];
          }
          if (isset($this->NM_ajax_info['param']['dscto_']))
          {
              $this->dscto_ = $this->NM_ajax_info['param']['dscto_'];
          }
          if (isset($this->NM_ajax_info['param']['faltante_']))
          {
              $this->faltante_ = $this->NM_ajax_info['param']['faltante_'];
          }
          if (isset($this->NM_ajax_info['param']['grupo_art_']))
          {
              $this->grupo_art_ = $this->NM_ajax_info['param']['grupo_art_'];
          }
          if (isset($this->NM_ajax_info['param']['id_']))
          {
              $this->id_ = $this->NM_ajax_info['param']['id_'];
          }
          if (isset($this->NM_ajax_info['param']['idcausacion_']))
          {
              $this->idcausacion_ = $this->NM_ajax_info['param']['idcausacion_'];
          }
          if (isset($this->NM_ajax_info['param']['imp_consumo_valor_']))
          {
              $this->imp_consumo_valor_ = $this->NM_ajax_info['param']['imp_consumo_valor_'];
          }
          if (isset($this->NM_ajax_info['param']['iva_']))
          {
              $this->iva_ = $this->NM_ajax_info['param']['iva_'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_row']))
          {
              $this->nmgp_refresh_row = $this->NM_ajax_info['param']['nmgp_refresh_row'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['nombre_art_']))
          {
              $this->nombre_art_ = $this->NM_ajax_info['param']['nombre_art_'];
          }
          if (isset($this->NM_ajax_info['param']['porcentaje_dscto_']))
          {
              $this->porcentaje_dscto_ = $this->NM_ajax_info['param']['porcentaje_dscto_'];
          }
          if (isset($this->NM_ajax_info['param']['recibida_']))
          {
              $this->recibida_ = $this->NM_ajax_info['param']['recibida_'];
          }
          if (isset($this->NM_ajax_info['param']['ref_pro_']))
          {
              $this->ref_pro_ = $this->NM_ajax_info['param']['ref_pro_'];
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
          if (isset($this->NM_ajax_info['param']['sobretasa_valor_']))
          {
              $this->sobretasa_valor_ = $this->NM_ajax_info['param']['sobretasa_valor_'];
          }
          if (isset($this->NM_ajax_info['param']['total_']))
          {
              $this->total_ = $this->NM_ajax_info['param']['total_'];
          }
          if (isset($this->NM_ajax_info['param']['un_medida_']))
          {
              $this->un_medida_ = $this->NM_ajax_info['param']['un_medida_'];
          }
          if (isset($this->NM_ajax_info['param']['valor_']))
          {
              $this->valor_ = $this->NM_ajax_info['param']['valor_'];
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
      $this->sc_conv_var['idcausacion'] = "idcausacion_";
      $this->sc_conv_var['articulo'] = "articulo_";
      $this->sc_conv_var['cantidad'] = "cantidad_";
      $this->sc_conv_var['valor'] = "valor_";
      $this->sc_conv_var['iva'] = "iva_";
      $this->sc_conv_var['dscto'] = "dscto_";
      $this->sc_conv_var['total'] = "total_";
      $this->sc_conv_var['observacion'] = "observacion_";
      $this->sc_conv_var['recibida'] = "recibida_";
      $this->sc_conv_var['faltante'] = "faltante_";
      $this->sc_conv_var['sobrante'] = "sobrante_";
      $this->sc_conv_var['consecutivotmp'] = "consecutivotmp_";
      $this->sc_conv_var['genera'] = "genera_";
      $this->sc_conv_var['nombre_art'] = "nombre_art_";
      $this->sc_conv_var['ref_pro'] = "ref_pro_";
      $this->sc_conv_var['dpp_art'] = "dpp_art_";
      $this->sc_conv_var['id_ordenc'] = "id_ordenc_";
      $this->sc_conv_var['un_medida'] = "un_medida_";
      $this->sc_conv_var['grupo_art'] = "grupo_art_";
      $this->sc_conv_var['comparado'] = "comparado_";
      $this->sc_conv_var['devolucion'] = "devolucion_";
      $this->sc_conv_var['valor_devolucion'] = "valor_devolucion_";
      $this->sc_conv_var['vr_costopromedio'] = "vr_costopromedio_";
      $this->sc_conv_var['dscto_siniva_devolucion'] = "dscto_siniva_devolucion_";
      $this->sc_conv_var['porcentaje_dscto'] = "porcentaje_dscto_";
      $this->sc_conv_var['imp_consumo_valor'] = "imp_consumo_valor_";
      $this->sc_conv_var['sobretasa_valor'] = "sobretasa_valor_";
      $this->sc_conv_var['idencaucompra'] = "idencaucompra_";
      $this->sc_conv_var['color_new'] = "color_new_";
      $this->sc_conv_var['codbar'] = "codbar_";
      $this->sc_conv_var['codlote'] = "codlote_";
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
      if (isset($this->busqueda) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['busqueda'] = $this->busqueda;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["busqueda"]) && isset($this->busqueda)) 
      {
          $_SESSION['busqueda'] = $this->busqueda;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["busqueda"]) && isset($this->busqueda)) 
      {
          $_SESSION['busqueda'] = $this->busqueda;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['embutida_parms']);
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
                 nm_limpa_str_detalle_remisiones_compra($cadapar[1]);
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
          if (isset($this->busqueda)) 
          {
              $_SESSION['busqueda'] = $this->busqueda;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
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
              $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->busqueda)) 
          {
              $_SESSION['busqueda'] = $this->busqueda;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new detalle_remisiones_compra_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['initialize'])
          {
              $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />

<?php


$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['detalle_remisiones_compra']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['detalle_remisiones_compra']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['detalle_remisiones_compra'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['detalle_remisiones_compra']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['detalle_remisiones_compra']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('detalle_remisiones_compra') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['detalle_remisiones_compra']['label'] = "detalle_remisiones_compra";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "detalle_remisiones_compra")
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



      $_SESSION['scriptcase']['error_icon']['detalle_remisiones_compra']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['detalle_remisiones_compra'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones_compra']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['detalle_remisiones_compra'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['detalle_remisiones_compra'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("detalle_remisiones_compra", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'detalle_remisiones_compra_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'detalle_remisiones_compra_help.txt');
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
          require_once($this->Ini->path_embutida . 'detalle_remisiones_compra/detalle_remisiones_compra_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "detalle_remisiones_compra_erro.class.php"); 
      }
      $this->Erro      = new detalle_remisiones_compra_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao']))
         { 
             if ($this->id_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['final'];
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
      $this->NM_case_insensitive = true;
      $this->sc_evento = $this->nmgp_opcao;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($this->sc_temp_busqueda)) {$this->sc_temp_busqueda = (isset($_SESSION['busqueda'])) ? $_SESSION['busqueda'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
   
      $nm_select = "select group_id from sec_users_groups where login = '$this->sc_temp_usr_login'"; 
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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

if(!empty ($this->dsv )){
	$grup=$this->dsv[0][0];
	if($grup==1){
		$this->sc_temp_busqueda = '';
	}else{
		$this->sc_temp_busqueda = ' and centrocost = '.$this->sc_temp_usr_empresa;
	}
}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_busqueda)) { $_SESSION['busqueda'] = $this->sc_temp_busqueda;}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
      }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- articulo_
      $this->field_config['articulo_']               = array();
      $this->field_config['articulo_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['articulo_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['articulo_']['symbol_dec'] = '';
      $this->field_config['articulo_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['articulo_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- recibida_
      $this->field_config['recibida_']               = array();
      $this->field_config['recibida_']['symbol_grp'] = ',';
      $this->field_config['recibida_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['recibida_']['symbol_dec'] = '.';
      $this->field_config['recibida_']['symbol_neg'] = '-';
      $this->field_config['recibida_']['format_neg'] = '2';
      //-- valor_
      $this->field_config['valor_']               = array();
      $this->field_config['valor_']['symbol_grp'] = ',';
      $this->field_config['valor_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_']['symbol_dec'] = '.';
      $this->field_config['valor_']['symbol_mon'] = '';
      $this->field_config['valor_']['format_pos'] = '3';
      $this->field_config['valor_']['format_neg'] = '';
      //-- porcentaje_dscto_
      $this->field_config['porcentaje_dscto_']               = array();
      $this->field_config['porcentaje_dscto_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['porcentaje_dscto_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['porcentaje_dscto_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['porcentaje_dscto_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['porcentaje_dscto_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dscto_
      $this->field_config['dscto_']               = array();
      $this->field_config['dscto_']['symbol_grp'] = ',';
      $this->field_config['dscto_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dscto_']['symbol_dec'] = '.';
      $this->field_config['dscto_']['symbol_mon'] = '';
      $this->field_config['dscto_']['format_pos'] = '3';
      $this->field_config['dscto_']['format_neg'] = '';
      //-- dpp_art_
      $this->field_config['dpp_art_']               = array();
      $this->field_config['dpp_art_']['symbol_grp'] = ',';
      $this->field_config['dpp_art_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dpp_art_']['symbol_dec'] = '.';
      $this->field_config['dpp_art_']['symbol_mon'] = '';
      $this->field_config['dpp_art_']['format_pos'] = '3';
      $this->field_config['dpp_art_']['format_neg'] = '';
      //-- iva_
      $this->field_config['iva_']               = array();
      $this->field_config['iva_']['symbol_grp'] = ',';
      $this->field_config['iva_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['iva_']['symbol_dec'] = '.';
      $this->field_config['iva_']['symbol_mon'] = '';
      $this->field_config['iva_']['format_pos'] = '3';
      $this->field_config['iva_']['format_neg'] = '';
      //-- total_
      $this->field_config['total_']               = array();
      $this->field_config['total_']['symbol_grp'] = ',';
      $this->field_config['total_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total_']['symbol_dec'] = '.';
      $this->field_config['total_']['symbol_mon'] = '';
      $this->field_config['total_']['format_pos'] = '3';
      $this->field_config['total_']['format_neg'] = '';
      //-- idcausacion_
      $this->field_config['idcausacion_']               = array();
      $this->field_config['idcausacion_']['symbol_grp'] = '';
      $this->field_config['idcausacion_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idcausacion_']['symbol_dec'] = '';
      $this->field_config['idcausacion_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idcausacion_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- grupo_art_
      $this->field_config['grupo_art_']               = array();
      $this->field_config['grupo_art_']['symbol_grp'] = '';
      $this->field_config['grupo_art_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['grupo_art_']['symbol_dec'] = '';
      $this->field_config['grupo_art_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['grupo_art_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- comparado_
      $this->field_config['comparado_']               = array();
      $this->field_config['comparado_']['symbol_grp'] = '';
      $this->field_config['comparado_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['comparado_']['symbol_dec'] = '';
      $this->field_config['comparado_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['comparado_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- imp_consumo_valor_
      $this->field_config['imp_consumo_valor_']               = array();
      $this->field_config['imp_consumo_valor_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['imp_consumo_valor_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['imp_consumo_valor_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['imp_consumo_valor_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['imp_consumo_valor_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['imp_consumo_valor_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- sobretasa_valor_
      $this->field_config['sobretasa_valor_']               = array();
      $this->field_config['sobretasa_valor_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['sobretasa_valor_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['sobretasa_valor_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['sobretasa_valor_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['sobretasa_valor_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['sobretasa_valor_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- faltante_
      $this->field_config['faltante_']               = array();
      $this->field_config['faltante_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['faltante_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['faltante_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['faltante_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['faltante_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_
      $this->field_config['id_']               = array();
      $this->field_config['id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_']['symbol_dec'] = '';
      $this->field_config['id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cantidad_
      $this->field_config['cantidad_']               = array();
      $this->field_config['cantidad_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cantidad_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cantidad_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['cantidad_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cantidad_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- sobrante_
      $this->field_config['sobrante_']               = array();
      $this->field_config['sobrante_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['sobrante_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['sobrante_']['symbol_dec'] = '';
      $this->field_config['sobrante_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['sobrante_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- consecutivotmp_
      $this->field_config['consecutivotmp_']               = array();
      $this->field_config['consecutivotmp_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['consecutivotmp_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['consecutivotmp_']['symbol_dec'] = '';
      $this->field_config['consecutivotmp_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['consecutivotmp_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- genera_
      $this->field_config['genera_']               = array();
      $this->field_config['genera_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['genera_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['genera_']['symbol_dec'] = '';
      $this->field_config['genera_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['genera_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_ordenc_
      $this->field_config['id_ordenc_']               = array();
      $this->field_config['id_ordenc_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_ordenc_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_ordenc_']['symbol_dec'] = '';
      $this->field_config['id_ordenc_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_ordenc_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- devolucion_
      $this->field_config['devolucion_']               = array();
      $this->field_config['devolucion_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['devolucion_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['devolucion_']['symbol_dec'] = '';
      $this->field_config['devolucion_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['devolucion_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor_devolucion_
      $this->field_config['valor_devolucion_']               = array();
      $this->field_config['valor_devolucion_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_devolucion_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_devolucion_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_devolucion_']['symbol_mon'] = '';
      $this->field_config['valor_devolucion_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_devolucion_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vr_costopromedio_
      $this->field_config['vr_costopromedio_']               = array();
      $this->field_config['vr_costopromedio_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vr_costopromedio_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vr_costopromedio_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vr_costopromedio_']['symbol_mon'] = '';
      $this->field_config['vr_costopromedio_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vr_costopromedio_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dscto_siniva_devolucion_
      $this->field_config['dscto_siniva_devolucion_']               = array();
      $this->field_config['dscto_siniva_devolucion_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dscto_siniva_devolucion_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dscto_siniva_devolucion_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dscto_siniva_devolucion_']['symbol_mon'] = '';
      $this->field_config['dscto_siniva_devolucion_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dscto_siniva_devolucion_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- idencaucompra_
      $this->field_config['idencaucompra_']               = array();
      $this->field_config['idencaucompra_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idencaucompra_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idencaucompra_']['symbol_dec'] = '';
      $this->field_config['idencaucompra_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idencaucompra_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_max_reg'] = $this->nmgp_max_line;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opc_edit'] = true;  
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
         detalle_remisiones_compra_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         detalle_remisiones_compra_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->idcausacion_)) { $this->nm_limpa_alfa($this->idcausacion_); }
         if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
         if (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
         if (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
         if (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
         if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
         if (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
         if (isset($this->faltante_)) { $this->nm_limpa_alfa($this->faltante_); }
         if (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
         if (isset($this->ref_pro_)) { $this->nm_limpa_alfa($this->ref_pro_); }
         if (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
         if (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
         if (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
         if (isset($this->comparado_)) { $this->nm_limpa_alfa($this->comparado_); }
         if (isset($this->porcentaje_dscto_)) { $this->nm_limpa_alfa($this->porcentaje_dscto_); }
         if (isset($this->imp_consumo_valor_)) { $this->nm_limpa_alfa($this->imp_consumo_valor_); }
         if (isset($this->sobretasa_valor_)) { $this->nm_limpa_alfa($this->sobretasa_valor_); }
         if (isset($this->color_new_)) { $this->nm_limpa_alfa($this->color_new_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert];
             $this->cantidad_ = $this->nmgp_dados_form['cantidad_']; 
             $this->observacion_ = $this->nmgp_dados_form['observacion_']; 
             $this->sobrante_ = $this->nmgp_dados_form['sobrante_']; 
             $this->consecutivotmp_ = $this->nmgp_dados_form['consecutivotmp_']; 
             $this->genera_ = $this->nmgp_dados_form['genera_']; 
             $this->id_ordenc_ = $this->nmgp_dados_form['id_ordenc_']; 
             $this->devolucion_ = $this->nmgp_dados_form['devolucion_']; 
             $this->valor_devolucion_ = $this->nmgp_dados_form['valor_devolucion_']; 
             $this->vr_costopromedio_ = $this->nmgp_dados_form['vr_costopromedio_']; 
             $this->dscto_siniva_devolucion_ = $this->nmgp_dados_form['dscto_siniva_devolucion_']; 
             $this->idencaucompra_ = $this->nmgp_dados_form['idencaucompra_']; 
             if ($this->nmgp_opcao == "incluir"){$this->codbar_ = $this->nmgp_dados_form['codbar_'];} 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_detalle_remisiones_compra']) || !is_array($this->NM_ajax_info['errList']['geral_detalle_remisiones_compra']))
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones_compra'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones_compra'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones_compra'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones_compra'][] = $this->Campos_Mens_erro;
                  }
                  $this->NM_gera_nav_page(); 
                  $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              }
         }
         else
         {
             $this->NM_commit_db();
         }
         if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_atualiz'] == "ok")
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
         detalle_remisiones_compra_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_articulo_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'articulo_');
          }
          if ('validate_ref_pro_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ref_pro_');
          }
          if ('validate_nombre_art_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_art_');
          }
          if ('validate_un_medida_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'un_medida_');
          }
          if ('validate_recibida_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'recibida_');
          }
          if ('validate_valor_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_');
          }
          if ('validate_porcentaje_dscto_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'porcentaje_dscto_');
          }
          if ('validate_dscto_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dscto_');
          }
          if ('validate_dpp_art_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dpp_art_');
          }
          if ('validate_iva_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva_');
          }
          if ('validate_total_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'total_');
          }
          if ('validate_color_new_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'color_new_');
          }
          if ('validate_codbar_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codbar_');
          }
          if ('validate_idcausacion_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'idcausacion_');
          }
          if ('validate_grupo_art_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'grupo_art_');
          }
          if ('validate_comparado_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'comparado_');
          }
          if ('validate_imp_consumo_valor_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'imp_consumo_valor_');
          }
          if ('validate_sobretasa_valor_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sobretasa_valor_');
          }
          if ('validate_codlote_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codlote_');
          }
          if ('validate_faltante_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'faltante_');
          }
          if ('validate_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_');
          }
          detalle_remisiones_compra_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_articulo_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_articulo_')))
          {
              if (isset($_GET['term'])) {
                  $this->articulo_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->articulo_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("articulo_");

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, concat(referencia_anter,'-',parte_numero,'-', nombre) FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND #upperI#concat(referencia_anter,'-',parte_numero,'-', nombre)#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'][] = $rs->fields[0];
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
          detalle_remisiones_compra_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         if ($this->nmgp_opcao == "recarga" && !isset($GLOBALS["codbar_" . $sc_seq_vert]))
         { 
             $GLOBALS["codbar_" . $sc_seq_vert] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['codbar_'];
         } 
         $this->articulo_ = $GLOBALS["articulo_" . $sc_seq_vert]; 
         $this->ref_pro_ = $GLOBALS["ref_pro_" . $sc_seq_vert]; 
         $this->nombre_art_ = $GLOBALS["nombre_art_" . $sc_seq_vert]; 
         $this->un_medida_ = $GLOBALS["un_medida_" . $sc_seq_vert]; 
         $this->recibida_ = $GLOBALS["recibida_" . $sc_seq_vert]; 
         $this->valor_ = $GLOBALS["valor_" . $sc_seq_vert]; 
         $this->porcentaje_dscto_ = $GLOBALS["porcentaje_dscto_" . $sc_seq_vert]; 
         $this->dscto_ = $GLOBALS["dscto_" . $sc_seq_vert]; 
         $this->dpp_art_ = $GLOBALS["dpp_art_" . $sc_seq_vert]; 
         $this->iva_ = $GLOBALS["iva_" . $sc_seq_vert]; 
         $this->total_ = $GLOBALS["total_" . $sc_seq_vert]; 
         $this->color_new_ = $GLOBALS["color_new_" . $sc_seq_vert]; 
         $this->codbar_ = $GLOBALS["codbar_" . $sc_seq_vert]; 
         $this->idcausacion_ = $GLOBALS["idcausacion_" . $sc_seq_vert]; 
         $this->grupo_art_ = $GLOBALS["grupo_art_" . $sc_seq_vert]; 
         $this->comparado_ = $GLOBALS["comparado_" . $sc_seq_vert]; 
         $this->imp_consumo_valor_ = $GLOBALS["imp_consumo_valor_" . $sc_seq_vert]; 
         $this->sobretasa_valor_ = $GLOBALS["sobretasa_valor_" . $sc_seq_vert]; 
         $this->codlote_ = $GLOBALS["codlote_" . $sc_seq_vert]; 
         $this->faltante_ = $GLOBALS["faltante_" . $sc_seq_vert]; 
         $this->id_ = $GLOBALS["id_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert];
             $this->cantidad_ = $this->nmgp_dados_form['cantidad_']; 
             $this->observacion_ = $this->nmgp_dados_form['observacion_']; 
             $this->sobrante_ = $this->nmgp_dados_form['sobrante_']; 
             $this->consecutivotmp_ = $this->nmgp_dados_form['consecutivotmp_']; 
             $this->genera_ = $this->nmgp_dados_form['genera_']; 
             $this->id_ordenc_ = $this->nmgp_dados_form['id_ordenc_']; 
             $this->devolucion_ = $this->nmgp_dados_form['devolucion_']; 
             $this->valor_devolucion_ = $this->nmgp_dados_form['valor_devolucion_']; 
             $this->vr_costopromedio_ = $this->nmgp_dados_form['vr_costopromedio_']; 
             $this->dscto_siniva_devolucion_ = $this->nmgp_dados_form['dscto_siniva_devolucion_']; 
             $this->idencaucompra_ = $this->nmgp_dados_form['idencaucompra_']; 
             if ($this->nmgp_opcao == "incluir"){$this->codbar_ = $this->nmgp_dados_form['codbar_'];} 
         }
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->idcausacion_)) { $this->nm_limpa_alfa($this->idcausacion_); }
         if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
         if (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
         if (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
         if (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
         if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
         if (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
         if (isset($this->faltante_)) { $this->nm_limpa_alfa($this->faltante_); }
         if (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
         if (isset($this->ref_pro_)) { $this->nm_limpa_alfa($this->ref_pro_); }
         if (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
         if (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
         if (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
         if (isset($this->comparado_)) { $this->nm_limpa_alfa($this->comparado_); }
         if (isset($this->porcentaje_dscto_)) { $this->nm_limpa_alfa($this->porcentaje_dscto_); }
         if (isset($this->imp_consumo_valor_)) { $this->nm_limpa_alfa($this->imp_consumo_valor_); }
         if (isset($this->sobretasa_valor_)) { $this->nm_limpa_alfa($this->sobretasa_valor_); }
         if (isset($this->color_new_)) { $this->nm_limpa_alfa($this->color_new_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['codbar_']) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_disabled'][$sc_seq_vert]['codbar_']))
             { 
                 $this->codbar_ = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['codbar_'];
             } 
             $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_disabled'] = array();
             $this->controle_form_vert(); 
             $this->nmgp_opcao = $sc_opc_salva; 
             if ($this->nmgp_opcao != "recarga"  && $this->nmgp_opcao != "muda_form" && ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != ""))
             {
                 $sc_todas_Crit .= (!empty($sc_todas_Crit)) ? "<br>" : ""; 
                 $sc_todas_Crit .= "<B>" . $this->Ini->Nm_lang['lang_errm_line'] . $sc_seq_vert . "</B>: "; 
                 $sc_todas_Crit .= $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros);
                 $this->Campos_Mens_erro = ""; 
             }
             if ($this->nmgp_opcao != "recarga") 
             {
                $this->nm_guardar_campos();
                $this->nm_formatar_campos();
             }
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['ref_pro_'] =  $this->ref_pro_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['nombre_art_'] =  $this->nombre_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['un_medida_'] =  $this->un_medida_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['recibida_'] =  $this->recibida_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['valor_'] =  $this->valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['porcentaje_dscto_'] =  $this->porcentaje_dscto_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dscto_'] =  $this->dscto_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dpp_art_'] =  $this->dpp_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['iva_'] =  $this->iva_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['color_new_'] =  $this->color_new_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['codbar_'] =  $this->codbar_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['idcausacion_'] =  $this->idcausacion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['grupo_art_'] =  $this->grupo_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['comparado_'] =  $this->comparado_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['imp_consumo_valor_'] =  $this->imp_consumo_valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['sobretasa_valor_'] =  $this->sobretasa_valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['codlote_'] =  $this->codlote_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['faltante_'] =  $this->faltante_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['cantidad_'] =  $this->cantidad_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['observacion_'] =  $this->observacion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['sobrante_'] =  $this->sobrante_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['consecutivotmp_'] =  $this->consecutivotmp_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['genera_'] =  $this->genera_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['id_ordenc_'] =  $this->id_ordenc_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['devolucion_'] =  $this->devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['valor_devolucion_'] =  $this->valor_devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['vr_costopromedio_'] =  $this->vr_costopromedio_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dscto_siniva_devolucion_'] =  $this->dscto_siniva_devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['idencaucompra_'] =  $this->idencaucompra_; 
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
          detalle_remisiones_compra_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_detalle_remisiones_compra);
          $this->NM_ajax_info['fldList']['id_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_']);
          $this->NM_close_db();
          detalle_remisiones_compra_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_articulo__onchange' == $this->NM_ajax_opcao)
          {
              $this->articulo__onChange();
          }
          if ('event_recibida__onchange' == $this->NM_ajax_opcao)
          {
              $this->recibida__onChange();
          }
          if ('event_valor__onchange' == $this->NM_ajax_opcao)
          {
              $this->valor__onChange();
          }
          $this->NM_close_db();
          detalle_remisiones_compra_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (isset($this->codbar_))
          { 
              $SV_codbar_ = $this->codbar_;
          } 
          $this->nm_tira_formatacao();
          if (isset($SV_codbar_) && $this->nmgp_opcao != "recarga")
          { 
              $this->codbar_ = $SV_codbar_;
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              detalle_remisiones_compra_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "detalle_remisiones_compra.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("") ?></TITLE>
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
<form name="Fdown" method="get" action="detalle_remisiones_compra_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="detalle_remisiones_compra"> 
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
           case 'articulo_':
               return "Ref. - Parte numero - Nombre";
               break;
           case 'ref_pro_':
               return "Ref. Prov";
               break;
           case 'nombre_art_':
               return "Nom.Etiqueta";
               break;
           case 'un_medida_':
               return "Und.";
               break;
           case 'recibida_':
               return "Cant. Recibida";
               break;
           case 'valor_':
               return "Valor";
               break;
           case 'porcentaje_dscto_':
               return "Dscto (%)";
               break;
           case 'dscto_':
               return "Dscto. Total";
               break;
           case 'dpp_art_':
               return "Otros Desctos.";
               break;
           case 'iva_':
               return "Iva";
               break;
           case 'total_':
               return "Total";
               break;
           case 'color_new_':
               return "Atributo";
               break;
           case 'codbar_':
               return "Serial";
               break;
           case 'idcausacion_':
               return "Idcausacion";
               break;
           case 'grupo_art_':
               return "Grupo Art";
               break;
           case 'comparado_':
               return "Comparado";
               break;
           case 'imp_consumo_valor_':
               return "Imp Consumo Valor";
               break;
           case 'sobretasa_valor_':
               return "Sobretasa Valor";
               break;
           case 'codlote_':
               return "Lote / FV";
               break;
           case 'faltante_':
               return "Faltante";
               break;
           case 'id_':
               return "Id";
               break;
           case 'cantidad_':
               return "Cant. OC";
               break;
           case 'observacion_':
               return "Observacion";
               break;
           case 'sobrante_':
               return "Sobrante";
               break;
           case 'consecutivotmp_':
               return "Consecutivotmp";
               break;
           case 'genera_':
               return "Genera";
               break;
           case 'id_ordenc_':
               return "Id Ordenc";
               break;
           case 'devolucion_':
               return "Devolucion";
               break;
           case 'valor_devolucion_':
               return "Valor Devolucion";
               break;
           case 'vr_costopromedio_':
               return "Vr Costopromedio";
               break;
           case 'dscto_siniva_devolucion_':
               return "Dscto Siniva Devolucion";
               break;
           case 'idencaucompra_':
               return "Idencaucompra";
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
              if (!isset($this->NM_ajax_info['errList']['geral_detalle_remisiones_compra']) || !is_array($this->NM_ajax_info['errList']['geral_detalle_remisiones_compra']))
              {
                  $this->NM_ajax_info['errList']['geral_detalle_remisiones_compra'] = array();
              }
              $this->NM_ajax_info['errList']['geral_detalle_remisiones_compra'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'articulo_' == $filtro)
        $this->ValidateField_articulo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ref_pro_' == $filtro)
        $this->ValidateField_ref_pro_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_art_' == $filtro)
        $this->ValidateField_nombre_art_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'un_medida_' == $filtro)
        $this->ValidateField_un_medida_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'recibida_' == $filtro)
        $this->ValidateField_recibida_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_' == $filtro)
        $this->ValidateField_valor_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'porcentaje_dscto_' == $filtro)
        $this->ValidateField_porcentaje_dscto_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dscto_' == $filtro)
        $this->ValidateField_dscto_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dpp_art_' == $filtro)
        $this->ValidateField_dpp_art_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva_' == $filtro)
        $this->ValidateField_iva_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total_' == $filtro)
        $this->ValidateField_total_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'color_new_' == $filtro)
        $this->ValidateField_color_new_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'codbar_' == $filtro)
        $this->ValidateField_codbar_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'idcausacion_' == $filtro)
        $this->ValidateField_idcausacion_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'grupo_art_' == $filtro)
        $this->ValidateField_grupo_art_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'comparado_' == $filtro)
        $this->ValidateField_comparado_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'imp_consumo_valor_' == $filtro)
        $this->ValidateField_imp_consumo_valor_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sobretasa_valor_' == $filtro)
        $this->ValidateField_sobretasa_valor_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'codlote_' == $filtro)
        $this->ValidateField_codlote_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'faltante_' == $filtro)
        $this->ValidateField_faltante_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_' == $filtro)
        $this->ValidateField_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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
                  $Campos_Crit .= "Ref. - Parte numero - Nombre: " . $this->Ini->Nm_lang['lang_errm_size']; 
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
                  $Campos_Crit .= "Ref. - Parte numero - Nombre; " ; 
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['php_cmp_required']['articulo_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['php_cmp_required']['articulo_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ref. - Parte numero - Nombre" ; 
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

    function ValidateField_ref_pro_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->ref_pro_) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Ref. Prov " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['ref_pro_']))
              {
                  $Campos_Erros['ref_pro_'] = array();
              }
              $Campos_Erros['ref_pro_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['ref_pro_']) || !is_array($this->NM_ajax_info['errList']['ref_pro_']))
              {
                  $this->NM_ajax_info['errList']['ref_pro_'] = array();
              }
              $this->NM_ajax_info['errList']['ref_pro_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ref_pro_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ref_pro_

    function ValidateField_nombre_art_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_art_) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nom.Etiqueta " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nombre_art_']))
              {
                  $Campos_Erros['nombre_art_'] = array();
              }
              $Campos_Erros['nombre_art_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nombre_art_']) || !is_array($this->NM_ajax_info['errList']['nombre_art_']))
              {
                  $this->NM_ajax_info['errList']['nombre_art_'] = array();
              }
              $this->NM_ajax_info['errList']['nombre_art_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombre_art_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombre_art_

    function ValidateField_un_medida_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->un_medida_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']) && !in_array($this->un_medida_, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['un_medida_']))
                   {
                       $Campos_Erros['un_medida_'] = array();
                   }
                   $Campos_Erros['un_medida_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['un_medida_']) || !is_array($this->NM_ajax_info['errList']['un_medida_']))
                   {
                       $this->NM_ajax_info['errList']['un_medida_'] = array();
                   }
                   $this->NM_ajax_info['errList']['un_medida_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'un_medida_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_un_medida_

    function ValidateField_recibida_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->recibida_ === "" || is_null($this->recibida_))  
      { 
          $this->recibida_ = 0;
          $this->sc_force_zero[] = 'recibida_';
      } 
      if (!empty($this->field_config['recibida_']['symbol_dec']))
      {
          nm_limpa_valor($this->recibida_, $this->field_config['recibida_']['symbol_dec'], $this->field_config['recibida_']['symbol_grp']) ; 
          if ('.' == substr($this->recibida_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->recibida_, 1)))
              {
                  $this->recibida_ = '';
              }
              else
              {
                  $this->recibida_ = '0' . $this->recibida_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->recibida_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->recibida_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant. Recibida: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['recibida_']))
                  {
                      $Campos_Erros['recibida_'] = array();
                  }
                  $Campos_Erros['recibida_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['recibida_']) || !is_array($this->NM_ajax_info['errList']['recibida_']))
                  {
                      $this->NM_ajax_info['errList']['recibida_'] = array();
                  }
                  $this->NM_ajax_info['errList']['recibida_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->recibida_, 8, 3, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cant. Recibida; " ; 
                  if (!isset($Campos_Erros['recibida_']))
                  {
                      $Campos_Erros['recibida_'] = array();
                  }
                  $Campos_Erros['recibida_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['recibida_']) || !is_array($this->NM_ajax_info['errList']['recibida_']))
                  {
                      $this->NM_ajax_info['errList']['recibida_'] = array();
                  }
                  $this->NM_ajax_info['errList']['recibida_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'recibida_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_recibida_

    function ValidateField_valor_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['valor_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp'], $this->field_config['valor_']['symbol_mon']); 
          nm_limpa_valor($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp']) ; 
          if ('.' == substr($this->valor_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_, 1)))
              {
                  $this->valor_ = '';
              }
              else
              {
                  $this->valor_ = '0' . $this->valor_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valor_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_']))
                  {
                      $Campos_Erros['valor_'] = array();
                  }
                  $Campos_Erros['valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_']) || !is_array($this->NM_ajax_info['errList']['valor_']))
                  {
                      $this->NM_ajax_info['errList']['valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor; " ; 
                  if (!isset($Campos_Erros['valor_']))
                  {
                      $Campos_Erros['valor_'] = array();
                  }
                  $Campos_Erros['valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_']) || !is_array($this->NM_ajax_info['errList']['valor_']))
                  {
                      $this->NM_ajax_info['errList']['valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['php_cmp_required']['valor_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['php_cmp_required']['valor_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Valor" ; 
              if (!isset($Campos_Erros['valor_']))
              {
                  $Campos_Erros['valor_'] = array();
              }
              $Campos_Erros['valor_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['valor_']) || !is_array($this->NM_ajax_info['errList']['valor_']))
                  {
                      $this->NM_ajax_info['errList']['valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'valor_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_valor_

    function ValidateField_porcentaje_dscto_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->porcentaje_dscto_ === "" || is_null($this->porcentaje_dscto_))  
      { 
          $this->porcentaje_dscto_ = 0;
          $this->sc_force_zero[] = 'porcentaje_dscto_';
      } 
      if (!empty($this->field_config['porcentaje_dscto_']['symbol_dec']))
      {
          nm_limpa_valor($this->porcentaje_dscto_, $this->field_config['porcentaje_dscto_']['symbol_dec'], $this->field_config['porcentaje_dscto_']['symbol_grp']) ; 
          if ('.' == substr($this->porcentaje_dscto_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->porcentaje_dscto_, 1)))
              {
                  $this->porcentaje_dscto_ = '';
              }
              else
              {
                  $this->porcentaje_dscto_ = '0' . $this->porcentaje_dscto_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->porcentaje_dscto_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->porcentaje_dscto_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['porcentaje_dscto_']))
                  {
                      $Campos_Erros['porcentaje_dscto_'] = array();
                  }
                  $Campos_Erros['porcentaje_dscto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['porcentaje_dscto_']) || !is_array($this->NM_ajax_info['errList']['porcentaje_dscto_']))
                  {
                      $this->NM_ajax_info['errList']['porcentaje_dscto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['porcentaje_dscto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->porcentaje_dscto_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto (%); " ; 
                  if (!isset($Campos_Erros['porcentaje_dscto_']))
                  {
                      $Campos_Erros['porcentaje_dscto_'] = array();
                  }
                  $Campos_Erros['porcentaje_dscto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['porcentaje_dscto_']) || !is_array($this->NM_ajax_info['errList']['porcentaje_dscto_']))
                  {
                      $this->NM_ajax_info['errList']['porcentaje_dscto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['porcentaje_dscto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'porcentaje_dscto_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_porcentaje_dscto_

    function ValidateField_dscto_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dscto_ === "" || is_null($this->dscto_))  
      { 
          $this->dscto_ = 0;
          $this->sc_force_zero[] = 'dscto_';
      } 
      if (!empty($this->field_config['dscto_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp'], $this->field_config['dscto_']['symbol_mon']); 
          nm_limpa_valor($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp']) ; 
          if ('.' == substr($this->dscto_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dscto_, 1)))
              {
                  $this->dscto_ = '';
              }
              else
              {
                  $this->dscto_ = '0' . $this->dscto_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dscto_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dscto_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto. Total: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dscto_']))
                  {
                      $Campos_Erros['dscto_'] = array();
                  }
                  $Campos_Erros['dscto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dscto_']) || !is_array($this->NM_ajax_info['errList']['dscto_']))
                  {
                      $this->NM_ajax_info['errList']['dscto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dscto_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto. Total; " ; 
                  if (!isset($Campos_Erros['dscto_']))
                  {
                      $Campos_Erros['dscto_'] = array();
                  }
                  $Campos_Erros['dscto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dscto_']) || !is_array($this->NM_ajax_info['errList']['dscto_']))
                  {
                      $this->NM_ajax_info['errList']['dscto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dscto_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dscto_

    function ValidateField_dpp_art_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dpp_art_ === "" || is_null($this->dpp_art_))  
      { 
          $this->dpp_art_ = 0;
          $this->sc_force_zero[] = 'dpp_art_';
      } 
      if (!empty($this->field_config['dpp_art_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp'], $this->field_config['dpp_art_']['symbol_mon']); 
          nm_limpa_valor($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp']) ; 
          if ('.' == substr($this->dpp_art_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dpp_art_, 1)))
              {
                  $this->dpp_art_ = '';
              }
              else
              {
                  $this->dpp_art_ = '0' . $this->dpp_art_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dpp_art_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dpp_art_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Desctos.: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dpp_art_']))
                  {
                      $Campos_Erros['dpp_art_'] = array();
                  }
                  $Campos_Erros['dpp_art_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dpp_art_']) || !is_array($this->NM_ajax_info['errList']['dpp_art_']))
                  {
                      $this->NM_ajax_info['errList']['dpp_art_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dpp_art_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dpp_art_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Desctos.; " ; 
                  if (!isset($Campos_Erros['dpp_art_']))
                  {
                      $Campos_Erros['dpp_art_'] = array();
                  }
                  $Campos_Erros['dpp_art_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dpp_art_']) || !is_array($this->NM_ajax_info['errList']['dpp_art_']))
                  {
                      $this->NM_ajax_info['errList']['dpp_art_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dpp_art_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dpp_art_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dpp_art_

    function ValidateField_iva_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->iva_ === "" || is_null($this->iva_))  
      { 
          $this->iva_ = 0;
          $this->sc_force_zero[] = 'iva_';
      } 
      if (!empty($this->field_config['iva_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp'], $this->field_config['iva_']['symbol_mon']); 
          nm_limpa_valor($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp']) ; 
          if ('.' == substr($this->iva_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->iva_, 1)))
              {
                  $this->iva_ = '';
              }
              else
              {
                  $this->iva_ = '0' . $this->iva_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->iva_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->iva_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Iva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['iva_']))
                  {
                      $Campos_Erros['iva_'] = array();
                  }
                  $Campos_Erros['iva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['iva_']) || !is_array($this->NM_ajax_info['errList']['iva_']))
                  {
                      $this->NM_ajax_info['errList']['iva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->iva_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Iva; " ; 
                  if (!isset($Campos_Erros['iva_']))
                  {
                      $Campos_Erros['iva_'] = array();
                  }
                  $Campos_Erros['iva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['iva_']) || !is_array($this->NM_ajax_info['errList']['iva_']))
                  {
                      $this->NM_ajax_info['errList']['iva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'iva_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_iva_

    function ValidateField_total_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->total_ === "" || is_null($this->total_))  
      { 
          $this->total_ = 0;
          $this->sc_force_zero[] = 'total_';
      } 
      if (!empty($this->field_config['total_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp'], $this->field_config['total_']['symbol_mon']); 
          nm_limpa_valor($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp']) ; 
          if ('.' == substr($this->total_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->total_, 1)))
              {
                  $this->total_ = '';
              }
              else
              {
                  $this->total_ = '0' . $this->total_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->total_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->total_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['total_']))
                  {
                      $Campos_Erros['total_'] = array();
                  }
                  $Campos_Erros['total_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['total_']) || !is_array($this->NM_ajax_info['errList']['total_']))
                  {
                      $this->NM_ajax_info['errList']['total_'] = array();
                  }
                  $this->NM_ajax_info['errList']['total_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->total_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total; " ; 
                  if (!isset($Campos_Erros['total_']))
                  {
                      $Campos_Erros['total_'] = array();
                  }
                  $Campos_Erros['total_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['total_']) || !is_array($this->NM_ajax_info['errList']['total_']))
                  {
                      $this->NM_ajax_info['errList']['total_'] = array();
                  }
                  $this->NM_ajax_info['errList']['total_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'total_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_total_

    function ValidateField_color_new_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->color_new_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']) && !in_array($this->color_new_, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['color_new_']))
                   {
                       $Campos_Erros['color_new_'] = array();
                   }
                   $Campos_Erros['color_new_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['color_new_']) || !is_array($this->NM_ajax_info['errList']['color_new_']))
                   {
                       $this->NM_ajax_info['errList']['color_new_'] = array();
                   }
                   $this->NM_ajax_info['errList']['color_new_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'color_new_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_color_new_

    function ValidateField_codbar_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->codbar_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'codbar_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_codbar_

    function ValidateField_idcausacion_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->idcausacion_ === "" || is_null($this->idcausacion_))  
      { 
          $this->idcausacion_ = 0;
          $this->sc_force_zero[] = 'idcausacion_';
      } 
      nm_limpa_numero($this->idcausacion_, $this->field_config['idcausacion_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->idcausacion_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->idcausacion_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Idcausacion: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['idcausacion_']))
                  {
                      $Campos_Erros['idcausacion_'] = array();
                  }
                  $Campos_Erros['idcausacion_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['idcausacion_']) || !is_array($this->NM_ajax_info['errList']['idcausacion_']))
                  {
                      $this->NM_ajax_info['errList']['idcausacion_'] = array();
                  }
                  $this->NM_ajax_info['errList']['idcausacion_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->idcausacion_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Idcausacion; " ; 
                  if (!isset($Campos_Erros['idcausacion_']))
                  {
                      $Campos_Erros['idcausacion_'] = array();
                  }
                  $Campos_Erros['idcausacion_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['idcausacion_']) || !is_array($this->NM_ajax_info['errList']['idcausacion_']))
                  {
                      $this->NM_ajax_info['errList']['idcausacion_'] = array();
                  }
                  $this->NM_ajax_info['errList']['idcausacion_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'idcausacion_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_idcausacion_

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

    function ValidateField_comparado_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->comparado_ === "" || is_null($this->comparado_))  
      { 
          $this->comparado_ = 0;
          $this->sc_force_zero[] = 'comparado_';
      } 
      nm_limpa_numero($this->comparado_, $this->field_config['comparado_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->comparado_ != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->comparado_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Comparado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['comparado_']))
                  {
                      $Campos_Erros['comparado_'] = array();
                  }
                  $Campos_Erros['comparado_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['comparado_']) || !is_array($this->NM_ajax_info['errList']['comparado_']))
                  {
                      $this->NM_ajax_info['errList']['comparado_'] = array();
                  }
                  $this->NM_ajax_info['errList']['comparado_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->comparado_, 3, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Comparado; " ; 
                  if (!isset($Campos_Erros['comparado_']))
                  {
                      $Campos_Erros['comparado_'] = array();
                  }
                  $Campos_Erros['comparado_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['comparado_']) || !is_array($this->NM_ajax_info['errList']['comparado_']))
                  {
                      $this->NM_ajax_info['errList']['comparado_'] = array();
                  }
                  $this->NM_ajax_info['errList']['comparado_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'comparado_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_comparado_

    function ValidateField_imp_consumo_valor_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->imp_consumo_valor_ === "" || is_null($this->imp_consumo_valor_))  
      { 
          $this->imp_consumo_valor_ = 0;
          $this->sc_force_zero[] = 'imp_consumo_valor_';
      } 
      if (!empty($this->field_config['imp_consumo_valor_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->imp_consumo_valor_, $this->field_config['imp_consumo_valor_']['symbol_dec'], $this->field_config['imp_consumo_valor_']['symbol_grp'], $this->field_config['imp_consumo_valor_']['symbol_mon']); 
          nm_limpa_valor($this->imp_consumo_valor_, $this->field_config['imp_consumo_valor_']['symbol_dec'], $this->field_config['imp_consumo_valor_']['symbol_grp']) ; 
          if ('.' == substr($this->imp_consumo_valor_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->imp_consumo_valor_, 1)))
              {
                  $this->imp_consumo_valor_ = '';
              }
              else
              {
                  $this->imp_consumo_valor_ = '0' . $this->imp_consumo_valor_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->imp_consumo_valor_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->imp_consumo_valor_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Imp Consumo Valor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['imp_consumo_valor_']))
                  {
                      $Campos_Erros['imp_consumo_valor_'] = array();
                  }
                  $Campos_Erros['imp_consumo_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['imp_consumo_valor_']) || !is_array($this->NM_ajax_info['errList']['imp_consumo_valor_']))
                  {
                      $this->NM_ajax_info['errList']['imp_consumo_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['imp_consumo_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->imp_consumo_valor_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Imp Consumo Valor; " ; 
                  if (!isset($Campos_Erros['imp_consumo_valor_']))
                  {
                      $Campos_Erros['imp_consumo_valor_'] = array();
                  }
                  $Campos_Erros['imp_consumo_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['imp_consumo_valor_']) || !is_array($this->NM_ajax_info['errList']['imp_consumo_valor_']))
                  {
                      $this->NM_ajax_info['errList']['imp_consumo_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['imp_consumo_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'imp_consumo_valor_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_imp_consumo_valor_

    function ValidateField_sobretasa_valor_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->sobretasa_valor_ === "" || is_null($this->sobretasa_valor_))  
      { 
          $this->sobretasa_valor_ = 0;
          $this->sc_force_zero[] = 'sobretasa_valor_';
      } 
      if (!empty($this->field_config['sobretasa_valor_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->sobretasa_valor_, $this->field_config['sobretasa_valor_']['symbol_dec'], $this->field_config['sobretasa_valor_']['symbol_grp'], $this->field_config['sobretasa_valor_']['symbol_mon']); 
          nm_limpa_valor($this->sobretasa_valor_, $this->field_config['sobretasa_valor_']['symbol_dec'], $this->field_config['sobretasa_valor_']['symbol_grp']) ; 
          if ('.' == substr($this->sobretasa_valor_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->sobretasa_valor_, 1)))
              {
                  $this->sobretasa_valor_ = '';
              }
              else
              {
                  $this->sobretasa_valor_ = '0' . $this->sobretasa_valor_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->sobretasa_valor_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->sobretasa_valor_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Sobretasa Valor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['sobretasa_valor_']))
                  {
                      $Campos_Erros['sobretasa_valor_'] = array();
                  }
                  $Campos_Erros['sobretasa_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['sobretasa_valor_']) || !is_array($this->NM_ajax_info['errList']['sobretasa_valor_']))
                  {
                      $this->NM_ajax_info['errList']['sobretasa_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['sobretasa_valor_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->sobretasa_valor_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Sobretasa Valor; " ; 
                  if (!isset($Campos_Erros['sobretasa_valor_']))
                  {
                      $Campos_Erros['sobretasa_valor_'] = array();
                  }
                  $Campos_Erros['sobretasa_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['sobretasa_valor_']) || !is_array($this->NM_ajax_info['errList']['sobretasa_valor_']))
                  {
                      $this->NM_ajax_info['errList']['sobretasa_valor_'] = array();
                  }
                  $this->NM_ajax_info['errList']['sobretasa_valor_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sobretasa_valor_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sobretasa_valor_

    function ValidateField_codlote_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->codlote_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'codlote_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_codlote_

    function ValidateField_faltante_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->faltante_ === "" || is_null($this->faltante_))  
      { 
          $this->faltante_ = 0;
          $this->sc_force_zero[] = 'faltante_';
      } 
      if (!empty($this->field_config['faltante_']['symbol_dec']))
      {
          nm_limpa_valor($this->faltante_, $this->field_config['faltante_']['symbol_dec'], $this->field_config['faltante_']['symbol_grp']) ; 
          if ('.' == substr($this->faltante_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->faltante_, 1)))
              {
                  $this->faltante_ = '';
              }
              else
              {
                  $this->faltante_ = '0' . $this->faltante_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->faltante_ != '')  
          { 
              $iTestSize = 12;
              if ('-' == substr($this->faltante_, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->faltante_, -1))
              {
                  $iTestSize++;
                  $this->faltante_ = '-' . substr($this->faltante_, 0, -1);
              }
              if (strlen($this->faltante_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Faltante: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['faltante_']))
                  {
                      $Campos_Erros['faltante_'] = array();
                  }
                  $Campos_Erros['faltante_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['faltante_']) || !is_array($this->NM_ajax_info['errList']['faltante_']))
                  {
                      $this->NM_ajax_info['errList']['faltante_'] = array();
                  }
                  $this->NM_ajax_info['errList']['faltante_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->faltante_, 9, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Faltante; " ; 
                  if (!isset($Campos_Erros['faltante_']))
                  {
                      $Campos_Erros['faltante_'] = array();
                  }
                  $Campos_Erros['faltante_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['faltante_']) || !is_array($this->NM_ajax_info['errList']['faltante_']))
                  {
                      $this->NM_ajax_info['errList']['faltante_'] = array();
                  }
                  $this->NM_ajax_info['errList']['faltante_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'faltante_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_faltante_

    function ValidateField_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_ === "" || is_null($this->id_))  
      { 
          $this->id_ = 0;
      } 
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_']))
                  {
                      $Campos_Erros['id_'] = array();
                  }
                  $Campos_Erros['id_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_']) || !is_array($this->NM_ajax_info['errList']['id_']))
                  {
                      $this->NM_ajax_info['errList']['id_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id; " ; 
                  if (!isset($Campos_Erros['id_']))
                  {
                      $Campos_Erros['id_'] = array();
                  }
                  $Campos_Erros['id_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_']) || !is_array($this->NM_ajax_info['errList']['id_']))
                  {
                      $this->NM_ajax_info['errList']['id_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_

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
    $this->nmgp_dados_form['articulo_'] = $this->articulo_;
    $this->nmgp_dados_form['ref_pro_'] = $this->ref_pro_;
    $this->nmgp_dados_form['nombre_art_'] = $this->nombre_art_;
    $this->nmgp_dados_form['un_medida_'] = $this->un_medida_;
    $this->nmgp_dados_form['recibida_'] = $this->recibida_;
    $this->nmgp_dados_form['valor_'] = $this->valor_;
    $this->nmgp_dados_form['porcentaje_dscto_'] = $this->porcentaje_dscto_;
    $this->nmgp_dados_form['dscto_'] = $this->dscto_;
    $this->nmgp_dados_form['dpp_art_'] = $this->dpp_art_;
    $this->nmgp_dados_form['iva_'] = $this->iva_;
    $this->nmgp_dados_form['total_'] = $this->total_;
    $this->nmgp_dados_form['color_new_'] = $this->color_new_;
    $this->nmgp_dados_form['codbar_'] = $this->codbar_;
    $this->nmgp_dados_form['idcausacion_'] = $this->idcausacion_;
    $this->nmgp_dados_form['grupo_art_'] = $this->grupo_art_;
    $this->nmgp_dados_form['comparado_'] = $this->comparado_;
    $this->nmgp_dados_form['imp_consumo_valor_'] = $this->imp_consumo_valor_;
    $this->nmgp_dados_form['sobretasa_valor_'] = $this->sobretasa_valor_;
    $this->nmgp_dados_form['codlote_'] = $this->codlote_;
    $this->nmgp_dados_form['faltante_'] = $this->faltante_;
    $this->nmgp_dados_form['id_'] = $this->id_;
    $this->nmgp_dados_form['cantidad_'] = $this->cantidad_;
    $this->nmgp_dados_form['observacion_'] = $this->observacion_;
    $this->nmgp_dados_form['sobrante_'] = $this->sobrante_;
    $this->nmgp_dados_form['consecutivotmp_'] = $this->consecutivotmp_;
    $this->nmgp_dados_form['genera_'] = $this->genera_;
    $this->nmgp_dados_form['id_ordenc_'] = $this->id_ordenc_;
    $this->nmgp_dados_form['devolucion_'] = $this->devolucion_;
    $this->nmgp_dados_form['valor_devolucion_'] = $this->valor_devolucion_;
    $this->nmgp_dados_form['vr_costopromedio_'] = $this->vr_costopromedio_;
    $this->nmgp_dados_form['dscto_siniva_devolucion_'] = $this->dscto_siniva_devolucion_;
    $this->nmgp_dados_form['idencaucompra_'] = $this->idencaucompra_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['articulo_'] = $this->articulo_;
      nm_limpa_numero($this->articulo_, $this->field_config['articulo_']['symbol_grp']) ; 
      $this->Before_unformat['recibida_'] = $this->recibida_;
      if (!empty($this->field_config['recibida_']['symbol_dec']))
      {
         nm_limpa_valor($this->recibida_, $this->field_config['recibida_']['symbol_dec'], $this->field_config['recibida_']['symbol_grp']);
      }
      $this->Before_unformat['valor_'] = $this->valor_;
      if (!empty($this->field_config['valor_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp'], $this->field_config['valor_']['symbol_mon']);
         nm_limpa_valor($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp']);
      }
      $this->Before_unformat['porcentaje_dscto_'] = $this->porcentaje_dscto_;
      if (!empty($this->field_config['porcentaje_dscto_']['symbol_dec']))
      {
         nm_limpa_valor($this->porcentaje_dscto_, $this->field_config['porcentaje_dscto_']['symbol_dec'], $this->field_config['porcentaje_dscto_']['symbol_grp']);
      }
      $this->Before_unformat['dscto_'] = $this->dscto_;
      if (!empty($this->field_config['dscto_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp'], $this->field_config['dscto_']['symbol_mon']);
         nm_limpa_valor($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp']);
      }
      $this->Before_unformat['dpp_art_'] = $this->dpp_art_;
      if (!empty($this->field_config['dpp_art_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp'], $this->field_config['dpp_art_']['symbol_mon']);
         nm_limpa_valor($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp']);
      }
      $this->Before_unformat['iva_'] = $this->iva_;
      if (!empty($this->field_config['iva_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp'], $this->field_config['iva_']['symbol_mon']);
         nm_limpa_valor($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp']);
      }
      $this->Before_unformat['total_'] = $this->total_;
      if (!empty($this->field_config['total_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp'], $this->field_config['total_']['symbol_mon']);
         nm_limpa_valor($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp']);
      }
      $this->Before_unformat['idcausacion_'] = $this->idcausacion_;
      nm_limpa_numero($this->idcausacion_, $this->field_config['idcausacion_']['symbol_grp']) ; 
      $this->Before_unformat['grupo_art_'] = $this->grupo_art_;
      nm_limpa_numero($this->grupo_art_, $this->field_config['grupo_art_']['symbol_grp']) ; 
      $this->Before_unformat['comparado_'] = $this->comparado_;
      nm_limpa_numero($this->comparado_, $this->field_config['comparado_']['symbol_grp']) ; 
      $this->Before_unformat['imp_consumo_valor_'] = $this->imp_consumo_valor_;
      if (!empty($this->field_config['imp_consumo_valor_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->imp_consumo_valor_, $this->field_config['imp_consumo_valor_']['symbol_dec'], $this->field_config['imp_consumo_valor_']['symbol_grp'], $this->field_config['imp_consumo_valor_']['symbol_mon']);
         nm_limpa_valor($this->imp_consumo_valor_, $this->field_config['imp_consumo_valor_']['symbol_dec'], $this->field_config['imp_consumo_valor_']['symbol_grp']);
      }
      $this->Before_unformat['sobretasa_valor_'] = $this->sobretasa_valor_;
      if (!empty($this->field_config['sobretasa_valor_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->sobretasa_valor_, $this->field_config['sobretasa_valor_']['symbol_dec'], $this->field_config['sobretasa_valor_']['symbol_grp'], $this->field_config['sobretasa_valor_']['symbol_mon']);
         nm_limpa_valor($this->sobretasa_valor_, $this->field_config['sobretasa_valor_']['symbol_dec'], $this->field_config['sobretasa_valor_']['symbol_grp']);
      }
      $this->Before_unformat['faltante_'] = $this->faltante_;
      if (!empty($this->field_config['faltante_']['symbol_dec']))
      {
         nm_limpa_valor($this->faltante_, $this->field_config['faltante_']['symbol_dec'], $this->field_config['faltante_']['symbol_grp']);
      }
      $this->Before_unformat['id_'] = $this->id_;
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      $this->Before_unformat['cantidad_'] = $this->cantidad_;
      if (!empty($this->field_config['cantidad_']['symbol_dec']))
      {
         nm_limpa_valor($this->cantidad_, $this->field_config['cantidad_']['symbol_dec'], $this->field_config['cantidad_']['symbol_grp']);
      }
      $this->Before_unformat['sobrante_'] = $this->sobrante_;
      nm_limpa_numero($this->sobrante_, $this->field_config['sobrante_']['symbol_grp']) ; 
      $this->Before_unformat['consecutivotmp_'] = $this->consecutivotmp_;
      nm_limpa_numero($this->consecutivotmp_, $this->field_config['consecutivotmp_']['symbol_grp']) ; 
      $this->Before_unformat['genera_'] = $this->genera_;
      nm_limpa_numero($this->genera_, $this->field_config['genera_']['symbol_grp']) ; 
      $this->Before_unformat['id_ordenc_'] = $this->id_ordenc_;
      nm_limpa_numero($this->id_ordenc_, $this->field_config['id_ordenc_']['symbol_grp']) ; 
      $this->Before_unformat['devolucion_'] = $this->devolucion_;
      nm_limpa_numero($this->devolucion_, $this->field_config['devolucion_']['symbol_grp']) ; 
      $this->Before_unformat['valor_devolucion_'] = $this->valor_devolucion_;
      if (!empty($this->field_config['valor_devolucion_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_devolucion_, $this->field_config['valor_devolucion_']['symbol_dec'], $this->field_config['valor_devolucion_']['symbol_grp'], $this->field_config['valor_devolucion_']['symbol_mon']);
         nm_limpa_valor($this->valor_devolucion_, $this->field_config['valor_devolucion_']['symbol_dec'], $this->field_config['valor_devolucion_']['symbol_grp']);
      }
      $this->Before_unformat['vr_costopromedio_'] = $this->vr_costopromedio_;
      if (!empty($this->field_config['vr_costopromedio_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vr_costopromedio_, $this->field_config['vr_costopromedio_']['symbol_dec'], $this->field_config['vr_costopromedio_']['symbol_grp'], $this->field_config['vr_costopromedio_']['symbol_mon']);
         nm_limpa_valor($this->vr_costopromedio_, $this->field_config['vr_costopromedio_']['symbol_dec'], $this->field_config['vr_costopromedio_']['symbol_grp']);
      }
      $this->Before_unformat['dscto_siniva_devolucion_'] = $this->dscto_siniva_devolucion_;
      if (!empty($this->field_config['dscto_siniva_devolucion_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto_siniva_devolucion_, $this->field_config['dscto_siniva_devolucion_']['symbol_dec'], $this->field_config['dscto_siniva_devolucion_']['symbol_grp'], $this->field_config['dscto_siniva_devolucion_']['symbol_mon']);
         nm_limpa_valor($this->dscto_siniva_devolucion_, $this->field_config['dscto_siniva_devolucion_']['symbol_dec'], $this->field_config['dscto_siniva_devolucion_']['symbol_grp']);
      }
      $this->Before_unformat['idencaucompra_'] = $this->idencaucompra_;
      nm_limpa_numero($this->idencaucompra_, $this->field_config['idencaucompra_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "articulo_")
      {
          nm_limpa_numero($this->articulo_, $this->field_config['articulo_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "recibida_")
      {
          if (!empty($this->field_config['recibida_']['symbol_dec']))
          {
             nm_limpa_valor($this->recibida_, $this->field_config['recibida_']['symbol_dec'], $this->field_config['recibida_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_")
      {
          if (!empty($this->field_config['valor_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp'], $this->field_config['valor_']['symbol_mon']);
             nm_limpa_valor($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "porcentaje_dscto_")
      {
          if (!empty($this->field_config['porcentaje_dscto_']['symbol_dec']))
          {
             nm_limpa_valor($this->porcentaje_dscto_, $this->field_config['porcentaje_dscto_']['symbol_dec'], $this->field_config['porcentaje_dscto_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dscto_")
      {
          if (!empty($this->field_config['dscto_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp'], $this->field_config['dscto_']['symbol_mon']);
             nm_limpa_valor($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dpp_art_")
      {
          if (!empty($this->field_config['dpp_art_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp'], $this->field_config['dpp_art_']['symbol_mon']);
             nm_limpa_valor($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "iva_")
      {
          if (!empty($this->field_config['iva_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp'], $this->field_config['iva_']['symbol_mon']);
             nm_limpa_valor($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total_")
      {
          if (!empty($this->field_config['total_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp'], $this->field_config['total_']['symbol_mon']);
             nm_limpa_valor($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "idcausacion_")
      {
          nm_limpa_numero($this->idcausacion_, $this->field_config['idcausacion_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "grupo_art_")
      {
          nm_limpa_numero($this->grupo_art_, $this->field_config['grupo_art_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "comparado_")
      {
          nm_limpa_numero($this->comparado_, $this->field_config['comparado_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "imp_consumo_valor_")
      {
          if (!empty($this->field_config['imp_consumo_valor_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->imp_consumo_valor_, $this->field_config['imp_consumo_valor_']['symbol_dec'], $this->field_config['imp_consumo_valor_']['symbol_grp'], $this->field_config['imp_consumo_valor_']['symbol_mon']);
             nm_limpa_valor($this->imp_consumo_valor_, $this->field_config['imp_consumo_valor_']['symbol_dec'], $this->field_config['imp_consumo_valor_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "sobretasa_valor_")
      {
          if (!empty($this->field_config['sobretasa_valor_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->sobretasa_valor_, $this->field_config['sobretasa_valor_']['symbol_dec'], $this->field_config['sobretasa_valor_']['symbol_grp'], $this->field_config['sobretasa_valor_']['symbol_mon']);
             nm_limpa_valor($this->sobretasa_valor_, $this->field_config['sobretasa_valor_']['symbol_dec'], $this->field_config['sobretasa_valor_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "faltante_")
      {
          if (!empty($this->field_config['faltante_']['symbol_dec']))
          {
             nm_limpa_valor($this->faltante_, $this->field_config['faltante_']['symbol_dec'], $this->field_config['faltante_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_")
      {
          nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cantidad_")
      {
          if (!empty($this->field_config['cantidad_']['symbol_dec']))
          {
             nm_limpa_valor($this->cantidad_, $this->field_config['cantidad_']['symbol_dec'], $this->field_config['cantidad_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "sobrante_")
      {
          nm_limpa_numero($this->sobrante_, $this->field_config['sobrante_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "consecutivotmp_")
      {
          nm_limpa_numero($this->consecutivotmp_, $this->field_config['consecutivotmp_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "genera_")
      {
          nm_limpa_numero($this->genera_, $this->field_config['genera_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_ordenc_")
      {
          nm_limpa_numero($this->id_ordenc_, $this->field_config['id_ordenc_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "devolucion_")
      {
          nm_limpa_numero($this->devolucion_, $this->field_config['devolucion_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor_devolucion_")
      {
          if (!empty($this->field_config['valor_devolucion_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_devolucion_, $this->field_config['valor_devolucion_']['symbol_dec'], $this->field_config['valor_devolucion_']['symbol_grp'], $this->field_config['valor_devolucion_']['symbol_mon']);
             nm_limpa_valor($this->valor_devolucion_, $this->field_config['valor_devolucion_']['symbol_dec'], $this->field_config['valor_devolucion_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vr_costopromedio_")
      {
          if (!empty($this->field_config['vr_costopromedio_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vr_costopromedio_, $this->field_config['vr_costopromedio_']['symbol_dec'], $this->field_config['vr_costopromedio_']['symbol_grp'], $this->field_config['vr_costopromedio_']['symbol_mon']);
             nm_limpa_valor($this->vr_costopromedio_, $this->field_config['vr_costopromedio_']['symbol_dec'], $this->field_config['vr_costopromedio_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dscto_siniva_devolucion_")
      {
          if (!empty($this->field_config['dscto_siniva_devolucion_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dscto_siniva_devolucion_, $this->field_config['dscto_siniva_devolucion_']['symbol_dec'], $this->field_config['dscto_siniva_devolucion_']['symbol_grp'], $this->field_config['dscto_siniva_devolucion_']['symbol_mon']);
             nm_limpa_valor($this->dscto_siniva_devolucion_, $this->field_config['dscto_siniva_devolucion_']['symbol_dec'], $this->field_config['dscto_siniva_devolucion_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "idencaucompra_")
      {
          nm_limpa_numero($this->idencaucompra_, $this->field_config['idencaucompra_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->articulo_ || (!empty($format_fields) && isset($format_fields['articulo_'])))
      {
          nmgp_Form_Num_Val($this->articulo_, $this->field_config['articulo_']['symbol_grp'], $this->field_config['articulo_']['symbol_dec'], "0", "S", $this->field_config['articulo_']['format_neg'], "", "", "-", $this->field_config['articulo_']['symbol_fmt']) ; 
      }
      if ('' !== $this->recibida_ || (!empty($format_fields) && isset($format_fields['recibida_'])))
      {
          nmgp_Form_Num_Val($this->recibida_, $this->field_config['recibida_']['symbol_grp'], $this->field_config['recibida_']['symbol_dec'], "3", "S", $this->field_config['recibida_']['format_neg'], "", "", "-", $this->field_config['recibida_']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor_ || (!empty($format_fields) && isset($format_fields['valor_'])))
      {
          nmgp_Form_Num_Val($this->valor_, $this->field_config['valor_']['symbol_grp'], $this->field_config['valor_']['symbol_dec'], "2", "S", $this->field_config['valor_']['format_neg'], "", "", "-", $this->field_config['valor_']['symbol_fmt']) ; 
      }
      if ('' !== $this->porcentaje_dscto_ || (!empty($format_fields) && isset($format_fields['porcentaje_dscto_'])))
      {
          nmgp_Form_Num_Val($this->porcentaje_dscto_, $this->field_config['porcentaje_dscto_']['symbol_grp'], $this->field_config['porcentaje_dscto_']['symbol_dec'], "2", "S", $this->field_config['porcentaje_dscto_']['format_neg'], "", "", "-", $this->field_config['porcentaje_dscto_']['symbol_fmt']) ; 
      }
      if ('' !== $this->dscto_ || (!empty($format_fields) && isset($format_fields['dscto_'])))
      {
          nmgp_Form_Num_Val($this->dscto_, $this->field_config['dscto_']['symbol_grp'], $this->field_config['dscto_']['symbol_dec'], "2", "S", $this->field_config['dscto_']['format_neg'], "", "", "-", $this->field_config['dscto_']['symbol_fmt']) ; 
      }
      if ('' !== $this->dpp_art_ || (!empty($format_fields) && isset($format_fields['dpp_art_'])))
      {
          nmgp_Form_Num_Val($this->dpp_art_, $this->field_config['dpp_art_']['symbol_grp'], $this->field_config['dpp_art_']['symbol_dec'], "2", "S", $this->field_config['dpp_art_']['format_neg'], "", "", "-", $this->field_config['dpp_art_']['symbol_fmt']) ; 
      }
      if ('' !== $this->iva_ || (!empty($format_fields) && isset($format_fields['iva_'])))
      {
          nmgp_Form_Num_Val($this->iva_, $this->field_config['iva_']['symbol_grp'], $this->field_config['iva_']['symbol_dec'], "0", "S", $this->field_config['iva_']['format_neg'], "", "", "-", $this->field_config['iva_']['symbol_fmt']) ; 
      }
      if ('' !== $this->total_ || (!empty($format_fields) && isset($format_fields['total_'])))
      {
          nmgp_Form_Num_Val($this->total_, $this->field_config['total_']['symbol_grp'], $this->field_config['total_']['symbol_dec'], "2", "S", $this->field_config['total_']['format_neg'], "", "", "-", $this->field_config['total_']['symbol_fmt']) ; 
      }
      if ('' !== $this->idcausacion_ || (!empty($format_fields) && isset($format_fields['idcausacion_'])))
      {
          nmgp_Form_Num_Val($this->idcausacion_, $this->field_config['idcausacion_']['symbol_grp'], $this->field_config['idcausacion_']['symbol_dec'], "0", "S", $this->field_config['idcausacion_']['format_neg'], "", "", "-", $this->field_config['idcausacion_']['symbol_fmt']) ; 
      }
      if ('' !== $this->grupo_art_ || (!empty($format_fields) && isset($format_fields['grupo_art_'])))
      {
          nmgp_Form_Num_Val($this->grupo_art_, $this->field_config['grupo_art_']['symbol_grp'], $this->field_config['grupo_art_']['symbol_dec'], "0", "S", $this->field_config['grupo_art_']['format_neg'], "", "", "-", $this->field_config['grupo_art_']['symbol_fmt']) ; 
      }
      if ('' !== $this->comparado_ || (!empty($format_fields) && isset($format_fields['comparado_'])))
      {
          nmgp_Form_Num_Val($this->comparado_, $this->field_config['comparado_']['symbol_grp'], $this->field_config['comparado_']['symbol_dec'], "0", "S", $this->field_config['comparado_']['format_neg'], "", "", "-", $this->field_config['comparado_']['symbol_fmt']) ; 
      }
      if ('' !== $this->imp_consumo_valor_ || (!empty($format_fields) && isset($format_fields['imp_consumo_valor_'])))
      {
          nmgp_Form_Num_Val($this->imp_consumo_valor_, $this->field_config['imp_consumo_valor_']['symbol_grp'], $this->field_config['imp_consumo_valor_']['symbol_dec'], "2", "S", $this->field_config['imp_consumo_valor_']['format_neg'], "", "", "-", $this->field_config['imp_consumo_valor_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['imp_consumo_valor_']['symbol_mon'];
          $this->sc_add_currency($this->imp_consumo_valor_, $sMonSymb, $this->field_config['imp_consumo_valor_']['format_pos']); 
      }
      if ('' !== $this->sobretasa_valor_ || (!empty($format_fields) && isset($format_fields['sobretasa_valor_'])))
      {
          nmgp_Form_Num_Val($this->sobretasa_valor_, $this->field_config['sobretasa_valor_']['symbol_grp'], $this->field_config['sobretasa_valor_']['symbol_dec'], "2", "S", $this->field_config['sobretasa_valor_']['format_neg'], "", "", "-", $this->field_config['sobretasa_valor_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['sobretasa_valor_']['symbol_mon'];
          $this->sc_add_currency($this->sobretasa_valor_, $sMonSymb, $this->field_config['sobretasa_valor_']['format_pos']); 
      }
      if ('' !== $this->faltante_ || (!empty($format_fields) && isset($format_fields['faltante_'])))
      {
          nmgp_Form_Num_Val($this->faltante_, $this->field_config['faltante_']['symbol_grp'], $this->field_config['faltante_']['symbol_dec'], "2", "S", $this->field_config['faltante_']['format_neg'], "", "", "-", $this->field_config['faltante_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_ || (!empty($format_fields) && isset($format_fields['id_'])))
      {
          nmgp_Form_Num_Val($this->id_, $this->field_config['id_']['symbol_grp'], $this->field_config['id_']['symbol_dec'], "0", "S", $this->field_config['id_']['format_neg'], "", "", "-", $this->field_config['id_']['symbol_fmt']) ; 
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
              $this->NM_ajax_info['fldList']['id_']['keyVal'] = detalle_remisiones_compra_pack_protect_string($this->nmgp_dados_form['id_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['articulo_']) && $this->NM_ajax_changed['articulo_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['articulo_'] = $this->articulo_;
                  }
                  if (isset($this->NM_ajax_changed['ref_pro_']) && $this->NM_ajax_changed['ref_pro_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['ref_pro_'] = $this->ref_pro_;
                  }
                  if (isset($this->NM_ajax_changed['nombre_art_']) && $this->NM_ajax_changed['nombre_art_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['nombre_art_'] = $this->nombre_art_;
                  }
                  if (isset($this->NM_ajax_changed['un_medida_']) && $this->NM_ajax_changed['un_medida_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['un_medida_'] = $this->un_medida_;
                  }
                  if (isset($this->NM_ajax_changed['recibida_']) && $this->NM_ajax_changed['recibida_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['recibida_'] = $this->recibida_;
                  }
                  if (isset($this->NM_ajax_changed['valor_']) && $this->NM_ajax_changed['valor_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['valor_'] = $this->valor_;
                  }
                  if (isset($this->NM_ajax_changed['porcentaje_dscto_']) && $this->NM_ajax_changed['porcentaje_dscto_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['porcentaje_dscto_'] = $this->porcentaje_dscto_;
                  }
                  if (isset($this->NM_ajax_changed['dscto_']) && $this->NM_ajax_changed['dscto_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['dscto_'] = $this->dscto_;
                  }
                  if (isset($this->NM_ajax_changed['dpp_art_']) && $this->NM_ajax_changed['dpp_art_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['dpp_art_'] = $this->dpp_art_;
                  }
                  if (isset($this->NM_ajax_changed['iva_']) && $this->NM_ajax_changed['iva_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['iva_'] = $this->iva_;
                  }
                  if (isset($this->NM_ajax_changed['total_']) && $this->NM_ajax_changed['total_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['total_'] = $this->total_;
                  }
                  if (isset($this->NM_ajax_changed['color_new_']) && $this->NM_ajax_changed['color_new_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['color_new_'] = $this->color_new_;
                  }
                  if (isset($this->NM_ajax_changed['codbar_']) && $this->NM_ajax_changed['codbar_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['codbar_'] = $this->codbar_;
                  }
                  if (isset($this->NM_ajax_changed['idcausacion_']) && $this->NM_ajax_changed['idcausacion_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['idcausacion_'] = $this->idcausacion_;
                  }
                  if (isset($this->NM_ajax_changed['grupo_art_']) && $this->NM_ajax_changed['grupo_art_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['grupo_art_'] = $this->grupo_art_;
                  }
                  if (isset($this->NM_ajax_changed['comparado_']) && $this->NM_ajax_changed['comparado_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['comparado_'] = $this->comparado_;
                  }
                  if (isset($this->NM_ajax_changed['imp_consumo_valor_']) && $this->NM_ajax_changed['imp_consumo_valor_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['imp_consumo_valor_'] = $this->imp_consumo_valor_;
                  }
                  if (isset($this->NM_ajax_changed['sobretasa_valor_']) && $this->NM_ajax_changed['sobretasa_valor_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['sobretasa_valor_'] = $this->sobretasa_valor_;
                  }
                  if (isset($this->NM_ajax_changed['codlote_']) && $this->NM_ajax_changed['codlote_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['codlote_'] = $this->codlote_;
                  }
                  if (isset($this->NM_ajax_changed['faltante_']) && $this->NM_ajax_changed['faltante_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['faltante_'] = $this->faltante_;
                  }
                  if (isset($this->NM_ajax_changed['id_']) && $this->NM_ajax_changed['id_'])
                  {
                      $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['id_'] = $this->id_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['ref_pro_'] = $this->ref_pro_;
              $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['nombre_art_'] = $this->nombre_art_;
              $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['codbar_'] = $this->codbar_;
              $this->form_vert_detalle_remisiones_compra[$this->nmgp_refresh_row]['codlote_'] = $this->codlote_;
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_detalle_remisiones_compra);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_detalle_remisiones_compra as $sc_seq_vert => $aRecData)
          {
              $this->loadRecordState($sc_seq_vert);
              if ('navigate_form' == $this->NM_ajax_opcao) {
                  $this->NM_ajax_info['buttonDisplayVert'][] = array(
                      'seq'      => $sc_seq_vert,
                      'gridView' => true,
                      'delete'   => $this->nmgp_botoes['delete'],
                      'update'   => $this->nmgp_botoes['update'],
                  );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("articulo_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['articulo_']);
                  $this->articulo_ = $sTmpValue;
                  $this->nm_clear_val('articulo_');
                  $sTmpValue = $this->articulo_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, concat(referencia_anter,'-',parte_numero,'-', nombre) FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['articulo_'])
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
              $aLookup[] = array(detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['articulo_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['articulo_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['articulo_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['articulo_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['articulo_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][detalle_remisiones_compra_pack_protect_string($aRecData['articulo_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ref_pro_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['ref_pro_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['ref_pro_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_art_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['nombre_art_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['nombre_art_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("un_medida_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['un_medida_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array(); 
}
if ('autocomp_' != substr($this->NM_ajax_opcao, 0, 9))
{
   $this->articulo_ = $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['articulo_'];
   $this->articulo_ = $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['articulo_'];
}
$aLookup[] = array(detalle_remisiones_compra_pack_protect_string('0') => str_replace('<', '&lt;',detalle_remisiones_compra_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'][] = '0';
if ($this->articulo_ != "" && $this->articulo_ != "")
{ 
   $this->nm_clear_val("articulo_");
   $this->nm_clear_val("articulo_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->articulo_ AND unidad != '')  UNION  (SELECT conversion_id, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = conversion_id) FROM articulo where idarticulo = $this->articulo_ AND conversion_id != '')";

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"un_medida_\"";
          if (isset($this->NM_ajax_info['select_html']['un_medida_']) && !empty($this->NM_ajax_info['select_html']['un_medida_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['un_medida_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['un_medida_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['un_medida_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['un_medida_' . $sc_seq_vert]['valList'][$i] = detalle_remisiones_compra_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['un_medida_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['un_medida_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['un_medida_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("recibida_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['recibida_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['recibida_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['valor_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['valor_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("porcentaje_dscto_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['porcentaje_dscto_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dscto_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['dscto_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['dscto_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dpp_art_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['dpp_art_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['dpp_art_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("iva_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['iva_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['iva_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("total_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['total_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['total_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("color_new_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['color_new_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, nombre  FROM colores  ORDER BY nombre";

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"color_new_\"";
          if (isset($this->NM_ajax_info['select_html']['color_new_']) && !empty($this->NM_ajax_info['select_html']['color_new_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['color_new_']) . "\";");
          }
          $sLookup = '';
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {
                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
                  $this->NM_ajax_info['fldList']['color_new_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['color_new_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['color_new_' . $sc_seq_vert]['valList'][$i] = detalle_remisiones_compra_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['color_new_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['color_new_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['color_new_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("codbar_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['codbar_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_price-tag-1_3339025 (1).png"))
          { 
              $codbar_ = "&nbsp;" ;  
          } 
          else 
          { 
              $codbar_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_price-tag-1_3339025 (1).png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_barr_edit . "', '$this->nm_location', 'inputarticulocod*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['articulo_'] . "*scoutcondition*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['id_'] . "*scoutcausa_var*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['idcausacion_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinS*scout', '', '_self', '0', '0', 'form_cod_barr')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $codbar_ . "</font></a>";
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['codbar_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagehtml',
                       'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idcausacion_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['idcausacion_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['idcausacion_' . $sc_seq_vert] = array(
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("comparado_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['comparado_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['comparado_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("imp_consumo_valor_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['imp_consumo_valor_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['imp_consumo_valor_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sobretasa_valor_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['sobretasa_valor_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['sobretasa_valor_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("codlote_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['codlote_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_commerce_and_shopping_loupe_bar_code_barcode_supermarket_4903880 (1).png"))
          { 
              $codlote_ = "&nbsp;" ;  
          } 
          else 
          { 
              $codlote_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_commerce_and_shopping_loupe_bar_code_barcode_supermarket_4903880 (1).png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_lotes_compra_edit . "', '$this->nm_location', 'idma*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['id_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_cod_lotes_compra')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $codlote_ . "</font></a>";
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['codlote_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagehtml',
                       'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("faltante_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['faltante_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['faltante_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['upload_dir'][$fieldName][] = $newName;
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
          $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_color_new_ = $this->color_new_;
}
  if($this->color_new_ >0){
	$this->nmgp_cmp_hidden["color_new_"] = "on"; $this->NM_ajax_info['fieldDisplay']['color_new_'] = 'on';
	}else{
	$this->nmgp_cmp_hidden["color_new_"] = "off"; $this->NM_ajax_info['fieldDisplay']['color_new_'] = 'off';
	}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_color_new_ != $this->color_new_ || (isset($bFlagRead_color_new_) && $bFlagRead_color_new_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['color_new_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['color_new_' . $this->nmgp_refresh_row]['valList'] = array($this->color_new_);
        $this->NM_ajax_changed['color_new_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  echo "<style>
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
}
</style>";


$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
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
      $this->recibida_ = str_replace($sc_parm1, $sc_parm2, $this->recibida_); 
      $this->valor_ = str_replace($sc_parm1, $sc_parm2, $this->valor_); 
      $this->porcentaje_dscto_ = str_replace($sc_parm1, $sc_parm2, $this->porcentaje_dscto_); 
      $this->dscto_ = str_replace($sc_parm1, $sc_parm2, $this->dscto_); 
      $this->dpp_art_ = str_replace($sc_parm1, $sc_parm2, $this->dpp_art_); 
      $this->iva_ = str_replace($sc_parm1, $sc_parm2, $this->iva_); 
      $this->total_ = str_replace($sc_parm1, $sc_parm2, $this->total_); 
      $this->imp_consumo_valor_ = str_replace($sc_parm1, $sc_parm2, $this->imp_consumo_valor_); 
      $this->sobretasa_valor_ = str_replace($sc_parm1, $sc_parm2, $this->sobretasa_valor_); 
      $this->faltante_ = str_replace($sc_parm1, $sc_parm2, $this->faltante_); 
      $this->cantidad_ = str_replace($sc_parm1, $sc_parm2, $this->cantidad_); 
      $this->valor_devolucion_ = str_replace($sc_parm1, $sc_parm2, $this->valor_devolucion_); 
      $this->vr_costopromedio_ = str_replace($sc_parm1, $sc_parm2, $this->vr_costopromedio_); 
      $this->dscto_siniva_devolucion_ = str_replace($sc_parm1, $sc_parm2, $this->dscto_siniva_devolucion_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->recibida_ = "'" . $this->recibida_ . "'";
      $this->valor_ = "'" . $this->valor_ . "'";
      $this->porcentaje_dscto_ = "'" . $this->porcentaje_dscto_ . "'";
      $this->dscto_ = "'" . $this->dscto_ . "'";
      $this->dpp_art_ = "'" . $this->dpp_art_ . "'";
      $this->iva_ = "'" . $this->iva_ . "'";
      $this->total_ = "'" . $this->total_ . "'";
      $this->imp_consumo_valor_ = "'" . $this->imp_consumo_valor_ . "'";
      $this->sobretasa_valor_ = "'" . $this->sobretasa_valor_ . "'";
      $this->faltante_ = "'" . $this->faltante_ . "'";
      $this->cantidad_ = "'" . $this->cantidad_ . "'";
      $this->valor_devolucion_ = "'" . $this->valor_devolucion_ . "'";
      $this->vr_costopromedio_ = "'" . $this->vr_costopromedio_ . "'";
      $this->dscto_siniva_devolucion_ = "'" . $this->dscto_siniva_devolucion_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->recibida_ = str_replace("'", "", $this->recibida_); 
      $this->valor_ = str_replace("'", "", $this->valor_); 
      $this->porcentaje_dscto_ = str_replace("'", "", $this->porcentaje_dscto_); 
      $this->dscto_ = str_replace("'", "", $this->dscto_); 
      $this->dpp_art_ = str_replace("'", "", $this->dpp_art_); 
      $this->iva_ = str_replace("'", "", $this->iva_); 
      $this->total_ = str_replace("'", "", $this->total_); 
      $this->imp_consumo_valor_ = str_replace("'", "", $this->imp_consumo_valor_); 
      $this->sobretasa_valor_ = str_replace("'", "", $this->sobretasa_valor_); 
      $this->faltante_ = str_replace("'", "", $this->faltante_); 
      $this->cantidad_ = str_replace("'", "", $this->cantidad_); 
      $this->valor_devolucion_ = str_replace("'", "", $this->valor_devolucion_); 
      $this->vr_costopromedio_ = str_replace("'", "", $this->vr_costopromedio_); 
      $this->dscto_siniva_devolucion_ = str_replace("'", "", $this->dscto_siniva_devolucion_); 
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
      $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_dpp_art_ = $this->dpp_art_;
    $original_dscto_ = $this->dscto_;
    $original_faltante_ = $this->faltante_;
    $original_idcausacion_ = $this->idcausacion_;
    $original_iva_ = $this->iva_;
    $original_porcentaje_dscto_ = $this->porcentaje_dscto_;
    $original_recibida_ = $this->recibida_;
    $original_total_ = $this->total_;
    $original_valor_ = $this->valor_;
}
  $this->verificar_causacion();
$this->calculo_descuento();
$this->calculo_total();
$this->faltante_ =$this->recibida_ ;



if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_dpp_art_ != $this->dpp_art_ || (isset($bFlagRead_dpp_art_) && $bFlagRead_dpp_art_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dpp_art_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['dpp_art_' . $this->nmgp_refresh_row]['valList'] = array($this->dpp_art_);
        $this->NM_ajax_changed['dpp_art_'] = true;
    }
    if (($original_dscto_ != $this->dscto_ || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->dscto_);
        $this->NM_ajax_changed['dscto_'] = true;
    }
    if (($original_faltante_ != $this->faltante_ || (isset($bFlagRead_faltante_) && $bFlagRead_faltante_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['faltante_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['faltante_' . $this->nmgp_refresh_row]['valList'] = array($this->faltante_);
        $this->NM_ajax_changed['faltante_'] = true;
    }
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
    if (($original_iva_ != $this->iva_ || (isset($bFlagRead_iva_) && $bFlagRead_iva_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['iva_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['iva_' . $this->nmgp_refresh_row]['valList'] = array($this->iva_);
        $this->NM_ajax_changed['iva_'] = true;
    }
    if (($original_porcentaje_dscto_ != $this->porcentaje_dscto_ || (isset($bFlagRead_porcentaje_dscto_) && $bFlagRead_porcentaje_dscto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->porcentaje_dscto_);
        $this->NM_ajax_changed['porcentaje_dscto_'] = true;
    }
    if (($original_recibida_ != $this->recibida_ || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['valList'] = array($this->recibida_);
        $this->NM_ajax_changed['recibida_'] = true;
    }
    if (($original_total_ != $this->total_ || (isset($bFlagRead_total_) && $bFlagRead_total_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['valList'] = array($this->total_);
        $this->NM_ajax_changed['total_'] = true;
    }
    if (($original_valor_ != $this->valor_ || (isset($bFlagRead_valor_) && $bFlagRead_valor_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['valor_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['valor_' . $this->nmgp_refresh_row]['valList'] = array($this->valor_);
        $this->NM_ajax_changed['valor_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_dpp_art_ = $this->dpp_art_;
    $original_dscto_ = $this->dscto_;
    $original_faltante_ = $this->faltante_;
    $original_idcausacion_ = $this->idcausacion_;
    $original_iva_ = $this->iva_;
    $original_porcentaje_dscto_ = $this->porcentaje_dscto_;
    $original_recibida_ = $this->recibida_;
    $original_total_ = $this->total_;
    $original_valor_ = $this->valor_;
}
  $this->verificar_causacion();
$this->calculo_descuento();
$this->calculo_total();
$this->faltante_ =$this->recibida_ ;

if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_dpp_art_ != $this->dpp_art_ || (isset($bFlagRead_dpp_art_) && $bFlagRead_dpp_art_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dpp_art_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['dpp_art_' . $this->nmgp_refresh_row]['valList'] = array($this->dpp_art_);
        $this->NM_ajax_changed['dpp_art_'] = true;
    }
    if (($original_dscto_ != $this->dscto_ || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->dscto_);
        $this->NM_ajax_changed['dscto_'] = true;
    }
    if (($original_faltante_ != $this->faltante_ || (isset($bFlagRead_faltante_) && $bFlagRead_faltante_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['faltante_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['faltante_' . $this->nmgp_refresh_row]['valList'] = array($this->faltante_);
        $this->NM_ajax_changed['faltante_'] = true;
    }
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
    if (($original_iva_ != $this->iva_ || (isset($bFlagRead_iva_) && $bFlagRead_iva_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['iva_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['iva_' . $this->nmgp_refresh_row]['valList'] = array($this->iva_);
        $this->NM_ajax_changed['iva_'] = true;
    }
    if (($original_porcentaje_dscto_ != $this->porcentaje_dscto_ || (isset($bFlagRead_porcentaje_dscto_) && $bFlagRead_porcentaje_dscto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->porcentaje_dscto_);
        $this->NM_ajax_changed['porcentaje_dscto_'] = true;
    }
    if (($original_recibida_ != $this->recibida_ || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['valList'] = array($this->recibida_);
        $this->NM_ajax_changed['recibida_'] = true;
    }
    if (($original_total_ != $this->total_ || (isset($bFlagRead_total_) && $bFlagRead_total_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['valList'] = array($this->total_);
        $this->NM_ajax_changed['total_'] = true;
    }
    if (($original_valor_ != $this->valor_ || (isset($bFlagRead_valor_) && $bFlagRead_valor_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['valor_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['valor_' . $this->nmgp_refresh_row]['valList'] = array($this->valor_);
        $this->NM_ajax_changed['valor_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->verificar_causacion();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
      if ($this->nmgp_opcao == "alterar")
      {
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['articulo_'] == $this->articulo_ &&
              $this->nmgp_dados_select['ref_pro_'] == $this->ref_pro_ &&
              $this->nmgp_dados_select['nombre_art_'] == $this->nombre_art_ &&
              $this->nmgp_dados_select['un_medida_'] == $this->un_medida_ &&
              $this->nmgp_dados_select['recibida_'] == $this->recibida_ &&
              $this->nmgp_dados_select['valor_'] == $this->valor_ &&
              $this->nmgp_dados_select['porcentaje_dscto_'] == $this->porcentaje_dscto_ &&
              $this->nmgp_dados_select['dscto_'] == $this->dscto_ &&
              $this->nmgp_dados_select['dpp_art_'] == $this->dpp_art_ &&
              $this->nmgp_dados_select['iva_'] == $this->iva_ &&
              $this->nmgp_dados_select['total_'] == $this->total_ &&
              $this->nmgp_dados_select['color_new_'] == $this->color_new_ &&
              $this->nmgp_dados_select['idcausacion_'] == $this->idcausacion_ &&
              $this->nmgp_dados_select['grupo_art_'] == $this->grupo_art_ &&
              $this->nmgp_dados_select['comparado_'] == $this->comparado_ &&
              $this->nmgp_dados_select['imp_consumo_valor_'] == $this->imp_consumo_valor_ &&
              $this->nmgp_dados_select['sobretasa_valor_'] == $this->sobretasa_valor_ &&
              $this->nmgp_dados_select['faltante_'] == $this->faltante_ &&
              $this->nmgp_dados_select['id_'] == $this->id_)
          { }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['articulo_'] = $this->articulo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['ref_pro_'] = $this->ref_pro_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['nombre_art_'] = $this->nombre_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['un_medida_'] = $this->un_medida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['recibida_'] = $this->recibida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['valor_'] = $this->valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['porcentaje_dscto_'] = $this->porcentaje_dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['dscto_'] = $this->dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['dpp_art_'] = $this->dpp_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['iva_'] = $this->iva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['total_'] = $this->total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['color_new_'] = $this->color_new_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['idcausacion_'] = $this->idcausacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['grupo_art_'] = $this->grupo_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['comparado_'] = $this->comparado_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['imp_consumo_valor_'] = $this->imp_consumo_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['sobretasa_valor_'] = $this->sobretasa_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['faltante_'] = $this->faltante_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
      $NM_val_form['articulo_'] = $this->articulo_;
      $NM_val_form['ref_pro_'] = $this->ref_pro_;
      $NM_val_form['nombre_art_'] = $this->nombre_art_;
      $NM_val_form['un_medida_'] = $this->un_medida_;
      $NM_val_form['recibida_'] = $this->recibida_;
      $NM_val_form['valor_'] = $this->valor_;
      $NM_val_form['porcentaje_dscto_'] = $this->porcentaje_dscto_;
      $NM_val_form['dscto_'] = $this->dscto_;
      $NM_val_form['dpp_art_'] = $this->dpp_art_;
      $NM_val_form['iva_'] = $this->iva_;
      $NM_val_form['total_'] = $this->total_;
      $NM_val_form['color_new_'] = $this->color_new_;
      $NM_val_form['codbar_'] = $this->codbar_;
      $NM_val_form['idcausacion_'] = $this->idcausacion_;
      $NM_val_form['grupo_art_'] = $this->grupo_art_;
      $NM_val_form['comparado_'] = $this->comparado_;
      $NM_val_form['imp_consumo_valor_'] = $this->imp_consumo_valor_;
      $NM_val_form['sobretasa_valor_'] = $this->sobretasa_valor_;
      $NM_val_form['codlote_'] = $this->codlote_;
      $NM_val_form['faltante_'] = $this->faltante_;
      $NM_val_form['id_'] = $this->id_;
      $NM_val_form['cantidad_'] = $this->cantidad_;
      $NM_val_form['observacion_'] = $this->observacion_;
      $NM_val_form['sobrante_'] = $this->sobrante_;
      $NM_val_form['consecutivotmp_'] = $this->consecutivotmp_;
      $NM_val_form['genera_'] = $this->genera_;
      $NM_val_form['id_ordenc_'] = $this->id_ordenc_;
      $NM_val_form['devolucion_'] = $this->devolucion_;
      $NM_val_form['valor_devolucion_'] = $this->valor_devolucion_;
      $NM_val_form['vr_costopromedio_'] = $this->vr_costopromedio_;
      $NM_val_form['dscto_siniva_devolucion_'] = $this->dscto_siniva_devolucion_;
      $NM_val_form['idencaucompra_'] = $this->idencaucompra_;
      if ($this->id_ === "" || is_null($this->id_))  
      { 
          $this->id_ = 0;
      } 
      if ($this->idcausacion_ === "" || is_null($this->idcausacion_))  
      { 
          $this->idcausacion_ = 0;
          $this->sc_force_zero[] = 'idcausacion_';
      } 
      if ($this->articulo_ === "" || is_null($this->articulo_))  
      { 
          $this->articulo_ = 0;
          $this->sc_force_zero[] = 'articulo_';
      } 
      if ($this->cantidad_ === "" || is_null($this->cantidad_))  
      { 
          $this->cantidad_ = 0;
          $this->sc_force_zero[] = 'cantidad_';
      } 
      if ($this->valor_ === "" || is_null($this->valor_))  
      { 
          $this->valor_ = 0;
          $this->sc_force_zero[] = 'valor_';
      } 
      if ($this->iva_ === "" || is_null($this->iva_))  
      { 
          $this->iva_ = 0;
          $this->sc_force_zero[] = 'iva_';
      } 
      if ($this->dscto_ === "" || is_null($this->dscto_))  
      { 
          $this->dscto_ = 0;
          $this->sc_force_zero[] = 'dscto_';
      } 
      if ($this->total_ === "" || is_null($this->total_))  
      { 
          $this->total_ = 0;
          $this->sc_force_zero[] = 'total_';
      } 
      if ($this->recibida_ === "" || is_null($this->recibida_))  
      { 
          $this->recibida_ = 0;
          $this->sc_force_zero[] = 'recibida_';
      } 
      if ($this->faltante_ === "" || is_null($this->faltante_))  
      { 
          $this->faltante_ = 0;
          $this->sc_force_zero[] = 'faltante_';
      } 
      if ($this->sobrante_ === "" || is_null($this->sobrante_))  
      { 
          $this->sobrante_ = 0;
          $this->sc_force_zero[] = 'sobrante_';
      } 
      if ($this->consecutivotmp_ === "" || is_null($this->consecutivotmp_))  
      { 
          $this->consecutivotmp_ = 0;
          $this->sc_force_zero[] = 'consecutivotmp_';
      } 
      if ($this->genera_ === "" || is_null($this->genera_))  
      { 
          $this->genera_ = 0;
          $this->sc_force_zero[] = 'genera_';
      } 
      if ($this->dpp_art_ === "" || is_null($this->dpp_art_))  
      { 
          $this->dpp_art_ = 0;
          $this->sc_force_zero[] = 'dpp_art_';
      } 
      if ($this->id_ordenc_ === "" || is_null($this->id_ordenc_))  
      { 
          $this->id_ordenc_ = 0;
          $this->sc_force_zero[] = 'id_ordenc_';
      } 
      if ($this->un_medida_ === "" || is_null($this->un_medida_))  
      { 
          $this->un_medida_ = 0;
          $this->sc_force_zero[] = 'un_medida_';
      } 
      if ($this->grupo_art_ === "" || is_null($this->grupo_art_))  
      { 
          $this->grupo_art_ = 0;
          $this->sc_force_zero[] = 'grupo_art_';
      } 
      if ($this->comparado_ === "" || is_null($this->comparado_))  
      { 
          $this->comparado_ = 0;
          $this->sc_force_zero[] = 'comparado_';
      } 
      if ($this->devolucion_ === "" || is_null($this->devolucion_))  
      { 
          $this->devolucion_ = 0;
          $this->sc_force_zero[] = 'devolucion_';
      } 
      if ($this->valor_devolucion_ === "" || is_null($this->valor_devolucion_))  
      { 
          $this->valor_devolucion_ = 0;
          $this->sc_force_zero[] = 'valor_devolucion_';
      } 
      if ($this->vr_costopromedio_ === "" || is_null($this->vr_costopromedio_))  
      { 
          $this->vr_costopromedio_ = 0;
          $this->sc_force_zero[] = 'vr_costopromedio_';
      } 
      if ($this->dscto_siniva_devolucion_ === "" || is_null($this->dscto_siniva_devolucion_))  
      { 
          $this->dscto_siniva_devolucion_ = 0;
          $this->sc_force_zero[] = 'dscto_siniva_devolucion_';
      } 
      if ($this->porcentaje_dscto_ === "" || is_null($this->porcentaje_dscto_))  
      { 
          $this->porcentaje_dscto_ = 0;
          $this->sc_force_zero[] = 'porcentaje_dscto_';
      } 
      if ($this->imp_consumo_valor_ === "" || is_null($this->imp_consumo_valor_))  
      { 
          $this->imp_consumo_valor_ = 0;
          $this->sc_force_zero[] = 'imp_consumo_valor_';
      } 
      if ($this->sobretasa_valor_ === "" || is_null($this->sobretasa_valor_))  
      { 
          $this->sobretasa_valor_ = 0;
          $this->sc_force_zero[] = 'sobretasa_valor_';
      } 
      if ($this->color_new_ === "" || is_null($this->color_new_))  
      { 
          $this->color_new_ = 0;
          $this->sc_force_zero[] = 'color_new_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->observacion__before_qstr = $this->observacion_;
          $this->observacion_ = substr($this->Db->qstr($this->observacion_), 1, -1); 
          if ($this->observacion_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->observacion_ = "null"; 
              $NM_val_null[] = "observacion_";
          } 
          $this->nombre_art__before_qstr = $this->nombre_art_;
          $this->nombre_art_ = substr($this->Db->qstr($this->nombre_art_), 1, -1); 
          if ($this->nombre_art_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nombre_art_ = "null"; 
              $NM_val_null[] = "nombre_art_";
          } 
          $this->ref_pro__before_qstr = $this->ref_pro_;
          $this->ref_pro_ = substr($this->Db->qstr($this->ref_pro_), 1, -1); 
          if ($this->ref_pro_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->ref_pro_ = "null"; 
              $NM_val_null[] = "ref_pro_";
          } 
          $this->idencaucompra__before_qstr = $this->idencaucompra_;
          $this->idencaucompra_ = substr($this->Db->qstr($this->idencaucompra_), 1, -1); 
          if ($this->idencaucompra_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->idencaucompra_ = "null"; 
              $NM_val_null[] = "idencaucompra_";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['decimal_db'] == ",") 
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
                 detalle_remisiones_compra_pack_ajax_response();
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
                  $SC_fields_update[] = "idcausacion = $this->idcausacion_, articulo = $this->articulo_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, recibida = $this->recibida_, faltante = $this->faltante_, nombre_art = '$this->nombre_art_', ref_pro = '$this->ref_pro_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_, grupo_art = $this->grupo_art_, comparado = $this->comparado_, porcentaje_dscto = $this->porcentaje_dscto_, imp_consumo_valor = $this->imp_consumo_valor_, sobretasa_valor = $this->sobretasa_valor_, color_new = $this->color_new_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "idcausacion = $this->idcausacion_, articulo = $this->articulo_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, recibida = $this->recibida_, faltante = $this->faltante_, nombre_art = '$this->nombre_art_', ref_pro = '$this->ref_pro_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_, grupo_art = $this->grupo_art_, comparado = $this->comparado_, porcentaje_dscto = $this->porcentaje_dscto_, imp_consumo_valor = $this->imp_consumo_valor_, sobretasa_valor = $this->sobretasa_valor_, color_new = $this->color_new_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "idcausacion = $this->idcausacion_, articulo = $this->articulo_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, recibida = $this->recibida_, faltante = $this->faltante_, nombre_art = '$this->nombre_art_', ref_pro = '$this->ref_pro_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_, grupo_art = $this->grupo_art_, comparado = $this->comparado_, porcentaje_dscto = $this->porcentaje_dscto_, imp_consumo_valor = $this->imp_consumo_valor_, sobretasa_valor = $this->sobretasa_valor_, color_new = $this->color_new_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "idcausacion = $this->idcausacion_, articulo = $this->articulo_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, recibida = $this->recibida_, faltante = $this->faltante_, nombre_art = '$this->nombre_art_', ref_pro = '$this->ref_pro_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_, grupo_art = $this->grupo_art_, comparado = $this->comparado_, porcentaje_dscto = $this->porcentaje_dscto_, imp_consumo_valor = $this->imp_consumo_valor_, sobretasa_valor = $this->sobretasa_valor_, color_new = $this->color_new_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "idcausacion = $this->idcausacion_, articulo = $this->articulo_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, recibida = $this->recibida_, faltante = $this->faltante_, nombre_art = '$this->nombre_art_', ref_pro = '$this->ref_pro_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_, grupo_art = $this->grupo_art_, comparado = $this->comparado_, porcentaje_dscto = $this->porcentaje_dscto_, imp_consumo_valor = $this->imp_consumo_valor_, sobretasa_valor = $this->sobretasa_valor_, color_new = $this->color_new_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "idcausacion = $this->idcausacion_, articulo = $this->articulo_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, recibida = $this->recibida_, faltante = $this->faltante_, nombre_art = '$this->nombre_art_', ref_pro = '$this->ref_pro_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_, grupo_art = $this->grupo_art_, comparado = $this->comparado_, porcentaje_dscto = $this->porcentaje_dscto_, imp_consumo_valor = $this->imp_consumo_valor_, sobretasa_valor = $this->sobretasa_valor_, color_new = $this->color_new_"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "idcausacion = $this->idcausacion_, articulo = $this->articulo_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, recibida = $this->recibida_, faltante = $this->faltante_, nombre_art = '$this->nombre_art_', ref_pro = '$this->ref_pro_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_, grupo_art = $this->grupo_art_, comparado = $this->comparado_, porcentaje_dscto = $this->porcentaje_dscto_, imp_consumo_valor = $this->imp_consumo_valor_, sobretasa_valor = $this->sobretasa_valor_, color_new = $this->color_new_"; 
              } 
              if (isset($NM_val_form['cantidad_']) && $NM_val_form['cantidad_'] != $this->nmgp_dados_select['cantidad_']) 
              { 
                  $SC_fields_update[] = "cantidad = $this->cantidad_"; 
              } 
              if (isset($NM_val_form['observacion_']) && $NM_val_form['observacion_'] != $this->nmgp_dados_select['observacion_']) 
              { 
                  $SC_fields_update[] = "observacion = '$this->observacion_'"; 
              } 
              if (isset($NM_val_form['sobrante_']) && $NM_val_form['sobrante_'] != $this->nmgp_dados_select['sobrante_']) 
              { 
                  $SC_fields_update[] = "sobrante = $this->sobrante_"; 
              } 
              if (isset($NM_val_form['consecutivotmp_']) && $NM_val_form['consecutivotmp_'] != $this->nmgp_dados_select['consecutivotmp_']) 
              { 
                  $SC_fields_update[] = "consecutivotmp = $this->consecutivotmp_"; 
              } 
              if (isset($NM_val_form['genera_']) && $NM_val_form['genera_'] != $this->nmgp_dados_select['genera_']) 
              { 
                  $SC_fields_update[] = "genera = $this->genera_"; 
              } 
              if (isset($NM_val_form['id_ordenc_']) && $NM_val_form['id_ordenc_'] != $this->nmgp_dados_select['id_ordenc_']) 
              { 
                  $SC_fields_update[] = "id_ordenc = $this->id_ordenc_"; 
              } 
              if (isset($NM_val_form['devolucion_']) && $NM_val_form['devolucion_'] != $this->nmgp_dados_select['devolucion_']) 
              { 
                  $SC_fields_update[] = "devolucion = $this->devolucion_"; 
              } 
              if (isset($NM_val_form['valor_devolucion_']) && $NM_val_form['valor_devolucion_'] != $this->nmgp_dados_select['valor_devolucion_']) 
              { 
                  $SC_fields_update[] = "valor_devolucion = $this->valor_devolucion_"; 
              } 
              if (isset($NM_val_form['vr_costopromedio_']) && $NM_val_form['vr_costopromedio_'] != $this->nmgp_dados_select['vr_costopromedio_']) 
              { 
                  $SC_fields_update[] = "vr_costopromedio = $this->vr_costopromedio_"; 
              } 
              if (isset($NM_val_form['dscto_siniva_devolucion_']) && $NM_val_form['dscto_siniva_devolucion_'] != $this->nmgp_dados_select['dscto_siniva_devolucion_']) 
              { 
                  $SC_fields_update[] = "dscto_siniva_devolucion = $this->dscto_siniva_devolucion_"; 
              } 
              if (isset($NM_val_form['idencaucompra_']) && $NM_val_form['idencaucompra_'] != $this->nmgp_dados_select['idencaucompra_']) 
              { 
                  $SC_fields_update[] = "idencaucompra = '$this->idencaucompra_'"; 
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
                                  detalle_remisiones_compra_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->observacion_ = $this->observacion__before_qstr;
              $this->nombre_art_ = $this->nombre_art__before_qstr;
              $this->ref_pro_ = $this->ref_pro__before_qstr;
              $this->idencaucompra_ = $this->idencaucompra__before_qstr;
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
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_'])) { $this->id_ = $NM_val_form['id_']; }
              elseif (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['idcausacion_'])) { $this->idcausacion_ = $NM_val_form['idcausacion_']; }
              elseif (isset($this->idcausacion_)) { $this->nm_limpa_alfa($this->idcausacion_); }
              if     (isset($NM_val_form) && isset($NM_val_form['articulo_'])) { $this->articulo_ = $NM_val_form['articulo_']; }
              elseif (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_'])) { $this->valor_ = $NM_val_form['valor_']; }
              elseif (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
              if     (isset($NM_val_form) && isset($NM_val_form['iva_'])) { $this->iva_ = $NM_val_form['iva_']; }
              elseif (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dscto_'])) { $this->dscto_ = $NM_val_form['dscto_']; }
              elseif (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
              if     (isset($NM_val_form) && isset($NM_val_form['total_'])) { $this->total_ = $NM_val_form['total_']; }
              elseif (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
              if     (isset($NM_val_form) && isset($NM_val_form['recibida_'])) { $this->recibida_ = $NM_val_form['recibida_']; }
              elseif (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
              if     (isset($NM_val_form) && isset($NM_val_form['faltante_'])) { $this->faltante_ = $NM_val_form['faltante_']; }
              elseif (isset($this->faltante_)) { $this->nm_limpa_alfa($this->faltante_); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_art_'])) { $this->nombre_art_ = $NM_val_form['nombre_art_']; }
              elseif (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
              if     (isset($NM_val_form) && isset($NM_val_form['ref_pro_'])) { $this->ref_pro_ = $NM_val_form['ref_pro_']; }
              elseif (isset($this->ref_pro_)) { $this->nm_limpa_alfa($this->ref_pro_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dpp_art_'])) { $this->dpp_art_ = $NM_val_form['dpp_art_']; }
              elseif (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
              if     (isset($NM_val_form) && isset($NM_val_form['un_medida_'])) { $this->un_medida_ = $NM_val_form['un_medida_']; }
              elseif (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
              if     (isset($NM_val_form) && isset($NM_val_form['grupo_art_'])) { $this->grupo_art_ = $NM_val_form['grupo_art_']; }
              elseif (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
              if     (isset($NM_val_form) && isset($NM_val_form['comparado_'])) { $this->comparado_ = $NM_val_form['comparado_']; }
              elseif (isset($this->comparado_)) { $this->nm_limpa_alfa($this->comparado_); }
              if     (isset($NM_val_form) && isset($NM_val_form['porcentaje_dscto_'])) { $this->porcentaje_dscto_ = $NM_val_form['porcentaje_dscto_']; }
              elseif (isset($this->porcentaje_dscto_)) { $this->nm_limpa_alfa($this->porcentaje_dscto_); }
              if     (isset($NM_val_form) && isset($NM_val_form['imp_consumo_valor_'])) { $this->imp_consumo_valor_ = $NM_val_form['imp_consumo_valor_']; }
              elseif (isset($this->imp_consumo_valor_)) { $this->nm_limpa_alfa($this->imp_consumo_valor_); }
              if     (isset($NM_val_form) && isset($NM_val_form['sobretasa_valor_'])) { $this->sobretasa_valor_ = $NM_val_form['sobretasa_valor_']; }
              elseif (isset($this->sobretasa_valor_)) { $this->nm_limpa_alfa($this->sobretasa_valor_); }
              if     (isset($NM_val_form) && isset($NM_val_form['color_new_'])) { $this->color_new_ = $NM_val_form['color_new_']; }
              elseif (isset($this->color_new_)) { $this->nm_limpa_alfa($this->color_new_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('articulo_', 'ref_pro_', 'nombre_art_', 'un_medida_', 'recibida_', 'valor_', 'porcentaje_dscto_', 'dscto_', 'dpp_art_', 'iva_', 'total_', 'color_new_', 'codbar_', 'idcausacion_', 'grupo_art_', 'comparado_', 'imp_consumo_valor_', 'sobretasa_valor_', 'codlote_', 'faltante_', 'id_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['articulo_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['ref_pro_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['nombre_art_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['un_medida_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['recibida_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['valor_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['porcentaje_dscto_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dscto_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dpp_art_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['iva_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['total_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['color_new_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['codbar_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['idcausacion_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['grupo_art_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['comparado_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['imp_consumo_valor_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['sobretasa_valor_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['codlote_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['faltante_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row] = 'on';


                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['decimal_db'] == ",") 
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
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES ($this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_, $this->grupo_art_, $this->comparado_, $this->devolucion_, $this->valor_devolucion_, $this->vr_costopromedio_, $this->dscto_siniva_devolucion_, $this->porcentaje_dscto_, $this->imp_consumo_valor_, $this->sobretasa_valor_, '$this->idencaucompra_', $this->color_new_)"; 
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
                              detalle_remisiones_compra_pack_ajax_response();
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
                          detalle_remisiones_compra_pack_ajax_response();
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
              $this->observacion_ = $this->observacion__before_qstr;
              $this->nombre_art_ = $this->nombre_art__before_qstr;
              $this->ref_pro_ = $this->ref_pro__before_qstr;
              $this->idencaucompra_ = $this->idencaucompra__before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->observacion_ = $this->observacion__before_qstr;
              $this->nombre_art_ = $this->nombre_art__before_qstr;
              $this->ref_pro_ = $this->ref_pro__before_qstr;
              $this->idencaucompra_ = $this->idencaucompra__before_qstr;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['articulo_'] = $this->articulo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['ref_pro_'] = $this->ref_pro_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['nombre_art_'] = $this->nombre_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['un_medida_'] = $this->un_medida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['recibida_'] = $this->recibida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['valor_'] = $this->valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['porcentaje_dscto_'] = $this->porcentaje_dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['dscto_'] = $this->dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['dpp_art_'] = $this->dpp_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['iva_'] = $this->iva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['total_'] = $this->total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['color_new_'] = $this->color_new_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['idcausacion_'] = $this->idcausacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['grupo_art_'] = $this->grupo_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['comparado_'] = $this->comparado_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['imp_consumo_valor_'] = $this->imp_consumo_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['sobretasa_valor_'] = $this->sobretasa_valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['faltante_'] = $this->faltante_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
              if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if (isset($this->idcausacion_)) { $this->nm_limpa_alfa($this->idcausacion_); }
              if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
              if (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
              if (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
              if (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
              if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
              if (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
              if (isset($this->faltante_)) { $this->nm_limpa_alfa($this->faltante_); }
              if (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
              if (isset($this->ref_pro_)) { $this->nm_limpa_alfa($this->ref_pro_); }
              if (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
              if (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
              if (isset($this->grupo_art_)) { $this->nm_limpa_alfa($this->grupo_art_); }
              if (isset($this->comparado_)) { $this->nm_limpa_alfa($this->comparado_); }
              if (isset($this->porcentaje_dscto_)) { $this->nm_limpa_alfa($this->porcentaje_dscto_); }
              if (isset($this->imp_consumo_valor_)) { $this->nm_limpa_alfa($this->imp_consumo_valor_); }
              if (isset($this->sobretasa_valor_)) { $this->nm_limpa_alfa($this->sobretasa_valor_); }
              if (isset($this->color_new_)) { $this->nm_limpa_alfa($this->color_new_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

              $aLookup = array();
              $aRecData['articulo_'] = $this->articulo_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idarticulo, concat(referencia_anter,'-',parte_numero,'-', nombre) FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['articulo_'])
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
              $aLookup[] = array(detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_articulo_'][] = $rs->fields[0];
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
          $val_output = "";
          foreach ($aLookup as $iLookup => $aLookupDados)
          {
              $SV_cmp = $this->articulo_;
              $this->nm_clear_val("articulo_");
              if (isset($aLookupDados[$this->articulo_]))
              {
                  $val_output = $aLookupDados[$this->articulo_];
              }
              $this->articulo_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['articulo__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_articulo_ = $val_output;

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

                  $tmpLabel_ref_pro_ = $this->ref_pro_;
                  $this->NM_ajax_info['fldList']['ref_pro_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['ref_pro_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->ref_pro_)));
                  $this->NM_ajax_info['fldList']['ref_pro_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_ref_pro_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ref_pro_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ref_pro_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ref_pro_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ref_pro_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['nombre_art_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['nombre_art_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->nombre_art_)));
                  $this->NM_ajax_info['fldList']['nombre_art_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_nombre_art_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['nombre_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['nombre_art_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['nombre_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['nombre_art_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array(); 
}
if ($this->articulo_ != "" && $this->articulo_ != "")
{ 
   $this->nm_clear_val("articulo_");
   $this->nm_clear_val("articulo_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->articulo_ AND unidad != '')  UNION  (SELECT conversion_id, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = conversion_id) FROM articulo where idarticulo = $this->articulo_ AND conversion_id != '')";

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($this->un_medida_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_un_medida_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['un_medida_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['un_medida_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->un_medida_)));
                  $this->NM_ajax_info['fldList']['un_medida_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_un_medida_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['un_medida_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['un_medida_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['un_medida_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['un_medida_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->recibida_)));
                  $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_recibida_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['recibida_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['recibida_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['recibida_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['recibida_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['valor_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['valor_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->valor_)));
                  $this->NM_ajax_info['fldList']['valor_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_valor_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['valor_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['valor_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->porcentaje_dscto_)));
                  $this->NM_ajax_info['fldList']['porcentaje_dscto_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_porcentaje_dscto_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['porcentaje_dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['porcentaje_dscto_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['porcentaje_dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['porcentaje_dscto_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_dscto_ = $this->dscto_;
                  $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->dscto_)));
                  $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_dscto_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dscto_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dscto_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['dpp_art_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['dpp_art_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->dpp_art_)));
                  $this->NM_ajax_info['fldList']['dpp_art_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_dpp_art_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dpp_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dpp_art_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dpp_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dpp_art_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_iva_ = $this->iva_;
                  $this->NM_ajax_info['fldList']['iva_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['iva_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->iva_)));
                  $this->NM_ajax_info['fldList']['iva_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_iva_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['iva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['iva_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['iva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['iva_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_total_ = $this->total_;
                  $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->total_)));
                  $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_total_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['total_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['total_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['total_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['total_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, nombre  FROM colores  ORDER BY nombre";

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'][] = $rs->fields[0];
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
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == detalle_remisiones_compra_pack_protect_string(NM_charset_to_utf8($this->color_new_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_color_new_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['color_new_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['color_new_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->color_new_)));
                  $this->NM_ajax_info['fldList']['color_new_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_color_new_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['color_new_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['color_new_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['color_new_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['color_new_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_price-tag-1_3339025 (1).png"))
          { 
              $codbar_ = "&nbsp;" ;  
          } 
          else 
          { 
              $codbar_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_price-tag-1_3339025 (1).png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_barr_edit . "', '$this->nm_location', 'inputarticulocod*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['articulo_'] . "*scoutcondition*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['id_'] . "*scoutcausa_var*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['idcausacion_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinS*scout', '', '_self', '0', '0', 'form_cod_barr')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $codbar_ . "</font></a>";
                  $this->NM_ajax_info['fldList']['codbar_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
                  $this->NM_ajax_info['fldList']['codbar_' . $this->nmgp_refresh_row]['imgHtml'] = $sTmpImgHtml;
                  $this->NM_ajax_info['fldList']['codbar_' . $this->nmgp_refresh_row]['valList'] = array();
                  $this->NM_ajax_info['fldList']['codbar_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_codbar_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codbar_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codbar_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codbar_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codbar_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->idcausacion_)));
                  $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_idcausacion_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['idcausacion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['idcausacion_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['idcausacion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['idcausacion_' . $this->nmgp_refresh_row] = "on";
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

                  $this->NM_ajax_info['fldList']['comparado_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['comparado_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->comparado_)));
                  $this->NM_ajax_info['fldList']['comparado_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_comparado_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['comparado_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['comparado_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['comparado_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['comparado_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_imp_consumo_valor_ = $this->imp_consumo_valor_;
                  $this->NM_ajax_info['fldList']['imp_consumo_valor_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['imp_consumo_valor_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->imp_consumo_valor_)));
                  $this->NM_ajax_info['fldList']['imp_consumo_valor_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_imp_consumo_valor_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['imp_consumo_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['imp_consumo_valor_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['imp_consumo_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['imp_consumo_valor_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_sobretasa_valor_ = $this->sobretasa_valor_;
                  $this->NM_ajax_info['fldList']['sobretasa_valor_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['sobretasa_valor_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->sobretasa_valor_)));
                  $this->NM_ajax_info['fldList']['sobretasa_valor_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_sobretasa_valor_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['sobretasa_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['sobretasa_valor_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['sobretasa_valor_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['sobretasa_valor_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_commerce_and_shopping_loupe_bar_code_barcode_supermarket_4903880 (1).png"))
          { 
              $codlote_ = "&nbsp;" ;  
          } 
          else 
          { 
              $codlote_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__iconfinder_commerce_and_shopping_loupe_bar_code_barcode_supermarket_4903880 (1).png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_lotes_compra_edit . "', '$this->nm_location', 'idma*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_form'][$sc_seq_vert]['id_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_cod_lotes_compra')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $codlote_ . "</font></a>";
                  $this->NM_ajax_info['fldList']['codlote_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
                  $this->NM_ajax_info['fldList']['codlote_' . $this->nmgp_refresh_row]['imgHtml'] = $sTmpImgHtml;
                  $this->NM_ajax_info['fldList']['codlote_' . $this->nmgp_refresh_row]['valList'] = array();
                  $this->NM_ajax_info['fldList']['codlote_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_codlote_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codlote_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codlote_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['codlote_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['codlote_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['faltante_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['faltante_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->faltante_)));
                  $this->NM_ajax_info['fldList']['faltante_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_faltante_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['faltante_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['faltante_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['faltante_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['faltante_' . $this->nmgp_refresh_row] = "on";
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
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['decimal_db'] == ",") 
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
                          detalle_remisiones_compra_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'] + 1; 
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
    if ("insert" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->actualiza_causacion();


if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->actualiza_causacion();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
    }
    if ("delete" == $this->sc_evento && $this->nmgp_opcao != "nada") {
      $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->actualiza_causacion();


if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['parms'] = "id_?#?$this->id_?@?"; 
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
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones_compra']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_detalle_remisiones_compra = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter'] . ")";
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_detalle_remisiones_compra = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'] = $qt_geral_reg_detalle_remisiones_compra;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = 0; 
          } 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_))
          {
              $Reg_OK      = false;
              $Count_start = -1;
              $sc_order_by = "";
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Sel_Chave = "id"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Sel_Chave = "id"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Sel_Chave = "id"; 
              }
              else  
              {
                  $Sel_Chave = "id"; 
              }
              $nmgp_select = "SELECT " . $Sel_Chave . " from " . $this->Ini->nm_tabela . $sc_where; 
              $sc_order_by = "id DESC";
              $sc_order_by = str_replace("order by ", "", $sc_order_by);
              $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
              if (!empty($sc_order_by))
              {
                  $nmgp_select .= " order by $sc_order_by "; 
              }
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rt = $this->Db->Execute($nmgp_select) ; 
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
              { 
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit ; 
              }  
              while (!$rt->EOF && !$Reg_OK)
              { 
                  if ($rt->fields[0] == $this->id_)
                  { 
                      $Reg_OK = true;
                  }  
                  $Count_start++;
                  $rt->MoveNext();
              }  
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = $Count_start;
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_detalle_remisiones_compra = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_detalle_remisiones_compra) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] > $qt_geral_reg_detalle_remisiones_compra)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = $qt_geral_reg_detalle_remisiones_compra - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = ($qt_geral_reg_detalle_remisiones_compra + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_I_E'] = 0; 
      }
      $Cmps_ord_def = array();
      $Cmps_ord_def[] = "articulo";
      $Cmps_ord_def[] = "ref_pro";
      $Cmps_ord_def[] = "nombre_art";
      $Cmps_ord_def[] = "un_medida";
      $Cmps_ord_def[] = "recibida";
      $Cmps_ord_def[] = "valor";
      $Cmps_ord_def[] = "porcentaje_dscto";
      $Cmps_ord_def[] = "dscto";
      $Cmps_ord_def[] = "dpp_art";
      $Cmps_ord_def[] = "iva";
      $Cmps_ord_def[] = "total";
      $Cmps_ord_def[] = "idcausacion";
      $Cmps_ord_def[] = "grupo_art";
      $Cmps_ord_def[] = "comparado";
      $Cmps_ord_def[] = "imp_consumo_valor";
      $Cmps_ord_def[] = "sobretasa_valor";
      $Cmps_ord_def[] = "faltante";
      $Cmps_ord_def[] = "id";
      $sc_order_by  = "";
      $sc_order_by = "id DESC";
      $sc_order_by = str_replace("order by ", "", $sc_order_by);
      $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
      if (!empty($sc_order_by))
      {
          $sc_order_by = " order by $sc_order_by "; 
      }
      if ($this->nmgp_opcao == "ordem" && in_array($this->nmgp_ordem, $Cmps_ord_def)) 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida, grupo_art, comparado, devolucion, valor_devolucion, vr_costopromedio, dscto_siniva_devolucion, porcentaje_dscto, imp_consumo_valor, sobretasa_valor, idencaucompra, color_new from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start']) ;  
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
          if ($rs->EOF && $this->nmgp_botoes['new'] != "on")
          {
              $this->nmgp_form_empty = true;
          }
          if ($rs->EOF)
          {
              $sc_seq_vert = 0; 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_'] = $this->id_;
              $this->idcausacion_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['idcausacion_'] = $this->idcausacion_;
              $this->articulo_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['articulo_'] = $this->articulo_;
              $this->cantidad_ = trim($rs->fields[3]) ; 
              $this->nmgp_dados_select['cantidad_'] = $this->cantidad_;
              $this->valor_ = $rs->fields[4] ; 
              $this->nmgp_dados_select['valor_'] = $this->valor_;
              $this->iva_ = $rs->fields[5] ; 
              $this->nmgp_dados_select['iva_'] = $this->iva_;
              $this->dscto_ = $rs->fields[6] ; 
              $this->nmgp_dados_select['dscto_'] = $this->dscto_;
              $this->total_ = $rs->fields[7] ; 
              $this->nmgp_dados_select['total_'] = $this->total_;
              $this->observacion_ = $rs->fields[8] ; 
              $this->nmgp_dados_select['observacion_'] = $this->observacion_;
              $this->recibida_ = trim($rs->fields[9]) ; 
              $this->nmgp_dados_select['recibida_'] = $this->recibida_;
              $this->faltante_ = trim($rs->fields[10]) ; 
              $this->nmgp_dados_select['faltante_'] = $this->faltante_;
              $this->sobrante_ = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['sobrante_'] = $this->sobrante_;
              $this->consecutivotmp_ = $rs->fields[12] ; 
              $this->nmgp_dados_select['consecutivotmp_'] = $this->consecutivotmp_;
              $this->genera_ = $rs->fields[13] ; 
              $this->nmgp_dados_select['genera_'] = $this->genera_;
              $this->nombre_art_ = $rs->fields[14] ; 
              $this->nmgp_dados_select['nombre_art_'] = $this->nombre_art_;
              $this->ref_pro_ = $rs->fields[15] ; 
              $this->nmgp_dados_select['ref_pro_'] = $this->ref_pro_;
              $this->dpp_art_ = trim($rs->fields[16]) ; 
              $this->nmgp_dados_select['dpp_art_'] = $this->dpp_art_;
              $this->id_ordenc_ = $rs->fields[17] ; 
              $this->nmgp_dados_select['id_ordenc_'] = $this->id_ordenc_;
              $this->un_medida_ = $rs->fields[18] ; 
              $this->nmgp_dados_select['un_medida_'] = $this->un_medida_;
              $this->grupo_art_ = $rs->fields[19] ; 
              $this->nmgp_dados_select['grupo_art_'] = $this->grupo_art_;
              $this->comparado_ = $rs->fields[20] ; 
              $this->nmgp_dados_select['comparado_'] = $this->comparado_;
              $this->devolucion_ = $rs->fields[21] ; 
              $this->nmgp_dados_select['devolucion_'] = $this->devolucion_;
              $this->valor_devolucion_ = trim($rs->fields[22]) ; 
              $this->nmgp_dados_select['valor_devolucion_'] = $this->valor_devolucion_;
              $this->vr_costopromedio_ = trim($rs->fields[23]) ; 
              $this->nmgp_dados_select['vr_costopromedio_'] = $this->vr_costopromedio_;
              $this->dscto_siniva_devolucion_ = trim($rs->fields[24]) ; 
              $this->nmgp_dados_select['dscto_siniva_devolucion_'] = $this->dscto_siniva_devolucion_;
              $this->porcentaje_dscto_ = trim($rs->fields[25]) ; 
              $this->nmgp_dados_select['porcentaje_dscto_'] = $this->porcentaje_dscto_;
              $this->imp_consumo_valor_ = trim($rs->fields[26]) ; 
              $this->nmgp_dados_select['imp_consumo_valor_'] = $this->imp_consumo_valor_;
              $this->sobretasa_valor_ = trim($rs->fields[27]) ; 
              $this->nmgp_dados_select['sobretasa_valor_'] = $this->sobretasa_valor_;
              $this->idencaucompra_ = $rs->fields[28] ; 
              $this->nmgp_dados_select['idencaucompra_'] = $this->idencaucompra_;
              $this->color_new_ = $rs->fields[29] ; 
              $this->nmgp_dados_select['color_new_'] = $this->color_new_;
              $this->codbar_ = isset($GLOBALS['codbar_' . $sc_seq_vert]) ? $GLOBALS['codbar_' . $sc_seq_vert] : '';
              $this->codlote_ = isset($GLOBALS['codlote_' . $sc_seq_vert]) ? $GLOBALS['codlote_' . $sc_seq_vert] : '';
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_ = (string)$this->id_; 
              $this->idcausacion_ = (string)$this->idcausacion_; 
              $this->articulo_ = (string)$this->articulo_; 
              $this->cantidad_ = (strpos(strtolower($this->cantidad_), "e")) ? (float)$this->cantidad_ : $this->cantidad_; 
              $this->cantidad_ = (string)$this->cantidad_; 
              $this->valor_ = (string)$this->valor_; 
              $this->iva_ = (string)$this->iva_; 
              $this->dscto_ = (string)$this->dscto_; 
              $this->total_ = (string)$this->total_; 
              $this->recibida_ = (strpos(strtolower($this->recibida_), "e")) ? (float)$this->recibida_ : $this->recibida_; 
              $this->recibida_ = (string)$this->recibida_; 
              $this->faltante_ = (strpos(strtolower($this->faltante_), "e")) ? (float)$this->faltante_ : $this->faltante_; 
              $this->faltante_ = (string)$this->faltante_; 
              $this->sobrante_ = (strpos(strtolower($this->sobrante_), "e")) ? (float)$this->sobrante_ : $this->sobrante_; 
              $this->sobrante_ = (string)$this->sobrante_; 
              $this->consecutivotmp_ = (string)$this->consecutivotmp_; 
              $this->genera_ = (string)$this->genera_; 
              $this->dpp_art_ = (strpos(strtolower($this->dpp_art_), "e")) ? (float)$this->dpp_art_ : $this->dpp_art_; 
              $this->dpp_art_ = (string)$this->dpp_art_; 
              $this->id_ordenc_ = (string)$this->id_ordenc_; 
              $this->un_medida_ = (string)$this->un_medida_; 
              $this->grupo_art_ = (string)$this->grupo_art_; 
              $this->comparado_ = (string)$this->comparado_; 
              $this->devolucion_ = (string)$this->devolucion_; 
              $this->valor_devolucion_ = (strpos(strtolower($this->valor_devolucion_), "e")) ? (float)$this->valor_devolucion_ : $this->valor_devolucion_; 
              $this->valor_devolucion_ = (string)$this->valor_devolucion_; 
              $this->vr_costopromedio_ = (strpos(strtolower($this->vr_costopromedio_), "e")) ? (float)$this->vr_costopromedio_ : $this->vr_costopromedio_; 
              $this->vr_costopromedio_ = (string)$this->vr_costopromedio_; 
              $this->dscto_siniva_devolucion_ = (strpos(strtolower($this->dscto_siniva_devolucion_), "e")) ? (float)$this->dscto_siniva_devolucion_ : $this->dscto_siniva_devolucion_; 
              $this->dscto_siniva_devolucion_ = (string)$this->dscto_siniva_devolucion_; 
              $this->porcentaje_dscto_ = (strpos(strtolower($this->porcentaje_dscto_), "e")) ? (float)$this->porcentaje_dscto_ : $this->porcentaje_dscto_; 
              $this->porcentaje_dscto_ = (string)$this->porcentaje_dscto_; 
              $this->imp_consumo_valor_ = (strpos(strtolower($this->imp_consumo_valor_), "e")) ? (float)$this->imp_consumo_valor_ : $this->imp_consumo_valor_; 
              $this->imp_consumo_valor_ = (string)$this->imp_consumo_valor_; 
              $this->sobretasa_valor_ = (strpos(strtolower($this->sobretasa_valor_), "e")) ? (float)$this->sobretasa_valor_ : $this->sobretasa_valor_; 
              $this->sobretasa_valor_ = (string)$this->sobretasa_valor_; 
              $this->color_new_ = (string)$this->color_new_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['parms'] = "id_?#?$this->id_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['ref_pro_'] =  $this->ref_pro_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['nombre_art_'] =  $this->nombre_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['un_medida_'] =  $this->un_medida_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['recibida_'] =  $this->recibida_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['valor_'] =  $this->valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['porcentaje_dscto_'] =  $this->porcentaje_dscto_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dscto_'] =  $this->dscto_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dpp_art_'] =  $this->dpp_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['iva_'] =  $this->iva_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['color_new_'] =  $this->color_new_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['codbar_'] =  $this->codbar_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['idcausacion_'] =  $this->idcausacion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['grupo_art_'] =  $this->grupo_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['comparado_'] =  $this->comparado_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['imp_consumo_valor_'] =  $this->imp_consumo_valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['sobretasa_valor_'] =  $this->sobretasa_valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['codlote_'] =  $this->codlote_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['faltante_'] =  $this->faltante_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['cantidad_'] =  $this->cantidad_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['observacion_'] =  $this->observacion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['sobrante_'] =  $this->sobrante_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['consecutivotmp_'] =  $this->consecutivotmp_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['genera_'] =  $this->genera_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['id_ordenc_'] =  $this->id_ordenc_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['devolucion_'] =  $this->devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['valor_devolucion_'] =  $this->valor_devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['vr_costopromedio_'] =  $this->vr_costopromedio_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dscto_siniva_devolucion_'] =  $this->dscto_siniva_devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['idencaucompra_'] =  $this->idencaucompra_; 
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
          ksort ($this->form_vert_detalle_remisiones_compra); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] < (($qt_geral_reg_detalle_remisiones_compra + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opcao'] = '';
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
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['embutida_multi']) 
          { 
          } 
          else 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->id_ = "";  
              $this->idcausacion_ = "";  
              $this->articulo_ = "";  
              $this->valor_ = "";  
              $this->iva_ = "";  
              $this->dscto_ = htmlentities("0");  
              $this->total_ = "";  
              $this->recibida_ = "";  
              $this->faltante_ = "";  
              $this->nombre_art_ = "";  
              $this->ref_pro_ = "";  
              $this->dpp_art_ = htmlentities("0");  
              $this->un_medida_ = "";  
              $this->grupo_art_ = "";  
              $this->comparado_ = "";  
              $this->porcentaje_dscto_ = "";  
              $this->imp_consumo_valor_ = "";  
              $this->sobretasa_valor_ = "";  
              $this->color_new_ = "";  
              $this->codbar_ = "";  
              $this->codlote_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['ref_pro_'] =  $this->ref_pro_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['nombre_art_'] =  $this->nombre_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['un_medida_'] =  $this->un_medida_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['recibida_'] =  $this->recibida_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['valor_'] =  $this->valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['porcentaje_dscto_'] =  $this->porcentaje_dscto_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dscto_'] =  $this->dscto_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dpp_art_'] =  $this->dpp_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['iva_'] =  $this->iva_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['color_new_'] =  $this->color_new_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['codbar_'] =  $this->codbar_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['idcausacion_'] =  $this->idcausacion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['grupo_art_'] =  $this->grupo_art_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['comparado_'] =  $this->comparado_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['imp_consumo_valor_'] =  $this->imp_consumo_valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['sobretasa_valor_'] =  $this->sobretasa_valor_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['codlote_'] =  $this->codlote_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['faltante_'] =  $this->faltante_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['cantidad_'] =  $this->cantidad_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['observacion_'] =  $this->observacion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['sobrante_'] =  $this->sobrante_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['consecutivotmp_'] =  $this->consecutivotmp_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['genera_'] =  $this->genera_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['id_ordenc_'] =  $this->id_ordenc_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['devolucion_'] =  $this->devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['valor_devolucion_'] =  $this->valor_devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['vr_costopromedio_'] =  $this->vr_costopromedio_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['dscto_siniva_devolucion_'] =  $this->dscto_siniva_devolucion_; 
             $this->form_vert_detalle_remisiones_compra[$sc_seq_vert]['idencaucompra_'] =  $this->idencaucompra_; 
              $sc_seq_vert++; 
          } 
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
              $this->nm_proc_onload(false);
          }
      }  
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function actualiza_causacion()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

$ajuste_negativo=0;
$ajuste_positivo=0;
 
      $nm_select = "select dpp_porcentaje from remisiones_compra where id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dspordpp = array();
     if ($this->idcausacion_ != "")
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
                      $this->dspordpp[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dspordpp = false;
          $this->dspordpp_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$por_dpp_cau=$this->dspordpp[0][0];

 
      $nm_select = "select COALESCE(SUM((c.recibida*c.valor)-(c.dscto-c.dpp_art)),0), COALESCE(SUM(c.recibida*c.valor),0),COALESCE(sum(c.dpp_art),0) from detalle_remisiones_compra as c where c.idcausacion=$this->idcausacion_  and c.iva=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
     if ($this->idcausacion_ != "")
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
     } 
;
$sin_iva=$this->dssiniva[0][0];
$valor_brutosiniva=$this->dssiniva[0][1];
$otrodescuentosiniva=($this->dssiniva[0][2]);

 
      $nm_select = "select  COALESCE(SUM((c.recibida*c.valor)-(c.dscto-c.dpp_art)),0), COALESCE(SUM(c.recibida*c.valor),0), COALESCE(sum(c.dpp_art),0) from detalle_remisiones_compra as c where c.idcausacion=$this->idcausacion_  and c.iva>0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
     if ($this->idcausacion_ != "")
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
     } 
;
$con_iva=$this->dsconiva[0][0];
$valor_brutoconiva=$this->dsconiva[0][1];
$otrodescuentoconiva=($this->dsconiva[0][2]);


 
      $nm_select = "select COALESCE(SUM((c.recibida*c.valor) -c.dscto +c.iva),0), COALESCE(SUM(c.dscto),0), COALESCE(SUM(c.iva),0), COALESCE(SUM(c.dpp_art),0), COALESCE(SUM(c.recibida*c.valor),0), COALESCE(SUM((c.recibida*c.valor)-c.dscto),0), (COALESCE(SUM(c.recibida*c.valor),0)-(COALESCE(SUM(c.dscto),0)+ COALESCE(SUM(c.dpp_art),0))), COALESCE(sum(c.recibida),0) FROM detalle_remisiones_compra as c WHERE c.idcausacion = $this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
     if ($this->idcausacion_ != "")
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


 
      $nm_select = "select COALESCE(SUM(c.dpp_art),0) AS BASERET 
FROM detalle_remisiones_compra as c WHERE c.idcausacion = $this->idcausacion_  AND c.total >0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsd_ret = array();
     if ($this->idcausacion_ != "")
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
                      $this->dsd_ret[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsd_ret = false;
          $this->dsd_ret_erro = $this->Db->ErrorMsg();
      } 
     } 
;



if(!empty($this->dataset )){
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';	


	$sub_total_base=$this->dataset[0][5];
	$descuentos=$this->dataset[0][1];
	$ivaimpuestos=0;
	$otro_imp=0;

	$impoconsu = 0;
	$sobretasa1 = 0;

	$_dpp=$this->dataset[0][3]; 

	$valor_bruto=$this->dataset[0][4]; 

	$cantidad_items=$this->dataset[0][7];	

	 
      $nm_select = "select COALESCE(flete,0),COALESCE(reteiva,0),COALESCE(reteica,0),COALESCE(retefuente,0),COALESCE(seguro,0),
	COALESCE(ivaflete,0),COALESCE(ivaseguro,0),proveedorid,COALESCE(acarreos,0),COALESCE(iva_acarreo,0),rete_flete,rete_seguro,
	rete_acarreo,redondear_total from remisiones_compra where id = $this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfle = array();
     if ($this->idcausacion_ != "")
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
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsfle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfle = false;
          $this->dsfle_erro = $this->Db->ErrorMsg();
      } 
     } 
;

	$flev=$this->dsfle[0][0];

	$causaseguro=$this->dsfle[0][4];
	$fleteiva=$this->dsfle[0][5];
	$seguroiva=$this->dsfle[0][6];	
	$proveedor_id=$this->dsfle[0][7];
	$acarreo=$this->dsfle[0][8];
	$acarreo_iva=$this->dsfle[0][9];
	$ret_flete=$this->dsfle[0][10];
	$ret_seg=$this->dsfle[0][11];
	$ret_acarr=$this->dsfle[0][12];
	$red_total=$this->dsfle[0][13];


	if($sub_total_base >0 ){
		$flete_coniva=($con_iva/$sub_total_base)*$flev;
		$flete_excentos=($sin_iva/$sub_total_base)*$flev;  
	}else{
		$flete_coniva=0;
		$flete_excentos=0;  
	}

	$final_conivamasflete=$con_iva+ $flete_coniva;	
	$final_sinivamasflete=$sin_iva+$flete_excentos;

	$valor_base_rete=($this->dataset[0][6]+ $flev+$causaseguro+$acarreo+$this->dsd_ret[0][0]);	

	if ($fleteiva > 0) 
		$impuestoflete=$this->calculo_iva_fletesegacrr($fleteiva, $flev);		
	else
		$impuestoflete= 0;


	if ($seguroiva > 0)
		$impuestoseguro=$this->calculo_iva_fletesegacrr($seguroiva,$causaseguro);	
	else
		$impuestoseguro=0;


	if ($acarreo_iva > 0)
		$impuestoacarreo=$this->calculo_iva_fletesegacrr($acarreo_iva,$acarreo);	
	else
		$impuestoacarreo= 0;

	$impuestoiva=($impuestoflete+$impuestoseguro+$ivaimpuestos+ $impuestoacarreo);


	
		$reteiva_f=0;
		$reteica_f=0;
		$retefuente_f=0;
		$retefuente_acarreo= 0;
		$retefuente_seguro= 0;
		$retefuente_flete= 0;
		$retenciones=0;



	$sub_totalconfle=$sub_total_base+$flev+$causaseguro+$acarreo;



	$sumatoria_sub=	$sub_totalconfle+$impuestoiva;

	$sumatoria_rete=$retefuente_f+$retenciones; 

	$totalorden= ($sumatoria_sub-$sumatoria_rete - $_dpp-$reteiva_f-$reteica_f + $impoconsu + $sobretasa1);	



	$gran_total		=($totalorden);
	$gran_sub		=($sub_total_base);
	$gran_sin_iva	=($sin_iva);	
	$gran_descto	=$descuentos;	
	$gran_iva		=($impuestoiva);	
	$gran_subtotal	=($sub_totalconfle);	
	$gran_dsct_cond= ($_dpp);	
	$gran_reteiva	=($reteiva_f);
	$gran_reteica	=($reteica_f);
	$gran_retefuente=($sumatoria_rete);
	
	
	if($red_total==0){	
	$total_aj=$gran_total-round($gran_total);
	$gran_total=round($gran_total);
	$letra = $this->numtoletras($gran_total);
	if($total_aj > 0){
		$ajuste_positivo=$total_aj;
		$ajuste_negativo=0;
		}else{
		$ajuste_positivo=0;
		$ajuste_negativo=$total_aj;
		}
	}else{
		$letra = $this->numtoletras($gran_total);
	}
	$valor_dpp_new=($gran_subtotal*$por_dpp_cau)/100;

	
     $nm_select ="UPDATE remisiones_compra SET total=$gran_total,base=$valor_brutoconiva,descuento=$gran_descto, 		iva=$gran_iva,subtotal=$gran_subtotal,letras= '$letra', dscto_condicionado=$gran_dsct_cond, reteiva=$gran_reteiva, 	   reteica=$gran_reteica,retefuente= truncate($gran_retefuente,4), base_sin_iva=$gran_sin_iva, 							con_ivamas_flete=$final_conivamasflete, valorbruto=$valor_bruto,base_calculo= $valor_base_rete,  	excento_masflete= $final_sinivamasflete, base_con_iva=$con_iva, bruto_sin_iva=$valor_brutosiniva, 	otros_dscto_excento=$otrodescuentosiniva, otros_dscto_gravado=$otrodescuentoconiva,cant_items= $cantidad_items,	       dpp=$valor_dpp_new, vr_iva_flete=$impuestoflete,	vr_iva_seg=$impuestoseguro, vr_iva_acarr=$impuestoacarreo, 			vr_rete_flete=$retefuente_flete, vr_rete_seg=$retefuente_seguro, vr_rete_acarr=$retefuente_acarreo,    				imp_consumo=$impoconsu, sobretasa=$sobretasa1,  	ajuste_pos=$ajuste_positivo,ajuste_neg=$ajuste_negativo 	WHERE id = $this->idcausacion_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 	

	nmgp_Form_Num_Val($impoconsu, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($sobretasa1 , '.', ',',  2,  'S',  '1',  '$');


	nmgp_Form_Num_Val($gran_total, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($con_iva, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_sin_iva, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($gran_descto, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_iva, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_dsct_cond, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($gran_subtotal, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_reteiva, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_reteica, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_retefuente, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($valor_bruto, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($valor_base_rete, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($cantidad_items, '.', ',',  2,  'S',  '1',  '');	
	$this->sc_master_value('valorbruto',$valor_bruto);	
	$this->sc_master_value('base_calculo',$valor_base_rete);		
	$this->sc_master_value('total',$gran_total);
	$this->sc_master_value('base',$con_iva);
	$this->sc_master_value('base_sin_iva',$gran_sin_iva);	
	$this->sc_master_value('descuento',$gran_descto);
	$this->sc_master_value('iva',$gran_iva);
	$this->sc_master_value('letras',$letra);	
	$this->sc_master_value('subtotal',$gran_subtotal);	
	$this->sc_master_value('dscto_condicionado',$gran_dsct_cond);	
	$this->sc_master_value('reteiva',$gran_reteiva);	
	$this->sc_master_value('reteica',$gran_reteica);	
	$this->sc_master_value('retefuente',$gran_retefuente);
	$this->sc_master_value('cant_items',$cantidad_items); 	

	$this->sc_master_value('imp_consumo',$impoconsu); 
	$this->sc_master_value('sobretasa',$sobretasa1); 


}else{

	$impoconsu = 0;
	$sobretasa1 = 0;

	$totalorden = 0;
	$sub_total_base= ($sin_iva+$con_iva);
	$descuentos= 0;
	$ivaimpuestos=0;
	$_dpp= 0; 

	$valor_bruto=0; 

	 
      $nm_select = "select COALESCE(flete,0),COALESCE(reteiva,0),COALESCE(reteica,0),COALESCE(retefuente,0),COALESCE(seguro,0),
	COALESCE(ivaflete,0),COALESCE(ivaseguro,0),proveedorid,COALESCE(acarreos,0),COALESCE(iva_acarreo,0),rete_flete,rete_seguro,
	rete_acarreo,redondear_total from remisiones_compra where id = $this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfle = array();
     if ($this->idcausacion_ != "")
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
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsfle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfle = false;
          $this->dsfle_erro = $this->Db->ErrorMsg();
      } 
     } 
;


	$flev=$this->dsfle[0][0];
	$causaseguro=$this->dsfle[0][4];
	$fleteiva=$this->dsfle[0][5];
	$seguroiva=$this->dsfle[0][6];	
	$proveedor_id=$this->dsfle[0][7];
	$acarreo=$this->dsfle[0][8];
	$acarreo_iva=$this->dsfle[0][9];
	$ret_flete=$this->dsfle[0][10];
	$ret_seg=$this->dsfle[0][11];
	$ret_acarr=$this->dsfle[0][12];
	$red_total=$this->dsfle[0][13];

	if($sub_total_base >0 ){
		$flete_coniva=($con_iva/$sub_total_base)*$flev;
		$flete_excentos=($sin_iva/$sub_total_base)*$flev;  
	}else{
		$flete_coniva=0;
		$flete_excentos=0;  
	}	 

	$final_conivamasflete=$con_iva+ $flete_coniva;	
	$final_sinivamasflete=$sin_iva+$flete_excentos;		

	$valor_base_rete=($this->dataset[0][6]+ $flev+$causaseguro+$acarreo);

	if ($fleteiva > 0) 
		$impuestoflete=$this->calculo_iva_fletesegacrr($fleteiva, $flev);		
	else
		$impuestoflete= 0;

	if ($seguroiva > 0)
		$impuestoseguro=$this->calculo_iva_fletesegacrr($seguroiva,$causaseguro);	
	else
		$impuestoseguro=0;


	if ($acarreo_iva > 0)
		$impuestoacarreo=$this->calculo_iva_fletesegacrr($acarreo_iva,$acarreo);	
	else
		$impuestoacarreo= 0;

	$impuestoiva=$impuestoflete+$impuestoseguro+$ivaimpuestos+ $impuestoacarreo;

	
		$reteiva_f=0;
		$reteica_f=0;
		$retefuente_f=0;

	$sub_totalconfle=$sub_total_base+$flev+$causaseguro+$acarreo;

	$sumatoria_sub=	$sub_totalconfle+$impuestoiva;

	$sumatoria_rete=$retefuente_f+$retenciones;

	$totalorden= $sumatoria_sub-$sumatoria_rete-$_dpp-$reteiva_f-$reteica_f;



	$gran_total		=($totalorden);
	$gran_sub		=($sub_total_base);
	$gran_sin_iva	=($sin_iva);	
	$gran_descto	=$descuentos;	
	$gran_iva		=($impuestoiva);	
	$gran_subtotal	=($sub_totalconfle);	
	$gran_dsct_cond= ($_dpp);	
	$gran_reteiva	=($reteiva_f);
	$gran_reteica	=($reteica_f);
	$gran_retefuente=($sumatoria_rete);
	
	if($red_total==0){	
	$total_aj=$gran_total-round($gran_total);
	$gran_total=round($gran_total);
	$letra = $this->numtoletras($gran_total);
	if($total_aj > 0){
		$ajuste_positivo=$total_aj;
		$ajuste_negativo=0;
		}else{
		$ajuste_positivo=0;
		$ajuste_negativo=$total_aj;
		}
	}else{
		$letra = $this->numtoletras($gran_total);
	}
	$valor_dpp_new=($gran_subtotal*$por_dpp_cau)/100;

	
     $nm_select ="UPDATE remisiones_compra SET total = $gran_total, base = $valor_brutoconiva, descuento=$gran_descto,  	iva=$gran_iva,subtotal=$gran_subtotal,letras='$letra',dscto_condicionado=$gran_dsct_cond,reteiva=$gran_reteiva, 	reteica=$gran_reteica,retefuente=truncate($gran_retefuente,4),base_sin_iva=$gran_sin_iva,con_ivamas_flete=$final_conivamasflete, 	valorbruto=$valor_bruto, base_calculo= $valor_base_rete,excento_masflete= $final_sinivamasflete,base_con_iva=$con_iva, 	bruto_sin_iva=$valor_brutosiniva,otros_dscto_excento=$otrodescuentosiniva,otros_dscto_gravado=$otrodescuentoconiva, 	cant_items= $cantidad_items,dpp=$valor_dpp_new,vr_iva_flete=$impuestoflete, vr_iva_seg=$impuestoseguro, 	vr_iva_acarr=$impuestoacarreo,vr_rete_flete=$retefuente_flete, vr_rete_seg=$retefuente_seguro,vr_rete_acarr=$retefuente_acarreo,imp_consumo=$impoconsu, sobretasa=$sobretasa1, ajuste_pos=$ajuste_positivo, 							ajuste_neg=$ajuste_negativo WHERE id = $this->idcausacion_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 	


	nmgp_Form_Num_Val($gran_total, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($con_iva, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_sin_iva, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($gran_descto, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_iva, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_dsct_cond, '.', ',',  2,  'S',  '1',  '$');	
	nmgp_Form_Num_Val($gran_subtotal, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_reteiva, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_reteica, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($gran_retefuente, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($valor_bruto, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($valor_base_rete, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($cantidad_items, '.', ',',  2,  'S',  '1',  '');	
	nmgp_Form_Num_Val($impoconsu, '.', ',',  2,  'S',  '1',  '$');
	nmgp_Form_Num_Val($sobretasa1 , '.', ',',  2,  'S',  '1',  '$');


	$this->sc_master_value('valorbruto',$valor_bruto);	
	$this->sc_master_value('base_calculo',$valor_base_rete);		
	$this->sc_master_value('total',$gran_total);
	$this->sc_master_value('base',$con_iva);
	$this->sc_master_value('base_sin_iva',$gran_sin_iva);	
	$this->sc_master_value('descuento',$gran_descto);
	$this->sc_master_value('iva',$gran_iva);
	$this->sc_master_value('letras',$letra);	
	$this->sc_master_value('subtotal',$gran_subtotal);	
	$this->sc_master_value('dscto_condicionado',$gran_dsct_cond);	
	$this->sc_master_value('reteiva',$gran_reteiva);	
	$this->sc_master_value('reteica',$gran_reteica);	
	$this->sc_master_value('retefuente',$gran_retefuente);
	$this->sc_master_value('cant_items',$cantidad_items); 	
	$this->sc_master_value('imp_consumo',$impoconsu); 
	$this->sc_master_value('sobretasa',$sobretasa1); 

}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function articulo__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$original_articulo_ = $this->articulo_;
$original_nombre_art_ = $this->nombre_art_;
$original_un_medida_ = $this->un_medida_;
$original_grupo_art_ = $this->grupo_art_;
$original_valor_ = $this->valor_;
$original_idcausacion_ = $this->idcausacion_;
$original_porcentaje_dscto_ = $this->porcentaje_dscto_;
$original_dscto_ = $this->dscto_;
$original_recibida_ = $this->recibida_;

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

 
      $nm_select = "select a.nombre,a.unidad,a.grupo,(select marca from marcas where id_marcas=a.marca),a.ultimo_costo from articulo as a where a.idarticulo=$this->articulo_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cau = array();
     if ($this->articulo_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cau[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cau = false;
          $this->ds_cau_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->nombre_art_ =$this->ds_cau[0][0].' - '.$this->ds_cau[0][3];
$this->un_medida_ =$this->ds_cau[0][1];
$this->grupo_art_ =$this->ds_cau[0][2];
$this->valor_ =$this->ds_cau[0][4];


 
      $nm_select = "select articulo from _tmp_detalle_orden_compra where articulo=$this->articulo_  and idcausacion=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rep = array();
     if ($this->articulo_ != "" && $this->idcausacion_ != "")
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
                      $this->ds_rep[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_rep = false;
          $this->ds_rep_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if(!empty ($this->ds_rep ))
{
	$this->sc_ajax_message("Este articulo ya se encuentra en esta factura", "Advertencia");
}

 
      $nm_select = "select por_dsctogeneral from _tmp_orden_compra where id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctoapl = array();
     if ($this->idcausacion_ != "")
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
                      $this->dsctoapl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsctoapl = false;
          $this->dsctoapl_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$pordscto=$this->dsctoapl[0][0];

if($pordscto > 0){
	$this->porcentaje_dscto_ =$pordscto;

}	

if($pordscto == 0)
{
	 
      $nm_select = "select dscto from articulo_proveedor where cod_provee=(select proveedorid from _tmp_orden_compra 	
	where id=$this->idcausacion_ ) and codarticulo_interno=$this->articulo_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctop = array();
     if ($this->idcausacion_ != "" && $this->articulo_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsctop[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsctop = false;
          $this->dsctop_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	if (!empty ($this->dsctop ))
	{
		$valordscto=$this->dsctop[0][0];
		$this->porcentaje_dscto_ =$valordscto;
	}
	else
	{
		$this->porcentaje_dscto_ =0;
	}
}




$modificado_articulo_ = $this->articulo_;
$modificado_nombre_art_ = $this->nombre_art_;
$modificado_un_medida_ = $this->un_medida_;
$modificado_grupo_art_ = $this->grupo_art_;
$modificado_valor_ = $this->valor_;
$modificado_idcausacion_ = $this->idcausacion_;
$modificado_porcentaje_dscto_ = $this->porcentaje_dscto_;
$modificado_dscto_ = $this->dscto_;
$modificado_recibida_ = $this->recibida_;
$this->nm_formatar_campos('articulo_', 'nombre_art_', 'un_medida_', 'grupo_art_', 'valor_', 'idcausacion_', 'porcentaje_dscto_', 'dscto_', 'recibida_');
$this->nmgp_refresh_fields = array();
if ($original_articulo_ !== $modificado_articulo_ || isset($this->nmgp_cmp_readonly['articulo_']) || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))
{
    $this->nmgp_refresh_fields[] = 'articulo_';
    $this->NM_ajax_changed['articulo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_nombre_art_ !== $modificado_nombre_art_ || isset($this->nmgp_cmp_readonly['nombre_art_']) || (isset($bFlagRead_nombre_art_) && $bFlagRead_nombre_art_))
{
    $this->nmgp_refresh_fields[] = 'nombre_art_';
    $this->NM_ajax_changed['nombre_art_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_un_medida_ !== $modificado_un_medida_ || isset($this->nmgp_cmp_readonly['un_medida_']) || (isset($bFlagRead_un_medida_) && $bFlagRead_un_medida_))
{
    $this->nmgp_refresh_fields[] = 'un_medida_';
    $this->NM_ajax_changed['un_medida_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_grupo_art_ !== $modificado_grupo_art_ || isset($this->nmgp_cmp_readonly['grupo_art_']) || (isset($bFlagRead_grupo_art_) && $bFlagRead_grupo_art_))
{
    $this->nmgp_refresh_fields[] = 'grupo_art_';
    $this->NM_ajax_changed['grupo_art_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_valor_ !== $modificado_valor_ || isset($this->nmgp_cmp_readonly['valor_']) || (isset($bFlagRead_valor_) && $bFlagRead_valor_))
{
    $this->nmgp_refresh_fields[] = 'valor_';
    $this->NM_ajax_changed['valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_idcausacion_ !== $modificado_idcausacion_ || isset($this->nmgp_cmp_readonly['idcausacion_']) || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))
{
    $this->nmgp_refresh_fields[] = 'idcausacion_';
    $this->NM_ajax_changed['idcausacion_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_porcentaje_dscto_ !== $modificado_porcentaje_dscto_ || isset($this->nmgp_cmp_readonly['porcentaje_dscto_']) || (isset($bFlagRead_porcentaje_dscto_) && $bFlagRead_porcentaje_dscto_))
{
    $this->nmgp_refresh_fields[] = 'porcentaje_dscto_';
    $this->NM_ajax_changed['porcentaje_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_ !== $modificado_dscto_ || isset($this->nmgp_cmp_readonly['dscto_']) || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))
{
    $this->nmgp_refresh_fields[] = 'dscto_';
    $this->NM_ajax_changed['dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_recibida_ !== $modificado_recibida_ || isset($this->nmgp_cmp_readonly['recibida_']) || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))
{
    $this->nmgp_refresh_fields[] = 'recibida_';
    $this->NM_ajax_changed['recibida_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'articulo';
detalle_remisiones_compra_pack_ajax_response();
exit;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function asientos_det($id_causacion, $fuente, $bandera, $tipo_asiento)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
$prorr=0;
 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$id_causacion"; 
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
if(!empty ($this->ds_pro )){
	$prorr=1;
	}

 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select str_replace (convert(char(10),fecha_facturap,102), '.', '-') + ' ' + convert(char(8),fecha_facturap,20),subcentro from _tmp_orden_compra where id=$id_causacion"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select convert(char(19),fecha_facturap,121),subcentro from _tmp_orden_compra where id=$id_causacion"; 
      }
      else
      { 
          $nm_select = "select fecha_facturap,subcentro from _tmp_orden_compra where id=$id_causacion"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ver = array();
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
                      $this->ds_ver[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ver = false;
          $this->ds_ver_erro = $this->Db->ErrorMsg();
      } 
;
$fec=$this->ds_ver[0][0];
$sub=$this->ds_ver[0][1];



     $nm_select ="DELETE FROM `asientos_detalles_formularios` WHERE maestro_asi=$id_causacion and idformulario_asi=1"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 
      $nm_select = "select serial,retefuente,reteiva,reteica,base,descuento,base_con_iva,iva,dscto_condicionado,(total-anticipo),flete,bruto_sin_iva,proveedorid,ofsolicita, factura_proveedor, con_ivamas_flete, base_sin_iva, excento_masflete, valorbruto,acarreos,seguro,anticipo,dpp,otros_dscto_excento,otros_dscto_gravado,acarreos,seguro,prov_mandante,vr_iva_flete,
vr_iva_seg,vr_iva_acarr, vr_rete_flete, vr_rete_seg, vr_rete_acarr,rete_flete, rete_seguro,rete_acarreo, ivaflete, ivaseguro, iva_acarreo,cuenta,imp_consumo,sobretasa,cta_banc,ajuste_pos,ajuste_neg from _tmp_orden_compra where id=$id_causacion"; 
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
                 $SCrx->fields[11] = str_replace(',', '.', $SCrx->fields[11]);
                 $SCrx->fields[12] = str_replace(',', '.', $SCrx->fields[12]);
                 $SCrx->fields[13] = str_replace(',', '.', $SCrx->fields[13]);
                 $SCrx->fields[15] = str_replace(',', '.', $SCrx->fields[15]);
                 $SCrx->fields[16] = str_replace(',', '.', $SCrx->fields[16]);
                 $SCrx->fields[17] = str_replace(',', '.', $SCrx->fields[17]);
                 $SCrx->fields[18] = str_replace(',', '.', $SCrx->fields[18]);
                 $SCrx->fields[19] = str_replace(',', '.', $SCrx->fields[19]);
                 $SCrx->fields[20] = str_replace(',', '.', $SCrx->fields[20]);
                 $SCrx->fields[21] = str_replace(',', '.', $SCrx->fields[21]);
                 $SCrx->fields[22] = str_replace(',', '.', $SCrx->fields[22]);
                 $SCrx->fields[23] = str_replace(',', '.', $SCrx->fields[23]);
                 $SCrx->fields[24] = str_replace(',', '.', $SCrx->fields[24]);
                 $SCrx->fields[25] = str_replace(',', '.', $SCrx->fields[25]);
                 $SCrx->fields[26] = str_replace(',', '.', $SCrx->fields[26]);
                 $SCrx->fields[27] = str_replace(',', '.', $SCrx->fields[27]);
                 $SCrx->fields[28] = str_replace(',', '.', $SCrx->fields[28]);
                 $SCrx->fields[29] = str_replace(',', '.', $SCrx->fields[29]);
                 $SCrx->fields[30] = str_replace(',', '.', $SCrx->fields[30]);
                 $SCrx->fields[31] = str_replace(',', '.', $SCrx->fields[31]);
                 $SCrx->fields[32] = str_replace(',', '.', $SCrx->fields[32]);
                 $SCrx->fields[33] = str_replace(',', '.', $SCrx->fields[33]);
                 $SCrx->fields[34] = str_replace(',', '.', $SCrx->fields[34]);
                 $SCrx->fields[35] = str_replace(',', '.', $SCrx->fields[35]);
                 $SCrx->fields[36] = str_replace(',', '.', $SCrx->fields[36]);
                 $SCrx->fields[37] = str_replace(',', '.', $SCrx->fields[37]);
                 $SCrx->fields[38] = str_replace(',', '.', $SCrx->fields[38]);
                 $SCrx->fields[39] = str_replace(',', '.', $SCrx->fields[39]);
                 $SCrx->fields[40] = str_replace(',', '.', $SCrx->fields[40]);
                 $SCrx->fields[41] = str_replace(',', '.', $SCrx->fields[41]);
                 $SCrx->fields[42] = str_replace(',', '.', $SCrx->fields[42]);
                 $SCrx->fields[43] = str_replace(',', '.', $SCrx->fields[43]);
                 $SCrx->fields[44] = str_replace(',', '.', $SCrx->fields[44]);
                 $SCrx->fields[45] = str_replace(',', '.', $SCrx->fields[45]);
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
                 $SCrx->fields[11] = (strpos(strtolower($SCrx->fields[11]), "e")) ? (float)$SCrx->fields[11] : $SCrx->fields[11];
                 $SCrx->fields[11] = (string)$SCrx->fields[11];
                 $SCrx->fields[12] = (strpos(strtolower($SCrx->fields[12]), "e")) ? (float)$SCrx->fields[12] : $SCrx->fields[12];
                 $SCrx->fields[12] = (string)$SCrx->fields[12];
                 $SCrx->fields[13] = (strpos(strtolower($SCrx->fields[13]), "e")) ? (float)$SCrx->fields[13] : $SCrx->fields[13];
                 $SCrx->fields[13] = (string)$SCrx->fields[13];
                 $SCrx->fields[15] = (strpos(strtolower($SCrx->fields[15]), "e")) ? (float)$SCrx->fields[15] : $SCrx->fields[15];
                 $SCrx->fields[15] = (string)$SCrx->fields[15];
                 $SCrx->fields[16] = (strpos(strtolower($SCrx->fields[16]), "e")) ? (float)$SCrx->fields[16] : $SCrx->fields[16];
                 $SCrx->fields[16] = (string)$SCrx->fields[16];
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
                 $SCrx->fields[24] = (strpos(strtolower($SCrx->fields[24]), "e")) ? (float)$SCrx->fields[24] : $SCrx->fields[24];
                 $SCrx->fields[24] = (string)$SCrx->fields[24];
                 $SCrx->fields[25] = (strpos(strtolower($SCrx->fields[25]), "e")) ? (float)$SCrx->fields[25] : $SCrx->fields[25];
                 $SCrx->fields[25] = (string)$SCrx->fields[25];
                 $SCrx->fields[26] = (strpos(strtolower($SCrx->fields[26]), "e")) ? (float)$SCrx->fields[26] : $SCrx->fields[26];
                 $SCrx->fields[26] = (string)$SCrx->fields[26];
                 $SCrx->fields[27] = (strpos(strtolower($SCrx->fields[27]), "e")) ? (float)$SCrx->fields[27] : $SCrx->fields[27];
                 $SCrx->fields[27] = (string)$SCrx->fields[27];
                 $SCrx->fields[28] = (strpos(strtolower($SCrx->fields[28]), "e")) ? (float)$SCrx->fields[28] : $SCrx->fields[28];
                 $SCrx->fields[28] = (string)$SCrx->fields[28];
                 $SCrx->fields[29] = (strpos(strtolower($SCrx->fields[29]), "e")) ? (float)$SCrx->fields[29] : $SCrx->fields[29];
                 $SCrx->fields[29] = (string)$SCrx->fields[29];
                 $SCrx->fields[30] = (strpos(strtolower($SCrx->fields[30]), "e")) ? (float)$SCrx->fields[30] : $SCrx->fields[30];
                 $SCrx->fields[30] = (string)$SCrx->fields[30];
                 $SCrx->fields[31] = (strpos(strtolower($SCrx->fields[31]), "e")) ? (float)$SCrx->fields[31] : $SCrx->fields[31];
                 $SCrx->fields[31] = (string)$SCrx->fields[31];
                 $SCrx->fields[32] = (strpos(strtolower($SCrx->fields[32]), "e")) ? (float)$SCrx->fields[32] : $SCrx->fields[32];
                 $SCrx->fields[32] = (string)$SCrx->fields[32];
                 $SCrx->fields[33] = (strpos(strtolower($SCrx->fields[33]), "e")) ? (float)$SCrx->fields[33] : $SCrx->fields[33];
                 $SCrx->fields[33] = (string)$SCrx->fields[33];
                 $SCrx->fields[34] = (strpos(strtolower($SCrx->fields[34]), "e")) ? (float)$SCrx->fields[34] : $SCrx->fields[34];
                 $SCrx->fields[34] = (string)$SCrx->fields[34];
                 $SCrx->fields[35] = (strpos(strtolower($SCrx->fields[35]), "e")) ? (float)$SCrx->fields[35] : $SCrx->fields[35];
                 $SCrx->fields[35] = (string)$SCrx->fields[35];
                 $SCrx->fields[36] = (strpos(strtolower($SCrx->fields[36]), "e")) ? (float)$SCrx->fields[36] : $SCrx->fields[36];
                 $SCrx->fields[36] = (string)$SCrx->fields[36];
                 $SCrx->fields[37] = (strpos(strtolower($SCrx->fields[37]), "e")) ? (float)$SCrx->fields[37] : $SCrx->fields[37];
                 $SCrx->fields[37] = (string)$SCrx->fields[37];
                 $SCrx->fields[38] = (strpos(strtolower($SCrx->fields[38]), "e")) ? (float)$SCrx->fields[38] : $SCrx->fields[38];
                 $SCrx->fields[38] = (string)$SCrx->fields[38];
                 $SCrx->fields[39] = (strpos(strtolower($SCrx->fields[39]), "e")) ? (float)$SCrx->fields[39] : $SCrx->fields[39];
                 $SCrx->fields[39] = (string)$SCrx->fields[39];
                 $SCrx->fields[40] = (strpos(strtolower($SCrx->fields[40]), "e")) ? (float)$SCrx->fields[40] : $SCrx->fields[40];
                 $SCrx->fields[40] = (string)$SCrx->fields[40];
                 $SCrx->fields[41] = (strpos(strtolower($SCrx->fields[41]), "e")) ? (float)$SCrx->fields[41] : $SCrx->fields[41];
                 $SCrx->fields[41] = (string)$SCrx->fields[41];
                 $SCrx->fields[42] = (strpos(strtolower($SCrx->fields[42]), "e")) ? (float)$SCrx->fields[42] : $SCrx->fields[42];
                 $SCrx->fields[42] = (string)$SCrx->fields[42];
                 $SCrx->fields[43] = (strpos(strtolower($SCrx->fields[43]), "e")) ? (float)$SCrx->fields[43] : $SCrx->fields[43];
                 $SCrx->fields[43] = (string)$SCrx->fields[43];
                 $SCrx->fields[44] = (strpos(strtolower($SCrx->fields[44]), "e")) ? (float)$SCrx->fields[44] : $SCrx->fields[44];
                 $SCrx->fields[44] = (string)$SCrx->fields[44];
                 $SCrx->fields[45] = (strpos(strtolower($SCrx->fields[45]), "e")) ? (float)$SCrx->fields[45] : $SCrx->fields[45];
                 $SCrx->fields[45] = (string)$SCrx->fields[45];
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


 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id from relacion_tcuenta_tmovimiento where tipo_cuenta=(select cuenta from _tmp_orden_compra where id=$id_causacion) and movimiento=1)  and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
or cuenta_trib_deb <>0 or cuenta_trib_cre <>0 ) order by interfaz ASC"; 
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


$movimiento_inv=1;
if($this->dscau[0][27]>0){
	$prove_causa=$this->dscau[0][27];
}
else{
	$prove_causa=$this->dscau[0][12];
}
 
      $nm_select = "select id from terceros where idtipo=$prove_causa and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstercero = array();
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

 
      $nm_select = "select total_concepto,rete_fuente,iva_rete,indu_come,iva,porce_iva_modelo from tipo_cuenta where 
id_t=".$this->dscau[0][40] ; 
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
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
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
      $this->ds_retica = array();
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

if(!empty ($ds_reteica )){
	$cta_ica=$this->traer_cuenta_puc($this->ds_retica[0][0]);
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








if(!empty($this->ds ))
{

	$contar = count($this->ds );
	for($i=0;$i<$contar;$i++){
		$dato=$this->ds[$i][2];
		$cta=$this->traer_cuenta_puc($this->ds[$i][3]);
		$tipo=$this->ds[$i][4];
		$cta_nif_deb=$this->traer_cuenta_puc($this->ds[$i][6]);
		$cta_nif_cre=$this->traer_cuenta_puc($this->ds[$i][7]);

		$cta_tribu_deb=$this->traer_cuenta_puc($this->ds[$i][8]);
		$cta_tribu_cre=$this->traer_cuenta_puc($this->ds[$i][9]);

		$tribu_por=$this->ds[$i][10]/100;

		$iden_mov=$this->dscau[0][0];

		$sede=$this->dscau[0][13];
		$observ='FACTURA DE COMPRA - '.$this->dscau[0][14];


		switch($dato){
			case 1:
			
			if($cta_retefuentenew<>0){
				$cta=$cta_retefuentenew;
			}	
		

			if(($cta<>0))
			{


				if($tot_con==1){
					$result_natu=$this->debito_credito($tipo,($this->dscau[0][1]-$this->dscau[0][31]-$this->dscau[0][32]-$this->dscau[0][33]));
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))
						$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],
						$result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,															$sub,$tipo_asiento,$id_causacion,NULL,$retefuente_cuenta, NULL,NULL,NULL,NULL,
												  ($this->dscau[0][6]+$this->dscau[0][16]));
				}
				else
				{
					$retcero=$this->dscau[0][1];

					if($retcero > 0)
					{
						$this->retefuente_asientos_compra($tipo,$observ,$sede,$prov,$iden_mov,$fuente,
												   $movimiento_inv,$tipo_asiento,$sub,$fec,$id_causacion);
					}
				}
			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][1]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][1]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][1]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][1]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);
			
			}


			break;

			case 2:

			if($cta_iva<>0){
				$cta=$cta_iva;
			}	

			if(($cta<>0))
			{				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][2]); 
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub, $tipo_asiento, $id_causacion, NULL, 												 $reteiva_cuenta,NULL,NULL,NULL,NULL,$this->dscau[0][7]);
			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][2]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][2]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][2]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][2]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);
			}

			break;

			case 3:

			if($cta_ica<>0){
				$cta=$cta_ica;
			}

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][3]); 
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion,NULL,
											  $reteica_cuenta,NULL,NULL,NULL,NULL,($this->dscau[0][6]+$this->dscau[0][11]+$this->dscau[0][10]
																				   +$this->dscau[0][20]+$this->dscau[0][19]));
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][3]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][3]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);

			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][3]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][3]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}

			break;

			case 4:
			if(($cta<>0))
			{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][4]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][4]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][4]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][4]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][4]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}

			break;

			case 5:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][5]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][5]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][5]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][5]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][5]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}



			break;

			case 6:
			if(($cta<>0))
			{
				
				if($asiento_iva_cuenta==2){

				$this->cta_grupocon_iva_compra($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$this->ds[$i][3],$dato,$tipo_asiento,$sub,$fec,$id_causacion);
					
				}else{
					if($this->dscau[0][7] > 0){ 
					if(!empty ($this->ds_pro )){
						for($p=0;$p<$contarpr;$p++){
							$sub_cent=$this->ds_pro[$p][0];
							$vlr_pro=$this->ds_pro[$p][1];
							
							$vlrfinalpr=(round(($this->dscau[0][6]*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));
							
							 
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
							
					$result_natu=$this->debito_credito($tipo,$vlrfinalpr);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],
												  $result_natu[1],$sedepr,$prov,$iden_mov,$fuente,$movimiento_inv,1,																$sub_cent,$tipo_asiento,$id_causacion);
							}
							
						}else{
					
					
					
					$result_natu=$this->debito_credito($tipo,$this->dscau[0][6]);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],
												  $result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,																$subcentro ,$tipo_asiento,$id_causacion);
						}

				}
	

			}
				}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][6]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][6]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][6]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][6]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}


			break;

			case 7:
			if(($cta<>0))
			{
				if($asiento_iva_cuenta==2){
					$this->asientos_iva_compra($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
										$tipo_asiento,$sub,$fec,$id_causacion,0,$prorr);
				}else{

					if($cta_modeloiva<>0){
						$cta=$cta_modeloiva;	
					}

					if(!empty ($this->ds_pro )){
							$vlrfinalpr=0;
						for($p=0;$p<$contarpr;$p++){
							$sub_cent=$this->ds_pro[$p][0];
							$vlr_pro=$this->ds_pro[$p][1];
							
							$vlrfinalpr=$vlrfinalpr+(round(($this->dscau[0][7]*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));
							
							
							}
							
					$result_natu=$this->debito_credito($tipo,$vlrfinalpr);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],
						 $result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,																$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);
							
						}else{
					
					
					
					$result_natu=$this->debito_credito($tipo,($this->dscau[0][7]-$this->dscau[0][28]-$this->dscau[0][29]-$this->dscau[0][30]));
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
						 $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub, $tipo_asiento, $id_causacion, $cta_iva_modelo, 									NULL,NULL,NULL,NULL,NULL,$this->dscau[0][6]);
						}

				}

			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][7]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][7]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][7]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][7]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}


			break;



			case 9:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][9]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][9]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][9]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][9]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][9]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}

			break;
			case 10:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][10]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][10]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][10]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][10]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][10]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}

			break;

			case 11:

			if(($cta<>0))
			{


				$result_natu=$this->debito_credito($tipo,$this->dscau[0][11]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][11]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][11]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][11]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][11]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}

			break;


			case 25:

			if(($cta<>0))
			{

				if($asiento_iva_cuenta==2){
				$this->cta_grupocon_iva_compra($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,
										$this->ds[$i][3],$dato,$tipo_asiento,$sub,$fec,$id_causacion);
					
					}else{
					
					
					if($this->dscau[0][11] > 0){
					if(!empty ($this->ds_pro )){
						for($p=0;$p<$contarpr;$p++){
							$sub_cent=$this->ds_pro[$p][0];
							$vlr_pro=$this->ds_pro[$p][1];
														
							$vlrfinalpr=(round(($this->dscau[0][11]*($vlr_pro/100)), 4, PHP_ROUND_HALF_ODD));
							
							 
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
							
					$result_natu=$this->debito_credito($tipo,$vlrfinalpr);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],
												  $result_natu[1],$sedepr,$prov,$iden_mov,$fuente,$movimiento_inv,1,																$sub_cent,$tipo_asiento,$id_causacion);
							}
						}else{
					$result_natu=$this->debito_credito($tipo,$this->dscau[0][11]);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],
												  $result_natu[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,1,																$subcentro ,$tipo_asiento,$id_causacion);
						}
						}

				}


			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][16]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][16]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][16]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][16]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}

			break;



			case 27:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][18]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][18]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][18]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][18]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][18]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;

			case 28:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][19]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][19]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][19]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][19]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][19]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;

			case 29:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][20]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][20]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][20]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][20]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][20]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;



			case 30:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][21]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][21]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][21]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][21]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][21]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;

			case 49:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][22]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][22]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][22]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][22]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][22]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;

			case 51:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][23]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][23]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][23]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][23]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][23]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;

			case 52:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][24]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][24]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][24]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][24]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][24]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;



			case 196:

			 
      $nm_select = "select cta_contable from tipo_retenciones where id=".$this->dscau[0][34] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cta_retfle = array();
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
                      $this->cta_retfle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cta_retfle = false;
          $this->cta_retfle_erro = $this->Db->ErrorMsg();
      } 
;
			$cta_rete_flete=$this->traer_cuenta_puc($this->cta_retfle[0][0]);

			if($cta_rete_flete<>0)
				$cta=$cta_rete_flete;

			if($cta<>0)
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][31]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion,NULL,
											  $this->dscau[0][34],NULL,NULL,NULL,NULL,$this->dscau[0][10]);


			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][31]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][31]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][31]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][31]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov, $iden_mov,$fuente,$movimiento_inv,9,																 $sub,$tipo_asiento,$id_causacion);
			}

			break;


			case 197:

			 
      $nm_select = "select cta_contable from tipo_retenciones where id=".$this->dscau[0][35] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cta_retsg = array();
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
                      $this->cta_retsg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cta_retsg = false;
          $this->cta_retsg_erro = $this->Db->ErrorMsg();
      } 
;
			$cta_rete_seguro=$this->traer_cuenta_puc($this->cta_retsg[0][0]);

			if($cta_rete_seguro<>0)
				$cta=$cta_rete_seguro;


			if(($cta<>0))
			{


				$result_natu=$this->debito_credito($tipo,$this->dscau[0][32]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion,NULL,
											  $this->dscau[0][35],NULL,NULL,NULL,NULL,$this->dscau[0][20]);

			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][32]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],
											  $result_natu_nif[1],$sede,$prov,$iden_mov, $fuente,$movimiento_inv,8,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][32]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][32]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][32]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);
			}





			break;
			case 198:

			 
      $nm_select = "select cta_contable from tipo_retenciones where id=".$this->dscau[0][36] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cta_retacrr = array();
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
                      $this->cta_retacrr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cta_retacrr = false;
          $this->cta_retacrr_erro = $this->Db->ErrorMsg();
      } 
;
			$cta_rete_acarreo=$this->traer_cuenta_puc($this->cta_retacrr[0][0]);

			if($cta_rete_acarreo<>0)
				$cta=$cta_rete_acarreo;


			if(($cta<>0))
			{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][33]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion,NULL,
											  $this->dscau[0][36],NULL,NULL,NULL,NULL,$this->dscau[0][19]);
			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][33]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,
											  $result_natu_nif[0],$result_natu_nif[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,											$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][33]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],
											  $result_natu_nif[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,																$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][33]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][33]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);
			}

			break;

			case 221:


			 
      $nm_select = "select cta_contable from tabla_iva where id=".$this->dscau[0][37] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cta_ivafle = array();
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
                      $this->cta_ivafle[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cta_ivafle = false;
          $this->cta_ivafle_erro = $this->Db->ErrorMsg();
      } 
;
			$cta_iva_flete=$this->traer_cuenta_puc($this->cta_ivafle[0][0]);

			if($cta_iva_flete<>0)
				$cta=$cta_iva_flete;



			if($cta<>0)
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][28]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion,
											  $this->dscau[0][37],NULL,NULL,NULL,NULL,NULL,$this->dscau[0][10]);


			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][28]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][28]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][28]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][28]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov, $iden_mov,$fuente,$movimiento_inv,9,																 $sub,$tipo_asiento,$id_causacion);
			}

			break;


			case 222:

			 
      $nm_select = "select cta_contable from tabla_iva where id=".$this->dscau[0][38] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cta_ivaseg = array();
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
                      $this->cta_ivaseg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cta_ivaseg = false;
          $this->cta_ivaseg_erro = $this->Db->ErrorMsg();
      } 
;
			$cta_iva_seg=$this->traer_cuenta_puc($this->cta_ivaseg[0][0]);

			if($cta_iva_seg<>0)
				$cta=$cta_iva_seg;


			if(($cta<>0))
			{


				$result_natu=$this->debito_credito($tipo,$this->dscau[0][29]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion,
											  $this->dscau[0][38],NULL,NULL,NULL,NULL,NULL,$this->dscau[0][20]);

			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][29]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],
											  $result_natu_nif[1],$sede,$prov,$iden_mov, $fuente,$movimiento_inv,8,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][29]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
											  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][29]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][29]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);
			}





			break;
			case 223:

			 
      $nm_select = "select cta_contable from tabla_iva where id=".$this->dscau[0][39] ; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cta_ivaacarr = array();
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
                      $this->cta_ivaacarr[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cta_ivaacarr = false;
          $this->cta_ivaacarr_erro = $this->Db->ErrorMsg();
      } 
;
			$cta_iva_acarr=$this->traer_cuenta_puc($this->cta_ivaacarr[0][0]);

			if($cta_iva_acarr<>0)
				$cta=$cta_iva_acarr;

			if(($cta<>0))
			{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][30]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion,
											  $this->dscau[0][39],NULL,NULL,NULL,NULL,NULL,$this->dscau[0][19]);
			}

			if(($cta_nif_deb<>0))
			{
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][30]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,
											  $result_natu_nif[0],$result_natu_nif[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,											$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_nif_cre<>0) )
			{
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][30]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],
											  $result_natu_nif[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,																$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][30]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][30]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],
											  $result_natu_trib[1],$sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,																$sub,$tipo_asiento,$id_causacion);
			}

			break;
				
			case 303:

			if(($cta<>0)){
				$this->impoconsumo($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									 $id_causacion,$momento_actual,$sub,1,$tipo_asiento);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][41]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],
					$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][41]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
					$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][41]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
					  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);

			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][41]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
					  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);
			}

			break;	

			case 304:

			if(($cta<>0)){
				$this->impoconsumo($tipo,$observ,$sede,$prov,$iden_mov,$fuente,$movimiento_inv,$cta,
									 $id_causacion,$fec,$sub,2,$tipo_asiento);
			}

			if(($cta_nif_deb<>0)){
				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][42]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],
					$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);
			}

			if(($cta_nif_cre<>0)){
				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][42]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],
					$sede,$prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);
			}

			if(($cta_tribu_deb<>0)){
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][42]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],
					  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);

			}

			if(($cta_tribu_cre<>0)){
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][42]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],
					  $sede,$prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion,NULL,NULL,$dato);
			}

			break;
				
				
			case 441:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][44]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,$this->dscau[0][44]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,$this->dscau[0][44]);
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,($this->dscau[0][44]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,($this->dscau[0][44]*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;

			

			
				
				
			case 442:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,abs($this->dscau[0][45]));
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta,$observ,$result_natu[0],$result_natu[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,1,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_deb<>0))
			{

				$result_natu_nif=$this->debito_credito(1,abs($this->dscau[0][45]));
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_deb,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}

			if(($cta_nif_cre<>0))
			{

				$result_natu_nif=$this->debito_credito(2,abs($this->dscau[0][45]));
				if(($result_natu_nif[0]<>0) or ($result_natu_nif[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_nif_cre,$observ,$result_natu_nif[0],$result_natu_nif[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,8,$sub,$tipo_asiento,$id_causacion);
			}


			if(($cta_tribu_deb<>0))
			{
				$result_natu_trib=$this->debito_credito(1,(abs($this->dscau[0][45])*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_deb,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);


			}

			if(($cta_tribu_cre<>0) )
			{
				$result_natu_trib=$this->debito_credito(2,(abs($this->dscau[0][45])*$tribu_por));
				if(($result_natu_trib[0]<>0) or ($result_natu_trib[1]<>0))				
					$this->insertar_asiento_contable($fec,$cta_tribu_cre,$observ,$result_natu_trib[0],$result_natu_trib[1],$sede,
											  $prov,$iden_mov,$fuente,$movimiento_inv,9,$sub,$tipo_asiento,$id_causacion);
			}
			break;


		}	
	}	
}


if($tipo_asiento==1){

	 
      $nm_select = "select COALESCE(sum(debito_asi),0),COALESCE(sum(credito_asi),0) from asientos_detalles_formularios where 
	maestro_asi=$id_causacion and idformulario_asi=1 "; 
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


	
     $nm_select ="UPDATE _tmp_orden_compra SET total_debito=truncate($tot_deb,2),total_credito=truncate($tot_cre,2) where id=$id_causacion"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	nmgp_Form_Num_Val($tot_deb, '.', ',',  2,  'S',  '1',  '');
	$this->sc_master_value('total_debito',$tot_deb);

	nmgp_Form_Num_Val($tot_cre, '.', ',',  2,  'S',  '1',  '');
	$this->sc_master_value('total_credito',$tot_cre);

	

}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function cal_otros_imp($idcaus)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$idcaus group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup2 = array();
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
                      $this->ds_grup2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grup2 = false;
          $this->ds_grup2_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($this->ds_grup2 );

$ivafinal2=0;
$ivafinal3=0;

if(!empty ($this->ds_grup2 )){
	for($g=0;$g<$contar;$g++){
		
		$grup1=$this->ds_grup2[$g][0];
		 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
		(select imp_consumo_compra from grupo where idgrupo=$grup1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas2 = false;
          $this->ds_cuentas2_erro = $this->Db->ErrorMsg();
      } 
;
		$porivac2=(!empty($this->ds_cuentas2 )) ? ($this->ds_cuentas2[0][0]/100) : 0;
		$dinimp=(!empty($this->ds_cuentas2 )) ? $this->ds_cuentas2[0][1] : 0;
		
		 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
		(select sob_tasa_compra from grupo where idgrupo=$grup1)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas3 = false;
          $this->ds_cuentas3_erro = $this->Db->ErrorMsg();
      } 
;
		$porivac3 = (!empty($this->ds_cuentas3 )) ? ($this->ds_cuentas3[0][0]/100) : 0;
		$dinimp2 = (!empty($this->ds_cuentas3 )) ? $this->ds_cuentas3[0][1] : 0;
			
		 
      $nm_select = "select SUM(((valor*recibida)-dscto)*$porivac2),SUM(((valor*recibida)-dscto)*$porivac3),
		sum(recibida*$dinimp),sum(recibida*$dinimp2) from _tmp_detalle_orden_compra where idcausacion=$idcaus and grupo_art=$grup1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivagru2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivagru2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivagru2 = false;
          $this->ds_ivagru2_erro = $this->Db->ErrorMsg();
      } 
;

		$ivafinal2 += ($porivac2 > 0) ? $this->ds_ivagru2[0][0] : $this->ds_ivagru2[0][2];
		$ivafinal3 += ($porivac3 > 0) ? $this->ds_ivagru2[0][1] : $this->ds_ivagru2[0][3];

	}	
}
$datoss2 = [];

$datoss2["impoc"] = $ivafinal2;
$datoss2["sobre"] = $ivafinal3;	



return $datoss2;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calculo_descuento()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';


$this->dscto_ =(($this->recibida_ *$this->valor_ )*$this->porcentaje_dscto_ )/100; 



$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calculo_faltante()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$this->faltante_ =$this->cantidad_ -$this->recibida_ ;

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calculo_total()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$this->total_  = ((($this->valor_ *$this->recibida_ ) - $this->dscto_  -$this->dpp_art_ ) + $this->iva_ );



$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calculoiva()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

 
      $nm_select = "select (select iva from tipo_cuenta where id_t = cuenta),
(select COALESCE((select porcentaje from tabla_iva where id= porce_iva_modelo),0) from tipo_cuenta where id_t = cuenta) from remisiones_compra where id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstcuenta = array();
     if ($this->idcausacion_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dstcuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstcuenta = false;
          $this->dstcuenta_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$tipo_c=$this->dstcuenta[0][0];
$porcentaje_iva=$this->dstcuenta[0][1];


 
      $nm_select = "SELECT exento_iva
FROM proveedores where idproveedores=(select proveedorid from remisiones_compra where id = $this->idcausacion_ )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsiva = array();
     if ($this->idcausacion_ != "")
     { 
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
     } 
;

$resuliva=$this->dsiva[0][0];

$imp_cons=$this->otros_impuesto_compra($this->articulo_ );
$impodin1 = (float)$imp_cons["diner"];
$impodin2 = (float)$imp_cons["diner2"];
$impopor1 = (float)$imp_cons["porcc"];
$impopor2 = (float)$imp_cons["porcc2"];

if($resuliva==1){
	$this->iva_ =0;
}else{
	if($tipo_c == 2){
		$ivaart=$this->iva_articulo($this->articulo_ ,'iva_compra');
		$this->iva_ =((($this->valor_ *$this->recibida_ ) - $this->dscto_ ) *($ivaart/100)); 
	}else{
		$ivaart=$this->iva_articulo($this->articulo_ ,'iva_compra');
		if($ivaart > 0){
			$this->iva_ =((($this->valor_ *$this->recibida_ ) - $this->dscto_ ) *($porcentaje_iva/100)); 
		}	
	}
}

$this->imp_consumo_valor_  = ($impopor1 > 0) ? (($this->valor_ *$this->recibida_ ) - $this->dscto_ ) * $impopor1 : ($impodin1*$this->recibida_ );
$this->sobretasa_valor_  = ($impopor2 > 0) ? (($this->valor_ *$this->recibida_ ) - $this->dscto_ ) * $impopor2 : ($impodin2*$this->recibida_ );
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function impoconsumo($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, $cta_dafault, $identifica, $momento, $sub, $tip_imp, $tipoasi)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
 
      $nm_select = "select grupo_art,sum(recibida) from _tmp_detalle_orden_compra where idcausacion=$identifica group by grupo_art"; 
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

	$grup=$this->ds_grup[$g][0];
	$grup_cant=$this->ds_grup[$g][1];
	
	if($tip_imp==1){
		 
      $nm_select = "select porcentaje,cta_contable,dinero from tabla_otros_impuestos where id = 
		(select imp_consumo_compra from grupo where idgrupo=$grup)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cons = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cons[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cons = false;
          $this->ds_cons_erro = $this->Db->ErrorMsg();
      } 
;
		$cass = 303;
	}else{
		 
      $nm_select = "select porcentaje,cta_contable,dinero from tabla_otros_impuestos where id = 
		(select sob_tasa_compra from grupo where idgrupo=$grup)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cons = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cons[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cons = false;
          $this->ds_cons_erro = $this->Db->ErrorMsg();
      } 
;
		$cass = 304;
	}

	if(!empty ($this->ds_cons )){
		$din=$this->ds_cons[0][2];

		if($din > 0){
			$valor_impo=$grup_cant*$din;
		}else{
		
			$por_impocon=($this->ds_cons[0][0]/100);

			 
      $nm_select = "select COALESCE((SUM((recibida*valor)-dscto)*$por_impocon),0),COALESCE(SUM((recibida*valor)-dscto),0) 
			from _tmp_detalle_orden_compra where idcausacion=$identifica and grupo_art=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconsum = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dsconsum[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsconsum = false;
          $this->dsconsum_erro = $this->Db->ErrorMsg();
      } 
;

			$valor_impo=($this->dsconsum[0][0]);
			$base_iva =($this->dsconsum[0][1]);
		}

		$cta_impo=$this->ds_cons[0][1];
		 
		if($cta_impo > 0){

			$cta_ivag=$this->traer_cuenta_puc($cta_impo);
			$observ_finalivag=$observ_ivag.' '."IMP del ".$this->ds_cons[0][0].'%';
			$result_natu=$this->debito_credito($tipo_ivag,$valor_impo);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($momento,$cta_ivag,$observ_finalivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,$tipoasi,
										  $identifica,$this->ds_cons[0][0],NULL,$cass,NULL,NULL,NULL,$base_iva);

		}else{

			$result_natu=$this->debito_credito($tipo_ivag,($valor_impo));
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($momento,$cta_dafault,$observ_ivag,$result_natu[0],$result_natu[1],
										  $sede_ivag,$prov_ivag,$id_mov_ivag,$fuente_ivag,$movimiento_ivag,1,$sub,$tipoasi,
										  $identifica,$this->ds_cons[0][0],NULL,$cass,NULL,NULL,NULL,$base_iva);

		}
	}
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function new_calculariva($incau)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
 
      $nm_select = "select grupo_art from _tmp_detalle_orden_compra where idcausacion=$incau group by grupo_art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grup1 = array();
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
                      $this->ds_grup1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grup1 = false;
          $this->ds_grup1_erro = $this->Db->ErrorMsg();
      } 
;
$contar=count($this->ds_grup1 );

$ivafinal=0;

 
      $nm_select = "select (select iva from tipo_cuenta where id_t = cuenta),
(select COALESCE((select porcentaje from tabla_iva where id= porce_iva_modelo),0) from tipo_cuenta where id_t = cuenta) from _tmp_orden_compra where id=$incau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstcuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dstcuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstcuenta = false;
          $this->dstcuenta_erro = $this->Db->ErrorMsg();
      } 
;
$tipo_c=$this->dstcuenta[0][0];
$porcentaje_iva=$this->dstcuenta[0][1];



 
      $nm_select = "SELECT exento_iva FROM proveedores
where idproveedores=(select proveedorid from _tmp_orden_compra where id =$incau)"; 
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

if($tipo_c==2){
if($resuliva !=1){
	if(!empty ($this->ds_grup1 )){
		for($g=0;$g<$contar;$g++)
		{
			$grup1=$this->ds_grup1[$g][0];
			 
      $nm_select = "select(select porcentaje from tabla_iva where id=iva_compra),iva_compra  
			from grupo where idgrupo=$grup1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuentas1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuentas1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuentas1 = false;
          $this->ds_cuentas1_erro = $this->Db->ErrorMsg();
      } 
;
			$porivac=($this->ds_cuentas1[0][0]/100);

			 
      $nm_select = "select COALESCE((SUM((recibida*valor)-dscto)*$porivac),0) from _tmp_detalle_orden_compra 
			where idcausacion=$incau and grupo_art=$grup1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivagru1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivagru1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivagru1 = false;
          $this->ds_ivagru1_erro = $this->Db->ErrorMsg();
      } 
;
			$oper=$this->ds_ivagru1[0][0];

			$ivafinal=$ivafinal+$oper;

		}	
	}
}	
	}else{
	 
      $nm_select = "select  COALESCE((SUM((recibida*valor)-dscto)*($porcentaje_iva/100)),0)
			from _tmp_detalle_orden_compra 	where idcausacion=$incau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dst = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dst[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dst = false;
          $this->dst_erro = $this->Db->ErrorMsg();
      } 
;
	$ivafinal=$this->dst[0][0];
	}

return $ivafinal;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function otros_impuesto_compra($art)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
	(select imp_consumo_compra from grupo where idgrupo= (select grupo from articulo where idarticulo=$art))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ivart = false;
          $this->ivart_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
	(select sob_tasa_compra from grupo where idgrupo= (select grupo from articulo where idarticulo=$art))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ivart2 = false;
          $this->ivart2_erro = $this->Db->ErrorMsg();
      } 
;

$datoss = [];
if(!empty ($this->ivart )){
	$datoss["porcc"] = ($this->ivart[0][0]/100);
	$datoss["diner"] = $this->ivart[0][1];
}else{
	$datoss["porcc"] = 0;
	$datoss["diner"] = 0;
}

if(!empty ($this->ivart2 )){
	$datoss["porcc2"] = ($this->ivart2[0][0]/100);
	$datoss["diner2"] = $this->ivart2[0][1];
}else{
	$datoss["porcc2"] = 0;
	$datoss["diner2"] = 0;
}


return $datoss;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function recibida__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  





$this->nm_formatar_campos();
$this->nmgp_refresh_fields = array();
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'recibida';
detalle_remisiones_compra_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function valor__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  



$this->nm_formatar_campos();
$this->nmgp_refresh_fields = array();
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'valor';
detalle_remisiones_compra_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function verificar_causacion()
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

 
      $nm_select = "select p.state from remisiones_compra as p where p.id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vc = array();
     if ($this->idcausacion_ != "")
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
                      $this->ds_vc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vc = false;
          $this->ds_vc_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$estd=$this->ds_vc[0][0];

if($estd==1)
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Remisión ya se encuentra finalizada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones_compra' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Remisión ya se encuentra finalizada";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
        detalle_remisiones_compra_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function control_inv_grupo($id_grupo_new){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calcular_inc_otro_imp_lib($grupo_articulo){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calc_impuestos_compras($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function buscar_matriz($sede_func){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function validar_cierre_contable($fec_doc){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones_compra' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "NO ES POSIBLE PROCESAR ESTE DOCUMENTO, LA FECHA PERTENECE A UN AÑO CONTABLE CERRADO";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
        detalle_remisiones_compra_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function servicio_compra_af ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function insertar_vehiculo_a_historial($vehiculo_1, $conductori_1, $estado_1, $kilometraje_1, $fecha_creacion_1, $observacion) {
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function actualizar_historial_ultimo_vehiculo($vehiculo_id, $fecha_actual) {
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden, $desc_mov, $obser_mov, $f_doc, $f_movi, $f_vence=NULL, $movi_inv, $mov_ban=0,$tar=0,$id_notasprov=0,$sald=0){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret,$caso=0){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';


	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc_n, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc1 , $fecha_grupo, $indice,
								 $bandera_gastos,$bandera_edit){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec,$caso=0,$pror, $bandera_gastos_iva,
							 $bandera_editar){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= (($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= (($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo, $centrox, $tipo_venta = 1){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');

		 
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
				d.articulo = $idarti AND 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function art_fidelizacion($prm_articulo, $sed, $ope){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  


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
                detalle_remisiones_compra_pack_ajax_response();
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
                detalle_remisiones_compra_pack_ajax_response();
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna,$precioventa=0){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
                detalle_remisiones_compra_pack_ajax_response();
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
                detalle_remisiones_compra_pack_ajax_response();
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='',$fechaop=NULL,$valor_new_niff=0, $mmedida=0, $c_mmedida=0, $atributo_id = 0)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
	 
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	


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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
                detalle_remisiones_compra_pack_ajax_response();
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  	
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  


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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones_compra' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
        detalle_remisiones_compra_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones_compra' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
        detalle_remisiones_compra_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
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
                detalle_remisiones_compra_pack_ajax_response();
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
				}

			}

		}
	}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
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

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  	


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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=0,
								   $por_ret_ica=0,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';

	 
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
                detalle_remisiones_compra_pack_ajax_response();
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
                detalle_remisiones_compra_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones_compra' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones_compra' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
        detalle_remisiones_compra_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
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
		$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';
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

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function base_articulo($grup,$iva_tipo){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_dev($grupart)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function base_articulox($art,$iva_tipo){
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
}
function impuesto_otro_articulo_devx($art)
{
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'on';
  		
	 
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
$_SESSION['scriptcase']['detalle_remisiones_compra']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              detalle_remisiones_compra_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['table_refresh'] = true;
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("articulo_"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['table_refresh'])
        {
            return NM_encode_input(NM_encode_input($string));
        }
        else
        {
            return NM_encode_input($string);
        }
    } // form_encode_input


    function scCsrfGetToken()
    {
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['csrf_token'];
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

   function Form_lookup_un_medida_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array(); 
}
if ($this->articulo_ != "" && $this->articulo_ != "")
{ 
   $this->nm_clear_val("articulo_");
   $this->nm_clear_val("articulo_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->articulo_ AND unidad != '')  UNION  (SELECT conversion_id, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = conversion_id) FROM articulo where idarticulo = $this->articulo_ AND conversion_id != '')";

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_un_medida_'][] = $rs->fields[0];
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
   function Form_lookup_color_new_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_comparado_ = $this->comparado_;
   $old_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_faltante_ = $this->faltante_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_porcentaje_dscto_ = $this->porcentaje_dscto_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_comparado_ = $this->comparado_;
   $unformatted_value_imp_consumo_valor_ = $this->imp_consumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_faltante_ = $this->faltante_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, nombre  FROM colores  ORDER BY nombre";

   $this->articulo_ = $old_value_articulo_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->porcentaje_dscto_ = $old_value_porcentaje_dscto_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->comparado_ = $old_value_comparado_;
   $this->imp_consumo_valor_ = $old_value_imp_consumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->faltante_ = $old_value_faltante_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['Lookup_color_new_'][] = $rs->fields[0];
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
      $this->NM_case_insensitive = true;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              detalle_remisiones_compra_pack_ajax_response();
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
              $data_lookup = $this->SC_lookup_articulo_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "articulo", $arg_search, $data_lookup);
              }
          }
      }
      if ($this->NM_case_insensitive)
      {
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $comando = str_replace("#lowerI#", "UCase(", $comando);
          }
          else
          {
              $comando = str_replace("#lowerI#", "Upper(", $comando);
           }
          $comando = str_replace("#lowerF#", ")", $comando);
      }
      else
      {
          $comando = str_replace("#lowerI#", "", $comando);
          $comando = str_replace("#lowerF#", "", $comando);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_detalle_remisiones_compra = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['total'] = $qt_geral_reg_detalle_remisiones_compra;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          detalle_remisiones_compra_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          detalle_remisiones_compra_pack_ajax_response();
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
      $nm_ini_lower = " #lowerI#";
      $nm_fim_lower = "#lowerF#";
      $nm_numeric[] = "id";$nm_numeric[] = "idcausacion";$nm_numeric[] = "articulo";$nm_numeric[] = "cantidad";$nm_numeric[] = "valor";$nm_numeric[] = "iva";$nm_numeric[] = "dscto";$nm_numeric[] = "total";$nm_numeric[] = "recibida";$nm_numeric[] = "faltante";$nm_numeric[] = "sobrante";$nm_numeric[] = "consecutivotmp";$nm_numeric[] = "genera";$nm_numeric[] = "dpp_art";$nm_numeric[] = "id_ordenc";$nm_numeric[] = "un_medida";$nm_numeric[] = "grupo_art";$nm_numeric[] = "comparado";$nm_numeric[] = "devolucion";$nm_numeric[] = "valor_devolucion";$nm_numeric[] = "vr_costopromedio";$nm_numeric[] = "dscto_siniva_devolucion";$nm_numeric[] = "porcentaje_dscto";$nm_numeric[] = "imp_consumo_valor";$nm_numeric[] = "sobretasa_valor";$nm_numeric[] = "color_new";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['decimal_db'] == ".")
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
         $nm_ini_lower = "";
         $nm_fim_lower = "";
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
   function SC_lookup_articulo_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT concat(referencia_anter,'-',parte_numero,'-',nombre), idarticulo FROM articulo WHERE (CAST (idarticulo AS TEXT) LIKE '%$campo%') AND (1 " . $_SESSION['busqueda'] . ")" ; 
       }
       else
       {
           $nm_comando = "SELECT concat(referencia_anter,'-',parte_numero,'-',nombre), idarticulo FROM articulo WHERE (concat(referencia_anter,'-',parte_numero,'-',nombre) LIKE '%$campo%') AND (1 " . $_SESSION['busqueda'] . ")" ; 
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
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
       {
           $nm_comando = str_replace("#lowerI#", "UCase(", $nm_comando);
       }
       else
       {
           $nm_comando = str_replace("#lowerI#", "Upper(", $nm_comando);
       }
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
       $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
       if ($rx = $this->Db->Execute($nm_comando)) 
       { 
           $campo = $campo_orig;
           if ($this->NM_case_insensitive)
           {
               $campo  = sc_strtoupper($campo);
           }
           while (!$rx->EOF) 
           { 
               $chave = $rx->fields[1];
               $label = $rx->fields[0];
               if ($this->NM_case_insensitive)
               {
                   $label  = sc_strtoupper($label);
               }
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
       $nmgp_saida_form = "detalle_remisiones_compra_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['nm_run_menu'] = 2;
       $nmgp_saida_form = "detalle_remisiones_compra_fim.php";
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
       detalle_remisiones_compra_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['masterValue']);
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones_compra']['masterValue'] = $this->NM_ajax_info['masterValue'];
    } // sc_master_value
    function sc_ajax_message($sMessage, $sTitle = '', $sParam = '', $sRedirPar = '')
    {
        if ($this->NM_ajax_flag)
        {
            $this->NM_ajax_info['ajaxMessage'] = array();
            if ('' != $sParam)
            {
                $aParamList = explode('&', $sParam);
                foreach ($aParamList as $sParamItem)
                {
                    $aParamData = explode('=', $sParamItem);
                    if (2 == sizeof($aParamData) &&
                        in_array($aParamData[0], array('modal', 'timeout', 'button', 'button_label', 'top', 'left', 'width', 'height', 'redir', 'redir_target', 'show_close', 'body_icon', 'toast', 'toast_pos', 'type')))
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
}
?>

<?php
//
class form_bancos_detalle_apl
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
   var $id_banco_det_;
   var $id_bancos_;
   var $documento_;
   var $vlr_retefuente_;
   var $vlr_reteiva_;
   var $vlr_reteica_;
   var $vlr_dscto_;
   var $vlr_abono_;
   var $vlr_total_;
   var $saldo_pendiente_;
   var $band_;
   var $ajuste_peso_;
   var $neg_pos_;
   var $neg_pos__1;
   var $tipo_rete_;
   var $tipo_rete__1;
   var $retegarantia_;
   var $perdidadpp_;
   var $tip_pago_;
   var $tip_pago__1;
   var $intereses_;
   var $mora_;
   var $concepto_dscto_;
   var $doc_;
   var $fecha_vence_;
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
   var $form_vert_form_bancos_detalle = array();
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
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['ajuste_peso_']))
          {
              $this->ajuste_peso_ = $this->NM_ajax_info['param']['ajuste_peso_'];
          }
          if (isset($this->NM_ajax_info['param']['band_']))
          {
              $this->band_ = $this->NM_ajax_info['param']['band_'];
          }
          if (isset($this->NM_ajax_info['param']['concepto_dscto_']))
          {
              $this->concepto_dscto_ = $this->NM_ajax_info['param']['concepto_dscto_'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['doc_']))
          {
              $this->doc_ = $this->NM_ajax_info['param']['doc_'];
          }
          if (isset($this->NM_ajax_info['param']['documento_']))
          {
              $this->documento_ = $this->NM_ajax_info['param']['documento_'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_vence_']))
          {
              $this->fecha_vence_ = $this->NM_ajax_info['param']['fecha_vence_'];
          }
          if (isset($this->NM_ajax_info['param']['id_banco_det_']))
          {
              $this->id_banco_det_ = $this->NM_ajax_info['param']['id_banco_det_'];
          }
          if (isset($this->NM_ajax_info['param']['id_bancos_']))
          {
              $this->id_bancos_ = $this->NM_ajax_info['param']['id_bancos_'];
          }
          if (isset($this->NM_ajax_info['param']['intereses_']))
          {
              $this->intereses_ = $this->NM_ajax_info['param']['intereses_'];
          }
          if (isset($this->NM_ajax_info['param']['mora_']))
          {
              $this->mora_ = $this->NM_ajax_info['param']['mora_'];
          }
          if (isset($this->NM_ajax_info['param']['neg_pos_']))
          {
              $this->neg_pos_ = $this->NM_ajax_info['param']['neg_pos_'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_row']))
          {
              $this->nmgp_refresh_row = $this->NM_ajax_info['param']['nmgp_refresh_row'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['retegarantia_']))
          {
              $this->retegarantia_ = $this->NM_ajax_info['param']['retegarantia_'];
          }
          if (isset($this->NM_ajax_info['param']['saldo_pendiente_']))
          {
              $this->saldo_pendiente_ = $this->NM_ajax_info['param']['saldo_pendiente_'];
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
          if (isset($this->NM_ajax_info['param']['tip_pago_']))
          {
              $this->tip_pago_ = $this->NM_ajax_info['param']['tip_pago_'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_rete_']))
          {
              $this->tipo_rete_ = $this->NM_ajax_info['param']['tipo_rete_'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_abono_']))
          {
              $this->vlr_abono_ = $this->NM_ajax_info['param']['vlr_abono_'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_dscto_']))
          {
              $this->vlr_dscto_ = $this->NM_ajax_info['param']['vlr_dscto_'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_retefuente_']))
          {
              $this->vlr_retefuente_ = $this->NM_ajax_info['param']['vlr_retefuente_'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_reteica_']))
          {
              $this->vlr_reteica_ = $this->NM_ajax_info['param']['vlr_reteica_'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_reteiva_']))
          {
              $this->vlr_reteiva_ = $this->NM_ajax_info['param']['vlr_reteiva_'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_total_']))
          {
              $this->vlr_total_ = $this->NM_ajax_info['param']['vlr_total_'];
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
      $this->sc_conv_var['id_banco_det'] = "id_banco_det_";
      $this->sc_conv_var['id_bancos'] = "id_bancos_";
      $this->sc_conv_var['documento'] = "documento_";
      $this->sc_conv_var['vlr_retefuente'] = "vlr_retefuente_";
      $this->sc_conv_var['vlr_reteiva'] = "vlr_reteiva_";
      $this->sc_conv_var['vlr_reteica'] = "vlr_reteica_";
      $this->sc_conv_var['vlr_dscto'] = "vlr_dscto_";
      $this->sc_conv_var['vlr_abono'] = "vlr_abono_";
      $this->sc_conv_var['vlr_total'] = "vlr_total_";
      $this->sc_conv_var['saldo_pendiente'] = "saldo_pendiente_";
      $this->sc_conv_var['band'] = "band_";
      $this->sc_conv_var['ajuste_peso'] = "ajuste_peso_";
      $this->sc_conv_var['neg_pos'] = "neg_pos_";
      $this->sc_conv_var['tipo_rete'] = "tipo_rete_";
      $this->sc_conv_var['retegarantia'] = "retegarantia_";
      $this->sc_conv_var['perdidadpp'] = "perdidadpp_";
      $this->sc_conv_var['tip_pago'] = "tip_pago_";
      $this->sc_conv_var['intereses'] = "intereses_";
      $this->sc_conv_var['mora'] = "mora_";
      $this->sc_conv_var['concepto_dscto'] = "concepto_dscto_";
      $this->sc_conv_var['doc'] = "doc_";
      $this->sc_conv_var['fecha_vence'] = "fecha_vence_";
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['embutida_parms']);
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
                 nm_limpa_str_form_bancos_detalle($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 if ($cadapar[0] == "id_banco_det_")
                 {
                     $this->NM_where_filter .= (empty($this->NM_where_filter)) ? "(" : " and ";
                     $this->NM_where_filter .= "id_banco_det = " . $this->id_banco_det_;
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
              $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_bancos_detalle_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['initialize'];
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_bancos_detalle']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_bancos_detalle']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_bancos_detalle'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_bancos_detalle']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_bancos_detalle']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_bancos_detalle') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_bancos_detalle']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - bancos_detalle";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_bancos_detalle")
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



      $_SESSION['scriptcase']['error_icon']['form_bancos_detalle']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_bancos_detalle'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "off";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
      $this->nmgp_botoes['update'] = "off";
      $this->nmgp_botoes['delete'] = "off";
      if ('total' == $this->form_paginacao)
      {
          $this->nmgp_botoes['first']   = "off";
          $this->nmgp_botoes['back']    = "off";
          $this->nmgp_botoes['forward'] = "off";
          $this->nmgp_botoes['last']    = "off";
          $this->nmgp_botoes['navpage'] = "off";
          $this->nmgp_botoes['goto']    = "off";
          $this->nmgp_botoes['qtline']  = "off";
          $this->nmgp_botoes['summary'] = "off";
      }
      else
      {
      $this->nmgp_botoes['first'] = "off";
      $this->nmgp_botoes['back'] = "off";
      $this->nmgp_botoes['forward'] = "off";
      $this->nmgp_botoes['last'] = "off";
      $this->nmgp_botoes['summary'] = "off";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      }
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_bancos_detalle']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_bancos_detalle'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_bancos_detalle'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_bancos_detalle", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_bancos_detalle_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_bancos_detalle_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_bancos_detalle/form_bancos_detalle_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_bancos_detalle_erro.class.php"); 
      }
      $this->Erro      = new form_bancos_detalle_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao']))
         { 
             if ($this->id_banco_det_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['final'];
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
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off'; 
      }
      if ($nm_opc_lookup == "lookup")
      { 
          if ($GLOBALS['F'] == "fecha_vence_")
          { 
              $nm_parms   = substr($GLOBALS['P0'], 1, strlen($GLOBALS['P0']) - 2);
              $array_vars = explode(",", $nm_parms);
              $this->documento_ = $array_vars[0];
              $documento_       = $this->documento_;
              nm_limpa_numero($documento_, $this->field_config['documento_']['symbol_grp']); 
              $this->documento_       = $documento_;
              $this->lookup_fecha_vence_($conteudo);
              $conteudo = str_replace("&", "&amp;", $conteudo); 
              $conteudo = str_replace("\/" , "\/", $conteudo); 
              echo "<html><head></head>";
              echo " <body onload=\"p=document.layers?parentLayer:window.parent;p.jsrsLoaded('" . $GLOBALS['C'] . "');\">";
              echo "  jsrsPayload:";
              echo "  <br>";
              echo "  <form name=\"jsrs_Form\"><textarea name=\"jsrs_Payload\">";
              echo "$conteudo";
              echo " </textarea></form></body></html>";
          } 
          $this->NM_close_db(); 
          exit;
      } 
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- fecha_vence_
      $this->field_config['fecha_vence_']                 = array();
      $this->field_config['fecha_vence_']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_vence_']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_vence_']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_vence_');
      //-- saldo_pendiente_
      $this->field_config['saldo_pendiente_']               = array();
      $this->field_config['saldo_pendiente_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['saldo_pendiente_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['saldo_pendiente_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['saldo_pendiente_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['saldo_pendiente_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['saldo_pendiente_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- intereses_
      $this->field_config['intereses_']               = array();
      $this->field_config['intereses_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['intereses_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['intereses_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['intereses_']['symbol_mon'] = '';
      $this->field_config['intereses_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['intereses_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- mora_
      $this->field_config['mora_']               = array();
      $this->field_config['mora_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['mora_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['mora_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['mora_']['symbol_mon'] = '';
      $this->field_config['mora_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['mora_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vlr_retefuente_
      $this->field_config['vlr_retefuente_']               = array();
      $this->field_config['vlr_retefuente_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_retefuente_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_retefuente_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_retefuente_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['vlr_retefuente_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_retefuente_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vlr_reteiva_
      $this->field_config['vlr_reteiva_']               = array();
      $this->field_config['vlr_reteiva_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_reteiva_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_reteiva_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_reteiva_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['vlr_reteiva_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_reteiva_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vlr_reteica_
      $this->field_config['vlr_reteica_']               = array();
      $this->field_config['vlr_reteica_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_reteica_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_reteica_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_reteica_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['vlr_reteica_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_reteica_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- retegarantia_
      $this->field_config['retegarantia_']               = array();
      $this->field_config['retegarantia_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['retegarantia_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['retegarantia_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['retegarantia_']['symbol_mon'] = '';
      $this->field_config['retegarantia_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['retegarantia_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vlr_abono_
      $this->field_config['vlr_abono_']               = array();
      $this->field_config['vlr_abono_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_abono_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_abono_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_abono_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['vlr_abono_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_abono_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vlr_dscto_
      $this->field_config['vlr_dscto_']               = array();
      $this->field_config['vlr_dscto_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_dscto_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_dscto_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_dscto_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['vlr_dscto_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_dscto_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- ajuste_peso_
      $this->field_config['ajuste_peso_']               = array();
      $this->field_config['ajuste_peso_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['ajuste_peso_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['ajuste_peso_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['ajuste_peso_']['symbol_mon'] = '';
      $this->field_config['ajuste_peso_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['ajuste_peso_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- vlr_total_
      $this->field_config['vlr_total_']               = array();
      $this->field_config['vlr_total_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_total_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_total_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_total_']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['vlr_total_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_total_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- band_
      $this->field_config['band_']               = array();
      $this->field_config['band_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['band_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['band_']['symbol_dec'] = '';
      $this->field_config['band_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['band_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_bancos_
      $this->field_config['id_bancos_']               = array();
      $this->field_config['id_bancos_']['symbol_grp'] = '';
      $this->field_config['id_bancos_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_bancos_']['symbol_dec'] = '';
      $this->field_config['id_bancos_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_bancos_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_banco_det_
      $this->field_config['id_banco_det_']               = array();
      $this->field_config['id_banco_det_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_banco_det_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_banco_det_']['symbol_dec'] = '';
      $this->field_config['id_banco_det_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_banco_det_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- documento_
      $this->field_config['documento_']               = array();
      $this->field_config['documento_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['documento_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['documento_']['symbol_dec'] = '';
      $this->field_config['documento_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['documento_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- perdidadpp_
      $this->field_config['perdidadpp_']               = array();
      $this->field_config['perdidadpp_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['perdidadpp_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['perdidadpp_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['perdidadpp_']['symbol_mon'] = '';
      $this->field_config['perdidadpp_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['perdidadpp_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Gera_log_access'] = false;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opc_edit'] = true;  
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
         form_bancos_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_converte_datas();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         form_bancos_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_banco_det_)) { $this->nm_limpa_alfa($this->id_banco_det_); }
         if (isset($this->id_bancos_)) { $this->nm_limpa_alfa($this->id_bancos_); }
         if (isset($this->documento_)) { $this->nm_limpa_alfa($this->documento_); }
         if (isset($this->vlr_retefuente_)) { $this->nm_limpa_alfa($this->vlr_retefuente_); }
         if (isset($this->vlr_reteiva_)) { $this->nm_limpa_alfa($this->vlr_reteiva_); }
         if (isset($this->vlr_reteica_)) { $this->nm_limpa_alfa($this->vlr_reteica_); }
         if (isset($this->vlr_dscto_)) { $this->nm_limpa_alfa($this->vlr_dscto_); }
         if (isset($this->vlr_abono_)) { $this->nm_limpa_alfa($this->vlr_abono_); }
         if (isset($this->vlr_total_)) { $this->nm_limpa_alfa($this->vlr_total_); }
         if (isset($this->saldo_pendiente_)) { $this->nm_limpa_alfa($this->saldo_pendiente_); }
         if (isset($this->band_)) { $this->nm_limpa_alfa($this->band_); }
         if (isset($this->ajuste_peso_)) { $this->nm_limpa_alfa($this->ajuste_peso_); }
         if (isset($this->neg_pos_)) { $this->nm_limpa_alfa($this->neg_pos_); }
         if (isset($this->tipo_rete_)) { $this->nm_limpa_alfa($this->tipo_rete_); }
         if (isset($this->retegarantia_)) { $this->nm_limpa_alfa($this->retegarantia_); }
         if (isset($this->tip_pago_)) { $this->nm_limpa_alfa($this->tip_pago_); }
         if (isset($this->intereses_)) { $this->nm_limpa_alfa($this->intereses_); }
         if (isset($this->mora_)) { $this->nm_limpa_alfa($this->mora_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert];
             $this->perdidadpp_ = $this->nmgp_dados_form['perdidadpp_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_bancos_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_bancos_detalle']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_bancos_detalle'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_bancos_detalle'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_bancos_detalle'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_bancos_detalle'][] = $this->Campos_Mens_erro;
                  }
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_atualiz'] == "ok")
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
         form_bancos_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_tip_pago_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tip_pago_');
          }
          if ('validate_doc_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_');
          }
          if ('validate_fecha_vence_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_vence_');
          }
          if ('validate_saldo_pendiente_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'saldo_pendiente_');
          }
          if ('validate_intereses_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'intereses_');
          }
          if ('validate_mora_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'mora_');
          }
          if ('validate_tipo_rete_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_rete_');
          }
          if ('validate_vlr_retefuente_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_retefuente_');
          }
          if ('validate_vlr_reteiva_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_reteiva_');
          }
          if ('validate_vlr_reteica_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_reteica_');
          }
          if ('validate_retegarantia_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'retegarantia_');
          }
          if ('validate_vlr_abono_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_abono_');
          }
          if ('validate_vlr_dscto_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_dscto_');
          }
          if ('validate_concepto_dscto_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'concepto_dscto_');
          }
          if ('validate_ajuste_peso_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ajuste_peso_');
          }
          if ('validate_neg_pos_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'neg_pos_');
          }
          if ('validate_vlr_total_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_total_');
          }
          if ('validate_band_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'band_');
          }
          if ('validate_id_bancos_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_bancos_');
          }
          if ('validate_id_banco_det_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_banco_det_');
          }
          if ('validate_documento_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'documento_');
          }
          form_bancos_detalle_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->tip_pago_ = $GLOBALS["tip_pago_" . $sc_seq_vert]; 
         $this->doc_ = $GLOBALS["doc_" . $sc_seq_vert]; 
         $this->fecha_vence_ = $GLOBALS["fecha_vence_" . $sc_seq_vert]; 
         $this->saldo_pendiente_ = $GLOBALS["saldo_pendiente_" . $sc_seq_vert]; 
         $this->intereses_ = $GLOBALS["intereses_" . $sc_seq_vert]; 
         $this->mora_ = $GLOBALS["mora_" . $sc_seq_vert]; 
         $this->tipo_rete_ = $GLOBALS["tipo_rete_" . $sc_seq_vert]; 
         $this->vlr_retefuente_ = $GLOBALS["vlr_retefuente_" . $sc_seq_vert]; 
         $this->vlr_reteiva_ = $GLOBALS["vlr_reteiva_" . $sc_seq_vert]; 
         $this->vlr_reteica_ = $GLOBALS["vlr_reteica_" . $sc_seq_vert]; 
         $this->retegarantia_ = $GLOBALS["retegarantia_" . $sc_seq_vert]; 
         $this->vlr_abono_ = $GLOBALS["vlr_abono_" . $sc_seq_vert]; 
         $this->vlr_dscto_ = $GLOBALS["vlr_dscto_" . $sc_seq_vert]; 
         $this->concepto_dscto_ = $GLOBALS["concepto_dscto_" . $sc_seq_vert]; 
         $this->ajuste_peso_ = $GLOBALS["ajuste_peso_" . $sc_seq_vert]; 
         $this->neg_pos_ = $GLOBALS["neg_pos_" . $sc_seq_vert]; 
         $this->vlr_total_ = $GLOBALS["vlr_total_" . $sc_seq_vert]; 
         $this->band_ = $GLOBALS["band_" . $sc_seq_vert]; 
         $this->id_bancos_ = $GLOBALS["id_bancos_" . $sc_seq_vert]; 
         $this->id_banco_det_ = $GLOBALS["id_banco_det_" . $sc_seq_vert]; 
         $this->documento_ = $GLOBALS["documento_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert];
             $this->perdidadpp_ = $this->nmgp_dados_form['perdidadpp_']; 
         }
         if (isset($this->id_banco_det_)) { $this->nm_limpa_alfa($this->id_banco_det_); }
         if (isset($this->id_bancos_)) { $this->nm_limpa_alfa($this->id_bancos_); }
         if (isset($this->documento_)) { $this->nm_limpa_alfa($this->documento_); }
         if (isset($this->vlr_retefuente_)) { $this->nm_limpa_alfa($this->vlr_retefuente_); }
         if (isset($this->vlr_reteiva_)) { $this->nm_limpa_alfa($this->vlr_reteiva_); }
         if (isset($this->vlr_reteica_)) { $this->nm_limpa_alfa($this->vlr_reteica_); }
         if (isset($this->vlr_dscto_)) { $this->nm_limpa_alfa($this->vlr_dscto_); }
         if (isset($this->vlr_abono_)) { $this->nm_limpa_alfa($this->vlr_abono_); }
         if (isset($this->vlr_total_)) { $this->nm_limpa_alfa($this->vlr_total_); }
         if (isset($this->saldo_pendiente_)) { $this->nm_limpa_alfa($this->saldo_pendiente_); }
         if (isset($this->band_)) { $this->nm_limpa_alfa($this->band_); }
         if (isset($this->ajuste_peso_)) { $this->nm_limpa_alfa($this->ajuste_peso_); }
         if (isset($this->neg_pos_)) { $this->nm_limpa_alfa($this->neg_pos_); }
         if (isset($this->tipo_rete_)) { $this->nm_limpa_alfa($this->tipo_rete_); }
         if (isset($this->retegarantia_)) { $this->nm_limpa_alfa($this->retegarantia_); }
         if (isset($this->tip_pago_)) { $this->nm_limpa_alfa($this->tip_pago_); }
         if (isset($this->intereses_)) { $this->nm_limpa_alfa($this->intereses_); }
         if (isset($this->mora_)) { $this->nm_limpa_alfa($this->mora_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_disabled'] = array();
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
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tip_pago_'] =  $this->tip_pago_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['doc_'] =  $this->doc_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['fecha_vence_'] =  $this->fecha_vence_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['saldo_pendiente_'] =  $this->saldo_pendiente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['intereses_'] =  $this->intereses_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['mora_'] =  $this->mora_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tipo_rete_'] =  $this->tipo_rete_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_retefuente_'] =  $this->vlr_retefuente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteiva_'] =  $this->vlr_reteiva_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteica_'] =  $this->vlr_reteica_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['retegarantia_'] =  $this->retegarantia_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_abono_'] =  $this->vlr_abono_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_dscto_'] =  $this->vlr_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['concepto_dscto_'] =  $this->concepto_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['ajuste_peso_'] =  $this->ajuste_peso_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['neg_pos_'] =  $this->neg_pos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_total_'] =  $this->vlr_total_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['band_'] =  $this->band_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_bancos_'] =  $this->id_bancos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_banco_det_'] =  $this->id_banco_det_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['documento_'] =  $this->documento_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['perdidadpp_'] =  $this->perdidadpp_; 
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

          if ($this->sc_after_all_update) {
          $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off'; 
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
      if ($this->NM_ajax_flag && ('navigate_form' == $this->NM_ajax_opcao || !empty($this->nmgp_refresh_fields)))
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          $this->NM_close_db();
          form_bancos_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_bancos_detalle);
          $this->NM_ajax_info['fldList']['id_banco_det_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_banco_det_']);
          $this->NM_close_db();
          form_bancos_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_ajuste_peso__onchange' == $this->NM_ajax_opcao)
          {
              $this->ajuste_peso__onChange();
          }
          if ('event_mora__onchange' == $this->NM_ajax_opcao)
          {
              $this->mora__onChange();
          }
          if ('event_neg_pos__onchange' == $this->NM_ajax_opcao)
          {
              $this->neg_pos__onChange();
          }
          if ('event_retegarantia__onchange' == $this->NM_ajax_opcao)
          {
              $this->retegarantia__onChange();
          }
          if ('event_tip_pago__onchange' == $this->NM_ajax_opcao)
          {
              $this->tip_pago__onChange();
          }
          if ('event_tipo_rete__onchange' == $this->NM_ajax_opcao)
          {
              $this->tipo_rete__onChange();
          }
          if ('event_vlr_abono__onchange' == $this->NM_ajax_opcao)
          {
              $this->vlr_abono__onChange();
          }
          if ('event_vlr_abono__onfocus' == $this->NM_ajax_opcao)
          {
              $this->vlr_abono__onFocus();
          }
          if ('event_vlr_dscto__onchange' == $this->NM_ajax_opcao)
          {
              $this->vlr_dscto__onChange();
          }
          if ('event_vlr_retefuente__onchange' == $this->NM_ajax_opcao)
          {
              $this->vlr_retefuente__onChange();
          }
          if ('event_vlr_reteica__onchange' == $this->NM_ajax_opcao)
          {
              $this->vlr_reteica__onChange();
          }
          if ('event_vlr_reteiva__onchange' == $this->NM_ajax_opcao)
          {
              $this->vlr_reteiva__onChange();
          }
          $this->NM_close_db();
          form_bancos_detalle_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['inline_form_seq'] = $this->sc_seq_row;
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
              form_bancos_detalle_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_bancos_detalle.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - bancos_detalle") ?></TITLE>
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
<form name="Fdown" method="get" action="form_bancos_detalle_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_bancos_detalle"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_bancos_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_bancos_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_bancos_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_bancos_detalle_pack_ajax_response();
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
   function lookup_fecha_vence_(&$conteudo)
   {
      global  $documento_;
      $guarda_formatado = $this->formatado;
      $this->nm_tira_formatacao();
      $Salva_opc = $this->nmgp_opcao;
      $this->nmgp_opcao = "lookup_rpc";
      $this->nm_converte_datas();
      $this->nmgp_opcao = $Salva_opc;
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      {
          $nm_comando = "SELECT str_replace (convert(char(10),date(fecha_vence),102), '.', '-') + ' ' + convert(char(8),date(fecha_vence),20) as fecha_vence_0 FROM factura_caja  WHERE id_t = '$this->documento_'  ORDER BY fecha_vence";
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      {
          $nm_comando = "SELECT convert(char(19),date(fecha_vence),121) as fecha_vence_0 FROM factura_caja  WHERE id_t = '$this->documento_'  ORDER BY fecha_vence";
      }
      else
      {
          $nm_comando = "SELECT date(fecha_vence) 
FROM factura_caja 
WHERE id_t = '$this->documento_' 
ORDER BY fecha_vence";
      }
      if ($this->documento_ == "")
      { 
          $conteudo = ""; 
          $this->nm_formatar_campos();
          return; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($rs = $this->Db->Execute($nm_comando)) 
      {
          $conteudo = (isset($rs->fields[0])) ? $rs->fields[0] : ""; 
          $rs->Close() ; 
      } 
      elseif ($GLOBALS["NM_ERRO_IBASE"] != 1)  
      {  
          $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit; 
      } 
      $GLOBALS["NM_ERRO_IBASE"] = 0; 
      foreach ($this->Before_unformat as $Cmp => $Val)
      {
          $this->$Cmp = $Val;
          $this->formatado = $guarda_formatado;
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
           case 'tip_pago_':
               return "Abono a:";
               break;
           case 'doc_':
               return "Doc.";
               break;
           case 'fecha_vence_':
               return "Fec.Vence";
               break;
           case 'saldo_pendiente_':
               return "Saldo actual";
               break;
           case 'intereses_':
               return "Intereses";
               break;
           case 'mora_':
               return "Mora";
               break;
           case 'tipo_rete_':
               return "Tipo Retencion";
               break;
           case 'vlr_retefuente_':
               return "Retefuente";
               break;
           case 'vlr_reteiva_':
               return "Reteiva";
               break;
           case 'vlr_reteica_':
               return "Reteica";
               break;
           case 'retegarantia_':
               return "Retegarantia";
               break;
           case 'vlr_abono_':
               return "Vlr Abono";
               break;
           case 'vlr_dscto_':
               return "Dscto";
               break;
           case 'concepto_dscto_':
               return "";
               break;
           case 'ajuste_peso_':
               return "Val. Ajuste";
               break;
           case 'neg_pos_':
               return "Ajuste Peso";
               break;
           case 'vlr_total_':
               return "Total";
               break;
           case 'band_':
               return "Band";
               break;
           case 'id_bancos_':
               return "Id Bancos";
               break;
           case 'id_banco_det_':
               return "Id Banco Det";
               break;
           case 'documento_':
               return "Factura";
               break;
           case 'perdidadpp_':
               return "Perdidadpp";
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
     global $nm_browser, $teste_validade, $sc_seq_vert;
//---------------------------------------------------------
     $this->sc_force_zero = array();

     if ('' == $filtro && isset($this->nm_form_submit) && '1' == $this->nm_form_submit && $this->scCsrfGetToken() != $this->csrf_token)
     {
          $this->Campos_Mens_erro .= (empty($this->Campos_Mens_erro)) ? "" : "<br />";
          $this->Campos_Mens_erro .= "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          if ($this->NM_ajax_flag)
          {
              if (!isset($this->NM_ajax_info['errList']['geral_form_bancos_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_bancos_detalle']))
              {
                  $this->NM_ajax_info['errList']['geral_form_bancos_detalle'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_bancos_detalle'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'tip_pago_' == $filtro)
        $this->ValidateField_tip_pago_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'doc_' == $filtro)
        $this->ValidateField_doc_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_vence_' == $filtro)
        $this->ValidateField_fecha_vence_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'saldo_pendiente_' == $filtro)
        $this->ValidateField_saldo_pendiente_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'intereses_' == $filtro)
        $this->ValidateField_intereses_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'mora_' == $filtro)
        $this->ValidateField_mora_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_rete_' == $filtro)
        $this->ValidateField_tipo_rete_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_retefuente_' == $filtro)
        $this->ValidateField_vlr_retefuente_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_reteiva_' == $filtro)
        $this->ValidateField_vlr_reteiva_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_reteica_' == $filtro)
        $this->ValidateField_vlr_reteica_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'retegarantia_' == $filtro)
        $this->ValidateField_retegarantia_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_abono_' == $filtro)
        $this->ValidateField_vlr_abono_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_dscto_' == $filtro)
        $this->ValidateField_vlr_dscto_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'concepto_dscto_' == $filtro)
        $this->ValidateField_concepto_dscto_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ajuste_peso_' == $filtro)
        $this->ValidateField_ajuste_peso_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'neg_pos_' == $filtro)
        $this->ValidateField_neg_pos_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_total_' == $filtro)
        $this->ValidateField_vlr_total_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'band_' == $filtro)
        $this->ValidateField_band_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_bancos_' == $filtro)
        $this->ValidateField_id_bancos_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_banco_det_' == $filtro)
        $this->ValidateField_id_banco_det_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'documento_' == $filtro)
        $this->ValidateField_documento_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_tip_pago_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tip_pago_ == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->tip_pago_ === "" || is_null($this->tip_pago_))  
      { 
          $this->tip_pago_ = 0;
          $this->sc_force_zero[] = 'tip_pago_';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tip_pago_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tip_pago_

    function ValidateField_doc_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->doc_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_

    function ValidateField_fecha_vence_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->fecha_vence_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_vence_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_vence_

    function ValidateField_saldo_pendiente_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->saldo_pendiente_ === "" || is_null($this->saldo_pendiente_))  
      { 
          $this->saldo_pendiente_ = 0;
          $this->sc_force_zero[] = 'saldo_pendiente_';
      } 
      if (!empty($this->field_config['saldo_pendiente_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo_pendiente_, $this->field_config['saldo_pendiente_']['symbol_dec'], $this->field_config['saldo_pendiente_']['symbol_grp'], $this->field_config['saldo_pendiente_']['symbol_mon']); 
          nm_limpa_valor($this->saldo_pendiente_, $this->field_config['saldo_pendiente_']['symbol_dec'], $this->field_config['saldo_pendiente_']['symbol_grp']) ; 
          if ('.' == substr($this->saldo_pendiente_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->saldo_pendiente_, 1)))
              {
                  $this->saldo_pendiente_ = '';
              }
              else
              {
                  $this->saldo_pendiente_ = '0' . $this->saldo_pendiente_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->saldo_pendiente_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->saldo_pendiente_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo actual: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['saldo_pendiente_']))
                  {
                      $Campos_Erros['saldo_pendiente_'] = array();
                  }
                  $Campos_Erros['saldo_pendiente_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['saldo_pendiente_']) || !is_array($this->NM_ajax_info['errList']['saldo_pendiente_']))
                  {
                      $this->NM_ajax_info['errList']['saldo_pendiente_'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo_pendiente_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->saldo_pendiente_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo actual; " ; 
                  if (!isset($Campos_Erros['saldo_pendiente_']))
                  {
                      $Campos_Erros['saldo_pendiente_'] = array();
                  }
                  $Campos_Erros['saldo_pendiente_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['saldo_pendiente_']) || !is_array($this->NM_ajax_info['errList']['saldo_pendiente_']))
                  {
                      $this->NM_ajax_info['errList']['saldo_pendiente_'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo_pendiente_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'saldo_pendiente_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_saldo_pendiente_

    function ValidateField_intereses_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->intereses_ === "" || is_null($this->intereses_))  
      { 
          $this->intereses_ = 0;
          $this->sc_force_zero[] = 'intereses_';
      } 
      if (!empty($this->field_config['intereses_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->intereses_, $this->field_config['intereses_']['symbol_dec'], $this->field_config['intereses_']['symbol_grp'], $this->field_config['intereses_']['symbol_mon']); 
          nm_limpa_valor($this->intereses_, $this->field_config['intereses_']['symbol_dec'], $this->field_config['intereses_']['symbol_grp']) ; 
          if ('.' == substr($this->intereses_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->intereses_, 1)))
              {
                  $this->intereses_ = '';
              }
              else
              {
                  $this->intereses_ = '0' . $this->intereses_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->intereses_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->intereses_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Intereses: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['intereses_']))
                  {
                      $Campos_Erros['intereses_'] = array();
                  }
                  $Campos_Erros['intereses_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['intereses_']) || !is_array($this->NM_ajax_info['errList']['intereses_']))
                  {
                      $this->NM_ajax_info['errList']['intereses_'] = array();
                  }
                  $this->NM_ajax_info['errList']['intereses_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->intereses_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Intereses; " ; 
                  if (!isset($Campos_Erros['intereses_']))
                  {
                      $Campos_Erros['intereses_'] = array();
                  }
                  $Campos_Erros['intereses_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['intereses_']) || !is_array($this->NM_ajax_info['errList']['intereses_']))
                  {
                      $this->NM_ajax_info['errList']['intereses_'] = array();
                  }
                  $this->NM_ajax_info['errList']['intereses_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'intereses_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_intereses_

    function ValidateField_mora_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->mora_ === "" || is_null($this->mora_))  
      { 
          $this->mora_ = 0;
          $this->sc_force_zero[] = 'mora_';
      } 
      if (!empty($this->field_config['mora_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->mora_, $this->field_config['mora_']['symbol_dec'], $this->field_config['mora_']['symbol_grp'], $this->field_config['mora_']['symbol_mon']); 
          nm_limpa_valor($this->mora_, $this->field_config['mora_']['symbol_dec'], $this->field_config['mora_']['symbol_grp']) ; 
          if ('.' == substr($this->mora_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->mora_, 1)))
              {
                  $this->mora_ = '';
              }
              else
              {
                  $this->mora_ = '0' . $this->mora_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->mora_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->mora_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Mora: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['mora_']))
                  {
                      $Campos_Erros['mora_'] = array();
                  }
                  $Campos_Erros['mora_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['mora_']) || !is_array($this->NM_ajax_info['errList']['mora_']))
                  {
                      $this->NM_ajax_info['errList']['mora_'] = array();
                  }
                  $this->NM_ajax_info['errList']['mora_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->mora_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Mora; " ; 
                  if (!isset($Campos_Erros['mora_']))
                  {
                      $Campos_Erros['mora_'] = array();
                  }
                  $Campos_Erros['mora_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['mora_']) || !is_array($this->NM_ajax_info['errList']['mora_']))
                  {
                      $this->NM_ajax_info['errList']['mora_'] = array();
                  }
                  $this->NM_ajax_info['errList']['mora_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'mora_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_mora_

    function ValidateField_tipo_rete_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->tipo_rete_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']) && !in_array($this->tipo_rete_, $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['tipo_rete_']))
                   {
                       $Campos_Erros['tipo_rete_'] = array();
                   }
                   $Campos_Erros['tipo_rete_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['tipo_rete_']) || !is_array($this->NM_ajax_info['errList']['tipo_rete_']))
                   {
                       $this->NM_ajax_info['errList']['tipo_rete_'] = array();
                   }
                   $this->NM_ajax_info['errList']['tipo_rete_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_rete_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_rete_

    function ValidateField_vlr_retefuente_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['vlr_retefuente_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_retefuente_, $this->field_config['vlr_retefuente_']['symbol_dec'], $this->field_config['vlr_retefuente_']['symbol_grp'], $this->field_config['vlr_retefuente_']['symbol_mon']); 
          nm_limpa_valor($this->vlr_retefuente_, $this->field_config['vlr_retefuente_']['symbol_dec'], $this->field_config['vlr_retefuente_']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_retefuente_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_retefuente_, 1)))
              {
                  $this->vlr_retefuente_ = '';
              }
              else
              {
                  $this->vlr_retefuente_ = '0' . $this->vlr_retefuente_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_retefuente_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->vlr_retefuente_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retefuente: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_retefuente_']))
                  {
                      $Campos_Erros['vlr_retefuente_'] = array();
                  }
                  $Campos_Erros['vlr_retefuente_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_retefuente_']) || !is_array($this->NM_ajax_info['errList']['vlr_retefuente_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_retefuente_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_retefuente_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_retefuente_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retefuente; " ; 
                  if (!isset($Campos_Erros['vlr_retefuente_']))
                  {
                      $Campos_Erros['vlr_retefuente_'] = array();
                  }
                  $Campos_Erros['vlr_retefuente_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_retefuente_']) || !is_array($this->NM_ajax_info['errList']['vlr_retefuente_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_retefuente_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_retefuente_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_retefuente_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_retefuente_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Retefuente" ; 
              if (!isset($Campos_Erros['vlr_retefuente_']))
              {
                  $Campos_Erros['vlr_retefuente_'] = array();
              }
              $Campos_Erros['vlr_retefuente_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_retefuente_']) || !is_array($this->NM_ajax_info['errList']['vlr_retefuente_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_retefuente_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_retefuente_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_retefuente_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_retefuente_

    function ValidateField_vlr_reteiva_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['vlr_reteiva_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_reteiva_, $this->field_config['vlr_reteiva_']['symbol_dec'], $this->field_config['vlr_reteiva_']['symbol_grp'], $this->field_config['vlr_reteiva_']['symbol_mon']); 
          nm_limpa_valor($this->vlr_reteiva_, $this->field_config['vlr_reteiva_']['symbol_dec'], $this->field_config['vlr_reteiva_']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_reteiva_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_reteiva_, 1)))
              {
                  $this->vlr_reteiva_ = '';
              }
              else
              {
                  $this->vlr_reteiva_ = '0' . $this->vlr_reteiva_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_reteiva_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->vlr_reteiva_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteiva: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_reteiva_']))
                  {
                      $Campos_Erros['vlr_reteiva_'] = array();
                  }
                  $Campos_Erros['vlr_reteiva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_reteiva_']) || !is_array($this->NM_ajax_info['errList']['vlr_reteiva_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_reteiva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_reteiva_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_reteiva_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteiva; " ; 
                  if (!isset($Campos_Erros['vlr_reteiva_']))
                  {
                      $Campos_Erros['vlr_reteiva_'] = array();
                  }
                  $Campos_Erros['vlr_reteiva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_reteiva_']) || !is_array($this->NM_ajax_info['errList']['vlr_reteiva_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_reteiva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_reteiva_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_reteiva_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_reteiva_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Reteiva" ; 
              if (!isset($Campos_Erros['vlr_reteiva_']))
              {
                  $Campos_Erros['vlr_reteiva_'] = array();
              }
              $Campos_Erros['vlr_reteiva_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_reteiva_']) || !is_array($this->NM_ajax_info['errList']['vlr_reteiva_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_reteiva_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_reteiva_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_reteiva_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_reteiva_

    function ValidateField_vlr_reteica_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['vlr_reteica_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_reteica_, $this->field_config['vlr_reteica_']['symbol_dec'], $this->field_config['vlr_reteica_']['symbol_grp'], $this->field_config['vlr_reteica_']['symbol_mon']); 
          nm_limpa_valor($this->vlr_reteica_, $this->field_config['vlr_reteica_']['symbol_dec'], $this->field_config['vlr_reteica_']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_reteica_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_reteica_, 1)))
              {
                  $this->vlr_reteica_ = '';
              }
              else
              {
                  $this->vlr_reteica_ = '0' . $this->vlr_reteica_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_reteica_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->vlr_reteica_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteica: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_reteica_']))
                  {
                      $Campos_Erros['vlr_reteica_'] = array();
                  }
                  $Campos_Erros['vlr_reteica_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_reteica_']) || !is_array($this->NM_ajax_info['errList']['vlr_reteica_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_reteica_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_reteica_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_reteica_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Reteica; " ; 
                  if (!isset($Campos_Erros['vlr_reteica_']))
                  {
                      $Campos_Erros['vlr_reteica_'] = array();
                  }
                  $Campos_Erros['vlr_reteica_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_reteica_']) || !is_array($this->NM_ajax_info['errList']['vlr_reteica_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_reteica_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_reteica_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_reteica_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_reteica_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Reteica" ; 
              if (!isset($Campos_Erros['vlr_reteica_']))
              {
                  $Campos_Erros['vlr_reteica_'] = array();
              }
              $Campos_Erros['vlr_reteica_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_reteica_']) || !is_array($this->NM_ajax_info['errList']['vlr_reteica_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_reteica_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_reteica_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_reteica_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_reteica_

    function ValidateField_retegarantia_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->retegarantia_ === "" || is_null($this->retegarantia_))  
      { 
          $this->retegarantia_ = 0;
          $this->sc_force_zero[] = 'retegarantia_';
      } 
      if (!empty($this->field_config['retegarantia_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->retegarantia_, $this->field_config['retegarantia_']['symbol_dec'], $this->field_config['retegarantia_']['symbol_grp'], $this->field_config['retegarantia_']['symbol_mon']); 
          nm_limpa_valor($this->retegarantia_, $this->field_config['retegarantia_']['symbol_dec'], $this->field_config['retegarantia_']['symbol_grp']) ; 
          if ('.' == substr($this->retegarantia_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->retegarantia_, 1)))
              {
                  $this->retegarantia_ = '';
              }
              else
              {
                  $this->retegarantia_ = '0' . $this->retegarantia_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->retegarantia_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->retegarantia_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retegarantia: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['retegarantia_']))
                  {
                      $Campos_Erros['retegarantia_'] = array();
                  }
                  $Campos_Erros['retegarantia_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['retegarantia_']) || !is_array($this->NM_ajax_info['errList']['retegarantia_']))
                  {
                      $this->NM_ajax_info['errList']['retegarantia_'] = array();
                  }
                  $this->NM_ajax_info['errList']['retegarantia_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->retegarantia_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Retegarantia; " ; 
                  if (!isset($Campos_Erros['retegarantia_']))
                  {
                      $Campos_Erros['retegarantia_'] = array();
                  }
                  $Campos_Erros['retegarantia_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['retegarantia_']) || !is_array($this->NM_ajax_info['errList']['retegarantia_']))
                  {
                      $this->NM_ajax_info['errList']['retegarantia_'] = array();
                  }
                  $this->NM_ajax_info['errList']['retegarantia_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'retegarantia_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_retegarantia_

    function ValidateField_vlr_abono_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['vlr_abono_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_abono_, $this->field_config['vlr_abono_']['symbol_dec'], $this->field_config['vlr_abono_']['symbol_grp'], $this->field_config['vlr_abono_']['symbol_mon']); 
          nm_limpa_valor($this->vlr_abono_, $this->field_config['vlr_abono_']['symbol_dec'], $this->field_config['vlr_abono_']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_abono_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_abono_, 1)))
              {
                  $this->vlr_abono_ = '';
              }
              else
              {
                  $this->vlr_abono_ = '0' . $this->vlr_abono_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_abono_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->vlr_abono_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vlr Abono: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_abono_']))
                  {
                      $Campos_Erros['vlr_abono_'] = array();
                  }
                  $Campos_Erros['vlr_abono_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_abono_']) || !is_array($this->NM_ajax_info['errList']['vlr_abono_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_abono_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_abono_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_abono_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vlr Abono; " ; 
                  if (!isset($Campos_Erros['vlr_abono_']))
                  {
                      $Campos_Erros['vlr_abono_'] = array();
                  }
                  $Campos_Erros['vlr_abono_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_abono_']) || !is_array($this->NM_ajax_info['errList']['vlr_abono_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_abono_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_abono_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_abono_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_abono_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Vlr Abono" ; 
              if (!isset($Campos_Erros['vlr_abono_']))
              {
                  $Campos_Erros['vlr_abono_'] = array();
              }
              $Campos_Erros['vlr_abono_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_abono_']) || !is_array($this->NM_ajax_info['errList']['vlr_abono_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_abono_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_abono_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_abono_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_abono_

    function ValidateField_vlr_dscto_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['vlr_dscto_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_dscto_, $this->field_config['vlr_dscto_']['symbol_dec'], $this->field_config['vlr_dscto_']['symbol_grp'], $this->field_config['vlr_dscto_']['symbol_mon']); 
          nm_limpa_valor($this->vlr_dscto_, $this->field_config['vlr_dscto_']['symbol_dec'], $this->field_config['vlr_dscto_']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_dscto_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_dscto_, 1)))
              {
                  $this->vlr_dscto_ = '';
              }
              else
              {
                  $this->vlr_dscto_ = '0' . $this->vlr_dscto_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_dscto_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->vlr_dscto_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_dscto_']))
                  {
                      $Campos_Erros['vlr_dscto_'] = array();
                  }
                  $Campos_Erros['vlr_dscto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_dscto_']) || !is_array($this->NM_ajax_info['errList']['vlr_dscto_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_dscto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_dscto_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_dscto_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dscto; " ; 
                  if (!isset($Campos_Erros['vlr_dscto_']))
                  {
                      $Campos_Erros['vlr_dscto_'] = array();
                  }
                  $Campos_Erros['vlr_dscto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_dscto_']) || !is_array($this->NM_ajax_info['errList']['vlr_dscto_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_dscto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_dscto_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_dscto_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_dscto_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Dscto" ; 
              if (!isset($Campos_Erros['vlr_dscto_']))
              {
                  $Campos_Erros['vlr_dscto_'] = array();
              }
              $Campos_Erros['vlr_dscto_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_dscto_']) || !is_array($this->NM_ajax_info['errList']['vlr_dscto_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_dscto_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_dscto_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_dscto_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_dscto_

    function ValidateField_concepto_dscto_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->concepto_dscto_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'concepto_dscto_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_concepto_dscto_

    function ValidateField_ajuste_peso_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['ajuste_peso_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->ajuste_peso_, $this->field_config['ajuste_peso_']['symbol_dec'], $this->field_config['ajuste_peso_']['symbol_grp'], $this->field_config['ajuste_peso_']['symbol_mon']); 
          nm_limpa_valor($this->ajuste_peso_, $this->field_config['ajuste_peso_']['symbol_dec'], $this->field_config['ajuste_peso_']['symbol_grp']) ; 
          if ('.' == substr($this->ajuste_peso_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->ajuste_peso_, 1)))
              {
                  $this->ajuste_peso_ = '';
              }
              else
              {
                  $this->ajuste_peso_ = '0' . $this->ajuste_peso_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ajuste_peso_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->ajuste_peso_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Val. Ajuste: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ajuste_peso_']))
                  {
                      $Campos_Erros['ajuste_peso_'] = array();
                  }
                  $Campos_Erros['ajuste_peso_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ajuste_peso_']) || !is_array($this->NM_ajax_info['errList']['ajuste_peso_']))
                  {
                      $this->NM_ajax_info['errList']['ajuste_peso_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ajuste_peso_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ajuste_peso_, 9, 2, 0, 100, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Val. Ajuste; " ; 
                  if (!isset($Campos_Erros['ajuste_peso_']))
                  {
                      $Campos_Erros['ajuste_peso_'] = array();
                  }
                  $Campos_Erros['ajuste_peso_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ajuste_peso_']) || !is_array($this->NM_ajax_info['errList']['ajuste_peso_']))
                  {
                      $this->NM_ajax_info['errList']['ajuste_peso_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ajuste_peso_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['ajuste_peso_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['ajuste_peso_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Val. Ajuste" ; 
              if (!isset($Campos_Erros['ajuste_peso_']))
              {
                  $Campos_Erros['ajuste_peso_'] = array();
              }
              $Campos_Erros['ajuste_peso_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ajuste_peso_']) || !is_array($this->NM_ajax_info['errList']['ajuste_peso_']))
                  {
                      $this->NM_ajax_info['errList']['ajuste_peso_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ajuste_peso_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ajuste_peso_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ajuste_peso_

    function ValidateField_neg_pos_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->neg_pos_ == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'neg_pos_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_neg_pos_

    function ValidateField_vlr_total_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['vlr_total_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_total_, $this->field_config['vlr_total_']['symbol_dec'], $this->field_config['vlr_total_']['symbol_grp'], $this->field_config['vlr_total_']['symbol_mon']); 
          nm_limpa_valor($this->vlr_total_, $this->field_config['vlr_total_']['symbol_dec'], $this->field_config['vlr_total_']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_total_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_total_, 1)))
              {
                  $this->vlr_total_ = '';
              }
              else
              {
                  $this->vlr_total_ = '0' . $this->vlr_total_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_total_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->vlr_total_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_total_']))
                  {
                      $Campos_Erros['vlr_total_'] = array();
                  }
                  $Campos_Erros['vlr_total_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_total_']) || !is_array($this->NM_ajax_info['errList']['vlr_total_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_total_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_total_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_total_, 18, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Total; " ; 
                  if (!isset($Campos_Erros['vlr_total_']))
                  {
                      $Campos_Erros['vlr_total_'] = array();
                  }
                  $Campos_Erros['vlr_total_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_total_']) || !is_array($this->NM_ajax_info['errList']['vlr_total_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_total_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_total_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_total_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['vlr_total_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Total" ; 
              if (!isset($Campos_Erros['vlr_total_']))
              {
                  $Campos_Erros['vlr_total_'] = array();
              }
              $Campos_Erros['vlr_total_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_total_']) || !is_array($this->NM_ajax_info['errList']['vlr_total_']))
                  {
                      $this->NM_ajax_info['errList']['vlr_total_'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_total_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_total_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_total_

    function ValidateField_band_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->band_ === "" || is_null($this->band_))  
      { 
          $this->band_ = 0;
          $this->sc_force_zero[] = 'band_';
      } 
      nm_limpa_numero($this->band_, $this->field_config['band_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->band_ != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->band_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Band: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['band_']))
                  {
                      $Campos_Erros['band_'] = array();
                  }
                  $Campos_Erros['band_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['band_']) || !is_array($this->NM_ajax_info['errList']['band_']))
                  {
                      $this->NM_ajax_info['errList']['band_'] = array();
                  }
                  $this->NM_ajax_info['errList']['band_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->band_, 3, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Band; " ; 
                  if (!isset($Campos_Erros['band_']))
                  {
                      $Campos_Erros['band_'] = array();
                  }
                  $Campos_Erros['band_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['band_']) || !is_array($this->NM_ajax_info['errList']['band_']))
                  {
                      $this->NM_ajax_info['errList']['band_'] = array();
                  }
                  $this->NM_ajax_info['errList']['band_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'band_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_band_

    function ValidateField_id_bancos_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->id_bancos_, $this->field_config['id_bancos_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_bancos_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_bancos_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Bancos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_bancos_']))
                  {
                      $Campos_Erros['id_bancos_'] = array();
                  }
                  $Campos_Erros['id_bancos_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_bancos_']) || !is_array($this->NM_ajax_info['errList']['id_bancos_']))
                  {
                      $this->NM_ajax_info['errList']['id_bancos_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_bancos_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_bancos_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Bancos; " ; 
                  if (!isset($Campos_Erros['id_bancos_']))
                  {
                      $Campos_Erros['id_bancos_'] = array();
                  }
                  $Campos_Erros['id_bancos_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_bancos_']) || !is_array($this->NM_ajax_info['errList']['id_bancos_']))
                  {
                      $this->NM_ajax_info['errList']['id_bancos_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_bancos_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['id_bancos_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['id_bancos_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Id Bancos" ; 
              if (!isset($Campos_Erros['id_bancos_']))
              {
                  $Campos_Erros['id_bancos_'] = array();
              }
              $Campos_Erros['id_bancos_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['id_bancos_']) || !is_array($this->NM_ajax_info['errList']['id_bancos_']))
                  {
                      $this->NM_ajax_info['errList']['id_bancos_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_bancos_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_bancos_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_bancos_

    function ValidateField_id_banco_det_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_banco_det_ === "" || is_null($this->id_banco_det_))  
      { 
          $this->id_banco_det_ = 0;
      } 
      nm_limpa_numero($this->id_banco_det_, $this->field_config['id_banco_det_']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_banco_det_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_banco_det_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Banco Det: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_banco_det_']))
                  {
                      $Campos_Erros['id_banco_det_'] = array();
                  }
                  $Campos_Erros['id_banco_det_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_banco_det_']) || !is_array($this->NM_ajax_info['errList']['id_banco_det_']))
                  {
                      $this->NM_ajax_info['errList']['id_banco_det_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_banco_det_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_banco_det_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Banco Det; " ; 
                  if (!isset($Campos_Erros['id_banco_det_']))
                  {
                      $Campos_Erros['id_banco_det_'] = array();
                  }
                  $Campos_Erros['id_banco_det_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_banco_det_']) || !is_array($this->NM_ajax_info['errList']['id_banco_det_']))
                  {
                      $this->NM_ajax_info['errList']['id_banco_det_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_banco_det_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_banco_det_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_banco_det_

    function ValidateField_documento_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->documento_, $this->field_config['documento_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->documento_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->documento_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Factura: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['documento_']))
                  {
                      $Campos_Erros['documento_'] = array();
                  }
                  $Campos_Erros['documento_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['documento_']) || !is_array($this->NM_ajax_info['errList']['documento_']))
                  {
                      $this->NM_ajax_info['errList']['documento_'] = array();
                  }
                  $this->NM_ajax_info['errList']['documento_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->documento_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Factura; " ; 
                  if (!isset($Campos_Erros['documento_']))
                  {
                      $Campos_Erros['documento_'] = array();
                  }
                  $Campos_Erros['documento_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['documento_']) || !is_array($this->NM_ajax_info['errList']['documento_']))
                  {
                      $this->NM_ajax_info['errList']['documento_'] = array();
                  }
                  $this->NM_ajax_info['errList']['documento_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['documento_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['php_cmp_required']['documento_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Factura" ; 
              if (!isset($Campos_Erros['documento_']))
              {
                  $Campos_Erros['documento_'] = array();
              }
              $Campos_Erros['documento_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['documento_']) || !is_array($this->NM_ajax_info['errList']['documento_']))
                  {
                      $this->NM_ajax_info['errList']['documento_'] = array();
                  }
                  $this->NM_ajax_info['errList']['documento_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'documento_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_documento_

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
    $this->nmgp_dados_form['tip_pago_'] = $this->tip_pago_;
    $this->nmgp_dados_form['doc_'] = $this->doc_;
    $this->nmgp_dados_form['fecha_vence_'] = (strlen(trim($this->fecha_vence_)) > 19) ? str_replace(".", ":", $this->fecha_vence_) : trim($this->fecha_vence_);
    $this->nmgp_dados_form['saldo_pendiente_'] = $this->saldo_pendiente_;
    $this->nmgp_dados_form['intereses_'] = $this->intereses_;
    $this->nmgp_dados_form['mora_'] = $this->mora_;
    $this->nmgp_dados_form['tipo_rete_'] = $this->tipo_rete_;
    $this->nmgp_dados_form['vlr_retefuente_'] = $this->vlr_retefuente_;
    $this->nmgp_dados_form['vlr_reteiva_'] = $this->vlr_reteiva_;
    $this->nmgp_dados_form['vlr_reteica_'] = $this->vlr_reteica_;
    $this->nmgp_dados_form['retegarantia_'] = $this->retegarantia_;
    $this->nmgp_dados_form['vlr_abono_'] = $this->vlr_abono_;
    $this->nmgp_dados_form['vlr_dscto_'] = $this->vlr_dscto_;
    $this->nmgp_dados_form['concepto_dscto_'] = $this->concepto_dscto_;
    $this->nmgp_dados_form['ajuste_peso_'] = $this->ajuste_peso_;
    $this->nmgp_dados_form['neg_pos_'] = $this->neg_pos_;
    $this->nmgp_dados_form['vlr_total_'] = $this->vlr_total_;
    $this->nmgp_dados_form['band_'] = $this->band_;
    $this->nmgp_dados_form['id_bancos_'] = $this->id_bancos_;
    $this->nmgp_dados_form['id_banco_det_'] = $this->id_banco_det_;
    $this->nmgp_dados_form['documento_'] = $this->documento_;
    $this->nmgp_dados_form['perdidadpp_'] = $this->perdidadpp_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_vence_'] = $this->fecha_vence_;
      nm_limpa_data($this->fecha_vence_, $this->field_config['fecha_vence_']['date_sep']) ; 
      $this->Before_unformat['saldo_pendiente_'] = $this->saldo_pendiente_;
      if (!empty($this->field_config['saldo_pendiente_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->saldo_pendiente_, $this->field_config['saldo_pendiente_']['symbol_dec'], $this->field_config['saldo_pendiente_']['symbol_grp'], $this->field_config['saldo_pendiente_']['symbol_mon']);
         nm_limpa_valor($this->saldo_pendiente_, $this->field_config['saldo_pendiente_']['symbol_dec'], $this->field_config['saldo_pendiente_']['symbol_grp']);
      }
      $this->Before_unformat['intereses_'] = $this->intereses_;
      if (!empty($this->field_config['intereses_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->intereses_, $this->field_config['intereses_']['symbol_dec'], $this->field_config['intereses_']['symbol_grp'], $this->field_config['intereses_']['symbol_mon']);
         nm_limpa_valor($this->intereses_, $this->field_config['intereses_']['symbol_dec'], $this->field_config['intereses_']['symbol_grp']);
      }
      $this->Before_unformat['mora_'] = $this->mora_;
      if (!empty($this->field_config['mora_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->mora_, $this->field_config['mora_']['symbol_dec'], $this->field_config['mora_']['symbol_grp'], $this->field_config['mora_']['symbol_mon']);
         nm_limpa_valor($this->mora_, $this->field_config['mora_']['symbol_dec'], $this->field_config['mora_']['symbol_grp']);
      }
      $this->Before_unformat['vlr_retefuente_'] = $this->vlr_retefuente_;
      if (!empty($this->field_config['vlr_retefuente_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_retefuente_, $this->field_config['vlr_retefuente_']['symbol_dec'], $this->field_config['vlr_retefuente_']['symbol_grp'], $this->field_config['vlr_retefuente_']['symbol_mon']);
         nm_limpa_valor($this->vlr_retefuente_, $this->field_config['vlr_retefuente_']['symbol_dec'], $this->field_config['vlr_retefuente_']['symbol_grp']);
      }
      $this->Before_unformat['vlr_reteiva_'] = $this->vlr_reteiva_;
      if (!empty($this->field_config['vlr_reteiva_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_reteiva_, $this->field_config['vlr_reteiva_']['symbol_dec'], $this->field_config['vlr_reteiva_']['symbol_grp'], $this->field_config['vlr_reteiva_']['symbol_mon']);
         nm_limpa_valor($this->vlr_reteiva_, $this->field_config['vlr_reteiva_']['symbol_dec'], $this->field_config['vlr_reteiva_']['symbol_grp']);
      }
      $this->Before_unformat['vlr_reteica_'] = $this->vlr_reteica_;
      if (!empty($this->field_config['vlr_reteica_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_reteica_, $this->field_config['vlr_reteica_']['symbol_dec'], $this->field_config['vlr_reteica_']['symbol_grp'], $this->field_config['vlr_reteica_']['symbol_mon']);
         nm_limpa_valor($this->vlr_reteica_, $this->field_config['vlr_reteica_']['symbol_dec'], $this->field_config['vlr_reteica_']['symbol_grp']);
      }
      $this->Before_unformat['retegarantia_'] = $this->retegarantia_;
      if (!empty($this->field_config['retegarantia_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->retegarantia_, $this->field_config['retegarantia_']['symbol_dec'], $this->field_config['retegarantia_']['symbol_grp'], $this->field_config['retegarantia_']['symbol_mon']);
         nm_limpa_valor($this->retegarantia_, $this->field_config['retegarantia_']['symbol_dec'], $this->field_config['retegarantia_']['symbol_grp']);
      }
      $this->Before_unformat['vlr_abono_'] = $this->vlr_abono_;
      if (!empty($this->field_config['vlr_abono_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_abono_, $this->field_config['vlr_abono_']['symbol_dec'], $this->field_config['vlr_abono_']['symbol_grp'], $this->field_config['vlr_abono_']['symbol_mon']);
         nm_limpa_valor($this->vlr_abono_, $this->field_config['vlr_abono_']['symbol_dec'], $this->field_config['vlr_abono_']['symbol_grp']);
      }
      $this->Before_unformat['vlr_dscto_'] = $this->vlr_dscto_;
      if (!empty($this->field_config['vlr_dscto_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_dscto_, $this->field_config['vlr_dscto_']['symbol_dec'], $this->field_config['vlr_dscto_']['symbol_grp'], $this->field_config['vlr_dscto_']['symbol_mon']);
         nm_limpa_valor($this->vlr_dscto_, $this->field_config['vlr_dscto_']['symbol_dec'], $this->field_config['vlr_dscto_']['symbol_grp']);
      }
      $this->Before_unformat['ajuste_peso_'] = $this->ajuste_peso_;
      if (!empty($this->field_config['ajuste_peso_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->ajuste_peso_, $this->field_config['ajuste_peso_']['symbol_dec'], $this->field_config['ajuste_peso_']['symbol_grp'], $this->field_config['ajuste_peso_']['symbol_mon']);
         nm_limpa_valor($this->ajuste_peso_, $this->field_config['ajuste_peso_']['symbol_dec'], $this->field_config['ajuste_peso_']['symbol_grp']);
      }
      $this->Before_unformat['vlr_total_'] = $this->vlr_total_;
      if (!empty($this->field_config['vlr_total_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_total_, $this->field_config['vlr_total_']['symbol_dec'], $this->field_config['vlr_total_']['symbol_grp'], $this->field_config['vlr_total_']['symbol_mon']);
         nm_limpa_valor($this->vlr_total_, $this->field_config['vlr_total_']['symbol_dec'], $this->field_config['vlr_total_']['symbol_grp']);
      }
      $this->Before_unformat['band_'] = $this->band_;
      nm_limpa_numero($this->band_, $this->field_config['band_']['symbol_grp']) ; 
      $this->Before_unformat['id_bancos_'] = $this->id_bancos_;
      nm_limpa_numero($this->id_bancos_, $this->field_config['id_bancos_']['symbol_grp']) ; 
      $this->Before_unformat['id_banco_det_'] = $this->id_banco_det_;
      nm_limpa_numero($this->id_banco_det_, $this->field_config['id_banco_det_']['symbol_grp']) ; 
      $this->Before_unformat['documento_'] = $this->documento_;
      nm_limpa_numero($this->documento_, $this->field_config['documento_']['symbol_grp']) ; 
      $this->Before_unformat['perdidadpp_'] = $this->perdidadpp_;
      if (!empty($this->field_config['perdidadpp_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->perdidadpp_, $this->field_config['perdidadpp_']['symbol_dec'], $this->field_config['perdidadpp_']['symbol_grp'], $this->field_config['perdidadpp_']['symbol_mon']);
         nm_limpa_valor($this->perdidadpp_, $this->field_config['perdidadpp_']['symbol_dec'], $this->field_config['perdidadpp_']['symbol_grp']);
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
      if ($Nome_Campo == "saldo_pendiente_")
      {
          if (!empty($this->field_config['saldo_pendiente_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->saldo_pendiente_, $this->field_config['saldo_pendiente_']['symbol_dec'], $this->field_config['saldo_pendiente_']['symbol_grp'], $this->field_config['saldo_pendiente_']['symbol_mon']);
             nm_limpa_valor($this->saldo_pendiente_, $this->field_config['saldo_pendiente_']['symbol_dec'], $this->field_config['saldo_pendiente_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "intereses_")
      {
          if (!empty($this->field_config['intereses_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->intereses_, $this->field_config['intereses_']['symbol_dec'], $this->field_config['intereses_']['symbol_grp'], $this->field_config['intereses_']['symbol_mon']);
             nm_limpa_valor($this->intereses_, $this->field_config['intereses_']['symbol_dec'], $this->field_config['intereses_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "mora_")
      {
          if (!empty($this->field_config['mora_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->mora_, $this->field_config['mora_']['symbol_dec'], $this->field_config['mora_']['symbol_grp'], $this->field_config['mora_']['symbol_mon']);
             nm_limpa_valor($this->mora_, $this->field_config['mora_']['symbol_dec'], $this->field_config['mora_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vlr_retefuente_")
      {
          if (!empty($this->field_config['vlr_retefuente_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_retefuente_, $this->field_config['vlr_retefuente_']['symbol_dec'], $this->field_config['vlr_retefuente_']['symbol_grp'], $this->field_config['vlr_retefuente_']['symbol_mon']);
             nm_limpa_valor($this->vlr_retefuente_, $this->field_config['vlr_retefuente_']['symbol_dec'], $this->field_config['vlr_retefuente_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vlr_reteiva_")
      {
          if (!empty($this->field_config['vlr_reteiva_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_reteiva_, $this->field_config['vlr_reteiva_']['symbol_dec'], $this->field_config['vlr_reteiva_']['symbol_grp'], $this->field_config['vlr_reteiva_']['symbol_mon']);
             nm_limpa_valor($this->vlr_reteiva_, $this->field_config['vlr_reteiva_']['symbol_dec'], $this->field_config['vlr_reteiva_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vlr_reteica_")
      {
          if (!empty($this->field_config['vlr_reteica_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_reteica_, $this->field_config['vlr_reteica_']['symbol_dec'], $this->field_config['vlr_reteica_']['symbol_grp'], $this->field_config['vlr_reteica_']['symbol_mon']);
             nm_limpa_valor($this->vlr_reteica_, $this->field_config['vlr_reteica_']['symbol_dec'], $this->field_config['vlr_reteica_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "retegarantia_")
      {
          if (!empty($this->field_config['retegarantia_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->retegarantia_, $this->field_config['retegarantia_']['symbol_dec'], $this->field_config['retegarantia_']['symbol_grp'], $this->field_config['retegarantia_']['symbol_mon']);
             nm_limpa_valor($this->retegarantia_, $this->field_config['retegarantia_']['symbol_dec'], $this->field_config['retegarantia_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vlr_abono_")
      {
          if (!empty($this->field_config['vlr_abono_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_abono_, $this->field_config['vlr_abono_']['symbol_dec'], $this->field_config['vlr_abono_']['symbol_grp'], $this->field_config['vlr_abono_']['symbol_mon']);
             nm_limpa_valor($this->vlr_abono_, $this->field_config['vlr_abono_']['symbol_dec'], $this->field_config['vlr_abono_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vlr_dscto_")
      {
          if (!empty($this->field_config['vlr_dscto_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_dscto_, $this->field_config['vlr_dscto_']['symbol_dec'], $this->field_config['vlr_dscto_']['symbol_grp'], $this->field_config['vlr_dscto_']['symbol_mon']);
             nm_limpa_valor($this->vlr_dscto_, $this->field_config['vlr_dscto_']['symbol_dec'], $this->field_config['vlr_dscto_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "ajuste_peso_")
      {
          if (!empty($this->field_config['ajuste_peso_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->ajuste_peso_, $this->field_config['ajuste_peso_']['symbol_dec'], $this->field_config['ajuste_peso_']['symbol_grp'], $this->field_config['ajuste_peso_']['symbol_mon']);
             nm_limpa_valor($this->ajuste_peso_, $this->field_config['ajuste_peso_']['symbol_dec'], $this->field_config['ajuste_peso_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "vlr_total_")
      {
          if (!empty($this->field_config['vlr_total_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_total_, $this->field_config['vlr_total_']['symbol_dec'], $this->field_config['vlr_total_']['symbol_grp'], $this->field_config['vlr_total_']['symbol_mon']);
             nm_limpa_valor($this->vlr_total_, $this->field_config['vlr_total_']['symbol_dec'], $this->field_config['vlr_total_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "band_")
      {
          nm_limpa_numero($this->band_, $this->field_config['band_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_bancos_")
      {
          nm_limpa_numero($this->id_bancos_, $this->field_config['id_bancos_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_banco_det_")
      {
          nm_limpa_numero($this->id_banco_det_, $this->field_config['id_banco_det_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "documento_")
      {
          nm_limpa_numero($this->documento_, $this->field_config['documento_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "perdidadpp_")
      {
          if (!empty($this->field_config['perdidadpp_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->perdidadpp_, $this->field_config['perdidadpp_']['symbol_dec'], $this->field_config['perdidadpp_']['symbol_grp'], $this->field_config['perdidadpp_']['symbol_mon']);
             nm_limpa_valor($this->perdidadpp_, $this->field_config['perdidadpp_']['symbol_dec'], $this->field_config['perdidadpp_']['symbol_grp']);
          }
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ((!empty($this->fecha_vence_) && 'null' != $this->fecha_vence_) || (!empty($format_fields) && isset($format_fields['fecha_vence_'])))
      {
          nm_volta_data($this->fecha_vence_, $this->field_config['fecha_vence_']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_vence_, $this->field_config['fecha_vence_']['date_format'], $this->field_config['fecha_vence_']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_vence_ || '' == $this->fecha_vence_)
      {
          $this->fecha_vence_ = '';
      }
      if ('' !== $this->saldo_pendiente_ || (!empty($format_fields) && isset($format_fields['saldo_pendiente_'])))
      {
          nmgp_Form_Num_Val($this->saldo_pendiente_, $this->field_config['saldo_pendiente_']['symbol_grp'], $this->field_config['saldo_pendiente_']['symbol_dec'], "2", "S", $this->field_config['saldo_pendiente_']['format_neg'], "", "", "-", $this->field_config['saldo_pendiente_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['saldo_pendiente_']['symbol_mon'];
          $this->sc_add_currency($this->saldo_pendiente_, $sMonSymb, $this->field_config['saldo_pendiente_']['format_pos']); 
      }
      if ('' !== $this->intereses_ || (!empty($format_fields) && isset($format_fields['intereses_'])))
      {
          nmgp_Form_Num_Val($this->intereses_, $this->field_config['intereses_']['symbol_grp'], $this->field_config['intereses_']['symbol_dec'], "2", "S", $this->field_config['intereses_']['format_neg'], "", "", "-", $this->field_config['intereses_']['symbol_fmt']) ; 
      }
      if ('' !== $this->mora_ || (!empty($format_fields) && isset($format_fields['mora_'])))
      {
          nmgp_Form_Num_Val($this->mora_, $this->field_config['mora_']['symbol_grp'], $this->field_config['mora_']['symbol_dec'], "2", "S", $this->field_config['mora_']['format_neg'], "", "", "-", $this->field_config['mora_']['symbol_fmt']) ; 
      }
      if ('' !== $this->vlr_retefuente_ || (!empty($format_fields) && isset($format_fields['vlr_retefuente_'])))
      {
          nmgp_Form_Num_Val($this->vlr_retefuente_, $this->field_config['vlr_retefuente_']['symbol_grp'], $this->field_config['vlr_retefuente_']['symbol_dec'], "2", "S", $this->field_config['vlr_retefuente_']['format_neg'], "", "", "-", $this->field_config['vlr_retefuente_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['vlr_retefuente_']['symbol_mon'];
          $this->sc_add_currency($this->vlr_retefuente_, $sMonSymb, $this->field_config['vlr_retefuente_']['format_pos']); 
      }
      if ('' !== $this->vlr_reteiva_ || (!empty($format_fields) && isset($format_fields['vlr_reteiva_'])))
      {
          nmgp_Form_Num_Val($this->vlr_reteiva_, $this->field_config['vlr_reteiva_']['symbol_grp'], $this->field_config['vlr_reteiva_']['symbol_dec'], "2", "S", $this->field_config['vlr_reteiva_']['format_neg'], "", "", "-", $this->field_config['vlr_reteiva_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['vlr_reteiva_']['symbol_mon'];
          $this->sc_add_currency($this->vlr_reteiva_, $sMonSymb, $this->field_config['vlr_reteiva_']['format_pos']); 
      }
      if ('' !== $this->vlr_reteica_ || (!empty($format_fields) && isset($format_fields['vlr_reteica_'])))
      {
          nmgp_Form_Num_Val($this->vlr_reteica_, $this->field_config['vlr_reteica_']['symbol_grp'], $this->field_config['vlr_reteica_']['symbol_dec'], "2", "S", $this->field_config['vlr_reteica_']['format_neg'], "", "", "-", $this->field_config['vlr_reteica_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['vlr_reteica_']['symbol_mon'];
          $this->sc_add_currency($this->vlr_reteica_, $sMonSymb, $this->field_config['vlr_reteica_']['format_pos']); 
      }
      if ('' !== $this->retegarantia_ || (!empty($format_fields) && isset($format_fields['retegarantia_'])))
      {
          nmgp_Form_Num_Val($this->retegarantia_, $this->field_config['retegarantia_']['symbol_grp'], $this->field_config['retegarantia_']['symbol_dec'], "2", "S", $this->field_config['retegarantia_']['format_neg'], "", "", "-", $this->field_config['retegarantia_']['symbol_fmt']) ; 
      }
      if ('' !== $this->vlr_abono_ || (!empty($format_fields) && isset($format_fields['vlr_abono_'])))
      {
          nmgp_Form_Num_Val($this->vlr_abono_, $this->field_config['vlr_abono_']['symbol_grp'], $this->field_config['vlr_abono_']['symbol_dec'], "2", "S", $this->field_config['vlr_abono_']['format_neg'], "", "", "-", $this->field_config['vlr_abono_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['vlr_abono_']['symbol_mon'];
          $this->sc_add_currency($this->vlr_abono_, $sMonSymb, $this->field_config['vlr_abono_']['format_pos']); 
      }
      if ('' !== $this->vlr_dscto_ || (!empty($format_fields) && isset($format_fields['vlr_dscto_'])))
      {
          nmgp_Form_Num_Val($this->vlr_dscto_, $this->field_config['vlr_dscto_']['symbol_grp'], $this->field_config['vlr_dscto_']['symbol_dec'], "2", "S", $this->field_config['vlr_dscto_']['format_neg'], "", "", "-", $this->field_config['vlr_dscto_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['vlr_dscto_']['symbol_mon'];
          $this->sc_add_currency($this->vlr_dscto_, $sMonSymb, $this->field_config['vlr_dscto_']['format_pos']); 
      }
      if ('' !== $this->ajuste_peso_ || (!empty($format_fields) && isset($format_fields['ajuste_peso_'])))
      {
          nmgp_Form_Num_Val($this->ajuste_peso_, $this->field_config['ajuste_peso_']['symbol_grp'], $this->field_config['ajuste_peso_']['symbol_dec'], "2", "S", $this->field_config['ajuste_peso_']['format_neg'], "", "", "-", $this->field_config['ajuste_peso_']['symbol_fmt']) ; 
      }
      if ('' !== $this->vlr_total_ || (!empty($format_fields) && isset($format_fields['vlr_total_'])))
      {
          nmgp_Form_Num_Val($this->vlr_total_, $this->field_config['vlr_total_']['symbol_grp'], $this->field_config['vlr_total_']['symbol_dec'], "2", "S", $this->field_config['vlr_total_']['format_neg'], "", "", "-", $this->field_config['vlr_total_']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['vlr_total_']['symbol_mon'];
          $this->sc_add_currency($this->vlr_total_, $sMonSymb, $this->field_config['vlr_total_']['format_pos']); 
      }
      if ('' !== $this->band_ || (!empty($format_fields) && isset($format_fields['band_'])))
      {
          nmgp_Form_Num_Val($this->band_, $this->field_config['band_']['symbol_grp'], $this->field_config['band_']['symbol_dec'], "0", "S", $this->field_config['band_']['format_neg'], "", "", "-", $this->field_config['band_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_bancos_ || (!empty($format_fields) && isset($format_fields['id_bancos_'])))
      {
          nmgp_Form_Num_Val($this->id_bancos_, $this->field_config['id_bancos_']['symbol_grp'], $this->field_config['id_bancos_']['symbol_dec'], "0", "S", $this->field_config['id_bancos_']['format_neg'], "", "", "-", $this->field_config['id_bancos_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_banco_det_ || (!empty($format_fields) && isset($format_fields['id_banco_det_'])))
      {
          nmgp_Form_Num_Val($this->id_banco_det_, $this->field_config['id_banco_det_']['symbol_grp'], $this->field_config['id_banco_det_']['symbol_dec'], "0", "S", $this->field_config['id_banco_det_']['format_neg'], "", "", "-", $this->field_config['id_banco_det_']['symbol_fmt']) ; 
      }
      if ('' !== $this->documento_ || (!empty($format_fields) && isset($format_fields['documento_'])))
      {
          nmgp_Form_Num_Val($this->documento_, $this->field_config['documento_']['symbol_grp'], $this->field_config['documento_']['symbol_dec'], "0", "S", $this->field_config['documento_']['format_neg'], "", "", "-", $this->field_config['documento_']['symbol_fmt']) ; 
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
      if ($this->fecha_vence_ != "")  
      {
     nm_conv_form_data($this->fecha_vence_, $this->field_config['fecha_vence_']['date_format'], "AAAAMMDD", array($this->field_config['fecha_vence_']['date_sep'])) ;  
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
          $this->ajax_return_values_all_vert();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_banco_det_']['keyVal'] = form_bancos_detalle_pack_protect_string($this->nmgp_dados_form['id_banco_det_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['tip_pago_']) && $this->NM_ajax_changed['tip_pago_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['tip_pago_'] = $this->tip_pago_;
                  }
                  if (isset($this->NM_ajax_changed['doc_']) && $this->NM_ajax_changed['doc_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['doc_'] = $this->doc_;
                  }
                  if (isset($this->NM_ajax_changed['fecha_vence_']) && $this->NM_ajax_changed['fecha_vence_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['fecha_vence_'] = $this->fecha_vence_;
                  }
                  if (isset($this->NM_ajax_changed['saldo_pendiente_']) && $this->NM_ajax_changed['saldo_pendiente_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['saldo_pendiente_'] = $this->saldo_pendiente_;
                  }
                  if (isset($this->NM_ajax_changed['intereses_']) && $this->NM_ajax_changed['intereses_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['intereses_'] = $this->intereses_;
                  }
                  if (isset($this->NM_ajax_changed['mora_']) && $this->NM_ajax_changed['mora_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['mora_'] = $this->mora_;
                  }
                  if (isset($this->NM_ajax_changed['tipo_rete_']) && $this->NM_ajax_changed['tipo_rete_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['tipo_rete_'] = $this->tipo_rete_;
                  }
                  if (isset($this->NM_ajax_changed['vlr_retefuente_']) && $this->NM_ajax_changed['vlr_retefuente_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['vlr_retefuente_'] = $this->vlr_retefuente_;
                  }
                  if (isset($this->NM_ajax_changed['vlr_reteiva_']) && $this->NM_ajax_changed['vlr_reteiva_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['vlr_reteiva_'] = $this->vlr_reteiva_;
                  }
                  if (isset($this->NM_ajax_changed['vlr_reteica_']) && $this->NM_ajax_changed['vlr_reteica_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['vlr_reteica_'] = $this->vlr_reteica_;
                  }
                  if (isset($this->NM_ajax_changed['retegarantia_']) && $this->NM_ajax_changed['retegarantia_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['retegarantia_'] = $this->retegarantia_;
                  }
                  if (isset($this->NM_ajax_changed['vlr_abono_']) && $this->NM_ajax_changed['vlr_abono_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['vlr_abono_'] = $this->vlr_abono_;
                  }
                  if (isset($this->NM_ajax_changed['vlr_dscto_']) && $this->NM_ajax_changed['vlr_dscto_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['vlr_dscto_'] = $this->vlr_dscto_;
                  }
                  if (isset($this->NM_ajax_changed['concepto_dscto_']) && $this->NM_ajax_changed['concepto_dscto_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['concepto_dscto_'] = $this->concepto_dscto_;
                  }
                  if (isset($this->NM_ajax_changed['ajuste_peso_']) && $this->NM_ajax_changed['ajuste_peso_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['ajuste_peso_'] = $this->ajuste_peso_;
                  }
                  if (isset($this->NM_ajax_changed['neg_pos_']) && $this->NM_ajax_changed['neg_pos_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['neg_pos_'] = $this->neg_pos_;
                  }
                  if (isset($this->NM_ajax_changed['vlr_total_']) && $this->NM_ajax_changed['vlr_total_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['vlr_total_'] = $this->vlr_total_;
                  }
                  if (isset($this->NM_ajax_changed['band_']) && $this->NM_ajax_changed['band_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['band_'] = $this->band_;
                  }
                  if (isset($this->NM_ajax_changed['id_bancos_']) && $this->NM_ajax_changed['id_bancos_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['id_bancos_'] = $this->id_bancos_;
                  }
                  if (isset($this->NM_ajax_changed['id_banco_det_']) && $this->NM_ajax_changed['id_banco_det_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['id_banco_det_'] = $this->id_banco_det_;
                  }
                  if (isset($this->NM_ajax_changed['documento_']) && $this->NM_ajax_changed['documento_'])
                  {
                      $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['documento_'] = $this->documento_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['doc_'] = $this->doc_;
              $this->form_vert_form_bancos_detalle[$this->nmgp_refresh_row]['concepto_dscto_'] = $this->concepto_dscto_;
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_bancos_detalle);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_bancos_detalle as $sc_seq_vert => $aRecData)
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tip_pago_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['tip_pago_']);
                  $aLookup = array();
$aLookup[] = array(form_bancos_detalle_pack_protect_string('0') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("Cuota Futura")));
$aLookup[] = array(form_bancos_detalle_pack_protect_string('1') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("Capital")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tip_pago_'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tip_pago_'][] = '1';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tip_pago_\"";
          if (isset($this->NM_ajax_info['select_html']['tip_pago_']) && !empty($this->NM_ajax_info['select_html']['tip_pago_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tip_pago_']) . "\";");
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
                  $this->NM_ajax_info['fldList']['tip_pago_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tip_pago_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tip_pago_' . $sc_seq_vert]['valList'][$i] = form_bancos_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tip_pago_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tip_pago_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tip_pago_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['doc_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['doc_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_vence_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['fecha_vence_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['fecha_vence_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              $this->documento_ = $aRecData['documento_'];
              $orig_documento_ = $this->documento_;
              $documento_      = $this->documento_;
              nm_limpa_numero($documento_, $this->field_config['documento_']['symbol_grp']); 
              $this->documento_ = $documento_;
              $this->lookup_fecha_vence_($conteudo);
              $this->documento_ = $orig_documento_;
              $this->NM_ajax_info['fldList']['fecha_vence_' . $sc_seq_vert]['lookupCons'] = form_bancos_detalle_pack_protect_string($conteudo);
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("saldo_pendiente_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['saldo_pendiente_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['saldo_pendiente_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("intereses_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['intereses_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['intereses_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("mora_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['mora_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['mora_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_rete_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['tipo_rete_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array(); 
}
$aLookup[] = array(form_bancos_detalle_pack_protect_string('0') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_vence_ = $this->fecha_vence_;
   $old_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $old_value_intereses_ = $this->intereses_;
   $old_value_mora_ = $this->mora_;
   $old_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $old_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $old_value_vlr_reteica_ = $this->vlr_reteica_;
   $old_value_retegarantia_ = $this->retegarantia_;
   $old_value_vlr_abono_ = $this->vlr_abono_;
   $old_value_vlr_dscto_ = $this->vlr_dscto_;
   $old_value_ajuste_peso_ = $this->ajuste_peso_;
   $old_value_vlr_total_ = $this->vlr_total_;
   $old_value_band_ = $this->band_;
   $old_value_id_bancos_ = $this->id_bancos_;
   $old_value_id_banco_det_ = $this->id_banco_det_;
   $old_value_documento_ = $this->documento_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vence_ = $this->fecha_vence_;
   $unformatted_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $unformatted_value_intereses_ = $this->intereses_;
   $unformatted_value_mora_ = $this->mora_;
   $unformatted_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $unformatted_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $unformatted_value_vlr_reteica_ = $this->vlr_reteica_;
   $unformatted_value_retegarantia_ = $this->retegarantia_;
   $unformatted_value_vlr_abono_ = $this->vlr_abono_;
   $unformatted_value_vlr_dscto_ = $this->vlr_dscto_;
   $unformatted_value_ajuste_peso_ = $this->ajuste_peso_;
   $unformatted_value_vlr_total_ = $this->vlr_total_;
   $unformatted_value_band_ = $this->band_;
   $unformatted_value_id_bancos_ = $this->id_bancos_;
   $unformatted_value_id_banco_det_ = $this->id_banco_det_;
   $unformatted_value_documento_ = $this->documento_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }

   $this->fecha_vence_ = $old_value_fecha_vence_;
   $this->saldo_pendiente_ = $old_value_saldo_pendiente_;
   $this->intereses_ = $old_value_intereses_;
   $this->mora_ = $old_value_mora_;
   $this->vlr_retefuente_ = $old_value_vlr_retefuente_;
   $this->vlr_reteiva_ = $old_value_vlr_reteiva_;
   $this->vlr_reteica_ = $old_value_vlr_reteica_;
   $this->retegarantia_ = $old_value_retegarantia_;
   $this->vlr_abono_ = $old_value_vlr_abono_;
   $this->vlr_dscto_ = $old_value_vlr_dscto_;
   $this->ajuste_peso_ = $old_value_ajuste_peso_;
   $this->vlr_total_ = $old_value_vlr_total_;
   $this->band_ = $old_value_band_;
   $this->id_bancos_ = $old_value_id_bancos_;
   $this->id_banco_det_ = $old_value_id_banco_det_;
   $this->documento_ = $old_value_documento_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_bancos_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_bancos_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_rete_\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_rete_']) && !empty($this->NM_ajax_info['select_html']['tipo_rete_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_rete_']) . "\";");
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
                  $this->NM_ajax_info['fldList']['tipo_rete_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_rete_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_rete_' . $sc_seq_vert]['valList'][$i] = form_bancos_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_rete_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_rete_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_rete_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_retefuente_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['vlr_retefuente_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['vlr_retefuente_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_reteiva_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['vlr_reteiva_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['vlr_reteiva_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_reteica_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['vlr_reteica_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['vlr_reteica_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("retegarantia_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['retegarantia_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['retegarantia_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_abono_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['vlr_abono_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['vlr_abono_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_dscto_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['vlr_dscto_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['vlr_dscto_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("concepto_dscto_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['concepto_dscto_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__List (1).png"))
          { 
              $concepto_dscto_ = "&nbsp;" ;  
          } 
          else 
          { 
              $concepto_dscto_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__List (1).png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_bancos_items_descuento_edit . "', '$this->nm_location', 'banco_mas*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert]['id_banco_det_'] . "*scouttipo_ingreso_dscto*scinB*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_bancos_items_descuento')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $concepto_dscto_ . "</font></a>";
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['concepto_dscto_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagehtml',
                       'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ajuste_peso_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['ajuste_peso_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['ajuste_peso_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("neg_pos_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['neg_pos_']);
                  $aLookup = array();
$aLookup[] = array(form_bancos_detalle_pack_protect_string('1') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("(-)")));
$aLookup[] = array(form_bancos_detalle_pack_protect_string('2') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("(+)")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_neg_pos_'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_neg_pos_'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"neg_pos_\"";
          if (isset($this->NM_ajax_info['select_html']['neg_pos_']) && !empty($this->NM_ajax_info['select_html']['neg_pos_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['neg_pos_']) . "\";");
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
                  $this->NM_ajax_info['fldList']['neg_pos_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['neg_pos_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['neg_pos_' . $sc_seq_vert]['valList'][$i] = form_bancos_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['neg_pos_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['neg_pos_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['neg_pos_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_total_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['vlr_total_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['vlr_total_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("band_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['band_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['band_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_bancos_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_bancos_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_bancos_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_banco_det_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_banco_det_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_banco_det_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("documento_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['documento_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['documento_' . $sc_seq_vert] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['upload_dir'][$fieldName][] = $newName;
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
          $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_ajuste_peso_ = $this->ajuste_peso_;
    $original_band_ = $this->band_;
    $original_doc_ = $this->doc_;
    $original_documento_ = $this->documento_;
    $original_fecha_vence_ = $this->fecha_vence_;
    $original_id_bancos_ = $this->id_bancos_;
    $original_intereses_ = $this->intereses_;
    $original_mora_ = $this->mora_;
    $original_neg_pos_ = $this->neg_pos_;
    $original_retegarantia_ = $this->retegarantia_;
    $original_tip_pago_ = $this->tip_pago_;
    $original_tipo_rete_ = $this->tipo_rete_;
    $original_vlr_abono_ = $this->vlr_abono_;
    $original_vlr_dscto_ = $this->vlr_dscto_;
    $original_vlr_retefuente_ = $this->vlr_retefuente_;
    $original_vlr_reteica_ = $this->vlr_reteica_;
    $original_vlr_reteiva_ = $this->vlr_reteiva_;
}
  $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro']='off';
$this->nmgp_cmp_hidden["tip_pago_"] = "off"; $this->NM_ajax_info['fieldDisplay']['tip_pago_'] = 'off';
$this->nmgp_cmp_hidden["intereses_"] = "off"; $this->NM_ajax_info['fieldDisplay']['intereses_'] = 'off';
$this->nmgp_cmp_hidden["mora_"] = "off"; $this->NM_ajax_info['fieldDisplay']['mora_'] = 'off';
$this->sc_field_readonly("mora_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
$this->sc_field_readonly("intereses_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
if($this->band_  == 1){
	 
      $nm_select = "SELECT COALESCE((T.doc_factura),'FACTURA') FROM factura_caja as T WHERE T.id_t = $this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];

	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT subtotal, str_replace (convert(char(10),date(fecha_fact),102), '.', '-') + ' ' + convert(char(8),date(fecha_fact),20) as 0, pronto_pago, valor_iva, saldo_credito, reteiva, reteica, retefuente, valor_neto FROM factura_caja  	WHERE id_t=$this->documento_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT subtotal, convert(char(19),date(fecha_fact),121) as 0, pronto_pago, valor_iva, saldo_credito, reteiva, reteica, retefuente, valor_neto FROM factura_caja  	WHERE id_t=$this->documento_ "; 
      }
      else
      { 
          $nm_select = "SELECT subtotal,date(fecha_fact),pronto_pago,valor_iva,saldo_credito, reteiva, reteica, 
	retefuente , valor_neto
	FROM factura_caja 
	WHERE id_t=$this->documento_  "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_total = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[7] = str_replace(',', '.', $SCrx->fields[7]);
                 $SCrx->fields[8] = str_replace(',', '.', $SCrx->fields[8]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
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
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_total = false;
          $this->ds_total_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	if(empty($this->ds_total )){
		$sub_fact = 0;
		$_valoriva = 0;
		$lista_pp ='';
		$_reteiva=0;
		$_reteica=0;
		$_retefuente=0;
		$_saldocredito=0;
		$_valor_neto_fact=0;
	}else{
		$sub_fact = $this->ds_total[0][0];
		$lista_pp =$this->ds_total[0][2];
		$_valoriva =$this->ds_total[0][3];
		$_saldocredito =$this->ds_total[0][4];
		$_reteiva=$this->ds_total[0][5];
		$_reteica=$this->ds_total[0][6];
		$_retefuente=$this->ds_total[0][7];
		$_valor_neto_fact=$this->ds_total[0][8];
	}

	if(!empty($lista_pp)){
		 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),b.fecha_cheque,102), '.', '-') + ' ' + convert(char(8),b.fecha_cheque,20) FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(19),b.fecha_cheque,121) FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      else
      { 
          $nm_select = "SELECT b.fecha_cheque FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
     if ($this->id_bancos_ != "")
     { 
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
     } 
;
		$fec_ingreso=$this->dsc[0][0];

		 
      $nm_select = "select sum(f.ds) from (select COALESCE(sum(p.vlr_abono)+ sum(p.vlr_retefuente)+sum(p.vlr_reteiva)+sum(p.vlr_reteica)+sum(p.retegarantia),0) as ds from bancos_detalle as p where p.band = 1 and 				p.documento=$this->documento_  and (select e.estado from bancos as e where e.id_banco=p.id_bancos)=2
		union
		select COALESCE(sum(k.vlr_abono)+sum(k.vlr_retefuente)+sum(k.vlr_reteiva)+sum(k.vlr_reteica),0) as ds from io_caja_detalle as k where k.band=1 and k.documento=$this->documento_ 
		and (select c.estado from io_caja as c where c.id_caja=k.id_caja )=2) as f"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssc1 = array();
     if ($this->documento_ != "" && $this->documento_ != "")
     { 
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
     } 
;
		$abono_realizado=$this->dssc1[0][0];
		 
      $nm_select = "select COALESCE(sum(subtotal)), COALESCE(sum(d.iva)), COALESCE(sum(d.reteica)), 									COALESCE(sum(d.reteiva)),COALESCE(sum(d.retefuente)) from devolucion_venta as d where d.factura=$this->documento_  
		and d.estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
     if ($this->documento_ != "")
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
     } 
;
		if(!empty($this->dsv )){
			$dev_sub=$this->dsv[0][0];
			$dev_iva=$this->dsv[0][1];
			$dev_reteica=$this->dsv[0][2];
			$dev_reteiva=$this->dsv[0][3];
			$dev_retefuente=$this->dsv[0][4];
		}else{
			$dev_sub=0;
			$dev_iva=0;
			$dev_reteica=0;
			$dev_reteiva=0;
			$dev_retefuente=0;
		}

		$dias_hoy = $this->nm_data->Dif_Datas($fec_ingreso, 'aaaa-mm-dd', $this->ds_total[0][1], 'aaaa-mm-dd');


		$lista_pp = explode(",", $lista_pp);

		$contardpp=count($lista_pp);
		for($i=0;$i<$contardpp;$i++){
			$pos = strpos($lista_pp[$i], 'd');
			$rest = substr($lista_pp[$i],0, $pos); 
			$dias_plazo=$rest;
			if($dias_hoy<=$dias_plazo){
				$pos1 = strpos($lista_pp[$i], 'p');
				$rest1 = substr($lista_pp[$i], $pos+1, $pos1-($pos+1)); 
				$porcentajedpp=$rest1;
				$i=$contardpp;
			}else{
				$porcentajedpp=0;
			}
		}

		$porce = (double)$porcentajedpp * 0.01;
		$valor_porcen = round($porce * ($sub_fact-$dev_sub));

		if(($_saldocredito + $abono_realizado+$dev_sub+$dev_iva-$dev_reteica-$dev_reteiva-$dev_retefuente) <> ($sub_fact-$_reteica-$_reteiva-$_retefuente+$_valoriva)){
			$this->vlr_dscto_ = 0;
		}else{
			$this->vlr_dscto_  = $valor_porcen;
		}
	}

	if ($this->vlr_dscto_  > 0) {  
		echo "<style>#id_sc_field_vlr_dscto_" . $sc_seq_vert . " { background: #33FF99 !important; }</style>";
	}


}
if(($this->band_  == 7) or ($this->band_  == 8)){
	 
      $nm_select = "SELECT COALESCE((select concat('NOT. ',serial) from notas_credito where iddevolucion=devolucion limit 1),'NOTA CREDITO') FROM mov_cliente WHERE id_movcliente = $this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
}
if($this->band_  == 20){
	 
      $nm_select = "SELECT COALESCE(IF(id_banco_mov > 0,(select concat('ANT. ',serial) from bancos where id_banco=id_banco_mov),(select 
	concat('ANT. ',serial) from io_caja where id_caja = id_caja_mov)),'ANTICIPO') FROM mov_cliente WHERE id_movcliente = $this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
}

if($this->band_  == 34){
	 
      $nm_select = "SELECT concat('ANT-AJ',id) FROM inventario_fisico WHERE id=$this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
}

if($this->band_  == 51){
	 
      $nm_select = "SELECT concat('AJT',id) FROM inventario_fisico WHERE id=$this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
}

if($this->band_  == 64){
	 
      $nm_select = "SELECT concat('RTG',id) FROM rete_garantias WHERE id = $this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
}

if($this->band_  == 72){
	 
      $nm_select = "SELECT concat('CRE - ',Serial) FROM creditos_banco WHERE id=$this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
	$this->nmgp_cmp_hidden["tip_pago_"] = "on"; $this->NM_ajax_info['fieldDisplay']['tip_pago_'] = 'on';
}

if($this->band_  == 86){
	 
      $nm_select = "SELECT COALESCE((select concat('ND. ',c.serial)),'ND') from ndebito_fact_cliente as c where c.id= $this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];

}

if($this->band_  == 21){
	 
      $nm_select = "SELECT COALESCE((select concat('NC. ',c.serial)),'ND') from notas_credito as c where c.mov_cli= $this->documento_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];

}


if($this->band_ ==103){
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20) FROM creditos_banco_detalle WHERE id=$this->documento_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(19),fecha,121) FROM creditos_banco_detalle WHERE id=$this->documento_ "; 
      }
      else
      { 
          $nm_select = "SELECT fecha FROM creditos_banco_detalle WHERE id=$this->documento_ "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
	$this->fecha_vence_  = $this->dsf[0][0];
	 
      $nm_select = "SELECT concat('CRE - ',v.Serial) FROM creditos_banco as v WHERE v.id=(SELECT a.id_cre
	FROM creditos_banco_detalle as a  WHERE a.id=$this->documento_ )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
	$this->nmgp_cmp_hidden["tip_pago_"] = "off"; $this->NM_ajax_info['fieldDisplay']['tip_pago_'] = 'off';
}

if($this->band_  == 103){
	$this->nmgp_cmp_hidden["vlr_reteiva_"] = "off"; $this->NM_ajax_info['fieldDisplay']['vlr_reteiva_'] = 'off';
	$this->nmgp_cmp_hidden["vlr_retefuente_"] = "off"; $this->NM_ajax_info['fieldDisplay']['vlr_retefuente_'] = 'off';
	$this->nmgp_cmp_hidden["vlr_reteica_"] = "off"; $this->NM_ajax_info['fieldDisplay']['vlr_reteica_'] = 'off';
	$this->nmgp_cmp_hidden["tipo_rete_"] = "off"; $this->NM_ajax_info['fieldDisplay']['tipo_rete_'] = 'off';
	$this->nmgp_cmp_hidden["intereses_"] = "on"; $this->NM_ajax_info['fieldDisplay']['intereses_'] = 'on';
	$this->nmgp_cmp_hidden["mora_"] = "on"; $this->NM_ajax_info['fieldDisplay']['mora_'] = 'on';
	$this->sc_field_readonly("mora_", 'off', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
	$this->sc_field_readonly("intereses_", 'off', (isset($sc_seq_vert) ? $sc_seq_vert : ''));

}else{
	$this->nmgp_cmp_hidden["intereses_"] = "off"; $this->NM_ajax_info['fieldDisplay']['intereses_'] = 'off';
	$this->nmgp_cmp_hidden["mora_"] = "off"; $this->NM_ajax_info['fieldDisplay']['mora_'] = 'off';
	$this->sc_field_readonly("mora_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
	$this->sc_field_readonly("intereses_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
	$this->verificar_rete();
}

if($this->band_ ==112){
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT COALESCE((T.factura_proveedor) as 0, 'FACT.COMP') as 1, str_replace (convert(char(10),fecha_limite,102), '.', '-') + ' ' + convert(char(8),fecha_limite,20) FROM _tmp_orden_compra as T WHERE T.id = $this->documento_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT COALESCE((T.factura_proveedor) as 0, 'FACT.COMP') as 1, convert(char(19),fecha_limite,121) FROM _tmp_orden_compra as T WHERE T.id = $this->documento_ "; 
      }
      else
      { 
          $nm_select = "SELECT COALESCE((T.factura_proveedor),'FACT.COMP'), fecha_limite FROM _tmp_orden_compra as T WHERE T.id = $this->documento_ "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Dt = array();
      $this->dt = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->Dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                      $this->dt[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Dt = false;
          $this->Dt_erro = $this->Db->ErrorMsg();
          $this->dt = false;
          $this->dt_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->doc_  = $this->dt[0][0];
	$this->fecha_vence_  = $this->dt[0][0];
}

$this->verificar_rete();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_ajuste_peso_ != $this->ajuste_peso_ || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['ajuste_peso_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['ajuste_peso_' . $this->nmgp_refresh_row]['valList'] = array($this->ajuste_peso_);
        $this->NM_ajax_changed['ajuste_peso_'] = true;
    }
    if (($original_band_ != $this->band_ || (isset($bFlagRead_band_) && $bFlagRead_band_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['band_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['band_' . $this->nmgp_refresh_row]['valList'] = array($this->band_);
        $this->NM_ajax_changed['band_'] = true;
    }
    if (($original_doc_ != $this->doc_ || (isset($bFlagRead_doc_) && $bFlagRead_doc_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['doc_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['doc_' . $this->nmgp_refresh_row]['valList'] = array($this->doc_);
        $this->NM_ajax_changed['doc_'] = true;
    }
    if (($original_documento_ != $this->documento_ || (isset($bFlagRead_documento_) && $bFlagRead_documento_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['documento_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['documento_' . $this->nmgp_refresh_row]['valList'] = array($this->documento_);
        $this->NM_ajax_changed['documento_'] = true;
    }
    if (($original_fecha_vence_ != $this->fecha_vence_ || (isset($bFlagRead_fecha_vence_) && $bFlagRead_fecha_vence_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['fecha_vence_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['fecha_vence_' . $this->nmgp_refresh_row]['valList'] = array($this->fecha_vence_);
        $this->NM_ajax_changed['fecha_vence_'] = true;
    }
    if (($original_id_bancos_ != $this->id_bancos_ || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_bancos_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['id_bancos_' . $this->nmgp_refresh_row]['valList'] = array($this->id_bancos_);
        $this->NM_ajax_changed['id_bancos_'] = true;
    }
    if (($original_intereses_ != $this->intereses_ || (isset($bFlagRead_intereses_) && $bFlagRead_intereses_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['intereses_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['intereses_' . $this->nmgp_refresh_row]['valList'] = array($this->intereses_);
        $this->NM_ajax_changed['intereses_'] = true;
    }
    if (($original_mora_ != $this->mora_ || (isset($bFlagRead_mora_) && $bFlagRead_mora_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['mora_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['mora_' . $this->nmgp_refresh_row]['valList'] = array($this->mora_);
        $this->NM_ajax_changed['mora_'] = true;
    }
    if (($original_neg_pos_ != $this->neg_pos_ || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['neg_pos_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['neg_pos_' . $this->nmgp_refresh_row]['valList'] = array($this->neg_pos_);
        $this->NM_ajax_changed['neg_pos_'] = true;
    }
    if (($original_retegarantia_ != $this->retegarantia_ || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['retegarantia_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['retegarantia_' . $this->nmgp_refresh_row]['valList'] = array($this->retegarantia_);
        $this->NM_ajax_changed['retegarantia_'] = true;
    }
    if (($original_tip_pago_ != $this->tip_pago_ || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['tip_pago_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['tip_pago_' . $this->nmgp_refresh_row]['valList'] = array($this->tip_pago_);
        $this->NM_ajax_changed['tip_pago_'] = true;
    }
    if (($original_tipo_rete_ != $this->tipo_rete_ || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['tipo_rete_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['tipo_rete_' . $this->nmgp_refresh_row]['valList'] = array($this->tipo_rete_);
        $this->NM_ajax_changed['tipo_rete_'] = true;
    }
    if (($original_vlr_abono_ != $this->vlr_abono_ || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['vlr_abono_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['vlr_abono_' . $this->nmgp_refresh_row]['valList'] = array($this->vlr_abono_);
        $this->NM_ajax_changed['vlr_abono_'] = true;
    }
    if (($original_vlr_dscto_ != $this->vlr_dscto_ || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['vlr_dscto_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['vlr_dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->vlr_dscto_);
        $this->NM_ajax_changed['vlr_dscto_'] = true;
    }
    if (($original_vlr_retefuente_ != $this->vlr_retefuente_ || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['vlr_retefuente_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['vlr_retefuente_' . $this->nmgp_refresh_row]['valList'] = array($this->vlr_retefuente_);
        $this->NM_ajax_changed['vlr_retefuente_'] = true;
    }
    if (($original_vlr_reteica_ != $this->vlr_reteica_ || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['vlr_reteica_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['vlr_reteica_' . $this->nmgp_refresh_row]['valList'] = array($this->vlr_reteica_);
        $this->NM_ajax_changed['vlr_reteica_'] = true;
    }
    if (($original_vlr_reteiva_ != $this->vlr_reteiva_ || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['vlr_reteiva_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['vlr_reteiva_' . $this->nmgp_refresh_row]['valList'] = array($this->vlr_reteiva_);
        $this->NM_ajax_changed['vlr_reteiva_'] = true;
    }
}
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro']='off';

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
</style>";






$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off'; 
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
      $this->saldo_pendiente_ = str_replace($sc_parm1, $sc_parm2, $this->saldo_pendiente_); 
      $this->intereses_ = str_replace($sc_parm1, $sc_parm2, $this->intereses_); 
      $this->mora_ = str_replace($sc_parm1, $sc_parm2, $this->mora_); 
      $this->vlr_retefuente_ = str_replace($sc_parm1, $sc_parm2, $this->vlr_retefuente_); 
      $this->vlr_reteiva_ = str_replace($sc_parm1, $sc_parm2, $this->vlr_reteiva_); 
      $this->vlr_reteica_ = str_replace($sc_parm1, $sc_parm2, $this->vlr_reteica_); 
      $this->retegarantia_ = str_replace($sc_parm1, $sc_parm2, $this->retegarantia_); 
      $this->vlr_abono_ = str_replace($sc_parm1, $sc_parm2, $this->vlr_abono_); 
      $this->vlr_dscto_ = str_replace($sc_parm1, $sc_parm2, $this->vlr_dscto_); 
      $this->ajuste_peso_ = str_replace($sc_parm1, $sc_parm2, $this->ajuste_peso_); 
      $this->vlr_total_ = str_replace($sc_parm1, $sc_parm2, $this->vlr_total_); 
      $this->perdidadpp_ = str_replace($sc_parm1, $sc_parm2, $this->perdidadpp_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->saldo_pendiente_ = "'" . $this->saldo_pendiente_ . "'";
      $this->intereses_ = "'" . $this->intereses_ . "'";
      $this->mora_ = "'" . $this->mora_ . "'";
      $this->vlr_retefuente_ = "'" . $this->vlr_retefuente_ . "'";
      $this->vlr_reteiva_ = "'" . $this->vlr_reteiva_ . "'";
      $this->vlr_reteica_ = "'" . $this->vlr_reteica_ . "'";
      $this->retegarantia_ = "'" . $this->retegarantia_ . "'";
      $this->vlr_abono_ = "'" . $this->vlr_abono_ . "'";
      $this->vlr_dscto_ = "'" . $this->vlr_dscto_ . "'";
      $this->ajuste_peso_ = "'" . $this->ajuste_peso_ . "'";
      $this->vlr_total_ = "'" . $this->vlr_total_ . "'";
      $this->perdidadpp_ = "'" . $this->perdidadpp_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->saldo_pendiente_ = str_replace("'", "", $this->saldo_pendiente_); 
      $this->intereses_ = str_replace("'", "", $this->intereses_); 
      $this->mora_ = str_replace("'", "", $this->mora_); 
      $this->vlr_retefuente_ = str_replace("'", "", $this->vlr_retefuente_); 
      $this->vlr_reteiva_ = str_replace("'", "", $this->vlr_reteiva_); 
      $this->vlr_reteica_ = str_replace("'", "", $this->vlr_reteica_); 
      $this->retegarantia_ = str_replace("'", "", $this->retegarantia_); 
      $this->vlr_abono_ = str_replace("'", "", $this->vlr_abono_); 
      $this->vlr_dscto_ = str_replace("'", "", $this->vlr_dscto_); 
      $this->ajuste_peso_ = str_replace("'", "", $this->ajuste_peso_); 
      $this->vlr_total_ = str_replace("'", "", $this->vlr_total_); 
      $this->perdidadpp_ = str_replace("'", "", $this->perdidadpp_); 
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
      if ($this->nmgp_opcao == "alterar")
      {
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['tip_pago_'] == $this->tip_pago_ &&
              $this->nmgp_dados_select['saldo_pendiente_'] == $this->saldo_pendiente_ &&
              $this->nmgp_dados_select['intereses_'] == $this->intereses_ &&
              $this->nmgp_dados_select['mora_'] == $this->mora_ &&
              $this->nmgp_dados_select['tipo_rete_'] == $this->tipo_rete_ &&
              $this->nmgp_dados_select['vlr_retefuente_'] == $this->vlr_retefuente_ &&
              $this->nmgp_dados_select['vlr_reteiva_'] == $this->vlr_reteiva_ &&
              $this->nmgp_dados_select['vlr_reteica_'] == $this->vlr_reteica_ &&
              $this->nmgp_dados_select['retegarantia_'] == $this->retegarantia_ &&
              $this->nmgp_dados_select['vlr_abono_'] == $this->vlr_abono_ &&
              $this->nmgp_dados_select['vlr_dscto_'] == $this->vlr_dscto_ &&
              $this->nmgp_dados_select['ajuste_peso_'] == $this->ajuste_peso_ &&
              $this->nmgp_dados_select['neg_pos_'] == $this->neg_pos_ &&
              $this->nmgp_dados_select['vlr_total_'] == $this->vlr_total_ &&
              $this->nmgp_dados_select['band_'] == $this->band_ &&
              $this->nmgp_dados_select['id_bancos_'] == $this->id_bancos_ &&
              $this->nmgp_dados_select['id_banco_det_'] == $this->id_banco_det_ &&
              $this->nmgp_dados_select['documento_'] == $this->documento_)
          { }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['tip_pago_'] = $this->tip_pago_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['saldo_pendiente_'] = $this->saldo_pendiente_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['intereses_'] = $this->intereses_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['mora_'] = $this->mora_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['tipo_rete_'] = $this->tipo_rete_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_retefuente_'] = $this->vlr_retefuente_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_reteiva_'] = $this->vlr_reteiva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_reteica_'] = $this->vlr_reteica_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['retegarantia_'] = $this->retegarantia_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_abono_'] = $this->vlr_abono_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_dscto_'] = $this->vlr_dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['ajuste_peso_'] = $this->ajuste_peso_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['neg_pos_'] = $this->neg_pos_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_total_'] = $this->vlr_total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['band_'] = $this->band_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['id_bancos_'] = $this->id_bancos_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['id_banco_det_'] = $this->id_banco_det_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['documento_'] = $this->documento_;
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
      $NM_val_form['tip_pago_'] = $this->tip_pago_;
      $NM_val_form['doc_'] = $this->doc_;
      $NM_val_form['fecha_vence_'] = $this->fecha_vence_;
      $NM_val_form['saldo_pendiente_'] = $this->saldo_pendiente_;
      $NM_val_form['intereses_'] = $this->intereses_;
      $NM_val_form['mora_'] = $this->mora_;
      $NM_val_form['tipo_rete_'] = $this->tipo_rete_;
      $NM_val_form['vlr_retefuente_'] = $this->vlr_retefuente_;
      $NM_val_form['vlr_reteiva_'] = $this->vlr_reteiva_;
      $NM_val_form['vlr_reteica_'] = $this->vlr_reteica_;
      $NM_val_form['retegarantia_'] = $this->retegarantia_;
      $NM_val_form['vlr_abono_'] = $this->vlr_abono_;
      $NM_val_form['vlr_dscto_'] = $this->vlr_dscto_;
      $NM_val_form['concepto_dscto_'] = $this->concepto_dscto_;
      $NM_val_form['ajuste_peso_'] = $this->ajuste_peso_;
      $NM_val_form['neg_pos_'] = $this->neg_pos_;
      $NM_val_form['vlr_total_'] = $this->vlr_total_;
      $NM_val_form['band_'] = $this->band_;
      $NM_val_form['id_bancos_'] = $this->id_bancos_;
      $NM_val_form['id_banco_det_'] = $this->id_banco_det_;
      $NM_val_form['documento_'] = $this->documento_;
      $NM_val_form['perdidadpp_'] = $this->perdidadpp_;
      if ($this->id_banco_det_ === "" || is_null($this->id_banco_det_))  
      { 
          $this->id_banco_det_ = 0;
      } 
      if ($this->id_bancos_ === "" || is_null($this->id_bancos_))  
      { 
          $this->id_bancos_ = 0;
          $this->sc_force_zero[] = 'id_bancos_';
      } 
      if ($this->documento_ === "" || is_null($this->documento_))  
      { 
          $this->documento_ = 0;
          $this->sc_force_zero[] = 'documento_';
      } 
      if ($this->vlr_retefuente_ === "" || is_null($this->vlr_retefuente_))  
      { 
          $this->vlr_retefuente_ = 0;
          $this->sc_force_zero[] = 'vlr_retefuente_';
      } 
      if ($this->vlr_reteiva_ === "" || is_null($this->vlr_reteiva_))  
      { 
          $this->vlr_reteiva_ = 0;
          $this->sc_force_zero[] = 'vlr_reteiva_';
      } 
      if ($this->vlr_reteica_ === "" || is_null($this->vlr_reteica_))  
      { 
          $this->vlr_reteica_ = 0;
          $this->sc_force_zero[] = 'vlr_reteica_';
      } 
      if ($this->vlr_dscto_ === "" || is_null($this->vlr_dscto_))  
      { 
          $this->vlr_dscto_ = 0;
          $this->sc_force_zero[] = 'vlr_dscto_';
      } 
      if ($this->vlr_abono_ === "" || is_null($this->vlr_abono_))  
      { 
          $this->vlr_abono_ = 0;
          $this->sc_force_zero[] = 'vlr_abono_';
      } 
      if ($this->vlr_total_ === "" || is_null($this->vlr_total_))  
      { 
          $this->vlr_total_ = 0;
          $this->sc_force_zero[] = 'vlr_total_';
      } 
      if ($this->saldo_pendiente_ === "" || is_null($this->saldo_pendiente_))  
      { 
          $this->saldo_pendiente_ = 0;
          $this->sc_force_zero[] = 'saldo_pendiente_';
      } 
      if ($this->band_ === "" || is_null($this->band_))  
      { 
          $this->band_ = 0;
          $this->sc_force_zero[] = 'band_';
      } 
      if ($this->ajuste_peso_ === "" || is_null($this->ajuste_peso_))  
      { 
          $this->ajuste_peso_ = 0;
          $this->sc_force_zero[] = 'ajuste_peso_';
      } 
      if ($this->neg_pos_ === "" || is_null($this->neg_pos_))  
      { 
          $this->neg_pos_ = 0;
          $this->sc_force_zero[] = 'neg_pos_';
      } 
      if ($this->tipo_rete_ === "" || is_null($this->tipo_rete_))  
      { 
          $this->tipo_rete_ = 0;
          $this->sc_force_zero[] = 'tipo_rete_';
      } 
      if ($this->retegarantia_ === "" || is_null($this->retegarantia_))  
      { 
          $this->retegarantia_ = 0;
          $this->sc_force_zero[] = 'retegarantia_';
      } 
      if ($this->perdidadpp_ === "" || is_null($this->perdidadpp_))  
      { 
          $this->perdidadpp_ = 0;
          $this->sc_force_zero[] = 'perdidadpp_';
      } 
      if ($this->tip_pago_ === "" || is_null($this->tip_pago_))  
      { 
          $this->tip_pago_ = 0;
          $this->sc_force_zero[] = 'tip_pago_';
      } 
      if ($this->intereses_ === "" || is_null($this->intereses_))  
      { 
          $this->intereses_ = 0;
          $this->sc_force_zero[] = 'intereses_';
      } 
      if ($this->mora_ === "" || is_null($this->mora_))  
      { 
          $this->mora_ = 0;
          $this->sc_force_zero[] = 'mora_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_bancos_detalle_pack_ajax_response();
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
                  $SC_fields_update[] = "id_bancos = $this->id_bancos_, documento = $this->documento_, vlr_retefuente = $this->vlr_retefuente_, vlr_reteiva = $this->vlr_reteiva_, vlr_reteica = $this->vlr_reteica_, vlr_dscto = $this->vlr_dscto_, vlr_abono = $this->vlr_abono_, vlr_total = $this->vlr_total_, saldo_pendiente = $this->saldo_pendiente_, band = $this->band_, ajuste_peso = $this->ajuste_peso_, neg_pos = $this->neg_pos_, tipo_rete = $this->tipo_rete_, retegarantia = $this->retegarantia_, tip_pago = $this->tip_pago_, intereses = $this->intereses_, mora = $this->mora_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_bancos = $this->id_bancos_, documento = $this->documento_, vlr_retefuente = $this->vlr_retefuente_, vlr_reteiva = $this->vlr_reteiva_, vlr_reteica = $this->vlr_reteica_, vlr_dscto = $this->vlr_dscto_, vlr_abono = $this->vlr_abono_, vlr_total = $this->vlr_total_, saldo_pendiente = $this->saldo_pendiente_, band = $this->band_, ajuste_peso = $this->ajuste_peso_, neg_pos = $this->neg_pos_, tipo_rete = $this->tipo_rete_, retegarantia = $this->retegarantia_, tip_pago = $this->tip_pago_, intereses = $this->intereses_, mora = $this->mora_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_bancos = $this->id_bancos_, documento = $this->documento_, vlr_retefuente = $this->vlr_retefuente_, vlr_reteiva = $this->vlr_reteiva_, vlr_reteica = $this->vlr_reteica_, vlr_dscto = $this->vlr_dscto_, vlr_abono = $this->vlr_abono_, vlr_total = $this->vlr_total_, saldo_pendiente = $this->saldo_pendiente_, band = $this->band_, ajuste_peso = $this->ajuste_peso_, neg_pos = $this->neg_pos_, tipo_rete = $this->tipo_rete_, retegarantia = $this->retegarantia_, tip_pago = $this->tip_pago_, intereses = $this->intereses_, mora = $this->mora_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_bancos = $this->id_bancos_, documento = $this->documento_, vlr_retefuente = $this->vlr_retefuente_, vlr_reteiva = $this->vlr_reteiva_, vlr_reteica = $this->vlr_reteica_, vlr_dscto = $this->vlr_dscto_, vlr_abono = $this->vlr_abono_, vlr_total = $this->vlr_total_, saldo_pendiente = $this->saldo_pendiente_, band = $this->band_, ajuste_peso = $this->ajuste_peso_, neg_pos = $this->neg_pos_, tipo_rete = $this->tipo_rete_, retegarantia = $this->retegarantia_, tip_pago = $this->tip_pago_, intereses = $this->intereses_, mora = $this->mora_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_bancos = $this->id_bancos_, documento = $this->documento_, vlr_retefuente = $this->vlr_retefuente_, vlr_reteiva = $this->vlr_reteiva_, vlr_reteica = $this->vlr_reteica_, vlr_dscto = $this->vlr_dscto_, vlr_abono = $this->vlr_abono_, vlr_total = $this->vlr_total_, saldo_pendiente = $this->saldo_pendiente_, band = $this->band_, ajuste_peso = $this->ajuste_peso_, neg_pos = $this->neg_pos_, tipo_rete = $this->tipo_rete_, retegarantia = $this->retegarantia_, tip_pago = $this->tip_pago_, intereses = $this->intereses_, mora = $this->mora_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_bancos = $this->id_bancos_, documento = $this->documento_, vlr_retefuente = $this->vlr_retefuente_, vlr_reteiva = $this->vlr_reteiva_, vlr_reteica = $this->vlr_reteica_, vlr_dscto = $this->vlr_dscto_, vlr_abono = $this->vlr_abono_, vlr_total = $this->vlr_total_, saldo_pendiente = $this->saldo_pendiente_, band = $this->band_, ajuste_peso = $this->ajuste_peso_, neg_pos = $this->neg_pos_, tipo_rete = $this->tipo_rete_, retegarantia = $this->retegarantia_, tip_pago = $this->tip_pago_, intereses = $this->intereses_, mora = $this->mora_"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_bancos = $this->id_bancos_, documento = $this->documento_, vlr_retefuente = $this->vlr_retefuente_, vlr_reteiva = $this->vlr_reteiva_, vlr_reteica = $this->vlr_reteica_, vlr_dscto = $this->vlr_dscto_, vlr_abono = $this->vlr_abono_, vlr_total = $this->vlr_total_, saldo_pendiente = $this->saldo_pendiente_, band = $this->band_, ajuste_peso = $this->ajuste_peso_, neg_pos = $this->neg_pos_, tipo_rete = $this->tipo_rete_, retegarantia = $this->retegarantia_, tip_pago = $this->tip_pago_, intereses = $this->intereses_, mora = $this->mora_"; 
              } 
              if (isset($NM_val_form['perdidadpp_']) && $NM_val_form['perdidadpp_'] != $this->nmgp_dados_select['perdidadpp_']) 
              { 
                  $SC_fields_update[] = "perdidadpp = $this->perdidadpp_"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_banco_det = $this->id_banco_det_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_banco_det = $this->id_banco_det_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_banco_det = $this->id_banco_det_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_banco_det = $this->id_banco_det_ ";  
              }  
              else  
              {
                  $comando .= " WHERE id_banco_det = $this->id_banco_det_ ";  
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
                                  form_bancos_detalle_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_banco_det_'])) { $this->id_banco_det_ = $NM_val_form['id_banco_det_']; }
              elseif (isset($this->id_banco_det_)) { $this->nm_limpa_alfa($this->id_banco_det_); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_bancos_'])) { $this->id_bancos_ = $NM_val_form['id_bancos_']; }
              elseif (isset($this->id_bancos_)) { $this->nm_limpa_alfa($this->id_bancos_); }
              if     (isset($NM_val_form) && isset($NM_val_form['documento_'])) { $this->documento_ = $NM_val_form['documento_']; }
              elseif (isset($this->documento_)) { $this->nm_limpa_alfa($this->documento_); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_retefuente_'])) { $this->vlr_retefuente_ = $NM_val_form['vlr_retefuente_']; }
              elseif (isset($this->vlr_retefuente_)) { $this->nm_limpa_alfa($this->vlr_retefuente_); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_reteiva_'])) { $this->vlr_reteiva_ = $NM_val_form['vlr_reteiva_']; }
              elseif (isset($this->vlr_reteiva_)) { $this->nm_limpa_alfa($this->vlr_reteiva_); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_reteica_'])) { $this->vlr_reteica_ = $NM_val_form['vlr_reteica_']; }
              elseif (isset($this->vlr_reteica_)) { $this->nm_limpa_alfa($this->vlr_reteica_); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_dscto_'])) { $this->vlr_dscto_ = $NM_val_form['vlr_dscto_']; }
              elseif (isset($this->vlr_dscto_)) { $this->nm_limpa_alfa($this->vlr_dscto_); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_abono_'])) { $this->vlr_abono_ = $NM_val_form['vlr_abono_']; }
              elseif (isset($this->vlr_abono_)) { $this->nm_limpa_alfa($this->vlr_abono_); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_total_'])) { $this->vlr_total_ = $NM_val_form['vlr_total_']; }
              elseif (isset($this->vlr_total_)) { $this->nm_limpa_alfa($this->vlr_total_); }
              if     (isset($NM_val_form) && isset($NM_val_form['saldo_pendiente_'])) { $this->saldo_pendiente_ = $NM_val_form['saldo_pendiente_']; }
              elseif (isset($this->saldo_pendiente_)) { $this->nm_limpa_alfa($this->saldo_pendiente_); }
              if     (isset($NM_val_form) && isset($NM_val_form['band_'])) { $this->band_ = $NM_val_form['band_']; }
              elseif (isset($this->band_)) { $this->nm_limpa_alfa($this->band_); }
              if     (isset($NM_val_form) && isset($NM_val_form['ajuste_peso_'])) { $this->ajuste_peso_ = $NM_val_form['ajuste_peso_']; }
              elseif (isset($this->ajuste_peso_)) { $this->nm_limpa_alfa($this->ajuste_peso_); }
              if     (isset($NM_val_form) && isset($NM_val_form['neg_pos_'])) { $this->neg_pos_ = $NM_val_form['neg_pos_']; }
              elseif (isset($this->neg_pos_)) { $this->nm_limpa_alfa($this->neg_pos_); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_rete_'])) { $this->tipo_rete_ = $NM_val_form['tipo_rete_']; }
              elseif (isset($this->tipo_rete_)) { $this->nm_limpa_alfa($this->tipo_rete_); }
              if     (isset($NM_val_form) && isset($NM_val_form['retegarantia_'])) { $this->retegarantia_ = $NM_val_form['retegarantia_']; }
              elseif (isset($this->retegarantia_)) { $this->nm_limpa_alfa($this->retegarantia_); }
              if     (isset($NM_val_form) && isset($NM_val_form['tip_pago_'])) { $this->tip_pago_ = $NM_val_form['tip_pago_']; }
              elseif (isset($this->tip_pago_)) { $this->nm_limpa_alfa($this->tip_pago_); }
              if     (isset($NM_val_form) && isset($NM_val_form['intereses_'])) { $this->intereses_ = $NM_val_form['intereses_']; }
              elseif (isset($this->intereses_)) { $this->nm_limpa_alfa($this->intereses_); }
              if     (isset($NM_val_form) && isset($NM_val_form['mora_'])) { $this->mora_ = $NM_val_form['mora_']; }
              elseif (isset($this->mora_)) { $this->nm_limpa_alfa($this->mora_); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('tip_pago_', 'doc_', 'fecha_vence_', 'saldo_pendiente_', 'intereses_', 'mora_', 'tipo_rete_', 'vlr_retefuente_', 'vlr_reteiva_', 'vlr_reteica_', 'retegarantia_', 'vlr_abono_', 'vlr_dscto_', 'concepto_dscto_', 'ajuste_peso_', 'neg_pos_', 'vlr_total_', 'band_', 'id_bancos_', 'id_banco_det_', 'documento_'), $aDoNotUpdate);
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['tip_pago_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['doc_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['fecha_vence_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['saldo_pendiente_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['intereses_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['mora_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['tipo_rete_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['vlr_retefuente_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['vlr_reteiva_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['vlr_reteica_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['retegarantia_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['vlr_abono_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['vlr_dscto_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['concepto_dscto_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['ajuste_peso_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['neg_pos_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['vlr_total_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['band_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_bancos_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_banco_det_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['documento_' . $this->nmgp_refresh_row] = 'on';


                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }

              $this->nm_tira_formatacao();
              $this->nm_converte_datas();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_banco_det, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES ($this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora) VALUES (" . $NM_seq_auto . "$this->id_bancos_, $this->documento_, $this->vlr_retefuente_, $this->vlr_reteiva_, $this->vlr_reteica_, $this->vlr_dscto_, $this->vlr_abono_, $this->vlr_total_, $this->saldo_pendiente_, $this->band_, $this->ajuste_peso_, $this->neg_pos_, $this->tipo_rete_, $this->retegarantia_, $this->perdidadpp_, $this->tip_pago_, $this->intereses_, $this->mora_)"; 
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
                              form_bancos_detalle_pack_ajax_response();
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
                          form_bancos_detalle_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_banco_det_ =  $rsy->fields[0];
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
                  $this->id_banco_det_ = $rsy->fields[0];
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
                  $this->id_banco_det_ = $rsy->fields[0];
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
                  $this->id_banco_det_ = $rsy->fields[0];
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
                  $this->id_banco_det_ = $rsy->fields[0];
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
                  $this->id_banco_det_ = $rsy->fields[0];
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
                  $this->id_banco_det_ = $rsy->fields[0];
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
                  $this->id_banco_det_ = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['tip_pago_'] = $this->tip_pago_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['saldo_pendiente_'] = $this->saldo_pendiente_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['intereses_'] = $this->intereses_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['mora_'] = $this->mora_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['tipo_rete_'] = $this->tipo_rete_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_retefuente_'] = $this->vlr_retefuente_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_reteiva_'] = $this->vlr_reteiva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_reteica_'] = $this->vlr_reteica_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['retegarantia_'] = $this->retegarantia_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_abono_'] = $this->vlr_abono_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_dscto_'] = $this->vlr_dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['ajuste_peso_'] = $this->ajuste_peso_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['neg_pos_'] = $this->neg_pos_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['vlr_total_'] = $this->vlr_total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['band_'] = $this->band_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['id_bancos_'] = $this->id_bancos_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['id_banco_det_'] = $this->id_banco_det_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert]['documento_'] = $this->documento_;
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
              if (isset($this->id_banco_det_)) { $this->nm_limpa_alfa($this->id_banco_det_); }
              if (isset($this->id_bancos_)) { $this->nm_limpa_alfa($this->id_bancos_); }
              if (isset($this->documento_)) { $this->nm_limpa_alfa($this->documento_); }
              if (isset($this->vlr_retefuente_)) { $this->nm_limpa_alfa($this->vlr_retefuente_); }
              if (isset($this->vlr_reteiva_)) { $this->nm_limpa_alfa($this->vlr_reteiva_); }
              if (isset($this->vlr_reteica_)) { $this->nm_limpa_alfa($this->vlr_reteica_); }
              if (isset($this->vlr_dscto_)) { $this->nm_limpa_alfa($this->vlr_dscto_); }
              if (isset($this->vlr_abono_)) { $this->nm_limpa_alfa($this->vlr_abono_); }
              if (isset($this->vlr_total_)) { $this->nm_limpa_alfa($this->vlr_total_); }
              if (isset($this->saldo_pendiente_)) { $this->nm_limpa_alfa($this->saldo_pendiente_); }
              if (isset($this->band_)) { $this->nm_limpa_alfa($this->band_); }
              if (isset($this->ajuste_peso_)) { $this->nm_limpa_alfa($this->ajuste_peso_); }
              if (isset($this->neg_pos_)) { $this->nm_limpa_alfa($this->neg_pos_); }
              if (isset($this->tipo_rete_)) { $this->nm_limpa_alfa($this->tipo_rete_); }
              if (isset($this->retegarantia_)) { $this->nm_limpa_alfa($this->retegarantia_); }
              if (isset($this->tip_pago_)) { $this->nm_limpa_alfa($this->tip_pago_); }
              if (isset($this->intereses_)) { $this->nm_limpa_alfa($this->intereses_); }
              if (isset($this->mora_)) { $this->nm_limpa_alfa($this->mora_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_formatar_campos();

                  $aLookup = array();
$aLookup[] = array(form_bancos_detalle_pack_protect_string('0') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("Cuota Futura")));
$aLookup[] = array(form_bancos_detalle_pack_protect_string('1') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("Capital")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tip_pago_'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tip_pago_'][] = '1';
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == form_bancos_detalle_pack_protect_string(NM_charset_to_utf8($this->tip_pago_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_tip_pago_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['tip_pago_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['tip_pago_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->tip_pago_)));
                  $this->NM_ajax_info['fldList']['tip_pago_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_tip_pago_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tip_pago_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tip_pago_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tip_pago_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tip_pago_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_doc_ = $this->doc_;
                  $this->NM_ajax_info['fldList']['doc_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['doc_' . $this->nmgp_refresh_row]['valList'] = array($this->doc_);
                  $this->NM_ajax_info['fldList']['doc_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_doc_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['doc_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['doc_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['doc_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['doc_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $orig_documento_ = $this->documento_;
                  $documento_      = $this->documento_;
              nm_limpa_numero($documento_, $this->field_config['documento_']['symbol_grp']); 
                  $this->documento_ = $documento_;
                  $this->lookup_fecha_vence_($conteudo);
                  $this->documento_ = $orig_documento_;
                  $this->NM_ajax_info['fldList']['fecha_vence_' . $this->nmgp_refresh_row]['lookupCons'] = form_bancos_detalle_pack_protect_string($conteudo);
                  $tmpLabel_fecha_vence_ = $this->fecha_vence_;
                  $this->NM_ajax_info['fldList']['fecha_vence_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['fecha_vence_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->fecha_vence_)));
                  $this->NM_ajax_info['fldList']['fecha_vence_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_fecha_vence_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['fecha_vence_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['fecha_vence_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['fecha_vence_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['fecha_vence_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_saldo_pendiente_ = $this->saldo_pendiente_;
                  $this->NM_ajax_info['fldList']['saldo_pendiente_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['saldo_pendiente_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->saldo_pendiente_)));
                  $this->NM_ajax_info['fldList']['saldo_pendiente_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_saldo_pendiente_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['saldo_pendiente_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['saldo_pendiente_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['saldo_pendiente_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['saldo_pendiente_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['intereses_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['intereses_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->intereses_)));
                  $this->NM_ajax_info['fldList']['intereses_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_intereses_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['intereses_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['intereses_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['intereses_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['intereses_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['mora_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['mora_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->mora_)));
                  $this->NM_ajax_info['fldList']['mora_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_mora_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['mora_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['mora_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['mora_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['mora_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_fecha_vence_ = $this->fecha_vence_;
   $old_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $old_value_intereses_ = $this->intereses_;
   $old_value_mora_ = $this->mora_;
   $old_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $old_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $old_value_vlr_reteica_ = $this->vlr_reteica_;
   $old_value_retegarantia_ = $this->retegarantia_;
   $old_value_vlr_abono_ = $this->vlr_abono_;
   $old_value_vlr_dscto_ = $this->vlr_dscto_;
   $old_value_ajuste_peso_ = $this->ajuste_peso_;
   $old_value_vlr_total_ = $this->vlr_total_;
   $old_value_band_ = $this->band_;
   $old_value_id_bancos_ = $this->id_bancos_;
   $old_value_id_banco_det_ = $this->id_banco_det_;
   $old_value_documento_ = $this->documento_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vence_ = $this->fecha_vence_;
   $unformatted_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $unformatted_value_intereses_ = $this->intereses_;
   $unformatted_value_mora_ = $this->mora_;
   $unformatted_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $unformatted_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $unformatted_value_vlr_reteica_ = $this->vlr_reteica_;
   $unformatted_value_retegarantia_ = $this->retegarantia_;
   $unformatted_value_vlr_abono_ = $this->vlr_abono_;
   $unformatted_value_vlr_dscto_ = $this->vlr_dscto_;
   $unformatted_value_ajuste_peso_ = $this->ajuste_peso_;
   $unformatted_value_vlr_total_ = $this->vlr_total_;
   $unformatted_value_band_ = $this->band_;
   $unformatted_value_id_bancos_ = $this->id_bancos_;
   $unformatted_value_id_banco_det_ = $this->id_banco_det_;
   $unformatted_value_documento_ = $this->documento_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }

   $this->fecha_vence_ = $old_value_fecha_vence_;
   $this->saldo_pendiente_ = $old_value_saldo_pendiente_;
   $this->intereses_ = $old_value_intereses_;
   $this->mora_ = $old_value_mora_;
   $this->vlr_retefuente_ = $old_value_vlr_retefuente_;
   $this->vlr_reteiva_ = $old_value_vlr_reteiva_;
   $this->vlr_reteica_ = $old_value_vlr_reteica_;
   $this->retegarantia_ = $old_value_retegarantia_;
   $this->vlr_abono_ = $old_value_vlr_abono_;
   $this->vlr_dscto_ = $old_value_vlr_dscto_;
   $this->ajuste_peso_ = $old_value_ajuste_peso_;
   $this->vlr_total_ = $old_value_vlr_total_;
   $this->band_ = $old_value_band_;
   $this->id_bancos_ = $old_value_id_bancos_;
   $this->id_banco_det_ = $old_value_id_banco_det_;
   $this->documento_ = $old_value_documento_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_bancos_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_bancos_detalle_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'][] = $rs->fields[0];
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
              if (key($aValData) == form_bancos_detalle_pack_protect_string(NM_charset_to_utf8($this->tipo_rete_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_tipo_rete_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['tipo_rete_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['tipo_rete_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->tipo_rete_)));
                  $this->NM_ajax_info['fldList']['tipo_rete_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_tipo_rete_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tipo_rete_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tipo_rete_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tipo_rete_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tipo_rete_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['vlr_retefuente_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['vlr_retefuente_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->vlr_retefuente_)));
                  $this->NM_ajax_info['fldList']['vlr_retefuente_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_vlr_retefuente_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_retefuente_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_retefuente_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_retefuente_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_retefuente_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['vlr_reteiva_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['vlr_reteiva_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->vlr_reteiva_)));
                  $this->NM_ajax_info['fldList']['vlr_reteiva_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_vlr_reteiva_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_reteiva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_reteiva_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_reteiva_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_reteiva_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['vlr_reteica_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['vlr_reteica_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->vlr_reteica_)));
                  $this->NM_ajax_info['fldList']['vlr_reteica_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_vlr_reteica_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_reteica_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_reteica_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_reteica_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_reteica_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['retegarantia_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['retegarantia_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->retegarantia_)));
                  $this->NM_ajax_info['fldList']['retegarantia_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_retegarantia_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['retegarantia_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['retegarantia_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['retegarantia_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['retegarantia_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['vlr_abono_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['vlr_abono_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->vlr_abono_)));
                  $this->NM_ajax_info['fldList']['vlr_abono_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_vlr_abono_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_abono_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_abono_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_abono_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_abono_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['vlr_dscto_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['vlr_dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->vlr_dscto_)));
                  $this->NM_ajax_info['fldList']['vlr_dscto_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_vlr_dscto_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_dscto_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_dscto_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__List (1).png"))
          { 
              $concepto_dscto_ = "&nbsp;" ;  
          } 
          else 
          { 
              $concepto_dscto_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__bg__NM__List (1).png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_bancos_items_descuento_edit . "', '$this->nm_location', 'banco_mas*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_form'][$sc_seq_vert]['id_banco_det_'] . "*scouttipo_ingreso_dscto*scinB*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_bancos_items_descuento')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $concepto_dscto_ . "</font></a>";
                  $this->NM_ajax_info['fldList']['concepto_dscto_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
                  $this->NM_ajax_info['fldList']['concepto_dscto_' . $this->nmgp_refresh_row]['imgHtml'] = $sTmpImgHtml;
                  $this->NM_ajax_info['fldList']['concepto_dscto_' . $this->nmgp_refresh_row]['valList'] = array();
                  $this->NM_ajax_info['fldList']['concepto_dscto_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_concepto_dscto_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['concepto_dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['concepto_dscto_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['concepto_dscto_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['concepto_dscto_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['ajuste_peso_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['ajuste_peso_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->ajuste_peso_)));
                  $this->NM_ajax_info['fldList']['ajuste_peso_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_ajuste_peso_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ajuste_peso_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ajuste_peso_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ajuste_peso_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ajuste_peso_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
$aLookup[] = array(form_bancos_detalle_pack_protect_string('1') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("(-)")));
$aLookup[] = array(form_bancos_detalle_pack_protect_string('2') => str_replace('<', '&lt;',form_bancos_detalle_pack_protect_string("(+)")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_neg_pos_'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_neg_pos_'][] = '2';
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == form_bancos_detalle_pack_protect_string(NM_charset_to_utf8($this->neg_pos_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_neg_pos_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['neg_pos_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['neg_pos_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->neg_pos_)));
                  $this->NM_ajax_info['fldList']['neg_pos_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_neg_pos_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['neg_pos_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['neg_pos_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['neg_pos_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['neg_pos_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_vlr_total_ = $this->vlr_total_;
                  $this->NM_ajax_info['fldList']['vlr_total_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['vlr_total_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->vlr_total_)));
                  $this->NM_ajax_info['fldList']['vlr_total_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_vlr_total_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_total_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_total_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['vlr_total_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['vlr_total_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['band_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['band_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->band_)));
                  $this->NM_ajax_info['fldList']['band_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_band_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['band_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['band_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['band_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['band_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['id_bancos_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['id_bancos_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_bancos_)));
                  $this->NM_ajax_info['fldList']['id_bancos_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_bancos_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_bancos_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_bancos_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_bancos_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_bancos_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_id_banco_det_ = $this->id_banco_det_;
                  $this->NM_ajax_info['fldList']['id_banco_det_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['id_banco_det_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_banco_det_)));
                  $this->NM_ajax_info['fldList']['id_banco_det_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_banco_det_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_banco_det_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_banco_det_' . $this->nmgp_refresh_row] = "on";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_banco_det_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_banco_det_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_documento_ = $this->documento_;
                  $this->NM_ajax_info['fldList']['documento_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['documento_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->documento_)));
                  $this->NM_ajax_info['fldList']['documento_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_documento_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['documento_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['documento_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['documento_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['documento_' . $this->nmgp_refresh_row] = "on";
                      }
                  }


                  $this->nm_tira_formatacao();
                  $this->nm_converte_datas();

                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_banco_det_ = substr($this->Db->qstr($this->id_banco_det_), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_banco_det = $this->id_banco_det_ "); 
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
                          form_bancos_detalle_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['db_changed'] = true;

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
    if ("delete" == $this->sc_evento && $this->nmgp_opcao != "nada") {
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(",", ".");
   }
      $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_bancos_ = $this->id_bancos_;
}
  $this->totalizar();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_bancos_ != $this->id_bancos_ || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_bancos_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['id_bancos_' . $this->nmgp_refresh_row]['valList'] = array($this->id_bancos_);
        $this->NM_ajax_changed['id_bancos_'] = true;
    }
}
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['parms'] = "id_banco_det_?#?$this->id_banco_det_?@?"; 
      }
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_banco_det_ = null === $this->id_banco_det_ ? null : substr($this->Db->qstr($this->id_banco_det_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_bancos_detalle']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_liga_qtd_reg'];
      }
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_bancos_detalle = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter'] . ")";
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
          if (null != $this->id_banco_det_)
          {
              $aNewWhereCond[] = "id_banco_det = " . $this->id_banco_det_;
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_bancos_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total'] = $qt_geral_reg_form_bancos_detalle;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total']) || $this->sc_teve_excl || $this->sc_teve_incl)
      { 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = 0; 
          } 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_banco_det_))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_banco_det < $this->id_banco_det_ "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_banco_det < $this->id_banco_det_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_banco_det < $this->id_banco_det_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_banco_det < $this->id_banco_det_ "; 
              }
              else  
              {
                  $Key_Where = "id_banco_det < $this->id_banco_det_ "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_bancos_detalle = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_bancos_detalle) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] += $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] > $qt_geral_reg_form_bancos_detalle)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = $qt_geral_reg_form_bancos_detalle - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = ($qt_geral_reg_form_bancos_detalle + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] = 0; 
          }
      } 
      }
      $Cmps_ord_def = array();
      $sc_order_by  = "";
      $sc_order_by = "id_banco_det";
      $sc_order_by = str_replace("order by ", "", $sc_order_by);
      $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
      if (!empty($sc_order_by))
      {
          $sc_order_by = " order by $sc_order_by "; 
      }
      if ($this->nmgp_opcao == "ordem" && in_array($this->nmgp_ordem, $Cmps_ord_def)) 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_banco_det, id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id_banco_det, id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_banco_det, id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_banco_det, id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id_banco_det, id_bancos, documento, vlr_retefuente, vlr_reteiva, vlr_reteica, vlr_dscto, vlr_abono, vlr_total, saldo_pendiente, band, ajuste_peso, neg_pos, tipo_rete, retegarantia, perdidadpp, tip_pago, intereses, mora from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_banco_det_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_banco_det_'] = $this->id_banco_det_;
              $this->id_bancos_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_bancos_'] = $this->id_bancos_;
              $this->documento_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['documento_'] = $this->documento_;
              $this->vlr_retefuente_ = trim($rs->fields[3]) ; 
              $this->nmgp_dados_select['vlr_retefuente_'] = $this->vlr_retefuente_;
              $this->vlr_reteiva_ = trim($rs->fields[4]) ; 
              $this->nmgp_dados_select['vlr_reteiva_'] = $this->vlr_reteiva_;
              $this->vlr_reteica_ = trim($rs->fields[5]) ; 
              $this->nmgp_dados_select['vlr_reteica_'] = $this->vlr_reteica_;
              $this->vlr_dscto_ = trim($rs->fields[6]) ; 
              $this->nmgp_dados_select['vlr_dscto_'] = $this->vlr_dscto_;
              $this->vlr_abono_ = trim($rs->fields[7]) ; 
              $this->nmgp_dados_select['vlr_abono_'] = $this->vlr_abono_;
              $this->vlr_total_ = trim($rs->fields[8]) ; 
              $this->nmgp_dados_select['vlr_total_'] = $this->vlr_total_;
              $this->saldo_pendiente_ = trim($rs->fields[9]) ; 
              $this->nmgp_dados_select['saldo_pendiente_'] = $this->saldo_pendiente_;
              $this->band_ = $rs->fields[10] ; 
              $this->nmgp_dados_select['band_'] = $this->band_;
              $this->ajuste_peso_ = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['ajuste_peso_'] = $this->ajuste_peso_;
              $this->neg_pos_ = $rs->fields[12] ; 
              $this->nmgp_dados_select['neg_pos_'] = $this->neg_pos_;
              $this->tipo_rete_ = $rs->fields[13] ; 
              $this->nmgp_dados_select['tipo_rete_'] = $this->tipo_rete_;
              $this->retegarantia_ = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['retegarantia_'] = $this->retegarantia_;
              $this->perdidadpp_ = trim($rs->fields[15]) ; 
              $this->nmgp_dados_select['perdidadpp_'] = $this->perdidadpp_;
              $this->tip_pago_ = $rs->fields[16] ; 
              $this->nmgp_dados_select['tip_pago_'] = $this->tip_pago_;
              $this->intereses_ = $rs->fields[17] ; 
              $this->nmgp_dados_select['intereses_'] = $this->intereses_;
              $this->mora_ = $rs->fields[18] ; 
              $this->nmgp_dados_select['mora_'] = $this->mora_;
              $this->concepto_dscto_ = isset($GLOBALS['concepto_dscto_' . $sc_seq_vert]) ? $GLOBALS['concepto_dscto_' . $sc_seq_vert] : '';
              $this->doc_ = isset($GLOBALS['doc_' . $sc_seq_vert]) ? $GLOBALS['doc_' . $sc_seq_vert] : '';
              $this->fecha_vence_ = isset($GLOBALS['fecha_vence_' . $sc_seq_vert]) ? $GLOBALS['fecha_vence_' . $sc_seq_vert] : '';
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_banco_det_ = (string)$this->id_banco_det_; 
              $this->id_bancos_ = (string)$this->id_bancos_; 
              $this->documento_ = (string)$this->documento_; 
              $this->vlr_retefuente_ = (strpos(strtolower($this->vlr_retefuente_), "e")) ? (float)$this->vlr_retefuente_ : $this->vlr_retefuente_; 
              $this->vlr_retefuente_ = (string)$this->vlr_retefuente_; 
              $this->vlr_reteiva_ = (strpos(strtolower($this->vlr_reteiva_), "e")) ? (float)$this->vlr_reteiva_ : $this->vlr_reteiva_; 
              $this->vlr_reteiva_ = (string)$this->vlr_reteiva_; 
              $this->vlr_reteica_ = (strpos(strtolower($this->vlr_reteica_), "e")) ? (float)$this->vlr_reteica_ : $this->vlr_reteica_; 
              $this->vlr_reteica_ = (string)$this->vlr_reteica_; 
              $this->vlr_dscto_ = (strpos(strtolower($this->vlr_dscto_), "e")) ? (float)$this->vlr_dscto_ : $this->vlr_dscto_; 
              $this->vlr_dscto_ = (string)$this->vlr_dscto_; 
              $this->vlr_abono_ = (strpos(strtolower($this->vlr_abono_), "e")) ? (float)$this->vlr_abono_ : $this->vlr_abono_; 
              $this->vlr_abono_ = (string)$this->vlr_abono_; 
              $this->vlr_total_ = (strpos(strtolower($this->vlr_total_), "e")) ? (float)$this->vlr_total_ : $this->vlr_total_; 
              $this->vlr_total_ = (string)$this->vlr_total_; 
              $this->saldo_pendiente_ = (strpos(strtolower($this->saldo_pendiente_), "e")) ? (float)$this->saldo_pendiente_ : $this->saldo_pendiente_; 
              $this->saldo_pendiente_ = (string)$this->saldo_pendiente_; 
              $this->band_ = (string)$this->band_; 
              $this->ajuste_peso_ = (strpos(strtolower($this->ajuste_peso_), "e")) ? (float)$this->ajuste_peso_ : $this->ajuste_peso_; 
              $this->ajuste_peso_ = (string)$this->ajuste_peso_; 
              $this->neg_pos_ = (string)$this->neg_pos_; 
              $this->tipo_rete_ = (string)$this->tipo_rete_; 
              $this->retegarantia_ = (strpos(strtolower($this->retegarantia_), "e")) ? (float)$this->retegarantia_ : $this->retegarantia_; 
              $this->retegarantia_ = (string)$this->retegarantia_; 
              $this->perdidadpp_ = (strpos(strtolower($this->perdidadpp_), "e")) ? (float)$this->perdidadpp_ : $this->perdidadpp_; 
              $this->perdidadpp_ = (string)$this->perdidadpp_; 
              $this->tip_pago_ = (string)$this->tip_pago_; 
              $this->intereses_ = (string)$this->intereses_; 
              $this->mora_ = (string)$this->mora_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['parms'] = "id_banco_det_?#?$this->id_banco_det_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tip_pago_'] =  $this->tip_pago_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['doc_'] =  $this->doc_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['fecha_vence_'] =  $this->fecha_vence_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['saldo_pendiente_'] =  $this->saldo_pendiente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['intereses_'] =  $this->intereses_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['mora_'] =  $this->mora_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tipo_rete_'] =  $this->tipo_rete_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_retefuente_'] =  $this->vlr_retefuente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteiva_'] =  $this->vlr_reteiva_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteica_'] =  $this->vlr_reteica_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['retegarantia_'] =  $this->retegarantia_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_abono_'] =  $this->vlr_abono_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_dscto_'] =  $this->vlr_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['concepto_dscto_'] =  $this->concepto_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['ajuste_peso_'] =  $this->ajuste_peso_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['neg_pos_'] =  $this->neg_pos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_total_'] =  $this->vlr_total_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['band_'] =  $this->band_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_bancos_'] =  $this->id_bancos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_banco_det_'] =  $this->id_banco_det_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['documento_'] =  $this->documento_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['perdidadpp_'] =  $this->perdidadpp_; 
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
          ksort ($this->form_vert_form_bancos_detalle); 
          $rs->Close(); 
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['reg_start'] < (($qt_geral_reg_form_bancos_detalle + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opcao'] = '';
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
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['embutida_multi']) 
          { 
          } 
          elseif ($this->Embutida_form) 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->id_banco_det_ = "";  
              $this->id_bancos_ = "";  
              $this->documento_ = "";  
              $this->vlr_retefuente_ = "";  
              $this->vlr_reteiva_ = "";  
              $this->vlr_reteica_ = "";  
              $this->vlr_dscto_ = "";  
              $this->vlr_abono_ = "";  
              $this->vlr_total_ = "";  
              $this->saldo_pendiente_ = "";  
              $this->band_ = "";  
              $this->ajuste_peso_ = "";  
              $this->neg_pos_ = "";  
              $this->tipo_rete_ = "";  
              $this->retegarantia_ = "";  
              $this->tip_pago_ = "1";  
              $this->intereses_ = "";  
              $this->mora_ = "";  
              $this->concepto_dscto_ = "";  
              $this->doc_ = "";  
              $this->fecha_vence_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tip_pago_'] =  $this->tip_pago_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['doc_'] =  $this->doc_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['fecha_vence_'] =  $this->fecha_vence_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['saldo_pendiente_'] =  $this->saldo_pendiente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['intereses_'] =  $this->intereses_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['mora_'] =  $this->mora_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tipo_rete_'] =  $this->tipo_rete_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_retefuente_'] =  $this->vlr_retefuente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteiva_'] =  $this->vlr_reteiva_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteica_'] =  $this->vlr_reteica_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['retegarantia_'] =  $this->retegarantia_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_abono_'] =  $this->vlr_abono_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_dscto_'] =  $this->vlr_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['concepto_dscto_'] =  $this->concepto_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['ajuste_peso_'] =  $this->ajuste_peso_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['neg_pos_'] =  $this->neg_pos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_total_'] =  $this->vlr_total_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['band_'] =  $this->band_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_bancos_'] =  $this->id_bancos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_banco_det_'] =  $this->id_banco_det_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['documento_'] =  $this->documento_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['perdidadpp_'] =  $this->perdidadpp_; 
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
       $this->SC_log_arr['keys']['id_banco_det'] =  $this->id_banco_det_;
   }
// 
   function NM_gera_log_old($sc_seq_vert) 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['id_bancos']['0'] =  $nmgp_dados_select['id_bancos_'];
           $this->SC_log_arr['fields']['documento']['0'] =  $nmgp_dados_select['documento_'];
           $this->SC_log_arr['fields']['vlr_retefuente']['0'] =  $nmgp_dados_select['vlr_retefuente_'];
           $this->SC_log_arr['fields']['vlr_reteiva']['0'] =  $nmgp_dados_select['vlr_reteiva_'];
           $this->SC_log_arr['fields']['vlr_reteica']['0'] =  $nmgp_dados_select['vlr_reteica_'];
           $this->SC_log_arr['fields']['vlr_dscto']['0'] =  $nmgp_dados_select['vlr_dscto_'];
           $this->SC_log_arr['fields']['vlr_abono']['0'] =  $nmgp_dados_select['vlr_abono_'];
           $this->SC_log_arr['fields']['vlr_total']['0'] =  $nmgp_dados_select['vlr_total_'];
           $this->SC_log_arr['fields']['saldo_pendiente']['0'] =  $nmgp_dados_select['saldo_pendiente_'];
           $this->SC_log_arr['fields']['band']['0'] =  $nmgp_dados_select['band_'];
           $this->SC_log_arr['fields']['ajuste_peso']['0'] =  $nmgp_dados_select['ajuste_peso_'];
           $this->SC_log_arr['fields']['neg_pos']['0'] =  $nmgp_dados_select['neg_pos_'];
           $this->SC_log_arr['fields']['tipo_rete']['0'] =  $nmgp_dados_select['tipo_rete_'];
           $this->SC_log_arr['fields']['retegarantia']['0'] =  $nmgp_dados_select['retegarantia_'];
           $this->SC_log_arr['fields']['perdidadpp']['0'] =  $nmgp_dados_select['perdidadpp_'];
           $this->SC_log_arr['fields']['tip_pago']['0'] =  $nmgp_dados_select['tip_pago_'];
           $this->SC_log_arr['fields']['intereses']['0'] =  $nmgp_dados_select['intereses_'];
           $this->SC_log_arr['fields']['mora']['0'] =  $nmgp_dados_select['mora_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_bancos']['1'] =  $this->id_bancos_;
       $this->SC_log_arr['fields']['documento']['1'] =  $this->documento_;
       $this->SC_log_arr['fields']['vlr_retefuente']['1'] =  $this->vlr_retefuente_;
       $this->SC_log_arr['fields']['vlr_reteiva']['1'] =  $this->vlr_reteiva_;
       $this->SC_log_arr['fields']['vlr_reteica']['1'] =  $this->vlr_reteica_;
       $this->SC_log_arr['fields']['vlr_dscto']['1'] =  $this->vlr_dscto_;
       $this->SC_log_arr['fields']['vlr_abono']['1'] =  $this->vlr_abono_;
       $this->SC_log_arr['fields']['vlr_total']['1'] =  $this->vlr_total_;
       $this->SC_log_arr['fields']['saldo_pendiente']['1'] =  $this->saldo_pendiente_;
       $this->SC_log_arr['fields']['band']['1'] =  $this->band_;
       $this->SC_log_arr['fields']['ajuste_peso']['1'] =  $this->ajuste_peso_;
       $this->SC_log_arr['fields']['neg_pos']['1'] =  $this->neg_pos_;
       $this->SC_log_arr['fields']['tipo_rete']['1'] =  $this->tipo_rete_;
       $this->SC_log_arr['fields']['retegarantia']['1'] =  $this->retegarantia_;
       $this->SC_log_arr['fields']['perdidadpp']['1'] =  $this->perdidadpp_;
       $this->SC_log_arr['fields']['tip_pago']['1'] =  $this->tip_pago_;
       $this->SC_log_arr['fields']['intereses']['1'] =  $this->intereses_;
       $this->SC_log_arr['fields']['mora']['1'] =  $this->mora_;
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
       $Log_labels['id_bancos'] =  "Id Bancos";
       $Log_labels['documento'] =  "Factura";
       $Log_labels['vlr_retefuente'] =  "Retefuente";
       $Log_labels['vlr_reteiva'] =  "Reteiva";
       $Log_labels['vlr_reteica'] =  "Reteica";
       $Log_labels['vlr_dscto'] =  "Dscto";
       $Log_labels['vlr_abono'] =  "Vlr Abono";
       $Log_labels['vlr_total'] =  "Total";
       $Log_labels['saldo_pendiente'] =  "Saldo actual";
       $Log_labels['band'] =  "Band";
       $Log_labels['ajuste_peso'] =  "Val. Ajuste";
       $Log_labels['neg_pos'] =  "Ajuste Peso";
       $Log_labels['tipo_rete'] =  "Tipo Retencion";
       $Log_labels['retegarantia'] =  "Retegarantia";
       $Log_labels['perdidadpp'] =  "Perdidadpp";
       $Log_labels['tip_pago'] =  "Abono a:";
       $Log_labels['intereses'] =  "Intereses";
       $Log_labels['mora'] =  "Mora";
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function ajuste_peso__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$this->operar_factura();
$this->totalizar();

$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_reteica_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'ajuste';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function mora__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$this->operar_factura();
$this->totalizar();

$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_reteica_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'mora';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function neg_pos__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$this->operar_factura();
$this->totalizar();

$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_reteica_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'neg';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function num_abonos_factura($factura)
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$res = [];
 
      $nm_select = "select (SELECT COALESCE(sum(C.valor),0) FROM caja as C where C.tipo_mov=19 and C.factura=F.id_t) as tot_caja,
(SELECT COALESCE(sum(B.valor_movimiento),0) FROM movimientos_cuentas_bancarias as B where B.documento = F.id_t and B.tipo_mov=19) as tot_bancos FROM factura_caja as F WHERE F.id_t = $factura"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->num_abonos = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->num_abonos[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->num_abonos = false;
          $this->num_abonos_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($this->num_abonos )){
	$res = ["message" => "Error, no se ha encontrado abonos relacionados", "data"=> null ];
}else{
	$tot_ingreso = $this->num_abonos[0][0] + $this->num_abonos[0][1];
	if(!empty($tot_ingreso)){
			$res = [ "message" => "hay abonos", "data"=> $tot_ingreso ];	
	}else{
		if($tot_ingreso == 0){
			$res = [ "message" => "No hay abonos", "data"=> 0 ];
		}
	}
}

return $res;
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function operar_factura()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
if($this->vlr_retefuente_  >0 and $this->tipo_rete_ ==0){
	$vr_retefuente =0;
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "DEBE ESCOGER EL TIPO DE RETENCION A APLICAR";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_bancos_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "DEBE ESCOGER EL TIPO DE RETENCION A APLICAR";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $this->NM_ajax_info['redirExit']['action'] = "form_bancos_detalle_fim.php?script_case_init=" . $this->form_encode_input($this->Ini->sc_page);
        $this->NM_ajax_info['redirExit']['metodo'] = 'location';
        $this->NM_ajax_info['redirExit']['target'] = "Target";
        $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $this->Ini->path_link . "" . SC_dir_app_name('URL_o_Mi_Aplicación') . "/";
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan'])
        {
            $_SESSION['scriptcase']['sc_outra_jan'] = "form_bancos_detalle";
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan'] = false;
        }
        $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
        form_bancos_detalle_pack_ajax_response();
        exit;
    }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<head>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
</head>
<body>
<?php
 $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $this->Ini->path_link . "" . SC_dir_app_name('URL_o_Mi_Aplicación') . "/";
 if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan'])
 {
     $_SESSION['scriptcase']['sc_outra_jan'] = "form_bancos_detalle";
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_outra_jan'] = false;
 }
?>
<TABLE border="0" cellspacing="1" cellpadding="2" bgcolor="#406080" bordercolor="#406080" align="center">
 <TR bgcolor="#FF0000">
  <TD  align="left"><FONT face="Verdana, Arial, sans-serif" size="2" color="#FFFFFF"><B><?php echo $this->Ini->Nm_lang['lang_errm_errt'] ?></B></FONT></TD>
 </TR>
 <TR bgcolor="#E4E8F0">
   <TD  align="center"><FONT face="Tahoma, Arial, sans-serif" size="2" color="#404040"><?php echo $this->Campos_Mens_erro ?></FONT></TD>
 </TR>
</TABLE>
<table align="center"><tr><td>
  <form name="Fexit" method=post
        action="form_bancos_detalle_fim.php"
        target="Target">
    <input type=hidden name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page) ?>">
    <input type=submit value="OK">
  </form>
</td></tr></table>
</body>
</html>
<?php
   exit;
}
}


$total_abono = $this->vlr_retefuente_ +$this->vlr_reteiva_ +$this->vlr_reteica_ +$this->vlr_dscto_ +$this->vlr_abono_ +$this->retegarantia_ ;
if($this->neg_pos_  == 1){
	$total_abono = $total_abono - $this->ajuste_peso_ ;
}
if($this->neg_pos_  == 2){
	$total_abono = $total_abono + $this->ajuste_peso_ ;
}
$this->vlr_total_  = $total_abono;


     $nm_select ="UPDATE bancos_detalle SET vlr_retefuente = $this->vlr_retefuente_ , vlr_reteiva = $this->vlr_reteiva_ , vlr_reteica = $this->vlr_reteica_ , vlr_dscto = $this->vlr_dscto_ , vlr_abono = $this->vlr_abono_ , vlr_total = $total_abono, neg_pos = $this->neg_pos_ , ajuste_peso = $this->ajuste_peso_  , tipo_rete = $this->tipo_rete_ , retegarantia=$this->retegarantia_ ,tip_pago=$this->tip_pago_ , mora=$this->mora_  WHERE id_bancos = $this->id_bancos_  and id_banco_det = $this->id_banco_det_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_bancos_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function retegarantia__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$this->operar_factura();
$this->totalizar();

$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_reteica_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'retegarantia';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function tip_pago__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$this->operar_factura();
$this->totalizar();

$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_reteica_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'tip';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function tipo_rete__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_tipo_rete_ = $this->tipo_rete_;
$original_id_banco_det_ = $this->id_banco_det_;
$original_vlr_retefuente_ = $this->vlr_retefuente_;


     $nm_select ="UPDATE bancos_detalle SET tipo_rete= $this->tipo_rete_  WHERE  id_banco_det = $this->id_banco_det_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_bancos_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->vlr_retefuente_ =0;


$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$this->nm_formatar_campos('tipo_rete_', 'id_banco_det_', 'vlr_retefuente_');
$this->nmgp_refresh_fields = array();
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'tipo';
form_bancos_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function totalizar()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
 
      $nm_select = "SELECT sum(vlr_retefuente), sum(vlr_reteiva), sum(vlr_reteica), sum(vlr_dscto), sum(vlr_abono), sum(vlr_total), sum(saldo_pendiente-vlr_total), (SELECT valor FROM bancos WHERE id_banco=$this->id_bancos_ ), sum(retegarantia),(select b.num_cheque from bancos as b where b.id_banco=$this->id_bancos_ ) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and band IN (1,51,64,72,86,24,79,13,103)"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->detalles = array();
     if ($this->id_bancos_ != "" && $this->id_bancos_ != "" && $this->id_bancos_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->detalles[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->detalles = false;
          $this->detalles_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$mov_master=$this->detalles[0][9];

$tot_retefuente = (isset($this->detalles[0][0])) ? $this->detalles[0][0] : 0 ;
$tot_reteiva = (isset($this->detalles[0][1])) ? $this->detalles[0][1] : 0 ;
$tot_reteica = (isset($this->detalles[0][2])) ? $this->detalles[0][2] : 0 ;
$tot_dscto = (isset($this->detalles[0][3])) ? $this->detalles[0][3] : 0 ;
$tot_abono = (isset($this->detalles[0][4])) ? $this->detalles[0][4] : 0 ;
$saldo = (isset($this->detalles[0][6])) ? $this->detalles[0][6] : 0 ;
$total = (isset($this->detalles[0][5])) ? ($this->detalles[0][5]) : 0 ;

$valorM = (isset($this->detalles[0][7])) ? $this->detalles[0][7] : 0 ;

if($mov_master==95){
	 
      $nm_select = "SELECT COALESCE(sum(vlr_abono),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and ((band = 24) or (band = 79) or (band = 13))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->deta = array();
     if ($this->id_bancos_ != "")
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
                      $this->deta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->deta = false;
          $this->deta_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$anti = (!empty($this->deta )) ? $this->deta[0][0] : 0 ;


$cre_uti =  0 ;

 
      $nm_select = "SELECT COALESCE(sum(ajuste_peso),0) FROM  bancos_detalle WHERE id_bancos=$this->id_bancos_  and ((band = 24) or (band = 79) or (band = 13)) and neg_pos = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->negg = array();
     if ($this->id_bancos_ != "")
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
                      $this->negg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->negg = false;
          $this->negg_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$nega = (!empty($this->negg )) ? $this->negg[0][0] : 0 ;

 
      $nm_select = "SELECT COALESCE(sum(ajuste_peso),0) FROM  bancos_detalle WHERE id_bancos=$this->id_bancos_  and ((band = 24) or (band = 79) or (band = 13)) and neg_pos = 2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->poss = array();
     if ($this->id_bancos_ != "")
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
                      $this->poss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->poss = false;
          $this->poss_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$posi =  (!empty($this->poss )) ? $this->poss[0][0] : 0 ;

$dife =  ($valorM - $anti - $cre_uti);
	}else{

 
      $nm_select = "SELECT COALESCE(sum(vlr_abono),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and band = 20"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->deta = array();
     if ($this->id_bancos_ != "")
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
                      $this->deta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->deta = false;
          $this->deta_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$anti = (!empty($this->deta )) ? $this->deta[0][0] : 0 ;

 
      $nm_select = "SELECT COALESCE(sum(vlr_abono),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and band = 34"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->deta_inv = array();
     if ($this->id_bancos_ != "")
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
                      $this->deta_inv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->deta_inv = false;
          $this->deta_inv_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$anti_aju = (!empty($this->deta_inv )) ? $this->deta_inv[0][0] : 0 ;


 
      $nm_select = "SELECT COALESCE(sum(vlr_abono),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and ((band = 7)  or (band = 8) or (band = 21))"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cred = array();
     if ($this->id_bancos_ != "")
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
                      $this->cred[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cred = false;
          $this->cred_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$cre_uti =  (!empty($this->cred )) ? $this->cred[0][0] : 0 ;

 
      $nm_select = "SELECT COALESCE(sum(ajuste_peso),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and (band = 1 or band=86
 or band=103) and neg_pos = 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->negg = array();
     if ($this->id_bancos_ != "")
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
                      $this->negg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->negg = false;
          $this->negg_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$nega = (!empty($this->negg )) ? $this->negg[0][0] : 0 ;

 
      $nm_select = "SELECT COALESCE(sum(ajuste_peso),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and (band = 1 or band=86
 or band=103) and neg_pos = 2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->poss = array();
     if ($this->id_bancos_ != "")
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
                      $this->poss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->poss = false;
          $this->poss_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$posi =  (!empty($this->poss )) ? $this->poss[0][0] : 0 ;

 
      $nm_select = "SELECT COALESCE(sum(vlr_abono),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and band = 64 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->negg = array();
     if ($this->id_bancos_ != "")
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
                      $this->negg[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->negg = false;
          $this->negg_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$ret = (!empty($this->negg )) ? $this->negg[0][0] : 0 ;
	
	
 
      $nm_select = "SELECT COALESCE(sum(vlr_abono),0) FROM bancos_detalle WHERE id_bancos=$this->id_bancos_  and band = 112"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->aliado = array();
     if ($this->id_bancos_ != "")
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
                      $this->aliado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->aliado = false;
          $this->aliado_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$cau_aliado = (!empty($this->aliado )) ? $this->aliado[0][0] : 0 ;	


$dife = $tot_abono - ($valorM + $anti + $cre_uti + $anti_aju + $cau_aliado );
}

     $nm_select ="UPDATE bancos SET tot_retefuente=$tot_retefuente, tot_reteiva=$tot_reteiva, tot_reteica=$tot_reteica, tot_desc=$tot_dscto, tot_abono=$tot_abono, total=$total, tot_saldo=$saldo ,anticipo_auto=$anti, nota_auto = $cre_uti, ajuste_neg = $nega, ajuste_pos = $posi, dife = $dife WHERE id_banco=$this->id_bancos_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_bancos_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

nmgp_Form_Num_Val($tot_retefuente, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($tot_reteiva, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($tot_reteica, '.', ',',  2,  'S',  '1',  '$');	
nmgp_Form_Num_Val($tot_dscto, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($total, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($saldo, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($anti, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($cre_uti, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($nega, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($posi, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($dife, '.', ',',  2,  'S',  '1',  '$');

$this->sc_master_value('tot_retefuente', $tot_retefuente);
$this->sc_master_value('tot_reteiva', $tot_reteiva);
$this->sc_master_value('tot_reteica', $tot_reteica);
$this->sc_master_value('tot_desc', $tot_dscto);
$this->sc_master_value('tot_abono', $tot_abono);
$this->sc_master_value('total', $total);
$this->sc_master_value('tot_saldo', $saldo);
$this->sc_master_value('anticipo_auto', $anti);
$this->sc_master_value('nota_auto', $cre_uti );
$this->sc_master_value('ajuste_neg', $nega );
$this->sc_master_value('ajuste_pos', $posi );
$this->sc_master_value('dife', $dife );
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function verificar_rete()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro']='off';

 
      $nm_select = "select d.tercero,d.num_cheque,(select identificacion from terceros where id=d.tercero) from bancos as d where d.id_banco=$this->id_bancos_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dster = array();
     if ($this->id_bancos_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dster[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dster = false;
          $this->dster_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$idter=$this->dster[0][0];
$tipoter=$this->dster[0][1];
$identipo=$this->dster[0][2];	
switch($tipoter){
	case 19:
		 
      $nm_select = "select impuestos from clientes where identificacion=$identipo limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscuenta = false;
          $this->dscuenta_erro = $this->Db->ErrorMsg();
      } 
; 
		$imp_c=$this->dscuenta[0][0];
		if(!empty ($imp_c)){
			$vector_imp = explode(";", $imp_c);
			$array1 = array("3", "4", "5","6");
			$result = array_diff($array1, $vector_imp);
			for($i=0;$i<3;$i++){
				$dato=$result[$i];
				switch($dato){
					case 3:
						$this->sc_field_readonly("vlr_reteiva_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
						break;
					case 4:
						$this->sc_field_readonly("vlr_retefuente_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
						break;
					case 5:
						$this->sc_field_readonly("vlr_reteica_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
						break;
					case 6:
						$this->sc_field_readonly("retegarantia_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
						break;
				}
			}
		}
		else{
			$this->sc_field_readonly("vlr_reteiva_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
			$this->sc_field_readonly("vlr_retefuente_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
			$this->sc_field_readonly("vlr_reteica_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
			$this->sc_field_readonly("retegarantia_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		}	
		break;
	case 95:
		 
      $nm_select = "select impuestos from proveedores where identificacion=$identipo limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscuenta = false;
          $this->dscuenta_erro = $this->Db->ErrorMsg();
      } 
; 
		$imp_c=$this->dscuenta[0][0];
		if(!empty ($imp_c)){
			$vector_imp = explode(";", $imp_c);
			$array1 = array("3", "4", "5");
			$result = array_diff($array1, $vector_imp);
			for($i=0;$i<3;$i++){
				$dato=$result[$i];
				switch($dato){
					case 3:
						$this->sc_field_readonly("vlr_reteiva_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
						break;
					case 4:
						$this->sc_field_readonly("vlr_retefuente_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
						break;
					case 5:
						$this->sc_field_readonly("vlr_reteica_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
						break;
				}
			}
		}
		else{
			$this->sc_field_readonly("vlr_reteiva_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
			$this->sc_field_readonly("vlr_retefuente_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
			$this->sc_field_readonly("vlr_reteica_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		}
		break;
}



 
      $nm_select = "SELECT estado FROM bancos WHERE id_banco=$this->id_bancos_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->estado_banco = array();
     if ($this->id_bancos_ != "")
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
                      $this->estado_banco[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->estado_banco = false;
          $this->estado_banco_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty($this->estado_banco )){
	if($this->estado_banco[0][0] == 2 or $this->estado_banco[0][0] == 3 ){
		$this->sc_field_readonly("vlr_retefuente_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("vlr_reteiva_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("vlr_reteica_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("vlr_dscto_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("vlr_abono_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("ajuste_peso_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("neg_pos_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("tipo_rete_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("retegarantia_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
	}
}
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function vlr_abono__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_band_ = $this->band_;
$original_documento_ = $this->documento_;
$original_id_bancos_ = $this->id_bancos_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_retegarantia_ = $this->retegarantia_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_banco_det_ = $this->id_banco_det_;

if($this->band_ ==1){
 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT subtotal, str_replace (convert(char(10),date(fecha_fact),102), '.', '-') + ' ' + convert(char(8),date(fecha_fact),20) as 0, pronto_pago, valor_iva, reteiva, reteica, retefuente FROM factura_caja WHERE id_t=$this->documento_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT subtotal, convert(char(19),date(fecha_fact),121) as 0, pronto_pago, valor_iva, reteiva, reteica, retefuente FROM factura_caja WHERE id_t=$this->documento_ "; 
      }
      else
      { 
          $nm_select = "SELECT subtotal,date(fecha_fact),pronto_pago,valor_iva, reteiva, reteica, retefuente  FROM factura_caja WHERE id_t=$this->documento_  "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_total = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_total = false;
          $this->ds_total_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(empty($this->ds_total )){
	$valor_neto = 0;
	$_valoriva = 0;
	$lista_pp ='';
	$_reteiva=0;
	$_reteica=0;
	$_retefuente=0;
}else{
	$valor_neto = $this->ds_total[0][0];
	$_valoriva =$this->ds_total[0][3];
	$lista_pp =$this->ds_total[0][2];
	$_reteiva=$this->ds_total[0][4];
	$_reteica=$this->ds_total[0][5];
	$_retefuente=$this->ds_total[0][6];
}
if(!empty($lista_pp)){
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),b.fecha_cheque,102), '.', '-') + ' ' + convert(char(8),b.fecha_cheque,20) FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(19),b.fecha_cheque,121) FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      else
      { 
          $nm_select = "SELECT b.fecha_cheque FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
     if ($this->id_bancos_ != "")
     { 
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
     } 
;
	$fec_ingreso=$this->dsc[0][0];

	 
      $nm_select = "select sum(f.ds) from (select COALESCE(sum(p.vlr_abono)+ sum(p.vlr_retefuente)+sum(p.vlr_reteiva)+sum(p.vlr_reteica)+sum(p.retegarantia),0) as ds from bancos_detalle as p where p.band = 1 and 				p.documento=$this->documento_  and (select e.estado from bancos as e where e.id_banco=p.id_bancos)=2
		union
		select COALESCE(sum(k.vlr_abono)+sum(k.vlr_retefuente)+sum(k.vlr_reteiva)+sum(k.vlr_reteica),0) as ds from io_caja_detalle as k where k.band=1 and k.documento=$this->documento_ 
		and (select c.estado from io_caja as c where c.id_caja=k.id_caja )=2) as f"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssc1 = array();
     if ($this->documento_ != "" && $this->documento_ != "")
     { 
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
     } 
;
		$abono_realizado=$this->dssc1[0][0];
	 
      $nm_select = "select COALESCE(sum(subtotal)), COALESCE(sum(d.iva)), COALESCE(sum(d.reteica)), 									COALESCE(sum(d.reteiva)),COALESCE(sum(d.retefuente)) from devolucion_venta as d where d.factura=$this->documento_  
		and d.estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
     if ($this->documento_ != "")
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
     } 
;
	$dev_sub=$this->dsv[0][0];
	$dev_iva=$this->dsv[0][1];
	$dev_reteica=$this->dsv[0][2];
	$dev_reteiva=$this->dsv[0][3];
	$dev_retefuente=$this->dsv[0][4];

	$dias_hoy = $this->nm_data->Dif_Datas($fec_ingreso, 'aaaa-mm-dd', $this->ds_total[0][1], 'aaaa-mm-dd');
	$lista_pp = explode(",", $lista_pp);

	$contardpp=count($lista_pp);
	for($i=0;$i<$contardpp;$i++){
		$pos = strpos($lista_pp[$i], 'd');
		$rest = substr($lista_pp[$i],0, $pos); 
		$dias_plazo=$rest;
		if($dias_hoy<=$dias_plazo){
			$pos1 = strpos($lista_pp[$i], 'p');
			$rest1 = substr($lista_pp[$i], $pos+1, $pos1-($pos+1)); 
			$porcentajedpp=$rest1;
			$i=$contardpp;
		}else{
			$porcentajedpp=0;
		}
	}
	$porce = (double)$porcentajedpp * 0.01;
	$valor_porcen = round($porce * ($valor_neto-$dev_sub));
	if(($this->vlr_abono_ +$valor_porcen+$abono_realizado+$this->vlr_retefuente_ +$this->vlr_reteiva_ +$this->vlr_reteica_ +$this->retegarantia_ +$dev_sub+$dev_iva
		-$dev_reteica-$dev_reteiva-$dev_retefuente) <> ($valor_neto-$_reteica-$_reteiva-$_retefuente+$_valoriva)){
		$this->vlr_dscto_ = 0;
	}else{
		$this->vlr_dscto_  = $valor_porcen;
	}
}
}
$this->operar_factura();
$this->totalizar();


$modificado_band_ = $this->band_;
$modificado_documento_ = $this->documento_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('band_', 'documento_', 'id_bancos_', 'vlr_abono_', 'vlr_retefuente_', 'vlr_reteiva_', 'vlr_reteica_', 'retegarantia_', 'vlr_dscto_', 'tipo_rete_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_band_ !== $modificado_band_ || isset($this->nmgp_cmp_readonly['band_']) || (isset($bFlagRead_band_) && $bFlagRead_band_))
{
    $this->nmgp_refresh_fields[] = 'band_';
    $this->NM_ajax_changed['band_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_documento_ !== $modificado_documento_ || isset($this->nmgp_cmp_readonly['documento_']) || (isset($bFlagRead_documento_) && $bFlagRead_documento_))
{
    $this->nmgp_refresh_fields[] = 'documento_';
    $this->NM_ajax_changed['documento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'vlr';
form_bancos_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function vlr_abono__onFocus()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_vlr_abono_ = $this->vlr_abono_;
$original_saldo_pendiente_ = $this->saldo_pendiente_;
$original_intereses_ = $this->intereses_;
$original_mora_ = $this->mora_;
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro']='off';

$this->vlr_abono_ =$this->saldo_pendiente_ +$this->intereses_ +$this->mora_ ;
$this->operar_factura();
$this->totalizar();


$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_saldo_pendiente_ = $this->saldo_pendiente_;
$modificado_intereses_ = $this->intereses_;
$modificado_mora_ = $this->mora_;
$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('vlr_abono_', 'saldo_pendiente_', 'intereses_', 'mora_', 'vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_reteica_', 'vlr_dscto_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_saldo_pendiente_ !== $modificado_saldo_pendiente_ || isset($this->nmgp_cmp_readonly['saldo_pendiente_']) || (isset($bFlagRead_saldo_pendiente_) && $bFlagRead_saldo_pendiente_))
{
    $this->nmgp_refresh_fields[] = 'saldo_pendiente_';
    $this->NM_ajax_changed['saldo_pendiente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_intereses_ !== $modificado_intereses_ || isset($this->nmgp_cmp_readonly['intereses_']) || (isset($bFlagRead_intereses_) && $bFlagRead_intereses_))
{
    $this->nmgp_refresh_fields[] = 'intereses_';
    $this->NM_ajax_changed['intereses_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'vlr';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function vlr_dscto__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_band_ = $this->band_;
$original_id_bancos_ = $this->id_bancos_;
$original_documento_ = $this->documento_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_retegarantia_ = $this->retegarantia_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_banco_det_ = $this->id_banco_det_;

if($this->band_ ==1){
 
      $nm_select = "SELECT identificacion FROM terceros WHERE id=(SELECT tercero FROM bancos WHERE id_banco=$this->id_bancos_ )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_idter = array();
     if ($this->id_bancos_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_idter[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_idter = false;
          $this->ds_idter_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$terceros = $this->ds_idter[0][0];

 
      $nm_select = "SELECT dscto_pago,new_dsctopp FROM clientes WHERE identificacion=$terceros limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscto_valido = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dscto_valido[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscto_valido = false;
          $this->dscto_valido_erro = $this->Db->ErrorMsg();
      } 
;
if($this->dscto_valido[0][0] >0 or $this->dscto_valido[0][1] != ''){
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT subtotal, str_replace (convert(char(10),date(fecha_fact),102), '.', '-') + ' ' + convert(char(8),date(fecha_fact),20) as 0, pronto_pago, valor_iva, reteiva, reteica, retefuente FROM factura_caja WHERE id_t=$this->documento_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT subtotal, convert(char(19),date(fecha_fact),121) as 0, pronto_pago, valor_iva, reteiva, reteica, retefuente FROM factura_caja WHERE id_t=$this->documento_ "; 
      }
      else
      { 
          $nm_select = "SELECT subtotal,date(fecha_fact),pronto_pago,valor_iva, reteiva, reteica, retefuente FROM factura_caja WHERE id_t=$this->documento_  "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_total = array();
     if ($this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[3] = str_replace(',', '.', $SCrx->fields[3]);
                 $SCrx->fields[4] = str_replace(',', '.', $SCrx->fields[4]);
                 $SCrx->fields[5] = str_replace(',', '.', $SCrx->fields[5]);
                 $SCrx->fields[6] = str_replace(',', '.', $SCrx->fields[6]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[3] = (strpos(strtolower($SCrx->fields[3]), "e")) ? (float)$SCrx->fields[3] : $SCrx->fields[3];
                 $SCrx->fields[3] = (string)$SCrx->fields[3];
                 $SCrx->fields[4] = (strpos(strtolower($SCrx->fields[4]), "e")) ? (float)$SCrx->fields[4] : $SCrx->fields[4];
                 $SCrx->fields[4] = (string)$SCrx->fields[4];
                 $SCrx->fields[5] = (strpos(strtolower($SCrx->fields[5]), "e")) ? (float)$SCrx->fields[5] : $SCrx->fields[5];
                 $SCrx->fields[5] = (string)$SCrx->fields[5];
                 $SCrx->fields[6] = (strpos(strtolower($SCrx->fields[6]), "e")) ? (float)$SCrx->fields[6] : $SCrx->fields[6];
                 $SCrx->fields[6] = (string)$SCrx->fields[6];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_total[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_total = false;
          $this->ds_total_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	if(empty($this->ds_total )){
		$valor_neto = 0;
		$_valoriva =0;
		$lista_pp ='';
		$_reteiva=0;
		$_reteica=0;
		$_retefuente=0;
	}else{
		$valor_neto = $this->ds_total[0][0];
		$_valoriva =$this->ds_total[0][3];
		$lista_pp =$this->ds_total[0][2];
		$_reteiva=$this->ds_total[0][4];
		$_reteica=$this->ds_total[0][5];
		$_retefuente=$this->ds_total[0][6];
	}
	 
      $nm_select = "select sum(f.ds) from (select COALESCE(sum(vlr_dscto),0) as ds from bancos_detalle where band = 1 and 				documento=$this->documento_  and (select estado from bancos where id_banco=id_bancos)=2
		union
		select COALESCE(sum(k.vlr_dscto),0) as ds from io_caja_detalle as k where k.band=1 and k.documento=$this->documento_ 
		and (select c.estado from io_caja as c where c.id_caja=k.id_caja )=2) as f"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssc = array();
     if ($this->documento_ != "" && $this->documento_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dssc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssc = false;
          $this->dssc_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$desct_realizado=$this->dssc[0][0];
	if($this->dscto_valido[0][0] >0 ){
		$porce = (double)$this->dscto_valido[0][0] * 0.01;
		$valor_porcen = ($porce * $valor_neto)-$desct_realizado;
	}else{
		if(!empty($lista_pp)){
			 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),b.fecha_cheque,102), '.', '-') + ' ' + convert(char(8),b.fecha_cheque,20) FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(19),b.fecha_cheque,121) FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      else
      { 
          $nm_select = "SELECT b.fecha_cheque FROM bancos as b WHERE b.id_banco=$this->id_bancos_ "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
     if ($this->id_bancos_ != "")
     { 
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
     } 
;
			$fec_ingreso=$this->dsc[0][0];
			 
      $nm_select = "select sum(f.ds) from (select COALESCE(sum(p.vlr_abono)+ sum(p.vlr_retefuente)+sum(p.vlr_reteiva)+sum(p.vlr_reteica)+sum(p.retegarantia),0) as ds from bancos_detalle as p where p.band = 1 and 				p.documento=$this->documento_  and (select e.estado from bancos as e where e.id_banco=p.id_bancos)=2
		union
		select COALESCE(sum(k.vlr_abono)+sum(k.vlr_retefuente)+sum(k.vlr_reteiva)+sum(k.vlr_reteica),0) as ds from io_caja_detalle as k where k.band=1 and k.documento=$this->documento_ 
		and (select c.estado from io_caja as c where c.id_caja=k.id_caja )=2) as f"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssc1 = array();
     if ($this->documento_ != "" && $this->documento_ != "")
     { 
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
     } 
;
		$abono_realizado=$this->dssc1[0][0];
		 
      $nm_select = "select COALESCE(sum(subtotal)), COALESCE(sum(d.iva)), COALESCE(sum(d.reteica)), 									COALESCE(sum(d.reteiva)),COALESCE(sum(d.retefuente)) from devolucion_venta as d where d.factura=$this->documento_  
		and d.estado=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
     if ($this->documento_ != "")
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
     } 
;
		$dev_sub=$this->dsv[0][0];
		$dev_iva=$this->dsv[0][1];
		$dev_reteica=$this->dsv[0][2];
		$dev_reteiva=$this->dsv[0][3];
		$dev_retefuente=$this->dsv[0][4];
			
			$dias_hoy = $this->nm_data->Dif_Datas($fec_ingreso, 'aaaa-mm-dd', $this->ds_total[0][1], 'aaaa-mm-dd');

			$lista_pp = explode(",", $lista_pp);

			$contardpp=count($lista_pp);
			for($i=0;$i<$contardpp;$i++){
				$pos = strpos($lista_pp[$i], 'd');
				$rest = substr($lista_pp[$i],0, $pos); 
				$dias_plazo=$rest;
				if($dias_hoy<=$dias_plazo){
					$pos1 = strpos($lista_pp[$i], 'p');
					$rest1 = substr($lista_pp[$i], $pos+1, $pos1-($pos+1)); 
					$porcentajedpp=$rest1;
					$i=$contardpp;
				}else{
					$porcentajedpp=0;
				}
			}
			$porce = (double)$porcentajedpp * 0.01;
			$valor_porcen = round($porce * ($valor_neto-$dev_sub));
			if(($this->vlr_abono_ +$this->vlr_dscto_ +$abono_realizado+$this->vlr_retefuente_ +$this->vlr_reteiva_ +$this->vlr_reteica_ +$this->retegarantia_ +$dev_sub+$dev_iva-$dev_reteica-$dev_reteiva-$dev_retefuente) <> ($valor_neto-$_reteica-$_reteiva-$_retefuente+$_valoriva)){
				$valor_porcen = 0;
			}
		}
	}
	if($this->vlr_dscto_  > $valor_porcen){
		$this->vlr_dscto_  = 0;
		$this->sc_ajax_message("EL VALOR DEL DESCUENTO SUPERA AL VALOR PERMITIDO. VALOR PERMITIDO: $".$valor_porcen,"ADVERTENCIA");
		
	}else{
		$this->operar_factura();
		$this->totalizar();
	}
	}else{
	$this->vlr_dscto_  = 0;
	$this->sc_ajax_message("No existen descuentos","ADVERTENCIA");
	}
}else{
	$this->vlr_dscto_  = 0;
	$this->sc_ajax_message("No existen descuentos","ADVERTENCIA");
}


$modificado_band_ = $this->band_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_documento_ = $this->documento_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('band_', 'id_bancos_', 'documento_', 'vlr_abono_', 'vlr_dscto_', 'vlr_retefuente_', 'vlr_reteiva_', 'vlr_reteica_', 'retegarantia_', 'tipo_rete_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_band_ !== $modificado_band_ || isset($this->nmgp_cmp_readonly['band_']) || (isset($bFlagRead_band_) && $bFlagRead_band_))
{
    $this->nmgp_refresh_fields[] = 'band_';
    $this->NM_ajax_changed['band_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_documento_ !== $modificado_documento_ || isset($this->nmgp_cmp_readonly['documento_']) || (isset($bFlagRead_documento_) && $bFlagRead_documento_))
{
    $this->nmgp_refresh_fields[] = 'documento_';
    $this->NM_ajax_changed['documento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'vlr';
form_bancos_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function vlr_retefuente__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

if($this->vlr_retefuente_  >0 and $this->tipo_rete_ ==0){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "DEBE ESCOGER EL TIPO DE RETENCION A APLICAR";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_bancos_detalle' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "DEBE ESCOGER EL TIPO DE RETENCION A APLICAR";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
        form_bancos_detalle_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tip_pago_'] =  $this->tip_pago_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['doc_'] =  $this->doc_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['fecha_vence_'] =  $this->fecha_vence_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['saldo_pendiente_'] =  $this->saldo_pendiente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['intereses_'] =  $this->intereses_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['mora_'] =  $this->mora_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['tipo_rete_'] =  $this->tipo_rete_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_retefuente_'] =  $this->vlr_retefuente_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteiva_'] =  $this->vlr_reteiva_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_reteica_'] =  $this->vlr_reteica_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['retegarantia_'] =  $this->retegarantia_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_abono_'] =  $this->vlr_abono_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_dscto_'] =  $this->vlr_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['concepto_dscto_'] =  $this->concepto_dscto_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['ajuste_peso_'] =  $this->ajuste_peso_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['neg_pos_'] =  $this->neg_pos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['vlr_total_'] =  $this->vlr_total_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['band_'] =  $this->band_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_bancos_'] =  $this->id_bancos_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['id_banco_det_'] =  $this->id_banco_det_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['documento_'] =  $this->documento_; 
             $this->form_vert_form_bancos_detalle[$sc_seq_vert]['perdidadpp_'] =  $this->perdidadpp_; 
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
$this->operar_factura();
$this->totalizar();


$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_reteica_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'vlr';
form_bancos_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function vlr_reteica__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_documento_ = $this->documento_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$this->operar_factura();
$this->totalizar();


$modificado_documento_ = $this->documento_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('documento_', 'vlr_reteica_', 'vlr_retefuente_', 'tipo_rete_', 'vlr_reteiva_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_documento_ !== $modificado_documento_ || isset($this->nmgp_cmp_readonly['documento_']) || (isset($bFlagRead_documento_) && $bFlagRead_documento_))
{
    $this->nmgp_refresh_fields[] = 'documento_';
    $this->NM_ajax_changed['documento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'vlr';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
}
function vlr_reteiva__onChange()
{
$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'on';
  
$original_documento_ = $this->documento_;
$original_vlr_reteiva_ = $this->vlr_reteiva_;
$original_vlr_retefuente_ = $this->vlr_retefuente_;
$original_tipo_rete_ = $this->tipo_rete_;
$original_vlr_reteica_ = $this->vlr_reteica_;
$original_vlr_dscto_ = $this->vlr_dscto_;
$original_vlr_abono_ = $this->vlr_abono_;
$original_retegarantia_ = $this->retegarantia_;
$original_neg_pos_ = $this->neg_pos_;
$original_ajuste_peso_ = $this->ajuste_peso_;
$original_vlr_total_ = $this->vlr_total_;
$original_tip_pago_ = $this->tip_pago_;
$original_mora_ = $this->mora_;
$original_id_bancos_ = $this->id_bancos_;
$original_id_banco_det_ = $this->id_banco_det_;

$this->operar_factura();
$this->totalizar();


$modificado_documento_ = $this->documento_;
$modificado_vlr_reteiva_ = $this->vlr_reteiva_;
$modificado_vlr_retefuente_ = $this->vlr_retefuente_;
$modificado_tipo_rete_ = $this->tipo_rete_;
$modificado_vlr_reteica_ = $this->vlr_reteica_;
$modificado_vlr_dscto_ = $this->vlr_dscto_;
$modificado_vlr_abono_ = $this->vlr_abono_;
$modificado_retegarantia_ = $this->retegarantia_;
$modificado_neg_pos_ = $this->neg_pos_;
$modificado_ajuste_peso_ = $this->ajuste_peso_;
$modificado_vlr_total_ = $this->vlr_total_;
$modificado_tip_pago_ = $this->tip_pago_;
$modificado_mora_ = $this->mora_;
$modificado_id_bancos_ = $this->id_bancos_;
$modificado_id_banco_det_ = $this->id_banco_det_;
$this->nm_formatar_campos('documento_', 'vlr_reteiva_', 'vlr_retefuente_', 'tipo_rete_', 'vlr_reteica_', 'vlr_dscto_', 'vlr_abono_', 'retegarantia_', 'neg_pos_', 'ajuste_peso_', 'vlr_total_', 'tip_pago_', 'mora_', 'id_bancos_', 'id_banco_det_');
$this->nmgp_refresh_fields = array();
if ($original_documento_ !== $modificado_documento_ || isset($this->nmgp_cmp_readonly['documento_']) || (isset($bFlagRead_documento_) && $bFlagRead_documento_))
{
    $this->nmgp_refresh_fields[] = 'documento_';
    $this->NM_ajax_changed['documento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteiva_ !== $modificado_vlr_reteiva_ || isset($this->nmgp_cmp_readonly['vlr_reteiva_']) || (isset($bFlagRead_vlr_reteiva_) && $bFlagRead_vlr_reteiva_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteiva_';
    $this->NM_ajax_changed['vlr_reteiva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_retefuente_ !== $modificado_vlr_retefuente_ || isset($this->nmgp_cmp_readonly['vlr_retefuente_']) || (isset($bFlagRead_vlr_retefuente_) && $bFlagRead_vlr_retefuente_))
{
    $this->nmgp_refresh_fields[] = 'vlr_retefuente_';
    $this->NM_ajax_changed['vlr_retefuente_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_rete_ !== $modificado_tipo_rete_ || isset($this->nmgp_cmp_readonly['tipo_rete_']) || (isset($bFlagRead_tipo_rete_) && $bFlagRead_tipo_rete_))
{
    $this->nmgp_refresh_fields[] = 'tipo_rete_';
    $this->NM_ajax_changed['tipo_rete_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_reteica_ !== $modificado_vlr_reteica_ || isset($this->nmgp_cmp_readonly['vlr_reteica_']) || (isset($bFlagRead_vlr_reteica_) && $bFlagRead_vlr_reteica_))
{
    $this->nmgp_refresh_fields[] = 'vlr_reteica_';
    $this->NM_ajax_changed['vlr_reteica_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_dscto_ !== $modificado_vlr_dscto_ || isset($this->nmgp_cmp_readonly['vlr_dscto_']) || (isset($bFlagRead_vlr_dscto_) && $bFlagRead_vlr_dscto_))
{
    $this->nmgp_refresh_fields[] = 'vlr_dscto_';
    $this->NM_ajax_changed['vlr_dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_abono_ !== $modificado_vlr_abono_ || isset($this->nmgp_cmp_readonly['vlr_abono_']) || (isset($bFlagRead_vlr_abono_) && $bFlagRead_vlr_abono_))
{
    $this->nmgp_refresh_fields[] = 'vlr_abono_';
    $this->NM_ajax_changed['vlr_abono_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_retegarantia_ !== $modificado_retegarantia_ || isset($this->nmgp_cmp_readonly['retegarantia_']) || (isset($bFlagRead_retegarantia_) && $bFlagRead_retegarantia_))
{
    $this->nmgp_refresh_fields[] = 'retegarantia_';
    $this->NM_ajax_changed['retegarantia_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_neg_pos_ !== $modificado_neg_pos_ || isset($this->nmgp_cmp_readonly['neg_pos_']) || (isset($bFlagRead_neg_pos_) && $bFlagRead_neg_pos_))
{
    $this->nmgp_refresh_fields[] = 'neg_pos_';
    $this->NM_ajax_changed['neg_pos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_ajuste_peso_ !== $modificado_ajuste_peso_ || isset($this->nmgp_cmp_readonly['ajuste_peso_']) || (isset($bFlagRead_ajuste_peso_) && $bFlagRead_ajuste_peso_))
{
    $this->nmgp_refresh_fields[] = 'ajuste_peso_';
    $this->NM_ajax_changed['ajuste_peso_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_vlr_total_ !== $modificado_vlr_total_ || isset($this->nmgp_cmp_readonly['vlr_total_']) || (isset($bFlagRead_vlr_total_) && $bFlagRead_vlr_total_))
{
    $this->nmgp_refresh_fields[] = 'vlr_total_';
    $this->NM_ajax_changed['vlr_total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tip_pago_ !== $modificado_tip_pago_ || isset($this->nmgp_cmp_readonly['tip_pago_']) || (isset($bFlagRead_tip_pago_) && $bFlagRead_tip_pago_))
{
    $this->nmgp_refresh_fields[] = 'tip_pago_';
    $this->NM_ajax_changed['tip_pago_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_mora_ !== $modificado_mora_ || isset($this->nmgp_cmp_readonly['mora_']) || (isset($bFlagRead_mora_) && $bFlagRead_mora_))
{
    $this->nmgp_refresh_fields[] = 'mora_';
    $this->NM_ajax_changed['mora_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_bancos_ !== $modificado_id_bancos_ || isset($this->nmgp_cmp_readonly['id_bancos_']) || (isset($bFlagRead_id_bancos_) && $bFlagRead_id_bancos_))
{
    $this->nmgp_refresh_fields[] = 'id_bancos_';
    $this->NM_ajax_changed['id_bancos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_banco_det_ !== $modificado_id_banco_det_ || isset($this->nmgp_cmp_readonly['id_banco_det_']) || (isset($bFlagRead_id_banco_det_) && $bFlagRead_id_banco_det_))
{
    $this->nmgp_refresh_fields[] = 'id_banco_det_';
    $this->NM_ajax_changed['id_banco_det_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'vlr';
form_bancos_detalle_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_bancos_detalle']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_bancos_detalle_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['table_refresh'] = true;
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_banco_det_", "id_bancos_", "documento_", "vlr_retefuente_", "vlr_reteiva_", "vlr_reteica_", "vlr_dscto_", "vlr_abono_", "vlr_total_"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['csrf_token'];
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

   function Form_lookup_tip_pago_()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Cuota Futura?#?0?#?N?@?";
       $nmgp_def_dados .= "Capital?#?1?#?S?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipo_rete_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'] = array(); 
    }

   $old_value_fecha_vence_ = $this->fecha_vence_;
   $old_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $old_value_intereses_ = $this->intereses_;
   $old_value_mora_ = $this->mora_;
   $old_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $old_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $old_value_vlr_reteica_ = $this->vlr_reteica_;
   $old_value_retegarantia_ = $this->retegarantia_;
   $old_value_vlr_abono_ = $this->vlr_abono_;
   $old_value_vlr_dscto_ = $this->vlr_dscto_;
   $old_value_ajuste_peso_ = $this->ajuste_peso_;
   $old_value_vlr_total_ = $this->vlr_total_;
   $old_value_band_ = $this->band_;
   $old_value_id_bancos_ = $this->id_bancos_;
   $old_value_id_banco_det_ = $this->id_banco_det_;
   $old_value_documento_ = $this->documento_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_vence_ = $this->fecha_vence_;
   $unformatted_value_saldo_pendiente_ = $this->saldo_pendiente_;
   $unformatted_value_intereses_ = $this->intereses_;
   $unformatted_value_mora_ = $this->mora_;
   $unformatted_value_vlr_retefuente_ = $this->vlr_retefuente_;
   $unformatted_value_vlr_reteiva_ = $this->vlr_reteiva_;
   $unformatted_value_vlr_reteica_ = $this->vlr_reteica_;
   $unformatted_value_retegarantia_ = $this->retegarantia_;
   $unformatted_value_vlr_abono_ = $this->vlr_abono_;
   $unformatted_value_vlr_dscto_ = $this->vlr_dscto_;
   $unformatted_value_ajuste_peso_ = $this->ajuste_peso_;
   $unformatted_value_vlr_total_ = $this->vlr_total_;
   $unformatted_value_band_ = $this->band_;
   $unformatted_value_id_bancos_ = $this->id_bancos_;
   $unformatted_value_id_banco_det_ = $this->id_banco_det_;
   $unformatted_value_documento_ = $this->documento_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }

   $this->fecha_vence_ = $old_value_fecha_vence_;
   $this->saldo_pendiente_ = $old_value_saldo_pendiente_;
   $this->intereses_ = $old_value_intereses_;
   $this->mora_ = $old_value_mora_;
   $this->vlr_retefuente_ = $old_value_vlr_retefuente_;
   $this->vlr_reteiva_ = $old_value_vlr_reteiva_;
   $this->vlr_reteica_ = $old_value_vlr_reteica_;
   $this->retegarantia_ = $old_value_retegarantia_;
   $this->vlr_abono_ = $old_value_vlr_abono_;
   $this->vlr_dscto_ = $old_value_vlr_dscto_;
   $this->ajuste_peso_ = $old_value_ajuste_peso_;
   $this->vlr_total_ = $old_value_vlr_total_;
   $this->band_ = $old_value_band_;
   $this->id_bancos_ = $old_value_id_bancos_;
   $this->id_banco_det_ = $old_value_id_banco_det_;
   $this->documento_ = $old_value_documento_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['Lookup_tipo_rete_'][] = $rs->fields[0];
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
   function Form_lookup_neg_pos_()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "(-)?#?1?#?N?@?";
       $nmgp_def_dados .= "(+)?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_bancos_detalle_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_banco_det", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "id_bancos", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "documento", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "vlr_retefuente", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "vlr_reteiva", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "vlr_reteica", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "vlr_dscto", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "vlr_abono", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "vlr_total", $arg_search, str_replace(",", ".", $data_search));
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_bancos_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['total'] = $qt_geral_reg_form_bancos_detalle;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_bancos_detalle_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_bancos_detalle_pack_ajax_response();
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
      $nm_numeric[] = "id_banco_det";$nm_numeric[] = "id_bancos";$nm_numeric[] = "documento";$nm_numeric[] = "vlr_retefuente";$nm_numeric[] = "vlr_reteiva";$nm_numeric[] = "vlr_reteica";$nm_numeric[] = "vlr_dscto";$nm_numeric[] = "vlr_abono";$nm_numeric[] = "vlr_total";$nm_numeric[] = "saldo_pendiente";$nm_numeric[] = "band";$nm_numeric[] = "ajuste_peso";$nm_numeric[] = "neg_pos";$nm_numeric[] = "tipo_rete";$nm_numeric[] = "retegarantia";$nm_numeric[] = "perdidadpp";$nm_numeric[] = "tip_pago";$nm_numeric[] = "intereses";$nm_numeric[] = "mora";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['decimal_db'] == ".")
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
      $Nm_datas[''] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['SC_sep_date1'];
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
       $nmgp_saida_form = "form_bancos_detalle_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_bancos_detalle_fim.php";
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
       form_bancos_detalle_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue']);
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_detalle']['masterValue'] = $this->NM_ajax_info['masterValue'];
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
    function sc_field_readonly($sField, $sStatus, $iSeq = '')
    {
        if ('on' != $sStatus && 'off' != $sStatus)
        {
            return;
        }

        $sFieldDateTime = '';

        $sFlagVar        = 'bFlagRead_' . $sField;
        $this->$sFlagVar = 'on' == $sStatus;

        if (isset($this->nmgp_refresh_row))
        {
            $iSeq = $this->nmgp_refresh_row;
        }

        $this->nmgp_cmp_readonly[$sField]                = $sStatus;
        $this->NM_ajax_info['readOnly'][$sField . $iSeq] = $sStatus;
        if ('' != $sFieldDateTime)
        {
            $this->NM_ajax_info['readOnly'][$sFieldDateTime . $iSeq] = $sStatus;
        }
    } // sc_field_readonly
}
?>

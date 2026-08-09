<?php
//
class form_detalle_servicio_tmovimiento_apl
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
   var $id_master_;
   var $servicio_art_;
   var $servicio_art__1;
   var $cuenta_contable_;
   var $tipo_cuenta_asiento_;
   var $tipo_retencion_;
   var $cuenta_nif_deb_;
   var $cuenta_nif_cre_;
   var $cuenta_trib_deb_;
   var $cuenta_trib_cre_;
   var $porcentaje_;
   var $new_;
   var $new1_;
   var $new2_;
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
   var $sc_max_reg = 50; 
   var $sc_max_reg_incl = 10; 
   var $form_vert_form_detalle_servicio_tmovimiento = array();
   var $form_paginacao = 'parcial';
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
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['cuenta_contable_']))
          {
              $this->cuenta_contable_ = $this->NM_ajax_info['param']['cuenta_contable_'];
          }
          if (isset($this->NM_ajax_info['param']['cuenta_nif_cre_']))
          {
              $this->cuenta_nif_cre_ = $this->NM_ajax_info['param']['cuenta_nif_cre_'];
          }
          if (isset($this->NM_ajax_info['param']['cuenta_nif_deb_']))
          {
              $this->cuenta_nif_deb_ = $this->NM_ajax_info['param']['cuenta_nif_deb_'];
          }
          if (isset($this->NM_ajax_info['param']['cuenta_trib_cre_']))
          {
              $this->cuenta_trib_cre_ = $this->NM_ajax_info['param']['cuenta_trib_cre_'];
          }
          if (isset($this->NM_ajax_info['param']['cuenta_trib_deb_']))
          {
              $this->cuenta_trib_deb_ = $this->NM_ajax_info['param']['cuenta_trib_deb_'];
          }
          if (isset($this->NM_ajax_info['param']['id_']))
          {
              $this->id_ = $this->NM_ajax_info['param']['id_'];
          }
          if (isset($this->NM_ajax_info['param']['id_master_']))
          {
              $this->id_master_ = $this->NM_ajax_info['param']['id_master_'];
          }
          if (isset($this->NM_ajax_info['param']['new1_']))
          {
              $this->new1_ = $this->NM_ajax_info['param']['new1_'];
          }
          if (isset($this->NM_ajax_info['param']['new2_']))
          {
              $this->new2_ = $this->NM_ajax_info['param']['new2_'];
          }
          if (isset($this->NM_ajax_info['param']['new_']))
          {
              $this->new_ = $this->NM_ajax_info['param']['new_'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_row']))
          {
              $this->nmgp_refresh_row = $this->NM_ajax_info['param']['nmgp_refresh_row'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['porcentaje_']))
          {
              $this->porcentaje_ = $this->NM_ajax_info['param']['porcentaje_'];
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
          if (isset($this->NM_ajax_info['param']['servicio_art_']))
          {
              $this->servicio_art_ = $this->NM_ajax_info['param']['servicio_art_'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_cuenta_asiento_']))
          {
              $this->tipo_cuenta_asiento_ = $this->NM_ajax_info['param']['tipo_cuenta_asiento_'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_retencion_']))
          {
              $this->tipo_retencion_ = $this->NM_ajax_info['param']['tipo_retencion_'];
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
      $this->sc_conv_var['id_master'] = "id_master_";
      $this->sc_conv_var['servicio_art'] = "servicio_art_";
      $this->sc_conv_var['cuenta_contable'] = "cuenta_contable_";
      $this->sc_conv_var['tipo_cuenta_asiento'] = "tipo_cuenta_asiento_";
      $this->sc_conv_var['tipo_retencion'] = "tipo_retencion_";
      $this->sc_conv_var['cuenta_nif_deb'] = "cuenta_nif_deb_";
      $this->sc_conv_var['cuenta_nif_cre'] = "cuenta_nif_cre_";
      $this->sc_conv_var['cuenta_trib_deb'] = "cuenta_trib_deb_";
      $this->sc_conv_var['cuenta_trib_cre'] = "cuenta_trib_cre_";
      $this->sc_conv_var['porcentaje'] = "porcentaje_";
      $this->sc_conv_var['new'] = "new_";
      $this->sc_conv_var['new1'] = "new1_";
      $this->sc_conv_var['new2'] = "new2_";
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
      if (isset($this->tip_puc) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['tip_puc'] = $this->tip_puc;
      }
      if (isset($this->tip_niif) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['tip_niif'] = $this->tip_niif;
      }
      if (isset($_POST["tip_puc"]) && isset($this->tip_puc)) 
      {
          $_SESSION['tip_puc'] = $this->tip_puc;
      }
      if (isset($_POST["tip_niif"]) && isset($this->tip_niif)) 
      {
          $_SESSION['tip_niif'] = $this->tip_niif;
      }
      if (isset($_GET["tip_puc"]) && isset($this->tip_puc)) 
      {
          $_SESSION['tip_puc'] = $this->tip_puc;
      }
      if (isset($_GET["tip_niif"]) && isset($this->tip_niif)) 
      {
          $_SESSION['tip_niif'] = $this->tip_niif;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['embutida_parms']);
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
                 nm_limpa_str_form_detalle_servicio_tmovimiento($cadapar[1]);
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
          if (isset($this->tip_puc)) 
          {
              $_SESSION['tip_puc'] = $this->tip_puc;
          }
          if (isset($this->tip_niif)) 
          {
              $_SESSION['tip_niif'] = $this->tip_niif;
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
              $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->tip_puc)) 
          {
              $_SESSION['tip_puc'] = $this->tip_puc;
          }
          if (isset($this->tip_niif)) 
          {
              $_SESSION['tip_niif'] = $this->tip_niif;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_detalle_servicio_tmovimiento_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['initialize'];
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_detalle_servicio_tmovimiento']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_detalle_servicio_tmovimiento']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_detalle_servicio_tmovimiento'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_detalle_servicio_tmovimiento']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_detalle_servicio_tmovimiento']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_detalle_servicio_tmovimiento') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_detalle_servicio_tmovimiento']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - detalle_tcuenta_tmovimiento";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_detalle_servicio_tmovimiento")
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



      $_SESSION['scriptcase']['error_icon']['form_detalle_servicio_tmovimiento']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_detalle_servicio_tmovimiento'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['qsearch'] = "on";
      $this->nmgp_botoes['new']  = "off";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['insert'] = "off";
      $this->nmgp_botoes['update'] = "on";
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
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      }
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_detalle_servicio_tmovimiento']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_detalle_servicio_tmovimiento'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_detalle_servicio_tmovimiento'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_detalle_servicio_tmovimiento", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_detalle_servicio_tmovimiento_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_detalle_servicio_tmovimiento_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_detalle_servicio_tmovimiento/form_detalle_servicio_tmovimiento_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_detalle_servicio_tmovimiento_erro.class.php"); 
      }
      $this->Erro      = new form_detalle_servicio_tmovimiento_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao']))
         { 
             if ($this->id_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['final'];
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
      $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php




$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off'; 
      }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_master_
      $this->field_config['id_master_']               = array();
      $this->field_config['id_master_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_master_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_master_']['symbol_dec'] = '';
      $this->field_config['id_master_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_master_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cuenta_contable_
      $this->field_config['cuenta_contable_']               = array();
      $this->field_config['cuenta_contable_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cuenta_contable_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cuenta_contable_']['symbol_dec'] = '';
      $this->field_config['cuenta_contable_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cuenta_contable_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cuenta_nif_deb_
      $this->field_config['cuenta_nif_deb_']               = array();
      $this->field_config['cuenta_nif_deb_']['symbol_grp'] = '';
      $this->field_config['cuenta_nif_deb_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cuenta_nif_deb_']['symbol_dec'] = '';
      $this->field_config['cuenta_nif_deb_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cuenta_nif_deb_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cuenta_nif_cre_
      $this->field_config['cuenta_nif_cre_']               = array();
      $this->field_config['cuenta_nif_cre_']['symbol_grp'] = '';
      $this->field_config['cuenta_nif_cre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cuenta_nif_cre_']['symbol_dec'] = '';
      $this->field_config['cuenta_nif_cre_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cuenta_nif_cre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cuenta_trib_deb_
      $this->field_config['cuenta_trib_deb_']               = array();
      $this->field_config['cuenta_trib_deb_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cuenta_trib_deb_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cuenta_trib_deb_']['symbol_dec'] = '';
      $this->field_config['cuenta_trib_deb_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cuenta_trib_deb_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cuenta_trib_cre_
      $this->field_config['cuenta_trib_cre_']               = array();
      $this->field_config['cuenta_trib_cre_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cuenta_trib_cre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cuenta_trib_cre_']['symbol_dec'] = '';
      $this->field_config['cuenta_trib_cre_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cuenta_trib_cre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- porcentaje_
      $this->field_config['porcentaje_']               = array();
      $this->field_config['porcentaje_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['porcentaje_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['porcentaje_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['porcentaje_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['porcentaje_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_
      $this->field_config['id_']               = array();
      $this->field_config['id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_']['symbol_dec'] = '';
      $this->field_config['id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_retencion_
      $this->field_config['tipo_retencion_']               = array();
      $this->field_config['tipo_retencion_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_retencion_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_retencion_']['symbol_dec'] = '';
      $this->field_config['tipo_retencion_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_retencion_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Gera_log_access'] = false;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opc_edit'] = true;  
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
         form_detalle_servicio_tmovimiento_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         form_detalle_servicio_tmovimiento_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->id_master_)) { $this->nm_limpa_alfa($this->id_master_); }
         if (isset($this->servicio_art_)) { $this->nm_limpa_alfa($this->servicio_art_); }
         if (isset($this->cuenta_contable_)) { $this->nm_limpa_alfa($this->cuenta_contable_); }
         if (isset($this->tipo_cuenta_asiento_)) { $this->nm_limpa_alfa($this->tipo_cuenta_asiento_); }
         if (isset($this->cuenta_nif_deb_)) { $this->nm_limpa_alfa($this->cuenta_nif_deb_); }
         if (isset($this->cuenta_nif_cre_)) { $this->nm_limpa_alfa($this->cuenta_nif_cre_); }
         if (isset($this->cuenta_trib_deb_)) { $this->nm_limpa_alfa($this->cuenta_trib_deb_); }
         if (isset($this->cuenta_trib_cre_)) { $this->nm_limpa_alfa($this->cuenta_trib_cre_); }
         if (isset($this->porcentaje_)) { $this->nm_limpa_alfa($this->porcentaje_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_form'][$sc_seq_vert];
             $this->tipo_retencion_ = $this->nmgp_dados_form['tipo_retencion_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento']) || !is_array($this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento'][] = $this->Campos_Mens_erro;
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_atualiz'] == "ok")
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
         form_detalle_servicio_tmovimiento_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_id_master_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_master_');
          }
          if ('validate_servicio_art_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'servicio_art_');
          }
          if ('validate_cuenta_contable_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cuenta_contable_');
          }
          if ('validate_new_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'new_');
          }
          if ('validate_tipo_cuenta_asiento_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_cuenta_asiento_');
          }
          if ('validate_cuenta_nif_deb_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cuenta_nif_deb_');
          }
          if ('validate_new1_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'new1_');
          }
          if ('validate_cuenta_nif_cre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cuenta_nif_cre_');
          }
          if ('validate_new2_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'new2_');
          }
          if ('validate_cuenta_trib_deb_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cuenta_trib_deb_');
          }
          if ('validate_cuenta_trib_cre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cuenta_trib_cre_');
          }
          if ('validate_porcentaje_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'porcentaje_');
          }
          if ('validate_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_');
          }
          form_detalle_servicio_tmovimiento_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_cuenta_contable_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_cuenta_contable_')))
          {
              if (isset($_GET['term'])) {
                  $this->cuenta_contable_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cuenta_contable_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cuenta_contable_");

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND #upperI#concat(cuenta,' ',descripcion)#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->cuenta_contable_)), 1, -1) . "%' ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'][] = $rs->fields[0];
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
          if ('autocomp_cuenta_nif_deb_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_cuenta_nif_deb_')))
          {
              if (isset($_GET['term'])) {
                  $this->cuenta_nif_deb_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cuenta_nif_deb_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cuenta_nif_deb_");

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND #upperI#concat(cuenta_cmp,cuenta,' ',descripcion)#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->cuenta_nif_deb_)), 1, -1) . "%' ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'][] = $rs->fields[0];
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
          if ('autocomp_cuenta_nif_cre_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_cuenta_nif_cre_')))
          {
              if (isset($_GET['term'])) {
                  $this->cuenta_nif_cre_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cuenta_nif_cre_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cuenta_nif_cre_");

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND #upperI#concat(cuenta_cmp,cuenta,' ',descripcion)#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->cuenta_nif_cre_)), 1, -1) . "%' ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'][] = $rs->fields[0];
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
          if ('autocomp_cuenta_trib_deb_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_cuenta_trib_deb_')))
          {
              if (isset($_GET['term'])) {
                  $this->cuenta_trib_deb_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cuenta_trib_deb_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cuenta_trib_deb_");

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND #upperI#concat(cuenta_cmp,cuenta,' ',descripcion)#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->cuenta_trib_deb_)), 1, -1) . "%' ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'][] = $rs->fields[0];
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
          if ('autocomp_cuenta_trib_cre_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_cuenta_trib_cre_')))
          {
              if (isset($_GET['term'])) {
                  $this->cuenta_trib_cre_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cuenta_trib_cre_ = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cuenta_trib_cre_");

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND #upperI#concat(cuenta_cmp,cuenta,' ',descripcion)#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->cuenta_trib_cre_)), 1, -1) . "%' ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'][] = $rs->fields[0];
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
          form_detalle_servicio_tmovimiento_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->id_master_ = $GLOBALS["id_master_" . $sc_seq_vert]; 
         $this->servicio_art_ = $GLOBALS["servicio_art_" . $sc_seq_vert]; 
         $this->cuenta_contable_ = $GLOBALS["cuenta_contable_" . $sc_seq_vert]; 
         $this->new_ = $GLOBALS["new_" . $sc_seq_vert]; 
         $this->tipo_cuenta_asiento_ = $GLOBALS["tipo_cuenta_asiento_" . $sc_seq_vert]; 
         $this->cuenta_nif_deb_ = $GLOBALS["cuenta_nif_deb_" . $sc_seq_vert]; 
         $this->new1_ = $GLOBALS["new1_" . $sc_seq_vert]; 
         $this->cuenta_nif_cre_ = $GLOBALS["cuenta_nif_cre_" . $sc_seq_vert]; 
         $this->new2_ = $GLOBALS["new2_" . $sc_seq_vert]; 
         $this->cuenta_trib_deb_ = $GLOBALS["cuenta_trib_deb_" . $sc_seq_vert]; 
         $this->cuenta_trib_cre_ = $GLOBALS["cuenta_trib_cre_" . $sc_seq_vert]; 
         $this->porcentaje_ = $GLOBALS["porcentaje_" . $sc_seq_vert]; 
         $this->id_ = $GLOBALS["id_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_form'][$sc_seq_vert];
             $this->tipo_retencion_ = $this->nmgp_dados_form['tipo_retencion_']; 
         }
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->id_master_)) { $this->nm_limpa_alfa($this->id_master_); }
         if (isset($this->servicio_art_)) { $this->nm_limpa_alfa($this->servicio_art_); }
         if (isset($this->cuenta_contable_)) { $this->nm_limpa_alfa($this->cuenta_contable_); }
         if (isset($this->tipo_cuenta_asiento_)) { $this->nm_limpa_alfa($this->tipo_cuenta_asiento_); }
         if (isset($this->cuenta_nif_deb_)) { $this->nm_limpa_alfa($this->cuenta_nif_deb_); }
         if (isset($this->cuenta_nif_cre_)) { $this->nm_limpa_alfa($this->cuenta_nif_cre_); }
         if (isset($this->cuenta_trib_deb_)) { $this->nm_limpa_alfa($this->cuenta_trib_deb_); }
         if (isset($this->cuenta_trib_cre_)) { $this->nm_limpa_alfa($this->cuenta_trib_cre_); }
         if (isset($this->porcentaje_)) { $this->nm_limpa_alfa($this->porcentaje_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_disabled'] = array();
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
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_master_'] =  $this->id_master_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['servicio_art_'] =  $this->servicio_art_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_contable_'] =  $this->cuenta_contable_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new_'] =  $this->new_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_cuenta_asiento_'] =  $this->tipo_cuenta_asiento_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_deb_'] =  $this->cuenta_nif_deb_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new1_'] =  $this->new1_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_cre_'] =  $this->cuenta_nif_cre_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new2_'] =  $this->new2_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_deb_'] =  $this->cuenta_trib_deb_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_cre_'] =  $this->cuenta_trib_cre_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['porcentaje_'] =  $this->porcentaje_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_retencion_'] =  $this->tipo_retencion_; 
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
          form_detalle_servicio_tmovimiento_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_detalle_servicio_tmovimiento);
          $this->NM_ajax_info['fldList']['id_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_']);
          $this->NM_close_db();
          form_detalle_servicio_tmovimiento_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_cuenta_contable__onchange' == $this->NM_ajax_opcao)
          {
              $this->cuenta_contable__onChange();
          }
          if ('event_cuenta_nif_cre__onchange' == $this->NM_ajax_opcao)
          {
              $this->cuenta_nif_cre__onChange();
          }
          if ('event_cuenta_nif_deb__onchange' == $this->NM_ajax_opcao)
          {
              $this->cuenta_nif_deb__onChange();
          }
          if ('event_cuenta_trib_cre__onchange' == $this->NM_ajax_opcao)
          {
              $this->cuenta_trib_cre__onChange();
          }
          if ('event_cuenta_trib_deb__onchange' == $this->NM_ajax_opcao)
          {
              $this->cuenta_trib_deb__onChange();
          }
          if ('event_tipo_cuenta_asiento__onclick' == $this->NM_ajax_opcao)
          {
              $this->tipo_cuenta_asiento__onClick();
          }
          $this->NM_close_db();
          form_detalle_servicio_tmovimiento_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['inline_form_seq'] = $this->sc_seq_row;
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
              form_detalle_servicio_tmovimiento_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_detalle_servicio_tmovimiento.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - detalle_tcuenta_tmovimiento") ?></TITLE>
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
<form name="Fdown" method="get" action="form_detalle_servicio_tmovimiento_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_detalle_servicio_tmovimiento"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_detalle_servicio_tmovimiento', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_detalle_servicio_tmovimiento', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_detalle_servicio_tmovimiento', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_detalle_servicio_tmovimiento_pack_ajax_response();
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
           case 'id_master_':
               return "Id Master";
               break;
           case 'servicio_art_':
               return "Concepto";
               break;
           case 'cuenta_contable_':
               return "Cuenta Contable";
               break;
           case 'new_':
               return "";
               break;
           case 'tipo_cuenta_asiento_':
               return "Tipo Cuenta Asiento";
               break;
           case 'cuenta_nif_deb_':
               return "Cuenta NIIF Debito";
               break;
           case 'new1_':
               return "";
               break;
           case 'cuenta_nif_cre_':
               return "Cuenta NIIF Credito";
               break;
           case 'new2_':
               return "";
               break;
           case 'cuenta_trib_deb_':
               return "Cta. Tributaria Debito";
               break;
           case 'cuenta_trib_cre_':
               return "Cta. Tributaria Credito";
               break;
           case 'porcentaje_':
               return "Porcentaje (%)";
               break;
           case 'id_':
               return "Id";
               break;
           case 'tipo_retencion_':
               return "Tipo Retencion";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento']) || !is_array($this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento']))
              {
                  $this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_detalle_servicio_tmovimiento'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id_master_' == $filtro)
        $this->ValidateField_id_master_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'servicio_art_' == $filtro)
        $this->ValidateField_servicio_art_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cuenta_contable_' == $filtro)
        $this->ValidateField_cuenta_contable_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'new_' == $filtro)
        $this->ValidateField_new_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_cuenta_asiento_' == $filtro)
        $this->ValidateField_tipo_cuenta_asiento_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cuenta_nif_deb_' == $filtro)
        $this->ValidateField_cuenta_nif_deb_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'new1_' == $filtro)
        $this->ValidateField_new1_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cuenta_nif_cre_' == $filtro)
        $this->ValidateField_cuenta_nif_cre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'new2_' == $filtro)
        $this->ValidateField_new2_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cuenta_trib_deb_' == $filtro)
        $this->ValidateField_cuenta_trib_deb_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cuenta_trib_cre_' == $filtro)
        $this->ValidateField_cuenta_trib_cre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'porcentaje_' == $filtro)
        $this->ValidateField_porcentaje_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id_master_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->id_master_, $this->field_config['id_master_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_master_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_master_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Master: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_master_']))
                  {
                      $Campos_Erros['id_master_'] = array();
                  }
                  $Campos_Erros['id_master_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_master_']) || !is_array($this->NM_ajax_info['errList']['id_master_']))
                  {
                      $this->NM_ajax_info['errList']['id_master_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_master_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_master_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Master; " ; 
                  if (!isset($Campos_Erros['id_master_']))
                  {
                      $Campos_Erros['id_master_'] = array();
                  }
                  $Campos_Erros['id_master_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_master_']) || !is_array($this->NM_ajax_info['errList']['id_master_']))
                  {
                      $this->NM_ajax_info['errList']['id_master_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_master_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['php_cmp_required']['id_master_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['php_cmp_required']['id_master_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Id Master" ; 
              if (!isset($Campos_Erros['id_master_']))
              {
                  $Campos_Erros['id_master_'] = array();
              }
              $Campos_Erros['id_master_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['id_master_']) || !is_array($this->NM_ajax_info['errList']['id_master_']))
                  {
                      $this->NM_ajax_info['errList']['id_master_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_master_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_master_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_master_

    function ValidateField_servicio_art_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->servicio_art_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']) && !in_array($this->servicio_art_, $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['servicio_art_']))
                   {
                       $Campos_Erros['servicio_art_'] = array();
                   }
                   $Campos_Erros['servicio_art_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['servicio_art_']) || !is_array($this->NM_ajax_info['errList']['servicio_art_']))
                   {
                       $this->NM_ajax_info['errList']['servicio_art_'] = array();
                   }
                   $this->NM_ajax_info['errList']['servicio_art_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'servicio_art_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_servicio_art_

    function ValidateField_cuenta_contable_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cuenta_contable_ === "" || is_null($this->cuenta_contable_))  
      { 
          $this->cuenta_contable_ = 0;
          $this->sc_force_zero[] = 'cuenta_contable_';
      } 
      nm_limpa_numero($this->cuenta_contable_, $this->field_config['cuenta_contable_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cuenta_contable_ != '')  
          { 
              $iTestSize = 9;
              if (strlen($this->cuenta_contable_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta Contable: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cuenta_contable_']))
                  {
                      $Campos_Erros['cuenta_contable_'] = array();
                  }
                  $Campos_Erros['cuenta_contable_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cuenta_contable_']) || !is_array($this->NM_ajax_info['errList']['cuenta_contable_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_contable_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_contable_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cuenta_contable_, 9, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta Contable; " ; 
                  if (!isset($Campos_Erros['cuenta_contable_']))
                  {
                      $Campos_Erros['cuenta_contable_'] = array();
                  }
                  $Campos_Erros['cuenta_contable_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cuenta_contable_']) || !is_array($this->NM_ajax_info['errList']['cuenta_contable_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_contable_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_contable_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cuenta_contable_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cuenta_contable_

    function ValidateField_new_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->new_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'new_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_new_

    function ValidateField_tipo_cuenta_asiento_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_cuenta_asiento_ == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->tipo_cuenta_asiento_ === "" || is_null($this->tipo_cuenta_asiento_))  
      { 
          $this->tipo_cuenta_asiento_ = 0;
          $this->sc_force_zero[] = 'tipo_cuenta_asiento_';
      } 
      if ($this->tipo_cuenta_asiento_ != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_']) && !in_array($this->tipo_cuenta_asiento_, $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_cuenta_asiento_']))
              {
                  $Campos_Erros['tipo_cuenta_asiento_'] = array();
              }
              $Campos_Erros['tipo_cuenta_asiento_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_cuenta_asiento_']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta_asiento_']))
              {
                  $this->NM_ajax_info['errList']['tipo_cuenta_asiento_'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_cuenta_asiento_'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_cuenta_asiento_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_cuenta_asiento_

    function ValidateField_cuenta_nif_deb_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cuenta_nif_deb_ === "" || is_null($this->cuenta_nif_deb_))  
      { 
          $this->cuenta_nif_deb_ = 0;
          $this->sc_force_zero[] = 'cuenta_nif_deb_';
      } 
      nm_limpa_numero($this->cuenta_nif_deb_, $this->field_config['cuenta_nif_deb_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cuenta_nif_deb_ != '')  
          { 
              $iTestSize = 9;
              if (strlen($this->cuenta_nif_deb_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta NIIF Debito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cuenta_nif_deb_']))
                  {
                      $Campos_Erros['cuenta_nif_deb_'] = array();
                  }
                  $Campos_Erros['cuenta_nif_deb_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cuenta_nif_deb_']) || !is_array($this->NM_ajax_info['errList']['cuenta_nif_deb_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_nif_deb_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_nif_deb_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cuenta_nif_deb_, 9, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta NIIF Debito; " ; 
                  if (!isset($Campos_Erros['cuenta_nif_deb_']))
                  {
                      $Campos_Erros['cuenta_nif_deb_'] = array();
                  }
                  $Campos_Erros['cuenta_nif_deb_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cuenta_nif_deb_']) || !is_array($this->NM_ajax_info['errList']['cuenta_nif_deb_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_nif_deb_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_nif_deb_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cuenta_nif_deb_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cuenta_nif_deb_

    function ValidateField_new1_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->new1_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'new1_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_new1_

    function ValidateField_cuenta_nif_cre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cuenta_nif_cre_ === "" || is_null($this->cuenta_nif_cre_))  
      { 
          $this->cuenta_nif_cre_ = 0;
          $this->sc_force_zero[] = 'cuenta_nif_cre_';
      } 
      nm_limpa_numero($this->cuenta_nif_cre_, $this->field_config['cuenta_nif_cre_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cuenta_nif_cre_ != '')  
          { 
              $iTestSize = 9;
              if (strlen($this->cuenta_nif_cre_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta NIIF Credito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cuenta_nif_cre_']))
                  {
                      $Campos_Erros['cuenta_nif_cre_'] = array();
                  }
                  $Campos_Erros['cuenta_nif_cre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cuenta_nif_cre_']) || !is_array($this->NM_ajax_info['errList']['cuenta_nif_cre_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_nif_cre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_nif_cre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cuenta_nif_cre_, 9, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta NIIF Credito; " ; 
                  if (!isset($Campos_Erros['cuenta_nif_cre_']))
                  {
                      $Campos_Erros['cuenta_nif_cre_'] = array();
                  }
                  $Campos_Erros['cuenta_nif_cre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cuenta_nif_cre_']) || !is_array($this->NM_ajax_info['errList']['cuenta_nif_cre_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_nif_cre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_nif_cre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cuenta_nif_cre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cuenta_nif_cre_

    function ValidateField_new2_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->new2_) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'new2_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_new2_

    function ValidateField_cuenta_trib_deb_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cuenta_trib_deb_ === "" || is_null($this->cuenta_trib_deb_))  
      { 
          $this->cuenta_trib_deb_ = 0;
          $this->sc_force_zero[] = 'cuenta_trib_deb_';
      } 
      nm_limpa_numero($this->cuenta_trib_deb_, $this->field_config['cuenta_trib_deb_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cuenta_trib_deb_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cuenta_trib_deb_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cta. Tributaria Debito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cuenta_trib_deb_']))
                  {
                      $Campos_Erros['cuenta_trib_deb_'] = array();
                  }
                  $Campos_Erros['cuenta_trib_deb_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cuenta_trib_deb_']) || !is_array($this->NM_ajax_info['errList']['cuenta_trib_deb_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_trib_deb_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_trib_deb_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cuenta_trib_deb_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cta. Tributaria Debito; " ; 
                  if (!isset($Campos_Erros['cuenta_trib_deb_']))
                  {
                      $Campos_Erros['cuenta_trib_deb_'] = array();
                  }
                  $Campos_Erros['cuenta_trib_deb_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cuenta_trib_deb_']) || !is_array($this->NM_ajax_info['errList']['cuenta_trib_deb_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_trib_deb_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_trib_deb_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cuenta_trib_deb_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cuenta_trib_deb_

    function ValidateField_cuenta_trib_cre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cuenta_trib_cre_ === "" || is_null($this->cuenta_trib_cre_))  
      { 
          $this->cuenta_trib_cre_ = 0;
          $this->sc_force_zero[] = 'cuenta_trib_cre_';
      } 
      nm_limpa_numero($this->cuenta_trib_cre_, $this->field_config['cuenta_trib_cre_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cuenta_trib_cre_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cuenta_trib_cre_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cta. Tributaria Credito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cuenta_trib_cre_']))
                  {
                      $Campos_Erros['cuenta_trib_cre_'] = array();
                  }
                  $Campos_Erros['cuenta_trib_cre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cuenta_trib_cre_']) || !is_array($this->NM_ajax_info['errList']['cuenta_trib_cre_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_trib_cre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_trib_cre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cuenta_trib_cre_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cta. Tributaria Credito; " ; 
                  if (!isset($Campos_Erros['cuenta_trib_cre_']))
                  {
                      $Campos_Erros['cuenta_trib_cre_'] = array();
                  }
                  $Campos_Erros['cuenta_trib_cre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cuenta_trib_cre_']) || !is_array($this->NM_ajax_info['errList']['cuenta_trib_cre_']))
                  {
                      $this->NM_ajax_info['errList']['cuenta_trib_cre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cuenta_trib_cre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cuenta_trib_cre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cuenta_trib_cre_

    function ValidateField_porcentaje_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->porcentaje_ === "" || is_null($this->porcentaje_))  
      { 
          $this->porcentaje_ = 0;
          $this->sc_force_zero[] = 'porcentaje_';
      } 
      if (!empty($this->field_config['porcentaje_']['symbol_dec']))
      {
          nm_limpa_valor($this->porcentaje_, $this->field_config['porcentaje_']['symbol_dec'], $this->field_config['porcentaje_']['symbol_grp']) ; 
          if ('.' == substr($this->porcentaje_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->porcentaje_, 1)))
              {
                  $this->porcentaje_ = '';
              }
              else
              {
                  $this->porcentaje_ = '0' . $this->porcentaje_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->porcentaje_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->porcentaje_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Porcentaje (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['porcentaje_']))
                  {
                      $Campos_Erros['porcentaje_'] = array();
                  }
                  $Campos_Erros['porcentaje_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['porcentaje_']) || !is_array($this->NM_ajax_info['errList']['porcentaje_']))
                  {
                      $this->NM_ajax_info['errList']['porcentaje_'] = array();
                  }
                  $this->NM_ajax_info['errList']['porcentaje_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->porcentaje_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Porcentaje (%); " ; 
                  if (!isset($Campos_Erros['porcentaje_']))
                  {
                      $Campos_Erros['porcentaje_'] = array();
                  }
                  $Campos_Erros['porcentaje_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['porcentaje_']) || !is_array($this->NM_ajax_info['errList']['porcentaje_']))
                  {
                      $this->NM_ajax_info['errList']['porcentaje_'] = array();
                  }
                  $this->NM_ajax_info['errList']['porcentaje_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'porcentaje_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_porcentaje_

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
    $this->nmgp_dados_form['id_master_'] = $this->id_master_;
    $this->nmgp_dados_form['servicio_art_'] = $this->servicio_art_;
    $this->nmgp_dados_form['cuenta_contable_'] = $this->cuenta_contable_;
    $this->nmgp_dados_form['new_'] = $this->new_;
    $this->nmgp_dados_form['tipo_cuenta_asiento_'] = $this->tipo_cuenta_asiento_;
    $this->nmgp_dados_form['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
    $this->nmgp_dados_form['new1_'] = $this->new1_;
    $this->nmgp_dados_form['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
    $this->nmgp_dados_form['new2_'] = $this->new2_;
    $this->nmgp_dados_form['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
    $this->nmgp_dados_form['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
    $this->nmgp_dados_form['porcentaje_'] = $this->porcentaje_;
    $this->nmgp_dados_form['id_'] = $this->id_;
    $this->nmgp_dados_form['tipo_retencion_'] = $this->tipo_retencion_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['id_master_'] = $this->id_master_;
      nm_limpa_numero($this->id_master_, $this->field_config['id_master_']['symbol_grp']) ; 
      $this->Before_unformat['cuenta_contable_'] = $this->cuenta_contable_;
      nm_limpa_numero($this->cuenta_contable_, $this->field_config['cuenta_contable_']['symbol_grp']) ; 
      $this->Before_unformat['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
      nm_limpa_numero($this->cuenta_nif_deb_, $this->field_config['cuenta_nif_deb_']['symbol_grp']) ; 
      $this->Before_unformat['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
      nm_limpa_numero($this->cuenta_nif_cre_, $this->field_config['cuenta_nif_cre_']['symbol_grp']) ; 
      $this->Before_unformat['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
      nm_limpa_numero($this->cuenta_trib_deb_, $this->field_config['cuenta_trib_deb_']['symbol_grp']) ; 
      $this->Before_unformat['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
      nm_limpa_numero($this->cuenta_trib_cre_, $this->field_config['cuenta_trib_cre_']['symbol_grp']) ; 
      $this->Before_unformat['porcentaje_'] = $this->porcentaje_;
      if (!empty($this->field_config['porcentaje_']['symbol_dec']))
      {
         nm_limpa_valor($this->porcentaje_, $this->field_config['porcentaje_']['symbol_dec'], $this->field_config['porcentaje_']['symbol_grp']);
      }
      $this->Before_unformat['id_'] = $this->id_;
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      $this->Before_unformat['tipo_retencion_'] = $this->tipo_retencion_;
      nm_limpa_numero($this->tipo_retencion_, $this->field_config['tipo_retencion_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_master_")
      {
          nm_limpa_numero($this->id_master_, $this->field_config['id_master_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cuenta_contable_")
      {
          nm_limpa_numero($this->cuenta_contable_, $this->field_config['cuenta_contable_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cuenta_nif_deb_")
      {
          nm_limpa_numero($this->cuenta_nif_deb_, $this->field_config['cuenta_nif_deb_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cuenta_nif_cre_")
      {
          nm_limpa_numero($this->cuenta_nif_cre_, $this->field_config['cuenta_nif_cre_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cuenta_trib_deb_")
      {
          nm_limpa_numero($this->cuenta_trib_deb_, $this->field_config['cuenta_trib_deb_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cuenta_trib_cre_")
      {
          nm_limpa_numero($this->cuenta_trib_cre_, $this->field_config['cuenta_trib_cre_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "porcentaje_")
      {
          if (!empty($this->field_config['porcentaje_']['symbol_dec']))
          {
             nm_limpa_valor($this->porcentaje_, $this->field_config['porcentaje_']['symbol_dec'], $this->field_config['porcentaje_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_")
      {
          nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipo_retencion_")
      {
          nm_limpa_numero($this->tipo_retencion_, $this->field_config['tipo_retencion_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->id_master_ || (!empty($format_fields) && isset($format_fields['id_master_'])))
      {
          nmgp_Form_Num_Val($this->id_master_, $this->field_config['id_master_']['symbol_grp'], $this->field_config['id_master_']['symbol_dec'], "0", "S", $this->field_config['id_master_']['format_neg'], "", "", "-", $this->field_config['id_master_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cuenta_contable_ || (!empty($format_fields) && isset($format_fields['cuenta_contable_'])))
      {
          nmgp_Form_Num_Val($this->cuenta_contable_, $this->field_config['cuenta_contable_']['symbol_grp'], $this->field_config['cuenta_contable_']['symbol_dec'], "0", "S", $this->field_config['cuenta_contable_']['format_neg'], "", "", "-", $this->field_config['cuenta_contable_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cuenta_nif_deb_ || (!empty($format_fields) && isset($format_fields['cuenta_nif_deb_'])))
      {
          nmgp_Form_Num_Val($this->cuenta_nif_deb_, $this->field_config['cuenta_nif_deb_']['symbol_grp'], $this->field_config['cuenta_nif_deb_']['symbol_dec'], "0", "S", $this->field_config['cuenta_nif_deb_']['format_neg'], "", "", "-", $this->field_config['cuenta_nif_deb_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cuenta_nif_cre_ || (!empty($format_fields) && isset($format_fields['cuenta_nif_cre_'])))
      {
          nmgp_Form_Num_Val($this->cuenta_nif_cre_, $this->field_config['cuenta_nif_cre_']['symbol_grp'], $this->field_config['cuenta_nif_cre_']['symbol_dec'], "0", "S", $this->field_config['cuenta_nif_cre_']['format_neg'], "", "", "-", $this->field_config['cuenta_nif_cre_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cuenta_trib_deb_ || (!empty($format_fields) && isset($format_fields['cuenta_trib_deb_'])))
      {
          nmgp_Form_Num_Val($this->cuenta_trib_deb_, $this->field_config['cuenta_trib_deb_']['symbol_grp'], $this->field_config['cuenta_trib_deb_']['symbol_dec'], "0", "S", $this->field_config['cuenta_trib_deb_']['format_neg'], "", "", "-", $this->field_config['cuenta_trib_deb_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cuenta_trib_cre_ || (!empty($format_fields) && isset($format_fields['cuenta_trib_cre_'])))
      {
          nmgp_Form_Num_Val($this->cuenta_trib_cre_, $this->field_config['cuenta_trib_cre_']['symbol_grp'], $this->field_config['cuenta_trib_cre_']['symbol_dec'], "0", "S", $this->field_config['cuenta_trib_cre_']['format_neg'], "", "", "-", $this->field_config['cuenta_trib_cre_']['symbol_fmt']) ; 
      }
      if ('' !== $this->porcentaje_ || (!empty($format_fields) && isset($format_fields['porcentaje_'])))
      {
          nmgp_Form_Num_Val($this->porcentaje_, $this->field_config['porcentaje_']['symbol_grp'], $this->field_config['porcentaje_']['symbol_dec'], "2", "S", $this->field_config['porcentaje_']['format_neg'], "", "", "-", $this->field_config['porcentaje_']['symbol_fmt']) ; 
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
              $this->NM_ajax_info['fldList']['id_']['keyVal'] = form_detalle_servicio_tmovimiento_pack_protect_string($this->nmgp_dados_form['id_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['id_master_']) && $this->NM_ajax_changed['id_master_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['id_master_'] = $this->id_master_;
                  }
                  if (isset($this->NM_ajax_changed['servicio_art_']) && $this->NM_ajax_changed['servicio_art_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['servicio_art_'] = $this->servicio_art_;
                  }
                  if (isset($this->NM_ajax_changed['cuenta_contable_']) && $this->NM_ajax_changed['cuenta_contable_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['cuenta_contable_'] = $this->cuenta_contable_;
                  }
                  if (isset($this->NM_ajax_changed['new_']) && $this->NM_ajax_changed['new_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['new_'] = $this->new_;
                  }
                  if (isset($this->NM_ajax_changed['tipo_cuenta_asiento_']) && $this->NM_ajax_changed['tipo_cuenta_asiento_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['tipo_cuenta_asiento_'] = $this->tipo_cuenta_asiento_;
                  }
                  if (isset($this->NM_ajax_changed['cuenta_nif_deb_']) && $this->NM_ajax_changed['cuenta_nif_deb_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
                  }
                  if (isset($this->NM_ajax_changed['new1_']) && $this->NM_ajax_changed['new1_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['new1_'] = $this->new1_;
                  }
                  if (isset($this->NM_ajax_changed['cuenta_nif_cre_']) && $this->NM_ajax_changed['cuenta_nif_cre_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
                  }
                  if (isset($this->NM_ajax_changed['new2_']) && $this->NM_ajax_changed['new2_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['new2_'] = $this->new2_;
                  }
                  if (isset($this->NM_ajax_changed['cuenta_trib_deb_']) && $this->NM_ajax_changed['cuenta_trib_deb_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
                  }
                  if (isset($this->NM_ajax_changed['cuenta_trib_cre_']) && $this->NM_ajax_changed['cuenta_trib_cre_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
                  }
                  if (isset($this->NM_ajax_changed['porcentaje_']) && $this->NM_ajax_changed['porcentaje_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['porcentaje_'] = $this->porcentaje_;
                  }
                  if (isset($this->NM_ajax_changed['id_']) && $this->NM_ajax_changed['id_'])
                  {
                      $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['id_'] = $this->id_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['new_'] = $this->new_;
              $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['new1_'] = $this->new1_;
              $this->form_vert_form_detalle_servicio_tmovimiento[$this->nmgp_refresh_row]['new2_'] = $this->new2_;
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_detalle_servicio_tmovimiento);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_detalle_servicio_tmovimiento as $sc_seq_vert => $aRecData)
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_master_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_master_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_master_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("servicio_art_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['servicio_art_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array(); 
}
if ('autocomp_' != substr($this->NM_ajax_opcao, 0, 9))
{
   $this->id_master_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_master_'];
   $this->servicio_art_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['servicio_art_'];
   $this->servicio_art_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['servicio_art_'];
   $this->id_master_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_master_'];
}
if ($this->id_master_ != "" && $this->servicio_art_ != "" && $this->servicio_art_ != "" && $this->id_master_ != "")
{ 
   $this->nm_clear_val("id_master_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("id_master_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT servicio_art, (if((select movimiento from relacion_tcuenta_tmovimiento where id=$this->id_master_)=23,(SELECT n.nombre  FROM rh_novedades as n WHERE n.idnovedades = '$this->servicio_art_' limit 1),(SELECT concat(d.referencia_anter,' - ',d.nombre)  FROM articulo as d  WHERE d.idarticulo = '$this->servicio_art_' limit 1)))  FROM detalle_servicos_tmovimiento where id_master=$this->id_master_  ORDER BY servicio_art";

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"servicio_art_\"";
          if (isset($this->NM_ajax_info['select_html']['servicio_art_']) && !empty($this->NM_ajax_info['select_html']['servicio_art_']))
          {
              eval("\$sSelComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['servicio_art_']) . "\";");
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
                  $this->NM_ajax_info['fldList']['servicio_art_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'select',
                       'valList' => array($sTmpValue),
               'optList' => $aLookup,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['servicio_art_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['servicio_art_' . $sc_seq_vert]['valList'][$i] = form_detalle_servicio_tmovimiento_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['servicio_art_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['servicio_art_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['servicio_art_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cuenta_contable_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cuenta_contable_']);
                  $this->cuenta_contable_ = $sTmpValue;
                  $this->nm_clear_val('cuenta_contable_');
                  $sTmpValue = $this->cuenta_contable_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_contable_ = $aRecData['cuenta_contable_'];
   $this->nm_clear_val("cuenta_contable_");
   $aRecData['cuenta_contable_'] = $this->cuenta_contable_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND id_puc = " . $aRecData['cuenta_contable_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_contable_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['cuenta_contable_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cuenta_contable_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cuenta_contable_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cuenta_contable_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['cuenta_contable_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][form_detalle_servicio_tmovimiento_pack_protect_string($aRecData['cuenta_contable_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("new_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['new_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new_ = "&nbsp;" ;  
          } 
          else 
          { 
              $new_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new_ . "</font></a>";
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['new_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagehtml',
                       'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_cuenta_asiento_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['tipo_cuenta_asiento_']);
                  $aLookup = array();
$aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string('1') => str_replace('<', '&lt;',form_detalle_servicio_tmovimiento_pack_protect_string("DEBITO")));
$aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string('2') => str_replace('<', '&lt;',form_detalle_servicio_tmovimiento_pack_protect_string("CREDITO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['tipo_cuenta_asiento_']) && !empty($this->NM_ajax_info['select_html']['tipo_cuenta_asiento_']))
          {
              eval("\$sOptComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_cuenta_asiento_']) . "\";");
          }
                  $this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'radio',
                       'switch'  => true,
                       'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $sc_seq_vert]['valList'][$i] = form_detalle_servicio_tmovimiento_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cuenta_nif_deb_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cuenta_nif_deb_']);
                  $this->cuenta_nif_deb_ = $sTmpValue;
                  $this->nm_clear_val('cuenta_nif_deb_');
                  $sTmpValue = $this->cuenta_nif_deb_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_deb_ = $aRecData['cuenta_nif_deb_'];
   $this->nm_clear_val("cuenta_nif_deb_");
   $aRecData['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_deb_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][form_detalle_servicio_tmovimiento_pack_protect_string($aRecData['cuenta_nif_deb_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("new1_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['new1_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new1_ = "&nbsp;" ;  
          } 
          else 
          { 
              $new1_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new1_ . "</font></a>";
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['new1_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagehtml',
                       'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cuenta_nif_cre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cuenta_nif_cre_']);
                  $this->cuenta_nif_cre_ = $sTmpValue;
                  $this->nm_clear_val('cuenta_nif_cre_');
                  $sTmpValue = $this->cuenta_nif_cre_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_cre_ = $aRecData['cuenta_nif_cre_'];
   $this->nm_clear_val("cuenta_nif_cre_");
   $aRecData['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_cre_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][form_detalle_servicio_tmovimiento_pack_protect_string($aRecData['cuenta_nif_cre_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("new2_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['new2_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new2_ = "&nbsp;" ;  
          } 
          else 
          { 
              $new2_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new2_ . "</font></a>";
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['new2_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagehtml',
                       'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cuenta_trib_deb_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cuenta_trib_deb_']);
                  $this->cuenta_trib_deb_ = $sTmpValue;
                  $this->nm_clear_val('cuenta_trib_deb_');
                  $sTmpValue = $this->cuenta_trib_deb_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_deb_ = $aRecData['cuenta_trib_deb_'];
   $this->nm_clear_val("cuenta_trib_deb_");
   $aRecData['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_deb_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][form_detalle_servicio_tmovimiento_pack_protect_string($aRecData['cuenta_trib_deb_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cuenta_trib_cre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cuenta_trib_cre_']);
                  $this->cuenta_trib_cre_ = $sTmpValue;
                  $this->nm_clear_val('cuenta_trib_cre_');
                  $sTmpValue = $this->cuenta_trib_cre_;
                  $aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_cre_ = $aRecData['cuenta_trib_cre_'];
   $this->nm_clear_val("cuenta_trib_cre_");
   $aRecData['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_cre_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'][] = $rs->fields[0];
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
                  $this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $sc_seq_vert]['labList'] = $aLabel;
          $this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $sc_seq_vert . '_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($aLookup[0][form_detalle_servicio_tmovimiento_pack_protect_string($aRecData['cuenta_trib_cre_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("porcentaje_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['porcentaje_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['porcentaje_' . $sc_seq_vert] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['upload_dir'][$fieldName][] = $newName;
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
          $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_servicio_art_ = $this->servicio_art_;
}
  $this->NM_ajax_info['buttonDisplay']['delete'] = $this->nmgp_botoes["delete"] = "off";;
$this->sc_field_readonly("servicio_art_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
$this->NM_ajax_info['buttonDisplay']['update'] = $this->nmgp_botoes["update"] = "off";;
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_servicio_art_ != $this->servicio_art_ || (isset($bFlagRead_servicio_art_) && $bFlagRead_servicio_art_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['servicio_art_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['servicio_art_' . $this->nmgp_refresh_row]['valList'] = array($this->servicio_art_);
        $this->NM_ajax_changed['servicio_art_'] = true;
    }
}
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
if (!isset($this->sc_temp_tip_niif)) {$this->sc_temp_tip_niif = (isset($_SESSION['tip_niif'])) ? $_SESSION['tip_niif'] : "";}
if (!isset($this->sc_temp_tip_puc)) {$this->sc_temp_tip_puc = (isset($_SESSION['tip_puc'])) ? $_SESSION['tip_puc'] : "";}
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


 
      $nm_select = "SELECT tipo_puc,niif FROM `parametrizacion_contabilidad` where empresa = 1"; 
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
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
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
$this->sc_temp_tip_puc= (empty($this->dat )) ? 0 : $this->dat[0][0];

$this->sc_temp_tip_niif="";
if(!empty($this->dat )){
if($this->dat[0][1] == 1){
	$this->sc_temp_tip_niif= " and cuenta_cmp != ''";
}else{
	$this->sc_temp_tip_niif= " and cuenta_cmp = ''";
}
}
if (isset($this->sc_temp_tip_puc)) { $_SESSION['tip_puc'] = $this->sc_temp_tip_puc;}
if (isset($this->sc_temp_tip_niif)) { $_SESSION['tip_niif'] = $this->sc_temp_tip_niif;}
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off'; 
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
      $this->porcentaje_ = str_replace($sc_parm1, $sc_parm2, $this->porcentaje_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->porcentaje_ = "'" . $this->porcentaje_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->porcentaje_ = str_replace("'", "", $this->porcentaje_); 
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
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['id_master_'] == $this->id_master_ &&
              $this->nmgp_dados_select['servicio_art_'] == $this->servicio_art_ &&
              $this->nmgp_dados_select['cuenta_contable_'] == $this->cuenta_contable_ &&
              $this->nmgp_dados_select['tipo_cuenta_asiento_'] == $this->tipo_cuenta_asiento_ &&
              $this->nmgp_dados_select['cuenta_nif_deb_'] == $this->cuenta_nif_deb_ &&
              $this->nmgp_dados_select['cuenta_nif_cre_'] == $this->cuenta_nif_cre_ &&
              $this->nmgp_dados_select['cuenta_trib_deb_'] == $this->cuenta_trib_deb_ &&
              $this->nmgp_dados_select['cuenta_trib_cre_'] == $this->cuenta_trib_cre_ &&
              $this->nmgp_dados_select['porcentaje_'] == $this->porcentaje_ &&
              $this->nmgp_dados_select['id_'] == $this->id_)
          { }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['id_master_'] = $this->id_master_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['servicio_art_'] = $this->servicio_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_contable_'] = $this->cuenta_contable_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['tipo_cuenta_asiento_'] = $this->tipo_cuenta_asiento_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['porcentaje_'] = $this->porcentaje_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
      $NM_val_form['id_master_'] = $this->id_master_;
      $NM_val_form['servicio_art_'] = $this->servicio_art_;
      $NM_val_form['cuenta_contable_'] = $this->cuenta_contable_;
      $NM_val_form['new_'] = $this->new_;
      $NM_val_form['tipo_cuenta_asiento_'] = $this->tipo_cuenta_asiento_;
      $NM_val_form['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
      $NM_val_form['new1_'] = $this->new1_;
      $NM_val_form['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
      $NM_val_form['new2_'] = $this->new2_;
      $NM_val_form['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
      $NM_val_form['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
      $NM_val_form['porcentaje_'] = $this->porcentaje_;
      $NM_val_form['id_'] = $this->id_;
      $NM_val_form['tipo_retencion_'] = $this->tipo_retencion_;
      if ($this->id_ === "" || is_null($this->id_))  
      { 
          $this->id_ = 0;
      } 
      if ($this->id_master_ === "" || is_null($this->id_master_))  
      { 
          $this->id_master_ = 0;
          $this->sc_force_zero[] = 'id_master_';
      } 
      if ($this->servicio_art_ === "" || is_null($this->servicio_art_))  
      { 
          $this->servicio_art_ = 0;
          $this->sc_force_zero[] = 'servicio_art_';
      } 
      if ($this->cuenta_contable_ === "" || is_null($this->cuenta_contable_))  
      { 
          $this->cuenta_contable_ = 0;
          $this->sc_force_zero[] = 'cuenta_contable_';
      } 
      if ($this->tipo_cuenta_asiento_ === "" || is_null($this->tipo_cuenta_asiento_))  
      { 
          $this->tipo_cuenta_asiento_ = 0;
          $this->sc_force_zero[] = 'tipo_cuenta_asiento_';
      } 
      if ($this->tipo_retencion_ === "" || is_null($this->tipo_retencion_))  
      { 
          $this->tipo_retencion_ = 0;
          $this->sc_force_zero[] = 'tipo_retencion_';
      } 
      if ($this->cuenta_nif_deb_ === "" || is_null($this->cuenta_nif_deb_))  
      { 
          $this->cuenta_nif_deb_ = 0;
          $this->sc_force_zero[] = 'cuenta_nif_deb_';
      } 
      if ($this->cuenta_nif_cre_ === "" || is_null($this->cuenta_nif_cre_))  
      { 
          $this->cuenta_nif_cre_ = 0;
          $this->sc_force_zero[] = 'cuenta_nif_cre_';
      } 
      if ($this->cuenta_trib_deb_ === "" || is_null($this->cuenta_trib_deb_))  
      { 
          $this->cuenta_trib_deb_ = 0;
          $this->sc_force_zero[] = 'cuenta_trib_deb_';
      } 
      if ($this->cuenta_trib_cre_ === "" || is_null($this->cuenta_trib_cre_))  
      { 
          $this->cuenta_trib_cre_ = 0;
          $this->sc_force_zero[] = 'cuenta_trib_cre_';
      } 
      if ($this->porcentaje_ === "" || is_null($this->porcentaje_))  
      { 
          $this->porcentaje_ = 0;
          $this->sc_force_zero[] = 'porcentaje_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] == ",") 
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
                 form_detalle_servicio_tmovimiento_pack_ajax_response();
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
                  $SC_fields_update[] = "id_master = $this->id_master_, servicio_art = $this->servicio_art_, cuenta_contable = $this->cuenta_contable_, tipo_cuenta_asiento = $this->tipo_cuenta_asiento_, cuenta_nif_deb = $this->cuenta_nif_deb_, cuenta_nif_cre = $this->cuenta_nif_cre_, cuenta_trib_deb = $this->cuenta_trib_deb_, cuenta_trib_cre = $this->cuenta_trib_cre_, porcentaje = $this->porcentaje_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_master = $this->id_master_, servicio_art = $this->servicio_art_, cuenta_contable = $this->cuenta_contable_, tipo_cuenta_asiento = $this->tipo_cuenta_asiento_, cuenta_nif_deb = $this->cuenta_nif_deb_, cuenta_nif_cre = $this->cuenta_nif_cre_, cuenta_trib_deb = $this->cuenta_trib_deb_, cuenta_trib_cre = $this->cuenta_trib_cre_, porcentaje = $this->porcentaje_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_master = $this->id_master_, servicio_art = $this->servicio_art_, cuenta_contable = $this->cuenta_contable_, tipo_cuenta_asiento = $this->tipo_cuenta_asiento_, cuenta_nif_deb = $this->cuenta_nif_deb_, cuenta_nif_cre = $this->cuenta_nif_cre_, cuenta_trib_deb = $this->cuenta_trib_deb_, cuenta_trib_cre = $this->cuenta_trib_cre_, porcentaje = $this->porcentaje_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_master = $this->id_master_, servicio_art = $this->servicio_art_, cuenta_contable = $this->cuenta_contable_, tipo_cuenta_asiento = $this->tipo_cuenta_asiento_, cuenta_nif_deb = $this->cuenta_nif_deb_, cuenta_nif_cre = $this->cuenta_nif_cre_, cuenta_trib_deb = $this->cuenta_trib_deb_, cuenta_trib_cre = $this->cuenta_trib_cre_, porcentaje = $this->porcentaje_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_master = $this->id_master_, servicio_art = $this->servicio_art_, cuenta_contable = $this->cuenta_contable_, tipo_cuenta_asiento = $this->tipo_cuenta_asiento_, cuenta_nif_deb = $this->cuenta_nif_deb_, cuenta_nif_cre = $this->cuenta_nif_cre_, cuenta_trib_deb = $this->cuenta_trib_deb_, cuenta_trib_cre = $this->cuenta_trib_cre_, porcentaje = $this->porcentaje_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_master = $this->id_master_, servicio_art = $this->servicio_art_, cuenta_contable = $this->cuenta_contable_, tipo_cuenta_asiento = $this->tipo_cuenta_asiento_, cuenta_nif_deb = $this->cuenta_nif_deb_, cuenta_nif_cre = $this->cuenta_nif_cre_, cuenta_trib_deb = $this->cuenta_trib_deb_, cuenta_trib_cre = $this->cuenta_trib_cre_, porcentaje = $this->porcentaje_"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_master = $this->id_master_, servicio_art = $this->servicio_art_, cuenta_contable = $this->cuenta_contable_, tipo_cuenta_asiento = $this->tipo_cuenta_asiento_, cuenta_nif_deb = $this->cuenta_nif_deb_, cuenta_nif_cre = $this->cuenta_nif_cre_, cuenta_trib_deb = $this->cuenta_trib_deb_, cuenta_trib_cre = $this->cuenta_trib_cre_, porcentaje = $this->porcentaje_"; 
              } 
              if (isset($NM_val_form['tipo_retencion_']) && $NM_val_form['tipo_retencion_'] != $this->nmgp_dados_select['tipo_retencion_']) 
              { 
                  $SC_fields_update[] = "tipo_retencion = $this->tipo_retencion_"; 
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
                                  form_detalle_servicio_tmovimiento_pack_ajax_response();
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
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_'])) { $this->id_ = $NM_val_form['id_']; }
              elseif (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_master_'])) { $this->id_master_ = $NM_val_form['id_master_']; }
              elseif (isset($this->id_master_)) { $this->nm_limpa_alfa($this->id_master_); }
              if     (isset($NM_val_form) && isset($NM_val_form['servicio_art_'])) { $this->servicio_art_ = $NM_val_form['servicio_art_']; }
              elseif (isset($this->servicio_art_)) { $this->nm_limpa_alfa($this->servicio_art_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cuenta_contable_'])) { $this->cuenta_contable_ = $NM_val_form['cuenta_contable_']; }
              elseif (isset($this->cuenta_contable_)) { $this->nm_limpa_alfa($this->cuenta_contable_); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_cuenta_asiento_'])) { $this->tipo_cuenta_asiento_ = $NM_val_form['tipo_cuenta_asiento_']; }
              elseif (isset($this->tipo_cuenta_asiento_)) { $this->nm_limpa_alfa($this->tipo_cuenta_asiento_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cuenta_nif_deb_'])) { $this->cuenta_nif_deb_ = $NM_val_form['cuenta_nif_deb_']; }
              elseif (isset($this->cuenta_nif_deb_)) { $this->nm_limpa_alfa($this->cuenta_nif_deb_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cuenta_nif_cre_'])) { $this->cuenta_nif_cre_ = $NM_val_form['cuenta_nif_cre_']; }
              elseif (isset($this->cuenta_nif_cre_)) { $this->nm_limpa_alfa($this->cuenta_nif_cre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cuenta_trib_deb_'])) { $this->cuenta_trib_deb_ = $NM_val_form['cuenta_trib_deb_']; }
              elseif (isset($this->cuenta_trib_deb_)) { $this->nm_limpa_alfa($this->cuenta_trib_deb_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cuenta_trib_cre_'])) { $this->cuenta_trib_cre_ = $NM_val_form['cuenta_trib_cre_']; }
              elseif (isset($this->cuenta_trib_cre_)) { $this->nm_limpa_alfa($this->cuenta_trib_cre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['porcentaje_'])) { $this->porcentaje_ = $NM_val_form['porcentaje_']; }
              elseif (isset($this->porcentaje_)) { $this->nm_limpa_alfa($this->porcentaje_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id_master_', 'servicio_art_', 'cuenta_contable_', 'new_', 'tipo_cuenta_asiento_', 'cuenta_nif_deb_', 'new1_', 'cuenta_nif_cre_', 'new2_', 'cuenta_trib_deb_', 'cuenta_trib_cre_', 'porcentaje_', 'id_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['id_master_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['servicio_art_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cuenta_contable_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['new_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cuenta_nif_deb_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['new1_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cuenta_nif_cre_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['new2_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cuenta_trib_deb_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cuenta_trib_cre_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['porcentaje_' . $this->nmgp_refresh_row] = 'on';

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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] == ",") 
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
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES ($this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje) VALUES (" . $NM_seq_auto . "$this->id_master_, $this->servicio_art_, $this->cuenta_contable_, $this->tipo_cuenta_asiento_, $this->tipo_retencion_, $this->cuenta_nif_deb_, $this->cuenta_nif_cre_, $this->cuenta_trib_deb_, $this->cuenta_trib_cre_, $this->porcentaje_)"; 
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
                              form_detalle_servicio_tmovimiento_pack_ajax_response();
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
                          form_detalle_servicio_tmovimiento_pack_ajax_response();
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
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['id_master_'] = $this->id_master_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['servicio_art_'] = $this->servicio_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_contable_'] = $this->cuenta_contable_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['tipo_cuenta_asiento_'] = $this->tipo_cuenta_asiento_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['porcentaje_'] = $this->porcentaje_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
              if (isset($this->id_master_)) { $this->nm_limpa_alfa($this->id_master_); }
              if (isset($this->servicio_art_)) { $this->nm_limpa_alfa($this->servicio_art_); }
              if (isset($this->cuenta_contable_)) { $this->nm_limpa_alfa($this->cuenta_contable_); }
              if (isset($this->tipo_cuenta_asiento_)) { $this->nm_limpa_alfa($this->tipo_cuenta_asiento_); }
              if (isset($this->cuenta_nif_deb_)) { $this->nm_limpa_alfa($this->cuenta_nif_deb_); }
              if (isset($this->cuenta_nif_cre_)) { $this->nm_limpa_alfa($this->cuenta_nif_cre_); }
              if (isset($this->cuenta_trib_deb_)) { $this->nm_limpa_alfa($this->cuenta_trib_deb_); }
              if (isset($this->cuenta_trib_cre_)) { $this->nm_limpa_alfa($this->cuenta_trib_cre_); }
              if (isset($this->porcentaje_)) { $this->nm_limpa_alfa($this->porcentaje_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

                  $this->NM_ajax_info['fldList']['id_master_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['id_master_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_master_)));
                  $this->NM_ajax_info['fldList']['id_master_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_master_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_master_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_master_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_master_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_master_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array(); 
}
if ($this->id_master_ != "" && $this->servicio_art_ != "" && $this->servicio_art_ != "" && $this->id_master_ != "")
{ 
   $this->nm_clear_val("id_master_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("id_master_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT servicio_art, (if((select movimiento from relacion_tcuenta_tmovimiento where id=$this->id_master_)=23,(SELECT n.nombre  FROM rh_novedades as n WHERE n.idnovedades = '$this->servicio_art_' limit 1),(SELECT concat(d.referencia_anter,' - ',d.nombre)  FROM articulo as d  WHERE d.idarticulo = '$this->servicio_art_' limit 1)))  FROM detalle_servicos_tmovimiento where id_master=$this->id_master_  ORDER BY servicio_art";

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'][] = $rs->fields[0];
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
              if (key($aValData) == form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($this->servicio_art_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_servicio_art_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['servicio_art_' . $this->nmgp_refresh_row]['type']    = 'select';
                  $this->NM_ajax_info['fldList']['servicio_art_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->servicio_art_)));
                  $this->NM_ajax_info['fldList']['servicio_art_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_servicio_art_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['servicio_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['servicio_art_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['servicio_art_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['servicio_art_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['cuenta_contable_'] = $this->cuenta_contable_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_contable_ = $aRecData['cuenta_contable_'];
   $this->nm_clear_val("cuenta_contable_");
   $aRecData['cuenta_contable_'] = $this->cuenta_contable_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND id_puc = " . $aRecData['cuenta_contable_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_contable_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'][] = $rs->fields[0];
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
              $SV_cmp = $this->cuenta_contable_;
              $this->nm_clear_val("cuenta_contable_");
              if (isset($aLookupDados[$this->cuenta_contable_]))
              {
                  $val_output = $aLookupDados[$this->cuenta_contable_];
              }
              $this->cuenta_contable_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['cuenta_contable__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_cuenta_contable_ = $val_output;

                  $this->NM_ajax_info['fldList']['cuenta_contable_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['cuenta_contable_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cuenta_contable_)));
                  $this->NM_ajax_info['fldList']['cuenta_contable_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cuenta_contable_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_contable_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_contable_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_contable_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_contable_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new_ = "&nbsp;" ;  
          } 
          else 
          { 
              $new_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new_ . "</font></a>";
                  $this->NM_ajax_info['fldList']['new_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
                  $this->NM_ajax_info['fldList']['new_' . $this->nmgp_refresh_row]['imgHtml'] = $sTmpImgHtml;
                  $this->NM_ajax_info['fldList']['new_' . $this->nmgp_refresh_row]['valList'] = array();
                  $this->NM_ajax_info['fldList']['new_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_new_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['new_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['new_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['new_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['new_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $aLookup = array();
$aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string('1') => str_replace('<', '&lt;',form_detalle_servicio_tmovimiento_pack_protect_string("DEBITO")));
$aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string('2') => str_replace('<', '&lt;',form_detalle_servicio_tmovimiento_pack_protect_string("CREDITO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_'][] = '2';
          $sLabelTemp = '';
          foreach ($aLookup as $aValData)
          {
              if (key($aValData) == form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($this->tipo_cuenta_asiento_)))
              {
                  $sLabelTemp = current($aValData);
              }
          }
          $tmpLabel_tipo_cuenta_asiento_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row]['type']    = 'radio';
                  $this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->tipo_cuenta_asiento_)));
                  $this->NM_ajax_info['fldList']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_tipo_cuenta_asiento_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['tipo_cuenta_asiento_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_deb_ = $aRecData['cuenta_nif_deb_'];
   $this->nm_clear_val("cuenta_nif_deb_");
   $aRecData['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_deb_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'][] = $rs->fields[0];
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
              $SV_cmp = $this->cuenta_nif_deb_;
              $this->nm_clear_val("cuenta_nif_deb_");
              if (isset($aLookupDados[$this->cuenta_nif_deb_]))
              {
                  $val_output = $aLookupDados[$this->cuenta_nif_deb_];
              }
              $this->cuenta_nif_deb_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['cuenta_nif_deb__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_cuenta_nif_deb_ = $val_output;

                  $this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cuenta_nif_deb_)));
                  $this->NM_ajax_info['fldList']['cuenta_nif_deb_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cuenta_nif_deb_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_nif_deb_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_nif_deb_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_nif_deb_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_nif_deb_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new1_ = "&nbsp;" ;  
          } 
          else 
          { 
              $new1_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new1_ . "</font></a>";
                  $this->NM_ajax_info['fldList']['new1_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
                  $this->NM_ajax_info['fldList']['new1_' . $this->nmgp_refresh_row]['imgHtml'] = $sTmpImgHtml;
                  $this->NM_ajax_info['fldList']['new1_' . $this->nmgp_refresh_row]['valList'] = array();
                  $this->NM_ajax_info['fldList']['new1_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_new1_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['new1_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['new1_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['new1_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['new1_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_cre_ = $aRecData['cuenta_nif_cre_'];
   $this->nm_clear_val("cuenta_nif_cre_");
   $aRecData['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_cre_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'][] = $rs->fields[0];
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
              $SV_cmp = $this->cuenta_nif_cre_;
              $this->nm_clear_val("cuenta_nif_cre_");
              if (isset($aLookupDados[$this->cuenta_nif_cre_]))
              {
                  $val_output = $aLookupDados[$this->cuenta_nif_cre_];
              }
              $this->cuenta_nif_cre_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['cuenta_nif_cre__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_cuenta_nif_cre_ = $val_output;

                  $this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cuenta_nif_cre_)));
                  $this->NM_ajax_info['fldList']['cuenta_nif_cre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cuenta_nif_cre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_nif_cre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_nif_cre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_nif_cre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_nif_cre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new2_ = "&nbsp;" ;  
          } 
          else 
          { 
              $new2_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new2_ . "</font></a>";
                  $this->NM_ajax_info['fldList']['new2_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
                  $this->NM_ajax_info['fldList']['new2_' . $this->nmgp_refresh_row]['imgHtml'] = $sTmpImgHtml;
                  $this->NM_ajax_info['fldList']['new2_' . $this->nmgp_refresh_row]['valList'] = array();
                  $this->NM_ajax_info['fldList']['new2_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input($tmpLabel_new2_));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['new2_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['new2_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['new2_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['new2_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_deb_ = $aRecData['cuenta_trib_deb_'];
   $this->nm_clear_val("cuenta_trib_deb_");
   $aRecData['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_deb_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'][] = $rs->fields[0];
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
              $SV_cmp = $this->cuenta_trib_deb_;
              $this->nm_clear_val("cuenta_trib_deb_");
              if (isset($aLookupDados[$this->cuenta_trib_deb_]))
              {
                  $val_output = $aLookupDados[$this->cuenta_trib_deb_];
              }
              $this->cuenta_trib_deb_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['cuenta_trib_deb__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_cuenta_trib_deb_ = $val_output;

                  $this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cuenta_trib_deb_)));
                  $this->NM_ajax_info['fldList']['cuenta_trib_deb_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cuenta_trib_deb_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_trib_deb_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_trib_deb_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_trib_deb_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_trib_deb_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

              $aLookup = array();
              $aRecData['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_cre_ = $aRecData['cuenta_trib_cre_'];
   $this->nm_clear_val("cuenta_trib_cre_");
   $aRecData['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_cre_'])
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
              $aLookup[] = array(form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_detalle_servicio_tmovimiento_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'][] = $rs->fields[0];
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
              $SV_cmp = $this->cuenta_trib_cre_;
              $this->nm_clear_val("cuenta_trib_cre_");
              if (isset($aLookupDados[$this->cuenta_trib_cre_]))
              {
                  $val_output = $aLookupDados[$this->cuenta_trib_cre_];
              }
              $this->cuenta_trib_cre_ = $SV_cmp;
          }
          $this->NM_ajax_info['fldList']['cuenta_trib_cre__autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          $tmpLabel_cuenta_trib_cre_ = $val_output;

                  $this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cuenta_trib_cre_)));
                  $this->NM_ajax_info['fldList']['cuenta_trib_cre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cuenta_trib_cre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_trib_cre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_trib_cre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuenta_trib_cre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuenta_trib_cre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['porcentaje_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['porcentaje_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->porcentaje_)));
                  $this->NM_ajax_info['fldList']['porcentaje_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_porcentaje_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['porcentaje_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['porcentaje_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['porcentaje_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['porcentaje_' . $this->nmgp_refresh_row] = "on";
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
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] == ",") 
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
                          form_detalle_servicio_tmovimiento_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] + 1; 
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] == ",")
        {
           $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_master_ = $this->id_master_;
}
  if($this->id_master_  > 0){
 
      $nm_select = "select movimiento from relacion_tcuenta_tmovimiento where id=$this->id_master_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_maestro = array();
     if ($this->id_master_ != "")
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
                      $this->ds_maestro[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_maestro = false;
          $this->ds_maestro_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$mov_int=$this->ds_maestro[0][0];

if($mov_int==23){
	$this->nmgp_cmp_hidden["nombre_int"] = "off"; $this->NM_ajax_info['fieldDisplay']['nombre_int'] = 'off';
	$this->nmgp_cmp_hidden["nombre_nov"] = "on"; $this->NM_ajax_info['fieldDisplay']['nombre_nov'] = 'on';
}
else{
	$this->nmgp_cmp_hidden["nombre_nov"] = "off"; $this->NM_ajax_info['fieldDisplay']['nombre_nov'] = 'off';
	$this->nmgp_cmp_hidden["nombre_int"] = "on"; $this->NM_ajax_info['fieldDisplay']['nombre_int'] = 'on';	

}
	}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_master_ != $this->id_master_ || (isset($bFlagRead_id_master_) && $bFlagRead_id_master_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_master_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['id_master_' . $this->nmgp_refresh_row]['valList'] = array($this->id_master_);
        $this->NM_ajax_changed['id_master_'] = true;
    }
}
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['parms'] = "id_?#?$this->id_?@?"; 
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
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_detalle_servicio_tmovimiento']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_qtd_reg'];
      }
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_detalle_servicio_tmovimiento = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter'] . ")";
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_detalle_servicio_tmovimiento = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] = $qt_geral_reg_form_detalle_servicio_tmovimiento;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = 0; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_detalle_servicio_tmovimiento = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_detalle_servicio_tmovimiento) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] > $qt_geral_reg_form_detalle_servicio_tmovimiento)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = $qt_geral_reg_form_detalle_servicio_tmovimiento - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = ($qt_geral_reg_form_detalle_servicio_tmovimiento + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_I_E'] = 0; 
      }
      $Cmps_ord_def = array();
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id, id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, id_master, servicio_art, cuenta_contable, tipo_cuenta_asiento, tipo_retencion, cuenta_nif_deb, cuenta_nif_cre, cuenta_trib_deb, cuenta_trib_cre, porcentaje from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start']) ;  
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
          if ($rs->EOF && $this->nmgp_botoes['new'] != "on" && !$this->proc_fast_search)
          {
              $this->nmgp_form_empty = true;
          }
          if ($rs->EOF)
          {
              $sc_seq_vert = 0; 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_'] = $this->id_;
              $this->id_master_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_master_'] = $this->id_master_;
              $this->servicio_art_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['servicio_art_'] = $this->servicio_art_;
              $this->cuenta_contable_ = $rs->fields[3] ; 
              $this->nmgp_dados_select['cuenta_contable_'] = $this->cuenta_contable_;
              $this->tipo_cuenta_asiento_ = $rs->fields[4] ; 
              $this->nmgp_dados_select['tipo_cuenta_asiento_'] = $this->tipo_cuenta_asiento_;
              $this->tipo_retencion_ = $rs->fields[5] ; 
              $this->nmgp_dados_select['tipo_retencion_'] = $this->tipo_retencion_;
              $this->cuenta_nif_deb_ = $rs->fields[6] ; 
              $this->nmgp_dados_select['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
              $this->cuenta_nif_cre_ = $rs->fields[7] ; 
              $this->nmgp_dados_select['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
              $this->cuenta_trib_deb_ = $rs->fields[8] ; 
              $this->nmgp_dados_select['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
              $this->cuenta_trib_cre_ = $rs->fields[9] ; 
              $this->nmgp_dados_select['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
              $this->porcentaje_ = trim($rs->fields[10]) ; 
              $this->nmgp_dados_select['porcentaje_'] = $this->porcentaje_;
              $this->new_ = isset($GLOBALS['new_' . $sc_seq_vert]) ? $GLOBALS['new_' . $sc_seq_vert] : '';
              $this->new1_ = isset($GLOBALS['new1_' . $sc_seq_vert]) ? $GLOBALS['new1_' . $sc_seq_vert] : '';
              $this->new2_ = isset($GLOBALS['new2_' . $sc_seq_vert]) ? $GLOBALS['new2_' . $sc_seq_vert] : '';
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_ = (string)$this->id_; 
              $this->id_master_ = (string)$this->id_master_; 
              $this->servicio_art_ = (string)$this->servicio_art_; 
              $this->cuenta_contable_ = (string)$this->cuenta_contable_; 
              $this->tipo_cuenta_asiento_ = (string)$this->tipo_cuenta_asiento_; 
              $this->tipo_retencion_ = (string)$this->tipo_retencion_; 
              $this->cuenta_nif_deb_ = (string)$this->cuenta_nif_deb_; 
              $this->cuenta_nif_cre_ = (string)$this->cuenta_nif_cre_; 
              $this->cuenta_trib_deb_ = (string)$this->cuenta_trib_deb_; 
              $this->cuenta_trib_cre_ = (string)$this->cuenta_trib_cre_; 
              $this->porcentaje_ = (strpos(strtolower($this->porcentaje_), "e")) ? (float)$this->porcentaje_ : $this->porcentaje_; 
              $this->porcentaje_ = (string)$this->porcentaje_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['parms'] = "id_?#?$this->id_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_master_'] =  $this->id_master_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['servicio_art_'] =  $this->servicio_art_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_contable_'] =  $this->cuenta_contable_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new_'] =  $this->new_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_cuenta_asiento_'] =  $this->tipo_cuenta_asiento_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_deb_'] =  $this->cuenta_nif_deb_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new1_'] =  $this->new1_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_cre_'] =  $this->cuenta_nif_cre_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new2_'] =  $this->new2_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_deb_'] =  $this->cuenta_trib_deb_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_cre_'] =  $this->cuenta_trib_cre_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['porcentaje_'] =  $this->porcentaje_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_retencion_'] =  $this->tipo_retencion_; 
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
          ksort ($this->form_vert_form_detalle_servicio_tmovimiento); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] < (($qt_geral_reg_form_detalle_servicio_tmovimiento + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opcao'] = '';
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
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_multi']) 
          { 
          } 
          else 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->id_ = "";  
              $this->id_master_ = "";  
              $this->servicio_art_ = "";  
              $this->cuenta_contable_ = "";  
              $this->tipo_cuenta_asiento_ = "";  
              $this->cuenta_nif_deb_ = "";  
              $this->cuenta_nif_cre_ = "";  
              $this->cuenta_trib_deb_ = "";  
              $this->cuenta_trib_cre_ = "";  
              $this->porcentaje_ = "";  
              $this->new_ = "";  
              $this->new1_ = "";  
              $this->new2_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_master_'] =  $this->id_master_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['servicio_art_'] =  $this->servicio_art_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_contable_'] =  $this->cuenta_contable_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new_'] =  $this->new_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_cuenta_asiento_'] =  $this->tipo_cuenta_asiento_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_deb_'] =  $this->cuenta_nif_deb_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new1_'] =  $this->new1_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_cre_'] =  $this->cuenta_nif_cre_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new2_'] =  $this->new2_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_deb_'] =  $this->cuenta_trib_deb_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_cre_'] =  $this->cuenta_trib_cre_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['porcentaje_'] =  $this->porcentaje_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_retencion_'] =  $this->tipo_retencion_; 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['id_master']['0'] =  $nmgp_dados_select['id_master_'];
           $this->SC_log_arr['fields']['servicio_art']['0'] =  $nmgp_dados_select['servicio_art_'];
           $this->SC_log_arr['fields']['cuenta_contable']['0'] =  $nmgp_dados_select['cuenta_contable_'];
           $this->SC_log_arr['fields']['tipo_cuenta_asiento']['0'] =  $nmgp_dados_select['tipo_cuenta_asiento_'];
           $this->SC_log_arr['fields']['tipo_retencion']['0'] =  $nmgp_dados_select['tipo_retencion_'];
           $this->SC_log_arr['fields']['cuenta_nif_deb']['0'] =  $nmgp_dados_select['cuenta_nif_deb_'];
           $this->SC_log_arr['fields']['cuenta_nif_cre']['0'] =  $nmgp_dados_select['cuenta_nif_cre_'];
           $this->SC_log_arr['fields']['cuenta_trib_deb']['0'] =  $nmgp_dados_select['cuenta_trib_deb_'];
           $this->SC_log_arr['fields']['cuenta_trib_cre']['0'] =  $nmgp_dados_select['cuenta_trib_cre_'];
           $this->SC_log_arr['fields']['porcentaje']['0'] =  $nmgp_dados_select['porcentaje_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_master']['1'] =  $this->id_master_;
       $this->SC_log_arr['fields']['servicio_art']['1'] =  $this->servicio_art_;
       $this->SC_log_arr['fields']['cuenta_contable']['1'] =  $this->cuenta_contable_;
       $this->SC_log_arr['fields']['tipo_cuenta_asiento']['1'] =  $this->tipo_cuenta_asiento_;
       $this->SC_log_arr['fields']['tipo_retencion']['1'] =  $this->tipo_retencion_;
       $this->SC_log_arr['fields']['cuenta_nif_deb']['1'] =  $this->cuenta_nif_deb_;
       $this->SC_log_arr['fields']['cuenta_nif_cre']['1'] =  $this->cuenta_nif_cre_;
       $this->SC_log_arr['fields']['cuenta_trib_deb']['1'] =  $this->cuenta_trib_deb_;
       $this->SC_log_arr['fields']['cuenta_trib_cre']['1'] =  $this->cuenta_trib_cre_;
       $this->SC_log_arr['fields']['porcentaje']['1'] =  $this->porcentaje_;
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
       $Log_labels['id_master'] =  "Id Master";
       $Log_labels['servicio_art'] =  "Concepto";
       $Log_labels['cuenta_contable'] =  "Cuenta Contable";
       $Log_labels['tipo_cuenta_asiento'] =  "Tipo Cuenta Asiento";
       $Log_labels['tipo_retencion'] =  "Tipo Retencion";
       $Log_labels['cuenta_nif_deb'] =  "Cuenta NIIF Debito";
       $Log_labels['cuenta_nif_cre'] =  "Cuenta NIIF Credito";
       $Log_labels['cuenta_trib_deb'] =  "Cta. Tributaria Debito";
       $Log_labels['cuenta_trib_cre'] =  "Cta. Tributaria Credito";
       $Log_labels['porcentaje'] =  "Porcentaje (%)";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function actualizar_linea($cta2=0, $cta3=0, $cta4=0, $cta5=0, $cta6=0)
{
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  
 
      $nm_select = "select movimiento from relacion_tcuenta_tmovimiento where id=$this->id_master_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsf = array();
     if ($this->id_master_ != "")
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
$mv_new=$this->dsf[0][0];

 
      $nm_select = "select cambio_sub from empresa_matriz limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dse = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
;
$new_sub=$this->dse[0][0];

if($cta2>0){
	$cta2=$cta2;
}else{
	$cta2=0;
}

if($cta3>0){
	$cta3=$cta3;
}else{
	$cta3=0;
}
if($cta4>0){
	$cta4=$cta4;
}else{
	$cta4=0;
}
if($cta5>0){
	$cta5=$cta5;
}else{
	$cta5=0;
}

if($cta6>0){
	$cta6=$cta6;
}else{
	$cta6=0;
}


     $nm_select ="UPDATE detalle_servicos_tmovimiento SET cuenta_contable=$cta2, tipo_cuenta_asiento=$this->tipo_cuenta_asiento_ , cuenta_nif_deb=$cta3,cuenta_nif_cre=$cta4, cuenta_trib_deb = $cta5 , cuenta_trib_cre = $cta6, porcentaje = $this->porcentaje_  WHERE id=$this->id_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_detalle_servicio_tmovimiento_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
}
function cuenta_contable__onChange()
{
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  
$original_cuenta_contable_ = $this->cuenta_contable_;
$original_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$original_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$original_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$original_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$original_id_master_ = $this->id_master_;
$original_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$original_porcentaje_ = $this->porcentaje_;
$original_id_ = $this->id_;

$this->actualizar_linea($this->cuenta_contable_ ,$this->cuenta_nif_deb_ ,$this->cuenta_nif_cre_ ,$this->cuenta_trib_deb_ ,$this->cuenta_trib_cre_ );

$modificado_cuenta_contable_ = $this->cuenta_contable_;
$modificado_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$modificado_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$modificado_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$modificado_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$modificado_id_master_ = $this->id_master_;
$modificado_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$modificado_porcentaje_ = $this->porcentaje_;
$modificado_id_ = $this->id_;
$this->nm_formatar_campos('cuenta_contable_', 'cuenta_nif_deb_', 'cuenta_nif_cre_', 'cuenta_trib_deb_', 'cuenta_trib_cre_', 'id_master_', 'tipo_cuenta_asiento_', 'porcentaje_', 'id_');
$this->nmgp_refresh_fields = array();
if ($original_cuenta_contable_ !== $modificado_cuenta_contable_ || isset($this->nmgp_cmp_readonly['cuenta_contable_']) || (isset($bFlagRead_cuenta_contable_) && $bFlagRead_cuenta_contable_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_contable_';
    $this->NM_ajax_changed['cuenta_contable_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_deb_ !== $modificado_cuenta_nif_deb_ || isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) || (isset($bFlagRead_cuenta_nif_deb_) && $bFlagRead_cuenta_nif_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_deb_';
    $this->NM_ajax_changed['cuenta_nif_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_cre_ !== $modificado_cuenta_nif_cre_ || isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) || (isset($bFlagRead_cuenta_nif_cre_) && $bFlagRead_cuenta_nif_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_cre_';
    $this->NM_ajax_changed['cuenta_nif_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_deb_ !== $modificado_cuenta_trib_deb_ || isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) || (isset($bFlagRead_cuenta_trib_deb_) && $bFlagRead_cuenta_trib_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_deb_';
    $this->NM_ajax_changed['cuenta_trib_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_cre_ !== $modificado_cuenta_trib_cre_ || isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) || (isset($bFlagRead_cuenta_trib_cre_) && $bFlagRead_cuenta_trib_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_cre_';
    $this->NM_ajax_changed['cuenta_trib_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_master_ !== $modificado_id_master_ || isset($this->nmgp_cmp_readonly['id_master_']) || (isset($bFlagRead_id_master_) && $bFlagRead_id_master_))
{
    $this->nmgp_refresh_fields[] = 'id_master_';
    $this->NM_ajax_changed['id_master_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_cuenta_asiento_ !== $modificado_tipo_cuenta_asiento_ || isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) || (isset($bFlagRead_tipo_cuenta_asiento_) && $bFlagRead_tipo_cuenta_asiento_))
{
    $this->nmgp_refresh_fields[] = 'tipo_cuenta_asiento_';
    $this->NM_ajax_changed['tipo_cuenta_asiento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_porcentaje_ !== $modificado_porcentaje_ || isset($this->nmgp_cmp_readonly['porcentaje_']) || (isset($bFlagRead_porcentaje_) && $bFlagRead_porcentaje_))
{
    $this->nmgp_refresh_fields[] = 'porcentaje_';
    $this->NM_ajax_changed['porcentaje_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'cuenta';
form_detalle_servicio_tmovimiento_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
}
function cuenta_nif_cre__onChange()
{
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  
$original_cuenta_contable_ = $this->cuenta_contable_;
$original_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$original_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$original_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$original_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$original_id_master_ = $this->id_master_;
$original_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$original_porcentaje_ = $this->porcentaje_;
$original_id_ = $this->id_;

$this->actualizar_linea($this->cuenta_contable_ ,$this->cuenta_nif_deb_ ,$this->cuenta_nif_cre_ ,$this->cuenta_trib_deb_ ,$this->cuenta_trib_cre_ );

$modificado_cuenta_contable_ = $this->cuenta_contable_;
$modificado_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$modificado_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$modificado_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$modificado_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$modificado_id_master_ = $this->id_master_;
$modificado_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$modificado_porcentaje_ = $this->porcentaje_;
$modificado_id_ = $this->id_;
$this->nm_formatar_campos('cuenta_contable_', 'cuenta_nif_deb_', 'cuenta_nif_cre_', 'cuenta_trib_deb_', 'cuenta_trib_cre_', 'id_master_', 'tipo_cuenta_asiento_', 'porcentaje_', 'id_');
$this->nmgp_refresh_fields = array();
if ($original_cuenta_contable_ !== $modificado_cuenta_contable_ || isset($this->nmgp_cmp_readonly['cuenta_contable_']) || (isset($bFlagRead_cuenta_contable_) && $bFlagRead_cuenta_contable_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_contable_';
    $this->NM_ajax_changed['cuenta_contable_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_deb_ !== $modificado_cuenta_nif_deb_ || isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) || (isset($bFlagRead_cuenta_nif_deb_) && $bFlagRead_cuenta_nif_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_deb_';
    $this->NM_ajax_changed['cuenta_nif_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_cre_ !== $modificado_cuenta_nif_cre_ || isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) || (isset($bFlagRead_cuenta_nif_cre_) && $bFlagRead_cuenta_nif_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_cre_';
    $this->NM_ajax_changed['cuenta_nif_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_deb_ !== $modificado_cuenta_trib_deb_ || isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) || (isset($bFlagRead_cuenta_trib_deb_) && $bFlagRead_cuenta_trib_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_deb_';
    $this->NM_ajax_changed['cuenta_trib_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_cre_ !== $modificado_cuenta_trib_cre_ || isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) || (isset($bFlagRead_cuenta_trib_cre_) && $bFlagRead_cuenta_trib_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_cre_';
    $this->NM_ajax_changed['cuenta_trib_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_master_ !== $modificado_id_master_ || isset($this->nmgp_cmp_readonly['id_master_']) || (isset($bFlagRead_id_master_) && $bFlagRead_id_master_))
{
    $this->nmgp_refresh_fields[] = 'id_master_';
    $this->NM_ajax_changed['id_master_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_cuenta_asiento_ !== $modificado_tipo_cuenta_asiento_ || isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) || (isset($bFlagRead_tipo_cuenta_asiento_) && $bFlagRead_tipo_cuenta_asiento_))
{
    $this->nmgp_refresh_fields[] = 'tipo_cuenta_asiento_';
    $this->NM_ajax_changed['tipo_cuenta_asiento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_porcentaje_ !== $modificado_porcentaje_ || isset($this->nmgp_cmp_readonly['porcentaje_']) || (isset($bFlagRead_porcentaje_) && $bFlagRead_porcentaje_))
{
    $this->nmgp_refresh_fields[] = 'porcentaje_';
    $this->NM_ajax_changed['porcentaje_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'cuenta';
form_detalle_servicio_tmovimiento_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
}
function cuenta_nif_deb__onChange()
{
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  
$original_cuenta_contable_ = $this->cuenta_contable_;
$original_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$original_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$original_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$original_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$original_id_master_ = $this->id_master_;
$original_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$original_porcentaje_ = $this->porcentaje_;
$original_id_ = $this->id_;

$this->actualizar_linea($this->cuenta_contable_ ,$this->cuenta_nif_deb_ ,$this->cuenta_nif_cre_ ,$this->cuenta_trib_deb_ ,$this->cuenta_trib_cre_ );

$modificado_cuenta_contable_ = $this->cuenta_contable_;
$modificado_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$modificado_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$modificado_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$modificado_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$modificado_id_master_ = $this->id_master_;
$modificado_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$modificado_porcentaje_ = $this->porcentaje_;
$modificado_id_ = $this->id_;
$this->nm_formatar_campos('cuenta_contable_', 'cuenta_nif_deb_', 'cuenta_nif_cre_', 'cuenta_trib_deb_', 'cuenta_trib_cre_', 'id_master_', 'tipo_cuenta_asiento_', 'porcentaje_', 'id_');
$this->nmgp_refresh_fields = array();
if ($original_cuenta_contable_ !== $modificado_cuenta_contable_ || isset($this->nmgp_cmp_readonly['cuenta_contable_']) || (isset($bFlagRead_cuenta_contable_) && $bFlagRead_cuenta_contable_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_contable_';
    $this->NM_ajax_changed['cuenta_contable_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_deb_ !== $modificado_cuenta_nif_deb_ || isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) || (isset($bFlagRead_cuenta_nif_deb_) && $bFlagRead_cuenta_nif_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_deb_';
    $this->NM_ajax_changed['cuenta_nif_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_cre_ !== $modificado_cuenta_nif_cre_ || isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) || (isset($bFlagRead_cuenta_nif_cre_) && $bFlagRead_cuenta_nif_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_cre_';
    $this->NM_ajax_changed['cuenta_nif_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_deb_ !== $modificado_cuenta_trib_deb_ || isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) || (isset($bFlagRead_cuenta_trib_deb_) && $bFlagRead_cuenta_trib_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_deb_';
    $this->NM_ajax_changed['cuenta_trib_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_cre_ !== $modificado_cuenta_trib_cre_ || isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) || (isset($bFlagRead_cuenta_trib_cre_) && $bFlagRead_cuenta_trib_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_cre_';
    $this->NM_ajax_changed['cuenta_trib_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_master_ !== $modificado_id_master_ || isset($this->nmgp_cmp_readonly['id_master_']) || (isset($bFlagRead_id_master_) && $bFlagRead_id_master_))
{
    $this->nmgp_refresh_fields[] = 'id_master_';
    $this->NM_ajax_changed['id_master_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_cuenta_asiento_ !== $modificado_tipo_cuenta_asiento_ || isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) || (isset($bFlagRead_tipo_cuenta_asiento_) && $bFlagRead_tipo_cuenta_asiento_))
{
    $this->nmgp_refresh_fields[] = 'tipo_cuenta_asiento_';
    $this->NM_ajax_changed['tipo_cuenta_asiento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_porcentaje_ !== $modificado_porcentaje_ || isset($this->nmgp_cmp_readonly['porcentaje_']) || (isset($bFlagRead_porcentaje_) && $bFlagRead_porcentaje_))
{
    $this->nmgp_refresh_fields[] = 'porcentaje_';
    $this->NM_ajax_changed['porcentaje_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'cuenta';
form_detalle_servicio_tmovimiento_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
}
function cuenta_trib_cre__onChange()
{
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  
$original_cuenta_contable_ = $this->cuenta_contable_;
$original_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$original_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$original_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$original_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$original_id_master_ = $this->id_master_;
$original_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$original_porcentaje_ = $this->porcentaje_;
$original_id_ = $this->id_;

$this->actualizar_linea($this->cuenta_contable_ ,$this->cuenta_nif_deb_ ,$this->cuenta_nif_cre_ ,$this->cuenta_trib_deb_ ,$this->cuenta_trib_cre_ );

$modificado_cuenta_contable_ = $this->cuenta_contable_;
$modificado_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$modificado_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$modificado_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$modificado_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$modificado_id_master_ = $this->id_master_;
$modificado_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$modificado_porcentaje_ = $this->porcentaje_;
$modificado_id_ = $this->id_;
$this->nm_formatar_campos('cuenta_contable_', 'cuenta_nif_deb_', 'cuenta_nif_cre_', 'cuenta_trib_deb_', 'cuenta_trib_cre_', 'id_master_', 'tipo_cuenta_asiento_', 'porcentaje_', 'id_');
$this->nmgp_refresh_fields = array();
if ($original_cuenta_contable_ !== $modificado_cuenta_contable_ || isset($this->nmgp_cmp_readonly['cuenta_contable_']) || (isset($bFlagRead_cuenta_contable_) && $bFlagRead_cuenta_contable_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_contable_';
    $this->NM_ajax_changed['cuenta_contable_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_deb_ !== $modificado_cuenta_nif_deb_ || isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) || (isset($bFlagRead_cuenta_nif_deb_) && $bFlagRead_cuenta_nif_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_deb_';
    $this->NM_ajax_changed['cuenta_nif_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_cre_ !== $modificado_cuenta_nif_cre_ || isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) || (isset($bFlagRead_cuenta_nif_cre_) && $bFlagRead_cuenta_nif_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_cre_';
    $this->NM_ajax_changed['cuenta_nif_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_deb_ !== $modificado_cuenta_trib_deb_ || isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) || (isset($bFlagRead_cuenta_trib_deb_) && $bFlagRead_cuenta_trib_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_deb_';
    $this->NM_ajax_changed['cuenta_trib_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_cre_ !== $modificado_cuenta_trib_cre_ || isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) || (isset($bFlagRead_cuenta_trib_cre_) && $bFlagRead_cuenta_trib_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_cre_';
    $this->NM_ajax_changed['cuenta_trib_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_master_ !== $modificado_id_master_ || isset($this->nmgp_cmp_readonly['id_master_']) || (isset($bFlagRead_id_master_) && $bFlagRead_id_master_))
{
    $this->nmgp_refresh_fields[] = 'id_master_';
    $this->NM_ajax_changed['id_master_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_cuenta_asiento_ !== $modificado_tipo_cuenta_asiento_ || isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) || (isset($bFlagRead_tipo_cuenta_asiento_) && $bFlagRead_tipo_cuenta_asiento_))
{
    $this->nmgp_refresh_fields[] = 'tipo_cuenta_asiento_';
    $this->NM_ajax_changed['tipo_cuenta_asiento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_porcentaje_ !== $modificado_porcentaje_ || isset($this->nmgp_cmp_readonly['porcentaje_']) || (isset($bFlagRead_porcentaje_) && $bFlagRead_porcentaje_))
{
    $this->nmgp_refresh_fields[] = 'porcentaje_';
    $this->NM_ajax_changed['porcentaje_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'cuenta';
form_detalle_servicio_tmovimiento_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
}
function cuenta_trib_deb__onChange()
{
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  
$original_cuenta_contable_ = $this->cuenta_contable_;
$original_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$original_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$original_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$original_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$original_id_master_ = $this->id_master_;
$original_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$original_porcentaje_ = $this->porcentaje_;
$original_id_ = $this->id_;

$this->actualizar_linea($this->cuenta_contable_ ,$this->cuenta_nif_deb_ ,$this->cuenta_nif_cre_ ,$this->cuenta_trib_deb_ ,$this->cuenta_trib_cre_ );

$modificado_cuenta_contable_ = $this->cuenta_contable_;
$modificado_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$modificado_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$modificado_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$modificado_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$modificado_id_master_ = $this->id_master_;
$modificado_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$modificado_porcentaje_ = $this->porcentaje_;
$modificado_id_ = $this->id_;
$this->nm_formatar_campos('cuenta_contable_', 'cuenta_nif_deb_', 'cuenta_nif_cre_', 'cuenta_trib_deb_', 'cuenta_trib_cre_', 'id_master_', 'tipo_cuenta_asiento_', 'porcentaje_', 'id_');
$this->nmgp_refresh_fields = array();
if ($original_cuenta_contable_ !== $modificado_cuenta_contable_ || isset($this->nmgp_cmp_readonly['cuenta_contable_']) || (isset($bFlagRead_cuenta_contable_) && $bFlagRead_cuenta_contable_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_contable_';
    $this->NM_ajax_changed['cuenta_contable_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_deb_ !== $modificado_cuenta_nif_deb_ || isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) || (isset($bFlagRead_cuenta_nif_deb_) && $bFlagRead_cuenta_nif_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_deb_';
    $this->NM_ajax_changed['cuenta_nif_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_cre_ !== $modificado_cuenta_nif_cre_ || isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) || (isset($bFlagRead_cuenta_nif_cre_) && $bFlagRead_cuenta_nif_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_cre_';
    $this->NM_ajax_changed['cuenta_nif_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_deb_ !== $modificado_cuenta_trib_deb_ || isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) || (isset($bFlagRead_cuenta_trib_deb_) && $bFlagRead_cuenta_trib_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_deb_';
    $this->NM_ajax_changed['cuenta_trib_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_cre_ !== $modificado_cuenta_trib_cre_ || isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) || (isset($bFlagRead_cuenta_trib_cre_) && $bFlagRead_cuenta_trib_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_cre_';
    $this->NM_ajax_changed['cuenta_trib_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_master_ !== $modificado_id_master_ || isset($this->nmgp_cmp_readonly['id_master_']) || (isset($bFlagRead_id_master_) && $bFlagRead_id_master_))
{
    $this->nmgp_refresh_fields[] = 'id_master_';
    $this->NM_ajax_changed['id_master_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_cuenta_asiento_ !== $modificado_tipo_cuenta_asiento_ || isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) || (isset($bFlagRead_tipo_cuenta_asiento_) && $bFlagRead_tipo_cuenta_asiento_))
{
    $this->nmgp_refresh_fields[] = 'tipo_cuenta_asiento_';
    $this->NM_ajax_changed['tipo_cuenta_asiento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_porcentaje_ !== $modificado_porcentaje_ || isset($this->nmgp_cmp_readonly['porcentaje_']) || (isset($bFlagRead_porcentaje_) && $bFlagRead_porcentaje_))
{
    $this->nmgp_refresh_fields[] = 'porcentaje_';
    $this->NM_ajax_changed['porcentaje_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'cuenta';
form_detalle_servicio_tmovimiento_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
}
function tipo_cuenta_asiento__onClick()
{
$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'on';
  
$original_cuenta_contable_ = $this->cuenta_contable_;
$original_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$original_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$original_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$original_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$original_id_master_ = $this->id_master_;
$original_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$original_porcentaje_ = $this->porcentaje_;
$original_id_ = $this->id_;

$this->actualizar_linea($this->cuenta_contable_ ,$this->cuenta_nif_deb_ ,$this->cuenta_nif_cre_ ,$this->cuenta_trib_deb_ ,$this->cuenta_trib_cre_ );

$modificado_cuenta_contable_ = $this->cuenta_contable_;
$modificado_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
$modificado_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
$modificado_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
$modificado_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
$modificado_id_master_ = $this->id_master_;
$modificado_tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_;
$modificado_porcentaje_ = $this->porcentaje_;
$modificado_id_ = $this->id_;
$this->nm_formatar_campos('cuenta_contable_', 'cuenta_nif_deb_', 'cuenta_nif_cre_', 'cuenta_trib_deb_', 'cuenta_trib_cre_', 'id_master_', 'tipo_cuenta_asiento_', 'porcentaje_', 'id_');
$this->nmgp_refresh_fields = array();
if ($original_cuenta_contable_ !== $modificado_cuenta_contable_ || isset($this->nmgp_cmp_readonly['cuenta_contable_']) || (isset($bFlagRead_cuenta_contable_) && $bFlagRead_cuenta_contable_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_contable_';
    $this->NM_ajax_changed['cuenta_contable_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_deb_ !== $modificado_cuenta_nif_deb_ || isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) || (isset($bFlagRead_cuenta_nif_deb_) && $bFlagRead_cuenta_nif_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_deb_';
    $this->NM_ajax_changed['cuenta_nif_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_nif_cre_ !== $modificado_cuenta_nif_cre_ || isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) || (isset($bFlagRead_cuenta_nif_cre_) && $bFlagRead_cuenta_nif_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_nif_cre_';
    $this->NM_ajax_changed['cuenta_nif_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_deb_ !== $modificado_cuenta_trib_deb_ || isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) || (isset($bFlagRead_cuenta_trib_deb_) && $bFlagRead_cuenta_trib_deb_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_deb_';
    $this->NM_ajax_changed['cuenta_trib_deb_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_cuenta_trib_cre_ !== $modificado_cuenta_trib_cre_ || isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) || (isset($bFlagRead_cuenta_trib_cre_) && $bFlagRead_cuenta_trib_cre_))
{
    $this->nmgp_refresh_fields[] = 'cuenta_trib_cre_';
    $this->NM_ajax_changed['cuenta_trib_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_master_ !== $modificado_id_master_ || isset($this->nmgp_cmp_readonly['id_master_']) || (isset($bFlagRead_id_master_) && $bFlagRead_id_master_))
{
    $this->nmgp_refresh_fields[] = 'id_master_';
    $this->NM_ajax_changed['id_master_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_tipo_cuenta_asiento_ !== $modificado_tipo_cuenta_asiento_ || isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) || (isset($bFlagRead_tipo_cuenta_asiento_) && $bFlagRead_tipo_cuenta_asiento_))
{
    $this->nmgp_refresh_fields[] = 'tipo_cuenta_asiento_';
    $this->NM_ajax_changed['tipo_cuenta_asiento_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_porcentaje_ !== $modificado_porcentaje_ || isset($this->nmgp_cmp_readonly['porcentaje_']) || (isset($bFlagRead_porcentaje_) && $bFlagRead_porcentaje_))
{
    $this->nmgp_refresh_fields[] = 'porcentaje_';
    $this->NM_ajax_changed['porcentaje_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'tipo';
form_detalle_servicio_tmovimiento_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_detalle_servicio_tmovimiento']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_detalle_servicio_tmovimiento_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['table_refresh'] = true;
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("servicio_art_", "cuenta_contable_", "cuenta_nif_deb_", "cuenta_nif_cre_", "cuenta_trib_deb_", "cuenta_trib_cre_"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['csrf_token'];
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

   function Form_lookup_servicio_art_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array(); 
}
if ($this->id_master_ != "" && $this->servicio_art_ != "" && $this->servicio_art_ != "" && $this->id_master_ != "")
{ 
   $this->nm_clear_val("id_master_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("id_master_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT servicio_art, (if((select movimiento from relacion_tcuenta_tmovimiento where id=$this->id_master_)=23,(SELECT n.nombre  FROM rh_novedades as n WHERE n.idnovedades = '$this->servicio_art_' limit 1),(SELECT concat(d.referencia_anter,' - ',d.nombre)  FROM articulo as d  WHERE d.idarticulo = '$this->servicio_art_' limit 1)))  FROM detalle_servicos_tmovimiento where id_master=$this->id_master_  ORDER BY servicio_art";

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'][] = $rs->fields[0];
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
   function Form_lookup_tipo_cuenta_asiento_()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "DEBITO?#?1?#?N?@?";
       $nmgp_def_dados .= "CREDITO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = true;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_detalle_servicio_tmovimiento_pack_ajax_response();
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
              $data_lookup = $this->SC_lookup_servicio_art_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "servicio_art", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_cuenta_contable_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cuenta_contable", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_cuenta_nif_deb_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cuenta_nif_deb", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_cuenta_nif_cre_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cuenta_nif_cre", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_cuenta_trib_deb_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cuenta_trib_deb", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_cuenta_trib_cre_($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cuenta_trib_cre", $arg_search, $data_lookup);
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_detalle_servicio_tmovimiento = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] = $qt_geral_reg_form_detalle_servicio_tmovimiento;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_detalle_servicio_tmovimiento_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_detalle_servicio_tmovimiento_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "id_master";$nm_numeric[] = "servicio_art";$nm_numeric[] = "cuenta_contable";$nm_numeric[] = "tipo_cuenta_asiento";$nm_numeric[] = "tipo_retencion";$nm_numeric[] = "cuenta_nif_deb";$nm_numeric[] = "cuenta_nif_cre";$nm_numeric[] = "cuenta_trib_deb";$nm_numeric[] = "cuenta_trib_cre";$nm_numeric[] = "porcentaje";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['decimal_db'] == ".")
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
   function SC_lookup_servicio_art_($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_cuenta_contable_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT concat(cuenta,' ',descripcion), id_puc FROM puc WHERE (CAST (id_puc AS TEXT) LIKE '%$campo%') AND (length(cuenta) = 9) AND (cuenta_cmp = '') AND (tipo=" . $_SESSION['tip_puc'] . ")" ; 
       }
       else
       {
           $nm_comando = "SELECT concat(cuenta,' ',descripcion), id_puc FROM puc WHERE (concat(cuenta,' ',descripcion) LIKE '%$campo%') AND (length(cuenta) = 9) AND (cuenta_cmp = '') AND (tipo=" . $_SESSION['tip_puc'] . ")" ; 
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
   function SC_lookup_cuenta_nif_deb_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (CAST (id_puc AS TEXT) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
       }
       else
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (concat(cuenta_cmp,cuenta,' ',descripcion) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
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
   function SC_lookup_cuenta_nif_cre_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (CAST (id_puc AS TEXT) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
       }
       else
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (concat(cuenta_cmp,cuenta,' ',descripcion) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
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
   function SC_lookup_cuenta_trib_deb_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (CAST (id_puc AS TEXT) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
       }
       else
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (concat(cuenta_cmp,cuenta,' ',descripcion) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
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
   function SC_lookup_cuenta_trib_cre_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && ($condicao == "eq" || $condicao == "qp" || $condicao == "np" || $condicao == "ii" || $condicao == "df"))
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (CAST (id_puc AS TEXT) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
       }
       else
       {
           $nm_comando = "SELECT concat(cuenta_cmp,cuenta,' ',descripcion), id_puc FROM puc WHERE (concat(cuenta_cmp,cuenta,' ',descripcion) LIKE '%$campo%') AND (length(cuenta) = 9) AND (tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ")" ; 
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
       $nmgp_saida_form = "form_detalle_servicio_tmovimiento_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_detalle_servicio_tmovimiento_fim.php";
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
       form_detalle_servicio_tmovimiento_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue']);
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

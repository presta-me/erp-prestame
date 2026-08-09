<?php
//
class form_causacion_creditos_banco_detalle_apl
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
   var $id_cre_;
   var $fecha_;
   var $capital_;
   var $interes_;
   var $seguros_;
   var $gastos_;
   var $total_;
   var $saldo_;
   var $capitalniff_;
   var $interesniff_;
   var $saldoniff_;
   var $estado_;
   var $idcausa_;
   var $idmov_;
   var $cuota_;
   var $cuota__1;
   var $id_cre_det_;
   var $provisioncuota_;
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
   var $form_vert_form_causacion_creditos_banco_detalle = array();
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
   var $Grid_editavel  = true;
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
          if (isset($this->NM_ajax_info['param']['capital_']))
          {
              $this->capital_ = $this->NM_ajax_info['param']['capital_'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['cuota_']))
          {
              $this->cuota_ = $this->NM_ajax_info['param']['cuota_'];
          }
          if (isset($this->NM_ajax_info['param']['fecha_']))
          {
              $this->fecha_ = $this->NM_ajax_info['param']['fecha_'];
          }
          if (isset($this->NM_ajax_info['param']['gastos_']))
          {
              $this->gastos_ = $this->NM_ajax_info['param']['gastos_'];
          }
          if (isset($this->NM_ajax_info['param']['id_']))
          {
              $this->id_ = $this->NM_ajax_info['param']['id_'];
          }
          if (isset($this->NM_ajax_info['param']['id_cre_']))
          {
              $this->id_cre_ = $this->NM_ajax_info['param']['id_cre_'];
          }
          if (isset($this->NM_ajax_info['param']['interes_']))
          {
              $this->interes_ = $this->NM_ajax_info['param']['interes_'];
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
          if (isset($this->NM_ajax_info['param']['provisioncuota_']))
          {
              $this->provisioncuota_ = $this->NM_ajax_info['param']['provisioncuota_'];
          }
          if (isset($this->NM_ajax_info['param']['saldo_']))
          {
              $this->saldo_ = $this->NM_ajax_info['param']['saldo_'];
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
          if (isset($this->NM_ajax_info['param']['seguros_']))
          {
              $this->seguros_ = $this->NM_ajax_info['param']['seguros_'];
          }
          if (isset($this->NM_ajax_info['param']['total_']))
          {
              $this->total_ = $this->NM_ajax_info['param']['total_'];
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
      $this->sc_conv_var['id_cre'] = "id_cre_";
      $this->sc_conv_var['fecha'] = "fecha_";
      $this->sc_conv_var['capital'] = "capital_";
      $this->sc_conv_var['interes'] = "interes_";
      $this->sc_conv_var['seguros'] = "seguros_";
      $this->sc_conv_var['gastos'] = "gastos_";
      $this->sc_conv_var['total'] = "total_";
      $this->sc_conv_var['saldo'] = "saldo_";
      $this->sc_conv_var['capitalniff'] = "capitalniff_";
      $this->sc_conv_var['interesniff'] = "interesniff_";
      $this->sc_conv_var['saldoniff'] = "saldoniff_";
      $this->sc_conv_var['estado'] = "estado_";
      $this->sc_conv_var['idcausa'] = "idcausa_";
      $this->sc_conv_var['idmov'] = "idmov_";
      $this->sc_conv_var['cuota'] = "cuota_";
      $this->sc_conv_var['id_cre_det'] = "id_cre_det_";
      $this->sc_conv_var['provisioncuota'] = "provisioncuota_";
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['embutida_parms']);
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
                 nm_limpa_str_form_causacion_creditos_banco_detalle($cadapar[1]);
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
              $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_causacion_creditos_banco_detalle_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['initialize'])
          {
              $_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
  $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['insert'] = 'off';
$_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['delete'] = 'off';
$_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['update'] = 'off';
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_causacion_creditos_banco_detalle']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_causacion_creditos_banco_detalle']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_causacion_creditos_banco_detalle'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_causacion_creditos_banco_detalle']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_causacion_creditos_banco_detalle']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_causacion_creditos_banco_detalle') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_causacion_creditos_banco_detalle']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " causacion_creditos_banco_detalle";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_causacion_creditos_banco_detalle")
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



      $_SESSION['scriptcase']['error_icon']['form_causacion_creditos_banco_detalle']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_causacion_creditos_banco_detalle'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['goto']      = 'on';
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_causacion_creditos_banco_detalle']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_causacion_creditos_banco_detalle'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_causacion_creditos_banco_detalle'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_causacion_creditos_banco_detalle", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_causacion_creditos_banco_detalle/form_causacion_creditos_banco_detalle_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_causacion_creditos_banco_detalle_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_causacion_creditos_banco_detalle_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_causacion_creditos_banco_detalle_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_causacion_creditos_banco_detalle/form_causacion_creditos_banco_detalle_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_causacion_creditos_banco_detalle_erro.class.php"); 
      }
      $this->Erro      = new form_causacion_creditos_banco_detalle_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao']))
         { 
             if ($this->id_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['final'];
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
      //-- fecha_
      $this->field_config['fecha_']                 = array();
      $this->field_config['fecha_']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_');
      //-- capital_
      $this->field_config['capital_']               = array();
      $this->field_config['capital_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['capital_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['capital_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['capital_']['symbol_mon'] = '';
      $this->field_config['capital_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['capital_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- provisioncuota_
      $this->field_config['provisioncuota_']               = array();
      $this->field_config['provisioncuota_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['provisioncuota_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['provisioncuota_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['provisioncuota_']['symbol_mon'] = '';
      $this->field_config['provisioncuota_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['provisioncuota_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- interes_
      $this->field_config['interes_']               = array();
      $this->field_config['interes_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['interes_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['interes_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['interes_']['symbol_mon'] = '';
      $this->field_config['interes_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['interes_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- seguros_
      $this->field_config['seguros_']               = array();
      $this->field_config['seguros_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['seguros_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['seguros_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['seguros_']['symbol_mon'] = '';
      $this->field_config['seguros_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['seguros_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- gastos_
      $this->field_config['gastos_']               = array();
      $this->field_config['gastos_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['gastos_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['gastos_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['gastos_']['symbol_mon'] = '';
      $this->field_config['gastos_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['gastos_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total_
      $this->field_config['total_']               = array();
      $this->field_config['total_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total_']['symbol_mon'] = '';
      $this->field_config['total_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- saldo_
      $this->field_config['saldo_']               = array();
      $this->field_config['saldo_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['saldo_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['saldo_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['saldo_']['symbol_mon'] = '';
      $this->field_config['saldo_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['saldo_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- id_
      $this->field_config['id_']               = array();
      $this->field_config['id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_']['symbol_dec'] = '';
      $this->field_config['id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_cre_
      $this->field_config['id_cre_']               = array();
      $this->field_config['id_cre_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_cre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_cre_']['symbol_dec'] = '';
      $this->field_config['id_cre_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_cre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- capitalniff_
      $this->field_config['capitalniff_']               = array();
      $this->field_config['capitalniff_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['capitalniff_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['capitalniff_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['capitalniff_']['symbol_mon'] = '';
      $this->field_config['capitalniff_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['capitalniff_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- interesniff_
      $this->field_config['interesniff_']               = array();
      $this->field_config['interesniff_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['interesniff_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['interesniff_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['interesniff_']['symbol_mon'] = '';
      $this->field_config['interesniff_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['interesniff_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- saldoniff_
      $this->field_config['saldoniff_']               = array();
      $this->field_config['saldoniff_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['saldoniff_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['saldoniff_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['saldoniff_']['symbol_mon'] = '';
      $this->field_config['saldoniff_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['saldoniff_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- estado_
      $this->field_config['estado_']               = array();
      $this->field_config['estado_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado_']['symbol_dec'] = '';
      $this->field_config['estado_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- idcausa_
      $this->field_config['idcausa_']               = array();
      $this->field_config['idcausa_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idcausa_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idcausa_']['symbol_dec'] = '';
      $this->field_config['idcausa_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idcausa_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- idmov_
      $this->field_config['idmov_']               = array();
      $this->field_config['idmov_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idmov_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idmov_']['symbol_dec'] = '';
      $this->field_config['idmov_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idmov_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_cre_det_
      $this->field_config['id_cre_det_']               = array();
      $this->field_config['id_cre_det_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_cre_det_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_cre_det_']['symbol_dec'] = '';
      $this->field_config['id_cre_det_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_cre_det_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['Gera_log_access'] = false;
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_max_reg'] = $this->nmgp_max_line;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opc_edit'] = true;  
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
         form_causacion_creditos_banco_detalle_pack_ajax_response();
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
         form_causacion_creditos_banco_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->id_cre_)) { $this->nm_limpa_alfa($this->id_cre_); }
         if (isset($this->capital_)) { $this->nm_limpa_alfa($this->capital_); }
         if (isset($this->interes_)) { $this->nm_limpa_alfa($this->interes_); }
         if (isset($this->seguros_)) { $this->nm_limpa_alfa($this->seguros_); }
         if (isset($this->gastos_)) { $this->nm_limpa_alfa($this->gastos_); }
         if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
         if (isset($this->saldo_)) { $this->nm_limpa_alfa($this->saldo_); }
         if (isset($this->cuota_)) { $this->nm_limpa_alfa($this->cuota_); }
         if (isset($this->provisioncuota_)) { $this->nm_limpa_alfa($this->provisioncuota_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_form'][$sc_seq_vert];
             $this->capitalniff_ = $this->nmgp_dados_form['capitalniff_']; 
             $this->interesniff_ = $this->nmgp_dados_form['interesniff_']; 
             $this->saldoniff_ = $this->nmgp_dados_form['saldoniff_']; 
             $this->estado_ = $this->nmgp_dados_form['estado_']; 
             $this->idcausa_ = $this->nmgp_dados_form['idcausa_']; 
             $this->idmov_ = $this->nmgp_dados_form['idmov_']; 
             $this->id_cre_det_ = $this->nmgp_dados_form['id_cre_det_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle'][] = $this->Campos_Mens_erro;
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_atualiz'] == "ok")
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
         form_causacion_creditos_banco_detalle_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_cuota_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cuota_');
          }
          if ('validate_fecha_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'fecha_');
          }
          if ('validate_capital_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'capital_');
          }
          if ('validate_provisioncuota_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'provisioncuota_');
          }
          if ('validate_interes_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'interes_');
          }
          if ('validate_seguros_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'seguros_');
          }
          if ('validate_gastos_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'gastos_');
          }
          if ('validate_total_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'total_');
          }
          if ('validate_saldo_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'saldo_');
          }
          if ('validate_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_');
          }
          if ('validate_id_cre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_cre_');
          }
          form_causacion_creditos_banco_detalle_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->cuota_ = $GLOBALS["cuota_" . $sc_seq_vert]; 
         $this->fecha_ = $GLOBALS["fecha_" . $sc_seq_vert]; 
         $this->capital_ = $GLOBALS["capital_" . $sc_seq_vert]; 
         $this->provisioncuota_ = $GLOBALS["provisioncuota_" . $sc_seq_vert]; 
         $this->interes_ = $GLOBALS["interes_" . $sc_seq_vert]; 
         $this->seguros_ = $GLOBALS["seguros_" . $sc_seq_vert]; 
         $this->gastos_ = $GLOBALS["gastos_" . $sc_seq_vert]; 
         $this->total_ = $GLOBALS["total_" . $sc_seq_vert]; 
         $this->saldo_ = $GLOBALS["saldo_" . $sc_seq_vert]; 
         $this->id_ = $GLOBALS["id_" . $sc_seq_vert]; 
         $this->id_cre_ = $GLOBALS["id_cre_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_form'][$sc_seq_vert];
             $this->capitalniff_ = $this->nmgp_dados_form['capitalniff_']; 
             $this->interesniff_ = $this->nmgp_dados_form['interesniff_']; 
             $this->saldoniff_ = $this->nmgp_dados_form['saldoniff_']; 
             $this->estado_ = $this->nmgp_dados_form['estado_']; 
             $this->idcausa_ = $this->nmgp_dados_form['idcausa_']; 
             $this->idmov_ = $this->nmgp_dados_form['idmov_']; 
             $this->id_cre_det_ = $this->nmgp_dados_form['id_cre_det_']; 
         }
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->id_cre_)) { $this->nm_limpa_alfa($this->id_cre_); }
         if (isset($this->capital_)) { $this->nm_limpa_alfa($this->capital_); }
         if (isset($this->interes_)) { $this->nm_limpa_alfa($this->interes_); }
         if (isset($this->seguros_)) { $this->nm_limpa_alfa($this->seguros_); }
         if (isset($this->gastos_)) { $this->nm_limpa_alfa($this->gastos_); }
         if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
         if (isset($this->saldo_)) { $this->nm_limpa_alfa($this->saldo_); }
         if (isset($this->cuota_)) { $this->nm_limpa_alfa($this->cuota_); }
         if (isset($this->provisioncuota_)) { $this->nm_limpa_alfa($this->provisioncuota_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_disabled'] = array();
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
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['cuota_'] =  $this->cuota_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['capital_'] =  $this->capital_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['provisioncuota_'] =  $this->provisioncuota_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['interes_'] =  $this->interes_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['seguros_'] =  $this->seguros_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['gastos_'] =  $this->gastos_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['saldo_'] =  $this->saldo_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_cre_'] =  $this->id_cre_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['capitalniff_'] =  $this->capitalniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['interesniff_'] =  $this->interesniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['saldoniff_'] =  $this->saldoniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['estado_'] =  $this->estado_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['idcausa_'] =  $this->idcausa_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['idmov_'] =  $this->idmov_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_cre_det_'] =  $this->id_cre_det_; 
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
          form_causacion_creditos_banco_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_causacion_creditos_banco_detalle);
          $this->NM_ajax_info['fldList']['id_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_']);
          $this->NM_close_db();
          form_causacion_creditos_banco_detalle_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_capital__onchange' == $this->NM_ajax_opcao)
          {
              $this->capital__onChange();
          }
          if ('event_cuota__onclick' == $this->NM_ajax_opcao)
          {
              $this->cuota__onClick();
          }
          if ('event_gastos__onchange' == $this->NM_ajax_opcao)
          {
              $this->gastos__onChange();
          }
          if ('event_interes__onchange' == $this->NM_ajax_opcao)
          {
              $this->interes__onChange();
          }
          if ('event_seguros__onchange' == $this->NM_ajax_opcao)
          {
              $this->seguros__onChange();
          }
          $this->NM_close_db();
          form_causacion_creditos_banco_detalle_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->cuota_))
          {
              $x = 0; 
              $this->cuota__1 = $this->cuota_;
              $this->cuota_ = ""; 
              if ($this->cuota__1 != "") 
              { 
                  foreach ($this->cuota__1 as $dados_cuota__1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->cuota_ .= ";";
                      } 
                      $this->cuota_ .= $dados_cuota__1;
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
              form_causacion_creditos_banco_detalle_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_causacion_creditos_banco_detalle.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " causacion_creditos_banco_detalle") ?></TITLE>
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
<form name="Fdown" method="get" action="form_causacion_creditos_banco_detalle_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_causacion_creditos_banco_detalle"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_causacion_creditos_banco_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_causacion_creditos_banco_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_causacion_creditos_banco_detalle', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_causacion_creditos_banco_detalle_pack_ajax_response();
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
           case 'cuota_':
               return "Cuota";
               break;
           case 'fecha_':
               return "Fecha";
               break;
           case 'capital_':
               return "Capital";
               break;
           case 'provisioncuota_':
               return "Int.provisionado";
               break;
           case 'interes_':
               return "Interes";
               break;
           case 'seguros_':
               return "Seguros";
               break;
           case 'gastos_':
               return "Gastos";
               break;
           case 'total_':
               return "Total";
               break;
           case 'saldo_':
               return "Saldo Credito";
               break;
           case 'id_':
               return "Id";
               break;
           case 'id_cre_':
               return "Id Cre";
               break;
           case 'capitalniff_':
               return "Capitalniff";
               break;
           case 'interesniff_':
               return "Interesniff";
               break;
           case 'saldoniff_':
               return "Saldoniff";
               break;
           case 'estado_':
               return "Estado";
               break;
           case 'idcausa_':
               return "Idcausa";
               break;
           case 'idmov_':
               return "Idmov";
               break;
           case 'id_cre_det_':
               return "Id Cre Det";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle']) || !is_array($this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle']))
              {
                  $this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_causacion_creditos_banco_detalle'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'cuota_' == $filtro)
        $this->ValidateField_cuota_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'fecha_' == $filtro)
        $this->ValidateField_fecha_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'capital_' == $filtro)
        $this->ValidateField_capital_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'provisioncuota_' == $filtro)
        $this->ValidateField_provisioncuota_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'interes_' == $filtro)
        $this->ValidateField_interes_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'seguros_' == $filtro)
        $this->ValidateField_seguros_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'gastos_' == $filtro)
        $this->ValidateField_gastos_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total_' == $filtro)
        $this->ValidateField_total_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'saldo_' == $filtro)
        $this->ValidateField_saldo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_' == $filtro)
        $this->ValidateField_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_cre_' == $filtro)
        $this->ValidateField_id_cre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_cuota_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (empty($this->cuota_) && $this->nmgp_opcao != "excluir")
      { 
          $this->cuota_ = "0"; 
      }
      else
      {
          if (!is_array($this->cuota_) && false !== strpos($this->cuota_, ';'))
          {
              $this->cuota_ = explode(';', $this->cuota_);
          }
          if (is_array($this->cuota_))
          {
              $this->cuota__1 = $this->cuota_;
              $this->cuota_ = 0; 
              foreach ($this->cuota__1 as $dados_cuota__1 ) 
              {
                  $this->cuota_ += $dados_cuota__1;
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cuota_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cuota_

    function ValidateField_fecha_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_data($this->fecha_, $this->field_config['fecha_']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['fecha_']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['fecha_']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['fecha_']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['fecha_']['date_sep']) ; 
          if (trim($this->fecha_) != "")  
          { 
              if ($teste_validade->Data($this->fecha_, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Fecha; " ; 
                  if (!isset($Campos_Erros['fecha_']))
                  {
                      $Campos_Erros['fecha_'] = array();
                  }
                  $Campos_Erros['fecha_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['fecha_']) || !is_array($this->NM_ajax_info['errList']['fecha_']))
                  {
                      $this->NM_ajax_info['errList']['fecha_'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['fecha_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['fecha_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Fecha" ; 
              if (!isset($Campos_Erros['fecha_']))
              {
                  $Campos_Erros['fecha_'] = array();
              }
              $Campos_Erros['fecha_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['fecha_']) || !is_array($this->NM_ajax_info['errList']['fecha_']))
                  {
                      $this->NM_ajax_info['errList']['fecha_'] = array();
                  }
                  $this->NM_ajax_info['errList']['fecha_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['fecha_']['date_format'] = $guarda_datahora; 
       } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'fecha_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_fecha_

    function ValidateField_capital_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['capital_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->capital_, $this->field_config['capital_']['symbol_dec'], $this->field_config['capital_']['symbol_grp'], $this->field_config['capital_']['symbol_mon']); 
          nm_limpa_valor($this->capital_, $this->field_config['capital_']['symbol_dec'], $this->field_config['capital_']['symbol_grp']) ; 
          if ('.' == substr($this->capital_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->capital_, 1)))
              {
                  $this->capital_ = '';
              }
              else
              {
                  $this->capital_ = '0' . $this->capital_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->capital_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->capital_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Capital: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['capital_']))
                  {
                      $Campos_Erros['capital_'] = array();
                  }
                  $Campos_Erros['capital_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['capital_']) || !is_array($this->NM_ajax_info['errList']['capital_']))
                  {
                      $this->NM_ajax_info['errList']['capital_'] = array();
                  }
                  $this->NM_ajax_info['errList']['capital_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->capital_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Capital; " ; 
                  if (!isset($Campos_Erros['capital_']))
                  {
                      $Campos_Erros['capital_'] = array();
                  }
                  $Campos_Erros['capital_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['capital_']) || !is_array($this->NM_ajax_info['errList']['capital_']))
                  {
                      $this->NM_ajax_info['errList']['capital_'] = array();
                  }
                  $this->NM_ajax_info['errList']['capital_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['capital_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['capital_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Capital" ; 
              if (!isset($Campos_Erros['capital_']))
              {
                  $Campos_Erros['capital_'] = array();
              }
              $Campos_Erros['capital_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['capital_']) || !is_array($this->NM_ajax_info['errList']['capital_']))
                  {
                      $this->NM_ajax_info['errList']['capital_'] = array();
                  }
                  $this->NM_ajax_info['errList']['capital_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'capital_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_capital_

    function ValidateField_provisioncuota_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->provisioncuota_ === "" || is_null($this->provisioncuota_))  
      { 
          $this->provisioncuota_ = 0;
          $this->sc_force_zero[] = 'provisioncuota_';
      } 
      if (!empty($this->field_config['provisioncuota_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->provisioncuota_, $this->field_config['provisioncuota_']['symbol_dec'], $this->field_config['provisioncuota_']['symbol_grp'], $this->field_config['provisioncuota_']['symbol_mon']); 
          nm_limpa_valor($this->provisioncuota_, $this->field_config['provisioncuota_']['symbol_dec'], $this->field_config['provisioncuota_']['symbol_grp']) ; 
          if ('.' == substr($this->provisioncuota_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->provisioncuota_, 1)))
              {
                  $this->provisioncuota_ = '';
              }
              else
              {
                  $this->provisioncuota_ = '0' . $this->provisioncuota_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->provisioncuota_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->provisioncuota_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Int.provisionado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['provisioncuota_']))
                  {
                      $Campos_Erros['provisioncuota_'] = array();
                  }
                  $Campos_Erros['provisioncuota_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['provisioncuota_']) || !is_array($this->NM_ajax_info['errList']['provisioncuota_']))
                  {
                      $this->NM_ajax_info['errList']['provisioncuota_'] = array();
                  }
                  $this->NM_ajax_info['errList']['provisioncuota_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->provisioncuota_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Int.provisionado; " ; 
                  if (!isset($Campos_Erros['provisioncuota_']))
                  {
                      $Campos_Erros['provisioncuota_'] = array();
                  }
                  $Campos_Erros['provisioncuota_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['provisioncuota_']) || !is_array($this->NM_ajax_info['errList']['provisioncuota_']))
                  {
                      $this->NM_ajax_info['errList']['provisioncuota_'] = array();
                  }
                  $this->NM_ajax_info['errList']['provisioncuota_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'provisioncuota_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_provisioncuota_

    function ValidateField_interes_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['interes_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->interes_, $this->field_config['interes_']['symbol_dec'], $this->field_config['interes_']['symbol_grp'], $this->field_config['interes_']['symbol_mon']); 
          nm_limpa_valor($this->interes_, $this->field_config['interes_']['symbol_dec'], $this->field_config['interes_']['symbol_grp']) ; 
          if ('.' == substr($this->interes_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->interes_, 1)))
              {
                  $this->interes_ = '';
              }
              else
              {
                  $this->interes_ = '0' . $this->interes_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->interes_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->interes_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Interes: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['interes_']))
                  {
                      $Campos_Erros['interes_'] = array();
                  }
                  $Campos_Erros['interes_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['interes_']) || !is_array($this->NM_ajax_info['errList']['interes_']))
                  {
                      $this->NM_ajax_info['errList']['interes_'] = array();
                  }
                  $this->NM_ajax_info['errList']['interes_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->interes_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Interes; " ; 
                  if (!isset($Campos_Erros['interes_']))
                  {
                      $Campos_Erros['interes_'] = array();
                  }
                  $Campos_Erros['interes_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['interes_']) || !is_array($this->NM_ajax_info['errList']['interes_']))
                  {
                      $this->NM_ajax_info['errList']['interes_'] = array();
                  }
                  $this->NM_ajax_info['errList']['interes_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['interes_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['interes_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Interes" ; 
              if (!isset($Campos_Erros['interes_']))
              {
                  $Campos_Erros['interes_'] = array();
              }
              $Campos_Erros['interes_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['interes_']) || !is_array($this->NM_ajax_info['errList']['interes_']))
                  {
                      $this->NM_ajax_info['errList']['interes_'] = array();
                  }
                  $this->NM_ajax_info['errList']['interes_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'interes_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_interes_

    function ValidateField_seguros_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['seguros_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->seguros_, $this->field_config['seguros_']['symbol_dec'], $this->field_config['seguros_']['symbol_grp'], $this->field_config['seguros_']['symbol_mon']); 
          nm_limpa_valor($this->seguros_, $this->field_config['seguros_']['symbol_dec'], $this->field_config['seguros_']['symbol_grp']) ; 
          if ('.' == substr($this->seguros_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->seguros_, 1)))
              {
                  $this->seguros_ = '';
              }
              else
              {
                  $this->seguros_ = '0' . $this->seguros_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->seguros_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->seguros_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Seguros: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['seguros_']))
                  {
                      $Campos_Erros['seguros_'] = array();
                  }
                  $Campos_Erros['seguros_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['seguros_']) || !is_array($this->NM_ajax_info['errList']['seguros_']))
                  {
                      $this->NM_ajax_info['errList']['seguros_'] = array();
                  }
                  $this->NM_ajax_info['errList']['seguros_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->seguros_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Seguros; " ; 
                  if (!isset($Campos_Erros['seguros_']))
                  {
                      $Campos_Erros['seguros_'] = array();
                  }
                  $Campos_Erros['seguros_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['seguros_']) || !is_array($this->NM_ajax_info['errList']['seguros_']))
                  {
                      $this->NM_ajax_info['errList']['seguros_'] = array();
                  }
                  $this->NM_ajax_info['errList']['seguros_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['seguros_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['seguros_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Seguros" ; 
              if (!isset($Campos_Erros['seguros_']))
              {
                  $Campos_Erros['seguros_'] = array();
              }
              $Campos_Erros['seguros_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['seguros_']) || !is_array($this->NM_ajax_info['errList']['seguros_']))
                  {
                      $this->NM_ajax_info['errList']['seguros_'] = array();
                  }
                  $this->NM_ajax_info['errList']['seguros_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'seguros_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_seguros_

    function ValidateField_gastos_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['gastos_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->gastos_, $this->field_config['gastos_']['symbol_dec'], $this->field_config['gastos_']['symbol_grp'], $this->field_config['gastos_']['symbol_mon']); 
          nm_limpa_valor($this->gastos_, $this->field_config['gastos_']['symbol_dec'], $this->field_config['gastos_']['symbol_grp']) ; 
          if ('.' == substr($this->gastos_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->gastos_, 1)))
              {
                  $this->gastos_ = '';
              }
              else
              {
                  $this->gastos_ = '0' . $this->gastos_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->gastos_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->gastos_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Gastos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['gastos_']))
                  {
                      $Campos_Erros['gastos_'] = array();
                  }
                  $Campos_Erros['gastos_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['gastos_']) || !is_array($this->NM_ajax_info['errList']['gastos_']))
                  {
                      $this->NM_ajax_info['errList']['gastos_'] = array();
                  }
                  $this->NM_ajax_info['errList']['gastos_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->gastos_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Gastos; " ; 
                  if (!isset($Campos_Erros['gastos_']))
                  {
                      $Campos_Erros['gastos_'] = array();
                  }
                  $Campos_Erros['gastos_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['gastos_']) || !is_array($this->NM_ajax_info['errList']['gastos_']))
                  {
                      $this->NM_ajax_info['errList']['gastos_'] = array();
                  }
                  $this->NM_ajax_info['errList']['gastos_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['gastos_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['gastos_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Gastos" ; 
              if (!isset($Campos_Erros['gastos_']))
              {
                  $Campos_Erros['gastos_'] = array();
              }
              $Campos_Erros['gastos_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['gastos_']) || !is_array($this->NM_ajax_info['errList']['gastos_']))
                  {
                      $this->NM_ajax_info['errList']['gastos_'] = array();
                  }
                  $this->NM_ajax_info['errList']['gastos_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'gastos_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_gastos_

    function ValidateField_total_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['total_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['total_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Total" ; 
              if (!isset($Campos_Erros['total_']))
              {
                  $Campos_Erros['total_'] = array();
              }
              $Campos_Erros['total_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['total_']) || !is_array($this->NM_ajax_info['errList']['total_']))
                  {
                      $this->NM_ajax_info['errList']['total_'] = array();
                  }
                  $this->NM_ajax_info['errList']['total_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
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

    function ValidateField_saldo_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['saldo_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->saldo_, $this->field_config['saldo_']['symbol_dec'], $this->field_config['saldo_']['symbol_grp'], $this->field_config['saldo_']['symbol_mon']); 
          nm_limpa_valor($this->saldo_, $this->field_config['saldo_']['symbol_dec'], $this->field_config['saldo_']['symbol_grp']) ; 
          if ('.' == substr($this->saldo_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->saldo_, 1)))
              {
                  $this->saldo_ = '';
              }
              else
              {
                  $this->saldo_ = '0' . $this->saldo_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->saldo_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->saldo_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo Credito: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['saldo_']))
                  {
                      $Campos_Erros['saldo_'] = array();
                  }
                  $Campos_Erros['saldo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['saldo_']) || !is_array($this->NM_ajax_info['errList']['saldo_']))
                  {
                      $this->NM_ajax_info['errList']['saldo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->saldo_, 9, 2, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Saldo Credito; " ; 
                  if (!isset($Campos_Erros['saldo_']))
                  {
                      $Campos_Erros['saldo_'] = array();
                  }
                  $Campos_Erros['saldo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['saldo_']) || !is_array($this->NM_ajax_info['errList']['saldo_']))
                  {
                      $this->NM_ajax_info['errList']['saldo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['saldo_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['saldo_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Saldo Credito" ; 
              if (!isset($Campos_Erros['saldo_']))
              {
                  $Campos_Erros['saldo_'] = array();
              }
              $Campos_Erros['saldo_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['saldo_']) || !is_array($this->NM_ajax_info['errList']['saldo_']))
                  {
                      $this->NM_ajax_info['errList']['saldo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['saldo_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'saldo_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_saldo_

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

    function ValidateField_id_cre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->id_cre_, $this->field_config['id_cre_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_cre_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_cre_) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Cre: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_cre_']))
                  {
                      $Campos_Erros['id_cre_'] = array();
                  }
                  $Campos_Erros['id_cre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_cre_']) || !is_array($this->NM_ajax_info['errList']['id_cre_']))
                  {
                      $this->NM_ajax_info['errList']['id_cre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_cre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_cre_, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Cre; " ; 
                  if (!isset($Campos_Erros['id_cre_']))
                  {
                      $Campos_Erros['id_cre_'] = array();
                  }
                  $Campos_Erros['id_cre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_cre_']) || !is_array($this->NM_ajax_info['errList']['id_cre_']))
                  {
                      $this->NM_ajax_info['errList']['id_cre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_cre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['id_cre_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['php_cmp_required']['id_cre_'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Id Cre" ; 
              if (!isset($Campos_Erros['id_cre_']))
              {
                  $Campos_Erros['id_cre_'] = array();
              }
              $Campos_Erros['id_cre_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['id_cre_']) || !is_array($this->NM_ajax_info['errList']['id_cre_']))
                  {
                      $this->NM_ajax_info['errList']['id_cre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_cre_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_cre_';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_cre_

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
    $this->nmgp_dados_form['cuota_'] = $this->cuota_;
    $this->nmgp_dados_form['fecha_'] = (strlen(trim($this->fecha_)) > 19) ? str_replace(".", ":", $this->fecha_) : trim($this->fecha_);
    $this->nmgp_dados_form['capital_'] = $this->capital_;
    $this->nmgp_dados_form['provisioncuota_'] = $this->provisioncuota_;
    $this->nmgp_dados_form['interes_'] = $this->interes_;
    $this->nmgp_dados_form['seguros_'] = $this->seguros_;
    $this->nmgp_dados_form['gastos_'] = $this->gastos_;
    $this->nmgp_dados_form['total_'] = $this->total_;
    $this->nmgp_dados_form['saldo_'] = $this->saldo_;
    $this->nmgp_dados_form['id_'] = $this->id_;
    $this->nmgp_dados_form['id_cre_'] = $this->id_cre_;
    $this->nmgp_dados_form['capitalniff_'] = $this->capitalniff_;
    $this->nmgp_dados_form['interesniff_'] = $this->interesniff_;
    $this->nmgp_dados_form['saldoniff_'] = $this->saldoniff_;
    $this->nmgp_dados_form['estado_'] = $this->estado_;
    $this->nmgp_dados_form['idcausa_'] = $this->idcausa_;
    $this->nmgp_dados_form['idmov_'] = $this->idmov_;
    $this->nmgp_dados_form['id_cre_det_'] = $this->id_cre_det_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['fecha_'] = $this->fecha_;
      nm_limpa_data($this->fecha_, $this->field_config['fecha_']['date_sep']) ; 
      $this->Before_unformat['capital_'] = $this->capital_;
      if (!empty($this->field_config['capital_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->capital_, $this->field_config['capital_']['symbol_dec'], $this->field_config['capital_']['symbol_grp'], $this->field_config['capital_']['symbol_mon']);
         nm_limpa_valor($this->capital_, $this->field_config['capital_']['symbol_dec'], $this->field_config['capital_']['symbol_grp']);
      }
      $this->Before_unformat['provisioncuota_'] = $this->provisioncuota_;
      if (!empty($this->field_config['provisioncuota_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->provisioncuota_, $this->field_config['provisioncuota_']['symbol_dec'], $this->field_config['provisioncuota_']['symbol_grp'], $this->field_config['provisioncuota_']['symbol_mon']);
         nm_limpa_valor($this->provisioncuota_, $this->field_config['provisioncuota_']['symbol_dec'], $this->field_config['provisioncuota_']['symbol_grp']);
      }
      $this->Before_unformat['interes_'] = $this->interes_;
      if (!empty($this->field_config['interes_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->interes_, $this->field_config['interes_']['symbol_dec'], $this->field_config['interes_']['symbol_grp'], $this->field_config['interes_']['symbol_mon']);
         nm_limpa_valor($this->interes_, $this->field_config['interes_']['symbol_dec'], $this->field_config['interes_']['symbol_grp']);
      }
      $this->Before_unformat['seguros_'] = $this->seguros_;
      if (!empty($this->field_config['seguros_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->seguros_, $this->field_config['seguros_']['symbol_dec'], $this->field_config['seguros_']['symbol_grp'], $this->field_config['seguros_']['symbol_mon']);
         nm_limpa_valor($this->seguros_, $this->field_config['seguros_']['symbol_dec'], $this->field_config['seguros_']['symbol_grp']);
      }
      $this->Before_unformat['gastos_'] = $this->gastos_;
      if (!empty($this->field_config['gastos_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->gastos_, $this->field_config['gastos_']['symbol_dec'], $this->field_config['gastos_']['symbol_grp'], $this->field_config['gastos_']['symbol_mon']);
         nm_limpa_valor($this->gastos_, $this->field_config['gastos_']['symbol_dec'], $this->field_config['gastos_']['symbol_grp']);
      }
      $this->Before_unformat['total_'] = $this->total_;
      if (!empty($this->field_config['total_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp'], $this->field_config['total_']['symbol_mon']);
         nm_limpa_valor($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp']);
      }
      $this->Before_unformat['saldo_'] = $this->saldo_;
      if (!empty($this->field_config['saldo_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->saldo_, $this->field_config['saldo_']['symbol_dec'], $this->field_config['saldo_']['symbol_grp'], $this->field_config['saldo_']['symbol_mon']);
         nm_limpa_valor($this->saldo_, $this->field_config['saldo_']['symbol_dec'], $this->field_config['saldo_']['symbol_grp']);
      }
      $this->Before_unformat['id_'] = $this->id_;
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      $this->Before_unformat['id_cre_'] = $this->id_cre_;
      nm_limpa_numero($this->id_cre_, $this->field_config['id_cre_']['symbol_grp']) ; 
      $this->Before_unformat['capitalniff_'] = $this->capitalniff_;
      if (!empty($this->field_config['capitalniff_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->capitalniff_, $this->field_config['capitalniff_']['symbol_dec'], $this->field_config['capitalniff_']['symbol_grp'], $this->field_config['capitalniff_']['symbol_mon']);
         nm_limpa_valor($this->capitalniff_, $this->field_config['capitalniff_']['symbol_dec'], $this->field_config['capitalniff_']['symbol_grp']);
      }
      $this->Before_unformat['interesniff_'] = $this->interesniff_;
      if (!empty($this->field_config['interesniff_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->interesniff_, $this->field_config['interesniff_']['symbol_dec'], $this->field_config['interesniff_']['symbol_grp'], $this->field_config['interesniff_']['symbol_mon']);
         nm_limpa_valor($this->interesniff_, $this->field_config['interesniff_']['symbol_dec'], $this->field_config['interesniff_']['symbol_grp']);
      }
      $this->Before_unformat['saldoniff_'] = $this->saldoniff_;
      if (!empty($this->field_config['saldoniff_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->saldoniff_, $this->field_config['saldoniff_']['symbol_dec'], $this->field_config['saldoniff_']['symbol_grp'], $this->field_config['saldoniff_']['symbol_mon']);
         nm_limpa_valor($this->saldoniff_, $this->field_config['saldoniff_']['symbol_dec'], $this->field_config['saldoniff_']['symbol_grp']);
      }
      $this->Before_unformat['estado_'] = $this->estado_;
      nm_limpa_numero($this->estado_, $this->field_config['estado_']['symbol_grp']) ; 
      $this->Before_unformat['idcausa_'] = $this->idcausa_;
      nm_limpa_numero($this->idcausa_, $this->field_config['idcausa_']['symbol_grp']) ; 
      $this->Before_unformat['idmov_'] = $this->idmov_;
      nm_limpa_numero($this->idmov_, $this->field_config['idmov_']['symbol_grp']) ; 
      $this->Before_unformat['id_cre_det_'] = $this->id_cre_det_;
      nm_limpa_numero($this->id_cre_det_, $this->field_config['id_cre_det_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "capital_")
      {
          if (!empty($this->field_config['capital_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->capital_, $this->field_config['capital_']['symbol_dec'], $this->field_config['capital_']['symbol_grp'], $this->field_config['capital_']['symbol_mon']);
             nm_limpa_valor($this->capital_, $this->field_config['capital_']['symbol_dec'], $this->field_config['capital_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "provisioncuota_")
      {
          if (!empty($this->field_config['provisioncuota_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->provisioncuota_, $this->field_config['provisioncuota_']['symbol_dec'], $this->field_config['provisioncuota_']['symbol_grp'], $this->field_config['provisioncuota_']['symbol_mon']);
             nm_limpa_valor($this->provisioncuota_, $this->field_config['provisioncuota_']['symbol_dec'], $this->field_config['provisioncuota_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "interes_")
      {
          if (!empty($this->field_config['interes_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->interes_, $this->field_config['interes_']['symbol_dec'], $this->field_config['interes_']['symbol_grp'], $this->field_config['interes_']['symbol_mon']);
             nm_limpa_valor($this->interes_, $this->field_config['interes_']['symbol_dec'], $this->field_config['interes_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "seguros_")
      {
          if (!empty($this->field_config['seguros_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->seguros_, $this->field_config['seguros_']['symbol_dec'], $this->field_config['seguros_']['symbol_grp'], $this->field_config['seguros_']['symbol_mon']);
             nm_limpa_valor($this->seguros_, $this->field_config['seguros_']['symbol_dec'], $this->field_config['seguros_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "gastos_")
      {
          if (!empty($this->field_config['gastos_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->gastos_, $this->field_config['gastos_']['symbol_dec'], $this->field_config['gastos_']['symbol_grp'], $this->field_config['gastos_']['symbol_mon']);
             nm_limpa_valor($this->gastos_, $this->field_config['gastos_']['symbol_dec'], $this->field_config['gastos_']['symbol_grp']);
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
      if ($Nome_Campo == "saldo_")
      {
          if (!empty($this->field_config['saldo_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->saldo_, $this->field_config['saldo_']['symbol_dec'], $this->field_config['saldo_']['symbol_grp'], $this->field_config['saldo_']['symbol_mon']);
             nm_limpa_valor($this->saldo_, $this->field_config['saldo_']['symbol_dec'], $this->field_config['saldo_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_")
      {
          nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_cre_")
      {
          nm_limpa_numero($this->id_cre_, $this->field_config['id_cre_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "capitalniff_")
      {
          if (!empty($this->field_config['capitalniff_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->capitalniff_, $this->field_config['capitalniff_']['symbol_dec'], $this->field_config['capitalniff_']['symbol_grp'], $this->field_config['capitalniff_']['symbol_mon']);
             nm_limpa_valor($this->capitalniff_, $this->field_config['capitalniff_']['symbol_dec'], $this->field_config['capitalniff_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "interesniff_")
      {
          if (!empty($this->field_config['interesniff_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->interesniff_, $this->field_config['interesniff_']['symbol_dec'], $this->field_config['interesniff_']['symbol_grp'], $this->field_config['interesniff_']['symbol_mon']);
             nm_limpa_valor($this->interesniff_, $this->field_config['interesniff_']['symbol_dec'], $this->field_config['interesniff_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "saldoniff_")
      {
          if (!empty($this->field_config['saldoniff_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->saldoniff_, $this->field_config['saldoniff_']['symbol_dec'], $this->field_config['saldoniff_']['symbol_grp'], $this->field_config['saldoniff_']['symbol_mon']);
             nm_limpa_valor($this->saldoniff_, $this->field_config['saldoniff_']['symbol_dec'], $this->field_config['saldoniff_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "estado_")
      {
          nm_limpa_numero($this->estado_, $this->field_config['estado_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "idcausa_")
      {
          nm_limpa_numero($this->idcausa_, $this->field_config['idcausa_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "idmov_")
      {
          nm_limpa_numero($this->idmov_, $this->field_config['idmov_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_cre_det_")
      {
          nm_limpa_numero($this->id_cre_det_, $this->field_config['id_cre_det_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ((!empty($this->fecha_) && 'null' != $this->fecha_) || (!empty($format_fields) && isset($format_fields['fecha_'])))
      {
          nm_volta_data($this->fecha_, $this->field_config['fecha_']['date_format']) ; 
          nmgp_Form_Datas($this->fecha_, $this->field_config['fecha_']['date_format'], $this->field_config['fecha_']['date_sep']) ;  
      }
      elseif ('null' == $this->fecha_ || '' == $this->fecha_)
      {
          $this->fecha_ = '';
      }
      if ('' !== $this->capital_ || (!empty($format_fields) && isset($format_fields['capital_'])))
      {
          nmgp_Form_Num_Val($this->capital_, $this->field_config['capital_']['symbol_grp'], $this->field_config['capital_']['symbol_dec'], "2", "S", $this->field_config['capital_']['format_neg'], "", "", "-", $this->field_config['capital_']['symbol_fmt']) ; 
      }
      if ('' !== $this->provisioncuota_ || (!empty($format_fields) && isset($format_fields['provisioncuota_'])))
      {
          nmgp_Form_Num_Val($this->provisioncuota_, $this->field_config['provisioncuota_']['symbol_grp'], $this->field_config['provisioncuota_']['symbol_dec'], "2", "S", $this->field_config['provisioncuota_']['format_neg'], "", "", "-", $this->field_config['provisioncuota_']['symbol_fmt']) ; 
      }
      if ('' !== $this->interes_ || (!empty($format_fields) && isset($format_fields['interes_'])))
      {
          nmgp_Form_Num_Val($this->interes_, $this->field_config['interes_']['symbol_grp'], $this->field_config['interes_']['symbol_dec'], "2", "S", $this->field_config['interes_']['format_neg'], "", "", "-", $this->field_config['interes_']['symbol_fmt']) ; 
      }
      if ('' !== $this->seguros_ || (!empty($format_fields) && isset($format_fields['seguros_'])))
      {
          nmgp_Form_Num_Val($this->seguros_, $this->field_config['seguros_']['symbol_grp'], $this->field_config['seguros_']['symbol_dec'], "2", "S", $this->field_config['seguros_']['format_neg'], "", "", "-", $this->field_config['seguros_']['symbol_fmt']) ; 
      }
      if ('' !== $this->gastos_ || (!empty($format_fields) && isset($format_fields['gastos_'])))
      {
          nmgp_Form_Num_Val($this->gastos_, $this->field_config['gastos_']['symbol_grp'], $this->field_config['gastos_']['symbol_dec'], "2", "S", $this->field_config['gastos_']['format_neg'], "", "", "-", $this->field_config['gastos_']['symbol_fmt']) ; 
      }
      if ('' !== $this->total_ || (!empty($format_fields) && isset($format_fields['total_'])))
      {
          nmgp_Form_Num_Val($this->total_, $this->field_config['total_']['symbol_grp'], $this->field_config['total_']['symbol_dec'], "2", "S", $this->field_config['total_']['format_neg'], "", "", "-", $this->field_config['total_']['symbol_fmt']) ; 
      }
      if ('' !== $this->saldo_ || (!empty($format_fields) && isset($format_fields['saldo_'])))
      {
          nmgp_Form_Num_Val($this->saldo_, $this->field_config['saldo_']['symbol_grp'], $this->field_config['saldo_']['symbol_dec'], "2", "S", $this->field_config['saldo_']['format_neg'], "", "", "-", $this->field_config['saldo_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_ || (!empty($format_fields) && isset($format_fields['id_'])))
      {
          nmgp_Form_Num_Val($this->id_, $this->field_config['id_']['symbol_grp'], $this->field_config['id_']['symbol_dec'], "0", "S", $this->field_config['id_']['format_neg'], "", "", "-", $this->field_config['id_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_cre_ || (!empty($format_fields) && isset($format_fields['id_cre_'])))
      {
          nmgp_Form_Num_Val($this->id_cre_, $this->field_config['id_cre_']['symbol_grp'], $this->field_config['id_cre_']['symbol_dec'], "0", "S", $this->field_config['id_cre_']['format_neg'], "", "", "-", $this->field_config['id_cre_']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['fecha_']['date_format'];
      if ($this->fecha_ != "")  
      { 
          nm_conv_data($this->fecha_, $this->field_config['fecha_']['date_format']) ; 
          $this->fecha__hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->fecha__hora = substr($this->fecha__hora, 0, -4);
          }
      } 
      if ($this->fecha_ == "" && $use_null)  
      { 
          $this->fecha_ = "null" ; 
      } 
      $this->field_config['fecha_']['date_format'] = $guarda_format_hora;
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
              $this->NM_ajax_info['fldList']['id_']['keyVal'] = form_causacion_creditos_banco_detalle_pack_protect_string($this->nmgp_dados_form['id_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['cuota_']) && $this->NM_ajax_changed['cuota_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['cuota_'] = $this->cuota_;
                  }
                  if (isset($this->NM_ajax_changed['fecha_']) && $this->NM_ajax_changed['fecha_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['fecha_'] = $this->fecha_;
                  }
                  if (isset($this->NM_ajax_changed['capital_']) && $this->NM_ajax_changed['capital_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['capital_'] = $this->capital_;
                  }
                  if (isset($this->NM_ajax_changed['provisioncuota_']) && $this->NM_ajax_changed['provisioncuota_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['provisioncuota_'] = $this->provisioncuota_;
                  }
                  if (isset($this->NM_ajax_changed['interes_']) && $this->NM_ajax_changed['interes_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['interes_'] = $this->interes_;
                  }
                  if (isset($this->NM_ajax_changed['seguros_']) && $this->NM_ajax_changed['seguros_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['seguros_'] = $this->seguros_;
                  }
                  if (isset($this->NM_ajax_changed['gastos_']) && $this->NM_ajax_changed['gastos_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['gastos_'] = $this->gastos_;
                  }
                  if (isset($this->NM_ajax_changed['total_']) && $this->NM_ajax_changed['total_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['total_'] = $this->total_;
                  }
                  if (isset($this->NM_ajax_changed['saldo_']) && $this->NM_ajax_changed['saldo_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['saldo_'] = $this->saldo_;
                  }
                  if (isset($this->NM_ajax_changed['id_']) && $this->NM_ajax_changed['id_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['id_'] = $this->id_;
                  }
                  if (isset($this->NM_ajax_changed['id_cre_']) && $this->NM_ajax_changed['id_cre_'])
                  {
                      $this->form_vert_form_causacion_creditos_banco_detalle[$this->nmgp_refresh_row]['id_cre_'] = $this->id_cre_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_causacion_creditos_banco_detalle);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_causacion_creditos_banco_detalle as $sc_seq_vert => $aRecData)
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cuota_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cuota_']);
                  $aLookup = array();
$aLookup[] = array(form_causacion_creditos_banco_detalle_pack_protect_string('1') => str_replace('<', '&lt;',form_causacion_creditos_banco_detalle_pack_protect_string("Sel")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['Lookup_cuota_'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['cuota_']) && !empty($this->NM_ajax_info['select_html']['cuota_']))
          {
              eval("\$sOptComp = \"" . str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['cuota_']) . "\";");
          }
          $aBinStr = decbin($aRecData['cuota_']);
          $aBinVal = array();
          $z       = 0;
          for ($x = strlen($aBinStr); $x > 0; $x--)
          {
              if (substr($aBinStr, ($x -1), 1) == 1)
              {
                  $aBinVal[] = pow(2, $z);
              }
              $z++;
          }
          $aRecData['cuota_'] = implode(';', $aBinVal);
          $sTmpValue = $aRecData['cuota_'];
                  $this->NM_ajax_info['fldList']['cuota_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'checkbox',
                       'switch'  => true,
                       'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-cuota_',
               'optMulti' => $sc_seq_vert,
                       );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cuota_' . $sc_seq_vert]['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cuota_' . $sc_seq_vert]['valList'][$i] = form_causacion_creditos_banco_detalle_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cuota_' . $sc_seq_vert]['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cuota_' . $sc_seq_vert]['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cuota_' . $sc_seq_vert]['labList'] = $aLabel;
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("fecha_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['fecha_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['fecha_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("capital_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['capital_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['capital_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("provisioncuota_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['provisioncuota_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['provisioncuota_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("interes_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['interes_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['interes_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("seguros_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['seguros_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['seguros_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("gastos_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['gastos_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['gastos_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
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
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("saldo_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['saldo_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['saldo_' . $sc_seq_vert] = array(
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_cre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_cre_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_cre_' . $sc_seq_vert] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['upload_dir'][$fieldName][] = $newName;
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
          $_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_capital_ = $this->capital_;
    $original_cuota_ = $this->cuota_;
    $original_gastos_ = $this->gastos_;
    $original_id_ = $this->id_;
    $original_interes_ = $this->interes_;
    $original_seguros_ = $this->seguros_;
}
   
      $nm_select = "SELECT estado FROM causacion_creditos_banco_detalle WHERE id=$this->id_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->estadoxy = array();
     if ($this->id_ != "")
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
                      $this->estadoxy[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->estadoxy = false;
          $this->estadoxy_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if(!empty($this->estadoxy )){

	if($this->estadoxy[0][0] == 1){
		$this->sc_field_readonly("cuota_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("capital_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("interes_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("seguros_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
		$this->sc_field_readonly("gastos_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));

	}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_capital_ != $this->capital_ || (isset($bFlagRead_capital_) && $bFlagRead_capital_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['capital_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['capital_' . $this->nmgp_refresh_row]['valList'] = array($this->capital_);
        $this->NM_ajax_changed['capital_'] = true;
    }
    if (($original_cuota_ != $this->cuota_ || (isset($bFlagRead_cuota_) && $bFlagRead_cuota_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['cuota_' . $this->nmgp_refresh_row]['type']    = 'checkbox';
        $this->NM_ajax_info['fldList']['cuota_' . $this->nmgp_refresh_row]['valList'] = array($this->cuota_);
        $this->NM_ajax_changed['cuota_'] = true;
    }
    if (($original_gastos_ != $this->gastos_ || (isset($bFlagRead_gastos_) && $bFlagRead_gastos_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['gastos_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['gastos_' . $this->nmgp_refresh_row]['valList'] = array($this->gastos_);
        $this->NM_ajax_changed['gastos_'] = true;
    }
    if (($original_id_ != $this->id_ || (isset($bFlagRead_id_) && $bFlagRead_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['valList'] = array($this->id_);
        $this->NM_ajax_changed['id_'] = true;
    }
    if (($original_interes_ != $this->interes_ || (isset($bFlagRead_interes_) && $bFlagRead_interes_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['interes_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['interes_' . $this->nmgp_refresh_row]['valList'] = array($this->interes_);
        $this->NM_ajax_changed['interes_'] = true;
    }
    if (($original_seguros_ != $this->seguros_ || (isset($bFlagRead_seguros_) && $bFlagRead_seguros_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['seguros_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['seguros_' . $this->nmgp_refresh_row]['valList'] = array($this->seguros_);
        $this->NM_ajax_changed['seguros_'] = true;
    }
}
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_fecha_ = $this->fecha_;
    $original_saldo_ = $this->saldo_;
    $original_total_ = $this->total_;
}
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





$this->sc_field_readonly("fecha_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
$this->sc_field_readonly("total_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
$this->sc_field_readonly("saldo_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_fecha_ != $this->fecha_ || (isset($bFlagRead_fecha_) && $bFlagRead_fecha_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['valList'] = array($this->fecha_);
        $this->NM_ajax_changed['fecha_'] = true;
    }
    if (($original_saldo_ != $this->saldo_ || (isset($bFlagRead_saldo_) && $bFlagRead_saldo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['saldo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['saldo_' . $this->nmgp_refresh_row]['valList'] = array($this->saldo_);
        $this->NM_ajax_changed['saldo_'] = true;
    }
    if (($original_total_ != $this->total_ || (isset($bFlagRead_total_) && $bFlagRead_total_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['valList'] = array($this->total_);
        $this->NM_ajax_changed['total_'] = true;
    }
}
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off'; 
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
      $this->capital_ = str_replace($sc_parm1, $sc_parm2, $this->capital_); 
      $this->provisioncuota_ = str_replace($sc_parm1, $sc_parm2, $this->provisioncuota_); 
      $this->interes_ = str_replace($sc_parm1, $sc_parm2, $this->interes_); 
      $this->seguros_ = str_replace($sc_parm1, $sc_parm2, $this->seguros_); 
      $this->gastos_ = str_replace($sc_parm1, $sc_parm2, $this->gastos_); 
      $this->total_ = str_replace($sc_parm1, $sc_parm2, $this->total_); 
      $this->saldo_ = str_replace($sc_parm1, $sc_parm2, $this->saldo_); 
      $this->capitalniff_ = str_replace($sc_parm1, $sc_parm2, $this->capitalniff_); 
      $this->interesniff_ = str_replace($sc_parm1, $sc_parm2, $this->interesniff_); 
      $this->saldoniff_ = str_replace($sc_parm1, $sc_parm2, $this->saldoniff_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->capital_ = "'" . $this->capital_ . "'";
      $this->provisioncuota_ = "'" . $this->provisioncuota_ . "'";
      $this->interes_ = "'" . $this->interes_ . "'";
      $this->seguros_ = "'" . $this->seguros_ . "'";
      $this->gastos_ = "'" . $this->gastos_ . "'";
      $this->total_ = "'" . $this->total_ . "'";
      $this->saldo_ = "'" . $this->saldo_ . "'";
      $this->capitalniff_ = "'" . $this->capitalniff_ . "'";
      $this->interesniff_ = "'" . $this->interesniff_ . "'";
      $this->saldoniff_ = "'" . $this->saldoniff_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->capital_ = str_replace("'", "", $this->capital_); 
      $this->provisioncuota_ = str_replace("'", "", $this->provisioncuota_); 
      $this->interes_ = str_replace("'", "", $this->interes_); 
      $this->seguros_ = str_replace("'", "", $this->seguros_); 
      $this->gastos_ = str_replace("'", "", $this->gastos_); 
      $this->total_ = str_replace("'", "", $this->total_); 
      $this->saldo_ = str_replace("'", "", $this->saldo_); 
      $this->capitalniff_ = str_replace("'", "", $this->capitalniff_); 
      $this->interesniff_ = str_replace("'", "", $this->interesniff_); 
      $this->saldoniff_ = str_replace("'", "", $this->saldoniff_); 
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
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['cuota_'] == $this->cuota_ &&
              $this->nmgp_dados_select['fecha_'] == $this->fecha_ &&
              $this->nmgp_dados_select['capital_'] == $this->capital_ &&
              $this->nmgp_dados_select['provisioncuota_'] == $this->provisioncuota_ &&
              $this->nmgp_dados_select['interes_'] == $this->interes_ &&
              $this->nmgp_dados_select['seguros_'] == $this->seguros_ &&
              $this->nmgp_dados_select['gastos_'] == $this->gastos_ &&
              $this->nmgp_dados_select['total_'] == $this->total_ &&
              $this->nmgp_dados_select['saldo_'] == $this->saldo_ &&
              $this->nmgp_dados_select['id_'] == $this->id_ &&
              $this->nmgp_dados_select['id_cre_'] == $this->id_cre_)
          { }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['cuota_'] = $this->cuota_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['fecha_'] = $this->fecha_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['capital_'] = $this->capital_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['provisioncuota_'] = $this->provisioncuota_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['interes_'] = $this->interes_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['seguros_'] = $this->seguros_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['gastos_'] = $this->gastos_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['total_'] = $this->total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['saldo_'] = $this->saldo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['id_cre_'] = $this->id_cre_;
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
      $NM_val_form['cuota_'] = $this->cuota_;
      $NM_val_form['fecha_'] = $this->fecha_;
      $NM_val_form['capital_'] = $this->capital_;
      $NM_val_form['provisioncuota_'] = $this->provisioncuota_;
      $NM_val_form['interes_'] = $this->interes_;
      $NM_val_form['seguros_'] = $this->seguros_;
      $NM_val_form['gastos_'] = $this->gastos_;
      $NM_val_form['total_'] = $this->total_;
      $NM_val_form['saldo_'] = $this->saldo_;
      $NM_val_form['id_'] = $this->id_;
      $NM_val_form['id_cre_'] = $this->id_cre_;
      $NM_val_form['capitalniff_'] = $this->capitalniff_;
      $NM_val_form['interesniff_'] = $this->interesniff_;
      $NM_val_form['saldoniff_'] = $this->saldoniff_;
      $NM_val_form['estado_'] = $this->estado_;
      $NM_val_form['idcausa_'] = $this->idcausa_;
      $NM_val_form['idmov_'] = $this->idmov_;
      $NM_val_form['id_cre_det_'] = $this->id_cre_det_;
      if ($this->id_ === "" || is_null($this->id_))  
      { 
          $this->id_ = 0;
      } 
      if ($this->id_cre_ === "" || is_null($this->id_cre_))  
      { 
          $this->id_cre_ = 0;
          $this->sc_force_zero[] = 'id_cre_';
      } 
      if ($this->capital_ === "" || is_null($this->capital_))  
      { 
          $this->capital_ = 0;
          $this->sc_force_zero[] = 'capital_';
      } 
      if ($this->interes_ === "" || is_null($this->interes_))  
      { 
          $this->interes_ = 0;
          $this->sc_force_zero[] = 'interes_';
      } 
      if ($this->seguros_ === "" || is_null($this->seguros_))  
      { 
          $this->seguros_ = 0;
          $this->sc_force_zero[] = 'seguros_';
      } 
      if ($this->gastos_ === "" || is_null($this->gastos_))  
      { 
          $this->gastos_ = 0;
          $this->sc_force_zero[] = 'gastos_';
      } 
      if ($this->total_ === "" || is_null($this->total_))  
      { 
          $this->total_ = 0;
          $this->sc_force_zero[] = 'total_';
      } 
      if ($this->saldo_ === "" || is_null($this->saldo_))  
      { 
          $this->saldo_ = 0;
          $this->sc_force_zero[] = 'saldo_';
      } 
      if ($this->capitalniff_ === "" || is_null($this->capitalniff_))  
      { 
          $this->capitalniff_ = 0;
          $this->sc_force_zero[] = 'capitalniff_';
      } 
      if ($this->interesniff_ === "" || is_null($this->interesniff_))  
      { 
          $this->interesniff_ = 0;
          $this->sc_force_zero[] = 'interesniff_';
      } 
      if ($this->saldoniff_ === "" || is_null($this->saldoniff_))  
      { 
          $this->saldoniff_ = 0;
          $this->sc_force_zero[] = 'saldoniff_';
      } 
      if ($this->estado_ === "" || is_null($this->estado_))  
      { 
          $this->estado_ = 0;
          $this->sc_force_zero[] = 'estado_';
      } 
      if ($this->idcausa_ === "" || is_null($this->idcausa_))  
      { 
          $this->idcausa_ = 0;
          $this->sc_force_zero[] = 'idcausa_';
      } 
      if ($this->idmov_ === "" || is_null($this->idmov_))  
      { 
          $this->idmov_ = 0;
          $this->sc_force_zero[] = 'idmov_';
      } 
      if ($this->cuota_ === "" || is_null($this->cuota_))  
      { 
          $this->cuota_ = 0;
          $this->sc_force_zero[] = 'cuota_';
      } 
      if ($this->id_cre_det_ === "" || is_null($this->id_cre_det_))  
      { 
          $this->id_cre_det_ = 0;
          $this->sc_force_zero[] = 'id_cre_det_';
      } 
      if ($this->provisioncuota_ === "" || is_null($this->provisioncuota_))  
      { 
          $this->provisioncuota_ = 0;
          $this->sc_force_zero[] = 'provisioncuota_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->fecha_ == "")  
          { 
              $this->fecha_ = "null"; 
              $NM_val_null[] = "fecha_";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['decimal_db'] == ",") 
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
                 form_causacion_creditos_banco_detalle_pack_ajax_response();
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
                  $SC_fields_update[] = "id_cre = $this->id_cre_, fecha = #$this->fecha_#, capital = $this->capital_, interes = $this->interes_, seguros = $this->seguros_, gastos = $this->gastos_, total = $this->total_, saldo = $this->saldo_, cuota = $this->cuota_, provisioncuota = $this->provisioncuota_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cre = $this->id_cre_, fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", capital = $this->capital_, interes = $this->interes_, seguros = $this->seguros_, gastos = $this->gastos_, total = $this->total_, saldo = $this->saldo_, cuota = $this->cuota_, provisioncuota = $this->provisioncuota_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cre = $this->id_cre_, fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", capital = $this->capital_, interes = $this->interes_, seguros = $this->seguros_, gastos = $this->gastos_, total = $this->total_, saldo = $this->saldo_, cuota = $this->cuota_, provisioncuota = $this->provisioncuota_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cre = $this->id_cre_, fecha = EXTEND('$this->fecha_', YEAR TO DAY), capital = $this->capital_, interes = $this->interes_, seguros = $this->seguros_, gastos = $this->gastos_, total = $this->total_, saldo = $this->saldo_, cuota = $this->cuota_, provisioncuota = $this->provisioncuota_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cre = $this->id_cre_, fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", capital = $this->capital_, interes = $this->interes_, seguros = $this->seguros_, gastos = $this->gastos_, total = $this->total_, saldo = $this->saldo_, cuota = $this->cuota_, provisioncuota = $this->provisioncuota_"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cre = $this->id_cre_, fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", capital = $this->capital_, interes = $this->interes_, seguros = $this->seguros_, gastos = $this->gastos_, total = $this->total_, saldo = $this->saldo_, cuota = $this->cuota_, provisioncuota = $this->provisioncuota_"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "id_cre = $this->id_cre_, fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", capital = $this->capital_, interes = $this->interes_, seguros = $this->seguros_, gastos = $this->gastos_, total = $this->total_, saldo = $this->saldo_, cuota = $this->cuota_, provisioncuota = $this->provisioncuota_"; 
              } 
              if (isset($NM_val_form['capitalniff_']) && $NM_val_form['capitalniff_'] != $this->nmgp_dados_select['capitalniff_']) 
              { 
                  $SC_fields_update[] = "capitalniff = $this->capitalniff_"; 
              } 
              if (isset($NM_val_form['interesniff_']) && $NM_val_form['interesniff_'] != $this->nmgp_dados_select['interesniff_']) 
              { 
                  $SC_fields_update[] = "interesniff = $this->interesniff_"; 
              } 
              if (isset($NM_val_form['saldoniff_']) && $NM_val_form['saldoniff_'] != $this->nmgp_dados_select['saldoniff_']) 
              { 
                  $SC_fields_update[] = "saldoniff = $this->saldoniff_"; 
              } 
              if (isset($NM_val_form['estado_']) && $NM_val_form['estado_'] != $this->nmgp_dados_select['estado_']) 
              { 
                  $SC_fields_update[] = "estado = $this->estado_"; 
              } 
              if (isset($NM_val_form['idcausa_']) && $NM_val_form['idcausa_'] != $this->nmgp_dados_select['idcausa_']) 
              { 
                  $SC_fields_update[] = "idcausa = $this->idcausa_"; 
              } 
              if (isset($NM_val_form['idmov_']) && $NM_val_form['idmov_'] != $this->nmgp_dados_select['idmov_']) 
              { 
                  $SC_fields_update[] = "idmov = $this->idmov_"; 
              } 
              if (isset($NM_val_form['id_cre_det_']) && $NM_val_form['id_cre_det_'] != $this->nmgp_dados_select['id_cre_det_']) 
              { 
                  $SC_fields_update[] = "id_cre_det = $this->id_cre_det_"; 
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
                                  form_causacion_creditos_banco_detalle_pack_ajax_response();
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_'])) { $this->id_ = $NM_val_form['id_']; }
              elseif (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_cre_'])) { $this->id_cre_ = $NM_val_form['id_cre_']; }
              elseif (isset($this->id_cre_)) { $this->nm_limpa_alfa($this->id_cre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['capital_'])) { $this->capital_ = $NM_val_form['capital_']; }
              elseif (isset($this->capital_)) { $this->nm_limpa_alfa($this->capital_); }
              if     (isset($NM_val_form) && isset($NM_val_form['interes_'])) { $this->interes_ = $NM_val_form['interes_']; }
              elseif (isset($this->interes_)) { $this->nm_limpa_alfa($this->interes_); }
              if     (isset($NM_val_form) && isset($NM_val_form['seguros_'])) { $this->seguros_ = $NM_val_form['seguros_']; }
              elseif (isset($this->seguros_)) { $this->nm_limpa_alfa($this->seguros_); }
              if     (isset($NM_val_form) && isset($NM_val_form['gastos_'])) { $this->gastos_ = $NM_val_form['gastos_']; }
              elseif (isset($this->gastos_)) { $this->nm_limpa_alfa($this->gastos_); }
              if     (isset($NM_val_form) && isset($NM_val_form['total_'])) { $this->total_ = $NM_val_form['total_']; }
              elseif (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
              if     (isset($NM_val_form) && isset($NM_val_form['saldo_'])) { $this->saldo_ = $NM_val_form['saldo_']; }
              elseif (isset($this->saldo_)) { $this->nm_limpa_alfa($this->saldo_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cuota_'])) { $this->cuota_ = $NM_val_form['cuota_']; }
              elseif (isset($this->cuota_)) { $this->nm_limpa_alfa($this->cuota_); }
              if     (isset($NM_val_form) && isset($NM_val_form['provisioncuota_'])) { $this->provisioncuota_ = $NM_val_form['provisioncuota_']; }
              elseif (isset($this->provisioncuota_)) { $this->nm_limpa_alfa($this->provisioncuota_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('cuota_', 'fecha_', 'capital_', 'provisioncuota_', 'interes_', 'seguros_', 'gastos_', 'total_', 'saldo_', 'id_', 'id_cre_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['cuota_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['capital_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['provisioncuota_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['interes_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['seguros_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['gastos_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['total_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['saldo_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_cre_' . $this->nmgp_refresh_row] = 'on';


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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['decimal_db'] == ",") 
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
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES ($this->id_cre_, #$this->fecha_#, $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, EXTEND('$this->fecha_', YEAR TO DAY), $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota) VALUES (" . $NM_seq_auto . "$this->id_cre_, " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", $this->capital_, $this->interes_, $this->seguros_, $this->gastos_, $this->total_, $this->saldo_, $this->capitalniff_, $this->interesniff_, $this->saldoniff_, $this->estado_, $this->idcausa_, $this->idmov_, $this->cuota_, $this->id_cre_det_, $this->provisioncuota_)"; 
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
                              form_causacion_creditos_banco_detalle_pack_ajax_response();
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
                          form_causacion_creditos_banco_detalle_pack_ajax_response();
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['cuota_'] = $this->cuota_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['fecha_'] = $this->fecha_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['capital_'] = $this->capital_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['provisioncuota_'] = $this->provisioncuota_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['interes_'] = $this->interes_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['seguros_'] = $this->seguros_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['gastos_'] = $this->gastos_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['total_'] = $this->total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['saldo_'] = $this->saldo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert]['id_cre_'] = $this->id_cre_;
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
              if (isset($this->id_cre_)) { $this->nm_limpa_alfa($this->id_cre_); }
              if (isset($this->capital_)) { $this->nm_limpa_alfa($this->capital_); }
              if (isset($this->interes_)) { $this->nm_limpa_alfa($this->interes_); }
              if (isset($this->seguros_)) { $this->nm_limpa_alfa($this->seguros_); }
              if (isset($this->gastos_)) { $this->nm_limpa_alfa($this->gastos_); }
              if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
              if (isset($this->saldo_)) { $this->nm_limpa_alfa($this->saldo_); }
              if (isset($this->cuota_)) { $this->nm_limpa_alfa($this->cuota_); }
              if (isset($this->provisioncuota_)) { $this->nm_limpa_alfa($this->provisioncuota_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

                  $aLookup = array();
$aLookup[] = array(form_causacion_creditos_banco_detalle_pack_protect_string('1') => str_replace('<', '&lt;',form_causacion_creditos_banco_detalle_pack_protect_string("Sel")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['Lookup_cuota_'][] = '1';
          $sLabelTemp = '';
          $aTemp_cuota_ = explode(';', $this->cuota_);
          foreach ($aTemp_cuota_ as $i => $v)
          {
              $aTemp_cuota_[$i] = form_causacion_creditos_banco_detalle_pack_protect_string(NM_charset_to_utf8($v));
          }
          foreach ($aLookup as $aValData)
          {
              if (in_array(key($aValData), $aTemp_cuota_))
              {
                  if ('' != $sLabelTemp)
                  {
                      $sLabelTemp .= '<br />';
                  }
                  $sLabelTemp .= current($aValData);
              }
          }
          $tmpLabel_cuota_ = $sLabelTemp;
                  $this->NM_ajax_info['fldList']['cuota_' . $this->nmgp_refresh_row]['type']    = 'checkbox';
                  $this->NM_ajax_info['fldList']['cuota_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cuota_)));
                  $this->NM_ajax_info['fldList']['cuota_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_cuota_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuota_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuota_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cuota_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cuota_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->fecha_)));
                  $this->NM_ajax_info['fldList']['fecha_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_fecha_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['fecha_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['capital_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['capital_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->capital_)));
                  $this->NM_ajax_info['fldList']['capital_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_capital_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['capital_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['capital_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['capital_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['capital_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $tmpLabel_provisioncuota_ = $this->provisioncuota_;
                  $this->NM_ajax_info['fldList']['provisioncuota_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['provisioncuota_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->provisioncuota_)));
                  $this->NM_ajax_info['fldList']['provisioncuota_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_provisioncuota_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['provisioncuota_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['provisioncuota_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['provisioncuota_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['provisioncuota_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['interes_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['interes_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->interes_)));
                  $this->NM_ajax_info['fldList']['interes_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_interes_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['interes_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['interes_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['interes_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['interes_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['seguros_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['seguros_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->seguros_)));
                  $this->NM_ajax_info['fldList']['seguros_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_seguros_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['seguros_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['seguros_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['seguros_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['seguros_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['gastos_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['gastos_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->gastos_)));
                  $this->NM_ajax_info['fldList']['gastos_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_gastos_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['gastos_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['gastos_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['gastos_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['gastos_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['total_' . $this->nmgp_refresh_row]['type']    = 'text';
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

                  $this->NM_ajax_info['fldList']['saldo_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['saldo_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->saldo_)));
                  $this->NM_ajax_info['fldList']['saldo_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_saldo_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['saldo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['saldo_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['saldo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['saldo_' . $this->nmgp_refresh_row] = "on";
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

                  $this->NM_ajax_info['fldList']['id_cre_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['id_cre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_cre_)));
                  $this->NM_ajax_info['fldList']['id_cre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_cre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_cre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_cre_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_cre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_cre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }


                  $this->nm_tira_formatacao();
                  $this->nm_converte_datas();

                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['decimal_db'] == ",") 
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
                          form_causacion_creditos_banco_detalle_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'] + 1; 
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
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['parms'] = "id_?#?$this->id_?@?"; 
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
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_causacion_creditos_banco_detalle']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_causacion_creditos_banco_detalle = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter'] . ")";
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_causacion_creditos_banco_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'] = $qt_geral_reg_form_causacion_creditos_banco_detalle;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = 0; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_causacion_creditos_banco_detalle = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_causacion_creditos_banco_detalle) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] > $qt_geral_reg_form_causacion_creditos_banco_detalle)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = $qt_geral_reg_form_causacion_creditos_banco_detalle - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = ($qt_geral_reg_form_causacion_creditos_banco_detalle + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_I_E'] = 0; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, id_cre, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id, id_cre, convert(char(23),fecha,121), capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, id_cre, EXTEND(fecha, YEAR TO DAY), capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, id_cre, fecha, capital, interes, seguros, gastos, total, saldo, capitalniff, interesniff, saldoniff, estado, idcausa, idmov, cuota, id_cre_det, provisioncuota from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_'] = $this->id_;
              $this->id_cre_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_cre_'] = $this->id_cre_;
              $this->fecha_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['fecha_'] = $this->fecha_;
              $this->capital_ = trim($rs->fields[3]) ; 
              $this->nmgp_dados_select['capital_'] = $this->capital_;
              $this->interes_ = trim($rs->fields[4]) ; 
              $this->nmgp_dados_select['interes_'] = $this->interes_;
              $this->seguros_ = trim($rs->fields[5]) ; 
              $this->nmgp_dados_select['seguros_'] = $this->seguros_;
              $this->gastos_ = trim($rs->fields[6]) ; 
              $this->nmgp_dados_select['gastos_'] = $this->gastos_;
              $this->total_ = trim($rs->fields[7]) ; 
              $this->nmgp_dados_select['total_'] = $this->total_;
              $this->saldo_ = trim($rs->fields[8]) ; 
              $this->nmgp_dados_select['saldo_'] = $this->saldo_;
              $this->capitalniff_ = trim($rs->fields[9]) ; 
              $this->nmgp_dados_select['capitalniff_'] = $this->capitalniff_;
              $this->interesniff_ = trim($rs->fields[10]) ; 
              $this->nmgp_dados_select['interesniff_'] = $this->interesniff_;
              $this->saldoniff_ = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['saldoniff_'] = $this->saldoniff_;
              $this->estado_ = $rs->fields[12] ; 
              $this->nmgp_dados_select['estado_'] = $this->estado_;
              $this->idcausa_ = $rs->fields[13] ; 
              $this->nmgp_dados_select['idcausa_'] = $this->idcausa_;
              $this->idmov_ = $rs->fields[14] ; 
              $this->nmgp_dados_select['idmov_'] = $this->idmov_;
              $this->cuota_ = $rs->fields[15] ; 
              $this->nmgp_dados_select['cuota_'] = $this->cuota_;
              $this->id_cre_det_ = $rs->fields[16] ; 
              $this->nmgp_dados_select['id_cre_det_'] = $this->id_cre_det_;
              $this->provisioncuota_ = trim($rs->fields[17]) ; 
              $this->nmgp_dados_select['provisioncuota_'] = $this->provisioncuota_;
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_ = (string)$this->id_; 
              $this->id_cre_ = (string)$this->id_cre_; 
              $this->capital_ = (strpos(strtolower($this->capital_), "e")) ? (float)$this->capital_ : $this->capital_; 
              $this->capital_ = (string)$this->capital_; 
              $this->interes_ = (strpos(strtolower($this->interes_), "e")) ? (float)$this->interes_ : $this->interes_; 
              $this->interes_ = (string)$this->interes_; 
              $this->seguros_ = (strpos(strtolower($this->seguros_), "e")) ? (float)$this->seguros_ : $this->seguros_; 
              $this->seguros_ = (string)$this->seguros_; 
              $this->gastos_ = (strpos(strtolower($this->gastos_), "e")) ? (float)$this->gastos_ : $this->gastos_; 
              $this->gastos_ = (string)$this->gastos_; 
              $this->total_ = (strpos(strtolower($this->total_), "e")) ? (float)$this->total_ : $this->total_; 
              $this->total_ = (string)$this->total_; 
              $this->saldo_ = (strpos(strtolower($this->saldo_), "e")) ? (float)$this->saldo_ : $this->saldo_; 
              $this->saldo_ = (string)$this->saldo_; 
              $this->capitalniff_ = (strpos(strtolower($this->capitalniff_), "e")) ? (float)$this->capitalniff_ : $this->capitalniff_; 
              $this->capitalniff_ = (string)$this->capitalniff_; 
              $this->interesniff_ = (strpos(strtolower($this->interesniff_), "e")) ? (float)$this->interesniff_ : $this->interesniff_; 
              $this->interesniff_ = (string)$this->interesniff_; 
              $this->saldoniff_ = (strpos(strtolower($this->saldoniff_), "e")) ? (float)$this->saldoniff_ : $this->saldoniff_; 
              $this->saldoniff_ = (string)$this->saldoniff_; 
              $this->estado_ = (string)$this->estado_; 
              $this->idcausa_ = (string)$this->idcausa_; 
              $this->idmov_ = (string)$this->idmov_; 
              $this->cuota_ = (string)$this->cuota_; 
              $this->id_cre_det_ = (string)$this->id_cre_det_; 
              $this->provisioncuota_ = (strpos(strtolower($this->provisioncuota_), "e")) ? (float)$this->provisioncuota_ : $this->provisioncuota_; 
              $this->provisioncuota_ = (string)$this->provisioncuota_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['parms'] = "id_?#?$this->id_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['cuota_'] =  $this->cuota_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['capital_'] =  $this->capital_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['provisioncuota_'] =  $this->provisioncuota_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['interes_'] =  $this->interes_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['seguros_'] =  $this->seguros_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['gastos_'] =  $this->gastos_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['saldo_'] =  $this->saldo_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_cre_'] =  $this->id_cre_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['capitalniff_'] =  $this->capitalniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['interesniff_'] =  $this->interesniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['saldoniff_'] =  $this->saldoniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['estado_'] =  $this->estado_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['idcausa_'] =  $this->idcausa_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['idmov_'] =  $this->idmov_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_cre_det_'] =  $this->id_cre_det_; 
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
          ksort ($this->form_vert_form_causacion_creditos_banco_detalle); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] < (($qt_geral_reg_form_causacion_creditos_banco_detalle + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opcao'] = '';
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
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['embutida_multi']) 
          { 
          } 
          else 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->id_ = "";  
              $this->id_cre_ = "";  
              $this->fecha_ = "";  
              $this->capital_ = "";  
              $this->interes_ = "";  
              $this->seguros_ = "";  
              $this->gastos_ = "";  
              $this->total_ = "";  
              $this->saldo_ = "";  
              $this->cuota_ = htmlentities("0");  
              $this->provisioncuota_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['cuota_'] =  $this->cuota_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['capital_'] =  $this->capital_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['provisioncuota_'] =  $this->provisioncuota_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['interes_'] =  $this->interes_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['seguros_'] =  $this->seguros_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['gastos_'] =  $this->gastos_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['saldo_'] =  $this->saldo_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_cre_'] =  $this->id_cre_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['capitalniff_'] =  $this->capitalniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['interesniff_'] =  $this->interesniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['saldoniff_'] =  $this->saldoniff_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['estado_'] =  $this->estado_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['idcausa_'] =  $this->idcausa_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['idmov_'] =  $this->idmov_; 
             $this->form_vert_form_causacion_creditos_banco_detalle[$sc_seq_vert]['id_cre_det_'] =  $this->id_cre_det_; 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['id_cre']['0'] =  $nmgp_dados_select['id_cre_'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha_'];
           $this->SC_log_arr['fields']['capital']['0'] =  $nmgp_dados_select['capital_'];
           $this->SC_log_arr['fields']['interes']['0'] =  $nmgp_dados_select['interes_'];
           $this->SC_log_arr['fields']['seguros']['0'] =  $nmgp_dados_select['seguros_'];
           $this->SC_log_arr['fields']['gastos']['0'] =  $nmgp_dados_select['gastos_'];
           $this->SC_log_arr['fields']['total']['0'] =  $nmgp_dados_select['total_'];
           $this->SC_log_arr['fields']['saldo']['0'] =  $nmgp_dados_select['saldo_'];
           $this->SC_log_arr['fields']['capitalniff']['0'] =  $nmgp_dados_select['capitalniff_'];
           $this->SC_log_arr['fields']['interesniff']['0'] =  $nmgp_dados_select['interesniff_'];
           $this->SC_log_arr['fields']['saldoniff']['0'] =  $nmgp_dados_select['saldoniff_'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado_'];
           $this->SC_log_arr['fields']['idcausa']['0'] =  $nmgp_dados_select['idcausa_'];
           $this->SC_log_arr['fields']['idmov']['0'] =  $nmgp_dados_select['idmov_'];
           $this->SC_log_arr['fields']['cuota']['0'] =  $nmgp_dados_select['cuota_'];
           $this->SC_log_arr['fields']['id_cre_det']['0'] =  $nmgp_dados_select['id_cre_det_'];
           $this->SC_log_arr['fields']['provisioncuota']['0'] =  $nmgp_dados_select['provisioncuota_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_cre']['1'] =  $this->id_cre_;
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha_;
       $this->SC_log_arr['fields']['capital']['1'] =  $this->capital_;
       $this->SC_log_arr['fields']['interes']['1'] =  $this->interes_;
       $this->SC_log_arr['fields']['seguros']['1'] =  $this->seguros_;
       $this->SC_log_arr['fields']['gastos']['1'] =  $this->gastos_;
       $this->SC_log_arr['fields']['total']['1'] =  $this->total_;
       $this->SC_log_arr['fields']['saldo']['1'] =  $this->saldo_;
       $this->SC_log_arr['fields']['capitalniff']['1'] =  $this->capitalniff_;
       $this->SC_log_arr['fields']['interesniff']['1'] =  $this->interesniff_;
       $this->SC_log_arr['fields']['saldoniff']['1'] =  $this->saldoniff_;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado_;
       $this->SC_log_arr['fields']['idcausa']['1'] =  $this->idcausa_;
       $this->SC_log_arr['fields']['idmov']['1'] =  $this->idmov_;
       $this->SC_log_arr['fields']['cuota']['1'] =  $this->cuota_;
       $this->SC_log_arr['fields']['id_cre_det']['1'] =  $this->id_cre_det_;
       $this->SC_log_arr['fields']['provisioncuota']['1'] =  $this->provisioncuota_;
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
       $Log_labels['id_cre'] =  "Id Cre";
       $Log_labels['fecha'] =  "Fecha";
       $Log_labels['capital'] =  "Capital";
       $Log_labels['interes'] =  "Interes";
       $Log_labels['seguros'] =  "Seguros";
       $Log_labels['gastos'] =  "Gastos";
       $Log_labels['total'] =  "Total";
       $Log_labels['saldo'] =  "Saldo Credito";
       $Log_labels['capitalniff'] =  "Capitalniff";
       $Log_labels['interesniff'] =  "Interesniff";
       $Log_labels['saldoniff'] =  "Saldoniff";
       $Log_labels['estado'] =  "Estado";
       $Log_labels['idcausa'] =  "Idcausa";
       $Log_labels['idmov'] =  "Idmov";
       $Log_labels['cuota'] =  "Cuota";
       $Log_labels['id_cre_det'] =  "Id Cre Det";
       $Log_labels['provisioncuota'] =  "Int.provisionado";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function capital__onChange()
{
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
  
$original_capital_ = $this->capital_;
$original_id_ = $this->id_;
$original_interes_ = $this->interes_;
$original_seguros_ = $this->seguros_;
$original_gastos_ = $this->gastos_;
$original_provisioncuota_ = $this->provisioncuota_;
$original_total_ = $this->total_;
$original_id_cre_ = $this->id_cre_;
$original_saldo_ = $this->saldo_;


     $nm_select ="UPDATE causacion_creditos_banco_detalle SET  capital = $this->capital_  WHERE id = $this->id_  "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->summary();

$modificado_capital_ = $this->capital_;
$modificado_id_ = $this->id_;
$modificado_interes_ = $this->interes_;
$modificado_seguros_ = $this->seguros_;
$modificado_gastos_ = $this->gastos_;
$modificado_provisioncuota_ = $this->provisioncuota_;
$modificado_total_ = $this->total_;
$modificado_id_cre_ = $this->id_cre_;
$modificado_saldo_ = $this->saldo_;
$this->nm_formatar_campos('capital_', 'id_', 'interes_', 'seguros_', 'gastos_', 'provisioncuota_', 'total_', 'id_cre_', 'saldo_');
$this->nmgp_refresh_fields = array();
if ($original_capital_ !== $modificado_capital_ || isset($this->nmgp_cmp_readonly['capital_']) || (isset($bFlagRead_capital_) && $bFlagRead_capital_))
{
    $this->nmgp_refresh_fields[] = 'capital_';
    $this->NM_ajax_changed['capital_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_interes_ !== $modificado_interes_ || isset($this->nmgp_cmp_readonly['interes_']) || (isset($bFlagRead_interes_) && $bFlagRead_interes_))
{
    $this->nmgp_refresh_fields[] = 'interes_';
    $this->NM_ajax_changed['interes_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_seguros_ !== $modificado_seguros_ || isset($this->nmgp_cmp_readonly['seguros_']) || (isset($bFlagRead_seguros_) && $bFlagRead_seguros_))
{
    $this->nmgp_refresh_fields[] = 'seguros_';
    $this->NM_ajax_changed['seguros_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_gastos_ !== $modificado_gastos_ || isset($this->nmgp_cmp_readonly['gastos_']) || (isset($bFlagRead_gastos_) && $bFlagRead_gastos_))
{
    $this->nmgp_refresh_fields[] = 'gastos_';
    $this->NM_ajax_changed['gastos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_provisioncuota_ !== $modificado_provisioncuota_ || isset($this->nmgp_cmp_readonly['provisioncuota_']) || (isset($bFlagRead_provisioncuota_) && $bFlagRead_provisioncuota_))
{
    $this->nmgp_refresh_fields[] = 'provisioncuota_';
    $this->NM_ajax_changed['provisioncuota_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_cre_ !== $modificado_id_cre_ || isset($this->nmgp_cmp_readonly['id_cre_']) || (isset($bFlagRead_id_cre_) && $bFlagRead_id_cre_))
{
    $this->nmgp_refresh_fields[] = 'id_cre_';
    $this->NM_ajax_changed['id_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_saldo_ !== $modificado_saldo_ || isset($this->nmgp_cmp_readonly['saldo_']) || (isset($bFlagRead_saldo_) && $bFlagRead_saldo_))
{
    $this->nmgp_refresh_fields[] = 'saldo_';
    $this->NM_ajax_changed['saldo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'capital';
form_causacion_creditos_banco_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
}
function cuota__onClick()
{
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
  
$original_cuota_ = $this->cuota_;
$original_id_ = $this->id_;

if ($this->cuota_ ==1){
	
     $nm_select ="UPDATE causacion_creditos_banco_detalle SET  cuota = $this->cuota_  WHERE id = $this->id_  "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}else{
	
     $nm_select ="UPDATE causacion_creditos_banco_detalle SET  cuota = 0 WHERE id = $this->id_  "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}


$modificado_cuota_ = $this->cuota_;
$modificado_id_ = $this->id_;
$this->nm_formatar_campos('cuota_', 'id_');
$this->nmgp_refresh_fields = array();
if ($original_cuota_ !== $modificado_cuota_ || isset($this->nmgp_cmp_readonly['cuota_']) || (isset($bFlagRead_cuota_) && $bFlagRead_cuota_))
{
    $this->nmgp_refresh_fields[] = 'cuota_';
    $this->NM_ajax_changed['cuota_'] = true;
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
$this->NM_ajax_info['event_field'] = 'cuota';
form_causacion_creditos_banco_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
}
function gastos__onChange()
{
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
  
$original_gastos_ = $this->gastos_;
$original_id_ = $this->id_;
$original_capital_ = $this->capital_;
$original_interes_ = $this->interes_;
$original_seguros_ = $this->seguros_;
$original_provisioncuota_ = $this->provisioncuota_;
$original_total_ = $this->total_;
$original_id_cre_ = $this->id_cre_;
$original_saldo_ = $this->saldo_;


     $nm_select ="UPDATE causacion_creditos_banco_detalle SET gastos = $this->gastos_  WHERE id = $this->id_  "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->summary();

$modificado_gastos_ = $this->gastos_;
$modificado_id_ = $this->id_;
$modificado_capital_ = $this->capital_;
$modificado_interes_ = $this->interes_;
$modificado_seguros_ = $this->seguros_;
$modificado_provisioncuota_ = $this->provisioncuota_;
$modificado_total_ = $this->total_;
$modificado_id_cre_ = $this->id_cre_;
$modificado_saldo_ = $this->saldo_;
$this->nm_formatar_campos('gastos_', 'id_', 'capital_', 'interes_', 'seguros_', 'provisioncuota_', 'total_', 'id_cre_', 'saldo_');
$this->nmgp_refresh_fields = array();
if ($original_gastos_ !== $modificado_gastos_ || isset($this->nmgp_cmp_readonly['gastos_']) || (isset($bFlagRead_gastos_) && $bFlagRead_gastos_))
{
    $this->nmgp_refresh_fields[] = 'gastos_';
    $this->NM_ajax_changed['gastos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_capital_ !== $modificado_capital_ || isset($this->nmgp_cmp_readonly['capital_']) || (isset($bFlagRead_capital_) && $bFlagRead_capital_))
{
    $this->nmgp_refresh_fields[] = 'capital_';
    $this->NM_ajax_changed['capital_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_interes_ !== $modificado_interes_ || isset($this->nmgp_cmp_readonly['interes_']) || (isset($bFlagRead_interes_) && $bFlagRead_interes_))
{
    $this->nmgp_refresh_fields[] = 'interes_';
    $this->NM_ajax_changed['interes_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_seguros_ !== $modificado_seguros_ || isset($this->nmgp_cmp_readonly['seguros_']) || (isset($bFlagRead_seguros_) && $bFlagRead_seguros_))
{
    $this->nmgp_refresh_fields[] = 'seguros_';
    $this->NM_ajax_changed['seguros_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_provisioncuota_ !== $modificado_provisioncuota_ || isset($this->nmgp_cmp_readonly['provisioncuota_']) || (isset($bFlagRead_provisioncuota_) && $bFlagRead_provisioncuota_))
{
    $this->nmgp_refresh_fields[] = 'provisioncuota_';
    $this->NM_ajax_changed['provisioncuota_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_cre_ !== $modificado_id_cre_ || isset($this->nmgp_cmp_readonly['id_cre_']) || (isset($bFlagRead_id_cre_) && $bFlagRead_id_cre_))
{
    $this->nmgp_refresh_fields[] = 'id_cre_';
    $this->NM_ajax_changed['id_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_saldo_ !== $modificado_saldo_ || isset($this->nmgp_cmp_readonly['saldo_']) || (isset($bFlagRead_saldo_) && $bFlagRead_saldo_))
{
    $this->nmgp_refresh_fields[] = 'saldo_';
    $this->NM_ajax_changed['saldo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'gastos';
form_causacion_creditos_banco_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
}
function interes__onChange()
{
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
  
$original_interes_ = $this->interes_;
$original_id_ = $this->id_;
$original_capital_ = $this->capital_;
$original_seguros_ = $this->seguros_;
$original_gastos_ = $this->gastos_;
$original_provisioncuota_ = $this->provisioncuota_;
$original_total_ = $this->total_;
$original_id_cre_ = $this->id_cre_;
$original_saldo_ = $this->saldo_;


     $nm_select ="UPDATE causacion_creditos_banco_detalle SET  interes = $this->interes_  WHERE id = $this->id_  "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->summary();

$modificado_interes_ = $this->interes_;
$modificado_id_ = $this->id_;
$modificado_capital_ = $this->capital_;
$modificado_seguros_ = $this->seguros_;
$modificado_gastos_ = $this->gastos_;
$modificado_provisioncuota_ = $this->provisioncuota_;
$modificado_total_ = $this->total_;
$modificado_id_cre_ = $this->id_cre_;
$modificado_saldo_ = $this->saldo_;
$this->nm_formatar_campos('interes_', 'id_', 'capital_', 'seguros_', 'gastos_', 'provisioncuota_', 'total_', 'id_cre_', 'saldo_');
$this->nmgp_refresh_fields = array();
if ($original_interes_ !== $modificado_interes_ || isset($this->nmgp_cmp_readonly['interes_']) || (isset($bFlagRead_interes_) && $bFlagRead_interes_))
{
    $this->nmgp_refresh_fields[] = 'interes_';
    $this->NM_ajax_changed['interes_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_capital_ !== $modificado_capital_ || isset($this->nmgp_cmp_readonly['capital_']) || (isset($bFlagRead_capital_) && $bFlagRead_capital_))
{
    $this->nmgp_refresh_fields[] = 'capital_';
    $this->NM_ajax_changed['capital_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_seguros_ !== $modificado_seguros_ || isset($this->nmgp_cmp_readonly['seguros_']) || (isset($bFlagRead_seguros_) && $bFlagRead_seguros_))
{
    $this->nmgp_refresh_fields[] = 'seguros_';
    $this->NM_ajax_changed['seguros_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_gastos_ !== $modificado_gastos_ || isset($this->nmgp_cmp_readonly['gastos_']) || (isset($bFlagRead_gastos_) && $bFlagRead_gastos_))
{
    $this->nmgp_refresh_fields[] = 'gastos_';
    $this->NM_ajax_changed['gastos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_provisioncuota_ !== $modificado_provisioncuota_ || isset($this->nmgp_cmp_readonly['provisioncuota_']) || (isset($bFlagRead_provisioncuota_) && $bFlagRead_provisioncuota_))
{
    $this->nmgp_refresh_fields[] = 'provisioncuota_';
    $this->NM_ajax_changed['provisioncuota_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_cre_ !== $modificado_id_cre_ || isset($this->nmgp_cmp_readonly['id_cre_']) || (isset($bFlagRead_id_cre_) && $bFlagRead_id_cre_))
{
    $this->nmgp_refresh_fields[] = 'id_cre_';
    $this->NM_ajax_changed['id_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_saldo_ !== $modificado_saldo_ || isset($this->nmgp_cmp_readonly['saldo_']) || (isset($bFlagRead_saldo_) && $bFlagRead_saldo_))
{
    $this->nmgp_refresh_fields[] = 'saldo_';
    $this->NM_ajax_changed['saldo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'interes';
form_causacion_creditos_banco_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
}
function seguros__onChange()
{
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
  
$original_seguros_ = $this->seguros_;
$original_id_ = $this->id_;
$original_capital_ = $this->capital_;
$original_interes_ = $this->interes_;
$original_gastos_ = $this->gastos_;
$original_provisioncuota_ = $this->provisioncuota_;
$original_total_ = $this->total_;
$original_id_cre_ = $this->id_cre_;
$original_saldo_ = $this->saldo_;


     $nm_select ="UPDATE causacion_creditos_banco_detalle SET  seguros = $this->seguros_  WHERE id = $this->id_  "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$this->summary();

$modificado_seguros_ = $this->seguros_;
$modificado_id_ = $this->id_;
$modificado_capital_ = $this->capital_;
$modificado_interes_ = $this->interes_;
$modificado_gastos_ = $this->gastos_;
$modificado_provisioncuota_ = $this->provisioncuota_;
$modificado_total_ = $this->total_;
$modificado_id_cre_ = $this->id_cre_;
$modificado_saldo_ = $this->saldo_;
$this->nm_formatar_campos('seguros_', 'id_', 'capital_', 'interes_', 'gastos_', 'provisioncuota_', 'total_', 'id_cre_', 'saldo_');
$this->nmgp_refresh_fields = array();
if ($original_seguros_ !== $modificado_seguros_ || isset($this->nmgp_cmp_readonly['seguros_']) || (isset($bFlagRead_seguros_) && $bFlagRead_seguros_))
{
    $this->nmgp_refresh_fields[] = 'seguros_';
    $this->NM_ajax_changed['seguros_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_ !== $modificado_id_ || isset($this->nmgp_cmp_readonly['id_']) || (isset($bFlagRead_id_) && $bFlagRead_id_))
{
    $this->nmgp_refresh_fields[] = 'id_';
    $this->NM_ajax_changed['id_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_capital_ !== $modificado_capital_ || isset($this->nmgp_cmp_readonly['capital_']) || (isset($bFlagRead_capital_) && $bFlagRead_capital_))
{
    $this->nmgp_refresh_fields[] = 'capital_';
    $this->NM_ajax_changed['capital_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_interes_ !== $modificado_interes_ || isset($this->nmgp_cmp_readonly['interes_']) || (isset($bFlagRead_interes_) && $bFlagRead_interes_))
{
    $this->nmgp_refresh_fields[] = 'interes_';
    $this->NM_ajax_changed['interes_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_gastos_ !== $modificado_gastos_ || isset($this->nmgp_cmp_readonly['gastos_']) || (isset($bFlagRead_gastos_) && $bFlagRead_gastos_))
{
    $this->nmgp_refresh_fields[] = 'gastos_';
    $this->NM_ajax_changed['gastos_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_provisioncuota_ !== $modificado_provisioncuota_ || isset($this->nmgp_cmp_readonly['provisioncuota_']) || (isset($bFlagRead_provisioncuota_) && $bFlagRead_provisioncuota_))
{
    $this->nmgp_refresh_fields[] = 'provisioncuota_';
    $this->NM_ajax_changed['provisioncuota_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_id_cre_ !== $modificado_id_cre_ || isset($this->nmgp_cmp_readonly['id_cre_']) || (isset($bFlagRead_id_cre_) && $bFlagRead_id_cre_))
{
    $this->nmgp_refresh_fields[] = 'id_cre_';
    $this->NM_ajax_changed['id_cre_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_saldo_ !== $modificado_saldo_ || isset($this->nmgp_cmp_readonly['saldo_']) || (isset($bFlagRead_saldo_) && $bFlagRead_saldo_))
{
    $this->nmgp_refresh_fields[] = 'saldo_';
    $this->NM_ajax_changed['saldo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'seguros';
form_causacion_creditos_banco_detalle_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
}
function summary()
{
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'on';
  
$tott=$this->capital_ +$this->interes_ +$this->seguros_ +$this->gastos_ +$this->provisioncuota_ ;
$idd=$this->id_ -1;

$this->total_ = $tott;

 
      $nm_select = "Select id from causacion_creditos_banco_detalle where id_cre = ".$this->id_cre_ ." order by id asc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dato2 = array();
     if ($this->id_cre_ != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->dato2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dato2 = false;
          $this->dato2_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$idcre = (!empty($this->dato2 )) ? $this->dato2[0][0] : 0;

if($this->id_  != $idcre){
	 
      $nm_select = "Select saldo from causacion_creditos_banco_detalle where id = $idd "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dato1 = array();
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
                      $this->dato1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dato1 = false;
          $this->dato1_erro = $this->Db->ErrorMsg();
      } 
;
	$salant = (!empty($this->dato1 )) ? $this->dato1[0][0] : 0;
	$this->saldo_ =($salant-$this->capital_ );
	$update_sql2 = "UPDATE causacion_creditos_banco_detalle SET total = $tott, saldo = ($salant-$tott) WHERE id =". $this->id_ ;
	
     $nm_select = $update_sql2; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}else{
	 
      $nm_select = "Select monto from creditos_banco where id=$this->id_cre_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dat1 = array();
     if ($this->id_cre_ != "")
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
     } 
;
	$salant = (!empty($this->dat1 )) ? $this->dat1[0][0] : 0;
	$this->saldo_ =($salant-$this->capital_ );
	$update_sql2 = "UPDATE causacion_creditos_banco_detalle SET total = $tott, saldo = ($salant-$tott) WHERE id =". $this->id_ ;
	
     $nm_select = $update_sql2; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_causacion_creditos_banco_detalle_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
$_SESSION['scriptcase']['form_causacion_creditos_banco_detalle']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_causacion_creditos_banco_detalle_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['table_refresh'] = true;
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_", "id_cre_", "capital_", "interes_", "seguros_", "gastos_", "total_", "saldo_", "capitalniff_", "interesniff_", "saldoniff_", "estado_", "idcausa_", "idmov_"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['csrf_token'];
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

   function Form_lookup_cuota_()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Sel?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_causacion_creditos_banco_detalle_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_cre", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "capital", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "interes", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "seguros", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "gastos", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "total", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "saldo", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "capitalniff", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "interesniff", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "saldoniff", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "estado", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "idcausa", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "idmov", $arg_search, str_replace(",", ".", $data_search));
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_causacion_creditos_banco_detalle = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['total'] = $qt_geral_reg_form_causacion_creditos_banco_detalle;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_causacion_creditos_banco_detalle_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_causacion_creditos_banco_detalle_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "id_cre";$nm_numeric[] = "capital";$nm_numeric[] = "interes";$nm_numeric[] = "seguros";$nm_numeric[] = "gastos";$nm_numeric[] = "total";$nm_numeric[] = "saldo";$nm_numeric[] = "capitalniff";$nm_numeric[] = "interesniff";$nm_numeric[] = "saldoniff";$nm_numeric[] = "estado";$nm_numeric[] = "idcausa";$nm_numeric[] = "idmov";$nm_numeric[] = "cuota";$nm_numeric[] = "id_cre_det";$nm_numeric[] = "provisioncuota";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['decimal_db'] == ".")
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
      $Nm_datas['fecha'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['SC_sep_date1'];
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
       $nmgp_saida_form = "form_causacion_creditos_banco_detalle_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_causacion_creditos_banco_detalle_fim.php";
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
       form_causacion_creditos_banco_detalle_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_causacion_creditos_banco_detalle']['masterValue']);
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

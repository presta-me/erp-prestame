<?php
//
class form_presupuesto_inventario_apl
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
   var $id_pre_;
   var $idcentro_;
   var $periodo_;
   var $periodo__dia;
   var $periodo__mes;
   var $periodo__ano;
   var $ene_;
   var $feb_;
   var $mar_;
   var $abr_;
   var $may_;
   var $jun_;
   var $jul_;
   var $ago_;
   var $sep_;
   var $oct_;
   var $nov_;
   var $dic_;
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
   var $form_vert_form_presupuesto_inventario = array();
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
//
//----- 
   function ini_controle()
   {
        global $nm_url_saida, $teste_validade, $script_case_init, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['abr_']))
          {
              $this->abr_ = $this->NM_ajax_info['param']['abr_'];
          }
          if (isset($this->NM_ajax_info['param']['ago_']))
          {
              $this->ago_ = $this->NM_ajax_info['param']['ago_'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['dic_']))
          {
              $this->dic_ = $this->NM_ajax_info['param']['dic_'];
          }
          if (isset($this->NM_ajax_info['param']['ene_']))
          {
              $this->ene_ = $this->NM_ajax_info['param']['ene_'];
          }
          if (isset($this->NM_ajax_info['param']['feb_']))
          {
              $this->feb_ = $this->NM_ajax_info['param']['feb_'];
          }
          if (isset($this->NM_ajax_info['param']['id_pre_']))
          {
              $this->id_pre_ = $this->NM_ajax_info['param']['id_pre_'];
          }
          if (isset($this->NM_ajax_info['param']['idcentro_']))
          {
              $this->idcentro_ = $this->NM_ajax_info['param']['idcentro_'];
          }
          if (isset($this->NM_ajax_info['param']['jul_']))
          {
              $this->jul_ = $this->NM_ajax_info['param']['jul_'];
          }
          if (isset($this->NM_ajax_info['param']['jun_']))
          {
              $this->jun_ = $this->NM_ajax_info['param']['jun_'];
          }
          if (isset($this->NM_ajax_info['param']['mar_']))
          {
              $this->mar_ = $this->NM_ajax_info['param']['mar_'];
          }
          if (isset($this->NM_ajax_info['param']['may_']))
          {
              $this->may_ = $this->NM_ajax_info['param']['may_'];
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
          if (isset($this->NM_ajax_info['param']['nov_']))
          {
              $this->nov_ = $this->NM_ajax_info['param']['nov_'];
          }
          if (isset($this->NM_ajax_info['param']['oct_']))
          {
              $this->oct_ = $this->NM_ajax_info['param']['oct_'];
          }
          if (isset($this->NM_ajax_info['param']['periodo_']))
          {
              $this->periodo_ = $this->NM_ajax_info['param']['periodo_'];
          }
          if (isset($this->NM_ajax_info['param']['periodo__ano']))
          {
              $this->periodo__ano = $this->NM_ajax_info['param']['periodo__ano'];
          }
          if (isset($this->NM_ajax_info['param']['periodo__dia']))
          {
              $this->periodo__dia = $this->NM_ajax_info['param']['periodo__dia'];
          }
          if (isset($this->NM_ajax_info['param']['periodo__mes']))
          {
              $this->periodo__mes = $this->NM_ajax_info['param']['periodo__mes'];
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
          if (isset($this->NM_ajax_info['param']['sep_']))
          {
              $this->sep_ = $this->NM_ajax_info['param']['sep_'];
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
      $this->sc_conv_var['id_pre'] = "id_pre_";
      $this->sc_conv_var['idcentro'] = "idcentro_";
      $this->sc_conv_var['periodo'] = "periodo_";
      $this->sc_conv_var['ene'] = "ene_";
      $this->sc_conv_var['feb'] = "feb_";
      $this->sc_conv_var['mar'] = "mar_";
      $this->sc_conv_var['abr'] = "abr_";
      $this->sc_conv_var['may'] = "may_";
      $this->sc_conv_var['jun'] = "jun_";
      $this->sc_conv_var['jul'] = "jul_";
      $this->sc_conv_var['ago'] = "ago_";
      $this->sc_conv_var['sep'] = "sep_";
      $this->sc_conv_var['oct'] = "oct_";
      $this->sc_conv_var['nov'] = "nov_";
      $this->sc_conv_var['dic'] = "dic_";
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['embutida_parms']);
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
                 nm_limpa_str_form_presupuesto_inventario($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 if ($cadapar[0] == "id_pre_")
                 {
                     $this->NM_where_filter .= (empty($this->NM_where_filter)) ? "(" : " and ";
                     $this->NM_where_filter .= "id_pre = " . $this->id_pre_;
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
              $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_presupuesto_inventario_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['initialize'];
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_presupuesto_inventario']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_presupuesto_inventario']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_presupuesto_inventario'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_presupuesto_inventario']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_presupuesto_inventario']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_presupuesto_inventario') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_presupuesto_inventario']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - presupuesto_inventario";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_presupuesto_inventario")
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
      $this->Ini->Img_status_ok   = "" == trim($str_img_status_ok_mult)   ? ""     : $str_img_status_ok_mult;
      $this->Ini->Img_status_err  = "" == trim($str_img_status_err_mult)  ? ""     : $str_img_status_err_mult;
      $this->Ini->Css_status      = "scFormInputErrorMult";
      $this->Ini->Error_icon_span = "" == trim($str_error_icon_span) ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);



      $_SESSION['scriptcase']['error_icon']['form_presupuesto_inventario']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_presupuesto_inventario'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['goto']      = 'on';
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
      }
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_presupuesto_inventario']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_presupuesto_inventario'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_presupuesto_inventario'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['exit'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_presupuesto_inventario", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_presupuesto_inventario_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_presupuesto_inventario_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_presupuesto_inventario/form_presupuesto_inventario_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_presupuesto_inventario_erro.class.php"); 
      }
      $this->Erro      = new form_presupuesto_inventario_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao']))
         { 
             if ($this->id_pre_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['final'];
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
      $this->sc_evento = $this->nmgp_opcao;
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- idcentro_
      $this->field_config['idcentro_']               = array();
      $this->field_config['idcentro_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idcentro_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idcentro_']['symbol_dec'] = '';
      $this->field_config['idcentro_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idcentro_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- periodo_
      $this->field_config['periodo_']                 = array();
      $this->field_config['periodo_']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['periodo_']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['periodo_']['date_display'] = "aaaa";
      $this->new_date_format('DT', 'periodo_');
      //-- ene_
      $this->field_config['ene_']               = array();
      $this->field_config['ene_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['ene_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['ene_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['ene_']['symbol_mon'] = '';
      $this->field_config['ene_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['ene_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- feb_
      $this->field_config['feb_']               = array();
      $this->field_config['feb_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['feb_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['feb_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['feb_']['symbol_mon'] = '';
      $this->field_config['feb_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['feb_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- mar_
      $this->field_config['mar_']               = array();
      $this->field_config['mar_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['mar_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['mar_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['mar_']['symbol_mon'] = '';
      $this->field_config['mar_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['mar_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- abr_
      $this->field_config['abr_']               = array();
      $this->field_config['abr_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['abr_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['abr_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['abr_']['symbol_mon'] = '';
      $this->field_config['abr_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['abr_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- may_
      $this->field_config['may_']               = array();
      $this->field_config['may_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['may_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['may_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['may_']['symbol_mon'] = '';
      $this->field_config['may_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['may_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- jun_
      $this->field_config['jun_']               = array();
      $this->field_config['jun_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['jun_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['jun_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['jun_']['symbol_mon'] = '';
      $this->field_config['jun_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['jun_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- jul_
      $this->field_config['jul_']               = array();
      $this->field_config['jul_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['jul_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['jul_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['jul_']['symbol_mon'] = '';
      $this->field_config['jul_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['jul_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- ago_
      $this->field_config['ago_']               = array();
      $this->field_config['ago_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['ago_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['ago_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['ago_']['symbol_mon'] = '';
      $this->field_config['ago_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['ago_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- sep_
      $this->field_config['sep_']               = array();
      $this->field_config['sep_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['sep_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['sep_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['sep_']['symbol_mon'] = '';
      $this->field_config['sep_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['sep_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- oct_
      $this->field_config['oct_']               = array();
      $this->field_config['oct_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['oct_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['oct_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['oct_']['symbol_mon'] = '';
      $this->field_config['oct_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['oct_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- nov_
      $this->field_config['nov_']               = array();
      $this->field_config['nov_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['nov_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['nov_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['nov_']['symbol_mon'] = '';
      $this->field_config['nov_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['nov_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dic_
      $this->field_config['dic_']               = array();
      $this->field_config['dic_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dic_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dic_']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dic_']['symbol_mon'] = '';
      $this->field_config['dic_']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dic_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- id_pre_
      $this->field_config['id_pre_']               = array();
      $this->field_config['id_pre_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_pre_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_pre_']['symbol_dec'] = '';
      $this->field_config['id_pre_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_pre_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['Gera_log_access'] = false;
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_max_reg'] = $this->nmgp_max_line;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opc_edit'] = true;  
      $this->SC_log_arr_vert = array();
      $sc_contr_vert = $GLOBALS["sc_contr_vert"];
      $sc_seq_vert   = 1; 
      $sc_opc_salva  = $this->nmgp_opcao; 
      $sc_todas_Crit = "";
      $sc_check_excl = array(); 
      $sc_check_incl = array(); 
      if (is_array($GLOBALS["sc_check_vert"])) 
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
         form_presupuesto_inventario_pack_ajax_response();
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
         form_presupuesto_inventario_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_pre_)) { $this->nm_limpa_alfa($this->id_pre_); }
         if (isset($this->idcentro_)) { $this->nm_limpa_alfa($this->idcentro_); }
         if (isset($this->ene_)) { $this->nm_limpa_alfa($this->ene_); }
         if (isset($this->feb_)) { $this->nm_limpa_alfa($this->feb_); }
         if (isset($this->mar_)) { $this->nm_limpa_alfa($this->mar_); }
         if (isset($this->abr_)) { $this->nm_limpa_alfa($this->abr_); }
         if (isset($this->may_)) { $this->nm_limpa_alfa($this->may_); }
         if (isset($this->jun_)) { $this->nm_limpa_alfa($this->jun_); }
         if (isset($this->jul_)) { $this->nm_limpa_alfa($this->jul_); }
         if (isset($this->ago_)) { $this->nm_limpa_alfa($this->ago_); }
         if (isset($this->sep_)) { $this->nm_limpa_alfa($this->sep_); }
         if (isset($this->oct_)) { $this->nm_limpa_alfa($this->oct_); }
         if (isset($this->nov_)) { $this->nm_limpa_alfa($this->nov_); }
         if (isset($this->dic_)) { $this->nm_limpa_alfa($this->dic_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_form'][$sc_seq_vert];
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_presupuesto_inventario']) || !is_array($this->NM_ajax_info['errList']['geral_form_presupuesto_inventario']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_presupuesto_inventario'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_presupuesto_inventario'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_presupuesto_inventario'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_presupuesto_inventario'][] = $this->Campos_Mens_erro;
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_atualiz'] == "ok")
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
         form_presupuesto_inventario_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_idcentro_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'idcentro_');
          }
          if ('validate_periodo_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'periodo_');
          }
          if ('validate_ene_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ene_');
          }
          if ('validate_feb_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'feb_');
          }
          if ('validate_mar_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'mar_');
          }
          if ('validate_abr_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'abr_');
          }
          if ('validate_may_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'may_');
          }
          if ('validate_jun_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'jun_');
          }
          if ('validate_jul_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'jul_');
          }
          if ('validate_ago_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ago_');
          }
          if ('validate_sep_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sep_');
          }
          if ('validate_oct_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'oct_');
          }
          if ('validate_nov_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nov_');
          }
          if ('validate_dic_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dic_');
          }
          if ('validate_id_pre_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_pre_');
          }
          form_presupuesto_inventario_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->idcentro_ = $GLOBALS["idcentro_" . $sc_seq_vert]; 
         $this->periodo_ = $GLOBALS["periodo_" . $sc_seq_vert]; 
         $this->periodo__mes = $GLOBALS["periodo_" . $sc_seq_vert . "_mes"]; 
         $this->periodo__dia = $GLOBALS["periodo_" . $sc_seq_vert . "_dia"]; 
         $this->periodo__ano = $GLOBALS["periodo_" . $sc_seq_vert . "_ano"]; 
         $this->ene_ = $GLOBALS["ene_" . $sc_seq_vert]; 
         $this->feb_ = $GLOBALS["feb_" . $sc_seq_vert]; 
         $this->mar_ = $GLOBALS["mar_" . $sc_seq_vert]; 
         $this->abr_ = $GLOBALS["abr_" . $sc_seq_vert]; 
         $this->may_ = $GLOBALS["may_" . $sc_seq_vert]; 
         $this->jun_ = $GLOBALS["jun_" . $sc_seq_vert]; 
         $this->jul_ = $GLOBALS["jul_" . $sc_seq_vert]; 
         $this->ago_ = $GLOBALS["ago_" . $sc_seq_vert]; 
         $this->sep_ = $GLOBALS["sep_" . $sc_seq_vert]; 
         $this->oct_ = $GLOBALS["oct_" . $sc_seq_vert]; 
         $this->nov_ = $GLOBALS["nov_" . $sc_seq_vert]; 
         $this->dic_ = $GLOBALS["dic_" . $sc_seq_vert]; 
         $this->id_pre_ = $GLOBALS["id_pre_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_form'][$sc_seq_vert];
         }
         if (isset($this->id_pre_)) { $this->nm_limpa_alfa($this->id_pre_); }
         if (isset($this->idcentro_)) { $this->nm_limpa_alfa($this->idcentro_); }
         if (isset($this->ene_)) { $this->nm_limpa_alfa($this->ene_); }
         if (isset($this->feb_)) { $this->nm_limpa_alfa($this->feb_); }
         if (isset($this->mar_)) { $this->nm_limpa_alfa($this->mar_); }
         if (isset($this->abr_)) { $this->nm_limpa_alfa($this->abr_); }
         if (isset($this->may_)) { $this->nm_limpa_alfa($this->may_); }
         if (isset($this->jun_)) { $this->nm_limpa_alfa($this->jun_); }
         if (isset($this->jul_)) { $this->nm_limpa_alfa($this->jul_); }
         if (isset($this->ago_)) { $this->nm_limpa_alfa($this->ago_); }
         if (isset($this->sep_)) { $this->nm_limpa_alfa($this->sep_); }
         if (isset($this->oct_)) { $this->nm_limpa_alfa($this->oct_); }
         if (isset($this->nov_)) { $this->nm_limpa_alfa($this->nov_); }
         if (isset($this->dic_)) { $this->nm_limpa_alfa($this->dic_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_disabled'] = array();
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
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['idcentro_'] =  $this->idcentro_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['periodo_'] =  $this->periodo_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ene_'] =  $this->ene_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['feb_'] =  $this->feb_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['mar_'] =  $this->mar_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['abr_'] =  $this->abr_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['may_'] =  $this->may_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jun_'] =  $this->jun_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jul_'] =  $this->jul_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ago_'] =  $this->ago_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['sep_'] =  $this->sep_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['oct_'] =  $this->oct_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['nov_'] =  $this->nov_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['dic_'] =  $this->dic_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['id_pre_'] =  $this->id_pre_; 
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
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form") 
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
          form_presupuesto_inventario_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_presupuesto_inventario);
          $this->NM_ajax_info['fldList']['id_pre_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_pre_']);
          $this->NM_close_db();
          form_presupuesto_inventario_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_atualiz'] == "ok")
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
   function controle_form_vert()
   {
     global $nm_opc_lookup,$Campos_Crit, $Campos_Falta, $Campos_Erros, 
            $glo_senha_protect, $nm_apl_dependente, $nm_form_submit;

//
//-----> 
//
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
      if (empty($this->periodo_)) 
      { 
          $s_date_info_pos  = strtolower(str_replace('aaaa', 'yyyy', $this->field_config['periodo_']['date_format']));
          $i_date_pos_day   = strpos($s_date_info_pos, 'dd');
          $i_date_pos_month = strpos($s_date_info_pos, 'mm');
          $i_date_pos_year  = strpos($s_date_info_pos, 'yyyy');
          $i_arr_date_pos   = array($i_date_pos_day => 'd', $i_date_pos_month => 'm', $i_date_pos_year => 'y');
          ksort($i_arr_date_pos);
          foreach ($i_arr_date_pos as $IX => $Part_date)
          {
              if ($Part_date == "d")
              {
                  $this->periodo_ .= $this->periodo__dia ; 
              }
              if ($Part_date == "m")
              {
                  $this->periodo_ .= $this->periodo__mes ; 
              }
              if ($Part_date == "y")
              {
                  $this->periodo_ .= $this->periodo__ano ; 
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
              form_presupuesto_inventario_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off';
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_presupuesto_inventario', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_presupuesto_inventario', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_presupuesto_inventario', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_presupuesto_inventario_pack_ajax_response();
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
           case 'idcentro_':
               return "Idcentro";
               break;
           case 'periodo_':
               return "Año";
               break;
           case 'ene_':
               return "Ene";
               break;
           case 'feb_':
               return "Feb";
               break;
           case 'mar_':
               return "Mar";
               break;
           case 'abr_':
               return "Abr";
               break;
           case 'may_':
               return "May";
               break;
           case 'jun_':
               return "Jun";
               break;
           case 'jul_':
               return "Jul";
               break;
           case 'ago_':
               return "Ago";
               break;
           case 'sep_':
               return "Sep";
               break;
           case 'oct_':
               return "Oct";
               break;
           case 'nov_':
               return "Nov";
               break;
           case 'dic_':
               return "Dic";
               break;
           case 'id_pre_':
               return "Id Pre";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_presupuesto_inventario']) || !is_array($this->NM_ajax_info['errList']['geral_form_presupuesto_inventario']))
              {
                  $this->NM_ajax_info['errList']['geral_form_presupuesto_inventario'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_presupuesto_inventario'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'idcentro_' == $filtro)
        $this->ValidateField_idcentro_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'periodo_' == $filtro)
        $this->ValidateField_periodo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ene_' == $filtro)
        $this->ValidateField_ene_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'feb_' == $filtro)
        $this->ValidateField_feb_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'mar_' == $filtro)
        $this->ValidateField_mar_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'abr_' == $filtro)
        $this->ValidateField_abr_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'may_' == $filtro)
        $this->ValidateField_may_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'jun_' == $filtro)
        $this->ValidateField_jun_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'jul_' == $filtro)
        $this->ValidateField_jul_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ago_' == $filtro)
        $this->ValidateField_ago_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sep_' == $filtro)
        $this->ValidateField_sep_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'oct_' == $filtro)
        $this->ValidateField_oct_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nov_' == $filtro)
        $this->ValidateField_nov_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dic_' == $filtro)
        $this->ValidateField_dic_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_pre_' == $filtro)
        $this->ValidateField_id_pre_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_idcentro_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->idcentro_, $this->field_config['idcentro_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->idcentro_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->idcentro_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Idcentro: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['idcentro_']))
                  {
                      $Campos_Erros['idcentro_'] = array();
                  }
                  $Campos_Erros['idcentro_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['idcentro_']) || !is_array($this->NM_ajax_info['errList']['idcentro_']))
                  {
                      $this->NM_ajax_info['errList']['idcentro_'] = array();
                  }
                  $this->NM_ajax_info['errList']['idcentro_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->idcentro_, 11, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Idcentro; " ; 
                  if (!isset($Campos_Erros['idcentro_']))
                  {
                      $Campos_Erros['idcentro_'] = array();
                  }
                  $Campos_Erros['idcentro_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['idcentro_']) || !is_array($this->NM_ajax_info['errList']['idcentro_']))
                  {
                      $this->NM_ajax_info['errList']['idcentro_'] = array();
                  }
                  $this->NM_ajax_info['errList']['idcentro_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['idcentro_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['idcentro_'] == "on") 
           { 
              $Campos_Falta[] = "Idcentro" ; 
              if (!isset($Campos_Erros['idcentro_']))
              {
                  $Campos_Erros['idcentro_'] = array();
              }
              $Campos_Erros['idcentro_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['idcentro_']) || !is_array($this->NM_ajax_info['errList']['idcentro_']))
                  {
                      $this->NM_ajax_info['errList']['idcentro_'] = array();
                  }
                  $this->NM_ajax_info['errList']['idcentro_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_idcentro_

    function ValidateField_periodo_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (empty($this->periodo_)) 
      { 
         $s_date_info_pos  = strtolower(str_replace('aaaa', 'yyyy', $this->field_config['periodo_']['date_format']));
         $i_date_pos_day   = strpos($s_date_info_pos, 'dd');
         $i_date_pos_month = strpos($s_date_info_pos, 'mm');
         $i_date_pos_year  = strpos($s_date_info_pos, 'yyyy');
         $i_arr_date_pos   = array($i_date_pos_day => 'd', $i_date_pos_month => 'm', $i_date_pos_year => 'y');
         ksort($i_arr_date_pos);
         foreach ($i_arr_date_pos as $IX => $Part_date)
         {
             if ($Part_date == "d")
             {
                 $this->periodo_ .= $this->periodo__dia ; 
             }
             if ($Part_date == "m")
             {
                 $this->periodo_ .= $this->periodo__mes ; 
             }
             if ($Part_date == "y")
             {
                 $this->periodo_ .= $this->periodo__ano ; 
             }
         }
      } 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['periodo_']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['periodo_']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['periodo_']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['periodo_']['date_sep']) ; 
          if (trim($this->periodo_) != "")  
          { 
              if ($teste_validade->Data($this->periodo_, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Año; " ; 
                  if (!isset($Campos_Erros['periodo_']))
                  {
                      $Campos_Erros['periodo_'] = array();
                  }
                  $Campos_Erros['periodo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['periodo_']) || !is_array($this->NM_ajax_info['errList']['periodo_']))
                  {
                      $this->NM_ajax_info['errList']['periodo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['periodo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['periodo_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['periodo_'] == "on") 
           { 
              $Campos_Falta[] = "Año" ; 
              if (!isset($Campos_Erros['periodo_']))
              {
                  $Campos_Erros['periodo_'] = array();
              }
              $Campos_Erros['periodo_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['periodo_']) || !is_array($this->NM_ajax_info['errList']['periodo_']))
                  {
                      $this->NM_ajax_info['errList']['periodo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['periodo_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['periodo_']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_periodo_

    function ValidateField_ene_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['ene_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->ene_, $this->field_config['ene_']['symbol_dec'], $this->field_config['ene_']['symbol_grp'], $this->field_config['ene_']['symbol_mon']); 
          nm_limpa_valor($this->ene_, $this->field_config['ene_']['symbol_dec'], $this->field_config['ene_']['symbol_grp']) ; 
          if ('.' == substr($this->ene_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->ene_, 1)))
              {
                  $this->ene_ = '';
              }
              else
              {
                  $this->ene_ = '0' . $this->ene_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ene_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->ene_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Ene: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ene_']))
                  {
                      $Campos_Erros['ene_'] = array();
                  }
                  $Campos_Erros['ene_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ene_']) || !is_array($this->NM_ajax_info['errList']['ene_']))
                  {
                      $this->NM_ajax_info['errList']['ene_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ene_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ene_, 18, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Ene; " ; 
                  if (!isset($Campos_Erros['ene_']))
                  {
                      $Campos_Erros['ene_'] = array();
                  }
                  $Campos_Erros['ene_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ene_']) || !is_array($this->NM_ajax_info['errList']['ene_']))
                  {
                      $this->NM_ajax_info['errList']['ene_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ene_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['ene_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['ene_'] == "on") 
           { 
              $Campos_Falta[] = "Ene" ; 
              if (!isset($Campos_Erros['ene_']))
              {
                  $Campos_Erros['ene_'] = array();
              }
              $Campos_Erros['ene_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ene_']) || !is_array($this->NM_ajax_info['errList']['ene_']))
                  {
                      $this->NM_ajax_info['errList']['ene_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ene_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_ene_

    function ValidateField_feb_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['feb_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->feb_, $this->field_config['feb_']['symbol_dec'], $this->field_config['feb_']['symbol_grp'], $this->field_config['feb_']['symbol_mon']); 
          nm_limpa_valor($this->feb_, $this->field_config['feb_']['symbol_dec'], $this->field_config['feb_']['symbol_grp']) ; 
          if ('.' == substr($this->feb_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->feb_, 1)))
              {
                  $this->feb_ = '';
              }
              else
              {
                  $this->feb_ = '0' . $this->feb_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->feb_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->feb_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Feb: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['feb_']))
                  {
                      $Campos_Erros['feb_'] = array();
                  }
                  $Campos_Erros['feb_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['feb_']) || !is_array($this->NM_ajax_info['errList']['feb_']))
                  {
                      $this->NM_ajax_info['errList']['feb_'] = array();
                  }
                  $this->NM_ajax_info['errList']['feb_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->feb_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Feb; " ; 
                  if (!isset($Campos_Erros['feb_']))
                  {
                      $Campos_Erros['feb_'] = array();
                  }
                  $Campos_Erros['feb_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['feb_']) || !is_array($this->NM_ajax_info['errList']['feb_']))
                  {
                      $this->NM_ajax_info['errList']['feb_'] = array();
                  }
                  $this->NM_ajax_info['errList']['feb_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['feb_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['feb_'] == "on") 
           { 
              $Campos_Falta[] = "Feb" ; 
              if (!isset($Campos_Erros['feb_']))
              {
                  $Campos_Erros['feb_'] = array();
              }
              $Campos_Erros['feb_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['feb_']) || !is_array($this->NM_ajax_info['errList']['feb_']))
                  {
                      $this->NM_ajax_info['errList']['feb_'] = array();
                  }
                  $this->NM_ajax_info['errList']['feb_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_feb_

    function ValidateField_mar_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['mar_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->mar_, $this->field_config['mar_']['symbol_dec'], $this->field_config['mar_']['symbol_grp'], $this->field_config['mar_']['symbol_mon']); 
          nm_limpa_valor($this->mar_, $this->field_config['mar_']['symbol_dec'], $this->field_config['mar_']['symbol_grp']) ; 
          if ('.' == substr($this->mar_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->mar_, 1)))
              {
                  $this->mar_ = '';
              }
              else
              {
                  $this->mar_ = '0' . $this->mar_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->mar_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->mar_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Mar: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['mar_']))
                  {
                      $Campos_Erros['mar_'] = array();
                  }
                  $Campos_Erros['mar_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['mar_']) || !is_array($this->NM_ajax_info['errList']['mar_']))
                  {
                      $this->NM_ajax_info['errList']['mar_'] = array();
                  }
                  $this->NM_ajax_info['errList']['mar_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->mar_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Mar; " ; 
                  if (!isset($Campos_Erros['mar_']))
                  {
                      $Campos_Erros['mar_'] = array();
                  }
                  $Campos_Erros['mar_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['mar_']) || !is_array($this->NM_ajax_info['errList']['mar_']))
                  {
                      $this->NM_ajax_info['errList']['mar_'] = array();
                  }
                  $this->NM_ajax_info['errList']['mar_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['mar_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['mar_'] == "on") 
           { 
              $Campos_Falta[] = "Mar" ; 
              if (!isset($Campos_Erros['mar_']))
              {
                  $Campos_Erros['mar_'] = array();
              }
              $Campos_Erros['mar_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['mar_']) || !is_array($this->NM_ajax_info['errList']['mar_']))
                  {
                      $this->NM_ajax_info['errList']['mar_'] = array();
                  }
                  $this->NM_ajax_info['errList']['mar_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_mar_

    function ValidateField_abr_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['abr_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->abr_, $this->field_config['abr_']['symbol_dec'], $this->field_config['abr_']['symbol_grp'], $this->field_config['abr_']['symbol_mon']); 
          nm_limpa_valor($this->abr_, $this->field_config['abr_']['symbol_dec'], $this->field_config['abr_']['symbol_grp']) ; 
          if ('.' == substr($this->abr_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->abr_, 1)))
              {
                  $this->abr_ = '';
              }
              else
              {
                  $this->abr_ = '0' . $this->abr_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->abr_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->abr_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Abr: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['abr_']))
                  {
                      $Campos_Erros['abr_'] = array();
                  }
                  $Campos_Erros['abr_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['abr_']) || !is_array($this->NM_ajax_info['errList']['abr_']))
                  {
                      $this->NM_ajax_info['errList']['abr_'] = array();
                  }
                  $this->NM_ajax_info['errList']['abr_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->abr_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Abr; " ; 
                  if (!isset($Campos_Erros['abr_']))
                  {
                      $Campos_Erros['abr_'] = array();
                  }
                  $Campos_Erros['abr_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['abr_']) || !is_array($this->NM_ajax_info['errList']['abr_']))
                  {
                      $this->NM_ajax_info['errList']['abr_'] = array();
                  }
                  $this->NM_ajax_info['errList']['abr_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['abr_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['abr_'] == "on") 
           { 
              $Campos_Falta[] = "Abr" ; 
              if (!isset($Campos_Erros['abr_']))
              {
                  $Campos_Erros['abr_'] = array();
              }
              $Campos_Erros['abr_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['abr_']) || !is_array($this->NM_ajax_info['errList']['abr_']))
                  {
                      $this->NM_ajax_info['errList']['abr_'] = array();
                  }
                  $this->NM_ajax_info['errList']['abr_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_abr_

    function ValidateField_may_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['may_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->may_, $this->field_config['may_']['symbol_dec'], $this->field_config['may_']['symbol_grp'], $this->field_config['may_']['symbol_mon']); 
          nm_limpa_valor($this->may_, $this->field_config['may_']['symbol_dec'], $this->field_config['may_']['symbol_grp']) ; 
          if ('.' == substr($this->may_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->may_, 1)))
              {
                  $this->may_ = '';
              }
              else
              {
                  $this->may_ = '0' . $this->may_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->may_ != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->may_) > $iTestSize)  
              { 
                  $Campos_Crit .= "May: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['may_']))
                  {
                      $Campos_Erros['may_'] = array();
                  }
                  $Campos_Erros['may_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['may_']) || !is_array($this->NM_ajax_info['errList']['may_']))
                  {
                      $this->NM_ajax_info['errList']['may_'] = array();
                  }
                  $this->NM_ajax_info['errList']['may_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->may_, 18, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "May; " ; 
                  if (!isset($Campos_Erros['may_']))
                  {
                      $Campos_Erros['may_'] = array();
                  }
                  $Campos_Erros['may_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['may_']) || !is_array($this->NM_ajax_info['errList']['may_']))
                  {
                      $this->NM_ajax_info['errList']['may_'] = array();
                  }
                  $this->NM_ajax_info['errList']['may_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['may_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['may_'] == "on") 
           { 
              $Campos_Falta[] = "May" ; 
              if (!isset($Campos_Erros['may_']))
              {
                  $Campos_Erros['may_'] = array();
              }
              $Campos_Erros['may_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['may_']) || !is_array($this->NM_ajax_info['errList']['may_']))
                  {
                      $this->NM_ajax_info['errList']['may_'] = array();
                  }
                  $this->NM_ajax_info['errList']['may_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_may_

    function ValidateField_jun_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['jun_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->jun_, $this->field_config['jun_']['symbol_dec'], $this->field_config['jun_']['symbol_grp'], $this->field_config['jun_']['symbol_mon']); 
          nm_limpa_valor($this->jun_, $this->field_config['jun_']['symbol_dec'], $this->field_config['jun_']['symbol_grp']) ; 
          if ('.' == substr($this->jun_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->jun_, 1)))
              {
                  $this->jun_ = '';
              }
              else
              {
                  $this->jun_ = '0' . $this->jun_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->jun_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->jun_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Jun: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['jun_']))
                  {
                      $Campos_Erros['jun_'] = array();
                  }
                  $Campos_Erros['jun_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['jun_']) || !is_array($this->NM_ajax_info['errList']['jun_']))
                  {
                      $this->NM_ajax_info['errList']['jun_'] = array();
                  }
                  $this->NM_ajax_info['errList']['jun_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->jun_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Jun; " ; 
                  if (!isset($Campos_Erros['jun_']))
                  {
                      $Campos_Erros['jun_'] = array();
                  }
                  $Campos_Erros['jun_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['jun_']) || !is_array($this->NM_ajax_info['errList']['jun_']))
                  {
                      $this->NM_ajax_info['errList']['jun_'] = array();
                  }
                  $this->NM_ajax_info['errList']['jun_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['jun_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['jun_'] == "on") 
           { 
              $Campos_Falta[] = "Jun" ; 
              if (!isset($Campos_Erros['jun_']))
              {
                  $Campos_Erros['jun_'] = array();
              }
              $Campos_Erros['jun_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['jun_']) || !is_array($this->NM_ajax_info['errList']['jun_']))
                  {
                      $this->NM_ajax_info['errList']['jun_'] = array();
                  }
                  $this->NM_ajax_info['errList']['jun_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_jun_

    function ValidateField_jul_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['jul_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->jul_, $this->field_config['jul_']['symbol_dec'], $this->field_config['jul_']['symbol_grp'], $this->field_config['jul_']['symbol_mon']); 
          nm_limpa_valor($this->jul_, $this->field_config['jul_']['symbol_dec'], $this->field_config['jul_']['symbol_grp']) ; 
          if ('.' == substr($this->jul_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->jul_, 1)))
              {
                  $this->jul_ = '';
              }
              else
              {
                  $this->jul_ = '0' . $this->jul_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->jul_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->jul_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Jul: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['jul_']))
                  {
                      $Campos_Erros['jul_'] = array();
                  }
                  $Campos_Erros['jul_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['jul_']) || !is_array($this->NM_ajax_info['errList']['jul_']))
                  {
                      $this->NM_ajax_info['errList']['jul_'] = array();
                  }
                  $this->NM_ajax_info['errList']['jul_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->jul_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Jul; " ; 
                  if (!isset($Campos_Erros['jul_']))
                  {
                      $Campos_Erros['jul_'] = array();
                  }
                  $Campos_Erros['jul_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['jul_']) || !is_array($this->NM_ajax_info['errList']['jul_']))
                  {
                      $this->NM_ajax_info['errList']['jul_'] = array();
                  }
                  $this->NM_ajax_info['errList']['jul_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['jul_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['jul_'] == "on") 
           { 
              $Campos_Falta[] = "Jul" ; 
              if (!isset($Campos_Erros['jul_']))
              {
                  $Campos_Erros['jul_'] = array();
              }
              $Campos_Erros['jul_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['jul_']) || !is_array($this->NM_ajax_info['errList']['jul_']))
                  {
                      $this->NM_ajax_info['errList']['jul_'] = array();
                  }
                  $this->NM_ajax_info['errList']['jul_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_jul_

    function ValidateField_ago_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['ago_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->ago_, $this->field_config['ago_']['symbol_dec'], $this->field_config['ago_']['symbol_grp'], $this->field_config['ago_']['symbol_mon']); 
          nm_limpa_valor($this->ago_, $this->field_config['ago_']['symbol_dec'], $this->field_config['ago_']['symbol_grp']) ; 
          if ('.' == substr($this->ago_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->ago_, 1)))
              {
                  $this->ago_ = '';
              }
              else
              {
                  $this->ago_ = '0' . $this->ago_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ago_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->ago_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Ago: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ago_']))
                  {
                      $Campos_Erros['ago_'] = array();
                  }
                  $Campos_Erros['ago_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ago_']) || !is_array($this->NM_ajax_info['errList']['ago_']))
                  {
                      $this->NM_ajax_info['errList']['ago_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ago_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ago_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Ago; " ; 
                  if (!isset($Campos_Erros['ago_']))
                  {
                      $Campos_Erros['ago_'] = array();
                  }
                  $Campos_Erros['ago_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ago_']) || !is_array($this->NM_ajax_info['errList']['ago_']))
                  {
                      $this->NM_ajax_info['errList']['ago_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ago_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['ago_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['ago_'] == "on") 
           { 
              $Campos_Falta[] = "Ago" ; 
              if (!isset($Campos_Erros['ago_']))
              {
                  $Campos_Erros['ago_'] = array();
              }
              $Campos_Erros['ago_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ago_']) || !is_array($this->NM_ajax_info['errList']['ago_']))
                  {
                      $this->NM_ajax_info['errList']['ago_'] = array();
                  }
                  $this->NM_ajax_info['errList']['ago_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_ago_

    function ValidateField_sep_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['sep_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->sep_, $this->field_config['sep_']['symbol_dec'], $this->field_config['sep_']['symbol_grp'], $this->field_config['sep_']['symbol_mon']); 
          nm_limpa_valor($this->sep_, $this->field_config['sep_']['symbol_dec'], $this->field_config['sep_']['symbol_grp']) ; 
          if ('.' == substr($this->sep_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->sep_, 1)))
              {
                  $this->sep_ = '';
              }
              else
              {
                  $this->sep_ = '0' . $this->sep_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->sep_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->sep_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Sep: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['sep_']))
                  {
                      $Campos_Erros['sep_'] = array();
                  }
                  $Campos_Erros['sep_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['sep_']) || !is_array($this->NM_ajax_info['errList']['sep_']))
                  {
                      $this->NM_ajax_info['errList']['sep_'] = array();
                  }
                  $this->NM_ajax_info['errList']['sep_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->sep_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Sep; " ; 
                  if (!isset($Campos_Erros['sep_']))
                  {
                      $Campos_Erros['sep_'] = array();
                  }
                  $Campos_Erros['sep_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['sep_']) || !is_array($this->NM_ajax_info['errList']['sep_']))
                  {
                      $this->NM_ajax_info['errList']['sep_'] = array();
                  }
                  $this->NM_ajax_info['errList']['sep_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['sep_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['sep_'] == "on") 
           { 
              $Campos_Falta[] = "Sep" ; 
              if (!isset($Campos_Erros['sep_']))
              {
                  $Campos_Erros['sep_'] = array();
              }
              $Campos_Erros['sep_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['sep_']) || !is_array($this->NM_ajax_info['errList']['sep_']))
                  {
                      $this->NM_ajax_info['errList']['sep_'] = array();
                  }
                  $this->NM_ajax_info['errList']['sep_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_sep_

    function ValidateField_oct_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['oct_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->oct_, $this->field_config['oct_']['symbol_dec'], $this->field_config['oct_']['symbol_grp'], $this->field_config['oct_']['symbol_mon']); 
          nm_limpa_valor($this->oct_, $this->field_config['oct_']['symbol_dec'], $this->field_config['oct_']['symbol_grp']) ; 
          if ('.' == substr($this->oct_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->oct_, 1)))
              {
                  $this->oct_ = '';
              }
              else
              {
                  $this->oct_ = '0' . $this->oct_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->oct_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->oct_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Oct: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['oct_']))
                  {
                      $Campos_Erros['oct_'] = array();
                  }
                  $Campos_Erros['oct_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['oct_']) || !is_array($this->NM_ajax_info['errList']['oct_']))
                  {
                      $this->NM_ajax_info['errList']['oct_'] = array();
                  }
                  $this->NM_ajax_info['errList']['oct_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->oct_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Oct; " ; 
                  if (!isset($Campos_Erros['oct_']))
                  {
                      $Campos_Erros['oct_'] = array();
                  }
                  $Campos_Erros['oct_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['oct_']) || !is_array($this->NM_ajax_info['errList']['oct_']))
                  {
                      $this->NM_ajax_info['errList']['oct_'] = array();
                  }
                  $this->NM_ajax_info['errList']['oct_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['oct_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['oct_'] == "on") 
           { 
              $Campos_Falta[] = "Oct" ; 
              if (!isset($Campos_Erros['oct_']))
              {
                  $Campos_Erros['oct_'] = array();
              }
              $Campos_Erros['oct_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['oct_']) || !is_array($this->NM_ajax_info['errList']['oct_']))
                  {
                      $this->NM_ajax_info['errList']['oct_'] = array();
                  }
                  $this->NM_ajax_info['errList']['oct_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_oct_

    function ValidateField_nov_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['nov_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->nov_, $this->field_config['nov_']['symbol_dec'], $this->field_config['nov_']['symbol_grp'], $this->field_config['nov_']['symbol_mon']); 
          nm_limpa_valor($this->nov_, $this->field_config['nov_']['symbol_dec'], $this->field_config['nov_']['symbol_grp']) ; 
          if ('.' == substr($this->nov_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->nov_, 1)))
              {
                  $this->nov_ = '';
              }
              else
              {
                  $this->nov_ = '0' . $this->nov_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->nov_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->nov_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Nov: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['nov_']))
                  {
                      $Campos_Erros['nov_'] = array();
                  }
                  $Campos_Erros['nov_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['nov_']) || !is_array($this->NM_ajax_info['errList']['nov_']))
                  {
                      $this->NM_ajax_info['errList']['nov_'] = array();
                  }
                  $this->NM_ajax_info['errList']['nov_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->nov_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Nov; " ; 
                  if (!isset($Campos_Erros['nov_']))
                  {
                      $Campos_Erros['nov_'] = array();
                  }
                  $Campos_Erros['nov_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['nov_']) || !is_array($this->NM_ajax_info['errList']['nov_']))
                  {
                      $this->NM_ajax_info['errList']['nov_'] = array();
                  }
                  $this->NM_ajax_info['errList']['nov_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['nov_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['nov_'] == "on") 
           { 
              $Campos_Falta[] = "Nov" ; 
              if (!isset($Campos_Erros['nov_']))
              {
                  $Campos_Erros['nov_'] = array();
              }
              $Campos_Erros['nov_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nov_']) || !is_array($this->NM_ajax_info['errList']['nov_']))
                  {
                      $this->NM_ajax_info['errList']['nov_'] = array();
                  }
                  $this->NM_ajax_info['errList']['nov_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_nov_

    function ValidateField_dic_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['dic_']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dic_, $this->field_config['dic_']['symbol_dec'], $this->field_config['dic_']['symbol_grp'], $this->field_config['dic_']['symbol_mon']); 
          nm_limpa_valor($this->dic_, $this->field_config['dic_']['symbol_dec'], $this->field_config['dic_']['symbol_grp']) ; 
          if ('.' == substr($this->dic_, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dic_, 1)))
              {
                  $this->dic_ = '';
              }
              else
              {
                  $this->dic_ = '0' . $this->dic_;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dic_ != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->dic_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Dic: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dic_']))
                  {
                      $Campos_Erros['dic_'] = array();
                  }
                  $Campos_Erros['dic_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dic_']) || !is_array($this->NM_ajax_info['errList']['dic_']))
                  {
                      $this->NM_ajax_info['errList']['dic_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dic_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dic_, 9, 2, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Dic; " ; 
                  if (!isset($Campos_Erros['dic_']))
                  {
                      $Campos_Erros['dic_'] = array();
                  }
                  $Campos_Erros['dic_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dic_']) || !is_array($this->NM_ajax_info['errList']['dic_']))
                  {
                      $this->NM_ajax_info['errList']['dic_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dic_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['dic_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['php_cmp_required']['dic_'] == "on") 
           { 
              $Campos_Falta[] = "Dic" ; 
              if (!isset($Campos_Erros['dic_']))
              {
                  $Campos_Erros['dic_'] = array();
              }
              $Campos_Erros['dic_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['dic_']) || !is_array($this->NM_ajax_info['errList']['dic_']))
                  {
                      $this->NM_ajax_info['errList']['dic_'] = array();
                  }
                  $this->NM_ajax_info['errList']['dic_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_dic_

    function ValidateField_id_pre_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_pre_ == "")  
      { 
          $this->id_pre_ = 0;
      } 
      nm_limpa_numero($this->id_pre_, $this->field_config['id_pre_']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_pre_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_pre_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Id Pre: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_pre_']))
                  {
                      $Campos_Erros['id_pre_'] = array();
                  }
                  $Campos_Erros['id_pre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_pre_']) || !is_array($this->NM_ajax_info['errList']['id_pre_']))
                  {
                      $this->NM_ajax_info['errList']['id_pre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_pre_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_pre_, 11, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Id Pre; " ; 
                  if (!isset($Campos_Erros['id_pre_']))
                  {
                      $Campos_Erros['id_pre_'] = array();
                  }
                  $Campos_Erros['id_pre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_pre_']) || !is_array($this->NM_ajax_info['errList']['id_pre_']))
                  {
                      $this->NM_ajax_info['errList']['id_pre_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_pre_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id_pre_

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
    $this->nmgp_dados_form['idcentro_'] = $this->idcentro_;
    $this->nmgp_dados_form['periodo_'] = (strlen(trim($this->periodo_)) > 19) ? str_replace(".", ":", $this->periodo_) : trim($this->periodo_);
    $this->nmgp_dados_form['ene_'] = $this->ene_;
    $this->nmgp_dados_form['feb_'] = $this->feb_;
    $this->nmgp_dados_form['mar_'] = $this->mar_;
    $this->nmgp_dados_form['abr_'] = $this->abr_;
    $this->nmgp_dados_form['may_'] = $this->may_;
    $this->nmgp_dados_form['jun_'] = $this->jun_;
    $this->nmgp_dados_form['jul_'] = $this->jul_;
    $this->nmgp_dados_form['ago_'] = $this->ago_;
    $this->nmgp_dados_form['sep_'] = $this->sep_;
    $this->nmgp_dados_form['oct_'] = $this->oct_;
    $this->nmgp_dados_form['nov_'] = $this->nov_;
    $this->nmgp_dados_form['dic_'] = $this->dic_;
    $this->nmgp_dados_form['id_pre_'] = $this->id_pre_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->idcentro_, $this->field_config['idcentro_']['symbol_grp']) ; 
      if (!empty($this->field_config['ene_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->ene_, $this->field_config['ene_']['symbol_dec'], $this->field_config['ene_']['symbol_grp'], $this->field_config['ene_']['symbol_mon']);
         nm_limpa_valor($this->ene_, $this->field_config['ene_']['symbol_dec'], $this->field_config['ene_']['symbol_grp']);
      }
      if (!empty($this->field_config['feb_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->feb_, $this->field_config['feb_']['symbol_dec'], $this->field_config['feb_']['symbol_grp'], $this->field_config['feb_']['symbol_mon']);
         nm_limpa_valor($this->feb_, $this->field_config['feb_']['symbol_dec'], $this->field_config['feb_']['symbol_grp']);
      }
      if (!empty($this->field_config['mar_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->mar_, $this->field_config['mar_']['symbol_dec'], $this->field_config['mar_']['symbol_grp'], $this->field_config['mar_']['symbol_mon']);
         nm_limpa_valor($this->mar_, $this->field_config['mar_']['symbol_dec'], $this->field_config['mar_']['symbol_grp']);
      }
      if (!empty($this->field_config['abr_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->abr_, $this->field_config['abr_']['symbol_dec'], $this->field_config['abr_']['symbol_grp'], $this->field_config['abr_']['symbol_mon']);
         nm_limpa_valor($this->abr_, $this->field_config['abr_']['symbol_dec'], $this->field_config['abr_']['symbol_grp']);
      }
      if (!empty($this->field_config['may_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->may_, $this->field_config['may_']['symbol_dec'], $this->field_config['may_']['symbol_grp'], $this->field_config['may_']['symbol_mon']);
         nm_limpa_valor($this->may_, $this->field_config['may_']['symbol_dec'], $this->field_config['may_']['symbol_grp']);
      }
      if (!empty($this->field_config['jun_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->jun_, $this->field_config['jun_']['symbol_dec'], $this->field_config['jun_']['symbol_grp'], $this->field_config['jun_']['symbol_mon']);
         nm_limpa_valor($this->jun_, $this->field_config['jun_']['symbol_dec'], $this->field_config['jun_']['symbol_grp']);
      }
      if (!empty($this->field_config['jul_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->jul_, $this->field_config['jul_']['symbol_dec'], $this->field_config['jul_']['symbol_grp'], $this->field_config['jul_']['symbol_mon']);
         nm_limpa_valor($this->jul_, $this->field_config['jul_']['symbol_dec'], $this->field_config['jul_']['symbol_grp']);
      }
      if (!empty($this->field_config['ago_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->ago_, $this->field_config['ago_']['symbol_dec'], $this->field_config['ago_']['symbol_grp'], $this->field_config['ago_']['symbol_mon']);
         nm_limpa_valor($this->ago_, $this->field_config['ago_']['symbol_dec'], $this->field_config['ago_']['symbol_grp']);
      }
      if (!empty($this->field_config['sep_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->sep_, $this->field_config['sep_']['symbol_dec'], $this->field_config['sep_']['symbol_grp'], $this->field_config['sep_']['symbol_mon']);
         nm_limpa_valor($this->sep_, $this->field_config['sep_']['symbol_dec'], $this->field_config['sep_']['symbol_grp']);
      }
      if (!empty($this->field_config['oct_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->oct_, $this->field_config['oct_']['symbol_dec'], $this->field_config['oct_']['symbol_grp'], $this->field_config['oct_']['symbol_mon']);
         nm_limpa_valor($this->oct_, $this->field_config['oct_']['symbol_dec'], $this->field_config['oct_']['symbol_grp']);
      }
      if (!empty($this->field_config['nov_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->nov_, $this->field_config['nov_']['symbol_dec'], $this->field_config['nov_']['symbol_grp'], $this->field_config['nov_']['symbol_mon']);
         nm_limpa_valor($this->nov_, $this->field_config['nov_']['symbol_dec'], $this->field_config['nov_']['symbol_grp']);
      }
      if (!empty($this->field_config['dic_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dic_, $this->field_config['dic_']['symbol_dec'], $this->field_config['dic_']['symbol_grp'], $this->field_config['dic_']['symbol_mon']);
         nm_limpa_valor($this->dic_, $this->field_config['dic_']['symbol_dec'], $this->field_config['dic_']['symbol_grp']);
      }
      nm_limpa_numero($this->id_pre_, $this->field_config['id_pre_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "idcentro_")
      {
          nm_limpa_numero($this->idcentro_, $this->field_config['idcentro_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ene_")
      {
          if (!empty($this->field_config['ene_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->ene_, $this->field_config['ene_']['symbol_dec'], $this->field_config['ene_']['symbol_grp'], $this->field_config['ene_']['symbol_mon']);
             nm_limpa_valor($this->ene_, $this->field_config['ene_']['symbol_dec'], $this->field_config['ene_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "feb_")
      {
          if (!empty($this->field_config['feb_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->feb_, $this->field_config['feb_']['symbol_dec'], $this->field_config['feb_']['symbol_grp'], $this->field_config['feb_']['symbol_mon']);
             nm_limpa_valor($this->feb_, $this->field_config['feb_']['symbol_dec'], $this->field_config['feb_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "mar_")
      {
          if (!empty($this->field_config['mar_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->mar_, $this->field_config['mar_']['symbol_dec'], $this->field_config['mar_']['symbol_grp'], $this->field_config['mar_']['symbol_mon']);
             nm_limpa_valor($this->mar_, $this->field_config['mar_']['symbol_dec'], $this->field_config['mar_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "abr_")
      {
          if (!empty($this->field_config['abr_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->abr_, $this->field_config['abr_']['symbol_dec'], $this->field_config['abr_']['symbol_grp'], $this->field_config['abr_']['symbol_mon']);
             nm_limpa_valor($this->abr_, $this->field_config['abr_']['symbol_dec'], $this->field_config['abr_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "may_")
      {
          if (!empty($this->field_config['may_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->may_, $this->field_config['may_']['symbol_dec'], $this->field_config['may_']['symbol_grp'], $this->field_config['may_']['symbol_mon']);
             nm_limpa_valor($this->may_, $this->field_config['may_']['symbol_dec'], $this->field_config['may_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "jun_")
      {
          if (!empty($this->field_config['jun_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->jun_, $this->field_config['jun_']['symbol_dec'], $this->field_config['jun_']['symbol_grp'], $this->field_config['jun_']['symbol_mon']);
             nm_limpa_valor($this->jun_, $this->field_config['jun_']['symbol_dec'], $this->field_config['jun_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "jul_")
      {
          if (!empty($this->field_config['jul_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->jul_, $this->field_config['jul_']['symbol_dec'], $this->field_config['jul_']['symbol_grp'], $this->field_config['jul_']['symbol_mon']);
             nm_limpa_valor($this->jul_, $this->field_config['jul_']['symbol_dec'], $this->field_config['jul_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "ago_")
      {
          if (!empty($this->field_config['ago_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->ago_, $this->field_config['ago_']['symbol_dec'], $this->field_config['ago_']['symbol_grp'], $this->field_config['ago_']['symbol_mon']);
             nm_limpa_valor($this->ago_, $this->field_config['ago_']['symbol_dec'], $this->field_config['ago_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "sep_")
      {
          if (!empty($this->field_config['sep_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->sep_, $this->field_config['sep_']['symbol_dec'], $this->field_config['sep_']['symbol_grp'], $this->field_config['sep_']['symbol_mon']);
             nm_limpa_valor($this->sep_, $this->field_config['sep_']['symbol_dec'], $this->field_config['sep_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "oct_")
      {
          if (!empty($this->field_config['oct_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->oct_, $this->field_config['oct_']['symbol_dec'], $this->field_config['oct_']['symbol_grp'], $this->field_config['oct_']['symbol_mon']);
             nm_limpa_valor($this->oct_, $this->field_config['oct_']['symbol_dec'], $this->field_config['oct_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "nov_")
      {
          if (!empty($this->field_config['nov_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->nov_, $this->field_config['nov_']['symbol_dec'], $this->field_config['nov_']['symbol_grp'], $this->field_config['nov_']['symbol_mon']);
             nm_limpa_valor($this->nov_, $this->field_config['nov_']['symbol_dec'], $this->field_config['nov_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dic_")
      {
          if (!empty($this->field_config['dic_']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dic_, $this->field_config['dic_']['symbol_dec'], $this->field_config['dic_']['symbol_grp'], $this->field_config['dic_']['symbol_mon']);
             nm_limpa_valor($this->dic_, $this->field_config['dic_']['symbol_dec'], $this->field_config['dic_']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "id_pre_")
      {
          nm_limpa_numero($this->id_pre_, $this->field_config['id_pre_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->idcentro_ || (!empty($format_fields) && isset($format_fields['idcentro_'])))
      {
          nmgp_Form_Num_Val($this->idcentro_, $this->field_config['idcentro_']['symbol_grp'], $this->field_config['idcentro_']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['idcentro_']['symbol_fmt']) ; 
      }
      if ((!empty($this->periodo_) && 'null' != $this->periodo_) || (!empty($format_fields) && isset($format_fields['periodo_'])))
      {
          nm_volta_data($this->periodo_, $this->field_config['periodo_']['date_format']) ; 
      }
      elseif ('null' == $this->periodo_ || '' == $this->periodo_)
      {
          $this->periodo_ = '';
      }
      if ('' !== $this->ene_ || (!empty($format_fields) && isset($format_fields['ene_'])))
      {
          nmgp_Form_Num_Val($this->ene_, $this->field_config['ene_']['symbol_grp'], $this->field_config['ene_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['ene_']['symbol_fmt']) ; 
      }
      if ('' !== $this->feb_ || (!empty($format_fields) && isset($format_fields['feb_'])))
      {
          nmgp_Form_Num_Val($this->feb_, $this->field_config['feb_']['symbol_grp'], $this->field_config['feb_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['feb_']['symbol_fmt']) ; 
      }
      if ('' !== $this->mar_ || (!empty($format_fields) && isset($format_fields['mar_'])))
      {
          nmgp_Form_Num_Val($this->mar_, $this->field_config['mar_']['symbol_grp'], $this->field_config['mar_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['mar_']['symbol_fmt']) ; 
      }
      if ('' !== $this->abr_ || (!empty($format_fields) && isset($format_fields['abr_'])))
      {
          nmgp_Form_Num_Val($this->abr_, $this->field_config['abr_']['symbol_grp'], $this->field_config['abr_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['abr_']['symbol_fmt']) ; 
      }
      if ('' !== $this->may_ || (!empty($format_fields) && isset($format_fields['may_'])))
      {
          nmgp_Form_Num_Val($this->may_, $this->field_config['may_']['symbol_grp'], $this->field_config['may_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['may_']['symbol_fmt']) ; 
      }
      if ('' !== $this->jun_ || (!empty($format_fields) && isset($format_fields['jun_'])))
      {
          nmgp_Form_Num_Val($this->jun_, $this->field_config['jun_']['symbol_grp'], $this->field_config['jun_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['jun_']['symbol_fmt']) ; 
      }
      if ('' !== $this->jul_ || (!empty($format_fields) && isset($format_fields['jul_'])))
      {
          nmgp_Form_Num_Val($this->jul_, $this->field_config['jul_']['symbol_grp'], $this->field_config['jul_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['jul_']['symbol_fmt']) ; 
      }
      if ('' !== $this->ago_ || (!empty($format_fields) && isset($format_fields['ago_'])))
      {
          nmgp_Form_Num_Val($this->ago_, $this->field_config['ago_']['symbol_grp'], $this->field_config['ago_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['ago_']['symbol_fmt']) ; 
      }
      if ('' !== $this->sep_ || (!empty($format_fields) && isset($format_fields['sep_'])))
      {
          nmgp_Form_Num_Val($this->sep_, $this->field_config['sep_']['symbol_grp'], $this->field_config['sep_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['sep_']['symbol_fmt']) ; 
      }
      if ('' !== $this->oct_ || (!empty($format_fields) && isset($format_fields['oct_'])))
      {
          nmgp_Form_Num_Val($this->oct_, $this->field_config['oct_']['symbol_grp'], $this->field_config['oct_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['oct_']['symbol_fmt']) ; 
      }
      if ('' !== $this->nov_ || (!empty($format_fields) && isset($format_fields['nov_'])))
      {
          nmgp_Form_Num_Val($this->nov_, $this->field_config['nov_']['symbol_grp'], $this->field_config['nov_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['nov_']['symbol_fmt']) ; 
      }
      if ('' !== $this->dic_ || (!empty($format_fields) && isset($format_fields['dic_'])))
      {
          nmgp_Form_Num_Val($this->dic_, $this->field_config['dic_']['symbol_grp'], $this->field_config['dic_']['symbol_dec'], "2", "S", "", "", "", "-", $this->field_config['dic_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_pre_ || (!empty($format_fields) && isset($format_fields['id_pre_'])))
      {
          nmgp_Form_Num_Val($this->id_pre_, $this->field_config['id_pre_']['symbol_grp'], $this->field_config['id_pre_']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_pre_']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['periodo_']['date_format'];
      if ($this->periodo_ != "")  
      { 
          nm_conv_data($this->periodo_, $this->field_config['periodo_']['date_format']) ; 
          $this->periodo__hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->periodo__hora = substr($this->periodo__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->periodo__hora = substr($this->periodo__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->periodo__hora = substr($this->periodo__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->periodo__hora = substr($this->periodo__hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->periodo__hora = substr($this->periodo__hora, 0, -4);
          }
      } 
      if ($this->periodo_ == "" && $use_null)  
      { 
          $this->periodo_ = "null" ; 
      } 
      $this->field_config['periodo_']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_all_vert();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_pre_']['keyVal'] = form_presupuesto_inventario_pack_protect_string($this->nmgp_dados_form['id_pre_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['idcentro_']) && $this->NM_ajax_changed['idcentro_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['idcentro_'] = $this->idcentro_;
                  }
                  if (isset($this->NM_ajax_changed['periodo_']) && $this->NM_ajax_changed['periodo_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['periodo_'] = $this->periodo_;
                  }
                  if (isset($this->NM_ajax_changed['ene_']) && $this->NM_ajax_changed['ene_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['ene_'] = $this->ene_;
                  }
                  if (isset($this->NM_ajax_changed['feb_']) && $this->NM_ajax_changed['feb_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['feb_'] = $this->feb_;
                  }
                  if (isset($this->NM_ajax_changed['mar_']) && $this->NM_ajax_changed['mar_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['mar_'] = $this->mar_;
                  }
                  if (isset($this->NM_ajax_changed['abr_']) && $this->NM_ajax_changed['abr_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['abr_'] = $this->abr_;
                  }
                  if (isset($this->NM_ajax_changed['may_']) && $this->NM_ajax_changed['may_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['may_'] = $this->may_;
                  }
                  if (isset($this->NM_ajax_changed['jun_']) && $this->NM_ajax_changed['jun_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['jun_'] = $this->jun_;
                  }
                  if (isset($this->NM_ajax_changed['jul_']) && $this->NM_ajax_changed['jul_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['jul_'] = $this->jul_;
                  }
                  if (isset($this->NM_ajax_changed['ago_']) && $this->NM_ajax_changed['ago_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['ago_'] = $this->ago_;
                  }
                  if (isset($this->NM_ajax_changed['sep_']) && $this->NM_ajax_changed['sep_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['sep_'] = $this->sep_;
                  }
                  if (isset($this->NM_ajax_changed['oct_']) && $this->NM_ajax_changed['oct_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['oct_'] = $this->oct_;
                  }
                  if (isset($this->NM_ajax_changed['nov_']) && $this->NM_ajax_changed['nov_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['nov_'] = $this->nov_;
                  }
                  if (isset($this->NM_ajax_changed['dic_']) && $this->NM_ajax_changed['dic_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['dic_'] = $this->dic_;
                  }
                  if (isset($this->NM_ajax_changed['id_pre_']) && $this->NM_ajax_changed['id_pre_'])
                  {
                      $this->form_vert_form_presupuesto_inventario[$this->nmgp_refresh_row]['id_pre_'] = $this->id_pre_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_presupuesto_inventario);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_presupuesto_inventario as $sc_seq_vert => $aRecData)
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idcentro_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['idcentro_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['idcentro_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("periodo_", $this->nmgp_refresh_fields)))
              {
                  if ('' == $aRecData['periodo_'] && isset($aRecData['periodo__dia']) && isset($aRecData['periodo__mes']) && isset($aRecData['periodo__ano']))
                  {
                      $aRecData['periodo_'] = str_replace(array('dd', 'mm', 'yyyy'), array($aRecData['periodo__dia'], $aRecData['periodo__mes'], $aRecData['periodo__ano']), str_replace('aaaa', 'yyyy', $this->field_config['periodo_']['date_format']));
                  }
                  $sTmpValue = NM_charset_to_utf8($aRecData['periodo_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['periodo_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
                  $s_date_info_pos  = strtolower(str_replace('aaaa', 'yyyy', $this->field_config['periodo_']['date_format']));
                  $i_date_pos_day   = strpos($s_date_info_pos, 'dd');
                  $i_date_pos_month = strpos($s_date_info_pos, 'mm');
                  $i_date_pos_year  = strpos($s_date_info_pos, 'yyyy');
                  nmgp_Form_Datas($aRecData['periodo_'], $this->field_config['periodo_']['date_format'], $this->field_config['periodo_']['date_sep']);
                  $this->periodo__dia = substr($aRecData['periodo_'], $i_date_pos_day, 2);
                  $this->NM_ajax_info['fldList']['periodo_' . $sc_seq_vert . '_dia'] = array(
                       'type'    => 'select',
                       'valList' => array($this->periodo__dia),
                       );
                  $this->periodo__mes = substr($aRecData['periodo_'], $i_date_pos_month, 2);
                  $this->NM_ajax_info['fldList']['periodo_' . $sc_seq_vert . '_mes'] = array(
                       'type'    => 'select',
                       'valList' => array($this->periodo__mes),
                       );
                  $this->periodo__ano = substr($aRecData['periodo_'], $i_date_pos_year, 4);
                  $this->NM_ajax_info['fldList']['periodo_' . $sc_seq_vert . '_ano'] = array(
                       'type'    => 'text',
                       'valList' => array($this->periodo__ano),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ene_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['ene_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['ene_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("feb_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['feb_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['feb_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("mar_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['mar_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['mar_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("abr_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['abr_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['abr_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("may_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['may_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['may_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("jun_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['jun_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['jun_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("jul_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['jul_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['jul_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ago_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['ago_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['ago_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sep_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['sep_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['sep_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("oct_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['oct_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['oct_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nov_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['nov_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['nov_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dic_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['dic_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['dic_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_pre_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_pre_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_pre_' . $sc_seq_vert] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['upload_dir'][$fieldName][] = $newName;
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
  }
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
      $this->ene_ = str_replace($sc_parm1, $sc_parm2, $this->ene_); 
      $this->feb_ = str_replace($sc_parm1, $sc_parm2, $this->feb_); 
      $this->mar_ = str_replace($sc_parm1, $sc_parm2, $this->mar_); 
      $this->abr_ = str_replace($sc_parm1, $sc_parm2, $this->abr_); 
      $this->may_ = str_replace($sc_parm1, $sc_parm2, $this->may_); 
      $this->jun_ = str_replace($sc_parm1, $sc_parm2, $this->jun_); 
      $this->jul_ = str_replace($sc_parm1, $sc_parm2, $this->jul_); 
      $this->ago_ = str_replace($sc_parm1, $sc_parm2, $this->ago_); 
      $this->sep_ = str_replace($sc_parm1, $sc_parm2, $this->sep_); 
      $this->oct_ = str_replace($sc_parm1, $sc_parm2, $this->oct_); 
      $this->nov_ = str_replace($sc_parm1, $sc_parm2, $this->nov_); 
      $this->dic_ = str_replace($sc_parm1, $sc_parm2, $this->dic_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->ene_ = "'" . $this->ene_ . "'";
      $this->feb_ = "'" . $this->feb_ . "'";
      $this->mar_ = "'" . $this->mar_ . "'";
      $this->abr_ = "'" . $this->abr_ . "'";
      $this->may_ = "'" . $this->may_ . "'";
      $this->jun_ = "'" . $this->jun_ . "'";
      $this->jul_ = "'" . $this->jul_ . "'";
      $this->ago_ = "'" . $this->ago_ . "'";
      $this->sep_ = "'" . $this->sep_ . "'";
      $this->oct_ = "'" . $this->oct_ . "'";
      $this->nov_ = "'" . $this->nov_ . "'";
      $this->dic_ = "'" . $this->dic_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->ene_ = str_replace("'", "", $this->ene_); 
      $this->feb_ = str_replace("'", "", $this->feb_); 
      $this->mar_ = str_replace("'", "", $this->mar_); 
      $this->abr_ = str_replace("'", "", $this->abr_); 
      $this->may_ = str_replace("'", "", $this->may_); 
      $this->jun_ = str_replace("'", "", $this->jun_); 
      $this->jul_ = str_replace("'", "", $this->jul_); 
      $this->ago_ = str_replace("'", "", $this->ago_); 
      $this->sep_ = str_replace("'", "", $this->sep_); 
      $this->oct_ = str_replace("'", "", $this->oct_); 
      $this->nov_ = str_replace("'", "", $this->nov_); 
      $this->dic_ = str_replace("'", "", $this->dic_); 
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
    if ("incluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcentro_ = $this->idcentro_;
    $original_periodo_ = $this->periodo_;
}
   
 
      $nm_select = "select id_pre from presupuesto_inventario where YEAR(periodo)= YEAR('$this->periodo_') and idcentro=$this->idcentro_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idcentro_ != "")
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
     } 
;

if(!empty ($this->ds ))
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Ya existe un presupuesto en este periodo";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_presupuesto_inventario' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Ya existe un presupuesto en este periodo";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off';
        form_presupuesto_inventario_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcentro_ != $this->idcentro_ || (isset($bFlagRead_idcentro_) && $bFlagRead_idcentro_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['valList'] = array($this->idcentro_);
        $this->NM_ajax_changed['idcentro_'] = true;
    }
    if (($original_periodo_ != $this->periodo_ || (isset($bFlagRead_periodo_) && $bFlagRead_periodo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['valList'] = array($this->periodo_);
        $this->NM_ajax_changed['periodo_'] = true;
    }
}
$_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
      $SC_tem_cmp_update = true; 
      if ($this->nmgp_opcao == "alterar")
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['idcentro_'] == $this->idcentro_ &&
              $this->nmgp_dados_select['periodo_'] == $this->periodo_ &&
              $this->nmgp_dados_select['ene_'] == $this->ene_ &&
              $this->nmgp_dados_select['feb_'] == $this->feb_ &&
              $this->nmgp_dados_select['mar_'] == $this->mar_ &&
              $this->nmgp_dados_select['abr_'] == $this->abr_ &&
              $this->nmgp_dados_select['may_'] == $this->may_ &&
              $this->nmgp_dados_select['jun_'] == $this->jun_ &&
              $this->nmgp_dados_select['jul_'] == $this->jul_ &&
              $this->nmgp_dados_select['ago_'] == $this->ago_ &&
              $this->nmgp_dados_select['sep_'] == $this->sep_ &&
              $this->nmgp_dados_select['oct_'] == $this->oct_ &&
              $this->nmgp_dados_select['nov_'] == $this->nov_ &&
              $this->nmgp_dados_select['dic_'] == $this->dic_ &&
              $this->nmgp_dados_select['id_pre_'] == $this->id_pre_)
          {
              $SC_ex_update = false; 
              $SC_ex_upd_or = false; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['idcentro_'] = $this->idcentro_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['periodo_'] = $this->periodo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['ene_'] = $this->ene_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['feb_'] = $this->feb_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['mar_'] = $this->mar_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['abr_'] = $this->abr_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['may_'] = $this->may_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['jun_'] = $this->jun_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['jul_'] = $this->jul_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['ago_'] = $this->ago_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['sep_'] = $this->sep_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['oct_'] = $this->oct_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['nov_'] = $this->nov_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['dic_'] = $this->dic_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['id_pre_'] = $this->id_pre_;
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
          $this->Db->BeginTrans(); 
          $this->Ini->sc_tem_trans_banco = true; 
      } 
      $NM_val_form['idcentro_'] = $this->idcentro_;
      $NM_val_form['periodo_'] = $this->periodo_;
      $NM_val_form['ene_'] = $this->ene_;
      $NM_val_form['feb_'] = $this->feb_;
      $NM_val_form['mar_'] = $this->mar_;
      $NM_val_form['abr_'] = $this->abr_;
      $NM_val_form['may_'] = $this->may_;
      $NM_val_form['jun_'] = $this->jun_;
      $NM_val_form['jul_'] = $this->jul_;
      $NM_val_form['ago_'] = $this->ago_;
      $NM_val_form['sep_'] = $this->sep_;
      $NM_val_form['oct_'] = $this->oct_;
      $NM_val_form['nov_'] = $this->nov_;
      $NM_val_form['dic_'] = $this->dic_;
      $NM_val_form['id_pre_'] = $this->id_pre_;
      if ($this->id_pre_ == "")  
      { 
          $this->id_pre_ = 0;
      } 
      if ($this->idcentro_ == "")  
      { 
          $this->idcentro_ = 0;
          $this->sc_force_zero[] = 'idcentro_';
      } 
      if ($this->ene_ == "")  
      { 
          $this->ene_ = 0;
          $this->sc_force_zero[] = 'ene_';
      } 
      if ($this->feb_ == "")  
      { 
          $this->feb_ = 0;
          $this->sc_force_zero[] = 'feb_';
      } 
      if ($this->mar_ == "")  
      { 
          $this->mar_ = 0;
          $this->sc_force_zero[] = 'mar_';
      } 
      if ($this->abr_ == "")  
      { 
          $this->abr_ = 0;
          $this->sc_force_zero[] = 'abr_';
      } 
      if ($this->may_ == "")  
      { 
          $this->may_ = 0;
          $this->sc_force_zero[] = 'may_';
      } 
      if ($this->jun_ == "")  
      { 
          $this->jun_ = 0;
          $this->sc_force_zero[] = 'jun_';
      } 
      if ($this->jul_ == "")  
      { 
          $this->jul_ = 0;
          $this->sc_force_zero[] = 'jul_';
      } 
      if ($this->ago_ == "")  
      { 
          $this->ago_ = 0;
          $this->sc_force_zero[] = 'ago_';
      } 
      if ($this->sep_ == "")  
      { 
          $this->sep_ = 0;
          $this->sc_force_zero[] = 'sep_';
      } 
      if ($this->oct_ == "")  
      { 
          $this->oct_ = 0;
          $this->sc_force_zero[] = 'oct_';
      } 
      if ($this->nov_ == "")  
      { 
          $this->nov_ = 0;
          $this->sc_force_zero[] = 'nov_';
      } 
      if ($this->dic_ == "")  
      { 
          $this->dic_ = 0;
          $this->sc_force_zero[] = 'dic_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          if ($this->periodo_ == "")  
          { 
              $this->periodo_ = "null"; 
              $NM_val_null[] = "periodo_";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_presupuesto_inventario_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcentro = $this->idcentro_, periodo = #$this->periodo_#, ene = $this->ene_, feb = $this->feb_, mar = $this->mar_, abr = $this->abr_, may = $this->may_, jun = $this->jun_, jul = $this->jul_, ago = $this->ago_, sep = $this->sep_, oct = $this->oct_, nov = $this->nov_, dic = $this->dic_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcentro = $this->idcentro_, periodo = " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", ene = $this->ene_, feb = $this->feb_, mar = $this->mar_, abr = $this->abr_, may = $this->may_, jun = $this->jun_, jul = $this->jul_, ago = $this->ago_, sep = $this->sep_, oct = $this->oct_, nov = $this->nov_, dic = $this->dic_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcentro = $this->idcentro_, periodo = " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", ene = $this->ene_, feb = $this->feb_, mar = $this->mar_, abr = $this->abr_, may = $this->may_, jun = $this->jun_, jul = $this->jul_, ago = $this->ago_, sep = $this->sep_, oct = $this->oct_, nov = $this->nov_, dic = $this->dic_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcentro = $this->idcentro_, periodo = EXTEND('$this->periodo_', YEAR TO DAY), ene = $this->ene_, feb = $this->feb_, mar = $this->mar_, abr = $this->abr_, may = $this->may_, jun = $this->jun_, jul = $this->jul_, ago = $this->ago_, sep = $this->sep_, oct = $this->oct_, nov = $this->nov_, dic = $this->dic_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcentro = $this->idcentro_, periodo = " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", ene = $this->ene_, feb = $this->feb_, mar = $this->mar_, abr = $this->abr_, may = $this->may_, jun = $this->jun_, jul = $this->jul_, ago = $this->ago_, sep = $this->sep_, oct = $this->oct_, nov = $this->nov_, dic = $this->dic_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcentro = $this->idcentro_, periodo = " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", ene = $this->ene_, feb = $this->feb_, mar = $this->mar_, abr = $this->abr_, may = $this->may_, jun = $this->jun_, jul = $this->jul_, ago = $this->ago_, sep = $this->sep_, oct = $this->oct_, nov = $this->nov_, dic = $this->dic_";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcentro = $this->idcentro_, periodo = " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", ene = $this->ene_, feb = $this->feb_, mar = $this->mar_, abr = $this->abr_, may = $this->may_, jun = $this->jun_, jul = $this->jul_, ago = $this->ago_, sep = $this->sep_, oct = $this->oct_, nov = $this->nov_, dic = $this->dic_";  
              } 
              $aDoNotUpdate = array();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_pre = $this->id_pre_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_pre = $this->id_pre_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_pre = $this->id_pre_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_pre = $this->id_pre_ ";  
              }  
              else  
              {
                  $comando .= " WHERE id_pre = $this->id_pre_ ";  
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
                                  form_presupuesto_inventario_pack_ajax_response();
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['db_changed'] = true;

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_pre_'])) { $this->id_pre_ = $NM_val_form['id_pre_']; }
              elseif (isset($this->id_pre_)) { $this->nm_limpa_alfa($this->id_pre_); }
              if     (isset($NM_val_form) && isset($NM_val_form['idcentro_'])) { $this->idcentro_ = $NM_val_form['idcentro_']; }
              elseif (isset($this->idcentro_)) { $this->nm_limpa_alfa($this->idcentro_); }
              if     (isset($NM_val_form) && isset($NM_val_form['ene_'])) { $this->ene_ = $NM_val_form['ene_']; }
              elseif (isset($this->ene_)) { $this->nm_limpa_alfa($this->ene_); }
              if     (isset($NM_val_form) && isset($NM_val_form['feb_'])) { $this->feb_ = $NM_val_form['feb_']; }
              elseif (isset($this->feb_)) { $this->nm_limpa_alfa($this->feb_); }
              if     (isset($NM_val_form) && isset($NM_val_form['mar_'])) { $this->mar_ = $NM_val_form['mar_']; }
              elseif (isset($this->mar_)) { $this->nm_limpa_alfa($this->mar_); }
              if     (isset($NM_val_form) && isset($NM_val_form['abr_'])) { $this->abr_ = $NM_val_form['abr_']; }
              elseif (isset($this->abr_)) { $this->nm_limpa_alfa($this->abr_); }
              if     (isset($NM_val_form) && isset($NM_val_form['may_'])) { $this->may_ = $NM_val_form['may_']; }
              elseif (isset($this->may_)) { $this->nm_limpa_alfa($this->may_); }
              if     (isset($NM_val_form) && isset($NM_val_form['jun_'])) { $this->jun_ = $NM_val_form['jun_']; }
              elseif (isset($this->jun_)) { $this->nm_limpa_alfa($this->jun_); }
              if     (isset($NM_val_form) && isset($NM_val_form['jul_'])) { $this->jul_ = $NM_val_form['jul_']; }
              elseif (isset($this->jul_)) { $this->nm_limpa_alfa($this->jul_); }
              if     (isset($NM_val_form) && isset($NM_val_form['ago_'])) { $this->ago_ = $NM_val_form['ago_']; }
              elseif (isset($this->ago_)) { $this->nm_limpa_alfa($this->ago_); }
              if     (isset($NM_val_form) && isset($NM_val_form['sep_'])) { $this->sep_ = $NM_val_form['sep_']; }
              elseif (isset($this->sep_)) { $this->nm_limpa_alfa($this->sep_); }
              if     (isset($NM_val_form) && isset($NM_val_form['oct_'])) { $this->oct_ = $NM_val_form['oct_']; }
              elseif (isset($this->oct_)) { $this->nm_limpa_alfa($this->oct_); }
              if     (isset($NM_val_form) && isset($NM_val_form['nov_'])) { $this->nov_ = $NM_val_form['nov_']; }
              elseif (isset($this->nov_)) { $this->nm_limpa_alfa($this->nov_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dic_'])) { $this->dic_ = $NM_val_form['dic_']; }
              elseif (isset($this->dic_)) { $this->nm_limpa_alfa($this->dic_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('idcentro_', 'periodo_', 'ene_', 'feb_', 'mar_', 'abr_', 'may_', 'jun_', 'jul_', 'ago_', 'sep_', 'oct_', 'nov_', 'dic_', 'id_pre_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['idcentro_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['periodo_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['ene_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['feb_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['mar_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['abr_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['may_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['jun_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['jul_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['ago_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['sep_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['oct_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['nov_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dic_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_pre_' . $this->nmgp_refresh_row] = 'on';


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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "id_pre, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic) VALUES ($this->idcentro_, #$this->periodo_#, $this->ene_, $this->feb_, $this->mar_, $this->abr_, $this->may_, $this->jun_, $this->jul_, $this->ago_, $this->sep_, $this->oct_, $this->nov_, $this->dic_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic) VALUES (" . $NM_seq_auto . "$this->idcentro_, " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", $this->ene_, $this->feb_, $this->mar_, $this->abr_, $this->may_, $this->jun_, $this->jul_, $this->ago_, $this->sep_, $this->oct_, $this->nov_, $this->dic_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic) VALUES (" . $NM_seq_auto . "$this->idcentro_, " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", $this->ene_, $this->feb_, $this->mar_, $this->abr_, $this->may_, $this->jun_, $this->jul_, $this->ago_, $this->sep_, $this->oct_, $this->nov_, $this->dic_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic) VALUES (" . $NM_seq_auto . "$this->idcentro_, " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", $this->ene_, $this->feb_, $this->mar_, $this->abr_, $this->may_, $this->jun_, $this->jul_, $this->ago_, $this->sep_, $this->oct_, $this->nov_, $this->dic_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic) VALUES (" . $NM_seq_auto . "$this->idcentro_, EXTEND('$this->periodo_', YEAR TO DAY), $this->ene_, $this->feb_, $this->mar_, $this->abr_, $this->may_, $this->jun_, $this->jul_, $this->ago_, $this->sep_, $this->oct_, $this->nov_, $this->dic_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic) VALUES (" . $NM_seq_auto . "$this->idcentro_, " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", $this->ene_, $this->feb_, $this->mar_, $this->abr_, $this->may_, $this->jun_, $this->jul_, $this->ago_, $this->sep_, $this->oct_, $this->nov_, $this->dic_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic) VALUES (" . $NM_seq_auto . "$this->idcentro_, " . $this->Ini->date_delim . $this->periodo_ . $this->Ini->date_delim1 . ", $this->ene_, $this->feb_, $this->mar_, $this->abr_, $this->may_, $this->jun_, $this->jul_, $this->ago_, $this->sep_, $this->oct_, $this->nov_, $this->dic_)"; 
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
                              form_presupuesto_inventario_pack_ajax_response();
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
                          form_presupuesto_inventario_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_pre_ =  $rsy->fields[0];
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
                  $this->id_pre_ = $rsy->fields[0];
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
                  $this->id_pre_ = $rsy->fields[0];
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
                  $this->id_pre_ = $rsy->fields[0];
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
                  $this->id_pre_ = $rsy->fields[0];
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
                  $this->id_pre_ = $rsy->fields[0];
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
                  $this->id_pre_ = $rsy->fields[0];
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
                  $this->id_pre_ = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['idcentro_'] = $this->idcentro_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['periodo_'] = $this->periodo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['ene_'] = $this->ene_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['feb_'] = $this->feb_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['mar_'] = $this->mar_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['abr_'] = $this->abr_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['may_'] = $this->may_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['jun_'] = $this->jun_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['jul_'] = $this->jul_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['ago_'] = $this->ago_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['sep_'] = $this->sep_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['oct_'] = $this->oct_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['nov_'] = $this->nov_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['dic_'] = $this->dic_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert]['id_pre_'] = $this->id_pre_;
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
              if (isset($this->id_pre_)) { $this->nm_limpa_alfa($this->id_pre_); }
              if (isset($this->idcentro_)) { $this->nm_limpa_alfa($this->idcentro_); }
              if (isset($this->ene_)) { $this->nm_limpa_alfa($this->ene_); }
              if (isset($this->feb_)) { $this->nm_limpa_alfa($this->feb_); }
              if (isset($this->mar_)) { $this->nm_limpa_alfa($this->mar_); }
              if (isset($this->abr_)) { $this->nm_limpa_alfa($this->abr_); }
              if (isset($this->may_)) { $this->nm_limpa_alfa($this->may_); }
              if (isset($this->jun_)) { $this->nm_limpa_alfa($this->jun_); }
              if (isset($this->jul_)) { $this->nm_limpa_alfa($this->jul_); }
              if (isset($this->ago_)) { $this->nm_limpa_alfa($this->ago_); }
              if (isset($this->sep_)) { $this->nm_limpa_alfa($this->sep_); }
              if (isset($this->oct_)) { $this->nm_limpa_alfa($this->oct_); }
              if (isset($this->nov_)) { $this->nm_limpa_alfa($this->nov_); }
              if (isset($this->dic_)) { $this->nm_limpa_alfa($this->dic_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

                  $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->idcentro_)));
                  $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_idcentro_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['idcentro_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['idcentro_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['idcentro_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['idcentro_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->periodo_)));
                  $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_periodo_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['periodo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['periodo_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['periodo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['periodo_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['ene_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['ene_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->ene_)));
                  $this->NM_ajax_info['fldList']['ene_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_ene_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ene_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ene_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ene_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ene_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['feb_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['feb_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->feb_)));
                  $this->NM_ajax_info['fldList']['feb_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_feb_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['feb_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['feb_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['feb_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['feb_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['mar_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['mar_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->mar_)));
                  $this->NM_ajax_info['fldList']['mar_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_mar_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['mar_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['mar_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['mar_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['mar_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['abr_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['abr_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->abr_)));
                  $this->NM_ajax_info['fldList']['abr_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_abr_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['abr_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['abr_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['abr_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['abr_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['may_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['may_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->may_)));
                  $this->NM_ajax_info['fldList']['may_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_may_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['may_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['may_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['may_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['may_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['jun_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['jun_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->jun_)));
                  $this->NM_ajax_info['fldList']['jun_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_jun_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['jun_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['jun_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['jun_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['jun_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['jul_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['jul_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->jul_)));
                  $this->NM_ajax_info['fldList']['jul_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_jul_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['jul_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['jul_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['jul_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['jul_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['ago_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['ago_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->ago_)));
                  $this->NM_ajax_info['fldList']['ago_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_ago_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ago_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ago_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['ago_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['ago_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['sep_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['sep_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->sep_)));
                  $this->NM_ajax_info['fldList']['sep_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_sep_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['sep_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['sep_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['sep_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['sep_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['oct_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['oct_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->oct_)));
                  $this->NM_ajax_info['fldList']['oct_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_oct_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['oct_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['oct_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['oct_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['oct_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['nov_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['nov_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->nov_)));
                  $this->NM_ajax_info['fldList']['nov_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_nov_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['nov_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['nov_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['nov_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['nov_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['dic_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['dic_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->dic_)));
                  $this->NM_ajax_info['fldList']['dic_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_dic_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dic_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dic_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['dic_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['dic_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_pre_)));
                  $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_id_pre_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_pre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_pre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_pre_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_pre_' . $this->nmgp_refresh_row] = "on";
                      }
                  }


                  $this->nm_tira_formatacao();
                  $this->nm_converte_datas();

                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id_pre_ = substr($this->Db->qstr($this->id_pre_), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_pre = $this->id_pre_ "); 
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
                          form_presupuesto_inventario_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] + 1; 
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_pre_ = $this->id_pre_;
    $original_idcentro_ = $this->idcentro_;
    $original_periodo_ = $this->periodo_;
}
  $this->calcular();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_pre_ != $this->id_pre_ || (isset($bFlagRead_id_pre_) && $bFlagRead_id_pre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['valList'] = array($this->id_pre_);
        $this->NM_ajax_changed['id_pre_'] = true;
    }
    if (($original_idcentro_ != $this->idcentro_ || (isset($bFlagRead_idcentro_) && $bFlagRead_idcentro_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['valList'] = array($this->idcentro_);
        $this->NM_ajax_changed['idcentro_'] = true;
    }
    if (($original_periodo_ != $this->periodo_ || (isset($bFlagRead_periodo_) && $bFlagRead_periodo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['valList'] = array($this->periodo_);
        $this->NM_ajax_changed['periodo_'] = true;
    }
}
$_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_pre_ = $this->id_pre_;
    $original_idcentro_ = $this->idcentro_;
    $original_periodo_ = $this->periodo_;
}
  $this->calcular();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_pre_ != $this->id_pre_ || (isset($bFlagRead_id_pre_) && $bFlagRead_id_pre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['valList'] = array($this->id_pre_);
        $this->NM_ajax_changed['id_pre_'] = true;
    }
    if (($original_idcentro_ != $this->idcentro_ || (isset($bFlagRead_idcentro_) && $bFlagRead_idcentro_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['valList'] = array($this->idcentro_);
        $this->NM_ajax_changed['idcentro_'] = true;
    }
    if (($original_periodo_ != $this->periodo_ || (isset($bFlagRead_periodo_) && $bFlagRead_periodo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['valList'] = array($this->periodo_);
        $this->NM_ajax_changed['periodo_'] = true;
    }
}
$_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off'; 
    }
    if ("delete" == $this->sc_evento && $this->nmgp_opcao != "nada") {
      $_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_pre_ = $this->id_pre_;
    $original_idcentro_ = $this->idcentro_;
    $original_periodo_ = $this->periodo_;
}
  $this->calcular();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_pre_ != $this->id_pre_ || (isset($bFlagRead_id_pre_) && $bFlagRead_id_pre_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_pre_' . $this->nmgp_refresh_row]['valList'] = array($this->id_pre_);
        $this->NM_ajax_changed['id_pre_'] = true;
    }
    if (($original_idcentro_ != $this->idcentro_ || (isset($bFlagRead_idcentro_) && $bFlagRead_idcentro_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcentro_' . $this->nmgp_refresh_row]['valList'] = array($this->idcentro_);
        $this->NM_ajax_changed['idcentro_'] = true;
    }
    if (($original_periodo_ != $this->periodo_ || (isset($bFlagRead_periodo_) && $bFlagRead_periodo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['periodo_' . $this->nmgp_refresh_row]['valList'] = array($this->periodo_);
        $this->NM_ajax_changed['periodo_'] = true;
    }
}
$_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['parms'] = "id_pre_?#?$this->id_pre_?@?"; 
      }
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_pre_ = substr($this->Db->qstr($this->id_pre_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_presupuesto_inventario']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_presupuesto_inventario = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter'] . ")";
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
          if (null != $this->id_pre_)
          {
              $aNewWhereCond[] = "id_pre = " . $this->id_pre_;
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_presupuesto_inventario = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] = $qt_geral_reg_form_presupuesto_inventario;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = 0; 
          } 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_pre_))
          {
              $Reg_OK      = false;
              $Count_start = -1;
              $sc_order_by = "";
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Sel_Chave = "id_pre"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Sel_Chave = "id_pre"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Sel_Chave = "id_pre"; 
              }
              else  
              {
                  $Sel_Chave = "id_pre"; 
              }
              $nmgp_select = "SELECT " . $Sel_Chave . " from " . $this->Ini->nm_tabela . $sc_where; 
              $sc_order_by = "periodo";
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
                  if ($rt->fields[0] == $this->id_pre_)
                  { 
                      $Reg_OK = true;
                  }  
                  $Count_start++;
                  $rt->MoveNext();
              }  
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = $Count_start;
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_presupuesto_inventario = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_presupuesto_inventario) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] > $qt_geral_reg_form_presupuesto_inventario)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = $qt_geral_reg_form_presupuesto_inventario - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = ($qt_geral_reg_form_presupuesto_inventario + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_I_E'] = 0; 
      }
      $Cmps_ord_def = array();
      $sc_order_by  = "";
      $sc_order_by = "periodo";
      $sc_order_by = str_replace("order by ", "", $sc_order_by);
      $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
      if (!empty($sc_order_by))
      {
          $sc_order_by = " order by $sc_order_by "; 
      }
      if ($this->nmgp_opcao == "ordem" && in_array($this->nmgp_ordem, $Cmps_ord_def)) 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_pre, idcentro, str_replace (convert(char(10),periodo,102), '.', '-') + ' ' + convert(char(8),periodo,20), ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id_pre, idcentro, convert(char(23),periodo,121), ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_pre, idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_pre, idcentro, EXTEND(periodo, YEAR TO DAY), ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id_pre, idcentro, periodo, ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start']) ;  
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
          if ($rs->EOF && !$this->proc_fast_search && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter'])) 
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_pre_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_pre_'] = $this->id_pre_;
              $this->idcentro_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['idcentro_'] = $this->idcentro_;
              $this->periodo_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['periodo_'] = $this->periodo_;
              $this->ene_ = trim($rs->fields[3]) ; 
              $this->nmgp_dados_select['ene_'] = $this->ene_;
              $this->feb_ = trim($rs->fields[4]) ; 
              $this->nmgp_dados_select['feb_'] = $this->feb_;
              $this->mar_ = trim($rs->fields[5]) ; 
              $this->nmgp_dados_select['mar_'] = $this->mar_;
              $this->abr_ = trim($rs->fields[6]) ; 
              $this->nmgp_dados_select['abr_'] = $this->abr_;
              $this->may_ = trim($rs->fields[7]) ; 
              $this->nmgp_dados_select['may_'] = $this->may_;
              $this->jun_ = trim($rs->fields[8]) ; 
              $this->nmgp_dados_select['jun_'] = $this->jun_;
              $this->jul_ = trim($rs->fields[9]) ; 
              $this->nmgp_dados_select['jul_'] = $this->jul_;
              $this->ago_ = trim($rs->fields[10]) ; 
              $this->nmgp_dados_select['ago_'] = $this->ago_;
              $this->sep_ = trim($rs->fields[11]) ; 
              $this->nmgp_dados_select['sep_'] = $this->sep_;
              $this->oct_ = trim($rs->fields[12]) ; 
              $this->nmgp_dados_select['oct_'] = $this->oct_;
              $this->nov_ = trim($rs->fields[13]) ; 
              $this->nmgp_dados_select['nov_'] = $this->nov_;
              $this->dic_ = trim($rs->fields[14]) ; 
              $this->nmgp_dados_select['dic_'] = $this->dic_;
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_pre_ = (string)$this->id_pre_; 
              $this->idcentro_ = (string)$this->idcentro_; 
              $this->ene_ = (strpos(strtolower($this->ene_), "e")) ? (float)$this->ene_ : $this->ene_; 
              $this->ene_ = (string)$this->ene_; 
              $this->feb_ = (strpos(strtolower($this->feb_), "e")) ? (float)$this->feb_ : $this->feb_; 
              $this->feb_ = (string)$this->feb_; 
              $this->mar_ = (strpos(strtolower($this->mar_), "e")) ? (float)$this->mar_ : $this->mar_; 
              $this->mar_ = (string)$this->mar_; 
              $this->abr_ = (strpos(strtolower($this->abr_), "e")) ? (float)$this->abr_ : $this->abr_; 
              $this->abr_ = (string)$this->abr_; 
              $this->may_ = (strpos(strtolower($this->may_), "e")) ? (float)$this->may_ : $this->may_; 
              $this->may_ = (string)$this->may_; 
              $this->jun_ = (strpos(strtolower($this->jun_), "e")) ? (float)$this->jun_ : $this->jun_; 
              $this->jun_ = (string)$this->jun_; 
              $this->jul_ = (strpos(strtolower($this->jul_), "e")) ? (float)$this->jul_ : $this->jul_; 
              $this->jul_ = (string)$this->jul_; 
              $this->ago_ = (strpos(strtolower($this->ago_), "e")) ? (float)$this->ago_ : $this->ago_; 
              $this->ago_ = (string)$this->ago_; 
              $this->sep_ = (strpos(strtolower($this->sep_), "e")) ? (float)$this->sep_ : $this->sep_; 
              $this->sep_ = (string)$this->sep_; 
              $this->oct_ = (strpos(strtolower($this->oct_), "e")) ? (float)$this->oct_ : $this->oct_; 
              $this->oct_ = (string)$this->oct_; 
              $this->nov_ = (strpos(strtolower($this->nov_), "e")) ? (float)$this->nov_ : $this->nov_; 
              $this->nov_ = (string)$this->nov_; 
              $this->dic_ = (strpos(strtolower($this->dic_), "e")) ? (float)$this->dic_ : $this->dic_; 
              $this->dic_ = (string)$this->dic_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['parms'] = "id_pre_?#?$this->id_pre_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['idcentro_'] =  $this->idcentro_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['periodo_'] =  $this->periodo_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ene_'] =  $this->ene_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['feb_'] =  $this->feb_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['mar_'] =  $this->mar_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['abr_'] =  $this->abr_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['may_'] =  $this->may_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jun_'] =  $this->jun_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jul_'] =  $this->jul_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ago_'] =  $this->ago_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['sep_'] =  $this->sep_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['oct_'] =  $this->oct_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['nov_'] =  $this->nov_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['dic_'] =  $this->dic_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['id_pre_'] =  $this->id_pre_; 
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
          ksort ($this->form_vert_form_presupuesto_inventario); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] < (($qt_geral_reg_form_presupuesto_inventario + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opcao'] = '';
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
          else 
          { 
              $this->sc_max_reg_incl = 0; 
          } 
          while ($sc_seq_vert <= $this->sc_max_reg_incl) 
          { 
              $this->id_pre_ = "";  
              $this->idcentro_ = "";  
              $this->periodo_ = "";  
              $this->ene_ = htmlentities("0");  
              $this->feb_ = htmlentities("0");  
              $this->mar_ = htmlentities("0");  
              $this->abr_ = htmlentities("0");  
              $this->may_ = htmlentities("0");  
              $this->jun_ = htmlentities("0");  
              $this->jul_ = htmlentities("0");  
              $this->ago_ = htmlentities("0");  
              $this->sep_ = htmlentities("0");  
              $this->oct_ = htmlentities("0");  
              $this->nov_ = htmlentities("0");  
              $this->dic_ = htmlentities("0");  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['idcentro_'] =  $this->idcentro_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['periodo_'] =  $this->periodo_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ene_'] =  $this->ene_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['feb_'] =  $this->feb_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['mar_'] =  $this->mar_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['abr_'] =  $this->abr_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['may_'] =  $this->may_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jun_'] =  $this->jun_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['jul_'] =  $this->jul_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['ago_'] =  $this->ago_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['sep_'] =  $this->sep_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['oct_'] =  $this->oct_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['nov_'] =  $this->nov_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['dic_'] =  $this->dic_; 
             $this->form_vert_form_presupuesto_inventario[$sc_seq_vert]['id_pre_'] =  $this->id_pre_; 
              $sc_seq_vert++; 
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
       $this->SC_log_arr['keys']['id_pre'] =  $this->id_pre_;
   }
// 
   function NM_gera_log_old($sc_seq_vert) 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['idcentro']['0'] =  $nmgp_dados_select['idcentro_'];
           $this->SC_log_arr['fields']['periodo']['0'] =  $nmgp_dados_select['periodo_'];
           $this->SC_log_arr['fields']['ene']['0'] =  $nmgp_dados_select['ene_'];
           $this->SC_log_arr['fields']['feb']['0'] =  $nmgp_dados_select['feb_'];
           $this->SC_log_arr['fields']['mar']['0'] =  $nmgp_dados_select['mar_'];
           $this->SC_log_arr['fields']['abr']['0'] =  $nmgp_dados_select['abr_'];
           $this->SC_log_arr['fields']['may']['0'] =  $nmgp_dados_select['may_'];
           $this->SC_log_arr['fields']['jun']['0'] =  $nmgp_dados_select['jun_'];
           $this->SC_log_arr['fields']['jul']['0'] =  $nmgp_dados_select['jul_'];
           $this->SC_log_arr['fields']['ago']['0'] =  $nmgp_dados_select['ago_'];
           $this->SC_log_arr['fields']['sep']['0'] =  $nmgp_dados_select['sep_'];
           $this->SC_log_arr['fields']['oct']['0'] =  $nmgp_dados_select['oct_'];
           $this->SC_log_arr['fields']['nov']['0'] =  $nmgp_dados_select['nov_'];
           $this->SC_log_arr['fields']['dic']['0'] =  $nmgp_dados_select['dic_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['idcentro']['1'] =  $this->idcentro_;
       $this->SC_log_arr['fields']['periodo']['1'] =  $this->periodo_;
       $this->SC_log_arr['fields']['ene']['1'] =  $this->ene_;
       $this->SC_log_arr['fields']['feb']['1'] =  $this->feb_;
       $this->SC_log_arr['fields']['mar']['1'] =  $this->mar_;
       $this->SC_log_arr['fields']['abr']['1'] =  $this->abr_;
       $this->SC_log_arr['fields']['may']['1'] =  $this->may_;
       $this->SC_log_arr['fields']['jun']['1'] =  $this->jun_;
       $this->SC_log_arr['fields']['jul']['1'] =  $this->jul_;
       $this->SC_log_arr['fields']['ago']['1'] =  $this->ago_;
       $this->SC_log_arr['fields']['sep']['1'] =  $this->sep_;
       $this->SC_log_arr['fields']['oct']['1'] =  $this->oct_;
       $this->SC_log_arr['fields']['nov']['1'] =  $this->nov_;
       $this->SC_log_arr['fields']['dic']['1'] =  $this->dic_;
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
       $Reg_Page   = $this->sc_max_reg;
       $Max_link   = 5;
       $Mid_link   = ceil($Max_link / 2);
       $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function calcular()
{
$_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'on';
   
$momento_actual=date('Y-m-d');

 
      $nm_select = "select id_pre from presupuesto_inventario where YEAR('$this->periodo_')= YEAR('$momento_actual') and id_pre=$this->id_pre_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_pre_ != "")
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
     } 
;
if(!empty ($this->ds ))
	{
			 
      $nm_select = "select (ene+feb+mar+abr+may+jun+jul+ago+sep+oct+nov+dic) as sumat from presupuesto_inventario where 				id_pre=$this->id_pre_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssuma = array();
     if ($this->id_pre_ != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dssuma[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dssuma = false;
          $this->dssuma_erro = $this->Db->ErrorMsg();
      } 
     } 
;

			$sumatoria=$this->dssuma[0][0];
	
			
     $nm_select ="UPDATE centrocostos SET vlr_max_inv = $sumatoria where codigoempresa=$this->idcentro_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_presupuesto_inventario_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 

			nmgp_Form_Num_Val($sumatoria, '.', ',', 0, 'S', '1', '$');	
			$this->sc_master_value('vlr_max_inv',$sumatoria);

	
	}

else
	{
			$sumatoria=0;
			
     $nm_select ="UPDATE centrocostos SET vlr_max_inv = $sumatoria where codigoempresa=$this->idcentro_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_presupuesto_inventario_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 

			nmgp_Form_Num_Val($sumatoria, '.', ',', 0, 'S', '1', '$');	
			$this->sc_master_value('vlr_max_inv',$sumatoria);
	
	}
$_SESSION['scriptcase']['form_presupuesto_inventario']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_presupuesto_inventario_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['table_refresh'] = true;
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

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['csrf_token'];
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

   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_presupuesto_inventario_pack_ajax_response();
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
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "id_pre", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "idcentro", $arg_search, $data_search);
      }
      {
          $this->SC_monta_condicao($comando, "periodo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "feb", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "mar", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "abr", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "jun", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "jul", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ago", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "sep", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "oct", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "nov", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dic", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_presupuesto_inventario = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['total'] = $qt_geral_reg_form_presupuesto_inventario;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_presupuesto_inventario_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_presupuesto_inventario_pack_ajax_response();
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
      $nm_numeric[] = "id_pre";$nm_numeric[] = "idcentro";$nm_numeric[] = "ene";$nm_numeric[] = "feb";$nm_numeric[] = "mar";$nm_numeric[] = "abr";$nm_numeric[] = "may";$nm_numeric[] = "jun";$nm_numeric[] = "jul";$nm_numeric[] = "ago";$nm_numeric[] = "sep";$nm_numeric[] = "oct";$nm_numeric[] = "nov";$nm_numeric[] = "dic";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['decimal_db'] == ".")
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
      $Nm_datas['periodo'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['SC_sep_date1'];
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
       $nmgp_saida_form = "form_presupuesto_inventario_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_presupuesto_inventario_fim.php";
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
       form_presupuesto_inventario_pack_ajax_response();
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
     <INPUT type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
   </FORM>
   <SCRIPT type="text/javascript">
      bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
      function scLigEditLookupCall()
      {
<?php
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue']);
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario']['masterValue'] = $this->NM_ajax_info['masterValue'];
    } // sc_master_value
}
?>

<?php
//
class form_seguimiento_plan_mejora_apl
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
   var $id_;
   var $id_plan_;
   var $descripcion_;
   var $fecha_;
   var $evidencia_;
   var $evidencia__scfile_name;
   var $evidencia__ul_name;
   var $evidencia__ul_type;
   var $evidencia__limpa;
   var $evidencia__salva;
   var $porc_representa_;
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
   var $form_vert_form_seguimiento_plan_mejora = array();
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
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['descripcion_']))
          {
              $this->descripcion_ = $this->NM_ajax_info['param']['descripcion_'];
          }
          if (isset($this->NM_ajax_info['param']['evidencia_']))
          {
              $this->evidencia_ = $this->NM_ajax_info['param']['evidencia_'];
          }
          if (isset($this->NM_ajax_info['param']['evidencia__limpa']))
          {
              $this->evidencia__limpa = $this->NM_ajax_info['param']['evidencia__limpa'];
          }
          if (isset($this->NM_ajax_info['param']['evidencia__salva']))
          {
              $this->evidencia__salva = $this->NM_ajax_info['param']['evidencia__salva'];
          }
          if (isset($this->NM_ajax_info['param']['evidencia__ul_name']))
          {
              $this->evidencia__ul_name = $this->NM_ajax_info['param']['evidencia__ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['evidencia__ul_type']))
          {
              $this->evidencia__ul_type = $this->NM_ajax_info['param']['evidencia__ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['id_']))
          {
              $this->id_ = $this->NM_ajax_info['param']['id_'];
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
          if (isset($this->NM_ajax_info['param']['porc_representa_']))
          {
              $this->porc_representa_ = $this->NM_ajax_info['param']['porc_representa_'];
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
      $this->sc_conv_var['id_plan'] = "id_plan_";
      $this->sc_conv_var['descripcion'] = "descripcion_";
      $this->sc_conv_var['fecha'] = "fecha_";
      $this->sc_conv_var['evidencia'] = "evidencia_";
      $this->sc_conv_var['porc_representa'] = "porc_representa_";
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
      if (isset($this->idplan) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['idplan'] = $this->idplan;
      }
      if (isset($_POST["idplan"]) && isset($this->idplan)) 
      {
          $_SESSION['idplan'] = $this->idplan;
      }
      if (isset($_GET["idplan"]) && isset($this->idplan)) 
      {
          $_SESSION['idplan'] = $this->idplan;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['embutida_parms']);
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
                 nm_limpa_str_form_seguimiento_plan_mejora($cadapar[1]);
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
          if (isset($this->idplan)) 
          {
              $_SESSION['idplan'] = $this->idplan;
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
              $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->idplan)) 
          {
              $_SESSION['idplan'] = $this->idplan;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_seguimiento_plan_mejora_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['initialize'];
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_seguimiento_plan_mejora']['upload_field_info']['evidencia_'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_seguimiento_plan_mejora',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_seguimiento_plan_mejora']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_seguimiento_plan_mejora'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_seguimiento_plan_mejora']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_seguimiento_plan_mejora']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_seguimiento_plan_mejora') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_seguimiento_plan_mejora']['label'] = "Seguimiento del plan de mejora";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_seguimiento_plan_mejora")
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


      $this->arr_buttons['terminar']['hint']             = "";
      $this->arr_buttons['terminar']['type']             = "button";
      $this->arr_buttons['terminar']['value']            = "Terminar";
      $this->arr_buttons['terminar']['display']          = "only_text";
      $this->arr_buttons['terminar']['display_position'] = "text_right";
      $this->arr_buttons['terminar']['style']            = "default";
      $this->arr_buttons['terminar']['image']            = "";


      $_SESSION['scriptcase']['error_icon']['form_seguimiento_plan_mejora']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_seguimiento_plan_mejora'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['evidencia__ul_name']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name];
          }
          $this->evidencia_ = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name'];
          $this->evidencia__scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name'], 12);
          $this->evidencia__scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type'];
          $this->evidencia__ul_name = $this->NM_ajax_info['param']['evidencia__ul_name'];
          $this->evidencia__ul_type = $this->NM_ajax_info['param']['evidencia__ul_type'];
      }
      elseif (isset($this->evidencia__ul_name) && '' != $this->evidencia__ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name]))
          {
              $this->evidencia__ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name];
          }
          $this->evidencia_ = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name;
          $this->evidencia__scfile_name = substr($this->evidencia__ul_name, 12);
          $this->evidencia__scfile_type = $this->evidencia__ul_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name1']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name1'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name1]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name1'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name1];
          }
          $this->evidencia_1      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name1'];
          $this->evidencia_1_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name1'], 12);
          $this->evidencia_1_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type1'];
      }
      elseif (isset($this->evidencia__ul_name1) && '' != $this->evidencia__ul_name1)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name1]))
          {
              $this->evidencia__ul_name1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name1];
          }
          $this->evidencia_1      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name1;
          $this->evidencia_1_scfile_name = substr($this->evidencia__ul_name1, 12);
          $this->evidencia_1_scfile_type = $this->evidencia__ul_type1;
      }
      if (isset($this->evidencia_1))
      {
          $GLOBALS['evidencia_1']      = $this->evidencia_1;
          $GLOBALS['evidencia_1_scfile_name'] = $this->evidencia_1_scfile_name;
          $GLOBALS['evidencia_1_scfile_type'] = $this->evidencia_1_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name2']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name2'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name2]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name2'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name2];
          }
          $this->evidencia_2      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name2'];
          $this->evidencia_2_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name2'], 12);
          $this->evidencia_2_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type2'];
      }
      elseif (isset($this->evidencia__ul_name2) && '' != $this->evidencia__ul_name2)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name2]))
          {
              $this->evidencia__ul_name2 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name2];
          }
          $this->evidencia_2      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name2;
          $this->evidencia_2_scfile_name = substr($this->evidencia__ul_name2, 12);
          $this->evidencia_2_scfile_type = $this->evidencia__ul_type2;
      }
      if (isset($this->evidencia_2))
      {
          $GLOBALS['evidencia_2']      = $this->evidencia_2;
          $GLOBALS['evidencia_2_scfile_name'] = $this->evidencia_2_scfile_name;
          $GLOBALS['evidencia_2_scfile_type'] = $this->evidencia_2_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name3']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name3'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name3]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name3'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name3];
          }
          $this->evidencia_3      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name3'];
          $this->evidencia_3_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name3'], 12);
          $this->evidencia_3_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type3'];
      }
      elseif (isset($this->evidencia__ul_name3) && '' != $this->evidencia__ul_name3)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name3]))
          {
              $this->evidencia__ul_name3 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name3];
          }
          $this->evidencia_3      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name3;
          $this->evidencia_3_scfile_name = substr($this->evidencia__ul_name3, 12);
          $this->evidencia_3_scfile_type = $this->evidencia__ul_type3;
      }
      if (isset($this->evidencia_3))
      {
          $GLOBALS['evidencia_3']      = $this->evidencia_3;
          $GLOBALS['evidencia_3_scfile_name'] = $this->evidencia_3_scfile_name;
          $GLOBALS['evidencia_3_scfile_type'] = $this->evidencia_3_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name4']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name4'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name4]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name4'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name4];
          }
          $this->evidencia_4      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name4'];
          $this->evidencia_4_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name4'], 12);
          $this->evidencia_4_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type4'];
      }
      elseif (isset($this->evidencia__ul_name4) && '' != $this->evidencia__ul_name4)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name4]))
          {
              $this->evidencia__ul_name4 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name4];
          }
          $this->evidencia_4      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name4;
          $this->evidencia_4_scfile_name = substr($this->evidencia__ul_name4, 12);
          $this->evidencia_4_scfile_type = $this->evidencia__ul_type4;
      }
      if (isset($this->evidencia_4))
      {
          $GLOBALS['evidencia_4']      = $this->evidencia_4;
          $GLOBALS['evidencia_4_scfile_name'] = $this->evidencia_4_scfile_name;
          $GLOBALS['evidencia_4_scfile_type'] = $this->evidencia_4_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name5']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name5'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name5]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name5'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name5];
          }
          $this->evidencia_5      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name5'];
          $this->evidencia_5_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name5'], 12);
          $this->evidencia_5_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type5'];
      }
      elseif (isset($this->evidencia__ul_name5) && '' != $this->evidencia__ul_name5)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name5]))
          {
              $this->evidencia__ul_name5 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name5];
          }
          $this->evidencia_5      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name5;
          $this->evidencia_5_scfile_name = substr($this->evidencia__ul_name5, 12);
          $this->evidencia_5_scfile_type = $this->evidencia__ul_type5;
      }
      if (isset($this->evidencia_5))
      {
          $GLOBALS['evidencia_5']      = $this->evidencia_5;
          $GLOBALS['evidencia_5_scfile_name'] = $this->evidencia_5_scfile_name;
          $GLOBALS['evidencia_5_scfile_type'] = $this->evidencia_5_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name6']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name6'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name6]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name6'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name6];
          }
          $this->evidencia_6      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name6'];
          $this->evidencia_6_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name6'], 12);
          $this->evidencia_6_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type6'];
      }
      elseif (isset($this->evidencia__ul_name6) && '' != $this->evidencia__ul_name6)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name6]))
          {
              $this->evidencia__ul_name6 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name6];
          }
          $this->evidencia_6      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name6;
          $this->evidencia_6_scfile_name = substr($this->evidencia__ul_name6, 12);
          $this->evidencia_6_scfile_type = $this->evidencia__ul_type6;
      }
      if (isset($this->evidencia_6))
      {
          $GLOBALS['evidencia_6']      = $this->evidencia_6;
          $GLOBALS['evidencia_6_scfile_name'] = $this->evidencia_6_scfile_name;
          $GLOBALS['evidencia_6_scfile_type'] = $this->evidencia_6_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name7']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name7'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name7]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name7'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name7];
          }
          $this->evidencia_7      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name7'];
          $this->evidencia_7_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name7'], 12);
          $this->evidencia_7_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type7'];
      }
      elseif (isset($this->evidencia__ul_name7) && '' != $this->evidencia__ul_name7)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name7]))
          {
              $this->evidencia__ul_name7 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name7];
          }
          $this->evidencia_7      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name7;
          $this->evidencia_7_scfile_name = substr($this->evidencia__ul_name7, 12);
          $this->evidencia_7_scfile_type = $this->evidencia__ul_type7;
      }
      if (isset($this->evidencia_7))
      {
          $GLOBALS['evidencia_7']      = $this->evidencia_7;
          $GLOBALS['evidencia_7_scfile_name'] = $this->evidencia_7_scfile_name;
          $GLOBALS['evidencia_7_scfile_type'] = $this->evidencia_7_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name8']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name8'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name8]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name8'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name8];
          }
          $this->evidencia_8      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name8'];
          $this->evidencia_8_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name8'], 12);
          $this->evidencia_8_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type8'];
      }
      elseif (isset($this->evidencia__ul_name8) && '' != $this->evidencia__ul_name8)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name8]))
          {
              $this->evidencia__ul_name8 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name8];
          }
          $this->evidencia_8      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name8;
          $this->evidencia_8_scfile_name = substr($this->evidencia__ul_name8, 12);
          $this->evidencia_8_scfile_type = $this->evidencia__ul_type8;
      }
      if (isset($this->evidencia_8))
      {
          $GLOBALS['evidencia_8']      = $this->evidencia_8;
          $GLOBALS['evidencia_8_scfile_name'] = $this->evidencia_8_scfile_name;
          $GLOBALS['evidencia_8_scfile_type'] = $this->evidencia_8_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name9']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name9'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name9]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name9'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name9];
          }
          $this->evidencia_9      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name9'];
          $this->evidencia_9_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name9'], 12);
          $this->evidencia_9_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type9'];
      }
      elseif (isset($this->evidencia__ul_name9) && '' != $this->evidencia__ul_name9)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name9]))
          {
              $this->evidencia__ul_name9 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name9];
          }
          $this->evidencia_9      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name9;
          $this->evidencia_9_scfile_name = substr($this->evidencia__ul_name9, 12);
          $this->evidencia_9_scfile_type = $this->evidencia__ul_type9;
      }
      if (isset($this->evidencia_9))
      {
          $GLOBALS['evidencia_9']      = $this->evidencia_9;
          $GLOBALS['evidencia_9_scfile_name'] = $this->evidencia_9_scfile_name;
          $GLOBALS['evidencia_9_scfile_type'] = $this->evidencia_9_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name10']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name10'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name10]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name10'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name10];
          }
          $this->evidencia_10      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name10'];
          $this->evidencia_10_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name10'], 12);
          $this->evidencia_10_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type10'];
      }
      elseif (isset($this->evidencia__ul_name10) && '' != $this->evidencia__ul_name10)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name10]))
          {
              $this->evidencia__ul_name10 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name10];
          }
          $this->evidencia_10      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name10;
          $this->evidencia_10_scfile_name = substr($this->evidencia__ul_name10, 12);
          $this->evidencia_10_scfile_type = $this->evidencia__ul_type10;
      }
      if (isset($this->evidencia_10))
      {
          $GLOBALS['evidencia_10']      = $this->evidencia_10;
          $GLOBALS['evidencia_10_scfile_name'] = $this->evidencia_10_scfile_name;
          $GLOBALS['evidencia_10_scfile_type'] = $this->evidencia_10_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name11']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name11'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name11]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name11'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name11];
          }
          $this->evidencia_11      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name11'];
          $this->evidencia_11_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name11'], 12);
          $this->evidencia_11_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type11'];
      }
      elseif (isset($this->evidencia__ul_name11) && '' != $this->evidencia__ul_name11)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name11]))
          {
              $this->evidencia__ul_name11 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name11];
          }
          $this->evidencia_11      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name11;
          $this->evidencia_11_scfile_name = substr($this->evidencia__ul_name11, 12);
          $this->evidencia_11_scfile_type = $this->evidencia__ul_type11;
      }
      if (isset($this->evidencia_11))
      {
          $GLOBALS['evidencia_11']      = $this->evidencia_11;
          $GLOBALS['evidencia_11_scfile_name'] = $this->evidencia_11_scfile_name;
          $GLOBALS['evidencia_11_scfile_type'] = $this->evidencia_11_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name12']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name12'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name12]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name12'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name12];
          }
          $this->evidencia_12      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name12'];
          $this->evidencia_12_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name12'], 12);
          $this->evidencia_12_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type12'];
      }
      elseif (isset($this->evidencia__ul_name12) && '' != $this->evidencia__ul_name12)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name12]))
          {
              $this->evidencia__ul_name12 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name12];
          }
          $this->evidencia_12      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name12;
          $this->evidencia_12_scfile_name = substr($this->evidencia__ul_name12, 12);
          $this->evidencia_12_scfile_type = $this->evidencia__ul_type12;
      }
      if (isset($this->evidencia_12))
      {
          $GLOBALS['evidencia_12']      = $this->evidencia_12;
          $GLOBALS['evidencia_12_scfile_name'] = $this->evidencia_12_scfile_name;
          $GLOBALS['evidencia_12_scfile_type'] = $this->evidencia_12_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name13']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name13'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name13]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name13'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name13];
          }
          $this->evidencia_13      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name13'];
          $this->evidencia_13_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name13'], 12);
          $this->evidencia_13_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type13'];
      }
      elseif (isset($this->evidencia__ul_name13) && '' != $this->evidencia__ul_name13)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name13]))
          {
              $this->evidencia__ul_name13 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name13];
          }
          $this->evidencia_13      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name13;
          $this->evidencia_13_scfile_name = substr($this->evidencia__ul_name13, 12);
          $this->evidencia_13_scfile_type = $this->evidencia__ul_type13;
      }
      if (isset($this->evidencia_13))
      {
          $GLOBALS['evidencia_13']      = $this->evidencia_13;
          $GLOBALS['evidencia_13_scfile_name'] = $this->evidencia_13_scfile_name;
          $GLOBALS['evidencia_13_scfile_type'] = $this->evidencia_13_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name14']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name14'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name14]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name14'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name14];
          }
          $this->evidencia_14      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name14'];
          $this->evidencia_14_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name14'], 12);
          $this->evidencia_14_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type14'];
      }
      elseif (isset($this->evidencia__ul_name14) && '' != $this->evidencia__ul_name14)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name14]))
          {
              $this->evidencia__ul_name14 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name14];
          }
          $this->evidencia_14      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name14;
          $this->evidencia_14_scfile_name = substr($this->evidencia__ul_name14, 12);
          $this->evidencia_14_scfile_type = $this->evidencia__ul_type14;
      }
      if (isset($this->evidencia_14))
      {
          $GLOBALS['evidencia_14']      = $this->evidencia_14;
          $GLOBALS['evidencia_14_scfile_name'] = $this->evidencia_14_scfile_name;
          $GLOBALS['evidencia_14_scfile_type'] = $this->evidencia_14_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name15']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name15'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name15]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name15'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name15];
          }
          $this->evidencia_15      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name15'];
          $this->evidencia_15_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name15'], 12);
          $this->evidencia_15_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type15'];
      }
      elseif (isset($this->evidencia__ul_name15) && '' != $this->evidencia__ul_name15)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name15]))
          {
              $this->evidencia__ul_name15 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name15];
          }
          $this->evidencia_15      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name15;
          $this->evidencia_15_scfile_name = substr($this->evidencia__ul_name15, 12);
          $this->evidencia_15_scfile_type = $this->evidencia__ul_type15;
      }
      if (isset($this->evidencia_15))
      {
          $GLOBALS['evidencia_15']      = $this->evidencia_15;
          $GLOBALS['evidencia_15_scfile_name'] = $this->evidencia_15_scfile_name;
          $GLOBALS['evidencia_15_scfile_type'] = $this->evidencia_15_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name16']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name16'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name16]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name16'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name16];
          }
          $this->evidencia_16      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name16'];
          $this->evidencia_16_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name16'], 12);
          $this->evidencia_16_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type16'];
      }
      elseif (isset($this->evidencia__ul_name16) && '' != $this->evidencia__ul_name16)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name16]))
          {
              $this->evidencia__ul_name16 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name16];
          }
          $this->evidencia_16      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name16;
          $this->evidencia_16_scfile_name = substr($this->evidencia__ul_name16, 12);
          $this->evidencia_16_scfile_type = $this->evidencia__ul_type16;
      }
      if (isset($this->evidencia_16))
      {
          $GLOBALS['evidencia_16']      = $this->evidencia_16;
          $GLOBALS['evidencia_16_scfile_name'] = $this->evidencia_16_scfile_name;
          $GLOBALS['evidencia_16_scfile_type'] = $this->evidencia_16_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name17']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name17'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name17]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name17'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name17];
          }
          $this->evidencia_17      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name17'];
          $this->evidencia_17_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name17'], 12);
          $this->evidencia_17_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type17'];
      }
      elseif (isset($this->evidencia__ul_name17) && '' != $this->evidencia__ul_name17)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name17]))
          {
              $this->evidencia__ul_name17 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name17];
          }
          $this->evidencia_17      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name17;
          $this->evidencia_17_scfile_name = substr($this->evidencia__ul_name17, 12);
          $this->evidencia_17_scfile_type = $this->evidencia__ul_type17;
      }
      if (isset($this->evidencia_17))
      {
          $GLOBALS['evidencia_17']      = $this->evidencia_17;
          $GLOBALS['evidencia_17_scfile_name'] = $this->evidencia_17_scfile_name;
          $GLOBALS['evidencia_17_scfile_type'] = $this->evidencia_17_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name18']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name18'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name18]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name18'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name18];
          }
          $this->evidencia_18      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name18'];
          $this->evidencia_18_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name18'], 12);
          $this->evidencia_18_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type18'];
      }
      elseif (isset($this->evidencia__ul_name18) && '' != $this->evidencia__ul_name18)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name18]))
          {
              $this->evidencia__ul_name18 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name18];
          }
          $this->evidencia_18      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name18;
          $this->evidencia_18_scfile_name = substr($this->evidencia__ul_name18, 12);
          $this->evidencia_18_scfile_type = $this->evidencia__ul_type18;
      }
      if (isset($this->evidencia_18))
      {
          $GLOBALS['evidencia_18']      = $this->evidencia_18;
          $GLOBALS['evidencia_18_scfile_name'] = $this->evidencia_18_scfile_name;
          $GLOBALS['evidencia_18_scfile_type'] = $this->evidencia_18_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name19']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name19'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name19]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name19'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name19];
          }
          $this->evidencia_19      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name19'];
          $this->evidencia_19_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name19'], 12);
          $this->evidencia_19_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type19'];
      }
      elseif (isset($this->evidencia__ul_name19) && '' != $this->evidencia__ul_name19)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name19]))
          {
              $this->evidencia__ul_name19 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name19];
          }
          $this->evidencia_19      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name19;
          $this->evidencia_19_scfile_name = substr($this->evidencia__ul_name19, 12);
          $this->evidencia_19_scfile_type = $this->evidencia__ul_type19;
      }
      if (isset($this->evidencia_19))
      {
          $GLOBALS['evidencia_19']      = $this->evidencia_19;
          $GLOBALS['evidencia_19_scfile_name'] = $this->evidencia_19_scfile_name;
          $GLOBALS['evidencia_19_scfile_type'] = $this->evidencia_19_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name20']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name20'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name20]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name20'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name20];
          }
          $this->evidencia_20      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name20'];
          $this->evidencia_20_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name20'], 12);
          $this->evidencia_20_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type20'];
      }
      elseif (isset($this->evidencia__ul_name20) && '' != $this->evidencia__ul_name20)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name20]))
          {
              $this->evidencia__ul_name20 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name20];
          }
          $this->evidencia_20      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name20;
          $this->evidencia_20_scfile_name = substr($this->evidencia__ul_name20, 12);
          $this->evidencia_20_scfile_type = $this->evidencia__ul_type20;
      }
      if (isset($this->evidencia_20))
      {
          $GLOBALS['evidencia_20']      = $this->evidencia_20;
          $GLOBALS['evidencia_20_scfile_name'] = $this->evidencia_20_scfile_name;
          $GLOBALS['evidencia_20_scfile_type'] = $this->evidencia_20_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name21']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name21'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name21]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name21'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name21];
          }
          $this->evidencia_21      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name21'];
          $this->evidencia_21_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name21'], 12);
          $this->evidencia_21_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type21'];
      }
      elseif (isset($this->evidencia__ul_name21) && '' != $this->evidencia__ul_name21)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name21]))
          {
              $this->evidencia__ul_name21 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name21];
          }
          $this->evidencia_21      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name21;
          $this->evidencia_21_scfile_name = substr($this->evidencia__ul_name21, 12);
          $this->evidencia_21_scfile_type = $this->evidencia__ul_type21;
      }
      if (isset($this->evidencia_21))
      {
          $GLOBALS['evidencia_21']      = $this->evidencia_21;
          $GLOBALS['evidencia_21_scfile_name'] = $this->evidencia_21_scfile_name;
          $GLOBALS['evidencia_21_scfile_type'] = $this->evidencia_21_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name22']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name22'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name22]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name22'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name22];
          }
          $this->evidencia_22      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name22'];
          $this->evidencia_22_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name22'], 12);
          $this->evidencia_22_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type22'];
      }
      elseif (isset($this->evidencia__ul_name22) && '' != $this->evidencia__ul_name22)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name22]))
          {
              $this->evidencia__ul_name22 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name22];
          }
          $this->evidencia_22      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name22;
          $this->evidencia_22_scfile_name = substr($this->evidencia__ul_name22, 12);
          $this->evidencia_22_scfile_type = $this->evidencia__ul_type22;
      }
      if (isset($this->evidencia_22))
      {
          $GLOBALS['evidencia_22']      = $this->evidencia_22;
          $GLOBALS['evidencia_22_scfile_name'] = $this->evidencia_22_scfile_name;
          $GLOBALS['evidencia_22_scfile_type'] = $this->evidencia_22_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name23']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name23'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name23]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name23'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name23];
          }
          $this->evidencia_23      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name23'];
          $this->evidencia_23_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name23'], 12);
          $this->evidencia_23_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type23'];
      }
      elseif (isset($this->evidencia__ul_name23) && '' != $this->evidencia__ul_name23)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name23]))
          {
              $this->evidencia__ul_name23 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name23];
          }
          $this->evidencia_23      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name23;
          $this->evidencia_23_scfile_name = substr($this->evidencia__ul_name23, 12);
          $this->evidencia_23_scfile_type = $this->evidencia__ul_type23;
      }
      if (isset($this->evidencia_23))
      {
          $GLOBALS['evidencia_23']      = $this->evidencia_23;
          $GLOBALS['evidencia_23_scfile_name'] = $this->evidencia_23_scfile_name;
          $GLOBALS['evidencia_23_scfile_type'] = $this->evidencia_23_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name24']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name24'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name24]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name24'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name24];
          }
          $this->evidencia_24      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name24'];
          $this->evidencia_24_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name24'], 12);
          $this->evidencia_24_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type24'];
      }
      elseif (isset($this->evidencia__ul_name24) && '' != $this->evidencia__ul_name24)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name24]))
          {
              $this->evidencia__ul_name24 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name24];
          }
          $this->evidencia_24      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name24;
          $this->evidencia_24_scfile_name = substr($this->evidencia__ul_name24, 12);
          $this->evidencia_24_scfile_type = $this->evidencia__ul_type24;
      }
      if (isset($this->evidencia_24))
      {
          $GLOBALS['evidencia_24']      = $this->evidencia_24;
          $GLOBALS['evidencia_24_scfile_name'] = $this->evidencia_24_scfile_name;
          $GLOBALS['evidencia_24_scfile_type'] = $this->evidencia_24_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['evidencia__ul_name25']) && '' != $this->NM_ajax_info['param']['evidencia__ul_name25'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name25]))
          {
              $this->NM_ajax_info['param']['evidencia__ul_name25'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name25];
          }
          $this->evidencia_25      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['evidencia__ul_name25'];
          $this->evidencia_25_scfile_name = substr($this->NM_ajax_info['param']['evidencia__ul_name25'], 12);
          $this->evidencia_25_scfile_type = $this->NM_ajax_info['param']['evidencia__ul_type25'];
      }
      elseif (isset($this->evidencia__ul_name25) && '' != $this->evidencia__ul_name25)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name25]))
          {
              $this->evidencia__ul_name25 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_field_ul_name'][$this->evidencia__ul_name25];
          }
          $this->evidencia_25      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->evidencia__ul_name25;
          $this->evidencia_25_scfile_name = substr($this->evidencia__ul_name25, 12);
          $this->evidencia_25_scfile_type = $this->evidencia__ul_type25;
      }
      if (isset($this->evidencia_25))
      {
          $GLOBALS['evidencia_25']      = $this->evidencia_25;
          $GLOBALS['evidencia_25_scfile_name'] = $this->evidencia_25_scfile_name;
          $GLOBALS['evidencia_25_scfile_type'] = $this->evidencia_25_scfile_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['goto']      = 'on';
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
      $this->nmgp_botoes['Terminar'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_orig'] = " where id_plan=" . $_SESSION['idplan'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_pesq'] = " where id_plan=" . $_SESSION['idplan'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_seguimiento_plan_mejora']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_seguimiento_plan_mejora'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_seguimiento_plan_mejora'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['exit'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_seguimiento_plan_mejora", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_seguimiento_plan_mejora_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_seguimiento_plan_mejora_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_seguimiento_plan_mejora/form_seguimiento_plan_mejora_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_seguimiento_plan_mejora_erro.class.php"); 
      }
      $this->Erro      = new form_seguimiento_plan_mejora_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao']))
         { 
             if ($this->id_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['Terminar'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['Terminar'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['botoes']['Terminar'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['final'];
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
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "Terminar")
          { 
              $this->sc_btn_Terminar();
          } 
          $this->NM_close_db(); 
          exit;
      } 
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- porc_representa_
      $this->field_config['porc_representa_']               = array();
      $this->field_config['porc_representa_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['porc_representa_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['porc_representa_']['symbol_dec'] = '';
      $this->field_config['porc_representa_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['porc_representa_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_
      $this->field_config['id_']               = array();
      $this->field_config['id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_']['symbol_dec'] = '';
      $this->field_config['id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_plan_
      $this->field_config['id_plan_']               = array();
      $this->field_config['id_plan_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_plan_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_plan_']['symbol_dec'] = '';
      $this->field_config['id_plan_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_plan_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- fecha_
      $this->field_config['fecha_']                 = array();
      $this->field_config['fecha_']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['fecha_']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['fecha_']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'fecha_');
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['Gera_log_access'] = false;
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_max_reg'] = $this->nmgp_max_line;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opc_edit'] = true;  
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
         form_seguimiento_plan_mejora_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         form_seguimiento_plan_mejora_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
         if (isset($this->porc_representa_)) { $this->nm_limpa_alfa($this->porc_representa_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_form'][$sc_seq_vert];
             $this->id_plan_ = $this->nmgp_dados_form['id_plan_']; 
             $this->fecha_ = $this->nmgp_dados_form['fecha_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora']) || !is_array($this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora'][] = $this->Campos_Mens_erro;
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_atualiz'] == "ok")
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
         form_seguimiento_plan_mejora_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
          if ('validate_descripcion_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descripcion_');
          }
          if ('validate_porc_representa_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'porc_representa_');
          }
          if ('validate_evidencia_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'evidencia_');
          }
          if ('validate_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_');
          }
          form_seguimiento_plan_mejora_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->descripcion_ = $GLOBALS["descripcion_" . $sc_seq_vert]; 
         $this->porc_representa_ = $GLOBALS["porc_representa_" . $sc_seq_vert]; 
         $this->evidencia_ = $GLOBALS["evidencia_" . $sc_seq_vert]; 
         $this->evidencia__scfile_type = $GLOBALS["evidencia_"  . $sc_seq_vert . "_scfile_type"]; 
         $this->evidencia__scfile_name = $GLOBALS["evidencia_"  . $sc_seq_vert . "_scfile_name"]; 
         $this->evidencia__limpa = $GLOBALS["evidencia__limpa" . $sc_seq_vert]; 
         $this->evidencia__salva = $GLOBALS["evidencia_"  . $sc_seq_vert . "_salva"]; 
         $this->id_ = $GLOBALS["id_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_form'][$sc_seq_vert];
             $this->id_plan_ = $this->nmgp_dados_form['id_plan_']; 
             $this->fecha_ = $this->nmgp_dados_form['fecha_']; 
         }
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
         if (isset($this->porc_representa_)) { $this->nm_limpa_alfa($this->porc_representa_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_disabled'] = array();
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
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['descripcion_'] =  $this->descripcion_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['porc_representa_'] =  $this->porc_representa_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia_'] =  $this->evidencia_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia__limpa'] =  $this->evidencia__limpa; 
             $sTmpExtension = pathinfo($this->evidencia_, PATHINFO_EXTENSION);
             $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
             $sTmpFile      = 'sc_evidencia__' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
             if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames']))
             {
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'] = array();
             }
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'][$sTmpFile] = $this->evidencia_;
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia__download_filename'] = $sTmpFile;
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['id_plan_'] =  $this->id_plan_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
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
          form_seguimiento_plan_mejora_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_seguimiento_plan_mejora);
          $this->NM_ajax_info['fldList']['id_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_']);
          $this->NM_close_db();
          form_seguimiento_plan_mejora_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_seguimiento_plan_mejora_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'off';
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_seguimiento_plan_mejora', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_seguimiento_plan_mejora', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_seguimiento_plan_mejora', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_seguimiento_plan_mejora_pack_ajax_response();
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
   function sc_btn_Terminar() 
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;
 
     ob_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
 <head>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "./";
      nm_limpa_numero($this->porc_representa_, $this->field_config['porc_representa_']['symbol_grp']) ; 
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      $_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'on';
if (!isset($this->sc_temp_idplan)) {$this->sc_temp_idplan = (isset($_SESSION['idplan'])) ? $_SESSION['idplan'] : "";}
  
      $nm_select = "SELECT sum(porc_representa) FROM seguimiento_plan_mejora WHERE id_plan = $this->sc_temp_idplan"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->verifica2x = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->verifica2x[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->verifica2x = false;
          $this->verifica2x_erro = $this->Db->ErrorMsg();
      } 
;

$ver2=$this->verifica2x[0][0];


if ($ver2 < 100){
	
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "La actividad del plan aun no ha sido terminada en un 100%";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_seguimiento_plan_mejora' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "La actividad del plan aun no ha sido terminada en un 100%";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_idplan)) { $_SESSION['idplan'] = $this->sc_temp_idplan;}
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_Terminar();
    return;
}
}else if ($ver2 == 100){
	

	$today=date('Y-m-d');
	
     $nm_select ="update plan_mejora set terminado=1, fecha_cierre_real = '$today' where id=$this->sc_temp_idplan"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_seguimiento_plan_mejora_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	 
      $nm_select = "SELECT count(id) FROM seguimiento_plan_mejora where id_plan=$this->sc_temp_idplan"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->contar = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->contar[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->contar = false;
          $this->contar_erro = $this->Db->ErrorMsg();
      } 
;
	$cont=$this->contar[0][0];
	$div=100/$cont;
	
	 if (isset($this->sc_temp_idplan)) { $_SESSION['idplan'] = $this->sc_temp_idplan;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_autoevaluacion_1111') . "/", $this->nm_location, "","_self", '', 440, 630);
 };


}
if (isset($this->sc_temp_idplan)) { $_SESSION['idplan'] = $this->sc_temp_idplan;}
$_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'off'; 
       $this->SC_exit_Terminar(); 
   }
   function SC_exit_Terminar() 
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
      <input type=hidden name="id_" value="<?php echo $this->form_encode_input($this->id_) ?>"/>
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
           case 'descripcion_':
               return "Descripcion";
               break;
           case 'porc_representa_':
               return "Porcentaje";
               break;
           case 'evidencia_':
               return "Evidencia";
               break;
           case 'id_':
               return "Id";
               break;
           case 'id_plan_':
               return "Id Plan";
               break;
           case 'fecha_':
               return "Fecha";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora']) || !is_array($this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora']))
              {
                  $this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_seguimiento_plan_mejora'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'descripcion_' == $filtro)
        $this->ValidateField_descripcion_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'porc_representa_' == $filtro)
        $this->ValidateField_porc_representa_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'evidencia_' == $filtro)
        $this->ValidateField_evidencia_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_' == $filtro)
        $this->ValidateField_id_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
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

    function ValidateField_descripcion_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->descripcion_) > 32767) 
          { 
              $Campos_Crit .= "Descripcion " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['descripcion_']))
              {
                  $Campos_Erros['descripcion_'] = array();
              }
              $Campos_Erros['descripcion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['descripcion_']) || !is_array($this->NM_ajax_info['errList']['descripcion_']))
              {
                  $this->NM_ajax_info['errList']['descripcion_'] = array();
              }
              $this->NM_ajax_info['errList']['descripcion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_descripcion_

    function ValidateField_porc_representa_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->porc_representa_ == "")  
      { 
          $this->porc_representa_ = 0;
          $this->sc_force_zero[] = 'porc_representa_';
      } 
      nm_limpa_numero($this->porc_representa_, $this->field_config['porc_representa_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->porc_representa_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->porc_representa_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Porcentaje: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['porc_representa_']))
                  {
                      $Campos_Erros['porc_representa_'] = array();
                  }
                  $Campos_Erros['porc_representa_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['porc_representa_']) || !is_array($this->NM_ajax_info['errList']['porc_representa_']))
                  {
                      $this->NM_ajax_info['errList']['porc_representa_'] = array();
                  }
                  $this->NM_ajax_info['errList']['porc_representa_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->porc_representa_, 11, 0, 0, 100, "N") == false)  
              { 
                  $Campos_Crit .= "Porcentaje; " ; 
                  if (!isset($Campos_Erros['porc_representa_']))
                  {
                      $Campos_Erros['porc_representa_'] = array();
                  }
                  $Campos_Erros['porc_representa_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['porc_representa_']) || !is_array($this->NM_ajax_info['errList']['porc_representa_']))
                  {
                      $this->NM_ajax_info['errList']['porc_representa_'] = array();
                  }
                  $this->NM_ajax_info['errList']['porc_representa_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_porc_representa_

    function ValidateField_evidencia_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->evidencia_;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'form_seguimiento_plan_mejora_doc_name.php';
            }
            $this->evidencia_ = sc_upload_unprotect_chars($this->evidencia_);
            $this->evidencia__scfile_name = sc_upload_unprotect_chars($this->evidencia__scfile_name);
            if ("" != $this->evidencia_ && "S" != $this->evidencia__limpa && !$teste_validade->ArqExtensao($this->evidencia_, array()))
            {
                $Campos_Crit .= "Evidencia: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['evidencia_']))
                {
                    $Campos_Erros['evidencia_'] = array();
                }
                $Campos_Erros['evidencia_'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['evidencia_']) || !is_array($this->NM_ajax_info['errList']['evidencia_']))
                {
                    $this->NM_ajax_info['errList']['evidencia_'] = array();
                }
                $this->NM_ajax_info['errList']['evidencia_'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
    } // ValidateField_evidencia_

    function ValidateField_id_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_ == "")  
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
    } // ValidateField_id_
//
//--------------------------------------------------------------------------------------
   function upload_img_doc(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros) 
   {
     global $nm_browser;
     if (!empty($Campos_Crit) || !empty($Campos_Falta))
     {
          return;
     }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->evidencia_ == "none") 
          { 
              $this->evidencia_ = ""; 
          } 
          if ($this->evidencia_ != "") 
          { 
              if (is_file($this->evidencia_))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_evidencia_ = $this->evidencia_;
                  } 
                  else 
                  { 
                      $arq_evidencia_ = fopen($this->evidencia_, "r") ; 
                      $reg_evidencia_ = fread($arq_evidencia_, filesize($this->evidencia_)) ; 
                      fclose($arq_evidencia_) ;  
                  } 
                  $this->evidencia_ =  trim($this->evidencia__scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (nm_mkdir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->evidencia__scfile_name, $dir_doc, "evidencia_");
                      if (trim($this->evidencia__scfile_name) != $_test_file)
                      {
                          $this->evidencia__scfile_name = $_test_file;
                          $this->evidencia_ = $_test_file;
                      }
                      $arq_evidencia_ = fopen($dir_doc . trim($this->evidencia__scfile_name), "w") ; 
                      fwrite($arq_evidencia_, $reg_evidencia_) ;  
                      fclose($arq_evidencia_) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Evidencia: " . $this->Ini->Nm_lang['lang_errm_ivdr']; 
                      if (!isset($Campos_Erros['evidencia_']))
                      {
                          $Campos_Erros['evidencia_'] = array();
                      }
                      $Campos_Erros['evidencia_'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                      if (!isset($this->NM_ajax_info['errList']['evidencia_']) || !is_array($this->NM_ajax_info['errList']['evidencia_']))
                      {
                          $this->NM_ajax_info['errList']['evidencia_'] = array();
                      }
                      $this->NM_ajax_info['errList']['evidencia_'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "Evidencia " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->evidencia_ = "";
                  if (!isset($Campos_Erros['evidencia_']))
                  {
                      $Campos_Erros['evidencia_'] = array();
                  }
                  $Campos_Erros['evidencia_'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['evidencia_']) || !is_array($this->NM_ajax_info['errList']['evidencia_']))
                  {
                      $this->NM_ajax_info['errList']['evidencia_'] = array();
                  }
                  $this->NM_ajax_info['errList']['evidencia_'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->evidencia__salva) && $this->evidencia__limpa != "S")
          {
              $this->evidencia_ = $this->evidencia__salva;
          }
      } 
      elseif (!empty($this->evidencia__salva) && $this->evidencia__limpa != "S")
      {
          $this->evidencia_ = $this->evidencia__salva;
      }
   }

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
    $this->nmgp_dados_form['descripcion_'] = $this->descripcion_;
    $this->nmgp_dados_form['porc_representa_'] = $this->porc_representa_;
    $this->nmgp_dados_form['evidencia_'] = $this->evidencia_;
    $this->nmgp_dados_form['evidencia__limpa'] = $this->evidencia__limpa;
    $this->nmgp_dados_form['id_'] = $this->id_;
    $this->nmgp_dados_form['id_plan_'] = $this->id_plan_;
    $this->nmgp_dados_form['fecha_'] = (strlen(trim($this->fecha_)) > 19) ? str_replace(".", ":", $this->fecha_) : trim($this->fecha_);
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->porc_representa_, $this->field_config['porc_representa_']['symbol_grp']) ; 
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      nm_limpa_numero($this->id_plan_, $this->field_config['id_plan_']['symbol_grp']) ; 
      nm_limpa_data($this->fecha_, $this->field_config['fecha_']['date_sep']) ; 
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
      if ($Nome_Campo == "porc_representa_")
      {
          nm_limpa_numero($this->porc_representa_, $this->field_config['porc_representa_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_")
      {
          nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_plan_")
      {
          nm_limpa_numero($this->id_plan_, $this->field_config['id_plan_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->porc_representa_ || (!empty($format_fields) && isset($format_fields['porc_representa_'])))
      {
          nmgp_Form_Num_Val($this->porc_representa_, $this->field_config['porc_representa_']['symbol_grp'], $this->field_config['porc_representa_']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['porc_representa_']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_ || (!empty($format_fields) && isset($format_fields['id_'])))
      {
          nmgp_Form_Num_Val($this->id_, $this->field_config['id_']['symbol_grp'], $this->field_config['id_']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_']['symbol_fmt']) ; 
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
              $this->NM_ajax_info['fldList']['id_']['keyVal'] = form_seguimiento_plan_mejora_pack_protect_string($this->nmgp_dados_form['id_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_seguimiento_plan_mejora[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['descripcion_']) && $this->NM_ajax_changed['descripcion_'])
                  {
                      $this->form_vert_form_seguimiento_plan_mejora[$this->nmgp_refresh_row]['descripcion_'] = $this->descripcion_;
                  }
                  if (isset($this->NM_ajax_changed['porc_representa_']) && $this->NM_ajax_changed['porc_representa_'])
                  {
                      $this->form_vert_form_seguimiento_plan_mejora[$this->nmgp_refresh_row]['porc_representa_'] = $this->porc_representa_;
                  }
                  if (isset($this->NM_ajax_changed['evidencia_']) && $this->NM_ajax_changed['evidencia_'])
                  {
                      $this->form_vert_form_seguimiento_plan_mejora[$this->nmgp_refresh_row]['evidencia_'] = $this->evidencia_;
                  }
                  if (isset($this->NM_ajax_changed['id_']) && $this->NM_ajax_changed['id_'])
                  {
                      $this->form_vert_form_seguimiento_plan_mejora[$this->nmgp_refresh_row]['id_'] = $this->id_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_seguimiento_plan_mejora[$this->nmgp_refresh_row]['descripcion_'] = $this->descripcion_;
              $this->form_vert_form_seguimiento_plan_mejora[$this->nmgp_refresh_row]['evidencia_'] = $this->evidencia_;
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_seguimiento_plan_mejora);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_seguimiento_plan_mejora as $sc_seq_vert => $aRecData)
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descripcion_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['descripcion_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['descripcion_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($this->form_encode_input($sTmpValue)),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("porc_representa_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['porc_representa_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['porc_representa_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("evidencia_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['evidencia_']);
                  $aLookup = array();
   $guarda_evidencia_ = $this->evidencia_;
   $this->evidencia_  = $aRecData['evidencia_'];
              $sTmpExtension = pathinfo($this->evidencia_, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_evidencia__' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'][$sTmpFile] = $this->evidencia_;
              $tmp_file_evidencia_ = trim($this->evidencia_);
              $tmp_icon_evidencia_ = '';
              if ('' != $tmp_file_evidencia_)
              {
                  $tmp_icon_evidencia_ = $this->gera_icone($tmp_file_evidencia_);
              }
   $this->evidencia_  = $guarda_evidencia_;
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['evidencia_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'documento',
                       'valList' => array($sTmpValue),
                       'docLink' => "<a href=\"javascript:nm_mostra_doc('0', '" . str_replace("'", "\'", substr($sTmpFile, 3)) . "', 'form_seguimiento_plan_mejora')\">" . $aRecData['evidencia_'] . "</a>",
                       'docIcon' => $tmp_icon_evidencia_,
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['upload_dir'][$fieldName][] = $newName;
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
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'on';
if (!isset($this->sc_temp_idplan)) {$this->sc_temp_idplan = (isset($_SESSION['idplan'])) ? $_SESSION['idplan'] : "";}
  
      $nm_select = "SELECT terminado FROM plan_mejora WHERE id_plan = $this->sc_temp_idplan"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->verifica3x = array();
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
                      $this->verifica3x[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->verifica3x = false;
          $this->verifica3x_erro = $this->Db->ErrorMsg();
      } 
;

$terminado3x=$this->verifica3x[0][0];

if ($terminado3x==1){

	$this->NM_ajax_info['buttonDisplay']['Terminar'] = $this->nmgp_botoes["Terminar"] = "off";;
	$_SESSION['scriptcase']['sc_apl_conf']['grid_seguimiento_plan_mejora']['insert'] = 'off';


}else{

	$this->NM_ajax_info['buttonDisplay']['Terminar'] = $this->nmgp_botoes["Terminar"] = "on";;
	$_SESSION['scriptcase']['sc_apl_conf']['grid_seguimiento_plan_mejora']['insert'] = 'on';
}
if (isset($this->sc_temp_idplan)) { $_SESSION['idplan'] = $this->sc_temp_idplan;}
$_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'off'; 
      }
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
      $_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_porc_representa_ = $this->porc_representa_;
}
if (!isset($this->sc_temp_idplan)) {$this->sc_temp_idplan = (isset($_SESSION['idplan'])) ? $_SESSION['idplan'] : "";}
  
      $nm_select = "SELECT sum(porc_representa) FROM seguimiento_plan_mejora WHERE id_plan = $this->sc_temp_idplan"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->verifica = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->verifica[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->verifica = false;
          $this->verifica_erro = $this->Db->ErrorMsg();
      } 
;

$ver=$this->verifica[0][0]+$this->porc_representa_ ;

if ($ver>100){
	
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El procentaje ingresado es errado, el avance total no puede ser mayor a 100%";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_seguimiento_plan_mejora' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El procentaje ingresado es errado, el avance total no puede ser mayor a 100%";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_idplan)) { $_SESSION['idplan'] = $this->sc_temp_idplan;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'off';
        form_seguimiento_plan_mejora_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if (isset($this->sc_temp_idplan)) { $_SESSION['idplan'] = $this->sc_temp_idplan;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_porc_representa_ != $this->porc_representa_ || (isset($bFlagRead_porc_representa_) && $bFlagRead_porc_representa_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['porc_representa_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['porc_representa_' . $this->nmgp_refresh_row]['valList'] = array($this->porc_representa_);
        $this->NM_ajax_changed['porc_representa_'] = true;
    }
}
$_SESSION['scriptcase']['form_seguimiento_plan_mejora']['contr_erro'] = 'off'; 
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
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['descripcion_'] == $this->descripcion_ &&
              $this->nmgp_dados_select['porc_representa_'] == $this->porc_representa_ &&
              $this->nmgp_dados_select['evidencia_'] == $this->evidencia_ &&
              $this->nmgp_dados_select['id_'] == $this->id_)
          {
              $SC_ex_update = false; 
              $SC_ex_upd_or = false; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['descripcion_'] = $this->descripcion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['porc_representa_'] = $this->porc_representa_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['evidencia_'] = $this->evidencia_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
      if ('incluir' == $this->nmgp_opcao && empty($this->id_plan_)) {$this->id_plan_ = "" . $_SESSION['idplan'] . ""; $this->sc_force_zero[] = "id_plan_";}  
      $NM_val_form['descripcion_'] = $this->descripcion_;
      $NM_val_form['porc_representa_'] = $this->porc_representa_;
      $NM_val_form['evidencia_'] = $this->evidencia_;
      $NM_val_form['id_'] = $this->id_;
      $NM_val_form['id_plan_'] = $this->id_plan_;
      $NM_val_form['fecha_'] = $this->fecha_;
      if ($this->id_ == "")  
      { 
          $this->id_ = 0;
      } 
      if ($this->id_plan_ == "")  
      { 
          $this->id_plan_ = 0;
          $this->sc_force_zero[] = 'id_plan_';
      } 
      if ($this->porc_representa_ == "")  
      { 
          $this->porc_representa_ = 0;
          $this->sc_force_zero[] = 'porc_representa_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->descripcion__before_qstr = $this->descripcion_;
          $this->descripcion_ = substr($this->Db->qstr($this->descripcion_), 1, -1); 
          if ($this->descripcion_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->descripcion_ = "null"; 
              $NM_val_null[] = "descripcion_";
          } 
          if ($this->fecha_ == "")  
          { 
              $this->fecha_ = "null"; 
              $NM_val_null[] = "fecha_";
          } 
          $this->evidencia__original_filename = $this->evidencia_; 
          $this->evidencia__before_qstr = $this->evidencia_;
          $this->evidencia_ = substr($this->Db->qstr($this->evidencia_), 1, -1); 
          if ($this->evidencia_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->evidencia_ = "null"; 
              $NM_val_null[] = "evidencia_";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key'] as $sFKName => $sFKValue)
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
                 form_seguimiento_plan_mejora_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_', porc_representa = $this->porc_representa_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_', porc_representa = $this->porc_representa_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_', porc_representa = $this->porc_representa_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_', porc_representa = $this->porc_representa_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_', porc_representa = $this->porc_representa_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_', porc_representa = $this->porc_representa_";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_', porc_representa = $this->porc_representa_";  
              } 
              if (isset($NM_val_form['id_plan_']) && $NM_val_form['id_plan_'] != $this->nmgp_dados_select['id_plan_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " id_plan = $this->id_plan_"; 
                  $comando_oracle        .= " id_plan = $this->id_plan_"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['fecha_']) && $NM_val_form['fecha_'] != $this->nmgp_dados_select['fecha_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  { 
                      $comando        .= " fecha = #$this->fecha_#"; 
                  } 
                  else 
                  { 
                      $comando        .= " fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ""; 
                  } 
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  { 
                      $comando_oracle        .= " fecha = EXTEND('" . $this->fecha_ . "', YEAR TO DAY)"; 
                  } 
                  else
                  { 
                      $comando_oracle        .= " fecha = " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ""; 
                  } 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              $aDoNotUpdate = array();
              $temp_cmd_sql = "";
              if ($this->evidencia__limpa == "S") 
              { 
                  if ($this->evidencia_ != "null") 
                  { 
                      $this->evidencia_ = ''; 
                  } 
                  if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                  { 
                      $temp_cmd_sql .= ", evidencia = '" . $this->evidencia_ . "'"; 
                      $comando_oracle .= ", evidencia = '" . $this->evidencia_ . "'"; 
                  } 
                  else 
                  { 
                     $temp_cmd_sql .= " evidencia = '" . $this->evidencia_ . "'"; 
                     $comando_oracle .= " evidencia = '" . $this->evidencia_ . "'"; 
                     $SC_ex_upd_or = true; 
                     $SC_ex_update = true; 
                  } 
                  $this->evidencia_ = "";
              } 
              else 
              { 
                  if ($this->evidencia_ != "none" && $this->evidencia_ != "") 
                  { 
                      $NM_conteudo =  $this->evidencia_;
                      if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                      { 
                          $temp_cmd_sql .= ", evidencia = '$NM_conteudo'" ; 
                          $comando_oracle .= ", evidencia = '$NM_conteudo'" ; 
                      } 
                      else 
                      { 
                          $temp_cmd_sql .= " evidencia = '$NM_conteudo'" ; 
                          $comando_oracle .= " evidencia = '$NM_conteudo'" ; 
                          $SC_ex_upd_or = true; 
                          $SC_ex_update = true; 
                      } 
                  } 
                  else
                  {
                      $aDoNotUpdate[] = "evidencia_";
                  }
              } 
              if (!empty($temp_cmd_sql)) 
              { 
                  $comando .= $temp_cmd_sql;
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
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
                                  form_seguimiento_plan_mejora_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              if ($this->evidencia__limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['evidencia__salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          $this->descripcion_ = $this->descripcion__before_qstr;
          $this->evidencia_ = $this->evidencia__before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['db_changed'] = true;

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_'])) { $this->id_ = $NM_val_form['id_']; }
              elseif (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['descripcion_'])) { $this->descripcion_ = $NM_val_form['descripcion_']; }
              elseif (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
              if     (isset($NM_val_form) && isset($NM_val_form['porc_representa_'])) { $this->porc_representa_ = $NM_val_form['porc_representa_']; }
              elseif (isset($this->porc_representa_)) { $this->nm_limpa_alfa($this->porc_representa_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('descripcion_', 'porc_representa_', 'evidencia_', 'id_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['descripcion_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['porc_representa_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['evidencia_' . $this->nmgp_refresh_row] = 'on';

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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id, ";
          } 
              $this->fecha_ =  date('Y') . "-" . date('m')  . "-" . date('d');
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if ($bInsertOk)
          { 
              $dir_file = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->evidencia__scfile_name, $dir_file, "evidencia_");
              if (trim($this->evidencia__scfile_name) != $_test_file)
              {
                  $this->evidencia__scfile_name = $_test_file;
                  $this->evidencia_ = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_plan, descripcion, fecha, evidencia, porc_representa) VALUES ($this->id_plan_, '$this->descripcion_', #$this->fecha_#, '$this->evidencia_', $this->porc_representa_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_plan, descripcion, fecha, evidencia, porc_representa) VALUES (" . $NM_seq_auto . "$this->id_plan_, '$this->descripcion_', " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", '$this->evidencia_', $this->porc_representa_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_plan, descripcion, fecha, evidencia, porc_representa) VALUES (" . $NM_seq_auto . "$this->id_plan_, '$this->descripcion_', " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", '$this->evidencia_', $this->porc_representa_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_plan, descripcion, fecha, evidencia, porc_representa) VALUES (" . $NM_seq_auto . "$this->id_plan_, '$this->descripcion_', " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", '$this->evidencia_', $this->porc_representa_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_plan, descripcion, fecha, evidencia, porc_representa) VALUES (" . $NM_seq_auto . "$this->id_plan_, '$this->descripcion_', EXTEND('$this->fecha_', YEAR TO DAY), '$this->evidencia_', $this->porc_representa_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_plan, descripcion, fecha, evidencia, porc_representa) VALUES (" . $NM_seq_auto . "$this->id_plan_, '$this->descripcion_', " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", '$this->evidencia_', $this->porc_representa_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_plan, descripcion, fecha, evidencia, porc_representa) VALUES (" . $NM_seq_auto . "$this->id_plan_, '$this->descripcion_', " . $this->Ini->date_delim . $this->fecha_ . $this->Ini->date_delim1 . ", '$this->evidencia_', $this->porc_representa_)"; 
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
                              form_seguimiento_plan_mejora_pack_ajax_response();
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
                          form_seguimiento_plan_mejora_pack_ajax_response();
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['db_changed'] = true;

              $dir_doc = $this->Ini->path_doc . "" . $_SESSION['nit_emp'] . "/"; 
              if (nm_mkdir($dir_doc))  
              { 
                  $arq_evidencia_ = fopen($this->SC_DOC_evidencia_, "r") ; 
                  $reg_evidencia_ = fread($arq_evidencia_, filesize($this->SC_DOC_evidencia_)) ; 
                  fclose($arq_evidencia_) ;  
                  $arq_evidencia_ = fopen($dir_doc . trim($this->evidencia__scfile_name), "w") ; 
                  fwrite($arq_evidencia_, $reg_evidencia_) ;  
                  fclose($arq_evidencia_) ;  
              } 
              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['descripcion_'] = $this->descripcion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['porc_representa_'] = $this->porc_representa_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['evidencia_'] = $this->evidencia_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
              if (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
              if (isset($this->porc_representa_)) { $this->nm_limpa_alfa($this->porc_representa_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

                  $this->descripcion_    = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $this->descripcion_);
                  $tmpLabel_descripcion_ = nl2br($this->descripcion_);
                  $this->NM_ajax_info['fldList']['descripcion_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['descripcion_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->descripcion_)));
                  $this->NM_ajax_info['fldList']['descripcion_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_descripcion_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['descripcion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['descripcion_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['descripcion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['descripcion_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['porc_representa_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['porc_representa_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->porc_representa_)));
                  $this->NM_ajax_info['fldList']['porc_representa_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_porc_representa_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['porc_representa_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['porc_representa_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['porc_representa_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['porc_representa_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  if ($this->evidencia_ != "" && $this->evidencia_ != "none")   
                  { 
                      $sTmpExtension = pathinfo($this->evidencia_, PATHINFO_EXTENSION);
                      $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
                      $sTmpFile_evidencia_ = 'sc_evidencia__' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
                      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames']))
                      {
                          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'] = array();
                      }
                      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'][$sTmpFile_evidencia_] = $this->evidencia_;
                  } 
                  $tmp_file_evidencia_ = trim($this->evidencia_);
                  $tmp_icon_evidencia_ = '';
                  if ('' != $tmp_file_evidencia_)
                  {
                      $tmp_icon_evidencia_ = $this->gera_icone($tmp_file_evidencia_);
                  }
                  $this->NM_ajax_info['fldList']['evidencia_' . $this->nmgp_refresh_row]['type']    = 'documento';
                  $this->NM_ajax_info['fldList']['evidencia_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->evidencia_)));
                  $this->NM_ajax_info['fldList']['evidencia_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_evidencia_)));
                  $this->NM_ajax_info['fldList']['evidencia_' . $this->nmgp_refresh_row]['docLink'] = "<a href=\"javascript:nm_mostra_doc('0', '" . str_replace("'", "\'", $sTmpFile_evidencia_) . "', 'form_seguimiento_plan_mejora')\">" . NM_charset_to_utf8($this->evidencia_) . "</a>";
                  $this->NM_ajax_info['fldList']['evidencia_' . $this->nmgp_refresh_row]['docIcon'] = $tmp_icon_evidencia_;

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['evidencia_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['evidencia_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['evidencia_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['evidencia_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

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
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['return_edit'] = "new";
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
                          form_seguimiento_plan_mejora_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'] + 1; 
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['parms'] = "id_?#?$this->id_?@?"; 
      }
      $this->nmgp_dados_form['evidencia_'] = ""; 
      $this->evidencia__limpa = ""; 
      $this->evidencia__salva = ""; 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_ = substr($this->Db->qstr($this->id_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_seguimiento_plan_mejora']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_seguimiento_plan_mejora = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter'] . ")";
          }
      }
      $sc_where = trim("id_plan=" . $_SESSION['idplan'] . "");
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_seguimiento_plan_mejora = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'] = $qt_geral_reg_form_seguimiento_plan_mejora;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = 0; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_seguimiento_plan_mejora = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_seguimiento_plan_mejora) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] > $qt_geral_reg_form_seguimiento_plan_mejora)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = $qt_geral_reg_form_seguimiento_plan_mejora - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = ($qt_geral_reg_form_seguimiento_plan_mejora + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_I_E'] = 0; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, id_plan, descripcion, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), evidencia, porc_representa from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id, id_plan, descripcion, convert(char(23),fecha,121), evidencia, porc_representa from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, id_plan, descripcion, fecha, evidencia, porc_representa from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, id_plan, descripcion, EXTEND(fecha, YEAR TO DAY), evidencia, porc_representa from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, id_plan, descripcion, fecha, evidencia, porc_representa from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start']) ;  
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
          if ($rs->EOF && !$this->proc_fast_search && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter'])) 
          { 
              $this->nm_flag_saida_novo = "S"; 
              $this->nmgp_opcao = "novo"; 
              $this->sc_evento  = "novo"; 
              $this->nmgp_botoes['Terminar'] = "off";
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_'] = $this->id_;
              $this->id_plan_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_plan_'] = $this->id_plan_;
              $this->descripcion_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['descripcion_'] = $this->descripcion_;
              $this->fecha_ = $rs->fields[3] ; 
              $this->nmgp_dados_select['fecha_'] = $this->fecha_;
              $this->evidencia_ = $rs->fields[4] ; 
              $this->nmgp_dados_select['evidencia_'] = $this->evidencia_;
              $this->porc_representa_ = $rs->fields[5] ; 
              $this->nmgp_dados_select['porc_representa_'] = $this->porc_representa_;
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_ = (string)$this->id_; 
              $this->id_plan_ = (string)$this->id_plan_; 
              $this->porc_representa_ = (string)$this->porc_representa_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['parms'] = "id_?#?$this->id_?@?";
              } 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sub_dir'][0]  = "" . $_SESSION['nit_emp'];
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['descripcion_'] =  $this->descripcion_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['porc_representa_'] =  $this->porc_representa_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia_'] =  $this->evidencia_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia__limpa'] =  $this->evidencia__limpa; 
             $sTmpExtension = pathinfo($this->evidencia_, PATHINFO_EXTENSION);
             $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
             $sTmpFile      = 'sc_evidencia__' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
             if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames']))
             {
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'] = array();
             }
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'][$sTmpFile] = $this->evidencia_;
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia__download_filename'] = $sTmpFile;
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['id_plan_'] =  $this->id_plan_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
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
          if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
              $this->nm_proc_onload(false);
          }
          ksort ($this->form_vert_form_seguimiento_plan_mejora); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] < (($qt_geral_reg_form_seguimiento_plan_mejora + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao'] = '';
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
              $this->id_ = "";  
              $this->descripcion_ = "";  
              $this->evidencia_ = "";  
              $this->porc_representa_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['descripcion_'] =  $this->descripcion_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['porc_representa_'] =  $this->porc_representa_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia_'] =  $this->evidencia_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia__limpa'] =  $this->evidencia__limpa; 
             $sTmpExtension = pathinfo($this->evidencia_, PATHINFO_EXTENSION);
             $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
             $sTmpFile      = 'sc_evidencia__' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
             if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames']))
             {
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'] = array();
             }
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['download_filenames'][$sTmpFile] = $this->evidencia_;
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['evidencia__download_filename'] = $sTmpFile;
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['id_plan_'] =  $this->id_plan_; 
             $this->form_vert_form_seguimiento_plan_mejora[$sc_seq_vert]['fecha_'] =  $this->fecha_; 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['id_plan']['0'] =  $nmgp_dados_select['id_plan_'];
           $this->SC_log_arr['fields']['descripcion']['0'] =  $nmgp_dados_select['descripcion_'];
           $this->SC_log_arr['fields']['fecha']['0'] =  $nmgp_dados_select['fecha_'];
           $this->SC_log_arr['fields']['evidencia']['0'] =  $nmgp_dados_select['evidencia_'];
           $this->SC_log_arr['fields']['porc_representa']['0'] =  $nmgp_dados_select['porc_representa_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_plan']['1'] =  $this->id_plan_;
       $this->SC_log_arr['fields']['descripcion']['1'] =  $this->descripcion_;
       $this->SC_log_arr['fields']['fecha']['1'] =  $this->fecha_;
       $this->SC_log_arr['fields']['evidencia']['1'] =  $this->evidencia_;
       $this->SC_log_arr['fields']['porc_representa']['1'] =  $this->porc_representa_;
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

// 
 function gera_icone($doc) 
 {
    $cam_icone = "";
    $path =  $this->Ini->root . $this->Ini->path_icones . "/";
    if (is_dir($path))
    {
        $nm_icones = nm_list_icon($path); 
        $nm_tipo = strtolower(substr($doc, strrpos($doc, ".") + 1));
        $nm_tipo = str_replace(array('docx', 'xlsx'), array('doc', 'xls'), $nm_tipo);
        if (isset($nm_icones[$nm_tipo]) && !empty($nm_icones[$nm_tipo]))
        {
            $cam_icone = $this->Ini->path_icones . "/" . $nm_icones[$nm_tipo];
        }
        else
        {
            $cam_icone = $this->Ini->path_icones . "/" . $nm_icones["default"];
        }
    }
    return $cam_icone;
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_seguimiento_plan_mejora_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['table_refresh'] = true;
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['csrf_token'];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_seguimiento_plan_mejora_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "id", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "id_plan", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "descripcion", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter_form'] . " and (id_plan=" . $_SESSION['idplan'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where id_plan=" . $_SESSION['idplan'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_seguimiento_plan_mejora = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['total'] = $qt_geral_reg_form_seguimiento_plan_mejora;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_seguimiento_plan_mejora_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_seguimiento_plan_mejora_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "id_plan";$nm_numeric[] = "porc_representa";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['decimal_db'] == ".")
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['SC_sep_date1'];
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
       $nmgp_saida_form = "form_seguimiento_plan_mejora_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_seguimiento_plan_mejora_fim.php";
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
       form_seguimiento_plan_mejora_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_seguimiento_plan_mejora']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_seguimiento_plan_mejora_pack_ajax_response();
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
       form_seguimiento_plan_mejora_pack_ajax_response();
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
}
?>

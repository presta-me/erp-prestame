<?php
//
class form_atributos_etiquetas_apl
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
   var $id_atributo_;
   var $id_etiqueta_;
   var $id_etiqueta__1;
   var $descripcion_;
   var $icono_;
   var $icono__scfile_name;
   var $icono__ul_name;
   var $icono__scfile_type;
   var $icono__ul_type;
   var $icono__limpa;
   var $icono__salva;
   var $out_icono_;
   var $out1_icono_;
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
   var $form_vert_form_atributos_etiquetas = array();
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
          if (isset($this->NM_ajax_info['param']['icono_']))
          {
              $this->icono_ = $this->NM_ajax_info['param']['icono_'];
          }
          if (isset($this->NM_ajax_info['param']['icono__limpa']))
          {
              $this->icono__limpa = $this->NM_ajax_info['param']['icono__limpa'];
          }
          if (isset($this->NM_ajax_info['param']['icono__ul_name']))
          {
              $this->icono__ul_name = $this->NM_ajax_info['param']['icono__ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['icono__ul_type']))
          {
              $this->icono__ul_type = $this->NM_ajax_info['param']['icono__ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['id_atributo_']))
          {
              $this->id_atributo_ = $this->NM_ajax_info['param']['id_atributo_'];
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
      $this->sc_conv_var['id_atributo'] = "id_atributo_";
      $this->sc_conv_var['id_etiqueta'] = "id_etiqueta_";
      $this->sc_conv_var['descripcion'] = "descripcion_";
      $this->sc_conv_var['icono'] = "icono_";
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['embutida_parms']);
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
                 nm_limpa_str_form_atributos_etiquetas($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 if ($cadapar[0] == "id_atributo_")
                 {
                     $this->NM_where_filter .= (empty($this->NM_where_filter)) ? "(" : " and ";
                     $this->NM_where_filter .= "id_atributo = " . $this->id_atributo_;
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
              $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_atributos_etiquetas_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['initialize'];
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_atributos_etiquetas']['upload_field_info']['icono_'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_atributos_etiquetas',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '45',
          'upload_file_width'  => '45',
          'upload_file_aspect' => 'S',
          'upload_file_type'   => 'I',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_atributos_etiquetas']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_atributos_etiquetas'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_atributos_etiquetas']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_atributos_etiquetas']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_atributos_etiquetas') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_atributos_etiquetas']['label'] = "Atributos de Etiquetas";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_atributos_etiquetas")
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



      $_SESSION['scriptcase']['error_icon']['form_atributos_etiquetas']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_atributos_etiquetas'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['icono__ul_name']) && '' != $this->NM_ajax_info['param']['icono__ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name]))
          {
              $this->NM_ajax_info['param']['icono__ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name];
          }
          $this->icono_ = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name'];
          $this->icono__scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name'], 12);
          $this->icono__scfile_type = $this->NM_ajax_info['param']['icono__ul_type'];
          $this->icono__ul_name = $this->NM_ajax_info['param']['icono__ul_name'];
          $this->icono__ul_type = $this->NM_ajax_info['param']['icono__ul_type'];
      }
      elseif (isset($this->icono__ul_name) && '' != $this->icono__ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name]))
          {
              $this->icono__ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name];
          }
          $this->icono_ = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name;
          $this->icono__scfile_name = substr($this->icono__ul_name, 12);
          $this->icono__scfile_type = $this->icono__ul_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name1']) && '' != $this->NM_ajax_info['param']['icono__ul_name1'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name1]))
          {
              $this->NM_ajax_info['param']['icono__ul_name1'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name1];
          }
          $this->icono_1      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name1'];
          $this->icono_1_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name1'], 12);
          $this->icono_1_scfile_type = $this->NM_ajax_info['param']['icono__ul_type1'];
      }
      elseif (isset($this->icono__ul_name1) && '' != $this->icono__ul_name1)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name1]))
          {
              $this->icono__ul_name1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name1];
          }
          $this->icono_1      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name1;
          $this->icono_1_scfile_name = substr($this->icono__ul_name1, 12);
          $this->icono_1_scfile_type = $this->icono__ul_type1;
      }
      if (isset($this->icono_1))
      {
          $GLOBALS['icono_1']      = $this->icono_1;
          $GLOBALS['icono_1_scfile_name'] = $this->icono_1_scfile_name;
          $GLOBALS['icono_1_scfile_type'] = $this->icono_1_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name2']) && '' != $this->NM_ajax_info['param']['icono__ul_name2'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name2]))
          {
              $this->NM_ajax_info['param']['icono__ul_name2'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name2];
          }
          $this->icono_2      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name2'];
          $this->icono_2_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name2'], 12);
          $this->icono_2_scfile_type = $this->NM_ajax_info['param']['icono__ul_type2'];
      }
      elseif (isset($this->icono__ul_name2) && '' != $this->icono__ul_name2)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name2]))
          {
              $this->icono__ul_name2 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name2];
          }
          $this->icono_2      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name2;
          $this->icono_2_scfile_name = substr($this->icono__ul_name2, 12);
          $this->icono_2_scfile_type = $this->icono__ul_type2;
      }
      if (isset($this->icono_2))
      {
          $GLOBALS['icono_2']      = $this->icono_2;
          $GLOBALS['icono_2_scfile_name'] = $this->icono_2_scfile_name;
          $GLOBALS['icono_2_scfile_type'] = $this->icono_2_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name3']) && '' != $this->NM_ajax_info['param']['icono__ul_name3'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name3]))
          {
              $this->NM_ajax_info['param']['icono__ul_name3'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name3];
          }
          $this->icono_3      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name3'];
          $this->icono_3_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name3'], 12);
          $this->icono_3_scfile_type = $this->NM_ajax_info['param']['icono__ul_type3'];
      }
      elseif (isset($this->icono__ul_name3) && '' != $this->icono__ul_name3)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name3]))
          {
              $this->icono__ul_name3 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name3];
          }
          $this->icono_3      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name3;
          $this->icono_3_scfile_name = substr($this->icono__ul_name3, 12);
          $this->icono_3_scfile_type = $this->icono__ul_type3;
      }
      if (isset($this->icono_3))
      {
          $GLOBALS['icono_3']      = $this->icono_3;
          $GLOBALS['icono_3_scfile_name'] = $this->icono_3_scfile_name;
          $GLOBALS['icono_3_scfile_type'] = $this->icono_3_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name4']) && '' != $this->NM_ajax_info['param']['icono__ul_name4'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name4]))
          {
              $this->NM_ajax_info['param']['icono__ul_name4'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name4];
          }
          $this->icono_4      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name4'];
          $this->icono_4_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name4'], 12);
          $this->icono_4_scfile_type = $this->NM_ajax_info['param']['icono__ul_type4'];
      }
      elseif (isset($this->icono__ul_name4) && '' != $this->icono__ul_name4)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name4]))
          {
              $this->icono__ul_name4 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name4];
          }
          $this->icono_4      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name4;
          $this->icono_4_scfile_name = substr($this->icono__ul_name4, 12);
          $this->icono_4_scfile_type = $this->icono__ul_type4;
      }
      if (isset($this->icono_4))
      {
          $GLOBALS['icono_4']      = $this->icono_4;
          $GLOBALS['icono_4_scfile_name'] = $this->icono_4_scfile_name;
          $GLOBALS['icono_4_scfile_type'] = $this->icono_4_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name5']) && '' != $this->NM_ajax_info['param']['icono__ul_name5'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name5]))
          {
              $this->NM_ajax_info['param']['icono__ul_name5'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name5];
          }
          $this->icono_5      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name5'];
          $this->icono_5_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name5'], 12);
          $this->icono_5_scfile_type = $this->NM_ajax_info['param']['icono__ul_type5'];
      }
      elseif (isset($this->icono__ul_name5) && '' != $this->icono__ul_name5)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name5]))
          {
              $this->icono__ul_name5 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name5];
          }
          $this->icono_5      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name5;
          $this->icono_5_scfile_name = substr($this->icono__ul_name5, 12);
          $this->icono_5_scfile_type = $this->icono__ul_type5;
      }
      if (isset($this->icono_5))
      {
          $GLOBALS['icono_5']      = $this->icono_5;
          $GLOBALS['icono_5_scfile_name'] = $this->icono_5_scfile_name;
          $GLOBALS['icono_5_scfile_type'] = $this->icono_5_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name6']) && '' != $this->NM_ajax_info['param']['icono__ul_name6'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name6]))
          {
              $this->NM_ajax_info['param']['icono__ul_name6'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name6];
          }
          $this->icono_6      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name6'];
          $this->icono_6_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name6'], 12);
          $this->icono_6_scfile_type = $this->NM_ajax_info['param']['icono__ul_type6'];
      }
      elseif (isset($this->icono__ul_name6) && '' != $this->icono__ul_name6)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name6]))
          {
              $this->icono__ul_name6 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name6];
          }
          $this->icono_6      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name6;
          $this->icono_6_scfile_name = substr($this->icono__ul_name6, 12);
          $this->icono_6_scfile_type = $this->icono__ul_type6;
      }
      if (isset($this->icono_6))
      {
          $GLOBALS['icono_6']      = $this->icono_6;
          $GLOBALS['icono_6_scfile_name'] = $this->icono_6_scfile_name;
          $GLOBALS['icono_6_scfile_type'] = $this->icono_6_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name7']) && '' != $this->NM_ajax_info['param']['icono__ul_name7'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name7]))
          {
              $this->NM_ajax_info['param']['icono__ul_name7'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name7];
          }
          $this->icono_7      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name7'];
          $this->icono_7_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name7'], 12);
          $this->icono_7_scfile_type = $this->NM_ajax_info['param']['icono__ul_type7'];
      }
      elseif (isset($this->icono__ul_name7) && '' != $this->icono__ul_name7)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name7]))
          {
              $this->icono__ul_name7 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name7];
          }
          $this->icono_7      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name7;
          $this->icono_7_scfile_name = substr($this->icono__ul_name7, 12);
          $this->icono_7_scfile_type = $this->icono__ul_type7;
      }
      if (isset($this->icono_7))
      {
          $GLOBALS['icono_7']      = $this->icono_7;
          $GLOBALS['icono_7_scfile_name'] = $this->icono_7_scfile_name;
          $GLOBALS['icono_7_scfile_type'] = $this->icono_7_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name8']) && '' != $this->NM_ajax_info['param']['icono__ul_name8'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name8]))
          {
              $this->NM_ajax_info['param']['icono__ul_name8'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name8];
          }
          $this->icono_8      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name8'];
          $this->icono_8_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name8'], 12);
          $this->icono_8_scfile_type = $this->NM_ajax_info['param']['icono__ul_type8'];
      }
      elseif (isset($this->icono__ul_name8) && '' != $this->icono__ul_name8)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name8]))
          {
              $this->icono__ul_name8 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name8];
          }
          $this->icono_8      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name8;
          $this->icono_8_scfile_name = substr($this->icono__ul_name8, 12);
          $this->icono_8_scfile_type = $this->icono__ul_type8;
      }
      if (isset($this->icono_8))
      {
          $GLOBALS['icono_8']      = $this->icono_8;
          $GLOBALS['icono_8_scfile_name'] = $this->icono_8_scfile_name;
          $GLOBALS['icono_8_scfile_type'] = $this->icono_8_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name9']) && '' != $this->NM_ajax_info['param']['icono__ul_name9'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name9]))
          {
              $this->NM_ajax_info['param']['icono__ul_name9'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name9];
          }
          $this->icono_9      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name9'];
          $this->icono_9_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name9'], 12);
          $this->icono_9_scfile_type = $this->NM_ajax_info['param']['icono__ul_type9'];
      }
      elseif (isset($this->icono__ul_name9) && '' != $this->icono__ul_name9)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name9]))
          {
              $this->icono__ul_name9 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name9];
          }
          $this->icono_9      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name9;
          $this->icono_9_scfile_name = substr($this->icono__ul_name9, 12);
          $this->icono_9_scfile_type = $this->icono__ul_type9;
      }
      if (isset($this->icono_9))
      {
          $GLOBALS['icono_9']      = $this->icono_9;
          $GLOBALS['icono_9_scfile_name'] = $this->icono_9_scfile_name;
          $GLOBALS['icono_9_scfile_type'] = $this->icono_9_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name10']) && '' != $this->NM_ajax_info['param']['icono__ul_name10'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name10]))
          {
              $this->NM_ajax_info['param']['icono__ul_name10'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name10];
          }
          $this->icono_10      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name10'];
          $this->icono_10_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name10'], 12);
          $this->icono_10_scfile_type = $this->NM_ajax_info['param']['icono__ul_type10'];
      }
      elseif (isset($this->icono__ul_name10) && '' != $this->icono__ul_name10)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name10]))
          {
              $this->icono__ul_name10 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name10];
          }
          $this->icono_10      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name10;
          $this->icono_10_scfile_name = substr($this->icono__ul_name10, 12);
          $this->icono_10_scfile_type = $this->icono__ul_type10;
      }
      if (isset($this->icono_10))
      {
          $GLOBALS['icono_10']      = $this->icono_10;
          $GLOBALS['icono_10_scfile_name'] = $this->icono_10_scfile_name;
          $GLOBALS['icono_10_scfile_type'] = $this->icono_10_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name11']) && '' != $this->NM_ajax_info['param']['icono__ul_name11'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name11]))
          {
              $this->NM_ajax_info['param']['icono__ul_name11'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name11];
          }
          $this->icono_11      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name11'];
          $this->icono_11_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name11'], 12);
          $this->icono_11_scfile_type = $this->NM_ajax_info['param']['icono__ul_type11'];
      }
      elseif (isset($this->icono__ul_name11) && '' != $this->icono__ul_name11)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name11]))
          {
              $this->icono__ul_name11 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name11];
          }
          $this->icono_11      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name11;
          $this->icono_11_scfile_name = substr($this->icono__ul_name11, 12);
          $this->icono_11_scfile_type = $this->icono__ul_type11;
      }
      if (isset($this->icono_11))
      {
          $GLOBALS['icono_11']      = $this->icono_11;
          $GLOBALS['icono_11_scfile_name'] = $this->icono_11_scfile_name;
          $GLOBALS['icono_11_scfile_type'] = $this->icono_11_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name12']) && '' != $this->NM_ajax_info['param']['icono__ul_name12'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name12]))
          {
              $this->NM_ajax_info['param']['icono__ul_name12'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name12];
          }
          $this->icono_12      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name12'];
          $this->icono_12_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name12'], 12);
          $this->icono_12_scfile_type = $this->NM_ajax_info['param']['icono__ul_type12'];
      }
      elseif (isset($this->icono__ul_name12) && '' != $this->icono__ul_name12)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name12]))
          {
              $this->icono__ul_name12 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name12];
          }
          $this->icono_12      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name12;
          $this->icono_12_scfile_name = substr($this->icono__ul_name12, 12);
          $this->icono_12_scfile_type = $this->icono__ul_type12;
      }
      if (isset($this->icono_12))
      {
          $GLOBALS['icono_12']      = $this->icono_12;
          $GLOBALS['icono_12_scfile_name'] = $this->icono_12_scfile_name;
          $GLOBALS['icono_12_scfile_type'] = $this->icono_12_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name13']) && '' != $this->NM_ajax_info['param']['icono__ul_name13'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name13]))
          {
              $this->NM_ajax_info['param']['icono__ul_name13'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name13];
          }
          $this->icono_13      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name13'];
          $this->icono_13_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name13'], 12);
          $this->icono_13_scfile_type = $this->NM_ajax_info['param']['icono__ul_type13'];
      }
      elseif (isset($this->icono__ul_name13) && '' != $this->icono__ul_name13)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name13]))
          {
              $this->icono__ul_name13 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name13];
          }
          $this->icono_13      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name13;
          $this->icono_13_scfile_name = substr($this->icono__ul_name13, 12);
          $this->icono_13_scfile_type = $this->icono__ul_type13;
      }
      if (isset($this->icono_13))
      {
          $GLOBALS['icono_13']      = $this->icono_13;
          $GLOBALS['icono_13_scfile_name'] = $this->icono_13_scfile_name;
          $GLOBALS['icono_13_scfile_type'] = $this->icono_13_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name14']) && '' != $this->NM_ajax_info['param']['icono__ul_name14'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name14]))
          {
              $this->NM_ajax_info['param']['icono__ul_name14'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name14];
          }
          $this->icono_14      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name14'];
          $this->icono_14_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name14'], 12);
          $this->icono_14_scfile_type = $this->NM_ajax_info['param']['icono__ul_type14'];
      }
      elseif (isset($this->icono__ul_name14) && '' != $this->icono__ul_name14)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name14]))
          {
              $this->icono__ul_name14 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name14];
          }
          $this->icono_14      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name14;
          $this->icono_14_scfile_name = substr($this->icono__ul_name14, 12);
          $this->icono_14_scfile_type = $this->icono__ul_type14;
      }
      if (isset($this->icono_14))
      {
          $GLOBALS['icono_14']      = $this->icono_14;
          $GLOBALS['icono_14_scfile_name'] = $this->icono_14_scfile_name;
          $GLOBALS['icono_14_scfile_type'] = $this->icono_14_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name15']) && '' != $this->NM_ajax_info['param']['icono__ul_name15'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name15]))
          {
              $this->NM_ajax_info['param']['icono__ul_name15'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name15];
          }
          $this->icono_15      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name15'];
          $this->icono_15_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name15'], 12);
          $this->icono_15_scfile_type = $this->NM_ajax_info['param']['icono__ul_type15'];
      }
      elseif (isset($this->icono__ul_name15) && '' != $this->icono__ul_name15)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name15]))
          {
              $this->icono__ul_name15 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name15];
          }
          $this->icono_15      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name15;
          $this->icono_15_scfile_name = substr($this->icono__ul_name15, 12);
          $this->icono_15_scfile_type = $this->icono__ul_type15;
      }
      if (isset($this->icono_15))
      {
          $GLOBALS['icono_15']      = $this->icono_15;
          $GLOBALS['icono_15_scfile_name'] = $this->icono_15_scfile_name;
          $GLOBALS['icono_15_scfile_type'] = $this->icono_15_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name16']) && '' != $this->NM_ajax_info['param']['icono__ul_name16'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name16]))
          {
              $this->NM_ajax_info['param']['icono__ul_name16'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name16];
          }
          $this->icono_16      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name16'];
          $this->icono_16_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name16'], 12);
          $this->icono_16_scfile_type = $this->NM_ajax_info['param']['icono__ul_type16'];
      }
      elseif (isset($this->icono__ul_name16) && '' != $this->icono__ul_name16)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name16]))
          {
              $this->icono__ul_name16 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name16];
          }
          $this->icono_16      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name16;
          $this->icono_16_scfile_name = substr($this->icono__ul_name16, 12);
          $this->icono_16_scfile_type = $this->icono__ul_type16;
      }
      if (isset($this->icono_16))
      {
          $GLOBALS['icono_16']      = $this->icono_16;
          $GLOBALS['icono_16_scfile_name'] = $this->icono_16_scfile_name;
          $GLOBALS['icono_16_scfile_type'] = $this->icono_16_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name17']) && '' != $this->NM_ajax_info['param']['icono__ul_name17'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name17]))
          {
              $this->NM_ajax_info['param']['icono__ul_name17'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name17];
          }
          $this->icono_17      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name17'];
          $this->icono_17_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name17'], 12);
          $this->icono_17_scfile_type = $this->NM_ajax_info['param']['icono__ul_type17'];
      }
      elseif (isset($this->icono__ul_name17) && '' != $this->icono__ul_name17)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name17]))
          {
              $this->icono__ul_name17 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name17];
          }
          $this->icono_17      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name17;
          $this->icono_17_scfile_name = substr($this->icono__ul_name17, 12);
          $this->icono_17_scfile_type = $this->icono__ul_type17;
      }
      if (isset($this->icono_17))
      {
          $GLOBALS['icono_17']      = $this->icono_17;
          $GLOBALS['icono_17_scfile_name'] = $this->icono_17_scfile_name;
          $GLOBALS['icono_17_scfile_type'] = $this->icono_17_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name18']) && '' != $this->NM_ajax_info['param']['icono__ul_name18'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name18]))
          {
              $this->NM_ajax_info['param']['icono__ul_name18'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name18];
          }
          $this->icono_18      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name18'];
          $this->icono_18_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name18'], 12);
          $this->icono_18_scfile_type = $this->NM_ajax_info['param']['icono__ul_type18'];
      }
      elseif (isset($this->icono__ul_name18) && '' != $this->icono__ul_name18)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name18]))
          {
              $this->icono__ul_name18 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name18];
          }
          $this->icono_18      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name18;
          $this->icono_18_scfile_name = substr($this->icono__ul_name18, 12);
          $this->icono_18_scfile_type = $this->icono__ul_type18;
      }
      if (isset($this->icono_18))
      {
          $GLOBALS['icono_18']      = $this->icono_18;
          $GLOBALS['icono_18_scfile_name'] = $this->icono_18_scfile_name;
          $GLOBALS['icono_18_scfile_type'] = $this->icono_18_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name19']) && '' != $this->NM_ajax_info['param']['icono__ul_name19'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name19]))
          {
              $this->NM_ajax_info['param']['icono__ul_name19'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name19];
          }
          $this->icono_19      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name19'];
          $this->icono_19_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name19'], 12);
          $this->icono_19_scfile_type = $this->NM_ajax_info['param']['icono__ul_type19'];
      }
      elseif (isset($this->icono__ul_name19) && '' != $this->icono__ul_name19)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name19]))
          {
              $this->icono__ul_name19 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name19];
          }
          $this->icono_19      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name19;
          $this->icono_19_scfile_name = substr($this->icono__ul_name19, 12);
          $this->icono_19_scfile_type = $this->icono__ul_type19;
      }
      if (isset($this->icono_19))
      {
          $GLOBALS['icono_19']      = $this->icono_19;
          $GLOBALS['icono_19_scfile_name'] = $this->icono_19_scfile_name;
          $GLOBALS['icono_19_scfile_type'] = $this->icono_19_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name20']) && '' != $this->NM_ajax_info['param']['icono__ul_name20'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name20]))
          {
              $this->NM_ajax_info['param']['icono__ul_name20'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name20];
          }
          $this->icono_20      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name20'];
          $this->icono_20_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name20'], 12);
          $this->icono_20_scfile_type = $this->NM_ajax_info['param']['icono__ul_type20'];
      }
      elseif (isset($this->icono__ul_name20) && '' != $this->icono__ul_name20)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name20]))
          {
              $this->icono__ul_name20 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name20];
          }
          $this->icono_20      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name20;
          $this->icono_20_scfile_name = substr($this->icono__ul_name20, 12);
          $this->icono_20_scfile_type = $this->icono__ul_type20;
      }
      if (isset($this->icono_20))
      {
          $GLOBALS['icono_20']      = $this->icono_20;
          $GLOBALS['icono_20_scfile_name'] = $this->icono_20_scfile_name;
          $GLOBALS['icono_20_scfile_type'] = $this->icono_20_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name21']) && '' != $this->NM_ajax_info['param']['icono__ul_name21'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name21]))
          {
              $this->NM_ajax_info['param']['icono__ul_name21'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name21];
          }
          $this->icono_21      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name21'];
          $this->icono_21_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name21'], 12);
          $this->icono_21_scfile_type = $this->NM_ajax_info['param']['icono__ul_type21'];
      }
      elseif (isset($this->icono__ul_name21) && '' != $this->icono__ul_name21)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name21]))
          {
              $this->icono__ul_name21 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name21];
          }
          $this->icono_21      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name21;
          $this->icono_21_scfile_name = substr($this->icono__ul_name21, 12);
          $this->icono_21_scfile_type = $this->icono__ul_type21;
      }
      if (isset($this->icono_21))
      {
          $GLOBALS['icono_21']      = $this->icono_21;
          $GLOBALS['icono_21_scfile_name'] = $this->icono_21_scfile_name;
          $GLOBALS['icono_21_scfile_type'] = $this->icono_21_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name22']) && '' != $this->NM_ajax_info['param']['icono__ul_name22'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name22]))
          {
              $this->NM_ajax_info['param']['icono__ul_name22'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name22];
          }
          $this->icono_22      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name22'];
          $this->icono_22_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name22'], 12);
          $this->icono_22_scfile_type = $this->NM_ajax_info['param']['icono__ul_type22'];
      }
      elseif (isset($this->icono__ul_name22) && '' != $this->icono__ul_name22)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name22]))
          {
              $this->icono__ul_name22 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name22];
          }
          $this->icono_22      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name22;
          $this->icono_22_scfile_name = substr($this->icono__ul_name22, 12);
          $this->icono_22_scfile_type = $this->icono__ul_type22;
      }
      if (isset($this->icono_22))
      {
          $GLOBALS['icono_22']      = $this->icono_22;
          $GLOBALS['icono_22_scfile_name'] = $this->icono_22_scfile_name;
          $GLOBALS['icono_22_scfile_type'] = $this->icono_22_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name23']) && '' != $this->NM_ajax_info['param']['icono__ul_name23'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name23]))
          {
              $this->NM_ajax_info['param']['icono__ul_name23'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name23];
          }
          $this->icono_23      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name23'];
          $this->icono_23_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name23'], 12);
          $this->icono_23_scfile_type = $this->NM_ajax_info['param']['icono__ul_type23'];
      }
      elseif (isset($this->icono__ul_name23) && '' != $this->icono__ul_name23)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name23]))
          {
              $this->icono__ul_name23 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name23];
          }
          $this->icono_23      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name23;
          $this->icono_23_scfile_name = substr($this->icono__ul_name23, 12);
          $this->icono_23_scfile_type = $this->icono__ul_type23;
      }
      if (isset($this->icono_23))
      {
          $GLOBALS['icono_23']      = $this->icono_23;
          $GLOBALS['icono_23_scfile_name'] = $this->icono_23_scfile_name;
          $GLOBALS['icono_23_scfile_type'] = $this->icono_23_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name24']) && '' != $this->NM_ajax_info['param']['icono__ul_name24'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name24]))
          {
              $this->NM_ajax_info['param']['icono__ul_name24'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name24];
          }
          $this->icono_24      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name24'];
          $this->icono_24_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name24'], 12);
          $this->icono_24_scfile_type = $this->NM_ajax_info['param']['icono__ul_type24'];
      }
      elseif (isset($this->icono__ul_name24) && '' != $this->icono__ul_name24)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name24]))
          {
              $this->icono__ul_name24 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name24];
          }
          $this->icono_24      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name24;
          $this->icono_24_scfile_name = substr($this->icono__ul_name24, 12);
          $this->icono_24_scfile_type = $this->icono__ul_type24;
      }
      if (isset($this->icono_24))
      {
          $GLOBALS['icono_24']      = $this->icono_24;
          $GLOBALS['icono_24_scfile_name'] = $this->icono_24_scfile_name;
          $GLOBALS['icono_24_scfile_type'] = $this->icono_24_scfile_type;
      }
      if (isset($this->NM_ajax_info['param']['icono__ul_name25']) && '' != $this->NM_ajax_info['param']['icono__ul_name25'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name25]))
          {
              $this->NM_ajax_info['param']['icono__ul_name25'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name25];
          }
          $this->icono_25      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['icono__ul_name25'];
          $this->icono_25_scfile_name = substr($this->NM_ajax_info['param']['icono__ul_name25'], 12);
          $this->icono_25_scfile_type = $this->NM_ajax_info['param']['icono__ul_type25'];
      }
      elseif (isset($this->icono__ul_name25) && '' != $this->icono__ul_name25)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name25]))
          {
              $this->icono__ul_name25 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_field_ul_name'][$this->icono__ul_name25];
          }
          $this->icono_25      = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->icono__ul_name25;
          $this->icono_25_scfile_name = substr($this->icono__ul_name25, 12);
          $this->icono_25_scfile_type = $this->icono__ul_type25;
      }
      if (isset($this->icono_25))
      {
          $GLOBALS['icono_25']      = $this->icono_25;
          $GLOBALS['icono_25_scfile_name'] = $this->icono_25_scfile_name;
          $GLOBALS['icono_25_scfile_type'] = $this->icono_25_scfile_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['goto']      = 'on';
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_atributos_etiquetas']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_atributos_etiquetas'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_atributos_etiquetas'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['exit'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_atributos_etiquetas", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_atributos_etiquetas_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_atributos_etiquetas_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_atributos_etiquetas/form_atributos_etiquetas_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_atributos_etiquetas_erro.class.php"); 
      }
      $this->Erro      = new form_atributos_etiquetas_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao']))
         { 
             if ($this->id_atributo_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['final'];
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
      //-- id_atributo_
      $this->field_config['id_atributo_']               = array();
      $this->field_config['id_atributo_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_atributo_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_atributo_']['symbol_dec'] = '';
      $this->field_config['id_atributo_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_atributo_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['Gera_log_access'] = false;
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_max_reg'] = $this->nmgp_max_line;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opc_edit'] = true;  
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
         form_atributos_etiquetas_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         form_atributos_etiquetas_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_atributo_)) { $this->nm_limpa_alfa($this->id_atributo_); }
         if (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form'][$sc_seq_vert];
             $this->id_etiqueta_ = $this->nmgp_dados_form['id_etiqueta_']; 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_form_atributos_etiquetas']) || !is_array($this->NM_ajax_info['errList']['geral_form_atributos_etiquetas']))
                  {
                      $this->NM_ajax_info['errList']['geral_form_atributos_etiquetas'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_atributos_etiquetas'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_form_atributos_etiquetas'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_form_atributos_etiquetas'][] = $this->Campos_Mens_erro;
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_atualiz'] == "ok")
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
         form_atributos_etiquetas_pack_ajax_response();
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
          if ('validate_icono_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'icono_');
          }
          if ('validate_id_atributo_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_atributo_');
          }
          form_atributos_etiquetas_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         $this->descripcion_ = $GLOBALS["descripcion_" . $sc_seq_vert]; 
         $this->icono_ = $GLOBALS["icono_" . $sc_seq_vert]; 
         $this->icono__scfile_type = $GLOBALS["icono_"  . $sc_seq_vert . "_scfile_type"]; 
         $this->icono__scfile_name = $GLOBALS["icono_"  . $sc_seq_vert . "_scfile_name"]; 
         $this->icono__limpa = $GLOBALS["icono__limpa" . $sc_seq_vert]; 
         $this->icono__salva = $GLOBALS["icono_"  . $sc_seq_vert . "_salva"]; 
         $this->id_atributo_ = $GLOBALS["id_atributo_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form'][$sc_seq_vert];
             $this->id_etiqueta_ = $this->nmgp_dados_form['id_etiqueta_']; 
         }
         if (isset($this->id_atributo_)) { $this->nm_limpa_alfa($this->id_atributo_); }
         if (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_disabled'] = array();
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
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['descripcion_'] =  $this->descripcion_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['icono_'] =  $this->icono_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['icono__limpa'] =  $this->icono__limpa; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['id_atributo_'] =  $this->id_atributo_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['id_etiqueta_'] =  $this->id_etiqueta_; 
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
          form_atributos_etiquetas_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_form_atributos_etiquetas);
          $this->NM_ajax_info['fldList']['id_atributo_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_atributo_']);
          $this->NM_close_db();
          form_atributos_etiquetas_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['inline_form_seq'] = $this->sc_seq_row;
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
              form_atributos_etiquetas_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_atributos_etiquetas']['contr_erro'] = 'off';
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_atributos_etiquetas', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_atributos_etiquetas', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_atributos_etiquetas', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_atributos_etiquetas_pack_ajax_response();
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
           case 'descripcion_':
               return "Descripcion";
               break;
           case 'icono_':
               return "Icono";
               break;
           case 'id_atributo_':
               return "Id Atributo";
               break;
           case 'id_etiqueta_':
               return "Etiqueta";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_atributos_etiquetas']) || !is_array($this->NM_ajax_info['errList']['geral_form_atributos_etiquetas']))
              {
                  $this->NM_ajax_info['errList']['geral_form_atributos_etiquetas'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_atributos_etiquetas'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'descripcion_' == $filtro)
        $this->ValidateField_descripcion_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'icono_' == $filtro)
        $this->ValidateField_icono_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_atributo_' == $filtro)
        $this->ValidateField_id_atributo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['php_cmp_required']['descripcion_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['php_cmp_required']['descripcion_'] == "on")) 
      { 
          if ($this->descripcion_ == "")  
          { 
              $Campos_Falta[] =  "Descripcion" ; 
              if (!isset($Campos_Erros['descripcion_']))
              {
                  $Campos_Erros['descripcion_'] = array();
              }
              $Campos_Erros['descripcion_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['descripcion_']) || !is_array($this->NM_ajax_info['errList']['descripcion_']))
                  {
                      $this->NM_ajax_info['errList']['descripcion_'] = array();
                  }
                  $this->NM_ajax_info['errList']['descripcion_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->descripcion_) > 30) 
          { 
              $Campos_Crit .= "Descripcion " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['descripcion_']))
              {
                  $Campos_Erros['descripcion_'] = array();
              }
              $Campos_Erros['descripcion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['descripcion_']) || !is_array($this->NM_ajax_info['errList']['descripcion_']))
              {
                  $this->NM_ajax_info['errList']['descripcion_'] = array();
              }
              $this->NM_ajax_info['errList']['descripcion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_descripcion_

    function ValidateField_icono_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->icono_;
            if ("" != $this->icono_ && "S" != $this->icono__limpa && !$teste_validade->ArqExtensao($this->icono_, array()))
            {
                $Campos_Crit .= "Icono: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['icono_']))
                {
                    $Campos_Erros['icono_'] = array();
                }
                $Campos_Erros['icono_'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['icono_']) || !is_array($this->NM_ajax_info['errList']['icono_']))
                {
                    $this->NM_ajax_info['errList']['icono_'] = array();
                }
                $this->NM_ajax_info['errList']['icono_'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
    } // ValidateField_icono_

    function ValidateField_id_atributo_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_atributo_ == "")  
      { 
          $this->id_atributo_ = 0;
      } 
      nm_limpa_numero($this->id_atributo_, $this->field_config['id_atributo_']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_atributo_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_atributo_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Id Atributo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_atributo_']))
                  {
                      $Campos_Erros['id_atributo_'] = array();
                  }
                  $Campos_Erros['id_atributo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_atributo_']) || !is_array($this->NM_ajax_info['errList']['id_atributo_']))
                  {
                      $this->NM_ajax_info['errList']['id_atributo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_atributo_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_atributo_, 11, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Id Atributo; " ; 
                  if (!isset($Campos_Erros['id_atributo_']))
                  {
                      $Campos_Erros['id_atributo_'] = array();
                  }
                  $Campos_Erros['id_atributo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_atributo_']) || !is_array($this->NM_ajax_info['errList']['id_atributo_']))
                  {
                      $this->NM_ajax_info['errList']['id_atributo_'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_atributo_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id_atributo_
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
          if ($this->icono_ == "none") 
          { 
              $this->icono_ = ""; 
          } 
          if ($this->icono_ != "") 
          { 
              if (!function_exists('sc_upload_unprotect_chars'))
              {
                  include_once 'form_atributos_etiquetas_doc_name.php';
              }
              $this->icono_ = sc_upload_unprotect_chars($this->icono_);
              $this->icono__scfile_name = sc_upload_unprotect_chars($this->icono__scfile_name);
              if ($nm_browser == "Opera")  
              { 
                  $this->icono__scfile_type = substr($this->icono__scfile_type, 0, strpos($this->icono__scfile_type, ";")) ; 
              } 
              if ($this->icono__scfile_type == "image/pjpeg" || $this->icono__scfile_type == "image/jpeg" || $this->icono__scfile_type == "image/gif" ||  
                  $this->icono__scfile_type == "image/png" || $this->icono__scfile_type == "image/x-png" || $this->icono__scfile_type == "image/bmp")  
              { 
                  if (is_file($this->icono_))  
                  { 
                      $reg_icono_ = file_get_contents($this->icono_); 
                      $this->icono_ = $reg_icono_; 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Icono " . $this->Ini->Nm_lang['lang_errm_upld']; 
                      $this->icono_ = "";
                      if (!isset($Campos_Erros['icono_']))
                      {
                          $Campos_Erros['icono_'] = array();
                      }
                      $Campos_Erros['icono_'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                      if (!isset($this->NM_ajax_info['errList']['icono_']) || !is_array($this->NM_ajax_info['errList']['icono_']))
                      {
                          $this->NM_ajax_info['errList']['icono_'] = array();
                      }
                      $this->NM_ajax_info['errList']['icono_'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  } 
              } 
              else 
              { 
                  if ($nm_browser == "Konqueror")  
                  { 
                      $this->icono_ = "" ; 
                  } 
                  else 
                  { 
                     $Campos_Crit .= "Icono " . $this->Ini->Nm_lang['lang_errm_ivtp'];  
                      if (!isset($Campos_Erros['icono_']))
                      {
                          $Campos_Erros['icono_'] = array();
                      }
                      $Campos_Erros['icono_'][] = $this->Ini->Nm_lang['lang_errm_ivtp'];
                      if (!isset($this->NM_ajax_info['errList']['icono_']) || !is_array($this->NM_ajax_info['errList']['icono_']))
                      {
                          $this->NM_ajax_info['errList']['icono_'] = array();
                      }
                      $this->NM_ajax_info['errList']['icono_'][] = $this->Ini->Nm_lang['lang_errm_ivtp'];
                  } 
              } 
          } 
          elseif (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form']['icono_']) && $this->icono__limpa != "S")
          {
              $this->icono_ = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form']['icono_'];
          }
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
    $this->nmgp_dados_form['icono_'] = $this->icono_;
    $this->nmgp_dados_form['icono__limpa'] = $this->icono__limpa;
    $this->nmgp_dados_form['id_atributo_'] = $this->id_atributo_;
    $this->nmgp_dados_form['id_etiqueta_'] = $this->id_etiqueta_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->id_atributo_, $this->field_config['id_atributo_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_atributo_")
      {
          nm_limpa_numero($this->id_atributo_, $this->field_config['id_atributo_']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->id_atributo_ || (!empty($format_fields) && isset($format_fields['id_atributo_'])))
      {
          nmgp_Form_Num_Val($this->id_atributo_, $this->field_config['id_atributo_']['symbol_grp'], $this->field_config['id_atributo_']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_atributo_']['symbol_fmt']) ; 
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
              $this->NM_ajax_info['fldList']['id_atributo_']['keyVal'] = form_atributos_etiquetas_pack_protect_string($this->nmgp_dados_form['id_atributo_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_atributos_etiquetas[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['descripcion_']) && $this->NM_ajax_changed['descripcion_'])
                  {
                      $this->form_vert_form_atributos_etiquetas[$this->nmgp_refresh_row]['descripcion_'] = $this->descripcion_;
                  }
                  if (isset($this->NM_ajax_changed['icono_']) && $this->NM_ajax_changed['icono_'])
                  {
                      $this->form_vert_form_atributos_etiquetas[$this->nmgp_refresh_row]['icono_'] = $this->icono_;
                  }
                  if (isset($this->NM_ajax_changed['id_atributo_']) && $this->NM_ajax_changed['id_atributo_'])
                  {
                      $this->form_vert_form_atributos_etiquetas[$this->nmgp_refresh_row]['id_atributo_'] = $this->id_atributo_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_form_atributos_etiquetas[$this->nmgp_refresh_row]['descripcion_'] = $this->descripcion_;
              if ('' == $this->form_vert_form_atributos_etiquetas[$this->nmgp_refresh_row]['icono_'] && '' != $this->icono_)
              {
                  $this->form_vert_form_atributos_etiquetas[$this->nmgp_refresh_row]['icono_'] = $this->icono_;
              }
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_form_atributos_etiquetas);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_form_atributos_etiquetas as $sc_seq_vert => $aRecData)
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("icono_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['icono_']);
                  $aLookup = array();
   $sKeepImage = 'N';
   if ('' == $aRecData['icono_'] && isset($aRecData['icono__limpa']) && 'N' == $aRecData['icono__limpa'])
   {
       $sKeepImage = 'S';
   }
   $out_icono_ = '';
   $out1_icono_ = '';
   $guarda_icono_ = $this->icono_;
   $this->icono_  = $aRecData['icono_'];
   if ($this->icono_ != "" && $this->icono_ != "none")   
   { 
       $out_icono_ = $this->Ini->path_imag_temp . "/sc_icono__" . $_SESSION['scriptcase']['sc_num_img'] . session_id() . ".gif" ;  
       $out1_icono_ = $out_icono_; 
       $arq_icono_ = fopen($this->Ini->root . $out_icono_, "w") ;  
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) 
       { 
           $nm_tmp = nm_conv_img_access(substr($this->icono_, 0, 12));
           if (substr($this->icono_, 0, 4) != "*nm*" && substr($nm_tmp, 0, 4) == "*nm*") 
           { 
               $this->icono_ = nm_conv_img_access($this->icono_);
           } 
       } 
       if (substr($this->icono_, 0, 4) == "*nm*") 
       { 
           $this->icono_ = substr($this->icono_, 4) ; 
           $this->icono_ = base64_decode($this->icono_) ; 
       } 
       $img_pos_bm = strpos($this->icono_, "BM") ; 
       if (!$img_pos_bm === FALSE && $img_pos_bm == 78) 
       { 
           $this->icono_ = substr($this->icono_, $img_pos_bm) ; 
       } 
       fwrite($arq_icono_, $this->icono_) ;  
       fclose($arq_icono_) ;  
       $sc_obj_img = new nm_trata_img($this->Ini->root . $out_icono_);
       $this->nmgp_return_img['icono_'][0] = $sc_obj_img->getHeight();
       $this->nmgp_return_img['icono_'][1] = $sc_obj_img->getWidth();
       $_SESSION['scriptcase']['sc_num_img']++ ; 
       $out_icono_ = $this->Ini->path_imag_temp . "/sc_" . "icono__" . $_SESSION['scriptcase']['sc_num_img'] . session_id() . ".gif" ; 
       $_SESSION['scriptcase']['sc_num_img']++ ; 
       if (!$this->Ini->Gd_missing)
       { 
           $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_icono_);
           $sc_obj_img->setWidth(45);
           $sc_obj_img->setHeight(45);
           $sc_obj_img->setManterAspecto(true);
           $sc_obj_img->createImg($this->Ini->root . $out_icono_);
       } 
       else 
       { 
           $out_icono_ = $out1_icono_;
       } 
       $_SESSION['scriptcase']['sc_num_img']++ ; 
   } 
   $this->icono_  = $guarda_icono_;
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['icono_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'imagem',
                       'valList' => array($this->Ini->Nm_lang['lang_othr_show_imgg']),
                       'imgFile' => $out_icono_,
                       'imgOrig' => $out1_icono_,
               'keepImg' => $sKeepImage,
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_atributo_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['id_atributo_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['id_atributo_' . $sc_seq_vert] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['upload_dir'][$fieldName][] = $newName;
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
      $SC_tem_cmp_update = true; 
      if ($this->nmgp_opcao == "alterar")
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['descripcion_'] == $this->descripcion_ &&
              $this->nmgp_dados_select['icono_'] == $this->icono_ &&
              $this->nmgp_dados_select['id_atributo_'] == $this->id_atributo_)
          {
              $SC_ex_update = false; 
              $SC_ex_upd_or = false; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert]['descripcion_'] = $this->descripcion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert]['icono_'] = $this->icono_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert]['id_atributo_'] = $this->id_atributo_;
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
      $NM_val_form['descripcion_'] = $this->descripcion_;
      $NM_val_form['icono_'] = $this->icono_;
      $NM_val_form['id_atributo_'] = $this->id_atributo_;
      $NM_val_form['id_etiqueta_'] = $this->id_etiqueta_;
      if ($this->id_atributo_ == "")  
      { 
          $this->id_atributo_ = 0;
      } 
      if ($this->id_etiqueta_ == "")  
      { 
          $this->id_etiqueta_ = 0;
          $this->sc_force_zero[] = 'id_etiqueta_';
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
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          { 
           $nm_tmp = nm_conv_img_access(substr($this->icono_, 0, 12));
           if (substr($this->icono_, 0, 4) != "*nm*" && substr($nm_tmp, 0, 4) == "*nm*") 
           { 
               $this->icono_ = nm_conv_img_access($this->icono_);
           } 
              if (!empty($this->icono_) && $this->icono_ != 'null' && substr($this->icono_, 0, 4) != "*nm*") 
              { 
                  $this->icono_ = "*nm*" . base64_encode($this->icono_) ; 
              } 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              if (!empty($this->icono_) && $this->icono_ != 'null' && substr($this->icono_, 0, 4) != "*nm*") 
              { 
                  $this->icono_ = "*nm*" . base64_encode($this->icono_) ; 
              } 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              if (!empty($this->icono_) && $this->icono_ != 'null' && substr($this->icono_, 0, 4) != "*nm*") 
              { 
                  $this->icono_ = "*nm*" . base64_encode($this->icono_) ; 
              } 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          { }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              if (!empty($this->icono_) && $this->icono_ != 'null' && substr($this->icono_, 0, 4) != "*nm*") 
              { 
                  $this->icono_ = "*nm*" . base64_encode($this->icono_) ; 
              } 
          } 
          else
          { 
              $this->icono_ =  substr($this->Db->qstr($this->icono_), 1, -1);
          } 
          if ($this->icono_ == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->icono_ = "null"; 
              $NM_val_null[] = "icono_";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_atributos_etiquetas_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_'";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET descripcion = '$this->descripcion_'";  
              } 
              if (isset($NM_val_form['id_etiqueta_']) && $NM_val_form['id_etiqueta_'] != $this->nmgp_dados_select['id_etiqueta_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " id_etiqueta = $this->id_etiqueta_"; 
                  $comando_oracle        .= " id_etiqueta = $this->id_etiqueta_"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              $aDoNotUpdate = array();
              $temp_cmd_sql = "";
              if ($this->icono__limpa == "S") 
              { 
                  if ($this->icono_ != "null") 
                  { 
                      $this->icono_ = ''; 
                  } 
                  if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                  { 
                      $temp_cmd_sql .= ", icono = '" . $this->icono_ . "'"; 
                  } 
                  else 
                  { 
                     $temp_cmd_sql .= " icono = '" . $this->icono_ . "'"; 
                     $SC_ex_update = true; 
                  } 
                  $this->icono_ = "";
              } 
              else 
              { 
                  if ($this->icono_ != "none" && $this->icono_ != "") 
                  { 
                      $NM_conteudo =  $this->icono_;
                      if ($SC_ex_update || $SC_tem_cmp_update || $SC_ex_upd_or) 
                      { 
                          $temp_cmd_sql .= ", icono = '$NM_conteudo'" ; 
                      } 
                      else 
                      { 
                          $temp_cmd_sql .= " icono = '$NM_conteudo'" ; 
                          $SC_ex_update = true; 
                      } 
                  } 
                  else
                  {
                      $aDoNotUpdate[] = "icono_";
                  }
              } 
              if (!empty($temp_cmd_sql)) 
              { 
                  $comando .= $temp_cmd_sql;
              } 
              if ($this->icono__limpa == "S" || ($this->icono_ != "none" && $this->icono_ != "")) 
              { 
                  if ($SC_ex_upd_or) 
                  { 
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase)) 
                      { 
                          $comando_oracle .= ", icono = ''"; 
                      } 
                      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql)) 
                      { 
                          $comando_oracle .= ", icono = ''"; 
                      } 
                      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix)) 
                      { 
                          $comando_oracle .= ", icono = null"; 
                      } 
                      else 
                      { 
                          $comando_oracle .= ", icono = empty_blob()"; 
                      } 
                  } 
                  else 
                  { 
                      $SC_ex_upd_or = true; 
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase)) 
                      { 
                          $comando_oracle .= " icono = ''"; 
                      } 
                      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql)) 
                      { 
                          $comando_oracle .= " icono = ''"; 
                      } 
                      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix)) 
                      { 
                          $comando_oracle .= " icono = null"; 
                      } 
                      else 
                      { 
                          $comando_oracle .= " icono = empty_blob()"; 
                      } 
                  } 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_atributo = $this->id_atributo_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_atributo = $this->id_atributo_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_atributo = $this->id_atributo_ ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_atributo = $this->id_atributo_ ";  
              }  
              else  
              {
                  $comando .= " WHERE id_atributo = $this->id_atributo_ ";  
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
                                  form_atributos_etiquetas_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  if ($this->icono__limpa == "S" && !in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) && !in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix)) 
                  { 
                      $_SESSION['scriptcase']['sc_sql_ult_comando'] = "UpdateBlob($this->Ini->nm_tabela, \"icono\", \"\",  \"id_atributo = $this->id_atributo_\")"; 
                      $rs = $this->Db->UpdateBlob($this->Ini->nm_tabela, "icono", "",  "id_atributo = $this->id_atributo_"); 
                  } 
                  else 
                  { 
                      if ($this->icono_ != "none" && $this->icono_ != "") 
                      { 
                          $_SESSION['scriptcase']['sc_sql_ult_comando'] = "UpdateBlob($this->Ini->nm_tabela, \"icono\", $this->icono_,  \"id_atributo = $this->id_atributo_\")"; 
                          $rs = $this->Db->UpdateBlob($this->Ini->nm_tabela, "icono", $this->icono_,  "id_atributo = $this->id_atributo_"); 
                      } 
                  } 
                  if ($rs === false) 
                  { 
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_updt'], $this->Db->ErrorMsg()); 
                      $this->NM_rollback_db(); 
                      if ($this->NM_ajax_flag)
                      {
                          form_atributos_etiquetas_pack_ajax_response();
                      }
                      exit;  
                  }   
              }   
              if ($this->icono__limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['icono__salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          $this->descripcion_ = $this->descripcion__before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['db_changed'] = true;

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_atributo_'])) { $this->id_atributo_ = $NM_val_form['id_atributo_']; }
              elseif (isset($this->id_atributo_)) { $this->nm_limpa_alfa($this->id_atributo_); }
              if     (isset($NM_val_form) && isset($NM_val_form['descripcion_'])) { $this->descripcion_ = $NM_val_form['descripcion_']; }
              elseif (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('descripcion_', 'id_atributo_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['descripcion_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['icono_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['id_atributo_' . $this->nmgp_refresh_row] = 'on';


                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_atributo, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if ($bInsertOk)
          { 
              $_test_file = $this->fetchUniqueUploadName($this->icono__scfile_name, $dir_file, "icono_");
              if (trim($this->icono__scfile_name) != $_test_file)
              {
                  $this->icono__scfile_name = $_test_file;
                  $this->icono_ = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_etiqueta, descripcion, icono) VALUES ($this->id_etiqueta_, '$this->descripcion_', '$this->icono_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_etiqueta, descripcion, icono) VALUES ($this->id_etiqueta_, '$this->descripcion_', '$this->icono_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_etiqueta, descripcion, icono) VALUES ($this->id_etiqueta_, '$this->descripcion_', '$this->icono_')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_etiqueta, descripcion, icono) VALUES (" . $NM_seq_auto . "$this->id_etiqueta_, '$this->descripcion_', EMPTY_BLOB())"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_etiqueta, descripcion, icono) VALUES (" . $NM_seq_auto . "$this->id_etiqueta_, '$this->descripcion_', null)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_etiqueta, descripcion, icono) VALUES (" . $NM_seq_auto . "$this->id_etiqueta_, '$this->descripcion_', '')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_etiqueta, descripcion, icono) VALUES (" . $NM_seq_auto . "$this->id_etiqueta_, '$this->descripcion_', '')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_etiqueta, descripcion, icono) VALUES (" . $NM_seq_auto . "$this->id_etiqueta_, '$this->descripcion_', '$this->icono_')"; 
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
                              form_atributos_etiquetas_pack_ajax_response();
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
                          form_atributos_etiquetas_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_atributo_ =  $rsy->fields[0];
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
                  $this->id_atributo_ = $rsy->fields[0];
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
                  $this->id_atributo_ = $rsy->fields[0];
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
                  $this->id_atributo_ = $rsy->fields[0];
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
                  $this->id_atributo_ = $rsy->fields[0];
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
                  $this->id_atributo_ = $rsy->fields[0];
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
                  $this->id_atributo_ = $rsy->fields[0];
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
                  $this->id_atributo_ = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  if (trim($this->icono_ ) != "") 
                  { 
                      $_SESSION['scriptcase']['sc_sql_ult_comando'] = "UpdateBlob(" . $this->Ini->nm_tabela . ",  icono , $this->icono_,  \"id_atributo = $this->id_atributo_\")"; 
                      $rs = $this->Db->UpdateBlob($this->Ini->nm_tabela, "icono", $this->icono_,  "id_atributo = $this->id_atributo_"); 
                      if ($rs === false)  
                      { 
                          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
                          $this->NM_rollback_db(); 
                          if ($this->NM_ajax_flag)
                          {
                              form_atributos_etiquetas_pack_ajax_response();
                          }
                          exit; 
                      }  
                  }  
              }  
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert]['descripcion_'] = $this->descripcion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert]['icono_'] = $this->icono_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert]['id_atributo_'] = $this->id_atributo_;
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
              if (isset($this->id_atributo_)) { $this->nm_limpa_alfa($this->id_atributo_); }
              if (isset($this->descripcion_)) { $this->nm_limpa_alfa($this->descripcion_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

                  $this->NM_ajax_info['fldList']['descripcion_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['descripcion_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->descripcion_)));
                  $this->NM_ajax_info['fldList']['descripcion_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_descripcion_);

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

   if ($this->icono_ != "" && $this->icono_ != "none")   
   { 
       $this->icono_ = $NM_val_form['icono_'];
       $out_icono_ = $this->Ini->path_imag_temp . "/sc_icono__" . $_SESSION['scriptcase']['sc_num_img'] . session_id() . ".gif" ;  
       $out1_icono_ = $out_icono_; 
       $arq_icono_ = fopen($this->Ini->root . $out_icono_, "w") ;  
       $img_pos_bm = strpos($this->icono_, "BM") ; 
       if (!$img_pos_bm === FALSE && $img_pos_bm == 78) 
       { 
           $this->icono_ = substr($this->icono_, $img_pos_bm) ; 
       } 
       fwrite($arq_icono_, $this->icono_) ;  
       fclose($arq_icono_) ;  
       $sc_obj_img = new nm_trata_img($this->Ini->root . $out_icono_);
       $this->nmgp_return_img['icono_'][0] = $sc_obj_img->getHeight();
       $this->nmgp_return_img['icono_'][1] = $sc_obj_img->getWidth();
       $_SESSION['scriptcase']['sc_num_img']++ ; 
       $out_icono_ = $this->Ini->path_imag_temp . "/sc_" . "icono__" . $_SESSION['scriptcase']['sc_num_img'] . session_id() . ".gif" ; 
       $_SESSION['scriptcase']['sc_num_img']++ ; 
       if (!$this->Ini->Gd_missing)
       { 
           $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_icono_);
           $sc_obj_img->setWidth(45);
           $sc_obj_img->setHeight(45);
           $sc_obj_img->setManterAspecto(true);
           $sc_obj_img->createImg($this->Ini->root . $out_icono_);
       } 
       else 
       { 
           $out_icono_ = $out1_icono_;
       } 
       $_SESSION['scriptcase']['sc_num_img']++ ; 
   } 
   if ($this->Embutida_ronly)
   {
       $this->NM_ajax_info['fldList']['icono_' . $this->nmgp_refresh_row]['keepImg'] = 'S';
   }
                  $this->NM_ajax_info['fldList']['icono_' . $this->nmgp_refresh_row]['imgFile'] = $out_icono_;
                  $this->NM_ajax_info['fldList']['icono_' . $this->nmgp_refresh_row]['imgOrig'] = $out1_icono_;
                  $this->NM_ajax_info['fldList']['icono_' . $this->nmgp_refresh_row]['type']    = 'imagem';
                  $this->NM_ajax_info['fldList']['icono_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->icono_)));
                  $this->NM_ajax_info['fldList']['icono_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_icono_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['icono_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['icono_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['icono_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['icono_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

                  $this->NM_ajax_info['fldList']['id_atributo_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['id_atributo_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->id_atributo_)));
                  $this->NM_ajax_info['fldList']['id_atributo_' . $this->nmgp_refresh_row]['labList'] = array($tmpLabel_id_atributo_);

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_atributo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_atributo_' . $this->nmgp_refresh_row] = "on";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['id_atributo_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['id_atributo_' . $this->nmgp_refresh_row] = "on";
                      }
                  }


                  $this->nm_tira_formatacao();

                  $this->NM_ajax_info['closeLine'] = $this->nmgp_refresh_row;
              }
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['return_edit'] = "new";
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
          $this->id_atributo_ = substr($this->Db->qstr($this->id_atributo_), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_atributo = $this->id_atributo_ "); 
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
                          form_atributos_etiquetas_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'] + 1; 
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['parms'] = "id_atributo_?#?$this->id_atributo_?@?"; 
      }
      $this->nmgp_dados_form['icono_'] = ""; 
      $this->icono__limpa = ""; 
      $this->icono__salva = ""; 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_atributo_ = substr($this->Db->qstr($this->id_atributo_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['form_atributos_etiquetas']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_form_atributos_etiquetas = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter'] . ")";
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
          if (null != $this->id_atributo_)
          {
              $aNewWhereCond[] = "id_atributo = " . $this->id_atributo_;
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_form_atributos_etiquetas = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'] = $qt_geral_reg_form_atributos_etiquetas;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = 0; 
          } 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_atributo_))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_atributo < $this->id_atributo_ "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_atributo < $this->id_atributo_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_atributo < $this->id_atributo_ "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_atributo < $this->id_atributo_ "; 
              }
              else  
              {
                  $Key_Where = "id_atributo < $this->id_atributo_ "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_atributos_etiquetas = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_atributos_etiquetas) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] > $qt_geral_reg_form_atributos_etiquetas)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = $qt_geral_reg_form_atributos_etiquetas - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = ($qt_geral_reg_form_atributos_etiquetas + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_I_E'] = 0; 
      }
      $Cmps_ord_def = array();
      $sc_order_by  = "";
      $sc_order_by = "id_atributo";
      $sc_order_by = str_replace("order by ", "", $sc_order_by);
      $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
      if (!empty($sc_order_by))
      {
          $sc_order_by = " order by $sc_order_by "; 
      }
      if ($this->nmgp_opcao == "ordem" && in_array($this->nmgp_ordem, $Cmps_ord_def)) 
      { 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_atributo, id_etiqueta, descripcion, icono from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id_atributo, id_etiqueta, descripcion, icono from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_atributo, id_etiqueta, descripcion, icono from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_atributo, id_etiqueta, descripcion, LOTOFILE(icono, '" . $this->Ini->root . $this->Ini->path_imag_temp . "/sc_blob_icono', 'client') from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id_atributo, id_etiqueta, descripcion, icono from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start']) ;  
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
          if ($rs->EOF && !$this->proc_fast_search && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter'])) 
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "R")
              { 
                  $this->sc_max_reg++;
              } 
              }
              $this->id_atributo_ = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_atributo_'] = $this->id_atributo_;
              $this->id_etiqueta_ = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_etiqueta_'] = $this->id_etiqueta_;
              $this->descripcion_ = $rs->fields[2] ; 
              $this->nmgp_dados_select['descripcion_'] = $this->descripcion_;
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $this->icono_ = $this->Db->BlobDecode($rs->fields[3]) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  if(isset($rs->fields[3]) && !empty($rs->fields[3]) && is_file($rs->fields[3])) 
                  { 
                     $this->icono_ = file_get_contents($rs->fields[3]); 
                  }else 
                  { 
                     $this->icono_ = ''; 
                  } 
              } 
              else
              { 
                  $this->icono_ = $rs->fields[3] ; 
              } 
              $this->nmgp_dados_select['icono_'] = $this->icono_;
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_atributo_ = (string)$this->id_atributo_; 
              $this->id_etiqueta_ = (string)$this->id_etiqueta_; 
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['parms'] = "id_atributo_?#?$this->id_atributo_?@?";
              } 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sub_dir'][0]  = "";
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['descripcion_'] =  $this->descripcion_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['icono_'] =  $this->icono_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['icono__limpa'] =  $this->icono__limpa; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['id_atributo_'] =  $this->id_atributo_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['id_etiqueta_'] =  $this->id_etiqueta_; 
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
          ksort ($this->form_vert_form_atributos_etiquetas); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] < (($qt_geral_reg_form_atributos_etiquetas + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opcao'] = '';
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
              $this->id_atributo_ = "";  
              $this->descripcion_ = "";  
              $this->icono_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['descripcion_'] =  $this->descripcion_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['icono_'] =  $this->icono_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['icono__limpa'] =  $this->icono__limpa; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['id_atributo_'] =  $this->id_atributo_; 
             $this->form_vert_form_atributos_etiquetas[$sc_seq_vert]['id_etiqueta_'] =  $this->id_etiqueta_; 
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
       $this->SC_log_arr['keys']['id_atributo'] =  $this->id_atributo_;
   }
// 
   function NM_gera_log_old($sc_seq_vert) 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['id_etiqueta']['0'] =  $nmgp_dados_select['id_etiqueta_'];
           $this->SC_log_arr['fields']['descripcion']['0'] =  $nmgp_dados_select['descripcion_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_etiqueta']['1'] =  $this->id_etiqueta_;
       $this->SC_log_arr['fields']['descripcion']['1'] =  $this->descripcion_;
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_atributos_etiquetas_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['table_refresh'] = true;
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['csrf_token'];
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
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_atributos_etiquetas_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "id_atributo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_id_etiqueta_($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "id_etiqueta", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "descripcion", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_atributos_etiquetas = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['total'] = $qt_geral_reg_form_atributos_etiquetas;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_atributos_etiquetas_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_atributos_etiquetas_pack_ajax_response();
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
      $nm_numeric[] = "id_atributo";$nm_numeric[] = "id_etiqueta";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['decimal_db'] == ".")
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
   function SC_lookup_id_etiqueta_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, id_etiquetasf FROM etiquetasf WHERE (nombre LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "form_atributos_etiquetas_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_atributos_etiquetas_fim.php";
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
       form_atributos_etiquetas_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_atributos_etiquetas']['masterValue']);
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
}
?>

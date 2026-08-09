<?php
//
class detalle_remisiones_apl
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
                                'event_field'       => '',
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
   var $codbar_;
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
   var $form_vert_detalle_remisiones = array();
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
          if (isset($this->NM_ajax_info['param']['cantidad_']))
          {
              $this->cantidad_ = $this->NM_ajax_info['param']['cantidad_'];
          }
          if (isset($this->NM_ajax_info['param']['codbar_']))
          {
              $this->codbar_ = $this->NM_ajax_info['param']['codbar_'];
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
          if (isset($this->NM_ajax_info['param']['id_']))
          {
              $this->id_ = $this->NM_ajax_info['param']['id_'];
          }
          if (isset($this->NM_ajax_info['param']['idcausacion_']))
          {
              $this->idcausacion_ = $this->NM_ajax_info['param']['idcausacion_'];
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
          if (isset($this->NM_ajax_info['param']['observacion_']))
          {
              $this->observacion_ = $this->NM_ajax_info['param']['observacion_'];
          }
          if (isset($this->NM_ajax_info['param']['recibida_']))
          {
              $this->recibida_ = $this->NM_ajax_info['param']['recibida_'];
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
      $this->sc_conv_var['codbar'] = "codbar_";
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
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['embutida_parms']);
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
                 nm_limpa_str_detalle_remisiones($cadapar[1]);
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
              $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new detalle_remisiones_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['initialize'])
          {
              $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['detalle_remisiones']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['detalle_remisiones']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['detalle_remisiones'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['detalle_remisiones']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['detalle_remisiones']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('detalle_remisiones') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['detalle_remisiones']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - _tmp_detalle_orden_compra";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "detalle_remisiones")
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



      $_SESSION['scriptcase']['error_icon']['detalle_remisiones']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['detalle_remisiones'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['detalle_remisiones']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['detalle_remisiones'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['detalle_remisiones'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field . "_"] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field . "_"] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field . "_"] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['exit'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("detalle_remisiones", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'detalle_remisiones_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'detalle_remisiones_help.txt');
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
          require_once($this->Ini->path_embutida . 'detalle_remisiones/detalle_remisiones_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "detalle_remisiones_erro.class.php"); 
      }
      $this->Erro      = new detalle_remisiones_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_max_reg']) && strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_max_reg']) == "all")
      {
          $this->form_paginacao = "total";
      }
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao']))
         { 
             if ($this->id_ != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['final'];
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
      $this->NM_case_insensitive = (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) ? true : false;
      $this->sc_evento = $this->nmgp_opcao;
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
      //-- cantidad_
      $this->field_config['cantidad_']               = array();
      $this->field_config['cantidad_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cantidad_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cantidad_']['symbol_dec'] = '';
      $this->field_config['cantidad_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cantidad_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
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
      //-- id_
      $this->field_config['id_']               = array();
      $this->field_config['id_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_']['symbol_dec'] = '';
      $this->field_config['id_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- faltante_
      $this->field_config['faltante_']               = array();
      $this->field_config['faltante_']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['faltante_']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['faltante_']['symbol_dec'] = '';
      $this->field_config['faltante_']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['faltante_']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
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
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $GLOBALS, $Campos_Crit, $Campos_Falta, $Campos_Erros, $sc_seq_vert, $sc_check_incl, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Gera_log_access'] = false;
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_max_reg'] = $this->nmgp_max_line;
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opc_edit'] = true;  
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
         detalle_remisiones_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'backup_line' == $this->NM_ajax_opcao)
      {
         $this->nmgp_opcao = "igual";
         $this->nm_tira_formatacao();
         $this->nm_select_banco();
         $this->ajax_return_values();
         $this->NM_close_db();
         detalle_remisiones_pack_ajax_response();
         exit;
      }
      if ($this->NM_ajax_flag && 'submit_form' == $this->NM_ajax_opcao)
      {
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->idcausacion_)) { $this->nm_limpa_alfa($this->idcausacion_); }
         if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
         if (isset($this->cantidad_)) { $this->nm_limpa_alfa($this->cantidad_); }
         if (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
         if (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
         if (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
         if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
         if (isset($this->observacion_)) { $this->nm_limpa_alfa($this->observacion_); }
         if (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
         if (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
         if (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
         if (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
         if (isset($this->Sc_num_lin_alt) && $this->Sc_num_lin_alt > 0) 
         {
             $sc_seq_vert = $this->Sc_num_lin_alt;
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert];
             $this->faltante_ = $this->nmgp_dados_form['faltante_']; 
             $this->sobrante_ = $this->nmgp_dados_form['sobrante_']; 
             $this->consecutivotmp_ = $this->nmgp_dados_form['consecutivotmp_']; 
             $this->genera_ = $this->nmgp_dados_form['genera_']; 
             $this->ref_pro_ = $this->nmgp_dados_form['ref_pro_']; 
             $this->id_ordenc_ = $this->nmgp_dados_form['id_ordenc_']; 
             if ($this->nmgp_opcao == "incluir"){$this->codbar_ = $this->nmgp_dados_form['codbar_'];} 
         }
         $this->controle_form_vert();
         if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
         {
             $this->NM_rollback_db();
              if ($this->NM_ajax_flag)
              {
                  if (!isset($this->NM_ajax_info['errList']['geral_detalle_remisiones']) || !is_array($this->NM_ajax_info['errList']['geral_detalle_remisiones']))
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones'] = array();
                  }
                  if ($Campos_Crit != "")
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones'][] = $Campos_Crit;
                  }
                  if (!empty($Campos_Falta))
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones'][] = $this->Formata_Campos_Falta($Campos_Falta);
                  }
                  if ($this->Campos_Mens_erro != "")
                  {
                      $this->NM_ajax_info['errList']['geral_detalle_remisiones'][] = $this->Campos_Mens_erro;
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
             $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_atualiz'] == "ok")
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
         detalle_remisiones_pack_ajax_response();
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
          if ('validate_nombre_art_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombre_art_');
          }
          if ('validate_un_medida_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'un_medida_');
          }
          if ('validate_cantidad_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cantidad_');
          }
          if ('validate_recibida_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'recibida_');
          }
          if ('validate_valor_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_');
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
          if ('validate_observacion_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'observacion_');
          }
          if ('validate_codbar_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codbar_');
          }
          if ('validate_idcausacion_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'idcausacion_');
          }
          if ('validate_id_' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_');
          }
          detalle_remisiones_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_articulo_' == substr($this->NM_ajax_opcao, 0, strlen('autocomp_articulo_')))
          {
              $this->articulo_ = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("articulo_");

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_id_ = $this->id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + '-' + parte_numero + '-' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND #upperI#referencia_anter + '-' + parte_numero + '-' + nombre#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,'-', parte_numero,'-', nombre) FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND #upperI#concat(referencia_anter,'-', parte_numero,'-', nombre)#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&'-'&parte_numero&'-'&nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND #upperI#referencia_anter&'-'&parte_numero&'-'&nombre#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND #upperI#referencia_anter||'-'||parte_numero||'-'||nombre#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + '-' + parte_numero + '-' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND #upperI#convert(char,referencia_anter) + '-' + parte_numero + '-' + nombre#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND #upperI#char(referencia_anter)||'-'||parte_numero||'-'||nombre#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND #upperI#referencia_anter||'-'||parte_numero||'-'||nombre#upperF# LIKE '%" . substr($this->Db->qstr(sc_strtoupper($this->articulo_)), 1, -1) . "%' ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->articulo_ = $old_value_articulo_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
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
              $aLookup[] = array(detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'][] = $rs->fields[0];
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
          detalle_remisiones_pack_ajax_response();
          exit;
      }
      while ($sc_contr_vert > $sc_seq_vert) 
      { 
         $Campos_Crit  = "";
         $Campos_Falta = array();
         $Campos_Erros = array();
         if ($this->nmgp_opcao == "recarga" && !isset($GLOBALS["codbar_" . $sc_seq_vert]))
         { 
             $GLOBALS["codbar_" . $sc_seq_vert] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['codbar_'];
         } 
         if ($this->nmgp_opcao == "recarga" && !isset($GLOBALS["dpp_art_" . $sc_seq_vert]))
         { 
             $GLOBALS["dpp_art_" . $sc_seq_vert] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['dpp_art_'];
         } 
         $this->articulo_ = $GLOBALS["articulo_" . $sc_seq_vert]; 
         $this->nombre_art_ = $GLOBALS["nombre_art_" . $sc_seq_vert]; 
         $this->un_medida_ = $GLOBALS["un_medida_" . $sc_seq_vert]; 
         $this->cantidad_ = $GLOBALS["cantidad_" . $sc_seq_vert]; 
         $this->recibida_ = $GLOBALS["recibida_" . $sc_seq_vert]; 
         $this->valor_ = $GLOBALS["valor_" . $sc_seq_vert]; 
         $this->dscto_ = $GLOBALS["dscto_" . $sc_seq_vert]; 
         $this->dpp_art_ = $GLOBALS["dpp_art_" . $sc_seq_vert]; 
         $this->iva_ = $GLOBALS["iva_" . $sc_seq_vert]; 
         $this->total_ = $GLOBALS["total_" . $sc_seq_vert]; 
         $this->observacion_ = $GLOBALS["observacion_" . $sc_seq_vert]; 
         $this->codbar_ = $GLOBALS["codbar_" . $sc_seq_vert]; 
         $this->idcausacion_ = $GLOBALS["idcausacion_" . $sc_seq_vert]; 
         $this->id_ = $GLOBALS["id_" . $sc_seq_vert]; 
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]))
         {
             $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert];
             $this->faltante_ = $this->nmgp_dados_form['faltante_']; 
             $this->sobrante_ = $this->nmgp_dados_form['sobrante_']; 
             $this->consecutivotmp_ = $this->nmgp_dados_form['consecutivotmp_']; 
             $this->genera_ = $this->nmgp_dados_form['genera_']; 
             $this->ref_pro_ = $this->nmgp_dados_form['ref_pro_']; 
             $this->id_ordenc_ = $this->nmgp_dados_form['id_ordenc_']; 
             if ($this->nmgp_opcao == "incluir"){$this->codbar_ = $this->nmgp_dados_form['codbar_'];} 
         }
         if (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
         if (isset($this->idcausacion_)) { $this->nm_limpa_alfa($this->idcausacion_); }
         if (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
         if (isset($this->cantidad_)) { $this->nm_limpa_alfa($this->cantidad_); }
         if (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
         if (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
         if (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
         if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
         if (isset($this->observacion_)) { $this->nm_limpa_alfa($this->observacion_); }
         if (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
         if (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
         if (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
         if (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'])) 
         {
            $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert];
         }
         if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'])) 
         {
            $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert];
         }
         if ($this->nmgp_opcao != "recarga" && in_array($sc_seq_vert, $sc_check_excl))
         {
             $this->nmgp_opcao = "excluir";
         }
         if ($this->nmgp_opcao == "incluir" && !in_array($sc_seq_vert, $sc_check_incl))
         { }
         else
         {
             if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['codbar_']) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_disabled'][$sc_seq_vert]['codbar_']))
             { 
                 $this->codbar_ = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['codbar_'];
             } 
             if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['dpp_art_']) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_disabled'][$sc_seq_vert]['dpp_art_']))
             { 
                 $this->dpp_art_ = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['dpp_art_'];
             } 
             $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_disabled'] = array();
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
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['nombre_art_'] =  $this->nombre_art_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['un_medida_'] =  $this->un_medida_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['cantidad_'] =  $this->cantidad_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['recibida_'] =  $this->recibida_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['valor_'] =  $this->valor_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['dscto_'] =  $this->dscto_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['dpp_art_'] =  $this->dpp_art_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['iva_'] =  $this->iva_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['observacion_'] =  $this->observacion_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['codbar_'] =  $this->codbar_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['idcausacion_'] =  $this->idcausacion_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['faltante_'] =  $this->faltante_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['sobrante_'] =  $this->sobrante_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['consecutivotmp_'] =  $this->consecutivotmp_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['genera_'] =  $this->genera_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['ref_pro_'] =  $this->ref_pro_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['id_ordenc_'] =  $this->id_ordenc_; 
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

          if ($this->sc_after_all_insert) {
          $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->actualiza_causacion();

if ($this->NM_ajax_flag && isset($this->nmgp_refresh_row) && !empty($this->nmgp_refresh_row)) {
    $this->sc_ajax_javascript('nm_field_disabled', array("codbar_=", "", $this->nmgp_refresh_row));
}
else {
    $this->sc_ajax_javascript('nm_field_disabled', array("codbar_=", ""));
}
;
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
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
          detalle_remisiones_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'table_refresh' == $this->NM_ajax_opcao)
      {
          $this->nm_gera_html();
          $this->NM_ajax_info['tableRefresh'] = NM_charset_to_utf8($this->Table_refresh . $this->New_Line) . '</table>';
          $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
          $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          $this->NM_ajax_info['rsSize'] = sizeof($this->form_vert_detalle_remisiones);
          $this->NM_ajax_info['fldList']['id_']['keyVal'] = sc_htmlentities($this->nmgp_dados_form['id_']);
          $this->NM_close_db();
          detalle_remisiones_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_articulo__onchange' == $this->NM_ajax_opcao)
          {
              $this->articulo__onChange();
          }
          if ('event_dpp_art__onchange' == $this->NM_ajax_opcao)
          {
              $this->dpp_art__onChange();
          }
          if ('event_dscto__onchange' == $this->NM_ajax_opcao)
          {
              $this->dscto__onChange();
          }
          if ('event_iva__onchange' == $this->NM_ajax_opcao)
          {
              $this->iva__onChange();
          }
          if ('event_iva__onfocus' == $this->NM_ajax_opcao)
          {
              $this->iva__onFocus();
          }
          if ('event_recibida__onchange' == $this->NM_ajax_opcao)
          {
              $this->recibida__onChange();
          }
          if ('event_recibida__onfocus' == $this->NM_ajax_opcao)
          {
              $this->recibida__onFocus();
          }
          if ('event_valor__onchange' == $this->NM_ajax_opcao)
          {
              $this->valor__onChange();
          }
          $this->NM_close_db();
          detalle_remisiones_pack_ajax_response();
          exit;
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['recarga'] = $this->nmgp_opcao;
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_insert'] == "ok")
          {
              if ($this->sc_teve_incl && empty($sc_todas_Crit))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona(2); 
              }
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_atualiz'] == "ok")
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (isset($this->codbar_))
          { 
              $SV_codbar_ = $this->codbar_;
          } 
          if (isset($this->dpp_art_))
          { 
              $SV_dpp_art_ = $this->dpp_art_;
          } 
          $this->nm_tira_formatacao();
          if (isset($SV_codbar_) && $this->nmgp_opcao != "recarga")
          { 
              $this->codbar_ = $SV_codbar_;
          } 
          if (isset($SV_dpp_art_) && $this->nmgp_opcao != "recarga")
          { 
              $this->dpp_art_ = $SV_dpp_art_;
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              detalle_remisiones_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          return; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'detalle_remisiones', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'detalle_remisiones', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'detalle_remisiones', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               detalle_remisiones_pack_ajax_response();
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
           case 'articulo_':
               return "Ref. - Parte numero - Nombre";
               break;
           case 'nombre_art_':
               return "Nombre";
               break;
           case 'un_medida_':
               return "Und.";
               break;
           case 'cantidad_':
               return "Cant. ";
               break;
           case 'recibida_':
               return "Cant. Recibida";
               break;
           case 'valor_':
               return "Valor";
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
           case 'observacion_':
               return "Observacion";
               break;
           case 'codbar_':
               return "Capturar Serial";
               break;
           case 'idcausacion_':
               return "Idcausacion";
               break;
           case 'id_':
               return "Id";
               break;
           case 'faltante_':
               return "Faltante";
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
           case 'ref_pro_':
               return "Ref. Prov";
               break;
           case 'id_ordenc_':
               return "Id Ordenc";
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
              if (!isset($this->NM_ajax_info['errList']['geral_detalle_remisiones']) || !is_array($this->NM_ajax_info['errList']['geral_detalle_remisiones']))
              {
                  $this->NM_ajax_info['errList']['geral_detalle_remisiones'] = array();
              }
              $this->NM_ajax_info['errList']['geral_detalle_remisiones'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'articulo_' == $filtro)
        $this->ValidateField_articulo_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombre_art_' == $filtro)
        $this->ValidateField_nombre_art_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'un_medida_' == $filtro)
        $this->ValidateField_un_medida_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cantidad_' == $filtro)
        $this->ValidateField_cantidad_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'recibida_' == $filtro)
        $this->ValidateField_recibida_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_' == $filtro)
        $this->ValidateField_valor_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dscto_' == $filtro)
        $this->ValidateField_dscto_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dpp_art_' == $filtro)
        $this->ValidateField_dpp_art_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva_' == $filtro)
        $this->ValidateField_iva_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total_' == $filtro)
        $this->ValidateField_total_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'observacion_' == $filtro)
        $this->ValidateField_observacion_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'codbar_' == $filtro)
        $this->ValidateField_codbar_($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'idcausacion_' == $filtro)
        $this->ValidateField_idcausacion_($Campos_Crit, $Campos_Falta, $Campos_Erros);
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
      nm_limpa_numero($this->articulo_, $this->field_config['articulo_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->articulo_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->articulo_) > $iTestSize)  
              { 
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['php_cmp_required']['articulo_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['php_cmp_required']['articulo_'] == "on") 
           { 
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
    } // ValidateField_articulo_

    function ValidateField_nombre_art_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nombre_art_) > 255) 
          { 
              $Campos_Crit .= "Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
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
    } // ValidateField_nombre_art_

    function ValidateField_un_medida_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
               if (!empty($this->un_medida_) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']) && !in_array($this->un_medida_, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']))
               {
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
    } // ValidateField_un_medida_

    function ValidateField_cantidad_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->cantidad_ == "")  
      { 
          $this->cantidad_ = 0;
          $this->sc_force_zero[] = 'cantidad_';
      } 
      nm_limpa_numero($this->cantidad_, $this->field_config['cantidad_']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cantidad_ != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cantidad_) > $iTestSize)  
              { 
                  $Campos_Crit .= "Cant. : " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cantidad_']))
                  {
                      $Campos_Erros['cantidad_'] = array();
                  }
                  $Campos_Erros['cantidad_'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cantidad_']) || !is_array($this->NM_ajax_info['errList']['cantidad_']))
                  {
                      $this->NM_ajax_info['errList']['cantidad_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cantidad_'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cantidad_, 11, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Cant. ; " ; 
                  if (!isset($Campos_Erros['cantidad_']))
                  {
                      $Campos_Erros['cantidad_'] = array();
                  }
                  $Campos_Erros['cantidad_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cantidad_']) || !is_array($this->NM_ajax_info['errList']['cantidad_']))
                  {
                      $this->NM_ajax_info['errList']['cantidad_'] = array();
                  }
                  $this->NM_ajax_info['errList']['cantidad_'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_cantidad_

    function ValidateField_recibida_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->recibida_ == "")  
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
              if ($teste_validade->Valor($this->recibida_, 9, 2, 0, 0, "N") == false)  
              { 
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
    } // ValidateField_recibida_

    function ValidateField_valor_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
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
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['php_cmp_required']['valor_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['php_cmp_required']['valor_'] == "on") 
           { 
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
    } // ValidateField_valor_

    function ValidateField_dscto_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->dscto_ == "")  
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
    } // ValidateField_dscto_

    function ValidateField_dpp_art_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->dpp_art_ == "")  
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
    } // ValidateField_dpp_art_

    function ValidateField_iva_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->iva_ == "")  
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
    } // ValidateField_iva_

    function ValidateField_total_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->total_ == "")  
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
    } // ValidateField_total_

    function ValidateField_observacion_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['php_cmp_required']['observacion_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['php_cmp_required']['observacion_'] == "on")) 
      { 
          if ($this->observacion_ == "")  
          { 
              $Campos_Falta[] =  "Observacion" ; 
              if (!isset($Campos_Erros['observacion_']))
              {
                  $Campos_Erros['observacion_'] = array();
              }
              $Campos_Erros['observacion_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['observacion_']) || !is_array($this->NM_ajax_info['errList']['observacion_']))
                  {
                      $this->NM_ajax_info['errList']['observacion_'] = array();
                  }
                  $this->NM_ajax_info['errList']['observacion_'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->observacion_) > 32767) 
          { 
              $Campos_Crit .= "Observacion " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['observacion_']))
              {
                  $Campos_Erros['observacion_'] = array();
              }
              $Campos_Erros['observacion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['observacion_']) || !is_array($this->NM_ajax_info['errList']['observacion_']))
              {
                  $this->NM_ajax_info['errList']['observacion_'] = array();
              }
              $this->NM_ajax_info['errList']['observacion_'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_observacion_

    function ValidateField_codbar_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->codbar_) != "")  
          { 
          } 
      } 
    } // ValidateField_codbar_

    function ValidateField_idcausacion_(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->idcausacion_ == "")  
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
    } // ValidateField_idcausacion_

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
    $this->nmgp_dados_form['nombre_art_'] = $this->nombre_art_;
    $this->nmgp_dados_form['un_medida_'] = $this->un_medida_;
    $this->nmgp_dados_form['cantidad_'] = $this->cantidad_;
    $this->nmgp_dados_form['recibida_'] = $this->recibida_;
    $this->nmgp_dados_form['valor_'] = $this->valor_;
    $this->nmgp_dados_form['dscto_'] = $this->dscto_;
    $this->nmgp_dados_form['dpp_art_'] = $this->dpp_art_;
    $this->nmgp_dados_form['iva_'] = $this->iva_;
    $this->nmgp_dados_form['total_'] = $this->total_;
    $this->nmgp_dados_form['observacion_'] = $this->observacion_;
    $this->nmgp_dados_form['codbar_'] = $this->codbar_;
    $this->nmgp_dados_form['idcausacion_'] = $this->idcausacion_;
    $this->nmgp_dados_form['id_'] = $this->id_;
    $this->nmgp_dados_form['faltante_'] = $this->faltante_;
    $this->nmgp_dados_form['sobrante_'] = $this->sobrante_;
    $this->nmgp_dados_form['consecutivotmp_'] = $this->consecutivotmp_;
    $this->nmgp_dados_form['genera_'] = $this->genera_;
    $this->nmgp_dados_form['ref_pro_'] = $this->ref_pro_;
    $this->nmgp_dados_form['id_ordenc_'] = $this->id_ordenc_;
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->articulo_, $this->field_config['articulo_']['symbol_grp']) ; 
      nm_limpa_numero($this->cantidad_, $this->field_config['cantidad_']['symbol_grp']) ; 
      if (!empty($this->field_config['recibida_']['symbol_dec']))
      {
         nm_limpa_valor($this->recibida_, $this->field_config['recibida_']['symbol_dec'], $this->field_config['recibida_']['symbol_grp']);
      }
      if (!empty($this->field_config['valor_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp'], $this->field_config['valor_']['symbol_mon']);
         nm_limpa_valor($this->valor_, $this->field_config['valor_']['symbol_dec'], $this->field_config['valor_']['symbol_grp']);
      }
      if (!empty($this->field_config['dscto_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp'], $this->field_config['dscto_']['symbol_mon']);
         nm_limpa_valor($this->dscto_, $this->field_config['dscto_']['symbol_dec'], $this->field_config['dscto_']['symbol_grp']);
      }
      if (!empty($this->field_config['dpp_art_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp'], $this->field_config['dpp_art_']['symbol_mon']);
         nm_limpa_valor($this->dpp_art_, $this->field_config['dpp_art_']['symbol_dec'], $this->field_config['dpp_art_']['symbol_grp']);
      }
      if (!empty($this->field_config['iva_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp'], $this->field_config['iva_']['symbol_mon']);
         nm_limpa_valor($this->iva_, $this->field_config['iva_']['symbol_dec'], $this->field_config['iva_']['symbol_grp']);
      }
      if (!empty($this->field_config['total_']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp'], $this->field_config['total_']['symbol_mon']);
         nm_limpa_valor($this->total_, $this->field_config['total_']['symbol_dec'], $this->field_config['total_']['symbol_grp']);
      }
      nm_limpa_numero($this->idcausacion_, $this->field_config['idcausacion_']['symbol_grp']) ; 
      nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      nm_limpa_numero($this->faltante_, $this->field_config['faltante_']['symbol_grp']) ; 
      nm_limpa_numero($this->sobrante_, $this->field_config['sobrante_']['symbol_grp']) ; 
      nm_limpa_numero($this->consecutivotmp_, $this->field_config['consecutivotmp_']['symbol_grp']) ; 
      nm_limpa_numero($this->genera_, $this->field_config['genera_']['symbol_grp']) ; 
      nm_limpa_numero($this->id_ordenc_, $this->field_config['id_ordenc_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "cantidad_")
      {
          nm_limpa_numero($this->cantidad_, $this->field_config['cantidad_']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_")
      {
          nm_limpa_numero($this->id_, $this->field_config['id_']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "faltante_")
      {
          nm_limpa_numero($this->faltante_, $this->field_config['faltante_']['symbol_grp']) ; 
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
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
      if ('' !== $this->articulo_ || (!empty($format_fields) && isset($format_fields['articulo_'])))
      {
          nmgp_Form_Num_Val($this->articulo_, $this->field_config['articulo_']['symbol_grp'], $this->field_config['articulo_']['symbol_dec'], "0", "S", $this->field_config['articulo_']['format_neg'], "", "", "-", $this->field_config['articulo_']['symbol_fmt']) ; 
      }
      if ('' !== $this->cantidad_ || (!empty($format_fields) && isset($format_fields['cantidad_'])))
      {
          nmgp_Form_Num_Val($this->cantidad_, $this->field_config['cantidad_']['symbol_grp'], $this->field_config['cantidad_']['symbol_dec'], "0", "S", $this->field_config['cantidad_']['format_neg'], "", "", "-", $this->field_config['cantidad_']['symbol_fmt']) ; 
      }
      if ('' !== $this->recibida_ || (!empty($format_fields) && isset($format_fields['recibida_'])))
      {
          nmgp_Form_Num_Val($this->recibida_, $this->field_config['recibida_']['symbol_grp'], $this->field_config['recibida_']['symbol_dec'], "2", "S", $this->field_config['recibida_']['format_neg'], "", "", "-", $this->field_config['recibida_']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor_ || (!empty($format_fields) && isset($format_fields['valor_'])))
      {
          nmgp_Form_Num_Val($this->valor_, $this->field_config['valor_']['symbol_grp'], $this->field_config['valor_']['symbol_dec'], "2", "S", $this->field_config['valor_']['format_neg'], "", "", "-", $this->field_config['valor_']['symbol_fmt']) ; 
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
              $this->NM_ajax_info['fldList']['id_']['keyVal'] = detalle_remisiones_pack_protect_string($this->nmgp_dados_form['id_']);
          }
   } // ajax_return_values
   function ajax_return_values_all_vert()
   {
          if (isset($this->nmgp_refresh_fields) && isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row] = $this->NM_ajax_info['param'];
              if ((isset($this->Embutida_ronly) && $this->Embutida_ronly) || $this->NM_ajax_force_values)
              {
                  if (isset($this->NM_ajax_changed['articulo_']) && $this->NM_ajax_changed['articulo_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['articulo_'] = $this->articulo_;
                  }
                  if (isset($this->NM_ajax_changed['nombre_art_']) && $this->NM_ajax_changed['nombre_art_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['nombre_art_'] = $this->nombre_art_;
                  }
                  if (isset($this->NM_ajax_changed['un_medida_']) && $this->NM_ajax_changed['un_medida_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['un_medida_'] = $this->un_medida_;
                  }
                  if (isset($this->NM_ajax_changed['cantidad_']) && $this->NM_ajax_changed['cantidad_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['cantidad_'] = $this->cantidad_;
                  }
                  if (isset($this->NM_ajax_changed['recibida_']) && $this->NM_ajax_changed['recibida_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['recibida_'] = $this->recibida_;
                  }
                  if (isset($this->NM_ajax_changed['valor_']) && $this->NM_ajax_changed['valor_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['valor_'] = $this->valor_;
                  }
                  if (isset($this->NM_ajax_changed['dscto_']) && $this->NM_ajax_changed['dscto_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['dscto_'] = $this->dscto_;
                  }
                  if (isset($this->NM_ajax_changed['dpp_art_']) && $this->NM_ajax_changed['dpp_art_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['dpp_art_'] = $this->dpp_art_;
                  }
                  if (isset($this->NM_ajax_changed['iva_']) && $this->NM_ajax_changed['iva_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['iva_'] = $this->iva_;
                  }
                  if (isset($this->NM_ajax_changed['total_']) && $this->NM_ajax_changed['total_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['total_'] = $this->total_;
                  }
                  if (isset($this->NM_ajax_changed['observacion_']) && $this->NM_ajax_changed['observacion_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['observacion_'] = $this->observacion_;
                  }
                  if (isset($this->NM_ajax_changed['codbar_']) && $this->NM_ajax_changed['codbar_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['codbar_'] = $this->codbar_;
                  }
                  if (isset($this->NM_ajax_changed['idcausacion_']) && $this->NM_ajax_changed['idcausacion_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['idcausacion_'] = $this->idcausacion_;
                  }
                  if (isset($this->NM_ajax_changed['id_']) && $this->NM_ajax_changed['id_'])
                  {
                      $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['id_'] = $this->id_;
                  }
              }
          }
          if (isset($this->nmgp_refresh_row) && '' != $this->nmgp_refresh_row)
          {
              $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['nombre_art_'] = $this->nombre_art_;
              $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['observacion_'] = $this->observacion_;
              $this->form_vert_detalle_remisiones[$this->nmgp_refresh_row]['codbar_'] = $this->codbar_;
          }
          $this->NM_ajax_info['rsSize']            = sizeof($this->form_vert_detalle_remisiones);
          $this->NM_ajax_info['buttonDisplayVert'] = array();
          foreach($this->form_vert_detalle_remisiones as $sc_seq_vert => $aRecData)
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_id_ = $this->id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + '-' + parte_numero + '-' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,'-', parte_numero,'-', nombre) FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&'-'&parte_numero&'-'&nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + '-' + parte_numero + '-' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->articulo_ = $old_value_articulo_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'])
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
              $aLookup[] = array(detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'][] = $rs->fields[0];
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
               'valList' => array($aLookup[0][detalle_remisiones_pack_protect_string($aRecData['articulo_'])]),
              );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombre_art_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['nombre_art_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['nombre_art_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("un_medida_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['un_medida_']);
                  $aLookup = array();
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array(); 
}
$aLookup[] = array(detalle_remisiones_pack_protect_string('') => detalle_remisiones_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_articulo_ = $this->articulo_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, descripcion  FROM medidas  ORDER BY descripcion";

   $this->articulo_ = $old_value_articulo_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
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
              $aLookup[] = array(detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'][] = $rs->fields[0];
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
          $sSelComp = "name=\"un_medida_\"";
          if (isset($this->NM_ajax_info['select_html']['un_medida_']) && !empty($this->NM_ajax_info['select_html']['un_medida_']))
          {
              eval("\$sSelComp = \"" . $this->NM_ajax_info['select_html']['un_medida_'] . "\";");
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
              $this->NM_ajax_info['fldList']['un_medida_' . $sc_seq_vert]['valList'][$i] = detalle_remisiones_pack_protect_string($v);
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cantidad_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['cantidad_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['cantidad_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'label',
                       'valList' => array($sTmpValue),
                       );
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dscto_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['dscto_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['dscto_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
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
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("observacion_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['observacion_']);
                  $aLookup = array();
          $aLookupOrig = $aLookup;
                  $this->NM_ajax_info['fldList']['observacion_' . $sc_seq_vert] = array(
                       'row'    => $sc_seq_vert,
                       'type'    => 'text',
                       'valList' => array($this->form_encode_input($sTmpValue)),
                       );
              }
              if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("codbar_", $this->nmgp_refresh_fields)))
              {
                  $sTmpValue = NM_charset_to_utf8($aRecData['codbar_']);
                  $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png"))
          { 
              $codbar_ = "&nbsp;" ;  
          } 
          else 
          { 
              $codbar_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_barr_edit . "', '$this->nm_location', 'inputarticulocod*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]['articulo_'] . "*scoutcondition*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]['id_'] . "*scoutcausa_var*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]['idcausacion_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinS*scout', '', '_self', '0', '0', 'form_cod_barr')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $codbar_ . "</font></a>";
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['upload_dir'][$fieldName][] = $newName;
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
          $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codbar_ = $this->codbar_;
    $original_id_ = $this->id_;
    $original_un_medida_ = $this->un_medida_;
}
  

if ($this->id_  == NULL)     
{
    $this->nmgp_cmp_hidden["codbar_"] = "off"; $this->NM_ajax_info['fieldDisplay']['codbar_'] = 'off';
}
else      
{
    $this->nmgp_cmp_hidden["codbar_"] = "on"; $this->NM_ajax_info['fieldDisplay']['codbar_'] = 'on';
}

$this->sc_field_readonly("un_medida_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_codbar_ != $this->codbar_ || (isset($bFlagRead_codbar_) && $bFlagRead_codbar_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['codbar_' . $this->nmgp_refresh_row]['type']    = 'imagehtml';
        $this->NM_ajax_info['fldList']['codbar_' . $this->nmgp_refresh_row]['valList'] = array($this->codbar_);
        $this->NM_ajax_changed['codbar_'] = true;
    }
    if (($original_id_ != $this->id_ || (isset($bFlagRead_id_) && $bFlagRead_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['valList'] = array($this->id_);
        $this->NM_ajax_changed['id_'] = true;
    }
    if (($original_un_medida_ != $this->un_medida_ || (isset($bFlagRead_un_medida_) && $bFlagRead_un_medida_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['un_medida_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['un_medida_' . $this->nmgp_refresh_row]['valList'] = array($this->un_medida_);
        $this->NM_ajax_changed['un_medida_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
          }
  }
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_recibida_ = $this->recibida_;
    $original_un_medida_ = $this->un_medida_;
}
  $_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';



if($this->recibida_ >0)
	{
		if ($this->NM_ajax_flag && isset($this->nmgp_refresh_row) && !empty($this->nmgp_refresh_row)) {
    $this->sc_ajax_javascript('nm_field_disabled', array("dpp_art_=", "", $this->nmgp_refresh_row));
}
else {
    $this->sc_ajax_javascript('nm_field_disabled', array("dpp_art_=", ""));
}
;
	}
else
	{
		if ($this->NM_ajax_flag && isset($this->nmgp_refresh_row) && !empty($this->nmgp_refresh_row)) {
    $this->sc_ajax_javascript('nm_field_disabled', array("dpp_art_=disabled", "", $this->nmgp_refresh_row));
}
else {
    $this->sc_ajax_javascript('nm_field_disabled', array("dpp_art_=disabled", ""));
}
;
	}

$this->sc_field_readonly("un_medida_", 'on', (isset($sc_seq_vert) ? $sc_seq_vert : ''));
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_recibida_ != $this->recibida_ || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['recibida_' . $this->nmgp_refresh_row]['valList'] = array($this->recibida_);
        $this->NM_ajax_changed['recibida_'] = true;
    }
    if (($original_un_medida_ != $this->un_medida_ || (isset($bFlagRead_un_medida_) && $bFlagRead_un_medida_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['un_medida_' . $this->nmgp_refresh_row]['type']    = 'select';
        $this->NM_ajax_info['fldList']['un_medida_' . $this->nmgp_refresh_row]['valList'] = array($this->un_medida_);
        $this->NM_ajax_changed['un_medida_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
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
      $this->dscto_ = str_replace($sc_parm1, $sc_parm2, $this->dscto_); 
      $this->dpp_art_ = str_replace($sc_parm1, $sc_parm2, $this->dpp_art_); 
      $this->iva_ = str_replace($sc_parm1, $sc_parm2, $this->iva_); 
      $this->total_ = str_replace($sc_parm1, $sc_parm2, $this->total_); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->recibida_ = "'" . $this->recibida_ . "'";
      $this->valor_ = "'" . $this->valor_ . "'";
      $this->dscto_ = "'" . $this->dscto_ . "'";
      $this->dpp_art_ = "'" . $this->dpp_art_ . "'";
      $this->iva_ = "'" . $this->iva_ . "'";
      $this->total_ = "'" . $this->total_ . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->recibida_ = str_replace("'", "", $this->recibida_); 
      $this->valor_ = str_replace("'", "", $this->valor_); 
      $this->dscto_ = str_replace("'", "", $this->dscto_); 
      $this->dpp_art_ = str_replace("'", "", $this->dpp_art_); 
      $this->iva_ = str_replace("'", "", $this->iva_); 
      $this->total_ = str_replace("'", "", $this->total_); 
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
      $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcausacion_ = $this->idcausacion_;
}
  $_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

 
      $nm_select = "select p.state from _tmp_remisiones as p where p.id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idcausacion_ != "")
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

$estd=$this->ds[0][0];

if($estd==1)
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Factura de compra ya se encuentra finalizada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Factura de compra ya se encuentra finalizada";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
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
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_articulo_ = $this->articulo_;
    $original_dscto_ = $this->dscto_;
    $original_idcausacion_ = $this->idcausacion_;
    $original_iva_ = $this->iva_;
    $original_recibida_ = $this->recibida_;
    $original_total_ = $this->total_;
    $original_valor_ = $this->valor_;
}
  $_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';


 
      $nm_select = "select p.state from _tmp_remisiones as p where p.id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idcausacion_ != "")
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

$estd=$this->ds[0][0];

if($estd==1)
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Factura de compra ya se encuentra finalizada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Factura de compra ya se encuentra finalizada";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
$this->calculoiva();
$this->calculo_total();
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_articulo_ != $this->articulo_ || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['articulo_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['articulo_' . $this->nmgp_refresh_row]['valList'] = array($this->articulo_);
        $this->NM_ajax_changed['articulo_'] = true;
    }
    if (($original_dscto_ != $this->dscto_ || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['valList'] = array($this->dscto_);
        $this->NM_ajax_changed['dscto_'] = true;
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcausacion_ = $this->idcausacion_;
}
  $_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

 
      $nm_select = "select p.state from _tmp_remisiones as p where p.id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idcausacion_ != "")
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

$estd=$this->ds[0][0];

if($estd==1)
	{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Factura de compra ya se encuentra finalizada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Factura de compra ya se encuentra finalizada";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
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
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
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
          $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert];
          if ($this->nmgp_dados_select['articulo_'] == $this->articulo_ &&
              $this->nmgp_dados_select['nombre_art_'] == $this->nombre_art_ &&
              $this->nmgp_dados_select['un_medida_'] == $this->un_medida_ &&
              $this->nmgp_dados_select['cantidad_'] == $this->cantidad_ &&
              $this->nmgp_dados_select['recibida_'] == $this->recibida_ &&
              $this->nmgp_dados_select['valor_'] == $this->valor_ &&
              $this->nmgp_dados_select['dscto_'] == $this->dscto_ &&
              $this->nmgp_dados_select['dpp_art_'] == $this->dpp_art_ &&
              $this->nmgp_dados_select['iva_'] == $this->iva_ &&
              $this->nmgp_dados_select['total_'] == $this->total_ &&
              $this->nmgp_dados_select['observacion_'] == $this->observacion_ &&
              $this->nmgp_dados_select['idcausacion_'] == $this->idcausacion_ &&
              $this->nmgp_dados_select['id_'] == $this->id_)
          {
              $SC_ex_update = false; 
              $SC_ex_upd_or = false; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['articulo_'] = $this->articulo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['nombre_art_'] = $this->nombre_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['un_medida_'] = $this->un_medida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['cantidad_'] = $this->cantidad_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['recibida_'] = $this->recibida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['valor_'] = $this->valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['dscto_'] = $this->dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['dpp_art_'] = $this->dpp_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['iva_'] = $this->iva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['total_'] = $this->total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['observacion_'] = $this->observacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['idcausacion_'] = $this->idcausacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
      $NM_val_form['articulo_'] = $this->articulo_;
      $NM_val_form['nombre_art_'] = $this->nombre_art_;
      $NM_val_form['un_medida_'] = $this->un_medida_;
      $NM_val_form['cantidad_'] = $this->cantidad_;
      $NM_val_form['recibida_'] = $this->recibida_;
      $NM_val_form['valor_'] = $this->valor_;
      $NM_val_form['dscto_'] = $this->dscto_;
      $NM_val_form['dpp_art_'] = $this->dpp_art_;
      $NM_val_form['iva_'] = $this->iva_;
      $NM_val_form['total_'] = $this->total_;
      $NM_val_form['observacion_'] = $this->observacion_;
      $NM_val_form['codbar_'] = $this->codbar_;
      $NM_val_form['idcausacion_'] = $this->idcausacion_;
      $NM_val_form['id_'] = $this->id_;
      $NM_val_form['faltante_'] = $this->faltante_;
      $NM_val_form['sobrante_'] = $this->sobrante_;
      $NM_val_form['consecutivotmp_'] = $this->consecutivotmp_;
      $NM_val_form['genera_'] = $this->genera_;
      $NM_val_form['ref_pro_'] = $this->ref_pro_;
      $NM_val_form['id_ordenc_'] = $this->id_ordenc_;
      if ($this->id_ == "")  
      { 
          $this->id_ = 0;
      } 
      if ($this->idcausacion_ == "")  
      { 
          $this->idcausacion_ = 0;
          $this->sc_force_zero[] = 'idcausacion_';
      } 
      if ($this->articulo_ == "")  
      { 
          $this->articulo_ = 0;
          $this->sc_force_zero[] = 'articulo_';
      } 
      if ($this->cantidad_ == "")  
      { 
          $this->cantidad_ = 0;
          $this->sc_force_zero[] = 'cantidad_';
      } 
      if ($this->valor_ == "")  
      { 
          $this->valor_ = 0;
          $this->sc_force_zero[] = 'valor_';
      } 
      if ($this->iva_ == "")  
      { 
          $this->iva_ = 0;
          $this->sc_force_zero[] = 'iva_';
      } 
      if ($this->dscto_ == "")  
      { 
          $this->dscto_ = 0;
          $this->sc_force_zero[] = 'dscto_';
      } 
      if ($this->total_ == "")  
      { 
          $this->total_ = 0;
          $this->sc_force_zero[] = 'total_';
      } 
      if ($this->recibida_ == "")  
      { 
          $this->recibida_ = 0;
          $this->sc_force_zero[] = 'recibida_';
      } 
      if ($this->faltante_ == "")  
      { 
          $this->faltante_ = 0;
          $this->sc_force_zero[] = 'faltante_';
      } 
      if ($this->sobrante_ == "")  
      { 
          $this->sobrante_ = 0;
          $this->sc_force_zero[] = 'sobrante_';
      } 
      if ($this->consecutivotmp_ == "")  
      { 
          $this->consecutivotmp_ = 0;
          $this->sc_force_zero[] = 'consecutivotmp_';
      } 
      if ($this->genera_ == "")  
      { 
          $this->genera_ = 0;
          $this->sc_force_zero[] = 'genera_';
      } 
      if ($this->dpp_art_ == "")  
      { 
          $this->dpp_art_ = 0;
          $this->sc_force_zero[] = 'dpp_art_';
      } 
      if ($this->id_ordenc_ == "")  
      { 
          $this->id_ordenc_ = 0;
          $this->sc_force_zero[] = 'id_ordenc_';
      } 
      if ($this->un_medida_ == "")  
      { 
          $this->un_medida_ = 0;
          $this->sc_force_zero[] = 'un_medida_';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['decimal_db'] == ",") 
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
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['decimal_db'] == ",") 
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
                 detalle_remisiones_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcausacion = $this->idcausacion_, articulo = $this->articulo_, cantidad = $this->cantidad_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, observacion = '$this->observacion_', recibida = $this->recibida_, nombre_art = '$this->nombre_art_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcausacion = $this->idcausacion_, articulo = $this->articulo_, cantidad = $this->cantidad_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, observacion = '$this->observacion_', recibida = $this->recibida_, nombre_art = '$this->nombre_art_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcausacion = $this->idcausacion_, articulo = $this->articulo_, cantidad = $this->cantidad_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, observacion = '$this->observacion_', recibida = $this->recibida_, nombre_art = '$this->nombre_art_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcausacion = $this->idcausacion_, articulo = $this->articulo_, cantidad = $this->cantidad_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, observacion = '$this->observacion_', recibida = $this->recibida_, nombre_art = '$this->nombre_art_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcausacion = $this->idcausacion_, articulo = $this->articulo_, cantidad = $this->cantidad_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, observacion = '$this->observacion_', recibida = $this->recibida_, nombre_art = '$this->nombre_art_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcausacion = $this->idcausacion_, articulo = $this->articulo_, cantidad = $this->cantidad_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, observacion = '$this->observacion_', recibida = $this->recibida_, nombre_art = '$this->nombre_art_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcausacion = $this->idcausacion_, articulo = $this->articulo_, cantidad = $this->cantidad_, valor = $this->valor_, iva = $this->iva_, dscto = $this->dscto_, total = $this->total_, observacion = '$this->observacion_', recibida = $this->recibida_, nombre_art = '$this->nombre_art_', dpp_art = $this->dpp_art_, un_medida = $this->un_medida_";  
              } 
              if (isset($NM_val_form['faltante_']) && $NM_val_form['faltante_'] != $this->nmgp_dados_select['faltante_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " faltante = $this->faltante_"; 
                  $comando_oracle        .= " faltante = $this->faltante_"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['sobrante_']) && $NM_val_form['sobrante_'] != $this->nmgp_dados_select['sobrante_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " sobrante = $this->sobrante_"; 
                  $comando_oracle        .= " sobrante = $this->sobrante_"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['consecutivotmp_']) && $NM_val_form['consecutivotmp_'] != $this->nmgp_dados_select['consecutivotmp_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " consecutivotmp = $this->consecutivotmp_"; 
                  $comando_oracle        .= " consecutivotmp = $this->consecutivotmp_"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['genera_']) && $NM_val_form['genera_'] != $this->nmgp_dados_select['genera_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " genera = $this->genera_"; 
                  $comando_oracle        .= " genera = $this->genera_"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['ref_pro_']) && $NM_val_form['ref_pro_'] != $this->nmgp_dados_select['ref_pro_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " ref_pro = '$this->ref_pro_'"; 
                  $comando_oracle        .= " ref_pro = '$this->ref_pro_'"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['id_ordenc_']) && $NM_val_form['id_ordenc_'] != $this->nmgp_dados_select['id_ordenc_']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " id_ordenc = $this->id_ordenc_"; 
                  $comando_oracle        .= " id_ordenc = $this->id_ordenc_"; 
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
                                  detalle_remisiones_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
          $this->observacion_ = $this->observacion__before_qstr;
          $this->nombre_art_ = $this->nombre_art__before_qstr;
          $this->ref_pro_ = $this->ref_pro__before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['db_changed'] = true;

              $this->sc_teve_alt = true; 
              if     (isset($NM_val_form) && isset($NM_val_form['id_'])) { $this->id_ = $NM_val_form['id_']; }
              elseif (isset($this->id_)) { $this->nm_limpa_alfa($this->id_); }
              if     (isset($NM_val_form) && isset($NM_val_form['idcausacion_'])) { $this->idcausacion_ = $NM_val_form['idcausacion_']; }
              elseif (isset($this->idcausacion_)) { $this->nm_limpa_alfa($this->idcausacion_); }
              if     (isset($NM_val_form) && isset($NM_val_form['articulo_'])) { $this->articulo_ = $NM_val_form['articulo_']; }
              elseif (isset($this->articulo_)) { $this->nm_limpa_alfa($this->articulo_); }
              if     (isset($NM_val_form) && isset($NM_val_form['cantidad_'])) { $this->cantidad_ = $NM_val_form['cantidad_']; }
              elseif (isset($this->cantidad_)) { $this->nm_limpa_alfa($this->cantidad_); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_'])) { $this->valor_ = $NM_val_form['valor_']; }
              elseif (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
              if     (isset($NM_val_form) && isset($NM_val_form['iva_'])) { $this->iva_ = $NM_val_form['iva_']; }
              elseif (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dscto_'])) { $this->dscto_ = $NM_val_form['dscto_']; }
              elseif (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
              if     (isset($NM_val_form) && isset($NM_val_form['total_'])) { $this->total_ = $NM_val_form['total_']; }
              elseif (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
              if     (isset($NM_val_form) && isset($NM_val_form['observacion_'])) { $this->observacion_ = $NM_val_form['observacion_']; }
              elseif (isset($this->observacion_)) { $this->nm_limpa_alfa($this->observacion_); }
              if     (isset($NM_val_form) && isset($NM_val_form['recibida_'])) { $this->recibida_ = $NM_val_form['recibida_']; }
              elseif (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombre_art_'])) { $this->nombre_art_ = $NM_val_form['nombre_art_']; }
              elseif (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
              if     (isset($NM_val_form) && isset($NM_val_form['dpp_art_'])) { $this->dpp_art_ = $NM_val_form['dpp_art_']; }
              elseif (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
              if     (isset($NM_val_form) && isset($NM_val_form['un_medida_'])) { $this->un_medida_ = $NM_val_form['un_medida_']; }
              elseif (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
              $this->nm_proc_onload_record($this->nmgp_refresh_row);

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('articulo_', 'nombre_art_', 'un_medida_', 'cantidad_', 'recibida_', 'valor_', 'dscto_', 'dpp_art_', 'iva_', 'total_', 'observacion_', 'codbar_', 'idcausacion_', 'id_'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if (isset($this->Embutida_ronly) && $this->Embutida_ronly)
              {

                  $this->NM_ajax_info['readOnly']['articulo_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['nombre_art_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['un_medida_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['cantidad_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['recibida_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['valor_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dscto_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['dpp_art_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['iva_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['total_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['observacion_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['codbar_' . $this->nmgp_refresh_row] = 'on';

                  $this->NM_ajax_info['readOnly']['idcausacion_' . $this->nmgp_refresh_row] = 'on';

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
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['decimal_db'] == ",") 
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
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida) VALUES ($this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida) VALUES (" . $NM_seq_auto . "$this->idcausacion_, $this->articulo_, $this->cantidad_, $this->valor_, $this->iva_, $this->dscto_, $this->total_, '$this->observacion_', $this->recibida_, $this->faltante_, $this->sobrante_, $this->consecutivotmp_, $this->genera_, '$this->nombre_art_', '$this->ref_pro_', $this->dpp_art_, $this->id_ordenc_, $this->un_medida_)"; 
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
                              detalle_remisiones_pack_ajax_response();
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
                          detalle_remisiones_pack_ajax_response();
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['db_changed'] = true;

              $this->sc_evento = "insert"; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_qtd']++; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_I_E']++; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'] + 1; 
              $this->NM_gera_nav_page(); 
              $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
              $this->sc_teve_incl = true; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['articulo_'] = $this->articulo_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['nombre_art_'] = $this->nombre_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['un_medida_'] = $this->un_medida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['cantidad_'] = $this->cantidad_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['recibida_'] = $this->recibida_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['valor_'] = $this->valor_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['dscto_'] = $this->dscto_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['dpp_art_'] = $this->dpp_art_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['iva_'] = $this->iva_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['total_'] = $this->total_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['observacion_'] = $this->observacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['idcausacion_'] = $this->idcausacion_;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert]['id_'] = $this->id_;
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
              if (isset($this->cantidad_)) { $this->nm_limpa_alfa($this->cantidad_); }
              if (isset($this->valor_)) { $this->nm_limpa_alfa($this->valor_); }
              if (isset($this->iva_)) { $this->nm_limpa_alfa($this->iva_); }
              if (isset($this->dscto_)) { $this->nm_limpa_alfa($this->dscto_); }
              if (isset($this->total_)) { $this->nm_limpa_alfa($this->total_); }
              if (isset($this->observacion_)) { $this->nm_limpa_alfa($this->observacion_); }
              if (isset($this->recibida_)) { $this->nm_limpa_alfa($this->recibida_); }
              if (isset($this->nombre_art_)) { $this->nm_limpa_alfa($this->nombre_art_); }
              if (isset($this->dpp_art_)) { $this->nm_limpa_alfa($this->dpp_art_); }
              if (isset($this->un_medida_)) { $this->nm_limpa_alfa($this->un_medida_); }
              if (isset($this->Embutida_form) && $this->Embutida_form)
              {
                  $this->nm_guardar_campos();
                  $this->nm_proc_onload_record($this->nmgp_refresh_row);
                  $this->nm_formatar_campos();

              $aLookup = array();
              $aRecData['articulo_'] = $this->articulo_;
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_id_ = $this->id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + '-' + parte_numero + '-' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,'-', parte_numero,'-', nombre) FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&'-'&parte_numero&'-'&nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + '-' + parte_numero + '-' + nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||'-'||parte_numero||'-'||nombre FROM articulo WHERE (centrocost=" . $_SESSION['usr_empresa'] . " and tipo_articulo!=3) AND idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, parte_numero, nombre, marca";
   }
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->articulo_ = $old_value_articulo_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'])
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
              $aLookup[] = array(detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_articulo_'][] = $rs->fields[0];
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

                  $this->nombre_art_    = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $this->nombre_art_);
                  $tmpLabel_nombre_art_ = nl2br($this->nombre_art_);
                  $this->NM_ajax_info['fldList']['nombre_art_' . $this->nmgp_refresh_row]['type']    = 'label';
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_articulo_ = $this->articulo_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, descripcion  FROM medidas  ORDER BY descripcion";

   $this->articulo_ = $old_value_articulo_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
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
              $aLookup[] = array(detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', detalle_remisiones_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'][] = $rs->fields[0];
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
              if (key($aValData) == detalle_remisiones_pack_protect_string(NM_charset_to_utf8($this->un_medida_)))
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

                  $this->NM_ajax_info['fldList']['cantidad_' . $this->nmgp_refresh_row]['type']    = 'label';
                  $this->NM_ajax_info['fldList']['cantidad_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->cantidad_)));
                  $this->NM_ajax_info['fldList']['cantidad_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_cantidad_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cantidad_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cantidad_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['cantidad_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['cantidad_' . $this->nmgp_refresh_row] = "on";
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

                  $this->NM_ajax_info['fldList']['dscto_' . $this->nmgp_refresh_row]['type']    = 'text';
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

                  $this->observacion_    = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $this->observacion_);
                  $tmpLabel_observacion_ = nl2br($this->observacion_);
                  $this->NM_ajax_info['fldList']['observacion_' . $this->nmgp_refresh_row]['type']    = 'text';
                  $this->NM_ajax_info['fldList']['observacion_' . $this->nmgp_refresh_row]['valList'] = array($this->form_encode_input(NM_charset_to_utf8($this->observacion_)));
                  $this->NM_ajax_info['fldList']['observacion_' . $this->nmgp_refresh_row]['labList'] = array($this->form_encode_input(NM_charset_to_utf8($tmpLabel_observacion_)));

                  if ((isset($this->Embutida_form) && $this->Embutida_form) && (!isset($this->Embutida_ronly) || !$this->Embutida_ronly))
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['observacion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['observacion_' . $this->nmgp_refresh_row] = "off";
                      }
                  }
                  elseif (isset($this->Embutida_ronly) && $this->Embutida_ronly)
                  {
                      if (!isset($this->NM_ajax_info['readOnly']['observacion_' . $this->nmgp_refresh_row]))
                      {
                          $this->NM_ajax_info['readOnly']['observacion_' . $this->nmgp_refresh_row] = "on";
                      }
                  }

          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png"))
          { 
              $codbar_ = "&nbsp;" ;  
          } 
          else 
          { 
              $codbar_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__barcode_16.png\"/>" ; 
          } 
          $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_form_cod_barr_edit . "', '$this->nm_location', 'inputarticulocod*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]['articulo_'] . "*scoutcondition*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]['id_'] . "*scoutcausa_var*scin" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_form'][$sc_seq_vert]['idcausacion_'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinS*scout', '', '_self', '0', '0', 'form_cod_barr')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $codbar_ . "</font></a>";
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
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['decimal_db'] == ",") 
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
                          detalle_remisiones_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['db_changed'] = true;

              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_qtd']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total']--; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_I_E']--; 
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'] + 1; 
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_ = $this->id_;
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->actualiza_causacion();

$this->asientos_det($this->idcausacion_ ,1);
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_ != $this->id_ || (isset($bFlagRead_id_) && $bFlagRead_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['valList'] = array($this->id_);
        $this->NM_ajax_changed['id_'] = true;
    }
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_ = $this->id_;
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->actualiza_causacion();

$this->asientos_det($this->idcausacion_ ,1);



if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_ != $this->id_ || (isset($bFlagRead_id_) && $bFlagRead_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['valList'] = array($this->id_);
        $this->NM_ajax_changed['id_'] = true;
    }
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
    }
    if ("delete" == $this->sc_evento && $this->nmgp_opcao != "nada") {
      $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_ = $this->id_;
    $original_idcausacion_ = $this->idcausacion_;
}
  $this->actualiza_causacion();

$this->asientos_det($this->idcausacion_ ,1);
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_ != $this->id_ || (isset($bFlagRead_id_) && $bFlagRead_id_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['type']    = 'label';
        $this->NM_ajax_info['fldList']['id_' . $this->nmgp_refresh_row]['valList'] = array($this->id_);
        $this->NM_ajax_changed['id_'] = true;
    }
    if (($original_idcausacion_ != $this->idcausacion_ || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))&& isset($this->nmgp_refresh_row))
    {
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['type']    = 'text';
        $this->NM_ajax_info['fldList']['idcausacion_' . $this->nmgp_refresh_row]['valList'] = array($this->idcausacion_);
        $this->NM_ajax_changed['idcausacion_'] = true;
    }
}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          return;
      }
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['parms'] = "id_?#?$this->id_?@?"; 
      }
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_ = substr($this->Db->qstr($this->id_), 1, -1); 
      } 
   }
//---------- 
   function nm_select_banco() 
   { 
      global $nm_form_submit, $sc_seq_vert, $sc_check_incl, $teste_validade, $sc_where;
 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['rows']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['rows']))
      {
          $this->sc_max_reg = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['rows'];
      } 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['rows_ins']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['rows_ins']))
      {
          $this->sc_max_reg_incl = $_SESSION['scriptcase']['sc_apl_conf']['detalle_remisiones']['rows_ins'];
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_qtd_reg']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_qtd_reg'])
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['embutida_liga_qtd_reg'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_max_reg']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_max_reg'] > 0 || strtolower($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_max_reg']) == "all"))
      {
          $this->sc_max_reg = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_max_reg'];
      } 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
      $this->form_vert_detalle_remisiones = array();
      if ($this->nmgp_opcao != "novo") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['parms'] = ""; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($this->sc_teve_excl)
      {
          $this->nmgp_opcao = "avanca";
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] -= $this->sc_max_reg;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = 0;
      }
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter'] . ")";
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
          if ($this->app_is_initializing || $this->sc_teve_excl || $this->sc_teve_incl || (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total']))
          {
              $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where;
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
              $rt = $this->Db->Execute($nmgp_select);
              if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
                  exit;
              }
              $qt_geral_reg_detalle_remisiones = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'] = $qt_geral_reg_detalle_remisiones;
              $rt->Close();
          }
      if ((isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total']))
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_I_E'] = 0; 
          if (!$this->sc_teve_excl && !$this->sc_teve_incl) 
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = 0; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_detalle_remisiones = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'];
      } 
      if ($this->nmgp_opcao == "inicio" || $this->nmgp_opcao == "ordem") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_detalle_remisiones) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] += ($this->sc_max_reg + $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_I_E']); 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] > $qt_geral_reg_detalle_remisiones)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = $qt_geral_reg_detalle_remisiones - $this->sc_max_reg; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = 0; 
              }
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] -= $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = ($qt_geral_reg_detalle_remisiones + 1) - $this->sc_max_reg; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] = 0; 
          }
      } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_I_E'] = 0; 
      }
      $Cmps_ord_def = array();
      $Cmps_ord_def[] = "articulo";
      $Cmps_ord_def[] = "nombre_art";
      $Cmps_ord_def[] = "cantidad";
      $Cmps_ord_def[] = "recibida";
      $Cmps_ord_def[] = "valor";
      $Cmps_ord_def[] = "dscto";
      $Cmps_ord_def[] = "iva";
      $Cmps_ord_def[] = "total";
      $Cmps_ord_def[] = "observacion";
      $Cmps_ord_def[] = "idcausacion";
      $Cmps_ord_def[] = "id";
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_cmp'] != $this->nmgp_ordem)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_cmp'] = $this->nmgp_ordem; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_ord'] = ' asc'; 
          }
          elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_ord'] == ' asc')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_ord'] = ' desc'; 
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_ord'] = ' asc'; 
          }
      } 
      if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_cmp'])) 
      { 
          $sc_order_by = " order by " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_cmp'] . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['ordem_ord']; 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id, idcausacion, articulo, cantidad, valor, iva, dscto, total, observacion, recibida, faltante, sobrante, consecutivotmp, genera, nombre_art, ref_pro, dpp_art, id_ordenc, un_medida from " . $this->Ini->nm_tabela . $sc_where . $sc_order_by; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "R")
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          else 
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start']) ; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, $this->sc_max_reg, " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] . ")" ; 
                  $rs = $this->Db->SelectLimit($nmgp_select, $this->sc_max_reg, $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start']) ; 
              } 
              else  
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
                  $rs = $this->Db->Execute($nmgp_select) ; 
                  if (!$rs === false && !$rs->EOF) 
                  { 
                      $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start']) ;  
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
          if ($rs->EOF) 
          { 
              $this->nm_flag_saida_novo = "S"; 
              $this->nmgp_opcao = "novo"; 
              $this->sc_evento  = "novo"; 
              if ($this->aba_iframe)
              {
                  $this->nmgp_botoes['exit'] = 'off';
              }
          } 
          if ($rs->EOF && $this->nmgp_botoes['new'] != "on")
          {
              $this->nmgp_form_empty = true;
          }
          if ($rs->EOF)
          {
              $sc_seq_vert = 0; 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter'] = true;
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
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "R")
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
              $this->valor_ = trim($rs->fields[4]) ; 
              $this->nmgp_dados_select['valor_'] = $this->valor_;
              $this->iva_ = trim($rs->fields[5]) ; 
              $this->nmgp_dados_select['iva_'] = $this->iva_;
              $this->dscto_ = trim($rs->fields[6]) ; 
              $this->nmgp_dados_select['dscto_'] = $this->dscto_;
              $this->total_ = trim($rs->fields[7]) ; 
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
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id_ = (string)$this->id_; 
              $this->idcausacion_ = (string)$this->idcausacion_; 
              $this->articulo_ = (string)$this->articulo_; 
              $this->cantidad_ = (strpos(strtolower($this->cantidad_), "e")) ? (float)$this->cantidad_ : $this->cantidad_; 
              $this->cantidad_ = (string)$this->cantidad_; 
              $this->valor_ = (strpos(strtolower($this->valor_), "e")) ? (float)$this->valor_ : $this->valor_; 
              $this->valor_ = (string)$this->valor_; 
              $this->iva_ = (strpos(strtolower($this->iva_), "e")) ? (float)$this->iva_ : $this->iva_; 
              $this->iva_ = (string)$this->iva_; 
              $this->dscto_ = (strpos(strtolower($this->dscto_), "e")) ? (float)$this->dscto_ : $this->dscto_; 
              $this->dscto_ = (string)$this->dscto_; 
              $this->total_ = (strpos(strtolower($this->total_), "e")) ? (float)$this->total_ : $this->total_; 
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
              if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['parms'])) 
              { 
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['parms'] = "id_?#?$this->id_?@?";
              } 
              $this->nm_proc_onload_record($sc_seq_vert);
              $this->storeRecordState($sc_seq_vert);
//
//-- 
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert] = $this->nmgp_dados_select;
              $this->nm_guardar_campos();
              $this->nm_formatar_campos();
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['nombre_art_'] =  $this->nombre_art_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['un_medida_'] =  $this->un_medida_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['cantidad_'] =  $this->cantidad_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['recibida_'] =  $this->recibida_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['valor_'] =  $this->valor_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['dscto_'] =  $this->dscto_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['dpp_art_'] =  $this->dpp_art_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['iva_'] =  $this->iva_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['observacion_'] =  $this->observacion_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['codbar_'] =  $this->codbar_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['idcausacion_'] =  $this->idcausacion_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['faltante_'] =  $this->faltante_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['sobrante_'] =  $this->sobrante_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['consecutivotmp_'] =  $this->consecutivotmp_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['genera_'] =  $this->genera_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['ref_pro_'] =  $this->ref_pro_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['id_ordenc_'] =  $this->id_ordenc_; 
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
          ksort ($this->form_vert_detalle_remisiones); 
          $rs->Close(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_qtd'] = $sc_seq_vert + $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] - 1;
          if ('total' == $this->form_paginacao)
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $this->sc_max_reg; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $this->sc_max_reg; 
          }
          else
          {
              $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] + 1; 
              $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_qtd']; 
              $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'] + 1; 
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
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] < (($qt_geral_reg_detalle_remisiones + 1) - $this->sc_max_reg);
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opcao'] = '';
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
              $this->idcausacion_ = "";  
              $this->articulo_ = "";  
              $this->cantidad_ = "";  
              $this->valor_ = "";  
              $this->iva_ = "";  
              $this->dscto_ = "";  
              $this->total_ = "";  
              $this->observacion_ = "";  
              $this->recibida_ = "";  
              $this->nombre_art_ = "";  
              $this->dpp_art_ = "";  
              $this->un_medida_ = "";  
              $this->codbar_ = "";  
              $this->nm_proc_onload_record($sc_seq_vert);
              if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key']))
              {
                  foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['foreign_key'] as $sFKName => $sFKValue)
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
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['articulo_'] =  $this->articulo_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['nombre_art_'] =  $this->nombre_art_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['un_medida_'] =  $this->un_medida_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['cantidad_'] =  $this->cantidad_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['recibida_'] =  $this->recibida_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['valor_'] =  $this->valor_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['dscto_'] =  $this->dscto_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['dpp_art_'] =  $this->dpp_art_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['iva_'] =  $this->iva_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['total_'] =  $this->total_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['observacion_'] =  $this->observacion_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['codbar_'] =  $this->codbar_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['idcausacion_'] =  $this->idcausacion_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['id_'] =  $this->id_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['faltante_'] =  $this->faltante_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['sobrante_'] =  $this->sobrante_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['consecutivotmp_'] =  $this->consecutivotmp_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['genera_'] =  $this->genera_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['ref_pro_'] =  $this->ref_pro_; 
             $this->form_vert_detalle_remisiones[$sc_seq_vert]['id_ordenc_'] =  $this->id_ordenc_; 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert] ))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dados_select'][$sc_seq_vert] ;
           $this->SC_log_arr['fields']['idcausacion']['0'] =  $nmgp_dados_select['idcausacion_'];
           $this->SC_log_arr['fields']['articulo']['0'] =  $nmgp_dados_select['articulo_'];
           $this->SC_log_arr['fields']['cantidad']['0'] =  $nmgp_dados_select['cantidad_'];
           $this->SC_log_arr['fields']['valor']['0'] =  $nmgp_dados_select['valor_'];
           $this->SC_log_arr['fields']['iva']['0'] =  $nmgp_dados_select['iva_'];
           $this->SC_log_arr['fields']['dscto']['0'] =  $nmgp_dados_select['dscto_'];
           $this->SC_log_arr['fields']['total']['0'] =  $nmgp_dados_select['total_'];
           $this->SC_log_arr['fields']['observacion']['0'] =  $nmgp_dados_select['observacion_'];
           $this->SC_log_arr['fields']['recibida']['0'] =  $nmgp_dados_select['recibida_'];
           $this->SC_log_arr['fields']['faltante']['0'] =  $nmgp_dados_select['faltante_'];
           $this->SC_log_arr['fields']['sobrante']['0'] =  $nmgp_dados_select['sobrante_'];
           $this->SC_log_arr['fields']['consecutivotmp']['0'] =  $nmgp_dados_select['consecutivotmp_'];
           $this->SC_log_arr['fields']['genera']['0'] =  $nmgp_dados_select['genera_'];
           $this->SC_log_arr['fields']['nombre_art']['0'] =  $nmgp_dados_select['nombre_art_'];
           $this->SC_log_arr['fields']['ref_pro']['0'] =  $nmgp_dados_select['ref_pro_'];
           $this->SC_log_arr['fields']['dpp_art']['0'] =  $nmgp_dados_select['dpp_art_'];
           $this->SC_log_arr['fields']['id_ordenc']['0'] =  $nmgp_dados_select['id_ordenc_'];
           $this->SC_log_arr['fields']['un_medida']['0'] =  $nmgp_dados_select['un_medida_'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['idcausacion']['1'] =  $this->idcausacion_;
       $this->SC_log_arr['fields']['articulo']['1'] =  $this->articulo_;
       $this->SC_log_arr['fields']['cantidad']['1'] =  $this->cantidad_;
       $this->SC_log_arr['fields']['valor']['1'] =  $this->valor_;
       $this->SC_log_arr['fields']['iva']['1'] =  $this->iva_;
       $this->SC_log_arr['fields']['dscto']['1'] =  $this->dscto_;
       $this->SC_log_arr['fields']['total']['1'] =  $this->total_;
       $this->SC_log_arr['fields']['observacion']['1'] =  $this->observacion_;
       $this->SC_log_arr['fields']['recibida']['1'] =  $this->recibida_;
       $this->SC_log_arr['fields']['faltante']['1'] =  $this->faltante_;
       $this->SC_log_arr['fields']['sobrante']['1'] =  $this->sobrante_;
       $this->SC_log_arr['fields']['consecutivotmp']['1'] =  $this->consecutivotmp_;
       $this->SC_log_arr['fields']['genera']['1'] =  $this->genera_;
       $this->SC_log_arr['fields']['nombre_art']['1'] =  $this->nombre_art_;
       $this->SC_log_arr['fields']['ref_pro']['1'] =  $this->ref_pro_;
       $this->SC_log_arr['fields']['dpp_art']['1'] =  $this->dpp_art_;
       $this->SC_log_arr['fields']['id_ordenc']['1'] =  $this->id_ordenc_;
       $this->SC_log_arr['fields']['un_medida']['1'] =  $this->un_medida_;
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['reg_start'] + $this->sc_max_reg;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function actualiza_causacion()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';


 
      $nm_select = "select dpp_porcentaje from _tmp_remisiones where id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dspordpp = array();
     if ($this->idcausacion_ != "")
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
                      $this->dspordpp[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dspordpp = false;
          $this->dspordpp_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$por_dpp_cau=$this->dspordpp[0][0];

 
      $nm_select = "select iva_flete, iva_seguro , iva_acareo from empresa_matriz"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsparam = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsparam[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsparam = false;
          $this->dsparam_erro = $this->Db->ErrorMsg();
      } 
;

$valor_flete=$this->dsparam[0][0];
$valor_seg=$this->dsparam[0][1];
$valor_acarreo=$this->dsparam[0][2];

 
      $nm_select = "select COALESCE(SUM((recibida*valor)-dscto),0),COALESCE(SUM(recibida*valor),0),COALESCE(sum(dpp_art),0) from _tmp_detalle_remisiones where idcausacion=$this->idcausacion_  and iva=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dssiniva = array();
     if ($this->idcausacion_ != "")
     { 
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
     } 
;
$sin_iva=$this->dssiniva[0][0];
$valor_brutosiniva=$this->dssiniva[0][1];
$otrodescuentosiniva=$this->dssiniva[0][2];

 
      $nm_select = "select  COALESCE(SUM((recibida*valor)-dscto),0), COALESCE(SUM(recibida*valor),0), COALESCE(sum(dpp_art),0) from _tmp_detalle_remisiones where idcausacion=$this->idcausacion_  and iva>0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsconiva = array();
     if ($this->idcausacion_ != "")
     { 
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
     } 
;
$con_iva=$this->dsconiva[0][0];
$valor_brutoconiva=$this->dsconiva[0][1];
$otrodescuentoconiva=$this->dsconiva[0][2];


 
      $nm_select = "select  COALESCE(SUM((recibida*valor) -dscto +iva),0), COALESCE(SUM(dscto),0),  COALESCE(SUM(iva),0),
COALESCE(SUM(dpp_art),0), COALESCE(SUM(recibida*valor),0), COALESCE(SUM((recibida*valor)-dscto),0), COALESCE((SUM((recibida*valor))-(SUM(dscto))),0), COALESCE(SUM(recibida),0) FROM _tmp_detalle_remisiones WHERE idcausacion = $this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
     if ($this->idcausacion_ != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dataset[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
     } 
; 


if(!empty($this->dataset ))
{
 $_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';	
 $totalorden = ($this->dataset[0][0]);
 $sub_total_base= $this->dataset[0][5];
 $descuentos= ($this->dataset[0][1]);
 $ivaimpuestos= ($this->dataset[0][2]);
 $_dpp= ($this->dataset[0][3]); 
	
 $valor_bruto=($this->dataset[0][4]); 
	

	
 $cantidad_items=($this->dataset[0][7]);	
 	

	
  
      $nm_select = "select COALESCE(flete,0),COALESCE(reteiva,0),COALESCE(reteica,0),COALESCE(retefuente,0),COALESCE(seguro,0),COALESCE(ivaflete,0),COALESCE(ivaseguro,0),proveedorid,COALESCE(acarreos,0),COALESCE(iva_acarreo,0) from _tmp_remisiones where id = $this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfle = array();
     if ($this->idcausacion_ != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsfle[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfle = false;
          $this->dsfle_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
 	
	
 $flev=$this->dsfle[0][0];

 $causaseguro= $this->dsfle[0][4];
 $fleteiva= $this->dsfle[0][5];
 $seguroiva= $this->dsfle[0][6];	
 $proveedor_id= $this->dsfle[0][7];
 $acarreo= $this->dsfle[0][8];
 $acarreo_iva= $this->dsfle[0][9];
	
 if($sub_total_base >0 )
	 {
		 $flete_coniva=($con_iva/$sub_total_base)*$flev;
		 $flete_excentos=($sin_iva/$sub_total_base)*$flev;  
	 }
		 
	 else
		 {
		 	$flete_coniva=0;
		 	$flete_excentos=0;  
		 }
	
  $final_conivamasflete=$con_iva+ $flete_coniva;	
  $final_sinivamasflete=$sin_iva+$flete_excentos;
	 
  $valor_base_rete=($this->dataset[0][6]+ $flev+$causaseguro);	
	
	
 if ($fleteiva==1)
	 $impuestoflete= round(($flev*$valor_flete)/100);
 else
	 $impuestoflete=0;

 if ($seguroiva==1)
	 $impuestoseguro=round(($causaseguro*$valor_seg)/100);
 else
	 $impuestoseguro=0;
	
	 if ($acarreo_iva==1)
	 $impuestoacarreo= round(($acarreo*$valor_acarreo)/100);
 else
	  $impuestoacarreo= 0;	
 		
  $impuestoiva=$impuestoflete+$impuestoseguro+$ivaimpuestos+$impuestoacarreo;		
	
if($proveedor_id<>0)
	{
	
	 
      $nm_select = "select impuestos from proveedores where idproveedores=$proveedor_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscuenta = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscuenta = false;
          $this->dscuenta_erro = $this->Db->ErrorMsg();
      } 
; 
	$imp_c=$this->dscuenta[0][0];
	
	
	 
      $nm_select = "select cuenta from _tmp_remisiones where id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstcuenta = array();
     if ($this->idcausacion_ != "")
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
                      $this->dstcuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstcuenta = false;
          $this->dstcuenta_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$tipo_c=$this->dstcuenta[0][0];
	
	
	
 if(!empty ($imp_c))
	 {
	 	$vector_imp = explode(";", $imp_c);
	    $contar_v= count($vector_imp);
	 		 	
	    for($num_imp=0;$num_imp<$contar_v;$num_imp++)
			{
				$recibe_imp=$vector_imp[$num_imp];
				$impuestos_vector=$this->calc_impuestos($recibe_imp,($valor_base_rete),$tipo_c,$impuestoiva);
				$reteiva_f=$reteiva_f+$impuestos_vector[0];
			    $reteica_f=$reteica_f+$impuestos_vector[1];
			    $retefuente_f=$retefuente_f+$impuestos_vector[2];
			
				
			
			}
		 		
	 
	 }
  else
	  {
	  	$reteiva_f=0;
		$reteica_f=0;
		$retefuente_f=0;
	  
	  }
	
}
else
	{
	$reteiva_f=0;
	$reteica_f=0;
	$retefuente_f=0;
	}
	
	
 
	
 	$sub_totalconfle=$sub_total_base   +$flev + $causaseguro;

	
	

	
$sumatoria_sub=	$sub_totalconfle+$impuestoiva;
	
$sumatoria_rete=$reteiva_f+$reteica_f+$retefuente_f;	
	
$totalorden= round($sumatoria_sub-$sumatoria_rete);
	
 $n =  $totalorden;
 $letra = $this->numtoletras($n);
 
 
$gran_total		=($totalorden);
$gran_sub		=($sub_total_base);
$gran_sin_iva	=($sin_iva);	
$gran_descto	=$descuentos;	
$gran_iva		=($impuestoiva);	
$gran_subtotal	=($sub_totalconfle);	
$gran_dsct_cond= ($_dpp);	
$gran_reteiva	=($reteiva_f);
$gran_reteica	=($reteica_f);
$gran_retefuente=($retefuente_f);
	
	

	
$valor_dpp_new=($gran_subtotal*$por_dpp_cau)/100;


     $nm_select ="UPDATE _tmp_remisiones SET total = $gran_total, base = $valor_brutoconiva, descuento=$gran_descto, iva=$gran_iva,subtotal=$gran_subtotal,letras= '$letra',dscto_condicionado=$gran_dsct_cond,reteiva=$gran_reteiva,reteica=$gran_reteica,retefuente=$gran_retefuente,base_sin_iva=$gran_sin_iva,con_ivamas_flete=$final_conivamasflete,valorbruto=$valor_bruto, base_calculo= $valor_base_rete,excento_masflete= $final_sinivamasflete,base_con_iva=$con_iva,bruto_sin_iva=$valor_brutosiniva,otros_dscto_excento=$otrodescuentosiniva,otros_dscto_gravado=$otrodescuentoconiva, cant_items= $cantidad_items,dpp=$valor_dpp_new  WHERE id = $this->idcausacion_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 	



	
 nmgp_Form_Num_Val($gran_total, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($con_iva, '.', ',',  2,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_sin_iva, '.', ',',  2,  'S',  '1',  '$');	
 nmgp_Form_Num_Val($gran_descto, '.', ',',  2,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_iva, '.', ',',  2,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_dsct_cond, '.', ',',  2,  'S',  '1',  '$');	
 nmgp_Form_Num_Val($gran_subtotal, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_reteiva, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_reteica, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_retefuente, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($valor_bruto, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($valor_base_rete, '.', ',',  0,  'S',  '1',  '$');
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
	
 
	
} else {

 $totalorden = 0;
 $sub_total_base= ($sin_iva+$con_iva);
 $descuentos= 0;
 $ivaimpuestos=0;
 $_dpp= 0; 
	

 $valor_bruto=0; 
	
	


  
      $nm_select = "select COALESCE(flete,0),COALESCE(reteiva,0),COALESCE(reteica,0),COALESCE(retefuente,0),COALESCE(seguro,0),COALESCE(ivaflete,0),COALESCE(ivaseguro,0),proveedorid,COALESCE(acarreos,0),COALESCE(iva_acarreo,0) from _tmp_remisiones where id = $this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfle = array();
     if ($this->idcausacion_ != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[7] = (strpos(strtolower($rx->fields[7]), "e")) ? (float)$rx->fields[7] : $rx->fields[7];
                 $rx->fields[7] = (string)$rx->fields[7];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsfle[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfle = false;
          $this->dsfle_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	
 	
	
 $flev=$this->dsfle[0][0];
 $causaseguro= $this->dsfle[0][4];
 $fleteiva= $this->dsfle[0][5];
 $seguroiva= $this->dsfle[0][6];	
 $proveedor_id= $this->dsfle[0][7];
 $acarreo= $this->dsfle[0][8];
 $acarreo_iva= $this->dsfle[0][9];
	 
  if($sub_total_base >0 )
	 {
		 $flete_coniva=($con_iva/$sub_total_base)*$flev;
		 $flete_excentos=($sin_iva/$sub_total_base)*$flev;  
	  }
		 
	 else
		 {
		 	$flete_coniva=0;
		 	$flete_excentos=0;  
		 }	 
	
	

 $final_conivamasflete=$con_iva+ $flete_coniva;	
 $final_sinivamasflete=$sin_iva+$flete_excentos;		
	
	
  $valor_base_rete=($this->dataset[0][6]+ $flev+$causaseguro);	
	
	
 if ($fleteiva==1)
	 $impuestoflete= round(($flev*$valor_flete)/100);
 else
	 $impuestoflete=0;

 if ($seguroiva==1)
	 $impuestoseguro=round(($causaseguro*$valor_seg)/100);
 else
	 $impuestoseguro=0;
	
	 if ($acarreo_iva==1)
	 $impuestoacarreo= round(($acarreo*$valor_acarreo)/100);
 else
	  $impuestoacarreo= 0;	
 			
$impuestoiva=$impuestoflete+$impuestoseguro+$ivaimpuestos+$impuestoacarreo;	
	
if($proveedor_id<>0)
	{
	
	 
      $nm_select = "select impuestos from proveedores where idproveedores=$proveedor_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscuenta = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscuenta = false;
          $this->dscuenta_erro = $this->Db->ErrorMsg();
      } 
; 
	$imp_c=$this->dscuenta[0][0];
	
	 
      $nm_select = "select cuenta from _tmp_remisiones where id=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstcuenta = array();
     if ($this->idcausacion_ != "")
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
                      $this->dstcuenta[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dstcuenta = false;
          $this->dstcuenta_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$tipo_c=$this->dstcuenta[0][0];
	
	
	
 if(!empty ($imp_c))
	 {
	 	$vector_imp = explode(";", $imp_c);
	    $contar_v= count($vector_imp);
	 		 	
	    for($num_imp=0;$num_imp<$contar_v;$num_imp++)
			{
				$recibe_imp=$vector_imp[$num_imp];
				
				$impuestos_vector=$this->calc_impuestos($recibe_imp,$valor_base_rete,$tipo_c,$impuestoiva);
				$reteiva_f=$reteiva_f+$impuestos_vector[0];
			    $reteica_f=$reteica_f+$impuestos_vector[1];
			    $retefuente_f=$retefuente_f+$impuestos_vector[2];
			
				
			
			}
		 		
	 
	 }
  else
	  {
	  	$reteiva_f=0;
		$reteica_f=0;
		$retefuente_f=0;
	  
	  }
	
}
else
	{
	$reteiva_f=0;
	$reteica_f=0;
	$retefuente_f=0;
	}
	
	

	
 $sub_totalconfle=	$sub_total_base+$flev + $causaseguro+$acarreo;
	

$sumatoria_sub=	$sub_totalconfle+$impuestoiva;
	
$sumatoria_rete=$reteiva_f+$reteica_f+$retefuente_f;	
	
$totalorden= round($sumatoria_sub-$sumatoria_rete);
	
 $n =  $totalorden;
 $letra = $this->numtoletras($n);
 
 
$gran_total		=($totalorden);
$gran_sub		=($sub_total_base);
$gran_sin_iva	=($sin_iva);	
$gran_descto	=$descuentos;	
$gran_iva		=($impuestoiva);	
$gran_subtotal	=($sub_totalconfle);	
$gran_dsct_cond= ($_dpp);	
$gran_reteiva	=($reteiva_f);
$gran_reteica	=($reteica_f);
$gran_retefuente=($retefuente_f);
	
$valor_dpp_new=($gran_subtotal*$por_dpp_cau)/100;


     $nm_select ="UPDATE _tmp_remisiones SET total = $gran_total, base = $valor_brutoconiva, descuento=$gran_descto, iva=$gran_iva,subtotal=$gran_subtotal,letras= '$letra',dscto_condicionado=$gran_dsct_cond,reteiva=$gran_reteiva,reteica=$gran_reteica,retefuente=$gran_retefuente,base_sin_iva=$gran_sin_iva,con_ivamas_flete=$final_conivamasflete,valorbruto=$valor_bruto, base_calculo= $valor_base_rete,excento_masflete= $final_sinivamasflete,base_con_iva=$con_iva,bruto_sin_iva=$valor_brutosiniva,otros_dscto_excento=$otrodescuentosiniva,otros_dscto_gravado=$otrodescuentoconiva, cant_items= $cantidad_items,dpp=$valor_dpp_new  WHERE id = $this->idcausacion_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ; 	

	
 nmgp_Form_Num_Val($gran_total, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($con_iva, '.', ',',  2,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_sin_iva, '.', ',',  2,  'S',  '1',  '$');	
 nmgp_Form_Num_Val($gran_descto, '.', ',',  2,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_iva, '.', ',',  2,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_dsct_cond, '.', ',',  2,  'S',  '1',  '$');	
 nmgp_Form_Num_Val($gran_subtotal, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_reteiva, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_reteica, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($gran_retefuente, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($valor_bruto, '.', ',',  0,  'S',  '1',  '$');
 nmgp_Form_Num_Val($valor_base_rete, '.', ',',  0,  'S',  '1',  '$');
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
	

		

}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function articulo__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$original_articulo_ = $this->articulo_;
$original_nombre_art_ = $this->nombre_art_;
$original_un_medida_ = $this->un_medida_;
$original_idcausacion_ = $this->idcausacion_;

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

 
      $nm_select = "select concat(nombre,'-',(select marca from marcas where id_marcas=articulo.marca)),unidad from articulo where idarticulo=$this->articulo_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cau = array();
     if ($this->articulo_ != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_cau[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cau = false;
          $this->ds_cau_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->nombre_art_ =$this->ds_cau[0][0];
$this->un_medida_ =$this->ds_cau[0][1];


 
      $nm_select = "select articulo from _tmp_detalle_remisiones where articulo=$this->articulo_  and idcausacion=$this->idcausacion_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_rep = array();
     if ($this->articulo_ != "" && $this->idcausacion_ != "")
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
                      $this->ds_rep[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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


$modificado_articulo_ = $this->articulo_;
$modificado_nombre_art_ = $this->nombre_art_;
$modificado_un_medida_ = $this->un_medida_;
$modificado_idcausacion_ = $this->idcausacion_;
$this->nm_formatar_campos('articulo_', 'nombre_art_', 'un_medida_', 'idcausacion_');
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
if ($original_idcausacion_ !== $modificado_idcausacion_ || isset($this->nmgp_cmp_readonly['idcausacion_']) || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))
{
    $this->nmgp_refresh_fields[] = 'idcausacion_';
    $this->NM_ajax_changed['idcausacion_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'articulo';
detalle_remisiones_pack_ajax_response();
exit;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function asientos_det($causacion_asiento, $bandera)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';



     $nm_select ="DELETE FROM `asientos_detalles_formularios` WHERE maestro_asi=$causacion_asiento and idformulario_asi=1"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 
      $nm_select = "select serial,retefuente,reteiva,reteica,base,descuento,base_con_iva,iva,dscto_condicionado,(total-anticipo),flete,bruto_sin_iva,proveedorid,ofsolicita,
factura_proveedor,con_ivamas_flete,base_sin_iva,excento_masflete,valorbruto,acarreos,seguro,anticipo,dpp,otros_dscto_excento,otros_dscto_gravado from _tmp_remisiones where id=$causacion_asiento"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscau = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[2] = str_replace(',', '.', $rx->fields[2]);
                 $rx->fields[3] = str_replace(',', '.', $rx->fields[3]);
                 $rx->fields[4] = str_replace(',', '.', $rx->fields[4]);
                 $rx->fields[5] = str_replace(',', '.', $rx->fields[5]);
                 $rx->fields[6] = str_replace(',', '.', $rx->fields[6]);
                 $rx->fields[7] = str_replace(',', '.', $rx->fields[7]);
                 $rx->fields[8] = str_replace(',', '.', $rx->fields[8]);
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
                 $rx->fields[15] = str_replace(',', '.', $rx->fields[15]);
                 $rx->fields[16] = str_replace(',', '.', $rx->fields[16]);
                 $rx->fields[17] = str_replace(',', '.', $rx->fields[17]);
                 $rx->fields[18] = str_replace(',', '.', $rx->fields[18]);
                 $rx->fields[19] = str_replace(',', '.', $rx->fields[19]);
                 $rx->fields[20] = str_replace(',', '.', $rx->fields[20]);
                 $rx->fields[21] = str_replace(',', '.', $rx->fields[21]);
                 $rx->fields[22] = str_replace(',', '.', $rx->fields[22]);
                 $rx->fields[23] = str_replace(',', '.', $rx->fields[23]);
                 $rx->fields[24] = str_replace(',', '.', $rx->fields[24]);
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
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
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 $rx->fields[15] = (strpos(strtolower($rx->fields[15]), "e")) ? (float)$rx->fields[15] : $rx->fields[15];
                 $rx->fields[15] = (string)$rx->fields[15];
                 $rx->fields[16] = (strpos(strtolower($rx->fields[16]), "e")) ? (float)$rx->fields[16] : $rx->fields[16];
                 $rx->fields[16] = (string)$rx->fields[16];
                 $rx->fields[17] = (strpos(strtolower($rx->fields[17]), "e")) ? (float)$rx->fields[17] : $rx->fields[17];
                 $rx->fields[17] = (string)$rx->fields[17];
                 $rx->fields[18] = (strpos(strtolower($rx->fields[18]), "e")) ? (float)$rx->fields[18] : $rx->fields[18];
                 $rx->fields[18] = (string)$rx->fields[18];
                 $rx->fields[19] = (strpos(strtolower($rx->fields[19]), "e")) ? (float)$rx->fields[19] : $rx->fields[19];
                 $rx->fields[19] = (string)$rx->fields[19];
                 $rx->fields[20] = (strpos(strtolower($rx->fields[20]), "e")) ? (float)$rx->fields[20] : $rx->fields[20];
                 $rx->fields[20] = (string)$rx->fields[20];
                 $rx->fields[21] = (strpos(strtolower($rx->fields[21]), "e")) ? (float)$rx->fields[21] : $rx->fields[21];
                 $rx->fields[21] = (string)$rx->fields[21];
                 $rx->fields[22] = (strpos(strtolower($rx->fields[22]), "e")) ? (float)$rx->fields[22] : $rx->fields[22];
                 $rx->fields[22] = (string)$rx->fields[22];
                 $rx->fields[23] = (strpos(strtolower($rx->fields[23]), "e")) ? (float)$rx->fields[23] : $rx->fields[23];
                 $rx->fields[23] = (string)$rx->fields[23];
                 $rx->fields[24] = (strpos(strtolower($rx->fields[24]), "e")) ? (float)$rx->fields[24] : $rx->fields[24];
                 $rx->fields[24] = (string)$rx->fields[24];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscau[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscau = false;
          $this->dscau_erro = $this->Db->ErrorMsg();
      } 
;


 
      $nm_select = "select * from detalle_tcuenta_tmovimiento where id_master =(select id from relacion_tcuenta_tmovimiento where tipo_cuenta=(select cuenta from _tmp_remisiones where id=$causacion_asiento) and movimiento=1  and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0)) order by interfaz ASC"; 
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


$movimiento_inv=1;
$prove_causa=$this->dscau[0][12];
 
      $nm_select = "select id from terceros where idtipo=$prove_causa and tipo=2"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dstercero = array();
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
$prov=$this->dstercero[0][0];




if(!empty($this->ds ))
{

	$contar = count($this->ds );
	for($i=0;$i<$contar;$i++){
		$dato=$this->ds[$i][2];
		$cta=$this->traer_cuenta_puc($this->ds[$i][3]);
		$tipo=$this->ds[$i][4];
		$cta_nif_deb=$this->traer_cuenta_puc($this->ds[$i][6]);
		$cta_nif_cre=$this->traer_cuenta_puc($this->ds[$i][7]);

		$iden_mov=$this->dscau[0][0];

		$sede=$this->dscau[0][13];
		$observ='FACTURA DE COMPRA - '.$this->dscau[0][14];


		switch($dato){
			case 1:


			if(($cta<>0))
			{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][1]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}



			break;

			case 2:

			if(($cta<>0))
			{				
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][2]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 3:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][3]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}



			break;

			case 4:
			if(($cta<>0))
			{
				$result_natu=$this->debito_credito($tipo,$this->dscau[0][4]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}



			break;

			case 5:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][5]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}





			break;

			case 6:
			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][6]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 7:
			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][7]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;


			case 8:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][8]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 9:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][9]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;
			case 10:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][10]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}



			break;

			case 11:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][11]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}



			break;

			case 24:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][15]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 25:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][16]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 26:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][17]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;


			case 27:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][18]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 28:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][19]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 29:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][20]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 30:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][21]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 49:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][22]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 51:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][23]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

			case 52:

			if(($cta<>0))
			{

				$result_natu=$this->debito_credito($tipo,$this->dscau[0][24]);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->asiento_detalle_formulario($causacion_asiento,1,$cta,$result_natu[0],$result_natu[1]);
			}


			break;

		}	
	}

	 
      $nm_select = "select COALESCE(sum(debito_asi),0),COALESCE(sum(credito_asi),0) from asientos_detalles_formularios where maestro_asi=$causacion_asiento and idformulario_asi=1 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_suma = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_suma[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_suma = false;
          $this->ds_suma_erro = $this->Db->ErrorMsg();
      } 
;

	$tot_deb=$this->ds_suma[0][0];
	$tot_cre=$this->ds_suma[0][1];



	
     $nm_select ="UPDATE _tmp_remisiones SET total_debito=$tot_deb,total_credito=$tot_cre where id=$this->id_ "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


	nmgp_Form_Num_Val($tot_deb, '.', ',',  0,  'S',  '1',  '');
	$this->sc_master_value('total_debito',$tot_deb);

	nmgp_Form_Num_Val($tot_cre, '.', ',',  0,  'S',  '1',  '');
	$this->sc_master_value('total_credito',$tot_cre);

	if($bandera==2){
		if($tot_deb <> $tot_cre){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Sumatorias diferentes del registro contable";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Sumatorias diferentes del registro contable";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calculo_descuento()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
 
      $nm_select = "select dscto from articulo_proveedor where cod_provee=(select proveedorid from _tmp_remisiones where id=$this->idcausacion_ ) and codarticulo_interno=$this->articulo_ "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsctop = array();
     if ($this->idcausacion_ != "" && $this->articulo_ != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsctop[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
		$this->dscto_  =(($this->recibida_ *$this->valor_ )*$valordscto)/100;
	}
else
	{
		$this->dscto_ =0;
	}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calculo_faltante()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$this->faltante_ =$this->cantidad_ -$this->recibida_ ;

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calculo_total()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$this->total_  = (($this->valor_ *$this->recibida_ ) - $this->dscto_  + $this->iva_ );

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calculoiva()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$ivaart=$this->iva_articulo($this->articulo_ ,'iva_compra');




$this->iva_ =((($this->valor_ *$this->recibida_ ) - $this->dscto_ ) *($ivaart/100)); 



$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function dpp_art__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$original_recibida_ = $this->recibida_;
$original_dpp_art_ = $this->dpp_art_;
$original_valor_ = $this->valor_;
$original_dscto_ = $this->dscto_;

if($this->recibida_ >0)
	{
	
	    
	    $vr_reci=($this->valor_ *$this->recibida_ )-$this->dscto_ ; 
	   
		
		if($this->dpp_art_ >$vr_reci)
			{
				
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Descuento Condicionado superior al costo del servicio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Descuento Condicionado superior al costo del servicio";
 }
;
				if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
	}




$modificado_recibida_ = $this->recibida_;
$modificado_dpp_art_ = $this->dpp_art_;
$modificado_valor_ = $this->valor_;
$modificado_dscto_ = $this->dscto_;
$this->nm_formatar_campos('recibida_', 'dpp_art_', 'valor_', 'dscto_');
$this->nmgp_refresh_fields = array();
if ($original_recibida_ !== $modificado_recibida_ || isset($this->nmgp_cmp_readonly['recibida_']) || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))
{
    $this->nmgp_refresh_fields[] = 'recibida_';
    $this->NM_ajax_changed['recibida_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dpp_art_ !== $modificado_dpp_art_ || isset($this->nmgp_cmp_readonly['dpp_art_']) || (isset($bFlagRead_dpp_art_) && $bFlagRead_dpp_art_))
{
    $this->nmgp_refresh_fields[] = 'dpp_art_';
    $this->NM_ajax_changed['dpp_art_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_valor_ !== $modificado_valor_ || isset($this->nmgp_cmp_readonly['valor_']) || (isset($bFlagRead_valor_) && $bFlagRead_valor_))
{
    $this->nmgp_refresh_fields[] = 'valor_';
    $this->NM_ajax_changed['valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_ !== $modificado_dscto_ || isset($this->nmgp_cmp_readonly['dscto_']) || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))
{
    $this->nmgp_refresh_fields[] = 'dscto_';
    $this->NM_ajax_changed['dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'dpp';
detalle_remisiones_pack_ajax_response();
exit;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function dscto__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$original_total_ = $this->total_;
$original_valor_ = $this->valor_;
$original_recibida_ = $this->recibida_;
$original_dscto_ = $this->dscto_;
$original_iva_ = $this->iva_;
$original_articulo_ = $this->articulo_;

$this->calculoiva();
$this->calculo_total();


$modificado_total_ = $this->total_;
$modificado_valor_ = $this->valor_;
$modificado_recibida_ = $this->recibida_;
$modificado_dscto_ = $this->dscto_;
$modificado_iva_ = $this->iva_;
$modificado_articulo_ = $this->articulo_;
$this->nm_formatar_campos('total_', 'valor_', 'recibida_', 'dscto_', 'iva_', 'articulo_');
$this->nmgp_refresh_fields = array();
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_valor_ !== $modificado_valor_ || isset($this->nmgp_cmp_readonly['valor_']) || (isset($bFlagRead_valor_) && $bFlagRead_valor_))
{
    $this->nmgp_refresh_fields[] = 'valor_';
    $this->NM_ajax_changed['valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_recibida_ !== $modificado_recibida_ || isset($this->nmgp_cmp_readonly['recibida_']) || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))
{
    $this->nmgp_refresh_fields[] = 'recibida_';
    $this->NM_ajax_changed['recibida_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_ !== $modificado_dscto_ || isset($this->nmgp_cmp_readonly['dscto_']) || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))
{
    $this->nmgp_refresh_fields[] = 'dscto_';
    $this->NM_ajax_changed['dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_iva_ !== $modificado_iva_ || isset($this->nmgp_cmp_readonly['iva_']) || (isset($bFlagRead_iva_) && $bFlagRead_iva_))
{
    $this->nmgp_refresh_fields[] = 'iva_';
    $this->NM_ajax_changed['iva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_articulo_ !== $modificado_articulo_ || isset($this->nmgp_cmp_readonly['articulo_']) || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))
{
    $this->nmgp_refresh_fields[] = 'articulo_';
    $this->NM_ajax_changed['articulo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'dscto';
detalle_remisiones_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function iva__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$original_total_ = $this->total_;
$original_valor_ = $this->valor_;
$original_recibida_ = $this->recibida_;
$original_dscto_ = $this->dscto_;
$original_iva_ = $this->iva_;

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
$this->calculo_total();

$modificado_total_ = $this->total_;
$modificado_valor_ = $this->valor_;
$modificado_recibida_ = $this->recibida_;
$modificado_dscto_ = $this->dscto_;
$modificado_iva_ = $this->iva_;
$this->nm_formatar_campos('total_', 'valor_', 'recibida_', 'dscto_', 'iva_');
$this->nmgp_refresh_fields = array();
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_valor_ !== $modificado_valor_ || isset($this->nmgp_cmp_readonly['valor_']) || (isset($bFlagRead_valor_) && $bFlagRead_valor_))
{
    $this->nmgp_refresh_fields[] = 'valor_';
    $this->NM_ajax_changed['valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_recibida_ !== $modificado_recibida_ || isset($this->nmgp_cmp_readonly['recibida_']) || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))
{
    $this->nmgp_refresh_fields[] = 'recibida_';
    $this->NM_ajax_changed['recibida_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_ !== $modificado_dscto_ || isset($this->nmgp_cmp_readonly['dscto_']) || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))
{
    $this->nmgp_refresh_fields[] = 'dscto_';
    $this->NM_ajax_changed['dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_iva_ !== $modificado_iva_ || isset($this->nmgp_cmp_readonly['iva_']) || (isset($bFlagRead_iva_) && $bFlagRead_iva_))
{
    $this->nmgp_refresh_fields[] = 'iva_';
    $this->NM_ajax_changed['iva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'iva';
detalle_remisiones_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function iva__onFocus()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$original_total_ = $this->total_;
$original_valor_ = $this->valor_;
$original_recibida_ = $this->recibida_;
$original_dscto_ = $this->dscto_;
$original_iva_ = $this->iva_;
$original_articulo_ = $this->articulo_;

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
$this->calculoiva();
$this->calculo_total();

$modificado_total_ = $this->total_;
$modificado_valor_ = $this->valor_;
$modificado_recibida_ = $this->recibida_;
$modificado_dscto_ = $this->dscto_;
$modificado_iva_ = $this->iva_;
$modificado_articulo_ = $this->articulo_;
$this->nm_formatar_campos('total_', 'valor_', 'recibida_', 'dscto_', 'iva_', 'articulo_');
$this->nmgp_refresh_fields = array();
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_valor_ !== $modificado_valor_ || isset($this->nmgp_cmp_readonly['valor_']) || (isset($bFlagRead_valor_) && $bFlagRead_valor_))
{
    $this->nmgp_refresh_fields[] = 'valor_';
    $this->NM_ajax_changed['valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_recibida_ !== $modificado_recibida_ || isset($this->nmgp_cmp_readonly['recibida_']) || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))
{
    $this->nmgp_refresh_fields[] = 'recibida_';
    $this->NM_ajax_changed['recibida_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_ !== $modificado_dscto_ || isset($this->nmgp_cmp_readonly['dscto_']) || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))
{
    $this->nmgp_refresh_fields[] = 'dscto_';
    $this->NM_ajax_changed['dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_iva_ !== $modificado_iva_ || isset($this->nmgp_cmp_readonly['iva_']) || (isset($bFlagRead_iva_) && $bFlagRead_iva_))
{
    $this->nmgp_refresh_fields[] = 'iva_';
    $this->NM_ajax_changed['iva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_articulo_ !== $modificado_articulo_ || isset($this->nmgp_cmp_readonly['articulo_']) || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))
{
    $this->nmgp_refresh_fields[] = 'articulo_';
    $this->NM_ajax_changed['articulo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'iva';
detalle_remisiones_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function recibida__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$original_recibida_ = $this->recibida_;
$original_idcausacion_ = $this->idcausacion_;
$original_articulo_ = $this->articulo_;
$original_dscto_ = $this->dscto_;
$original_valor_ = $this->valor_;
$original_total_ = $this->total_;
$original_iva_ = $this->iva_;

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
$this->calculo_descuento();
$this->calculoiva();
$this->calculo_total();

if($this->recibida_ >0)
	{
		$this->sc_ajax_javascript('nm_field_disabled', array("dpp_art_=", "", $this->nmgp_refresh_row));
;
	}
else
	{
		$this->sc_ajax_javascript('nm_field_disabled', array("dpp_art_=disabled", "", $this->nmgp_refresh_row));
;
	}

$modificado_recibida_ = $this->recibida_;
$modificado_idcausacion_ = $this->idcausacion_;
$modificado_articulo_ = $this->articulo_;
$modificado_dscto_ = $this->dscto_;
$modificado_valor_ = $this->valor_;
$modificado_total_ = $this->total_;
$modificado_iva_ = $this->iva_;
$this->nm_formatar_campos('recibida_', 'idcausacion_', 'articulo_', 'dscto_', 'valor_', 'total_', 'iva_');
$this->nmgp_refresh_fields = array();
if ($original_recibida_ !== $modificado_recibida_ || isset($this->nmgp_cmp_readonly['recibida_']) || (isset($bFlagRead_recibida_) && $bFlagRead_recibida_))
{
    $this->nmgp_refresh_fields[] = 'recibida_';
    $this->NM_ajax_changed['recibida_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_idcausacion_ !== $modificado_idcausacion_ || isset($this->nmgp_cmp_readonly['idcausacion_']) || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))
{
    $this->nmgp_refresh_fields[] = 'idcausacion_';
    $this->NM_ajax_changed['idcausacion_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_articulo_ !== $modificado_articulo_ || isset($this->nmgp_cmp_readonly['articulo_']) || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))
{
    $this->nmgp_refresh_fields[] = 'articulo_';
    $this->NM_ajax_changed['articulo_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_dscto_ !== $modificado_dscto_ || isset($this->nmgp_cmp_readonly['dscto_']) || (isset($bFlagRead_dscto_) && $bFlagRead_dscto_))
{
    $this->nmgp_refresh_fields[] = 'dscto_';
    $this->NM_ajax_changed['dscto_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_valor_ !== $modificado_valor_ || isset($this->nmgp_cmp_readonly['valor_']) || (isset($bFlagRead_valor_) && $bFlagRead_valor_))
{
    $this->nmgp_refresh_fields[] = 'valor_';
    $this->NM_ajax_changed['valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_iva_ !== $modificado_iva_ || isset($this->nmgp_cmp_readonly['iva_']) || (isset($bFlagRead_iva_) && $bFlagRead_iva_))
{
    $this->nmgp_refresh_fields[] = 'iva_';
    $this->NM_ajax_changed['iva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'recibida';
detalle_remisiones_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function recibida__onFocus()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  



$this->nm_formatar_campos();
$this->nmgp_refresh_fields = array();
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'recibida';
detalle_remisiones_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function valor__onChange()
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
$original_idcausacion_ = $this->idcausacion_;
$original_articulo_ = $this->articulo_;
$original_dscto_ = $this->dscto_;
$original_recibida_ = $this->recibida_;
$original_valor_ = $this->valor_;
$original_total_ = $this->total_;
$original_iva_ = $this->iva_;

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
$this->calculo_descuento();
$this->calculoiva();
$this->calculo_total();

$modificado_idcausacion_ = $this->idcausacion_;
$modificado_articulo_ = $this->articulo_;
$modificado_dscto_ = $this->dscto_;
$modificado_recibida_ = $this->recibida_;
$modificado_valor_ = $this->valor_;
$modificado_total_ = $this->total_;
$modificado_iva_ = $this->iva_;
$this->nm_formatar_campos('idcausacion_', 'articulo_', 'dscto_', 'recibida_', 'valor_', 'total_', 'iva_');
$this->nmgp_refresh_fields = array();
if ($original_idcausacion_ !== $modificado_idcausacion_ || isset($this->nmgp_cmp_readonly['idcausacion_']) || (isset($bFlagRead_idcausacion_) && $bFlagRead_idcausacion_))
{
    $this->nmgp_refresh_fields[] = 'idcausacion_';
    $this->NM_ajax_changed['idcausacion_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_articulo_ !== $modificado_articulo_ || isset($this->nmgp_cmp_readonly['articulo_']) || (isset($bFlagRead_articulo_) && $bFlagRead_articulo_))
{
    $this->nmgp_refresh_fields[] = 'articulo_';
    $this->NM_ajax_changed['articulo_'] = true;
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
if ($original_valor_ !== $modificado_valor_ || isset($this->nmgp_cmp_readonly['valor_']) || (isset($bFlagRead_valor_) && $bFlagRead_valor_))
{
    $this->nmgp_refresh_fields[] = 'valor_';
    $this->NM_ajax_changed['valor_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_total_ !== $modificado_total_ || isset($this->nmgp_cmp_readonly['total_']) || (isset($bFlagRead_total_) && $bFlagRead_total_))
{
    $this->nmgp_refresh_fields[] = 'total_';
    $this->NM_ajax_changed['total_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($original_iva_ !== $modificado_iva_ || isset($this->nmgp_cmp_readonly['iva_']) || (isset($bFlagRead_iva_) && $bFlagRead_iva_))
{
    $this->nmgp_refresh_fields[] = 'iva_';
    $this->NM_ajax_changed['iva_'] = true;
    $this->NM_ajax_force_values = true;
}
if ($this->NM_ajax_force_values)
{
    $this->ajax_return_values();
}
$this->NM_ajax_info['event_field'] = 'valor';
detalle_remisiones_pack_ajax_response();
exit;


$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function movimiento_proveedor($total_cau, $proved, $iden,$desc_mov,$obser_mov,$f_doc,$f_movi,$f_vence=NULL,$movi_inv){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function insertar_kardex_af($tipo_mov_kardexaf,$centro_kardexaf,$art_kardexaf,$docid_kardexaf,$cant_kardexaf,$valor_kardexaf,$usr_kardexaf,$emp_kardexaf,$tipo_cont_kardexaf,$factura_kardexaf,$subcentro_kardexaf,$observacion_kardexaf='')
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$momento_actual_kardexaf=date('Y-m-d h:i:s');

	 
      $nm_select = "select grupo,subgrupo,marca from articulo where idarticulo=$art_kardexaf"; 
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function buscar_naturaleza($cta_in){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	 
      $nm_select = "select naturaleza from puc where cuenta = $cta_in"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nat = array();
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
                      $this->ds_nat[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nat = false;
          $this->ds_nat_erro = $this->Db->ErrorMsg();
      } 
;

	$nat=$this->ds_nat[0][0];

	return $nat;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function traer_autoriza($centr_auto){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_autorizacion,resp_autorizacion1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_an = array();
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
                      $this->ds_an[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function traer_autoriza_dev($centr_auto){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	 
      $nm_select = "select resp_dev,resp_dev1 from centrocostos where codigoempresa=$centr_auto"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_an = array();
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
                      $this->ds_an[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';


	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice_serv"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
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
                      $this->ds_pro[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pro = false;
          $this->ds_pro_erro = $this->Db->ErrorMsg();
      } 
;
	$contarpr=count($this->ds_pro );

	 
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
			and movimiento=$movimiento_ser ) and servicio_art=$art_id and (cuenta_contable <> 0 or 
			cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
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


			if(($variable_ser==6 or $variable_ser==177) and $por_ser > 0)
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

			if(($variable_ser==25 or $variable_ser==178) and $por_ser == 0)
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

				if(!empty ($this->ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$this->ds_pro[$p][0];
						$vlr_pro=$this->ds_pro[$p][1];

						$vlrfinalpr=($vlr_pro*$valor_iva)/100;

						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
													  $sedepr, $prov_ser, $id_mov_ser, $fuente_ser, $movimiento_ser, 1,$sub_cent,    												  $tipo_asi_serv, $indice_serv,0, NULL,NULL,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($serv_cuenta);
					$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
						$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
												  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc, 															  $tipo_asi_serv,$indice_serv,0,NULL,NULL,NULL,NULL,NULL,$valor_base);
				}

			}


		}


	}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc , $fecha_grupo, $indice){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	 
      $nm_select = "select centro,valor from _tmp_prorratear where id_causa=$indice"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pro = array();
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
                      $this->ds_pro[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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





		if(($variable_case==6 or $variable_case==177) and $por_base > 0)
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

		if(($variable_case==25 or $variable_case==178)  and $por_base == 0)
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
			if(!empty ($this->ds_pro )){
				for($p=0;$p<$contarpr;$p++){
					$sub_cent=$this->ds_pro[$p][0];
					$vlr_pro=$this->ds_pro[$p][1];

					$vlrfinalpr=($vlr_pro*$valor_iva)/100;

					 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
												  $sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																	$sub_cent,$tipo_asi,$indice,0,NULL,NULL,NULL,NULL,NULL,$valor_base);

				}

			}else{	

				$cta_con=$this->traer_cuenta_puc($basegra);
				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
					$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
											  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
											  0,NULL,NULL,NULL,NULL,NULL,$valor_base);
			}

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
				if(!empty ($this->ds_pro )){
					for($p=0;$p<$contarpr;$p++){
						$sub_cent=$this->ds_pro[$p][0];
						$vlr_pro=$this->ds_pro[$p][1];

						$vlrfinalpr=($vlr_pro*$valor_iva)/100;

						 
      $nm_select = "select id_sede from empresa_subcentrocosto where id=$sub_cent"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_sd = array();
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
                      $this->ds_sd[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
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
													  $sedepr,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1, 																	   $sub_cent,$tipo_asi,$indice,0,NULL,NULL,NULL,NULL,NULL,$valor_base);

					}

				}else{

					$cta_con=$this->traer_cuenta_puc($cta_dafault);
					$result_natu=$this->debito_credito($tipo_con,$valor_iva);
					if(($result_natu[0]<>0) or ($result_natu[1]<>0))				


						$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
												  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
												  0,NULL,NULL,NULL,NULL,NULL,$valor_base);
				}
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  


	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	 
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


		 
      $nm_select = "select  (COALESCE(SUM(iva),0)),COALESCE(SUM((recibida*valor)-dscto),0) 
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
		$tot_iva=round($this->ds_ivagru[0][0]);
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= round(($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= round(($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (!isset($this->sc_temp_codigo)) {$this->sc_temp_codigo = (isset($_SESSION['codigo'])) ? $_SESSION['codigo'] : "";}
if (!isset($this->sc_temp_razon_prov)) {$this->sc_temp_razon_prov = (isset($_SESSION['razon_prov'])) ? $_SESSION['razon_prov'] : "";}
if (!isset($this->sc_temp_valor_minimo)) {$this->sc_temp_valor_minimo = (isset($_SESSION['valor_minimo'])) ? $_SESSION['valor_minimo'] : "";}
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		 
      $nm_select = "SELECT id_pro, valor FROM promociones_detalle WHERE (articulo=$idarti and (SELECT estado FROM 
		promociones WHERE id = id_pro) = 1)"; 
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
      $this->ds_porce = array();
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
                      $this->ds_porce[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_porce = false;
          $this->ds_porce_erro = $this->Db->ErrorMsg();
      } 
;
					$val_porcen = (!empty($this->ds_porce )) ? $this->ds_porce[0][0] : 0;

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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  


	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC LIMIT 1"; 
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



	if(!empty($this->dsinv ))
	{
		$inv_id_libinterna=$this->dsinv[0][0];
		 
      $nm_select = "SELECT `cantidad` FROM `exist_cc_consolidado` WHERE `centro_costo`=$sede_libinternadev and 		`articulo`=$cauarticulo_libinternadev"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bc = array();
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
                      $this->ds_bc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bc = false;
          $this->ds_bc_erro = $this->Db->ErrorMsg();
      } 
;
		$cant_antigua_libinterna=$this->ds_bc[0][0];
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/ 											$cantidades_inv_libinterna);

		
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=$cant_antigua_libinterna, 									c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 														cantidad_nueva=$cantidad_1_libinternadev, c_nuevo=$valorinv_inicial_libinternadev, 													total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 												costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;



	}
	else{

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

	}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	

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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 		$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$momento_inv=date('Y-m-d');
	 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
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



	if(!empty($this->dsinv ))
	{
		$inv_id_libinterna=$this->dsinv[0][0];
		 
      $nm_select = "SELECT `cantidad` FROM `exist_cc_consolidado` WHERE `centro_costo`=$sede_libinterna and 			`articulo`=$cauarticulo_libinterna"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_bc = array();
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
                      $this->ds_bc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_bc = false;
          $this->ds_bc_erro = $this->Db->ErrorMsg();
      } 
;
		$cant_antigua_libinterna=$this->ds_bc[0][0];
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/ 											$cantidades_inv_libinterna);

		
     $nm_select ="UPDATE inv_costopromedio SET fecha='$momento_inv',cantidad_saldo=$cant_antigua_libinterna, 									c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 														cantidad_nueva=$cantidad_1_libinterna, c_nuevo=$valorinv_inicial_libinterna, 													total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 												costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;



	}
	else{

		$cant_antigua_libinterna=0;
		$valor_antiguo_libinterna=0;
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno( $momento_inv,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 

	}



	if($tipocontabilidad_libinterna==1)	
	{
		$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	 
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='')
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
	 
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	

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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	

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
                detalle_remisiones_pack_ajax_response();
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT prefijo, consecutivo, (SELECT id_fuente FROM tipo_formulario_maestro WHERE id_formulario=$formulario),mov_inventario,fuente_con FROM tipo_formulario_prefijo WHERE (id_formulario=$formulario and subcentro=$subcen and prefijo='$prefijo')"; 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function impuesto_otro_articulo($productoart)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	 
      $nm_select = "select porcentaje, dinero from tabla_otros_impuestos where id = 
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


	return $resultt;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  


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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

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

		$result_res["fecha_ven"] = $fecha_vence;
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	 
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
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

	return array ($pre,$consecutivo,$identifica);
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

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
                 $rx->fields[10] = str_replace(',', '.', $rx->fields[10]);
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 $rx->fields[10] = (strpos(strtolower($rx->fields[10]), "e")) ? (float)$rx->fields[10] : $rx->fields[10];
                 $rx->fields[10] = (string)$rx->fields[10];
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
      $nm_select = "select redondear from empresa  where codigoempresa=$this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_redon = array();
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
                      $this->ds_redon[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_redon = false;
          $this->ds_redon_erro = $this->Db->ErrorMsg();
      } 
;
	$vr_red=$this->ds_redon[0][0];


	 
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

			if($vr_red > 0){
				$y= round($valor_venta / $vr_red);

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
                detalle_remisiones_pack_ajax_response();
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

			if($vr_red > 0){
				$y= round($valor_venta / $vr_red);

				$valor_venta= $y * $vr_red ;

			}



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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		}

	}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	 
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
		 
      $nm_select = "select porcentaje,base from tabla_iva where id =$id_reteiva"; 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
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

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  	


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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=NULL,
								   $por_ret_ica=NULL,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';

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
                detalle_remisiones_pack_ajax_response();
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
                detalle_remisiones_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  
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

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
  

	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_detalle_remisiones' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
        detalle_remisiones_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	return $resultado;
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
   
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
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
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
		$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';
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

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'on';
   
	$_SESSION['scriptcase']['detalle_remisiones']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['detalle_remisiones']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              detalle_remisiones_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['retorno_edit'] . "';";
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['table_refresh'] = true;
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['csrf_token'];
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

   function Form_lookup_un_medida_()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_ = $this->recibida_;
   $old_value_valor_ = $this->valor_;
   $old_value_dscto_ = $this->dscto_;
   $old_value_dpp_art_ = $this->dpp_art_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_idcausacion_ = $this->idcausacion_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_ = $this->recibida_;
   $unformatted_value_valor_ = $this->valor_;
   $unformatted_value_dscto_ = $this->dscto_;
   $unformatted_value_dpp_art_ = $this->dpp_art_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idcausacion_ = $this->idcausacion_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, descripcion  FROM medidas  ORDER BY descripcion";

   $this->articulo_ = $old_value_articulo_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_ = $old_value_recibida_;
   $this->valor_ = $old_value_valor_;
   $this->dscto_ = $old_value_dscto_;
   $this->dpp_art_ = $old_value_dpp_art_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->idcausacion_ = $old_value_idcausacion_;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['Lookup_un_medida_'][] = $rs->fields[0];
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
      $this->NM_case_insensitive = (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) ? true : false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              detalle_remisiones_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "articulo", $arg_search, $data_search);
      }
      if ($this->NM_case_insensitive)
      {
          $comando = str_replace("#lowerI#", "Upper(", $comando);
          $comando = str_replace("#lowerF#", ")", $comando);
      }
      else
      {
          $comando = str_replace("#lowerI#", "", $comando);
          $comando = str_replace("#lowerF#", "", $comando);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_detalle_remisiones = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['total'] = $qt_geral_reg_detalle_remisiones;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          detalle_remisiones_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          detalle_remisiones_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "idcausacion";$nm_numeric[] = "articulo";$nm_numeric[] = "cantidad";$nm_numeric[] = "valor";$nm_numeric[] = "iva";$nm_numeric[] = "dscto";$nm_numeric[] = "total";$nm_numeric[] = "recibida";$nm_numeric[] = "faltante";$nm_numeric[] = "sobrante";$nm_numeric[] = "consecutivotmp";$nm_numeric[] = "genera";$nm_numeric[] = "dpp_art";$nm_numeric[] = "id_ordenc";$nm_numeric[] = "un_medida";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['decimal_db'] == ".")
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
                 if ($this->NM_case_insensitive)
                 {
                     $Cmp  = sc_strtoupper($Cmp);
                 }
                 $prep .= $nm_aspas . $Cmp . $nm_aspas1;
             }
             $prep .= (empty($prep)) ? $nm_aspas . $nm_aspas1 : "";
             $comando .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $prep . ")";
             return;
         }
         $campo  = substr($this->Db->qstr($campo), 1, -1);
         if ($this->NM_case_insensitive)
         {
            $campo  = sc_strtoupper($campo);
         }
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
   function SC_lookup_articulo_($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_comando = "SELECT referencia_anter + '-' + parte_numero + '-' + nombre, idarticulo FROM articulo WHERE (referencia_anter + '-' + parte_numero + '-' + nombre LIKE '%$campo%') AND (centrocost=" . $_SESSION['usr_empresa'] . ") AND (tipo_articulo!=3)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nm_comando = "SELECT concat(referencia_anter,'-',parte_numero,'-',nombre), idarticulo FROM articulo WHERE (concat(referencia_anter,'-',parte_numero,'-',nombre) LIKE '%$campo%') AND (centrocost=" . $_SESSION['usr_empresa'] . ") AND (tipo_articulo!=3)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "SELECT referencia_anter&'-'&parte_numero&'-'&nombre, idarticulo FROM articulo WHERE (referencia_anter&'-'&parte_numero&'-'&nombre LIKE '%$campo%') AND (centrocost=" . $_SESSION['usr_empresa'] . ") AND (tipo_articulo!=3)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
      { 
          $nm_comando = "SELECT referencia_anter||'-'||parte_numero||'-'||nombre, idarticulo FROM articulo WHERE (referencia_anter||'-'||parte_numero||'-'||nombre LIKE '%$campo%') AND (centrocost=" . $_SESSION['usr_empresa'] . ") AND (tipo_articulo!=3)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "SELECT convert(char,referencia_anter) + '-' + parte_numero + '-' + nombre, idarticulo FROM articulo WHERE (convert(char,referencia_anter) + '-' + parte_numero + '-' + nombre LIKE '%$campo%') AND (centrocost=" . $_SESSION['usr_empresa'] . ") AND (tipo_articulo!=3)" ; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
      { 
          $nm_comando = "SELECT char(referencia_anter)||'-'||parte_numero||'-'||nombre, idarticulo FROM articulo WHERE (char(referencia_anter)||'-'||parte_numero||'-'||nombre LIKE '%$campo%') AND (centrocost=" . $_SESSION['usr_empresa'] . ") AND (tipo_articulo!=3)" ; 
      } 
      else 
      { 
          $nm_comando = "SELECT referencia_anter||'-'||parte_numero||'-'||nombre, idarticulo FROM articulo WHERE (referencia_anter||'-'||parte_numero||'-'||nombre LIKE '%$campo%') AND (centrocost=" . $_SESSION['usr_empresa'] . ") AND (tipo_articulo!=3)" ; 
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
       $nmgp_saida_form = "detalle_remisiones_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['nm_run_menu'] = 2;
       $nmgp_saida_form = "detalle_remisiones_fim.php";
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
       detalle_remisiones_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['masterValue']);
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
        $_SESSION['sc_session'][$this->Ini->sc_page]['detalle_remisiones']['masterValue'] = $this->NM_ajax_info['masterValue'];
    } // sc_master_value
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
    function sc_ajax_javascript($sJsFunc, $aParam = array())
    {
        if ($this->NM_ajax_flag)
        {
            $this->NM_ajax_info['ajaxJavascript'][] = array($sJsFunc, $aParam);
        }
        else
        {
            foreach ($aParam as $i => $v)
            {
                $aParam[$i] = '"' . str_replace('"', '\"', $v) . '"';
            }
            $this->NM_non_ajax_info['ajaxJavascript'][] = array($sJsFunc, $aParam);
        }
    } // sc_ajax_javascript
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

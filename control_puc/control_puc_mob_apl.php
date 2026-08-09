<?php
//
class control_puc_mob_apl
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
   var $puc_descripcion;
   var $puc_clase;
   var $puc_clase_existe;
   var $puc_clase_numero;
   var $puc_grupo;
   var $puc_grupo_existe;
   var $puc_grupo_numero;
   var $puc_cuenta;
   var $puc_cuenta_existe;
   var $puc_cuenta_numero;
   var $puc_subcuenta;
   var $puc_subcuenta_existe;
   var $puc_subcuenta_numero;
   var $auxiliar_actual;
   var $numero_subcuenta;
   var $numero_nuevo;
   var $lista_auxiliares;
   var $puc_naturaleza;
   var $puc_nat_clase;
   var $puc_nat_grupo;
   var $puc_nat_cuenta;
   var $puc_nat_subcuenta;
   var $c_complementaria;
   var $estado_result;
   var $ica;
   var $relleno;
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
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['auxiliar_actual']))
          {
              $this->auxiliar_actual = $this->NM_ajax_info['param']['auxiliar_actual'];
          }
          if (isset($this->NM_ajax_info['param']['c_complementaria']))
          {
              $this->c_complementaria = $this->NM_ajax_info['param']['c_complementaria'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['estado_result']))
          {
              $this->estado_result = $this->NM_ajax_info['param']['estado_result'];
          }
          if (isset($this->NM_ajax_info['param']['ica']))
          {
              $this->ica = $this->NM_ajax_info['param']['ica'];
          }
          if (isset($this->NM_ajax_info['param']['lista_auxiliares']))
          {
              $this->lista_auxiliares = $this->NM_ajax_info['param']['lista_auxiliares'];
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
          if (isset($this->NM_ajax_info['param']['numero_nuevo']))
          {
              $this->numero_nuevo = $this->NM_ajax_info['param']['numero_nuevo'];
          }
          if (isset($this->NM_ajax_info['param']['numero_subcuenta']))
          {
              $this->numero_subcuenta = $this->NM_ajax_info['param']['numero_subcuenta'];
          }
          if (isset($this->NM_ajax_info['param']['puc_clase']))
          {
              $this->puc_clase = $this->NM_ajax_info['param']['puc_clase'];
          }
          if (isset($this->NM_ajax_info['param']['puc_clase_existe']))
          {
              $this->puc_clase_existe = $this->NM_ajax_info['param']['puc_clase_existe'];
          }
          if (isset($this->NM_ajax_info['param']['puc_clase_numero']))
          {
              $this->puc_clase_numero = $this->NM_ajax_info['param']['puc_clase_numero'];
          }
          if (isset($this->NM_ajax_info['param']['puc_cuenta']))
          {
              $this->puc_cuenta = $this->NM_ajax_info['param']['puc_cuenta'];
          }
          if (isset($this->NM_ajax_info['param']['puc_cuenta_existe']))
          {
              $this->puc_cuenta_existe = $this->NM_ajax_info['param']['puc_cuenta_existe'];
          }
          if (isset($this->NM_ajax_info['param']['puc_cuenta_numero']))
          {
              $this->puc_cuenta_numero = $this->NM_ajax_info['param']['puc_cuenta_numero'];
          }
          if (isset($this->NM_ajax_info['param']['puc_descripcion']))
          {
              $this->puc_descripcion = $this->NM_ajax_info['param']['puc_descripcion'];
          }
          if (isset($this->NM_ajax_info['param']['puc_grupo']))
          {
              $this->puc_grupo = $this->NM_ajax_info['param']['puc_grupo'];
          }
          if (isset($this->NM_ajax_info['param']['puc_grupo_existe']))
          {
              $this->puc_grupo_existe = $this->NM_ajax_info['param']['puc_grupo_existe'];
          }
          if (isset($this->NM_ajax_info['param']['puc_grupo_numero']))
          {
              $this->puc_grupo_numero = $this->NM_ajax_info['param']['puc_grupo_numero'];
          }
          if (isset($this->NM_ajax_info['param']['puc_nat_clase']))
          {
              $this->puc_nat_clase = $this->NM_ajax_info['param']['puc_nat_clase'];
          }
          if (isset($this->NM_ajax_info['param']['puc_nat_cuenta']))
          {
              $this->puc_nat_cuenta = $this->NM_ajax_info['param']['puc_nat_cuenta'];
          }
          if (isset($this->NM_ajax_info['param']['puc_nat_grupo']))
          {
              $this->puc_nat_grupo = $this->NM_ajax_info['param']['puc_nat_grupo'];
          }
          if (isset($this->NM_ajax_info['param']['puc_nat_subcuenta']))
          {
              $this->puc_nat_subcuenta = $this->NM_ajax_info['param']['puc_nat_subcuenta'];
          }
          if (isset($this->NM_ajax_info['param']['puc_naturaleza']))
          {
              $this->puc_naturaleza = $this->NM_ajax_info['param']['puc_naturaleza'];
          }
          if (isset($this->NM_ajax_info['param']['puc_subcuenta']))
          {
              $this->puc_subcuenta = $this->NM_ajax_info['param']['puc_subcuenta'];
          }
          if (isset($this->NM_ajax_info['param']['puc_subcuenta_existe']))
          {
              $this->puc_subcuenta_existe = $this->NM_ajax_info['param']['puc_subcuenta_existe'];
          }
          if (isset($this->NM_ajax_info['param']['puc_subcuenta_numero']))
          {
              $this->puc_subcuenta_numero = $this->NM_ajax_info['param']['puc_subcuenta_numero'];
          }
          if (isset($this->NM_ajax_info['param']['relleno']))
          {
              $this->relleno = $this->NM_ajax_info['param']['relleno'];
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
      if (isset($this->usr_matriz) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_matriz'] = $this->usr_matriz;
      }
      if (isset($_POST["usr_matriz"]) && isset($this->usr_matriz)) 
      {
          $_SESSION['usr_matriz'] = $this->usr_matriz;
      }
      if (isset($_GET["usr_matriz"]) && isset($this->usr_matriz)) 
      {
          $_SESSION['usr_matriz'] = $this->usr_matriz;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['control_puc_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['control_puc_mob']['embutida_parms']);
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
                 nm_limpa_str_control_puc_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->usr_matriz)) 
          {
              $_SESSION['usr_matriz'] = $this->usr_matriz;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['control_puc_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_matriz)) 
          {
              $_SESSION['usr_matriz'] = $this->usr_matriz;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['control_puc_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['control_puc_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new control_puc_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['initialize'])
          {
              $_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_puc'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['control_puc_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['control_puc_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['control_puc_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_puc_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_puc_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('control_puc_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_puc_mob']['label'] = "Nueva cuenta";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "control_puc_mob")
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



      $_SESSION['scriptcase']['error_icon']['control_puc_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['control_puc_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['ok'] = "on";
      $this->nmgp_botoes['facebook'] = "off";
      $this->nmgp_botoes['google'] = "off";
      $this->nmgp_botoes['twitter'] = "off";
      $this->nmgp_botoes['paypal'] = "off";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_puc_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['control_puc_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['control_puc_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("control_puc_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'control_puc_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'control_puc_mob_help.txt');
          if ($arr_link_webhelp)
          {
              foreach ($arr_link_webhelp as $str_link_webhelp)
              {
                  $str_link_webhelp = trim($str_link_webhelp);
                  if ('contr:' == substr($str_link_webhelp, 0, 6))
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
          require_once($this->Ini->path_embutida . 'control_puc/control_puc_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "control_puc_mob_erro.class.php"); 
      }
      $this->Erro      = new control_puc_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['control_puc_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Gera_log_access'] = false;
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
         $this->puc_clase = "";
         $this->puc_clase_existe = "";
         $this->puc_grupo = "";
         $this->puc_grupo_existe = "";
         $this->puc_cuenta = "";
         $this->puc_cuenta_existe = "";
         $this->puc_subcuenta = "";
         $this->puc_subcuenta_existe = "";
         $this->lista_auxiliares = "";
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('validate_c_complementaria' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'c_complementaria');
          }
          if ('validate_numero_subcuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_subcuenta');
          }
          if ('validate_auxiliar_actual' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'auxiliar_actual');
          }
          if ('validate_numero_nuevo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_nuevo');
          }
          if ('validate_puc_naturaleza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_naturaleza');
          }
          if ('validate_puc_descripcion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_descripcion');
          }
          if ('validate_estado_result' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado_result');
          }
          if ('validate_relleno' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'relleno');
          }
          if ('validate_ica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ica');
          }
          if ('validate_puc_clase_numero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_clase_numero');
          }
          if ('validate_puc_nat_clase' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_nat_clase');
          }
          if ('validate_puc_grupo_numero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_grupo_numero');
          }
          if ('validate_puc_nat_grupo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_nat_grupo');
          }
          if ('validate_puc_cuenta_numero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_cuenta_numero');
          }
          if ('validate_puc_nat_cuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_nat_cuenta');
          }
          if ('validate_puc_subcuenta_numero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_subcuenta_numero');
          }
          if ('validate_puc_nat_subcuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'puc_nat_subcuenta');
          }
          control_puc_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_numero_nuevo_onchange' == $this->NM_ajax_opcao)
          {
              $this->numero_nuevo_onChange();
          }
          if ('event_numero_subcuenta_onchange' == $this->NM_ajax_opcao)
          {
              $this->numero_subcuenta_onChange();
          }
          if ('event_puc_nat_clase_onclick' == $this->NM_ajax_opcao)
          {
              $this->puc_nat_clase_onClick();
          }
          control_puc_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_select']['auxiliar_actual']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->auxiliar_actual = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_select']['auxiliar_actual'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              control_puc_mob_pack_ajax_response();
              exit;
          }
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          $this->nm_gera_html();
          $this->NM_close_db(); 
          $this->nmgp_opcao = ""; 
          exit; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  control_puc_mob_pack_ajax_response();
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
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  control_puc_mob_pack_ajax_response();
                  exit;
              }
              $campos_erro = $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros);
              $this->Campos_Mens_erro = ""; 
              $this->Erro->mensagem(__FILE__, __LINE__, "critica", $campos_erro); 
              $this->nmgp_opc_ant = $this->nmgp_opcao ; 
              if ($this->nmgp_opcao == "incluir") 
              { 
                  $GLOBALS["erro_incl"] = 1; 
              }
              $this->nmgp_opcao = "nada" ; 
          }
      }
//
      if (!isset($nm_form_submit) && $this->nmgp_opcao != "nada")
      {
          $this->puc_descripcion = "" ;  
          $this->puc_clase = "" ;  
          $this->puc_clase_existe = "" ;  
          $this->puc_clase_numero = "" ;  
          $this->puc_grupo = "" ;  
          $this->puc_grupo_existe = "" ;  
          $this->puc_grupo_numero = "" ;  
          $this->puc_cuenta = "" ;  
          $this->puc_cuenta_existe = "" ;  
          $this->puc_cuenta_numero = "" ;  
          $this->puc_subcuenta = "" ;  
          $this->puc_subcuenta_existe = "" ;  
          $this->puc_subcuenta_numero = "" ;  
          $this->auxiliar_actual = "" ;  
          $this->numero_subcuenta = "" ;  
          $this->numero_nuevo = "" ;  
          $this->lista_auxiliares = "" ;  
          $this->puc_naturaleza = "" ;  
          $this->puc_nat_clase = "" ;  
          $this->puc_nat_grupo = "" ;  
          $this->puc_nat_cuenta = "" ;  
          $this->puc_nat_subcuenta = "" ;  
          $this->c_complementaria = "" ;  
          $this->estado_result = "" ;  
          $this->ica = "" ;  
          $this->relleno = "" ;  
          $this->puc_clase = "";
          $this->puc_clase_existe = "";
          $this->puc_grupo = "";
          $this->puc_grupo_existe = "";
          $this->puc_cuenta = "";
          $this->puc_cuenta_existe = "";
          $this->puc_subcuenta = "";
          $this->puc_subcuenta_existe = "";
          $this->lista_auxiliares = "";
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form'] as $NM_campo => $NM_valor)
              {
                  $$NM_campo = $NM_valor;
              }
          }
      }
      else
      {
           if ($this->nmgp_opcao != "nada")
           {
           }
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "" || $campos_erro != "" || !isset($this->bok) || $this->bok != "OK" || $this->nmgp_opcao == "recarga")
      {
          if ($Campos_Crit == "" && empty($Campos_Falta) && $this->Campos_Mens_erro == "" && !isset($this->bok) && $this->nmgp_opcao != "recarga")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos']))
              { 
                  $c_complementaria = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][0]; 
                  $numero_subcuenta = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][1]; 
                  $auxiliar_actual = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][2]; 
                  $numero_nuevo = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][3]; 
                  $puc_naturaleza = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][4]; 
                  $puc_descripcion = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][5]; 
                  $estado_result = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][6]; 
                  $relleno = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][7]; 
                  $ica = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][8]; 
                  $puc_clase = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][9]; 
                  $puc_clase_existe = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][10]; 
                  $puc_clase_numero = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][11]; 
                  $puc_nat_clase = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][12]; 
                  $puc_grupo = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][13]; 
                  $puc_grupo_existe = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][14]; 
                  $puc_grupo_numero = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][15]; 
                  $puc_nat_grupo = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][16]; 
                  $puc_cuenta = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][17]; 
                  $puc_cuenta_existe = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][18]; 
                  $puc_cuenta_numero = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][19]; 
                  $puc_nat_cuenta = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][20]; 
                  $puc_subcuenta = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][21]; 
                  $puc_subcuenta_existe = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][22]; 
                  $puc_subcuenta_numero = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][23]; 
                  $puc_nat_subcuenta = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][24]; 
                  $lista_auxiliares = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][25]; 
              } 
          }
          $this->nm_gera_html();
          $this->NM_close_db(); 
      }
      elseif (isset($this->bok) && $this->bok == "OK")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'] = array(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][0] = $this->c_complementaria; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][1] = $this->numero_subcuenta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][2] = $this->auxiliar_actual; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][3] = $this->numero_nuevo; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][4] = $this->puc_naturaleza; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][5] = $this->puc_descripcion; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][6] = $this->estado_result; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][7] = $this->relleno; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][8] = $this->ica; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][9] = $this->puc_clase; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][10] = $this->puc_clase_existe; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][11] = $this->puc_clase_numero; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][12] = $this->puc_nat_clase; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][13] = $this->puc_grupo; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][14] = $this->puc_grupo_existe; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][15] = $this->puc_grupo_numero; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][16] = $this->puc_nat_grupo; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][17] = $this->puc_cuenta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][18] = $this->puc_cuenta_existe; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][19] = $this->puc_cuenta_numero; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][20] = $this->puc_nat_cuenta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][21] = $this->puc_subcuenta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][22] = $this->puc_subcuenta_existe; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][23] = $this->puc_subcuenta_numero; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][24] = $this->puc_nat_subcuenta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['campos'][25] = $this->lista_auxiliares; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['redir'] == "redir")
          {
              $this->nmgp_redireciona(); 
          }
          else
          {
              $contr_menu = "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['iframe_menu'])
              {
                  $contr_menu = "glo_menu";
              }
              if (isset($_SESSION['scriptcase']['sc_ult_apl_menu']) && in_array("control_puc_mob", $_SESSION['scriptcase']['sc_ult_apl_menu']))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona_form("control_puc_mob_fim.php", $this->nm_location, $contr_menu); 
              }
              else
              {
                  $this->nm_gera_html();
                  if (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['embutida_proc'])
                  { 
                      $this->NM_close_db(); 
                  } 
              }
          }
          $this->NM_close_db(); 
          if ($this->NM_ajax_flag)
          {
              control_puc_mob_pack_ajax_response();
              exit;
          }
      }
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "control_puc_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Nueva cuenta") ?></TITLE>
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
<form name="Fdown" method="get" action="control_puc_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="control_puc_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="control_puc_mob.php" target="_self" style="display: none"> 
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
   function NM_gera_log_insert($orig="Scriptcase", $evento="", $texto="")
   {
       $delim  = "'";
       $delim1 = "'";
       if (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_access))
       { 
           $delim  = "#";
           $delim1 = "#";
       } 
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'control_puc_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'control_puc_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'control_puc_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               control_puc_mob_pack_ajax_response();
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
           case 'c_complementaria':
               return "C. Complementaria";
               break;
           case 'numero_subcuenta':
               return "Numero subcuenta";
               break;
           case 'auxiliar_actual':
               return "Ultimo";
               break;
           case 'numero_nuevo':
               return "Nuevo";
               break;
           case 'puc_naturaleza':
               return "Naturaleza";
               break;
           case 'puc_descripcion':
               return "Descripción";
               break;
           case 'estado_result':
               return "Presentar en estado de resultado";
               break;
           case 'relleno':
               return "";
               break;
           case 'ica':
               return "Aplica para pago de ICA ?";
               break;
           case 'puc_clase':
               return "Clase";
               break;
           case 'puc_clase_existe':
               return "";
               break;
           case 'puc_clase_numero':
               return "";
               break;
           case 'puc_nat_clase':
               return "";
               break;
           case 'puc_grupo':
               return "Grupo";
               break;
           case 'puc_grupo_existe':
               return "";
               break;
           case 'puc_grupo_numero':
               return "";
               break;
           case 'puc_nat_grupo':
               return "";
               break;
           case 'puc_cuenta':
               return "Cuenta";
               break;
           case 'puc_cuenta_existe':
               return "";
               break;
           case 'puc_cuenta_numero':
               return "";
               break;
           case 'puc_nat_cuenta':
               return "";
               break;
           case 'puc_subcuenta':
               return "Subcuenta";
               break;
           case 'puc_subcuenta_existe':
               return "";
               break;
           case 'puc_subcuenta_numero':
               return "";
               break;
           case 'puc_nat_subcuenta':
               return "";
               break;
           case 'lista_auxiliares':
               return "";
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
              if (!isset($this->NM_ajax_info['errList']['geral_control_puc_mob']) || !is_array($this->NM_ajax_info['errList']['geral_control_puc_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_control_puc_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_control_puc_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'c_complementaria' == $filtro)
        $this->ValidateField_c_complementaria($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_subcuenta' == $filtro)
        $this->ValidateField_numero_subcuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'auxiliar_actual' == $filtro)
        $this->ValidateField_auxiliar_actual($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_nuevo' == $filtro)
        $this->ValidateField_numero_nuevo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_naturaleza' == $filtro)
        $this->ValidateField_puc_naturaleza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_descripcion' == $filtro)
        $this->ValidateField_puc_descripcion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado_result' == $filtro)
        $this->ValidateField_estado_result($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'relleno' == $filtro)
        $this->ValidateField_relleno($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ica' == $filtro)
        $this->ValidateField_ica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_clase_numero' == $filtro)
        $this->ValidateField_puc_clase_numero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_nat_clase' == $filtro)
        $this->ValidateField_puc_nat_clase($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_grupo_numero' == $filtro)
        $this->ValidateField_puc_grupo_numero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_nat_grupo' == $filtro)
        $this->ValidateField_puc_nat_grupo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_cuenta_numero' == $filtro)
        $this->ValidateField_puc_cuenta_numero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_nat_cuenta' == $filtro)
        $this->ValidateField_puc_nat_cuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_subcuenta_numero' == $filtro)
        $this->ValidateField_puc_subcuenta_numero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'puc_nat_subcuenta' == $filtro)
        $this->ValidateField_puc_nat_subcuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);

      if (empty($Campos_Crit) && empty($Campos_Falta))
      {
      if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
      {
      $_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_c_complementaria = $this->c_complementaria;
    $original_estado_result = $this->estado_result;
    $original_numero_nuevo = $this->numero_nuevo;
    $original_numero_subcuenta = $this->numero_subcuenta;
    $original_puc_clase_numero = $this->puc_clase_numero;
    $original_puc_cuenta_numero = $this->puc_cuenta_numero;
    $original_puc_descripcion = $this->puc_descripcion;
    $original_puc_grupo_numero = $this->puc_grupo_numero;
    $original_puc_nat_clase = $this->puc_nat_clase;
    $original_puc_nat_cuenta = $this->puc_nat_cuenta;
    $original_puc_nat_grupo = $this->puc_nat_grupo;
    $original_puc_nat_subcuenta = $this->puc_nat_subcuenta;
    $original_puc_naturaleza = $this->puc_naturaleza;
    $original_puc_subcuenta_numero = $this->puc_subcuenta_numero;
}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  $clase =  substr($this->numero_subcuenta ,0,1);
$grupo =  substr($this->numero_subcuenta ,0,2);
$cuenta =  substr($this->numero_subcuenta ,0,4);
$subcuenta =  substr($this->numero_subcuenta ,0,6);

$compl1 = $this->c_complementaria ;
$compl =' tipo=(SELECT tipo_puc FROM `parametrizacion_contabilidad` where empresa = '.$this->sc_temp_usr_matriz.') and ';

 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$clase' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_clase = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_clase[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_clase = false;
          $this->ds_clase_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$grupo' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grupo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_grupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grupo = false;
          $this->ds_grupo_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT descripcion FROM puc where $compl  cuenta='$cuenta' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuenta = false;
          $this->ds_cuenta_erro = $this->Db->ErrorMsg();
      } 
;
 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$subcuenta' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_subcuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_subcuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_subcuenta = false;
          $this->ds_subcuenta_erro = $this->Db->ErrorMsg();
      } 
;

 
      $nm_select = "SELECT tipo_puc FROM `parametrizacion_contabilidad` where empresa = $this->sc_temp_usr_matriz"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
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
                      $this->ds_tipo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo = false;
          $this->ds_tipo_erro = $this->Db->ErrorMsg();
      } 
;
$tip = (empty($this->ds_tipo )) ? 0 : $this->ds_tipo[0][0];

if(empty($this->ds_clase )){
	
     $nm_select ="INSERT INTO `puc`(`cuenta`, `descripcion`, `naturaleza`, `tipo`,`grupo`,`cuenta_cmp`) VALUES  	('$clase','$this->puc_clase_numero',$this->puc_nat_clase ,$tip,'$clase','$this->c_complementaria')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                control_puc_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
if(empty($this->ds_grupo )){
	
     $nm_select ="INSERT INTO `puc`(`cuenta`, `descripcion`, `naturaleza`, `tipo`,`grupo`,`cuenta_cmp`) VALUES  	('$grupo','$this->puc_grupo_numero',$this->puc_nat_grupo ,$tip,'$clase','$this->c_complementaria')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                control_puc_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
if(empty($this->ds_cuenta )){
	
     $nm_select ="INSERT INTO `puc`(`cuenta`, `descripcion`, `naturaleza`, `tipo`,`grupo`,`cuenta_cmp`) VALUES  	('$cuenta','$this->puc_cuenta_numero',$this->puc_nat_cuenta ,$tip,'$clase','$this->c_complementaria')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                control_puc_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
if(empty($this->ds_subcuenta )){
	
     $nm_select ="INSERT INTO `puc`(`cuenta`, `descripcion`, `naturaleza`, `tipo`,`grupo`,`cuenta_cmp`) VALUES  	('$subcuenta','$this->puc_subcuenta_numero',$this->puc_nat_subcuenta ,$tip,'$clase','$this->c_complementaria')"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                control_puc_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}

$new = $this->numero_subcuenta .$this->numero_nuevo ;

     $nm_select ="INSERT INTO `puc`(`cuenta`, `descripcion`, `naturaleza`, `tipo`,`grupo`,`cuenta_cmp`,`estado_result`) VALUES  	('$new','$this->puc_descripcion',$this->puc_naturaleza ,$tip,'$clase','$this->c_complementaria',$this->estado_result )"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                control_puc_mob_pack_ajax_response();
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

 if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
      $this->NM_commit_db();
      $this->NM_close_db();
echo "<script type=\"text/javascript\">";
echo "setTimeout(function() { window.location = \"" . $this->nmgp_url_saida . "?script_case_init=" . $this->form_encode_input($this->Ini->sc_page) . "\"; }, 500);";
echo "</script>";
if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
exit;
if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_c_complementaria != $this->c_complementaria || (isset($bFlagRead_c_complementaria) && $bFlagRead_c_complementaria)))
    {
        $this->ajax_return_values_c_complementaria(true);
    }
    if (($original_estado_result != $this->estado_result || (isset($bFlagRead_estado_result) && $bFlagRead_estado_result)))
    {
        $this->ajax_return_values_estado_result(true);
    }
    if (($original_numero_nuevo != $this->numero_nuevo || (isset($bFlagRead_numero_nuevo) && $bFlagRead_numero_nuevo)))
    {
        $this->ajax_return_values_numero_nuevo(true);
    }
    if (($original_numero_subcuenta != $this->numero_subcuenta || (isset($bFlagRead_numero_subcuenta) && $bFlagRead_numero_subcuenta)))
    {
        $this->ajax_return_values_numero_subcuenta(true);
    }
    if (($original_puc_clase_numero != $this->puc_clase_numero || (isset($bFlagRead_puc_clase_numero) && $bFlagRead_puc_clase_numero)))
    {
        $this->ajax_return_values_puc_clase_numero(true);
    }
    if (($original_puc_cuenta_numero != $this->puc_cuenta_numero || (isset($bFlagRead_puc_cuenta_numero) && $bFlagRead_puc_cuenta_numero)))
    {
        $this->ajax_return_values_puc_cuenta_numero(true);
    }
    if (($original_puc_descripcion != $this->puc_descripcion || (isset($bFlagRead_puc_descripcion) && $bFlagRead_puc_descripcion)))
    {
        $this->ajax_return_values_puc_descripcion(true);
    }
    if (($original_puc_grupo_numero != $this->puc_grupo_numero || (isset($bFlagRead_puc_grupo_numero) && $bFlagRead_puc_grupo_numero)))
    {
        $this->ajax_return_values_puc_grupo_numero(true);
    }
    if (($original_puc_nat_clase != $this->puc_nat_clase || (isset($bFlagRead_puc_nat_clase) && $bFlagRead_puc_nat_clase)))
    {
        $this->ajax_return_values_puc_nat_clase(true);
    }
    if (($original_puc_nat_cuenta != $this->puc_nat_cuenta || (isset($bFlagRead_puc_nat_cuenta) && $bFlagRead_puc_nat_cuenta)))
    {
        $this->ajax_return_values_puc_nat_cuenta(true);
    }
    if (($original_puc_nat_grupo != $this->puc_nat_grupo || (isset($bFlagRead_puc_nat_grupo) && $bFlagRead_puc_nat_grupo)))
    {
        $this->ajax_return_values_puc_nat_grupo(true);
    }
    if (($original_puc_nat_subcuenta != $this->puc_nat_subcuenta || (isset($bFlagRead_puc_nat_subcuenta) && $bFlagRead_puc_nat_subcuenta)))
    {
        $this->ajax_return_values_puc_nat_subcuenta(true);
    }
    if (($original_puc_naturaleza != $this->puc_naturaleza || (isset($bFlagRead_puc_naturaleza) && $bFlagRead_puc_naturaleza)))
    {
        $this->ajax_return_values_puc_naturaleza(true);
    }
    if (($original_puc_subcuenta_numero != $this->puc_subcuenta_numero || (isset($bFlagRead_puc_subcuenta_numero) && $bFlagRead_puc_subcuenta_numero)))
    {
        $this->ajax_return_values_puc_subcuenta_numero(true);
    }
}
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off'; 
      }
      }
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

    function ValidateField_c_complementaria(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->c_complementaria) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'c_complementaria';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_c_complementaria

    function ValidateField_numero_subcuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_subcuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_subcuenta'] == "on")) 
      { 
          if ($this->numero_subcuenta == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Numero subcuenta" ; 
              if (!isset($Campos_Erros['numero_subcuenta']))
              {
                  $Campos_Erros['numero_subcuenta'] = array();
              }
              $Campos_Erros['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['numero_subcuenta']) || !is_array($this->NM_ajax_info['errList']['numero_subcuenta']))
                  {
                      $this->NM_ajax_info['errList']['numero_subcuenta'] = array();
                  }
                  $this->NM_ajax_info['errList']['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->numero_subcuenta) > 6) 
          { 
              $hasError = true;
              $Campos_Crit .= "Numero subcuenta " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 6 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_subcuenta']))
              {
                  $Campos_Erros['numero_subcuenta'] = array();
              }
              $Campos_Erros['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 6 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_subcuenta']) || !is_array($this->NM_ajax_info['errList']['numero_subcuenta']))
              {
                  $this->NM_ajax_info['errList']['numero_subcuenta'] = array();
              }
              $this->NM_ajax_info['errList']['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 6 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
          if (NM_utf8_strlen($this->numero_subcuenta) < 6) 
          { 
              $hasError = true;
              $Campos_Crit .= "Numero subcuenta " . $this->Ini->Nm_lang['lang_errm_mnch'] . " 6 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_subcuenta']))
              {
                  $Campos_Erros['numero_subcuenta'] = array();
              }
              $Campos_Erros['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_mnch'] . " 6 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_subcuenta']) || !is_array($this->NM_ajax_info['errList']['numero_subcuenta']))
              {
                  $this->NM_ajax_info['errList']['numero_subcuenta'] = array();
              }
              $this->NM_ajax_info['errList']['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_mnch'] . " 6 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
      $Teste_trab = "01234567890123456789";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8")
      {
          $Teste_trab = NM_conv_charset($Teste_trab, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
;
      $Teste_trab = $Teste_trab . chr(10) . chr(13) ; 
      $Teste_compara = $this->numero_subcuenta ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $Teste_critica = 0 ; 
          for ($x = 0; $x < mb_strlen($this->numero_subcuenta, $_SESSION['scriptcase']['charset']); $x++) 
          { 
               for ($y = 0; $y < mb_strlen($Teste_trab, $_SESSION['scriptcase']['charset']); $y++) 
               { 
                    if (sc_substr($Teste_compara, $x, 1) == sc_substr($Teste_trab, $y, 1) ) 
                    { 
                        break ; 
                    } 
               } 
               if (sc_substr($Teste_compara, $x, 1) != sc_substr($Teste_trab, $y, 1) )  
               { 
                  $Teste_critica = 1 ; 
               } 
          } 
          if ($Teste_critica == 1) 
          { 
              $hasError = true;
              $Campos_Crit .= "Numero subcuenta " . $this->Ini->Nm_lang['lang_errm_ivch']; 
              if (!isset($Campos_Erros['numero_subcuenta']))
              {
                  $Campos_Erros['numero_subcuenta'] = array();
              }
              $Campos_Erros['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
              if (!isset($this->NM_ajax_info['errList']['numero_subcuenta']) || !is_array($this->NM_ajax_info['errList']['numero_subcuenta']))
              {
                  $this->NM_ajax_info['errList']['numero_subcuenta'] = array();
              }
              $this->NM_ajax_info['errList']['numero_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'numero_subcuenta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_numero_subcuenta

    function ValidateField_auxiliar_actual(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->auxiliar_actual) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Ultimo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['auxiliar_actual']))
              {
                  $Campos_Erros['auxiliar_actual'] = array();
              }
              $Campos_Erros['auxiliar_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['auxiliar_actual']) || !is_array($this->NM_ajax_info['errList']['auxiliar_actual']))
              {
                  $this->NM_ajax_info['errList']['auxiliar_actual'] = array();
              }
              $this->NM_ajax_info['errList']['auxiliar_actual'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'auxiliar_actual';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_auxiliar_actual

    function ValidateField_numero_nuevo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_nuevo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['numero_nuevo'] == "on")) 
      { 
          if ($this->numero_nuevo == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Nuevo" ; 
              if (!isset($Campos_Erros['numero_nuevo']))
              {
                  $Campos_Erros['numero_nuevo'] = array();
              }
              $Campos_Erros['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['numero_nuevo']) || !is_array($this->NM_ajax_info['errList']['numero_nuevo']))
                  {
                      $this->NM_ajax_info['errList']['numero_nuevo'] = array();
                  }
                  $this->NM_ajax_info['errList']['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->numero_nuevo) > 3) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nuevo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 3 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_nuevo']))
              {
                  $Campos_Erros['numero_nuevo'] = array();
              }
              $Campos_Erros['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 3 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_nuevo']) || !is_array($this->NM_ajax_info['errList']['numero_nuevo']))
              {
                  $this->NM_ajax_info['errList']['numero_nuevo'] = array();
              }
              $this->NM_ajax_info['errList']['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 3 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
          if (NM_utf8_strlen($this->numero_nuevo) < 3) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nuevo " . $this->Ini->Nm_lang['lang_errm_mnch'] . " 3 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['numero_nuevo']))
              {
                  $Campos_Erros['numero_nuevo'] = array();
              }
              $Campos_Erros['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_mnch'] . " 3 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['numero_nuevo']) || !is_array($this->NM_ajax_info['errList']['numero_nuevo']))
              {
                  $this->NM_ajax_info['errList']['numero_nuevo'] = array();
              }
              $this->NM_ajax_info['errList']['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_mnch'] . " 3 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
      $Teste_trab = "01234567890123456789";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8")
      {
          $Teste_trab = NM_conv_charset($Teste_trab, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
;
      $Teste_trab = $Teste_trab . chr(10) . chr(13) ; 
      $Teste_compara = $this->numero_nuevo ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $Teste_critica = 0 ; 
          for ($x = 0; $x < mb_strlen($this->numero_nuevo, $_SESSION['scriptcase']['charset']); $x++) 
          { 
               for ($y = 0; $y < mb_strlen($Teste_trab, $_SESSION['scriptcase']['charset']); $y++) 
               { 
                    if (sc_substr($Teste_compara, $x, 1) == sc_substr($Teste_trab, $y, 1) ) 
                    { 
                        break ; 
                    } 
               } 
               if (sc_substr($Teste_compara, $x, 1) != sc_substr($Teste_trab, $y, 1) )  
               { 
                  $Teste_critica = 1 ; 
               } 
          } 
          if ($Teste_critica == 1) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nuevo " . $this->Ini->Nm_lang['lang_errm_ivch']; 
              if (!isset($Campos_Erros['numero_nuevo']))
              {
                  $Campos_Erros['numero_nuevo'] = array();
              }
              $Campos_Erros['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
              if (!isset($this->NM_ajax_info['errList']['numero_nuevo']) || !is_array($this->NM_ajax_info['errList']['numero_nuevo']))
              {
                  $this->NM_ajax_info['errList']['numero_nuevo'] = array();
              }
              $this->NM_ajax_info['errList']['numero_nuevo'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'numero_nuevo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_numero_nuevo

    function ValidateField_puc_naturaleza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->puc_naturaleza == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_naturaleza']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_naturaleza'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Naturaleza" ; 
          if (!isset($Campos_Erros['puc_naturaleza']))
          {
              $Campos_Erros['puc_naturaleza'] = array();
          }
          $Campos_Erros['puc_naturaleza'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_naturaleza']) || !is_array($this->NM_ajax_info['errList']['puc_naturaleza']))
                  {
                      $this->NM_ajax_info['errList']['puc_naturaleza'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_naturaleza'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->puc_naturaleza != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_naturaleza']) && !in_array($this->puc_naturaleza, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_naturaleza']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['puc_naturaleza']))
              {
                  $Campos_Erros['puc_naturaleza'] = array();
              }
              $Campos_Erros['puc_naturaleza'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['puc_naturaleza']) || !is_array($this->NM_ajax_info['errList']['puc_naturaleza']))
              {
                  $this->NM_ajax_info['errList']['puc_naturaleza'] = array();
              }
              $this->NM_ajax_info['errList']['puc_naturaleza'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_naturaleza';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_naturaleza

    function ValidateField_puc_descripcion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->puc_descripcion = sc_strtoupper($this->puc_descripcion); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_descripcion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_descripcion'] == "on")) 
      { 
          if ($this->puc_descripcion == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Descripción" ; 
              if (!isset($Campos_Erros['puc_descripcion']))
              {
                  $Campos_Erros['puc_descripcion'] = array();
              }
              $Campos_Erros['puc_descripcion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_descripcion']) || !is_array($this->NM_ajax_info['errList']['puc_descripcion']))
                  {
                      $this->NM_ajax_info['errList']['puc_descripcion'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_descripcion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->puc_descripcion) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Descripción " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['puc_descripcion']))
              {
                  $Campos_Erros['puc_descripcion'] = array();
              }
              $Campos_Erros['puc_descripcion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['puc_descripcion']) || !is_array($this->NM_ajax_info['errList']['puc_descripcion']))
              {
                  $this->NM_ajax_info['errList']['puc_descripcion'] = array();
              }
              $this->NM_ajax_info['errList']['puc_descripcion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_descripcion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_descripcion

    function ValidateField_estado_result(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->estado_result == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['estado_result']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['estado_result'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Presentar en estado de resultado" ; 
          if (!isset($Campos_Erros['estado_result']))
          {
              $Campos_Erros['estado_result'] = array();
          }
          $Campos_Erros['estado_result'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['estado_result']) || !is_array($this->NM_ajax_info['errList']['estado_result']))
                  {
                      $this->NM_ajax_info['errList']['estado_result'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado_result'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->estado_result != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_estado_result']) && !in_array($this->estado_result, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_estado_result']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['estado_result']))
              {
                  $Campos_Erros['estado_result'] = array();
              }
              $Campos_Erros['estado_result'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['estado_result']) || !is_array($this->NM_ajax_info['errList']['estado_result']))
              {
                  $this->NM_ajax_info['errList']['estado_result'] = array();
              }
              $this->NM_ajax_info['errList']['estado_result'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'estado_result';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_estado_result

    function ValidateField_relleno(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->relleno) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'relleno';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_relleno

    function ValidateField_ica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->ica == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['ica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['ica'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Aplica para pago de ICA ?" ; 
          if (!isset($Campos_Erros['ica']))
          {
              $Campos_Erros['ica'] = array();
          }
          $Campos_Erros['ica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ica']) || !is_array($this->NM_ajax_info['errList']['ica']))
                  {
                      $this->NM_ajax_info['errList']['ica'] = array();
                  }
                  $this->NM_ajax_info['errList']['ica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->ica != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_ica']) && !in_array($this->ica, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_ica']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['ica']))
              {
                  $Campos_Erros['ica'] = array();
              }
              $Campos_Erros['ica'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['ica']) || !is_array($this->NM_ajax_info['errList']['ica']))
              {
                  $this->NM_ajax_info['errList']['ica'] = array();
              }
              $this->NM_ajax_info['errList']['ica'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ica

    function ValidateField_puc_clase_numero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->puc_clase_numero = sc_strtoupper($this->puc_clase_numero); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_clase_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_clase_numero'] == "on")) 
      { 
          if ($this->puc_clase_numero == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "" ; 
              if (!isset($Campos_Erros['puc_clase_numero']))
              {
                  $Campos_Erros['puc_clase_numero'] = array();
              }
              $Campos_Erros['puc_clase_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_clase_numero']) || !is_array($this->NM_ajax_info['errList']['puc_clase_numero']))
                  {
                      $this->NM_ajax_info['errList']['puc_clase_numero'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_clase_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->puc_clase_numero) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['puc_clase_numero']))
              {
                  $Campos_Erros['puc_clase_numero'] = array();
              }
              $Campos_Erros['puc_clase_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['puc_clase_numero']) || !is_array($this->NM_ajax_info['errList']['puc_clase_numero']))
              {
                  $this->NM_ajax_info['errList']['puc_clase_numero'] = array();
              }
              $this->NM_ajax_info['errList']['puc_clase_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_clase_numero';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_clase_numero

    function ValidateField_puc_nat_clase(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->puc_nat_clase == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_clase']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_clase'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "" ; 
          if (!isset($Campos_Erros['puc_nat_clase']))
          {
              $Campos_Erros['puc_nat_clase'] = array();
          }
          $Campos_Erros['puc_nat_clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_nat_clase']) || !is_array($this->NM_ajax_info['errList']['puc_nat_clase']))
                  {
                      $this->NM_ajax_info['errList']['puc_nat_clase'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_nat_clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->puc_nat_clase != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_clase']) && !in_array($this->puc_nat_clase, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_clase']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['puc_nat_clase']))
              {
                  $Campos_Erros['puc_nat_clase'] = array();
              }
              $Campos_Erros['puc_nat_clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['puc_nat_clase']) || !is_array($this->NM_ajax_info['errList']['puc_nat_clase']))
              {
                  $this->NM_ajax_info['errList']['puc_nat_clase'] = array();
              }
              $this->NM_ajax_info['errList']['puc_nat_clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_nat_clase';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_nat_clase

    function ValidateField_puc_grupo_numero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->puc_grupo_numero = sc_strtoupper($this->puc_grupo_numero); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_grupo_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_grupo_numero'] == "on")) 
      { 
          if ($this->puc_grupo_numero == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "" ; 
              if (!isset($Campos_Erros['puc_grupo_numero']))
              {
                  $Campos_Erros['puc_grupo_numero'] = array();
              }
              $Campos_Erros['puc_grupo_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_grupo_numero']) || !is_array($this->NM_ajax_info['errList']['puc_grupo_numero']))
                  {
                      $this->NM_ajax_info['errList']['puc_grupo_numero'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_grupo_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->puc_grupo_numero) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['puc_grupo_numero']))
              {
                  $Campos_Erros['puc_grupo_numero'] = array();
              }
              $Campos_Erros['puc_grupo_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['puc_grupo_numero']) || !is_array($this->NM_ajax_info['errList']['puc_grupo_numero']))
              {
                  $this->NM_ajax_info['errList']['puc_grupo_numero'] = array();
              }
              $this->NM_ajax_info['errList']['puc_grupo_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_grupo_numero';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_grupo_numero

    function ValidateField_puc_nat_grupo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->puc_nat_grupo == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_grupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_grupo'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "" ; 
          if (!isset($Campos_Erros['puc_nat_grupo']))
          {
              $Campos_Erros['puc_nat_grupo'] = array();
          }
          $Campos_Erros['puc_nat_grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_nat_grupo']) || !is_array($this->NM_ajax_info['errList']['puc_nat_grupo']))
                  {
                      $this->NM_ajax_info['errList']['puc_nat_grupo'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_nat_grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->puc_nat_grupo != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_grupo']) && !in_array($this->puc_nat_grupo, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_grupo']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['puc_nat_grupo']))
              {
                  $Campos_Erros['puc_nat_grupo'] = array();
              }
              $Campos_Erros['puc_nat_grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['puc_nat_grupo']) || !is_array($this->NM_ajax_info['errList']['puc_nat_grupo']))
              {
                  $this->NM_ajax_info['errList']['puc_nat_grupo'] = array();
              }
              $this->NM_ajax_info['errList']['puc_nat_grupo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_nat_grupo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_nat_grupo

    function ValidateField_puc_cuenta_numero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->puc_cuenta_numero = sc_strtoupper($this->puc_cuenta_numero); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_cuenta_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_cuenta_numero'] == "on")) 
      { 
          if ($this->puc_cuenta_numero == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "" ; 
              if (!isset($Campos_Erros['puc_cuenta_numero']))
              {
                  $Campos_Erros['puc_cuenta_numero'] = array();
              }
              $Campos_Erros['puc_cuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_cuenta_numero']) || !is_array($this->NM_ajax_info['errList']['puc_cuenta_numero']))
                  {
                      $this->NM_ajax_info['errList']['puc_cuenta_numero'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_cuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->puc_cuenta_numero) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['puc_cuenta_numero']))
              {
                  $Campos_Erros['puc_cuenta_numero'] = array();
              }
              $Campos_Erros['puc_cuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['puc_cuenta_numero']) || !is_array($this->NM_ajax_info['errList']['puc_cuenta_numero']))
              {
                  $this->NM_ajax_info['errList']['puc_cuenta_numero'] = array();
              }
              $this->NM_ajax_info['errList']['puc_cuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_cuenta_numero';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_cuenta_numero

    function ValidateField_puc_nat_cuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->puc_nat_cuenta == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_cuenta'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "" ; 
          if (!isset($Campos_Erros['puc_nat_cuenta']))
          {
              $Campos_Erros['puc_nat_cuenta'] = array();
          }
          $Campos_Erros['puc_nat_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_nat_cuenta']) || !is_array($this->NM_ajax_info['errList']['puc_nat_cuenta']))
                  {
                      $this->NM_ajax_info['errList']['puc_nat_cuenta'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_nat_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->puc_nat_cuenta != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_cuenta']) && !in_array($this->puc_nat_cuenta, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_cuenta']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['puc_nat_cuenta']))
              {
                  $Campos_Erros['puc_nat_cuenta'] = array();
              }
              $Campos_Erros['puc_nat_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['puc_nat_cuenta']) || !is_array($this->NM_ajax_info['errList']['puc_nat_cuenta']))
              {
                  $this->NM_ajax_info['errList']['puc_nat_cuenta'] = array();
              }
              $this->NM_ajax_info['errList']['puc_nat_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_nat_cuenta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_nat_cuenta

    function ValidateField_puc_subcuenta_numero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->puc_subcuenta_numero = sc_strtoupper($this->puc_subcuenta_numero); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_subcuenta_numero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_subcuenta_numero'] == "on")) 
      { 
          if ($this->puc_subcuenta_numero == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "" ; 
              if (!isset($Campos_Erros['puc_subcuenta_numero']))
              {
                  $Campos_Erros['puc_subcuenta_numero'] = array();
              }
              $Campos_Erros['puc_subcuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_subcuenta_numero']) || !is_array($this->NM_ajax_info['errList']['puc_subcuenta_numero']))
                  {
                      $this->NM_ajax_info['errList']['puc_subcuenta_numero'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_subcuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->puc_subcuenta_numero) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['puc_subcuenta_numero']))
              {
                  $Campos_Erros['puc_subcuenta_numero'] = array();
              }
              $Campos_Erros['puc_subcuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['puc_subcuenta_numero']) || !is_array($this->NM_ajax_info['errList']['puc_subcuenta_numero']))
              {
                  $this->NM_ajax_info['errList']['puc_subcuenta_numero'] = array();
              }
              $this->NM_ajax_info['errList']['puc_subcuenta_numero'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_subcuenta_numero';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_subcuenta_numero

    function ValidateField_puc_nat_subcuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->puc_nat_subcuenta == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_subcuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['php_cmp_required']['puc_nat_subcuenta'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "" ; 
          if (!isset($Campos_Erros['puc_nat_subcuenta']))
          {
              $Campos_Erros['puc_nat_subcuenta'] = array();
          }
          $Campos_Erros['puc_nat_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['puc_nat_subcuenta']) || !is_array($this->NM_ajax_info['errList']['puc_nat_subcuenta']))
                  {
                      $this->NM_ajax_info['errList']['puc_nat_subcuenta'] = array();
                  }
                  $this->NM_ajax_info['errList']['puc_nat_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->puc_nat_subcuenta != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_subcuenta']) && !in_array($this->puc_nat_subcuenta, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_subcuenta']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['puc_nat_subcuenta']))
              {
                  $Campos_Erros['puc_nat_subcuenta'] = array();
              }
              $Campos_Erros['puc_nat_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['puc_nat_subcuenta']) || !is_array($this->NM_ajax_info['errList']['puc_nat_subcuenta']))
              {
                  $this->NM_ajax_info['errList']['puc_nat_subcuenta'] = array();
              }
              $this->NM_ajax_info['errList']['puc_nat_subcuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'puc_nat_subcuenta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_puc_nat_subcuenta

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
    $this->nmgp_dados_form['c_complementaria'] = $this->c_complementaria;
    $this->nmgp_dados_form['numero_subcuenta'] = $this->numero_subcuenta;
    $this->nmgp_dados_form['auxiliar_actual'] = $this->auxiliar_actual;
    $this->nmgp_dados_form['numero_nuevo'] = $this->numero_nuevo;
    $this->nmgp_dados_form['puc_naturaleza'] = $this->puc_naturaleza;
    $this->nmgp_dados_form['puc_descripcion'] = $this->puc_descripcion;
    $this->nmgp_dados_form['estado_result'] = $this->estado_result;
    $this->nmgp_dados_form['relleno'] = $this->relleno;
    $this->nmgp_dados_form['ica'] = $this->ica;
    $this->nmgp_dados_form['puc_clase'] = $this->puc_clase;
    $this->nmgp_dados_form['puc_clase_existe'] = $this->puc_clase_existe;
    $this->nmgp_dados_form['puc_clase_numero'] = $this->puc_clase_numero;
    $this->nmgp_dados_form['puc_nat_clase'] = $this->puc_nat_clase;
    $this->nmgp_dados_form['puc_grupo'] = $this->puc_grupo;
    $this->nmgp_dados_form['puc_grupo_existe'] = $this->puc_grupo_existe;
    $this->nmgp_dados_form['puc_grupo_numero'] = $this->puc_grupo_numero;
    $this->nmgp_dados_form['puc_nat_grupo'] = $this->puc_nat_grupo;
    $this->nmgp_dados_form['puc_cuenta'] = $this->puc_cuenta;
    $this->nmgp_dados_form['puc_cuenta_existe'] = $this->puc_cuenta_existe;
    $this->nmgp_dados_form['puc_cuenta_numero'] = $this->puc_cuenta_numero;
    $this->nmgp_dados_form['puc_nat_cuenta'] = $this->puc_nat_cuenta;
    $this->nmgp_dados_form['puc_subcuenta'] = $this->puc_subcuenta;
    $this->nmgp_dados_form['puc_subcuenta_existe'] = $this->puc_subcuenta_existe;
    $this->nmgp_dados_form['puc_subcuenta_numero'] = $this->puc_subcuenta_numero;
    $this->nmgp_dados_form['puc_nat_subcuenta'] = $this->puc_nat_subcuenta;
    $this->nmgp_dados_form['lista_auxiliares'] = $this->lista_auxiliares;
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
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
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
     if (isset($this->formatado) && $this->formatado)
     {
         return;
     }
     $this->formatado = true;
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

   function ajax_return_values()
   {
          $this->ajax_return_values_c_complementaria();
          $this->ajax_return_values_numero_subcuenta();
          $this->ajax_return_values_auxiliar_actual();
          $this->ajax_return_values_numero_nuevo();
          $this->ajax_return_values_puc_naturaleza();
          $this->ajax_return_values_puc_descripcion();
          $this->ajax_return_values_estado_result();
          $this->ajax_return_values_relleno();
          $this->ajax_return_values_ica();
          $this->ajax_return_values_puc_clase();
          $this->ajax_return_values_puc_clase_existe();
          $this->ajax_return_values_puc_clase_numero();
          $this->ajax_return_values_puc_nat_clase();
          $this->ajax_return_values_puc_grupo();
          $this->ajax_return_values_puc_grupo_existe();
          $this->ajax_return_values_puc_grupo_numero();
          $this->ajax_return_values_puc_nat_grupo();
          $this->ajax_return_values_puc_cuenta();
          $this->ajax_return_values_puc_cuenta_existe();
          $this->ajax_return_values_puc_cuenta_numero();
          $this->ajax_return_values_puc_nat_cuenta();
          $this->ajax_return_values_puc_subcuenta();
          $this->ajax_return_values_puc_subcuenta_existe();
          $this->ajax_return_values_puc_subcuenta_numero();
          $this->ajax_return_values_puc_nat_subcuenta();
          $this->ajax_return_values_lista_auxiliares();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          }
   } // ajax_return_values

          //----- c_complementaria
   function ajax_return_values_c_complementaria($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("c_complementaria", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->c_complementaria);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['c_complementaria'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- numero_subcuenta
   function ajax_return_values_numero_subcuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_subcuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->numero_subcuenta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['numero_subcuenta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- auxiliar_actual
   function ajax_return_values_auxiliar_actual($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("auxiliar_actual", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->auxiliar_actual);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['auxiliar_actual'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- numero_nuevo
   function ajax_return_values_numero_nuevo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_nuevo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->numero_nuevo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['numero_nuevo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- puc_naturaleza
   function ajax_return_values_puc_naturaleza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_naturaleza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_naturaleza);
              $aLookup = array();
              $this->_tmp_lookup_puc_naturaleza = $this->puc_naturaleza;

$aLookup[] = array(control_puc_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("DEBITO")));
$aLookup[] = array(control_puc_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("CREDITO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_naturaleza'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_naturaleza'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['puc_naturaleza']) && !empty($this->NM_ajax_info['select_html']['puc_naturaleza']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['puc_naturaleza']);
          }
          $this->NM_ajax_info['fldList']['puc_naturaleza'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['puc_naturaleza']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['puc_naturaleza']['valList'][$i] = control_puc_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['puc_naturaleza']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['puc_naturaleza']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['puc_naturaleza']['labList'] = $aLabel;
          }
   }

          //----- puc_descripcion
   function ajax_return_values_puc_descripcion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_descripcion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_descripcion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_descripcion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- estado_result
   function ajax_return_values_estado_result($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estado_result", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estado_result);
              $aLookup = array();
              $this->_tmp_lookup_estado_result = $this->estado_result;

$aLookup[] = array(control_puc_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("SI")));
$aLookup[] = array(control_puc_mob_pack_protect_string('0') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("NO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_estado_result'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_estado_result'][] = '0';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['estado_result']) && !empty($this->NM_ajax_info['select_html']['estado_result']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['estado_result']);
          }
          $this->NM_ajax_info['fldList']['estado_result'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estado_result']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estado_result']['valList'][$i] = control_puc_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['estado_result']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['estado_result']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['estado_result']['labList'] = $aLabel;
          }
   }

          //----- relleno
   function ajax_return_values_relleno($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("relleno", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->relleno);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['relleno'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ica
   function ajax_return_values_ica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ica);
              $aLookup = array();
              $this->_tmp_lookup_ica = $this->ica;

$aLookup[] = array(control_puc_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("SI")));
$aLookup[] = array(control_puc_mob_pack_protect_string('0') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("NO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_ica'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_ica'][] = '0';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['ica']) && !empty($this->NM_ajax_info['select_html']['ica']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['ica']);
          }
          $this->NM_ajax_info['fldList']['ica'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['ica']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['ica']['valList'][$i] = control_puc_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['ica']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['ica']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['ica']['labList'] = $aLabel;
          }
   }

          //----- puc_clase
   function ajax_return_values_puc_clase($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_clase", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_clase);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_clase'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_clase_existe
   function ajax_return_values_puc_clase_existe($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_clase_existe", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_clase_existe);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_clase_existe'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_clase_numero
   function ajax_return_values_puc_clase_numero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_clase_numero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_clase_numero);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_clase_numero'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- puc_nat_clase
   function ajax_return_values_puc_nat_clase($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_nat_clase", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_nat_clase);
              $aLookup = array();
              $this->_tmp_lookup_puc_nat_clase = $this->puc_nat_clase;

$aLookup[] = array(control_puc_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("DEBITO")));
$aLookup[] = array(control_puc_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("CREDITO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_clase'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_clase'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['puc_nat_clase']) && !empty($this->NM_ajax_info['select_html']['puc_nat_clase']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['puc_nat_clase']);
          }
          $this->NM_ajax_info['fldList']['puc_nat_clase'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['puc_nat_clase']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['puc_nat_clase']['valList'][$i] = control_puc_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['puc_nat_clase']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['puc_nat_clase']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['puc_nat_clase']['labList'] = $aLabel;
          }
   }

          //----- puc_grupo
   function ajax_return_values_puc_grupo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_grupo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_grupo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_grupo'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_grupo_existe
   function ajax_return_values_puc_grupo_existe($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_grupo_existe", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_grupo_existe);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_grupo_existe'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_grupo_numero
   function ajax_return_values_puc_grupo_numero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_grupo_numero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_grupo_numero);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_grupo_numero'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- puc_nat_grupo
   function ajax_return_values_puc_nat_grupo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_nat_grupo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_nat_grupo);
              $aLookup = array();
              $this->_tmp_lookup_puc_nat_grupo = $this->puc_nat_grupo;

$aLookup[] = array(control_puc_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("DEBITO")));
$aLookup[] = array(control_puc_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("CREDITO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_grupo'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_grupo'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['puc_nat_grupo']) && !empty($this->NM_ajax_info['select_html']['puc_nat_grupo']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['puc_nat_grupo']);
          }
          $this->NM_ajax_info['fldList']['puc_nat_grupo'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['puc_nat_grupo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['puc_nat_grupo']['valList'][$i] = control_puc_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['puc_nat_grupo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['puc_nat_grupo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['puc_nat_grupo']['labList'] = $aLabel;
          }
   }

          //----- puc_cuenta
   function ajax_return_values_puc_cuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_cuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_cuenta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_cuenta'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_cuenta_existe
   function ajax_return_values_puc_cuenta_existe($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_cuenta_existe", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_cuenta_existe);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_cuenta_existe'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_cuenta_numero
   function ajax_return_values_puc_cuenta_numero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_cuenta_numero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_cuenta_numero);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_cuenta_numero'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- puc_nat_cuenta
   function ajax_return_values_puc_nat_cuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_nat_cuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_nat_cuenta);
              $aLookup = array();
              $this->_tmp_lookup_puc_nat_cuenta = $this->puc_nat_cuenta;

$aLookup[] = array(control_puc_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("DEBITO")));
$aLookup[] = array(control_puc_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("CREDITO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_cuenta'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_cuenta'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['puc_nat_cuenta']) && !empty($this->NM_ajax_info['select_html']['puc_nat_cuenta']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['puc_nat_cuenta']);
          }
          $this->NM_ajax_info['fldList']['puc_nat_cuenta'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['puc_nat_cuenta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['puc_nat_cuenta']['valList'][$i] = control_puc_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['puc_nat_cuenta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['puc_nat_cuenta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['puc_nat_cuenta']['labList'] = $aLabel;
          }
   }

          //----- puc_subcuenta
   function ajax_return_values_puc_subcuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_subcuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_subcuenta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_subcuenta'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_subcuenta_existe
   function ajax_return_values_puc_subcuenta_existe($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_subcuenta_existe", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_subcuenta_existe);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_subcuenta_existe'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- puc_subcuenta_numero
   function ajax_return_values_puc_subcuenta_numero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_subcuenta_numero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_subcuenta_numero);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['puc_subcuenta_numero'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- puc_nat_subcuenta
   function ajax_return_values_puc_nat_subcuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("puc_nat_subcuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->puc_nat_subcuenta);
              $aLookup = array();
              $this->_tmp_lookup_puc_nat_subcuenta = $this->puc_nat_subcuenta;

$aLookup[] = array(control_puc_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("DEBITO")));
$aLookup[] = array(control_puc_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_puc_mob_pack_protect_string("CREDITO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_subcuenta'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['Lookup_puc_nat_subcuenta'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['puc_nat_subcuenta']) && !empty($this->NM_ajax_info['select_html']['puc_nat_subcuenta']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['puc_nat_subcuenta']);
          }
          $this->NM_ajax_info['fldList']['puc_nat_subcuenta'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['puc_nat_subcuenta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['puc_nat_subcuenta']['valList'][$i] = control_puc_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['puc_nat_subcuenta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['puc_nat_subcuenta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['puc_nat_subcuenta']['labList'] = $aLabel;
          }
   }

          //----- lista_auxiliares
   function ajax_return_values_lista_auxiliares($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_auxiliares", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_auxiliares);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['lista_auxiliares'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['upload_dir'][$fieldName][] = $newName;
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
//
function numero_nuevo_onChange()
{
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
$original_numero_subcuenta = $this->numero_subcuenta;
$original_numero_nuevo = $this->numero_nuevo;
$original_c_complementaria = $this->c_complementaria;
$original_puc_descripcion = $this->puc_descripcion;

$busqueda_puc = $this->numero_subcuenta .$this->numero_nuevo ;
$compl1 = $this->c_complementaria ;
$compl =' tipo=(SELECT tipo_puc FROM `parametrizacion_contabilidad` where empresa = '.$this->sc_temp_usr_matriz.') and ';

 
      $nm_select = "select cuenta FROM puc WHERE $compl cuenta='$busqueda_puc' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_existe = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_existe[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_existe = false;
          $this->ds_existe_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->ds_existe )){

	$this->numero_nuevo  = '';
	$javascript_function   = 'mensaje';  
	$javascript_parameters = array('El auxiliar <strong>'.$busqueda_puc.'</strong> ya existe.');
	$this->sc_ajax_javascript($javascript_function, $javascript_parameters);

}else{
	 
      $nm_select = "select descripcion FROM puc WHERE $compl cuenta='$busqueda_puc'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_existe1 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_existe1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_existe1 = false;
          $this->ds_existe1_erro = $this->Db->ErrorMsg();
      } 
;
	if(!empty($this->ds_existe1 )){
		$this->puc_descripcion  = $this->ds_existe1[0][0];
	}	
}



if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off';
$modificado_numero_subcuenta = $this->numero_subcuenta;
$modificado_numero_nuevo = $this->numero_nuevo;
$modificado_c_complementaria = $this->c_complementaria;
$modificado_puc_descripcion = $this->puc_descripcion;
$this->nm_formatar_campos('numero_subcuenta', 'numero_nuevo', 'c_complementaria', 'puc_descripcion');
if ($original_numero_subcuenta !== $modificado_numero_subcuenta || isset($this->nmgp_cmp_readonly['numero_subcuenta']) || (isset($bFlagRead_numero_subcuenta) && $bFlagRead_numero_subcuenta))
{
    $this->ajax_return_values_numero_subcuenta(true);
}
if ($original_numero_nuevo !== $modificado_numero_nuevo || isset($this->nmgp_cmp_readonly['numero_nuevo']) || (isset($bFlagRead_numero_nuevo) && $bFlagRead_numero_nuevo))
{
    $this->ajax_return_values_numero_nuevo(true);
}
if ($original_c_complementaria !== $modificado_c_complementaria || isset($this->nmgp_cmp_readonly['c_complementaria']) || (isset($bFlagRead_c_complementaria) && $bFlagRead_c_complementaria))
{
    $this->ajax_return_values_c_complementaria(true);
}
if ($original_puc_descripcion !== $modificado_puc_descripcion || isset($this->nmgp_cmp_readonly['puc_descripcion']) || (isset($bFlagRead_puc_descripcion) && $bFlagRead_puc_descripcion))
{
    $this->ajax_return_values_puc_descripcion(true);
}
$this->NM_ajax_info['event_field'] = 'numero';
control_puc_mob_pack_ajax_response();
exit;
}
function numero_subcuenta_onChange()
{
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  
$original_numero_subcuenta = $this->numero_subcuenta;
$original_c_complementaria = $this->c_complementaria;
$original_puc_clase = $this->puc_clase;
$original_puc_grupo = $this->puc_grupo;
$original_puc_cuenta = $this->puc_cuenta;
$original_puc_subcuenta = $this->puc_subcuenta;
$original_puc_clase_existe = $this->puc_clase_existe;
$original_puc_grupo_existe = $this->puc_grupo_existe;
$original_puc_cuenta_existe = $this->puc_cuenta_existe;
$original_puc_subcuenta_existe = $this->puc_subcuenta_existe;
$original_puc_clase_numero = $this->puc_clase_numero;
$original_puc_grupo_numero = $this->puc_grupo_numero;
$original_puc_cuenta_numero = $this->puc_cuenta_numero;
$original_puc_subcuenta_numero = $this->puc_subcuenta_numero;
$original_puc_nat_clase = $this->puc_nat_clase;
$original_puc_nat_grupo = $this->puc_nat_grupo;
$original_puc_nat_cuenta = $this->puc_nat_cuenta;
$original_puc_nat_subcuenta = $this->puc_nat_subcuenta;
$original_lista_auxiliares = $this->lista_auxiliares;
$original_auxiliar_actual = $this->auxiliar_actual;

$busqueda_puc = $this->numero_subcuenta ;
$compl1 = $this->c_complementaria ;

if(strlen($busqueda_puc) == 6){
	$this->sc_field_readonly("numero_subcuenta", 'on');	
	$this->sc_field_readonly("c_complementaria", 'on');	

	$compl =' tipo=(SELECT tipo_puc FROM `parametrizacion_contabilidad` where empresa ='. $this->sc_temp_usr_matriz. ') and ';

	 
      $nm_select = "select cuenta,descripcion FROM puc WHERE $compl cuenta='$busqueda_puc' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_existe = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_existe[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_existe = false;
          $this->ds_existe_erro = $this->Db->ErrorMsg();
      } 
;
	
	if(empty($this->ds_existe )){

		$this->puc_clase  =  substr($this->numero_subcuenta ,0,1);
		$this->puc_grupo  =  substr($this->numero_subcuenta ,0,2);
		$this->puc_cuenta  =  substr($this->numero_subcuenta ,0,4);
		$this->puc_subcuenta  =  substr($this->numero_subcuenta ,0,6);

		 
      $nm_select = "SELECT descripcion,naturaleza FROM puc where $compl cuenta='$this->puc_clase'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_clase = array();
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
                      $this->ds_clase[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_clase = false;
          $this->ds_clase_erro = $this->Db->ErrorMsg();
      } 
;
		 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$this->puc_grupo'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grupo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_grupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grupo = false;
          $this->ds_grupo_erro = $this->Db->ErrorMsg();
      } 
;
		 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$this->puc_cuenta'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuenta = false;
          $this->ds_cuenta_erro = $this->Db->ErrorMsg();
      } 
;
		 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$this->puc_subcuenta'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_subcuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_subcuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_subcuenta = false;
          $this->ds_subcuenta_erro = $this->Db->ErrorMsg();
      } 
;

		$this->puc_clase_existe  = (empty($this->ds_clase )) ? "No existe" : "Existe";
		$this->puc_grupo_existe  = (empty($this->ds_grupo )) ? "No existe" : "Existe";
		$this->puc_cuenta_existe  = (empty($this->ds_cuenta )) ? "No existe" : "Existe";
		$this->puc_subcuenta_existe  = (empty($this->ds_subcuenta )) ? "No existe" : "Existe";

		$this->puc_clase_numero  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][0];
		$this->puc_grupo_numero  = (empty($this->ds_grupo )) ? "" : $this->ds_grupo[0][0];
		$this->puc_cuenta_numero  = (empty($this->ds_cuenta )) ? "" : $this->ds_cuenta[0][0];
		$this->puc_subcuenta_numero  = (empty($this->ds_subcuenta )) ? "" : $this->ds_subcuenta[0][0];

		$this->puc_nat_clase  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];
		$this->puc_nat_grupo  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];
		$this->puc_nat_cuenta  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];
		$this->puc_nat_subcuenta  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];

		$this->sc_field_readonly("puc_nat_grupo", 'on');
		$this->sc_field_readonly("puc_nat_cuenta", 'on');
		$this->sc_field_readonly("puc_nat_subcuenta", 'on');

		if(!empty($this->ds_clase )){
			$this->sc_field_readonly("puc_clase_numero", 'on');
			$this->sc_field_readonly("puc_nat_clase", 'on');
		}else{
			$this->sc_field_readonly("puc_clase_numero", 'off');
			$this->sc_field_readonly("puc_nat_clase", 'off');
		}

		if(!empty($this->ds_grupo )){
			$this->sc_field_readonly("puc_grupo_numero", 'on');
		}else{
			$this->sc_field_readonly("puc_grupo_numero", 'off');
		}

		if(!empty($this->ds_cuenta )){
			$this->sc_field_readonly("puc_cuenta_numero", 'on');
		}else{
			$this->sc_field_readonly("puc_cuenta_numero", 'off');
		}

		if(!empty($this->ds_subcuenta )){
			$this->sc_field_readonly("puc_subcuenta_numero", 'on');
		}else{
			$this->sc_field_readonly("puc_subcuenta_numero", 'off');
		}

		$this->lista_auxiliares  = "<h1> AUN NO SE HAN CREADO AUXILIARES </h1>";
		$this->auxiliar_actual  = "Sin auxiliar";

	}else{

		$this->puc_clase  =  substr($this->numero_subcuenta ,0,1);
		$this->puc_grupo  =  substr($this->numero_subcuenta ,0,2);
		$this->puc_cuenta  =  substr($this->numero_subcuenta ,0,4);
		$this->puc_subcuenta  =  substr($this->numero_subcuenta ,0,6);

		 
      $nm_select = "SELECT descripcion,naturaleza FROM puc where $compl	cuenta='$this->puc_clase' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_clase = array();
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
                      $this->ds_clase[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_clase = false;
          $this->ds_clase_erro = $this->Db->ErrorMsg();
      } 
;
		 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$this->puc_grupo' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grupo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_grupo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_grupo = false;
          $this->ds_grupo_erro = $this->Db->ErrorMsg();
      } 
;
		 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$this->puc_cuenta' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cuenta = false;
          $this->ds_cuenta_erro = $this->Db->ErrorMsg();
      } 
;
		 
      $nm_select = "SELECT descripcion FROM puc where $compl cuenta='$this->puc_subcuenta' and cuenta_cmp = '$compl1'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_subcuenta = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_subcuenta[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_subcuenta = false;
          $this->ds_subcuenta_erro = $this->Db->ErrorMsg();
      } 
;

		$this->puc_clase_existe  = (empty($this->ds_clase )) ? "No existe" : "Existe";
		$this->puc_grupo_existe  = (empty($this->ds_grupo )) ? "No existe" : "Existe";
		$this->puc_cuenta_existe  = (empty($this->ds_cuenta )) ? "No existe" : "Existe";
		$this->puc_subcuenta_existe  = (empty($this->ds_subcuenta )) ? "No existe" : "Existe";

		$this->puc_clase_numero  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][0];
		$this->puc_grupo_numero  = (empty($this->ds_grupo )) ? "" : $this->ds_grupo[0][0];
		$this->puc_cuenta_numero  = (empty($this->ds_cuenta )) ? "" : $this->ds_cuenta[0][0];
		$this->puc_subcuenta_numero  = (empty($this->ds_subcuenta )) ? "" : $this->ds_subcuenta[0][0];

		$this->puc_nat_clase  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];
		$this->puc_nat_grupo  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];
		$this->puc_nat_cuenta  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];
		$this->puc_nat_subcuenta  = (empty($this->ds_clase )) ? "" : $this->ds_clase[0][1];

		$this->sc_field_readonly("puc_nat_grupo", 'on');
		$this->sc_field_readonly("puc_nat_cuenta", 'on');
		$this->sc_field_readonly("puc_nat_subcuenta", 'on');


		if(!empty($this->ds_clase )){
			$this->sc_field_readonly("puc_clase_numero", 'on');
			$this->sc_field_readonly("puc_nat_clase", 'on');
		}else{
			$this->sc_field_readonly("puc_clase_numero", 'off');
			$this->sc_field_readonly("puc_nat_clase", 'off');
		}

		if(!empty($this->ds_grupo )){
			$this->sc_field_readonly("puc_grupo_numero", 'on');
		}else{
			$this->sc_field_readonly("puc_grupo_numero", 'off');
		}

		if(!empty($this->ds_cuenta )){
			$this->sc_field_readonly("puc_cuenta_numero", 'on');
		}else{
			$this->sc_field_readonly("puc_cuenta_numero", 'off');
		}

		if(!empty($this->ds_subcuenta )){
			$this->sc_field_readonly("puc_subcuenta_numero", 'on');
		}else{
			$this->sc_field_readonly("puc_subcuenta_numero", 'off');
		}

		 
      $nm_select = "SELECT cuenta FROM puc WHERE $compl cuenta like '%$busqueda_puc%' and cuenta_cmp = '$compl1' order by 
		cuenta desc limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ultimo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ultimo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ultimo = false;
          $this->ds_ultimo_erro = $this->Db->ErrorMsg();
      } 
;

		 
      $nm_select = "SELECT cuenta, descripcion FROM puc WHERE $compl cuenta like '%$busqueda_puc%' and length(cuenta) > 6 
		and cuenta_cmp = '$compl1' order by cuenta desc"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_auxiliares = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_auxiliares[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_auxiliares = false;
          $this->ds_auxiliares_erro = $this->Db->ErrorMsg();
      } 
;

		$html_aux = "<table border='0'><thead><tr><th>Cuenta</th><th>Descripcion</th></tr></thead>#tr_cuentas#<tbody></tbody></table>";

		if(!empty($this->ds_auxiliares )){
			$html_items = "";
			foreach($this->ds_auxiliares  as $tcuenta){
				$html_items .= "<tr><td>".$tcuenta[0]."</td><td>".$tcuenta[1]."</td></tr>";
			}
			$html_aux = str_replace("#tr_cuentas#",$html_items, $html_aux);
			$this->lista_auxiliares  = $html_aux;
		}

		$this->auxiliar_actual  = (empty($this->ds_ultimo )) ? "Sin auxiliar" : substr($this->ds_ultimo[0][0],6,3);

		

	}
}


if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off';
$modificado_numero_subcuenta = $this->numero_subcuenta;
$modificado_c_complementaria = $this->c_complementaria;
$modificado_puc_clase = $this->puc_clase;
$modificado_puc_grupo = $this->puc_grupo;
$modificado_puc_cuenta = $this->puc_cuenta;
$modificado_puc_subcuenta = $this->puc_subcuenta;
$modificado_puc_clase_existe = $this->puc_clase_existe;
$modificado_puc_grupo_existe = $this->puc_grupo_existe;
$modificado_puc_cuenta_existe = $this->puc_cuenta_existe;
$modificado_puc_subcuenta_existe = $this->puc_subcuenta_existe;
$modificado_puc_clase_numero = $this->puc_clase_numero;
$modificado_puc_grupo_numero = $this->puc_grupo_numero;
$modificado_puc_cuenta_numero = $this->puc_cuenta_numero;
$modificado_puc_subcuenta_numero = $this->puc_subcuenta_numero;
$modificado_puc_nat_clase = $this->puc_nat_clase;
$modificado_puc_nat_grupo = $this->puc_nat_grupo;
$modificado_puc_nat_cuenta = $this->puc_nat_cuenta;
$modificado_puc_nat_subcuenta = $this->puc_nat_subcuenta;
$modificado_lista_auxiliares = $this->lista_auxiliares;
$modificado_auxiliar_actual = $this->auxiliar_actual;
$this->nm_formatar_campos('numero_subcuenta', 'c_complementaria', 'puc_clase', 'puc_grupo', 'puc_cuenta', 'puc_subcuenta', 'puc_clase_existe', 'puc_grupo_existe', 'puc_cuenta_existe', 'puc_subcuenta_existe', 'puc_clase_numero', 'puc_grupo_numero', 'puc_cuenta_numero', 'puc_subcuenta_numero', 'puc_nat_clase', 'puc_nat_grupo', 'puc_nat_cuenta', 'puc_nat_subcuenta', 'lista_auxiliares', 'auxiliar_actual');
if ($original_numero_subcuenta !== $modificado_numero_subcuenta || isset($this->nmgp_cmp_readonly['numero_subcuenta']) || (isset($bFlagRead_numero_subcuenta) && $bFlagRead_numero_subcuenta))
{
    $this->ajax_return_values_numero_subcuenta(true);
}
if ($original_c_complementaria !== $modificado_c_complementaria || isset($this->nmgp_cmp_readonly['c_complementaria']) || (isset($bFlagRead_c_complementaria) && $bFlagRead_c_complementaria))
{
    $this->ajax_return_values_c_complementaria(true);
}
if ($original_puc_clase !== $modificado_puc_clase || isset($this->nmgp_cmp_readonly['puc_clase']) || (isset($bFlagRead_puc_clase) && $bFlagRead_puc_clase))
{
    $this->ajax_return_values_puc_clase(true);
}
if ($original_puc_grupo !== $modificado_puc_grupo || isset($this->nmgp_cmp_readonly['puc_grupo']) || (isset($bFlagRead_puc_grupo) && $bFlagRead_puc_grupo))
{
    $this->ajax_return_values_puc_grupo(true);
}
if ($original_puc_cuenta !== $modificado_puc_cuenta || isset($this->nmgp_cmp_readonly['puc_cuenta']) || (isset($bFlagRead_puc_cuenta) && $bFlagRead_puc_cuenta))
{
    $this->ajax_return_values_puc_cuenta(true);
}
if ($original_puc_subcuenta !== $modificado_puc_subcuenta || isset($this->nmgp_cmp_readonly['puc_subcuenta']) || (isset($bFlagRead_puc_subcuenta) && $bFlagRead_puc_subcuenta))
{
    $this->ajax_return_values_puc_subcuenta(true);
}
if ($original_puc_clase_existe !== $modificado_puc_clase_existe || isset($this->nmgp_cmp_readonly['puc_clase_existe']) || (isset($bFlagRead_puc_clase_existe) && $bFlagRead_puc_clase_existe))
{
    $this->ajax_return_values_puc_clase_existe(true);
}
if ($original_puc_grupo_existe !== $modificado_puc_grupo_existe || isset($this->nmgp_cmp_readonly['puc_grupo_existe']) || (isset($bFlagRead_puc_grupo_existe) && $bFlagRead_puc_grupo_existe))
{
    $this->ajax_return_values_puc_grupo_existe(true);
}
if ($original_puc_cuenta_existe !== $modificado_puc_cuenta_existe || isset($this->nmgp_cmp_readonly['puc_cuenta_existe']) || (isset($bFlagRead_puc_cuenta_existe) && $bFlagRead_puc_cuenta_existe))
{
    $this->ajax_return_values_puc_cuenta_existe(true);
}
if ($original_puc_subcuenta_existe !== $modificado_puc_subcuenta_existe || isset($this->nmgp_cmp_readonly['puc_subcuenta_existe']) || (isset($bFlagRead_puc_subcuenta_existe) && $bFlagRead_puc_subcuenta_existe))
{
    $this->ajax_return_values_puc_subcuenta_existe(true);
}
if ($original_puc_clase_numero !== $modificado_puc_clase_numero || isset($this->nmgp_cmp_readonly['puc_clase_numero']) || (isset($bFlagRead_puc_clase_numero) && $bFlagRead_puc_clase_numero))
{
    $this->ajax_return_values_puc_clase_numero(true);
}
if ($original_puc_grupo_numero !== $modificado_puc_grupo_numero || isset($this->nmgp_cmp_readonly['puc_grupo_numero']) || (isset($bFlagRead_puc_grupo_numero) && $bFlagRead_puc_grupo_numero))
{
    $this->ajax_return_values_puc_grupo_numero(true);
}
if ($original_puc_cuenta_numero !== $modificado_puc_cuenta_numero || isset($this->nmgp_cmp_readonly['puc_cuenta_numero']) || (isset($bFlagRead_puc_cuenta_numero) && $bFlagRead_puc_cuenta_numero))
{
    $this->ajax_return_values_puc_cuenta_numero(true);
}
if ($original_puc_subcuenta_numero !== $modificado_puc_subcuenta_numero || isset($this->nmgp_cmp_readonly['puc_subcuenta_numero']) || (isset($bFlagRead_puc_subcuenta_numero) && $bFlagRead_puc_subcuenta_numero))
{
    $this->ajax_return_values_puc_subcuenta_numero(true);
}
if ($original_puc_nat_clase !== $modificado_puc_nat_clase || isset($this->nmgp_cmp_readonly['puc_nat_clase']) || (isset($bFlagRead_puc_nat_clase) && $bFlagRead_puc_nat_clase))
{
    $this->ajax_return_values_puc_nat_clase(true);
}
if ($original_puc_nat_grupo !== $modificado_puc_nat_grupo || isset($this->nmgp_cmp_readonly['puc_nat_grupo']) || (isset($bFlagRead_puc_nat_grupo) && $bFlagRead_puc_nat_grupo))
{
    $this->ajax_return_values_puc_nat_grupo(true);
}
if ($original_puc_nat_cuenta !== $modificado_puc_nat_cuenta || isset($this->nmgp_cmp_readonly['puc_nat_cuenta']) || (isset($bFlagRead_puc_nat_cuenta) && $bFlagRead_puc_nat_cuenta))
{
    $this->ajax_return_values_puc_nat_cuenta(true);
}
if ($original_puc_nat_subcuenta !== $modificado_puc_nat_subcuenta || isset($this->nmgp_cmp_readonly['puc_nat_subcuenta']) || (isset($bFlagRead_puc_nat_subcuenta) && $bFlagRead_puc_nat_subcuenta))
{
    $this->ajax_return_values_puc_nat_subcuenta(true);
}
if ($original_lista_auxiliares !== $modificado_lista_auxiliares || isset($this->nmgp_cmp_readonly['lista_auxiliares']) || (isset($bFlagRead_lista_auxiliares) && $bFlagRead_lista_auxiliares))
{
    $this->ajax_return_values_lista_auxiliares(true);
}
if ($original_auxiliar_actual !== $modificado_auxiliar_actual || isset($this->nmgp_cmp_readonly['auxiliar_actual']) || (isset($bFlagRead_auxiliar_actual) && $bFlagRead_auxiliar_actual))
{
    $this->ajax_return_values_auxiliar_actual(true);
}
$this->NM_ajax_info['event_field'] = 'numero';
control_puc_mob_pack_ajax_response();
exit;
}
function puc_nat_clase_onClick()
{
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'on';
  
$original_puc_nat_grupo = $this->puc_nat_grupo;
$original_puc_nat_clase = $this->puc_nat_clase;
$original_puc_nat_cuenta = $this->puc_nat_cuenta;
$original_puc_nat_subcuenta = $this->puc_nat_subcuenta;

$this->puc_nat_grupo  = $this->puc_nat_clase ;
$this->puc_nat_cuenta  = $this->puc_nat_clase ;
$this->puc_nat_subcuenta  = $this->puc_nat_clase ;

$modificado_puc_nat_grupo = $this->puc_nat_grupo;
$modificado_puc_nat_clase = $this->puc_nat_clase;
$modificado_puc_nat_cuenta = $this->puc_nat_cuenta;
$modificado_puc_nat_subcuenta = $this->puc_nat_subcuenta;
$this->nm_formatar_campos('puc_nat_grupo', 'puc_nat_clase', 'puc_nat_cuenta', 'puc_nat_subcuenta');
if ($original_puc_nat_grupo !== $modificado_puc_nat_grupo || isset($this->nmgp_cmp_readonly['puc_nat_grupo']) || (isset($bFlagRead_puc_nat_grupo) && $bFlagRead_puc_nat_grupo))
{
    $this->ajax_return_values_puc_nat_grupo(true);
}
if ($original_puc_nat_clase !== $modificado_puc_nat_clase || isset($this->nmgp_cmp_readonly['puc_nat_clase']) || (isset($bFlagRead_puc_nat_clase) && $bFlagRead_puc_nat_clase))
{
    $this->ajax_return_values_puc_nat_clase(true);
}
if ($original_puc_nat_cuenta !== $modificado_puc_nat_cuenta || isset($this->nmgp_cmp_readonly['puc_nat_cuenta']) || (isset($bFlagRead_puc_nat_cuenta) && $bFlagRead_puc_nat_cuenta))
{
    $this->ajax_return_values_puc_nat_cuenta(true);
}
if ($original_puc_nat_subcuenta !== $modificado_puc_nat_subcuenta || isset($this->nmgp_cmp_readonly['puc_nat_subcuenta']) || (isset($bFlagRead_puc_nat_subcuenta) && $bFlagRead_puc_nat_subcuenta))
{
    $this->ajax_return_values_puc_nat_subcuenta(true);
}
$this->NM_ajax_info['event_field'] = 'puc';
control_puc_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              control_puc_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1) 
      { 
          $nm_saida_global = $_SESSION['scriptcase']['nm_sc_retorno']; 
      } 
    if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
    $_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_c_complementaria = $this->c_complementaria;
    $original_numero_subcuenta = $this->numero_subcuenta;
}
if (!isset($this->sc_temp_usr_matriz)) {$this->sc_temp_usr_matriz = (isset($_SESSION['usr_matriz'])) ? $_SESSION['usr_matriz'] : "";}
  $this->nmgp_cmp_hidden["numero_subcuenta"] = "on"; $this->NM_ajax_info['fieldDisplay']['numero_subcuenta'] = 'on';

 
      $nm_select = "SELECT niif FROM `parametrizacion_contabilidad` where empresa = $this->sc_temp_usr_matriz"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tipo = array();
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
                      $this->ds_tipo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tipo = false;
          $this->ds_tipo_erro = $this->Db->ErrorMsg();
      } 
;
if(empty($this->ds_tipo )){
	if($this->ds_tipo[0][0] == 1){
		$this->sc_field_readonly("c_complementaria", 'off');
	}else{
		$this->sc_field_readonly("c_complementaria", 'on');
	}
}
if (isset($this->sc_temp_usr_matriz)) { $_SESSION['usr_matriz'] = $this->sc_temp_usr_matriz;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_c_complementaria != $this->c_complementaria || (isset($bFlagRead_c_complementaria) && $bFlagRead_c_complementaria)))
    {
        $this->ajax_return_values_c_complementaria(true);
    }
    if (($original_numero_subcuenta != $this->numero_subcuenta || (isset($bFlagRead_numero_subcuenta) && $bFlagRead_numero_subcuenta)))
    {
        $this->ajax_return_values_numero_subcuenta(true);
    }
}
$_SESSION['scriptcase']['control_puc_mob']['contr_erro'] = 'off'; 
    }
    if (!empty($this->Campos_Mens_erro)) 
    {
        $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
    }
    $this->nm_guardar_campos();
    $this->nm_formatar_campos();
        $this->initFormPages();
    include_once("control_puc_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array(""))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['csrf_token'];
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

   function Form_lookup_puc_naturaleza()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "DEBITO?#?1?#?N?@?";
       $nmgp_def_dados .= "CREDITO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_estado_result()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?0?#?S?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_ica()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?0?#?S?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_puc_nat_clase()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "DEBITO?#?1?#?N?@?";
       $nmgp_def_dados .= "CREDITO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_puc_nat_grupo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "DEBITO?#?1?#?N?@?";
       $nmgp_def_dados .= "CREDITO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_puc_nat_cuenta()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "DEBITO?#?1?#?N?@?";
       $nmgp_def_dados .= "CREDITO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_puc_nat_subcuenta()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "DEBITO?#?1?#?N?@?";
       $nmgp_def_dados .= "CREDITO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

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
       $nmgp_saida_form = "control_puc_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "control_puc_mob_fim.php";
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
       control_puc_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_puc_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           control_puc_mob_pack_ajax_response();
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
       control_puc_mob_pack_ajax_response();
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
    function sc_ajax_javascript($sJsFunc, $aParam = array())
    {
        if ($this->NM_ajax_flag)
        {
            foreach ($aParam as $i => $v)
            {
                $aParam[$i] = NM_charset_to_utf8($v);
            }
            $this->NM_ajax_info['ajaxJavascript'][] = array(NM_charset_to_utf8($sJsFunc), $aParam);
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

        $this->nmgp_cmp_readonly[$sField]                = $sStatus;
        $this->NM_ajax_info['readOnly'][$sField . $iSeq] = $sStatus;
        if ('' != $sFieldDateTime)
        {
            $this->NM_ajax_info['readOnly'][$sFieldDateTime . $iSeq] = $sStatus;
        }
    } // sc_field_readonly
}
?>

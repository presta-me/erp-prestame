<?php
//
class form_ptv_mob_apl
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
   var $id_ptv;
   var $sigla;
   var $estado;
   var $estado_1;
   var $cajero;
   var $cajero_1;
   var $busqueda;
   var $busqueda_1;
   var $funciones;
   var $funciones_1;
   var $tipo_imp;
   var $tipo_cuenta;
   var $tipo_cuenta_1;
   var $centro_costo;
   var $centro_costo_1;
   var $bandera;
   var $bandera_1;
   var $tipo_venta;
   var $resolucion_dian;
   var $resolucion_dian_1;
   var $tipo_venta_ptv;
   var $tipo_venta_ptv_1;
   var $t_sobrante;
   var $cc_sobrante;
   var $cc_faltante;
   var $faltante;
   var $sobrante;
   var $t_faltante;
   var $cola;
   var $funciones2;
   var $funciones2_1;
   var $busqueda2;
   var $busqueda2_1;
   var $tipo_cuenta2;
   var $tipo_cuenta2_1;
   var $resolucion_dian2;
   var $resolucion_dian2_1;
   var $serialact;
   var $tipo_imp2;
   var $cliente;
   var $cuenta_reserva;
   var $cuenta_reserva_1;
   var $anular_factu_ante;
   var $anular_factu_ante_1;
   var $caja_principal;
   var $caja_principal_1;
   var $lista_1;
   var $lista_1_1;
   var $lista_2;
   var $lista_2_1;
   var $cta_contable;
   var $id_caja_ptv;
   var $nm_data;
   var $nmgp_opcao;
   var $nmgp_opc_ant;
   var $sc_evento;
   var $sc_insert_on;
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
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['anular_factu_ante']))
          {
              $this->anular_factu_ante = $this->NM_ajax_info['param']['anular_factu_ante'];
          }
          if (isset($this->NM_ajax_info['param']['busqueda']))
          {
              $this->busqueda = $this->NM_ajax_info['param']['busqueda'];
          }
          if (isset($this->NM_ajax_info['param']['busqueda2']))
          {
              $this->busqueda2 = $this->NM_ajax_info['param']['busqueda2'];
          }
          if (isset($this->NM_ajax_info['param']['caja_principal']))
          {
              $this->caja_principal = $this->NM_ajax_info['param']['caja_principal'];
          }
          if (isset($this->NM_ajax_info['param']['cajero']))
          {
              $this->cajero = $this->NM_ajax_info['param']['cajero'];
          }
          if (isset($this->NM_ajax_info['param']['cc_faltante']))
          {
              $this->cc_faltante = $this->NM_ajax_info['param']['cc_faltante'];
          }
          if (isset($this->NM_ajax_info['param']['cc_sobrante']))
          {
              $this->cc_sobrante = $this->NM_ajax_info['param']['cc_sobrante'];
          }
          if (isset($this->NM_ajax_info['param']['centro_costo']))
          {
              $this->centro_costo = $this->NM_ajax_info['param']['centro_costo'];
          }
          if (isset($this->NM_ajax_info['param']['cliente']))
          {
              $this->cliente = $this->NM_ajax_info['param']['cliente'];
          }
          if (isset($this->NM_ajax_info['param']['cola']))
          {
              $this->cola = $this->NM_ajax_info['param']['cola'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['cta_contable']))
          {
              $this->cta_contable = $this->NM_ajax_info['param']['cta_contable'];
          }
          if (isset($this->NM_ajax_info['param']['cuenta_reserva']))
          {
              $this->cuenta_reserva = $this->NM_ajax_info['param']['cuenta_reserva'];
          }
          if (isset($this->NM_ajax_info['param']['faltante']))
          {
              $this->faltante = $this->NM_ajax_info['param']['faltante'];
          }
          if (isset($this->NM_ajax_info['param']['funciones']))
          {
              $this->funciones = $this->NM_ajax_info['param']['funciones'];
          }
          if (isset($this->NM_ajax_info['param']['funciones2']))
          {
              $this->funciones2 = $this->NM_ajax_info['param']['funciones2'];
          }
          if (isset($this->NM_ajax_info['param']['id_caja_ptv']))
          {
              $this->id_caja_ptv = $this->NM_ajax_info['param']['id_caja_ptv'];
          }
          if (isset($this->NM_ajax_info['param']['id_ptv']))
          {
              $this->id_ptv = $this->NM_ajax_info['param']['id_ptv'];
          }
          if (isset($this->NM_ajax_info['param']['lista_1']))
          {
              $this->lista_1 = $this->NM_ajax_info['param']['lista_1'];
          }
          if (isset($this->NM_ajax_info['param']['lista_2']))
          {
              $this->lista_2 = $this->NM_ajax_info['param']['lista_2'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['resolucion_dian']))
          {
              $this->resolucion_dian = $this->NM_ajax_info['param']['resolucion_dian'];
          }
          if (isset($this->NM_ajax_info['param']['resolucion_dian2']))
          {
              $this->resolucion_dian2 = $this->NM_ajax_info['param']['resolucion_dian2'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['serialact']))
          {
              $this->serialact = $this->NM_ajax_info['param']['serialact'];
          }
          if (isset($this->NM_ajax_info['param']['sigla']))
          {
              $this->sigla = $this->NM_ajax_info['param']['sigla'];
          }
          if (isset($this->NM_ajax_info['param']['sobrante']))
          {
              $this->sobrante = $this->NM_ajax_info['param']['sobrante'];
          }
          if (isset($this->NM_ajax_info['param']['t_faltante']))
          {
              $this->t_faltante = $this->NM_ajax_info['param']['t_faltante'];
          }
          if (isset($this->NM_ajax_info['param']['t_sobrante']))
          {
              $this->t_sobrante = $this->NM_ajax_info['param']['t_sobrante'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_cuenta']))
          {
              $this->tipo_cuenta = $this->NM_ajax_info['param']['tipo_cuenta'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_cuenta2']))
          {
              $this->tipo_cuenta2 = $this->NM_ajax_info['param']['tipo_cuenta2'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_imp']))
          {
              $this->tipo_imp = $this->NM_ajax_info['param']['tipo_imp'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_imp2']))
          {
              $this->tipo_imp2 = $this->NM_ajax_info['param']['tipo_imp2'];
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
      if (isset($this->new_mod_emp) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['new_mod_emp'] = $this->new_mod_emp;
      }
      if (isset($_POST["new_mod_emp"]) && isset($this->new_mod_emp)) 
      {
          $_SESSION['new_mod_emp'] = $this->new_mod_emp;
      }
      if (isset($_GET["new_mod_emp"]) && isset($this->new_mod_emp)) 
      {
          $_SESSION['new_mod_emp'] = $this->new_mod_emp;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['embutida_parms']);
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
                 nm_limpa_str_form_ptv_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->new_mod_emp)) 
          {
              $_SESSION['new_mod_emp'] = $this->new_mod_emp;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->new_mod_emp)) 
          {
              $_SESSION['new_mod_emp'] = $this->new_mod_emp;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_ptv_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_ptv'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_ptv_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_ptv_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_ptv_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_ptv_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_ptv_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_ptv_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_ptv_mob']['label'] = "Modificar caja";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_ptv_mob")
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



      $_SESSION['scriptcase']['error_icon']['form_ptv_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_ptv_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "on";
      $this->nmgp_botoes['forward'] = "on";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "on";
      $this->nmgp_botoes['goto'] = "on";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "off";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_ptv_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_ptv_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_ptv_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_form'];
          if (!isset($this->id_ptv)){$this->id_ptv = $this->nmgp_dados_form['id_ptv'];} 
          if (!isset($this->estado)){$this->estado = $this->nmgp_dados_form['estado'];} 
          if (!isset($this->bandera)){$this->bandera = $this->nmgp_dados_form['bandera'];} 
          if (!isset($this->tipo_venta)){$this->tipo_venta = $this->nmgp_dados_form['tipo_venta'];} 
          if (!isset($this->tipo_venta_ptv)){$this->tipo_venta_ptv = $this->nmgp_dados_form['tipo_venta_ptv'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_ptv_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_ptv_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_ptv_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_ptv/form_ptv_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_ptv_mob_erro.class.php"); 
      }
      $this->Erro      = new form_ptv_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao']))
         { 
             if ($this->id_ptv != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_ptv_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->sigla)) { $this->nm_limpa_alfa($this->sigla); }
      if (isset($this->cajero)) { $this->nm_limpa_alfa($this->cajero); }
      if (isset($this->busqueda)) { $this->nm_limpa_alfa($this->busqueda); }
      if (isset($this->funciones)) { $this->nm_limpa_alfa($this->funciones); }
      if (isset($this->tipo_imp)) { $this->nm_limpa_alfa($this->tipo_imp); }
      if (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
      if (isset($this->centro_costo)) { $this->nm_limpa_alfa($this->centro_costo); }
      if (isset($this->resolucion_dian)) { $this->nm_limpa_alfa($this->resolucion_dian); }
      if (isset($this->t_sobrante)) { $this->nm_limpa_alfa($this->t_sobrante); }
      if (isset($this->cc_sobrante)) { $this->nm_limpa_alfa($this->cc_sobrante); }
      if (isset($this->cc_faltante)) { $this->nm_limpa_alfa($this->cc_faltante); }
      if (isset($this->faltante)) { $this->nm_limpa_alfa($this->faltante); }
      if (isset($this->sobrante)) { $this->nm_limpa_alfa($this->sobrante); }
      if (isset($this->t_faltante)) { $this->nm_limpa_alfa($this->t_faltante); }
      if (isset($this->cola)) { $this->nm_limpa_alfa($this->cola); }
      if (isset($this->funciones2)) { $this->nm_limpa_alfa($this->funciones2); }
      if (isset($this->busqueda2)) { $this->nm_limpa_alfa($this->busqueda2); }
      if (isset($this->tipo_cuenta2)) { $this->nm_limpa_alfa($this->tipo_cuenta2); }
      if (isset($this->resolucion_dian2)) { $this->nm_limpa_alfa($this->resolucion_dian2); }
      if (isset($this->serialact)) { $this->nm_limpa_alfa($this->serialact); }
      if (isset($this->tipo_imp2)) { $this->nm_limpa_alfa($this->tipo_imp2); }
      if (isset($this->cliente)) { $this->nm_limpa_alfa($this->cliente); }
      if (isset($this->cuenta_reserva)) { $this->nm_limpa_alfa($this->cuenta_reserva); }
      if (isset($this->anular_factu_ante)) { $this->nm_limpa_alfa($this->anular_factu_ante); }
      if (isset($this->caja_principal)) { $this->nm_limpa_alfa($this->caja_principal); }
      if (isset($this->lista_1)) { $this->nm_limpa_alfa($this->lista_1); }
      if (isset($this->lista_2)) { $this->nm_limpa_alfa($this->lista_2); }
      if (isset($this->cta_contable)) { $this->nm_limpa_alfa($this->cta_contable); }
      if (isset($this->id_caja_ptv)) { $this->nm_limpa_alfa($this->id_caja_ptv); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- cta_contable
      $this->field_config['cta_contable']               = array();
      $this->field_config['cta_contable']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cta_contable']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cta_contable']['symbol_dec'] = '';
      $this->field_config['cta_contable']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cta_contable']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_caja_ptv
      $this->field_config['id_caja_ptv']               = array();
      $this->field_config['id_caja_ptv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_caja_ptv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_caja_ptv']['symbol_dec'] = '';
      $this->field_config['id_caja_ptv']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_caja_ptv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- t_faltante
      $this->field_config['t_faltante']               = array();
      $this->field_config['t_faltante']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['t_faltante']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['t_faltante']['symbol_dec'] = '';
      $this->field_config['t_faltante']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['t_faltante']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cc_faltante
      $this->field_config['cc_faltante']               = array();
      $this->field_config['cc_faltante']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cc_faltante']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cc_faltante']['symbol_dec'] = '';
      $this->field_config['cc_faltante']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cc_faltante']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- t_sobrante
      $this->field_config['t_sobrante']               = array();
      $this->field_config['t_sobrante']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['t_sobrante']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['t_sobrante']['symbol_dec'] = '';
      $this->field_config['t_sobrante']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['t_sobrante']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cc_sobrante
      $this->field_config['cc_sobrante']               = array();
      $this->field_config['cc_sobrante']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cc_sobrante']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cc_sobrante']['symbol_dec'] = '';
      $this->field_config['cc_sobrante']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cc_sobrante']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_ptv
      $this->field_config['id_ptv']               = array();
      $this->field_config['id_ptv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_ptv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_ptv']['symbol_dec'] = '';
      $this->field_config['id_ptv']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_ptv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_venta
      $this->field_config['tipo_venta']               = array();
      $this->field_config['tipo_venta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_venta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_venta']['symbol_dec'] = '';
      $this->field_config['tipo_venta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_venta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Gera_log_access'] = false;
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
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('validate_sigla' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sigla');
          }
          if ('validate_cajero' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cajero');
          }
          if ('validate_centro_costo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'centro_costo');
          }
          if ('validate_cola' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cola');
          }
          if ('validate_serialact' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'serialact');
          }
          if ('validate_anular_factu_ante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'anular_factu_ante');
          }
          if ('validate_cta_contable' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cta_contable');
          }
          if ('validate_caja_principal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'caja_principal');
          }
          if ('validate_id_caja_ptv' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_caja_ptv');
          }
          if ('validate_tipo_cuenta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_cuenta');
          }
          if ('validate_resolucion_dian' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resolucion_dian');
          }
          if ('validate_tipo_cuenta2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_cuenta2');
          }
          if ('validate_resolucion_dian2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resolucion_dian2');
          }
          if ('validate_funciones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'funciones');
          }
          if ('validate_busqueda' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'busqueda');
          }
          if ('validate_tipo_imp' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_imp');
          }
          if ('validate_cliente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cliente');
          }
          if ('validate_lista_1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_1');
          }
          if ('validate_funciones2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'funciones2');
          }
          if ('validate_busqueda2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'busqueda2');
          }
          if ('validate_tipo_imp2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_imp2');
          }
          if ('validate_cuenta_reserva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cuenta_reserva');
          }
          if ('validate_lista_2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_2');
          }
          if ('validate_t_faltante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 't_faltante');
          }
          if ('validate_cc_faltante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cc_faltante');
          }
          if ('validate_faltante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'faltante');
          }
          if ('validate_t_sobrante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 't_sobrante');
          }
          if ('validate_cc_sobrante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cc_sobrante');
          }
          if ('validate_sobrante' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sobrante');
          }
          form_ptv_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_faltante_onclick' == $this->NM_ajax_opcao)
          {
              $this->faltante_onClick();
          }
          if ('event_sobrante_onclick' == $this->NM_ajax_opcao)
          {
              $this->sobrante_onClick();
          }
          form_ptv_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_t_sobrante' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->t_sobrante = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->t_sobrante = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE identificacion + ' ' + razonsocial LIKE '%" . substr($this->Db->qstr($this->t_sobrante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE concat(identificacion,' ', razonsocial) LIKE '%" . substr($this->Db->qstr($this->t_sobrante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE identificacion&' '&razonsocial LIKE '%" . substr($this->Db->qstr($this->t_sobrante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->t_sobrante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE identificacion + ' ' + razonsocial LIKE '%" . substr($this->Db->qstr($this->t_sobrante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->t_sobrante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->t_sobrante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'][] = $rs->fields[0];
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
          if ('autocomp_cc_sobrante' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->cc_sobrante = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cc_sobrante = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND concat(cuenta,' ',descripcion) LIKE '%" . substr($this->Db->qstr($this->cc_sobrante), 1, -1) . "%' ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'][] = $rs->fields[0];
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
          if ('autocomp_cc_faltante' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->cc_faltante = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cc_faltante = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND concat(cuenta,' ',descripcion) LIKE '%" . substr($this->Db->qstr($this->cc_faltante), 1, -1) . "%' ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'][] = $rs->fields[0];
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
          if ('autocomp_t_faltante' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->t_faltante = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->t_faltante = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE identificacion + ' ' + razonsocial LIKE '%" . substr($this->Db->qstr($this->t_faltante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE concat(identificacion,' ', razonsocial) LIKE '%" . substr($this->Db->qstr($this->t_faltante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE identificacion&' '&razonsocial LIKE '%" . substr($this->Db->qstr($this->t_faltante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->t_faltante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE identificacion + ' ' + razonsocial LIKE '%" . substr($this->Db->qstr($this->t_faltante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->t_faltante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE identificacion||' '||razonsocial LIKE '%" . substr($this->Db->qstr($this->t_faltante), 1, -1) . "%' ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'][] = $rs->fields[0];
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
          if ('autocomp_cliente' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->cliente = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cliente = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion + ' - ' + razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT identificacion, concat(identificacion,' - ',razon_social) FROM clientes WHERE concat(identificacion,' - ',razon_social) LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT identificacion, identificacion&' - '&razon_social FROM clientes WHERE identificacion&' - '&razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion + ' - ' + razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, razon_social";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          if ('autocomp_cta_contable' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->cta_contable = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->cta_contable = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cta_contable");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND concat(cuenta,' ',descripcion) LIKE '%" . substr($this->Db->qstr($this->cta_contable), 1, -1) . "%' ORDER BY id_puc";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'][] = $rs->fields[0];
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
          if ('autocomp_id_caja_ptv' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->id_caja_ptv = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->id_caja_ptv = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("id_caja_ptv");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, nombre FROM caja_ptv WHERE nombre LIKE '%" . substr($this->Db->qstr($this->id_caja_ptv), 1, -1) . "%' ORDER BY nombre";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'][] = $rs->fields[0];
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
          form_ptv_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->busqueda))
          {
              $x = 0; 
              $this->busqueda_1 = $this->busqueda;
              $this->busqueda = ""; 
              if ($this->busqueda_1 != "") 
              { 
                  foreach ($this->busqueda_1 as $dados_busqueda_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->busqueda .= ";";
                      } 
                      $this->busqueda .= $dados_busqueda_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->funciones))
          {
              $x = 0; 
              $this->funciones_1 = $this->funciones;
              $this->funciones = ""; 
              if ($this->funciones_1 != "") 
              { 
                  foreach ($this->funciones_1 as $dados_funciones_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->funciones .= ";";
                      } 
                      $this->funciones .= $dados_funciones_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->funciones2))
          {
              $x = 0; 
              $this->funciones2_1 = $this->funciones2;
              $this->funciones2 = ""; 
              if ($this->funciones2_1 != "") 
              { 
                  foreach ($this->funciones2_1 as $dados_funciones2_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->funciones2 .= ";";
                      } 
                      $this->funciones2 .= $dados_funciones2_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->busqueda2))
          {
              $x = 0; 
              $this->busqueda2_1 = $this->busqueda2;
              $this->busqueda2 = ""; 
              if ($this->busqueda2_1 != "") 
              { 
                  foreach ($this->busqueda2_1 as $dados_busqueda2_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->busqueda2 .= ";";
                      } 
                      $this->busqueda2 .= $dados_busqueda2_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->anular_factu_ante))
          {
              $x = 0; 
              $this->anular_factu_ante_1 = $this->anular_factu_ante;
              $this->anular_factu_ante = ""; 
              if ($this->anular_factu_ante_1 != "") 
              { 
                  foreach ($this->anular_factu_ante_1 as $dados_anular_factu_ante_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->anular_factu_ante .= ";";
                      } 
                      $this->anular_factu_ante .= $dados_anular_factu_ante_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_select']['sigla']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->sigla = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_select']['sigla'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_ptv_mob_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          $this->nm_gera_html();
          $this->NM_close_db(); 
          $this->nmgp_opcao = ""; 
          exit; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->sigla = sc_strip_script($this->sigla, $_SESSION['scriptcase']['charset']);
          $this->sigla = sc_strip_tags($this->sigla, $_SESSION['scriptcase']['charset']);
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_ptv_mob_pack_ajax_response();
                  exit;
              }
              $campos_erro = $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros);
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
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_ptv_mob_pack_ajax_response();
          exit;
      }
      $this->nm_formatar_campos();
      if ($this->NM_ajax_flag)
      {
          $this->NM_ajax_info['result'] = 'OK';
          if ('alterar' == $this->NM_ajax_info['param']['nmgp_opcao'])
          {
              $this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmu']);
          }
          form_ptv_mob_pack_ajax_response();
          exit;
      }
      $this->nm_gera_html();
      $this->NM_close_db(); 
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_ptv_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Modificar caja") ?></TITLE>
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
<form name="Fdown" method="get" action="form_ptv_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_ptv_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_ptv_mob.php" target="_self" style="display: none"> 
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
       if ($this->SC_log_atv)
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_ptv_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_ptv_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_ptv_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_ptv_mob_pack_ajax_response();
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
           case 'sigla':
               return "Caja";
               break;
           case 'cajero':
               return "Cajero";
               break;
           case 'centro_costo':
               return "Sede";
               break;
           case 'cola':
               return "Cola de Resolucion ?";
               break;
           case 'serialact':
               return "Serial Bascula";
               break;
           case 'anular_factu_ante':
               return "Solicitar anulación de FV. de fechas anteriores";
               break;
           case 'cta_contable':
               return "Cuenta Contable";
               break;
           case 'caja_principal':
               return "Caja Principal";
               break;
           case 'id_caja_ptv':
               return "Caja Maestra";
               break;
           case 'tipo_cuenta':
               return "Tipo cuenta por defecto";
               break;
           case 'resolucion_dian':
               return "Resolución DIAN";
               break;
           case 'tipo_cuenta2':
               return "Tipo cuenta por defecto";
               break;
           case 'resolucion_dian2':
               return "Resolucion DIAN";
               break;
           case 'funciones':
               return "Funciones de la caja";
               break;
           case 'busqueda':
               return "Criterios de busqueda";
               break;
           case 'tipo_imp':
               return "Tipo impresión";
               break;
           case 'cliente':
               return "Cliente x Defecto";
               break;
           case 'lista_1':
               return "Lista Precio";
               break;
           case 'funciones2':
               return "Funciones de la caja";
               break;
           case 'busqueda2':
               return "Criterios de busqueda";
               break;
           case 'tipo_imp2':
               return "Tipo impresión";
               break;
           case 'cuenta_reserva':
               return "Cuenta Reserva";
               break;
           case 'lista_2':
               return "Lista Precio";
               break;
           case 't_faltante':
               return "Tercero Faltante";
               break;
           case 'cc_faltante':
               return "Cuenta contable";
               break;
           case 'faltante':
               return "Desea hacer egreso automático";
               break;
           case 't_sobrante':
               return "Tercero Sobrante";
               break;
           case 'cc_sobrante':
               return "Cuenta contable";
               break;
           case 'sobrante':
               return "Desea hacer ingreso automático";
               break;
           case 'id_ptv':
               return "Id Ptv";
               break;
           case 'estado':
               return "Estado Cajero";
               break;
           case 'bandera':
               return "Estado Caja";
               break;
           case 'tipo_venta':
               return "Tipo Venta";
               break;
           case 'tipo_venta_ptv':
               return "Tipo de venta";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_ptv_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_ptv_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_ptv_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_ptv_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'sigla' == $filtro)
        $this->ValidateField_sigla($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cajero' == $filtro)
        $this->ValidateField_cajero($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'centro_costo' == $filtro)
        $this->ValidateField_centro_costo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cola' == $filtro)
        $this->ValidateField_cola($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'serialact' == $filtro)
        $this->ValidateField_serialact($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'anular_factu_ante' == $filtro)
        $this->ValidateField_anular_factu_ante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cta_contable' == $filtro)
        $this->ValidateField_cta_contable($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'caja_principal' == $filtro)
        $this->ValidateField_caja_principal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_caja_ptv' == $filtro)
        $this->ValidateField_id_caja_ptv($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_cuenta' == $filtro)
        $this->ValidateField_tipo_cuenta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resolucion_dian' == $filtro)
        $this->ValidateField_resolucion_dian($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_cuenta2' == $filtro)
        $this->ValidateField_tipo_cuenta2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resolucion_dian2' == $filtro)
        $this->ValidateField_resolucion_dian2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'funciones' == $filtro)
        $this->ValidateField_funciones($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'busqueda' == $filtro)
        $this->ValidateField_busqueda($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_imp' == $filtro)
        $this->ValidateField_tipo_imp($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cliente' == $filtro)
        $this->ValidateField_cliente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_1' == $filtro)
        $this->ValidateField_lista_1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'funciones2' == $filtro)
        $this->ValidateField_funciones2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'busqueda2' == $filtro)
        $this->ValidateField_busqueda2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_imp2' == $filtro)
        $this->ValidateField_tipo_imp2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cuenta_reserva' == $filtro)
        $this->ValidateField_cuenta_reserva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_2' == $filtro)
        $this->ValidateField_lista_2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 't_faltante' == $filtro)
        $this->ValidateField_t_faltante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cc_faltante' == $filtro)
        $this->ValidateField_cc_faltante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'faltante' == $filtro)
        $this->ValidateField_faltante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 't_sobrante' == $filtro)
        $this->ValidateField_t_sobrante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cc_sobrante' == $filtro)
        $this->ValidateField_cc_sobrante($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sobrante' == $filtro)
        $this->ValidateField_sobrante($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_sigla(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->sigla = sc_strtoupper($this->sigla); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['sigla']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['sigla'] == "on")) 
      { 
          if ($this->sigla == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Caja" ; 
              if (!isset($Campos_Erros['sigla']))
              {
                  $Campos_Erros['sigla'] = array();
              }
              $Campos_Erros['sigla'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['sigla']) || !is_array($this->NM_ajax_info['errList']['sigla']))
                  {
                      $this->NM_ajax_info['errList']['sigla'] = array();
                  }
                  $this->NM_ajax_info['errList']['sigla'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->sigla) > 10) 
          { 
              $hasError = true;
              $Campos_Crit .= "Caja " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['sigla']))
              {
                  $Campos_Erros['sigla'] = array();
              }
              $Campos_Erros['sigla'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['sigla']) || !is_array($this->NM_ajax_info['errList']['sigla']))
              {
                  $this->NM_ajax_info['errList']['sigla'] = array();
              }
              $this->NM_ajax_info['errList']['sigla'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sigla';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sigla

    function ValidateField_cajero(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->cajero) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']) && !in_array($this->cajero, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['cajero']))
                   {
                       $Campos_Erros['cajero'] = array();
                   }
                   $Campos_Erros['cajero'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['cajero']) || !is_array($this->NM_ajax_info['errList']['cajero']))
                   {
                       $this->NM_ajax_info['errList']['cajero'] = array();
                   }
                   $this->NM_ajax_info['errList']['cajero'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cajero';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cajero

    function ValidateField_centro_costo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->centro_costo == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['centro_costo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['centro_costo'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Sede" ; 
          if (!isset($Campos_Erros['centro_costo']))
          {
              $Campos_Erros['centro_costo'] = array();
          }
          $Campos_Erros['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['centro_costo']) || !is_array($this->NM_ajax_info['errList']['centro_costo']))
          {
              $this->NM_ajax_info['errList']['centro_costo'] = array();
          }
          $this->NM_ajax_info['errList']['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->centro_costo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']) && !in_array($this->centro_costo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['centro_costo']))
              {
                  $Campos_Erros['centro_costo'] = array();
              }
              $Campos_Erros['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['centro_costo']) || !is_array($this->NM_ajax_info['errList']['centro_costo']))
              {
                  $this->NM_ajax_info['errList']['centro_costo'] = array();
              }
              $this->NM_ajax_info['errList']['centro_costo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'centro_costo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_centro_costo

    function ValidateField_cola(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cola == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['cola']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['cola'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Cola de Resolucion ?" ; 
          if (!isset($Campos_Erros['cola']))
          {
              $Campos_Erros['cola'] = array();
          }
          $Campos_Erros['cola'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['cola']) || !is_array($this->NM_ajax_info['errList']['cola']))
                  {
                      $this->NM_ajax_info['errList']['cola'] = array();
                  }
                  $this->NM_ajax_info['errList']['cola'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->cola != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cola']) && !in_array($this->cola, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cola']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['cola']))
              {
                  $Campos_Erros['cola'] = array();
              }
              $Campos_Erros['cola'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['cola']) || !is_array($this->NM_ajax_info['errList']['cola']))
              {
                  $this->NM_ajax_info['errList']['cola'] = array();
              }
              $this->NM_ajax_info['errList']['cola'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cola';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cola

    function ValidateField_serialact(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->serialact) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Serial Bascula " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['serialact']))
              {
                  $Campos_Erros['serialact'] = array();
              }
              $Campos_Erros['serialact'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['serialact']) || !is_array($this->NM_ajax_info['errList']['serialact']))
              {
                  $this->NM_ajax_info['errList']['serialact'] = array();
              }
              $this->NM_ajax_info['errList']['serialact'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'serialact';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_serialact

    function ValidateField_anular_factu_ante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->anular_factu_ante == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->anular_factu_ante))
          {
              $x = 0; 
              $this->anular_factu_ante_1 = array(); 
              foreach ($this->anular_factu_ante as $ind => $dados_anular_factu_ante_1 ) 
              {
                  if ($dados_anular_factu_ante_1 != "") 
                  {
                      $this->anular_factu_ante_1[] = $dados_anular_factu_ante_1;
                  } 
              } 
              $this->anular_factu_ante = ""; 
              foreach ($this->anular_factu_ante_1 as $dados_anular_factu_ante_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->anular_factu_ante .= ";";
                   } 
                   $this->anular_factu_ante .= $dados_anular_factu_ante_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->anular_factu_ante === "" || is_null($this->anular_factu_ante))  
      { 
          $this->anular_factu_ante = 0;
          $this->sc_force_zero[] = 'anular_factu_ante';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'anular_factu_ante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_anular_factu_ante

    function ValidateField_cta_contable(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cta_contable === "" || is_null($this->cta_contable))  
      { 
          $this->cta_contable = 0;
          $this->sc_force_zero[] = 'cta_contable';
      } 
      nm_limpa_numero($this->cta_contable, $this->field_config['cta_contable']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cta_contable != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cta_contable) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta Contable: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cta_contable']))
                  {
                      $Campos_Erros['cta_contable'] = array();
                  }
                  $Campos_Erros['cta_contable'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cta_contable']) || !is_array($this->NM_ajax_info['errList']['cta_contable']))
                  {
                      $this->NM_ajax_info['errList']['cta_contable'] = array();
                  }
                  $this->NM_ajax_info['errList']['cta_contable'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cta_contable, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta Contable; " ; 
                  if (!isset($Campos_Erros['cta_contable']))
                  {
                      $Campos_Erros['cta_contable'] = array();
                  }
                  $Campos_Erros['cta_contable'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cta_contable']) || !is_array($this->NM_ajax_info['errList']['cta_contable']))
                  {
                      $this->NM_ajax_info['errList']['cta_contable'] = array();
                  }
                  $this->NM_ajax_info['errList']['cta_contable'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cta_contable';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cta_contable

    function ValidateField_caja_principal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->caja_principal) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']) && !in_array($this->caja_principal, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['caja_principal']))
                   {
                       $Campos_Erros['caja_principal'] = array();
                   }
                   $Campos_Erros['caja_principal'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['caja_principal']) || !is_array($this->NM_ajax_info['errList']['caja_principal']))
                   {
                       $this->NM_ajax_info['errList']['caja_principal'] = array();
                   }
                   $this->NM_ajax_info['errList']['caja_principal'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'caja_principal';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_caja_principal

    function ValidateField_id_caja_ptv(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_caja_ptv === "" || is_null($this->id_caja_ptv))  
      { 
          $this->id_caja_ptv = 0;
          $this->sc_force_zero[] = 'id_caja_ptv';
      } 
      nm_limpa_numero($this->id_caja_ptv, $this->field_config['id_caja_ptv']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_caja_ptv != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_caja_ptv) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Caja Maestra: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_caja_ptv']))
                  {
                      $Campos_Erros['id_caja_ptv'] = array();
                  }
                  $Campos_Erros['id_caja_ptv'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_caja_ptv']) || !is_array($this->NM_ajax_info['errList']['id_caja_ptv']))
                  {
                      $this->NM_ajax_info['errList']['id_caja_ptv'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_caja_ptv'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_caja_ptv, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Caja Maestra; " ; 
                  if (!isset($Campos_Erros['id_caja_ptv']))
                  {
                      $Campos_Erros['id_caja_ptv'] = array();
                  }
                  $Campos_Erros['id_caja_ptv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_caja_ptv']) || !is_array($this->NM_ajax_info['errList']['id_caja_ptv']))
                  {
                      $this->NM_ajax_info['errList']['id_caja_ptv'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_caja_ptv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_caja_ptv';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_caja_ptv

    function ValidateField_tipo_cuenta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->tipo_cuenta) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']) && !in_array($this->tipo_cuenta, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['tipo_cuenta']))
                   {
                       $Campos_Erros['tipo_cuenta'] = array();
                   }
                   $Campos_Erros['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['tipo_cuenta']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta']))
                   {
                       $this->NM_ajax_info['errList']['tipo_cuenta'] = array();
                   }
                   $this->NM_ajax_info['errList']['tipo_cuenta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_cuenta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_cuenta

    function ValidateField_resolucion_dian(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resolucion_dian) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']) && !in_array($this->resolucion_dian, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resolucion_dian']))
                   {
                       $Campos_Erros['resolucion_dian'] = array();
                   }
                   $Campos_Erros['resolucion_dian'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resolucion_dian']) || !is_array($this->NM_ajax_info['errList']['resolucion_dian']))
                   {
                       $this->NM_ajax_info['errList']['resolucion_dian'] = array();
                   }
                   $this->NM_ajax_info['errList']['resolucion_dian'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resolucion_dian';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resolucion_dian

    function ValidateField_tipo_cuenta2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->tipo_cuenta2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']) && !in_array($this->tipo_cuenta2, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['tipo_cuenta2']))
                   {
                       $Campos_Erros['tipo_cuenta2'] = array();
                   }
                   $Campos_Erros['tipo_cuenta2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['tipo_cuenta2']) || !is_array($this->NM_ajax_info['errList']['tipo_cuenta2']))
                   {
                       $this->NM_ajax_info['errList']['tipo_cuenta2'] = array();
                   }
                   $this->NM_ajax_info['errList']['tipo_cuenta2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_cuenta2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_cuenta2

    function ValidateField_resolucion_dian2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resolucion_dian2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']) && !in_array($this->resolucion_dian2, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resolucion_dian2']))
                   {
                       $Campos_Erros['resolucion_dian2'] = array();
                   }
                   $Campos_Erros['resolucion_dian2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resolucion_dian2']) || !is_array($this->NM_ajax_info['errList']['resolucion_dian2']))
                   {
                       $this->NM_ajax_info['errList']['resolucion_dian2'] = array();
                   }
                   $this->NM_ajax_info['errList']['resolucion_dian2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resolucion_dian2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resolucion_dian2

    function ValidateField_funciones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->funciones == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->funciones))
          {
              $x = 0; 
              $this->funciones_1 = array(); 
              foreach ($this->funciones as $ind => $dados_funciones_1 ) 
              {
                  if ($dados_funciones_1 != "") 
                  {
                      $this->funciones_1[] = $dados_funciones_1;
                  } 
              } 
              $this->funciones = ""; 
              foreach ($this->funciones_1 as $dados_funciones_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->funciones .= ";";
                   } 
                   $this->funciones .= $dados_funciones_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'funciones';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_funciones

    function ValidateField_busqueda(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->busqueda == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->busqueda))
          {
              $x = 0; 
              $this->busqueda_1 = array(); 
              foreach ($this->busqueda as $ind => $dados_busqueda_1 ) 
              {
                  if ($dados_busqueda_1 != "") 
                  {
                      $this->busqueda_1[] = $dados_busqueda_1;
                  } 
              } 
              $this->busqueda = ""; 
              foreach ($this->busqueda_1 as $dados_busqueda_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->busqueda .= ";";
                   } 
                   $this->busqueda .= $dados_busqueda_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'busqueda';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_busqueda

    function ValidateField_tipo_imp(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_imp == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Tipo impresión" ; 
          if (!isset($Campos_Erros['tipo_imp']))
          {
              $Campos_Erros['tipo_imp'] = array();
          }
          $Campos_Erros['tipo_imp'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_imp']) || !is_array($this->NM_ajax_info['errList']['tipo_imp']))
                  {
                      $this->NM_ajax_info['errList']['tipo_imp'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_imp'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->tipo_imp != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp']) && !in_array($this->tipo_imp, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_imp']))
              {
                  $Campos_Erros['tipo_imp'] = array();
              }
              $Campos_Erros['tipo_imp'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_imp']) || !is_array($this->NM_ajax_info['errList']['tipo_imp']))
              {
                  $this->NM_ajax_info['errList']['tipo_imp'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_imp'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_imp';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_imp

    function ValidateField_cliente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cliente) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Cliente x Defecto " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cliente']))
              {
                  $Campos_Erros['cliente'] = array();
              }
              $Campos_Erros['cliente'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cliente']) || !is_array($this->NM_ajax_info['errList']['cliente']))
              {
                  $this->NM_ajax_info['errList']['cliente'] = array();
              }
              $this->NM_ajax_info['errList']['cliente'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cliente';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cliente

    function ValidateField_lista_1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->lista_1) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']) && !in_array($this->lista_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['lista_1']))
                   {
                       $Campos_Erros['lista_1'] = array();
                   }
                   $Campos_Erros['lista_1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['lista_1']) || !is_array($this->NM_ajax_info['errList']['lista_1']))
                   {
                       $this->NM_ajax_info['errList']['lista_1'] = array();
                   }
                   $this->NM_ajax_info['errList']['lista_1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_1

    function ValidateField_funciones2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->funciones2 == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->funciones2))
          {
              $x = 0; 
              $this->funciones2_1 = array(); 
              foreach ($this->funciones2 as $ind => $dados_funciones2_1 ) 
              {
                  if ($dados_funciones2_1 != "") 
                  {
                      $this->funciones2_1[] = $dados_funciones2_1;
                  } 
              } 
              $this->funciones2 = ""; 
              foreach ($this->funciones2_1 as $dados_funciones2_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->funciones2 .= ";";
                   } 
                   $this->funciones2 .= $dados_funciones2_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'funciones2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_funciones2

    function ValidateField_busqueda2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->busqueda2 == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->busqueda2))
          {
              $x = 0; 
              $this->busqueda2_1 = array(); 
              foreach ($this->busqueda2 as $ind => $dados_busqueda2_1 ) 
              {
                  if ($dados_busqueda2_1 != "") 
                  {
                      $this->busqueda2_1[] = $dados_busqueda2_1;
                  } 
              } 
              $this->busqueda2 = ""; 
              foreach ($this->busqueda2_1 as $dados_busqueda2_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->busqueda2 .= ";";
                   } 
                   $this->busqueda2 .= $dados_busqueda2_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'busqueda2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_busqueda2

    function ValidateField_tipo_imp2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_imp2 == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp2']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp2'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Tipo impresión" ; 
          if (!isset($Campos_Erros['tipo_imp2']))
          {
              $Campos_Erros['tipo_imp2'] = array();
          }
          $Campos_Erros['tipo_imp2'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_imp2']) || !is_array($this->NM_ajax_info['errList']['tipo_imp2']))
                  {
                      $this->NM_ajax_info['errList']['tipo_imp2'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_imp2'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->tipo_imp2 != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2']) && !in_array($this->tipo_imp2, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo_imp2']))
              {
                  $Campos_Erros['tipo_imp2'] = array();
              }
              $Campos_Erros['tipo_imp2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo_imp2']) || !is_array($this->NM_ajax_info['errList']['tipo_imp2']))
              {
                  $this->NM_ajax_info['errList']['tipo_imp2'] = array();
              }
              $this->NM_ajax_info['errList']['tipo_imp2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_imp2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_imp2

    function ValidateField_cuenta_reserva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->cuenta_reserva) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']) && !in_array($this->cuenta_reserva, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['cuenta_reserva']))
                   {
                       $Campos_Erros['cuenta_reserva'] = array();
                   }
                   $Campos_Erros['cuenta_reserva'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['cuenta_reserva']) || !is_array($this->NM_ajax_info['errList']['cuenta_reserva']))
                   {
                       $this->NM_ajax_info['errList']['cuenta_reserva'] = array();
                   }
                   $this->NM_ajax_info['errList']['cuenta_reserva'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cuenta_reserva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cuenta_reserva

    function ValidateField_lista_2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->lista_2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']) && !in_array($this->lista_2, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['lista_2']))
                   {
                       $Campos_Erros['lista_2'] = array();
                   }
                   $Campos_Erros['lista_2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['lista_2']) || !is_array($this->NM_ajax_info['errList']['lista_2']))
                   {
                       $this->NM_ajax_info['errList']['lista_2'] = array();
                   }
                   $this->NM_ajax_info['errList']['lista_2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_2

    function ValidateField_t_faltante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->t_faltante === "" || is_null($this->t_faltante))  
      { 
          $this->t_faltante = 0;
          $this->sc_force_zero[] = 't_faltante';
      } 
      nm_limpa_numero($this->t_faltante, $this->field_config['t_faltante']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->t_faltante != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->t_faltante) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tercero Faltante: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['t_faltante']))
                  {
                      $Campos_Erros['t_faltante'] = array();
                  }
                  $Campos_Erros['t_faltante'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['t_faltante']) || !is_array($this->NM_ajax_info['errList']['t_faltante']))
                  {
                      $this->NM_ajax_info['errList']['t_faltante'] = array();
                  }
                  $this->NM_ajax_info['errList']['t_faltante'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->t_faltante, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tercero Faltante; " ; 
                  if (!isset($Campos_Erros['t_faltante']))
                  {
                      $Campos_Erros['t_faltante'] = array();
                  }
                  $Campos_Erros['t_faltante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['t_faltante']) || !is_array($this->NM_ajax_info['errList']['t_faltante']))
                  {
                      $this->NM_ajax_info['errList']['t_faltante'] = array();
                  }
                  $this->NM_ajax_info['errList']['t_faltante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 't_faltante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_t_faltante

    function ValidateField_cc_faltante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cc_faltante === "" || is_null($this->cc_faltante))  
      { 
          $this->cc_faltante = 0;
          $this->sc_force_zero[] = 'cc_faltante';
      } 
      nm_limpa_numero($this->cc_faltante, $this->field_config['cc_faltante']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cc_faltante != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cc_faltante) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta contable: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cc_faltante']))
                  {
                      $Campos_Erros['cc_faltante'] = array();
                  }
                  $Campos_Erros['cc_faltante'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cc_faltante']) || !is_array($this->NM_ajax_info['errList']['cc_faltante']))
                  {
                      $this->NM_ajax_info['errList']['cc_faltante'] = array();
                  }
                  $this->NM_ajax_info['errList']['cc_faltante'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cc_faltante, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta contable; " ; 
                  if (!isset($Campos_Erros['cc_faltante']))
                  {
                      $Campos_Erros['cc_faltante'] = array();
                  }
                  $Campos_Erros['cc_faltante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cc_faltante']) || !is_array($this->NM_ajax_info['errList']['cc_faltante']))
                  {
                      $this->NM_ajax_info['errList']['cc_faltante'] = array();
                  }
                  $this->NM_ajax_info['errList']['cc_faltante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cc_faltante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cc_faltante

    function ValidateField_faltante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->faltante == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->faltante === "" || is_null($this->faltante))  
      { 
          $this->faltante = 0;
          $this->sc_force_zero[] = 'faltante';
      } 
      if ($this->faltante != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_faltante']) && !in_array($this->faltante, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_faltante']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['faltante']))
              {
                  $Campos_Erros['faltante'] = array();
              }
              $Campos_Erros['faltante'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['faltante']) || !is_array($this->NM_ajax_info['errList']['faltante']))
              {
                  $this->NM_ajax_info['errList']['faltante'] = array();
              }
              $this->NM_ajax_info['errList']['faltante'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'faltante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_faltante

    function ValidateField_t_sobrante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->t_sobrante === "" || is_null($this->t_sobrante))  
      { 
          $this->t_sobrante = 0;
          $this->sc_force_zero[] = 't_sobrante';
      } 
      nm_limpa_numero($this->t_sobrante, $this->field_config['t_sobrante']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->t_sobrante != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->t_sobrante) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tercero Sobrante: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['t_sobrante']))
                  {
                      $Campos_Erros['t_sobrante'] = array();
                  }
                  $Campos_Erros['t_sobrante'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['t_sobrante']) || !is_array($this->NM_ajax_info['errList']['t_sobrante']))
                  {
                      $this->NM_ajax_info['errList']['t_sobrante'] = array();
                  }
                  $this->NM_ajax_info['errList']['t_sobrante'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->t_sobrante, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Tercero Sobrante; " ; 
                  if (!isset($Campos_Erros['t_sobrante']))
                  {
                      $Campos_Erros['t_sobrante'] = array();
                  }
                  $Campos_Erros['t_sobrante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['t_sobrante']) || !is_array($this->NM_ajax_info['errList']['t_sobrante']))
                  {
                      $this->NM_ajax_info['errList']['t_sobrante'] = array();
                  }
                  $this->NM_ajax_info['errList']['t_sobrante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 't_sobrante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_t_sobrante

    function ValidateField_cc_sobrante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cc_sobrante === "" || is_null($this->cc_sobrante))  
      { 
          $this->cc_sobrante = 0;
          $this->sc_force_zero[] = 'cc_sobrante';
      } 
      nm_limpa_numero($this->cc_sobrante, $this->field_config['cc_sobrante']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cc_sobrante != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cc_sobrante) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta contable: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cc_sobrante']))
                  {
                      $Campos_Erros['cc_sobrante'] = array();
                  }
                  $Campos_Erros['cc_sobrante'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cc_sobrante']) || !is_array($this->NM_ajax_info['errList']['cc_sobrante']))
                  {
                      $this->NM_ajax_info['errList']['cc_sobrante'] = array();
                  }
                  $this->NM_ajax_info['errList']['cc_sobrante'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cc_sobrante, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta contable; " ; 
                  if (!isset($Campos_Erros['cc_sobrante']))
                  {
                      $Campos_Erros['cc_sobrante'] = array();
                  }
                  $Campos_Erros['cc_sobrante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cc_sobrante']) || !is_array($this->NM_ajax_info['errList']['cc_sobrante']))
                  {
                      $this->NM_ajax_info['errList']['cc_sobrante'] = array();
                  }
                  $this->NM_ajax_info['errList']['cc_sobrante'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cc_sobrante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cc_sobrante

    function ValidateField_sobrante(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->sobrante == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->sobrante === "" || is_null($this->sobrante))  
      { 
          $this->sobrante = 0;
          $this->sc_force_zero[] = 'sobrante';
      } 
      if ($this->sobrante != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_sobrante']) && !in_array($this->sobrante, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_sobrante']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['sobrante']))
              {
                  $Campos_Erros['sobrante'] = array();
              }
              $Campos_Erros['sobrante'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['sobrante']) || !is_array($this->NM_ajax_info['errList']['sobrante']))
              {
                  $this->NM_ajax_info['errList']['sobrante'] = array();
              }
              $this->NM_ajax_info['errList']['sobrante'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sobrante';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sobrante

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
    $this->nmgp_dados_form['sigla'] = $this->sigla;
    $this->nmgp_dados_form['cajero'] = $this->cajero;
    $this->nmgp_dados_form['centro_costo'] = $this->centro_costo;
    $this->nmgp_dados_form['cola'] = $this->cola;
    $this->nmgp_dados_form['serialact'] = $this->serialact;
    $this->nmgp_dados_form['anular_factu_ante'] = $this->anular_factu_ante;
    $this->nmgp_dados_form['cta_contable'] = $this->cta_contable;
    $this->nmgp_dados_form['caja_principal'] = $this->caja_principal;
    $this->nmgp_dados_form['id_caja_ptv'] = $this->id_caja_ptv;
    $this->nmgp_dados_form['tipo_cuenta'] = $this->tipo_cuenta;
    $this->nmgp_dados_form['resolucion_dian'] = $this->resolucion_dian;
    $this->nmgp_dados_form['tipo_cuenta2'] = $this->tipo_cuenta2;
    $this->nmgp_dados_form['resolucion_dian2'] = $this->resolucion_dian2;
    $this->nmgp_dados_form['funciones'] = $this->funciones;
    $this->nmgp_dados_form['busqueda'] = $this->busqueda;
    $this->nmgp_dados_form['tipo_imp'] = $this->tipo_imp;
    $this->nmgp_dados_form['cliente'] = $this->cliente;
    $this->nmgp_dados_form['lista_1'] = $this->lista_1;
    $this->nmgp_dados_form['funciones2'] = $this->funciones2;
    $this->nmgp_dados_form['busqueda2'] = $this->busqueda2;
    $this->nmgp_dados_form['tipo_imp2'] = $this->tipo_imp2;
    $this->nmgp_dados_form['cuenta_reserva'] = $this->cuenta_reserva;
    $this->nmgp_dados_form['lista_2'] = $this->lista_2;
    $this->nmgp_dados_form['t_faltante'] = $this->t_faltante;
    $this->nmgp_dados_form['cc_faltante'] = $this->cc_faltante;
    $this->nmgp_dados_form['faltante'] = $this->faltante;
    $this->nmgp_dados_form['t_sobrante'] = $this->t_sobrante;
    $this->nmgp_dados_form['cc_sobrante'] = $this->cc_sobrante;
    $this->nmgp_dados_form['sobrante'] = $this->sobrante;
    $this->nmgp_dados_form['id_ptv'] = $this->id_ptv;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['bandera'] = $this->bandera;
    $this->nmgp_dados_form['tipo_venta'] = $this->tipo_venta;
    $this->nmgp_dados_form['tipo_venta_ptv'] = $this->tipo_venta_ptv;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['cta_contable'] = $this->cta_contable;
      nm_limpa_numero($this->cta_contable, $this->field_config['cta_contable']['symbol_grp']) ; 
      $this->Before_unformat['id_caja_ptv'] = $this->id_caja_ptv;
      nm_limpa_numero($this->id_caja_ptv, $this->field_config['id_caja_ptv']['symbol_grp']) ; 
      $this->Before_unformat['t_faltante'] = $this->t_faltante;
      nm_limpa_numero($this->t_faltante, $this->field_config['t_faltante']['symbol_grp']) ; 
      $this->Before_unformat['cc_faltante'] = $this->cc_faltante;
      nm_limpa_numero($this->cc_faltante, $this->field_config['cc_faltante']['symbol_grp']) ; 
      $this->Before_unformat['t_sobrante'] = $this->t_sobrante;
      nm_limpa_numero($this->t_sobrante, $this->field_config['t_sobrante']['symbol_grp']) ; 
      $this->Before_unformat['cc_sobrante'] = $this->cc_sobrante;
      nm_limpa_numero($this->cc_sobrante, $this->field_config['cc_sobrante']['symbol_grp']) ; 
      $this->Before_unformat['id_ptv'] = $this->id_ptv;
      nm_limpa_numero($this->id_ptv, $this->field_config['id_ptv']['symbol_grp']) ; 
      $this->Before_unformat['tipo_venta'] = $this->tipo_venta;
      nm_limpa_numero($this->tipo_venta, $this->field_config['tipo_venta']['symbol_grp']) ; 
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
      if ($Nome_Campo == "cta_contable")
      {
          nm_limpa_numero($this->cta_contable, $this->field_config['cta_contable']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_caja_ptv")
      {
          nm_limpa_numero($this->id_caja_ptv, $this->field_config['id_caja_ptv']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "t_faltante")
      {
          nm_limpa_numero($this->t_faltante, $this->field_config['t_faltante']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cc_faltante")
      {
          nm_limpa_numero($this->cc_faltante, $this->field_config['cc_faltante']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "t_sobrante")
      {
          nm_limpa_numero($this->t_sobrante, $this->field_config['t_sobrante']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cc_sobrante")
      {
          nm_limpa_numero($this->cc_sobrante, $this->field_config['cc_sobrante']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_ptv")
      {
          nm_limpa_numero($this->id_ptv, $this->field_config['id_ptv']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tipo_venta")
      {
          nm_limpa_numero($this->tipo_venta, $this->field_config['tipo_venta']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
     if (isset($this->formatado) && $this->formatado)
     {
         return;
     }
     $this->formatado = true;
      if ('' !== $this->cta_contable || (!empty($format_fields) && isset($format_fields['cta_contable'])))
      {
          nmgp_Form_Num_Val($this->cta_contable, $this->field_config['cta_contable']['symbol_grp'], $this->field_config['cta_contable']['symbol_dec'], "0", "S", $this->field_config['cta_contable']['format_neg'], "", "", "-", $this->field_config['cta_contable']['symbol_fmt']) ; 
      }
      if ('' !== $this->id_caja_ptv || (!empty($format_fields) && isset($format_fields['id_caja_ptv'])))
      {
          nmgp_Form_Num_Val($this->id_caja_ptv, $this->field_config['id_caja_ptv']['symbol_grp'], $this->field_config['id_caja_ptv']['symbol_dec'], "0", "S", $this->field_config['id_caja_ptv']['format_neg'], "", "", "-", $this->field_config['id_caja_ptv']['symbol_fmt']) ; 
      }
      if ('' !== $this->t_faltante || (!empty($format_fields) && isset($format_fields['t_faltante'])))
      {
          nmgp_Form_Num_Val($this->t_faltante, $this->field_config['t_faltante']['symbol_grp'], $this->field_config['t_faltante']['symbol_dec'], "0", "S", $this->field_config['t_faltante']['format_neg'], "", "", "-", $this->field_config['t_faltante']['symbol_fmt']) ; 
      }
      if ('' !== $this->cc_faltante || (!empty($format_fields) && isset($format_fields['cc_faltante'])))
      {
          nmgp_Form_Num_Val($this->cc_faltante, $this->field_config['cc_faltante']['symbol_grp'], $this->field_config['cc_faltante']['symbol_dec'], "0", "S", $this->field_config['cc_faltante']['format_neg'], "", "", "-", $this->field_config['cc_faltante']['symbol_fmt']) ; 
      }
      if ('' !== $this->t_sobrante || (!empty($format_fields) && isset($format_fields['t_sobrante'])))
      {
          nmgp_Form_Num_Val($this->t_sobrante, $this->field_config['t_sobrante']['symbol_grp'], $this->field_config['t_sobrante']['symbol_dec'], "0", "S", $this->field_config['t_sobrante']['format_neg'], "", "", "-", $this->field_config['t_sobrante']['symbol_fmt']) ; 
      }
      if ('' !== $this->cc_sobrante || (!empty($format_fields) && isset($format_fields['cc_sobrante'])))
      {
          nmgp_Form_Num_Val($this->cc_sobrante, $this->field_config['cc_sobrante']['symbol_grp'], $this->field_config['cc_sobrante']['symbol_dec'], "0", "S", $this->field_config['cc_sobrante']['format_neg'], "", "", "-", $this->field_config['cc_sobrante']['symbol_fmt']) ; 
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
          $this->ajax_return_values_sigla();
          $this->ajax_return_values_cajero();
          $this->ajax_return_values_centro_costo();
          $this->ajax_return_values_cola();
          $this->ajax_return_values_serialact();
          $this->ajax_return_values_anular_factu_ante();
          $this->ajax_return_values_cta_contable();
          $this->ajax_return_values_caja_principal();
          $this->ajax_return_values_id_caja_ptv();
          $this->ajax_return_values_tipo_cuenta();
          $this->ajax_return_values_resolucion_dian();
          $this->ajax_return_values_tipo_cuenta2();
          $this->ajax_return_values_resolucion_dian2();
          $this->ajax_return_values_funciones();
          $this->ajax_return_values_busqueda();
          $this->ajax_return_values_tipo_imp();
          $this->ajax_return_values_cliente();
          $this->ajax_return_values_lista_1();
          $this->ajax_return_values_funciones2();
          $this->ajax_return_values_busqueda2();
          $this->ajax_return_values_tipo_imp2();
          $this->ajax_return_values_cuenta_reserva();
          $this->ajax_return_values_lista_2();
          $this->ajax_return_values_t_faltante();
          $this->ajax_return_values_cc_faltante();
          $this->ajax_return_values_faltante();
          $this->ajax_return_values_t_sobrante();
          $this->ajax_return_values_cc_sobrante();
          $this->ajax_return_values_sobrante();
          $this->ajax_return_values_id_ptv();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_ptv']['keyVal'] = form_ptv_mob_pack_protect_string($this->nmgp_dados_form['id_ptv']);
          }
   } // ajax_return_values

          //----- sigla
   function ajax_return_values_sigla($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sigla", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sigla);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sigla'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- cajero
   function ajax_return_values_cajero($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cajero", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cajero);
              $aLookup = array();
              $this->_tmp_lookup_cajero = $this->cajero;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string('SIN CAJERO')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido)  FROM empleados, sec_users  where id_t=name and usa_ptv = 1 ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'][] = $rs->fields[0];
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
          $sSelComp = "name=\"cajero\"";
          if (isset($this->NM_ajax_info['select_html']['cajero']) && !empty($this->NM_ajax_info['select_html']['cajero']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['cajero']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->cajero == $sValue)
                  {
                      $this->_tmp_lookup_cajero = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['cajero'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cajero']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cajero']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cajero']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cajero']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cajero']['labList'] = $aLabel;
          }
   }

          //----- centro_costo
   function ajax_return_values_centro_costo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("centro_costo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->centro_costo);
              $aLookup = array();
              $this->_tmp_lookup_centro_costo = $this->centro_costo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"centro_costo\"";
          if (isset($this->NM_ajax_info['select_html']['centro_costo']) && !empty($this->NM_ajax_info['select_html']['centro_costo']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['centro_costo']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->centro_costo == $sValue)
                  {
                      $this->_tmp_lookup_centro_costo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['centro_costo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['centro_costo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['centro_costo']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['centro_costo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['centro_costo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['centro_costo']['labList'] = $aLabel;
          }
   }

          //----- cola
   function ajax_return_values_cola($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cola", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cola);
              $aLookup = array();
              $this->_tmp_lookup_cola = $this->cola;

$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("NO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SI")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cola'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cola'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['cola']) && !empty($this->NM_ajax_info['select_html']['cola']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['cola']);
          }
          $this->NM_ajax_info['fldList']['cola'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cola']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cola']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cola']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cola']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cola']['labList'] = $aLabel;
          }
   }

          //----- serialact
   function ajax_return_values_serialact($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("serialact", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->serialact);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['serialact'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- anular_factu_ante
   function ajax_return_values_anular_factu_ante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("anular_factu_ante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->anular_factu_ante);
              $aLookup = array();
              $this->_tmp_lookup_anular_factu_ante = $this->anular_factu_ante;

$aLookup[] = array(form_ptv_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SI")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_anular_factu_ante'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['anular_factu_ante']) && !empty($this->NM_ajax_info['select_html']['anular_factu_ante']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['anular_factu_ante']);
          }
          $this->NM_ajax_info['fldList']['anular_factu_ante'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-anular_factu_ante',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['anular_factu_ante']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['anular_factu_ante']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['anular_factu_ante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['anular_factu_ante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['anular_factu_ante']['labList'] = $aLabel;
          }
   }

          //----- cta_contable
   function ajax_return_values_cta_contable($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cta_contable", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cta_contable);
              $aLookup = array();
              $this->_tmp_lookup_cta_contable = $this->cta_contable;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cta_contable");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cta_contable), 1, -1) . " ORDER BY id_puc";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cta_contable)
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
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['cta_contable'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_cta_contable),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cta_contable']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cta_contable']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cta_contable']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cta_contable))]) ? $aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cta_contable))] : "";
          $this->NM_ajax_info['fldList']['cta_contable_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- caja_principal
   function ajax_return_values_caja_principal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("caja_principal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->caja_principal);
              $aLookup = array();
              $this->_tmp_lookup_caja_principal = $this->caja_principal;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'][] = '';
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT login, (select concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) from empleados where id_t=name) FROM sec_users  where active = 'Y' and usa_ptv=1 and int_ext!=1 and (select id_sede from empresa_subcentrocosto where id=centro)=$this->centro_costo";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'][] = $rs->fields[0];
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
          $sSelComp = "name=\"caja_principal\"";
          if (isset($this->NM_ajax_info['select_html']['caja_principal']) && !empty($this->NM_ajax_info['select_html']['caja_principal']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['caja_principal']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->caja_principal == $sValue)
                  {
                      $this->_tmp_lookup_caja_principal = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['caja_principal'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['caja_principal']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['caja_principal']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['caja_principal']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['caja_principal']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['caja_principal']['labList'] = $aLabel;
          }
   }

          //----- id_caja_ptv
   function ajax_return_values_id_caja_ptv($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_caja_ptv", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_caja_ptv);
              $aLookup = array();
              $this->_tmp_lookup_id_caja_ptv = $this->id_caja_ptv;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("id_caja_ptv");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, nombre FROM caja_ptv WHERE id = " . substr($this->Db->qstr($this->id_caja_ptv), 1, -1) . " ORDER BY nombre";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->id_caja_ptv)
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
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'][] = $rs->fields[0];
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
          $Nm_tp_obj = (isset($this->nmgp_refresh_fields) && in_array("id_caja_ptv", $this->nmgp_refresh_fields)) ? 'text' : 'text';
          $this->NM_ajax_info['fldList']['id_caja_ptv'] = array(
                       'row'    => '',
               'type'    => $Nm_tp_obj,
               'valList' => array($unformatted_value_id_caja_ptv),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['id_caja_ptv']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['id_caja_ptv']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['id_caja_ptv']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_id_caja_ptv))]) ? $aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_id_caja_ptv))] : "";
          $this->NM_ajax_info['fldList']['id_caja_ptv_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- tipo_cuenta
   function ajax_return_values_tipo_cuenta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_cuenta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_cuenta);
              $aLookup = array();
              $this->_tmp_lookup_tipo_cuenta = $this->tipo_cuenta;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 								FROM relacion_tcuenta_tmovimiento where movimiento in (16,43) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_cuenta\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_cuenta']) && !empty($this->NM_ajax_info['select_html']['tipo_cuenta']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_cuenta']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->tipo_cuenta == $sValue)
                  {
                      $this->_tmp_lookup_tipo_cuenta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_cuenta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_cuenta']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_cuenta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_cuenta']['labList'] = $aLabel;
          }
   }

          //----- resolucion_dian
   function ajax_return_values_resolucion_dian($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resolucion_dian", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resolucion_dian);
              $aLookup = array();
              $this->_tmp_lookup_resolucion_dian = $this->resolucion_dian;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'][] = '';
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resolucion_dian\"";
          if (isset($this->NM_ajax_info['select_html']['resolucion_dian']) && !empty($this->NM_ajax_info['select_html']['resolucion_dian']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resolucion_dian']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->resolucion_dian == $sValue)
                  {
                      $this->_tmp_lookup_resolucion_dian = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resolucion_dian'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resolucion_dian']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resolucion_dian']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resolucion_dian']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resolucion_dian']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resolucion_dian']['labList'] = $aLabel;
          }
   }

          //----- tipo_cuenta2
   function ajax_return_values_tipo_cuenta2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_cuenta2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_cuenta2);
              $aLookup = array();
              $this->_tmp_lookup_tipo_cuenta2 = $this->tipo_cuenta2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string('Elija una opción')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 									FROM relacion_tcuenta_tmovimiento where movimiento in (2,47) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo_cuenta2\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_cuenta2']) && !empty($this->NM_ajax_info['select_html']['tipo_cuenta2']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_cuenta2']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->tipo_cuenta2 == $sValue)
                  {
                      $this->_tmp_lookup_tipo_cuenta2 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_cuenta2'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_cuenta2']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_cuenta2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_cuenta2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_cuenta2']['labList'] = $aLabel;
          }
   }

          //----- resolucion_dian2
   function ajax_return_values_resolucion_dian2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resolucion_dian2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resolucion_dian2);
              $aLookup = array();
              $this->_tmp_lookup_resolucion_dian2 = $this->resolucion_dian2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'][] = '';
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resolucion_dian2\"";
          if (isset($this->NM_ajax_info['select_html']['resolucion_dian2']) && !empty($this->NM_ajax_info['select_html']['resolucion_dian2']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resolucion_dian2']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->resolucion_dian2 == $sValue)
                  {
                      $this->_tmp_lookup_resolucion_dian2 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resolucion_dian2'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resolucion_dian2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resolucion_dian2']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resolucion_dian2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resolucion_dian2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resolucion_dian2']['labList'] = $aLabel;
          }
   }

          //----- funciones
   function ajax_return_values_funciones($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("funciones", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->funciones);
              $aLookup = array();
              $this->_tmp_lookup_funciones = $this->funciones;

$aLookup[] = array(form_ptv_mob_pack_protect_string('C') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("COTIZAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('F') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("FACTURAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('S') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CONSULTAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('U') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("ACTUALIZAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('A') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("AGREGAR POR LISTA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('Z') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SERIALIZAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('P') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HABILITAR PRECIO ")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('PZ') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("PRECIO HASTA COSTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('T') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("PRECIO DEBAJO COSTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('BC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("BLOQUEO PVP PROM. BAJO COSTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('H') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HABILITAR CANTIDAD")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('M') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DESCUENTO x ITEM")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('DG') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DESCUENTO GENERAL")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('X') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("AUTORIZACION PTV")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('L') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("LINEA POR LINEA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('D') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DEVOLUCION VENTA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('VP') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VALIDAR PRECIO COT")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('K') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VALIDAR EXISTENCIA (FACT, COT)")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('RV') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VALIDAR EXISTENCIA (REMISION)")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('KL') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("COTIZAR SIN EXISTENCIA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('Q') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VOUCHER OBLIGATORIO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('V') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CLIENTE x DEFECTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('J') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("MODIFICAR FECHA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('O') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DECIMALES EN PRECIO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('N') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VALOR PAGADO X DEFECTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('G') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("MODIFICAR VENDEDOR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('OB') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("OBSEQUIO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('I') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DETALLES CLIENTE")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('FM') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("FACTURA x MANDANTE")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('CR') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CONSULTAR REMISION")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('EC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CREAR REMISION")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('SSA') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SALDOS X SEDE ACTUAL")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('OC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("ORDEN COMPRA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('CN') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CAMBIAR NOMBRE ARTICULO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('HI') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("IMP. COTIZACION COMPLETA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('SM') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SUPERMERCADO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('LF') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("LISTADO DE FACTURA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('EPA') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("ENTREGA PARCIAL ARTICULOS")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('NVC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("NO VENDER AL COSTO PRODUCTOS SIN PRECIO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('LPC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("MODIFICAR LISTA PRECIO CLIENTE")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('HUM') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HABILITAR UNIDAD MEDIDA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('B') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("BASCULA")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'C';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'F';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'S';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'U';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'A';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'Z';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'P';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'PZ';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'T';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'BC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'H';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'M';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'DG';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'X';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'L';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'D';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'VP';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'K';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'RV';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'KL';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'Q';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'V';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'J';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'O';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'N';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'G';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'OB';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'I';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'FM';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'CR';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'EC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'SSA';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'OC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'CN';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'HI';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'SM';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'LF';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'EPA';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'NVC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'LPC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'HUM';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'B';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['funciones']) && !empty($this->NM_ajax_info['select_html']['funciones']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['funciones']);
          }
          $this->NM_ajax_info['fldList']['funciones'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-funciones',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['funciones']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['funciones']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['funciones']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['funciones']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['funciones']['labList'] = $aLabel;
          }
   }

          //----- busqueda
   function ajax_return_values_busqueda($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("busqueda", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->busqueda);
              $aLookup = array();
              $this->_tmp_lookup_busqueda = $this->busqueda;

$aLookup[] = array(form_ptv_mob_pack_protect_string('referencia_anter') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Referencia")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('codigo_bar') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Código de barras")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('nombre') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Nombre")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('parte_numero') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Parte numero")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = \'#id_art#\')') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Código de barras proveedor")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra=\'#id_art#\' limit 1)') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Lote")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'referencia_anter';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'codigo_bar';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'nombre';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'parte_numero';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = '(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = \'#id_art#\')';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = '(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra=\'#id_art#\' limit 1)';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['busqueda']) && !empty($this->NM_ajax_info['select_html']['busqueda']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['busqueda']);
          }
          $this->NM_ajax_info['fldList']['busqueda'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-busqueda',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['busqueda']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['busqueda']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['busqueda']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['busqueda']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['busqueda']['labList'] = $aLabel;
          }
   }

          //----- tipo_imp
   function ajax_return_values_tipo_imp($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_imp", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_imp);
              $aLookup = array();
              $this->_tmp_lookup_tipo_imp = $this->tipo_imp;

$aLookup[] = array(form_ptv_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("TICKET POS")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HOJA PDF")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('3') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("TICKET POS 2")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp'][] = '3';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['tipo_imp']) && !empty($this->NM_ajax_info['select_html']['tipo_imp']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_imp']);
          }
          $this->NM_ajax_info['fldList']['tipo_imp'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_imp']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_imp']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_imp']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_imp']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_imp']['labList'] = $aLabel;
          }
   }

          //----- cliente
   function ajax_return_values_cliente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cliente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cliente);
              $aLookup = array();
              $this->_tmp_lookup_cliente = $this->cliente;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT identificacion, concat(identificacion,' - ',razon_social) FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT identificacion, identificacion&' - '&razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['cliente'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cliente']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cliente']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cliente']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($this->cliente))]) ? $aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($this->cliente))] : "";
          $this->NM_ajax_info['fldList']['cliente_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- lista_1
   function ajax_return_values_lista_1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_1);
              $aLookup = array();
              $this->_tmp_lookup_lista_1 = $this->lista_1;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string('Seleccionar...')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'][] = $rs->fields[0];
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
          $sSelComp = "name=\"lista_1\"";
          if (isset($this->NM_ajax_info['select_html']['lista_1']) && !empty($this->NM_ajax_info['select_html']['lista_1']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['lista_1']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->lista_1 == $sValue)
                  {
                      $this->_tmp_lookup_lista_1 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['lista_1'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['lista_1']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['lista_1']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['lista_1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['lista_1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['lista_1']['labList'] = $aLabel;
          }
   }

          //----- funciones2
   function ajax_return_values_funciones2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("funciones2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->funciones2);
              $aLookup = array();
              $this->_tmp_lookup_funciones2 = $this->funciones2;

$aLookup[] = array(form_ptv_mob_pack_protect_string('C') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("COTIZAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('F') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("FACTURAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('S') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CONSULTAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('U') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("ACTUALIZAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('A') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("AGREGAR POR LISTA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('Z') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SERIALIZAR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('P') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HABILITAR PRECIO ")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('PZ') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("PRECIO HASTA COSTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('T') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("PRECIO DEBAJO COSTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('BC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("BLOQUEO PVP PROM. BAJO COSTO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('H') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HABILITAR CANTIDAD")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('M') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DESCUENTO x ITEM")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('DG') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DESCUENTO GENERAL")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('L') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("LINEA POR LINEA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('D') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DEVOLUCION VENTA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('VP') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VALIDAR PRECIO COT")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('K') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VALIDAR EXISTENCIA (FACT, COT)")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('RV') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("VALIDAR EXISTENCIA (REMISION)")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('KL') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("COTIZAR SIN EXISTENCIA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('J') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("MODIFICAR FECHA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('O') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DECIMALES EN PRECIO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('G') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("MODIFICAR VENDEDOR")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('OB') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("OBSEQUIO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('OC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("OMITIR CUPO CREDITO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('I') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("DETALLES CLIENTE")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('FM') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("FACTURA x MANDANTE")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('CR') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CONSULTAR REMISION")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('EC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CREA REMISION")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('SSA') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SALDOS X SEDE ACTUAL")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('OCC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("ORDEN COMPRA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('CN') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("CAMBIAR NOMBRE ARTICULO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('HI') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("IMP. COTIZACION COMPLETA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('SM') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SUPERMERCADO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('RIM') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("MODIFICAR RETEICA MANUAL")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('EPA') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("ENTREGA PARCIAL ARTICULOS")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('NVC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("NO VENDER AL COSTO PRODUCTOS SIN PRECIO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('LPC') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("MODIFICAR LISTA PRECIO CLIENTE")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('HUM') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HABILITAR UNIDAD MEDIDA")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('B') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("BASCULA")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'C';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'F';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'S';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'U';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'A';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'Z';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'P';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'PZ';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'T';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'BC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'H';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'M';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'DG';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'L';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'D';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'VP';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'K';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'RV';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'KL';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'J';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'O';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'G';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'OB';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'OC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'I';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'FM';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'CR';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'EC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'SSA';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'OCC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'CN';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'HI';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'SM';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'RIM';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'EPA';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'NVC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'LPC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'HUM';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'B';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['funciones2']) && !empty($this->NM_ajax_info['select_html']['funciones2']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['funciones2']);
          }
          $this->NM_ajax_info['fldList']['funciones2'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-funciones2',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['funciones2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['funciones2']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['funciones2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['funciones2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['funciones2']['labList'] = $aLabel;
          }
   }

          //----- busqueda2
   function ajax_return_values_busqueda2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("busqueda2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->busqueda2);
              $aLookup = array();
              $this->_tmp_lookup_busqueda2 = $this->busqueda2;

$aLookup[] = array(form_ptv_mob_pack_protect_string('referencia_anter') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Referencia")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('codigo_bar') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Código de barras")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('nombre') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Nombre")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('parte_numero') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Parte numero")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = \'#id_art#\')') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Código de barras proveedor")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra=\'#id_art#\' limit 1)') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("Lote")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'referencia_anter';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'codigo_bar';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'nombre';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'parte_numero';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = '(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = \'#id_art#\')';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = '(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra=\'#id_art#\' limit 1)';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['busqueda2']) && !empty($this->NM_ajax_info['select_html']['busqueda2']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['busqueda2']);
          }
          $this->NM_ajax_info['fldList']['busqueda2'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-busqueda2',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['busqueda2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['busqueda2']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['busqueda2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['busqueda2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['busqueda2']['labList'] = $aLabel;
          }
   }

          //----- tipo_imp2
   function ajax_return_values_tipo_imp2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_imp2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_imp2);
              $aLookup = array();
              $this->_tmp_lookup_tipo_imp2 = $this->tipo_imp2;

$aLookup[] = array(form_ptv_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("TICKET POS")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("HOJA PDF")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('3') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("TICKET POS 2")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2'][] = '3';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['tipo_imp2']) && !empty($this->NM_ajax_info['select_html']['tipo_imp2']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tipo_imp2']);
          }
          $this->NM_ajax_info['fldList']['tipo_imp2'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_imp2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_imp2']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_imp2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_imp2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_imp2']['labList'] = $aLabel;
          }
   }

          //----- cuenta_reserva
   function ajax_return_values_cuenta_reserva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cuenta_reserva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cuenta_reserva);
              $aLookup = array();
              $this->_tmp_lookup_cuenta_reserva = $this->cuenta_reserva;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 								FROM relacion_tcuenta_tmovimiento where (movimiento = 16 or movimiento = 2) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'][] = $rs->fields[0];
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
          $sSelComp = "name=\"cuenta_reserva\"";
          if (isset($this->NM_ajax_info['select_html']['cuenta_reserva']) && !empty($this->NM_ajax_info['select_html']['cuenta_reserva']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['cuenta_reserva']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->cuenta_reserva == $sValue)
                  {
                      $this->_tmp_lookup_cuenta_reserva = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['cuenta_reserva'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cuenta_reserva']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cuenta_reserva']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cuenta_reserva']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cuenta_reserva']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cuenta_reserva']['labList'] = $aLabel;
          }
   }

          //----- lista_2
   function ajax_return_values_lista_2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_2);
              $aLookup = array();
              $this->_tmp_lookup_lista_2 = $this->lista_2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array(); 
}
$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string('Seleccionar ...')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'][] = $rs->fields[0];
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
          $sSelComp = "name=\"lista_2\"";
          if (isset($this->NM_ajax_info['select_html']['lista_2']) && !empty($this->NM_ajax_info['select_html']['lista_2']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['lista_2']);
          }
          $sLookup = '';
          if (empty($aLookup))
          {
              $aLookup[] = array('' => '');
          }
          foreach ($aLookup as $aOption)
          {
              foreach ($aOption as $sValue => $sLabel)
              {

                  if ($this->lista_2 == $sValue)
                  {
                      $this->_tmp_lookup_lista_2 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['lista_2'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['lista_2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['lista_2']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['lista_2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['lista_2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['lista_2']['labList'] = $aLabel;
          }
   }

          //----- t_faltante
   function ajax_return_values_t_faltante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("t_faltante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->t_faltante);
              $aLookup = array();
              $this->_tmp_lookup_t_faltante = $this->t_faltante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante)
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
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['t_faltante'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_t_faltante),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['t_faltante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['t_faltante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['t_faltante']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_t_faltante))]) ? $aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_t_faltante))] : "";
          $this->NM_ajax_info['fldList']['t_faltante_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- cc_faltante
   function ajax_return_values_cc_faltante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cc_faltante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cc_faltante);
              $aLookup = array();
              $this->_tmp_lookup_cc_faltante = $this->cc_faltante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cc_faltante), 1, -1) . " ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cc_faltante)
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
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['cc_faltante'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_cc_faltante),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cc_faltante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cc_faltante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cc_faltante']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cc_faltante))]) ? $aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cc_faltante))] : "";
          $this->NM_ajax_info['fldList']['cc_faltante_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- faltante
   function ajax_return_values_faltante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("faltante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->faltante);
              $aLookup = array();
              $this->_tmp_lookup_faltante = $this->faltante;

$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("NO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SI")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_faltante'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_faltante'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['faltante']) && !empty($this->NM_ajax_info['select_html']['faltante']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['faltante']);
          }
          $this->NM_ajax_info['fldList']['faltante'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['faltante']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['faltante']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['faltante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['faltante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['faltante']['labList'] = $aLabel;
          }
   }

          //----- t_sobrante
   function ajax_return_values_t_sobrante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("t_sobrante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->t_sobrante);
              $aLookup = array();
              $this->_tmp_lookup_t_sobrante = $this->t_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante)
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
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['t_sobrante'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_t_sobrante),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['t_sobrante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['t_sobrante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['t_sobrante']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_t_sobrante))]) ? $aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_t_sobrante))] : "";
          $this->NM_ajax_info['fldList']['t_sobrante_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- cc_sobrante
   function ajax_return_values_cc_sobrante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cc_sobrante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cc_sobrante);
              $aLookup = array();
              $this->_tmp_lookup_cc_sobrante = $this->cc_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cc_sobrante), 1, -1) . " ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cc_sobrante)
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
              $aLookup[] = array(form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_ptv_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['cc_sobrante'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_cc_sobrante),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cc_sobrante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cc_sobrante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cc_sobrante']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cc_sobrante))]) ? $aLookup[0][form_ptv_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cc_sobrante))] : "";
          $this->NM_ajax_info['fldList']['cc_sobrante_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- sobrante
   function ajax_return_values_sobrante($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sobrante", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sobrante);
              $aLookup = array();
              $this->_tmp_lookup_sobrante = $this->sobrante;

$aLookup[] = array(form_ptv_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("NO")));
$aLookup[] = array(form_ptv_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_ptv_mob_pack_protect_string("SI")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_sobrante'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_sobrante'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['sobrante']) && !empty($this->NM_ajax_info['select_html']['sobrante']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['sobrante']);
          }
          $this->NM_ajax_info['fldList']['sobrante'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['sobrante']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['sobrante']['valList'][$i] = form_ptv_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['sobrante']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['sobrante']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['sobrante']['labList'] = $aLabel;
          }
   }

          //----- id_ptv
   function ajax_return_values_id_ptv($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_ptv", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_ptv);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_ptv'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("id_ptv", $this->form_encode_input($sTmpValue))),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['upload_dir'][$fieldName][] = $newName;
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
  function nm_proc_onload($bFormat = true)
  {
      if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
      $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_caja_principal = $this->caja_principal;
    $original_cc_faltante = $this->cc_faltante;
    $original_cc_sobrante = $this->cc_sobrante;
    $original_centro_costo = $this->centro_costo;
    $original_faltante = $this->faltante;
    $original_sigla = $this->sigla;
    $original_sobrante = $this->sobrante;
    $original_t_faltante = $this->t_faltante;
    $original_t_sobrante = $this->t_sobrante;
}
  

if($this->faltante  == 1){
	$this->sc_field_readonly("t_faltante", 'off');
	$this->sc_field_readonly("cc_faltante", 'off');
}else{
	$this->sc_field_readonly("t_faltante", 'on');
	$this->sc_field_readonly("cc_faltante", 'on');
}

if($this->sobrante  == 1){
	$this->sc_field_readonly("t_sobrante", 'off');
	$this->sc_field_readonly("cc_sobrante", 'off');
}else{
	$this->sc_field_readonly("t_sobrante", 'on');
	$this->sc_field_readonly("cc_sobrante", 'on');
}



if(!empty($this->sigla )){
	$this->sc_field_readonly("centro_costo", 'on');
	$this->sc_field_readonly("caja_principal", 'on');
}else{
	$this->sc_field_readonly("centro_costo", 'off');
	$this->sc_field_readonly("caja_principal", 'off');
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_caja_principal != $this->caja_principal || (isset($bFlagRead_caja_principal) && $bFlagRead_caja_principal)))
    {
        $this->ajax_return_values_caja_principal(true);
    }
    if (($original_cc_faltante != $this->cc_faltante || (isset($bFlagRead_cc_faltante) && $bFlagRead_cc_faltante)))
    {
        $this->ajax_return_values_cc_faltante(true);
    }
    if (($original_cc_sobrante != $this->cc_sobrante || (isset($bFlagRead_cc_sobrante) && $bFlagRead_cc_sobrante)))
    {
        $this->ajax_return_values_cc_sobrante(true);
    }
    if (($original_centro_costo != $this->centro_costo || (isset($bFlagRead_centro_costo) && $bFlagRead_centro_costo)))
    {
        $this->ajax_return_values_centro_costo(true);
    }
    if (($original_faltante != $this->faltante || (isset($bFlagRead_faltante) && $bFlagRead_faltante)))
    {
        $this->ajax_return_values_faltante(true);
    }
    if (($original_sigla != $this->sigla || (isset($bFlagRead_sigla) && $bFlagRead_sigla)))
    {
        $this->ajax_return_values_sigla(true);
    }
    if (($original_sobrante != $this->sobrante || (isset($bFlagRead_sobrante) && $bFlagRead_sobrante)))
    {
        $this->ajax_return_values_sobrante(true);
    }
    if (($original_t_faltante != $this->t_faltante || (isset($bFlagRead_t_faltante) && $bFlagRead_t_faltante)))
    {
        $this->ajax_return_values_t_faltante(true);
    }
    if (($original_t_sobrante != $this->t_sobrante || (isset($bFlagRead_t_sobrante) && $bFlagRead_t_sobrante)))
    {
        $this->ajax_return_values_t_sobrante(true);
    }
}
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off'; 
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
    function handleDbErrorMessage(&$dbErrorMessage, $dbErrorCode)
    {
        if (1267 == $dbErrorCode) {
            $dbErrorMessage = $this->Ini->Nm_lang['lang_errm_db_invalid_collation'];
        }
    }


   function nm_acessa_banco() 
   { 
      global  $nm_form_submit, $teste_validade, $sc_where;
 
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
          $this->NM_gera_log_old();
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
      $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_caja_principal = $this->caja_principal;
    $original_cajero = $this->cajero;
    $original_cc_faltante = $this->cc_faltante;
    $original_cc_sobrante = $this->cc_sobrante;
    $original_centro_costo = $this->centro_costo;
    $original_faltante = $this->faltante;
    $original_id_caja_ptv = $this->id_caja_ptv;
    $original_sigla = $this->sigla;
    $original_sobrante = $this->sobrante;
    $original_t_faltante = $this->t_faltante;
    $original_t_sobrante = $this->t_sobrante;
    $original_tipo_cuenta = $this->tipo_cuenta;
    $original_tipo_cuenta2 = $this->tipo_cuenta2;
}
if (!isset($this->sc_temp_new_mod_emp)) {$this->sc_temp_new_mod_emp = (isset($_SESSION['new_mod_emp'])) ? $_SESSION['new_mod_emp'] : "";}
  $_SESSION['scriptcase']['form_ptv_mob']['contr_erro']='off';

$moduloexpres= strpos($this->sc_temp_new_mod_emp,'9');
if($moduloexpres === false){
	
}else{
	if($this->tipo_cuenta ==0 or $this->tipo_cuenta2 ==0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "TIPO CUENTA POR DEFECTO OBLIGATORIO";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "TIPO CUENTA POR DEFECTO OBLIGATORIO";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}

$this->estado   = 1;
$this->bandera  = 1;

 
      $nm_select = "SELECT sigla FROM ptv WHERE sigla='$this->sigla'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sigla_existe = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->sigla_existe[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->sigla_existe = false;
          $this->sigla_existe_erro = $this->Db->ErrorMsg();
      } 
;
if(!empty($this->sigla_existe )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede crear la caja con el código: $this->sigla . Ya existe una caja con este código asignado";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede crear la caja con el código: $this->sigla . Ya existe una caja con este código asignado";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

 
      $nm_select = "SELECT count(*) from ptv WHERE (cajero = ".$this->cajero ." and centro_costo=$this->centro_costo )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ptv = array();
     if ($this->cajero != "" && $this->centro_costo != "")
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
                      $this->ds_ptv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ptv = false;
          $this->ds_ptv_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty($this->ds_ptv ) and $this->cajero  > 0){
	if($this->ds_ptv[0][0] > 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No se puede crear la caja porque el cajero ya tiene una asignada";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No se puede crear la caja porque el cajero ya tiene una asignada";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}

if($this->id_caja_ptv  > 0 and $this->caja_principal  != ''){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "hay caja asignada no puede tener caja principal";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "hay caja asignada no puede tener caja principal";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

if($this->id_caja_ptv  == 0 and $this->caja_principal  == ''){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "debe asignar cajero principal";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "debe asignar cajero principal";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
if($this->faltante  == 1){
	if(empty($this->t_faltante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Tercero Faltante Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Tercero Faltante Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	if(empty($this->cc_faltante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Cuenta Contable Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Cuenta Contable Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}

if($this->sobrante  == 1){
	if(empty($this->t_sobrante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Tercero Sobrante Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Tercero Sobrante Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	if(empty($this->cc_sobrante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Cuenta Contable Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Cuenta Contable Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}
if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_caja_principal != $this->caja_principal || (isset($bFlagRead_caja_principal) && $bFlagRead_caja_principal)))
    {
        $this->ajax_return_values_caja_principal(true);
    }
    if (($original_cajero != $this->cajero || (isset($bFlagRead_cajero) && $bFlagRead_cajero)))
    {
        $this->ajax_return_values_cajero(true);
    }
    if (($original_cc_faltante != $this->cc_faltante || (isset($bFlagRead_cc_faltante) && $bFlagRead_cc_faltante)))
    {
        $this->ajax_return_values_cc_faltante(true);
    }
    if (($original_cc_sobrante != $this->cc_sobrante || (isset($bFlagRead_cc_sobrante) && $bFlagRead_cc_sobrante)))
    {
        $this->ajax_return_values_cc_sobrante(true);
    }
    if (($original_centro_costo != $this->centro_costo || (isset($bFlagRead_centro_costo) && $bFlagRead_centro_costo)))
    {
        $this->ajax_return_values_centro_costo(true);
    }
    if (($original_faltante != $this->faltante || (isset($bFlagRead_faltante) && $bFlagRead_faltante)))
    {
        $this->ajax_return_values_faltante(true);
    }
    if (($original_id_caja_ptv != $this->id_caja_ptv || (isset($bFlagRead_id_caja_ptv) && $bFlagRead_id_caja_ptv)))
    {
        $this->ajax_return_values_id_caja_ptv(true);
    }
    if (($original_sigla != $this->sigla || (isset($bFlagRead_sigla) && $bFlagRead_sigla)))
    {
        $this->ajax_return_values_sigla(true);
    }
    if (($original_sobrante != $this->sobrante || (isset($bFlagRead_sobrante) && $bFlagRead_sobrante)))
    {
        $this->ajax_return_values_sobrante(true);
    }
    if (($original_t_faltante != $this->t_faltante || (isset($bFlagRead_t_faltante) && $bFlagRead_t_faltante)))
    {
        $this->ajax_return_values_t_faltante(true);
    }
    if (($original_t_sobrante != $this->t_sobrante || (isset($bFlagRead_t_sobrante) && $bFlagRead_t_sobrante)))
    {
        $this->ajax_return_values_t_sobrante(true);
    }
    if (($original_tipo_cuenta != $this->tipo_cuenta || (isset($bFlagRead_tipo_cuenta) && $bFlagRead_tipo_cuenta)))
    {
        $this->ajax_return_values_tipo_cuenta(true);
    }
    if (($original_tipo_cuenta2 != $this->tipo_cuenta2 || (isset($bFlagRead_tipo_cuenta2) && $bFlagRead_tipo_cuenta2)))
    {
        $this->ajax_return_values_tipo_cuenta2(true);
    }
}
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_caja_principal = $this->caja_principal;
    $original_cc_faltante = $this->cc_faltante;
    $original_cc_sobrante = $this->cc_sobrante;
    $original_faltante = $this->faltante;
    $original_id_caja_ptv = $this->id_caja_ptv;
    $original_resolucion_dian = $this->resolucion_dian;
    $original_resolucion_dian2 = $this->resolucion_dian2;
    $original_sobrante = $this->sobrante;
    $original_t_faltante = $this->t_faltante;
    $original_t_sobrante = $this->t_sobrante;
    $original_tipo_cuenta = $this->tipo_cuenta;
    $original_tipo_cuenta2 = $this->tipo_cuenta2;
}
if (!isset($this->sc_temp_new_mod_emp)) {$this->sc_temp_new_mod_emp = (isset($_SESSION['new_mod_emp'])) ? $_SESSION['new_mod_emp'] : "";}
  $_SESSION['scriptcase']['form_ptv_mob']['contr_erro']='off';




$moduloexpres= strpos($this->sc_temp_new_mod_emp,'9');
if($moduloexpres === false){
}else{
	if($this->tipo_cuenta ==0 and $this->resolucion_dian  >0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "TIPO CUENTA VTA. CONTADO POR DEFECTO OBLIGATORIO";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "TIPO CUENTA VTA. CONTADO POR DEFECTO OBLIGATORIO";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	
	if($this->tipo_cuenta2 ==0 and $this->resolucion_dian2  >0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "TIPO CUENTA VTA. CREDITO POR DEFECTO OBLIGATORIO";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "TIPO CUENTA VTA. CREDITO POR DEFECTO OBLIGATORIO";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}

if($this->id_caja_ptv  > 0 and $this->caja_principal  != ''){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "hay caja asignada no puede tener caja principal";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "hay caja asignada no puede tener caja principal";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

if($this->faltante  == 1){
	if(empty($this->t_faltante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Tercero Faltante Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Tercero Faltante Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	if(empty($this->cc_faltante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Cuenta Contable Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Cuenta Contable Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}

if($this->sobrante  == 1){
	if(empty($this->t_sobrante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Tercero Sobrante Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Tercero Sobrante Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	if(empty($this->cc_sobrante )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Campo Cuenta Contable Obligatorio";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Campo Cuenta Contable Obligatorio";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
}
if (isset($this->sc_temp_new_mod_emp)) { $_SESSION['new_mod_emp'] = $this->sc_temp_new_mod_emp;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_caja_principal != $this->caja_principal || (isset($bFlagRead_caja_principal) && $bFlagRead_caja_principal)))
    {
        $this->ajax_return_values_caja_principal(true);
    }
    if (($original_cc_faltante != $this->cc_faltante || (isset($bFlagRead_cc_faltante) && $bFlagRead_cc_faltante)))
    {
        $this->ajax_return_values_cc_faltante(true);
    }
    if (($original_cc_sobrante != $this->cc_sobrante || (isset($bFlagRead_cc_sobrante) && $bFlagRead_cc_sobrante)))
    {
        $this->ajax_return_values_cc_sobrante(true);
    }
    if (($original_faltante != $this->faltante || (isset($bFlagRead_faltante) && $bFlagRead_faltante)))
    {
        $this->ajax_return_values_faltante(true);
    }
    if (($original_id_caja_ptv != $this->id_caja_ptv || (isset($bFlagRead_id_caja_ptv) && $bFlagRead_id_caja_ptv)))
    {
        $this->ajax_return_values_id_caja_ptv(true);
    }
    if (($original_resolucion_dian != $this->resolucion_dian || (isset($bFlagRead_resolucion_dian) && $bFlagRead_resolucion_dian)))
    {
        $this->ajax_return_values_resolucion_dian(true);
    }
    if (($original_resolucion_dian2 != $this->resolucion_dian2 || (isset($bFlagRead_resolucion_dian2) && $bFlagRead_resolucion_dian2)))
    {
        $this->ajax_return_values_resolucion_dian2(true);
    }
    if (($original_sobrante != $this->sobrante || (isset($bFlagRead_sobrante) && $bFlagRead_sobrante)))
    {
        $this->ajax_return_values_sobrante(true);
    }
    if (($original_t_faltante != $this->t_faltante || (isset($bFlagRead_t_faltante) && $bFlagRead_t_faltante)))
    {
        $this->ajax_return_values_t_faltante(true);
    }
    if (($original_t_sobrante != $this->t_sobrante || (isset($bFlagRead_t_sobrante) && $bFlagRead_t_sobrante)))
    {
        $this->ajax_return_values_t_sobrante(true);
    }
    if (($original_tipo_cuenta != $this->tipo_cuenta || (isset($bFlagRead_tipo_cuenta) && $bFlagRead_tipo_cuenta)))
    {
        $this->ajax_return_values_tipo_cuenta(true);
    }
    if (($original_tipo_cuenta2 != $this->tipo_cuenta2 || (isset($bFlagRead_tipo_cuenta2) && $bFlagRead_tipo_cuenta2)))
    {
        $this->ajax_return_values_tipo_cuenta2(true);
    }
}
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_caja_ptv = $this->id_caja_ptv;
}
   
      $nm_select = "Select * from caja_ptv where id = $this->id_caja_ptv   limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datx = array();
     if ($this->id_caja_ptv != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->datx[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datx = false;
          $this->datx_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if(!empty($this->datx )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "CONFIGURACION DE CAJA FISICA NO SE PUEDE ELIMINAR";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "CONFIGURACION DE CAJA FISICA NO SE PUEDE ELIMINAR";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_caja_ptv != $this->id_caja_ptv || (isset($bFlagRead_id_caja_ptv) && $bFlagRead_id_caja_ptv)))
    {
        $this->ajax_return_values_id_caja_ptv(true);
    }
}
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
          $this->Campos_Mens_erro = ""; 
          $this->nmgp_opc_ant = $this->nmgp_opcao ; 
          if ($this->nmgp_opcao == "incluir") 
          { 
              $GLOBALS["erro_incl"] = 1; 
          }
          else
          { 
              $this->sc_evento = ""; 
          }
          if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "excluir") 
          {
              $this->nmgp_opcao = "nada"; 
          } 
          $this->NM_rollback_db(); 
          $this->Campos_Mens_erro = ""; 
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
      $NM_val_form['sigla'] = $this->sigla;
      $NM_val_form['cajero'] = $this->cajero;
      $NM_val_form['centro_costo'] = $this->centro_costo;
      $NM_val_form['cola'] = $this->cola;
      $NM_val_form['serialact'] = $this->serialact;
      $NM_val_form['anular_factu_ante'] = $this->anular_factu_ante;
      $NM_val_form['cta_contable'] = $this->cta_contable;
      $NM_val_form['caja_principal'] = $this->caja_principal;
      $NM_val_form['id_caja_ptv'] = $this->id_caja_ptv;
      $NM_val_form['tipo_cuenta'] = $this->tipo_cuenta;
      $NM_val_form['resolucion_dian'] = $this->resolucion_dian;
      $NM_val_form['tipo_cuenta2'] = $this->tipo_cuenta2;
      $NM_val_form['resolucion_dian2'] = $this->resolucion_dian2;
      $NM_val_form['funciones'] = $this->funciones;
      $NM_val_form['busqueda'] = $this->busqueda;
      $NM_val_form['tipo_imp'] = $this->tipo_imp;
      $NM_val_form['cliente'] = $this->cliente;
      $NM_val_form['lista_1'] = $this->lista_1;
      $NM_val_form['funciones2'] = $this->funciones2;
      $NM_val_form['busqueda2'] = $this->busqueda2;
      $NM_val_form['tipo_imp2'] = $this->tipo_imp2;
      $NM_val_form['cuenta_reserva'] = $this->cuenta_reserva;
      $NM_val_form['lista_2'] = $this->lista_2;
      $NM_val_form['t_faltante'] = $this->t_faltante;
      $NM_val_form['cc_faltante'] = $this->cc_faltante;
      $NM_val_form['faltante'] = $this->faltante;
      $NM_val_form['t_sobrante'] = $this->t_sobrante;
      $NM_val_form['cc_sobrante'] = $this->cc_sobrante;
      $NM_val_form['sobrante'] = $this->sobrante;
      $NM_val_form['id_ptv'] = $this->id_ptv;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['bandera'] = $this->bandera;
      $NM_val_form['tipo_venta'] = $this->tipo_venta;
      $NM_val_form['tipo_venta_ptv'] = $this->tipo_venta_ptv;
      if ($this->id_ptv === "" || is_null($this->id_ptv))  
      { 
          $this->id_ptv = 0;
      } 
      if ($this->estado === "" || is_null($this->estado))  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->cajero === "" || is_null($this->cajero))  
      { 
          $this->cajero = 0;
          $this->sc_force_zero[] = 'cajero';
      } 
      if ($this->tipo_imp === "" || is_null($this->tipo_imp))  
      { 
          $this->tipo_imp = 0;
          $this->sc_force_zero[] = 'tipo_imp';
      } 
      if ($this->tipo_cuenta === "" || is_null($this->tipo_cuenta))  
      { 
          $this->tipo_cuenta = 0;
          $this->sc_force_zero[] = 'tipo_cuenta';
      } 
      if ($this->centro_costo === "" || is_null($this->centro_costo))  
      { 
          $this->centro_costo = 0;
          $this->sc_force_zero[] = 'centro_costo';
      } 
      if ($this->bandera === "" || is_null($this->bandera))  
      { 
          $this->bandera = 0;
          $this->sc_force_zero[] = 'bandera';
      } 
      if ($this->tipo_venta === "" || is_null($this->tipo_venta))  
      { 
          $this->tipo_venta = 0;
          $this->sc_force_zero[] = 'tipo_venta';
      } 
      if ($this->resolucion_dian === "" || is_null($this->resolucion_dian))  
      { 
          $this->resolucion_dian = 0;
          $this->sc_force_zero[] = 'resolucion_dian';
      } 
      if ($this->tipo_venta_ptv === "" || is_null($this->tipo_venta_ptv))  
      { 
          $this->tipo_venta_ptv = 0;
          $this->sc_force_zero[] = 'tipo_venta_ptv';
      } 
      if ($this->t_sobrante === "" || is_null($this->t_sobrante))  
      { 
          $this->t_sobrante = 0;
          $this->sc_force_zero[] = 't_sobrante';
      } 
      if ($this->cc_sobrante === "" || is_null($this->cc_sobrante))  
      { 
          $this->cc_sobrante = 0;
          $this->sc_force_zero[] = 'cc_sobrante';
      } 
      if ($this->cc_faltante === "" || is_null($this->cc_faltante))  
      { 
          $this->cc_faltante = 0;
          $this->sc_force_zero[] = 'cc_faltante';
      } 
      if ($this->faltante === "" || is_null($this->faltante))  
      { 
          $this->faltante = 0;
          $this->sc_force_zero[] = 'faltante';
      } 
      if ($this->sobrante === "" || is_null($this->sobrante))  
      { 
          $this->sobrante = 0;
          $this->sc_force_zero[] = 'sobrante';
      } 
      if ($this->t_faltante === "" || is_null($this->t_faltante))  
      { 
          $this->t_faltante = 0;
          $this->sc_force_zero[] = 't_faltante';
      } 
      if ($this->cola === "" || is_null($this->cola))  
      { 
          $this->cola = 0;
          $this->sc_force_zero[] = 'cola';
      } 
      if ($this->tipo_cuenta2 === "" || is_null($this->tipo_cuenta2))  
      { 
          $this->tipo_cuenta2 = 0;
          $this->sc_force_zero[] = 'tipo_cuenta2';
      } 
      if ($this->resolucion_dian2 === "" || is_null($this->resolucion_dian2))  
      { 
          $this->resolucion_dian2 = 0;
          $this->sc_force_zero[] = 'resolucion_dian2';
      } 
      if ($this->tipo_imp2 === "" || is_null($this->tipo_imp2))  
      { 
          $this->tipo_imp2 = 0;
          $this->sc_force_zero[] = 'tipo_imp2';
      } 
      if ($this->cuenta_reserva === "" || is_null($this->cuenta_reserva))  
      { 
          $this->cuenta_reserva = 0;
          $this->sc_force_zero[] = 'cuenta_reserva';
      } 
      if ($this->anular_factu_ante === "" || is_null($this->anular_factu_ante))  
      { 
          $this->anular_factu_ante = 0;
          $this->sc_force_zero[] = 'anular_factu_ante';
      } 
      if ($this->lista_1 === "" || is_null($this->lista_1))  
      { 
          $this->lista_1 = 0;
          $this->sc_force_zero[] = 'lista_1';
      } 
      if ($this->lista_2 === "" || is_null($this->lista_2))  
      { 
          $this->lista_2 = 0;
          $this->sc_force_zero[] = 'lista_2';
      } 
      if ($this->cta_contable === "" || is_null($this->cta_contable))  
      { 
          $this->cta_contable = 0;
          $this->sc_force_zero[] = 'cta_contable';
      } 
      if ($this->id_caja_ptv === "" || is_null($this->id_caja_ptv))  
      { 
          $this->id_caja_ptv = 0;
          $this->sc_force_zero[] = 'id_caja_ptv';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->sigla_before_qstr = $this->sigla;
          $this->sigla = substr($this->Db->qstr($this->sigla), 1, -1); 
          if ($this->sigla == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->sigla = "null"; 
              $NM_val_null[] = "sigla";
          } 
          $this->busqueda_before_qstr = $this->busqueda;
          $this->busqueda = substr($this->Db->qstr($this->busqueda), 1, -1); 
          if ($this->busqueda == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->busqueda = "null"; 
              $NM_val_null[] = "busqueda";
          } 
          $this->funciones_before_qstr = $this->funciones;
          $this->funciones = substr($this->Db->qstr($this->funciones), 1, -1); 
          if ($this->funciones == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->funciones = "null"; 
              $NM_val_null[] = "funciones";
          } 
          $this->funciones2_before_qstr = $this->funciones2;
          $this->funciones2 = substr($this->Db->qstr($this->funciones2), 1, -1); 
          if ($this->funciones2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->funciones2 = "null"; 
              $NM_val_null[] = "funciones2";
          } 
          $this->busqueda2_before_qstr = $this->busqueda2;
          $this->busqueda2 = substr($this->Db->qstr($this->busqueda2), 1, -1); 
          if ($this->busqueda2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->busqueda2 = "null"; 
              $NM_val_null[] = "busqueda2";
          } 
          $this->serialact_before_qstr = $this->serialact;
          $this->serialact = substr($this->Db->qstr($this->serialact), 1, -1); 
          if ($this->serialact == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->serialact = "null"; 
              $NM_val_null[] = "serialact";
          } 
          $this->cliente_before_qstr = $this->cliente;
          $this->cliente = substr($this->Db->qstr($this->cliente), 1, -1); 
          if ($this->cliente == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cliente = "null"; 
              $NM_val_null[] = "cliente";
          } 
          $this->caja_principal_before_qstr = $this->caja_principal;
          $this->caja_principal = substr($this->Db->qstr($this->caja_principal), 1, -1); 
          if ($this->caja_principal == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->caja_principal = "null"; 
              $NM_val_null[] = "caja_principal";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_ptv_mob_pack_ajax_response();
              }
              exit; 
          }  
          $bUpdateOk = true;
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_nfnd']); 
              $this->nmgp_opcao = "nada"; 
              $bUpdateOk = false;
              $this->sc_evento = 'update';
          } 
          $aUpdateOk = array();
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where (sigla = '" . $this->sigla . "') AND (id_ptv <> $this->id_ptv)";
              $Cmd_Unique = str_replace("'null'", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace("#null#", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $Cmd_Unique) ; 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $Cmd_Unique;
              $rsUni = $this->Db->Execute($Cmd_Unique);
              if (false === $rsUni)
              {
                  $dbErrorMessage = $this->Db->ErrorMsg();
                  $dbErrorCode = $this->Db->ErrorNo();
                  $this->handleDbErrorMessage($dbErrorMessage, $dbErrorCode);
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_updt'], $dbErrorMessage, true);
                  if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler']) {
                      $this->sc_erro_update = $dbErrorMessage;
                      $this->NM_rollback_db();
                      if ($this->NM_ajax_flag) {
                          form_ptv_mob_pack_ajax_response();
                      }
                      exit;
                  }
              }
              elseif (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_ukey'] . " Caja"); 
                  $this->nmgp_opcao = "nada"; 
                  $aUpdateOk[] = 'sigla';
                  $rsUni->Close();
              }
              else
              {
                  $rsUni->Close();
              }
          $bUpdateOk = $bUpdateOk && empty($aUpdateOk);
          if ($bUpdateOk)
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "sigla = '$this->sigla', cajero = $this->cajero, busqueda = '$this->busqueda', funciones = '$this->funciones', tipo_imp = $this->tipo_imp, tipo_cuenta = $this->tipo_cuenta, centro_costo = $this->centro_costo, resolucion_dian = $this->resolucion_dian, t_sobrante = $this->t_sobrante, cc_sobrante = $this->cc_sobrante, cc_faltante = $this->cc_faltante, faltante = $this->faltante, sobrante = $this->sobrante, t_faltante = $this->t_faltante, cola = $this->cola, funciones2 = '$this->funciones2', busqueda2 = '$this->busqueda2', tipo_cuenta2 = $this->tipo_cuenta2, resolucion_dian2 = $this->resolucion_dian2, serialact = '$this->serialact', tipo_imp2 = $this->tipo_imp2, cliente = '$this->cliente', cuenta_reserva = $this->cuenta_reserva, anular_factu_ante = $this->anular_factu_ante, caja_principal = '$this->caja_principal', lista_1 = $this->lista_1, lista_2 = $this->lista_2, cta_contable = $this->cta_contable"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "sigla = '$this->sigla', cajero = $this->cajero, busqueda = '$this->busqueda', funciones = '$this->funciones', tipo_imp = $this->tipo_imp, tipo_cuenta = $this->tipo_cuenta, centro_costo = $this->centro_costo, resolucion_dian = $this->resolucion_dian, t_sobrante = $this->t_sobrante, cc_sobrante = $this->cc_sobrante, cc_faltante = $this->cc_faltante, faltante = $this->faltante, sobrante = $this->sobrante, t_faltante = $this->t_faltante, cola = $this->cola, funciones2 = '$this->funciones2', busqueda2 = '$this->busqueda2', tipo_cuenta2 = $this->tipo_cuenta2, resolucion_dian2 = $this->resolucion_dian2, serialact = '$this->serialact', tipo_imp2 = $this->tipo_imp2, cliente = '$this->cliente', cuenta_reserva = $this->cuenta_reserva, anular_factu_ante = $this->anular_factu_ante, caja_principal = '$this->caja_principal', lista_1 = $this->lista_1, lista_2 = $this->lista_2, cta_contable = $this->cta_contable"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "sigla = '$this->sigla', cajero = $this->cajero, busqueda = '$this->busqueda', funciones = '$this->funciones', tipo_imp = $this->tipo_imp, tipo_cuenta = $this->tipo_cuenta, centro_costo = $this->centro_costo, resolucion_dian = $this->resolucion_dian, t_sobrante = $this->t_sobrante, cc_sobrante = $this->cc_sobrante, cc_faltante = $this->cc_faltante, faltante = $this->faltante, sobrante = $this->sobrante, t_faltante = $this->t_faltante, cola = $this->cola, funciones2 = '$this->funciones2', busqueda2 = '$this->busqueda2', tipo_cuenta2 = $this->tipo_cuenta2, resolucion_dian2 = $this->resolucion_dian2, serialact = '$this->serialact', tipo_imp2 = $this->tipo_imp2, cliente = '$this->cliente', cuenta_reserva = $this->cuenta_reserva, anular_factu_ante = $this->anular_factu_ante, caja_principal = '$this->caja_principal', lista_1 = $this->lista_1, lista_2 = $this->lista_2, cta_contable = $this->cta_contable"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "sigla = '$this->sigla', cajero = $this->cajero, busqueda = '$this->busqueda', funciones = '$this->funciones', tipo_imp = $this->tipo_imp, tipo_cuenta = $this->tipo_cuenta, centro_costo = $this->centro_costo, resolucion_dian = $this->resolucion_dian, t_sobrante = $this->t_sobrante, cc_sobrante = $this->cc_sobrante, cc_faltante = $this->cc_faltante, faltante = $this->faltante, sobrante = $this->sobrante, t_faltante = $this->t_faltante, cola = $this->cola, funciones2 = '$this->funciones2', busqueda2 = '$this->busqueda2', tipo_cuenta2 = $this->tipo_cuenta2, resolucion_dian2 = $this->resolucion_dian2, serialact = '$this->serialact', tipo_imp2 = $this->tipo_imp2, cliente = '$this->cliente', cuenta_reserva = $this->cuenta_reserva, anular_factu_ante = $this->anular_factu_ante, caja_principal = '$this->caja_principal', lista_1 = $this->lista_1, lista_2 = $this->lista_2, cta_contable = $this->cta_contable"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "sigla = '$this->sigla', cajero = $this->cajero, busqueda = '$this->busqueda', funciones = '$this->funciones', tipo_imp = $this->tipo_imp, tipo_cuenta = $this->tipo_cuenta, centro_costo = $this->centro_costo, resolucion_dian = $this->resolucion_dian, t_sobrante = $this->t_sobrante, cc_sobrante = $this->cc_sobrante, cc_faltante = $this->cc_faltante, faltante = $this->faltante, sobrante = $this->sobrante, t_faltante = $this->t_faltante, cola = $this->cola, funciones2 = '$this->funciones2', busqueda2 = '$this->busqueda2', tipo_cuenta2 = $this->tipo_cuenta2, resolucion_dian2 = $this->resolucion_dian2, serialact = '$this->serialact', tipo_imp2 = $this->tipo_imp2, cliente = '$this->cliente', cuenta_reserva = $this->cuenta_reserva, anular_factu_ante = $this->anular_factu_ante, caja_principal = '$this->caja_principal', lista_1 = $this->lista_1, lista_2 = $this->lista_2, cta_contable = $this->cta_contable"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "sigla = '$this->sigla', cajero = $this->cajero, busqueda = '$this->busqueda', funciones = '$this->funciones', tipo_imp = $this->tipo_imp, tipo_cuenta = $this->tipo_cuenta, centro_costo = $this->centro_costo, resolucion_dian = $this->resolucion_dian, t_sobrante = $this->t_sobrante, cc_sobrante = $this->cc_sobrante, cc_faltante = $this->cc_faltante, faltante = $this->faltante, sobrante = $this->sobrante, t_faltante = $this->t_faltante, cola = $this->cola, funciones2 = '$this->funciones2', busqueda2 = '$this->busqueda2', tipo_cuenta2 = $this->tipo_cuenta2, resolucion_dian2 = $this->resolucion_dian2, serialact = '$this->serialact', tipo_imp2 = $this->tipo_imp2, cliente = '$this->cliente', cuenta_reserva = $this->cuenta_reserva, anular_factu_ante = $this->anular_factu_ante, caja_principal = '$this->caja_principal', lista_1 = $this->lista_1, lista_2 = $this->lista_2, cta_contable = $this->cta_contable"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "sigla = '$this->sigla', cajero = $this->cajero, busqueda = '$this->busqueda', funciones = '$this->funciones', tipo_imp = $this->tipo_imp, tipo_cuenta = $this->tipo_cuenta, centro_costo = $this->centro_costo, resolucion_dian = $this->resolucion_dian, t_sobrante = $this->t_sobrante, cc_sobrante = $this->cc_sobrante, cc_faltante = $this->cc_faltante, faltante = $this->faltante, sobrante = $this->sobrante, t_faltante = $this->t_faltante, cola = $this->cola, funciones2 = '$this->funciones2', busqueda2 = '$this->busqueda2', tipo_cuenta2 = $this->tipo_cuenta2, resolucion_dian2 = $this->resolucion_dian2, serialact = '$this->serialact', tipo_imp2 = $this->tipo_imp2, cliente = '$this->cliente', cuenta_reserva = $this->cuenta_reserva, anular_factu_ante = $this->anular_factu_ante, caja_principal = '$this->caja_principal', lista_1 = $this->lista_1, lista_2 = $this->lista_2, cta_contable = $this->cta_contable"; 
              } 
              if (isset($NM_val_form['estado']) && $NM_val_form['estado'] != $this->nmgp_dados_select['estado']) 
              { 
                  $SC_fields_update[] = "estado = $this->estado"; 
              } 
              if (isset($NM_val_form['bandera']) && $NM_val_form['bandera'] != $this->nmgp_dados_select['bandera']) 
              { 
                  $SC_fields_update[] = "bandera = $this->bandera"; 
              } 
              if (isset($NM_val_form['tipo_venta']) && $NM_val_form['tipo_venta'] != $this->nmgp_dados_select['tipo_venta']) 
              { 
                  $SC_fields_update[] = "tipo_venta = $this->tipo_venta"; 
              } 
              if (isset($NM_val_form['tipo_venta_ptv']) && $NM_val_form['tipo_venta_ptv'] != $this->nmgp_dados_select['tipo_venta_ptv']) 
              { 
                  $SC_fields_update[] = "tipo_venta_ptv = $this->tipo_venta_ptv"; 
              } 
              if (isset($NM_val_form['id_caja_ptv']) && $NM_val_form['id_caja_ptv'] != $this->nmgp_dados_select['id_caja_ptv']) 
              { 
                  $SC_fields_update[] = "id_caja_ptv = $this->id_caja_ptv"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_ptv = $this->id_ptv ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_ptv = $this->id_ptv ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_ptv = $this->id_ptv ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_ptv = $this->id_ptv ";  
              }  
              else  
              {
                  $comando .= " WHERE id_ptv = $this->id_ptv ";  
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
                                  form_ptv_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->sigla = $this->sigla_before_qstr;
              $this->busqueda = $this->busqueda_before_qstr;
              $this->funciones = $this->funciones_before_qstr;
              $this->funciones2 = $this->funciones2_before_qstr;
              $this->busqueda2 = $this->busqueda2_before_qstr;
              $this->serialact = $this->serialact_before_qstr;
              $this->cliente = $this->cliente_before_qstr;
              $this->caja_principal = $this->caja_principal_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['id_ptv'])) { $this->id_ptv = $NM_val_form['id_ptv']; }
              elseif (isset($this->id_ptv)) { $this->nm_limpa_alfa($this->id_ptv); }
              if     (isset($NM_val_form) && isset($NM_val_form['sigla'])) { $this->sigla = $NM_val_form['sigla']; }
              elseif (isset($this->sigla)) { $this->nm_limpa_alfa($this->sigla); }
              if     (isset($NM_val_form) && isset($NM_val_form['cajero'])) { $this->cajero = $NM_val_form['cajero']; }
              elseif (isset($this->cajero)) { $this->nm_limpa_alfa($this->cajero); }
              if     (isset($NM_val_form) && isset($NM_val_form['busqueda'])) { $this->busqueda = $NM_val_form['busqueda']; }
              elseif (isset($this->busqueda)) { $this->nm_limpa_alfa($this->busqueda); }
              if     (isset($NM_val_form) && isset($NM_val_form['funciones'])) { $this->funciones = $NM_val_form['funciones']; }
              elseif (isset($this->funciones)) { $this->nm_limpa_alfa($this->funciones); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_imp'])) { $this->tipo_imp = $NM_val_form['tipo_imp']; }
              elseif (isset($this->tipo_imp)) { $this->nm_limpa_alfa($this->tipo_imp); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_cuenta'])) { $this->tipo_cuenta = $NM_val_form['tipo_cuenta']; }
              elseif (isset($this->tipo_cuenta)) { $this->nm_limpa_alfa($this->tipo_cuenta); }
              if     (isset($NM_val_form) && isset($NM_val_form['centro_costo'])) { $this->centro_costo = $NM_val_form['centro_costo']; }
              elseif (isset($this->centro_costo)) { $this->nm_limpa_alfa($this->centro_costo); }
              if     (isset($NM_val_form) && isset($NM_val_form['resolucion_dian'])) { $this->resolucion_dian = $NM_val_form['resolucion_dian']; }
              elseif (isset($this->resolucion_dian)) { $this->nm_limpa_alfa($this->resolucion_dian); }
              if     (isset($NM_val_form) && isset($NM_val_form['t_sobrante'])) { $this->t_sobrante = $NM_val_form['t_sobrante']; }
              elseif (isset($this->t_sobrante)) { $this->nm_limpa_alfa($this->t_sobrante); }
              if     (isset($NM_val_form) && isset($NM_val_form['cc_sobrante'])) { $this->cc_sobrante = $NM_val_form['cc_sobrante']; }
              elseif (isset($this->cc_sobrante)) { $this->nm_limpa_alfa($this->cc_sobrante); }
              if     (isset($NM_val_form) && isset($NM_val_form['cc_faltante'])) { $this->cc_faltante = $NM_val_form['cc_faltante']; }
              elseif (isset($this->cc_faltante)) { $this->nm_limpa_alfa($this->cc_faltante); }
              if     (isset($NM_val_form) && isset($NM_val_form['faltante'])) { $this->faltante = $NM_val_form['faltante']; }
              elseif (isset($this->faltante)) { $this->nm_limpa_alfa($this->faltante); }
              if     (isset($NM_val_form) && isset($NM_val_form['sobrante'])) { $this->sobrante = $NM_val_form['sobrante']; }
              elseif (isset($this->sobrante)) { $this->nm_limpa_alfa($this->sobrante); }
              if     (isset($NM_val_form) && isset($NM_val_form['t_faltante'])) { $this->t_faltante = $NM_val_form['t_faltante']; }
              elseif (isset($this->t_faltante)) { $this->nm_limpa_alfa($this->t_faltante); }
              if     (isset($NM_val_form) && isset($NM_val_form['cola'])) { $this->cola = $NM_val_form['cola']; }
              elseif (isset($this->cola)) { $this->nm_limpa_alfa($this->cola); }
              if     (isset($NM_val_form) && isset($NM_val_form['funciones2'])) { $this->funciones2 = $NM_val_form['funciones2']; }
              elseif (isset($this->funciones2)) { $this->nm_limpa_alfa($this->funciones2); }
              if     (isset($NM_val_form) && isset($NM_val_form['busqueda2'])) { $this->busqueda2 = $NM_val_form['busqueda2']; }
              elseif (isset($this->busqueda2)) { $this->nm_limpa_alfa($this->busqueda2); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_cuenta2'])) { $this->tipo_cuenta2 = $NM_val_form['tipo_cuenta2']; }
              elseif (isset($this->tipo_cuenta2)) { $this->nm_limpa_alfa($this->tipo_cuenta2); }
              if     (isset($NM_val_form) && isset($NM_val_form['resolucion_dian2'])) { $this->resolucion_dian2 = $NM_val_form['resolucion_dian2']; }
              elseif (isset($this->resolucion_dian2)) { $this->nm_limpa_alfa($this->resolucion_dian2); }
              if     (isset($NM_val_form) && isset($NM_val_form['serialact'])) { $this->serialact = $NM_val_form['serialact']; }
              elseif (isset($this->serialact)) { $this->nm_limpa_alfa($this->serialact); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_imp2'])) { $this->tipo_imp2 = $NM_val_form['tipo_imp2']; }
              elseif (isset($this->tipo_imp2)) { $this->nm_limpa_alfa($this->tipo_imp2); }
              if     (isset($NM_val_form) && isset($NM_val_form['cliente'])) { $this->cliente = $NM_val_form['cliente']; }
              elseif (isset($this->cliente)) { $this->nm_limpa_alfa($this->cliente); }
              if     (isset($NM_val_form) && isset($NM_val_form['cuenta_reserva'])) { $this->cuenta_reserva = $NM_val_form['cuenta_reserva']; }
              elseif (isset($this->cuenta_reserva)) { $this->nm_limpa_alfa($this->cuenta_reserva); }
              if     (isset($NM_val_form) && isset($NM_val_form['anular_factu_ante'])) { $this->anular_factu_ante = $NM_val_form['anular_factu_ante']; }
              elseif (isset($this->anular_factu_ante)) { $this->nm_limpa_alfa($this->anular_factu_ante); }
              if     (isset($NM_val_form) && isset($NM_val_form['caja_principal'])) { $this->caja_principal = $NM_val_form['caja_principal']; }
              elseif (isset($this->caja_principal)) { $this->nm_limpa_alfa($this->caja_principal); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_1'])) { $this->lista_1 = $NM_val_form['lista_1']; }
              elseif (isset($this->lista_1)) { $this->nm_limpa_alfa($this->lista_1); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_2'])) { $this->lista_2 = $NM_val_form['lista_2']; }
              elseif (isset($this->lista_2)) { $this->nm_limpa_alfa($this->lista_2); }
              if     (isset($NM_val_form) && isset($NM_val_form['cta_contable'])) { $this->cta_contable = $NM_val_form['cta_contable']; }
              elseif (isset($this->cta_contable)) { $this->nm_limpa_alfa($this->cta_contable); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_caja_ptv'])) { $this->id_caja_ptv = $NM_val_form['id_caja_ptv']; }
              elseif (isset($this->id_caja_ptv)) { $this->nm_limpa_alfa($this->id_caja_ptv); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('sigla', 'cajero', 'centro_costo', 'cola', 'serialact', 'anular_factu_ante', 'cta_contable', 'caja_principal', 'id_caja_ptv', 'tipo_cuenta', 'resolucion_dian', 'tipo_cuenta2', 'resolucion_dian2', 'funciones', 'busqueda', 'tipo_imp', 'cliente', 'lista_1', 'funciones2', 'busqueda2', 'tipo_imp2', 'cuenta_reserva', 'lista_2', 't_faltante', 'cc_faltante', 'faltante', 't_sobrante', 'cc_sobrante', 'sobrante'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_ptv, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sigla = '" . $this->sigla . "'";
              $Cmd_Unique = str_replace("'null'", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace("#null#", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $Cmd_Unique) ; 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $Cmd_Unique;
              $rsUni = $this->Db->Execute($Cmd_Unique);
              if (false === $rsUni)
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
                          form_ptv_mob_pack_ajax_response();
                          exit;
                      }
                  }
              }
              elseif (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_inst_uniq'] . " Caja"); 
                  $this->nmgp_opcao = "nada"; 
                  $GLOBALS["erro_incl"] = 1; 
                  $aInsertOk[] = 'sigla';
                  $rsUni->Close();
              }
              else
              {
                  $rsUni->Close();
              }
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_ptv_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES ('$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv) VALUES (" . $NM_seq_auto . "'$this->sigla', $this->estado, $this->cajero, '$this->busqueda', '$this->funciones', $this->tipo_imp, $this->tipo_cuenta, $this->centro_costo, $this->bandera, $this->tipo_venta, $this->resolucion_dian, $this->tipo_venta_ptv, $this->t_sobrante, $this->cc_sobrante, $this->cc_faltante, $this->faltante, $this->sobrante, $this->t_faltante, $this->cola, '$this->funciones2', '$this->busqueda2', $this->tipo_cuenta2, $this->resolucion_dian2, '$this->serialact', $this->tipo_imp2, '$this->cliente', $this->cuenta_reserva, $this->anular_factu_ante, '$this->caja_principal', $this->lista_1, $this->lista_2, $this->cta_contable, $this->id_caja_ptv)"; 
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
                              form_ptv_mob_pack_ajax_response();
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
                          form_ptv_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_ptv =  $rsy->fields[0];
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
                  $this->id_ptv = $rsy->fields[0];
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
                  $this->id_ptv = $rsy->fields[0];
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
                  $this->id_ptv = $rsy->fields[0];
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
                  $this->id_ptv = $rsy->fields[0];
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
                  $this->id_ptv = $rsy->fields[0];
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
                  $this->id_ptv = $rsy->fields[0];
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
                  $this->id_ptv = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->sigla = $this->sigla_before_qstr;
              $this->busqueda = $this->busqueda_before_qstr;
              $this->funciones = $this->funciones_before_qstr;
              $this->funciones2 = $this->funciones2_before_qstr;
              $this->busqueda2 = $this->busqueda2_before_qstr;
              $this->serialact = $this->serialact_before_qstr;
              $this->cliente = $this->cliente_before_qstr;
              $this->caja_principal = $this->caja_principal_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sigla = $this->sigla_before_qstr;
              $this->busqueda = $this->busqueda_before_qstr;
              $this->funciones = $this->funciones_before_qstr;
              $this->funciones2 = $this->funciones2_before_qstr;
              $this->busqueda2 = $this->busqueda2_before_qstr;
              $this->serialact = $this->serialact_before_qstr;
              $this->cliente = $this->cliente_before_qstr;
              $this->caja_principal = $this->caja_principal_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['return_edit'] = "new";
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
          $this->id_ptv = substr($this->Db->qstr($this->id_ptv), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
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
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_dele_nfnd']); 
              $this->nmgp_opcao = "nada"; 
              $this->sc_evento = 'delete';
          } 
          else 
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_ptv = $this->id_ptv "); 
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
                          form_ptv_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              if (empty($this->sc_erro_delete)) {
                  $this->record_delete_ok = true;
              }
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']);
              }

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
        if ($this->SC_log_atv)
        {
            $this->NM_gera_log_output();
        }
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
  if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_ptv') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
  
			
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off'; 
    }
    if ("delete" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        if ($this->SC_log_atv)
        {
            $this->NM_gera_log_output();
        }
      $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_sigla = $this->sigla;
}
  if(!empty($this->sigla )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "hay caja asignada no puede tener caja ";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_ptv_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "hay caja asignada no puede tener caja ";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
        form_ptv_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_proc_onload();
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_ptv') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_sigla != $this->sigla || (isset($bFlagRead_sigla) && $bFlagRead_sigla)))
    {
        $this->ajax_return_values_sigla(true);
    }
}
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
          $this->Campos_Mens_erro = ""; 
          $this->nmgp_opc_ant = $salva_opcao ; 
          if ($salva_opcao == "incluir") 
          { 
              $GLOBALS["erro_incl"] = 1; 
          }
          if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "excluir") 
          {
              $this->nmgp_opcao = "nada"; 
          } 
          $this->sc_evento = ""; 
          $this->NM_rollback_db(); 
          return; 
      }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['parms'] = "id_ptv?#?$this->id_ptv?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_ptv = null === $this->id_ptv ? null : substr($this->Db->qstr($this->id_ptv), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_ptv)) 
          { 
              $this->nmgp_opcao = "inicio"; 
          } 
          else 
          { 
              $this->nmgp_opcao = "igual"; 
          } 
      } 
      if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav']) 
      { 
          $this->nmgp_opcao = "inicio";
      } 
      if ($this->nmgp_opcao != "nada" && (trim($this->id_ptv) == "")) 
      { 
          if ($this->nmgp_opcao == "avanca")  
          { 
              $this->nmgp_opcao = "final"; 
          } 
          elseif ($this->nmgp_opcao != "novo")
          { 
              $this->nmgp_opcao = "inicio"; 
          } 
      } 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = trim("");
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
          $sc_where = ('' != $sc_where) ? $sc_where . ' and (' . $sc_where_filter . ')' : ' where ' . $sc_where_filter;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_ptv_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total'] = $qt_geral_reg_form_ptv_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id_ptv))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id_ptv < $this->id_ptv "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id_ptv < $this->id_ptv "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id_ptv < $this->id_ptv "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id_ptv < $this->id_ptv "; 
              }
              else  
              {
                  $Key_Where = "id_ptv < $this->id_ptv "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_ptv_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] > $qt_geral_reg_form_ptv_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = $qt_geral_reg_form_ptv_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = $qt_geral_reg_form_ptv_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_ptv_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_ptv, sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_ptv, sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_ptv, sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_ptv, sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_ptv, sigla, estado, cajero, busqueda, funciones, tipo_imp, tipo_cuenta, centro_costo, bandera, tipo_venta, resolucion_dian, tipo_venta_ptv, t_sobrante, cc_sobrante, cc_faltante, faltante, sobrante, t_faltante, cola, funciones2, busqueda2, tipo_cuenta2, resolucion_dian2, serialact, tipo_imp2, cliente, cuenta_reserva, anular_factu_ante, caja_principal, lista_1, lista_2, cta_contable, id_caja_ptv from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id_ptv = $this->id_ptv"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id_ptv = $this->id_ptv"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id_ptv = $this->id_ptv"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id_ptv = $this->id_ptv"; 
              }  
              else  
              {
                  $aWhere[] = "id_ptv = $this->id_ptv"; 
              }  
              if (!empty($sc_where_filter))  
              {
                  $teste_select = $nmgp_select . $this->returnWhere($aWhere);
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $teste_select; 
                  $rs = $this->Db->Execute($teste_select); 
                  if ($rs->EOF)
                  {
                     $aWhere = array($sc_where_filter);
                  }  
                  $rs->Close(); 
              }  
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_ptv";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter'] = true;
                  return; 
              }
              if ($this->nmgp_botoes['insert'] != "on")
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
              }
              $this->nmgp_opcao = "novo"; 
              $this->nm_flag_saida_novo = "S"; 
              $rs->Close(); 
              if ($this->aba_iframe)
              {
                  $this->NM_ajax_info['buttonDisplay']['exit'] = $this->nmgp_botoes['exit'] = 'off';
              }
          } 
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_nfnd_extr']); 
              $this->nmgp_opcao = "novo"; 
          }  
          if ($this->nmgp_opcao != "novo") 
          { 
              $this->id_ptv = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_ptv'] = $this->id_ptv;
              $this->sigla = $rs->fields[1] ; 
              $this->nmgp_dados_select['sigla'] = $this->sigla;
              $this->estado = $rs->fields[2] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->cajero = $rs->fields[3] ; 
              $this->nmgp_dados_select['cajero'] = $this->cajero;
              $this->busqueda = $rs->fields[4] ; 
              $this->nmgp_dados_select['busqueda'] = $this->busqueda;
              $this->funciones = $rs->fields[5] ; 
              $this->nmgp_dados_select['funciones'] = $this->funciones;
              $this->tipo_imp = $rs->fields[6] ; 
              $this->nmgp_dados_select['tipo_imp'] = $this->tipo_imp;
              $this->tipo_cuenta = $rs->fields[7] ; 
              $this->nmgp_dados_select['tipo_cuenta'] = $this->tipo_cuenta;
              $this->centro_costo = $rs->fields[8] ; 
              $this->nmgp_dados_select['centro_costo'] = $this->centro_costo;
              $this->bandera = $rs->fields[9] ; 
              $this->nmgp_dados_select['bandera'] = $this->bandera;
              $this->tipo_venta = $rs->fields[10] ; 
              $this->nmgp_dados_select['tipo_venta'] = $this->tipo_venta;
              $this->resolucion_dian = $rs->fields[11] ; 
              $this->nmgp_dados_select['resolucion_dian'] = $this->resolucion_dian;
              $this->tipo_venta_ptv = $rs->fields[12] ; 
              $this->nmgp_dados_select['tipo_venta_ptv'] = $this->tipo_venta_ptv;
              $this->t_sobrante = $rs->fields[13] ; 
              $this->nmgp_dados_select['t_sobrante'] = $this->t_sobrante;
              $this->cc_sobrante = $rs->fields[14] ; 
              $this->nmgp_dados_select['cc_sobrante'] = $this->cc_sobrante;
              $this->cc_faltante = $rs->fields[15] ; 
              $this->nmgp_dados_select['cc_faltante'] = $this->cc_faltante;
              $this->faltante = $rs->fields[16] ; 
              $this->nmgp_dados_select['faltante'] = $this->faltante;
              $this->sobrante = $rs->fields[17] ; 
              $this->nmgp_dados_select['sobrante'] = $this->sobrante;
              $this->t_faltante = $rs->fields[18] ; 
              $this->nmgp_dados_select['t_faltante'] = $this->t_faltante;
              $this->cola = $rs->fields[19] ; 
              $this->nmgp_dados_select['cola'] = $this->cola;
              $this->funciones2 = $rs->fields[20] ; 
              $this->nmgp_dados_select['funciones2'] = $this->funciones2;
              $this->busqueda2 = $rs->fields[21] ; 
              $this->nmgp_dados_select['busqueda2'] = $this->busqueda2;
              $this->tipo_cuenta2 = $rs->fields[22] ; 
              $this->nmgp_dados_select['tipo_cuenta2'] = $this->tipo_cuenta2;
              $this->resolucion_dian2 = $rs->fields[23] ; 
              $this->nmgp_dados_select['resolucion_dian2'] = $this->resolucion_dian2;
              $this->serialact = $rs->fields[24] ; 
              $this->nmgp_dados_select['serialact'] = $this->serialact;
              $this->tipo_imp2 = $rs->fields[25] ; 
              $this->nmgp_dados_select['tipo_imp2'] = $this->tipo_imp2;
              $this->cliente = $rs->fields[26] ; 
              $this->nmgp_dados_select['cliente'] = $this->cliente;
              $this->cuenta_reserva = $rs->fields[27] ; 
              $this->nmgp_dados_select['cuenta_reserva'] = $this->cuenta_reserva;
              $this->anular_factu_ante = $rs->fields[28] ; 
              $this->nmgp_dados_select['anular_factu_ante'] = $this->anular_factu_ante;
              $this->caja_principal = $rs->fields[29] ; 
              $this->nmgp_dados_select['caja_principal'] = $this->caja_principal;
              $this->lista_1 = $rs->fields[30] ; 
              $this->nmgp_dados_select['lista_1'] = $this->lista_1;
              $this->lista_2 = $rs->fields[31] ; 
              $this->nmgp_dados_select['lista_2'] = $this->lista_2;
              $this->cta_contable = $rs->fields[32] ; 
              $this->nmgp_dados_select['cta_contable'] = $this->cta_contable;
              $this->id_caja_ptv = $rs->fields[33] ; 
              $this->nmgp_dados_select['id_caja_ptv'] = $this->id_caja_ptv;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_ptv = (string)$this->id_ptv; 
              $this->estado = (string)$this->estado; 
              $this->cajero = (string)$this->cajero; 
              $this->tipo_imp = (string)$this->tipo_imp; 
              $this->tipo_cuenta = (string)$this->tipo_cuenta; 
              $this->centro_costo = (string)$this->centro_costo; 
              $this->bandera = (string)$this->bandera; 
              $this->tipo_venta = (string)$this->tipo_venta; 
              $this->resolucion_dian = (string)$this->resolucion_dian; 
              $this->tipo_venta_ptv = (string)$this->tipo_venta_ptv; 
              $this->t_sobrante = (string)$this->t_sobrante; 
              $this->cc_sobrante = (string)$this->cc_sobrante; 
              $this->cc_faltante = (string)$this->cc_faltante; 
              $this->faltante = (string)$this->faltante; 
              $this->sobrante = (string)$this->sobrante; 
              $this->t_faltante = (string)$this->t_faltante; 
              $this->cola = (string)$this->cola; 
              $this->tipo_cuenta2 = (string)$this->tipo_cuenta2; 
              $this->resolucion_dian2 = (string)$this->resolucion_dian2; 
              $this->tipo_imp2 = (string)$this->tipo_imp2; 
              $this->cuenta_reserva = (string)$this->cuenta_reserva; 
              $this->anular_factu_ante = (string)$this->anular_factu_ante; 
              $this->lista_1 = (string)$this->lista_1; 
              $this->lista_2 = (string)$this->lista_2; 
              $this->cta_contable = (string)$this->cta_contable; 
              $this->id_caja_ptv = (string)$this->id_caja_ptv; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['parms'] = "id_ptv?#?$this->id_ptv?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] < $qt_geral_reg_form_ptv_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao']   = '';
          }
      } 
      if ($this->nmgp_opcao == "novo" || $this->nmgp_opcao == "refresh_insert") 
      { 
          $this->sc_evento_old = $this->sc_evento;
          $this->sc_evento = "novo";
          if ('refresh_insert' == $this->nmgp_opcao)
          {
              $this->nmgp_opcao = 'novo';
          }
          else
          {
              $this->nm_formatar_campos();
              $this->id_ptv = "";  
              $this->nmgp_dados_form["id_ptv"] = $this->id_ptv;
              $this->sigla = "";  
              $this->nmgp_dados_form["sigla"] = $this->sigla;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->cajero = "";  
              $this->nmgp_dados_form["cajero"] = $this->cajero;
              $this->busqueda = "";  
              $this->nmgp_dados_form["busqueda"] = $this->busqueda;
              $this->funciones = "";  
              $this->nmgp_dados_form["funciones"] = $this->funciones;
              $this->tipo_imp = "";  
              $this->nmgp_dados_form["tipo_imp"] = $this->tipo_imp;
              $this->tipo_cuenta = "";  
              $this->nmgp_dados_form["tipo_cuenta"] = $this->tipo_cuenta;
              $this->centro_costo = "";  
              $this->nmgp_dados_form["centro_costo"] = $this->centro_costo;
              $this->bandera = "";  
              $this->nmgp_dados_form["bandera"] = $this->bandera;
              $this->tipo_venta = "";  
              $this->nmgp_dados_form["tipo_venta"] = $this->tipo_venta;
              $this->resolucion_dian = "";  
              $this->nmgp_dados_form["resolucion_dian"] = $this->resolucion_dian;
              $this->tipo_venta_ptv = "";  
              $this->nmgp_dados_form["tipo_venta_ptv"] = $this->tipo_venta_ptv;
              $this->t_sobrante = "";  
              $this->nmgp_dados_form["t_sobrante"] = $this->t_sobrante;
              $this->cc_sobrante = "";  
              $this->nmgp_dados_form["cc_sobrante"] = $this->cc_sobrante;
              $this->cc_faltante = "";  
              $this->nmgp_dados_form["cc_faltante"] = $this->cc_faltante;
              $this->faltante = "";  
              $this->nmgp_dados_form["faltante"] = $this->faltante;
              $this->sobrante = "";  
              $this->nmgp_dados_form["sobrante"] = $this->sobrante;
              $this->t_faltante = "";  
              $this->nmgp_dados_form["t_faltante"] = $this->t_faltante;
              $this->cola = "";  
              $this->nmgp_dados_form["cola"] = $this->cola;
              $this->funciones2 = "";  
              $this->nmgp_dados_form["funciones2"] = $this->funciones2;
              $this->busqueda2 = "";  
              $this->nmgp_dados_form["busqueda2"] = $this->busqueda2;
              $this->tipo_cuenta2 = "";  
              $this->nmgp_dados_form["tipo_cuenta2"] = $this->tipo_cuenta2;
              $this->resolucion_dian2 = "";  
              $this->nmgp_dados_form["resolucion_dian2"] = $this->resolucion_dian2;
              $this->serialact = "";  
              $this->nmgp_dados_form["serialact"] = $this->serialact;
              $this->tipo_imp2 = "";  
              $this->nmgp_dados_form["tipo_imp2"] = $this->tipo_imp2;
              $this->cliente = "";  
              $this->nmgp_dados_form["cliente"] = $this->cliente;
              $this->cuenta_reserva = "";  
              $this->nmgp_dados_form["cuenta_reserva"] = $this->cuenta_reserva;
              $this->anular_factu_ante = "";  
              $this->nmgp_dados_form["anular_factu_ante"] = $this->anular_factu_ante;
              $this->caja_principal = "";  
              $this->nmgp_dados_form["caja_principal"] = $this->caja_principal;
              $this->lista_1 = "";  
              $this->nmgp_dados_form["lista_1"] = $this->lista_1;
              $this->lista_2 = "";  
              $this->nmgp_dados_form["lista_2"] = $this->lista_2;
              $this->cta_contable = "";  
              $this->nmgp_dados_form["cta_contable"] = $this->cta_contable;
              $this->id_caja_ptv = "";  
              $this->nmgp_dados_form["id_caja_ptv"] = $this->id_caja_ptv;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
      }  
//
//
//-- 
      if ($this->nmgp_opcao != "novo") 
      {
      }
      if (!isset($this->nmgp_refresh_fields)) 
      { 
          $this->nm_proc_onload();
      }
  }
// 
//-- 
   function nm_db_retorna($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv < $this->id_ptv" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_ptv = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
         $rs->Close();  
         $this->nmgp_opcao = "igual";  
         return ;  
     } 
     else 
     { 
        $this->nmgp_opcao = "inicio";  
        $rs->Close();  
        return ; 
     } 
   } 
// 
//-- 
   function nm_db_avanca($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " where id_ptv > $this->id_ptv" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_ptv = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
         $rs->Close();  
         $this->nmgp_opcao = "igual";  
         return ;  
     } 
     else 
     { 
        $this->nmgp_opcao = "final";  
        $rs->Close();  
        return ; 
     } 
   } 
// 
//-- 
   function nm_db_inicio($str_where_param = '') 
   {   
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela; 
     $rs = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela);
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if ($rs->fields[0] == 0) 
     { 
         $this->nmgp_opcao = "novo"; 
         $this->nm_flag_saida_novo = "S"; 
         $rs->Close(); 
         if ($this->aba_iframe)
         {
             $this->nmgp_botoes['exit'] = 'off';
         }
         return;
     }
     $str_where_filter = ('' != $str_where_param) ? ' where ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter']))
         { 
             $rs->Close();  
             return ; 
         } 
         $this->nm_flag_saida_novo = "S"; 
         $this->nmgp_opcao = "novo";  
         $rs->Close();  
         if ($this->aba_iframe)
         {
             $this->nmgp_botoes['exit'] = 'off';
         }
         return ; 
     } 
     $this->id_ptv = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
     $rs->Close();  
     $this->nmgp_opcao = "igual";  
     return ;  
   } 
// 
//-- 
   function nm_db_final($str_where_param = '') 
   { 
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' where ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_ptv) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         $this->nm_flag_saida_novo = "S"; 
         $this->nmgp_opcao = "novo";  
         $rs->Close();  
         if ($this->aba_iframe)
         {
             $this->nmgp_botoes['exit'] = 'off';
         }
         return ; 
     } 
     $this->id_ptv = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
     $rs->Close();  
     $this->nmgp_opcao = "igual";  
     return ;  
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
       $this->SC_log_arr['keys']['id_ptv'] =  $this->id_ptv;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dados_select'];
           $this->SC_log_arr['fields']['sigla']['0'] =  $nmgp_dados_select['sigla'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['cajero']['0'] =  $nmgp_dados_select['cajero'];
           $this->SC_log_arr['fields']['busqueda']['0'] =  $nmgp_dados_select['busqueda'];
           $this->SC_log_arr['fields']['funciones']['0'] =  $nmgp_dados_select['funciones'];
           $this->SC_log_arr['fields']['tipo_imp']['0'] =  $nmgp_dados_select['tipo_imp'];
           $this->SC_log_arr['fields']['tipo_cuenta']['0'] =  $nmgp_dados_select['tipo_cuenta'];
           $this->SC_log_arr['fields']['centro_costo']['0'] =  $nmgp_dados_select['centro_costo'];
           $this->SC_log_arr['fields']['bandera']['0'] =  $nmgp_dados_select['bandera'];
           $this->SC_log_arr['fields']['tipo_venta']['0'] =  $nmgp_dados_select['tipo_venta'];
           $this->SC_log_arr['fields']['resolucion_dian']['0'] =  $nmgp_dados_select['resolucion_dian'];
           $this->SC_log_arr['fields']['tipo_venta_ptv']['0'] =  $nmgp_dados_select['tipo_venta_ptv'];
           $this->SC_log_arr['fields']['t_sobrante']['0'] =  $nmgp_dados_select['t_sobrante'];
           $this->SC_log_arr['fields']['cc_sobrante']['0'] =  $nmgp_dados_select['cc_sobrante'];
           $this->SC_log_arr['fields']['cc_faltante']['0'] =  $nmgp_dados_select['cc_faltante'];
           $this->SC_log_arr['fields']['faltante']['0'] =  $nmgp_dados_select['faltante'];
           $this->SC_log_arr['fields']['sobrante']['0'] =  $nmgp_dados_select['sobrante'];
           $this->SC_log_arr['fields']['t_faltante']['0'] =  $nmgp_dados_select['t_faltante'];
           $this->SC_log_arr['fields']['cola']['0'] =  $nmgp_dados_select['cola'];
           $this->SC_log_arr['fields']['funciones2']['0'] =  $nmgp_dados_select['funciones2'];
           $this->SC_log_arr['fields']['busqueda2']['0'] =  $nmgp_dados_select['busqueda2'];
           $this->SC_log_arr['fields']['tipo_cuenta2']['0'] =  $nmgp_dados_select['tipo_cuenta2'];
           $this->SC_log_arr['fields']['resolucion_dian2']['0'] =  $nmgp_dados_select['resolucion_dian2'];
           $this->SC_log_arr['fields']['serialact']['0'] =  $nmgp_dados_select['serialact'];
           $this->SC_log_arr['fields']['tipo_imp2']['0'] =  $nmgp_dados_select['tipo_imp2'];
           $this->SC_log_arr['fields']['cliente']['0'] =  $nmgp_dados_select['cliente'];
           $this->SC_log_arr['fields']['cuenta_reserva']['0'] =  $nmgp_dados_select['cuenta_reserva'];
           $this->SC_log_arr['fields']['anular_factu_ante']['0'] =  $nmgp_dados_select['anular_factu_ante'];
           $this->SC_log_arr['fields']['caja_principal']['0'] =  $nmgp_dados_select['caja_principal'];
           $this->SC_log_arr['fields']['lista_1']['0'] =  $nmgp_dados_select['lista_1'];
           $this->SC_log_arr['fields']['lista_2']['0'] =  $nmgp_dados_select['lista_2'];
           $this->SC_log_arr['fields']['cta_contable']['0'] =  $nmgp_dados_select['cta_contable'];
           $this->SC_log_arr['fields']['id_caja_ptv']['0'] =  $nmgp_dados_select['id_caja_ptv'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['sigla']['1'] =  $this->sigla;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['cajero']['1'] =  $this->cajero;
       $this->SC_log_arr['fields']['busqueda']['1'] =  $this->busqueda;
       $this->SC_log_arr['fields']['funciones']['1'] =  $this->funciones;
       $this->SC_log_arr['fields']['tipo_imp']['1'] =  $this->tipo_imp;
       $this->SC_log_arr['fields']['tipo_cuenta']['1'] =  $this->tipo_cuenta;
       $this->SC_log_arr['fields']['centro_costo']['1'] =  $this->centro_costo;
       $this->SC_log_arr['fields']['bandera']['1'] =  $this->bandera;
       $this->SC_log_arr['fields']['tipo_venta']['1'] =  $this->tipo_venta;
       $this->SC_log_arr['fields']['resolucion_dian']['1'] =  $this->resolucion_dian;
       $this->SC_log_arr['fields']['tipo_venta_ptv']['1'] =  $this->tipo_venta_ptv;
       $this->SC_log_arr['fields']['t_sobrante']['1'] =  $this->t_sobrante;
       $this->SC_log_arr['fields']['cc_sobrante']['1'] =  $this->cc_sobrante;
       $this->SC_log_arr['fields']['cc_faltante']['1'] =  $this->cc_faltante;
       $this->SC_log_arr['fields']['faltante']['1'] =  $this->faltante;
       $this->SC_log_arr['fields']['sobrante']['1'] =  $this->sobrante;
       $this->SC_log_arr['fields']['t_faltante']['1'] =  $this->t_faltante;
       $this->SC_log_arr['fields']['cola']['1'] =  $this->cola;
       $this->SC_log_arr['fields']['funciones2']['1'] =  $this->funciones2;
       $this->SC_log_arr['fields']['busqueda2']['1'] =  $this->busqueda2;
       $this->SC_log_arr['fields']['tipo_cuenta2']['1'] =  $this->tipo_cuenta2;
       $this->SC_log_arr['fields']['resolucion_dian2']['1'] =  $this->resolucion_dian2;
       $this->SC_log_arr['fields']['serialact']['1'] =  $this->serialact;
       $this->SC_log_arr['fields']['tipo_imp2']['1'] =  $this->tipo_imp2;
       $this->SC_log_arr['fields']['cliente']['1'] =  $this->cliente;
       $this->SC_log_arr['fields']['cuenta_reserva']['1'] =  $this->cuenta_reserva;
       $this->SC_log_arr['fields']['anular_factu_ante']['1'] =  $this->anular_factu_ante;
       $this->SC_log_arr['fields']['caja_principal']['1'] =  $this->caja_principal;
       $this->SC_log_arr['fields']['lista_1']['1'] =  $this->lista_1;
       $this->SC_log_arr['fields']['lista_2']['1'] =  $this->lista_2;
       $this->SC_log_arr['fields']['cta_contable']['1'] =  $this->cta_contable;
       $this->SC_log_arr['fields']['id_caja_ptv']['1'] =  $this->id_caja_ptv;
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
       $Log_labels['sigla'] =  "Caja";
       $Log_labels['estado'] =  "Estado Cajero";
       $Log_labels['cajero'] =  "Cajero";
       $Log_labels['busqueda'] =  "Criterios de busqueda";
       $Log_labels['funciones'] =  "Funciones de la caja";
       $Log_labels['tipo_imp'] =  "Tipo impresión";
       $Log_labels['tipo_cuenta'] =  "Tipo cuenta por defecto";
       $Log_labels['centro_costo'] =  "Sede";
       $Log_labels['bandera'] =  "Estado Caja";
       $Log_labels['tipo_venta'] =  "Tipo Venta";
       $Log_labels['resolucion_dian'] =  "Resolución DIAN";
       $Log_labels['tipo_venta_ptv'] =  "Tipo de venta";
       $Log_labels['t_sobrante'] =  "Tercero Sobrante";
       $Log_labels['cc_sobrante'] =  "Cuenta contable";
       $Log_labels['cc_faltante'] =  "Cuenta contable";
       $Log_labels['faltante'] =  "Desea hacer egreso automático";
       $Log_labels['sobrante'] =  "Desea hacer ingreso automático";
       $Log_labels['t_faltante'] =  "Tercero Faltante";
       $Log_labels['cola'] =  "Cola de Resolucion ?";
       $Log_labels['funciones2'] =  "Funciones de la caja";
       $Log_labels['busqueda2'] =  "Criterios de busqueda";
       $Log_labels['tipo_cuenta2'] =  "Tipo cuenta por defecto";
       $Log_labels['resolucion_dian2'] =  "Resolucion DIAN";
       $Log_labels['serialact'] =  "Serial Bascula";
       $Log_labels['tipo_imp2'] =  "Tipo impresión";
       $Log_labels['cliente'] =  "Cliente x Defecto";
       $Log_labels['cuenta_reserva'] =  "Cuenta Reserva";
       $Log_labels['anular_factu_ante'] =  "Solicitar anulación de FV. de fechas anteriores";
       $Log_labels['caja_principal'] =  "Caja Principal";
       $Log_labels['lista_1'] =  "Lista Precio";
       $Log_labels['lista_2'] =  "Lista Precio";
       $Log_labels['cta_contable'] =  "Cuenta Contable";
       $Log_labels['id_caja_ptv'] =  "Caja Maestra";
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
       $Reg_Page   = 1;
       $Max_link   = 5;
       $Mid_link   = ceil($Max_link / 2);
       $Corr_link  = (($Max_link % 2) == 0) ? 0 : 1;
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function faltante_onClick()
{
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
  
$original_faltante = $this->faltante;
$original_t_faltante = $this->t_faltante;
$original_cc_faltante = $this->cc_faltante;

if($this->faltante  == 1){
	$this->sc_field_readonly("t_faltante", 'off');
	$this->sc_field_readonly("cc_faltante", 'off');
}else{
	$this->sc_field_readonly("t_faltante", 'on');
	$this->sc_field_readonly("cc_faltante", 'on');
}


$modificado_faltante = $this->faltante;
$modificado_t_faltante = $this->t_faltante;
$modificado_cc_faltante = $this->cc_faltante;
$this->nm_formatar_campos('faltante', 't_faltante', 'cc_faltante');
if ($original_faltante !== $modificado_faltante || isset($this->nmgp_cmp_readonly['faltante']) || (isset($bFlagRead_faltante) && $bFlagRead_faltante))
{
    $this->ajax_return_values_faltante(true);
}
if ($original_t_faltante !== $modificado_t_faltante || isset($this->nmgp_cmp_readonly['t_faltante']) || (isset($bFlagRead_t_faltante) && $bFlagRead_t_faltante))
{
    $this->ajax_return_values_t_faltante(true);
}
if ($original_cc_faltante !== $modificado_cc_faltante || isset($this->nmgp_cmp_readonly['cc_faltante']) || (isset($bFlagRead_cc_faltante) && $bFlagRead_cc_faltante))
{
    $this->ajax_return_values_cc_faltante(true);
}
$this->NM_ajax_info['event_field'] = 'faltante';
form_ptv_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
}
function sobrante_onClick()
{
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'on';
  
$original_sobrante = $this->sobrante;
$original_t_sobrante = $this->t_sobrante;
$original_cc_sobrante = $this->cc_sobrante;

if($this->sobrante  == 1){
	$this->sc_field_readonly("t_sobrante", 'off');
	$this->sc_field_readonly("cc_sobrante", 'off');
}else{
	$this->sc_field_readonly("t_sobrante", 'on');
	$this->sc_field_readonly("cc_sobrante", 'on');
}

$modificado_sobrante = $this->sobrante;
$modificado_t_sobrante = $this->t_sobrante;
$modificado_cc_sobrante = $this->cc_sobrante;
$this->nm_formatar_campos('sobrante', 't_sobrante', 'cc_sobrante');
if ($original_sobrante !== $modificado_sobrante || isset($this->nmgp_cmp_readonly['sobrante']) || (isset($bFlagRead_sobrante) && $bFlagRead_sobrante))
{
    $this->ajax_return_values_sobrante(true);
}
if ($original_t_sobrante !== $modificado_t_sobrante || isset($this->nmgp_cmp_readonly['t_sobrante']) || (isset($bFlagRead_t_sobrante) && $bFlagRead_t_sobrante))
{
    $this->ajax_return_values_t_sobrante(true);
}
if ($original_cc_sobrante !== $modificado_cc_sobrante || isset($this->nmgp_cmp_readonly['cc_sobrante']) || (isset($bFlagRead_cc_sobrante) && $bFlagRead_cc_sobrante))
{
    $this->ajax_return_values_cc_sobrante(true);
}
$this->NM_ajax_info['event_field'] = 'sobrante';
form_ptv_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_ptv_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_ptv_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_ptv_mob_form0.php");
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("id_ptv", "sigla", "estado", "cajero"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['csrf_token'];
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

   function Form_lookup_cajero()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido)  FROM empleados, sec_users  where id_t=name and usa_ptv = 1 ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'][] = $rs->fields[0];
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
   function Form_lookup_centro_costo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
   function Form_lookup_cola()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO?#?0?#?N?@?";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_anular_factu_ante()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_caja_principal()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array(); 
}
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT login, (select concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) from empleados where id_t=name) FROM sec_users  where active = 'Y' and usa_ptv=1 and int_ext!=1 and (select id_sede from empresa_subcentrocosto where id=centro)=$this->centro_costo";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'][] = $rs->fields[0];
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
   function Form_lookup_tipo_cuenta()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 								FROM relacion_tcuenta_tmovimiento where movimiento in (16,43) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
   function Form_lookup_resolucion_dian()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array(); 
}
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'][] = $rs->fields[0];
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
   function Form_lookup_tipo_cuenta2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 									FROM relacion_tcuenta_tmovimiento where movimiento in (2,47) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'][] = $rs->fields[0];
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
   function Form_lookup_resolucion_dian2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array(); 
}
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'][] = $rs->fields[0];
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
   function Form_lookup_funciones()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "COTIZAR?#?C?#??@?";
       $nmgp_def_dados .= "FACTURAR?#?F?#??@?";
       $nmgp_def_dados .= "CONSULTAR?#?S?#??@?";
       $nmgp_def_dados .= "ACTUALIZAR?#?U?#??@?";
       $nmgp_def_dados .= "AGREGAR POR LISTA?#?A?#??@?";
       $nmgp_def_dados .= "SERIALIZAR?#?Z?#??@?";
       $nmgp_def_dados .= "HABILITAR PRECIO ?#?P?#??@?";
       $nmgp_def_dados .= "PRECIO HASTA COSTO?#?PZ?#??@?";
       $nmgp_def_dados .= "PRECIO DEBAJO COSTO?#?T?#??@?";
       $nmgp_def_dados .= "BLOQUEO PVP PROM. BAJO COSTO?#?BC?#??@?";
       $nmgp_def_dados .= "HABILITAR CANTIDAD?#?H?#??@?";
       $nmgp_def_dados .= "DESCUENTO x ITEM?#?M?#??@?";
       $nmgp_def_dados .= "DESCUENTO GENERAL?#?DG?#??@?";
       $nmgp_def_dados .= "AUTORIZACION PTV?#?X?#??@?";
       $nmgp_def_dados .= "LINEA POR LINEA?#?L?#??@?";
       $nmgp_def_dados .= "DEVOLUCION VENTA?#?D?#??@?";
       $nmgp_def_dados .= "VALIDAR PRECIO COT?#?VP?#??@?";
       $nmgp_def_dados .= "VALIDAR EXISTENCIA (FACT, COT)?#?K?#??@?";
       $nmgp_def_dados .= "VALIDAR EXISTENCIA (REMISION)?#?RV?#??@?";
       $nmgp_def_dados .= "COTIZAR SIN EXISTENCIA?#?KL?#??@?";
       $nmgp_def_dados .= "VOUCHER OBLIGATORIO?#?Q?#??@?";
       $nmgp_def_dados .= "CLIENTE x DEFECTO?#?V?#??@?";
       $nmgp_def_dados .= "MODIFICAR FECHA?#?J?#??@?";
       $nmgp_def_dados .= "DECIMALES EN PRECIO?#?O?#??@?";
       $nmgp_def_dados .= "VALOR PAGADO X DEFECTO?#?N?#??@?";
       $nmgp_def_dados .= "MODIFICAR VENDEDOR?#?G?#??@?";
       $nmgp_def_dados .= "OBSEQUIO?#?OB?#??@?";
       $nmgp_def_dados .= "DETALLES CLIENTE?#?I?#??@?";
       $nmgp_def_dados .= "FACTURA x MANDANTE?#?FM?#??@?";
       $nmgp_def_dados .= "CONSULTAR REMISION?#?CR?#??@?";
       $nmgp_def_dados .= "CREAR REMISION?#?EC?#??@?";
       $nmgp_def_dados .= "SALDOS X SEDE ACTUAL?#?SSA?#??@?";
       $nmgp_def_dados .= "ORDEN COMPRA?#?OC?#??@?";
       $nmgp_def_dados .= "CAMBIAR NOMBRE ARTICULO?#?CN?#??@?";
       $nmgp_def_dados .= "IMP. COTIZACION COMPLETA?#?HI?#??@?";
       $nmgp_def_dados .= "SUPERMERCADO?#?SM?#??@?";
       $nmgp_def_dados .= "LISTADO DE FACTURA?#?LF?#??@?";
       $nmgp_def_dados .= "ENTREGA PARCIAL ARTICULOS?#?EPA?#??@?";
       $nmgp_def_dados .= "NO VENDER AL COSTO PRODUCTOS SIN PRECIO?#?NVC?#??@?";
       $nmgp_def_dados .= "MODIFICAR LISTA PRECIO CLIENTE?#?LPC?#??@?";
       $nmgp_def_dados .= "HABILITAR UNIDAD MEDIDA?#?HUM?#??@?";
       $nmgp_def_dados .= "BASCULA?#?B?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_busqueda()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Referencia?#?referencia_anter?#??@?";
       $nmgp_def_dados .= "Código de barras?#?codigo_bar?#??@?";
       $nmgp_def_dados .= "Nombre?#?nombre?#??@?";
       $nmgp_def_dados .= "Parte numero?#?parte_numero?#??@?";
       $nmgp_def_dados .= "Código de barras proveedor?#?(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')?#??@?";
       $nmgp_def_dados .= "Lote?#?(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipo_imp()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "TICKET POS?#?1?#?N?@?";
       $nmgp_def_dados .= "HOJA PDF?#?2?#?N?@?";
       $nmgp_def_dados .= "TICKET POS 2?#?3?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_lista_1()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'][] = $rs->fields[0];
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
   function Form_lookup_funciones2()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "COTIZAR?#?C?#??@?";
       $nmgp_def_dados .= "FACTURAR?#?F?#??@?";
       $nmgp_def_dados .= "CONSULTAR?#?S?#??@?";
       $nmgp_def_dados .= "ACTUALIZAR?#?U?#??@?";
       $nmgp_def_dados .= "AGREGAR POR LISTA?#?A?#??@?";
       $nmgp_def_dados .= "SERIALIZAR?#?Z?#??@?";
       $nmgp_def_dados .= "HABILITAR PRECIO ?#?P?#??@?";
       $nmgp_def_dados .= "PRECIO HASTA COSTO?#?PZ?#??@?";
       $nmgp_def_dados .= "PRECIO DEBAJO COSTO?#?T?#??@?";
       $nmgp_def_dados .= "BLOQUEO PVP PROM. BAJO COSTO?#?BC?#??@?";
       $nmgp_def_dados .= "HABILITAR CANTIDAD?#?H?#??@?";
       $nmgp_def_dados .= "DESCUENTO x ITEM?#?M?#??@?";
       $nmgp_def_dados .= "DESCUENTO GENERAL?#?DG?#??@?";
       $nmgp_def_dados .= "LINEA POR LINEA?#?L?#??@?";
       $nmgp_def_dados .= "DEVOLUCION VENTA?#?D?#??@?";
       $nmgp_def_dados .= "VALIDAR PRECIO COT?#?VP?#??@?";
       $nmgp_def_dados .= "VALIDAR EXISTENCIA (FACT, COT)?#?K?#??@?";
       $nmgp_def_dados .= "VALIDAR EXISTENCIA (REMISION)?#?RV?#??@?";
       $nmgp_def_dados .= "COTIZAR SIN EXISTENCIA?#?KL?#??@?";
       $nmgp_def_dados .= "MODIFICAR FECHA?#?J?#??@?";
       $nmgp_def_dados .= "DECIMALES EN PRECIO?#?O?#??@?";
       $nmgp_def_dados .= "MODIFICAR VENDEDOR?#?G?#??@?";
       $nmgp_def_dados .= "OBSEQUIO?#?OB?#??@?";
       $nmgp_def_dados .= "OMITIR CUPO CREDITO?#?OC?#??@?";
       $nmgp_def_dados .= "DETALLES CLIENTE?#?I?#??@?";
       $nmgp_def_dados .= "FACTURA x MANDANTE?#?FM?#??@?";
       $nmgp_def_dados .= "CONSULTAR REMISION?#?CR?#??@?";
       $nmgp_def_dados .= "CREA REMISION?#?EC?#??@?";
       $nmgp_def_dados .= "SALDOS X SEDE ACTUAL?#?SSA?#??@?";
       $nmgp_def_dados .= "ORDEN COMPRA?#?OCC?#??@?";
       $nmgp_def_dados .= "CAMBIAR NOMBRE ARTICULO?#?CN?#??@?";
       $nmgp_def_dados .= "IMP. COTIZACION COMPLETA?#?HI?#??@?";
       $nmgp_def_dados .= "SUPERMERCADO?#?SM?#??@?";
       $nmgp_def_dados .= "MODIFICAR RETEICA MANUAL?#?RIM?#??@?";
       $nmgp_def_dados .= "ENTREGA PARCIAL ARTICULOS?#?EPA?#??@?";
       $nmgp_def_dados .= "NO VENDER AL COSTO PRODUCTOS SIN PRECIO?#?NVC?#??@?";
       $nmgp_def_dados .= "MODIFICAR LISTA PRECIO CLIENTE?#?LPC?#??@?";
       $nmgp_def_dados .= "HABILITAR UNIDAD MEDIDA?#?HUM?#??@?";
       $nmgp_def_dados .= "BASCULA?#?B?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_busqueda2()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Referencia?#?referencia_anter?#??@?";
       $nmgp_def_dados .= "Código de barras?#?codigo_bar?#??@?";
       $nmgp_def_dados .= "Nombre?#?nombre?#??@?";
       $nmgp_def_dados .= "Parte numero?#?parte_numero?#??@?";
       $nmgp_def_dados .= "Código de barras proveedor?#?(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')?#??@?";
       $nmgp_def_dados .= "Lote?#?(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra='#id_art#' limit 1)?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_tipo_imp2()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "TICKET POS?#?1?#?N?@?";
       $nmgp_def_dados .= "HOJA PDF?#?2?#?N?@?";
       $nmgp_def_dados .= "TICKET POS 2?#?3?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_cuenta_reserva()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 								FROM relacion_tcuenta_tmovimiento where (movimiento = 16 or movimiento = 2) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'][] = $rs->fields[0];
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
   function Form_lookup_lista_2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'][] = $rs->fields[0];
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
   function Form_lookup_faltante()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO?#?0?#?N?@?";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_sobrante()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO?#?0?#?N?@?";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_ptv_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "id_ptv", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "sigla", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_estado($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "estado", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_cajero($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "cajero", $arg_search, $data_lookup);
              }
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_ptv_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total'] = $qt_geral_reg_form_ptv_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_ptv_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_ptv_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_ptv";$nm_numeric[] = "estado";$nm_numeric[] = "cajero";$nm_numeric[] = "tipo_imp";$nm_numeric[] = "tipo_cuenta";$nm_numeric[] = "centro_costo";$nm_numeric[] = "bandera";$nm_numeric[] = "tipo_venta";$nm_numeric[] = "resolucion_dian";$nm_numeric[] = "tipo_venta_ptv";$nm_numeric[] = "t_sobrante";$nm_numeric[] = "cc_sobrante";$nm_numeric[] = "cc_faltante";$nm_numeric[] = "faltante";$nm_numeric[] = "sobrante";$nm_numeric[] = "t_faltante";$nm_numeric[] = "cola";$nm_numeric[] = "tipo_cuenta2";$nm_numeric[] = "resolucion_dian2";$nm_numeric[] = "tipo_imp2";$nm_numeric[] = "cuenta_reserva";$nm_numeric[] = "anular_factu_ante";$nm_numeric[] = "lista_1";$nm_numeric[] = "lista_2";$nm_numeric[] = "cta_contable";$nm_numeric[] = "id_caja_ptv";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['decimal_db'] == ".")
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
   function SC_lookup_estado($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "ACTIVO";
       $data_look['0'] = "INACTIVO";
       $result = array();
       foreach ($data_look as $chave => $label) 
       {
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
          
       }
       return $result;
   }
   function SC_lookup_cajero($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido), empleados.id_t FROM empleados, sec_users WHERE (concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) LIKE '%$campo%') AND (id_t=name) AND (usa_ptv = 1)" ; 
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
       $nmgp_saida_form = "form_ptv_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_ptv_mob_fim.php";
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
       form_ptv_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_ptv_mob_pack_ajax_response();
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
       form_ptv_mob_pack_ajax_response();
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

<?php
//
class form_evaluacion_mob_apl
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
   var $id_t;
   var $id_curso;
   var $pregunta_no;
   var $texto;
   var $opcion_1;
   var $opcion_2;
   var $opcion_3;
   var $opcion_4;
   var $respuesta;
   var $tipopregunta;
   var $tipopregunta_1;
   var $autor;
   var $evalnum;
   var $check_1;
   var $check_1_1;
   var $check_2;
   var $check_2_1;
   var $check_3;
   var $check_3_1;
   var $check_4;
   var $check_4_1;
   var $prueba;
   var $resredac;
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
//
//----- 
   function ini_controle()
   {
        global $nm_url_saida, $teste_validade, $script_case_init, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['check_1']))
          {
              $this->check_1 = $this->NM_ajax_info['param']['check_1'];
          }
          if (isset($this->NM_ajax_info['param']['check_2']))
          {
              $this->check_2 = $this->NM_ajax_info['param']['check_2'];
          }
          if (isset($this->NM_ajax_info['param']['check_3']))
          {
              $this->check_3 = $this->NM_ajax_info['param']['check_3'];
          }
          if (isset($this->NM_ajax_info['param']['check_4']))
          {
              $this->check_4 = $this->NM_ajax_info['param']['check_4'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['id_curso']))
          {
              $this->id_curso = $this->NM_ajax_info['param']['id_curso'];
          }
          if (isset($this->NM_ajax_info['param']['id_t']))
          {
              $this->id_t = $this->NM_ajax_info['param']['id_t'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['opcion_1']))
          {
              $this->opcion_1 = $this->NM_ajax_info['param']['opcion_1'];
          }
          if (isset($this->NM_ajax_info['param']['opcion_2']))
          {
              $this->opcion_2 = $this->NM_ajax_info['param']['opcion_2'];
          }
          if (isset($this->NM_ajax_info['param']['opcion_3']))
          {
              $this->opcion_3 = $this->NM_ajax_info['param']['opcion_3'];
          }
          if (isset($this->NM_ajax_info['param']['opcion_4']))
          {
              $this->opcion_4 = $this->NM_ajax_info['param']['opcion_4'];
          }
          if (isset($this->NM_ajax_info['param']['pregunta_no']))
          {
              $this->pregunta_no = $this->NM_ajax_info['param']['pregunta_no'];
          }
          if (isset($this->NM_ajax_info['param']['prueba']))
          {
              $this->prueba = $this->NM_ajax_info['param']['prueba'];
          }
          if (isset($this->NM_ajax_info['param']['respuesta']))
          {
              $this->respuesta = $this->NM_ajax_info['param']['respuesta'];
          }
          if (isset($this->NM_ajax_info['param']['resredac']))
          {
              $this->resredac = $this->NM_ajax_info['param']['resredac'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['texto']))
          {
              $this->texto = $this->NM_ajax_info['param']['texto'];
          }
          if (isset($this->NM_ajax_info['param']['tipopregunta']))
          {
              $this->tipopregunta = $this->NM_ajax_info['param']['tipopregunta'];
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
      if (isset($this->curs) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['curs'] = $this->curs;
      }
      if (isset($this->numeva) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['numeva'] = $this->numeva;
      }
      if (isset($this->parm_eva) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['parm_eva'] = $this->parm_eva;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($this->tipo3) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['tipo3'] = $this->tipo3;
      }
      if (isset($this->programa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['programa'] = $this->programa;
      }
      if (isset($_POST["curs"]) && isset($this->curs)) 
      {
          $_SESSION['curs'] = $this->curs;
      }
      if (isset($_POST["numeva"]) && isset($this->numeva)) 
      {
          $_SESSION['numeva'] = $this->numeva;
      }
      if (isset($_POST["parm_eva"]) && isset($this->parm_eva)) 
      {
          $_SESSION['parm_eva'] = $this->parm_eva;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["tipo3"]) && isset($this->tipo3)) 
      {
          $_SESSION['tipo3'] = $this->tipo3;
      }
      if (isset($_POST["programa"]) && isset($this->programa)) 
      {
          $_SESSION['programa'] = $this->programa;
      }
      if (isset($_GET["curs"]) && isset($this->curs)) 
      {
          $_SESSION['curs'] = $this->curs;
      }
      if (isset($_GET["numeva"]) && isset($this->numeva)) 
      {
          $_SESSION['numeva'] = $this->numeva;
      }
      if (isset($_GET["parm_eva"]) && isset($this->parm_eva)) 
      {
          $_SESSION['parm_eva'] = $this->parm_eva;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["tipo3"]) && isset($this->tipo3)) 
      {
          $_SESSION['tipo3'] = $this->tipo3;
      }
      if (isset($_GET["programa"]) && isset($this->programa)) 
      {
          $_SESSION['programa'] = $this->programa;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['embutida_parms']);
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
                 nm_limpa_str_form_evaluacion_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->curs)) 
          {
              $_SESSION['curs'] = $this->curs;
          }
          if (isset($this->numeva)) 
          {
              $_SESSION['numeva'] = $this->numeva;
          }
          if (isset($this->parm_eva)) 
          {
              $_SESSION['parm_eva'] = $this->parm_eva;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->tipo3)) 
          {
              $_SESSION['tipo3'] = $this->tipo3;
          }
          if (isset($this->programa)) 
          {
              $_SESSION['programa'] = $this->programa;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->curs)) 
          {
              $_SESSION['curs'] = $this->curs;
          }
          if (isset($this->numeva)) 
          {
              $_SESSION['numeva'] = $this->numeva;
          }
          if (isset($this->parm_eva)) 
          {
              $_SESSION['parm_eva'] = $this->parm_eva;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->tipo3)) 
          {
              $_SESSION['tipo3'] = $this->tipo3;
          }
          if (isset($this->programa)) 
          {
              $_SESSION['programa'] = $this->programa;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_evaluacion_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
       ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_evaluacion_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_evaluacion_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_evaluacion_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_evaluacion_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_evaluacion_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_evaluacion_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_evaluacion_mob']['label'] = "form_evaluacion_mob";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_evaluacion_mob")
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
      $this->Ini->Img_status_ok   = "" == trim($str_img_status_ok)   ? ""     : $str_img_status_ok;
      $this->Ini->Img_status_err  = "" == trim($str_img_status_err)  ? ""     : $str_img_status_err;
      $this->Ini->Css_status      = "scFormInputError";
      $this->Ini->Error_icon_span = "" == trim($str_error_icon_span) ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);


      $this->arr_buttons['sig']['hint']             = "Siguiente";
      $this->arr_buttons['sig']['type']             = "button";
      $this->arr_buttons['sig']['value']            = "Siguiente";
      $this->arr_buttons['sig']['display']          = "only_text";
      $this->arr_buttons['sig']['display_position'] = "text_right";
      $this->arr_buttons['sig']['style']            = "default";
      $this->arr_buttons['sig']['image']            = "scriptcase__NM__ico__NM__arrow2_right_green_32.png";

      $this->arr_buttons['fin']['hint']             = "Finalizar la Evaluación";
      $this->arr_buttons['fin']['type']             = "button";
      $this->arr_buttons['fin']['value']            = "Finalizar";
      $this->arr_buttons['fin']['display']          = "only_text";
      $this->arr_buttons['fin']['display_position'] = "text_right";
      $this->arr_buttons['fin']['style']            = "default";
      $this->arr_buttons['fin']['image']            = "scriptcase__NM__ico__NM__stopwatch_stop_32.png";

      $this->arr_buttons['ant']['hint']             = "Anterior pregunta";
      $this->arr_buttons['ant']['type']             = "button";
      $this->arr_buttons['ant']['value']            = "Anterior";
      $this->arr_buttons['ant']['display']          = "only_text";
      $this->arr_buttons['ant']['display_position'] = "text_right";
      $this->arr_buttons['ant']['style']            = "default";
      $this->arr_buttons['ant']['image']            = "";

      $this->arr_buttons['group_group_2']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'style'            => "default",
      );


      $_SESSION['scriptcase']['error_icon']['form_evaluacion_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_evaluacion_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['goto']      = 'on';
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
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "on";
      $this->nmgp_botoes['forward'] = "on";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['sig'] = "on";
      $this->nmgp_botoes['fin'] = "on";
      $this->nmgp_botoes['ant'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_orig'] = " where id_curso=" . $_SESSION['curs'] . " and evalnum=" . $_SESSION['numeva'] . " and id_t=" . $_SESSION['parm_eva'] . "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_pesq'] = " where id_curso=" . $_SESSION['curs'] . " and evalnum=" . $_SESSION['numeva'] . " and id_t=" . $_SESSION['parm_eva'] . "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_evaluacion_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_evaluacion_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_evaluacion_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_form'];
          if (!isset($this->id_t)){$this->id_t = $this->nmgp_dados_form['id_t'];} 
          if (!isset($this->autor)){$this->autor = $this->nmgp_dados_form['autor'];} 
          if (!isset($this->evalnum)){$this->evalnum = $this->nmgp_dados_form['evalnum'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_evaluacion_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_evaluacion_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_evaluacion_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_evaluacion/form_evaluacion_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_evaluacion_mob_erro.class.php"); 
      }
      $this->Erro      = new form_evaluacion_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao']))
         { 
             if ($this->id_t != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_evaluacion_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['sig'] = "off";
          $this->nmgp_botoes['fin'] = "off";
          $this->nmgp_botoes['ant'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['sig'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['botoes']['sig'];
          $this->nmgp_botoes['fin'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['botoes']['fin'];
          $this->nmgp_botoes['ant'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['botoes']['ant'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_tipopregunta = $this->tipopregunta;
}
       $this->sc_field_readonly("tipopregunta", 'on');
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_tipopregunta != $this->tipopregunta || (isset($bFlagRead_tipopregunta) && $bFlagRead_tipopregunta)))
    {
        $this->ajax_return_values_tipopregunta(true);
    }
}
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->id_curso)) { $this->nm_limpa_alfa($this->id_curso); }
      if (isset($this->pregunta_no)) { $this->nm_limpa_alfa($this->pregunta_no); }
      if (isset($this->texto)) { $this->nm_limpa_alfa($this->texto); }
      if (isset($this->opcion_1)) { $this->nm_limpa_alfa($this->opcion_1); }
      if (isset($this->opcion_2)) { $this->nm_limpa_alfa($this->opcion_2); }
      if (isset($this->opcion_3)) { $this->nm_limpa_alfa($this->opcion_3); }
      if (isset($this->opcion_4)) { $this->nm_limpa_alfa($this->opcion_4); }
      if (isset($this->respuesta)) { $this->nm_limpa_alfa($this->respuesta); }
      if (isset($this->tipopregunta)) { $this->nm_limpa_alfa($this->tipopregunta); }
      if ($nm_opc_lookup == "lookup")
      { 
          if ($GLOBALS['F'] == "id_curso")
          { 
              $nm_parms   = substr($GLOBALS['P0'], 1, strlen($GLOBALS['P0']) - 2);
              $array_vars = explode(",", $nm_parms);
              $this->id_curso = $array_vars[0];
              $id_curso       = $this->id_curso;
              nm_limpa_numero($id_curso, $this->field_config['id_curso']['symbol_grp']); 
              $this->id_curso       = $id_curso;
              $this->lookup_id_curso($conteudo);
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
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "sig")
          { 
              $this->sc_btn_sig();
          } 
          if ($nm_call_php == "fin")
          { 
              $this->sc_btn_fin();
          } 
          if ($nm_call_php == "ant")
          { 
              $this->sc_btn_ant();
          } 
          $this->NM_close_db(); 
          exit;
      } 
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_curso
      $this->field_config['id_curso']               = array();
      $this->field_config['id_curso']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_curso']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_curso']['symbol_dec'] = '';
      $this->field_config['id_curso']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_curso']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- pregunta_no
      $this->field_config['pregunta_no']               = array();
      $this->field_config['pregunta_no']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['pregunta_no']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['pregunta_no']['symbol_dec'] = '';
      $this->field_config['pregunta_no']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['pregunta_no']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id_t
      $this->field_config['id_t']               = array();
      $this->field_config['id_t']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_t']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_t']['symbol_dec'] = '';
      $this->field_config['id_t']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_t']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- evalnum
      $this->field_config['evalnum']               = array();
      $this->field_config['evalnum']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['evalnum']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['evalnum']['symbol_dec'] = '';
      $this->field_config['evalnum']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['evalnum']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Gera_log_access'] = false;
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
          if ('validate_id_curso' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_curso');
          }
          if ('validate_tipopregunta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipopregunta');
          }
          if ('validate_pregunta_no' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pregunta_no');
          }
          if ('validate_texto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'texto');
          }
          if ('validate_respuesta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'respuesta');
          }
          if ('validate_opcion_1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'opcion_1');
          }
          if ('validate_opcion_2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'opcion_2');
          }
          if ('validate_opcion_3' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'opcion_3');
          }
          if ('validate_opcion_4' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'opcion_4');
          }
          if ('validate_prueba' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'prueba');
          }
          if ('validate_check_1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'check_1');
          }
          if ('validate_check_2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'check_2');
          }
          if ('validate_check_3' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'check_3');
          }
          if ('validate_check_4' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'check_4');
          }
          if ('validate_resredac' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resredac');
          }
          form_evaluacion_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->check_1))
          {
              $x = 0; 
              $this->check_1_1 = $this->check_1;
              $this->check_1 = ""; 
              if ($this->check_1_1 != "") 
              { 
                  foreach ($this->check_1_1 as $dados_check_1_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->check_1 .= ";";
                      } 
                      $this->check_1 .= $dados_check_1_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->check_2))
          {
              $x = 0; 
              $this->check_2_1 = $this->check_2;
              $this->check_2 = ""; 
              if ($this->check_2_1 != "") 
              { 
                  foreach ($this->check_2_1 as $dados_check_2_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->check_2 .= ";";
                      } 
                      $this->check_2 .= $dados_check_2_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->check_3))
          {
              $x = 0; 
              $this->check_3_1 = $this->check_3;
              $this->check_3 = ""; 
              if ($this->check_3_1 != "") 
              { 
                  foreach ($this->check_3_1 as $dados_check_3_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->check_3 .= ";";
                      } 
                      $this->check_3 .= $dados_check_3_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->check_4))
          {
              $x = 0; 
              $this->check_4_1 = $this->check_4;
              $this->check_4 = ""; 
              if ($this->check_4_1 != "") 
              { 
                  foreach ($this->check_4_1 as $dados_check_4_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->check_4 .= ";";
                      } 
                      $this->check_4 .= $dados_check_4_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_evaluacion_mob_pack_ajax_response();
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
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_evaluacion_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_evaluacion_mob_pack_ajax_response();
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
          form_evaluacion_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_evaluacion_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_evaluacion_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_evaluacion_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_evaluacion_mob_pack_ajax_response();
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
   function lookup_id_curso(&$conteudo)
   {
      global  $id_curso;
      $this->nm_tira_formatacao();
      $this->formatado = false;
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
      { 
          $GLOBALS["NM_ERRO_IBASE"] = 1;  
      } 
      $nm_comando = "SELECT nombre_curso 
FROM contenido 
WHERE id_contenido = $this->id_curso 
ORDER BY nombre_curso"; 
      if ($this->id_curso == "")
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
      $this->nm_formatar_campos();
   }
   function sc_btn_sig() 
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;
 
     ob_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
 <head>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

      if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
      {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
      }

?>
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "form_evaluacion_mob.php";
      nm_limpa_numero($this->id_curso, $this->field_config['id_curso']['symbol_grp']) ; 
      nm_limpa_numero($this->pregunta_no, $this->field_config['pregunta_no']['symbol_grp']) ; 
      $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($this->sc_temp_tipo3)) {$this->sc_temp_tipo3 = (isset($_SESSION['tipo3'])) ? $_SESSION['tipo3'] : "";}
       $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';



if ($this->tipopregunta ==1)
	{
	if (empty($this->opcion_1 ))
		{
		$r1 = "0";
		$s1 = "";
		}
	else
		{
		$r1 = "1";
		$s1 = "1";
		}
	
	if (empty($this->opcion_2 ))
		{
		$r2 = "0";
		$s2 = "";
		}
	else
		{
		$r2 = "1";
		$s2 = "2";
		}
	
	if (empty($this->opcion_3 ))
		{
		$r3 = "0";
		$s3 = "";
		}
	else
		{
		$r3 = "1";
		$s3 = "3";
		}

	if (empty($this->opcion_4 ))
		{
		$r4 = "0";
		$s4 = "";
		}
	else
		{
		$r4 = "1";
		$s4 = "4";
		}
	}

if ($this->tipopregunta ==2)
	{
	if (empty($this->check_1 ))
		{
		$r1 = "0";
		$s1 = "";
		}
	else
		{
		$r1 = "1";
		$s1 = "1";
		}

	if (empty($this->check_2 ))
		{
		$r2 = "0";
		$s2 = "";
		}
	else
		{
		$r2 = "1";
		$s2 = "2";
		}
	
	if (empty($this->check_3 ))
		{
		$r3 = "0";
		$s3 = "";
		}
	else
		{
		$r3 = "1";
		$s3 = "3";
		}
	if (empty($this->check_4 ))
		{
		$r4 = "0";
		$s4 = "";
		}
	else
		{
		$r4 = "1";
		$s4 = "4";
		}
	}

$answer = "$r1$r2$r3$r4";

$ar = array($s1,$s2,$s3,$s4);
$ans = implode(';', array_filter($ar, function($v){ return $v !== ""; })); 





 
      $nm_select = "select id_t,pregunta_no from evaluacion where id_curso=$this->id_curso  and id_t>$this->id_t  and evalnum = $this->evalnum  ORDER BY id_t ASC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_curso != "" && $this->id_t != "" && $this->evalnum != "")
     { 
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
     } 
;
$numero=$this->ds[0][0];
$pre_numero=$this->ds[0][1];
$num  = $pre_numero -1;	

 
      $nm_select = "select count(id_t) from evaluacion where id_curso=$this->id_curso  and evalnum = $this->evalnum "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->numpreg = array();
     if ($this->id_curso != "" && $this->evalnum != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->numpreg[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->numpreg = false;
          $this->numpreg_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$numpreguntas = $this->numpreg[0][0];



if($ans == $this->respuesta )
	{
	$cal = 100/$numpreguntas;
	}
else
	{
	$cal = 0;
	}

if ($this->tipopregunta ==3)
	{
	$answer = $this->resredac ;
	$this->sc_temp_tipo3=1;
	}


$check_table = 'examen';    
$check_where = "pregunta = $num and id_curso = $this->id_curso  and id_estudiante = '$this->sc_temp_usr_login' and numeval = $this->evalnum "; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($this->dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $this->dataset )
{
}
elseif ($this->dataset->EOF)
{
$insert_table  = 'examen';      
$insert_fields = array(   
     'id_curso' => "'$this->id_curso'",
     'pregunta' => "'$this->pregunta_no'",
	 'id_estudiante' => "'$this->sc_temp_usr_login'",
	 'respuesta' => "'$answer'", 
	 'resultado' => "'$cal'", 
	'tipo_pregunta' => "'$this->tipopregunta'",
	'numeval' => "'$this->evalnum'",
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
                form_evaluacion_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

}
else
{


$update_table  = 'examen';      
$update_where  = "pregunta = $num and id_curso = $this->id_curso  and id_estudiante = '$this->sc_temp_usr_login' and numeval = $this->evalnum "; 
$update_fields = array(   
     "respuesta = '$answer'",
	 "resultado = '$cal'",
      );

$update_sql = 'UPDATE ' . $update_table
    . ' SET '   . implode(', ', $update_fields)
    . ' WHERE ' . $update_where;

     $nm_select = $update_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_evaluacion_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}


?>
   <script>
document.location.href = "../form_evaluacion/form_evaluacion.php?parm_eva=<?php echo $numero?>"; 
</script>
   
 <?php
if (isset($this->sc_temp_tipo3)) { $_SESSION['tipo3'] = $this->sc_temp_tipo3;}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off'; 
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>"/>
      <input type=hidden name="id_t" value="<?php echo $this->form_encode_input($this->id_t) ?>"/>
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
   function sc_btn_fin() 
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;
 
     ob_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
 <head>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

      if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
      {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
      }

?>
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "form_evaluacion_mob.php";
      nm_limpa_numero($this->id_curso, $this->field_config['id_curso']['symbol_grp']) ; 
      nm_limpa_numero($this->pregunta_no, $this->field_config['pregunta_no']['symbol_grp']) ; 
      $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($this->sc_temp_tipo3)) {$this->sc_temp_tipo3 = (isset($_SESSION['tipo3'])) ? $_SESSION['tipo3'] : "";}
if (!isset($this->sc_temp_programa)) {$this->sc_temp_programa = (isset($_SESSION['programa'])) ? $_SESSION['programa'] : "";}
       $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';


if ($this->tipopregunta ==1)
	{
	if (empty($this->opcion_1 ))
		{
		$r1 = "0";
		$s1 = "";
		}
	else
		{
		$r1 = "1";
		$s1 = "1";
		}
	
	if (empty($this->opcion_2 ))
		{
		$r2 = "0";
		$s2 = "";
		}
	else
		{
		$r2 = "1";
		$s2 = "2";
		}
	
	if (empty($this->opcion_3 ))
		{
		$r3 = "0";
		$s3 = "";
		}
	else
		{
		$r3 = "1";
		$s3 = "3";
		}

	if (empty($this->opcion_4 ))
		{
		$r4 = "0";
		$s4 = "";
		}
	else
		{
		$r4 = "1";
		$s4 = "4";
		}
	}

if ($this->tipopregunta ==2)
	{
	if (empty($this->check_1 ))
		{
		$r1 = "0";
		$s1 = "";
		}
	else
		{
		$r1 = "1";
		$s1 = "1";
		}

	if (empty($this->check_2 ))
		{
		$r2 = "0";
		$s2 = "";
		}
	else
		{
		$r2 = "1";
		$s2 = "2";
		}
	
	if (empty($this->check_3 ))
		{
		$r3 = "0";
		$s3 = "";
		}
	else
		{
		$r3 = "1";
		$s3 = "3";
		}
	if (empty($this->check_4 ))
		{
		$r4 = "0";
		$s4 = "";
		}
	else
		{
		$r4 = "1";
		$s4 = "4";
		}
	}

$answer = "$r1$r2$r3$r4";

$ar = array($s1,$s2,$s3,$s4);
$ans = implode(';', array_filter($ar, function($v){ return $v !== ""; })); 

 
      $nm_select = "select count(id_t) from evaluacion where id_curso=$this->id_curso  and evalnum = $this->evalnum  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->numpreg = array();
     if ($this->id_curso != "" && $this->evalnum != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->numpreg[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->numpreg = false;
          $this->numpreg_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$numpreguntas = $this->numpreg[0][0];

if($ans == $this->respuesta )
	{
	$cal = 100/$numpreguntas;
	}
else
	{
	$cal = 0;
	}

if ($this->tipopregunta ==3)
	{
	$answer = $this->resredac ;
	$this->sc_temp_tipo3=1;
	}


 
      $nm_select = "select pregunta_no from evaluacion where id_curso=$this->id_curso  and id_t=$this->id_t  and evalnum = $this->evalnum  ORDER BY id_t"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_curso != "" && $this->id_t != "" && $this->evalnum != "")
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
$num  = $this->ds[0][0];	


$check_table = 'examen';    
$check_where = "pregunta = $num and id_curso = $this->id_curso  and id_estudiante = '$this->sc_temp_usr_login' and numeval = $this->evalnum "; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($this->dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $this->dataset )
{
}
elseif ($this->dataset->EOF)
{
$insert_table  = 'examen';      
$insert_fields = array(   
     'id_curso' => "'$this->id_curso'",
     'pregunta' => "'$this->pregunta_no'",
	 'id_estudiante' => "'$this->sc_temp_usr_login'",
	 'respuesta' => "'$answer'", 
	 'resultado' => "'$cal'",
	'tipo_pregunta' => "'$this->tipopregunta'",
	'numeval' => "'$this->evalnum'",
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
                form_evaluacion_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

}
else
{


$update_table  = 'examen';      
$update_where  = "pregunta = $num and id_curso = $this->id_curso  and id_estudiante = '$this->sc_temp_usr_login' and numeval = $this->evalnum "; 
$update_fields = array(   
     "respuesta = '$answer'",
	 "resultado = '$cal'",
      );

$update_sql = 'UPDATE ' . $update_table
    . ' SET '   . implode(', ', $update_fields)
    . ' WHERE ' . $update_where;

     $nm_select = $update_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_evaluacion_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}



 
      $nm_select = "select name from sec_users where login='$this->sc_temp_usr_login'"; 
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

$emplea=$this->ds[0][0];

 
      $nm_select = "select SUM(resultado) from examen where id_curso= $this->id_curso  and id_estudiante = '$this->sc_temp_usr_login' and tipo_pregunta <> 3 and numeval = $this->evalnum "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscal = array();
     if ($this->id_curso != "" && $this->evalnum != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dscal[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscal = false;
          $this->dscal_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$califica = $this->dscal[0][0];


$update_table  = 'registro';      
$update_where  = "id_programacion = '$this->sc_temp_programa' and id_estudiante = $emplea"; 
$update_fields = array(   
     "calificacion = '$califica'",
	 );

$update_sql = 'UPDATE ' . $update_table
    . ' SET '   . implode(', ', $update_fields)
    . ' WHERE ' . $update_where;

     $nm_select = $update_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_evaluacion_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 if (isset($this->sc_temp_programa)) { $_SESSION['programa'] = $this->sc_temp_programa;}
 if (isset($this->sc_temp_tipo3)) { $_SESSION['tipo3'] = $this->sc_temp_tipo3;}
 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('interfaz') . "/", $this->nm_location, "parametro1?#?" . NM_encode_input($this->sc_temp_programa) . "?@?" . "parametro2?#?" . NM_encode_input($emplea) . "?@?" . "parametro3?#?" . NM_encode_input($this->sc_temp_tipo3) . "?@?","_parent", '', 440, 630);
 };
if (isset($this->sc_temp_programa)) { $_SESSION['programa'] = $this->sc_temp_programa;}
if (isset($this->sc_temp_tipo3)) { $_SESSION['tipo3'] = $this->sc_temp_tipo3;}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off'; 
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>"/>
      <input type=hidden name="id_t" value="<?php echo $this->form_encode_input($this->id_t) ?>"/>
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
   function sc_btn_ant() 
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;
 
     ob_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
 <head>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

      if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
      {
?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
      }

?>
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "form_evaluacion_mob.php";
      nm_limpa_numero($this->id_curso, $this->field_config['id_curso']['symbol_grp']) ; 
      nm_limpa_numero($this->pregunta_no, $this->field_config['pregunta_no']['symbol_grp']) ; 
      $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($this->sc_temp_tipo3)) {$this->sc_temp_tipo3 = (isset($_SESSION['tipo3'])) ? $_SESSION['tipo3'] : "";}
       $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';
if ($this->tipopregunta ==1)
	{
	if (empty($this->opcion_1 ))
		$r1 = "0";
	else
		$r1 = "1";

	if (empty($this->opcion_2 ))
		$r2 = "0";
	else
		$r2 = "1";

	if (empty($this->opcion_3 ))
		$r3 = "0";
	else
		$r3 = "1";

	if (empty($this->opcion_4 ))
		$r4 = "0";
	else
		$r4 = "1";
	}

if ($this->tipopregunta ==2)
	{
	if (empty($this->check_1 ))
		$r1 = "0";
	else
		$r1 = "1";

	if (empty($this->check_2 ))
		$r2 = "0";
	else
		$r2 = "1";

	if (empty($this->check_3 ))
		$r3 = "0";
	else
		$r3 = "1";

	if (empty($this->check_4 ))
		$r4 = "0";
	else
		$r4 = "1";
	}

$answer = "$r1$r2$r3$r4";

if ($this->tipopregunta ==3)
	{
	$answer = $this->resredac ;
	$this->sc_temp_tipo3=1;
	}


 
      $nm_select = "select id_t,pregunta_no from evaluacion where id_curso=$this->id_curso  and id_t<$this->id_t  and evalnum = $this->evalnum  ORDER BY id_t DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_curso != "" && $this->id_t != "" && $this->evalnum != "")
     { 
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
     } 
;
$numero=$this->ds[0][0];
$pre_numero=$this->ds[0][1];
$num  = $pre_numero +1;	


$check_table = 'examen';    
$check_where = "pregunta = $num and id_curso = $this->id_curso  and id_estudiante = '$this->sc_temp_usr_login' and numeval = $this->evalnum " ; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($this->dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $this->dataset )
{
}
elseif ($this->dataset->EOF)
{
$insert_table  = 'examen';      
$insert_fields = array(   
     'id_curso' => "'$this->id_curso'",
     'pregunta' => "'$this->pregunta_no'",
	 'id_estudiante' => "'$this->sc_temp_usr_login'",
	 'respuesta' => "'$answer'", 
	'tipo_pregunta' => "'$this->tipopregunta'",
	'numeval' => "'$this->evalnum'",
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
                form_evaluacion_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

}
else
{


$update_table  = 'examen';      
$update_where  = "pregunta = $num and id_curso = $this->id_curso  and id_estudiante = '$this->sc_temp_usr_login' and numeval = $this->evalnum "; 
$update_fields = array(   
     "respuesta = '$answer'",
      );

$update_sql = 'UPDATE ' . $update_table
    . ' SET '   . implode(', ', $update_fields)
    . ' WHERE ' . $update_where;

     $nm_select = $update_sql; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_evaluacion_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}


?>
   <script>
document.location.href = "../form_evaluacion/form_evaluacion.php?parm_eva=<?php echo $numero?>";    
</script>
   
 <?php
if (isset($this->sc_temp_tipo3)) { $_SESSION['tipo3'] = $this->sc_temp_tipo3;}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off'; 
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>"/>
      <input type=hidden name="id_t" value="<?php echo $this->form_encode_input($this->id_t) ?>"/>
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
           case 'id_curso':
               return "Curso";
               break;
           case 'tipopregunta':
               return "Tipo de pregunta";
               break;
           case 'pregunta_no':
               return "Pregunta No";
               break;
           case 'texto':
               return "";
               break;
           case 'respuesta':
               return "Respuesta";
               break;
           case 'opcion_1':
               return "Opción 1";
               break;
           case 'opcion_2':
               return "Opción 2";
               break;
           case 'opcion_3':
               return "Opción 3";
               break;
           case 'opcion_4':
               return "Opción 4";
               break;
           case 'prueba':
               return "prueba";
               break;
           case 'check_1':
               return "Opción 1";
               break;
           case 'check_2':
               return "Opción 2";
               break;
           case 'check_3':
               return "Opción 3";
               break;
           case 'check_4':
               return "Opción 4";
               break;
           case 'resredac':
               return "";
               break;
           case 'id_t':
               return "Id T";
               break;
           case 'autor':
               return "Autor";
               break;
           case 'evalnum':
               return "Evalnum";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_evaluacion_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_evaluacion_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_evaluacion_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_evaluacion_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id_curso' == $filtro)
        $this->ValidateField_id_curso($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipopregunta' == $filtro)
        $this->ValidateField_tipopregunta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pregunta_no' == $filtro)
        $this->ValidateField_pregunta_no($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'texto' == $filtro)
        $this->ValidateField_texto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'respuesta' == $filtro)
        $this->ValidateField_respuesta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'opcion_1' == $filtro)
        $this->ValidateField_opcion_1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'opcion_2' == $filtro)
        $this->ValidateField_opcion_2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'opcion_3' == $filtro)
        $this->ValidateField_opcion_3($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'opcion_4' == $filtro)
        $this->ValidateField_opcion_4($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'prueba' == $filtro)
        $this->ValidateField_prueba($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'check_1' == $filtro)
        $this->ValidateField_check_1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'check_2' == $filtro)
        $this->ValidateField_check_2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'check_3' == $filtro)
        $this->ValidateField_check_3($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'check_4' == $filtro)
        $this->ValidateField_check_4($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resredac' == $filtro)
        $this->ValidateField_resredac($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id_curso(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id_curso == "")  
      { 
          $this->id_curso = 0;
          $this->sc_force_zero[] = 'id_curso';
      } 
      nm_limpa_numero($this->id_curso, $this->field_config['id_curso']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->id_curso != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_curso) > $iTestSize)  
              { 
                  $Campos_Crit .= "Curso: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_curso']))
                  {
                      $Campos_Erros['id_curso'] = array();
                  }
                  $Campos_Erros['id_curso'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_curso']) || !is_array($this->NM_ajax_info['errList']['id_curso']))
                  {
                      $this->NM_ajax_info['errList']['id_curso'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_curso'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_curso, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Curso; " ; 
                  if (!isset($Campos_Erros['id_curso']))
                  {
                      $Campos_Erros['id_curso'] = array();
                  }
                  $Campos_Erros['id_curso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_curso']) || !is_array($this->NM_ajax_info['errList']['id_curso']))
                  {
                      $this->NM_ajax_info['errList']['id_curso'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_curso'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id_curso

    function ValidateField_tipopregunta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipopregunta == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->tipopregunta == "")  
      { 
          $this->tipopregunta = 0;
          $this->sc_force_zero[] = 'tipopregunta';
      } 
    } // ValidateField_tipopregunta

    function ValidateField_pregunta_no(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->pregunta_no == "")  
      { 
          $this->pregunta_no = 0;
          $this->sc_force_zero[] = 'pregunta_no';
      } 
      nm_limpa_numero($this->pregunta_no, $this->field_config['pregunta_no']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->pregunta_no != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->pregunta_no) > $iTestSize)  
              { 
                  $Campos_Crit .= "Pregunta No: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['pregunta_no']))
                  {
                      $Campos_Erros['pregunta_no'] = array();
                  }
                  $Campos_Erros['pregunta_no'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['pregunta_no']) || !is_array($this->NM_ajax_info['errList']['pregunta_no']))
                  {
                      $this->NM_ajax_info['errList']['pregunta_no'] = array();
                  }
                  $this->NM_ajax_info['errList']['pregunta_no'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->pregunta_no, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Pregunta No; " ; 
                  if (!isset($Campos_Erros['pregunta_no']))
                  {
                      $Campos_Erros['pregunta_no'] = array();
                  }
                  $Campos_Erros['pregunta_no'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['pregunta_no']) || !is_array($this->NM_ajax_info['errList']['pregunta_no']))
                  {
                      $this->NM_ajax_info['errList']['pregunta_no'] = array();
                  }
                  $this->NM_ajax_info['errList']['pregunta_no'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_pregunta_no

    function ValidateField_texto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->texto) > 32767) 
          { 
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['texto']))
              {
                  $Campos_Erros['texto'] = array();
              }
              $Campos_Erros['texto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['texto']) || !is_array($this->NM_ajax_info['errList']['texto']))
              {
                  $this->NM_ajax_info['errList']['texto'] = array();
              }
              $this->NM_ajax_info['errList']['texto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_texto

    function ValidateField_respuesta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->respuesta) > 20) 
          { 
              $Campos_Crit .= "Respuesta " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['respuesta']))
              {
                  $Campos_Erros['respuesta'] = array();
              }
              $Campos_Erros['respuesta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['respuesta']) || !is_array($this->NM_ajax_info['errList']['respuesta']))
              {
                  $this->NM_ajax_info['errList']['respuesta'] = array();
              }
              $this->NM_ajax_info['errList']['respuesta'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_respuesta

    function ValidateField_opcion_1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->opcion_1 == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->opcion_1 != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']) && !in_array($this->opcion_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['opcion_1']))
              {
                  $Campos_Erros['opcion_1'] = array();
              }
              $Campos_Erros['opcion_1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['opcion_1']) || !is_array($this->NM_ajax_info['errList']['opcion_1']))
              {
                  $this->NM_ajax_info['errList']['opcion_1'] = array();
              }
              $this->NM_ajax_info['errList']['opcion_1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_opcion_1

    function ValidateField_opcion_2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->opcion_2 == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->opcion_2 != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']) && !in_array($this->opcion_2, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['opcion_2']))
              {
                  $Campos_Erros['opcion_2'] = array();
              }
              $Campos_Erros['opcion_2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['opcion_2']) || !is_array($this->NM_ajax_info['errList']['opcion_2']))
              {
                  $this->NM_ajax_info['errList']['opcion_2'] = array();
              }
              $this->NM_ajax_info['errList']['opcion_2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_opcion_2

    function ValidateField_opcion_3(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->opcion_3 == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->opcion_3 != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']) && !in_array($this->opcion_3, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['opcion_3']))
              {
                  $Campos_Erros['opcion_3'] = array();
              }
              $Campos_Erros['opcion_3'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['opcion_3']) || !is_array($this->NM_ajax_info['errList']['opcion_3']))
              {
                  $this->NM_ajax_info['errList']['opcion_3'] = array();
              }
              $this->NM_ajax_info['errList']['opcion_3'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_opcion_3

    function ValidateField_opcion_4(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->opcion_4 == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->opcion_4 != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']) && !in_array($this->opcion_4, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['opcion_4']))
              {
                  $Campos_Erros['opcion_4'] = array();
              }
              $Campos_Erros['opcion_4'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['opcion_4']) || !is_array($this->NM_ajax_info['errList']['opcion_4']))
              {
                  $this->NM_ajax_info['errList']['opcion_4'] = array();
              }
              $this->NM_ajax_info['errList']['opcion_4'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_opcion_4

    function ValidateField_prueba(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->prueba) > 20) 
          { 
              $Campos_Crit .= "prueba " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['prueba']))
              {
                  $Campos_Erros['prueba'] = array();
              }
              $Campos_Erros['prueba'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['prueba']) || !is_array($this->NM_ajax_info['errList']['prueba']))
              {
                  $this->NM_ajax_info['errList']['prueba'] = array();
              }
              $this->NM_ajax_info['errList']['prueba'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
      $Teste_trab = "";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8")
      {
          $Teste_trab = NM_conv_charset($Teste_trab, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
;
      $Teste_trab = $Teste_trab . chr(10) . chr(13) ; 
      $Teste_compara = $this->prueba ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $Teste_critica = 0 ; 
          for ($x = 0; $x < mb_strlen($this->prueba, $_SESSION['scriptcase']['charset']); $x++) 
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
              $Campos_Crit .= "prueba " . $this->Ini->Nm_lang['lang_errm_ivch']; 
              if (!isset($Campos_Erros['prueba']))
              {
                  $Campos_Erros['prueba'] = array();
              }
              $Campos_Erros['prueba'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
              if (!isset($this->NM_ajax_info['errList']['prueba']) || !is_array($this->NM_ajax_info['errList']['prueba']))
              {
                  $this->NM_ajax_info['errList']['prueba'] = array();
              }
              $this->NM_ajax_info['errList']['prueba'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
          } 
      } 
    } // ValidateField_prueba

    function ValidateField_check_1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->check_1) && !is_array($this->check_1))
      {
          $this->check_1 = explode(";", $this->check_1);
      }
      if (is_array($this->check_1))
      {
          $x = 0; 
          $this->check_1_1 = array(); 
          foreach ($this->check_1 as $ind => $dados_check_1_1 ) 
          {
              if ($dados_check_1_1 != "") 
              {
                  $this->check_1_1[] = $dados_check_1_1;
              } 
          } 
          $this->check_1 = ""; 
          if ($this->check_1_1 != "") 
          { 
              foreach ($this->check_1_1 as $dados_check_1_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->check_1 .= ";";
                       } 
                       $this->check_1 .= $dados_check_1_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']) && !in_array($dados_check_1_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']))
                       {
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['check_1']))
                           {
                               $Campos_Erros['check_1'] = array();
                           }
                           $Campos_Erros['check_1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['check_1']) || !is_array($this->NM_ajax_info['errList']['check_1']))
                           {
                               $this->NM_ajax_info['errList']['check_1'] = array();
                           }
                           $this->NM_ajax_info['errList']['check_1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
    } // ValidateField_check_1

    function ValidateField_check_2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->check_2) && !is_array($this->check_2))
      {
          $this->check_2 = explode(";", $this->check_2);
      }
      if (is_array($this->check_2))
      {
          $x = 0; 
          $this->check_2_1 = array(); 
          foreach ($this->check_2 as $ind => $dados_check_2_1 ) 
          {
              if ($dados_check_2_1 != "") 
              {
                  $this->check_2_1[] = $dados_check_2_1;
              } 
          } 
          $this->check_2 = ""; 
          if ($this->check_2_1 != "") 
          { 
              foreach ($this->check_2_1 as $dados_check_2_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->check_2 .= ";";
                       } 
                       $this->check_2 .= $dados_check_2_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']) && !in_array($dados_check_2_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']))
                       {
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['check_2']))
                           {
                               $Campos_Erros['check_2'] = array();
                           }
                           $Campos_Erros['check_2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['check_2']) || !is_array($this->NM_ajax_info['errList']['check_2']))
                           {
                               $this->NM_ajax_info['errList']['check_2'] = array();
                           }
                           $this->NM_ajax_info['errList']['check_2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
    } // ValidateField_check_2

    function ValidateField_check_3(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->check_3) && !is_array($this->check_3))
      {
          $this->check_3 = explode(";", $this->check_3);
      }
      if (is_array($this->check_3))
      {
          $x = 0; 
          $this->check_3_1 = array(); 
          foreach ($this->check_3 as $ind => $dados_check_3_1 ) 
          {
              if ($dados_check_3_1 != "") 
              {
                  $this->check_3_1[] = $dados_check_3_1;
              } 
          } 
          $this->check_3 = ""; 
          if ($this->check_3_1 != "") 
          { 
              foreach ($this->check_3_1 as $dados_check_3_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->check_3 .= ";";
                       } 
                       $this->check_3 .= $dados_check_3_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']) && !in_array($dados_check_3_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']))
                       {
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['check_3']))
                           {
                               $Campos_Erros['check_3'] = array();
                           }
                           $Campos_Erros['check_3'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['check_3']) || !is_array($this->NM_ajax_info['errList']['check_3']))
                           {
                               $this->NM_ajax_info['errList']['check_3'] = array();
                           }
                           $this->NM_ajax_info['errList']['check_3'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
    } // ValidateField_check_3

    function ValidateField_check_4(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->check_4) && !is_array($this->check_4))
      {
          $this->check_4 = explode(";", $this->check_4);
      }
      if (is_array($this->check_4))
      {
          $x = 0; 
          $this->check_4_1 = array(); 
          foreach ($this->check_4 as $ind => $dados_check_4_1 ) 
          {
              if ($dados_check_4_1 != "") 
              {
                  $this->check_4_1[] = $dados_check_4_1;
              } 
          } 
          $this->check_4 = ""; 
          if ($this->check_4_1 != "") 
          { 
              foreach ($this->check_4_1 as $dados_check_4_1 ) 
              { 
                       if ($x != 0)
                       { 
                           $this->check_4 .= ";";
                       } 
                       $this->check_4 .= $dados_check_4_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']) && !in_array($dados_check_4_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']))
                       {
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['check_4']))
                           {
                               $Campos_Erros['check_4'] = array();
                           }
                           $Campos_Erros['check_4'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['check_4']) || !is_array($this->NM_ajax_info['errList']['check_4']))
                           {
                               $this->NM_ajax_info['errList']['check_4'] = array();
                           }
                           $this->NM_ajax_info['errList']['check_4'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
              } 
          } 
      } 
    } // ValidateField_check_4

    function ValidateField_resredac(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->resredac) > 1200) 
          { 
              $Campos_Crit .= " " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 1200 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['resredac']))
              {
                  $Campos_Erros['resredac'] = array();
              }
              $Campos_Erros['resredac'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 1200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['resredac']) || !is_array($this->NM_ajax_info['errList']['resredac']))
              {
                  $this->NM_ajax_info['errList']['resredac'] = array();
              }
              $this->NM_ajax_info['errList']['resredac'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 1200 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_resredac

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
    $this->nmgp_dados_form['id_curso'] = $this->id_curso;
    $this->nmgp_dados_form['tipopregunta'] = $this->tipopregunta;
    $this->nmgp_dados_form['pregunta_no'] = $this->pregunta_no;
    $this->nmgp_dados_form['texto'] = $this->texto;
    $this->nmgp_dados_form['respuesta'] = $this->respuesta;
    $this->nmgp_dados_form['opcion_1'] = $this->opcion_1;
    $this->nmgp_dados_form['opcion_2'] = $this->opcion_2;
    $this->nmgp_dados_form['opcion_3'] = $this->opcion_3;
    $this->nmgp_dados_form['opcion_4'] = $this->opcion_4;
    $this->nmgp_dados_form['prueba'] = $this->prueba;
    $this->nmgp_dados_form['check_1'] = $this->check_1;
    $this->nmgp_dados_form['check_2'] = $this->check_2;
    $this->nmgp_dados_form['check_3'] = $this->check_3;
    $this->nmgp_dados_form['check_4'] = $this->check_4;
    $this->nmgp_dados_form['resredac'] = $this->resredac;
    $this->nmgp_dados_form['id_t'] = $this->id_t;
    $this->nmgp_dados_form['autor'] = $this->autor;
    $this->nmgp_dados_form['evalnum'] = $this->evalnum;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->id_curso, $this->field_config['id_curso']['symbol_grp']) ; 
      nm_limpa_numero($this->pregunta_no, $this->field_config['pregunta_no']['symbol_grp']) ; 
      nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
      nm_limpa_numero($this->evalnum, $this->field_config['evalnum']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_curso")
      {
          nm_limpa_numero($this->id_curso, $this->field_config['id_curso']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "pregunta_no")
      {
          nm_limpa_numero($this->pregunta_no, $this->field_config['pregunta_no']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id_t")
      {
          nm_limpa_numero($this->id_t, $this->field_config['id_t']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "evalnum")
      {
          nm_limpa_numero($this->evalnum, $this->field_config['evalnum']['symbol_grp']) ; 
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
      if ('' !== $this->id_curso || (!empty($format_fields) && isset($format_fields['id_curso'])))
      {
          nmgp_Form_Num_Val($this->id_curso, $this->field_config['id_curso']['symbol_grp'], $this->field_config['id_curso']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id_curso']['symbol_fmt']) ; 
      }
      if ('' !== $this->pregunta_no || (!empty($format_fields) && isset($format_fields['pregunta_no'])))
      {
          nmgp_Form_Num_Val($this->pregunta_no, $this->field_config['pregunta_no']['symbol_grp'], $this->field_config['pregunta_no']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['pregunta_no']['symbol_fmt']) ; 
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
          $this->ajax_return_values_id_curso();
          $this->ajax_return_values_tipopregunta();
          $this->ajax_return_values_pregunta_no();
          $this->ajax_return_values_texto();
          $this->ajax_return_values_respuesta();
          $this->ajax_return_values_opcion_1();
          $this->ajax_return_values_opcion_2();
          $this->ajax_return_values_opcion_3();
          $this->ajax_return_values_opcion_4();
          $this->ajax_return_values_prueba();
          $this->ajax_return_values_check_1();
          $this->ajax_return_values_check_2();
          $this->ajax_return_values_check_3();
          $this->ajax_return_values_check_4();
          $this->ajax_return_values_resredac();
          $this->ajax_return_values_id_t();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_t']['keyVal'] = form_evaluacion_mob_pack_protect_string($this->nmgp_dados_form['id_t']);
          }
   } // ajax_return_values

          //----- id_curso
   function ajax_return_values_id_curso($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_curso", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_curso);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_curso'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
              $orig_id_curso = $this->id_curso;
              $id_curso      = $this->id_curso;
              nm_limpa_numero($id_curso, $this->field_config['id_curso']['symbol_grp']); 
              $this->id_curso = $id_curso;
              $this->lookup_id_curso($conteudo);
              $this->id_curso = $orig_id_curso;
              $this->NM_ajax_info['fldList']['id_curso']['lookupCons'] = form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($conteudo));
          }
   }

          //----- tipopregunta
   function ajax_return_values_tipopregunta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipopregunta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipopregunta);
              $aLookup = array();
              $this->_tmp_lookup_tipopregunta = $this->tipopregunta;

$aLookup[] = array(form_evaluacion_mob_pack_protect_string('1') => form_evaluacion_mob_pack_protect_string("Respuesta Unica"));
$aLookup[] = array(form_evaluacion_mob_pack_protect_string('2') => form_evaluacion_mob_pack_protect_string("Multiple Respuesta"));
$aLookup[] = array(form_evaluacion_mob_pack_protect_string('3') => form_evaluacion_mob_pack_protect_string("Redactar respuesta"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_tipopregunta'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_tipopregunta'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_tipopregunta'][] = '3';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipopregunta\"";
          if (isset($this->NM_ajax_info['select_html']['tipopregunta']) && !empty($this->NM_ajax_info['select_html']['tipopregunta']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipopregunta'];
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

                  if ($this->tipopregunta == $sValue)
                  {
                      $this->_tmp_lookup_tipopregunta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipopregunta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipopregunta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipopregunta']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipopregunta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipopregunta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipopregunta']['labList'] = $aLabel;
          }
   }

          //----- pregunta_no
   function ajax_return_values_pregunta_no($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pregunta_no", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pregunta_no);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['pregunta_no'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- texto
   function ajax_return_values_texto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("texto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->texto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['texto'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- respuesta
   function ajax_return_values_respuesta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("respuesta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->respuesta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['respuesta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- opcion_1
   function ajax_return_values_opcion_1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("opcion_1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->opcion_1);
              $aLookup = array();
              $this->_tmp_lookup_opcion_1 = $this->opcion_1;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_1  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_1";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['opcion_1']) && !empty($this->NM_ajax_info['select_html']['opcion_1']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['opcion_1'];
          }
          $this->NM_ajax_info['fldList']['opcion_1'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['opcion_1']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['opcion_1']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['opcion_1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['opcion_1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['opcion_1']['labList'] = $aLabel;
          }
   }

          //----- opcion_2
   function ajax_return_values_opcion_2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("opcion_2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->opcion_2);
              $aLookup = array();
              $this->_tmp_lookup_opcion_2 = $this->opcion_2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_2  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_2";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['opcion_2']) && !empty($this->NM_ajax_info['select_html']['opcion_2']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['opcion_2'];
          }
          $this->NM_ajax_info['fldList']['opcion_2'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['opcion_2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['opcion_2']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['opcion_2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['opcion_2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['opcion_2']['labList'] = $aLabel;
          }
   }

          //----- opcion_3
   function ajax_return_values_opcion_3($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("opcion_3", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->opcion_3);
              $aLookup = array();
              $this->_tmp_lookup_opcion_3 = $this->opcion_3;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_3  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_3";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['opcion_3']) && !empty($this->NM_ajax_info['select_html']['opcion_3']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['opcion_3'];
          }
          $this->NM_ajax_info['fldList']['opcion_3'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['opcion_3']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['opcion_3']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['opcion_3']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['opcion_3']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['opcion_3']['labList'] = $aLabel;
          }
   }

          //----- opcion_4
   function ajax_return_values_opcion_4($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("opcion_4", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->opcion_4);
              $aLookup = array();
              $this->_tmp_lookup_opcion_4 = $this->opcion_4;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_4  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_4";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['opcion_4']) && !empty($this->NM_ajax_info['select_html']['opcion_4']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['opcion_4'];
          }
          $this->NM_ajax_info['fldList']['opcion_4'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['opcion_4']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['opcion_4']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['opcion_4']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['opcion_4']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['opcion_4']['labList'] = $aLabel;
          }
   }

          //----- prueba
   function ajax_return_values_prueba($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("prueba", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->prueba);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['prueba'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- check_1
   function ajax_return_values_check_1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("check_1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->check_1);
              $aLookup = array();
              $this->_tmp_lookup_check_1 = $this->check_1;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_1  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_1";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['check_1']) && !empty($this->NM_ajax_info['select_html']['check_1']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['check_1'];
          }
          $this->NM_ajax_info['fldList']['check_1'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-check_1',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['check_1']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['check_1']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['check_1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['check_1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['check_1']['labList'] = $aLabel;
          }
   }

          //----- check_2
   function ajax_return_values_check_2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("check_2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->check_2);
              $aLookup = array();
              $this->_tmp_lookup_check_2 = $this->check_2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_2  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_2";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['check_2']) && !empty($this->NM_ajax_info['select_html']['check_2']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['check_2'];
          }
          $this->NM_ajax_info['fldList']['check_2'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-check_2',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['check_2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['check_2']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['check_2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['check_2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['check_2']['labList'] = $aLabel;
          }
   }

          //----- check_3
   function ajax_return_values_check_3($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("check_3", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->check_3);
              $aLookup = array();
              $this->_tmp_lookup_check_3 = $this->check_3;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_3  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_3";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['check_3']) && !empty($this->NM_ajax_info['select_html']['check_3']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['check_3'];
          }
          $this->NM_ajax_info['fldList']['check_3'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-check_3',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['check_3']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['check_3']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['check_3']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['check_3']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['check_3']['labList'] = $aLabel;
          }
   }

          //----- check_4
   function ajax_return_values_check_4($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("check_4", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->check_4);
              $aLookup = array();
              $this->_tmp_lookup_check_4 = $this->check_4;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_4  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_4";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_evaluacion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['check_4']) && !empty($this->NM_ajax_info['select_html']['check_4']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['check_4'];
          }
          $this->NM_ajax_info['fldList']['check_4'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-check_4',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['check_4']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['check_4']['valList'][$i] = form_evaluacion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['check_4']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['check_4']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['check_4']['labList'] = $aLabel;
          }
   }

          //----- resredac
   function ajax_return_values_resredac($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resredac", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resredac);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['resredac'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- id_t
   function ajax_return_values_id_t($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_t", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_t);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_t'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_check_1 = $this->check_1;
    $original_check_2 = $this->check_2;
    $original_check_3 = $this->check_3;
    $original_check_4 = $this->check_4;
    $original_id_curso = $this->id_curso;
    $original_pregunta_no = $this->pregunta_no;
    $original_prueba = $this->prueba;
    $original_resredac = $this->resredac;
    $original_tipopregunta = $this->tipopregunta;
}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
       $_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';

 
      $nm_select = "SELECT respuesta FROM examen where ((id_curso=$this->id_curso ) and (pregunta = $this->pregunta_no ) and(id_estudiante = '$this->sc_temp_usr_login') and numeval = $this->evalnum )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds2 = array();
     if ($this->id_curso != "" && $this->pregunta_no != "" && $this->evalnum != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds2[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds2 = false;
          $this->ds2_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$resp = $this->ds2[0][0];


$this->prueba =$resp;



$arresp = str_split($resp,1);

	$this->check_1 =($this->id_t *$arresp[0]);
	$this->check_2 =($this->id_t *$arresp[1]);
	$this->check_3 =($this->id_t *$arresp[2]);
	$this->check_4 =($this->id_t *$arresp[3]);
	

$this->resredac  = $resp;
		  
		  
 
      $nm_select = "SELECT MAX(id_t) AS id FROM evaluacion where id_curso=$this->id_curso  and evalnum = $this->evalnum "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_curso != "" && $this->evalnum != "")
     { 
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
     } 
;

$ultimo=$this->ds[0][0];

if($ultimo==$this->id_t )
	{
		$this->NM_ajax_info['buttonDisplay']['sig'] = $this->nmgp_botoes["sig"] = "off";;
	}
else  
	{
		$this->NM_ajax_info['buttonDisplay']['sig'] = $this->nmgp_botoes["sig"] = "on";;
	
	}
	
	
 
      $nm_select = "SELECT MIN(id_t) AS id FROM evaluacion where id_curso=$this->id_curso "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds1 = array();
     if ($this->id_curso != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds1 = false;
          $this->ds1_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$primero=$this->ds1[0][0];


if($primero==$this->id_t )
	{
		$this->NM_ajax_info['buttonDisplay']['ant'] = $this->nmgp_botoes["ant"] = "off";;
	}
else  
	{
		$this->NM_ajax_info['buttonDisplay']['ant'] = $this->nmgp_botoes["ant"] = "on";;
	}



if($this->tipopregunta ==1)
	{	
	$this->Ini->nm_hidden_blocos[2] = "on"; $this->NM_ajax_info['blockDisplay']['2'] = 'on';
	$this->Ini->nm_hidden_blocos[3] = "off"; $this->NM_ajax_info['blockDisplay']['3'] = 'off';
	$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
		
	}
else
	{
	if ($this->tipopregunta ==2)
		{
		$this->Ini->nm_hidden_blocos[3] = "on"; $this->NM_ajax_info['blockDisplay']['3'] = 'on';
		$this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';
		$this->Ini->nm_hidden_blocos[4] = "off"; $this->NM_ajax_info['blockDisplay']['4'] = 'off';
		}
	else
		{
		$this->Ini->nm_hidden_blocos[4] = "on"; $this->NM_ajax_info['blockDisplay']['4'] = 'on';
		$this->Ini->nm_hidden_blocos[3] = "off"; $this->NM_ajax_info['blockDisplay']['3'] = 'off';
		$this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';
		}
	}


?>
   <script>
	   parent.document.getElementById('id-iframe-widget3').contentWindow.document.location.href = 
"../control/control.php"+"?bandera="+1+"";


</script>
   
 <?php
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_check_1 != $this->check_1 || (isset($bFlagRead_check_1) && $bFlagRead_check_1)))
    {
        $this->ajax_return_values_check_1(true);
    }
    if (($original_check_2 != $this->check_2 || (isset($bFlagRead_check_2) && $bFlagRead_check_2)))
    {
        $this->ajax_return_values_check_2(true);
    }
    if (($original_check_3 != $this->check_3 || (isset($bFlagRead_check_3) && $bFlagRead_check_3)))
    {
        $this->ajax_return_values_check_3(true);
    }
    if (($original_check_4 != $this->check_4 || (isset($bFlagRead_check_4) && $bFlagRead_check_4)))
    {
        $this->ajax_return_values_check_4(true);
    }
    if (($original_id_curso != $this->id_curso || (isset($bFlagRead_id_curso) && $bFlagRead_id_curso)))
    {
        $this->ajax_return_values_id_curso(true);
    }
    if (($original_pregunta_no != $this->pregunta_no || (isset($bFlagRead_pregunta_no) && $bFlagRead_pregunta_no)))
    {
        $this->ajax_return_values_pregunta_no(true);
    }
    if (($original_prueba != $this->prueba || (isset($bFlagRead_prueba) && $bFlagRead_prueba)))
    {
        $this->ajax_return_values_prueba(true);
    }
    if (($original_resredac != $this->resredac || (isset($bFlagRead_resredac) && $bFlagRead_resredac)))
    {
        $this->ajax_return_values_resredac(true);
    }
    if (($original_tipopregunta != $this->tipopregunta || (isset($bFlagRead_tipopregunta) && $bFlagRead_tipopregunta)))
    {
        $this->ajax_return_values_tipopregunta(true);
    }
}
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off'; 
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
      $SC_tem_cmp_update = true; 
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
      $NM_val_form['id_curso'] = $this->id_curso;
      $NM_val_form['tipopregunta'] = $this->tipopregunta;
      $NM_val_form['pregunta_no'] = $this->pregunta_no;
      $NM_val_form['texto'] = $this->texto;
      $NM_val_form['respuesta'] = $this->respuesta;
      $NM_val_form['opcion_1'] = $this->opcion_1;
      $NM_val_form['opcion_2'] = $this->opcion_2;
      $NM_val_form['opcion_3'] = $this->opcion_3;
      $NM_val_form['opcion_4'] = $this->opcion_4;
      $NM_val_form['prueba'] = $this->prueba;
      $NM_val_form['check_1'] = $this->check_1;
      $NM_val_form['check_2'] = $this->check_2;
      $NM_val_form['check_3'] = $this->check_3;
      $NM_val_form['check_4'] = $this->check_4;
      $NM_val_form['resredac'] = $this->resredac;
      $NM_val_form['id_t'] = $this->id_t;
      $NM_val_form['autor'] = $this->autor;
      $NM_val_form['evalnum'] = $this->evalnum;
      if ($this->id_t == "")  
      { 
          $this->id_t = 0;
      } 
      if ($this->id_curso == "")  
      { 
          $this->id_curso = 0;
          $this->sc_force_zero[] = 'id_curso';
      } 
      if ($this->pregunta_no == "")  
      { 
          $this->pregunta_no = 0;
          $this->sc_force_zero[] = 'pregunta_no';
      } 
      if ($this->tipopregunta == "")  
      { 
          $this->tipopregunta = 0;
          $this->sc_force_zero[] = 'tipopregunta';
      } 
      if ($this->evalnum == "")  
      { 
          $this->evalnum = 0;
          $this->sc_force_zero[] = 'evalnum';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->texto_before_qstr = $this->texto;
          $this->texto = substr($this->Db->qstr($this->texto), 1, -1); 
          if ($this->texto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->texto = "null"; 
              $NM_val_null[] = "texto";
          } 
          $this->opcion_1_before_qstr = $this->opcion_1;
          $this->opcion_1 = substr($this->Db->qstr($this->opcion_1), 1, -1); 
          if ($this->opcion_1 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->opcion_1 = "null"; 
              $NM_val_null[] = "opcion_1";
          } 
          $this->opcion_2_before_qstr = $this->opcion_2;
          $this->opcion_2 = substr($this->Db->qstr($this->opcion_2), 1, -1); 
          if ($this->opcion_2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->opcion_2 = "null"; 
              $NM_val_null[] = "opcion_2";
          } 
          $this->opcion_3_before_qstr = $this->opcion_3;
          $this->opcion_3 = substr($this->Db->qstr($this->opcion_3), 1, -1); 
          if ($this->opcion_3 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->opcion_3 = "null"; 
              $NM_val_null[] = "opcion_3";
          } 
          $this->opcion_4_before_qstr = $this->opcion_4;
          $this->opcion_4 = substr($this->Db->qstr($this->opcion_4), 1, -1); 
          if ($this->opcion_4 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->opcion_4 = "null"; 
              $NM_val_null[] = "opcion_4";
          } 
          $this->respuesta_before_qstr = $this->respuesta;
          $this->respuesta = substr($this->Db->qstr($this->respuesta), 1, -1); 
          if ($this->respuesta == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->respuesta = "null"; 
              $NM_val_null[] = "respuesta";
          } 
          $this->autor_before_qstr = $this->autor;
          $this->autor = substr($this->Db->qstr($this->autor), 1, -1); 
          if ($this->autor == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->autor = "null"; 
              $NM_val_null[] = "autor";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_evaluacion_mob_pack_ajax_response();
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
          $bUpdateOk = $bUpdateOk && empty($aUpdateOk);
          if ($bUpdateOk)
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_curso = $this->id_curso, pregunta_no = $this->pregunta_no, texto = '$this->texto', opcion_1 = '$this->opcion_1', opcion_2 = '$this->opcion_2', opcion_3 = '$this->opcion_3', opcion_4 = '$this->opcion_4', respuesta = '$this->respuesta', tipopregunta = $this->tipopregunta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_curso = $this->id_curso, pregunta_no = $this->pregunta_no, texto = '$this->texto', opcion_1 = '$this->opcion_1', opcion_2 = '$this->opcion_2', opcion_3 = '$this->opcion_3', opcion_4 = '$this->opcion_4', respuesta = '$this->respuesta', tipopregunta = $this->tipopregunta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_curso = $this->id_curso, pregunta_no = $this->pregunta_no, texto = '$this->texto', opcion_1 = '$this->opcion_1', opcion_2 = '$this->opcion_2', opcion_3 = '$this->opcion_3', opcion_4 = '$this->opcion_4', respuesta = '$this->respuesta', tipopregunta = $this->tipopregunta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_curso = $this->id_curso, pregunta_no = $this->pregunta_no, texto = '$this->texto', opcion_1 = '$this->opcion_1', opcion_2 = '$this->opcion_2', opcion_3 = '$this->opcion_3', opcion_4 = '$this->opcion_4', respuesta = '$this->respuesta', tipopregunta = $this->tipopregunta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_curso = $this->id_curso, pregunta_no = $this->pregunta_no, texto = '$this->texto', opcion_1 = '$this->opcion_1', opcion_2 = '$this->opcion_2', opcion_3 = '$this->opcion_3', opcion_4 = '$this->opcion_4', respuesta = '$this->respuesta', tipopregunta = $this->tipopregunta";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET id_curso = $this->id_curso, pregunta_no = $this->pregunta_no, texto = '$this->texto', opcion_1 = '$this->opcion_1', opcion_2 = '$this->opcion_2', opcion_3 = '$this->opcion_3', opcion_4 = '$this->opcion_4', respuesta = '$this->respuesta', tipopregunta = $this->tipopregunta";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET id_curso = $this->id_curso, pregunta_no = $this->pregunta_no, texto = '$this->texto', opcion_1 = '$this->opcion_1', opcion_2 = '$this->opcion_2', opcion_3 = '$this->opcion_3', opcion_4 = '$this->opcion_4', respuesta = '$this->respuesta', tipopregunta = $this->tipopregunta";  
              } 
              if (isset($NM_val_form['autor']) && $NM_val_form['autor'] != $this->nmgp_dados_select['autor']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " autor = '$this->autor'"; 
                  $comando_oracle        .= " autor = '$this->autor'"; 
                  $SC_ex_update = true; 
                  $SC_ex_upd_or = true; 
              } 
              if (isset($NM_val_form['evalnum']) && $NM_val_form['evalnum'] != $this->nmgp_dados_select['evalnum']) 
              { 
                  if ($SC_ex_update || $SC_tem_cmp_update) 
                  { 
                      $comando        .= ","; 
                      $comando_oracle .= ","; 
                  } 
                  $comando        .= " evalnum = $this->evalnum"; 
                  $comando_oracle        .= " evalnum = $this->evalnum"; 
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
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
              }  
              else  
              {
                  $comando .= " WHERE id_t = $this->id_t ";  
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
                                  form_evaluacion_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
          $this->texto = $this->texto_before_qstr;
          $this->opcion_1 = $this->opcion_1_before_qstr;
          $this->opcion_2 = $this->opcion_2_before_qstr;
          $this->opcion_3 = $this->opcion_3_before_qstr;
          $this->opcion_4 = $this->opcion_4_before_qstr;
          $this->respuesta = $this->respuesta_before_qstr;
          $this->autor = $this->autor_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_t'])) { $this->id_t = $NM_val_form['id_t']; }
              elseif (isset($this->id_t)) { $this->nm_limpa_alfa($this->id_t); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_curso'])) { $this->id_curso = $NM_val_form['id_curso']; }
              elseif (isset($this->id_curso)) { $this->nm_limpa_alfa($this->id_curso); }
              if     (isset($NM_val_form) && isset($NM_val_form['pregunta_no'])) { $this->pregunta_no = $NM_val_form['pregunta_no']; }
              elseif (isset($this->pregunta_no)) { $this->nm_limpa_alfa($this->pregunta_no); }
              if     (isset($NM_val_form) && isset($NM_val_form['texto'])) { $this->texto = $NM_val_form['texto']; }
              elseif (isset($this->texto)) { $this->nm_limpa_alfa($this->texto); }
              if     (isset($NM_val_form) && isset($NM_val_form['opcion_1'])) { $this->opcion_1 = $NM_val_form['opcion_1']; }
              elseif (isset($this->opcion_1)) { $this->nm_limpa_alfa($this->opcion_1); }
              if     (isset($NM_val_form) && isset($NM_val_form['opcion_2'])) { $this->opcion_2 = $NM_val_form['opcion_2']; }
              elseif (isset($this->opcion_2)) { $this->nm_limpa_alfa($this->opcion_2); }
              if     (isset($NM_val_form) && isset($NM_val_form['opcion_3'])) { $this->opcion_3 = $NM_val_form['opcion_3']; }
              elseif (isset($this->opcion_3)) { $this->nm_limpa_alfa($this->opcion_3); }
              if     (isset($NM_val_form) && isset($NM_val_form['opcion_4'])) { $this->opcion_4 = $NM_val_form['opcion_4']; }
              elseif (isset($this->opcion_4)) { $this->nm_limpa_alfa($this->opcion_4); }
              if     (isset($NM_val_form) && isset($NM_val_form['respuesta'])) { $this->respuesta = $NM_val_form['respuesta']; }
              elseif (isset($this->respuesta)) { $this->nm_limpa_alfa($this->respuesta); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipopregunta'])) { $this->tipopregunta = $NM_val_form['tipopregunta']; }
              elseif (isset($this->tipopregunta)) { $this->nm_limpa_alfa($this->tipopregunta); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id_curso', 'tipopregunta', 'pregunta_no', 'texto', 'respuesta', 'opcion_1', 'opcion_2', 'opcion_3', 'opcion_4', 'prueba', 'check_1', 'check_2', 'check_3', 'check_4', 'resredac'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_t, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_evaluacion_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum) VALUES ($this->id_curso, $this->pregunta_no, '$this->texto', '$this->opcion_1', '$this->opcion_2', '$this->opcion_3', '$this->opcion_4', '$this->respuesta', $this->tipopregunta, '$this->autor', $this->evalnum)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum) VALUES (" . $NM_seq_auto . "$this->id_curso, $this->pregunta_no, '$this->texto', '$this->opcion_1', '$this->opcion_2', '$this->opcion_3', '$this->opcion_4', '$this->respuesta', $this->tipopregunta, '$this->autor', $this->evalnum)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum) VALUES (" . $NM_seq_auto . "$this->id_curso, $this->pregunta_no, '$this->texto', '$this->opcion_1', '$this->opcion_2', '$this->opcion_3', '$this->opcion_4', '$this->respuesta', $this->tipopregunta, '$this->autor', $this->evalnum)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum) VALUES (" . $NM_seq_auto . "$this->id_curso, $this->pregunta_no, '$this->texto', '$this->opcion_1', '$this->opcion_2', '$this->opcion_3', '$this->opcion_4', '$this->respuesta', $this->tipopregunta, '$this->autor', $this->evalnum)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum) VALUES (" . $NM_seq_auto . "$this->id_curso, $this->pregunta_no, '$this->texto', '$this->opcion_1', '$this->opcion_2', '$this->opcion_3', '$this->opcion_4', '$this->respuesta', $this->tipopregunta, '$this->autor', $this->evalnum)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum) VALUES (" . $NM_seq_auto . "$this->id_curso, $this->pregunta_no, '$this->texto', '$this->opcion_1', '$this->opcion_2', '$this->opcion_3', '$this->opcion_4', '$this->respuesta', $this->tipopregunta, '$this->autor', $this->evalnum)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum) VALUES (" . $NM_seq_auto . "$this->id_curso, $this->pregunta_no, '$this->texto', '$this->opcion_1', '$this->opcion_2', '$this->opcion_3', '$this->opcion_4', '$this->respuesta', $this->tipopregunta, '$this->autor', $this->evalnum)"; 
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
                              form_evaluacion_mob_pack_ajax_response();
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
                          form_evaluacion_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_t =  $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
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
                  $this->id_t = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['return_edit'] = "new";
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
          $this->id_t = substr($this->Db->qstr($this->id_t), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_t = $this->id_t "); 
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
                          form_evaluacion_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total']);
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
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['parms'] = "id_t?#?$this->id_t?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_t = substr($this->Db->qstr($this->id_t), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter'] . ")";
          }
      }
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "inicio")
      { 
          $this->nmgp_opcao = "igual"; 
      } 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "id_curso=" . $_SESSION['curs'] . " and evalnum=" . $_SESSION['numeva'] . " and id_t=" . $_SESSION['parm_eva'] . "";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }  
                  else  
                  {
                     $aWhere[] = "id_t = $this->id_t"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "id_t";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['sig'] = $this->nmgp_botoes['sig'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes['fin'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['ant'] = $this->nmgp_botoes['ant'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['sig'] = $this->nmgp_botoes['sig'] = "off";
              $this->NM_ajax_info['buttonDisplay']['fin'] = $this->nmgp_botoes['fin'] = "off";
              $this->NM_ajax_info['buttonDisplay']['ant'] = $this->nmgp_botoes['ant'] = "off";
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
              $this->id_t = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_t'] = $this->id_t;
              $this->id_curso = $rs->fields[1] ; 
              $this->nmgp_dados_select['id_curso'] = $this->id_curso;
              $this->pregunta_no = $rs->fields[2] ; 
              $this->nmgp_dados_select['pregunta_no'] = $this->pregunta_no;
              $this->texto = $rs->fields[3] ; 
              $this->nmgp_dados_select['texto'] = $this->texto;
              $this->opcion_1 = $rs->fields[4] ; 
              $this->nmgp_dados_select['opcion_1'] = $this->opcion_1;
              $this->opcion_2 = $rs->fields[5] ; 
              $this->nmgp_dados_select['opcion_2'] = $this->opcion_2;
              $this->opcion_3 = $rs->fields[6] ; 
              $this->nmgp_dados_select['opcion_3'] = $this->opcion_3;
              $this->opcion_4 = $rs->fields[7] ; 
              $this->nmgp_dados_select['opcion_4'] = $this->opcion_4;
              $this->respuesta = $rs->fields[8] ; 
              $this->nmgp_dados_select['respuesta'] = $this->respuesta;
              $this->tipopregunta = $rs->fields[9] ; 
              $this->nmgp_dados_select['tipopregunta'] = $this->tipopregunta;
              $this->autor = $rs->fields[10] ; 
              $this->nmgp_dados_select['autor'] = $this->autor;
              $this->evalnum = $rs->fields[11] ; 
              $this->nmgp_dados_select['evalnum'] = $this->evalnum;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_t = (string)$this->id_t; 
              $this->id_curso = (string)$this->id_curso; 
              $this->pregunta_no = (string)$this->pregunta_no; 
              $this->tipopregunta = (string)$this->tipopregunta; 
              $this->evalnum = (string)$this->evalnum; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['parms'] = "id_t?#?$this->id_t?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['reg_start'] < $qt_geral_reg_form_evaluacion_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao']   = '';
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
              $this->id_t = "";  
              $this->nmgp_dados_form["id_t"] = $this->id_t;
              $this->id_curso = "";  
              $this->nmgp_dados_form["id_curso"] = $this->id_curso;
              $this->pregunta_no = "";  
              $this->nmgp_dados_form["pregunta_no"] = $this->pregunta_no;
              $this->texto = "";  
              $this->nmgp_dados_form["texto"] = $this->texto;
              $this->opcion_1 = "";  
              $this->nmgp_dados_form["opcion_1"] = $this->opcion_1;
              $this->opcion_2 = "";  
              $this->nmgp_dados_form["opcion_2"] = $this->opcion_2;
              $this->opcion_3 = "";  
              $this->nmgp_dados_form["opcion_3"] = $this->opcion_3;
              $this->opcion_4 = "";  
              $this->nmgp_dados_form["opcion_4"] = $this->opcion_4;
              $this->respuesta = "";  
              $this->nmgp_dados_form["respuesta"] = $this->respuesta;
              $this->tipopregunta = "";  
              $this->nmgp_dados_form["tipopregunta"] = $this->tipopregunta;
              $this->autor = "";  
              $this->nmgp_dados_form["autor"] = $this->autor;
              $this->evalnum = "";  
              $this->nmgp_dados_form["evalnum"] = $this->evalnum;
              $this->check_1 = "";  
              $this->nmgp_dados_form["check_1"] = $this->check_1;
              $this->check_2 = "";  
              $this->nmgp_dados_form["check_2"] = $this->check_2;
              $this->check_3 = "";  
              $this->nmgp_dados_form["check_3"] = $this->check_3;
              $this->check_4 = "";  
              $this->nmgp_dados_form["check_4"] = $this->check_4;
              $this->prueba = "";  
              $this->nmgp_dados_form["prueba"] = $this->prueba;
              $this->resredac = "";  
              $this->nmgp_dados_form["resredac"] = $this->resredac;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_select'];
                  $this->id_curso = $this->nmgp_dados_select['id_curso'];  
                  $this->pregunta_no = $this->nmgp_dados_select['pregunta_no'];  
                  $this->texto = $this->nmgp_dados_select['texto'];  
                  $this->opcion_1 = $this->nmgp_dados_select['opcion_1'];  
                  $this->opcion_2 = $this->nmgp_dados_select['opcion_2'];  
                  $this->opcion_3 = $this->nmgp_dados_select['opcion_3'];  
                  $this->opcion_4 = $this->nmgp_dados_select['opcion_4'];  
                  $this->respuesta = $this->nmgp_dados_select['respuesta'];  
                  $this->tipopregunta = $this->nmgp_dados_select['tipopregunta'];  
                  $this->autor = $this->nmgp_dados_select['autor'];  
                  $this->evalnum = $this->nmgp_dados_select['evalnum'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['foreign_key'] as $sFKName => $sFKValue)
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
       $this->SC_log_arr['keys']['id_t'] =  $this->id_t;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dados_select'];
           $this->SC_log_arr['fields']['id_curso']['0'] =  $nmgp_dados_select['id_curso'];
           $this->SC_log_arr['fields']['pregunta_no']['0'] =  $nmgp_dados_select['pregunta_no'];
           $this->SC_log_arr['fields']['texto']['0'] =  $nmgp_dados_select['texto'];
           $this->SC_log_arr['fields']['opcion_1']['0'] =  $nmgp_dados_select['opcion_1'];
           $this->SC_log_arr['fields']['opcion_2']['0'] =  $nmgp_dados_select['opcion_2'];
           $this->SC_log_arr['fields']['opcion_3']['0'] =  $nmgp_dados_select['opcion_3'];
           $this->SC_log_arr['fields']['opcion_4']['0'] =  $nmgp_dados_select['opcion_4'];
           $this->SC_log_arr['fields']['respuesta']['0'] =  $nmgp_dados_select['respuesta'];
           $this->SC_log_arr['fields']['tipopregunta']['0'] =  $nmgp_dados_select['tipopregunta'];
           $this->SC_log_arr['fields']['autor']['0'] =  $nmgp_dados_select['autor'];
           $this->SC_log_arr['fields']['evalnum']['0'] =  $nmgp_dados_select['evalnum'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['id_curso']['1'] =  $this->id_curso;
       $this->SC_log_arr['fields']['pregunta_no']['1'] =  $this->pregunta_no;
       $this->SC_log_arr['fields']['texto']['1'] =  $this->texto;
       $this->SC_log_arr['fields']['opcion_1']['1'] =  $this->opcion_1;
       $this->SC_log_arr['fields']['opcion_2']['1'] =  $this->opcion_2;
       $this->SC_log_arr['fields']['opcion_3']['1'] =  $this->opcion_3;
       $this->SC_log_arr['fields']['opcion_4']['1'] =  $this->opcion_4;
       $this->SC_log_arr['fields']['respuesta']['1'] =  $this->respuesta;
       $this->SC_log_arr['fields']['tipopregunta']['1'] =  $this->tipopregunta;
       $this->SC_log_arr['fields']['autor']['1'] =  $this->autor;
       $this->SC_log_arr['fields']['evalnum']['1'] =  $this->evalnum;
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
        function initializeRecordState() {
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function calificacion()
{
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
       
 
      $nm_select = "select pregunta_no,respuesta from evaluacion where id_curso=$this->id_curso "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_curso != "")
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

$contar = count($this->ds );

 
      $nm_select = "select pregunta,respuesta from examen where id_curso=$this->id_curso  and id_estudiante='$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsrespuestas = array();
     if ($this->id_curso != "")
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
                      $this->dsrespuestas[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsrespuestas = false;
          $this->dsrespuestas_erro = $this->Db->ErrorMsg();
      } 
     } 
;
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';
}
function enlaces_head(){
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
       
		?>
		<script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
		<!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> -->
		<style>

			*:not(i){ font-family: 'Play', sans-serif !important; }

			body{ background:#d3e4f2; }

			.contenido-header{
				color: #339ef5;
				border-width: 0px 0px 1px 0px;
				border-style: dashed;
				border-color: #ddd;
				margin-bottom: 1em;
			}

			.item-result{
				display: flex;
				align-items: stretch;
				justify-content: center;
				font-size: 1.2em !important;
				width: 70%;
				margin: 0 auto;
			}

			.item-icon{
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				font-weight: bolder;
				color: white;
				padding: 1.5em;
			}

			.item-icon > *{
				margin: 2px auto;
			}

			.item-content{
				padding-left: 1.2em;
				display: flex;
				flex-direction: column;
				justify-content: center;
				background: #f0f0f0;
			}

			.icon-green{
				background: #44db4f;
			}

			.icon-red{
				background: red;
			}

			.icon-orange{
				background: #fff49e;
			}
			
			.scGridBlockSpaceBg{
				background: white !important;
			}
			
	</style>
<?php
	
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'on';
       
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['form_evaluacion_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_evaluacion_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_evaluacion_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['csrf_token'];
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

   function Form_lookup_tipopregunta()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Respuesta Unica?#?1?#??@?";
       $nmgp_def_dados .= "Multiple Respuesta?#?2?#??@?";
       $nmgp_def_dados .= "Redactar respuesta?#?3?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_opcion_1()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_1  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_1";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_1'][] = $rs->fields[0];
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
   function Form_lookup_opcion_2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_2  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_2";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_2'][] = $rs->fields[0];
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
   function Form_lookup_opcion_3()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_3  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_3";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_3'][] = $rs->fields[0];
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
   function Form_lookup_opcion_4()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_4  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_4";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_opcion_4'][] = $rs->fields[0];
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
   function Form_lookup_check_1()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_1  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_1";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_1'][] = $rs->fields[0];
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
   function Form_lookup_check_2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_2  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_2";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_2'][] = $rs->fields[0];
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
   function Form_lookup_check_3()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_3  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_3";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_3'][] = $rs->fields[0];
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
   function Form_lookup_check_4()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_4  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_4";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['Lookup_check_4'][] = $rs->fields[0];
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
   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_evaluacion_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "id_t", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "id_curso", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "pregunta_no", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "texto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_opcion_1($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "opcion_1", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_opcion_2($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "opcion_2", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_opcion_3($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "opcion_3", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_opcion_4($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "opcion_4", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "respuesta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_tipopregunta($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "tipopregunta", $arg_search, $data_lookup);
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter_form'] . " and (id_curso=" . $_SESSION['curs'] . " and evalnum=" . $_SESSION['numeva'] . " and id_t=" . $_SESSION['parm_eva'] . ") and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where id_curso=" . $_SESSION['curs'] . " and evalnum=" . $_SESSION['numeva'] . " and id_t=" . $_SESSION['parm_eva'] . " and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_form_evaluacion_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['total'] = $qt_geral_reg_form_evaluacion_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_evaluacion_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_evaluacion_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_t";$nm_numeric[] = "id_curso";$nm_numeric[] = "pregunta_no";$nm_numeric[] = "tipopregunta";$nm_numeric[] = "evalnum";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['decimal_db'] == ".")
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
   function SC_lookup_opcion_1($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_opcion_2($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_opcion_3($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_opcion_4($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_tipopregunta($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Respuesta Unica";
       $data_look['2'] = "Multiple Respuesta";
       $data_look['3'] = "Redactar respuesta";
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
       $nmgp_saida_form = "form_evaluacion_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_evaluacion_mob_fim.php";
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
       form_evaluacion_mob_pack_ajax_response();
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
     <INPUT type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
   </FORM>
   <SCRIPT type="text/javascript">
      bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
      function scLigEditLookupCall()
      {
<?php
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_evaluacion_mob_pack_ajax_response();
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
       form_evaluacion_mob_pack_ajax_response();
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

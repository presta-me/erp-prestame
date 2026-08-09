<?php
//
class form_gs_preconfiguracion_mob_apl
{
   var $has_where_params = false;
   var $NM_is_redirected = false;
   var $NM_non_ajax_info = false;
   var $formatado = false;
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
   var $id_preconfig;
   var $usuario;
   var $cod_consulta;
   var $final_consulta;
   var $causa_ext;
   var $depto_consulta;
   var $depto_consulta_1;
   var $muni_consulta;
   var $muni_consulta_1;
   var $depto_contacto;
   var $muni_contacto;
   var $dura_consulta;
   var $finalidad_cx;
   var $ambito_cx;
   var $forma_cx;
   var $ant_enfpropias;
   var $ant_enffami;
   var $ant_enfpsiquiatricas;
   var $ant_medicamentos;
   var $ant_alergias;
   var $ant_quirurgicos;
   var $ant_traumaticos;
   var $ant_ginemenarca;
   var $ant_gineciclos;
   var $ant_fur;
   var $ant_gineplanifica;
   var $obs_gestaciones;
   var $obs_partos;
   var $obs_cesareas;
   var $obs_upn;
   var $obs_hijosvivos;
   var $otros_fuma;
   var $otros_psicoactivas;
   var $url_telemedicina;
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
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['ambito_cx']))
          {
              $this->ambito_cx = $this->NM_ajax_info['param']['ambito_cx'];
          }
          if (isset($this->NM_ajax_info['param']['ant_alergias']))
          {
              $this->ant_alergias = $this->NM_ajax_info['param']['ant_alergias'];
          }
          if (isset($this->NM_ajax_info['param']['ant_enffami']))
          {
              $this->ant_enffami = $this->NM_ajax_info['param']['ant_enffami'];
          }
          if (isset($this->NM_ajax_info['param']['ant_enfpropias']))
          {
              $this->ant_enfpropias = $this->NM_ajax_info['param']['ant_enfpropias'];
          }
          if (isset($this->NM_ajax_info['param']['ant_enfpsiquiatricas']))
          {
              $this->ant_enfpsiquiatricas = $this->NM_ajax_info['param']['ant_enfpsiquiatricas'];
          }
          if (isset($this->NM_ajax_info['param']['ant_fur']))
          {
              $this->ant_fur = $this->NM_ajax_info['param']['ant_fur'];
          }
          if (isset($this->NM_ajax_info['param']['ant_gineciclos']))
          {
              $this->ant_gineciclos = $this->NM_ajax_info['param']['ant_gineciclos'];
          }
          if (isset($this->NM_ajax_info['param']['ant_ginemenarca']))
          {
              $this->ant_ginemenarca = $this->NM_ajax_info['param']['ant_ginemenarca'];
          }
          if (isset($this->NM_ajax_info['param']['ant_gineplanifica']))
          {
              $this->ant_gineplanifica = $this->NM_ajax_info['param']['ant_gineplanifica'];
          }
          if (isset($this->NM_ajax_info['param']['ant_medicamentos']))
          {
              $this->ant_medicamentos = $this->NM_ajax_info['param']['ant_medicamentos'];
          }
          if (isset($this->NM_ajax_info['param']['ant_quirurgicos']))
          {
              $this->ant_quirurgicos = $this->NM_ajax_info['param']['ant_quirurgicos'];
          }
          if (isset($this->NM_ajax_info['param']['ant_traumaticos']))
          {
              $this->ant_traumaticos = $this->NM_ajax_info['param']['ant_traumaticos'];
          }
          if (isset($this->NM_ajax_info['param']['causa_ext']))
          {
              $this->causa_ext = $this->NM_ajax_info['param']['causa_ext'];
          }
          if (isset($this->NM_ajax_info['param']['cod_consulta']))
          {
              $this->cod_consulta = $this->NM_ajax_info['param']['cod_consulta'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['depto_consulta']))
          {
              $this->depto_consulta = $this->NM_ajax_info['param']['depto_consulta'];
          }
          if (isset($this->NM_ajax_info['param']['depto_contacto']))
          {
              $this->depto_contacto = $this->NM_ajax_info['param']['depto_contacto'];
          }
          if (isset($this->NM_ajax_info['param']['dura_consulta']))
          {
              $this->dura_consulta = $this->NM_ajax_info['param']['dura_consulta'];
          }
          if (isset($this->NM_ajax_info['param']['final_consulta']))
          {
              $this->final_consulta = $this->NM_ajax_info['param']['final_consulta'];
          }
          if (isset($this->NM_ajax_info['param']['finalidad_cx']))
          {
              $this->finalidad_cx = $this->NM_ajax_info['param']['finalidad_cx'];
          }
          if (isset($this->NM_ajax_info['param']['forma_cx']))
          {
              $this->forma_cx = $this->NM_ajax_info['param']['forma_cx'];
          }
          if (isset($this->NM_ajax_info['param']['id_preconfig']))
          {
              $this->id_preconfig = $this->NM_ajax_info['param']['id_preconfig'];
          }
          if (isset($this->NM_ajax_info['param']['muni_consulta']))
          {
              $this->muni_consulta = $this->NM_ajax_info['param']['muni_consulta'];
          }
          if (isset($this->NM_ajax_info['param']['muni_contacto']))
          {
              $this->muni_contacto = $this->NM_ajax_info['param']['muni_contacto'];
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
          if (isset($this->NM_ajax_info['param']['obs_cesareas']))
          {
              $this->obs_cesareas = $this->NM_ajax_info['param']['obs_cesareas'];
          }
          if (isset($this->NM_ajax_info['param']['obs_gestaciones']))
          {
              $this->obs_gestaciones = $this->NM_ajax_info['param']['obs_gestaciones'];
          }
          if (isset($this->NM_ajax_info['param']['obs_hijosvivos']))
          {
              $this->obs_hijosvivos = $this->NM_ajax_info['param']['obs_hijosvivos'];
          }
          if (isset($this->NM_ajax_info['param']['obs_partos']))
          {
              $this->obs_partos = $this->NM_ajax_info['param']['obs_partos'];
          }
          if (isset($this->NM_ajax_info['param']['obs_upn']))
          {
              $this->obs_upn = $this->NM_ajax_info['param']['obs_upn'];
          }
          if (isset($this->NM_ajax_info['param']['otros_fuma']))
          {
              $this->otros_fuma = $this->NM_ajax_info['param']['otros_fuma'];
          }
          if (isset($this->NM_ajax_info['param']['otros_psicoactivas']))
          {
              $this->otros_psicoactivas = $this->NM_ajax_info['param']['otros_psicoactivas'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['url_telemedicina']))
          {
              $this->url_telemedicina = $this->NM_ajax_info['param']['url_telemedicina'];
          }
          if (isset($this->NM_ajax_info['param']['usuario']))
          {
              $this->usuario = $this->NM_ajax_info['param']['usuario'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['embutida_parms']);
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
                 nm_limpa_str_form_gs_preconfiguracion_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_gs_preconfiguracion_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_gs_preconfiguracion_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_gs_preconfiguracion_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_gs_preconfiguracion_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_gs_preconfiguracion_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_gs_preconfiguracion_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_gs_preconfiguracion_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_gs_preconfiguracion_mob']['label'] = "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_preconfiguracion";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_gs_preconfiguracion_mob")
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
      $this->Ini->Img_status_ok   = "" == trim($str_img_status_ok)   ? ""     : $str_img_status_ok;
      $this->Ini->Img_status_err  = "" == trim($str_img_status_err)  ? ""     : $str_img_status_err;
      $this->Ini->Css_status      = "scFormInputError";
      $this->Ini->Error_icon_span = "" == trim($str_error_icon_span) ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);
      $this->Ini->form_table_width     = isset($str_form_table_width) && '' != trim($str_form_table_width) ? $str_form_table_width : '';



      $_SESSION['scriptcase']['error_icon']['form_gs_preconfiguracion_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_gs_preconfiguracion_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "off";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "off";
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "off";
      $this->nmgp_botoes['forward'] = "off";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "off";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_gs_preconfiguracion_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_gs_preconfiguracion_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_gs_preconfiguracion_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_gs_preconfiguracion_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_gs_preconfiguracion_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_gs_preconfiguracion_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_gs_preconfiguracion/form_gs_preconfiguracion_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_gs_preconfiguracion_mob_erro.class.php"); 
      }
      $this->Erro      = new form_gs_preconfiguracion_mob_erro();
      $this->Erro->Ini = $this->Ini;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao']))
         { 
             if ($this->id_preconfig != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_gs_preconfiguracion_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      if (isset($this->id_preconfig)) { $this->nm_limpa_alfa($this->id_preconfig); }
      if (isset($this->usuario)) { $this->nm_limpa_alfa($this->usuario); }
      if (isset($this->cod_consulta)) { $this->nm_limpa_alfa($this->cod_consulta); }
      if (isset($this->final_consulta)) { $this->nm_limpa_alfa($this->final_consulta); }
      if (isset($this->causa_ext)) { $this->nm_limpa_alfa($this->causa_ext); }
      if (isset($this->depto_consulta)) { $this->nm_limpa_alfa($this->depto_consulta); }
      if (isset($this->muni_consulta)) { $this->nm_limpa_alfa($this->muni_consulta); }
      if (isset($this->depto_contacto)) { $this->nm_limpa_alfa($this->depto_contacto); }
      if (isset($this->muni_contacto)) { $this->nm_limpa_alfa($this->muni_contacto); }
      if (isset($this->dura_consulta)) { $this->nm_limpa_alfa($this->dura_consulta); }
      if (isset($this->finalidad_cx)) { $this->nm_limpa_alfa($this->finalidad_cx); }
      if (isset($this->ambito_cx)) { $this->nm_limpa_alfa($this->ambito_cx); }
      if (isset($this->forma_cx)) { $this->nm_limpa_alfa($this->forma_cx); }
      if (isset($this->ant_enfpropias)) { $this->nm_limpa_alfa($this->ant_enfpropias); }
      if (isset($this->ant_enffami)) { $this->nm_limpa_alfa($this->ant_enffami); }
      if (isset($this->ant_enfpsiquiatricas)) { $this->nm_limpa_alfa($this->ant_enfpsiquiatricas); }
      if (isset($this->ant_medicamentos)) { $this->nm_limpa_alfa($this->ant_medicamentos); }
      if (isset($this->ant_alergias)) { $this->nm_limpa_alfa($this->ant_alergias); }
      if (isset($this->ant_quirurgicos)) { $this->nm_limpa_alfa($this->ant_quirurgicos); }
      if (isset($this->ant_traumaticos)) { $this->nm_limpa_alfa($this->ant_traumaticos); }
      if (isset($this->ant_ginemenarca)) { $this->nm_limpa_alfa($this->ant_ginemenarca); }
      if (isset($this->ant_gineciclos)) { $this->nm_limpa_alfa($this->ant_gineciclos); }
      if (isset($this->ant_fur)) { $this->nm_limpa_alfa($this->ant_fur); }
      if (isset($this->ant_gineplanifica)) { $this->nm_limpa_alfa($this->ant_gineplanifica); }
      if (isset($this->obs_gestaciones)) { $this->nm_limpa_alfa($this->obs_gestaciones); }
      if (isset($this->obs_partos)) { $this->nm_limpa_alfa($this->obs_partos); }
      if (isset($this->obs_cesareas)) { $this->nm_limpa_alfa($this->obs_cesareas); }
      if (isset($this->obs_upn)) { $this->nm_limpa_alfa($this->obs_upn); }
      if (isset($this->obs_hijosvivos)) { $this->nm_limpa_alfa($this->obs_hijosvivos); }
      if (isset($this->otros_fuma)) { $this->nm_limpa_alfa($this->otros_fuma); }
      if (isset($this->otros_psicoactivas)) { $this->nm_limpa_alfa($this->otros_psicoactivas); }
      if (isset($this->url_telemedicina)) { $this->nm_limpa_alfa($this->url_telemedicina); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- id_preconfig
      $this->field_config['id_preconfig']               = array();
      $this->field_config['id_preconfig']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id_preconfig']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id_preconfig']['symbol_dec'] = '';
      $this->field_config['id_preconfig']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id_preconfig']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- usuario
      $this->field_config['usuario']               = array();
      $this->field_config['usuario']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['usuario']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['usuario']['symbol_dec'] = '';
      $this->field_config['usuario']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['usuario']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cod_consulta
      $this->field_config['cod_consulta']               = array();
      $this->field_config['cod_consulta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cod_consulta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cod_consulta']['symbol_dec'] = '';
      $this->field_config['cod_consulta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cod_consulta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- final_consulta
      $this->field_config['final_consulta']               = array();
      $this->field_config['final_consulta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['final_consulta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['final_consulta']['symbol_dec'] = '';
      $this->field_config['final_consulta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['final_consulta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- causa_ext
      $this->field_config['causa_ext']               = array();
      $this->field_config['causa_ext']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['causa_ext']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['causa_ext']['symbol_dec'] = '';
      $this->field_config['causa_ext']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['causa_ext']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- depto_contacto
      $this->field_config['depto_contacto']               = array();
      $this->field_config['depto_contacto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['depto_contacto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['depto_contacto']['symbol_dec'] = '';
      $this->field_config['depto_contacto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['depto_contacto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- muni_contacto
      $this->field_config['muni_contacto']               = array();
      $this->field_config['muni_contacto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['muni_contacto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['muni_contacto']['symbol_dec'] = '';
      $this->field_config['muni_contacto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['muni_contacto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- dura_consulta
      $this->field_config['dura_consulta']               = array();
      $this->field_config['dura_consulta']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dura_consulta']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dura_consulta']['symbol_dec'] = '';
      $this->field_config['dura_consulta']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dura_consulta']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- finalidad_cx
      $this->field_config['finalidad_cx']               = array();
      $this->field_config['finalidad_cx']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['finalidad_cx']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['finalidad_cx']['symbol_dec'] = '';
      $this->field_config['finalidad_cx']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['finalidad_cx']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ambito_cx
      $this->field_config['ambito_cx']               = array();
      $this->field_config['ambito_cx']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ambito_cx']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ambito_cx']['symbol_dec'] = '';
      $this->field_config['ambito_cx']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ambito_cx']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- forma_cx
      $this->field_config['forma_cx']               = array();
      $this->field_config['forma_cx']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['forma_cx']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['forma_cx']['symbol_dec'] = '';
      $this->field_config['forma_cx']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['forma_cx']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_enfpropias
      $this->field_config['ant_enfpropias']               = array();
      $this->field_config['ant_enfpropias']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_enfpropias']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_enfpropias']['symbol_dec'] = '';
      $this->field_config['ant_enfpropias']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_enfpropias']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_enffami
      $this->field_config['ant_enffami']               = array();
      $this->field_config['ant_enffami']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_enffami']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_enffami']['symbol_dec'] = '';
      $this->field_config['ant_enffami']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_enffami']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_enfpsiquiatricas
      $this->field_config['ant_enfpsiquiatricas']               = array();
      $this->field_config['ant_enfpsiquiatricas']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_enfpsiquiatricas']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_enfpsiquiatricas']['symbol_dec'] = '';
      $this->field_config['ant_enfpsiquiatricas']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_enfpsiquiatricas']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_medicamentos
      $this->field_config['ant_medicamentos']               = array();
      $this->field_config['ant_medicamentos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_medicamentos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_medicamentos']['symbol_dec'] = '';
      $this->field_config['ant_medicamentos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_medicamentos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_alergias
      $this->field_config['ant_alergias']               = array();
      $this->field_config['ant_alergias']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_alergias']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_alergias']['symbol_dec'] = '';
      $this->field_config['ant_alergias']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_alergias']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_quirurgicos
      $this->field_config['ant_quirurgicos']               = array();
      $this->field_config['ant_quirurgicos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_quirurgicos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_quirurgicos']['symbol_dec'] = '';
      $this->field_config['ant_quirurgicos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_quirurgicos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_traumaticos
      $this->field_config['ant_traumaticos']               = array();
      $this->field_config['ant_traumaticos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_traumaticos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_traumaticos']['symbol_dec'] = '';
      $this->field_config['ant_traumaticos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_traumaticos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_ginemenarca
      $this->field_config['ant_ginemenarca']               = array();
      $this->field_config['ant_ginemenarca']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_ginemenarca']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_ginemenarca']['symbol_dec'] = '';
      $this->field_config['ant_ginemenarca']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_ginemenarca']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_gineciclos
      $this->field_config['ant_gineciclos']               = array();
      $this->field_config['ant_gineciclos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_gineciclos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_gineciclos']['symbol_dec'] = '';
      $this->field_config['ant_gineciclos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_gineciclos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_fur
      $this->field_config['ant_fur']               = array();
      $this->field_config['ant_fur']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_fur']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_fur']['symbol_dec'] = '';
      $this->field_config['ant_fur']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_fur']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- ant_gineplanifica
      $this->field_config['ant_gineplanifica']               = array();
      $this->field_config['ant_gineplanifica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['ant_gineplanifica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ant_gineplanifica']['symbol_dec'] = '';
      $this->field_config['ant_gineplanifica']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ant_gineplanifica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- obs_gestaciones
      $this->field_config['obs_gestaciones']               = array();
      $this->field_config['obs_gestaciones']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['obs_gestaciones']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['obs_gestaciones']['symbol_dec'] = '';
      $this->field_config['obs_gestaciones']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['obs_gestaciones']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- obs_partos
      $this->field_config['obs_partos']               = array();
      $this->field_config['obs_partos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['obs_partos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['obs_partos']['symbol_dec'] = '';
      $this->field_config['obs_partos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['obs_partos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- obs_cesareas
      $this->field_config['obs_cesareas']               = array();
      $this->field_config['obs_cesareas']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['obs_cesareas']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['obs_cesareas']['symbol_dec'] = '';
      $this->field_config['obs_cesareas']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['obs_cesareas']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- obs_upn
      $this->field_config['obs_upn']               = array();
      $this->field_config['obs_upn']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['obs_upn']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['obs_upn']['symbol_dec'] = '';
      $this->field_config['obs_upn']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['obs_upn']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- obs_hijosvivos
      $this->field_config['obs_hijosvivos']               = array();
      $this->field_config['obs_hijosvivos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['obs_hijosvivos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['obs_hijosvivos']['symbol_dec'] = '';
      $this->field_config['obs_hijosvivos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['obs_hijosvivos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- otros_fuma
      $this->field_config['otros_fuma']               = array();
      $this->field_config['otros_fuma']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['otros_fuma']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['otros_fuma']['symbol_dec'] = '';
      $this->field_config['otros_fuma']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['otros_fuma']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- otros_psicoactivas
      $this->field_config['otros_psicoactivas']               = array();
      $this->field_config['otros_psicoactivas']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['otros_psicoactivas']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['otros_psicoactivas']['symbol_dec'] = '';
      $this->field_config['otros_psicoactivas']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['otros_psicoactivas']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Gera_log_access'] = false;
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
          if ('validate_id_preconfig' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_preconfig');
          }
          if ('validate_usuario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'usuario');
          }
          if ('validate_cod_consulta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod_consulta');
          }
          if ('validate_final_consulta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'final_consulta');
          }
          if ('validate_causa_ext' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'causa_ext');
          }
          if ('validate_depto_consulta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'depto_consulta');
          }
          if ('validate_muni_consulta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'muni_consulta');
          }
          if ('validate_depto_contacto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'depto_contacto');
          }
          if ('validate_muni_contacto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'muni_contacto');
          }
          if ('validate_dura_consulta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dura_consulta');
          }
          if ('validate_finalidad_cx' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'finalidad_cx');
          }
          if ('validate_ambito_cx' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ambito_cx');
          }
          if ('validate_forma_cx' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'forma_cx');
          }
          if ('validate_ant_enfpropias' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_enfpropias');
          }
          if ('validate_ant_enffami' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_enffami');
          }
          if ('validate_ant_enfpsiquiatricas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_enfpsiquiatricas');
          }
          if ('validate_ant_medicamentos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_medicamentos');
          }
          if ('validate_ant_alergias' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_alergias');
          }
          if ('validate_ant_quirurgicos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_quirurgicos');
          }
          if ('validate_ant_traumaticos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_traumaticos');
          }
          if ('validate_ant_ginemenarca' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_ginemenarca');
          }
          if ('validate_ant_gineciclos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_gineciclos');
          }
          if ('validate_ant_fur' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_fur');
          }
          if ('validate_ant_gineplanifica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ant_gineplanifica');
          }
          if ('validate_obs_gestaciones' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'obs_gestaciones');
          }
          if ('validate_obs_partos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'obs_partos');
          }
          if ('validate_obs_cesareas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'obs_cesareas');
          }
          if ('validate_obs_upn' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'obs_upn');
          }
          if ('validate_obs_hijosvivos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'obs_hijosvivos');
          }
          if ('validate_otros_fuma' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otros_fuma');
          }
          if ('validate_otros_psicoactivas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'otros_psicoactivas');
          }
          if ('validate_url_telemedicina' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'url_telemedicina');
          }
          form_gs_preconfiguracion_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inline_form_seq'] = $this->sc_seq_row;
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
              form_gs_preconfiguracion_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_gs_preconfiguracion_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_gs_preconfiguracion_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_gs_preconfiguracion_mob_pack_ajax_response();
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
          form_gs_preconfiguracion_mob_pack_ajax_response();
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
  function html_export_print($nm_arquivo_html, $nmgp_password)
  {
      $Html_password = "";
          $Arq_base  = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html;
          $Parm_pass = ($Html_password != "") ? " -p" : "";
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_gs_preconfiguracion_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_preconfiguracion") ?></TITLE>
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
<form name="Fdown" method="get" action="form_gs_preconfiguracion_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_gs_preconfiguracion_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_gs_preconfiguracion_mob.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_gs_preconfiguracion_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_gs_preconfiguracion_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_gs_preconfiguracion_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_gs_preconfiguracion_mob_pack_ajax_response();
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
           case 'id_preconfig':
               return "Id Preconfig";
               break;
           case 'usuario':
               return "Usuario";
               break;
           case 'cod_consulta':
               return "Cod Consulta";
               break;
           case 'final_consulta':
               return "Final Consulta";
               break;
           case 'causa_ext':
               return "Causa Ext";
               break;
           case 'depto_consulta':
               return "Departamento por defecto de la consulta";
               break;
           case 'muni_consulta':
               return "Municipio por defecto de la consulta";
               break;
           case 'depto_contacto':
               return "Depto Contacto";
               break;
           case 'muni_contacto':
               return "Muni Contacto";
               break;
           case 'dura_consulta':
               return "Dura Consulta";
               break;
           case 'finalidad_cx':
               return "Finalidad Cx";
               break;
           case 'ambito_cx':
               return "Ambito Cx";
               break;
           case 'forma_cx':
               return "Forma Cx";
               break;
           case 'ant_enfpropias':
               return "Ant Enfpropias";
               break;
           case 'ant_enffami':
               return "Ant Enffami";
               break;
           case 'ant_enfpsiquiatricas':
               return "Ant Enfpsiquiatricas";
               break;
           case 'ant_medicamentos':
               return "Ant Medicamentos";
               break;
           case 'ant_alergias':
               return "Ant Alergias";
               break;
           case 'ant_quirurgicos':
               return "Ant Quirurgicos";
               break;
           case 'ant_traumaticos':
               return "Ant Traumaticos";
               break;
           case 'ant_ginemenarca':
               return "Ant Ginemenarca";
               break;
           case 'ant_gineciclos':
               return "Ant Gineciclos";
               break;
           case 'ant_fur':
               return "Ant Fur";
               break;
           case 'ant_gineplanifica':
               return "Ant Gineplanifica";
               break;
           case 'obs_gestaciones':
               return "Obs Gestaciones";
               break;
           case 'obs_partos':
               return "Obs Partos";
               break;
           case 'obs_cesareas':
               return "Obs Cesareas";
               break;
           case 'obs_upn':
               return "Obs Upn";
               break;
           case 'obs_hijosvivos':
               return "Obs Hijosvivos";
               break;
           case 'otros_fuma':
               return "Otros Fuma";
               break;
           case 'otros_psicoactivas':
               return "Otros Psicoactivas";
               break;
           case 'url_telemedicina':
               return "Url Telemedicina";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_gs_preconfiguracion_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_gs_preconfiguracion_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_gs_preconfiguracion_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_gs_preconfiguracion_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id_preconfig' == $filtro)
        $this->ValidateField_id_preconfig($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'usuario' == $filtro)
        $this->ValidateField_usuario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod_consulta' == $filtro)
        $this->ValidateField_cod_consulta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'final_consulta' == $filtro)
        $this->ValidateField_final_consulta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'causa_ext' == $filtro)
        $this->ValidateField_causa_ext($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'depto_consulta' == $filtro)
        $this->ValidateField_depto_consulta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'muni_consulta' == $filtro)
        $this->ValidateField_muni_consulta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'depto_contacto' == $filtro)
        $this->ValidateField_depto_contacto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'muni_contacto' == $filtro)
        $this->ValidateField_muni_contacto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dura_consulta' == $filtro)
        $this->ValidateField_dura_consulta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'finalidad_cx' == $filtro)
        $this->ValidateField_finalidad_cx($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ambito_cx' == $filtro)
        $this->ValidateField_ambito_cx($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'forma_cx' == $filtro)
        $this->ValidateField_forma_cx($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_enfpropias' == $filtro)
        $this->ValidateField_ant_enfpropias($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_enffami' == $filtro)
        $this->ValidateField_ant_enffami($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_enfpsiquiatricas' == $filtro)
        $this->ValidateField_ant_enfpsiquiatricas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_medicamentos' == $filtro)
        $this->ValidateField_ant_medicamentos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_alergias' == $filtro)
        $this->ValidateField_ant_alergias($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_quirurgicos' == $filtro)
        $this->ValidateField_ant_quirurgicos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_traumaticos' == $filtro)
        $this->ValidateField_ant_traumaticos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_ginemenarca' == $filtro)
        $this->ValidateField_ant_ginemenarca($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_gineciclos' == $filtro)
        $this->ValidateField_ant_gineciclos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_fur' == $filtro)
        $this->ValidateField_ant_fur($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ant_gineplanifica' == $filtro)
        $this->ValidateField_ant_gineplanifica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'obs_gestaciones' == $filtro)
        $this->ValidateField_obs_gestaciones($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'obs_partos' == $filtro)
        $this->ValidateField_obs_partos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'obs_cesareas' == $filtro)
        $this->ValidateField_obs_cesareas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'obs_upn' == $filtro)
        $this->ValidateField_obs_upn($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'obs_hijosvivos' == $filtro)
        $this->ValidateField_obs_hijosvivos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otros_fuma' == $filtro)
        $this->ValidateField_otros_fuma($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'otros_psicoactivas' == $filtro)
        $this->ValidateField_otros_psicoactivas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'url_telemedicina' == $filtro)
        $this->ValidateField_url_telemedicina($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id_preconfig(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_preconfig === "" || is_null($this->id_preconfig))  
      { 
          $this->id_preconfig = 0;
      } 
      nm_limpa_numero($this->id_preconfig, $this->field_config['id_preconfig']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id_preconfig != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id_preconfig) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Preconfig: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id_preconfig']))
                  {
                      $Campos_Erros['id_preconfig'] = array();
                  }
                  $Campos_Erros['id_preconfig'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id_preconfig']) || !is_array($this->NM_ajax_info['errList']['id_preconfig']))
                  {
                      $this->NM_ajax_info['errList']['id_preconfig'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_preconfig'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id_preconfig, 11, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Id Preconfig; " ; 
                  if (!isset($Campos_Erros['id_preconfig']))
                  {
                      $Campos_Erros['id_preconfig'] = array();
                  }
                  $Campos_Erros['id_preconfig'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id_preconfig']) || !is_array($this->NM_ajax_info['errList']['id_preconfig']))
                  {
                      $this->NM_ajax_info['errList']['id_preconfig'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_preconfig'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_preconfig';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_preconfig

    function ValidateField_usuario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->usuario, $this->field_config['usuario']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->usuario != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->usuario) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Usuario: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['usuario']))
                  {
                      $Campos_Erros['usuario'] = array();
                  }
                  $Campos_Erros['usuario'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['usuario']) || !is_array($this->NM_ajax_info['errList']['usuario']))
                  {
                      $this->NM_ajax_info['errList']['usuario'] = array();
                  }
                  $this->NM_ajax_info['errList']['usuario'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->usuario, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Usuario; " ; 
                  if (!isset($Campos_Erros['usuario']))
                  {
                      $Campos_Erros['usuario'] = array();
                  }
                  $Campos_Erros['usuario'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['usuario']) || !is_array($this->NM_ajax_info['errList']['usuario']))
                  {
                      $this->NM_ajax_info['errList']['usuario'] = array();
                  }
                  $this->NM_ajax_info['errList']['usuario'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['usuario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['usuario'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Usuario" ; 
              if (!isset($Campos_Erros['usuario']))
              {
                  $Campos_Erros['usuario'] = array();
              }
              $Campos_Erros['usuario'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['usuario']) || !is_array($this->NM_ajax_info['errList']['usuario']))
                  {
                      $this->NM_ajax_info['errList']['usuario'] = array();
                  }
                  $this->NM_ajax_info['errList']['usuario'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'usuario';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_usuario

    function ValidateField_cod_consulta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->cod_consulta, $this->field_config['cod_consulta']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cod_consulta != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->cod_consulta) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cod Consulta: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cod_consulta']))
                  {
                      $Campos_Erros['cod_consulta'] = array();
                  }
                  $Campos_Erros['cod_consulta'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cod_consulta']) || !is_array($this->NM_ajax_info['errList']['cod_consulta']))
                  {
                      $this->NM_ajax_info['errList']['cod_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['cod_consulta'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cod_consulta, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cod Consulta; " ; 
                  if (!isset($Campos_Erros['cod_consulta']))
                  {
                      $Campos_Erros['cod_consulta'] = array();
                  }
                  $Campos_Erros['cod_consulta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cod_consulta']) || !is_array($this->NM_ajax_info['errList']['cod_consulta']))
                  {
                      $this->NM_ajax_info['errList']['cod_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['cod_consulta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['cod_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['cod_consulta'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Cod Consulta" ; 
              if (!isset($Campos_Erros['cod_consulta']))
              {
                  $Campos_Erros['cod_consulta'] = array();
              }
              $Campos_Erros['cod_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['cod_consulta']) || !is_array($this->NM_ajax_info['errList']['cod_consulta']))
                  {
                      $this->NM_ajax_info['errList']['cod_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['cod_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cod_consulta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cod_consulta

    function ValidateField_final_consulta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->final_consulta, $this->field_config['final_consulta']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->final_consulta != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->final_consulta) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Final Consulta: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['final_consulta']))
                  {
                      $Campos_Erros['final_consulta'] = array();
                  }
                  $Campos_Erros['final_consulta'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['final_consulta']) || !is_array($this->NM_ajax_info['errList']['final_consulta']))
                  {
                      $this->NM_ajax_info['errList']['final_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['final_consulta'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->final_consulta, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Final Consulta; " ; 
                  if (!isset($Campos_Erros['final_consulta']))
                  {
                      $Campos_Erros['final_consulta'] = array();
                  }
                  $Campos_Erros['final_consulta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['final_consulta']) || !is_array($this->NM_ajax_info['errList']['final_consulta']))
                  {
                      $this->NM_ajax_info['errList']['final_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['final_consulta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['final_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['final_consulta'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Final Consulta" ; 
              if (!isset($Campos_Erros['final_consulta']))
              {
                  $Campos_Erros['final_consulta'] = array();
              }
              $Campos_Erros['final_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['final_consulta']) || !is_array($this->NM_ajax_info['errList']['final_consulta']))
                  {
                      $this->NM_ajax_info['errList']['final_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['final_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'final_consulta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_final_consulta

    function ValidateField_causa_ext(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->causa_ext, $this->field_config['causa_ext']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->causa_ext != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->causa_ext) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Causa Ext: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['causa_ext']))
                  {
                      $Campos_Erros['causa_ext'] = array();
                  }
                  $Campos_Erros['causa_ext'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['causa_ext']) || !is_array($this->NM_ajax_info['errList']['causa_ext']))
                  {
                      $this->NM_ajax_info['errList']['causa_ext'] = array();
                  }
                  $this->NM_ajax_info['errList']['causa_ext'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->causa_ext, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Causa Ext; " ; 
                  if (!isset($Campos_Erros['causa_ext']))
                  {
                      $Campos_Erros['causa_ext'] = array();
                  }
                  $Campos_Erros['causa_ext'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['causa_ext']) || !is_array($this->NM_ajax_info['errList']['causa_ext']))
                  {
                      $this->NM_ajax_info['errList']['causa_ext'] = array();
                  }
                  $this->NM_ajax_info['errList']['causa_ext'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['causa_ext']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['causa_ext'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Causa Ext" ; 
              if (!isset($Campos_Erros['causa_ext']))
              {
                  $Campos_Erros['causa_ext'] = array();
              }
              $Campos_Erros['causa_ext'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['causa_ext']) || !is_array($this->NM_ajax_info['errList']['causa_ext']))
                  {
                      $this->NM_ajax_info['errList']['causa_ext'] = array();
                  }
                  $this->NM_ajax_info['errList']['causa_ext'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'causa_ext';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_causa_ext

    function ValidateField_depto_consulta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->depto_consulta == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['depto_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['depto_consulta'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Departamento por defecto de la consulta" ; 
          if (!isset($Campos_Erros['depto_consulta']))
          {
              $Campos_Erros['depto_consulta'] = array();
          }
          $Campos_Erros['depto_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['depto_consulta']) || !is_array($this->NM_ajax_info['errList']['depto_consulta']))
          {
              $this->NM_ajax_info['errList']['depto_consulta'] = array();
          }
          $this->NM_ajax_info['errList']['depto_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->depto_consulta) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']) && !in_array($this->depto_consulta, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['depto_consulta']))
              {
                  $Campos_Erros['depto_consulta'] = array();
              }
              $Campos_Erros['depto_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['depto_consulta']) || !is_array($this->NM_ajax_info['errList']['depto_consulta']))
              {
                  $this->NM_ajax_info['errList']['depto_consulta'] = array();
              }
              $this->NM_ajax_info['errList']['depto_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'depto_consulta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_depto_consulta

    function ValidateField_muni_consulta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->muni_consulta == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['muni_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['muni_consulta'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Municipio por defecto de la consulta" ; 
          if (!isset($Campos_Erros['muni_consulta']))
          {
              $Campos_Erros['muni_consulta'] = array();
          }
          $Campos_Erros['muni_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['muni_consulta']) || !is_array($this->NM_ajax_info['errList']['muni_consulta']))
          {
              $this->NM_ajax_info['errList']['muni_consulta'] = array();
          }
          $this->NM_ajax_info['errList']['muni_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->muni_consulta) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']) && !in_array($this->muni_consulta, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['muni_consulta']))
              {
                  $Campos_Erros['muni_consulta'] = array();
              }
              $Campos_Erros['muni_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['muni_consulta']) || !is_array($this->NM_ajax_info['errList']['muni_consulta']))
              {
                  $this->NM_ajax_info['errList']['muni_consulta'] = array();
              }
              $this->NM_ajax_info['errList']['muni_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'muni_consulta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_muni_consulta

    function ValidateField_depto_contacto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->depto_contacto, $this->field_config['depto_contacto']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->depto_contacto != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->depto_contacto) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Depto Contacto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['depto_contacto']))
                  {
                      $Campos_Erros['depto_contacto'] = array();
                  }
                  $Campos_Erros['depto_contacto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['depto_contacto']) || !is_array($this->NM_ajax_info['errList']['depto_contacto']))
                  {
                      $this->NM_ajax_info['errList']['depto_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['depto_contacto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->depto_contacto, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Depto Contacto; " ; 
                  if (!isset($Campos_Erros['depto_contacto']))
                  {
                      $Campos_Erros['depto_contacto'] = array();
                  }
                  $Campos_Erros['depto_contacto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['depto_contacto']) || !is_array($this->NM_ajax_info['errList']['depto_contacto']))
                  {
                      $this->NM_ajax_info['errList']['depto_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['depto_contacto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['depto_contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['depto_contacto'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Depto Contacto" ; 
              if (!isset($Campos_Erros['depto_contacto']))
              {
                  $Campos_Erros['depto_contacto'] = array();
              }
              $Campos_Erros['depto_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['depto_contacto']) || !is_array($this->NM_ajax_info['errList']['depto_contacto']))
                  {
                      $this->NM_ajax_info['errList']['depto_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['depto_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'depto_contacto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_depto_contacto

    function ValidateField_muni_contacto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->muni_contacto, $this->field_config['muni_contacto']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->muni_contacto != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->muni_contacto) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Muni Contacto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['muni_contacto']))
                  {
                      $Campos_Erros['muni_contacto'] = array();
                  }
                  $Campos_Erros['muni_contacto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['muni_contacto']) || !is_array($this->NM_ajax_info['errList']['muni_contacto']))
                  {
                      $this->NM_ajax_info['errList']['muni_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['muni_contacto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->muni_contacto, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Muni Contacto; " ; 
                  if (!isset($Campos_Erros['muni_contacto']))
                  {
                      $Campos_Erros['muni_contacto'] = array();
                  }
                  $Campos_Erros['muni_contacto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['muni_contacto']) || !is_array($this->NM_ajax_info['errList']['muni_contacto']))
                  {
                      $this->NM_ajax_info['errList']['muni_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['muni_contacto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['muni_contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['muni_contacto'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Muni Contacto" ; 
              if (!isset($Campos_Erros['muni_contacto']))
              {
                  $Campos_Erros['muni_contacto'] = array();
              }
              $Campos_Erros['muni_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['muni_contacto']) || !is_array($this->NM_ajax_info['errList']['muni_contacto']))
                  {
                      $this->NM_ajax_info['errList']['muni_contacto'] = array();
                  }
                  $this->NM_ajax_info['errList']['muni_contacto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'muni_contacto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_muni_contacto

    function ValidateField_dura_consulta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->dura_consulta, $this->field_config['dura_consulta']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dura_consulta != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->dura_consulta) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dura Consulta: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dura_consulta']))
                  {
                      $Campos_Erros['dura_consulta'] = array();
                  }
                  $Campos_Erros['dura_consulta'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dura_consulta']) || !is_array($this->NM_ajax_info['errList']['dura_consulta']))
                  {
                      $this->NM_ajax_info['errList']['dura_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['dura_consulta'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dura_consulta, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Dura Consulta; " ; 
                  if (!isset($Campos_Erros['dura_consulta']))
                  {
                      $Campos_Erros['dura_consulta'] = array();
                  }
                  $Campos_Erros['dura_consulta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dura_consulta']) || !is_array($this->NM_ajax_info['errList']['dura_consulta']))
                  {
                      $this->NM_ajax_info['errList']['dura_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['dura_consulta'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['dura_consulta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['dura_consulta'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Dura Consulta" ; 
              if (!isset($Campos_Erros['dura_consulta']))
              {
                  $Campos_Erros['dura_consulta'] = array();
              }
              $Campos_Erros['dura_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['dura_consulta']) || !is_array($this->NM_ajax_info['errList']['dura_consulta']))
                  {
                      $this->NM_ajax_info['errList']['dura_consulta'] = array();
                  }
                  $this->NM_ajax_info['errList']['dura_consulta'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dura_consulta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dura_consulta

    function ValidateField_finalidad_cx(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->finalidad_cx, $this->field_config['finalidad_cx']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->finalidad_cx != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->finalidad_cx) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Finalidad Cx: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['finalidad_cx']))
                  {
                      $Campos_Erros['finalidad_cx'] = array();
                  }
                  $Campos_Erros['finalidad_cx'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['finalidad_cx']) || !is_array($this->NM_ajax_info['errList']['finalidad_cx']))
                  {
                      $this->NM_ajax_info['errList']['finalidad_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['finalidad_cx'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->finalidad_cx, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Finalidad Cx; " ; 
                  if (!isset($Campos_Erros['finalidad_cx']))
                  {
                      $Campos_Erros['finalidad_cx'] = array();
                  }
                  $Campos_Erros['finalidad_cx'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['finalidad_cx']) || !is_array($this->NM_ajax_info['errList']['finalidad_cx']))
                  {
                      $this->NM_ajax_info['errList']['finalidad_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['finalidad_cx'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['finalidad_cx']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['finalidad_cx'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Finalidad Cx" ; 
              if (!isset($Campos_Erros['finalidad_cx']))
              {
                  $Campos_Erros['finalidad_cx'] = array();
              }
              $Campos_Erros['finalidad_cx'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['finalidad_cx']) || !is_array($this->NM_ajax_info['errList']['finalidad_cx']))
                  {
                      $this->NM_ajax_info['errList']['finalidad_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['finalidad_cx'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'finalidad_cx';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_finalidad_cx

    function ValidateField_ambito_cx(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ambito_cx, $this->field_config['ambito_cx']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ambito_cx != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->ambito_cx) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ambito Cx: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ambito_cx']))
                  {
                      $Campos_Erros['ambito_cx'] = array();
                  }
                  $Campos_Erros['ambito_cx'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ambito_cx']) || !is_array($this->NM_ajax_info['errList']['ambito_cx']))
                  {
                      $this->NM_ajax_info['errList']['ambito_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['ambito_cx'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ambito_cx, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ambito Cx; " ; 
                  if (!isset($Campos_Erros['ambito_cx']))
                  {
                      $Campos_Erros['ambito_cx'] = array();
                  }
                  $Campos_Erros['ambito_cx'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ambito_cx']) || !is_array($this->NM_ajax_info['errList']['ambito_cx']))
                  {
                      $this->NM_ajax_info['errList']['ambito_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['ambito_cx'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ambito_cx']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ambito_cx'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ambito Cx" ; 
              if (!isset($Campos_Erros['ambito_cx']))
              {
                  $Campos_Erros['ambito_cx'] = array();
              }
              $Campos_Erros['ambito_cx'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ambito_cx']) || !is_array($this->NM_ajax_info['errList']['ambito_cx']))
                  {
                      $this->NM_ajax_info['errList']['ambito_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['ambito_cx'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ambito_cx';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ambito_cx

    function ValidateField_forma_cx(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->forma_cx, $this->field_config['forma_cx']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->forma_cx != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->forma_cx) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Forma Cx: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['forma_cx']))
                  {
                      $Campos_Erros['forma_cx'] = array();
                  }
                  $Campos_Erros['forma_cx'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['forma_cx']) || !is_array($this->NM_ajax_info['errList']['forma_cx']))
                  {
                      $this->NM_ajax_info['errList']['forma_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['forma_cx'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->forma_cx, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Forma Cx; " ; 
                  if (!isset($Campos_Erros['forma_cx']))
                  {
                      $Campos_Erros['forma_cx'] = array();
                  }
                  $Campos_Erros['forma_cx'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['forma_cx']) || !is_array($this->NM_ajax_info['errList']['forma_cx']))
                  {
                      $this->NM_ajax_info['errList']['forma_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['forma_cx'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['forma_cx']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['forma_cx'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Forma Cx" ; 
              if (!isset($Campos_Erros['forma_cx']))
              {
                  $Campos_Erros['forma_cx'] = array();
              }
              $Campos_Erros['forma_cx'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['forma_cx']) || !is_array($this->NM_ajax_info['errList']['forma_cx']))
                  {
                      $this->NM_ajax_info['errList']['forma_cx'] = array();
                  }
                  $this->NM_ajax_info['errList']['forma_cx'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'forma_cx';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_forma_cx

    function ValidateField_ant_enfpropias(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_enfpropias, $this->field_config['ant_enfpropias']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_enfpropias != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_enfpropias) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Enfpropias: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_enfpropias']))
                  {
                      $Campos_Erros['ant_enfpropias'] = array();
                  }
                  $Campos_Erros['ant_enfpropias'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_enfpropias']) || !is_array($this->NM_ajax_info['errList']['ant_enfpropias']))
                  {
                      $this->NM_ajax_info['errList']['ant_enfpropias'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enfpropias'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_enfpropias, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Enfpropias; " ; 
                  if (!isset($Campos_Erros['ant_enfpropias']))
                  {
                      $Campos_Erros['ant_enfpropias'] = array();
                  }
                  $Campos_Erros['ant_enfpropias'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_enfpropias']) || !is_array($this->NM_ajax_info['errList']['ant_enfpropias']))
                  {
                      $this->NM_ajax_info['errList']['ant_enfpropias'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enfpropias'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_enfpropias']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_enfpropias'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Enfpropias" ; 
              if (!isset($Campos_Erros['ant_enfpropias']))
              {
                  $Campos_Erros['ant_enfpropias'] = array();
              }
              $Campos_Erros['ant_enfpropias'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_enfpropias']) || !is_array($this->NM_ajax_info['errList']['ant_enfpropias']))
                  {
                      $this->NM_ajax_info['errList']['ant_enfpropias'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enfpropias'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_enfpropias';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_enfpropias

    function ValidateField_ant_enffami(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_enffami, $this->field_config['ant_enffami']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_enffami != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_enffami) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Enffami: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_enffami']))
                  {
                      $Campos_Erros['ant_enffami'] = array();
                  }
                  $Campos_Erros['ant_enffami'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_enffami']) || !is_array($this->NM_ajax_info['errList']['ant_enffami']))
                  {
                      $this->NM_ajax_info['errList']['ant_enffami'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enffami'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_enffami, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Enffami; " ; 
                  if (!isset($Campos_Erros['ant_enffami']))
                  {
                      $Campos_Erros['ant_enffami'] = array();
                  }
                  $Campos_Erros['ant_enffami'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_enffami']) || !is_array($this->NM_ajax_info['errList']['ant_enffami']))
                  {
                      $this->NM_ajax_info['errList']['ant_enffami'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enffami'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_enffami']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_enffami'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Enffami" ; 
              if (!isset($Campos_Erros['ant_enffami']))
              {
                  $Campos_Erros['ant_enffami'] = array();
              }
              $Campos_Erros['ant_enffami'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_enffami']) || !is_array($this->NM_ajax_info['errList']['ant_enffami']))
                  {
                      $this->NM_ajax_info['errList']['ant_enffami'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enffami'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_enffami';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_enffami

    function ValidateField_ant_enfpsiquiatricas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_enfpsiquiatricas, $this->field_config['ant_enfpsiquiatricas']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_enfpsiquiatricas != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_enfpsiquiatricas) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Enfpsiquiatricas: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_enfpsiquiatricas']))
                  {
                      $Campos_Erros['ant_enfpsiquiatricas'] = array();
                  }
                  $Campos_Erros['ant_enfpsiquiatricas'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_enfpsiquiatricas']) || !is_array($this->NM_ajax_info['errList']['ant_enfpsiquiatricas']))
                  {
                      $this->NM_ajax_info['errList']['ant_enfpsiquiatricas'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enfpsiquiatricas'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_enfpsiquiatricas, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Enfpsiquiatricas; " ; 
                  if (!isset($Campos_Erros['ant_enfpsiquiatricas']))
                  {
                      $Campos_Erros['ant_enfpsiquiatricas'] = array();
                  }
                  $Campos_Erros['ant_enfpsiquiatricas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_enfpsiquiatricas']) || !is_array($this->NM_ajax_info['errList']['ant_enfpsiquiatricas']))
                  {
                      $this->NM_ajax_info['errList']['ant_enfpsiquiatricas'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enfpsiquiatricas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_enfpsiquiatricas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_enfpsiquiatricas'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Enfpsiquiatricas" ; 
              if (!isset($Campos_Erros['ant_enfpsiquiatricas']))
              {
                  $Campos_Erros['ant_enfpsiquiatricas'] = array();
              }
              $Campos_Erros['ant_enfpsiquiatricas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_enfpsiquiatricas']) || !is_array($this->NM_ajax_info['errList']['ant_enfpsiquiatricas']))
                  {
                      $this->NM_ajax_info['errList']['ant_enfpsiquiatricas'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_enfpsiquiatricas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_enfpsiquiatricas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_enfpsiquiatricas

    function ValidateField_ant_medicamentos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_medicamentos, $this->field_config['ant_medicamentos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_medicamentos != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_medicamentos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Medicamentos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_medicamentos']))
                  {
                      $Campos_Erros['ant_medicamentos'] = array();
                  }
                  $Campos_Erros['ant_medicamentos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_medicamentos']) || !is_array($this->NM_ajax_info['errList']['ant_medicamentos']))
                  {
                      $this->NM_ajax_info['errList']['ant_medicamentos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_medicamentos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_medicamentos, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Medicamentos; " ; 
                  if (!isset($Campos_Erros['ant_medicamentos']))
                  {
                      $Campos_Erros['ant_medicamentos'] = array();
                  }
                  $Campos_Erros['ant_medicamentos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_medicamentos']) || !is_array($this->NM_ajax_info['errList']['ant_medicamentos']))
                  {
                      $this->NM_ajax_info['errList']['ant_medicamentos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_medicamentos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_medicamentos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_medicamentos'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Medicamentos" ; 
              if (!isset($Campos_Erros['ant_medicamentos']))
              {
                  $Campos_Erros['ant_medicamentos'] = array();
              }
              $Campos_Erros['ant_medicamentos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_medicamentos']) || !is_array($this->NM_ajax_info['errList']['ant_medicamentos']))
                  {
                      $this->NM_ajax_info['errList']['ant_medicamentos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_medicamentos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_medicamentos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_medicamentos

    function ValidateField_ant_alergias(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_alergias, $this->field_config['ant_alergias']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_alergias != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_alergias) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Alergias: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_alergias']))
                  {
                      $Campos_Erros['ant_alergias'] = array();
                  }
                  $Campos_Erros['ant_alergias'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_alergias']) || !is_array($this->NM_ajax_info['errList']['ant_alergias']))
                  {
                      $this->NM_ajax_info['errList']['ant_alergias'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_alergias'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_alergias, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Alergias; " ; 
                  if (!isset($Campos_Erros['ant_alergias']))
                  {
                      $Campos_Erros['ant_alergias'] = array();
                  }
                  $Campos_Erros['ant_alergias'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_alergias']) || !is_array($this->NM_ajax_info['errList']['ant_alergias']))
                  {
                      $this->NM_ajax_info['errList']['ant_alergias'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_alergias'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_alergias']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_alergias'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Alergias" ; 
              if (!isset($Campos_Erros['ant_alergias']))
              {
                  $Campos_Erros['ant_alergias'] = array();
              }
              $Campos_Erros['ant_alergias'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_alergias']) || !is_array($this->NM_ajax_info['errList']['ant_alergias']))
                  {
                      $this->NM_ajax_info['errList']['ant_alergias'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_alergias'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_alergias';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_alergias

    function ValidateField_ant_quirurgicos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_quirurgicos, $this->field_config['ant_quirurgicos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_quirurgicos != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_quirurgicos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Quirurgicos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_quirurgicos']))
                  {
                      $Campos_Erros['ant_quirurgicos'] = array();
                  }
                  $Campos_Erros['ant_quirurgicos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_quirurgicos']) || !is_array($this->NM_ajax_info['errList']['ant_quirurgicos']))
                  {
                      $this->NM_ajax_info['errList']['ant_quirurgicos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_quirurgicos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_quirurgicos, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Quirurgicos; " ; 
                  if (!isset($Campos_Erros['ant_quirurgicos']))
                  {
                      $Campos_Erros['ant_quirurgicos'] = array();
                  }
                  $Campos_Erros['ant_quirurgicos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_quirurgicos']) || !is_array($this->NM_ajax_info['errList']['ant_quirurgicos']))
                  {
                      $this->NM_ajax_info['errList']['ant_quirurgicos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_quirurgicos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_quirurgicos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_quirurgicos'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Quirurgicos" ; 
              if (!isset($Campos_Erros['ant_quirurgicos']))
              {
                  $Campos_Erros['ant_quirurgicos'] = array();
              }
              $Campos_Erros['ant_quirurgicos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_quirurgicos']) || !is_array($this->NM_ajax_info['errList']['ant_quirurgicos']))
                  {
                      $this->NM_ajax_info['errList']['ant_quirurgicos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_quirurgicos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_quirurgicos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_quirurgicos

    function ValidateField_ant_traumaticos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_traumaticos, $this->field_config['ant_traumaticos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_traumaticos != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_traumaticos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Traumaticos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_traumaticos']))
                  {
                      $Campos_Erros['ant_traumaticos'] = array();
                  }
                  $Campos_Erros['ant_traumaticos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_traumaticos']) || !is_array($this->NM_ajax_info['errList']['ant_traumaticos']))
                  {
                      $this->NM_ajax_info['errList']['ant_traumaticos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_traumaticos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_traumaticos, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Traumaticos; " ; 
                  if (!isset($Campos_Erros['ant_traumaticos']))
                  {
                      $Campos_Erros['ant_traumaticos'] = array();
                  }
                  $Campos_Erros['ant_traumaticos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_traumaticos']) || !is_array($this->NM_ajax_info['errList']['ant_traumaticos']))
                  {
                      $this->NM_ajax_info['errList']['ant_traumaticos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_traumaticos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_traumaticos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_traumaticos'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Traumaticos" ; 
              if (!isset($Campos_Erros['ant_traumaticos']))
              {
                  $Campos_Erros['ant_traumaticos'] = array();
              }
              $Campos_Erros['ant_traumaticos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_traumaticos']) || !is_array($this->NM_ajax_info['errList']['ant_traumaticos']))
                  {
                      $this->NM_ajax_info['errList']['ant_traumaticos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_traumaticos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_traumaticos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_traumaticos

    function ValidateField_ant_ginemenarca(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_ginemenarca, $this->field_config['ant_ginemenarca']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_ginemenarca != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_ginemenarca) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Ginemenarca: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_ginemenarca']))
                  {
                      $Campos_Erros['ant_ginemenarca'] = array();
                  }
                  $Campos_Erros['ant_ginemenarca'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_ginemenarca']) || !is_array($this->NM_ajax_info['errList']['ant_ginemenarca']))
                  {
                      $this->NM_ajax_info['errList']['ant_ginemenarca'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_ginemenarca'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_ginemenarca, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Ginemenarca; " ; 
                  if (!isset($Campos_Erros['ant_ginemenarca']))
                  {
                      $Campos_Erros['ant_ginemenarca'] = array();
                  }
                  $Campos_Erros['ant_ginemenarca'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_ginemenarca']) || !is_array($this->NM_ajax_info['errList']['ant_ginemenarca']))
                  {
                      $this->NM_ajax_info['errList']['ant_ginemenarca'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_ginemenarca'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_ginemenarca']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_ginemenarca'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Ginemenarca" ; 
              if (!isset($Campos_Erros['ant_ginemenarca']))
              {
                  $Campos_Erros['ant_ginemenarca'] = array();
              }
              $Campos_Erros['ant_ginemenarca'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_ginemenarca']) || !is_array($this->NM_ajax_info['errList']['ant_ginemenarca']))
                  {
                      $this->NM_ajax_info['errList']['ant_ginemenarca'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_ginemenarca'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_ginemenarca';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_ginemenarca

    function ValidateField_ant_gineciclos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_gineciclos, $this->field_config['ant_gineciclos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_gineciclos != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_gineciclos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Gineciclos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_gineciclos']))
                  {
                      $Campos_Erros['ant_gineciclos'] = array();
                  }
                  $Campos_Erros['ant_gineciclos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_gineciclos']) || !is_array($this->NM_ajax_info['errList']['ant_gineciclos']))
                  {
                      $this->NM_ajax_info['errList']['ant_gineciclos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_gineciclos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_gineciclos, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Gineciclos; " ; 
                  if (!isset($Campos_Erros['ant_gineciclos']))
                  {
                      $Campos_Erros['ant_gineciclos'] = array();
                  }
                  $Campos_Erros['ant_gineciclos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_gineciclos']) || !is_array($this->NM_ajax_info['errList']['ant_gineciclos']))
                  {
                      $this->NM_ajax_info['errList']['ant_gineciclos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_gineciclos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_gineciclos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_gineciclos'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Gineciclos" ; 
              if (!isset($Campos_Erros['ant_gineciclos']))
              {
                  $Campos_Erros['ant_gineciclos'] = array();
              }
              $Campos_Erros['ant_gineciclos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_gineciclos']) || !is_array($this->NM_ajax_info['errList']['ant_gineciclos']))
                  {
                      $this->NM_ajax_info['errList']['ant_gineciclos'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_gineciclos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_gineciclos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_gineciclos

    function ValidateField_ant_fur(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_fur, $this->field_config['ant_fur']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_fur != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_fur) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Fur: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_fur']))
                  {
                      $Campos_Erros['ant_fur'] = array();
                  }
                  $Campos_Erros['ant_fur'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_fur']) || !is_array($this->NM_ajax_info['errList']['ant_fur']))
                  {
                      $this->NM_ajax_info['errList']['ant_fur'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_fur'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_fur, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Fur; " ; 
                  if (!isset($Campos_Erros['ant_fur']))
                  {
                      $Campos_Erros['ant_fur'] = array();
                  }
                  $Campos_Erros['ant_fur'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_fur']) || !is_array($this->NM_ajax_info['errList']['ant_fur']))
                  {
                      $this->NM_ajax_info['errList']['ant_fur'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_fur'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_fur']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_fur'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Fur" ; 
              if (!isset($Campos_Erros['ant_fur']))
              {
                  $Campos_Erros['ant_fur'] = array();
              }
              $Campos_Erros['ant_fur'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_fur']) || !is_array($this->NM_ajax_info['errList']['ant_fur']))
                  {
                      $this->NM_ajax_info['errList']['ant_fur'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_fur'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_fur';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_fur

    function ValidateField_ant_gineplanifica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->ant_gineplanifica, $this->field_config['ant_gineplanifica']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ant_gineplanifica != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->ant_gineplanifica) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Gineplanifica: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ant_gineplanifica']))
                  {
                      $Campos_Erros['ant_gineplanifica'] = array();
                  }
                  $Campos_Erros['ant_gineplanifica'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ant_gineplanifica']) || !is_array($this->NM_ajax_info['errList']['ant_gineplanifica']))
                  {
                      $this->NM_ajax_info['errList']['ant_gineplanifica'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_gineplanifica'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ant_gineplanifica, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ant Gineplanifica; " ; 
                  if (!isset($Campos_Erros['ant_gineplanifica']))
                  {
                      $Campos_Erros['ant_gineplanifica'] = array();
                  }
                  $Campos_Erros['ant_gineplanifica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ant_gineplanifica']) || !is_array($this->NM_ajax_info['errList']['ant_gineplanifica']))
                  {
                      $this->NM_ajax_info['errList']['ant_gineplanifica'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_gineplanifica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_gineplanifica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['ant_gineplanifica'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Ant Gineplanifica" ; 
              if (!isset($Campos_Erros['ant_gineplanifica']))
              {
                  $Campos_Erros['ant_gineplanifica'] = array();
              }
              $Campos_Erros['ant_gineplanifica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['ant_gineplanifica']) || !is_array($this->NM_ajax_info['errList']['ant_gineplanifica']))
                  {
                      $this->NM_ajax_info['errList']['ant_gineplanifica'] = array();
                  }
                  $this->NM_ajax_info['errList']['ant_gineplanifica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ant_gineplanifica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ant_gineplanifica

    function ValidateField_obs_gestaciones(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->obs_gestaciones, $this->field_config['obs_gestaciones']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->obs_gestaciones != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->obs_gestaciones) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Gestaciones: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['obs_gestaciones']))
                  {
                      $Campos_Erros['obs_gestaciones'] = array();
                  }
                  $Campos_Erros['obs_gestaciones'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['obs_gestaciones']) || !is_array($this->NM_ajax_info['errList']['obs_gestaciones']))
                  {
                      $this->NM_ajax_info['errList']['obs_gestaciones'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_gestaciones'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->obs_gestaciones, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Gestaciones; " ; 
                  if (!isset($Campos_Erros['obs_gestaciones']))
                  {
                      $Campos_Erros['obs_gestaciones'] = array();
                  }
                  $Campos_Erros['obs_gestaciones'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['obs_gestaciones']) || !is_array($this->NM_ajax_info['errList']['obs_gestaciones']))
                  {
                      $this->NM_ajax_info['errList']['obs_gestaciones'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_gestaciones'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_gestaciones']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_gestaciones'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Obs Gestaciones" ; 
              if (!isset($Campos_Erros['obs_gestaciones']))
              {
                  $Campos_Erros['obs_gestaciones'] = array();
              }
              $Campos_Erros['obs_gestaciones'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['obs_gestaciones']) || !is_array($this->NM_ajax_info['errList']['obs_gestaciones']))
                  {
                      $this->NM_ajax_info['errList']['obs_gestaciones'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_gestaciones'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'obs_gestaciones';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_obs_gestaciones

    function ValidateField_obs_partos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->obs_partos, $this->field_config['obs_partos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->obs_partos != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->obs_partos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Partos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['obs_partos']))
                  {
                      $Campos_Erros['obs_partos'] = array();
                  }
                  $Campos_Erros['obs_partos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['obs_partos']) || !is_array($this->NM_ajax_info['errList']['obs_partos']))
                  {
                      $this->NM_ajax_info['errList']['obs_partos'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_partos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->obs_partos, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Partos; " ; 
                  if (!isset($Campos_Erros['obs_partos']))
                  {
                      $Campos_Erros['obs_partos'] = array();
                  }
                  $Campos_Erros['obs_partos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['obs_partos']) || !is_array($this->NM_ajax_info['errList']['obs_partos']))
                  {
                      $this->NM_ajax_info['errList']['obs_partos'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_partos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_partos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_partos'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Obs Partos" ; 
              if (!isset($Campos_Erros['obs_partos']))
              {
                  $Campos_Erros['obs_partos'] = array();
              }
              $Campos_Erros['obs_partos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['obs_partos']) || !is_array($this->NM_ajax_info['errList']['obs_partos']))
                  {
                      $this->NM_ajax_info['errList']['obs_partos'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_partos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'obs_partos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_obs_partos

    function ValidateField_obs_cesareas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->obs_cesareas, $this->field_config['obs_cesareas']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->obs_cesareas != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->obs_cesareas) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Cesareas: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['obs_cesareas']))
                  {
                      $Campos_Erros['obs_cesareas'] = array();
                  }
                  $Campos_Erros['obs_cesareas'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['obs_cesareas']) || !is_array($this->NM_ajax_info['errList']['obs_cesareas']))
                  {
                      $this->NM_ajax_info['errList']['obs_cesareas'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_cesareas'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->obs_cesareas, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Cesareas; " ; 
                  if (!isset($Campos_Erros['obs_cesareas']))
                  {
                      $Campos_Erros['obs_cesareas'] = array();
                  }
                  $Campos_Erros['obs_cesareas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['obs_cesareas']) || !is_array($this->NM_ajax_info['errList']['obs_cesareas']))
                  {
                      $this->NM_ajax_info['errList']['obs_cesareas'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_cesareas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_cesareas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_cesareas'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Obs Cesareas" ; 
              if (!isset($Campos_Erros['obs_cesareas']))
              {
                  $Campos_Erros['obs_cesareas'] = array();
              }
              $Campos_Erros['obs_cesareas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['obs_cesareas']) || !is_array($this->NM_ajax_info['errList']['obs_cesareas']))
                  {
                      $this->NM_ajax_info['errList']['obs_cesareas'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_cesareas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'obs_cesareas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_obs_cesareas

    function ValidateField_obs_upn(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->obs_upn, $this->field_config['obs_upn']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->obs_upn != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->obs_upn) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Upn: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['obs_upn']))
                  {
                      $Campos_Erros['obs_upn'] = array();
                  }
                  $Campos_Erros['obs_upn'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['obs_upn']) || !is_array($this->NM_ajax_info['errList']['obs_upn']))
                  {
                      $this->NM_ajax_info['errList']['obs_upn'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_upn'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->obs_upn, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Upn; " ; 
                  if (!isset($Campos_Erros['obs_upn']))
                  {
                      $Campos_Erros['obs_upn'] = array();
                  }
                  $Campos_Erros['obs_upn'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['obs_upn']) || !is_array($this->NM_ajax_info['errList']['obs_upn']))
                  {
                      $this->NM_ajax_info['errList']['obs_upn'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_upn'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_upn']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_upn'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Obs Upn" ; 
              if (!isset($Campos_Erros['obs_upn']))
              {
                  $Campos_Erros['obs_upn'] = array();
              }
              $Campos_Erros['obs_upn'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['obs_upn']) || !is_array($this->NM_ajax_info['errList']['obs_upn']))
                  {
                      $this->NM_ajax_info['errList']['obs_upn'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_upn'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'obs_upn';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_obs_upn

    function ValidateField_obs_hijosvivos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->obs_hijosvivos, $this->field_config['obs_hijosvivos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->obs_hijosvivos != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->obs_hijosvivos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Hijosvivos: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['obs_hijosvivos']))
                  {
                      $Campos_Erros['obs_hijosvivos'] = array();
                  }
                  $Campos_Erros['obs_hijosvivos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['obs_hijosvivos']) || !is_array($this->NM_ajax_info['errList']['obs_hijosvivos']))
                  {
                      $this->NM_ajax_info['errList']['obs_hijosvivos'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_hijosvivos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->obs_hijosvivos, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Obs Hijosvivos; " ; 
                  if (!isset($Campos_Erros['obs_hijosvivos']))
                  {
                      $Campos_Erros['obs_hijosvivos'] = array();
                  }
                  $Campos_Erros['obs_hijosvivos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['obs_hijosvivos']) || !is_array($this->NM_ajax_info['errList']['obs_hijosvivos']))
                  {
                      $this->NM_ajax_info['errList']['obs_hijosvivos'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_hijosvivos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_hijosvivos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['obs_hijosvivos'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Obs Hijosvivos" ; 
              if (!isset($Campos_Erros['obs_hijosvivos']))
              {
                  $Campos_Erros['obs_hijosvivos'] = array();
              }
              $Campos_Erros['obs_hijosvivos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['obs_hijosvivos']) || !is_array($this->NM_ajax_info['errList']['obs_hijosvivos']))
                  {
                      $this->NM_ajax_info['errList']['obs_hijosvivos'] = array();
                  }
                  $this->NM_ajax_info['errList']['obs_hijosvivos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'obs_hijosvivos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_obs_hijosvivos

    function ValidateField_otros_fuma(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->otros_fuma, $this->field_config['otros_fuma']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->otros_fuma != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->otros_fuma) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Fuma: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['otros_fuma']))
                  {
                      $Campos_Erros['otros_fuma'] = array();
                  }
                  $Campos_Erros['otros_fuma'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['otros_fuma']) || !is_array($this->NM_ajax_info['errList']['otros_fuma']))
                  {
                      $this->NM_ajax_info['errList']['otros_fuma'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_fuma'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->otros_fuma, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Fuma; " ; 
                  if (!isset($Campos_Erros['otros_fuma']))
                  {
                      $Campos_Erros['otros_fuma'] = array();
                  }
                  $Campos_Erros['otros_fuma'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['otros_fuma']) || !is_array($this->NM_ajax_info['errList']['otros_fuma']))
                  {
                      $this->NM_ajax_info['errList']['otros_fuma'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_fuma'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['otros_fuma']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['otros_fuma'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Otros Fuma" ; 
              if (!isset($Campos_Erros['otros_fuma']))
              {
                  $Campos_Erros['otros_fuma'] = array();
              }
              $Campos_Erros['otros_fuma'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['otros_fuma']) || !is_array($this->NM_ajax_info['errList']['otros_fuma']))
                  {
                      $this->NM_ajax_info['errList']['otros_fuma'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_fuma'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otros_fuma';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otros_fuma

    function ValidateField_otros_psicoactivas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->otros_psicoactivas, $this->field_config['otros_psicoactivas']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->otros_psicoactivas != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->otros_psicoactivas) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Psicoactivas: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['otros_psicoactivas']))
                  {
                      $Campos_Erros['otros_psicoactivas'] = array();
                  }
                  $Campos_Erros['otros_psicoactivas'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['otros_psicoactivas']) || !is_array($this->NM_ajax_info['errList']['otros_psicoactivas']))
                  {
                      $this->NM_ajax_info['errList']['otros_psicoactivas'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_psicoactivas'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->otros_psicoactivas, 3, 0, -0, 999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Otros Psicoactivas; " ; 
                  if (!isset($Campos_Erros['otros_psicoactivas']))
                  {
                      $Campos_Erros['otros_psicoactivas'] = array();
                  }
                  $Campos_Erros['otros_psicoactivas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['otros_psicoactivas']) || !is_array($this->NM_ajax_info['errList']['otros_psicoactivas']))
                  {
                      $this->NM_ajax_info['errList']['otros_psicoactivas'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_psicoactivas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['otros_psicoactivas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['otros_psicoactivas'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Otros Psicoactivas" ; 
              if (!isset($Campos_Erros['otros_psicoactivas']))
              {
                  $Campos_Erros['otros_psicoactivas'] = array();
              }
              $Campos_Erros['otros_psicoactivas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['otros_psicoactivas']) || !is_array($this->NM_ajax_info['errList']['otros_psicoactivas']))
                  {
                      $this->NM_ajax_info['errList']['otros_psicoactivas'] = array();
                  }
                  $this->NM_ajax_info['errList']['otros_psicoactivas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'otros_psicoactivas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_otros_psicoactivas

    function ValidateField_url_telemedicina(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['url_telemedicina']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['php_cmp_required']['url_telemedicina'] == "on")) 
      { 
          if ($this->url_telemedicina == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Url Telemedicina" ; 
              if (!isset($Campos_Erros['url_telemedicina']))
              {
                  $Campos_Erros['url_telemedicina'] = array();
              }
              $Campos_Erros['url_telemedicina'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['url_telemedicina']) || !is_array($this->NM_ajax_info['errList']['url_telemedicina']))
                  {
                      $this->NM_ajax_info['errList']['url_telemedicina'] = array();
                  }
                  $this->NM_ajax_info['errList']['url_telemedicina'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->url_telemedicina) > 100) 
          { 
              $hasError = true;
              $Campos_Crit .= "Url Telemedicina " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['url_telemedicina']))
              {
                  $Campos_Erros['url_telemedicina'] = array();
              }
              $Campos_Erros['url_telemedicina'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['url_telemedicina']) || !is_array($this->NM_ajax_info['errList']['url_telemedicina']))
              {
                  $this->NM_ajax_info['errList']['url_telemedicina'] = array();
              }
              $this->NM_ajax_info['errList']['url_telemedicina'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'url_telemedicina';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_url_telemedicina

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
    $this->nmgp_dados_form['id_preconfig'] = $this->id_preconfig;
    $this->nmgp_dados_form['usuario'] = $this->usuario;
    $this->nmgp_dados_form['cod_consulta'] = $this->cod_consulta;
    $this->nmgp_dados_form['final_consulta'] = $this->final_consulta;
    $this->nmgp_dados_form['causa_ext'] = $this->causa_ext;
    $this->nmgp_dados_form['depto_consulta'] = $this->depto_consulta;
    $this->nmgp_dados_form['muni_consulta'] = $this->muni_consulta;
    $this->nmgp_dados_form['depto_contacto'] = $this->depto_contacto;
    $this->nmgp_dados_form['muni_contacto'] = $this->muni_contacto;
    $this->nmgp_dados_form['dura_consulta'] = $this->dura_consulta;
    $this->nmgp_dados_form['finalidad_cx'] = $this->finalidad_cx;
    $this->nmgp_dados_form['ambito_cx'] = $this->ambito_cx;
    $this->nmgp_dados_form['forma_cx'] = $this->forma_cx;
    $this->nmgp_dados_form['ant_enfpropias'] = $this->ant_enfpropias;
    $this->nmgp_dados_form['ant_enffami'] = $this->ant_enffami;
    $this->nmgp_dados_form['ant_enfpsiquiatricas'] = $this->ant_enfpsiquiatricas;
    $this->nmgp_dados_form['ant_medicamentos'] = $this->ant_medicamentos;
    $this->nmgp_dados_form['ant_alergias'] = $this->ant_alergias;
    $this->nmgp_dados_form['ant_quirurgicos'] = $this->ant_quirurgicos;
    $this->nmgp_dados_form['ant_traumaticos'] = $this->ant_traumaticos;
    $this->nmgp_dados_form['ant_ginemenarca'] = $this->ant_ginemenarca;
    $this->nmgp_dados_form['ant_gineciclos'] = $this->ant_gineciclos;
    $this->nmgp_dados_form['ant_fur'] = $this->ant_fur;
    $this->nmgp_dados_form['ant_gineplanifica'] = $this->ant_gineplanifica;
    $this->nmgp_dados_form['obs_gestaciones'] = $this->obs_gestaciones;
    $this->nmgp_dados_form['obs_partos'] = $this->obs_partos;
    $this->nmgp_dados_form['obs_cesareas'] = $this->obs_cesareas;
    $this->nmgp_dados_form['obs_upn'] = $this->obs_upn;
    $this->nmgp_dados_form['obs_hijosvivos'] = $this->obs_hijosvivos;
    $this->nmgp_dados_form['otros_fuma'] = $this->otros_fuma;
    $this->nmgp_dados_form['otros_psicoactivas'] = $this->otros_psicoactivas;
    $this->nmgp_dados_form['url_telemedicina'] = $this->url_telemedicina;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['id_preconfig'] = $this->id_preconfig;
      nm_limpa_numero($this->id_preconfig, $this->field_config['id_preconfig']['symbol_grp']) ; 
      $this->Before_unformat['usuario'] = $this->usuario;
      nm_limpa_numero($this->usuario, $this->field_config['usuario']['symbol_grp']) ; 
      $this->Before_unformat['cod_consulta'] = $this->cod_consulta;
      nm_limpa_numero($this->cod_consulta, $this->field_config['cod_consulta']['symbol_grp']) ; 
      $this->Before_unformat['final_consulta'] = $this->final_consulta;
      nm_limpa_numero($this->final_consulta, $this->field_config['final_consulta']['symbol_grp']) ; 
      $this->Before_unformat['causa_ext'] = $this->causa_ext;
      nm_limpa_numero($this->causa_ext, $this->field_config['causa_ext']['symbol_grp']) ; 
      $this->Before_unformat['depto_contacto'] = $this->depto_contacto;
      nm_limpa_numero($this->depto_contacto, $this->field_config['depto_contacto']['symbol_grp']) ; 
      $this->Before_unformat['muni_contacto'] = $this->muni_contacto;
      nm_limpa_numero($this->muni_contacto, $this->field_config['muni_contacto']['symbol_grp']) ; 
      $this->Before_unformat['dura_consulta'] = $this->dura_consulta;
      nm_limpa_numero($this->dura_consulta, $this->field_config['dura_consulta']['symbol_grp']) ; 
      $this->Before_unformat['finalidad_cx'] = $this->finalidad_cx;
      nm_limpa_numero($this->finalidad_cx, $this->field_config['finalidad_cx']['symbol_grp']) ; 
      $this->Before_unformat['ambito_cx'] = $this->ambito_cx;
      nm_limpa_numero($this->ambito_cx, $this->field_config['ambito_cx']['symbol_grp']) ; 
      $this->Before_unformat['forma_cx'] = $this->forma_cx;
      nm_limpa_numero($this->forma_cx, $this->field_config['forma_cx']['symbol_grp']) ; 
      $this->Before_unformat['ant_enfpropias'] = $this->ant_enfpropias;
      nm_limpa_numero($this->ant_enfpropias, $this->field_config['ant_enfpropias']['symbol_grp']) ; 
      $this->Before_unformat['ant_enffami'] = $this->ant_enffami;
      nm_limpa_numero($this->ant_enffami, $this->field_config['ant_enffami']['symbol_grp']) ; 
      $this->Before_unformat['ant_enfpsiquiatricas'] = $this->ant_enfpsiquiatricas;
      nm_limpa_numero($this->ant_enfpsiquiatricas, $this->field_config['ant_enfpsiquiatricas']['symbol_grp']) ; 
      $this->Before_unformat['ant_medicamentos'] = $this->ant_medicamentos;
      nm_limpa_numero($this->ant_medicamentos, $this->field_config['ant_medicamentos']['symbol_grp']) ; 
      $this->Before_unformat['ant_alergias'] = $this->ant_alergias;
      nm_limpa_numero($this->ant_alergias, $this->field_config['ant_alergias']['symbol_grp']) ; 
      $this->Before_unformat['ant_quirurgicos'] = $this->ant_quirurgicos;
      nm_limpa_numero($this->ant_quirurgicos, $this->field_config['ant_quirurgicos']['symbol_grp']) ; 
      $this->Before_unformat['ant_traumaticos'] = $this->ant_traumaticos;
      nm_limpa_numero($this->ant_traumaticos, $this->field_config['ant_traumaticos']['symbol_grp']) ; 
      $this->Before_unformat['ant_ginemenarca'] = $this->ant_ginemenarca;
      nm_limpa_numero($this->ant_ginemenarca, $this->field_config['ant_ginemenarca']['symbol_grp']) ; 
      $this->Before_unformat['ant_gineciclos'] = $this->ant_gineciclos;
      nm_limpa_numero($this->ant_gineciclos, $this->field_config['ant_gineciclos']['symbol_grp']) ; 
      $this->Before_unformat['ant_fur'] = $this->ant_fur;
      nm_limpa_numero($this->ant_fur, $this->field_config['ant_fur']['symbol_grp']) ; 
      $this->Before_unformat['ant_gineplanifica'] = $this->ant_gineplanifica;
      nm_limpa_numero($this->ant_gineplanifica, $this->field_config['ant_gineplanifica']['symbol_grp']) ; 
      $this->Before_unformat['obs_gestaciones'] = $this->obs_gestaciones;
      nm_limpa_numero($this->obs_gestaciones, $this->field_config['obs_gestaciones']['symbol_grp']) ; 
      $this->Before_unformat['obs_partos'] = $this->obs_partos;
      nm_limpa_numero($this->obs_partos, $this->field_config['obs_partos']['symbol_grp']) ; 
      $this->Before_unformat['obs_cesareas'] = $this->obs_cesareas;
      nm_limpa_numero($this->obs_cesareas, $this->field_config['obs_cesareas']['symbol_grp']) ; 
      $this->Before_unformat['obs_upn'] = $this->obs_upn;
      nm_limpa_numero($this->obs_upn, $this->field_config['obs_upn']['symbol_grp']) ; 
      $this->Before_unformat['obs_hijosvivos'] = $this->obs_hijosvivos;
      nm_limpa_numero($this->obs_hijosvivos, $this->field_config['obs_hijosvivos']['symbol_grp']) ; 
      $this->Before_unformat['otros_fuma'] = $this->otros_fuma;
      nm_limpa_numero($this->otros_fuma, $this->field_config['otros_fuma']['symbol_grp']) ; 
      $this->Before_unformat['otros_psicoactivas'] = $this->otros_psicoactivas;
      nm_limpa_numero($this->otros_psicoactivas, $this->field_config['otros_psicoactivas']['symbol_grp']) ; 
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
      if ($Nome_Campo == "id_preconfig")
      {
          nm_limpa_numero($this->id_preconfig, $this->field_config['id_preconfig']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "usuario")
      {
          nm_limpa_numero($this->usuario, $this->field_config['usuario']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "cod_consulta")
      {
          nm_limpa_numero($this->cod_consulta, $this->field_config['cod_consulta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "final_consulta")
      {
          nm_limpa_numero($this->final_consulta, $this->field_config['final_consulta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "causa_ext")
      {
          nm_limpa_numero($this->causa_ext, $this->field_config['causa_ext']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "depto_contacto")
      {
          nm_limpa_numero($this->depto_contacto, $this->field_config['depto_contacto']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "muni_contacto")
      {
          nm_limpa_numero($this->muni_contacto, $this->field_config['muni_contacto']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "dura_consulta")
      {
          nm_limpa_numero($this->dura_consulta, $this->field_config['dura_consulta']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "finalidad_cx")
      {
          nm_limpa_numero($this->finalidad_cx, $this->field_config['finalidad_cx']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ambito_cx")
      {
          nm_limpa_numero($this->ambito_cx, $this->field_config['ambito_cx']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "forma_cx")
      {
          nm_limpa_numero($this->forma_cx, $this->field_config['forma_cx']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_enfpropias")
      {
          nm_limpa_numero($this->ant_enfpropias, $this->field_config['ant_enfpropias']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_enffami")
      {
          nm_limpa_numero($this->ant_enffami, $this->field_config['ant_enffami']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_enfpsiquiatricas")
      {
          nm_limpa_numero($this->ant_enfpsiquiatricas, $this->field_config['ant_enfpsiquiatricas']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_medicamentos")
      {
          nm_limpa_numero($this->ant_medicamentos, $this->field_config['ant_medicamentos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_alergias")
      {
          nm_limpa_numero($this->ant_alergias, $this->field_config['ant_alergias']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_quirurgicos")
      {
          nm_limpa_numero($this->ant_quirurgicos, $this->field_config['ant_quirurgicos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_traumaticos")
      {
          nm_limpa_numero($this->ant_traumaticos, $this->field_config['ant_traumaticos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_ginemenarca")
      {
          nm_limpa_numero($this->ant_ginemenarca, $this->field_config['ant_ginemenarca']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_gineciclos")
      {
          nm_limpa_numero($this->ant_gineciclos, $this->field_config['ant_gineciclos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_fur")
      {
          nm_limpa_numero($this->ant_fur, $this->field_config['ant_fur']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ant_gineplanifica")
      {
          nm_limpa_numero($this->ant_gineplanifica, $this->field_config['ant_gineplanifica']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "obs_gestaciones")
      {
          nm_limpa_numero($this->obs_gestaciones, $this->field_config['obs_gestaciones']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "obs_partos")
      {
          nm_limpa_numero($this->obs_partos, $this->field_config['obs_partos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "obs_cesareas")
      {
          nm_limpa_numero($this->obs_cesareas, $this->field_config['obs_cesareas']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "obs_upn")
      {
          nm_limpa_numero($this->obs_upn, $this->field_config['obs_upn']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "obs_hijosvivos")
      {
          nm_limpa_numero($this->obs_hijosvivos, $this->field_config['obs_hijosvivos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "otros_fuma")
      {
          nm_limpa_numero($this->otros_fuma, $this->field_config['otros_fuma']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "otros_psicoactivas")
      {
          nm_limpa_numero($this->otros_psicoactivas, $this->field_config['otros_psicoactivas']['symbol_grp']) ; 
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
      if ('' !== $this->id_preconfig || (!empty($format_fields) && isset($format_fields['id_preconfig'])))
      {
          nmgp_Form_Num_Val($this->id_preconfig, $this->field_config['id_preconfig']['symbol_grp'], $this->field_config['id_preconfig']['symbol_dec'], "0", "S", $this->field_config['id_preconfig']['format_neg'], "", "", "-", $this->field_config['id_preconfig']['symbol_fmt']) ; 
      }
      if ('' !== $this->usuario || (!empty($format_fields) && isset($format_fields['usuario'])))
      {
          nmgp_Form_Num_Val($this->usuario, $this->field_config['usuario']['symbol_grp'], $this->field_config['usuario']['symbol_dec'], "0", "S", $this->field_config['usuario']['format_neg'], "", "", "-", $this->field_config['usuario']['symbol_fmt']) ; 
      }
      if ('' !== $this->cod_consulta || (!empty($format_fields) && isset($format_fields['cod_consulta'])))
      {
          nmgp_Form_Num_Val($this->cod_consulta, $this->field_config['cod_consulta']['symbol_grp'], $this->field_config['cod_consulta']['symbol_dec'], "0", "S", $this->field_config['cod_consulta']['format_neg'], "", "", "-", $this->field_config['cod_consulta']['symbol_fmt']) ; 
      }
      if ('' !== $this->final_consulta || (!empty($format_fields) && isset($format_fields['final_consulta'])))
      {
          nmgp_Form_Num_Val($this->final_consulta, $this->field_config['final_consulta']['symbol_grp'], $this->field_config['final_consulta']['symbol_dec'], "0", "S", $this->field_config['final_consulta']['format_neg'], "", "", "-", $this->field_config['final_consulta']['symbol_fmt']) ; 
      }
      if ('' !== $this->causa_ext || (!empty($format_fields) && isset($format_fields['causa_ext'])))
      {
          nmgp_Form_Num_Val($this->causa_ext, $this->field_config['causa_ext']['symbol_grp'], $this->field_config['causa_ext']['symbol_dec'], "0", "S", $this->field_config['causa_ext']['format_neg'], "", "", "-", $this->field_config['causa_ext']['symbol_fmt']) ; 
      }
      if ('' !== $this->depto_contacto || (!empty($format_fields) && isset($format_fields['depto_contacto'])))
      {
          nmgp_Form_Num_Val($this->depto_contacto, $this->field_config['depto_contacto']['symbol_grp'], $this->field_config['depto_contacto']['symbol_dec'], "0", "S", $this->field_config['depto_contacto']['format_neg'], "", "", "-", $this->field_config['depto_contacto']['symbol_fmt']) ; 
      }
      if ('' !== $this->muni_contacto || (!empty($format_fields) && isset($format_fields['muni_contacto'])))
      {
          nmgp_Form_Num_Val($this->muni_contacto, $this->field_config['muni_contacto']['symbol_grp'], $this->field_config['muni_contacto']['symbol_dec'], "0", "S", $this->field_config['muni_contacto']['format_neg'], "", "", "-", $this->field_config['muni_contacto']['symbol_fmt']) ; 
      }
      if ('' !== $this->dura_consulta || (!empty($format_fields) && isset($format_fields['dura_consulta'])))
      {
          nmgp_Form_Num_Val($this->dura_consulta, $this->field_config['dura_consulta']['symbol_grp'], $this->field_config['dura_consulta']['symbol_dec'], "0", "S", $this->field_config['dura_consulta']['format_neg'], "", "", "-", $this->field_config['dura_consulta']['symbol_fmt']) ; 
      }
      if ('' !== $this->finalidad_cx || (!empty($format_fields) && isset($format_fields['finalidad_cx'])))
      {
          nmgp_Form_Num_Val($this->finalidad_cx, $this->field_config['finalidad_cx']['symbol_grp'], $this->field_config['finalidad_cx']['symbol_dec'], "0", "S", $this->field_config['finalidad_cx']['format_neg'], "", "", "-", $this->field_config['finalidad_cx']['symbol_fmt']) ; 
      }
      if ('' !== $this->ambito_cx || (!empty($format_fields) && isset($format_fields['ambito_cx'])))
      {
          nmgp_Form_Num_Val($this->ambito_cx, $this->field_config['ambito_cx']['symbol_grp'], $this->field_config['ambito_cx']['symbol_dec'], "0", "S", $this->field_config['ambito_cx']['format_neg'], "", "", "-", $this->field_config['ambito_cx']['symbol_fmt']) ; 
      }
      if ('' !== $this->forma_cx || (!empty($format_fields) && isset($format_fields['forma_cx'])))
      {
          nmgp_Form_Num_Val($this->forma_cx, $this->field_config['forma_cx']['symbol_grp'], $this->field_config['forma_cx']['symbol_dec'], "0", "S", $this->field_config['forma_cx']['format_neg'], "", "", "-", $this->field_config['forma_cx']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_enfpropias || (!empty($format_fields) && isset($format_fields['ant_enfpropias'])))
      {
          nmgp_Form_Num_Val($this->ant_enfpropias, $this->field_config['ant_enfpropias']['symbol_grp'], $this->field_config['ant_enfpropias']['symbol_dec'], "0", "S", $this->field_config['ant_enfpropias']['format_neg'], "", "", "-", $this->field_config['ant_enfpropias']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_enffami || (!empty($format_fields) && isset($format_fields['ant_enffami'])))
      {
          nmgp_Form_Num_Val($this->ant_enffami, $this->field_config['ant_enffami']['symbol_grp'], $this->field_config['ant_enffami']['symbol_dec'], "0", "S", $this->field_config['ant_enffami']['format_neg'], "", "", "-", $this->field_config['ant_enffami']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_enfpsiquiatricas || (!empty($format_fields) && isset($format_fields['ant_enfpsiquiatricas'])))
      {
          nmgp_Form_Num_Val($this->ant_enfpsiquiatricas, $this->field_config['ant_enfpsiquiatricas']['symbol_grp'], $this->field_config['ant_enfpsiquiatricas']['symbol_dec'], "0", "S", $this->field_config['ant_enfpsiquiatricas']['format_neg'], "", "", "-", $this->field_config['ant_enfpsiquiatricas']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_medicamentos || (!empty($format_fields) && isset($format_fields['ant_medicamentos'])))
      {
          nmgp_Form_Num_Val($this->ant_medicamentos, $this->field_config['ant_medicamentos']['symbol_grp'], $this->field_config['ant_medicamentos']['symbol_dec'], "0", "S", $this->field_config['ant_medicamentos']['format_neg'], "", "", "-", $this->field_config['ant_medicamentos']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_alergias || (!empty($format_fields) && isset($format_fields['ant_alergias'])))
      {
          nmgp_Form_Num_Val($this->ant_alergias, $this->field_config['ant_alergias']['symbol_grp'], $this->field_config['ant_alergias']['symbol_dec'], "0", "S", $this->field_config['ant_alergias']['format_neg'], "", "", "-", $this->field_config['ant_alergias']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_quirurgicos || (!empty($format_fields) && isset($format_fields['ant_quirurgicos'])))
      {
          nmgp_Form_Num_Val($this->ant_quirurgicos, $this->field_config['ant_quirurgicos']['symbol_grp'], $this->field_config['ant_quirurgicos']['symbol_dec'], "0", "S", $this->field_config['ant_quirurgicos']['format_neg'], "", "", "-", $this->field_config['ant_quirurgicos']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_traumaticos || (!empty($format_fields) && isset($format_fields['ant_traumaticos'])))
      {
          nmgp_Form_Num_Val($this->ant_traumaticos, $this->field_config['ant_traumaticos']['symbol_grp'], $this->field_config['ant_traumaticos']['symbol_dec'], "0", "S", $this->field_config['ant_traumaticos']['format_neg'], "", "", "-", $this->field_config['ant_traumaticos']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_ginemenarca || (!empty($format_fields) && isset($format_fields['ant_ginemenarca'])))
      {
          nmgp_Form_Num_Val($this->ant_ginemenarca, $this->field_config['ant_ginemenarca']['symbol_grp'], $this->field_config['ant_ginemenarca']['symbol_dec'], "0", "S", $this->field_config['ant_ginemenarca']['format_neg'], "", "", "-", $this->field_config['ant_ginemenarca']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_gineciclos || (!empty($format_fields) && isset($format_fields['ant_gineciclos'])))
      {
          nmgp_Form_Num_Val($this->ant_gineciclos, $this->field_config['ant_gineciclos']['symbol_grp'], $this->field_config['ant_gineciclos']['symbol_dec'], "0", "S", $this->field_config['ant_gineciclos']['format_neg'], "", "", "-", $this->field_config['ant_gineciclos']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_fur || (!empty($format_fields) && isset($format_fields['ant_fur'])))
      {
          nmgp_Form_Num_Val($this->ant_fur, $this->field_config['ant_fur']['symbol_grp'], $this->field_config['ant_fur']['symbol_dec'], "0", "S", $this->field_config['ant_fur']['format_neg'], "", "", "-", $this->field_config['ant_fur']['symbol_fmt']) ; 
      }
      if ('' !== $this->ant_gineplanifica || (!empty($format_fields) && isset($format_fields['ant_gineplanifica'])))
      {
          nmgp_Form_Num_Val($this->ant_gineplanifica, $this->field_config['ant_gineplanifica']['symbol_grp'], $this->field_config['ant_gineplanifica']['symbol_dec'], "0", "S", $this->field_config['ant_gineplanifica']['format_neg'], "", "", "-", $this->field_config['ant_gineplanifica']['symbol_fmt']) ; 
      }
      if ('' !== $this->obs_gestaciones || (!empty($format_fields) && isset($format_fields['obs_gestaciones'])))
      {
          nmgp_Form_Num_Val($this->obs_gestaciones, $this->field_config['obs_gestaciones']['symbol_grp'], $this->field_config['obs_gestaciones']['symbol_dec'], "0", "S", $this->field_config['obs_gestaciones']['format_neg'], "", "", "-", $this->field_config['obs_gestaciones']['symbol_fmt']) ; 
      }
      if ('' !== $this->obs_partos || (!empty($format_fields) && isset($format_fields['obs_partos'])))
      {
          nmgp_Form_Num_Val($this->obs_partos, $this->field_config['obs_partos']['symbol_grp'], $this->field_config['obs_partos']['symbol_dec'], "0", "S", $this->field_config['obs_partos']['format_neg'], "", "", "-", $this->field_config['obs_partos']['symbol_fmt']) ; 
      }
      if ('' !== $this->obs_cesareas || (!empty($format_fields) && isset($format_fields['obs_cesareas'])))
      {
          nmgp_Form_Num_Val($this->obs_cesareas, $this->field_config['obs_cesareas']['symbol_grp'], $this->field_config['obs_cesareas']['symbol_dec'], "0", "S", $this->field_config['obs_cesareas']['format_neg'], "", "", "-", $this->field_config['obs_cesareas']['symbol_fmt']) ; 
      }
      if ('' !== $this->obs_upn || (!empty($format_fields) && isset($format_fields['obs_upn'])))
      {
          nmgp_Form_Num_Val($this->obs_upn, $this->field_config['obs_upn']['symbol_grp'], $this->field_config['obs_upn']['symbol_dec'], "0", "S", $this->field_config['obs_upn']['format_neg'], "", "", "-", $this->field_config['obs_upn']['symbol_fmt']) ; 
      }
      if ('' !== $this->obs_hijosvivos || (!empty($format_fields) && isset($format_fields['obs_hijosvivos'])))
      {
          nmgp_Form_Num_Val($this->obs_hijosvivos, $this->field_config['obs_hijosvivos']['symbol_grp'], $this->field_config['obs_hijosvivos']['symbol_dec'], "0", "S", $this->field_config['obs_hijosvivos']['format_neg'], "", "", "-", $this->field_config['obs_hijosvivos']['symbol_fmt']) ; 
      }
      if ('' !== $this->otros_fuma || (!empty($format_fields) && isset($format_fields['otros_fuma'])))
      {
          nmgp_Form_Num_Val($this->otros_fuma, $this->field_config['otros_fuma']['symbol_grp'], $this->field_config['otros_fuma']['symbol_dec'], "0", "S", $this->field_config['otros_fuma']['format_neg'], "", "", "-", $this->field_config['otros_fuma']['symbol_fmt']) ; 
      }
      if ('' !== $this->otros_psicoactivas || (!empty($format_fields) && isset($format_fields['otros_psicoactivas'])))
      {
          nmgp_Form_Num_Val($this->otros_psicoactivas, $this->field_config['otros_psicoactivas']['symbol_grp'], $this->field_config['otros_psicoactivas']['symbol_dec'], "0", "S", $this->field_config['otros_psicoactivas']['format_neg'], "", "", "-", $this->field_config['otros_psicoactivas']['symbol_fmt']) ; 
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
          $this->ajax_return_values_id_preconfig();
          $this->ajax_return_values_usuario();
          $this->ajax_return_values_cod_consulta();
          $this->ajax_return_values_final_consulta();
          $this->ajax_return_values_causa_ext();
          $this->ajax_return_values_depto_consulta();
          $this->ajax_return_values_muni_consulta();
          $this->ajax_return_values_depto_contacto();
          $this->ajax_return_values_muni_contacto();
          $this->ajax_return_values_dura_consulta();
          $this->ajax_return_values_finalidad_cx();
          $this->ajax_return_values_ambito_cx();
          $this->ajax_return_values_forma_cx();
          $this->ajax_return_values_ant_enfpropias();
          $this->ajax_return_values_ant_enffami();
          $this->ajax_return_values_ant_enfpsiquiatricas();
          $this->ajax_return_values_ant_medicamentos();
          $this->ajax_return_values_ant_alergias();
          $this->ajax_return_values_ant_quirurgicos();
          $this->ajax_return_values_ant_traumaticos();
          $this->ajax_return_values_ant_ginemenarca();
          $this->ajax_return_values_ant_gineciclos();
          $this->ajax_return_values_ant_fur();
          $this->ajax_return_values_ant_gineplanifica();
          $this->ajax_return_values_obs_gestaciones();
          $this->ajax_return_values_obs_partos();
          $this->ajax_return_values_obs_cesareas();
          $this->ajax_return_values_obs_upn();
          $this->ajax_return_values_obs_hijosvivos();
          $this->ajax_return_values_otros_fuma();
          $this->ajax_return_values_otros_psicoactivas();
          $this->ajax_return_values_url_telemedicina();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id_preconfig']['keyVal'] = form_gs_preconfiguracion_mob_pack_protect_string($this->nmgp_dados_form['id_preconfig']);
          }
   } // ajax_return_values

          //----- id_preconfig
   function ajax_return_values_id_preconfig($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_preconfig", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_preconfig);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_preconfig'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- usuario
   function ajax_return_values_usuario($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("usuario", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->usuario);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['usuario'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cod_consulta
   function ajax_return_values_cod_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod_consulta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod_consulta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- final_consulta
   function ajax_return_values_final_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("final_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->final_consulta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['final_consulta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- causa_ext
   function ajax_return_values_causa_ext($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("causa_ext", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->causa_ext);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['causa_ext'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- depto_consulta
   function ajax_return_values_depto_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("depto_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->depto_consulta);
              $aLookup = array();
              $this->_tmp_lookup_depto_consulta = $this->depto_consulta;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'] = array(); 
}
$aLookup[] = array(form_gs_preconfiguracion_mob_pack_protect_string('') => htmlentities(form_gs_preconfiguracion_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_preconfig = $this->id_preconfig;
   $old_value_usuario = $this->usuario;
   $old_value_cod_consulta = $this->cod_consulta;
   $old_value_final_consulta = $this->final_consulta;
   $old_value_causa_ext = $this->causa_ext;
   $old_value_depto_contacto = $this->depto_contacto;
   $old_value_muni_contacto = $this->muni_contacto;
   $old_value_dura_consulta = $this->dura_consulta;
   $old_value_finalidad_cx = $this->finalidad_cx;
   $old_value_ambito_cx = $this->ambito_cx;
   $old_value_forma_cx = $this->forma_cx;
   $old_value_ant_enfpropias = $this->ant_enfpropias;
   $old_value_ant_enffami = $this->ant_enffami;
   $old_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $old_value_ant_medicamentos = $this->ant_medicamentos;
   $old_value_ant_alergias = $this->ant_alergias;
   $old_value_ant_quirurgicos = $this->ant_quirurgicos;
   $old_value_ant_traumaticos = $this->ant_traumaticos;
   $old_value_ant_ginemenarca = $this->ant_ginemenarca;
   $old_value_ant_gineciclos = $this->ant_gineciclos;
   $old_value_ant_fur = $this->ant_fur;
   $old_value_ant_gineplanifica = $this->ant_gineplanifica;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $old_value_otros_fuma = $this->otros_fuma;
   $old_value_otros_psicoactivas = $this->otros_psicoactivas;
   $this->nm_tira_formatacao();


   $unformatted_value_id_preconfig = $this->id_preconfig;
   $unformatted_value_usuario = $this->usuario;
   $unformatted_value_cod_consulta = $this->cod_consulta;
   $unformatted_value_final_consulta = $this->final_consulta;
   $unformatted_value_causa_ext = $this->causa_ext;
   $unformatted_value_depto_contacto = $this->depto_contacto;
   $unformatted_value_muni_contacto = $this->muni_contacto;
   $unformatted_value_dura_consulta = $this->dura_consulta;
   $unformatted_value_finalidad_cx = $this->finalidad_cx;
   $unformatted_value_ambito_cx = $this->ambito_cx;
   $unformatted_value_forma_cx = $this->forma_cx;
   $unformatted_value_ant_enfpropias = $this->ant_enfpropias;
   $unformatted_value_ant_enffami = $this->ant_enffami;
   $unformatted_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $unformatted_value_ant_medicamentos = $this->ant_medicamentos;
   $unformatted_value_ant_alergias = $this->ant_alergias;
   $unformatted_value_ant_quirurgicos = $this->ant_quirurgicos;
   $unformatted_value_ant_traumaticos = $this->ant_traumaticos;
   $unformatted_value_ant_ginemenarca = $this->ant_ginemenarca;
   $unformatted_value_ant_gineciclos = $this->ant_gineciclos;
   $unformatted_value_ant_fur = $this->ant_fur;
   $unformatted_value_ant_gineplanifica = $this->ant_gineplanifica;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;
   $unformatted_value_otros_fuma = $this->otros_fuma;
   $unformatted_value_otros_psicoactivas = $this->otros_psicoactivas;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->id_preconfig = $old_value_id_preconfig;
   $this->usuario = $old_value_usuario;
   $this->cod_consulta = $old_value_cod_consulta;
   $this->final_consulta = $old_value_final_consulta;
   $this->causa_ext = $old_value_causa_ext;
   $this->depto_contacto = $old_value_depto_contacto;
   $this->muni_contacto = $old_value_muni_contacto;
   $this->dura_consulta = $old_value_dura_consulta;
   $this->finalidad_cx = $old_value_finalidad_cx;
   $this->ambito_cx = $old_value_ambito_cx;
   $this->forma_cx = $old_value_forma_cx;
   $this->ant_enfpropias = $old_value_ant_enfpropias;
   $this->ant_enffami = $old_value_ant_enffami;
   $this->ant_enfpsiquiatricas = $old_value_ant_enfpsiquiatricas;
   $this->ant_medicamentos = $old_value_ant_medicamentos;
   $this->ant_alergias = $old_value_ant_alergias;
   $this->ant_quirurgicos = $old_value_ant_quirurgicos;
   $this->ant_traumaticos = $old_value_ant_traumaticos;
   $this->ant_ginemenarca = $old_value_ant_ginemenarca;
   $this->ant_gineciclos = $old_value_ant_gineciclos;
   $this->ant_fur = $old_value_ant_fur;
   $this->ant_gineplanifica = $old_value_ant_gineplanifica;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;
   $this->otros_fuma = $old_value_otros_fuma;
   $this->otros_psicoactivas = $old_value_otros_psicoactivas;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_gs_preconfiguracion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gs_preconfiguracion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'][] = $rs->fields[0];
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
          $sSelComp = "name=\"depto_consulta\"";
          if (isset($this->NM_ajax_info['select_html']['depto_consulta']) && !empty($this->NM_ajax_info['select_html']['depto_consulta']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['depto_consulta'];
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

                  if ($this->depto_consulta == $sValue)
                  {
                      $this->_tmp_lookup_depto_consulta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['depto_consulta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['depto_consulta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['depto_consulta']['valList'][$i] = form_gs_preconfiguracion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['depto_consulta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['depto_consulta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['depto_consulta']['labList'] = $aLabel;
          }
   }

          //----- muni_consulta
   function ajax_return_values_muni_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("muni_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->muni_consulta);
              $aLookup = array();
              $this->_tmp_lookup_muni_consulta = $this->muni_consulta;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'] = array(); 
}
$aLookup[] = array(form_gs_preconfiguracion_mob_pack_protect_string('') => htmlentities(form_gs_preconfiguracion_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'][] = '';
if ($this->depto_consulta != "")
{ 
   $this->nm_clear_val("depto_consulta");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_id_preconfig = $this->id_preconfig;
   $old_value_usuario = $this->usuario;
   $old_value_cod_consulta = $this->cod_consulta;
   $old_value_final_consulta = $this->final_consulta;
   $old_value_causa_ext = $this->causa_ext;
   $old_value_depto_contacto = $this->depto_contacto;
   $old_value_muni_contacto = $this->muni_contacto;
   $old_value_dura_consulta = $this->dura_consulta;
   $old_value_finalidad_cx = $this->finalidad_cx;
   $old_value_ambito_cx = $this->ambito_cx;
   $old_value_forma_cx = $this->forma_cx;
   $old_value_ant_enfpropias = $this->ant_enfpropias;
   $old_value_ant_enffami = $this->ant_enffami;
   $old_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $old_value_ant_medicamentos = $this->ant_medicamentos;
   $old_value_ant_alergias = $this->ant_alergias;
   $old_value_ant_quirurgicos = $this->ant_quirurgicos;
   $old_value_ant_traumaticos = $this->ant_traumaticos;
   $old_value_ant_ginemenarca = $this->ant_ginemenarca;
   $old_value_ant_gineciclos = $this->ant_gineciclos;
   $old_value_ant_fur = $this->ant_fur;
   $old_value_ant_gineplanifica = $this->ant_gineplanifica;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $old_value_otros_fuma = $this->otros_fuma;
   $old_value_otros_psicoactivas = $this->otros_psicoactivas;
   $this->nm_tira_formatacao();


   $unformatted_value_id_preconfig = $this->id_preconfig;
   $unformatted_value_usuario = $this->usuario;
   $unformatted_value_cod_consulta = $this->cod_consulta;
   $unformatted_value_final_consulta = $this->final_consulta;
   $unformatted_value_causa_ext = $this->causa_ext;
   $unformatted_value_depto_contacto = $this->depto_contacto;
   $unformatted_value_muni_contacto = $this->muni_contacto;
   $unformatted_value_dura_consulta = $this->dura_consulta;
   $unformatted_value_finalidad_cx = $this->finalidad_cx;
   $unformatted_value_ambito_cx = $this->ambito_cx;
   $unformatted_value_forma_cx = $this->forma_cx;
   $unformatted_value_ant_enfpropias = $this->ant_enfpropias;
   $unformatted_value_ant_enffami = $this->ant_enffami;
   $unformatted_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $unformatted_value_ant_medicamentos = $this->ant_medicamentos;
   $unformatted_value_ant_alergias = $this->ant_alergias;
   $unformatted_value_ant_quirurgicos = $this->ant_quirurgicos;
   $unformatted_value_ant_traumaticos = $this->ant_traumaticos;
   $unformatted_value_ant_ginemenarca = $this->ant_ginemenarca;
   $unformatted_value_ant_gineciclos = $this->ant_gineciclos;
   $unformatted_value_ant_fur = $this->ant_fur;
   $unformatted_value_ant_gineplanifica = $this->ant_gineplanifica;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;
   $unformatted_value_otros_fuma = $this->otros_fuma;
   $unformatted_value_otros_psicoactivas = $this->otros_psicoactivas;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio where iddepartamento=$this->depto_consulta  ORDER BY nombremunicipio";

   $this->id_preconfig = $old_value_id_preconfig;
   $this->usuario = $old_value_usuario;
   $this->cod_consulta = $old_value_cod_consulta;
   $this->final_consulta = $old_value_final_consulta;
   $this->causa_ext = $old_value_causa_ext;
   $this->depto_contacto = $old_value_depto_contacto;
   $this->muni_contacto = $old_value_muni_contacto;
   $this->dura_consulta = $old_value_dura_consulta;
   $this->finalidad_cx = $old_value_finalidad_cx;
   $this->ambito_cx = $old_value_ambito_cx;
   $this->forma_cx = $old_value_forma_cx;
   $this->ant_enfpropias = $old_value_ant_enfpropias;
   $this->ant_enffami = $old_value_ant_enffami;
   $this->ant_enfpsiquiatricas = $old_value_ant_enfpsiquiatricas;
   $this->ant_medicamentos = $old_value_ant_medicamentos;
   $this->ant_alergias = $old_value_ant_alergias;
   $this->ant_quirurgicos = $old_value_ant_quirurgicos;
   $this->ant_traumaticos = $old_value_ant_traumaticos;
   $this->ant_ginemenarca = $old_value_ant_ginemenarca;
   $this->ant_gineciclos = $old_value_ant_gineciclos;
   $this->ant_fur = $old_value_ant_fur;
   $this->ant_gineplanifica = $old_value_ant_gineplanifica;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;
   $this->otros_fuma = $old_value_otros_fuma;
   $this->otros_psicoactivas = $old_value_otros_psicoactivas;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_gs_preconfiguracion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_gs_preconfiguracion_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'][] = $rs->fields[0];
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
          $sSelComp = "name=\"muni_consulta\"";
          if (isset($this->NM_ajax_info['select_html']['muni_consulta']) && !empty($this->NM_ajax_info['select_html']['muni_consulta']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['muni_consulta'];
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

                  if ($this->muni_consulta == $sValue)
                  {
                      $this->_tmp_lookup_muni_consulta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['muni_consulta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['muni_consulta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['muni_consulta']['valList'][$i] = form_gs_preconfiguracion_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['muni_consulta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['muni_consulta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['muni_consulta']['labList'] = $aLabel;
          }
   }

          //----- depto_contacto
   function ajax_return_values_depto_contacto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("depto_contacto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->depto_contacto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['depto_contacto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- muni_contacto
   function ajax_return_values_muni_contacto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("muni_contacto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->muni_contacto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['muni_contacto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dura_consulta
   function ajax_return_values_dura_consulta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dura_consulta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dura_consulta);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dura_consulta'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- finalidad_cx
   function ajax_return_values_finalidad_cx($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("finalidad_cx", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->finalidad_cx);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['finalidad_cx'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ambito_cx
   function ajax_return_values_ambito_cx($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ambito_cx", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ambito_cx);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ambito_cx'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- forma_cx
   function ajax_return_values_forma_cx($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("forma_cx", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->forma_cx);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['forma_cx'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_enfpropias
   function ajax_return_values_ant_enfpropias($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_enfpropias", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_enfpropias);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_enfpropias'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_enffami
   function ajax_return_values_ant_enffami($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_enffami", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_enffami);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_enffami'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_enfpsiquiatricas
   function ajax_return_values_ant_enfpsiquiatricas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_enfpsiquiatricas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_enfpsiquiatricas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_enfpsiquiatricas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_medicamentos
   function ajax_return_values_ant_medicamentos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_medicamentos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_medicamentos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_medicamentos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_alergias
   function ajax_return_values_ant_alergias($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_alergias", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_alergias);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_alergias'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_quirurgicos
   function ajax_return_values_ant_quirurgicos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_quirurgicos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_quirurgicos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_quirurgicos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_traumaticos
   function ajax_return_values_ant_traumaticos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_traumaticos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_traumaticos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_traumaticos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_ginemenarca
   function ajax_return_values_ant_ginemenarca($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_ginemenarca", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_ginemenarca);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_ginemenarca'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_gineciclos
   function ajax_return_values_ant_gineciclos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_gineciclos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_gineciclos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_gineciclos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_fur
   function ajax_return_values_ant_fur($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_fur", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_fur);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_fur'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- ant_gineplanifica
   function ajax_return_values_ant_gineplanifica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ant_gineplanifica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ant_gineplanifica);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ant_gineplanifica'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- obs_gestaciones
   function ajax_return_values_obs_gestaciones($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("obs_gestaciones", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->obs_gestaciones);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['obs_gestaciones'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- obs_partos
   function ajax_return_values_obs_partos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("obs_partos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->obs_partos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['obs_partos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- obs_cesareas
   function ajax_return_values_obs_cesareas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("obs_cesareas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->obs_cesareas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['obs_cesareas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- obs_upn
   function ajax_return_values_obs_upn($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("obs_upn", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->obs_upn);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['obs_upn'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- obs_hijosvivos
   function ajax_return_values_obs_hijosvivos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("obs_hijosvivos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->obs_hijosvivos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['obs_hijosvivos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- otros_fuma
   function ajax_return_values_otros_fuma($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otros_fuma", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otros_fuma);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otros_fuma'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- otros_psicoactivas
   function ajax_return_values_otros_psicoactivas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("otros_psicoactivas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->otros_psicoactivas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['otros_psicoactivas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- url_telemedicina
   function ajax_return_values_url_telemedicina($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("url_telemedicina", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->url_telemedicina);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['url_telemedicina'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_gs_preconfiguracion_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id_preconfig = $this->id_preconfig;
}
 if($this->id_preconfig  > 0){
	$this->NM_ajax_info['buttonDisplay']['new'] = $this->nmgp_botoes["new"] = "off";;
	}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id_preconfig != $this->id_preconfig || (isset($bFlagRead_id_preconfig) && $bFlagRead_id_preconfig)))
    {
        $this->ajax_return_values_id_preconfig(true);
    }
}
$_SESSION['scriptcase']['form_gs_preconfiguracion_mob']['contr_erro'] = 'off'; 
      }
      $this->nm_guardar_campos();
      if ($bFormat) $this->nm_formatar_campos();
  }
//
//----------------------------------------------------
//-----> 
//----------------------------------------------------
//----------- 

   function controle_navegacao()
   {
      global $sc_where;

          if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']))
          {
               $sc_where_pos = " WHERE ((id_preconfig < $this->id_preconfig))";
               if ('' != $sc_where)
               {
                   if ('where ' == strtolower(substr(trim($sc_where), 0, 6)))
                   {
                       $sc_where = substr(trim($sc_where), 6);
                   }
                   if ('and ' == strtolower(substr(trim($sc_where), 0, 4)))
                   {
                       $sc_where = substr(trim($sc_where), 4);
                   }
                   $sc_where_pos .= ' AND (' . $sc_where . ')';
                   $sc_where = ' WHERE ' . $sc_where;
               }
               $nmgp_sel_count = 'SELECT COUNT(*) AS countTest FROM ' . $this->Ini->nm_tabela . $sc_where;
               $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
               $rsc = $this->Db->Execute($nmgp_sel_count); 
               if ($rsc === false && !$rsc->EOF)  
               { 
                   $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                   exit; 
               }  
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total'] = $rsc->fields[0];
               $rsc->Close(); 
               if ('' != $this->id_preconfig)
               {
               $nmgp_sel_count = 'SELECT COUNT(*) AS countTest FROM ' . $this->Ini->nm_tabela . $sc_where_pos;
               $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
               $rsc = $this->Db->Execute($nmgp_sel_count); 
               if ($rsc === false && !$rsc->EOF)  
               { 
                   $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
                   exit; 
               }  
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = $rsc->fields[0];
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] < 0)
               {
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = 0;
               }
               $rsc->Close(); 
               }
               else
               {
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = 0;
               }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['qt_reg_grid'] = 1;
          if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = 0;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['final']  = 0;
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] = $this->NM_ajax_info['param']['nmgp_opcao'];
          if (in_array($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'], array('incluir', 'alterar', 'excluir')))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] = '';
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] == 'inicio')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = 0;
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] == 'retorna')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] - $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['qt_reg_grid'];
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = 0 ;
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] == 'avanca' && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total'] > $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['final']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['final'];
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] == 'final')
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total'] - $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['qt_reg_grid'];
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] = 0;
              }
          }
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['final'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'] + $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['qt_reg_grid'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['final'];
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opcao'] = '';

   }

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
      $NM_val_form['id_preconfig'] = $this->id_preconfig;
      $NM_val_form['usuario'] = $this->usuario;
      $NM_val_form['cod_consulta'] = $this->cod_consulta;
      $NM_val_form['final_consulta'] = $this->final_consulta;
      $NM_val_form['causa_ext'] = $this->causa_ext;
      $NM_val_form['depto_consulta'] = $this->depto_consulta;
      $NM_val_form['muni_consulta'] = $this->muni_consulta;
      $NM_val_form['depto_contacto'] = $this->depto_contacto;
      $NM_val_form['muni_contacto'] = $this->muni_contacto;
      $NM_val_form['dura_consulta'] = $this->dura_consulta;
      $NM_val_form['finalidad_cx'] = $this->finalidad_cx;
      $NM_val_form['ambito_cx'] = $this->ambito_cx;
      $NM_val_form['forma_cx'] = $this->forma_cx;
      $NM_val_form['ant_enfpropias'] = $this->ant_enfpropias;
      $NM_val_form['ant_enffami'] = $this->ant_enffami;
      $NM_val_form['ant_enfpsiquiatricas'] = $this->ant_enfpsiquiatricas;
      $NM_val_form['ant_medicamentos'] = $this->ant_medicamentos;
      $NM_val_form['ant_alergias'] = $this->ant_alergias;
      $NM_val_form['ant_quirurgicos'] = $this->ant_quirurgicos;
      $NM_val_form['ant_traumaticos'] = $this->ant_traumaticos;
      $NM_val_form['ant_ginemenarca'] = $this->ant_ginemenarca;
      $NM_val_form['ant_gineciclos'] = $this->ant_gineciclos;
      $NM_val_form['ant_fur'] = $this->ant_fur;
      $NM_val_form['ant_gineplanifica'] = $this->ant_gineplanifica;
      $NM_val_form['obs_gestaciones'] = $this->obs_gestaciones;
      $NM_val_form['obs_partos'] = $this->obs_partos;
      $NM_val_form['obs_cesareas'] = $this->obs_cesareas;
      $NM_val_form['obs_upn'] = $this->obs_upn;
      $NM_val_form['obs_hijosvivos'] = $this->obs_hijosvivos;
      $NM_val_form['otros_fuma'] = $this->otros_fuma;
      $NM_val_form['otros_psicoactivas'] = $this->otros_psicoactivas;
      $NM_val_form['url_telemedicina'] = $this->url_telemedicina;
      if ($this->id_preconfig === "" || is_null($this->id_preconfig))  
      { 
          $this->id_preconfig = 0;
      } 
      if ($this->usuario === "" || is_null($this->usuario))  
      { 
          $this->usuario = 0;
          $this->sc_force_zero[] = 'usuario';
      } 
      if ($this->cod_consulta === "" || is_null($this->cod_consulta))  
      { 
          $this->cod_consulta = 0;
          $this->sc_force_zero[] = 'cod_consulta';
      } 
      if ($this->final_consulta === "" || is_null($this->final_consulta))  
      { 
          $this->final_consulta = 0;
          $this->sc_force_zero[] = 'final_consulta';
      } 
      if ($this->causa_ext === "" || is_null($this->causa_ext))  
      { 
          $this->causa_ext = 0;
          $this->sc_force_zero[] = 'causa_ext';
      } 
      if ($this->depto_consulta === "" || is_null($this->depto_consulta))  
      { 
          $this->depto_consulta = 0;
          $this->sc_force_zero[] = 'depto_consulta';
      } 
      if ($this->muni_consulta === "" || is_null($this->muni_consulta))  
      { 
          $this->muni_consulta = 0;
          $this->sc_force_zero[] = 'muni_consulta';
      } 
      if ($this->depto_contacto === "" || is_null($this->depto_contacto))  
      { 
          $this->depto_contacto = 0;
          $this->sc_force_zero[] = 'depto_contacto';
      } 
      if ($this->muni_contacto === "" || is_null($this->muni_contacto))  
      { 
          $this->muni_contacto = 0;
          $this->sc_force_zero[] = 'muni_contacto';
      } 
      if ($this->dura_consulta === "" || is_null($this->dura_consulta))  
      { 
          $this->dura_consulta = 0;
          $this->sc_force_zero[] = 'dura_consulta';
      } 
      if ($this->finalidad_cx === "" || is_null($this->finalidad_cx))  
      { 
          $this->finalidad_cx = 0;
          $this->sc_force_zero[] = 'finalidad_cx';
      } 
      if ($this->ambito_cx === "" || is_null($this->ambito_cx))  
      { 
          $this->ambito_cx = 0;
          $this->sc_force_zero[] = 'ambito_cx';
      } 
      if ($this->forma_cx === "" || is_null($this->forma_cx))  
      { 
          $this->forma_cx = 0;
          $this->sc_force_zero[] = 'forma_cx';
      } 
      if ($this->ant_enfpropias === "" || is_null($this->ant_enfpropias))  
      { 
          $this->ant_enfpropias = 0;
          $this->sc_force_zero[] = 'ant_enfpropias';
      } 
      if ($this->ant_enffami === "" || is_null($this->ant_enffami))  
      { 
          $this->ant_enffami = 0;
          $this->sc_force_zero[] = 'ant_enffami';
      } 
      if ($this->ant_enfpsiquiatricas === "" || is_null($this->ant_enfpsiquiatricas))  
      { 
          $this->ant_enfpsiquiatricas = 0;
          $this->sc_force_zero[] = 'ant_enfpsiquiatricas';
      } 
      if ($this->ant_medicamentos === "" || is_null($this->ant_medicamentos))  
      { 
          $this->ant_medicamentos = 0;
          $this->sc_force_zero[] = 'ant_medicamentos';
      } 
      if ($this->ant_alergias === "" || is_null($this->ant_alergias))  
      { 
          $this->ant_alergias = 0;
          $this->sc_force_zero[] = 'ant_alergias';
      } 
      if ($this->ant_quirurgicos === "" || is_null($this->ant_quirurgicos))  
      { 
          $this->ant_quirurgicos = 0;
          $this->sc_force_zero[] = 'ant_quirurgicos';
      } 
      if ($this->ant_traumaticos === "" || is_null($this->ant_traumaticos))  
      { 
          $this->ant_traumaticos = 0;
          $this->sc_force_zero[] = 'ant_traumaticos';
      } 
      if ($this->ant_ginemenarca === "" || is_null($this->ant_ginemenarca))  
      { 
          $this->ant_ginemenarca = 0;
          $this->sc_force_zero[] = 'ant_ginemenarca';
      } 
      if ($this->ant_gineciclos === "" || is_null($this->ant_gineciclos))  
      { 
          $this->ant_gineciclos = 0;
          $this->sc_force_zero[] = 'ant_gineciclos';
      } 
      if ($this->ant_fur === "" || is_null($this->ant_fur))  
      { 
          $this->ant_fur = 0;
          $this->sc_force_zero[] = 'ant_fur';
      } 
      if ($this->ant_gineplanifica === "" || is_null($this->ant_gineplanifica))  
      { 
          $this->ant_gineplanifica = 0;
          $this->sc_force_zero[] = 'ant_gineplanifica';
      } 
      if ($this->obs_gestaciones === "" || is_null($this->obs_gestaciones))  
      { 
          $this->obs_gestaciones = 0;
          $this->sc_force_zero[] = 'obs_gestaciones';
      } 
      if ($this->obs_partos === "" || is_null($this->obs_partos))  
      { 
          $this->obs_partos = 0;
          $this->sc_force_zero[] = 'obs_partos';
      } 
      if ($this->obs_cesareas === "" || is_null($this->obs_cesareas))  
      { 
          $this->obs_cesareas = 0;
          $this->sc_force_zero[] = 'obs_cesareas';
      } 
      if ($this->obs_upn === "" || is_null($this->obs_upn))  
      { 
          $this->obs_upn = 0;
          $this->sc_force_zero[] = 'obs_upn';
      } 
      if ($this->obs_hijosvivos === "" || is_null($this->obs_hijosvivos))  
      { 
          $this->obs_hijosvivos = 0;
          $this->sc_force_zero[] = 'obs_hijosvivos';
      } 
      if ($this->otros_fuma === "" || is_null($this->otros_fuma))  
      { 
          $this->otros_fuma = 0;
          $this->sc_force_zero[] = 'otros_fuma';
      } 
      if ($this->otros_psicoactivas === "" || is_null($this->otros_psicoactivas))  
      { 
          $this->otros_psicoactivas = 0;
          $this->sc_force_zero[] = 'otros_psicoactivas';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->url_telemedicina_before_qstr = $this->url_telemedicina;
          $this->url_telemedicina = substr($this->Db->qstr($this->url_telemedicina), 1, -1); 
          if ($this->url_telemedicina == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->url_telemedicina = "null"; 
              $NM_val_null[] = "url_telemedicina";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_gs_preconfiguracion_mob_pack_ajax_response();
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
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where (usuario = " . $this->usuario . ") AND (id_preconfig <> $this->id_preconfig)";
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
                          form_gs_preconfiguracion_mob_pack_ajax_response();
                      }
                      exit;
                  }
              }
              elseif (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_ukey'] . " Usuario"); 
                  $this->nmgp_opcao = "nada"; 
                  $aUpdateOk[] = 'usuario';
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
                  $SC_fields_update[] = "usuario = $this->usuario, cod_consulta = $this->cod_consulta, final_consulta = $this->final_consulta, causa_ext = $this->causa_ext, depto_consulta = $this->depto_consulta, muni_consulta = $this->muni_consulta, depto_contacto = $this->depto_contacto, muni_contacto = $this->muni_contacto, dura_consulta = $this->dura_consulta, finalidad_cx = $this->finalidad_cx, ambito_cx = $this->ambito_cx, forma_cx = $this->forma_cx, ant_enfpropias = $this->ant_enfpropias, ant_enffami = $this->ant_enffami, ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas, ant_medicamentos = $this->ant_medicamentos, ant_alergias = $this->ant_alergias, ant_quirurgicos = $this->ant_quirurgicos, ant_traumaticos = $this->ant_traumaticos, ant_ginemenarca = $this->ant_ginemenarca, ant_gineciclos = $this->ant_gineciclos, ant_fur = $this->ant_fur, ant_gineplanifica = $this->ant_gineplanifica, obs_gestaciones = $this->obs_gestaciones, obs_partos = $this->obs_partos, obs_cesareas = $this->obs_cesareas, obs_upn = $this->obs_upn, obs_hijosvivos = $this->obs_hijosvivos, otros_fuma = $this->otros_fuma, otros_psicoactivas = $this->otros_psicoactivas, url_telemedicina = '$this->url_telemedicina'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "usuario = $this->usuario, cod_consulta = $this->cod_consulta, final_consulta = $this->final_consulta, causa_ext = $this->causa_ext, depto_consulta = $this->depto_consulta, muni_consulta = $this->muni_consulta, depto_contacto = $this->depto_contacto, muni_contacto = $this->muni_contacto, dura_consulta = $this->dura_consulta, finalidad_cx = $this->finalidad_cx, ambito_cx = $this->ambito_cx, forma_cx = $this->forma_cx, ant_enfpropias = $this->ant_enfpropias, ant_enffami = $this->ant_enffami, ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas, ant_medicamentos = $this->ant_medicamentos, ant_alergias = $this->ant_alergias, ant_quirurgicos = $this->ant_quirurgicos, ant_traumaticos = $this->ant_traumaticos, ant_ginemenarca = $this->ant_ginemenarca, ant_gineciclos = $this->ant_gineciclos, ant_fur = $this->ant_fur, ant_gineplanifica = $this->ant_gineplanifica, obs_gestaciones = $this->obs_gestaciones, obs_partos = $this->obs_partos, obs_cesareas = $this->obs_cesareas, obs_upn = $this->obs_upn, obs_hijosvivos = $this->obs_hijosvivos, otros_fuma = $this->otros_fuma, otros_psicoactivas = $this->otros_psicoactivas, url_telemedicina = '$this->url_telemedicina'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "usuario = $this->usuario, cod_consulta = $this->cod_consulta, final_consulta = $this->final_consulta, causa_ext = $this->causa_ext, depto_consulta = $this->depto_consulta, muni_consulta = $this->muni_consulta, depto_contacto = $this->depto_contacto, muni_contacto = $this->muni_contacto, dura_consulta = $this->dura_consulta, finalidad_cx = $this->finalidad_cx, ambito_cx = $this->ambito_cx, forma_cx = $this->forma_cx, ant_enfpropias = $this->ant_enfpropias, ant_enffami = $this->ant_enffami, ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas, ant_medicamentos = $this->ant_medicamentos, ant_alergias = $this->ant_alergias, ant_quirurgicos = $this->ant_quirurgicos, ant_traumaticos = $this->ant_traumaticos, ant_ginemenarca = $this->ant_ginemenarca, ant_gineciclos = $this->ant_gineciclos, ant_fur = $this->ant_fur, ant_gineplanifica = $this->ant_gineplanifica, obs_gestaciones = $this->obs_gestaciones, obs_partos = $this->obs_partos, obs_cesareas = $this->obs_cesareas, obs_upn = $this->obs_upn, obs_hijosvivos = $this->obs_hijosvivos, otros_fuma = $this->otros_fuma, otros_psicoactivas = $this->otros_psicoactivas, url_telemedicina = '$this->url_telemedicina'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "usuario = $this->usuario, cod_consulta = $this->cod_consulta, final_consulta = $this->final_consulta, causa_ext = $this->causa_ext, depto_consulta = $this->depto_consulta, muni_consulta = $this->muni_consulta, depto_contacto = $this->depto_contacto, muni_contacto = $this->muni_contacto, dura_consulta = $this->dura_consulta, finalidad_cx = $this->finalidad_cx, ambito_cx = $this->ambito_cx, forma_cx = $this->forma_cx, ant_enfpropias = $this->ant_enfpropias, ant_enffami = $this->ant_enffami, ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas, ant_medicamentos = $this->ant_medicamentos, ant_alergias = $this->ant_alergias, ant_quirurgicos = $this->ant_quirurgicos, ant_traumaticos = $this->ant_traumaticos, ant_ginemenarca = $this->ant_ginemenarca, ant_gineciclos = $this->ant_gineciclos, ant_fur = $this->ant_fur, ant_gineplanifica = $this->ant_gineplanifica, obs_gestaciones = $this->obs_gestaciones, obs_partos = $this->obs_partos, obs_cesareas = $this->obs_cesareas, obs_upn = $this->obs_upn, obs_hijosvivos = $this->obs_hijosvivos, otros_fuma = $this->otros_fuma, otros_psicoactivas = $this->otros_psicoactivas, url_telemedicina = '$this->url_telemedicina'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "usuario = $this->usuario, cod_consulta = $this->cod_consulta, final_consulta = $this->final_consulta, causa_ext = $this->causa_ext, depto_consulta = $this->depto_consulta, muni_consulta = $this->muni_consulta, depto_contacto = $this->depto_contacto, muni_contacto = $this->muni_contacto, dura_consulta = $this->dura_consulta, finalidad_cx = $this->finalidad_cx, ambito_cx = $this->ambito_cx, forma_cx = $this->forma_cx, ant_enfpropias = $this->ant_enfpropias, ant_enffami = $this->ant_enffami, ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas, ant_medicamentos = $this->ant_medicamentos, ant_alergias = $this->ant_alergias, ant_quirurgicos = $this->ant_quirurgicos, ant_traumaticos = $this->ant_traumaticos, ant_ginemenarca = $this->ant_ginemenarca, ant_gineciclos = $this->ant_gineciclos, ant_fur = $this->ant_fur, ant_gineplanifica = $this->ant_gineplanifica, obs_gestaciones = $this->obs_gestaciones, obs_partos = $this->obs_partos, obs_cesareas = $this->obs_cesareas, obs_upn = $this->obs_upn, obs_hijosvivos = $this->obs_hijosvivos, otros_fuma = $this->otros_fuma, otros_psicoactivas = $this->otros_psicoactivas, url_telemedicina = '$this->url_telemedicina'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "usuario = $this->usuario, cod_consulta = $this->cod_consulta, final_consulta = $this->final_consulta, causa_ext = $this->causa_ext, depto_consulta = $this->depto_consulta, muni_consulta = $this->muni_consulta, depto_contacto = $this->depto_contacto, muni_contacto = $this->muni_contacto, dura_consulta = $this->dura_consulta, finalidad_cx = $this->finalidad_cx, ambito_cx = $this->ambito_cx, forma_cx = $this->forma_cx, ant_enfpropias = $this->ant_enfpropias, ant_enffami = $this->ant_enffami, ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas, ant_medicamentos = $this->ant_medicamentos, ant_alergias = $this->ant_alergias, ant_quirurgicos = $this->ant_quirurgicos, ant_traumaticos = $this->ant_traumaticos, ant_ginemenarca = $this->ant_ginemenarca, ant_gineciclos = $this->ant_gineciclos, ant_fur = $this->ant_fur, ant_gineplanifica = $this->ant_gineplanifica, obs_gestaciones = $this->obs_gestaciones, obs_partos = $this->obs_partos, obs_cesareas = $this->obs_cesareas, obs_upn = $this->obs_upn, obs_hijosvivos = $this->obs_hijosvivos, otros_fuma = $this->otros_fuma, otros_psicoactivas = $this->otros_psicoactivas, url_telemedicina = '$this->url_telemedicina'"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "usuario = $this->usuario, cod_consulta = $this->cod_consulta, final_consulta = $this->final_consulta, causa_ext = $this->causa_ext, depto_consulta = $this->depto_consulta, muni_consulta = $this->muni_consulta, depto_contacto = $this->depto_contacto, muni_contacto = $this->muni_contacto, dura_consulta = $this->dura_consulta, finalidad_cx = $this->finalidad_cx, ambito_cx = $this->ambito_cx, forma_cx = $this->forma_cx, ant_enfpropias = $this->ant_enfpropias, ant_enffami = $this->ant_enffami, ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas, ant_medicamentos = $this->ant_medicamentos, ant_alergias = $this->ant_alergias, ant_quirurgicos = $this->ant_quirurgicos, ant_traumaticos = $this->ant_traumaticos, ant_ginemenarca = $this->ant_ginemenarca, ant_gineciclos = $this->ant_gineciclos, ant_fur = $this->ant_fur, ant_gineplanifica = $this->ant_gineplanifica, obs_gestaciones = $this->obs_gestaciones, obs_partos = $this->obs_partos, obs_cesareas = $this->obs_cesareas, obs_upn = $this->obs_upn, obs_hijosvivos = $this->obs_hijosvivos, otros_fuma = $this->otros_fuma, otros_psicoactivas = $this->otros_psicoactivas, url_telemedicina = '$this->url_telemedicina'"; 
              } 
              $aDoNotUpdate = array();
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id_preconfig = $this->id_preconfig ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id_preconfig = $this->id_preconfig ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id_preconfig = $this->id_preconfig ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id_preconfig = $this->id_preconfig ";  
              }  
              else  
              {
                  $comando .= " WHERE id_preconfig = $this->id_preconfig ";  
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
                                  form_gs_preconfiguracion_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              $this->url_telemedicina = $this->url_telemedicina_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id_preconfig'])) { $this->id_preconfig = $NM_val_form['id_preconfig']; }
              elseif (isset($this->id_preconfig)) { $this->nm_limpa_alfa($this->id_preconfig); }
              if     (isset($NM_val_form) && isset($NM_val_form['usuario'])) { $this->usuario = $NM_val_form['usuario']; }
              elseif (isset($this->usuario)) { $this->nm_limpa_alfa($this->usuario); }
              if     (isset($NM_val_form) && isset($NM_val_form['cod_consulta'])) { $this->cod_consulta = $NM_val_form['cod_consulta']; }
              elseif (isset($this->cod_consulta)) { $this->nm_limpa_alfa($this->cod_consulta); }
              if     (isset($NM_val_form) && isset($NM_val_form['final_consulta'])) { $this->final_consulta = $NM_val_form['final_consulta']; }
              elseif (isset($this->final_consulta)) { $this->nm_limpa_alfa($this->final_consulta); }
              if     (isset($NM_val_form) && isset($NM_val_form['causa_ext'])) { $this->causa_ext = $NM_val_form['causa_ext']; }
              elseif (isset($this->causa_ext)) { $this->nm_limpa_alfa($this->causa_ext); }
              if     (isset($NM_val_form) && isset($NM_val_form['depto_consulta'])) { $this->depto_consulta = $NM_val_form['depto_consulta']; }
              elseif (isset($this->depto_consulta)) { $this->nm_limpa_alfa($this->depto_consulta); }
              if     (isset($NM_val_form) && isset($NM_val_form['muni_consulta'])) { $this->muni_consulta = $NM_val_form['muni_consulta']; }
              elseif (isset($this->muni_consulta)) { $this->nm_limpa_alfa($this->muni_consulta); }
              if     (isset($NM_val_form) && isset($NM_val_form['depto_contacto'])) { $this->depto_contacto = $NM_val_form['depto_contacto']; }
              elseif (isset($this->depto_contacto)) { $this->nm_limpa_alfa($this->depto_contacto); }
              if     (isset($NM_val_form) && isset($NM_val_form['muni_contacto'])) { $this->muni_contacto = $NM_val_form['muni_contacto']; }
              elseif (isset($this->muni_contacto)) { $this->nm_limpa_alfa($this->muni_contacto); }
              if     (isset($NM_val_form) && isset($NM_val_form['dura_consulta'])) { $this->dura_consulta = $NM_val_form['dura_consulta']; }
              elseif (isset($this->dura_consulta)) { $this->nm_limpa_alfa($this->dura_consulta); }
              if     (isset($NM_val_form) && isset($NM_val_form['finalidad_cx'])) { $this->finalidad_cx = $NM_val_form['finalidad_cx']; }
              elseif (isset($this->finalidad_cx)) { $this->nm_limpa_alfa($this->finalidad_cx); }
              if     (isset($NM_val_form) && isset($NM_val_form['ambito_cx'])) { $this->ambito_cx = $NM_val_form['ambito_cx']; }
              elseif (isset($this->ambito_cx)) { $this->nm_limpa_alfa($this->ambito_cx); }
              if     (isset($NM_val_form) && isset($NM_val_form['forma_cx'])) { $this->forma_cx = $NM_val_form['forma_cx']; }
              elseif (isset($this->forma_cx)) { $this->nm_limpa_alfa($this->forma_cx); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_enfpropias'])) { $this->ant_enfpropias = $NM_val_form['ant_enfpropias']; }
              elseif (isset($this->ant_enfpropias)) { $this->nm_limpa_alfa($this->ant_enfpropias); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_enffami'])) { $this->ant_enffami = $NM_val_form['ant_enffami']; }
              elseif (isset($this->ant_enffami)) { $this->nm_limpa_alfa($this->ant_enffami); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_enfpsiquiatricas'])) { $this->ant_enfpsiquiatricas = $NM_val_form['ant_enfpsiquiatricas']; }
              elseif (isset($this->ant_enfpsiquiatricas)) { $this->nm_limpa_alfa($this->ant_enfpsiquiatricas); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_medicamentos'])) { $this->ant_medicamentos = $NM_val_form['ant_medicamentos']; }
              elseif (isset($this->ant_medicamentos)) { $this->nm_limpa_alfa($this->ant_medicamentos); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_alergias'])) { $this->ant_alergias = $NM_val_form['ant_alergias']; }
              elseif (isset($this->ant_alergias)) { $this->nm_limpa_alfa($this->ant_alergias); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_quirurgicos'])) { $this->ant_quirurgicos = $NM_val_form['ant_quirurgicos']; }
              elseif (isset($this->ant_quirurgicos)) { $this->nm_limpa_alfa($this->ant_quirurgicos); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_traumaticos'])) { $this->ant_traumaticos = $NM_val_form['ant_traumaticos']; }
              elseif (isset($this->ant_traumaticos)) { $this->nm_limpa_alfa($this->ant_traumaticos); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_ginemenarca'])) { $this->ant_ginemenarca = $NM_val_form['ant_ginemenarca']; }
              elseif (isset($this->ant_ginemenarca)) { $this->nm_limpa_alfa($this->ant_ginemenarca); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_gineciclos'])) { $this->ant_gineciclos = $NM_val_form['ant_gineciclos']; }
              elseif (isset($this->ant_gineciclos)) { $this->nm_limpa_alfa($this->ant_gineciclos); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_fur'])) { $this->ant_fur = $NM_val_form['ant_fur']; }
              elseif (isset($this->ant_fur)) { $this->nm_limpa_alfa($this->ant_fur); }
              if     (isset($NM_val_form) && isset($NM_val_form['ant_gineplanifica'])) { $this->ant_gineplanifica = $NM_val_form['ant_gineplanifica']; }
              elseif (isset($this->ant_gineplanifica)) { $this->nm_limpa_alfa($this->ant_gineplanifica); }
              if     (isset($NM_val_form) && isset($NM_val_form['obs_gestaciones'])) { $this->obs_gestaciones = $NM_val_form['obs_gestaciones']; }
              elseif (isset($this->obs_gestaciones)) { $this->nm_limpa_alfa($this->obs_gestaciones); }
              if     (isset($NM_val_form) && isset($NM_val_form['obs_partos'])) { $this->obs_partos = $NM_val_form['obs_partos']; }
              elseif (isset($this->obs_partos)) { $this->nm_limpa_alfa($this->obs_partos); }
              if     (isset($NM_val_form) && isset($NM_val_form['obs_cesareas'])) { $this->obs_cesareas = $NM_val_form['obs_cesareas']; }
              elseif (isset($this->obs_cesareas)) { $this->nm_limpa_alfa($this->obs_cesareas); }
              if     (isset($NM_val_form) && isset($NM_val_form['obs_upn'])) { $this->obs_upn = $NM_val_form['obs_upn']; }
              elseif (isset($this->obs_upn)) { $this->nm_limpa_alfa($this->obs_upn); }
              if     (isset($NM_val_form) && isset($NM_val_form['obs_hijosvivos'])) { $this->obs_hijosvivos = $NM_val_form['obs_hijosvivos']; }
              elseif (isset($this->obs_hijosvivos)) { $this->nm_limpa_alfa($this->obs_hijosvivos); }
              if     (isset($NM_val_form) && isset($NM_val_form['otros_fuma'])) { $this->otros_fuma = $NM_val_form['otros_fuma']; }
              elseif (isset($this->otros_fuma)) { $this->nm_limpa_alfa($this->otros_fuma); }
              if     (isset($NM_val_form) && isset($NM_val_form['otros_psicoactivas'])) { $this->otros_psicoactivas = $NM_val_form['otros_psicoactivas']; }
              elseif (isset($this->otros_psicoactivas)) { $this->nm_limpa_alfa($this->otros_psicoactivas); }
              if     (isset($NM_val_form) && isset($NM_val_form['url_telemedicina'])) { $this->url_telemedicina = $NM_val_form['url_telemedicina']; }
              elseif (isset($this->url_telemedicina)) { $this->nm_limpa_alfa($this->url_telemedicina); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id_preconfig', 'usuario', 'cod_consulta', 'final_consulta', 'causa_ext', 'depto_consulta', 'muni_consulta', 'depto_contacto', 'muni_contacto', 'dura_consulta', 'finalidad_cx', 'ambito_cx', 'forma_cx', 'ant_enfpropias', 'ant_enffami', 'ant_enfpsiquiatricas', 'ant_medicamentos', 'ant_alergias', 'ant_quirurgicos', 'ant_traumaticos', 'ant_ginemenarca', 'ant_gineciclos', 'ant_fur', 'ant_gineplanifica', 'obs_gestaciones', 'obs_partos', 'obs_cesareas', 'obs_upn', 'obs_hijosvivos', 'otros_fuma', 'otros_psicoactivas', 'url_telemedicina'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "id_preconfig, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where usuario = " . $this->usuario . "";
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
                          form_gs_preconfiguracion_mob_pack_ajax_response();
                          exit;
                      }
                  }
              }
              elseif (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_inst_uniq'] . " Usuario"); 
                  $this->nmgp_opcao = "nada"; 
                  $GLOBALS["erro_incl"] = 1; 
                  $aInsertOk[] = 'usuario';
                  $rsUni->Close();
              }
              else
              {
                  $rsUni->Close();
              }
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_gs_preconfiguracion_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES ($this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina) VALUES (" . $NM_seq_auto . "$this->usuario, $this->cod_consulta, $this->final_consulta, $this->causa_ext, $this->depto_consulta, $this->muni_consulta, $this->depto_contacto, $this->muni_contacto, $this->dura_consulta, $this->finalidad_cx, $this->ambito_cx, $this->forma_cx, $this->ant_enfpropias, $this->ant_enffami, $this->ant_enfpsiquiatricas, $this->ant_medicamentos, $this->ant_alergias, $this->ant_quirurgicos, $this->ant_traumaticos, $this->ant_ginemenarca, $this->ant_gineciclos, $this->ant_fur, $this->ant_gineplanifica, $this->obs_gestaciones, $this->obs_partos, $this->obs_cesareas, $this->obs_upn, $this->obs_hijosvivos, $this->otros_fuma, $this->otros_psicoactivas, '$this->url_telemedicina')"; 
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
                              form_gs_preconfiguracion_mob_pack_ajax_response();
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
                          form_gs_preconfiguracion_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id_preconfig =  $rsy->fields[0];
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
                  $this->id_preconfig = $rsy->fields[0];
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
                  $this->id_preconfig = $rsy->fields[0];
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
                  $this->id_preconfig = $rsy->fields[0];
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
                  $this->id_preconfig = $rsy->fields[0];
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
                  $this->id_preconfig = $rsy->fields[0];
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
                  $this->id_preconfig = $rsy->fields[0];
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
                  $this->id_preconfig = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->url_telemedicina = $this->url_telemedicina_before_qstr;
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['return_edit'] = "new";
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
          $this->id_preconfig = substr($this->Db->qstr($this->id_preconfig), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id_preconfig = $this->id_preconfig "); 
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
                          form_gs_preconfiguracion_mob_pack_ajax_response();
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['parms'] = "id_preconfig?#?$this->id_preconfig?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id_preconfig = null === $this->id_preconfig ? null : substr($this->Db->qstr($this->id_preconfig), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id_preconfig)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id_preconfig) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
      {
          $this->nmgp_opcao = "final";
      }
      $sc_where = ('' != $sc_where_filter) ? $sc_where_filter : '';
      if ($this->nmgp_opcao == "retorna") 
      { 
          $this->nm_db_retorna($sc_where) ; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $this->nm_db_avanca($sc_where) ; 
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $this->nm_db_inicio($sc_where) ; 
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $this->nm_db_final($sc_where) ; 
      } 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id_preconfig, usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id_preconfig, usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id_preconfig, usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id_preconfig, usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id_preconfig, usuario, cod_consulta, final_consulta, causa_ext, depto_consulta, muni_consulta, depto_contacto, muni_contacto, dura_consulta, finalidad_cx, ambito_cx, forma_cx, ant_enfpropias, ant_enffami, ant_enfpsiquiatricas, ant_medicamentos, ant_alergias, ant_quirurgicos, ant_traumaticos, ant_ginemenarca, ant_gineciclos, ant_fur, ant_gineplanifica, obs_gestaciones, obs_partos, obs_cesareas, obs_upn, obs_hijosvivos, otros_fuma, otros_psicoactivas, url_telemedicina from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id_preconfig = $this->id_preconfig"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id_preconfig = $this->id_preconfig"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id_preconfig = $this->id_preconfig"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id_preconfig = $this->id_preconfig"; 
              }  
              else  
              {
                  $aWhere[] = "id_preconfig = $this->id_preconfig"; 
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
          $sc_order_by = "id_preconfig";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['select'] = ""; 
              } 
          } 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rs = $this->Db->Execute($nmgp_select) ; 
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter'] = true;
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
              $this->id_preconfig = $rs->fields[0] ; 
              $this->nmgp_dados_select['id_preconfig'] = $this->id_preconfig;
              $this->usuario = $rs->fields[1] ; 
              $this->nmgp_dados_select['usuario'] = $this->usuario;
              $this->cod_consulta = $rs->fields[2] ; 
              $this->nmgp_dados_select['cod_consulta'] = $this->cod_consulta;
              $this->final_consulta = $rs->fields[3] ; 
              $this->nmgp_dados_select['final_consulta'] = $this->final_consulta;
              $this->causa_ext = $rs->fields[4] ; 
              $this->nmgp_dados_select['causa_ext'] = $this->causa_ext;
              $this->depto_consulta = $rs->fields[5] ; 
              $this->nmgp_dados_select['depto_consulta'] = $this->depto_consulta;
              $this->muni_consulta = $rs->fields[6] ; 
              $this->nmgp_dados_select['muni_consulta'] = $this->muni_consulta;
              $this->depto_contacto = $rs->fields[7] ; 
              $this->nmgp_dados_select['depto_contacto'] = $this->depto_contacto;
              $this->muni_contacto = $rs->fields[8] ; 
              $this->nmgp_dados_select['muni_contacto'] = $this->muni_contacto;
              $this->dura_consulta = $rs->fields[9] ; 
              $this->nmgp_dados_select['dura_consulta'] = $this->dura_consulta;
              $this->finalidad_cx = $rs->fields[10] ; 
              $this->nmgp_dados_select['finalidad_cx'] = $this->finalidad_cx;
              $this->ambito_cx = $rs->fields[11] ; 
              $this->nmgp_dados_select['ambito_cx'] = $this->ambito_cx;
              $this->forma_cx = $rs->fields[12] ; 
              $this->nmgp_dados_select['forma_cx'] = $this->forma_cx;
              $this->ant_enfpropias = $rs->fields[13] ; 
              $this->nmgp_dados_select['ant_enfpropias'] = $this->ant_enfpropias;
              $this->ant_enffami = $rs->fields[14] ; 
              $this->nmgp_dados_select['ant_enffami'] = $this->ant_enffami;
              $this->ant_enfpsiquiatricas = $rs->fields[15] ; 
              $this->nmgp_dados_select['ant_enfpsiquiatricas'] = $this->ant_enfpsiquiatricas;
              $this->ant_medicamentos = $rs->fields[16] ; 
              $this->nmgp_dados_select['ant_medicamentos'] = $this->ant_medicamentos;
              $this->ant_alergias = $rs->fields[17] ; 
              $this->nmgp_dados_select['ant_alergias'] = $this->ant_alergias;
              $this->ant_quirurgicos = $rs->fields[18] ; 
              $this->nmgp_dados_select['ant_quirurgicos'] = $this->ant_quirurgicos;
              $this->ant_traumaticos = $rs->fields[19] ; 
              $this->nmgp_dados_select['ant_traumaticos'] = $this->ant_traumaticos;
              $this->ant_ginemenarca = $rs->fields[20] ; 
              $this->nmgp_dados_select['ant_ginemenarca'] = $this->ant_ginemenarca;
              $this->ant_gineciclos = $rs->fields[21] ; 
              $this->nmgp_dados_select['ant_gineciclos'] = $this->ant_gineciclos;
              $this->ant_fur = $rs->fields[22] ; 
              $this->nmgp_dados_select['ant_fur'] = $this->ant_fur;
              $this->ant_gineplanifica = $rs->fields[23] ; 
              $this->nmgp_dados_select['ant_gineplanifica'] = $this->ant_gineplanifica;
              $this->obs_gestaciones = $rs->fields[24] ; 
              $this->nmgp_dados_select['obs_gestaciones'] = $this->obs_gestaciones;
              $this->obs_partos = $rs->fields[25] ; 
              $this->nmgp_dados_select['obs_partos'] = $this->obs_partos;
              $this->obs_cesareas = $rs->fields[26] ; 
              $this->nmgp_dados_select['obs_cesareas'] = $this->obs_cesareas;
              $this->obs_upn = $rs->fields[27] ; 
              $this->nmgp_dados_select['obs_upn'] = $this->obs_upn;
              $this->obs_hijosvivos = $rs->fields[28] ; 
              $this->nmgp_dados_select['obs_hijosvivos'] = $this->obs_hijosvivos;
              $this->otros_fuma = $rs->fields[29] ; 
              $this->nmgp_dados_select['otros_fuma'] = $this->otros_fuma;
              $this->otros_psicoactivas = $rs->fields[30] ; 
              $this->nmgp_dados_select['otros_psicoactivas'] = $this->otros_psicoactivas;
              $this->url_telemedicina = $rs->fields[31] ; 
              $this->nmgp_dados_select['url_telemedicina'] = $this->url_telemedicina;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->id_preconfig = (string)$this->id_preconfig; 
              $this->usuario = (string)$this->usuario; 
              $this->cod_consulta = (string)$this->cod_consulta; 
              $this->final_consulta = (string)$this->final_consulta; 
              $this->causa_ext = (string)$this->causa_ext; 
              $this->depto_consulta = (string)$this->depto_consulta; 
              $this->muni_consulta = (string)$this->muni_consulta; 
              $this->depto_contacto = (string)$this->depto_contacto; 
              $this->muni_contacto = (string)$this->muni_contacto; 
              $this->dura_consulta = (string)$this->dura_consulta; 
              $this->finalidad_cx = (string)$this->finalidad_cx; 
              $this->ambito_cx = (string)$this->ambito_cx; 
              $this->forma_cx = (string)$this->forma_cx; 
              $this->ant_enfpropias = (string)$this->ant_enfpropias; 
              $this->ant_enffami = (string)$this->ant_enffami; 
              $this->ant_enfpsiquiatricas = (string)$this->ant_enfpsiquiatricas; 
              $this->ant_medicamentos = (string)$this->ant_medicamentos; 
              $this->ant_alergias = (string)$this->ant_alergias; 
              $this->ant_quirurgicos = (string)$this->ant_quirurgicos; 
              $this->ant_traumaticos = (string)$this->ant_traumaticos; 
              $this->ant_ginemenarca = (string)$this->ant_ginemenarca; 
              $this->ant_gineciclos = (string)$this->ant_gineciclos; 
              $this->ant_fur = (string)$this->ant_fur; 
              $this->ant_gineplanifica = (string)$this->ant_gineplanifica; 
              $this->obs_gestaciones = (string)$this->obs_gestaciones; 
              $this->obs_partos = (string)$this->obs_partos; 
              $this->obs_cesareas = (string)$this->obs_cesareas; 
              $this->obs_upn = (string)$this->obs_upn; 
              $this->obs_hijosvivos = (string)$this->obs_hijosvivos; 
              $this->otros_fuma = (string)$this->otros_fuma; 
              $this->otros_psicoactivas = (string)$this->otros_psicoactivas; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['parms'] = "id_preconfig?#?$this->id_preconfig?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->controle_navegacao();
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
              $this->id_preconfig = "";  
              $this->nmgp_dados_form["id_preconfig"] = $this->id_preconfig;
              $this->usuario = "";  
              $this->nmgp_dados_form["usuario"] = $this->usuario;
              $this->cod_consulta = "";  
              $this->nmgp_dados_form["cod_consulta"] = $this->cod_consulta;
              $this->final_consulta = "";  
              $this->nmgp_dados_form["final_consulta"] = $this->final_consulta;
              $this->causa_ext = "";  
              $this->nmgp_dados_form["causa_ext"] = $this->causa_ext;
              $this->depto_consulta = "";  
              $this->nmgp_dados_form["depto_consulta"] = $this->depto_consulta;
              $this->muni_consulta = "";  
              $this->nmgp_dados_form["muni_consulta"] = $this->muni_consulta;
              $this->depto_contacto = "";  
              $this->nmgp_dados_form["depto_contacto"] = $this->depto_contacto;
              $this->muni_contacto = "";  
              $this->nmgp_dados_form["muni_contacto"] = $this->muni_contacto;
              $this->dura_consulta = "";  
              $this->nmgp_dados_form["dura_consulta"] = $this->dura_consulta;
              $this->finalidad_cx = "";  
              $this->nmgp_dados_form["finalidad_cx"] = $this->finalidad_cx;
              $this->ambito_cx = "";  
              $this->nmgp_dados_form["ambito_cx"] = $this->ambito_cx;
              $this->forma_cx = "";  
              $this->nmgp_dados_form["forma_cx"] = $this->forma_cx;
              $this->ant_enfpropias = "";  
              $this->nmgp_dados_form["ant_enfpropias"] = $this->ant_enfpropias;
              $this->ant_enffami = "";  
              $this->nmgp_dados_form["ant_enffami"] = $this->ant_enffami;
              $this->ant_enfpsiquiatricas = "";  
              $this->nmgp_dados_form["ant_enfpsiquiatricas"] = $this->ant_enfpsiquiatricas;
              $this->ant_medicamentos = "";  
              $this->nmgp_dados_form["ant_medicamentos"] = $this->ant_medicamentos;
              $this->ant_alergias = "";  
              $this->nmgp_dados_form["ant_alergias"] = $this->ant_alergias;
              $this->ant_quirurgicos = "";  
              $this->nmgp_dados_form["ant_quirurgicos"] = $this->ant_quirurgicos;
              $this->ant_traumaticos = "";  
              $this->nmgp_dados_form["ant_traumaticos"] = $this->ant_traumaticos;
              $this->ant_ginemenarca = "";  
              $this->nmgp_dados_form["ant_ginemenarca"] = $this->ant_ginemenarca;
              $this->ant_gineciclos = "";  
              $this->nmgp_dados_form["ant_gineciclos"] = $this->ant_gineciclos;
              $this->ant_fur = "";  
              $this->nmgp_dados_form["ant_fur"] = $this->ant_fur;
              $this->ant_gineplanifica = "";  
              $this->nmgp_dados_form["ant_gineplanifica"] = $this->ant_gineplanifica;
              $this->obs_gestaciones = "";  
              $this->nmgp_dados_form["obs_gestaciones"] = $this->obs_gestaciones;
              $this->obs_partos = "";  
              $this->nmgp_dados_form["obs_partos"] = $this->obs_partos;
              $this->obs_cesareas = "";  
              $this->nmgp_dados_form["obs_cesareas"] = $this->obs_cesareas;
              $this->obs_upn = "";  
              $this->nmgp_dados_form["obs_upn"] = $this->obs_upn;
              $this->obs_hijosvivos = "";  
              $this->nmgp_dados_form["obs_hijosvivos"] = $this->obs_hijosvivos;
              $this->otros_fuma = "";  
              $this->nmgp_dados_form["otros_fuma"] = $this->otros_fuma;
              $this->otros_psicoactivas = "";  
              $this->nmgp_dados_form["otros_psicoactivas"] = $this->otros_psicoactivas;
              $this->url_telemedicina = "";  
              $this->nmgp_dados_form["url_telemedicina"] = $this->url_telemedicina;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['foreign_key'] as $sFKName => $sFKValue)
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig < $this->id_preconfig" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_preconfig = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " where id_preconfig > $this->id_preconfig" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id_preconfig = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter']))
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
     $this->id_preconfig = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id_preconfig) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id_preconfig = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id_preconfig'] =  $this->id_preconfig;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dados_select'];
           $this->SC_log_arr['fields']['usuario']['0'] =  $nmgp_dados_select['usuario'];
           $this->SC_log_arr['fields']['cod_consulta']['0'] =  $nmgp_dados_select['cod_consulta'];
           $this->SC_log_arr['fields']['final_consulta']['0'] =  $nmgp_dados_select['final_consulta'];
           $this->SC_log_arr['fields']['causa_ext']['0'] =  $nmgp_dados_select['causa_ext'];
           $this->SC_log_arr['fields']['depto_consulta']['0'] =  $nmgp_dados_select['depto_consulta'];
           $this->SC_log_arr['fields']['muni_consulta']['0'] =  $nmgp_dados_select['muni_consulta'];
           $this->SC_log_arr['fields']['depto_contacto']['0'] =  $nmgp_dados_select['depto_contacto'];
           $this->SC_log_arr['fields']['muni_contacto']['0'] =  $nmgp_dados_select['muni_contacto'];
           $this->SC_log_arr['fields']['dura_consulta']['0'] =  $nmgp_dados_select['dura_consulta'];
           $this->SC_log_arr['fields']['finalidad_cx']['0'] =  $nmgp_dados_select['finalidad_cx'];
           $this->SC_log_arr['fields']['ambito_cx']['0'] =  $nmgp_dados_select['ambito_cx'];
           $this->SC_log_arr['fields']['forma_cx']['0'] =  $nmgp_dados_select['forma_cx'];
           $this->SC_log_arr['fields']['ant_enfpropias']['0'] =  $nmgp_dados_select['ant_enfpropias'];
           $this->SC_log_arr['fields']['ant_enffami']['0'] =  $nmgp_dados_select['ant_enffami'];
           $this->SC_log_arr['fields']['ant_enfpsiquiatricas']['0'] =  $nmgp_dados_select['ant_enfpsiquiatricas'];
           $this->SC_log_arr['fields']['ant_medicamentos']['0'] =  $nmgp_dados_select['ant_medicamentos'];
           $this->SC_log_arr['fields']['ant_alergias']['0'] =  $nmgp_dados_select['ant_alergias'];
           $this->SC_log_arr['fields']['ant_quirurgicos']['0'] =  $nmgp_dados_select['ant_quirurgicos'];
           $this->SC_log_arr['fields']['ant_traumaticos']['0'] =  $nmgp_dados_select['ant_traumaticos'];
           $this->SC_log_arr['fields']['ant_ginemenarca']['0'] =  $nmgp_dados_select['ant_ginemenarca'];
           $this->SC_log_arr['fields']['ant_gineciclos']['0'] =  $nmgp_dados_select['ant_gineciclos'];
           $this->SC_log_arr['fields']['ant_fur']['0'] =  $nmgp_dados_select['ant_fur'];
           $this->SC_log_arr['fields']['ant_gineplanifica']['0'] =  $nmgp_dados_select['ant_gineplanifica'];
           $this->SC_log_arr['fields']['obs_gestaciones']['0'] =  $nmgp_dados_select['obs_gestaciones'];
           $this->SC_log_arr['fields']['obs_partos']['0'] =  $nmgp_dados_select['obs_partos'];
           $this->SC_log_arr['fields']['obs_cesareas']['0'] =  $nmgp_dados_select['obs_cesareas'];
           $this->SC_log_arr['fields']['obs_upn']['0'] =  $nmgp_dados_select['obs_upn'];
           $this->SC_log_arr['fields']['obs_hijosvivos']['0'] =  $nmgp_dados_select['obs_hijosvivos'];
           $this->SC_log_arr['fields']['otros_fuma']['0'] =  $nmgp_dados_select['otros_fuma'];
           $this->SC_log_arr['fields']['otros_psicoactivas']['0'] =  $nmgp_dados_select['otros_psicoactivas'];
           $this->SC_log_arr['fields']['url_telemedicina']['0'] =  $nmgp_dados_select['url_telemedicina'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['usuario']['1'] =  $this->usuario;
       $this->SC_log_arr['fields']['cod_consulta']['1'] =  $this->cod_consulta;
       $this->SC_log_arr['fields']['final_consulta']['1'] =  $this->final_consulta;
       $this->SC_log_arr['fields']['causa_ext']['1'] =  $this->causa_ext;
       $this->SC_log_arr['fields']['depto_consulta']['1'] =  $this->depto_consulta;
       $this->SC_log_arr['fields']['muni_consulta']['1'] =  $this->muni_consulta;
       $this->SC_log_arr['fields']['depto_contacto']['1'] =  $this->depto_contacto;
       $this->SC_log_arr['fields']['muni_contacto']['1'] =  $this->muni_contacto;
       $this->SC_log_arr['fields']['dura_consulta']['1'] =  $this->dura_consulta;
       $this->SC_log_arr['fields']['finalidad_cx']['1'] =  $this->finalidad_cx;
       $this->SC_log_arr['fields']['ambito_cx']['1'] =  $this->ambito_cx;
       $this->SC_log_arr['fields']['forma_cx']['1'] =  $this->forma_cx;
       $this->SC_log_arr['fields']['ant_enfpropias']['1'] =  $this->ant_enfpropias;
       $this->SC_log_arr['fields']['ant_enffami']['1'] =  $this->ant_enffami;
       $this->SC_log_arr['fields']['ant_enfpsiquiatricas']['1'] =  $this->ant_enfpsiquiatricas;
       $this->SC_log_arr['fields']['ant_medicamentos']['1'] =  $this->ant_medicamentos;
       $this->SC_log_arr['fields']['ant_alergias']['1'] =  $this->ant_alergias;
       $this->SC_log_arr['fields']['ant_quirurgicos']['1'] =  $this->ant_quirurgicos;
       $this->SC_log_arr['fields']['ant_traumaticos']['1'] =  $this->ant_traumaticos;
       $this->SC_log_arr['fields']['ant_ginemenarca']['1'] =  $this->ant_ginemenarca;
       $this->SC_log_arr['fields']['ant_gineciclos']['1'] =  $this->ant_gineciclos;
       $this->SC_log_arr['fields']['ant_fur']['1'] =  $this->ant_fur;
       $this->SC_log_arr['fields']['ant_gineplanifica']['1'] =  $this->ant_gineplanifica;
       $this->SC_log_arr['fields']['obs_gestaciones']['1'] =  $this->obs_gestaciones;
       $this->SC_log_arr['fields']['obs_partos']['1'] =  $this->obs_partos;
       $this->SC_log_arr['fields']['obs_cesareas']['1'] =  $this->obs_cesareas;
       $this->SC_log_arr['fields']['obs_upn']['1'] =  $this->obs_upn;
       $this->SC_log_arr['fields']['obs_hijosvivos']['1'] =  $this->obs_hijosvivos;
       $this->SC_log_arr['fields']['otros_fuma']['1'] =  $this->otros_fuma;
       $this->SC_log_arr['fields']['otros_psicoactivas']['1'] =  $this->otros_psicoactivas;
       $this->SC_log_arr['fields']['url_telemedicina']['1'] =  $this->url_telemedicina;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion']['record_state'][$sc_seq_vert]['buttons']['update'];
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_gs_preconfiguracion_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_gs_preconfiguracion_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['csrf_token'];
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

   function Form_lookup_depto_consulta()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'] = array(); 
    }

   $old_value_id_preconfig = $this->id_preconfig;
   $old_value_usuario = $this->usuario;
   $old_value_cod_consulta = $this->cod_consulta;
   $old_value_final_consulta = $this->final_consulta;
   $old_value_causa_ext = $this->causa_ext;
   $old_value_depto_contacto = $this->depto_contacto;
   $old_value_muni_contacto = $this->muni_contacto;
   $old_value_dura_consulta = $this->dura_consulta;
   $old_value_finalidad_cx = $this->finalidad_cx;
   $old_value_ambito_cx = $this->ambito_cx;
   $old_value_forma_cx = $this->forma_cx;
   $old_value_ant_enfpropias = $this->ant_enfpropias;
   $old_value_ant_enffami = $this->ant_enffami;
   $old_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $old_value_ant_medicamentos = $this->ant_medicamentos;
   $old_value_ant_alergias = $this->ant_alergias;
   $old_value_ant_quirurgicos = $this->ant_quirurgicos;
   $old_value_ant_traumaticos = $this->ant_traumaticos;
   $old_value_ant_ginemenarca = $this->ant_ginemenarca;
   $old_value_ant_gineciclos = $this->ant_gineciclos;
   $old_value_ant_fur = $this->ant_fur;
   $old_value_ant_gineplanifica = $this->ant_gineplanifica;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $old_value_otros_fuma = $this->otros_fuma;
   $old_value_otros_psicoactivas = $this->otros_psicoactivas;
   $this->nm_tira_formatacao();


   $unformatted_value_id_preconfig = $this->id_preconfig;
   $unformatted_value_usuario = $this->usuario;
   $unformatted_value_cod_consulta = $this->cod_consulta;
   $unformatted_value_final_consulta = $this->final_consulta;
   $unformatted_value_causa_ext = $this->causa_ext;
   $unformatted_value_depto_contacto = $this->depto_contacto;
   $unformatted_value_muni_contacto = $this->muni_contacto;
   $unformatted_value_dura_consulta = $this->dura_consulta;
   $unformatted_value_finalidad_cx = $this->finalidad_cx;
   $unformatted_value_ambito_cx = $this->ambito_cx;
   $unformatted_value_forma_cx = $this->forma_cx;
   $unformatted_value_ant_enfpropias = $this->ant_enfpropias;
   $unformatted_value_ant_enffami = $this->ant_enffami;
   $unformatted_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $unformatted_value_ant_medicamentos = $this->ant_medicamentos;
   $unformatted_value_ant_alergias = $this->ant_alergias;
   $unformatted_value_ant_quirurgicos = $this->ant_quirurgicos;
   $unformatted_value_ant_traumaticos = $this->ant_traumaticos;
   $unformatted_value_ant_ginemenarca = $this->ant_ginemenarca;
   $unformatted_value_ant_gineciclos = $this->ant_gineciclos;
   $unformatted_value_ant_fur = $this->ant_fur;
   $unformatted_value_ant_gineplanifica = $this->ant_gineplanifica;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;
   $unformatted_value_otros_fuma = $this->otros_fuma;
   $unformatted_value_otros_psicoactivas = $this->otros_psicoactivas;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->id_preconfig = $old_value_id_preconfig;
   $this->usuario = $old_value_usuario;
   $this->cod_consulta = $old_value_cod_consulta;
   $this->final_consulta = $old_value_final_consulta;
   $this->causa_ext = $old_value_causa_ext;
   $this->depto_contacto = $old_value_depto_contacto;
   $this->muni_contacto = $old_value_muni_contacto;
   $this->dura_consulta = $old_value_dura_consulta;
   $this->finalidad_cx = $old_value_finalidad_cx;
   $this->ambito_cx = $old_value_ambito_cx;
   $this->forma_cx = $old_value_forma_cx;
   $this->ant_enfpropias = $old_value_ant_enfpropias;
   $this->ant_enffami = $old_value_ant_enffami;
   $this->ant_enfpsiquiatricas = $old_value_ant_enfpsiquiatricas;
   $this->ant_medicamentos = $old_value_ant_medicamentos;
   $this->ant_alergias = $old_value_ant_alergias;
   $this->ant_quirurgicos = $old_value_ant_quirurgicos;
   $this->ant_traumaticos = $old_value_ant_traumaticos;
   $this->ant_ginemenarca = $old_value_ant_ginemenarca;
   $this->ant_gineciclos = $old_value_ant_gineciclos;
   $this->ant_fur = $old_value_ant_fur;
   $this->ant_gineplanifica = $old_value_ant_gineplanifica;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;
   $this->otros_fuma = $old_value_otros_fuma;
   $this->otros_psicoactivas = $old_value_otros_psicoactivas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_depto_consulta'][] = $rs->fields[0];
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
   function Form_lookup_muni_consulta()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'] = array(); 
}
if ($this->depto_consulta != "")
{ 
   $this->nm_clear_val("depto_consulta");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'] = array(); 
    }

   $old_value_id_preconfig = $this->id_preconfig;
   $old_value_usuario = $this->usuario;
   $old_value_cod_consulta = $this->cod_consulta;
   $old_value_final_consulta = $this->final_consulta;
   $old_value_causa_ext = $this->causa_ext;
   $old_value_depto_contacto = $this->depto_contacto;
   $old_value_muni_contacto = $this->muni_contacto;
   $old_value_dura_consulta = $this->dura_consulta;
   $old_value_finalidad_cx = $this->finalidad_cx;
   $old_value_ambito_cx = $this->ambito_cx;
   $old_value_forma_cx = $this->forma_cx;
   $old_value_ant_enfpropias = $this->ant_enfpropias;
   $old_value_ant_enffami = $this->ant_enffami;
   $old_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $old_value_ant_medicamentos = $this->ant_medicamentos;
   $old_value_ant_alergias = $this->ant_alergias;
   $old_value_ant_quirurgicos = $this->ant_quirurgicos;
   $old_value_ant_traumaticos = $this->ant_traumaticos;
   $old_value_ant_ginemenarca = $this->ant_ginemenarca;
   $old_value_ant_gineciclos = $this->ant_gineciclos;
   $old_value_ant_fur = $this->ant_fur;
   $old_value_ant_gineplanifica = $this->ant_gineplanifica;
   $old_value_obs_gestaciones = $this->obs_gestaciones;
   $old_value_obs_partos = $this->obs_partos;
   $old_value_obs_cesareas = $this->obs_cesareas;
   $old_value_obs_upn = $this->obs_upn;
   $old_value_obs_hijosvivos = $this->obs_hijosvivos;
   $old_value_otros_fuma = $this->otros_fuma;
   $old_value_otros_psicoactivas = $this->otros_psicoactivas;
   $this->nm_tira_formatacao();


   $unformatted_value_id_preconfig = $this->id_preconfig;
   $unformatted_value_usuario = $this->usuario;
   $unformatted_value_cod_consulta = $this->cod_consulta;
   $unformatted_value_final_consulta = $this->final_consulta;
   $unformatted_value_causa_ext = $this->causa_ext;
   $unformatted_value_depto_contacto = $this->depto_contacto;
   $unformatted_value_muni_contacto = $this->muni_contacto;
   $unformatted_value_dura_consulta = $this->dura_consulta;
   $unformatted_value_finalidad_cx = $this->finalidad_cx;
   $unformatted_value_ambito_cx = $this->ambito_cx;
   $unformatted_value_forma_cx = $this->forma_cx;
   $unformatted_value_ant_enfpropias = $this->ant_enfpropias;
   $unformatted_value_ant_enffami = $this->ant_enffami;
   $unformatted_value_ant_enfpsiquiatricas = $this->ant_enfpsiquiatricas;
   $unformatted_value_ant_medicamentos = $this->ant_medicamentos;
   $unformatted_value_ant_alergias = $this->ant_alergias;
   $unformatted_value_ant_quirurgicos = $this->ant_quirurgicos;
   $unformatted_value_ant_traumaticos = $this->ant_traumaticos;
   $unformatted_value_ant_ginemenarca = $this->ant_ginemenarca;
   $unformatted_value_ant_gineciclos = $this->ant_gineciclos;
   $unformatted_value_ant_fur = $this->ant_fur;
   $unformatted_value_ant_gineplanifica = $this->ant_gineplanifica;
   $unformatted_value_obs_gestaciones = $this->obs_gestaciones;
   $unformatted_value_obs_partos = $this->obs_partos;
   $unformatted_value_obs_cesareas = $this->obs_cesareas;
   $unformatted_value_obs_upn = $this->obs_upn;
   $unformatted_value_obs_hijosvivos = $this->obs_hijosvivos;
   $unformatted_value_otros_fuma = $this->otros_fuma;
   $unformatted_value_otros_psicoactivas = $this->otros_psicoactivas;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio where iddepartamento=$this->depto_consulta  ORDER BY nombremunicipio";

   $this->id_preconfig = $old_value_id_preconfig;
   $this->usuario = $old_value_usuario;
   $this->cod_consulta = $old_value_cod_consulta;
   $this->final_consulta = $old_value_final_consulta;
   $this->causa_ext = $old_value_causa_ext;
   $this->depto_contacto = $old_value_depto_contacto;
   $this->muni_contacto = $old_value_muni_contacto;
   $this->dura_consulta = $old_value_dura_consulta;
   $this->finalidad_cx = $old_value_finalidad_cx;
   $this->ambito_cx = $old_value_ambito_cx;
   $this->forma_cx = $old_value_forma_cx;
   $this->ant_enfpropias = $old_value_ant_enfpropias;
   $this->ant_enffami = $old_value_ant_enffami;
   $this->ant_enfpsiquiatricas = $old_value_ant_enfpsiquiatricas;
   $this->ant_medicamentos = $old_value_ant_medicamentos;
   $this->ant_alergias = $old_value_ant_alergias;
   $this->ant_quirurgicos = $old_value_ant_quirurgicos;
   $this->ant_traumaticos = $old_value_ant_traumaticos;
   $this->ant_ginemenarca = $old_value_ant_ginemenarca;
   $this->ant_gineciclos = $old_value_ant_gineciclos;
   $this->ant_fur = $old_value_ant_fur;
   $this->ant_gineplanifica = $old_value_ant_gineplanifica;
   $this->obs_gestaciones = $old_value_obs_gestaciones;
   $this->obs_partos = $old_value_obs_partos;
   $this->obs_cesareas = $old_value_obs_cesareas;
   $this->obs_upn = $old_value_obs_upn;
   $this->obs_hijosvivos = $old_value_obs_hijosvivos;
   $this->otros_fuma = $old_value_otros_fuma;
   $this->otros_psicoactivas = $old_value_otros_psicoactivas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['Lookup_muni_consulta'][] = $rs->fields[0];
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
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_gs_preconfiguracion_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "id_preconfig", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "usuario", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "cod_consulta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "final_consulta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "causa_ext", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_depto_consulta($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "depto_consulta", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_muni_consulta($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "muni_consulta", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "depto_contacto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "muni_contacto", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "dura_consulta", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "finalidad_cx", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ambito_cx", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "forma_cx", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_enfpropias", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_enffami", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_enfpsiquiatricas", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_medicamentos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_alergias", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_quirurgicos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_traumaticos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_ginemenarca", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_gineciclos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_fur", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "ant_gineplanifica", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "obs_gestaciones", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "obs_partos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "obs_cesareas", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "obs_upn", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "obs_hijosvivos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "otros_fuma", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "otros_psicoactivas", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "url_telemedicina", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_gs_preconfiguracion_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['total'] = $qt_geral_reg_form_gs_preconfiguracion_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_gs_preconfiguracion_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_gs_preconfiguracion_mob_pack_ajax_response();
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
      $nm_numeric[] = "id_preconfig";$nm_numeric[] = "usuario";$nm_numeric[] = "cod_consulta";$nm_numeric[] = "final_consulta";$nm_numeric[] = "causa_ext";$nm_numeric[] = "depto_consulta";$nm_numeric[] = "muni_consulta";$nm_numeric[] = "depto_contacto";$nm_numeric[] = "muni_contacto";$nm_numeric[] = "dura_consulta";$nm_numeric[] = "finalidad_cx";$nm_numeric[] = "ambito_cx";$nm_numeric[] = "forma_cx";$nm_numeric[] = "ant_enfpropias";$nm_numeric[] = "ant_enffami";$nm_numeric[] = "ant_enfpsiquiatricas";$nm_numeric[] = "ant_medicamentos";$nm_numeric[] = "ant_alergias";$nm_numeric[] = "ant_quirurgicos";$nm_numeric[] = "ant_traumaticos";$nm_numeric[] = "ant_ginemenarca";$nm_numeric[] = "ant_gineciclos";$nm_numeric[] = "ant_fur";$nm_numeric[] = "ant_gineplanifica";$nm_numeric[] = "obs_gestaciones";$nm_numeric[] = "obs_partos";$nm_numeric[] = "obs_cesareas";$nm_numeric[] = "obs_upn";$nm_numeric[] = "obs_hijosvivos";$nm_numeric[] = "otros_fuma";$nm_numeric[] = "otros_psicoactivas";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['decimal_db'] == ".")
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
   function SC_lookup_depto_consulta($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre, iddepartamento FROM departamento WHERE (nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_muni_consulta($condicao, $campo)
   {
       return $campo;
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
       $nmgp_saida_form = "form_gs_preconfiguracion_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_gs_preconfiguracion_mob_fim.php";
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
       form_gs_preconfiguracion_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gs_preconfiguracion_mob']['masterValue']);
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

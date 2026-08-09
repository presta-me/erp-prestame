<?php
//
class form_activo_fijo_mob_apl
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
   var $id;
   var $producto;
   var $proveedor;
   var $tipo_de_activo;
   var $tipo_de_activo_1;
   var $garantia;
   var $tiempo_garantia;
   var $poliza;
   var $numero_p;
   var $empresa_p;
   var $tiempo_poliza;
   var $valor_poliza;
   var $valor_compra;
   var $depre_acu;
   var $valori_acu;
   var $deteri_acu;
   var $valor_neto;
   var $depre_acu_tri;
   var $valori_acu_tri;
   var $deteri_acu_tri;
   var $valor_neto_tri;
   var $metodo;
   var $metodo_1;
   var $id_producto;
   var $id_pro_act;
   var $centrocosto;
   var $centrocosto_1;
   var $f_compra;
   var $estado_act;
   var $estado_act_1;
   var $estado;
   var $state;
   var $state_1;
   var $forence;
   var $hijos;
   var $histo;
   var $resp;
   var $tributario;
   var $histo2;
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
          if (isset($this->NM_ajax_info['param']['centrocosto']))
          {
              $this->centrocosto = $this->NM_ajax_info['param']['centrocosto'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['depre_acu']))
          {
              $this->depre_acu = $this->NM_ajax_info['param']['depre_acu'];
          }
          if (isset($this->NM_ajax_info['param']['depre_acu_tri']))
          {
              $this->depre_acu_tri = $this->NM_ajax_info['param']['depre_acu_tri'];
          }
          if (isset($this->NM_ajax_info['param']['deteri_acu']))
          {
              $this->deteri_acu = $this->NM_ajax_info['param']['deteri_acu'];
          }
          if (isset($this->NM_ajax_info['param']['deteri_acu_tri']))
          {
              $this->deteri_acu_tri = $this->NM_ajax_info['param']['deteri_acu_tri'];
          }
          if (isset($this->NM_ajax_info['param']['empresa_p']))
          {
              $this->empresa_p = $this->NM_ajax_info['param']['empresa_p'];
          }
          if (isset($this->NM_ajax_info['param']['estado']))
          {
              $this->estado = $this->NM_ajax_info['param']['estado'];
          }
          if (isset($this->NM_ajax_info['param']['estado_act']))
          {
              $this->estado_act = $this->NM_ajax_info['param']['estado_act'];
          }
          if (isset($this->NM_ajax_info['param']['f_compra']))
          {
              $this->f_compra = $this->NM_ajax_info['param']['f_compra'];
          }
          if (isset($this->NM_ajax_info['param']['forence']))
          {
              $this->forence = $this->NM_ajax_info['param']['forence'];
          }
          if (isset($this->NM_ajax_info['param']['garantia']))
          {
              $this->garantia = $this->NM_ajax_info['param']['garantia'];
          }
          if (isset($this->NM_ajax_info['param']['hijos']))
          {
              $this->hijos = $this->NM_ajax_info['param']['hijos'];
          }
          if (isset($this->NM_ajax_info['param']['histo']))
          {
              $this->histo = $this->NM_ajax_info['param']['histo'];
          }
          if (isset($this->NM_ajax_info['param']['histo2']))
          {
              $this->histo2 = $this->NM_ajax_info['param']['histo2'];
          }
          if (isset($this->NM_ajax_info['param']['id']))
          {
              $this->id = $this->NM_ajax_info['param']['id'];
          }
          if (isset($this->NM_ajax_info['param']['id_pro_act']))
          {
              $this->id_pro_act = $this->NM_ajax_info['param']['id_pro_act'];
          }
          if (isset($this->NM_ajax_info['param']['id_producto']))
          {
              $this->id_producto = $this->NM_ajax_info['param']['id_producto'];
          }
          if (isset($this->NM_ajax_info['param']['metodo']))
          {
              $this->metodo = $this->NM_ajax_info['param']['metodo'];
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
          if (isset($this->NM_ajax_info['param']['numero_p']))
          {
              $this->numero_p = $this->NM_ajax_info['param']['numero_p'];
          }
          if (isset($this->NM_ajax_info['param']['poliza']))
          {
              $this->poliza = $this->NM_ajax_info['param']['poliza'];
          }
          if (isset($this->NM_ajax_info['param']['producto']))
          {
              $this->producto = $this->NM_ajax_info['param']['producto'];
          }
          if (isset($this->NM_ajax_info['param']['proveedor']))
          {
              $this->proveedor = $this->NM_ajax_info['param']['proveedor'];
          }
          if (isset($this->NM_ajax_info['param']['resp']))
          {
              $this->resp = $this->NM_ajax_info['param']['resp'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['state']))
          {
              $this->state = $this->NM_ajax_info['param']['state'];
          }
          if (isset($this->NM_ajax_info['param']['tiempo_garantia']))
          {
              $this->tiempo_garantia = $this->NM_ajax_info['param']['tiempo_garantia'];
          }
          if (isset($this->NM_ajax_info['param']['tiempo_poliza']))
          {
              $this->tiempo_poliza = $this->NM_ajax_info['param']['tiempo_poliza'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_de_activo']))
          {
              $this->tipo_de_activo = $this->NM_ajax_info['param']['tipo_de_activo'];
          }
          if (isset($this->NM_ajax_info['param']['tributario']))
          {
              $this->tributario = $this->NM_ajax_info['param']['tributario'];
          }
          if (isset($this->NM_ajax_info['param']['valor_compra']))
          {
              $this->valor_compra = $this->NM_ajax_info['param']['valor_compra'];
          }
          if (isset($this->NM_ajax_info['param']['valor_neto']))
          {
              $this->valor_neto = $this->NM_ajax_info['param']['valor_neto'];
          }
          if (isset($this->NM_ajax_info['param']['valor_neto_tri']))
          {
              $this->valor_neto_tri = $this->NM_ajax_info['param']['valor_neto_tri'];
          }
          if (isset($this->NM_ajax_info['param']['valor_poliza']))
          {
              $this->valor_poliza = $this->NM_ajax_info['param']['valor_poliza'];
          }
          if (isset($this->NM_ajax_info['param']['valori_acu']))
          {
              $this->valori_acu = $this->NM_ajax_info['param']['valori_acu'];
          }
          if (isset($this->NM_ajax_info['param']['valori_acu_tri']))
          {
              $this->valori_acu_tri = $this->NM_ajax_info['param']['valori_acu_tri'];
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
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['embutida_parms']);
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
                 nm_limpa_str_form_activo_fijo_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_activo_fijo_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_activo_fijo_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_activo_fijo_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_activo_fijo_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_activo_fijo_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_activo_fijo_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_activo_fijo_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_activo_fijo_mob']['label'] = "Activo Fijo";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_activo_fijo_mob")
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


      $this->arr_buttons['fina']['hint']             = "";
      $this->arr_buttons['fina']['type']             = "button";
      $this->arr_buttons['fina']['value']            = "Finalizar";
      $this->arr_buttons['fina']['display']          = "only_text";
      $this->arr_buttons['fina']['display_position'] = "text_right";
      $this->arr_buttons['fina']['style']            = "default";
      $this->arr_buttons['fina']['image']            = "";

      $this->arr_buttons['group_group_2']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'style'            => "default",
      );


      $_SESSION['scriptcase']['error_icon']['form_activo_fijo_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_activo_fijo_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['qsearch'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "on";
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
      $this->nmgp_botoes['fina'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_activo_fijo_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_activo_fijo_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_activo_fijo_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_activo_fijo_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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
              include_once($this->Ini->path_embutida . 'form_activo_fijo/form_activo_fijo_mob_calendar.php');
          }
          else
          { 
              include_once($this->Ini->path_aplicacao . 'form_activo_fijo_mob_calendar.php');
          }
          exit;
      }

      if (is_file($this->Ini->path_aplicacao . 'form_activo_fijo_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_activo_fijo_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_activo_fijo/form_activo_fijo_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_activo_fijo_mob_erro.class.php"); 
      }
      $this->Erro      = new form_activo_fijo_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao']))
         { 
             if ($this->id != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_activo_fijo_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['fina'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['fina'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['botoes']['fina'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      if ($this->nmgp_opcao == "excluir")
      {
          $GLOBALS['script_case_init'] = $this->Ini->sc_page;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_niif_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_niif_mob') . "/form_activo_fijo_niif_mob_apl.php");
          $this->form_activo_fijo_niif_mob = new form_activo_fijo_niif_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_tributario_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_tributario_mob') . "/form_activo_fijo_tributario_mob_apl.php");
          $this->form_activo_fijo_tributario_mob = new form_activo_fijo_tributario_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_responsable_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_responsable_mob') . "/form_activo_fijo_responsable_mob_apl.php");
          $this->form_activo_fijo_responsable_mob = new form_activo_fijo_responsable_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_hijo_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_fijo_hijo_mob') . "/form_activo_fijo_hijo_mob_apl.php");
          $this->form_activo_fijo_hijo_mob = new form_activo_fijo_hijo_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_histo_depre_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_histo_depre_mob') . "/form_activo_histo_depre_mob_apl.php");
          $this->form_activo_histo_depre_mob = new form_activo_histo_depre_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_histo_depre_tri_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_activo_histo_depre_tri_mob') . "/form_activo_histo_depre_tri_mob_apl.php");
          $this->form_activo_histo_depre_tri_mob = new form_activo_histo_depre_tri_mob_apl;
      }
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->id)) { $this->nm_limpa_alfa($this->id); }
      if (isset($this->producto)) { $this->nm_limpa_alfa($this->producto); }
      if (isset($this->proveedor)) { $this->nm_limpa_alfa($this->proveedor); }
      if (isset($this->tipo_de_activo)) { $this->nm_limpa_alfa($this->tipo_de_activo); }
      if (isset($this->garantia)) { $this->nm_limpa_alfa($this->garantia); }
      if (isset($this->tiempo_garantia)) { $this->nm_limpa_alfa($this->tiempo_garantia); }
      if (isset($this->poliza)) { $this->nm_limpa_alfa($this->poliza); }
      if (isset($this->numero_p)) { $this->nm_limpa_alfa($this->numero_p); }
      if (isset($this->empresa_p)) { $this->nm_limpa_alfa($this->empresa_p); }
      if (isset($this->tiempo_poliza)) { $this->nm_limpa_alfa($this->tiempo_poliza); }
      if (isset($this->valor_poliza)) { $this->nm_limpa_alfa($this->valor_poliza); }
      if (isset($this->valor_compra)) { $this->nm_limpa_alfa($this->valor_compra); }
      if (isset($this->depre_acu)) { $this->nm_limpa_alfa($this->depre_acu); }
      if (isset($this->valori_acu)) { $this->nm_limpa_alfa($this->valori_acu); }
      if (isset($this->deteri_acu)) { $this->nm_limpa_alfa($this->deteri_acu); }
      if (isset($this->valor_neto)) { $this->nm_limpa_alfa($this->valor_neto); }
      if (isset($this->depre_acu_tri)) { $this->nm_limpa_alfa($this->depre_acu_tri); }
      if (isset($this->valori_acu_tri)) { $this->nm_limpa_alfa($this->valori_acu_tri); }
      if (isset($this->deteri_acu_tri)) { $this->nm_limpa_alfa($this->deteri_acu_tri); }
      if (isset($this->valor_neto_tri)) { $this->nm_limpa_alfa($this->valor_neto_tri); }
      if (isset($this->metodo)) { $this->nm_limpa_alfa($this->metodo); }
      if (isset($this->id_producto)) { $this->nm_limpa_alfa($this->id_producto); }
      if (isset($this->id_pro_act)) { $this->nm_limpa_alfa($this->id_pro_act); }
      if (isset($this->centrocosto)) { $this->nm_limpa_alfa($this->centrocosto); }
      if (isset($this->estado_act)) { $this->nm_limpa_alfa($this->estado_act); }
      if (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
      if (isset($this->state)) { $this->nm_limpa_alfa($this->state); }
      if (isset($this->forence)) { $this->nm_limpa_alfa($this->forence); }
      if (isset($this->hijos)) { $this->nm_limpa_alfa($this->hijos); }
      if (isset($this->histo)) { $this->nm_limpa_alfa($this->histo); }
      if (isset($this->resp)) { $this->nm_limpa_alfa($this->resp); }
      if (isset($this->tributario)) { $this->nm_limpa_alfa($this->tributario); }
      if (isset($this->histo2)) { $this->nm_limpa_alfa($this->histo2); }
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "fina")
          { 
              $this->sc_btn_fina();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- producto
      $this->field_config['producto']               = array();
      $this->field_config['producto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['producto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['producto']['symbol_dec'] = '';
      $this->field_config['producto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['producto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor_compra
      $this->field_config['valor_compra']               = array();
      $this->field_config['valor_compra']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_compra']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_compra']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_compra']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['valor_compra']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_compra']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- f_compra
      $this->field_config['f_compra']                 = array();
      $this->field_config['f_compra']['date_format']  = $_SESSION['scriptcase']['reg_conf']['date_format'];
      $this->field_config['f_compra']['date_sep']     = $_SESSION['scriptcase']['reg_conf']['date_sep'];
      $this->field_config['f_compra']['date_display'] = "ddmmaaaa";
      $this->new_date_format('DT', 'f_compra');
      //-- proveedor
      $this->field_config['proveedor']               = array();
      $this->field_config['proveedor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['proveedor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['proveedor']['symbol_dec'] = '';
      $this->field_config['proveedor']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['proveedor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tiempo_garantia
      $this->field_config['tiempo_garantia']               = array();
      $this->field_config['tiempo_garantia']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tiempo_garantia']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tiempo_garantia']['symbol_dec'] = '';
      $this->field_config['tiempo_garantia']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tiempo_garantia']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- numero_p
      $this->field_config['numero_p']               = array();
      $this->field_config['numero_p']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['numero_p']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['numero_p']['symbol_dec'] = '';
      $this->field_config['numero_p']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['numero_p']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- empresa_p
      $this->field_config['empresa_p']               = array();
      $this->field_config['empresa_p']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['empresa_p']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['empresa_p']['symbol_dec'] = '';
      $this->field_config['empresa_p']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['empresa_p']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tiempo_poliza
      $this->field_config['tiempo_poliza']               = array();
      $this->field_config['tiempo_poliza']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tiempo_poliza']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tiempo_poliza']['symbol_dec'] = '';
      $this->field_config['tiempo_poliza']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tiempo_poliza']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor_poliza
      $this->field_config['valor_poliza']               = array();
      $this->field_config['valor_poliza']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_poliza']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_poliza']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_poliza']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['valor_poliza']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_poliza']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- depre_acu
      $this->field_config['depre_acu']               = array();
      $this->field_config['depre_acu']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['depre_acu']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['depre_acu']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['depre_acu']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['depre_acu']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['depre_acu']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valori_acu
      $this->field_config['valori_acu']               = array();
      $this->field_config['valori_acu']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valori_acu']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valori_acu']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valori_acu']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['valori_acu']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valori_acu']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- deteri_acu
      $this->field_config['deteri_acu']               = array();
      $this->field_config['deteri_acu']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['deteri_acu']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['deteri_acu']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['deteri_acu']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['deteri_acu']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['deteri_acu']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_neto
      $this->field_config['valor_neto']               = array();
      $this->field_config['valor_neto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_neto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_neto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_neto']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['valor_neto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_neto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- depre_acu_tri
      $this->field_config['depre_acu_tri']               = array();
      $this->field_config['depre_acu_tri']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['depre_acu_tri']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['depre_acu_tri']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['depre_acu_tri']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['depre_acu_tri']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['depre_acu_tri']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valori_acu_tri
      $this->field_config['valori_acu_tri']               = array();
      $this->field_config['valori_acu_tri']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valori_acu_tri']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valori_acu_tri']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valori_acu_tri']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['valori_acu_tri']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valori_acu_tri']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- deteri_acu_tri
      $this->field_config['deteri_acu_tri']               = array();
      $this->field_config['deteri_acu_tri']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['deteri_acu_tri']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['deteri_acu_tri']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['deteri_acu_tri']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['deteri_acu_tri']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['deteri_acu_tri']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- valor_neto_tri
      $this->field_config['valor_neto_tri']               = array();
      $this->field_config['valor_neto_tri']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['valor_neto_tri']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['valor_neto_tri']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['valor_neto_tri']['symbol_mon'] = $_SESSION['scriptcase']['reg_conf']['monet_simb'];
      $this->field_config['valor_neto_tri']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['valor_neto_tri']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- estado
      $this->field_config['estado']               = array();
      $this->field_config['estado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['estado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['estado']['symbol_dec'] = '';
      $this->field_config['estado']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['estado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- id
      $this->field_config['id']               = array();
      $this->field_config['id']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['id']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['id']['symbol_dec'] = '';
      $this->field_config['id']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['id']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Gera_log_access'] = false;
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
          if ('validate_tipo_de_activo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_de_activo');
          }
          if ('validate_producto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'producto');
          }
          if ('validate_id_producto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_producto');
          }
          if ('validate_id_pro_act' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_pro_act');
          }
          if ('validate_valor_compra' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_compra');
          }
          if ('validate_f_compra' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'f_compra');
          }
          if ('validate_proveedor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'proveedor');
          }
          if ('validate_centrocosto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'centrocosto');
          }
          if ('validate_estado_act' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado_act');
          }
          if ('validate_metodo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'metodo');
          }
          if ('validate_garantia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'garantia');
          }
          if ('validate_tiempo_garantia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tiempo_garantia');
          }
          if ('validate_state' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'state');
          }
          if ('validate_poliza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'poliza');
          }
          if ('validate_numero_p' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'numero_p');
          }
          if ('validate_empresa_p' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'empresa_p');
          }
          if ('validate_tiempo_poliza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tiempo_poliza');
          }
          if ('validate_valor_poliza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_poliza');
          }
          if ('validate_depre_acu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'depre_acu');
          }
          if ('validate_valori_acu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valori_acu');
          }
          if ('validate_deteri_acu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'deteri_acu');
          }
          if ('validate_valor_neto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_neto');
          }
          if ('validate_depre_acu_tri' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'depre_acu_tri');
          }
          if ('validate_valori_acu_tri' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valori_acu_tri');
          }
          if ('validate_deteri_acu_tri' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'deteri_acu_tri');
          }
          if ('validate_valor_neto_tri' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_neto_tri');
          }
          if ('validate_forence' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'forence');
          }
          if ('validate_tributario' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tributario');
          }
          if ('validate_resp' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp');
          }
          if ('validate_hijos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'hijos');
          }
          if ('validate_estado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'estado');
          }
          if ('validate_id' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id');
          }
          if ('validate_histo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'histo');
          }
          if ('validate_histo2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'histo2');
          }
          form_activo_fijo_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          if ('event_garantia_onclick' == $this->NM_ajax_opcao)
          {
              $this->garantia_onClick();
          }
          if ('event_poliza_onclick' == $this->NM_ajax_opcao)
          {
              $this->poliza_onClick();
          }
          form_activo_fijo_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_producto' == $this->NM_ajax_opcao)
          {
              $this->producto = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("producto");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND referencia_anter + \" - \" + nombre LIKE '%" . substr($this->Db->qstr($this->producto), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, \" - \",nombre) FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND concat(referencia_anter, \" - \",nombre) LIKE '%" . substr($this->Db->qstr($this->producto), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&\" - \"&nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND referencia_anter&\" - \"&nombre LIKE '%" . substr($this->Db->qstr($this->producto), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND referencia_anter||\" - \"||nombre LIKE '%" . substr($this->Db->qstr($this->producto), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND convert(char,referencia_anter) + \" - \" + nombre LIKE '%" . substr($this->Db->qstr($this->producto), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND char(referencia_anter)||\" - \"||nombre LIKE '%" . substr($this->Db->qstr($this->producto), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND referencia_anter||\" - \"||nombre LIKE '%" . substr($this->Db->qstr($this->producto), 1, -1) . "%' ORDER BY referencia_anter, nombre";
   }

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'][] = $rs->fields[0];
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
          if ('autocomp_proveedor' == $this->NM_ajax_opcao)
          {
              $this->proveedor = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE razon_social LIKE '%" . substr($this->Db->qstr($this->proveedor), 1, -1) . "%' ORDER BY razon_social";

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
          form_activo_fijo_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          $this->nm_converte_datas();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_activo_fijo_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_activo_fijo_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_activo_fijo_mob_pack_ajax_response();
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
          form_activo_fijo_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_activo_fijo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_activo_fijo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_activo_fijo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_activo_fijo_mob_pack_ajax_response();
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
   function sc_btn_fina() 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      $nm_f_saida = "form_activo_fijo_mob.php";
      nm_limpa_numero($this->producto, $this->field_config['producto']['symbol_grp']) ; 
      if (!empty($this->field_config['valor_compra']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp'], $this->field_config['valor_compra']['symbol_mon']); 
          nm_limpa_valor($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp']) ; 
      }
      nm_limpa_data($this->f_compra, $this->field_config['f_compra']['date_sep']) ; 
      nm_limpa_numero($this->proveedor, $this->field_config['proveedor']['symbol_grp']) ; 
      nm_limpa_numero($this->tiempo_garantia, $this->field_config['tiempo_garantia']['symbol_grp']) ; 
      nm_limpa_numero($this->numero_p, $this->field_config['numero_p']['symbol_grp']) ; 
      nm_limpa_numero($this->empresa_p, $this->field_config['empresa_p']['symbol_grp']) ; 
      nm_limpa_numero($this->tiempo_poliza, $this->field_config['tiempo_poliza']['symbol_grp']) ; 
      if (!empty($this->field_config['valor_poliza']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp'], $this->field_config['valor_poliza']['symbol_mon']); 
          nm_limpa_valor($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['depre_acu']['symbol_dec']))
      {
          $this->sc_remove_currency($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp'], $this->field_config['depre_acu']['symbol_mon']); 
          nm_limpa_valor($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['valori_acu']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp'], $this->field_config['valori_acu']['symbol_mon']); 
          nm_limpa_valor($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['deteri_acu']['symbol_dec']))
      {
          $this->sc_remove_currency($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp'], $this->field_config['deteri_acu']['symbol_mon']); 
          nm_limpa_valor($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['valor_neto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp'], $this->field_config['valor_neto']['symbol_mon']); 
          nm_limpa_valor($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['depre_acu_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp'], $this->field_config['depre_acu_tri']['symbol_mon']); 
          nm_limpa_valor($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['valori_acu_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp'], $this->field_config['valori_acu_tri']['symbol_mon']); 
          nm_limpa_valor($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['deteri_acu_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp'], $this->field_config['deteri_acu_tri']['symbol_mon']); 
          nm_limpa_valor($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['valor_neto_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp'], $this->field_config['valor_neto_tri']['symbol_mon']); 
          nm_limpa_valor($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp']) ; 
      }
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
      $this->nm_converte_datas();
      $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
                                                                                                          
      $nm_select = "SELECT id_sede, COALESCE((SELECT sum(cantidad) as tot FROM existencia_x_cc where articulos = $this->producto  and 
matriz = $this->sc_temp_usr_empresa and tipo_contabilidad=1 and centro_costo=id_sede),0) FROM empresa_subcentrocosto WHERE id=$this->centrocosto "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_centro = array();
     if ($this->producto != "" && $this->centrocosto != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_centro[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_centro = false;
          $this->ds_centro_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if(!empty($this->ds_centro )){
	if($this->ds_centro[0][1] > 0){
		$centro = $this->ds_centro[0][0];

		$costo =$this->buscar_costo_promedio($this->producto ,$centro,1);
		$coston =$this->buscar_costo_promedio($this->producto ,$centro,8);

	$this->insertar_kardex(61,$centro,$this->producto ,$this->id ,-1,$costo,$this->sc_temp_usr_login,$this->sc_temp_usr_empresa,1,0,$this->centrocosto );
	$this->insertar_kardex(61,$centro,$this->producto ,$this->id ,-1,$coston,$this->sc_temp_usr_login,$this->sc_temp_usr_empresa,8,0,$this->centrocosto );



		
     $nm_select ="UPDATE activo_fijo SET estado=2 where id =".$this->id ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	
	}else{
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "No hay existencia en el sistema";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_activo_fijo_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No hay existencia en el sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $this->SC_exit_fina();
    return;
}
}
	if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

	 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_activo_fijo') . "/", $this->nm_location, "","_self", '', 440, 630);
 };
}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off'; 
       $this->SC_exit_fina(); 
   }
   function SC_exit_fina() 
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
      <input type=hidden name="id" value="<?php echo $this->form_encode_input($this->id) ?>"/>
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
           case 'tipo_de_activo':
               return "Tipo De Activo";
               break;
           case 'producto':
               return "Producto";
               break;
           case 'id_producto':
               return "ID activo (Placa, Serial, Registro Mercantil, etc)";
               break;
           case 'id_pro_act':
               return "Codigo";
               break;
           case 'valor_compra':
               return "Valor Compra";
               break;
           case 'f_compra':
               return "Fecha Compra";
               break;
           case 'proveedor':
               return "Proveedor";
               break;
           case 'centrocosto':
               return "Subcentro";
               break;
           case 'estado_act':
               return "Clasificacion";
               break;
           case 'metodo':
               return "Metodo";
               break;
           case 'garantia':
               return "Garantia";
               break;
           case 'tiempo_garantia':
               return "Tiempo (Dias)";
               break;
           case 'state':
               return "Estado";
               break;
           case 'poliza':
               return "Poliza";
               break;
           case 'numero_p':
               return "Nª poliza";
               break;
           case 'empresa_p':
               return "Empresa ";
               break;
           case 'tiempo_poliza':
               return "Tiempo (Dias)";
               break;
           case 'valor_poliza':
               return "Valor Poliza";
               break;
           case 'depre_acu':
               return "Dep. Acumulada";
               break;
           case 'valori_acu':
               return "Val. Acumulada";
               break;
           case 'deteri_acu':
               return "Det. Acumulado";
               break;
           case 'valor_neto':
               return "Valor Neto";
               break;
           case 'depre_acu_tri':
               return "Dep. Acumulada";
               break;
           case 'valori_acu_tri':
               return "Val. Acumulada";
               break;
           case 'deteri_acu_tri':
               return "Det. Acumulado";
               break;
           case 'valor_neto_tri':
               return "Valor Neto";
               break;
           case 'forence':
               return "";
               break;
           case 'tributario':
               return "tributario";
               break;
           case 'resp':
               return "";
               break;
           case 'hijos':
               return "hijos";
               break;
           case 'estado':
               return "Estado";
               break;
           case 'id':
               return "Id";
               break;
           case 'histo':
               return "NIIF";
               break;
           case 'histo2':
               return "Tributario";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_activo_fijo_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_activo_fijo_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_activo_fijo_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_activo_fijo_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'tipo_de_activo' == $filtro)
        $this->ValidateField_tipo_de_activo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'producto' == $filtro)
        $this->ValidateField_producto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_producto' == $filtro)
        $this->ValidateField_id_producto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id_pro_act' == $filtro)
        $this->ValidateField_id_pro_act($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_compra' == $filtro)
        $this->ValidateField_valor_compra($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'f_compra' == $filtro)
        $this->ValidateField_f_compra($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'proveedor' == $filtro)
        $this->ValidateField_proveedor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'centrocosto' == $filtro)
        $this->ValidateField_centrocosto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado_act' == $filtro)
        $this->ValidateField_estado_act($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'metodo' == $filtro)
        $this->ValidateField_metodo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'garantia' == $filtro)
        $this->ValidateField_garantia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tiempo_garantia' == $filtro)
        $this->ValidateField_tiempo_garantia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'state' == $filtro)
        $this->ValidateField_state($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'poliza' == $filtro)
        $this->ValidateField_poliza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'numero_p' == $filtro)
        $this->ValidateField_numero_p($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'empresa_p' == $filtro)
        $this->ValidateField_empresa_p($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tiempo_poliza' == $filtro)
        $this->ValidateField_tiempo_poliza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_poliza' == $filtro)
        $this->ValidateField_valor_poliza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'depre_acu' == $filtro)
        $this->ValidateField_depre_acu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valori_acu' == $filtro)
        $this->ValidateField_valori_acu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'deteri_acu' == $filtro)
        $this->ValidateField_deteri_acu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_neto' == $filtro)
        $this->ValidateField_valor_neto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'depre_acu_tri' == $filtro)
        $this->ValidateField_depre_acu_tri($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valori_acu_tri' == $filtro)
        $this->ValidateField_valori_acu_tri($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'deteri_acu_tri' == $filtro)
        $this->ValidateField_deteri_acu_tri($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_neto_tri' == $filtro)
        $this->ValidateField_valor_neto_tri($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'forence' == $filtro)
        $this->ValidateField_forence($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tributario' == $filtro)
        $this->ValidateField_tributario($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp' == $filtro)
        $this->ValidateField_resp($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'hijos' == $filtro)
        $this->ValidateField_hijos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'estado' == $filtro)
        $this->ValidateField_estado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'id' == $filtro)
        $this->ValidateField_id($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'histo' == $filtro)
        $this->ValidateField_histo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'histo2' == $filtro)
        $this->ValidateField_histo2($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_tipo_de_activo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipo_de_activo == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['tipo_de_activo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['tipo_de_activo'] == "on")
        { 
          $Campos_Falta[] = "Tipo De Activo" ;
          if (!isset($Campos_Erros['tipo_de_activo']))
          {
              $Campos_Erros['tipo_de_activo'] = array();
          }
          $Campos_Erros['tipo_de_activo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_de_activo']) || !is_array($this->NM_ajax_info['errList']['tipo_de_activo']))
                  {
                      $this->NM_ajax_info['errList']['tipo_de_activo'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_de_activo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_tipo_de_activo

    function ValidateField_producto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->producto, $this->field_config['producto']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->producto != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->producto) > $iTestSize)  
              { 
                  $Campos_Crit .= "Producto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['producto']))
                  {
                      $Campos_Erros['producto'] = array();
                  }
                  $Campos_Erros['producto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['producto']) || !is_array($this->NM_ajax_info['errList']['producto']))
                  {
                      $this->NM_ajax_info['errList']['producto'] = array();
                  }
                  $this->NM_ajax_info['errList']['producto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->producto, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Producto; " ; 
                  if (!isset($Campos_Erros['producto']))
                  {
                      $Campos_Erros['producto'] = array();
                  }
                  $Campos_Erros['producto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['producto']) || !is_array($this->NM_ajax_info['errList']['producto']))
                  {
                      $this->NM_ajax_info['errList']['producto'] = array();
                  }
                  $this->NM_ajax_info['errList']['producto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['producto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['producto'] == "on") 
           { 
              $Campos_Falta[] = "Producto" ; 
              if (!isset($Campos_Erros['producto']))
              {
                  $Campos_Erros['producto'] = array();
              }
              $Campos_Erros['producto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['producto']) || !is_array($this->NM_ajax_info['errList']['producto']))
                  {
                      $this->NM_ajax_info['errList']['producto'] = array();
                  }
                  $this->NM_ajax_info['errList']['producto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_producto

    function ValidateField_id_producto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->id_producto) > 11) 
          { 
              $Campos_Crit .= "ID activo (Placa, Serial, Registro Mercantil, etc) " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['id_producto']))
              {
                  $Campos_Erros['id_producto'] = array();
              }
              $Campos_Erros['id_producto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['id_producto']) || !is_array($this->NM_ajax_info['errList']['id_producto']))
              {
                  $this->NM_ajax_info['errList']['id_producto'] = array();
              }
              $this->NM_ajax_info['errList']['id_producto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_id_producto

    function ValidateField_id_pro_act(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      $this->id_pro_act = sc_strtoupper($this->id_pro_act); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['id_pro_act']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['id_pro_act'] == "on")) 
      { 
          if ($this->id_pro_act == "")  
          { 
              $Campos_Falta[] =  "Codigo" ; 
              if (!isset($Campos_Erros['id_pro_act']))
              {
                  $Campos_Erros['id_pro_act'] = array();
              }
              $Campos_Erros['id_pro_act'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['id_pro_act']) || !is_array($this->NM_ajax_info['errList']['id_pro_act']))
                  {
                      $this->NM_ajax_info['errList']['id_pro_act'] = array();
                  }
                  $this->NM_ajax_info['errList']['id_pro_act'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->id_pro_act) > 20) 
          { 
              $Campos_Crit .= "Codigo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['id_pro_act']))
              {
                  $Campos_Erros['id_pro_act'] = array();
              }
              $Campos_Erros['id_pro_act'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['id_pro_act']) || !is_array($this->NM_ajax_info['errList']['id_pro_act']))
              {
                  $this->NM_ajax_info['errList']['id_pro_act'] = array();
              }
              $this->NM_ajax_info['errList']['id_pro_act'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_id_pro_act

    function ValidateField_valor_compra(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if (!empty($this->field_config['valor_compra']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp'], $this->field_config['valor_compra']['symbol_mon']); 
          nm_limpa_valor($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp']) ; 
          if ('.' == substr($this->valor_compra, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_compra, 1)))
              {
                  $this->valor_compra = '';
              }
              else
              {
                  $this->valor_compra = '0' . $this->valor_compra;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_compra != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valor_compra) > $iTestSize)  
              { 
                  $Campos_Crit .= "Valor Compra: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_compra']))
                  {
                      $Campos_Erros['valor_compra'] = array();
                  }
                  $Campos_Erros['valor_compra'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_compra']) || !is_array($this->NM_ajax_info['errList']['valor_compra']))
                  {
                      $this->NM_ajax_info['errList']['valor_compra'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_compra'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_compra, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Valor Compra; " ; 
                  if (!isset($Campos_Erros['valor_compra']))
                  {
                      $Campos_Erros['valor_compra'] = array();
                  }
                  $Campos_Erros['valor_compra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_compra']) || !is_array($this->NM_ajax_info['errList']['valor_compra']))
                  {
                      $this->NM_ajax_info['errList']['valor_compra'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_compra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['valor_compra']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['valor_compra'] == "on") 
           { 
              $Campos_Falta[] = "Valor Compra" ; 
              if (!isset($Campos_Erros['valor_compra']))
              {
                  $Campos_Erros['valor_compra'] = array();
              }
              $Campos_Erros['valor_compra'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['valor_compra']) || !is_array($this->NM_ajax_info['errList']['valor_compra']))
                  {
                      $this->NM_ajax_info['errList']['valor_compra'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_compra'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_valor_compra

    function ValidateField_f_compra(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_data($this->f_compra, $this->field_config['f_compra']['date_sep']) ; 
      $trab_dt_min = ""; 
      $trab_dt_max = ""; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $guarda_datahora = $this->field_config['f_compra']['date_format']; 
          if (false !== strpos($guarda_datahora, ';')) $this->field_config['f_compra']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
          $Format_Data = $this->field_config['f_compra']['date_format']; 
          nm_limpa_data($Format_Data, $this->field_config['f_compra']['date_sep']) ; 
          if (trim($this->f_compra) != "")  
          { 
              if ($teste_validade->Data($this->f_compra, $Format_Data, $trab_dt_min, $trab_dt_max) == false)  
              { 
                  $Campos_Crit .= "Fecha Compra; " ; 
                  if (!isset($Campos_Erros['f_compra']))
                  {
                      $Campos_Erros['f_compra'] = array();
                  }
                  $Campos_Erros['f_compra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['f_compra']) || !is_array($this->NM_ajax_info['errList']['f_compra']))
                  {
                      $this->NM_ajax_info['errList']['f_compra'] = array();
                  }
                  $this->NM_ajax_info['errList']['f_compra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['f_compra']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['f_compra'] == "on") 
           { 
              $Campos_Falta[] = "Fecha Compra" ; 
              if (!isset($Campos_Erros['f_compra']))
              {
                  $Campos_Erros['f_compra'] = array();
              }
              $Campos_Erros['f_compra'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['f_compra']) || !is_array($this->NM_ajax_info['errList']['f_compra']))
                  {
                      $this->NM_ajax_info['errList']['f_compra'] = array();
                  }
                  $this->NM_ajax_info['errList']['f_compra'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
          $this->field_config['f_compra']['date_format'] = $guarda_datahora; 
       } 
    } // ValidateField_f_compra

    function ValidateField_proveedor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->proveedor == "")  
      { 
          $this->proveedor = 0;
          $this->sc_force_zero[] = 'proveedor';
      } 
      nm_limpa_numero($this->proveedor, $this->field_config['proveedor']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->proveedor != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->proveedor) > $iTestSize)  
              { 
                  $Campos_Crit .= "Proveedor: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['proveedor']))
                  {
                      $Campos_Erros['proveedor'] = array();
                  }
                  $Campos_Erros['proveedor'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['proveedor']) || !is_array($this->NM_ajax_info['errList']['proveedor']))
                  {
                      $this->NM_ajax_info['errList']['proveedor'] = array();
                  }
                  $this->NM_ajax_info['errList']['proveedor'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->proveedor, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Proveedor; " ; 
                  if (!isset($Campos_Erros['proveedor']))
                  {
                      $Campos_Erros['proveedor'] = array();
                  }
                  $Campos_Erros['proveedor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['proveedor']) || !is_array($this->NM_ajax_info['errList']['proveedor']))
                  {
                      $this->NM_ajax_info['errList']['proveedor'] = array();
                  }
                  $this->NM_ajax_info['errList']['proveedor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_proveedor

    function ValidateField_centrocosto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->centrocosto == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['centrocosto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['centrocosto'] == "on"))
      {
          $Campos_Falta[] = "Subcentro" ; 
          if (!isset($Campos_Erros['centrocosto']))
          {
              $Campos_Erros['centrocosto'] = array();
          }
          $Campos_Erros['centrocosto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['centrocosto']) || !is_array($this->NM_ajax_info['errList']['centrocosto']))
          {
              $this->NM_ajax_info['errList']['centrocosto'] = array();
          }
          $this->NM_ajax_info['errList']['centrocosto'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->centrocosto) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']) && !in_array($this->centrocosto, $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['centrocosto']))
              {
                  $Campos_Erros['centrocosto'] = array();
              }
              $Campos_Erros['centrocosto'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['centrocosto']) || !is_array($this->NM_ajax_info['errList']['centrocosto']))
              {
                  $this->NM_ajax_info['errList']['centrocosto'] = array();
              }
              $this->NM_ajax_info['errList']['centrocosto'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_centrocosto

    function ValidateField_estado_act(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->estado_act == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['estado_act']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['estado_act'] == "on")
        { 
          $Campos_Falta[] = "Clasificacion" ;
          if (!isset($Campos_Erros['estado_act']))
          {
              $Campos_Erros['estado_act'] = array();
          }
          $Campos_Erros['estado_act'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['estado_act']) || !is_array($this->NM_ajax_info['errList']['estado_act']))
                  {
                      $this->NM_ajax_info['errList']['estado_act'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado_act'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_estado_act

    function ValidateField_metodo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->metodo == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['metodo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['metodo'] == "on")
        { 
          $Campos_Falta[] = "Metodo" ;
          if (!isset($Campos_Erros['metodo']))
          {
              $Campos_Erros['metodo'] = array();
          }
          $Campos_Erros['metodo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['metodo']) || !is_array($this->NM_ajax_info['errList']['metodo']))
                  {
                      $this->NM_ajax_info['errList']['metodo'] = array();
                  }
                  $this->NM_ajax_info['errList']['metodo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_metodo

    function ValidateField_garantia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->garantia == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['garantia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['garantia'] == "on")
        { 
          $Campos_Falta[] = "Garantia" ; 
          if (!isset($Campos_Erros['garantia']))
          {
              $Campos_Erros['garantia'] = array();
          }
          $Campos_Erros['garantia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['garantia']) || !is_array($this->NM_ajax_info['errList']['garantia']))
                  {
                      $this->NM_ajax_info['errList']['garantia'] = array();
                  }
                  $this->NM_ajax_info['errList']['garantia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->garantia != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_garantia']) && !in_array($this->garantia, $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_garantia']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['garantia']))
              {
                  $Campos_Erros['garantia'] = array();
              }
              $Campos_Erros['garantia'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['garantia']) || !is_array($this->NM_ajax_info['errList']['garantia']))
              {
                  $this->NM_ajax_info['errList']['garantia'] = array();
              }
              $this->NM_ajax_info['errList']['garantia'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_garantia

    function ValidateField_tiempo_garantia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tiempo_garantia == "")  
      { 
          $this->tiempo_garantia = 0;
          $this->sc_force_zero[] = 'tiempo_garantia';
      } 
      nm_limpa_numero($this->tiempo_garantia, $this->field_config['tiempo_garantia']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tiempo_garantia != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->tiempo_garantia) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tiempo (Dias): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tiempo_garantia']))
                  {
                      $Campos_Erros['tiempo_garantia'] = array();
                  }
                  $Campos_Erros['tiempo_garantia'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tiempo_garantia']) || !is_array($this->NM_ajax_info['errList']['tiempo_garantia']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_garantia'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_garantia'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tiempo_garantia, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Tiempo (Dias); " ; 
                  if (!isset($Campos_Erros['tiempo_garantia']))
                  {
                      $Campos_Erros['tiempo_garantia'] = array();
                  }
                  $Campos_Erros['tiempo_garantia'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tiempo_garantia']) || !is_array($this->NM_ajax_info['errList']['tiempo_garantia']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_garantia'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_garantia'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tiempo_garantia

    function ValidateField_state(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->state == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['state']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['state'] == "on")
        { 
          $Campos_Falta[] = "Estado" ;
          if (!isset($Campos_Erros['state']))
          {
              $Campos_Erros['state'] = array();
          }
          $Campos_Erros['state'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['state']) || !is_array($this->NM_ajax_info['errList']['state']))
                  {
                      $this->NM_ajax_info['errList']['state'] = array();
                  }
                  $this->NM_ajax_info['errList']['state'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_state

    function ValidateField_poliza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->poliza == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['poliza']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['php_cmp_required']['poliza'] == "on")
        { 
          $Campos_Falta[] = "Poliza" ; 
          if (!isset($Campos_Erros['poliza']))
          {
              $Campos_Erros['poliza'] = array();
          }
          $Campos_Erros['poliza'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['poliza']) || !is_array($this->NM_ajax_info['errList']['poliza']))
                  {
                      $this->NM_ajax_info['errList']['poliza'] = array();
                  }
                  $this->NM_ajax_info['errList']['poliza'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->poliza != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_poliza']) && !in_array($this->poliza, $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_poliza']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['poliza']))
              {
                  $Campos_Erros['poliza'] = array();
              }
              $Campos_Erros['poliza'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['poliza']) || !is_array($this->NM_ajax_info['errList']['poliza']))
              {
                  $this->NM_ajax_info['errList']['poliza'] = array();
              }
              $this->NM_ajax_info['errList']['poliza'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_poliza

    function ValidateField_numero_p(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->numero_p == "")  
      { 
          $this->numero_p = 0;
          $this->sc_force_zero[] = 'numero_p';
      } 
      nm_limpa_numero($this->numero_p, $this->field_config['numero_p']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->numero_p != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->numero_p) > $iTestSize)  
              { 
                  $Campos_Crit .= "Nª poliza: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['numero_p']))
                  {
                      $Campos_Erros['numero_p'] = array();
                  }
                  $Campos_Erros['numero_p'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['numero_p']) || !is_array($this->NM_ajax_info['errList']['numero_p']))
                  {
                      $this->NM_ajax_info['errList']['numero_p'] = array();
                  }
                  $this->NM_ajax_info['errList']['numero_p'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->numero_p, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Nª poliza; " ; 
                  if (!isset($Campos_Erros['numero_p']))
                  {
                      $Campos_Erros['numero_p'] = array();
                  }
                  $Campos_Erros['numero_p'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['numero_p']) || !is_array($this->NM_ajax_info['errList']['numero_p']))
                  {
                      $this->NM_ajax_info['errList']['numero_p'] = array();
                  }
                  $this->NM_ajax_info['errList']['numero_p'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_numero_p

    function ValidateField_empresa_p(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->empresa_p == "")  
      { 
          $this->empresa_p = 0;
          $this->sc_force_zero[] = 'empresa_p';
      } 
      nm_limpa_numero($this->empresa_p, $this->field_config['empresa_p']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->empresa_p != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->empresa_p) > $iTestSize)  
              { 
                  $Campos_Crit .= "Empresa : " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['empresa_p']))
                  {
                      $Campos_Erros['empresa_p'] = array();
                  }
                  $Campos_Erros['empresa_p'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['empresa_p']) || !is_array($this->NM_ajax_info['errList']['empresa_p']))
                  {
                      $this->NM_ajax_info['errList']['empresa_p'] = array();
                  }
                  $this->NM_ajax_info['errList']['empresa_p'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->empresa_p, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Empresa ; " ; 
                  if (!isset($Campos_Erros['empresa_p']))
                  {
                      $Campos_Erros['empresa_p'] = array();
                  }
                  $Campos_Erros['empresa_p'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['empresa_p']) || !is_array($this->NM_ajax_info['errList']['empresa_p']))
                  {
                      $this->NM_ajax_info['errList']['empresa_p'] = array();
                  }
                  $this->NM_ajax_info['errList']['empresa_p'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_empresa_p

    function ValidateField_tiempo_poliza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tiempo_poliza == "")  
      { 
          $this->tiempo_poliza = 0;
          $this->sc_force_zero[] = 'tiempo_poliza';
      } 
      nm_limpa_numero($this->tiempo_poliza, $this->field_config['tiempo_poliza']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tiempo_poliza != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->tiempo_poliza) > $iTestSize)  
              { 
                  $Campos_Crit .= "Tiempo (Dias): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tiempo_poliza']))
                  {
                      $Campos_Erros['tiempo_poliza'] = array();
                  }
                  $Campos_Erros['tiempo_poliza'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tiempo_poliza']) || !is_array($this->NM_ajax_info['errList']['tiempo_poliza']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_poliza'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_poliza'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tiempo_poliza, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Tiempo (Dias); " ; 
                  if (!isset($Campos_Erros['tiempo_poliza']))
                  {
                      $Campos_Erros['tiempo_poliza'] = array();
                  }
                  $Campos_Erros['tiempo_poliza'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tiempo_poliza']) || !is_array($this->NM_ajax_info['errList']['tiempo_poliza']))
                  {
                      $this->NM_ajax_info['errList']['tiempo_poliza'] = array();
                  }
                  $this->NM_ajax_info['errList']['tiempo_poliza'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_tiempo_poliza

    function ValidateField_valor_poliza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->valor_poliza == "")  
      { 
          $this->valor_poliza = 0;
          $this->sc_force_zero[] = 'valor_poliza';
      } 
      if (!empty($this->field_config['valor_poliza']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp'], $this->field_config['valor_poliza']['symbol_mon']); 
          nm_limpa_valor($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp']) ; 
          if ('.' == substr($this->valor_poliza, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_poliza, 1)))
              {
                  $this->valor_poliza = '';
              }
              else
              {
                  $this->valor_poliza = '0' . $this->valor_poliza;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_poliza != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valor_poliza) > $iTestSize)  
              { 
                  $Campos_Crit .= "Valor Poliza: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_poliza']))
                  {
                      $Campos_Erros['valor_poliza'] = array();
                  }
                  $Campos_Erros['valor_poliza'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_poliza']) || !is_array($this->NM_ajax_info['errList']['valor_poliza']))
                  {
                      $this->NM_ajax_info['errList']['valor_poliza'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_poliza'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_poliza, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Valor Poliza; " ; 
                  if (!isset($Campos_Erros['valor_poliza']))
                  {
                      $Campos_Erros['valor_poliza'] = array();
                  }
                  $Campos_Erros['valor_poliza'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_poliza']) || !is_array($this->NM_ajax_info['errList']['valor_poliza']))
                  {
                      $this->NM_ajax_info['errList']['valor_poliza'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_poliza'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_valor_poliza

    function ValidateField_depre_acu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->depre_acu == "")  
      { 
          $this->depre_acu = 0;
          $this->sc_force_zero[] = 'depre_acu';
      } 
      if (!empty($this->field_config['depre_acu']['symbol_dec']))
      {
          $this->sc_remove_currency($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp'], $this->field_config['depre_acu']['symbol_mon']); 
          nm_limpa_valor($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp']) ; 
          if ('.' == substr($this->depre_acu, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->depre_acu, 1)))
              {
                  $this->depre_acu = '';
              }
              else
              {
                  $this->depre_acu = '0' . $this->depre_acu;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->depre_acu != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->depre_acu) > $iTestSize)  
              { 
                  $Campos_Crit .= "Dep. Acumulada: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['depre_acu']))
                  {
                      $Campos_Erros['depre_acu'] = array();
                  }
                  $Campos_Erros['depre_acu'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['depre_acu']) || !is_array($this->NM_ajax_info['errList']['depre_acu']))
                  {
                      $this->NM_ajax_info['errList']['depre_acu'] = array();
                  }
                  $this->NM_ajax_info['errList']['depre_acu'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->depre_acu, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Dep. Acumulada; " ; 
                  if (!isset($Campos_Erros['depre_acu']))
                  {
                      $Campos_Erros['depre_acu'] = array();
                  }
                  $Campos_Erros['depre_acu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['depre_acu']) || !is_array($this->NM_ajax_info['errList']['depre_acu']))
                  {
                      $this->NM_ajax_info['errList']['depre_acu'] = array();
                  }
                  $this->NM_ajax_info['errList']['depre_acu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_depre_acu

    function ValidateField_valori_acu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->valori_acu == "")  
      { 
          $this->valori_acu = 0;
          $this->sc_force_zero[] = 'valori_acu';
      } 
      if (!empty($this->field_config['valori_acu']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp'], $this->field_config['valori_acu']['symbol_mon']); 
          nm_limpa_valor($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp']) ; 
          if ('.' == substr($this->valori_acu, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valori_acu, 1)))
              {
                  $this->valori_acu = '';
              }
              else
              {
                  $this->valori_acu = '0' . $this->valori_acu;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valori_acu != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valori_acu) > $iTestSize)  
              { 
                  $Campos_Crit .= "Val. Acumulada: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valori_acu']))
                  {
                      $Campos_Erros['valori_acu'] = array();
                  }
                  $Campos_Erros['valori_acu'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valori_acu']) || !is_array($this->NM_ajax_info['errList']['valori_acu']))
                  {
                      $this->NM_ajax_info['errList']['valori_acu'] = array();
                  }
                  $this->NM_ajax_info['errList']['valori_acu'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valori_acu, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Val. Acumulada; " ; 
                  if (!isset($Campos_Erros['valori_acu']))
                  {
                      $Campos_Erros['valori_acu'] = array();
                  }
                  $Campos_Erros['valori_acu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valori_acu']) || !is_array($this->NM_ajax_info['errList']['valori_acu']))
                  {
                      $this->NM_ajax_info['errList']['valori_acu'] = array();
                  }
                  $this->NM_ajax_info['errList']['valori_acu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_valori_acu

    function ValidateField_deteri_acu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->deteri_acu == "")  
      { 
          $this->deteri_acu = 0;
          $this->sc_force_zero[] = 'deteri_acu';
      } 
      if (!empty($this->field_config['deteri_acu']['symbol_dec']))
      {
          $this->sc_remove_currency($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp'], $this->field_config['deteri_acu']['symbol_mon']); 
          nm_limpa_valor($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp']) ; 
          if ('.' == substr($this->deteri_acu, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->deteri_acu, 1)))
              {
                  $this->deteri_acu = '';
              }
              else
              {
                  $this->deteri_acu = '0' . $this->deteri_acu;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->deteri_acu != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->deteri_acu) > $iTestSize)  
              { 
                  $Campos_Crit .= "Det. Acumulado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['deteri_acu']))
                  {
                      $Campos_Erros['deteri_acu'] = array();
                  }
                  $Campos_Erros['deteri_acu'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['deteri_acu']) || !is_array($this->NM_ajax_info['errList']['deteri_acu']))
                  {
                      $this->NM_ajax_info['errList']['deteri_acu'] = array();
                  }
                  $this->NM_ajax_info['errList']['deteri_acu'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->deteri_acu, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Det. Acumulado; " ; 
                  if (!isset($Campos_Erros['deteri_acu']))
                  {
                      $Campos_Erros['deteri_acu'] = array();
                  }
                  $Campos_Erros['deteri_acu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['deteri_acu']) || !is_array($this->NM_ajax_info['errList']['deteri_acu']))
                  {
                      $this->NM_ajax_info['errList']['deteri_acu'] = array();
                  }
                  $this->NM_ajax_info['errList']['deteri_acu'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_deteri_acu

    function ValidateField_valor_neto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->valor_neto == "")  
      { 
          $this->valor_neto = 0;
          $this->sc_force_zero[] = 'valor_neto';
      } 
      if (!empty($this->field_config['valor_neto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp'], $this->field_config['valor_neto']['symbol_mon']); 
          nm_limpa_valor($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp']) ; 
          if ('.' == substr($this->valor_neto, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_neto, 1)))
              {
                  $this->valor_neto = '';
              }
              else
              {
                  $this->valor_neto = '0' . $this->valor_neto;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_neto != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valor_neto) > $iTestSize)  
              { 
                  $Campos_Crit .= "Valor Neto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_neto']))
                  {
                      $Campos_Erros['valor_neto'] = array();
                  }
                  $Campos_Erros['valor_neto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_neto']) || !is_array($this->NM_ajax_info['errList']['valor_neto']))
                  {
                      $this->NM_ajax_info['errList']['valor_neto'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_neto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_neto, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Valor Neto; " ; 
                  if (!isset($Campos_Erros['valor_neto']))
                  {
                      $Campos_Erros['valor_neto'] = array();
                  }
                  $Campos_Erros['valor_neto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_neto']) || !is_array($this->NM_ajax_info['errList']['valor_neto']))
                  {
                      $this->NM_ajax_info['errList']['valor_neto'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_neto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_valor_neto

    function ValidateField_depre_acu_tri(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->depre_acu_tri == "")  
      { 
          $this->depre_acu_tri = 0;
          $this->sc_force_zero[] = 'depre_acu_tri';
      } 
      if (!empty($this->field_config['depre_acu_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp'], $this->field_config['depre_acu_tri']['symbol_mon']); 
          nm_limpa_valor($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp']) ; 
          if ('.' == substr($this->depre_acu_tri, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->depre_acu_tri, 1)))
              {
                  $this->depre_acu_tri = '';
              }
              else
              {
                  $this->depre_acu_tri = '0' . $this->depre_acu_tri;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->depre_acu_tri != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->depre_acu_tri) > $iTestSize)  
              { 
                  $Campos_Crit .= "Dep. Acumulada: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['depre_acu_tri']))
                  {
                      $Campos_Erros['depre_acu_tri'] = array();
                  }
                  $Campos_Erros['depre_acu_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['depre_acu_tri']) || !is_array($this->NM_ajax_info['errList']['depre_acu_tri']))
                  {
                      $this->NM_ajax_info['errList']['depre_acu_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['depre_acu_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->depre_acu_tri, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Dep. Acumulada; " ; 
                  if (!isset($Campos_Erros['depre_acu_tri']))
                  {
                      $Campos_Erros['depre_acu_tri'] = array();
                  }
                  $Campos_Erros['depre_acu_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['depre_acu_tri']) || !is_array($this->NM_ajax_info['errList']['depre_acu_tri']))
                  {
                      $this->NM_ajax_info['errList']['depre_acu_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['depre_acu_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_depre_acu_tri

    function ValidateField_valori_acu_tri(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->valori_acu_tri == "")  
      { 
          $this->valori_acu_tri = 0;
          $this->sc_force_zero[] = 'valori_acu_tri';
      } 
      if (!empty($this->field_config['valori_acu_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp'], $this->field_config['valori_acu_tri']['symbol_mon']); 
          nm_limpa_valor($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp']) ; 
          if ('.' == substr($this->valori_acu_tri, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valori_acu_tri, 1)))
              {
                  $this->valori_acu_tri = '';
              }
              else
              {
                  $this->valori_acu_tri = '0' . $this->valori_acu_tri;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valori_acu_tri != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valori_acu_tri) > $iTestSize)  
              { 
                  $Campos_Crit .= "Val. Acumulada: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valori_acu_tri']))
                  {
                      $Campos_Erros['valori_acu_tri'] = array();
                  }
                  $Campos_Erros['valori_acu_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valori_acu_tri']) || !is_array($this->NM_ajax_info['errList']['valori_acu_tri']))
                  {
                      $this->NM_ajax_info['errList']['valori_acu_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['valori_acu_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valori_acu_tri, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Val. Acumulada; " ; 
                  if (!isset($Campos_Erros['valori_acu_tri']))
                  {
                      $Campos_Erros['valori_acu_tri'] = array();
                  }
                  $Campos_Erros['valori_acu_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valori_acu_tri']) || !is_array($this->NM_ajax_info['errList']['valori_acu_tri']))
                  {
                      $this->NM_ajax_info['errList']['valori_acu_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['valori_acu_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_valori_acu_tri

    function ValidateField_deteri_acu_tri(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->deteri_acu_tri == "")  
      { 
          $this->deteri_acu_tri = 0;
          $this->sc_force_zero[] = 'deteri_acu_tri';
      } 
      if (!empty($this->field_config['deteri_acu_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp'], $this->field_config['deteri_acu_tri']['symbol_mon']); 
          nm_limpa_valor($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp']) ; 
          if ('.' == substr($this->deteri_acu_tri, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->deteri_acu_tri, 1)))
              {
                  $this->deteri_acu_tri = '';
              }
              else
              {
                  $this->deteri_acu_tri = '0' . $this->deteri_acu_tri;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->deteri_acu_tri != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->deteri_acu_tri) > $iTestSize)  
              { 
                  $Campos_Crit .= "Det. Acumulado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['deteri_acu_tri']))
                  {
                      $Campos_Erros['deteri_acu_tri'] = array();
                  }
                  $Campos_Erros['deteri_acu_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['deteri_acu_tri']) || !is_array($this->NM_ajax_info['errList']['deteri_acu_tri']))
                  {
                      $this->NM_ajax_info['errList']['deteri_acu_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['deteri_acu_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->deteri_acu_tri, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Det. Acumulado; " ; 
                  if (!isset($Campos_Erros['deteri_acu_tri']))
                  {
                      $Campos_Erros['deteri_acu_tri'] = array();
                  }
                  $Campos_Erros['deteri_acu_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['deteri_acu_tri']) || !is_array($this->NM_ajax_info['errList']['deteri_acu_tri']))
                  {
                      $this->NM_ajax_info['errList']['deteri_acu_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['deteri_acu_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_deteri_acu_tri

    function ValidateField_valor_neto_tri(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->valor_neto_tri == "")  
      { 
          $this->valor_neto_tri = 0;
          $this->sc_force_zero[] = 'valor_neto_tri';
      } 
      if (!empty($this->field_config['valor_neto_tri']['symbol_dec']))
      {
          $this->sc_remove_currency($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp'], $this->field_config['valor_neto_tri']['symbol_mon']); 
          nm_limpa_valor($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp']) ; 
          if ('.' == substr($this->valor_neto_tri, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->valor_neto_tri, 1)))
              {
                  $this->valor_neto_tri = '';
              }
              else
              {
                  $this->valor_neto_tri = '0' . $this->valor_neto_tri;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_neto_tri != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->valor_neto_tri) > $iTestSize)  
              { 
                  $Campos_Crit .= "Valor Neto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_neto_tri']))
                  {
                      $Campos_Erros['valor_neto_tri'] = array();
                  }
                  $Campos_Erros['valor_neto_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_neto_tri']) || !is_array($this->NM_ajax_info['errList']['valor_neto_tri']))
                  {
                      $this->NM_ajax_info['errList']['valor_neto_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_neto_tri'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_neto_tri, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "Valor Neto; " ; 
                  if (!isset($Campos_Erros['valor_neto_tri']))
                  {
                      $Campos_Erros['valor_neto_tri'] = array();
                  }
                  $Campos_Erros['valor_neto_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_neto_tri']) || !is_array($this->NM_ajax_info['errList']['valor_neto_tri']))
                  {
                      $this->NM_ajax_info['errList']['valor_neto_tri'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_neto_tri'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_valor_neto_tri

    function ValidateField_forence(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->forence) != "")  
          { 
          } 
      } 
    } // ValidateField_forence

    function ValidateField_tributario(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->tributario) != "")  
          { 
          } 
      } 
    } // ValidateField_tributario

    function ValidateField_resp(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->resp) != "")  
          { 
          } 
      } 
    } // ValidateField_resp

    function ValidateField_hijos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->hijos) != "")  
          { 
          } 
      } 
    } // ValidateField_hijos

    function ValidateField_estado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->estado != '')  
          { 
              $iTestSize = 3;
              if (strlen($this->estado) > $iTestSize)  
              { 
                  $Campos_Crit .= "Estado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['estado']))
                  {
                      $Campos_Erros['estado'] = array();
                  }
                  $Campos_Erros['estado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['estado']) || !is_array($this->NM_ajax_info['errList']['estado']))
                  {
                      $this->NM_ajax_info['errList']['estado'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->estado, 3, 0, -0, 999, "N") == false)  
              { 
                  $Campos_Crit .= "Estado; " ; 
                  if (!isset($Campos_Erros['estado']))
                  {
                      $Campos_Erros['estado'] = array();
                  }
                  $Campos_Erros['estado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['estado']) || !is_array($this->NM_ajax_info['errList']['estado']))
                  {
                      $this->NM_ajax_info['errList']['estado'] = array();
                  }
                  $this->NM_ajax_info['errList']['estado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_estado

    function ValidateField_id(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->id == "")  
      { 
          $this->id = 0;
      } 
      nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->id != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->id) > $iTestSize)  
              { 
                  $Campos_Crit .= "Id: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['id']))
                  {
                      $Campos_Erros['id'] = array();
                  }
                  $Campos_Erros['id'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['id']) || !is_array($this->NM_ajax_info['errList']['id']))
                  {
                      $this->NM_ajax_info['errList']['id'] = array();
                  }
                  $this->NM_ajax_info['errList']['id'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->id, 11, 0, 0, 0, "N") == false)  
              { 
                  $Campos_Crit .= "Id; " ; 
                  if (!isset($Campos_Erros['id']))
                  {
                      $Campos_Erros['id'] = array();
                  }
                  $Campos_Erros['id'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['id']) || !is_array($this->NM_ajax_info['errList']['id']))
                  {
                      $this->NM_ajax_info['errList']['id'] = array();
                  }
                  $this->NM_ajax_info['errList']['id'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
    } // ValidateField_id

    function ValidateField_histo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->histo) != "")  
          { 
          } 
      } 
    } // ValidateField_histo

    function ValidateField_histo2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->histo2) != "")  
          { 
          } 
      } 
    } // ValidateField_histo2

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
    $this->nmgp_dados_form['tipo_de_activo'] = $this->tipo_de_activo;
    $this->nmgp_dados_form['producto'] = $this->producto;
    $this->nmgp_dados_form['id_producto'] = $this->id_producto;
    $this->nmgp_dados_form['id_pro_act'] = $this->id_pro_act;
    $this->nmgp_dados_form['valor_compra'] = $this->valor_compra;
    $this->nmgp_dados_form['f_compra'] = (strlen(trim($this->f_compra)) > 19) ? str_replace(".", ":", $this->f_compra) : trim($this->f_compra);
    $this->nmgp_dados_form['proveedor'] = $this->proveedor;
    $this->nmgp_dados_form['centrocosto'] = $this->centrocosto;
    $this->nmgp_dados_form['estado_act'] = $this->estado_act;
    $this->nmgp_dados_form['metodo'] = $this->metodo;
    $this->nmgp_dados_form['garantia'] = $this->garantia;
    $this->nmgp_dados_form['tiempo_garantia'] = $this->tiempo_garantia;
    $this->nmgp_dados_form['state'] = $this->state;
    $this->nmgp_dados_form['poliza'] = $this->poliza;
    $this->nmgp_dados_form['numero_p'] = $this->numero_p;
    $this->nmgp_dados_form['empresa_p'] = $this->empresa_p;
    $this->nmgp_dados_form['tiempo_poliza'] = $this->tiempo_poliza;
    $this->nmgp_dados_form['valor_poliza'] = $this->valor_poliza;
    $this->nmgp_dados_form['depre_acu'] = $this->depre_acu;
    $this->nmgp_dados_form['valori_acu'] = $this->valori_acu;
    $this->nmgp_dados_form['deteri_acu'] = $this->deteri_acu;
    $this->nmgp_dados_form['valor_neto'] = $this->valor_neto;
    $this->nmgp_dados_form['depre_acu_tri'] = $this->depre_acu_tri;
    $this->nmgp_dados_form['valori_acu_tri'] = $this->valori_acu_tri;
    $this->nmgp_dados_form['deteri_acu_tri'] = $this->deteri_acu_tri;
    $this->nmgp_dados_form['valor_neto_tri'] = $this->valor_neto_tri;
    $this->nmgp_dados_form['forence'] = $this->forence;
    $this->nmgp_dados_form['tributario'] = $this->tributario;
    $this->nmgp_dados_form['resp'] = $this->resp;
    $this->nmgp_dados_form['hijos'] = $this->hijos;
    $this->nmgp_dados_form['estado'] = $this->estado;
    $this->nmgp_dados_form['id'] = $this->id;
    $this->nmgp_dados_form['histo'] = $this->histo;
    $this->nmgp_dados_form['histo2'] = $this->histo2;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->producto, $this->field_config['producto']['symbol_grp']) ; 
      if (!empty($this->field_config['valor_compra']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp'], $this->field_config['valor_compra']['symbol_mon']);
         nm_limpa_valor($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp']);
      }
      nm_limpa_data($this->f_compra, $this->field_config['f_compra']['date_sep']) ; 
      nm_limpa_numero($this->proveedor, $this->field_config['proveedor']['symbol_grp']) ; 
      nm_limpa_numero($this->tiempo_garantia, $this->field_config['tiempo_garantia']['symbol_grp']) ; 
      nm_limpa_numero($this->numero_p, $this->field_config['numero_p']['symbol_grp']) ; 
      nm_limpa_numero($this->empresa_p, $this->field_config['empresa_p']['symbol_grp']) ; 
      nm_limpa_numero($this->tiempo_poliza, $this->field_config['tiempo_poliza']['symbol_grp']) ; 
      if (!empty($this->field_config['valor_poliza']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp'], $this->field_config['valor_poliza']['symbol_mon']);
         nm_limpa_valor($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp']);
      }
      if (!empty($this->field_config['depre_acu']['symbol_dec']))
      {
         $this->sc_remove_currency($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp'], $this->field_config['depre_acu']['symbol_mon']);
         nm_limpa_valor($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp']);
      }
      if (!empty($this->field_config['valori_acu']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp'], $this->field_config['valori_acu']['symbol_mon']);
         nm_limpa_valor($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp']);
      }
      if (!empty($this->field_config['deteri_acu']['symbol_dec']))
      {
         $this->sc_remove_currency($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp'], $this->field_config['deteri_acu']['symbol_mon']);
         nm_limpa_valor($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp']);
      }
      if (!empty($this->field_config['valor_neto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp'], $this->field_config['valor_neto']['symbol_mon']);
         nm_limpa_valor($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp']);
      }
      if (!empty($this->field_config['depre_acu_tri']['symbol_dec']))
      {
         $this->sc_remove_currency($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp'], $this->field_config['depre_acu_tri']['symbol_mon']);
         nm_limpa_valor($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp']);
      }
      if (!empty($this->field_config['valori_acu_tri']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp'], $this->field_config['valori_acu_tri']['symbol_mon']);
         nm_limpa_valor($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp']);
      }
      if (!empty($this->field_config['deteri_acu_tri']['symbol_dec']))
      {
         $this->sc_remove_currency($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp'], $this->field_config['deteri_acu_tri']['symbol_mon']);
         nm_limpa_valor($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp']);
      }
      if (!empty($this->field_config['valor_neto_tri']['symbol_dec']))
      {
         $this->sc_remove_currency($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp'], $this->field_config['valor_neto_tri']['symbol_mon']);
         nm_limpa_valor($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp']);
      }
      nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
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
      if ($Nome_Campo == "producto")
      {
          nm_limpa_numero($this->producto, $this->field_config['producto']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor_compra")
      {
          if (!empty($this->field_config['valor_compra']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp'], $this->field_config['valor_compra']['symbol_mon']);
             nm_limpa_valor($this->valor_compra, $this->field_config['valor_compra']['symbol_dec'], $this->field_config['valor_compra']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "proveedor")
      {
          nm_limpa_numero($this->proveedor, $this->field_config['proveedor']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tiempo_garantia")
      {
          nm_limpa_numero($this->tiempo_garantia, $this->field_config['tiempo_garantia']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "numero_p")
      {
          nm_limpa_numero($this->numero_p, $this->field_config['numero_p']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "empresa_p")
      {
          nm_limpa_numero($this->empresa_p, $this->field_config['empresa_p']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "tiempo_poliza")
      {
          nm_limpa_numero($this->tiempo_poliza, $this->field_config['tiempo_poliza']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor_poliza")
      {
          if (!empty($this->field_config['valor_poliza']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp'], $this->field_config['valor_poliza']['symbol_mon']);
             nm_limpa_valor($this->valor_poliza, $this->field_config['valor_poliza']['symbol_dec'], $this->field_config['valor_poliza']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "depre_acu")
      {
          if (!empty($this->field_config['depre_acu']['symbol_dec']))
          {
             $this->sc_remove_currency($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp'], $this->field_config['depre_acu']['symbol_mon']);
             nm_limpa_valor($this->depre_acu, $this->field_config['depre_acu']['symbol_dec'], $this->field_config['depre_acu']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valori_acu")
      {
          if (!empty($this->field_config['valori_acu']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp'], $this->field_config['valori_acu']['symbol_mon']);
             nm_limpa_valor($this->valori_acu, $this->field_config['valori_acu']['symbol_dec'], $this->field_config['valori_acu']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "deteri_acu")
      {
          if (!empty($this->field_config['deteri_acu']['symbol_dec']))
          {
             $this->sc_remove_currency($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp'], $this->field_config['deteri_acu']['symbol_mon']);
             nm_limpa_valor($this->deteri_acu, $this->field_config['deteri_acu']['symbol_dec'], $this->field_config['deteri_acu']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_neto")
      {
          if (!empty($this->field_config['valor_neto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp'], $this->field_config['valor_neto']['symbol_mon']);
             nm_limpa_valor($this->valor_neto, $this->field_config['valor_neto']['symbol_dec'], $this->field_config['valor_neto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "depre_acu_tri")
      {
          if (!empty($this->field_config['depre_acu_tri']['symbol_dec']))
          {
             $this->sc_remove_currency($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp'], $this->field_config['depre_acu_tri']['symbol_mon']);
             nm_limpa_valor($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_dec'], $this->field_config['depre_acu_tri']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valori_acu_tri")
      {
          if (!empty($this->field_config['valori_acu_tri']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp'], $this->field_config['valori_acu_tri']['symbol_mon']);
             nm_limpa_valor($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_dec'], $this->field_config['valori_acu_tri']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "deteri_acu_tri")
      {
          if (!empty($this->field_config['deteri_acu_tri']['symbol_dec']))
          {
             $this->sc_remove_currency($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp'], $this->field_config['deteri_acu_tri']['symbol_mon']);
             nm_limpa_valor($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_dec'], $this->field_config['deteri_acu_tri']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "valor_neto_tri")
      {
          if (!empty($this->field_config['valor_neto_tri']['symbol_dec']))
          {
             $this->sc_remove_currency($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp'], $this->field_config['valor_neto_tri']['symbol_mon']);
             nm_limpa_valor($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_dec'], $this->field_config['valor_neto_tri']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "estado")
      {
          nm_limpa_numero($this->estado, $this->field_config['estado']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "id")
      {
          nm_limpa_numero($this->id, $this->field_config['id']['symbol_grp']) ; 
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
      if ('' !== $this->producto || (!empty($format_fields) && isset($format_fields['producto'])))
      {
          nmgp_Form_Num_Val($this->producto, $this->field_config['producto']['symbol_grp'], $this->field_config['producto']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['producto']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor_compra || (!empty($format_fields) && isset($format_fields['valor_compra'])))
      {
          nmgp_Form_Num_Val($this->valor_compra, $this->field_config['valor_compra']['symbol_grp'], $this->field_config['valor_compra']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['valor_compra']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['valor_compra']['symbol_mon'];
          $this->sc_add_currency($this->valor_compra, $sMonSymb, $this->field_config['valor_compra']['format_pos']); 
      }
      if ((!empty($this->f_compra) && 'null' != $this->f_compra) || (!empty($format_fields) && isset($format_fields['f_compra'])))
      {
          nm_volta_data($this->f_compra, $this->field_config['f_compra']['date_format']) ; 
          nmgp_Form_Datas($this->f_compra, $this->field_config['f_compra']['date_format'], $this->field_config['f_compra']['date_sep']) ;  
      }
      elseif ('null' == $this->f_compra || '' == $this->f_compra)
      {
          $this->f_compra = '';
      }
      if ('' !== $this->proveedor || (!empty($format_fields) && isset($format_fields['proveedor'])))
      {
          nmgp_Form_Num_Val($this->proveedor, $this->field_config['proveedor']['symbol_grp'], $this->field_config['proveedor']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['proveedor']['symbol_fmt']) ; 
      }
      if ('' !== $this->tiempo_garantia || (!empty($format_fields) && isset($format_fields['tiempo_garantia'])))
      {
          nmgp_Form_Num_Val($this->tiempo_garantia, $this->field_config['tiempo_garantia']['symbol_grp'], $this->field_config['tiempo_garantia']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['tiempo_garantia']['symbol_fmt']) ; 
      }
      if ('' !== $this->numero_p || (!empty($format_fields) && isset($format_fields['numero_p'])))
      {
          nmgp_Form_Num_Val($this->numero_p, $this->field_config['numero_p']['symbol_grp'], $this->field_config['numero_p']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['numero_p']['symbol_fmt']) ; 
      }
      if ('' !== $this->empresa_p || (!empty($format_fields) && isset($format_fields['empresa_p'])))
      {
          nmgp_Form_Num_Val($this->empresa_p, $this->field_config['empresa_p']['symbol_grp'], $this->field_config['empresa_p']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['empresa_p']['symbol_fmt']) ; 
      }
      if ('' !== $this->tiempo_poliza || (!empty($format_fields) && isset($format_fields['tiempo_poliza'])))
      {
          nmgp_Form_Num_Val($this->tiempo_poliza, $this->field_config['tiempo_poliza']['symbol_grp'], $this->field_config['tiempo_poliza']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['tiempo_poliza']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor_poliza || (!empty($format_fields) && isset($format_fields['valor_poliza'])))
      {
          nmgp_Form_Num_Val($this->valor_poliza, $this->field_config['valor_poliza']['symbol_grp'], $this->field_config['valor_poliza']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['valor_poliza']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['valor_poliza']['symbol_mon'];
          $this->sc_add_currency($this->valor_poliza, $sMonSymb, $this->field_config['valor_poliza']['format_pos']); 
      }
      if ('' !== $this->depre_acu || (!empty($format_fields) && isset($format_fields['depre_acu'])))
      {
          nmgp_Form_Num_Val($this->depre_acu, $this->field_config['depre_acu']['symbol_grp'], $this->field_config['depre_acu']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['depre_acu']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['depre_acu']['symbol_mon'];
          $this->sc_add_currency($this->depre_acu, $sMonSymb, $this->field_config['depre_acu']['format_pos']); 
      }
      if ('' !== $this->valori_acu || (!empty($format_fields) && isset($format_fields['valori_acu'])))
      {
          nmgp_Form_Num_Val($this->valori_acu, $this->field_config['valori_acu']['symbol_grp'], $this->field_config['valori_acu']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['valori_acu']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['valori_acu']['symbol_mon'];
          $this->sc_add_currency($this->valori_acu, $sMonSymb, $this->field_config['valori_acu']['format_pos']); 
      }
      if ('' !== $this->deteri_acu || (!empty($format_fields) && isset($format_fields['deteri_acu'])))
      {
          nmgp_Form_Num_Val($this->deteri_acu, $this->field_config['deteri_acu']['symbol_grp'], $this->field_config['deteri_acu']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['deteri_acu']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['deteri_acu']['symbol_mon'];
          $this->sc_add_currency($this->deteri_acu, $sMonSymb, $this->field_config['deteri_acu']['format_pos']); 
      }
      if ('' !== $this->valor_neto || (!empty($format_fields) && isset($format_fields['valor_neto'])))
      {
          nmgp_Form_Num_Val($this->valor_neto, $this->field_config['valor_neto']['symbol_grp'], $this->field_config['valor_neto']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['valor_neto']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['valor_neto']['symbol_mon'];
          $this->sc_add_currency($this->valor_neto, $sMonSymb, $this->field_config['valor_neto']['format_pos']); 
      }
      if ('' !== $this->depre_acu_tri || (!empty($format_fields) && isset($format_fields['depre_acu_tri'])))
      {
          nmgp_Form_Num_Val($this->depre_acu_tri, $this->field_config['depre_acu_tri']['symbol_grp'], $this->field_config['depre_acu_tri']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['depre_acu_tri']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['depre_acu_tri']['symbol_mon'];
          $this->sc_add_currency($this->depre_acu_tri, $sMonSymb, $this->field_config['depre_acu_tri']['format_pos']); 
      }
      if ('' !== $this->valori_acu_tri || (!empty($format_fields) && isset($format_fields['valori_acu_tri'])))
      {
          nmgp_Form_Num_Val($this->valori_acu_tri, $this->field_config['valori_acu_tri']['symbol_grp'], $this->field_config['valori_acu_tri']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['valori_acu_tri']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['valori_acu_tri']['symbol_mon'];
          $this->sc_add_currency($this->valori_acu_tri, $sMonSymb, $this->field_config['valori_acu_tri']['format_pos']); 
      }
      if ('' !== $this->deteri_acu_tri || (!empty($format_fields) && isset($format_fields['deteri_acu_tri'])))
      {
          nmgp_Form_Num_Val($this->deteri_acu_tri, $this->field_config['deteri_acu_tri']['symbol_grp'], $this->field_config['deteri_acu_tri']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['deteri_acu_tri']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['deteri_acu_tri']['symbol_mon'];
          $this->sc_add_currency($this->deteri_acu_tri, $sMonSymb, $this->field_config['deteri_acu_tri']['format_pos']); 
      }
      if ('' !== $this->valor_neto_tri || (!empty($format_fields) && isset($format_fields['valor_neto_tri'])))
      {
          nmgp_Form_Num_Val($this->valor_neto_tri, $this->field_config['valor_neto_tri']['symbol_grp'], $this->field_config['valor_neto_tri']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['valor_neto_tri']['symbol_fmt']) ; 
          $sMonSymb = $this->field_config['valor_neto_tri']['symbol_mon'];
          $this->sc_add_currency($this->valor_neto_tri, $sMonSymb, $this->field_config['valor_neto_tri']['format_pos']); 
      }
      if ('' !== $this->estado || (!empty($format_fields) && isset($format_fields['estado'])))
      {
          nmgp_Form_Num_Val($this->estado, $this->field_config['estado']['symbol_grp'], $this->field_config['estado']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['estado']['symbol_fmt']) ; 
      }
      if ('' !== $this->id || (!empty($format_fields) && isset($format_fields['id'])))
      {
          nmgp_Form_Num_Val($this->id, $this->field_config['id']['symbol_grp'], $this->field_config['id']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['id']['symbol_fmt']) ; 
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
      $guarda_format_hora = $this->field_config['f_compra']['date_format'];
      if ($this->f_compra != "")  
      { 
          nm_conv_data($this->f_compra, $this->field_config['f_compra']['date_format']) ; 
          $this->f_compra_hora = "00:00:00:000" ; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
          {
              $this->f_compra_hora = substr($this->f_compra_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
          {
              $this->f_compra_hora = substr($this->f_compra_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $this->f_compra_hora = substr($this->f_compra_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $this->f_compra_hora = substr($this->f_compra_hora, 0, -4);
          }
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          {
              $this->f_compra_hora = substr($this->f_compra_hora, 0, -4);
          }
      } 
      if ($this->f_compra == "" && $use_null)  
      { 
          $this->f_compra = "null" ; 
      } 
      $this->field_config['f_compra']['date_format'] = $guarda_format_hora;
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
          $this->ajax_return_values_tipo_de_activo();
          $this->ajax_return_values_producto();
          $this->ajax_return_values_id_producto();
          $this->ajax_return_values_id_pro_act();
          $this->ajax_return_values_valor_compra();
          $this->ajax_return_values_f_compra();
          $this->ajax_return_values_proveedor();
          $this->ajax_return_values_centrocosto();
          $this->ajax_return_values_estado_act();
          $this->ajax_return_values_metodo();
          $this->ajax_return_values_garantia();
          $this->ajax_return_values_tiempo_garantia();
          $this->ajax_return_values_state();
          $this->ajax_return_values_poliza();
          $this->ajax_return_values_numero_p();
          $this->ajax_return_values_empresa_p();
          $this->ajax_return_values_tiempo_poliza();
          $this->ajax_return_values_valor_poliza();
          $this->ajax_return_values_depre_acu();
          $this->ajax_return_values_valori_acu();
          $this->ajax_return_values_deteri_acu();
          $this->ajax_return_values_valor_neto();
          $this->ajax_return_values_depre_acu_tri();
          $this->ajax_return_values_valori_acu_tri();
          $this->ajax_return_values_deteri_acu_tri();
          $this->ajax_return_values_valor_neto_tri();
          $this->ajax_return_values_forence();
          $this->ajax_return_values_tributario();
          $this->ajax_return_values_resp();
          $this->ajax_return_values_hijos();
          $this->ajax_return_values_estado();
          $this->ajax_return_values_id();
          $this->ajax_return_values_histo();
          $this->ajax_return_values_histo2();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['id']['keyVal'] = form_activo_fijo_mob_pack_protect_string($this->nmgp_dados_form['id']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['foreign_key']['id_activo'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['where_filter'] = "id_activo = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['where_detal']  = "id_activo = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['foreign_key']['id_activo'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['where_filter'] = "id_activo = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['where_detal']  = "id_activo = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['foreign_key']['id_act'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['where_filter'] = "id_act = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['where_detal']  = "id_act = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['foreign_key']['id_act'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['where_filter'] = "id_act = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['where_detal']  = "id_act = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['foreign_key']['id_activo'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['where_filter'] = "id_activo = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['where_detal']  = "id_activo = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['foreign_key']['id_act'] = $this->nmgp_dados_form['id'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['where_filter'] = "id_act = " . $this->nmgp_dados_form['id'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['where_detal']  = "id_act = " . $this->nmgp_dados_form['id'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- tipo_de_activo
   function ajax_return_values_tipo_de_activo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_de_activo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_de_activo);
              $aLookup = array();
              $this->_tmp_lookup_tipo_de_activo = $this->tipo_de_activo;

$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('1') => form_activo_fijo_mob_pack_protect_string("Bienes Inmuebles"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('2') => form_activo_fijo_mob_pack_protect_string("Equipos de computo"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('3') => form_activo_fijo_mob_pack_protect_string("Flota Y Equipo Transporte"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('4') => form_activo_fijo_mob_pack_protect_string("Maquinaria y Equipos"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('5') => form_activo_fijo_mob_pack_protect_string("Electrodomesticos"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('6') => form_activo_fijo_mob_pack_protect_string("Muebles Y Enseres"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '5';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_tipo_de_activo'][] = '6';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_de_activo\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_de_activo']) && !empty($this->NM_ajax_info['select_html']['tipo_de_activo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_de_activo'];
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

                  if ($this->tipo_de_activo == $sValue)
                  {
                      $this->_tmp_lookup_tipo_de_activo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_de_activo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_de_activo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_de_activo']['valList'][$i] = form_activo_fijo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_de_activo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_de_activo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_de_activo']['labList'] = $aLabel;
          }
   }

          //----- producto
   function ajax_return_values_producto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("producto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->producto);
              $aLookup = array();
              $this->_tmp_lookup_producto = $this->producto;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("producto");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, \" - \",nombre) FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&\" - \"&nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, convert(char,referencia_anter) + \" - \" + nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, char(referencia_anter)||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||\" - \"||nombre FROM articulo WHERE (centrocost = " . $_SESSION['usr_empresa'] . ") AND idarticulo = " . substr($this->Db->qstr($this->producto), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   if ('' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto && '' != $this->producto)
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
              $aLookup[] = array(form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_producto'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['producto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['producto']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['producto']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['producto']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_producto))]) ? $aLookup[0][form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_producto))] : "";
          $this->NM_ajax_info['fldList']['producto_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- id_producto
   function ajax_return_values_id_producto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_producto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_producto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_producto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- id_pro_act
   function ajax_return_values_id_pro_act($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_pro_act", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_pro_act);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id_pro_act'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- valor_compra
   function ajax_return_values_valor_compra($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_compra", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_compra);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_compra'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- f_compra
   function ajax_return_values_f_compra($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("f_compra", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->f_compra);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['f_compra'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- proveedor
   function ajax_return_values_proveedor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("proveedor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->proveedor);
              $aLookup = array();
              $this->_tmp_lookup_proveedor = $this->proveedor;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedor");

   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor), 1, -1) . " ORDER BY razon_social";

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   if ('' != $this->proveedor)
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
              $aLookup[] = array(form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_proveedor'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['proveedor'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['proveedor']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['proveedor']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['proveedor']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_proveedor))]) ? $aLookup[0][form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_proveedor))] : "";
          $this->NM_ajax_info['fldList']['proveedor_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- centrocosto
   function ajax_return_values_centrocosto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("centrocosto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->centrocosto);
              $aLookup = array();
              $this->_tmp_lookup_centrocosto = $this->centrocosto;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array(); 
}
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('') => form_activo_fijo_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   $nm_comando = "select SC.id, concat(SC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SC.id_sede),'CC')) FROM empresa_subcentrocosto as SC";

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_activo_fijo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'][] = $rs->fields[0];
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
          $sSelComp = "name=\"centrocosto\"";
          if (isset($this->NM_ajax_info['select_html']['centrocosto']) && !empty($this->NM_ajax_info['select_html']['centrocosto']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['centrocosto'];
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

                  if ($this->centrocosto == $sValue)
                  {
                      $this->_tmp_lookup_centrocosto = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['centrocosto'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['centrocosto']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['centrocosto']['valList'][$i] = form_activo_fijo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['centrocosto']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['centrocosto']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['centrocosto']['labList'] = $aLabel;
          }
   }

          //----- estado_act
   function ajax_return_values_estado_act($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estado_act", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estado_act);
              $aLookup = array();
              $this->_tmp_lookup_estado_act = $this->estado_act;

$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('1') => form_activo_fijo_mob_pack_protect_string("USO"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('2') => form_activo_fijo_mob_pack_protect_string("MANTENIDO PARA VENTA"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('3') => form_activo_fijo_mob_pack_protect_string("PROPIEDADES DE INVERSION"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('4') => form_activo_fijo_mob_pack_protect_string("INACTIVO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_estado_act'][] = '4';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"estado_act\"";
          if (isset($this->NM_ajax_info['select_html']['estado_act']) && !empty($this->NM_ajax_info['select_html']['estado_act']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['estado_act'];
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

                  if ($this->estado_act == $sValue)
                  {
                      $this->_tmp_lookup_estado_act = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['estado_act'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['estado_act']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['estado_act']['valList'][$i] = form_activo_fijo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['estado_act']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['estado_act']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['estado_act']['labList'] = $aLabel;
          }
   }

          //----- metodo
   function ajax_return_values_metodo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("metodo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->metodo);
              $aLookup = array();
              $this->_tmp_lookup_metodo = $this->metodo;

$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('1') => form_activo_fijo_mob_pack_protect_string("COSTO"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('2') => form_activo_fijo_mob_pack_protect_string("REVALUACION"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_metodo'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_metodo'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"metodo\"";
          if (isset($this->NM_ajax_info['select_html']['metodo']) && !empty($this->NM_ajax_info['select_html']['metodo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['metodo'];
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

                  if ($this->metodo == $sValue)
                  {
                      $this->_tmp_lookup_metodo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['metodo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['metodo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['metodo']['valList'][$i] = form_activo_fijo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['metodo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['metodo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['metodo']['labList'] = $aLabel;
          }
   }

          //----- garantia
   function ajax_return_values_garantia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("garantia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->garantia);
              $aLookup = array();
              $this->_tmp_lookup_garantia = $this->garantia;

$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('0') => form_activo_fijo_mob_pack_protect_string("NO"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('1') => form_activo_fijo_mob_pack_protect_string("SI"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_garantia'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_garantia'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['garantia']) && !empty($this->NM_ajax_info['select_html']['garantia']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['garantia'];
          }
          $this->NM_ajax_info['fldList']['garantia'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['garantia']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['garantia']['valList'][$i] = form_activo_fijo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['garantia']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['garantia']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['garantia']['labList'] = $aLabel;
          }
   }

          //----- tiempo_garantia
   function ajax_return_values_tiempo_garantia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tiempo_garantia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tiempo_garantia);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tiempo_garantia'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- state
   function ajax_return_values_state($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("state", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->state);
              $aLookup = array();
              $this->_tmp_lookup_state = $this->state;

$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('1') => form_activo_fijo_mob_pack_protect_string("ACTIVO"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('0') => form_activo_fijo_mob_pack_protect_string("INACTIVO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_state'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_state'][] = '0';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"state\"";
          if (isset($this->NM_ajax_info['select_html']['state']) && !empty($this->NM_ajax_info['select_html']['state']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['state'];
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

                  if ($this->state == $sValue)
                  {
                      $this->_tmp_lookup_state = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['state'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['state']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['state']['valList'][$i] = form_activo_fijo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['state']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['state']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['state']['labList'] = $aLabel;
          }
   }

          //----- poliza
   function ajax_return_values_poliza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("poliza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->poliza);
              $aLookup = array();
              $this->_tmp_lookup_poliza = $this->poliza;

$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('0') => form_activo_fijo_mob_pack_protect_string("NO"));
$aLookup[] = array(form_activo_fijo_mob_pack_protect_string('1') => form_activo_fijo_mob_pack_protect_string("SI"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_poliza'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_poliza'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['poliza']) && !empty($this->NM_ajax_info['select_html']['poliza']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['poliza'];
          }
          $this->NM_ajax_info['fldList']['poliza'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['poliza']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['poliza']['valList'][$i] = form_activo_fijo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['poliza']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['poliza']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['poliza']['labList'] = $aLabel;
          }
   }

          //----- numero_p
   function ajax_return_values_numero_p($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("numero_p", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->numero_p);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['numero_p'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- empresa_p
   function ajax_return_values_empresa_p($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("empresa_p", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->empresa_p);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['empresa_p'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tiempo_poliza
   function ajax_return_values_tiempo_poliza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tiempo_poliza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tiempo_poliza);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tiempo_poliza'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valor_poliza
   function ajax_return_values_valor_poliza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_poliza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_poliza);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_poliza'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- depre_acu
   function ajax_return_values_depre_acu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("depre_acu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->depre_acu);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['depre_acu'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valori_acu
   function ajax_return_values_valori_acu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valori_acu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valori_acu);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valori_acu'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- deteri_acu
   function ajax_return_values_deteri_acu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("deteri_acu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->deteri_acu);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['deteri_acu'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valor_neto
   function ajax_return_values_valor_neto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_neto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_neto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_neto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- depre_acu_tri
   function ajax_return_values_depre_acu_tri($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("depre_acu_tri", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->depre_acu_tri);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['depre_acu_tri'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valori_acu_tri
   function ajax_return_values_valori_acu_tri($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valori_acu_tri", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valori_acu_tri);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valori_acu_tri'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- deteri_acu_tri
   function ajax_return_values_deteri_acu_tri($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("deteri_acu_tri", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->deteri_acu_tri);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['deteri_acu_tri'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valor_neto_tri
   function ajax_return_values_valor_neto_tri($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_neto_tri", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_neto_tri);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_neto_tri'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- forence
   function ajax_return_values_forence($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("forence", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->forence);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['forence'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tributario
   function ajax_return_values_tributario($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tributario", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tributario);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tributario'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- resp
   function ajax_return_values_resp($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['resp'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- hijos
   function ajax_return_values_hijos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("hijos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->hijos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['hijos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- estado
   function ajax_return_values_estado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("estado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->estado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['estado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- id
   function ajax_return_values_id($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['id'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- histo
   function ajax_return_values_histo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("histo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->histo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['histo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- histo2
   function ajax_return_values_histo2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("histo2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->histo2);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['histo2'] = array(
                       'row'    => '',
               'type'    => 'text',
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_centrocosto = $this->centrocosto;
    $original_depre_acu = $this->depre_acu;
    $original_depre_acu_tri = $this->depre_acu_tri;
    $original_deteri_acu = $this->deteri_acu;
    $original_deteri_acu_tri = $this->deteri_acu_tri;
    $original_empresa_p = $this->empresa_p;
    $original_estado = $this->estado;
    $original_f_compra = $this->f_compra;
    $original_garantia = $this->garantia;
    $original_id_pro_act = $this->id_pro_act;
    $original_id_producto = $this->id_producto;
    $original_numero_p = $this->numero_p;
    $original_poliza = $this->poliza;
    $original_producto = $this->producto;
    $original_proveedor = $this->proveedor;
    $original_tiempo_garantia = $this->tiempo_garantia;
    $original_tiempo_poliza = $this->tiempo_poliza;
    $original_tipo_de_activo = $this->tipo_de_activo;
    $original_valor_compra = $this->valor_compra;
    $original_valor_neto = $this->valor_neto;
    $original_valor_neto_tri = $this->valor_neto_tri;
    $original_valor_poliza = $this->valor_poliza;
    $original_valori_acu = $this->valori_acu;
    $original_valori_acu_tri = $this->valori_acu_tri;
}
                                                                                                         if($this->garantia  == 0){
	$this->nmgp_cmp_hidden["tiempo_garantia"] = "off"; $this->NM_ajax_info['fieldDisplay']['tiempo_garantia'] = 'off';
}else{
	$this->nmgp_cmp_hidden["tiempo_garantia"] = "on"; $this->NM_ajax_info['fieldDisplay']['tiempo_garantia'] = 'on';
}


if($this->poliza  == 0){
	$this->nmgp_cmp_hidden["tiempo_poliza"] = "off"; $this->NM_ajax_info['fieldDisplay']['tiempo_poliza'] = 'off';
	$this->nmgp_cmp_hidden["valor_poliza"] = "off"; $this->NM_ajax_info['fieldDisplay']['valor_poliza'] = 'off';
	$this->nmgp_cmp_hidden["numero_p"] = "off"; $this->NM_ajax_info['fieldDisplay']['numero_p'] = 'off';
	$this->nmgp_cmp_hidden["empresa_p"] = "off"; $this->NM_ajax_info['fieldDisplay']['empresa_p'] = 'off';
}else{
	$this->nmgp_cmp_hidden["tiempo_poliza"] = "on"; $this->NM_ajax_info['fieldDisplay']['tiempo_poliza'] = 'on';
	$this->nmgp_cmp_hidden["valor_poliza"] = "on"; $this->NM_ajax_info['fieldDisplay']['valor_poliza'] = 'on';
	$this->nmgp_cmp_hidden["numero_p"] = "on"; $this->NM_ajax_info['fieldDisplay']['numero_p'] = 'on';
	$this->nmgp_cmp_hidden["empresa_p"] = "on"; $this->NM_ajax_info['fieldDisplay']['empresa_p'] = 'on';
}

if($this->estado  == 1){
	$this->NM_ajax_info['buttonDisplay']['fina'] = $this->nmgp_botoes["fina"] = "on";;
}elseif($this->estado  == 2){
	$this->NM_ajax_info['buttonDisplay']['fina'] = $this->nmgp_botoes["fina"] = "off";;
	$this->sc_field_readonly("producto", 'on');
	$this->sc_field_readonly("id_producto", 'on');
	$this->sc_field_readonly("id_pro_act", 'on');
	$this->sc_field_readonly("valor_compra", 'on');
	$this->sc_field_readonly("proveedor", 'on');
	$this->sc_field_readonly("centrocosto", 'on');
	$this->sc_field_readonly("tipo_de_activo", 'on');
	$this->sc_field_readonly("f_compra", 'on');
}else{
	$this->NM_ajax_info['buttonDisplay']['fina'] = $this->nmgp_botoes["fina"] = "off";;
}

$this->sc_field_readonly("depre_acu", 'on');
$this->sc_field_readonly("valori_acu", 'on');
$this->sc_field_readonly("deteri_acu", 'on');
$this->sc_field_readonly("valor_neto", 'on');
$this->sc_field_readonly("depre_acu_tri", 'on');
$this->sc_field_readonly("valori_acu_tri", 'on');
$this->sc_field_readonly("deteri_acu_tri", 'on');
$this->sc_field_readonly("valor_neto_tri", 'on');
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_centrocosto != $this->centrocosto || (isset($bFlagRead_centrocosto) && $bFlagRead_centrocosto)))
    {
        $this->ajax_return_values_centrocosto(true);
    }
    if (($original_depre_acu != $this->depre_acu || (isset($bFlagRead_depre_acu) && $bFlagRead_depre_acu)))
    {
        $this->ajax_return_values_depre_acu(true);
    }
    if (($original_depre_acu_tri != $this->depre_acu_tri || (isset($bFlagRead_depre_acu_tri) && $bFlagRead_depre_acu_tri)))
    {
        $this->ajax_return_values_depre_acu_tri(true);
    }
    if (($original_deteri_acu != $this->deteri_acu || (isset($bFlagRead_deteri_acu) && $bFlagRead_deteri_acu)))
    {
        $this->ajax_return_values_deteri_acu(true);
    }
    if (($original_deteri_acu_tri != $this->deteri_acu_tri || (isset($bFlagRead_deteri_acu_tri) && $bFlagRead_deteri_acu_tri)))
    {
        $this->ajax_return_values_deteri_acu_tri(true);
    }
    if (($original_empresa_p != $this->empresa_p || (isset($bFlagRead_empresa_p) && $bFlagRead_empresa_p)))
    {
        $this->ajax_return_values_empresa_p(true);
    }
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
    if (($original_f_compra != $this->f_compra || (isset($bFlagRead_f_compra) && $bFlagRead_f_compra)))
    {
        $this->ajax_return_values_f_compra(true);
    }
    if (($original_garantia != $this->garantia || (isset($bFlagRead_garantia) && $bFlagRead_garantia)))
    {
        $this->ajax_return_values_garantia(true);
    }
    if (($original_id_pro_act != $this->id_pro_act || (isset($bFlagRead_id_pro_act) && $bFlagRead_id_pro_act)))
    {
        $this->ajax_return_values_id_pro_act(true);
    }
    if (($original_id_producto != $this->id_producto || (isset($bFlagRead_id_producto) && $bFlagRead_id_producto)))
    {
        $this->ajax_return_values_id_producto(true);
    }
    if (($original_numero_p != $this->numero_p || (isset($bFlagRead_numero_p) && $bFlagRead_numero_p)))
    {
        $this->ajax_return_values_numero_p(true);
    }
    if (($original_poliza != $this->poliza || (isset($bFlagRead_poliza) && $bFlagRead_poliza)))
    {
        $this->ajax_return_values_poliza(true);
    }
    if (($original_producto != $this->producto || (isset($bFlagRead_producto) && $bFlagRead_producto)))
    {
        $this->ajax_return_values_producto(true);
    }
    if (($original_proveedor != $this->proveedor || (isset($bFlagRead_proveedor) && $bFlagRead_proveedor)))
    {
        $this->ajax_return_values_proveedor(true);
    }
    if (($original_tiempo_garantia != $this->tiempo_garantia || (isset($bFlagRead_tiempo_garantia) && $bFlagRead_tiempo_garantia)))
    {
        $this->ajax_return_values_tiempo_garantia(true);
    }
    if (($original_tiempo_poliza != $this->tiempo_poliza || (isset($bFlagRead_tiempo_poliza) && $bFlagRead_tiempo_poliza)))
    {
        $this->ajax_return_values_tiempo_poliza(true);
    }
    if (($original_tipo_de_activo != $this->tipo_de_activo || (isset($bFlagRead_tipo_de_activo) && $bFlagRead_tipo_de_activo)))
    {
        $this->ajax_return_values_tipo_de_activo(true);
    }
    if (($original_valor_compra != $this->valor_compra || (isset($bFlagRead_valor_compra) && $bFlagRead_valor_compra)))
    {
        $this->ajax_return_values_valor_compra(true);
    }
    if (($original_valor_neto != $this->valor_neto || (isset($bFlagRead_valor_neto) && $bFlagRead_valor_neto)))
    {
        $this->ajax_return_values_valor_neto(true);
    }
    if (($original_valor_neto_tri != $this->valor_neto_tri || (isset($bFlagRead_valor_neto_tri) && $bFlagRead_valor_neto_tri)))
    {
        $this->ajax_return_values_valor_neto_tri(true);
    }
    if (($original_valor_poliza != $this->valor_poliza || (isset($bFlagRead_valor_poliza) && $bFlagRead_valor_poliza)))
    {
        $this->ajax_return_values_valor_poliza(true);
    }
    if (($original_valori_acu != $this->valori_acu || (isset($bFlagRead_valori_acu) && $bFlagRead_valori_acu)))
    {
        $this->ajax_return_values_valori_acu(true);
    }
    if (($original_valori_acu_tri != $this->valori_acu_tri || (isset($bFlagRead_valori_acu_tri) && $bFlagRead_valori_acu_tri)))
    {
        $this->ajax_return_values_valori_acu_tri(true);
    }
}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off'; 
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
      $this->valor_compra = str_replace($sc_parm1, $sc_parm2, $this->valor_compra); 
      $this->valor_poliza = str_replace($sc_parm1, $sc_parm2, $this->valor_poliza); 
      $this->depre_acu = str_replace($sc_parm1, $sc_parm2, $this->depre_acu); 
      $this->valori_acu = str_replace($sc_parm1, $sc_parm2, $this->valori_acu); 
      $this->deteri_acu = str_replace($sc_parm1, $sc_parm2, $this->deteri_acu); 
      $this->valor_neto = str_replace($sc_parm1, $sc_parm2, $this->valor_neto); 
      $this->depre_acu_tri = str_replace($sc_parm1, $sc_parm2, $this->depre_acu_tri); 
      $this->valori_acu_tri = str_replace($sc_parm1, $sc_parm2, $this->valori_acu_tri); 
      $this->deteri_acu_tri = str_replace($sc_parm1, $sc_parm2, $this->deteri_acu_tri); 
      $this->valor_neto_tri = str_replace($sc_parm1, $sc_parm2, $this->valor_neto_tri); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->valor_compra = "'" . $this->valor_compra . "'";
      $this->valor_poliza = "'" . $this->valor_poliza . "'";
      $this->depre_acu = "'" . $this->depre_acu . "'";
      $this->valori_acu = "'" . $this->valori_acu . "'";
      $this->deteri_acu = "'" . $this->deteri_acu . "'";
      $this->valor_neto = "'" . $this->valor_neto . "'";
      $this->depre_acu_tri = "'" . $this->depre_acu_tri . "'";
      $this->valori_acu_tri = "'" . $this->valori_acu_tri . "'";
      $this->deteri_acu_tri = "'" . $this->deteri_acu_tri . "'";
      $this->valor_neto_tri = "'" . $this->valor_neto_tri . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->valor_compra = str_replace("'", "", $this->valor_compra); 
      $this->valor_poliza = str_replace("'", "", $this->valor_poliza); 
      $this->depre_acu = str_replace("'", "", $this->depre_acu); 
      $this->valori_acu = str_replace("'", "", $this->valori_acu); 
      $this->deteri_acu = str_replace("'", "", $this->deteri_acu); 
      $this->valor_neto = str_replace("'", "", $this->valor_neto); 
      $this->depre_acu_tri = str_replace("'", "", $this->depre_acu_tri); 
      $this->valori_acu_tri = str_replace("'", "", $this->valori_acu_tri); 
      $this->deteri_acu_tri = str_replace("'", "", $this->deteri_acu_tri); 
      $this->valor_neto_tri = str_replace("'", "", $this->valor_neto_tri); 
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
      $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_estado = $this->estado;
    $original_valor_compra = $this->valor_compra;
    $original_valor_neto = $this->valor_neto;
    $original_valor_neto_tri = $this->valor_neto_tri;
}
                                                                                                         $this->estado  = 1;
$this->valor_neto =$this->valor_compra ;
$this->valor_neto_tri =$this->valor_compra ;
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_estado != $this->estado || (isset($bFlagRead_estado) && $bFlagRead_estado)))
    {
        $this->ajax_return_values_estado(true);
    }
    if (($original_valor_compra != $this->valor_compra || (isset($bFlagRead_valor_compra) && $bFlagRead_valor_compra)))
    {
        $this->ajax_return_values_valor_compra(true);
    }
    if (($original_valor_neto != $this->valor_neto || (isset($bFlagRead_valor_neto) && $bFlagRead_valor_neto)))
    {
        $this->ajax_return_values_valor_neto(true);
    }
    if (($original_valor_neto_tri != $this->valor_neto_tri || (isset($bFlagRead_valor_neto_tri) && $bFlagRead_valor_neto_tri)))
    {
        $this->ajax_return_values_valor_neto_tri(true);
    }
}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off'; 
    }
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_id = $this->id;
}
                                                                                                         
     $nm_select ="delete from activo_fijo_hijo where id_activo =".$this->id ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


     $nm_select ="delete from activo_fijo_responsable where id_act =".$this->id ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;


     $nm_select ="delete from activo_fijo_valores where id_activo =".$this->id ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_id != $this->id || (isset($bFlagRead_id) && $bFlagRead_id)))
    {
        $this->ajax_return_values_id(true);
    }
}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['tipo_de_activo'] = $this->tipo_de_activo;
      $NM_val_form['producto'] = $this->producto;
      $NM_val_form['id_producto'] = $this->id_producto;
      $NM_val_form['id_pro_act'] = $this->id_pro_act;
      $NM_val_form['valor_compra'] = $this->valor_compra;
      $NM_val_form['f_compra'] = $this->f_compra;
      $NM_val_form['proveedor'] = $this->proveedor;
      $NM_val_form['centrocosto'] = $this->centrocosto;
      $NM_val_form['estado_act'] = $this->estado_act;
      $NM_val_form['metodo'] = $this->metodo;
      $NM_val_form['garantia'] = $this->garantia;
      $NM_val_form['tiempo_garantia'] = $this->tiempo_garantia;
      $NM_val_form['state'] = $this->state;
      $NM_val_form['poliza'] = $this->poliza;
      $NM_val_form['numero_p'] = $this->numero_p;
      $NM_val_form['empresa_p'] = $this->empresa_p;
      $NM_val_form['tiempo_poliza'] = $this->tiempo_poliza;
      $NM_val_form['valor_poliza'] = $this->valor_poliza;
      $NM_val_form['depre_acu'] = $this->depre_acu;
      $NM_val_form['valori_acu'] = $this->valori_acu;
      $NM_val_form['deteri_acu'] = $this->deteri_acu;
      $NM_val_form['valor_neto'] = $this->valor_neto;
      $NM_val_form['depre_acu_tri'] = $this->depre_acu_tri;
      $NM_val_form['valori_acu_tri'] = $this->valori_acu_tri;
      $NM_val_form['deteri_acu_tri'] = $this->deteri_acu_tri;
      $NM_val_form['valor_neto_tri'] = $this->valor_neto_tri;
      $NM_val_form['forence'] = $this->forence;
      $NM_val_form['tributario'] = $this->tributario;
      $NM_val_form['resp'] = $this->resp;
      $NM_val_form['hijos'] = $this->hijos;
      $NM_val_form['estado'] = $this->estado;
      $NM_val_form['id'] = $this->id;
      $NM_val_form['histo'] = $this->histo;
      $NM_val_form['histo2'] = $this->histo2;
      if ($this->id == "")  
      { 
          $this->id = 0;
      } 
      if ($this->producto == "")  
      { 
          $this->producto = 0;
          $this->sc_force_zero[] = 'producto';
      } 
      if ($this->proveedor == "")  
      { 
          $this->proveedor = 0;
          $this->sc_force_zero[] = 'proveedor';
      } 
      if ($this->tipo_de_activo == "")  
      { 
          $this->tipo_de_activo = 0;
          $this->sc_force_zero[] = 'tipo_de_activo';
      } 
      if ($this->garantia == "")  
      { 
          $this->garantia = 0;
          $this->sc_force_zero[] = 'garantia';
      } 
      if ($this->tiempo_garantia == "")  
      { 
          $this->tiempo_garantia = 0;
          $this->sc_force_zero[] = 'tiempo_garantia';
      } 
      if ($this->poliza == "")  
      { 
          $this->poliza = 0;
          $this->sc_force_zero[] = 'poliza';
      } 
      if ($this->numero_p == "")  
      { 
          $this->numero_p = 0;
          $this->sc_force_zero[] = 'numero_p';
      } 
      if ($this->empresa_p == "")  
      { 
          $this->empresa_p = 0;
          $this->sc_force_zero[] = 'empresa_p';
      } 
      if ($this->tiempo_poliza == "")  
      { 
          $this->tiempo_poliza = 0;
          $this->sc_force_zero[] = 'tiempo_poliza';
      } 
      if ($this->valor_poliza == "")  
      { 
          $this->valor_poliza = 0;
          $this->sc_force_zero[] = 'valor_poliza';
      } 
      if ($this->valor_compra == "")  
      { 
          $this->valor_compra = 0;
          $this->sc_force_zero[] = 'valor_compra';
      } 
      if ($this->depre_acu == "")  
      { 
          $this->depre_acu = 0;
          $this->sc_force_zero[] = 'depre_acu';
      } 
      if ($this->valori_acu == "")  
      { 
          $this->valori_acu = 0;
          $this->sc_force_zero[] = 'valori_acu';
      } 
      if ($this->deteri_acu == "")  
      { 
          $this->deteri_acu = 0;
          $this->sc_force_zero[] = 'deteri_acu';
      } 
      if ($this->valor_neto == "")  
      { 
          $this->valor_neto = 0;
          $this->sc_force_zero[] = 'valor_neto';
      } 
      if ($this->depre_acu_tri == "")  
      { 
          $this->depre_acu_tri = 0;
          $this->sc_force_zero[] = 'depre_acu_tri';
      } 
      if ($this->valori_acu_tri == "")  
      { 
          $this->valori_acu_tri = 0;
          $this->sc_force_zero[] = 'valori_acu_tri';
      } 
      if ($this->deteri_acu_tri == "")  
      { 
          $this->deteri_acu_tri = 0;
          $this->sc_force_zero[] = 'deteri_acu_tri';
      } 
      if ($this->valor_neto_tri == "")  
      { 
          $this->valor_neto_tri = 0;
          $this->sc_force_zero[] = 'valor_neto_tri';
      } 
      if ($this->metodo == "")  
      { 
          $this->metodo = 0;
          $this->sc_force_zero[] = 'metodo';
      } 
      if ($this->centrocosto == "")  
      { 
          $this->centrocosto = 0;
          $this->sc_force_zero[] = 'centrocosto';
      } 
      if ($this->estado_act == "")  
      { 
          $this->estado_act = 0;
          $this->sc_force_zero[] = 'estado_act';
      } 
      if ($this->estado == "")  
      { 
          $this->estado = 0;
          $this->sc_force_zero[] = 'estado';
      } 
      if ($this->state == "")  
      { 
          $this->state = 0;
          $this->sc_force_zero[] = 'state';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->id_producto_before_qstr = $this->id_producto;
          $this->id_producto = substr($this->Db->qstr($this->id_producto), 1, -1); 
          if ($this->id_producto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->id_producto = "null"; 
              $NM_val_null[] = "id_producto";
          } 
          $this->id_pro_act_before_qstr = $this->id_pro_act;
          $this->id_pro_act = substr($this->Db->qstr($this->id_pro_act), 1, -1); 
          if ($this->id_pro_act == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->id_pro_act = "null"; 
              $NM_val_null[] = "id_pro_act";
          } 
          if ($this->f_compra == "")  
          { 
              $this->f_compra = "null"; 
              $NM_val_null[] = "f_compra";
          } 
          $this->forence_before_qstr = $this->forence;
          $this->forence = substr($this->Db->qstr($this->forence), 1, -1); 
          if ($this->forence == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->forence = "null"; 
              $NM_val_null[] = "forence";
          } 
          $this->hijos_before_qstr = $this->hijos;
          $this->hijos = substr($this->Db->qstr($this->hijos), 1, -1); 
          if ($this->hijos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->hijos = "null"; 
              $NM_val_null[] = "hijos";
          } 
          $this->histo_before_qstr = $this->histo;
          $this->histo = substr($this->Db->qstr($this->histo), 1, -1); 
          if ($this->histo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->histo = "null"; 
              $NM_val_null[] = "histo";
          } 
          $this->resp_before_qstr = $this->resp;
          $this->resp = substr($this->Db->qstr($this->resp), 1, -1); 
          if ($this->resp == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resp = "null"; 
              $NM_val_null[] = "resp";
          } 
          $this->tributario_before_qstr = $this->tributario;
          $this->tributario = substr($this->Db->qstr($this->tributario), 1, -1); 
          if ($this->tributario == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->tributario = "null"; 
              $NM_val_null[] = "tributario";
          } 
          $this->histo2_before_qstr = $this->histo2;
          $this->histo2 = substr($this->Db->qstr($this->histo2), 1, -1); 
          if ($this->histo2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->histo2 = "null"; 
              $NM_val_null[] = "histo2";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_activo_fijo_mob_pack_ajax_response();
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
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where (id_pro_act = '" . $this->id_pro_act . "') AND (id <> $this->id)";
              $Cmd_Unique = str_replace("'null'", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace("#null#", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $Cmd_Unique) ; 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $Cmd_Unique;
              $rsUni = $this->Db->Execute($Cmd_Unique);
              if (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_ukey'] . " Codigo"); 
                  $this->nmgp_opcao = "nada"; 
                  $aUpdateOk[] = 'id_pro_act';
              }
              $rsUni->Close();
          $bUpdateOk = $bUpdateOk && empty($aUpdateOk);
          if ($bUpdateOk)
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET producto = $this->producto, proveedor = $this->proveedor, tipo_de_activo = $this->tipo_de_activo, garantia = $this->garantia, tiempo_garantia = $this->tiempo_garantia, poliza = $this->poliza, numero_p = $this->numero_p, empresa_p = $this->empresa_p, tiempo_poliza = $this->tiempo_poliza, valor_poliza = $this->valor_poliza, valor_compra = $this->valor_compra, depre_acu = $this->depre_acu, valori_acu = $this->valori_acu, deteri_acu = $this->deteri_acu, valor_neto = $this->valor_neto, depre_acu_tri = $this->depre_acu_tri, valori_acu_tri = $this->valori_acu_tri, deteri_acu_tri = $this->deteri_acu_tri, valor_neto_tri = $this->valor_neto_tri, metodo = $this->metodo, id_producto = '$this->id_producto', id_pro_act = '$this->id_pro_act', centrocosto = $this->centrocosto, f_compra = #$this->f_compra#, estado_act = $this->estado_act, estado = $this->estado, state = $this->state";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET producto = $this->producto, proveedor = $this->proveedor, tipo_de_activo = $this->tipo_de_activo, garantia = $this->garantia, tiempo_garantia = $this->tiempo_garantia, poliza = $this->poliza, numero_p = $this->numero_p, empresa_p = $this->empresa_p, tiempo_poliza = $this->tiempo_poliza, valor_poliza = $this->valor_poliza, valor_compra = $this->valor_compra, depre_acu = $this->depre_acu, valori_acu = $this->valori_acu, deteri_acu = $this->deteri_acu, valor_neto = $this->valor_neto, depre_acu_tri = $this->depre_acu_tri, valori_acu_tri = $this->valori_acu_tri, deteri_acu_tri = $this->deteri_acu_tri, valor_neto_tri = $this->valor_neto_tri, metodo = $this->metodo, id_producto = '$this->id_producto', id_pro_act = '$this->id_pro_act', centrocosto = $this->centrocosto, f_compra = " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", estado_act = $this->estado_act, estado = $this->estado, state = $this->state";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET producto = $this->producto, proveedor = $this->proveedor, tipo_de_activo = $this->tipo_de_activo, garantia = $this->garantia, tiempo_garantia = $this->tiempo_garantia, poliza = $this->poliza, numero_p = $this->numero_p, empresa_p = $this->empresa_p, tiempo_poliza = $this->tiempo_poliza, valor_poliza = $this->valor_poliza, valor_compra = $this->valor_compra, depre_acu = $this->depre_acu, valori_acu = $this->valori_acu, deteri_acu = $this->deteri_acu, valor_neto = $this->valor_neto, depre_acu_tri = $this->depre_acu_tri, valori_acu_tri = $this->valori_acu_tri, deteri_acu_tri = $this->deteri_acu_tri, valor_neto_tri = $this->valor_neto_tri, metodo = $this->metodo, id_producto = '$this->id_producto', id_pro_act = '$this->id_pro_act', centrocosto = $this->centrocosto, f_compra = " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", estado_act = $this->estado_act, estado = $this->estado, state = $this->state";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET producto = $this->producto, proveedor = $this->proveedor, tipo_de_activo = $this->tipo_de_activo, garantia = $this->garantia, tiempo_garantia = $this->tiempo_garantia, poliza = $this->poliza, numero_p = $this->numero_p, empresa_p = $this->empresa_p, tiempo_poliza = $this->tiempo_poliza, valor_poliza = $this->valor_poliza, valor_compra = $this->valor_compra, depre_acu = $this->depre_acu, valori_acu = $this->valori_acu, deteri_acu = $this->deteri_acu, valor_neto = $this->valor_neto, depre_acu_tri = $this->depre_acu_tri, valori_acu_tri = $this->valori_acu_tri, deteri_acu_tri = $this->deteri_acu_tri, valor_neto_tri = $this->valor_neto_tri, metodo = $this->metodo, id_producto = '$this->id_producto', id_pro_act = '$this->id_pro_act', centrocosto = $this->centrocosto, f_compra = EXTEND('$this->f_compra', YEAR TO DAY), estado_act = $this->estado_act, estado = $this->estado, state = $this->state";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET producto = $this->producto, proveedor = $this->proveedor, tipo_de_activo = $this->tipo_de_activo, garantia = $this->garantia, tiempo_garantia = $this->tiempo_garantia, poliza = $this->poliza, numero_p = $this->numero_p, empresa_p = $this->empresa_p, tiempo_poliza = $this->tiempo_poliza, valor_poliza = $this->valor_poliza, valor_compra = $this->valor_compra, depre_acu = $this->depre_acu, valori_acu = $this->valori_acu, deteri_acu = $this->deteri_acu, valor_neto = $this->valor_neto, depre_acu_tri = $this->depre_acu_tri, valori_acu_tri = $this->valori_acu_tri, deteri_acu_tri = $this->deteri_acu_tri, valor_neto_tri = $this->valor_neto_tri, metodo = $this->metodo, id_producto = '$this->id_producto', id_pro_act = '$this->id_pro_act', centrocosto = $this->centrocosto, f_compra = " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", estado_act = $this->estado_act, estado = $this->estado, state = $this->state";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET producto = $this->producto, proveedor = $this->proveedor, tipo_de_activo = $this->tipo_de_activo, garantia = $this->garantia, tiempo_garantia = $this->tiempo_garantia, poliza = $this->poliza, numero_p = $this->numero_p, empresa_p = $this->empresa_p, tiempo_poliza = $this->tiempo_poliza, valor_poliza = $this->valor_poliza, valor_compra = $this->valor_compra, depre_acu = $this->depre_acu, valori_acu = $this->valori_acu, deteri_acu = $this->deteri_acu, valor_neto = $this->valor_neto, depre_acu_tri = $this->depre_acu_tri, valori_acu_tri = $this->valori_acu_tri, deteri_acu_tri = $this->deteri_acu_tri, valor_neto_tri = $this->valor_neto_tri, metodo = $this->metodo, id_producto = '$this->id_producto', id_pro_act = '$this->id_pro_act', centrocosto = $this->centrocosto, f_compra = " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", estado_act = $this->estado_act, estado = $this->estado, state = $this->state";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET producto = $this->producto, proveedor = $this->proveedor, tipo_de_activo = $this->tipo_de_activo, garantia = $this->garantia, tiempo_garantia = $this->tiempo_garantia, poliza = $this->poliza, numero_p = $this->numero_p, empresa_p = $this->empresa_p, tiempo_poliza = $this->tiempo_poliza, valor_poliza = $this->valor_poliza, valor_compra = $this->valor_compra, depre_acu = $this->depre_acu, valori_acu = $this->valori_acu, deteri_acu = $this->deteri_acu, valor_neto = $this->valor_neto, depre_acu_tri = $this->depre_acu_tri, valori_acu_tri = $this->valori_acu_tri, deteri_acu_tri = $this->deteri_acu_tri, valor_neto_tri = $this->valor_neto_tri, metodo = $this->metodo, id_producto = '$this->id_producto', id_pro_act = '$this->id_pro_act', centrocosto = $this->centrocosto, f_compra = " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", estado_act = $this->estado_act, estado = $this->estado, state = $this->state";  
              } 
              $aDoNotUpdate = array();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE id = $this->id ";  
              }  
              else  
              {
                  $comando .= " WHERE id = $this->id ";  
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
                                  form_activo_fijo_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
          $this->id_producto = $this->id_producto_before_qstr;
          $this->id_pro_act = $this->id_pro_act_before_qstr;
          $this->forence = $this->forence_before_qstr;
          $this->hijos = $this->hijos_before_qstr;
          $this->histo = $this->histo_before_qstr;
          $this->resp = $this->resp_before_qstr;
          $this->tributario = $this->tributario_before_qstr;
          $this->histo2 = $this->histo2_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['id'])) { $this->id = $NM_val_form['id']; }
              elseif (isset($this->id)) { $this->nm_limpa_alfa($this->id); }
              if     (isset($NM_val_form) && isset($NM_val_form['producto'])) { $this->producto = $NM_val_form['producto']; }
              elseif (isset($this->producto)) { $this->nm_limpa_alfa($this->producto); }
              if     (isset($NM_val_form) && isset($NM_val_form['proveedor'])) { $this->proveedor = $NM_val_form['proveedor']; }
              elseif (isset($this->proveedor)) { $this->nm_limpa_alfa($this->proveedor); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo_de_activo'])) { $this->tipo_de_activo = $NM_val_form['tipo_de_activo']; }
              elseif (isset($this->tipo_de_activo)) { $this->nm_limpa_alfa($this->tipo_de_activo); }
              if     (isset($NM_val_form) && isset($NM_val_form['garantia'])) { $this->garantia = $NM_val_form['garantia']; }
              elseif (isset($this->garantia)) { $this->nm_limpa_alfa($this->garantia); }
              if     (isset($NM_val_form) && isset($NM_val_form['tiempo_garantia'])) { $this->tiempo_garantia = $NM_val_form['tiempo_garantia']; }
              elseif (isset($this->tiempo_garantia)) { $this->nm_limpa_alfa($this->tiempo_garantia); }
              if     (isset($NM_val_form) && isset($NM_val_form['poliza'])) { $this->poliza = $NM_val_form['poliza']; }
              elseif (isset($this->poliza)) { $this->nm_limpa_alfa($this->poliza); }
              if     (isset($NM_val_form) && isset($NM_val_form['numero_p'])) { $this->numero_p = $NM_val_form['numero_p']; }
              elseif (isset($this->numero_p)) { $this->nm_limpa_alfa($this->numero_p); }
              if     (isset($NM_val_form) && isset($NM_val_form['empresa_p'])) { $this->empresa_p = $NM_val_form['empresa_p']; }
              elseif (isset($this->empresa_p)) { $this->nm_limpa_alfa($this->empresa_p); }
              if     (isset($NM_val_form) && isset($NM_val_form['tiempo_poliza'])) { $this->tiempo_poliza = $NM_val_form['tiempo_poliza']; }
              elseif (isset($this->tiempo_poliza)) { $this->nm_limpa_alfa($this->tiempo_poliza); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_poliza'])) { $this->valor_poliza = $NM_val_form['valor_poliza']; }
              elseif (isset($this->valor_poliza)) { $this->nm_limpa_alfa($this->valor_poliza); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_compra'])) { $this->valor_compra = $NM_val_form['valor_compra']; }
              elseif (isset($this->valor_compra)) { $this->nm_limpa_alfa($this->valor_compra); }
              if     (isset($NM_val_form) && isset($NM_val_form['depre_acu'])) { $this->depre_acu = $NM_val_form['depre_acu']; }
              elseif (isset($this->depre_acu)) { $this->nm_limpa_alfa($this->depre_acu); }
              if     (isset($NM_val_form) && isset($NM_val_form['valori_acu'])) { $this->valori_acu = $NM_val_form['valori_acu']; }
              elseif (isset($this->valori_acu)) { $this->nm_limpa_alfa($this->valori_acu); }
              if     (isset($NM_val_form) && isset($NM_val_form['deteri_acu'])) { $this->deteri_acu = $NM_val_form['deteri_acu']; }
              elseif (isset($this->deteri_acu)) { $this->nm_limpa_alfa($this->deteri_acu); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_neto'])) { $this->valor_neto = $NM_val_form['valor_neto']; }
              elseif (isset($this->valor_neto)) { $this->nm_limpa_alfa($this->valor_neto); }
              if     (isset($NM_val_form) && isset($NM_val_form['depre_acu_tri'])) { $this->depre_acu_tri = $NM_val_form['depre_acu_tri']; }
              elseif (isset($this->depre_acu_tri)) { $this->nm_limpa_alfa($this->depre_acu_tri); }
              if     (isset($NM_val_form) && isset($NM_val_form['valori_acu_tri'])) { $this->valori_acu_tri = $NM_val_form['valori_acu_tri']; }
              elseif (isset($this->valori_acu_tri)) { $this->nm_limpa_alfa($this->valori_acu_tri); }
              if     (isset($NM_val_form) && isset($NM_val_form['deteri_acu_tri'])) { $this->deteri_acu_tri = $NM_val_form['deteri_acu_tri']; }
              elseif (isset($this->deteri_acu_tri)) { $this->nm_limpa_alfa($this->deteri_acu_tri); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_neto_tri'])) { $this->valor_neto_tri = $NM_val_form['valor_neto_tri']; }
              elseif (isset($this->valor_neto_tri)) { $this->nm_limpa_alfa($this->valor_neto_tri); }
              if     (isset($NM_val_form) && isset($NM_val_form['metodo'])) { $this->metodo = $NM_val_form['metodo']; }
              elseif (isset($this->metodo)) { $this->nm_limpa_alfa($this->metodo); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_producto'])) { $this->id_producto = $NM_val_form['id_producto']; }
              elseif (isset($this->id_producto)) { $this->nm_limpa_alfa($this->id_producto); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_pro_act'])) { $this->id_pro_act = $NM_val_form['id_pro_act']; }
              elseif (isset($this->id_pro_act)) { $this->nm_limpa_alfa($this->id_pro_act); }
              if     (isset($NM_val_form) && isset($NM_val_form['centrocosto'])) { $this->centrocosto = $NM_val_form['centrocosto']; }
              elseif (isset($this->centrocosto)) { $this->nm_limpa_alfa($this->centrocosto); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado_act'])) { $this->estado_act = $NM_val_form['estado_act']; }
              elseif (isset($this->estado_act)) { $this->nm_limpa_alfa($this->estado_act); }
              if     (isset($NM_val_form) && isset($NM_val_form['estado'])) { $this->estado = $NM_val_form['estado']; }
              elseif (isset($this->estado)) { $this->nm_limpa_alfa($this->estado); }
              if     (isset($NM_val_form) && isset($NM_val_form['state'])) { $this->state = $NM_val_form['state']; }
              elseif (isset($this->state)) { $this->nm_limpa_alfa($this->state); }
              if     (isset($NM_val_form) && isset($NM_val_form['forence'])) { $this->forence = $NM_val_form['forence']; }
              elseif (isset($this->forence)) { $this->nm_limpa_alfa($this->forence); }
              if     (isset($NM_val_form) && isset($NM_val_form['hijos'])) { $this->hijos = $NM_val_form['hijos']; }
              elseif (isset($this->hijos)) { $this->nm_limpa_alfa($this->hijos); }
              if     (isset($NM_val_form) && isset($NM_val_form['histo'])) { $this->histo = $NM_val_form['histo']; }
              elseif (isset($this->histo)) { $this->nm_limpa_alfa($this->histo); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp'])) { $this->resp = $NM_val_form['resp']; }
              elseif (isset($this->resp)) { $this->nm_limpa_alfa($this->resp); }
              if     (isset($NM_val_form) && isset($NM_val_form['tributario'])) { $this->tributario = $NM_val_form['tributario']; }
              elseif (isset($this->tributario)) { $this->nm_limpa_alfa($this->tributario); }
              if     (isset($NM_val_form) && isset($NM_val_form['histo2'])) { $this->histo2 = $NM_val_form['histo2']; }
              elseif (isset($this->histo2)) { $this->nm_limpa_alfa($this->histo2); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('tipo_de_activo', 'producto', 'id_producto', 'id_pro_act', 'valor_compra', 'f_compra', 'proveedor', 'centrocosto', 'estado_act', 'metodo', 'garantia', 'tiempo_garantia', 'state', 'poliza', 'numero_p', 'empresa_p', 'tiempo_poliza', 'valor_poliza', 'depre_acu', 'valori_acu', 'deteri_acu', 'valor_neto', 'depre_acu_tri', 'valori_acu_tri', 'deteri_acu_tri', 'valor_neto_tri', 'forence', 'tributario', 'resp', 'hijos', 'estado', 'id', 'histo', 'histo2'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
              $this->nm_converte_datas();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['decimal_db'] == ",") 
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
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id_pro_act = '" . $this->id_pro_act . "'";
              $Cmd_Unique = str_replace("'null'", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace("#null#", "null", $Cmd_Unique) ; 
              $Cmd_Unique = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $Cmd_Unique) ; 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $Cmd_Unique;
              $rsUni = $this->Db->Execute($Cmd_Unique);
              if (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_inst_uniq'] . " Codigo"); 
                  $this->nmgp_opcao = "nada"; 
                  $GLOBALS["erro_incl"] = 1; 
                  $aInsertOk[] = 'id_pro_act';
              }
              $rsUni->Close();
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_activo_fijo_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state) VALUES ($this->producto, $this->proveedor, $this->tipo_de_activo, $this->garantia, $this->tiempo_garantia, $this->poliza, $this->numero_p, $this->empresa_p, $this->tiempo_poliza, $this->valor_poliza, $this->valor_compra, $this->depre_acu, $this->valori_acu, $this->deteri_acu, $this->valor_neto, $this->depre_acu_tri, $this->valori_acu_tri, $this->deteri_acu_tri, $this->valor_neto_tri, $this->metodo, '$this->id_producto', '$this->id_pro_act', $this->centrocosto, #$this->f_compra#, $this->estado_act, $this->estado, $this->state)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state) VALUES (" . $NM_seq_auto . "$this->producto, $this->proveedor, $this->tipo_de_activo, $this->garantia, $this->tiempo_garantia, $this->poliza, $this->numero_p, $this->empresa_p, $this->tiempo_poliza, $this->valor_poliza, $this->valor_compra, $this->depre_acu, $this->valori_acu, $this->deteri_acu, $this->valor_neto, $this->depre_acu_tri, $this->valori_acu_tri, $this->deteri_acu_tri, $this->valor_neto_tri, $this->metodo, '$this->id_producto', '$this->id_pro_act', $this->centrocosto, " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", $this->estado_act, $this->estado, $this->state)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state) VALUES (" . $NM_seq_auto . "$this->producto, $this->proveedor, $this->tipo_de_activo, $this->garantia, $this->tiempo_garantia, $this->poliza, $this->numero_p, $this->empresa_p, $this->tiempo_poliza, $this->valor_poliza, $this->valor_compra, $this->depre_acu, $this->valori_acu, $this->deteri_acu, $this->valor_neto, $this->depre_acu_tri, $this->valori_acu_tri, $this->deteri_acu_tri, $this->valor_neto_tri, $this->metodo, '$this->id_producto', '$this->id_pro_act', $this->centrocosto, " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", $this->estado_act, $this->estado, $this->state)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state) VALUES (" . $NM_seq_auto . "$this->producto, $this->proveedor, $this->tipo_de_activo, $this->garantia, $this->tiempo_garantia, $this->poliza, $this->numero_p, $this->empresa_p, $this->tiempo_poliza, $this->valor_poliza, $this->valor_compra, $this->depre_acu, $this->valori_acu, $this->deteri_acu, $this->valor_neto, $this->depre_acu_tri, $this->valori_acu_tri, $this->deteri_acu_tri, $this->valor_neto_tri, $this->metodo, '$this->id_producto', '$this->id_pro_act', $this->centrocosto, " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", $this->estado_act, $this->estado, $this->state)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state) VALUES (" . $NM_seq_auto . "$this->producto, $this->proveedor, $this->tipo_de_activo, $this->garantia, $this->tiempo_garantia, $this->poliza, $this->numero_p, $this->empresa_p, $this->tiempo_poliza, $this->valor_poliza, $this->valor_compra, $this->depre_acu, $this->valori_acu, $this->deteri_acu, $this->valor_neto, $this->depre_acu_tri, $this->valori_acu_tri, $this->deteri_acu_tri, $this->valor_neto_tri, $this->metodo, '$this->id_producto', '$this->id_pro_act', $this->centrocosto, EXTEND('$this->f_compra', YEAR TO DAY), $this->estado_act, $this->estado, $this->state)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state) VALUES (" . $NM_seq_auto . "$this->producto, $this->proveedor, $this->tipo_de_activo, $this->garantia, $this->tiempo_garantia, $this->poliza, $this->numero_p, $this->empresa_p, $this->tiempo_poliza, $this->valor_poliza, $this->valor_compra, $this->depre_acu, $this->valori_acu, $this->deteri_acu, $this->valor_neto, $this->depre_acu_tri, $this->valori_acu_tri, $this->deteri_acu_tri, $this->valor_neto_tri, $this->metodo, '$this->id_producto', '$this->id_pro_act', $this->centrocosto, " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", $this->estado_act, $this->estado, $this->state)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state) VALUES (" . $NM_seq_auto . "$this->producto, $this->proveedor, $this->tipo_de_activo, $this->garantia, $this->tiempo_garantia, $this->poliza, $this->numero_p, $this->empresa_p, $this->tiempo_poliza, $this->valor_poliza, $this->valor_compra, $this->depre_acu, $this->valori_acu, $this->deteri_acu, $this->valor_neto, $this->depre_acu_tri, $this->valori_acu_tri, $this->deteri_acu_tri, $this->valor_neto_tri, $this->metodo, '$this->id_producto', '$this->id_pro_act', $this->centrocosto, " . $this->Ini->date_delim . $this->f_compra . $this->Ini->date_delim1 . ", $this->estado_act, $this->estado, $this->state)"; 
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
                              form_activo_fijo_mob_pack_ajax_response();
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
                          form_activo_fijo_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->id =  $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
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
                  $this->id = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              $this->nmgp_botoes['fina'] = "on";
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->id = substr($this->Db->qstr($this->id), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_activo = " . $this->id . "";
              $this->form_activo_fijo_niif_mob->ini_controle();
              if ($this->form_activo_fijo_niif_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_activo_fijo_niif_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_activo = " . $this->id . "";
              $this->form_activo_fijo_hijo_mob->ini_controle();
              if ($this->form_activo_fijo_hijo_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_activo_fijo_hijo_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_act = " . $this->id . "";
              $this->form_activo_histo_depre_mob->ini_controle();
              if ($this->form_activo_histo_depre_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_activo_histo_depre_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_act = " . $this->id . "";
              $this->form_activo_fijo_responsable_mob->ini_controle();
              if ($this->form_activo_fijo_responsable_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_activo_fijo_responsable_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_activo = " . $this->id . "";
              $this->form_activo_fijo_tributario_mob->ini_controle();
              if ($this->form_activo_fijo_tributario_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_activo_fijo_tributario_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_act = " . $this->id . "";
              $this->form_activo_histo_depre_tri_mob->ini_controle();
              if ($this->form_activo_histo_depre_tri_mob->temRegistros($sDetailWhere))
              {
                  if (!$this->form_activo_histo_depre_tri_mob->deletaRegistros($sDetailWhere))
                  {
                      $bDelecaoOk = false;
                      $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
                  }
              }
          }

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where id = $this->id "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where id = $this->id "); 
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
                          form_activo_fijo_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']);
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['parms'] = "id?#?$this->id?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->id = substr($this->Db->qstr($this->id), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->id)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->id) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_activo_fijo_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] = $qt_geral_reg_form_activo_fijo_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->id))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "id < $this->id "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "id < $this->id "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "id < $this->id "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "id < $this->id "; 
              }
              else  
              {
                  $Key_Where = "id < $this->id "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_activo_fijo_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] > $qt_geral_reg_form_activo_fijo_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] = $qt_geral_reg_form_activo_fijo_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] = $qt_geral_reg_form_activo_fijo_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT id, producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, str_replace (convert(char(10),f_compra,102), '.', '-') + ' ' + convert(char(8),f_compra,20), estado_act, estado, state from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT id, producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, convert(char(23),f_compra,121), estado_act, estado, state from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT id, producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT id, producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, EXTEND(f_compra, YEAR TO DAY), estado_act, estado, state from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT id, producto, proveedor, tipo_de_activo, garantia, tiempo_garantia, poliza, numero_p, empresa_p, tiempo_poliza, valor_poliza, valor_compra, depre_acu, valori_acu, deteri_acu, valor_neto, depre_acu_tri, valori_acu_tri, deteri_acu_tri, valor_neto_tri, metodo, id_producto, id_pro_act, centrocosto, f_compra, estado_act, estado, state from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "id = $this->id"; 
              }  
              else  
              {
                  $aWhere[] = "id = $this->id"; 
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
          $sc_order_by = "id";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['fina'] = $this->nmgp_botoes['fina'] = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter'] = true;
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
              $this->NM_ajax_info['buttonDisplay']['fina'] = $this->nmgp_botoes['fina'] = "off";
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
              $this->id = $rs->fields[0] ; 
              $this->nmgp_dados_select['id'] = $this->id;
              $this->producto = $rs->fields[1] ; 
              $this->nmgp_dados_select['producto'] = $this->producto;
              $this->proveedor = $rs->fields[2] ; 
              $this->nmgp_dados_select['proveedor'] = $this->proveedor;
              $this->tipo_de_activo = $rs->fields[3] ; 
              $this->nmgp_dados_select['tipo_de_activo'] = $this->tipo_de_activo;
              $this->garantia = $rs->fields[4] ; 
              $this->nmgp_dados_select['garantia'] = $this->garantia;
              $this->tiempo_garantia = $rs->fields[5] ; 
              $this->nmgp_dados_select['tiempo_garantia'] = $this->tiempo_garantia;
              $this->poliza = $rs->fields[6] ; 
              $this->nmgp_dados_select['poliza'] = $this->poliza;
              $this->numero_p = $rs->fields[7] ; 
              $this->nmgp_dados_select['numero_p'] = $this->numero_p;
              $this->empresa_p = $rs->fields[8] ; 
              $this->nmgp_dados_select['empresa_p'] = $this->empresa_p;
              $this->tiempo_poliza = $rs->fields[9] ; 
              $this->nmgp_dados_select['tiempo_poliza'] = $this->tiempo_poliza;
              $this->valor_poliza = $rs->fields[10] ; 
              $this->nmgp_dados_select['valor_poliza'] = $this->valor_poliza;
              $this->valor_compra = $rs->fields[11] ; 
              $this->nmgp_dados_select['valor_compra'] = $this->valor_compra;
              $this->depre_acu = $rs->fields[12] ; 
              $this->nmgp_dados_select['depre_acu'] = $this->depre_acu;
              $this->valori_acu = $rs->fields[13] ; 
              $this->nmgp_dados_select['valori_acu'] = $this->valori_acu;
              $this->deteri_acu = $rs->fields[14] ; 
              $this->nmgp_dados_select['deteri_acu'] = $this->deteri_acu;
              $this->valor_neto = $rs->fields[15] ; 
              $this->nmgp_dados_select['valor_neto'] = $this->valor_neto;
              $this->depre_acu_tri = $rs->fields[16] ; 
              $this->nmgp_dados_select['depre_acu_tri'] = $this->depre_acu_tri;
              $this->valori_acu_tri = $rs->fields[17] ; 
              $this->nmgp_dados_select['valori_acu_tri'] = $this->valori_acu_tri;
              $this->deteri_acu_tri = $rs->fields[18] ; 
              $this->nmgp_dados_select['deteri_acu_tri'] = $this->deteri_acu_tri;
              $this->valor_neto_tri = $rs->fields[19] ; 
              $this->nmgp_dados_select['valor_neto_tri'] = $this->valor_neto_tri;
              $this->metodo = $rs->fields[20] ; 
              $this->nmgp_dados_select['metodo'] = $this->metodo;
              $this->id_producto = $rs->fields[21] ; 
              $this->nmgp_dados_select['id_producto'] = $this->id_producto;
              $this->id_pro_act = $rs->fields[22] ; 
              $this->nmgp_dados_select['id_pro_act'] = $this->id_pro_act;
              $this->centrocosto = $rs->fields[23] ; 
              $this->nmgp_dados_select['centrocosto'] = $this->centrocosto;
              $this->f_compra = $rs->fields[24] ; 
              $this->nmgp_dados_select['f_compra'] = $this->f_compra;
              $this->estado_act = $rs->fields[25] ; 
              $this->nmgp_dados_select['estado_act'] = $this->estado_act;
              $this->estado = $rs->fields[26] ; 
              $this->nmgp_dados_select['estado'] = $this->estado;
              $this->state = $rs->fields[27] ; 
              $this->nmgp_dados_select['state'] = $this->state;
              $this->forence = $rs->fields[28] ; 
              $this->nmgp_dados_select['forence'] = $this->forence;
              $this->hijos = $rs->fields[29] ; 
              $this->nmgp_dados_select['hijos'] = $this->hijos;
              $this->histo = $rs->fields[30] ; 
              $this->nmgp_dados_select['histo'] = $this->histo;
              $this->resp = $rs->fields[31] ; 
              $this->nmgp_dados_select['resp'] = $this->resp;
              $this->tributario = $rs->fields[32] ; 
              $this->nmgp_dados_select['tributario'] = $this->tributario;
              $this->histo2 = $rs->fields[33] ; 
              $this->nmgp_dados_select['histo2'] = $this->histo2;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->id = (string)$this->id; 
              $this->producto = (string)$this->producto; 
              $this->proveedor = (string)$this->proveedor; 
              $this->tipo_de_activo = (string)$this->tipo_de_activo; 
              $this->garantia = (string)$this->garantia; 
              $this->tiempo_garantia = (string)$this->tiempo_garantia; 
              $this->poliza = (string)$this->poliza; 
              $this->numero_p = (string)$this->numero_p; 
              $this->empresa_p = (string)$this->empresa_p; 
              $this->tiempo_poliza = (string)$this->tiempo_poliza; 
              $this->valor_poliza = (string)$this->valor_poliza; 
              $this->valor_compra = (string)$this->valor_compra; 
              $this->depre_acu = (string)$this->depre_acu; 
              $this->valori_acu = (string)$this->valori_acu; 
              $this->deteri_acu = (string)$this->deteri_acu; 
              $this->valor_neto = (string)$this->valor_neto; 
              $this->depre_acu_tri = (string)$this->depre_acu_tri; 
              $this->valori_acu_tri = (string)$this->valori_acu_tri; 
              $this->deteri_acu_tri = (string)$this->deteri_acu_tri; 
              $this->valor_neto_tri = (string)$this->valor_neto_tri; 
              $this->metodo = (string)$this->metodo; 
              $this->centrocosto = (string)$this->centrocosto; 
              $this->estado_act = (string)$this->estado_act; 
              $this->estado = (string)$this->estado; 
              $this->state = (string)$this->state; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['parms'] = "id?#?$this->id?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['reg_start'] < $qt_geral_reg_form_activo_fijo_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao']   = '';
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
              $this->id = "";  
              $this->nmgp_dados_form["id"] = $this->id;
              $this->producto = "";  
              $this->nmgp_dados_form["producto"] = $this->producto;
              $this->proveedor = "";  
              $this->nmgp_dados_form["proveedor"] = $this->proveedor;
              $this->tipo_de_activo = "";  
              $this->nmgp_dados_form["tipo_de_activo"] = $this->tipo_de_activo;
              $this->garantia = "";  
              $this->nmgp_dados_form["garantia"] = $this->garantia;
              $this->tiempo_garantia = "";  
              $this->nmgp_dados_form["tiempo_garantia"] = $this->tiempo_garantia;
              $this->poliza = "";  
              $this->nmgp_dados_form["poliza"] = $this->poliza;
              $this->numero_p = "";  
              $this->nmgp_dados_form["numero_p"] = $this->numero_p;
              $this->empresa_p = "";  
              $this->nmgp_dados_form["empresa_p"] = $this->empresa_p;
              $this->tiempo_poliza = "";  
              $this->nmgp_dados_form["tiempo_poliza"] = $this->tiempo_poliza;
              $this->valor_poliza = "";  
              $this->nmgp_dados_form["valor_poliza"] = $this->valor_poliza;
              $this->valor_compra = "";  
              $this->nmgp_dados_form["valor_compra"] = $this->valor_compra;
              $this->depre_acu = "";  
              $this->nmgp_dados_form["depre_acu"] = $this->depre_acu;
              $this->valori_acu = "";  
              $this->nmgp_dados_form["valori_acu"] = $this->valori_acu;
              $this->deteri_acu = "";  
              $this->nmgp_dados_form["deteri_acu"] = $this->deteri_acu;
              $this->valor_neto = "";  
              $this->nmgp_dados_form["valor_neto"] = $this->valor_neto;
              $this->depre_acu_tri = "";  
              $this->nmgp_dados_form["depre_acu_tri"] = $this->depre_acu_tri;
              $this->valori_acu_tri = "";  
              $this->nmgp_dados_form["valori_acu_tri"] = $this->valori_acu_tri;
              $this->deteri_acu_tri = "";  
              $this->nmgp_dados_form["deteri_acu_tri"] = $this->deteri_acu_tri;
              $this->valor_neto_tri = "";  
              $this->nmgp_dados_form["valor_neto_tri"] = $this->valor_neto_tri;
              $this->metodo = "";  
              $this->nmgp_dados_form["metodo"] = $this->metodo;
              $this->id_producto = "";  
              $this->nmgp_dados_form["id_producto"] = $this->id_producto;
              $this->id_pro_act = "";  
              $this->nmgp_dados_form["id_pro_act"] = $this->id_pro_act;
              $this->centrocosto = "";  
              $this->nmgp_dados_form["centrocosto"] = $this->centrocosto;
              $this->f_compra = "";  
              $this->f_compra_hora = "" ;  
              $this->nmgp_dados_form["f_compra"] = $this->f_compra;
              $this->estado_act = "";  
              $this->nmgp_dados_form["estado_act"] = $this->estado_act;
              $this->estado = "";  
              $this->nmgp_dados_form["estado"] = $this->estado;
              $this->state = "";  
              $this->nmgp_dados_form["state"] = $this->state;
              $this->forence = "";  
              $this->nmgp_dados_form["forence"] = $this->forence;
              $this->hijos = "";  
              $this->nmgp_dados_form["hijos"] = $this->hijos;
              $this->histo = "";  
              $this->nmgp_dados_form["histo"] = $this->histo;
              $this->resp = "";  
              $this->nmgp_dados_form["resp"] = $this->resp;
              $this->tributario = "";  
              $this->nmgp_dados_form["tributario"] = $this->tributario;
              $this->histo2 = "";  
              $this->nmgp_dados_form["histo2"] = $this->histo2;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_select'];
                  $this->producto = $this->nmgp_dados_select['producto'];  
                  $this->proveedor = $this->nmgp_dados_select['proveedor'];  
                  $this->tipo_de_activo = $this->nmgp_dados_select['tipo_de_activo'];  
                  $this->garantia = $this->nmgp_dados_select['garantia'];  
                  $this->tiempo_garantia = $this->nmgp_dados_select['tiempo_garantia'];  
                  $this->poliza = $this->nmgp_dados_select['poliza'];  
                  $this->numero_p = $this->nmgp_dados_select['numero_p'];  
                  $this->empresa_p = $this->nmgp_dados_select['empresa_p'];  
                  $this->tiempo_poliza = $this->nmgp_dados_select['tiempo_poliza'];  
                  $this->valor_poliza = $this->nmgp_dados_select['valor_poliza'];  
                  $this->valor_compra = $this->nmgp_dados_select['valor_compra'];  
                  $this->depre_acu = $this->nmgp_dados_select['depre_acu'];  
                  $this->valori_acu = $this->nmgp_dados_select['valori_acu'];  
                  $this->deteri_acu = $this->nmgp_dados_select['deteri_acu'];  
                  $this->valor_neto = $this->nmgp_dados_select['valor_neto'];  
                  $this->depre_acu_tri = $this->nmgp_dados_select['depre_acu_tri'];  
                  $this->valori_acu_tri = $this->nmgp_dados_select['valori_acu_tri'];  
                  $this->deteri_acu_tri = $this->nmgp_dados_select['deteri_acu_tri'];  
                  $this->valor_neto_tri = $this->nmgp_dados_select['valor_neto_tri'];  
                  $this->metodo = $this->nmgp_dados_select['metodo'];  
                  $this->id_producto = $this->nmgp_dados_select['id_producto'];  
                  $this->id_pro_act = $this->nmgp_dados_select['id_pro_act'];  
                  $this->centrocosto = $this->nmgp_dados_select['centrocosto'];  
                  $this->f_compra = $this->nmgp_dados_select['f_compra'];  
                  $this->estado_act = $this->nmgp_dados_select['estado_act'];  
                  $this->estado = $this->nmgp_dados_select['estado'];  
                  $this->state = $this->nmgp_dados_select['state'];  
                  $this->forence = $this->nmgp_dados_select['forence'];  
                  $this->hijos = $this->nmgp_dados_select['hijos'];  
                  $this->histo = $this->nmgp_dados_select['histo'];  
                  $this->resp = $this->nmgp_dados_select['resp'];  
                  $this->tributario = $this->nmgp_dados_select['tributario'];  
                  $this->histo2 = $this->nmgp_dados_select['histo2'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_niif_mob_script_case_init'] ]['form_activo_fijo_niif_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_tributario_mob_script_case_init'] ]['form_activo_fijo_tributario_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_responsable_mob_script_case_init'] ]['form_activo_fijo_responsable_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_fijo_hijo_mob_script_case_init'] ]['form_activo_fijo_hijo_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_mob_script_case_init'] ]['form_activo_histo_depre_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['form_activo_histo_depre_tri_mob_script_case_init'] ]['form_activo_histo_depre_tri_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
  }
// 
//-- 
   function nm_db_retorna($str_where_param = '') 
   {  
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $str_where_filter = ('' != $str_where_param) ? ' and ' . $str_where_param : '';
     if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " where id < $this->id" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " where id > $this->id" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(id) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->id = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['id'] =  $this->id;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dados_select'];
           $this->SC_log_arr['fields']['producto']['0'] =  $nmgp_dados_select['producto'];
           $this->SC_log_arr['fields']['proveedor']['0'] =  $nmgp_dados_select['proveedor'];
           $this->SC_log_arr['fields']['tipo_de_activo']['0'] =  $nmgp_dados_select['tipo_de_activo'];
           $this->SC_log_arr['fields']['garantia']['0'] =  $nmgp_dados_select['garantia'];
           $this->SC_log_arr['fields']['tiempo_garantia']['0'] =  $nmgp_dados_select['tiempo_garantia'];
           $this->SC_log_arr['fields']['poliza']['0'] =  $nmgp_dados_select['poliza'];
           $this->SC_log_arr['fields']['numero_p']['0'] =  $nmgp_dados_select['numero_p'];
           $this->SC_log_arr['fields']['empresa_p']['0'] =  $nmgp_dados_select['empresa_p'];
           $this->SC_log_arr['fields']['tiempo_poliza']['0'] =  $nmgp_dados_select['tiempo_poliza'];
           $this->SC_log_arr['fields']['valor_poliza']['0'] =  $nmgp_dados_select['valor_poliza'];
           $this->SC_log_arr['fields']['valor_compra']['0'] =  $nmgp_dados_select['valor_compra'];
           $this->SC_log_arr['fields']['depre_acu']['0'] =  $nmgp_dados_select['depre_acu'];
           $this->SC_log_arr['fields']['valori_acu']['0'] =  $nmgp_dados_select['valori_acu'];
           $this->SC_log_arr['fields']['deteri_acu']['0'] =  $nmgp_dados_select['deteri_acu'];
           $this->SC_log_arr['fields']['valor_neto']['0'] =  $nmgp_dados_select['valor_neto'];
           $this->SC_log_arr['fields']['depre_acu_tri']['0'] =  $nmgp_dados_select['depre_acu_tri'];
           $this->SC_log_arr['fields']['valori_acu_tri']['0'] =  $nmgp_dados_select['valori_acu_tri'];
           $this->SC_log_arr['fields']['deteri_acu_tri']['0'] =  $nmgp_dados_select['deteri_acu_tri'];
           $this->SC_log_arr['fields']['valor_neto_tri']['0'] =  $nmgp_dados_select['valor_neto_tri'];
           $this->SC_log_arr['fields']['metodo']['0'] =  $nmgp_dados_select['metodo'];
           $this->SC_log_arr['fields']['id_producto']['0'] =  $nmgp_dados_select['id_producto'];
           $this->SC_log_arr['fields']['id_pro_act']['0'] =  $nmgp_dados_select['id_pro_act'];
           $this->SC_log_arr['fields']['centrocosto']['0'] =  $nmgp_dados_select['centrocosto'];
           $this->SC_log_arr['fields']['f_compra']['0'] =  $nmgp_dados_select['f_compra'];
           $this->SC_log_arr['fields']['estado_act']['0'] =  $nmgp_dados_select['estado_act'];
           $this->SC_log_arr['fields']['estado']['0'] =  $nmgp_dados_select['estado'];
           $this->SC_log_arr['fields']['state']['0'] =  $nmgp_dados_select['state'];
           $this->SC_log_arr['fields']['forence']['0'] =  $nmgp_dados_select['forence'];
           $this->SC_log_arr['fields']['hijos']['0'] =  $nmgp_dados_select['hijos'];
           $this->SC_log_arr['fields']['histo']['0'] =  $nmgp_dados_select['histo'];
           $this->SC_log_arr['fields']['resp']['0'] =  $nmgp_dados_select['resp'];
           $this->SC_log_arr['fields']['tributario']['0'] =  $nmgp_dados_select['tributario'];
           $this->SC_log_arr['fields']['histo2']['0'] =  $nmgp_dados_select['histo2'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['producto']['1'] =  $this->producto;
       $this->SC_log_arr['fields']['proveedor']['1'] =  $this->proveedor;
       $this->SC_log_arr['fields']['tipo_de_activo']['1'] =  $this->tipo_de_activo;
       $this->SC_log_arr['fields']['garantia']['1'] =  $this->garantia;
       $this->SC_log_arr['fields']['tiempo_garantia']['1'] =  $this->tiempo_garantia;
       $this->SC_log_arr['fields']['poliza']['1'] =  $this->poliza;
       $this->SC_log_arr['fields']['numero_p']['1'] =  $this->numero_p;
       $this->SC_log_arr['fields']['empresa_p']['1'] =  $this->empresa_p;
       $this->SC_log_arr['fields']['tiempo_poliza']['1'] =  $this->tiempo_poliza;
       $this->SC_log_arr['fields']['valor_poliza']['1'] =  $this->valor_poliza;
       $this->SC_log_arr['fields']['valor_compra']['1'] =  $this->valor_compra;
       $this->SC_log_arr['fields']['depre_acu']['1'] =  $this->depre_acu;
       $this->SC_log_arr['fields']['valori_acu']['1'] =  $this->valori_acu;
       $this->SC_log_arr['fields']['deteri_acu']['1'] =  $this->deteri_acu;
       $this->SC_log_arr['fields']['valor_neto']['1'] =  $this->valor_neto;
       $this->SC_log_arr['fields']['depre_acu_tri']['1'] =  $this->depre_acu_tri;
       $this->SC_log_arr['fields']['valori_acu_tri']['1'] =  $this->valori_acu_tri;
       $this->SC_log_arr['fields']['deteri_acu_tri']['1'] =  $this->deteri_acu_tri;
       $this->SC_log_arr['fields']['valor_neto_tri']['1'] =  $this->valor_neto_tri;
       $this->SC_log_arr['fields']['metodo']['1'] =  $this->metodo;
       $this->SC_log_arr['fields']['id_producto']['1'] =  $this->id_producto;
       $this->SC_log_arr['fields']['id_pro_act']['1'] =  $this->id_pro_act;
       $this->SC_log_arr['fields']['centrocosto']['1'] =  $this->centrocosto;
       $this->SC_log_arr['fields']['f_compra']['1'] =  $this->f_compra;
       $this->SC_log_arr['fields']['estado_act']['1'] =  $this->estado_act;
       $this->SC_log_arr['fields']['estado']['1'] =  $this->estado;
       $this->SC_log_arr['fields']['state']['1'] =  $this->state;
       $this->SC_log_arr['fields']['forence']['1'] =  $this->forence;
       $this->SC_log_arr['fields']['hijos']['1'] =  $this->hijos;
       $this->SC_log_arr['fields']['histo']['1'] =  $this->histo;
       $this->SC_log_arr['fields']['resp']['1'] =  $this->resp;
       $this->SC_log_arr['fields']['tributario']['1'] =  $this->tributario;
       $this->SC_log_arr['fields']['histo2']['1'] =  $this->histo2;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function garantia_onClick()
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
$original_garantia = $this->garantia;
$original_tiempo_garantia = $this->tiempo_garantia;

if($this->garantia  == 0){
	$this->nmgp_cmp_hidden["tiempo_garantia"] = "off"; $this->NM_ajax_info['fieldDisplay']['tiempo_garantia'] = 'off';
}else{
	$this->nmgp_cmp_hidden["tiempo_garantia"] = "on"; $this->NM_ajax_info['fieldDisplay']['tiempo_garantia'] = 'on';
}


$modificado_garantia = $this->garantia;
$modificado_tiempo_garantia = $this->tiempo_garantia;
$this->nm_formatar_campos('garantia', 'tiempo_garantia');
if ($original_garantia !== $modificado_garantia || isset($this->nmgp_cmp_readonly['garantia']) || (isset($bFlagRead_garantia) && $bFlagRead_garantia))
{
    $this->ajax_return_values_garantia(true);
}
if ($original_tiempo_garantia !== $modificado_tiempo_garantia || isset($this->nmgp_cmp_readonly['tiempo_garantia']) || (isset($bFlagRead_tiempo_garantia) && $bFlagRead_tiempo_garantia))
{
    $this->ajax_return_values_tiempo_garantia(true);
}
form_activo_fijo_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function poliza_onClick()
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
$original_poliza = $this->poliza;
$original_tiempo_poliza = $this->tiempo_poliza;
$original_valor_poliza = $this->valor_poliza;
$original_numero_p = $this->numero_p;
$original_empresa_p = $this->empresa_p;

if($this->poliza  == 0){
	$this->nmgp_cmp_hidden["tiempo_poliza"] = "off"; $this->NM_ajax_info['fieldDisplay']['tiempo_poliza'] = 'off';
	$this->nmgp_cmp_hidden["valor_poliza"] = "off"; $this->NM_ajax_info['fieldDisplay']['valor_poliza'] = 'off';
	$this->nmgp_cmp_hidden["numero_p"] = "off"; $this->NM_ajax_info['fieldDisplay']['numero_p'] = 'off';
	$this->nmgp_cmp_hidden["empresa_p"] = "off"; $this->NM_ajax_info['fieldDisplay']['empresa_p'] = 'off';
}else{
	$this->nmgp_cmp_hidden["tiempo_poliza"] = "on"; $this->NM_ajax_info['fieldDisplay']['tiempo_poliza'] = 'on';
	$this->nmgp_cmp_hidden["valor_poliza"] = "on"; $this->NM_ajax_info['fieldDisplay']['valor_poliza'] = 'on';
	$this->nmgp_cmp_hidden["numero_p"] = "on"; $this->NM_ajax_info['fieldDisplay']['numero_p'] = 'on';
	$this->nmgp_cmp_hidden["empresa_p"] = "on"; $this->NM_ajax_info['fieldDisplay']['empresa_p'] = 'on';
}

$modificado_poliza = $this->poliza;
$modificado_tiempo_poliza = $this->tiempo_poliza;
$modificado_valor_poliza = $this->valor_poliza;
$modificado_numero_p = $this->numero_p;
$modificado_empresa_p = $this->empresa_p;
$this->nm_formatar_campos('poliza', 'tiempo_poliza', 'valor_poliza', 'numero_p', 'empresa_p');
if ($original_poliza !== $modificado_poliza || isset($this->nmgp_cmp_readonly['poliza']) || (isset($bFlagRead_poliza) && $bFlagRead_poliza))
{
    $this->ajax_return_values_poliza(true);
}
if ($original_tiempo_poliza !== $modificado_tiempo_poliza || isset($this->nmgp_cmp_readonly['tiempo_poliza']) || (isset($bFlagRead_tiempo_poliza) && $bFlagRead_tiempo_poliza))
{
    $this->ajax_return_values_tiempo_poliza(true);
}
if ($original_valor_poliza !== $modificado_valor_poliza || isset($this->nmgp_cmp_readonly['valor_poliza']) || (isset($bFlagRead_valor_poliza) && $bFlagRead_valor_poliza))
{
    $this->ajax_return_values_valor_poliza(true);
}
if ($original_numero_p !== $modificado_numero_p || isset($this->nmgp_cmp_readonly['numero_p']) || (isset($bFlagRead_numero_p) && $bFlagRead_numero_p))
{
    $this->ajax_return_values_numero_p(true);
}
if ($original_empresa_p !== $modificado_empresa_p || isset($this->nmgp_cmp_readonly['empresa_p']) || (isset($bFlagRead_empresa_p) && $bFlagRead_empresa_p))
{
    $this->ajax_return_values_empresa_p(true);
}
form_activo_fijo_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function retefuente_asientos_compra($tipo_ret, $observ_rete, $sede_rete, $prov_rete, $id_mov_rete, $fuente_ret, $movimiento_ret, 										$tipo_asi, $subrete, $fecrete,$indiceret){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';


	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function servicio_compra ($grupoart, $tipo_serv, $observ_ser, $sede_ser, $prov_ser, $movimiento_ser, $id_mov_ser, $fuente_ser, 									$variable_ser, $por_ser, $iva_ser, $tipo_asi_serv, $subc, $fecs,$indice_serv,$comprasiva){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

	 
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
			and movimiento=1)  and servicio_art=$art_id and (cuenta_contable <> 0 or cuenta_nif_deb <>0 or cuenta_nif_cre <>0 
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


			if($variable_ser==6 and $por_ser > 0)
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

			if($variable_ser==25 and $por_ser == 0)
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

				$cta_con=$this->traer_cuenta_puc($serv_cuenta);
				$result_natu=$this->debito_credito($tipo_serv,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecs,$cta_con,$observ_ser,$result_natu[0],$result_natu[1],
											  $sede_ser,$prov_ser,$id_mov_ser,$fuente_ser,$movimiento_ser,1,$subc,$tipo_asi_serv,$indice_serv,
											  $comprasiva,NULL,NULL,NULL,NULL,NULL,$valor_base);

			}


		}


	}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function cta_grupocon_iva_compra($tipo_con, $observ_con, $sede_con, $prov_con, $id_mov_con, $fuente_con, $movimiento_con, 											$cta_dafault, $variable_case, $tipo_asi, $subc , $fecha_grupo, $indice){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

	 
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





		if($variable_case==6 and $por_base > 0)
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

		if($variable_case==25 and $por_base == 0)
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


			$cta_con=$this->traer_cuenta_puc($basegra);
			$result_natu=$this->debito_credito($tipo_con,$valor_iva);
			if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
			$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
										  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
										  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);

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
				$cta_con=$this->traer_cuenta_puc($cta_dafault);
				$result_natu=$this->debito_credito($tipo_con,$valor_iva);
				if(($result_natu[0]<>0) or ($result_natu[1]<>0))				
				$this->insertar_asiento_contable($fecha_grupo,$cta_con,$observ_con,$result_natu[0],$result_natu[1],
											  $sede_con,$prov_con,$id_mov_con,$fuente_con,$movimiento_con,1,$subc,$tipo_asi,$indice,
											  $ivacompras,NULL,NULL,NULL,NULL,NULL,$valor_base);
			}
		}

	}

	$variable_case=0;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function asientos_iva_compra($tipo_ivag, $observ_ivag, $sede_ivag, $prov_ivag, $id_mov_ivag, $fuente_ivag, $movimiento_ivag, 									  $cta_dafault, $tipo_asi, $sub_ivag, $fec_ivag,$indicec){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         


	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

	 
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


		 
      $nm_select = "select  ROUND(COALESCE(SUM(iva),0)),COALESCE(SUM((recibida*valor)-dscto),0) 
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
		$tot_iva=$this->ds_ivagru[0][0];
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function calculo_iva_fletesegacrr($iva_campo,$campo_ent){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';


	$arreglo_iva=$this->buscar_tabla_iva($iva_campo);
	$porc_ivacampo=$arreglo_iva[0];
	$result_impuesto= round(($campo_ent*$porc_ivacampo)/100);


	return $result_impuesto;



$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function calculo_rete_fletes($rete_campo,$campo_ent){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

	$result_retencion=0;

	$arreglo_ret=$this->buscar_tabla_retenciones($rete_campo);
	$porc_retecampo=$arreglo_ret[0];
	$base_campo=$arreglo_ret[2];

	if($base_campo > 0){
		if($campo_ent >= $base_campo)
			$result_retencion= round(($campo_ent*$porc_retecampo)/100);
	}

	return $result_retencion;


$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function buscar_tabla_retenciones($id_conceptorete){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function buscar_tabla_iva($id_concept){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function act_saldo_cuenta_bancaria($cuenta_banc,$valor_act){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

	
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function retefuente_conceptos($causa=NULL){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function codigo_art_proveedor($articu,$cod_prov){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_codigo)) {$this->sc_temp_codigo = (isset($_SESSION['codigo'])) ? $_SESSION['codigo'] : "";}
if (!isset($this->sc_temp_razon_prov)) {$this->sc_temp_razon_prov = (isset($_SESSION['razon_prov'])) ? $_SESSION['razon_prov'] : "";}
if (!isset($this->sc_temp_valor_minimo)) {$this->sc_temp_valor_minimo = (isset($_SESSION['valor_minimo'])) ? $_SESSION['valor_minimo'] : "";}
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function verificar_promociones($prm_articulo){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
                                                                                                         
	$res = [];
	$error = false;
	$log_errores = "";
	$idarti = (!empty($prm_articulo)) ? $prm_articulo : 0 ;
	if($idarti != 0){
		$fecha_actual = date('Y-m-d');
		$hora_actual = date('H:i');
		$dia = date('N');
		 
      $nm_select = "SELECT id_pro, valor FROM promociones_detalle WHERE (articulo=$idarti and (SELECT estado FROM promociones WHERE id = id_pro) = 1)"; 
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
      $this->ds_porce_promo = array();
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
                      $this->ds_porce_promo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_porce_promo = false;
          $this->ds_porce_promo_erro = $this->Db->ErrorMsg();
      } 
;
					$val_porcen = (!empty($this->ds_porce_promo )) ? $this->ds_porce_promo[0][0] : 0;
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function asiento_detalle_formulario($maestro_det,$formulario_det,$cuenta_det,$debito_det,$credito_det){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna_dev($cauarticulo_libinternadev, $sede_libinternadev, $fec_libinternadev, $cantidad_1_libinternadev, $valorinv_inicial_libinternadev, $identifica_libinternadev, $tipocontabilidad_libinternadev){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         



	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and ccosto=$sede_libinternadev and 	fecha = '$fec_libinternadev' and tipo_contabilidad=$tipocontabilidad_libinternadev"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinvdev = array();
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
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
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
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinvdev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinvdev = false;
          $this->dsinvdev_erro = $this->Db->ErrorMsg();
      } 
;

	if(!empty($this->dsinvdev ))
	{

		$inv_id_libinternadev=$this->dsinvdev[0][0];
		$cant_antigua_libinternadev=$this->dsinvdev[0][10];
		$valor_antiguo_libinternadev=$this->dsinvdev[0][11];
		$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
		$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
		$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

		$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev) / 											$cantidades_inv_libinternadev);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinternadev, 																c_saldo=$valor_antiguo_libinternadev,total_saldop=$total_antiguo_libinternadev, 													cantidad_nueva=$cantidad_1_libinternadev, c_nuevo=$valorinv_inicial_libinternadev, 													total_nuevop=$total_nuevo_libinternadev, total_unidades=$cantidades_inv_libinternadev, 												costo_promedioinv=$costo_promedio_nuevo_libinternadev  WHERE id_inv = $inv_id_libinternadev"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
	else
	{

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinternadev and 										ccosto=$sede_libinternadev and tipo_contabilidad=$tipocontabilidad_libinternadev order by fecha DESC 								LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv1dev = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv1dev[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv1dev = false;
          $this->dsinv1dev_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($this->dsinv1dev ))
		{
			$cant_antigua_libinternadev=0;
			$valor_antiguo_libinternadev=0;
			$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
			$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
			$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

			$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

		$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

		}
		else
		{


			$fultimo_libinternadev=$this->dsinv1dev[0][1];

			if($fultimo_libinternadev<$fec_libinternadev)	
			{		    

				$inv_id_libinternadev=$this->dsinv1dev[0][0];
				$cant_antigua_libinternadev=$this->dsinv1dev[0][10];
				$valor_antiguo_libinternadev=$this->dsinv1dev[0][11];
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);

			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 

			}
			else
			{

				$cant_antigua_libinternadev=0;
				$valor_antiguo_libinternadev=0;
				$total_antiguo_libinternadev=$cant_antigua_libinternadev*$valor_antiguo_libinternadev;
				$total_nuevo_libinternadev=$cantidad_1_libinternadev*$valorinv_inicial_libinternadev;
				$cantidades_inv_libinternadev=$cant_antigua_libinternadev+$cantidad_1_libinternadev;

				$costo_promedio_nuevo_libinternadev=(($total_antiguo_libinternadev+$total_nuevo_libinternadev)/$cantidades_inv_libinternadev);


			$this->insertar_costo_promedio_interno($fec_libinternadev,$cauarticulo_libinternadev,$sede_libinternadev,$cant_antigua_libinternadev,$valor_antiguo_libinternadev,$total_antiguo_libinternadev,$cantidad_1_libinternadev,$valorinv_inicial_libinternadev,$total_nuevo_libinternadev,$cantidades_inv_libinternadev,$costo_promedio_nuevo_libinternadev,$identifica_libinternadev,$tipocontabilidad_libinternadev); 







			}


		}
	}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function traer_cuenta_puc($indice_puc){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function detalles_formulario($id_form){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	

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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function verificar_formulario($id_formulario){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$detalles_form =$this->detalles_formulario($id_formulario);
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function alertar($msj="OK"){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$template_alert2 = "<script>
				$.alert({
				   title: 'Advertencia',
				   content: '#mensaje#',
				   useBootstrap: false,
				   boxWidth: '30%',
				   autoClose: 'confirm|2500'
				});</script>";
	echo str_replace("#mensaje#",$msj,$template_alert2);

$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function insertar_costo_promedio_interno($fecha_inv_cpinterno, $articuloinv_cpinterno, $sedesinv_cpinterno, $c_antiguo_cpinterno, $v_antiguo_cpinterno, $t_antiguo_cpinterno, $cantidadinv_cpinterno, $costoinv_cpinterno, $t_nuevo_cpinterno, $c_inv_cpinterno, $cp_cpinterno, $invini_cpinterno, $tipo_cont_cpinterno){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function proceso_inventario_interno($articulo_proc, $fecha_var_proc, $sitio_proc, $tipo_cont_pro_proc){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 								fecha>='$fecha_var_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv_proc = array();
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
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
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
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv_proc = false;
          $this->dsinv_proc_erro = $this->Db->ErrorMsg();
      } 
;

	$contar_proc = count($this->dsinv_proc );



	for($inv_proc=0;$inv_proc<$contar_proc;$inv_proc++)
	{

		$inv_id_proc=$this->dsinv_proc[$inv_proc][0];
		$fec_proc=$this->dsinv_proc[$inv_proc][1];

		 
      $nm_select = "select * from inv_costopromedio where art=$articulo_proc and ccosto=$sitio_proc and 							fecha<'$fec_proc' and tipo_contabilidad=$tipo_cont_pro_proc order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsfecha_proc = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsfecha_proc[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsfecha_proc = false;
          $this->dsfecha_proc_erro = $this->Db->ErrorMsg();
      } 
;

		if(empty($this->dsfecha_proc ))
		{
			$cant_antigua_proc=$this->dsinv_proc[$inv_proc][4];
			$valor_antiguo_proc=$this->dsinv_proc[$inv_proc][5];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$this->dsinv_proc[$inv_proc][7];
			$costoinser_proc=$this->dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;



		}
		else
		{	
			$cant_antigua_proc=$this->dsfecha_proc[0][10];
			$valor_antiguo_proc=$this->dsfecha_proc[0][11];
			$total_antiguo_proc=$cant_antigua_proc*$valor_antiguo_proc;
			$rec_proc=$this->dsinv_proc[$inv_proc][7];
			$costoinser_proc=$this->dsinv_proc[$inv_proc][8];
			$total_nuevo_proc=$rec_proc*$costoinser_proc;
			$cantidades_inv_proc=$cant_antigua_proc+$rec_proc;


		}
		if($cantidades_inv_proc==0)
			$costo_promedio_nuevo_proc=0;
		else
			$costo_promedio_nuevo_proc=(($total_antiguo_proc+$total_nuevo_proc)/$cantidades_inv_proc);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_proc, c_saldo=$valor_antiguo_proc, 									total_saldop=$total_antiguo_proc, cantidad_nueva=$rec_proc, c_nuevo=$costoinser_proc, 												total_nuevop=$total_nuevo_proc,total_unidades=$cantidades_inv_proc, 																costo_promedioinv=$costo_promedio_nuevo_proc  WHERE id_inv = $inv_id_proc"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function calcular_costopromedio_lib_interna($cauarticulo_libinterna, $sede_libinterna, $fec_libinterna, $cantidad_1_libinterna, 												$valorinv_inicial_libinterna, $identifica_libinterna, $tipocontabilidad_libinterna){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         



	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';		   
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      else
      { 
          $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and ccosto=$sede_libinterna and fecha = 		'$fec_libinterna' and tipo_contabilidad=$tipocontabilidad_libinterna"; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv = array();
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
                 $rx->fields[11] = str_replace(',', '.', $rx->fields[11]);
                 $rx->fields[12] = str_replace(',', '.', $rx->fields[12]);
                 $rx->fields[13] = str_replace(',', '.', $rx->fields[13]);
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
                 $rx->fields[11] = (strpos(strtolower($rx->fields[11]), "e")) ? (float)$rx->fields[11] : $rx->fields[11];
                 $rx->fields[11] = (string)$rx->fields[11];
                 $rx->fields[12] = (strpos(strtolower($rx->fields[12]), "e")) ? (float)$rx->fields[12] : $rx->fields[12];
                 $rx->fields[12] = (string)$rx->fields[12];
                 $rx->fields[13] = (strpos(strtolower($rx->fields[13]), "e")) ? (float)$rx->fields[13] : $rx->fields[13];
                 $rx->fields[13] = (string)$rx->fields[13];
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
		$cant_antigua_libinterna=$this->dsinv[0][10];
		$valor_antiguo_libinterna=$this->dsinv[0][11];
		$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
		$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
		$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

		$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna) / 											$cantidades_inv_libinterna);

		
     $nm_select ="UPDATE inv_costopromedio SET cantidad_saldo=$cant_antigua_libinterna, 																c_saldo=$valor_antiguo_libinterna,total_saldop=$total_antiguo_libinterna, 															cantidad_nueva=$cantidad_1_libinterna, c_nuevo=$valorinv_inicial_libinterna, 														total_nuevop=$total_nuevo_libinterna, total_unidades=$cantidades_inv_libinterna, 													costo_promedioinv=$costo_promedio_nuevo_libinterna  WHERE id_inv = $inv_id_libinterna"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;





	}
	else
	{

		 
      $nm_select = "select * from inv_costopromedio where art=$cauarticulo_libinterna and 														ccosto=$sede_libinterna and tipo_contabilidad=$tipocontabilidad_libinterna order by fecha DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsinv1 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->dsinv1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsinv1 = false;
          $this->dsinv1_erro = $this->Db->ErrorMsg();
      } 
;


		if(empty ($this->dsinv1 ))
		{
			$cant_antigua_libinterna=0;
			$valor_antiguo_libinterna=0;
			$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
			$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
			$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

			$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

		$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 



		}
		else
		{


			$fultimo_libinterna=$this->dsinv1[0][1];

			if($fultimo_libinterna<$fec_libinterna)	
			{		    

				$inv_id_libinterna=$this->dsinv1[0][0];
				$cant_antigua_libinterna=$this->dsinv1[0][10];
				$valor_antiguo_libinterna=$this->dsinv1[0][11];
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);

			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 


			}
			else
			{

				$cant_antigua_libinterna=0;
				$valor_antiguo_libinterna=0;
				$total_antiguo_libinterna=$cant_antigua_libinterna*$valor_antiguo_libinterna;
				$total_nuevo_libinterna=$cantidad_1_libinterna*$valorinv_inicial_libinterna;
				$cantidades_inv_libinterna=$cant_antigua_libinterna+$cantidad_1_libinterna;

				$costo_promedio_nuevo_libinterna=(($total_antiguo_libinterna+$total_nuevo_libinterna)/$cantidades_inv_libinterna);


			$this->insertar_costo_promedio_interno($fec_libinterna,$cauarticulo_libinterna,$sede_libinterna,$cant_antigua_libinterna,$valor_antiguo_libinterna,$total_antiguo_libinterna,$cantidad_1_libinterna,$valorinv_inicial_libinterna,$total_nuevo_libinterna,$cantidades_inv_libinterna,$costo_promedio_nuevo_libinterna,$identifica_libinterna,$tipocontabilidad_libinterna); 






			}


		}
	}



$this->proceso_inventario_interno($cauarticulo_libinterna,$fec_libinterna,$sede_libinterna,$tipocontabilidad_libinterna);  

	if($tipocontabilidad_libinterna==1)	
	{
	$this->actualizar_precio_venta($cauarticulo_libinterna,$sede_libinterna);
	}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function actualizar_cant_articulo($cant_art_pro){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	 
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function insertar_kardex($tipo_mov_kardex,$centro_kardex,$art_kardex,$docid_kardex,$cant_kardex,$valor_kardex,$usr_kardex,$emp_kardex,$tipo_cont_kardex,$factura_kardex,$subcentro_kardex,$observacion_kardex='')
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function actualizar_cant_costo_promedio($cauarticulo,$sede,$libro_cont){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
	 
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function get_consecutivo($formulario, $mov_inve, $subcen, $pref = null){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	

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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function update_consecutivo($objconse = null){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	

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
                form_activo_fijo_mob_pack_ajax_response();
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		}
		$realizado = true;
	}
	return $realizado;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo_pref($formulario, $prefijo, $subcen){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function obtener_consecutivo($formulario_lib, $movimiento_lib=0){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function actualizar_consecutivo($formulario, $tipo, $nuevo_id, $fuente_pref=null){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function imp_consumo_articulo($productoart)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function get_centro_costo($es_admin, $campo, $value){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	if(empty($es_admin)){
		return "$campo != 0";
	}else{
		return "$campo = $value";
	}

$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function insert_traza_serial($cod,$art,$momento,$nomart,$user,$tmov,$centroc,$empres,$numdoc,$texto)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         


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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_id($id){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function actualizar_resolucion($id_resol,$newconse){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function get_resolucion_x_movcc($mov,$centroc){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function validar_resolucion($mov,$centrocosto,$idresol=null){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	if($idresol == null){
		$sql_resol = "select * from factura_parametros where idcentrocosto=$this->centrocosto and CURDATE()<=fecha_vence and movimiento in #list_in#";
	}else{
		$sql_resol = "select * from factura_parametros where idcentrocosto=$this->centrocosto and CURDATE()<=fecha_vence and movimiento in #list_in# and id_factp <> $idresol";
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function verificar_consecutivo_factura($mov,$centro_c)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_activo_fijo_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente por consecutivo excedido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
        form_activo_fijo_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_activo_fijo_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No exite facturación vigente";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
        form_activo_fijo_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}

	return array ($pre,$consecutivo,$identifica);
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function mov_es_parametro($mov = null,$cc=null){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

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
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function verificar_existencia_articulo($art_pro,$centro_verifica)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function actualizar_precio_venta($idproducto,$centro)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
	$costo_p=$this->buscar_costo_promedio($idproducto,$centro,1); 

	 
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
                form_activo_fijo_mob_pack_ajax_response();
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		}

	}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function calc_impuestos($rx_imp,$valor_base,$tipo,$base_iva,$base_reteica)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

	 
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
		 
      $nm_select = "select porcentaje,base from tipo_retenciones where id =$id_reteiva"; 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function debito_credito($tipodc,$valor_func)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function buscar_costo_promedio($articulo1,$centro,$librocp)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function insertar_agenda($titulo,$descripcion,$f_inicio,$f_final,$autor,$usu,$recurrencia,$periodo,$tipo)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         	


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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function iva_articulo($productoart,$iva_tipo)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
	
	 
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
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function insertar_asiento_contable($fecha_as,$cuenta_cont_as,$detalle_as,$valor_debito_as,$valor_credito_as,$centro_as,$tercero_as,$id_movimiento_as,$f_contable_as,$tipomov_as,$tipopuc_as,$subcentro_as,$tipo_as=NULL,$identificacion_as=NULL,$ivapor_as=NULL,$retepor=NULL,
								   $por_ret_ica=NULL,$por_ret_iva=NULL,$por_ret_cree=NULL,$por_ica_ing=NULL,$bases_as=NULL)

{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
                                                                                                         
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';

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
                form_activo_fijo_mob_pack_ajax_response();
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
                form_activo_fijo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

	}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function digito_verificacion($nit)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         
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

$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function enviar_lista_correo($asunto,$mensaje,$lista,$correo_usu,$archivo=null){
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                         

	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
	 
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_activo_fijo_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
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
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_activo_fijo_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "No existen los parametros de correo del sistema";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
        form_activo_fijo_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
    $this->Campos_Mens_erro = "";
    if ($this->nmgp_opcao == "incluir") {$this->nmgp_opcao = "novo";};
    $this->nm_formatar_campos();
    $this->nm_gera_html();
    $this->NM_close_db();
    exit;
}
}
	return $resultado;
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function numtoletras($xcifra,$sing='PESO',$plural='PESOS')
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                          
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
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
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
							$xsub =$this->subfijo($xaux); 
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
							$xsub =$this->subfijo($xaux);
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
						$xsub =$this->subfijo($xaux);
						$xcadena = " ".$xcadena." ".$xseek." ".$xsub;
					} 
					break;
				} 
			} 
			$xi = $xi + 3;
		} 
		$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';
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

$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
}
function subfijo($xx)
{
$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'on';
                                                                                                          
	$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro']='off';	
	$xx = trim($xx);
	$xstrlen = strlen($xx);
	if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
		$xsub = "";
	if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
		$xsub = "MIL";
	return $xsub;

$_SESSION['scriptcase']['form_activo_fijo_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_activo_fijo_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_activo_fijo_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['csrf_token'];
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

   function Form_lookup_tipo_de_activo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Bienes Inmuebles?#?1?#?N?@?";
       $nmgp_def_dados .= "Equipos de computo?#?2?#?N?@?";
       $nmgp_def_dados .= "Flota Y Equipo Transporte?#?3?#?N?@?";
       $nmgp_def_dados .= "Maquinaria y Equipos?#?4?#?N?@?";
       $nmgp_def_dados .= "Electrodomesticos?#?5?#?N?@?";
       $nmgp_def_dados .= "Muebles Y Enseres?#?6?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_centrocosto()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'] = array(); 
    }

   $old_value_producto = $this->producto;
   $old_value_valor_compra = $this->valor_compra;
   $old_value_f_compra = $this->f_compra;
   $old_value_proveedor = $this->proveedor;
   $old_value_tiempo_garantia = $this->tiempo_garantia;
   $old_value_numero_p = $this->numero_p;
   $old_value_empresa_p = $this->empresa_p;
   $old_value_tiempo_poliza = $this->tiempo_poliza;
   $old_value_valor_poliza = $this->valor_poliza;
   $old_value_depre_acu = $this->depre_acu;
   $old_value_valori_acu = $this->valori_acu;
   $old_value_deteri_acu = $this->deteri_acu;
   $old_value_valor_neto = $this->valor_neto;
   $old_value_depre_acu_tri = $this->depre_acu_tri;
   $old_value_valori_acu_tri = $this->valori_acu_tri;
   $old_value_deteri_acu_tri = $this->deteri_acu_tri;
   $old_value_valor_neto_tri = $this->valor_neto_tri;
   $old_value_estado = $this->estado;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_producto = $this->producto;
   $unformatted_value_valor_compra = $this->valor_compra;
   $unformatted_value_f_compra = $this->f_compra;
   $unformatted_value_proveedor = $this->proveedor;
   $unformatted_value_tiempo_garantia = $this->tiempo_garantia;
   $unformatted_value_numero_p = $this->numero_p;
   $unformatted_value_empresa_p = $this->empresa_p;
   $unformatted_value_tiempo_poliza = $this->tiempo_poliza;
   $unformatted_value_valor_poliza = $this->valor_poliza;
   $unformatted_value_depre_acu = $this->depre_acu;
   $unformatted_value_valori_acu = $this->valori_acu;
   $unformatted_value_deteri_acu = $this->deteri_acu;
   $unformatted_value_valor_neto = $this->valor_neto;
   $unformatted_value_depre_acu_tri = $this->depre_acu_tri;
   $unformatted_value_valori_acu_tri = $this->valori_acu_tri;
   $unformatted_value_deteri_acu_tri = $this->deteri_acu_tri;
   $unformatted_value_valor_neto_tri = $this->valor_neto_tri;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_id = $this->id;

   $nm_comando = "select SC.id, concat(SC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SC.id_sede),'CC')) FROM empresa_subcentrocosto as SC";

   $this->producto = $old_value_producto;
   $this->valor_compra = $old_value_valor_compra;
   $this->f_compra = $old_value_f_compra;
   $this->proveedor = $old_value_proveedor;
   $this->tiempo_garantia = $old_value_tiempo_garantia;
   $this->numero_p = $old_value_numero_p;
   $this->empresa_p = $old_value_empresa_p;
   $this->tiempo_poliza = $old_value_tiempo_poliza;
   $this->valor_poliza = $old_value_valor_poliza;
   $this->depre_acu = $old_value_depre_acu;
   $this->valori_acu = $old_value_valori_acu;
   $this->deteri_acu = $old_value_deteri_acu;
   $this->valor_neto = $old_value_valor_neto;
   $this->depre_acu_tri = $old_value_depre_acu_tri;
   $this->valori_acu_tri = $old_value_valori_acu_tri;
   $this->deteri_acu_tri = $old_value_deteri_acu_tri;
   $this->valor_neto_tri = $old_value_valor_neto_tri;
   $this->estado = $old_value_estado;
   $this->id = $old_value_id;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['Lookup_centrocosto'][] = $rs->fields[0];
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
   function Form_lookup_estado_act()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "USO?#?1?#?N?@?";
       $nmgp_def_dados .= "MANTENIDO PARA VENTA?#?2?#?N?@?";
       $nmgp_def_dados .= "PROPIEDADES DE INVERSION?#?3?#?N?@?";
       $nmgp_def_dados .= "INACTIVO?#?4?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_metodo()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "COSTO?#?1?#?N?@?";
       $nmgp_def_dados .= "REVALUACION?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_garantia()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO?#?0?#?N?@?";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_state()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "ACTIVO?#?1?#?N?@?";
       $nmgp_def_dados .= "INACTIVO?#?0?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_poliza()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO?#?0?#?N?@?";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($field, $arg_search, $data_search)
   {
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_activo_fijo_mob_pack_ajax_response();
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
          $data_lookup = $this->SC_lookup_tipo_de_activo($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "tipo_de_activo", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_garantia($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "garantia", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tiempo_garantia", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_poliza($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "poliza", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "tiempo_poliza", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "valor_poliza", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "valor_compra", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "id_producto", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_activo_fijo_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['total'] = $qt_geral_reg_form_activo_fijo_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_activo_fijo_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_activo_fijo_mob_pack_ajax_response();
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
      $nm_numeric[] = "id";$nm_numeric[] = "producto";$nm_numeric[] = "proveedor";$nm_numeric[] = "tipo_de_activo";$nm_numeric[] = "garantia";$nm_numeric[] = "tiempo_garantia";$nm_numeric[] = "poliza";$nm_numeric[] = "numero_p";$nm_numeric[] = "empresa_p";$nm_numeric[] = "tiempo_poliza";$nm_numeric[] = "valor_poliza";$nm_numeric[] = "valor_compra";$nm_numeric[] = "depre_acu";$nm_numeric[] = "valori_acu";$nm_numeric[] = "deteri_acu";$nm_numeric[] = "valor_neto";$nm_numeric[] = "depre_acu_tri";$nm_numeric[] = "valori_acu_tri";$nm_numeric[] = "deteri_acu_tri";$nm_numeric[] = "valor_neto_tri";$nm_numeric[] = "metodo";$nm_numeric[] = "centrocosto";$nm_numeric[] = "estado_act";$nm_numeric[] = "estado";$nm_numeric[] = "state";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['decimal_db'] == ".")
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
      $Nm_datas['f_compra'] = "date";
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
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date']))
              {
                  $nm_aspas  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date'];
                  $nm_aspas1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['SC_sep_date1'];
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
   function SC_lookup_tipo_de_activo($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "Bienes Inmuebles";
       $data_look['2'] = "Equipos de computo";
       $data_look['3'] = "Flota Y Equipo Transporte";
       $data_look['4'] = "Maquinaria y Equipos";
       $data_look['5'] = "Electrodomesticos";
       $data_look['6'] = "Muebles Y Enseres";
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
   function SC_lookup_garantia($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['0'] = "NO";
       $data_look['1'] = "SI";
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
   function SC_lookup_poliza($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['0'] = "NO";
       $data_look['1'] = "SI";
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
       $nmgp_saida_form = "form_activo_fijo_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_activo_fijo_mob_fim.php";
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
       form_activo_fijo_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['masterValue']);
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_niif_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_tributario_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_tributario_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_responsable_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_responsable_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_hijo_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_hijo_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_histo_depre_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_histo_depre_mob']['total']);
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_histo_depre_tri_mob']['reg_start'] = "";
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_histo_depre_tri_mob']['total']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_activo_fijo_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           form_activo_fijo_mob_pack_ajax_response();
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
       form_activo_fijo_mob_pack_ajax_response();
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

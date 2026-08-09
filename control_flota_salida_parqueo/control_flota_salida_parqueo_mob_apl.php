<?php
//
class control_flota_salida_parqueo_mob_apl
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
   var $cod;
   var $placa;
   var $ingreso;
   var $salida;
   var $tiempo_tra;
   var $monto;
   var $dscto;
   var $iva;
   var $total;
   var $v_pagado;
   var $v_cambio;
   var $referencia_anter;
   var $iva_porcentaje;
   var $cantidad;
   var $max_dscto;
   var $tipo_tarifa;
   var $tipo_tarifa_1;
   var $tipo_vehiculo;
   var $cliente;
   var $resolucion_venta;
   var $resolucion_venta_1;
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
          if (isset($this->NM_ajax_info['param']['cantidad']))
          {
              $this->cantidad = $this->NM_ajax_info['param']['cantidad'];
          }
          if (isset($this->NM_ajax_info['param']['cliente']))
          {
              $this->cliente = $this->NM_ajax_info['param']['cliente'];
          }
          if (isset($this->NM_ajax_info['param']['cod']))
          {
              $this->cod = $this->NM_ajax_info['param']['cod'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['dscto']))
          {
              $this->dscto = $this->NM_ajax_info['param']['dscto'];
          }
          if (isset($this->NM_ajax_info['param']['ingreso']))
          {
              $this->ingreso = $this->NM_ajax_info['param']['ingreso'];
          }
          if (isset($this->NM_ajax_info['param']['iva']))
          {
              $this->iva = $this->NM_ajax_info['param']['iva'];
          }
          if (isset($this->NM_ajax_info['param']['iva_porcentaje']))
          {
              $this->iva_porcentaje = $this->NM_ajax_info['param']['iva_porcentaje'];
          }
          if (isset($this->NM_ajax_info['param']['max_dscto']))
          {
              $this->max_dscto = $this->NM_ajax_info['param']['max_dscto'];
          }
          if (isset($this->NM_ajax_info['param']['monto']))
          {
              $this->monto = $this->NM_ajax_info['param']['monto'];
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
          if (isset($this->NM_ajax_info['param']['placa']))
          {
              $this->placa = $this->NM_ajax_info['param']['placa'];
          }
          if (isset($this->NM_ajax_info['param']['referencia_anter']))
          {
              $this->referencia_anter = $this->NM_ajax_info['param']['referencia_anter'];
          }
          if (isset($this->NM_ajax_info['param']['resolucion_venta']))
          {
              $this->resolucion_venta = $this->NM_ajax_info['param']['resolucion_venta'];
          }
          if (isset($this->NM_ajax_info['param']['salida']))
          {
              $this->salida = $this->NM_ajax_info['param']['salida'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['tiempo_tra']))
          {
              $this->tiempo_tra = $this->NM_ajax_info['param']['tiempo_tra'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_tarifa']))
          {
              $this->tipo_tarifa = $this->NM_ajax_info['param']['tipo_tarifa'];
          }
          if (isset($this->NM_ajax_info['param']['tipo_vehiculo']))
          {
              $this->tipo_vehiculo = $this->NM_ajax_info['param']['tipo_vehiculo'];
          }
          if (isset($this->NM_ajax_info['param']['total']))
          {
              $this->total = $this->NM_ajax_info['param']['total'];
          }
          if (isset($this->NM_ajax_info['param']['v_cambio']))
          {
              $this->v_cambio = $this->NM_ajax_info['param']['v_cambio'];
          }
          if (isset($this->NM_ajax_info['param']['v_pagado']))
          {
              $this->v_pagado = $this->NM_ajax_info['param']['v_pagado'];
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
      if (isset($this->usr_centrocostos) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($this->head_loading) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['head_loading'] = $this->head_loading;
      }
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["usr_centrocostos"]) && isset($this->usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($_POST["head_loading"]) && isset($this->head_loading)) 
      {
          $_SESSION['head_loading'] = $this->head_loading;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["usr_centrocostos"]) && isset($this->usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
      }
      if (isset($_GET["head_loading"]) && isset($this->head_loading)) 
      {
          $_SESSION['head_loading'] = $this->head_loading;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['embutida_parms']);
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
                 nm_limpa_str_control_flota_salida_parqueo_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->usr_centrocostos)) 
          {
              $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
          }
          if (isset($this->head_loading)) 
          {
              $_SESSION['head_loading'] = $this->head_loading;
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
              $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->usr_centrocostos)) 
          {
              $_SESSION['usr_centrocostos'] = $this->usr_centrocostos;
          }
          if (isset($this->head_loading)) 
          {
              $_SESSION['head_loading'] = $this->head_loading;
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
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new control_flota_salida_parqueo_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['initialize'])
          {
              $_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_head_loading)) {$this->sc_temp_head_loading = (isset($_SESSION['head_loading'])) ? $_SESSION['head_loading'] : "";}
  $this->sc_temp_head_loading ='
<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
<style>
	#page-loader {
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		z-index: 1000;
		background: #FFF none repeat scroll 0% 0%;
		z-index: 99999;
	}
	#page-loader .preloader-interior {
		display: block;
		position: relative;
		left: 50%;
		top: 50%;
		width: 150px;
		height: 150px;
		margin: -75px 0 0 -75px;
		border-radius: 50%;
		border: 3px solid transparent;
		border-top-color: #3498db;

		-webkit-animation: spin 2s linear infinite; 
			  animation: spin 2s linear infinite; 
	}
	#page-loader .preloader-interior:before {
		content: "";
		position: absolute;
		top: 5px;
		left: 5px;
		right: 5px;
		bottom: 5px;
		border-radius: 50%;
		border: 3px solid transparent;
		border-top-color: #e74c3c;

		-webkit-animation: spin 3s linear infinite; 
		  animation: spin 3s linear infinite; 
	}

	#page-loader .preloader-interior:after {
		content: "";
		position: absolute;
		top: 15px;
		left: 15px;
		right: 15px;
		bottom: 15px;
		border-radius: 50%;
		border: 3px solid transparent;
		border-top-color: #f9c922;

		-webkit-animation: spin 1.5s linear infinite; 
		  animation: spin 1.5s linear infinite; 
	}
	
	#page-loader .loading-text {
	    font-family: Play !important;
	  	width: 90px;
	  	font-weight: bold;
	    position: absolute;
	    top: calc(50% - 3px);
	    left: calc(50% - 39px);
	    text-align: center;
	}

	@-webkit-keyframes spin {
		0%   { 
			-webkit-transform: rotate(0deg);  
			-ms-transform: rotate(0deg);  
			transform: rotate(0deg); 
		}
		100% {
			-webkit-transform: rotate(360deg);  
			-ms-transform: rotate(360deg);  
			transform: rotate(360deg);  
		}
	}
	@keyframes spin {
		0%   { 
			-webkit-transform: rotate(0deg);  
			-ms-transform: rotate(0deg);  
			transform: rotate(0deg);  
		}
		100% {
			-webkit-transform: rotate(360deg);  
			-ms-transform: rotate(360deg);  
			transform: rotate(360deg);  
		}
	}

</style>
<div id="page-loader">
	<span class="preloader-interior"></span>
	<div class="loading-text">Cargando ...</div>
</div>
<script>		
	window.onload = function() {
		$("#page-loader").fadeOut(500);
	};
</script>';

echo $this->sc_temp_head_loading;
if (isset($this->sc_temp_head_loading)) { $_SESSION['head_loading'] = $this->sc_temp_head_loading;}
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['control_flota_salida_parqueo_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['control_flota_salida_parqueo_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['control_flota_salida_parqueo_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_flota_salida_parqueo_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_flota_salida_parqueo_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('control_flota_salida_parqueo_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_flota_salida_parqueo_mob']['label'] = "SALIDA DE PARQUEADERO";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "control_flota_salida_parqueo_mob")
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


      $this->arr_buttons['reimprimir_ultima_fact']['hint']             = "";
      $this->arr_buttons['reimprimir_ultima_fact']['type']             = "button";
      $this->arr_buttons['reimprimir_ultima_fact']['value']            = "ULTIMA FACTURA";
      $this->arr_buttons['reimprimir_ultima_fact']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['reimprimir_ultima_fact']['display_position'] = "text_right";
      $this->arr_buttons['reimprimir_ultima_fact']['style']            = "default";
      $this->arr_buttons['reimprimir_ultima_fact']['image']            = "";
      $this->arr_buttons['reimprimir_ultima_fact']['has_fa']            = "true";
      $this->arr_buttons['reimprimir_ultima_fact']['fontawesomeicon']            = "";

      $this->arr_buttons['cancelar_facturacion']['hint']             = "";
      $this->arr_buttons['cancelar_facturacion']['type']             = "button";
      $this->arr_buttons['cancelar_facturacion']['value']            = "CANCELAR";
      $this->arr_buttons['cancelar_facturacion']['display']          = "text_fontawesomeicon";
      $this->arr_buttons['cancelar_facturacion']['display_position'] = "text_right";
      $this->arr_buttons['cancelar_facturacion']['style']            = "danger";
      $this->arr_buttons['cancelar_facturacion']['image']            = "";
      $this->arr_buttons['cancelar_facturacion']['has_fa']            = "true";
      $this->arr_buttons['cancelar_facturacion']['fontawesomeicon']            = "";


      $_SESSION['scriptcase']['error_icon']['control_flota_salida_parqueo_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['control_flota_salida_parqueo_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "off";
      $this->nmgp_botoes['ok'] = "on";
      $this->nmgp_botoes['facebook'] = "off";
      $this->nmgp_botoes['google'] = "off";
      $this->nmgp_botoes['twitter'] = "off";
      $this->nmgp_botoes['paypal'] = "off";
      $this->nmgp_botoes['reimprimir_ultima_fact'] = "on";
      $this->nmgp_botoes['cancelar_facturacion'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_flota_salida_parqueo_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['control_flota_salida_parqueo_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['control_flota_salida_parqueo_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("control_flota_salida_parqueo_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'control_flota_salida_parqueo_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'control_flota_salida_parqueo_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'control_flota_salida_parqueo/control_flota_salida_parqueo_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "control_flota_salida_parqueo_mob_erro.class.php"); 
      }
      $this->Erro      = new control_flota_salida_parqueo_mob_erro();
      $this->Erro->Ini = $this->Ini;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['control_flota_salida_parqueo_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "novo")  
      {
          $this->nmgp_botoes['reimprimir_ultima_fact'] = "off";
          $this->nmgp_botoes['cancelar_facturacion'] = "off";
      }
      elseif ($this->nmgp_opcao == "incluir")  
      {
          $this->nmgp_botoes['reimprimir_ultima_fact'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['botoes']['reimprimir_ultima_fact'];
          $this->nmgp_botoes['cancelar_facturacion'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['botoes']['cancelar_facturacion'];
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      if ($nm_opc_form_php == "formphp")
      { 
          if ($nm_call_php == "reimprimir_ultima_fact")
          { 
              $this->sc_btn_reimprimir_ultima_fact();
          } 
          if ($nm_call_php == "cancelar_facturacion")
          { 
              $this->sc_btn_cancelar_facturacion();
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- cliente
      $this->field_config['cliente']               = array();
      $this->field_config['cliente']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cliente']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cliente']['symbol_dec'] = '';
      $this->field_config['cliente']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cliente']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- monto
      $this->field_config['monto']               = array();
      $this->field_config['monto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['monto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['monto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['monto']['symbol_mon'] = '';
      $this->field_config['monto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['monto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- iva
      $this->field_config['iva']               = array();
      $this->field_config['iva']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['iva']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['iva']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['iva']['symbol_mon'] = '';
      $this->field_config['iva']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['iva']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- dscto
      $this->field_config['dscto']               = array();
      $this->field_config['dscto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['dscto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['dscto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['dscto']['symbol_mon'] = '';
      $this->field_config['dscto']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['dscto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- total
      $this->field_config['total']               = array();
      $this->field_config['total']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['total']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['total']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['total']['symbol_mon'] = '';
      $this->field_config['total']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['total']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- v_pagado
      $this->field_config['v_pagado']               = array();
      $this->field_config['v_pagado']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['v_pagado']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['v_pagado']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['v_pagado']['symbol_mon'] = '';
      $this->field_config['v_pagado']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['v_pagado']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- v_cambio
      $this->field_config['v_cambio']               = array();
      $this->field_config['v_cambio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['v_cambio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['v_cambio']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['v_cambio']['symbol_mon'] = '';
      $this->field_config['v_cambio']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['v_cambio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- iva_porcentaje
      $this->field_config['iva_porcentaje']               = array();
      $this->field_config['iva_porcentaje']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['iva_porcentaje']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['iva_porcentaje']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['iva_porcentaje']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['iva_porcentaje']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- cantidad
      $this->field_config['cantidad']               = array();
      $this->field_config['cantidad']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['cantidad']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['cantidad']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['cantidad']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['cantidad']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- max_dscto
      $this->field_config['max_dscto']               = array();
      $this->field_config['max_dscto']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['max_dscto']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['max_dscto']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['max_dscto']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['max_dscto']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- tipo_vehiculo
      $this->field_config['tipo_vehiculo']               = array();
      $this->field_config['tipo_vehiculo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['tipo_vehiculo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['tipo_vehiculo']['symbol_dec'] = '';
      $this->field_config['tipo_vehiculo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['tipo_vehiculo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Gera_log_access'] = false;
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
          if ('validate_cod' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod');
          }
          if ('validate_cliente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cliente');
          }
          if ('validate_placa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'placa');
          }
          if ('validate_ingreso' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ingreso');
          }
          if ('validate_salida' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'salida');
          }
          if ('validate_resolucion_venta' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resolucion_venta');
          }
          if ('validate_tiempo_tra' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tiempo_tra');
          }
          if ('validate_monto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'monto');
          }
          if ('validate_tipo_tarifa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_tarifa');
          }
          if ('validate_iva' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva');
          }
          if ('validate_dscto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dscto');
          }
          if ('validate_total' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'total');
          }
          if ('validate_v_pagado' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'v_pagado');
          }
          if ('validate_v_cambio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'v_cambio');
          }
          if ('validate_referencia_anter' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'referencia_anter');
          }
          if ('validate_iva_porcentaje' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'iva_porcentaje');
          }
          if ('validate_cantidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cantidad');
          }
          if ('validate_max_dscto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'max_dscto');
          }
          if ('validate_tipo_vehiculo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo_vehiculo');
          }
          control_flota_salida_parqueo_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_cliente_onchange' == $this->NM_ajax_opcao)
          {
              $this->cliente_onChange();
          }
          if ('event_cod_onchange' == $this->NM_ajax_opcao)
          {
              $this->cod_onChange();
          }
          if ('event_dscto_onchange' == $this->NM_ajax_opcao)
          {
              $this->dscto_onChange();
          }
          if ('event_tipo_tarifa_onchange' == $this->NM_ajax_opcao)
          {
              $this->tipo_tarifa_onChange();
          }
          if ('event_v_pagado_onchange' == $this->NM_ajax_opcao)
          {
              $this->v_pagado_onChange();
          }
          if ('event_scajaxbutton_cancelar_facturacion_onclick' == $this->NM_ajax_opcao)
          {
              $this->scajaxbutton_cancelar_facturacion_onClick();
          }
          control_flota_salida_parqueo_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_cliente = $this->cliente;
   $old_value_monto = $this->monto;
   $old_value_iva = $this->iva;
   $old_value_dscto = $this->dscto;
   $old_value_total = $this->total;
   $old_value_v_pagado = $this->v_pagado;
   $old_value_v_cambio = $this->v_cambio;
   $old_value_iva_porcentaje = $this->iva_porcentaje;
   $old_value_cantidad = $this->cantidad;
   $old_value_max_dscto = $this->max_dscto;
   $old_value_tipo_vehiculo = $this->tipo_vehiculo;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cliente");

   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto = $this->dscto;
   $unformatted_value_total = $this->total;
   $unformatted_value_v_pagado = $this->v_pagado;
   $unformatted_value_v_cambio = $this->v_cambio;
   $unformatted_value_iva_porcentaje = $this->iva_porcentaje;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_max_dscto = $this->max_dscto;
   $unformatted_value_tipo_vehiculo = $this->tipo_vehiculo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion + ' - ' + razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE concat(identificacion, ' - ', razon_social) LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE identificacion&' - '&razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion + ' - ' + razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE identificacion||' - '||razon_social LIKE '%" . substr($this->Db->qstr($this->cliente), 1, -1) . "%' ORDER BY identificacion, ' - ', razon_social";
   }

   $this->cliente = $old_value_cliente;
   $this->monto = $old_value_monto;
   $this->iva = $old_value_iva;
   $this->dscto = $old_value_dscto;
   $this->total = $old_value_total;
   $this->v_pagado = $old_value_v_pagado;
   $this->v_cambio = $old_value_v_cambio;
   $this->iva_porcentaje = $old_value_iva_porcentaje;
   $this->cantidad = $old_value_cantidad;
   $this->max_dscto = $old_value_max_dscto;
   $this->tipo_vehiculo = $old_value_tipo_vehiculo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          control_flota_salida_parqueo_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              control_flota_salida_parqueo_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  control_flota_salida_parqueo_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  control_flota_salida_parqueo_mob_pack_ajax_response();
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
          $this->cod = "" ;  
          $this->placa = "" ;  
          $this->ingreso = "" ;  
          $this->salida = "" ;  
          $this->tiempo_tra = "" ;  
          $this->monto = "" ;  
          $this->dscto = "0" ;  
          $this->iva = "" ;  
          $this->total = "" ;  
          $this->v_pagado = "" ;  
          $this->v_cambio = "" ;  
          $this->referencia_anter = "" ;  
          $this->iva_porcentaje = "" ;  
          $this->cantidad = "" ;  
          $this->max_dscto = "" ;  
          $this->tipo_tarifa = "1" ;  
          $this->tipo_vehiculo = "" ;  
          $this->cliente = "" ;  
          $this->resolucion_venta = "" ;  
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form'] as $NM_campo => $NM_valor)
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "" || $campos_erro != "" || !isset($this->bok) || $this->bok != "OK" || $this->nmgp_opcao == "recarga")
      {
          if ($Campos_Crit == "" && empty($Campos_Falta) && $this->Campos_Mens_erro == "" && !isset($this->bok) && $this->nmgp_opcao != "recarga")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos']))
              { 
                  $cod = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][0]; 
                  $cliente = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][1]; 
                  $placa = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][2]; 
                  $ingreso = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][3]; 
                  $salida = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][4]; 
                  $resolucion_venta = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][5]; 
                  $tiempo_tra = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][6]; 
                  $monto = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][7]; 
                  $tipo_tarifa = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][8]; 
                  $iva = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][9]; 
                  $dscto = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][10]; 
                  $total = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][11]; 
                  $v_pagado = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][12]; 
                  $v_cambio = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][13]; 
                  $referencia_anter = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][14]; 
                  $iva_porcentaje = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][15]; 
                  $cantidad = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][16]; 
                  $max_dscto = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][17]; 
                  $tipo_vehiculo = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][18]; 
              } 
          }
          $this->nm_gera_html();
          $this->NM_close_db(); 
      }
      elseif (isset($this->bok) && $this->bok == "OK")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'] = array(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][0] = $this->cod; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][1] = $this->cliente; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][2] = $this->placa; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][3] = $this->ingreso; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][4] = $this->salida; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][5] = $this->resolucion_venta; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][6] = $this->tiempo_tra; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][7] = $this->monto; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][8] = $this->tipo_tarifa; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][9] = $this->iva; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][10] = $this->dscto; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][11] = $this->total; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][12] = $this->v_pagado; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][13] = $this->v_cambio; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][14] = $this->referencia_anter; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][15] = $this->iva_porcentaje; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][16] = $this->cantidad; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][17] = $this->max_dscto; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['campos'][18] = $this->tipo_vehiculo; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['redir'] == "redir")
          {
              $this->nmgp_redireciona(); 
          }
          else
          {
              $contr_menu = "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['iframe_menu'])
              {
                  $contr_menu = "glo_menu";
              }
              if (isset($_SESSION['scriptcase']['sc_ult_apl_menu']) && in_array("control_flota_salida_parqueo_mob", $_SESSION['scriptcase']['sc_ult_apl_menu']))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona_form("control_flota_salida_parqueo_mob_fim.php", $this->nm_location, $contr_menu); 
              }
              else
              {
                  $this->nm_gera_html();
                  if (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['embutida_proc'])
                  { 
                      $this->NM_close_db(); 
                  } 
              }
          }
          $this->NM_close_db(); 
          if ($this->NM_ajax_flag)
          {
              control_flota_salida_parqueo_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "control_flota_salida_parqueo_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("SALIDA DE PARQUEADERO") ?></TITLE>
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
<form name="Fdown" method="get" action="control_flota_salida_parqueo_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="control_flota_salida_parqueo_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="control_flota_salida_parqueo_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'control_flota_salida_parqueo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'control_flota_salida_parqueo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'control_flota_salida_parqueo_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               control_flota_salida_parqueo_mob_pack_ajax_response();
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
   function sc_btn_reimprimir_ultima_fact() 
   {
        global $nm_url_saida, $teste_validade, 
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;
 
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
      var sc_userSweetAlertDisplayed = false;
    </SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
    <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
<?php
include_once("control_flota_salida_parqueo_mob_sajax_js.php");
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
    <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
    <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
  <?php 
  if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
  { 
  ?> 
  <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
  <?php 
  } 
  ?> 
 </head>
  <body class="scFormPage">
      <table class="scFormTabela" align="center"><tr><td>
<?php
      $varloc_btn_php = array();
      $nmgp_opcao_saida_php = "igual";
      $nmgp_opc_ant_saida_php = "";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opc_ant'] == "novo" || $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opc_ant'] == "incluir")
      {
          $nmgp_opc_ant_saida_php = "novo";
          $nmgp_opcao_saida_php   = "recarga";
      }
      else
      {
          if (!isset($this->sc_last_fac) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form']['sc_last_fac']))
          {
              $varloc_btn_php['sc_last_fac'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form']['sc_last_fac'];
          }
      }
      $nm_f_saida = "control_flota_salida_parqueo_mob.php";
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      if (!empty($this->field_config['monto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp'], $this->field_config['monto']['symbol_mon']); 
          nm_limpa_valor($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['dscto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp'], $this->field_config['dscto']['symbol_mon']); 
          nm_limpa_valor($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['total']['symbol_dec']))
      {
          $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']); 
          nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['v_pagado']['symbol_dec']))
      {
          $this->sc_remove_currency($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp'], $this->field_config['v_pagado']['symbol_mon']); 
          nm_limpa_valor($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['v_cambio']['symbol_dec']))
      {
          $this->sc_remove_currency($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp'], $this->field_config['v_cambio']['symbol_mon']); 
          nm_limpa_valor($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['iva_porcentaje']['symbol_dec']))
      {
          nm_limpa_valor($this->iva_porcentaje, $this->field_config['iva_porcentaje']['symbol_dec'], $this->field_config['iva_porcentaje']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['cantidad']['symbol_dec']))
      {
          nm_limpa_valor($this->cantidad, $this->field_config['cantidad']['symbol_dec'], $this->field_config['cantidad']['symbol_grp']) ; 
      }
      if (!empty($this->field_config['max_dscto']['symbol_dec']))
      {
          nm_limpa_valor($this->max_dscto, $this->field_config['max_dscto']['symbol_dec'], $this->field_config['max_dscto']['symbol_grp']) ; 
      }
      nm_limpa_numero($this->tipo_vehiculo, $this->field_config['tipo_vehiculo']['symbol_grp']) ; 
      foreach ($varloc_btn_php as $cmp => $val_cmp)
      {
          $this->$cmp = $val_cmp;
      }
      $_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
   
      $nm_select = "
	SELECT doc_factura
	FROM factura_caja 
	WHERE 
		usuario='$this->sc_temp_usr_login' AND centrocost=$this->sc_temp_usr_centrocostos AND 
		tipo_venta=1 AND DATE(fecha_fact) = CURDATE() ORDER BY id_t DESC LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_last_fac = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->sc_last_fac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->sc_last_fac = false;
          $this->sc_last_fac_erro = $this->Db->ErrorMsg();
      } 
;

$doc = !empty($this->sc_last_fac ) ? $this->sc_last_fac[0][0] : '';

 if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
 if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('blank_parqueadero_facturacion') . "/", $this->nm_location, "cliente_id?#?" . NM_encode_input('') . "?@?" . "referencia_anter?#?" . NM_encode_input('') . "?@?" . "descuento_total?#?" . NM_encode_input("0") . "?@?" . "cantidad_total?#?" . NM_encode_input("0") . "?@?" . "total_factura?#?" . NM_encode_input("0") . "?@?" . "valor_pagado?#?" . NM_encode_input("0") . "?@?" . "cambio?#?" . NM_encode_input("0") . "?@?" . "resolucion_venta?#?" . NM_encode_input('') . "?@?" . "reimprimir_fact?#?" . NM_encode_input($doc) . "?@?","_self", '', 440, 630);
 };
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off'; 
    echo ob_get_clean();
?>
      </td></tr><tr><td align="center">
      <form name="FPHP" method="post" 
                        action="<?php echo $nm_f_saida ?>" 
                        target="_self">
      <input type=hidden name="nmgp_opcao" value=""/>
      <input type=hidden name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>"/>
      <input type=hidden name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>"/>
      <input type=hidden name="resolucion_venta" value="<?php echo $this->form_encode_input($this->resolucion_venta) ?>"/>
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
           case 'cod':
               return "Código de barra";
               break;
           case 'cliente':
               return "Cliente";
               break;
           case 'placa':
               return "Placa";
               break;
           case 'ingreso':
               return "Fecha  y Hora de Ingreso";
               break;
           case 'salida':
               return "Fecha y Hora de Salida";
               break;
           case 'resolucion_venta':
               return "Resolución de facturación";
               break;
           case 'tiempo_tra':
               return "Tiempo Transcurrido";
               break;
           case 'monto':
               return "Subtotal";
               break;
           case 'tipo_tarifa':
               return "Tipo de tarifa";
               break;
           case 'iva':
               return "IVA";
               break;
           case 'dscto':
               return "Descuento";
               break;
           case 'total':
               return "TOTAL";
               break;
           case 'v_pagado':
               return "Valor Pagado";
               break;
           case 'v_cambio':
               return "Cambio";
               break;
           case 'referencia_anter':
               return "referencia_anter";
               break;
           case 'iva_porcentaje':
               return "iva_porcentaje";
               break;
           case 'cantidad':
               return "cantidad";
               break;
           case 'max_dscto':
               return "max_dscto";
               break;
           case 'tipo_vehiculo':
               return "tipo_vehiculo";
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
              if (!isset($this->NM_ajax_info['errList']['geral_control_flota_salida_parqueo_mob']) || !is_array($this->NM_ajax_info['errList']['geral_control_flota_salida_parqueo_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_control_flota_salida_parqueo_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_control_flota_salida_parqueo_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'cod' == $filtro)
        $this->ValidateField_cod($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cliente' == $filtro)
        $this->ValidateField_cliente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'placa' == $filtro)
        $this->ValidateField_placa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ingreso' == $filtro)
        $this->ValidateField_ingreso($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'salida' == $filtro)
        $this->ValidateField_salida($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resolucion_venta' == $filtro)
        $this->ValidateField_resolucion_venta($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tiempo_tra' == $filtro)
        $this->ValidateField_tiempo_tra($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'monto' == $filtro)
        $this->ValidateField_monto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_tarifa' == $filtro)
        $this->ValidateField_tipo_tarifa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva' == $filtro)
        $this->ValidateField_iva($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dscto' == $filtro)
        $this->ValidateField_dscto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'total' == $filtro)
        $this->ValidateField_total($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'v_pagado' == $filtro)
        $this->ValidateField_v_pagado($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'v_cambio' == $filtro)
        $this->ValidateField_v_cambio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'referencia_anter' == $filtro)
        $this->ValidateField_referencia_anter($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'iva_porcentaje' == $filtro)
        $this->ValidateField_iva_porcentaje($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cantidad' == $filtro)
        $this->ValidateField_cantidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'max_dscto' == $filtro)
        $this->ValidateField_max_dscto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo_vehiculo' == $filtro)
        $this->ValidateField_tipo_vehiculo($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

      if (empty($Campos_Crit) && empty($Campos_Falta) && empty($this->Campos_Mens_erro))
      {
          if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
          {
              $_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_cantidad = $this->cantidad;
    $original_cliente = $this->cliente;
    $original_cod = $this->cod;
    $original_dscto = $this->dscto;
    $original_referencia_anter = $this->referencia_anter;
    $original_resolucion_venta = $this->resolucion_venta;
    $original_salida = $this->salida;
    $original_tiempo_tra = $this->tiempo_tra;
    $original_total = $this->total;
    $original_v_cambio = $this->v_cambio;
    $original_v_pagado = $this->v_pagado;
}
if (!isset($this->sc_temp_head_loading)) {$this->sc_temp_head_loading = (isset($_SESSION['head_loading'])) ? $_SESSION['head_loading'] : "";}
  echo $this->sc_temp_head_loading;

if ($this->get_ptv_usuario()) {
	
	if (!empty($this->cliente )) {
		
		if ($this->total  > 0) {
			
     $nm_select ="  				UPDATE flota_ing_sal_vehiculo   				SET salida = '".$this->salida ."', tiempo_total = '".$this->tiempo_tra ."'   				WHERE id = ".$this->cod ; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                control_flota_salida_parqueo_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

			$descuento_total = $this->dscto  ? $this->dscto  : 0; 
			$cantidad_total = $this->cantidad ; 
			$total_factura = $this->total ;
			$valor_pagado = $this->v_pagado ;
			$cambio = $this->v_cambio ;

			 if (isset($this->sc_temp_head_loading)) { $_SESSION['head_loading'] = $this->sc_temp_head_loading;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('blank_parqueadero_facturacion') . "/", $this->nm_location, "cliente_id?#?" . NM_encode_input($this->cliente ) . "?@?" . "referencia_anter?#?" . NM_encode_input($this->referencia_anter ) . "?@?" . "descuento_total?#?" . NM_encode_input($descuento_total) . "?@?" . "cantidad_total?#?" . NM_encode_input($cantidad_total) . "?@?" . "total_factura?#?" . NM_encode_input($total_factura) . "?@?" . "valor_pagado?#?" . NM_encode_input($valor_pagado) . "?@?" . "cambio?#?" . NM_encode_input($cambio) . "?@?" . "salida_id?#?" . NM_encode_input($this->cod ) . "?@?" . "resolucion_venta?#?" . NM_encode_input("".$this->resolucion_venta ."") . "?@?" . "reimprimir_fact?#?" . NM_encode_input('') . "?@?", "_self", "ret_self", 440, 630);
 };
		} else {
			$this->nm_mens_alert[] = "Verifique los valores y vuelva a intentarlo"; $this->nm_params_alert[] = [
				'title' => 'Total no puede estar en cero',
				'type' => 'error'
			]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Verifique los valores y vuelva a intentarlo", [
				'title' => 'Total no puede estar en cero',
				'type' => 'error'
			]); }}

	} else {
		$this->nm_mens_alert[] = "Debe configurar el cliente por defecto en <strong>Parqueader > Utilidades > Configuraciones</strong>"; $this->nm_params_alert[] = [
			'title' => 'Cliente no encontrar',
			'type' => 'error'
		]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Debe configurar el cliente por defecto en <strong>Parqueader > Utilidades > Configuraciones</strong>", [
			'title' => 'Cliente no encontrar',
			'type' => 'error'
		]); }}
	
} else {
	$this->nm_mens_alert[] = "Configurarlos en <strong>Ventas > Usuario/Caja</strong>"; $this->nm_params_alert[] = [
		'title' => 'Este usuario no tiene parametros de facturación para la venta',
		'type' => 'error'
	]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Configurarlos en <strong>Ventas > Usuario/Caja</strong>", [
		'title' => 'Este usuario no tiene parametros de facturación para la venta',
		'type' => 'error'
	]); }}
if (isset($this->sc_temp_head_loading)) { $_SESSION['head_loading'] = $this->sc_temp_head_loading;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_cantidad != $this->cantidad || (isset($bFlagRead_cantidad) && $bFlagRead_cantidad)))
    {
        $this->ajax_return_values_cantidad(true);
    }
    if (($original_cliente != $this->cliente || (isset($bFlagRead_cliente) && $bFlagRead_cliente)))
    {
        $this->ajax_return_values_cliente(true);
    }
    if (($original_cod != $this->cod || (isset($bFlagRead_cod) && $bFlagRead_cod)))
    {
        $this->ajax_return_values_cod(true);
    }
    if (($original_dscto != $this->dscto || (isset($bFlagRead_dscto) && $bFlagRead_dscto)))
    {
        $this->ajax_return_values_dscto(true);
    }
    if (($original_referencia_anter != $this->referencia_anter || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter)))
    {
        $this->ajax_return_values_referencia_anter(true);
    }
    if (($original_resolucion_venta != $this->resolucion_venta || (isset($bFlagRead_resolucion_venta) && $bFlagRead_resolucion_venta)))
    {
        $this->ajax_return_values_resolucion_venta(true);
    }
    if (($original_salida != $this->salida || (isset($bFlagRead_salida) && $bFlagRead_salida)))
    {
        $this->ajax_return_values_salida(true);
    }
    if (($original_tiempo_tra != $this->tiempo_tra || (isset($bFlagRead_tiempo_tra) && $bFlagRead_tiempo_tra)))
    {
        $this->ajax_return_values_tiempo_tra(true);
    }
    if (($original_total != $this->total || (isset($bFlagRead_total) && $bFlagRead_total)))
    {
        $this->ajax_return_values_total(true);
    }
    if (($original_v_cambio != $this->v_cambio || (isset($bFlagRead_v_cambio) && $bFlagRead_v_cambio)))
    {
        $this->ajax_return_values_v_cambio(true);
    }
    if (($original_v_pagado != $this->v_pagado || (isset($bFlagRead_v_pagado) && $bFlagRead_v_pagado)))
    {
        $this->ajax_return_values_v_pagado(true);
    }
}
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off'; 
          }
      }
   }

    function ValidateField_cod(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Código de barra " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod']))
              {
                  $Campos_Erros['cod'] = array();
              }
              $Campos_Erros['cod'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod']) || !is_array($this->NM_ajax_info['errList']['cod']))
              {
                  $this->NM_ajax_info['errList']['cod'] = array();
              }
              $this->NM_ajax_info['errList']['cod'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cod';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cod

    function ValidateField_cliente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cliente === "" || is_null($this->cliente))  
      { 
          $this->cliente = 0;
          $this->sc_force_zero[] = 'cliente';
      } 
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cliente != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->cliente) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cliente: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cliente']))
                  {
                      $Campos_Erros['cliente'] = array();
                  }
                  $Campos_Erros['cliente'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cliente']) || !is_array($this->NM_ajax_info['errList']['cliente']))
                  {
                      $this->NM_ajax_info['errList']['cliente'] = array();
                  }
                  $this->NM_ajax_info['errList']['cliente'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cliente, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cliente; " ; 
                  if (!isset($Campos_Erros['cliente']))
                  {
                      $Campos_Erros['cliente'] = array();
                  }
                  $Campos_Erros['cliente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cliente']) || !is_array($this->NM_ajax_info['errList']['cliente']))
                  {
                      $this->NM_ajax_info['errList']['cliente'] = array();
                  }
                  $this->NM_ajax_info['errList']['cliente'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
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

    function ValidateField_placa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->placa) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Placa " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['placa']))
              {
                  $Campos_Erros['placa'] = array();
              }
              $Campos_Erros['placa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['placa']) || !is_array($this->NM_ajax_info['errList']['placa']))
              {
                  $this->NM_ajax_info['errList']['placa'] = array();
              }
              $this->NM_ajax_info['errList']['placa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'placa';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_placa

    function ValidateField_ingreso(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->ingreso) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Fecha  y Hora de Ingreso " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['ingreso']))
              {
                  $Campos_Erros['ingreso'] = array();
              }
              $Campos_Erros['ingreso'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['ingreso']) || !is_array($this->NM_ajax_info['errList']['ingreso']))
              {
                  $this->NM_ajax_info['errList']['ingreso'] = array();
              }
              $this->NM_ajax_info['errList']['ingreso'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ingreso';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ingreso

    function ValidateField_salida(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->salida) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Fecha y Hora de Salida " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['salida']))
              {
                  $Campos_Erros['salida'] = array();
              }
              $Campos_Erros['salida'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['salida']) || !is_array($this->NM_ajax_info['errList']['salida']))
              {
                  $this->NM_ajax_info['errList']['salida'] = array();
              }
              $this->NM_ajax_info['errList']['salida'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'salida';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_salida

    function ValidateField_resolucion_venta(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resolucion_venta) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']) && !in_array($this->resolucion_venta, $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resolucion_venta']))
                   {
                       $Campos_Erros['resolucion_venta'] = array();
                   }
                   $Campos_Erros['resolucion_venta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resolucion_venta']) || !is_array($this->NM_ajax_info['errList']['resolucion_venta']))
                   {
                       $this->NM_ajax_info['errList']['resolucion_venta'] = array();
                   }
                   $this->NM_ajax_info['errList']['resolucion_venta'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resolucion_venta';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resolucion_venta

    function ValidateField_tiempo_tra(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->tiempo_tra) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Tiempo Transcurrido " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['tiempo_tra']))
              {
                  $Campos_Erros['tiempo_tra'] = array();
              }
              $Campos_Erros['tiempo_tra'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['tiempo_tra']) || !is_array($this->NM_ajax_info['errList']['tiempo_tra']))
              {
                  $this->NM_ajax_info['errList']['tiempo_tra'] = array();
              }
              $this->NM_ajax_info['errList']['tiempo_tra'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tiempo_tra';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tiempo_tra

    function ValidateField_monto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->monto === "" || is_null($this->monto))  
      { 
          $this->monto = 0;
          $this->sc_force_zero[] = 'monto';
      } 
      if (!empty($this->field_config['monto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp'], $this->field_config['monto']['symbol_mon']); 
          nm_limpa_valor($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp']) ; 
          if ('.' == substr($this->monto, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->monto, 1)))
              {
                  $this->monto = '';
              }
              else
              {
                  $this->monto = '0' . $this->monto;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->monto != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->monto, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->monto, -1))
              {
                  $iTestSize++;
                  $this->monto = '-' . substr($this->monto, 0, -1);
              }
              if (strlen($this->monto) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Subtotal: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['monto']))
                  {
                      $Campos_Erros['monto'] = array();
                  }
                  $Campos_Erros['monto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['monto']) || !is_array($this->NM_ajax_info['errList']['monto']))
                  {
                      $this->NM_ajax_info['errList']['monto'] = array();
                  }
                  $this->NM_ajax_info['errList']['monto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->monto, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Subtotal; " ; 
                  if (!isset($Campos_Erros['monto']))
                  {
                      $Campos_Erros['monto'] = array();
                  }
                  $Campos_Erros['monto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['monto']) || !is_array($this->NM_ajax_info['errList']['monto']))
                  {
                      $this->NM_ajax_info['errList']['monto'] = array();
                  }
                  $this->NM_ajax_info['errList']['monto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'monto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_monto

    function ValidateField_tipo_tarifa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_tarifa == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_tarifa';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_tarifa

    function ValidateField_iva(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->iva === "" || is_null($this->iva))  
      { 
          $this->iva = 0;
          $this->sc_force_zero[] = 'iva';
      } 
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
          $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']); 
          nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']) ; 
          if ('.' == substr($this->iva, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->iva, 1)))
              {
                  $this->iva = '';
              }
              else
              {
                  $this->iva = '0' . $this->iva;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->iva != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->iva, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->iva, -1))
              {
                  $iTestSize++;
                  $this->iva = '-' . substr($this->iva, 0, -1);
              }
              if (strlen($this->iva) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "IVA: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['iva']))
                  {
                      $Campos_Erros['iva'] = array();
                  }
                  $Campos_Erros['iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['iva']) || !is_array($this->NM_ajax_info['errList']['iva']))
                  {
                      $this->NM_ajax_info['errList']['iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->iva, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "IVA; " ; 
                  if (!isset($Campos_Erros['iva']))
                  {
                      $Campos_Erros['iva'] = array();
                  }
                  $Campos_Erros['iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['iva']) || !is_array($this->NM_ajax_info['errList']['iva']))
                  {
                      $this->NM_ajax_info['errList']['iva'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'iva';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_iva

    function ValidateField_dscto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dscto === "" || is_null($this->dscto))  
      { 
          $this->dscto = 0;
          $this->sc_force_zero[] = 'dscto';
      } 
      if (!empty($this->field_config['dscto']['symbol_dec']))
      {
          $this->sc_remove_currency($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp'], $this->field_config['dscto']['symbol_mon']); 
          nm_limpa_valor($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp']) ; 
          if ('.' == substr($this->dscto, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->dscto, 1)))
              {
                  $this->dscto = '';
              }
              else
              {
                  $this->dscto = '0' . $this->dscto;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dscto != '')  
          { 
              $iTestSize = 21;
              if (strlen($this->dscto) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Descuento: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dscto']))
                  {
                      $Campos_Erros['dscto'] = array();
                  }
                  $Campos_Erros['dscto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dscto']) || !is_array($this->NM_ajax_info['errList']['dscto']))
                  {
                      $this->NM_ajax_info['errList']['dscto'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dscto, 18, 2, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Descuento; " ; 
                  if (!isset($Campos_Erros['dscto']))
                  {
                      $Campos_Erros['dscto'] = array();
                  }
                  $Campos_Erros['dscto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dscto']) || !is_array($this->NM_ajax_info['errList']['dscto']))
                  {
                      $this->NM_ajax_info['errList']['dscto'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dscto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dscto

    function ValidateField_total(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->total === "" || is_null($this->total))  
      { 
          $this->total = 0;
          $this->sc_force_zero[] = 'total';
      } 
      if (!empty($this->field_config['total']['symbol_dec']))
      {
          $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']); 
          nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']) ; 
          if ('.' == substr($this->total, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->total, 1)))
              {
                  $this->total = '';
              }
              else
              {
                  $this->total = '0' . $this->total;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->total != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->total, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->total, -1))
              {
                  $iTestSize++;
                  $this->total = '-' . substr($this->total, 0, -1);
              }
              if (strlen($this->total) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "TOTAL: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['total']))
                  {
                      $Campos_Erros['total'] = array();
                  }
                  $Campos_Erros['total'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['total']) || !is_array($this->NM_ajax_info['errList']['total']))
                  {
                      $this->NM_ajax_info['errList']['total'] = array();
                  }
                  $this->NM_ajax_info['errList']['total'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->total, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "TOTAL; " ; 
                  if (!isset($Campos_Erros['total']))
                  {
                      $Campos_Erros['total'] = array();
                  }
                  $Campos_Erros['total'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['total']) || !is_array($this->NM_ajax_info['errList']['total']))
                  {
                      $this->NM_ajax_info['errList']['total'] = array();
                  }
                  $this->NM_ajax_info['errList']['total'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'total';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_total

    function ValidateField_v_pagado(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if (!empty($this->field_config['v_pagado']['symbol_dec']))
      {
          $this->sc_remove_currency($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp'], $this->field_config['v_pagado']['symbol_mon']); 
          nm_limpa_valor($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp']) ; 
          if ('.' == substr($this->v_pagado, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->v_pagado, 1)))
              {
                  $this->v_pagado = '';
              }
              else
              {
                  $this->v_pagado = '0' . $this->v_pagado;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->v_pagado != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->v_pagado, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->v_pagado, -1))
              {
                  $iTestSize++;
                  $this->v_pagado = '-' . substr($this->v_pagado, 0, -1);
              }
              if (strlen($this->v_pagado) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor Pagado: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['v_pagado']))
                  {
                      $Campos_Erros['v_pagado'] = array();
                  }
                  $Campos_Erros['v_pagado'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['v_pagado']) || !is_array($this->NM_ajax_info['errList']['v_pagado']))
                  {
                      $this->NM_ajax_info['errList']['v_pagado'] = array();
                  }
                  $this->NM_ajax_info['errList']['v_pagado'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->v_pagado, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor Pagado; " ; 
                  if (!isset($Campos_Erros['v_pagado']))
                  {
                      $Campos_Erros['v_pagado'] = array();
                  }
                  $Campos_Erros['v_pagado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['v_pagado']) || !is_array($this->NM_ajax_info['errList']['v_pagado']))
                  {
                      $this->NM_ajax_info['errList']['v_pagado'] = array();
                  }
                  $this->NM_ajax_info['errList']['v_pagado'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['php_cmp_required']['v_pagado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['php_cmp_required']['v_pagado'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Valor Pagado" ; 
              if (!isset($Campos_Erros['v_pagado']))
              {
                  $Campos_Erros['v_pagado'] = array();
              }
              $Campos_Erros['v_pagado'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['v_pagado']) || !is_array($this->NM_ajax_info['errList']['v_pagado']))
                  {
                      $this->NM_ajax_info['errList']['v_pagado'] = array();
                  }
                  $this->NM_ajax_info['errList']['v_pagado'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'v_pagado';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_v_pagado

    function ValidateField_v_cambio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->v_cambio === "" || is_null($this->v_cambio))  
      { 
          $this->v_cambio = 0;
          $this->sc_force_zero[] = 'v_cambio';
      } 
      if (!empty($this->field_config['v_cambio']['symbol_dec']))
      {
          $this->sc_remove_currency($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp'], $this->field_config['v_cambio']['symbol_mon']); 
          nm_limpa_valor($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp']) ; 
          if ('.' == substr($this->v_cambio, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->v_cambio, 1)))
              {
                  $this->v_cambio = '';
              }
              else
              {
                  $this->v_cambio = '0' . $this->v_cambio;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->v_cambio != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->v_cambio, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->v_cambio, -1))
              {
                  $iTestSize++;
                  $this->v_cambio = '-' . substr($this->v_cambio, 0, -1);
              }
              if (strlen($this->v_cambio) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cambio: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['v_cambio']))
                  {
                      $Campos_Erros['v_cambio'] = array();
                  }
                  $Campos_Erros['v_cambio'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['v_cambio']) || !is_array($this->NM_ajax_info['errList']['v_cambio']))
                  {
                      $this->NM_ajax_info['errList']['v_cambio'] = array();
                  }
                  $this->NM_ajax_info['errList']['v_cambio'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->v_cambio, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cambio; " ; 
                  if (!isset($Campos_Erros['v_cambio']))
                  {
                      $Campos_Erros['v_cambio'] = array();
                  }
                  $Campos_Erros['v_cambio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['v_cambio']) || !is_array($this->NM_ajax_info['errList']['v_cambio']))
                  {
                      $this->NM_ajax_info['errList']['v_cambio'] = array();
                  }
                  $this->NM_ajax_info['errList']['v_cambio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'v_cambio';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_v_cambio

    function ValidateField_referencia_anter(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->referencia_anter) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "referencia_anter " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['referencia_anter']))
              {
                  $Campos_Erros['referencia_anter'] = array();
              }
              $Campos_Erros['referencia_anter'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['referencia_anter']) || !is_array($this->NM_ajax_info['errList']['referencia_anter']))
              {
                  $this->NM_ajax_info['errList']['referencia_anter'] = array();
              }
              $this->NM_ajax_info['errList']['referencia_anter'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'referencia_anter';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_referencia_anter

    function ValidateField_iva_porcentaje(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->iva_porcentaje === "" || is_null($this->iva_porcentaje))  
      { 
          $this->iva_porcentaje = 0;
          $this->sc_force_zero[] = 'iva_porcentaje';
      } 
      if (!empty($this->field_config['iva_porcentaje']['symbol_dec']))
      {
          nm_limpa_valor($this->iva_porcentaje, $this->field_config['iva_porcentaje']['symbol_dec'], $this->field_config['iva_porcentaje']['symbol_grp']) ; 
          if ('.' == substr($this->iva_porcentaje, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->iva_porcentaje, 1)))
              {
                  $this->iva_porcentaje = '';
              }
              else
              {
                  $this->iva_porcentaje = '0' . $this->iva_porcentaje;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->iva_porcentaje != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->iva_porcentaje, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->iva_porcentaje, -1))
              {
                  $iTestSize++;
                  $this->iva_porcentaje = '-' . substr($this->iva_porcentaje, 0, -1);
              }
              if (strlen($this->iva_porcentaje) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "iva_porcentaje: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['iva_porcentaje']))
                  {
                      $Campos_Erros['iva_porcentaje'] = array();
                  }
                  $Campos_Erros['iva_porcentaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['iva_porcentaje']) || !is_array($this->NM_ajax_info['errList']['iva_porcentaje']))
                  {
                      $this->NM_ajax_info['errList']['iva_porcentaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva_porcentaje'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->iva_porcentaje, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "iva_porcentaje; " ; 
                  if (!isset($Campos_Erros['iva_porcentaje']))
                  {
                      $Campos_Erros['iva_porcentaje'] = array();
                  }
                  $Campos_Erros['iva_porcentaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['iva_porcentaje']) || !is_array($this->NM_ajax_info['errList']['iva_porcentaje']))
                  {
                      $this->NM_ajax_info['errList']['iva_porcentaje'] = array();
                  }
                  $this->NM_ajax_info['errList']['iva_porcentaje'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'iva_porcentaje';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_iva_porcentaje

    function ValidateField_cantidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cantidad === "" || is_null($this->cantidad))  
      { 
          $this->cantidad = 0;
          $this->sc_force_zero[] = 'cantidad';
      } 
      if (!empty($this->field_config['cantidad']['symbol_dec']))
      {
          nm_limpa_valor($this->cantidad, $this->field_config['cantidad']['symbol_dec'], $this->field_config['cantidad']['symbol_grp']) ; 
          if ('.' == substr($this->cantidad, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->cantidad, 1)))
              {
                  $this->cantidad = '';
              }
              else
              {
                  $this->cantidad = '0' . $this->cantidad;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->cantidad != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->cantidad, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->cantidad, -1))
              {
                  $iTestSize++;
                  $this->cantidad = '-' . substr($this->cantidad, 0, -1);
              }
              if (strlen($this->cantidad) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "cantidad: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['cantidad']))
                  {
                      $Campos_Erros['cantidad'] = array();
                  }
                  $Campos_Erros['cantidad'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['cantidad']) || !is_array($this->NM_ajax_info['errList']['cantidad']))
                  {
                      $this->NM_ajax_info['errList']['cantidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['cantidad'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->cantidad, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "cantidad; " ; 
                  if (!isset($Campos_Erros['cantidad']))
                  {
                      $Campos_Erros['cantidad'] = array();
                  }
                  $Campos_Erros['cantidad'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['cantidad']) || !is_array($this->NM_ajax_info['errList']['cantidad']))
                  {
                      $this->NM_ajax_info['errList']['cantidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['cantidad'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cantidad';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cantidad

    function ValidateField_max_dscto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->max_dscto === "" || is_null($this->max_dscto))  
      { 
          $this->max_dscto = 0;
          $this->sc_force_zero[] = 'max_dscto';
      } 
      if (!empty($this->field_config['max_dscto']['symbol_dec']))
      {
          nm_limpa_valor($this->max_dscto, $this->field_config['max_dscto']['symbol_dec'], $this->field_config['max_dscto']['symbol_grp']) ; 
          if ('.' == substr($this->max_dscto, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->max_dscto, 1)))
              {
                  $this->max_dscto = '';
              }
              else
              {
                  $this->max_dscto = '0' . $this->max_dscto;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->max_dscto != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->max_dscto, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->max_dscto, -1))
              {
                  $iTestSize++;
                  $this->max_dscto = '-' . substr($this->max_dscto, 0, -1);
              }
              if (strlen($this->max_dscto) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "max_dscto: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['max_dscto']))
                  {
                      $Campos_Erros['max_dscto'] = array();
                  }
                  $Campos_Erros['max_dscto'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['max_dscto']) || !is_array($this->NM_ajax_info['errList']['max_dscto']))
                  {
                      $this->NM_ajax_info['errList']['max_dscto'] = array();
                  }
                  $this->NM_ajax_info['errList']['max_dscto'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->max_dscto, 18, 2, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "max_dscto; " ; 
                  if (!isset($Campos_Erros['max_dscto']))
                  {
                      $Campos_Erros['max_dscto'] = array();
                  }
                  $Campos_Erros['max_dscto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['max_dscto']) || !is_array($this->NM_ajax_info['errList']['max_dscto']))
                  {
                      $this->NM_ajax_info['errList']['max_dscto'] = array();
                  }
                  $this->NM_ajax_info['errList']['max_dscto'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'max_dscto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_max_dscto

    function ValidateField_tipo_vehiculo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tipo_vehiculo === "" || is_null($this->tipo_vehiculo))  
      { 
          $this->tipo_vehiculo = 0;
          $this->sc_force_zero[] = 'tipo_vehiculo';
      } 
      nm_limpa_numero($this->tipo_vehiculo, $this->field_config['tipo_vehiculo']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->tipo_vehiculo != '')  
          { 
              $iTestSize = 20;
              if ('-' == substr($this->tipo_vehiculo, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->tipo_vehiculo, -1))
              {
                  $iTestSize++;
                  $this->tipo_vehiculo = '-' . substr($this->tipo_vehiculo, 0, -1);
              }
              if (strlen($this->tipo_vehiculo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "tipo_vehiculo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['tipo_vehiculo']))
                  {
                      $Campos_Erros['tipo_vehiculo'] = array();
                  }
                  $Campos_Erros['tipo_vehiculo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['tipo_vehiculo']) || !is_array($this->NM_ajax_info['errList']['tipo_vehiculo']))
                  {
                      $this->NM_ajax_info['errList']['tipo_vehiculo'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_vehiculo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->tipo_vehiculo, 20, 0, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "tipo_vehiculo; " ; 
                  if (!isset($Campos_Erros['tipo_vehiculo']))
                  {
                      $Campos_Erros['tipo_vehiculo'] = array();
                  }
                  $Campos_Erros['tipo_vehiculo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['tipo_vehiculo']) || !is_array($this->NM_ajax_info['errList']['tipo_vehiculo']))
                  {
                      $this->NM_ajax_info['errList']['tipo_vehiculo'] = array();
                  }
                  $this->NM_ajax_info['errList']['tipo_vehiculo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tipo_vehiculo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tipo_vehiculo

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
    $this->nmgp_dados_form['cod'] = $this->cod;
    $this->nmgp_dados_form['cliente'] = $this->cliente;
    $this->nmgp_dados_form['placa'] = $this->placa;
    $this->nmgp_dados_form['ingreso'] = $this->ingreso;
    $this->nmgp_dados_form['salida'] = $this->salida;
    $this->nmgp_dados_form['resolucion_venta'] = $this->resolucion_venta;
    $this->nmgp_dados_form['tiempo_tra'] = $this->tiempo_tra;
    $this->nmgp_dados_form['monto'] = $this->monto;
    $this->nmgp_dados_form['tipo_tarifa'] = $this->tipo_tarifa;
    $this->nmgp_dados_form['iva'] = $this->iva;
    $this->nmgp_dados_form['dscto'] = $this->dscto;
    $this->nmgp_dados_form['total'] = $this->total;
    $this->nmgp_dados_form['v_pagado'] = $this->v_pagado;
    $this->nmgp_dados_form['v_cambio'] = $this->v_cambio;
    $this->nmgp_dados_form['referencia_anter'] = $this->referencia_anter;
    $this->nmgp_dados_form['iva_porcentaje'] = $this->iva_porcentaje;
    $this->nmgp_dados_form['cantidad'] = $this->cantidad;
    $this->nmgp_dados_form['max_dscto'] = $this->max_dscto;
    $this->nmgp_dados_form['tipo_vehiculo'] = $this->tipo_vehiculo;
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['cliente'] = $this->cliente;
      nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      $this->Before_unformat['monto'] = $this->monto;
      if (!empty($this->field_config['monto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp'], $this->field_config['monto']['symbol_mon']);
         nm_limpa_valor($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp']);
      }
      $this->Before_unformat['iva'] = $this->iva;
      if (!empty($this->field_config['iva']['symbol_dec']))
      {
         $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']);
         nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
      }
      $this->Before_unformat['dscto'] = $this->dscto;
      if (!empty($this->field_config['dscto']['symbol_dec']))
      {
         $this->sc_remove_currency($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp'], $this->field_config['dscto']['symbol_mon']);
         nm_limpa_valor($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp']);
      }
      $this->Before_unformat['total'] = $this->total;
      if (!empty($this->field_config['total']['symbol_dec']))
      {
         $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']);
         nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']);
      }
      $this->Before_unformat['v_pagado'] = $this->v_pagado;
      if (!empty($this->field_config['v_pagado']['symbol_dec']))
      {
         $this->sc_remove_currency($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp'], $this->field_config['v_pagado']['symbol_mon']);
         nm_limpa_valor($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp']);
      }
      $this->Before_unformat['v_cambio'] = $this->v_cambio;
      if (!empty($this->field_config['v_cambio']['symbol_dec']))
      {
         $this->sc_remove_currency($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp'], $this->field_config['v_cambio']['symbol_mon']);
         nm_limpa_valor($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp']);
      }
      $this->Before_unformat['iva_porcentaje'] = $this->iva_porcentaje;
      if (!empty($this->field_config['iva_porcentaje']['symbol_dec']))
      {
         nm_limpa_valor($this->iva_porcentaje, $this->field_config['iva_porcentaje']['symbol_dec'], $this->field_config['iva_porcentaje']['symbol_grp']);
      }
      $this->Before_unformat['cantidad'] = $this->cantidad;
      if (!empty($this->field_config['cantidad']['symbol_dec']))
      {
         nm_limpa_valor($this->cantidad, $this->field_config['cantidad']['symbol_dec'], $this->field_config['cantidad']['symbol_grp']);
      }
      $this->Before_unformat['max_dscto'] = $this->max_dscto;
      if (!empty($this->field_config['max_dscto']['symbol_dec']))
      {
         nm_limpa_valor($this->max_dscto, $this->field_config['max_dscto']['symbol_dec'], $this->field_config['max_dscto']['symbol_grp']);
      }
      $this->Before_unformat['tipo_vehiculo'] = $this->tipo_vehiculo;
      nm_limpa_numero($this->tipo_vehiculo, $this->field_config['tipo_vehiculo']['symbol_grp']) ; 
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
      if ($Nome_Campo == "cliente")
      {
          nm_limpa_numero($this->cliente, $this->field_config['cliente']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "monto")
      {
          if (!empty($this->field_config['monto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp'], $this->field_config['monto']['symbol_mon']);
             nm_limpa_valor($this->monto, $this->field_config['monto']['symbol_dec'], $this->field_config['monto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "iva")
      {
          if (!empty($this->field_config['iva']['symbol_dec']))
          {
             $this->sc_remove_currency($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_mon']);
             nm_limpa_valor($this->iva, $this->field_config['iva']['symbol_dec'], $this->field_config['iva']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "dscto")
      {
          if (!empty($this->field_config['dscto']['symbol_dec']))
          {
             $this->sc_remove_currency($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp'], $this->field_config['dscto']['symbol_mon']);
             nm_limpa_valor($this->dscto, $this->field_config['dscto']['symbol_dec'], $this->field_config['dscto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "total")
      {
          if (!empty($this->field_config['total']['symbol_dec']))
          {
             $this->sc_remove_currency($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_mon']);
             nm_limpa_valor($this->total, $this->field_config['total']['symbol_dec'], $this->field_config['total']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "v_pagado")
      {
          if (!empty($this->field_config['v_pagado']['symbol_dec']))
          {
             $this->sc_remove_currency($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp'], $this->field_config['v_pagado']['symbol_mon']);
             nm_limpa_valor($this->v_pagado, $this->field_config['v_pagado']['symbol_dec'], $this->field_config['v_pagado']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "v_cambio")
      {
          if (!empty($this->field_config['v_cambio']['symbol_dec']))
          {
             $this->sc_remove_currency($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp'], $this->field_config['v_cambio']['symbol_mon']);
             nm_limpa_valor($this->v_cambio, $this->field_config['v_cambio']['symbol_dec'], $this->field_config['v_cambio']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "iva_porcentaje")
      {
          if (!empty($this->field_config['iva_porcentaje']['symbol_dec']))
          {
             nm_limpa_valor($this->iva_porcentaje, $this->field_config['iva_porcentaje']['symbol_dec'], $this->field_config['iva_porcentaje']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "cantidad")
      {
          if (!empty($this->field_config['cantidad']['symbol_dec']))
          {
             nm_limpa_valor($this->cantidad, $this->field_config['cantidad']['symbol_dec'], $this->field_config['cantidad']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "max_dscto")
      {
          if (!empty($this->field_config['max_dscto']['symbol_dec']))
          {
             nm_limpa_valor($this->max_dscto, $this->field_config['max_dscto']['symbol_dec'], $this->field_config['max_dscto']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "tipo_vehiculo")
      {
          nm_limpa_numero($this->tipo_vehiculo, $this->field_config['tipo_vehiculo']['symbol_grp']) ; 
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
      if ('' !== $this->cliente || (!empty($format_fields) && isset($format_fields['cliente'])))
      {
          nmgp_Form_Num_Val($this->cliente, $this->field_config['cliente']['symbol_grp'], $this->field_config['cliente']['symbol_dec'], "0", "S", $this->field_config['cliente']['format_neg'], "", "", "-", $this->field_config['cliente']['symbol_fmt']) ; 
      }
      if ('' !== $this->monto || (!empty($format_fields) && isset($format_fields['monto'])))
      {
          nmgp_Form_Num_Val($this->monto, $this->field_config['monto']['symbol_grp'], $this->field_config['monto']['symbol_dec'], "2", "S", $this->field_config['monto']['format_neg'], "", "", "-", $this->field_config['monto']['symbol_fmt']) ; 
      }
      if ('' !== $this->iva || (!empty($format_fields) && isset($format_fields['iva'])))
      {
          nmgp_Form_Num_Val($this->iva, $this->field_config['iva']['symbol_grp'], $this->field_config['iva']['symbol_dec'], "2", "S", $this->field_config['iva']['format_neg'], "", "", "-", $this->field_config['iva']['symbol_fmt']) ; 
      }
      if ('' !== $this->dscto || (!empty($format_fields) && isset($format_fields['dscto'])))
      {
          nmgp_Form_Num_Val($this->dscto, $this->field_config['dscto']['symbol_grp'], $this->field_config['dscto']['symbol_dec'], "2", "S", $this->field_config['dscto']['format_neg'], "", "", "-", $this->field_config['dscto']['symbol_fmt']) ; 
      }
      if ('' !== $this->total || (!empty($format_fields) && isset($format_fields['total'])))
      {
          nmgp_Form_Num_Val($this->total, $this->field_config['total']['symbol_grp'], $this->field_config['total']['symbol_dec'], "2", "S", $this->field_config['total']['format_neg'], "", "", "-", $this->field_config['total']['symbol_fmt']) ; 
      }
      if ('' !== $this->v_pagado || (!empty($format_fields) && isset($format_fields['v_pagado'])))
      {
          nmgp_Form_Num_Val($this->v_pagado, $this->field_config['v_pagado']['symbol_grp'], $this->field_config['v_pagado']['symbol_dec'], "2", "S", $this->field_config['v_pagado']['format_neg'], "", "", "-", $this->field_config['v_pagado']['symbol_fmt']) ; 
      }
      if ('' !== $this->v_cambio || (!empty($format_fields) && isset($format_fields['v_cambio'])))
      {
          nmgp_Form_Num_Val($this->v_cambio, $this->field_config['v_cambio']['symbol_grp'], $this->field_config['v_cambio']['symbol_dec'], "2", "S", $this->field_config['v_cambio']['format_neg'], "", "", "-", $this->field_config['v_cambio']['symbol_fmt']) ; 
      }
      if ('' !== $this->iva_porcentaje || (!empty($format_fields) && isset($format_fields['iva_porcentaje'])))
      {
          nmgp_Form_Num_Val($this->iva_porcentaje, $this->field_config['iva_porcentaje']['symbol_grp'], $this->field_config['iva_porcentaje']['symbol_dec'], "2", "S", $this->field_config['iva_porcentaje']['format_neg'], "", "", "-", $this->field_config['iva_porcentaje']['symbol_fmt']) ; 
      }
      if ('' !== $this->cantidad || (!empty($format_fields) && isset($format_fields['cantidad'])))
      {
          nmgp_Form_Num_Val($this->cantidad, $this->field_config['cantidad']['symbol_grp'], $this->field_config['cantidad']['symbol_dec'], "2", "S", $this->field_config['cantidad']['format_neg'], "", "", "-", $this->field_config['cantidad']['symbol_fmt']) ; 
      }
      if ('' !== $this->max_dscto || (!empty($format_fields) && isset($format_fields['max_dscto'])))
      {
          nmgp_Form_Num_Val($this->max_dscto, $this->field_config['max_dscto']['symbol_grp'], $this->field_config['max_dscto']['symbol_dec'], "2", "S", $this->field_config['max_dscto']['format_neg'], "", "", "-", $this->field_config['max_dscto']['symbol_fmt']) ; 
      }
      if ('' !== $this->tipo_vehiculo || (!empty($format_fields) && isset($format_fields['tipo_vehiculo'])))
      {
          nmgp_Form_Num_Val($this->tipo_vehiculo, $this->field_config['tipo_vehiculo']['symbol_grp'], $this->field_config['tipo_vehiculo']['symbol_dec'], "0", "S", $this->field_config['tipo_vehiculo']['format_neg'], "", "", "-", $this->field_config['tipo_vehiculo']['symbol_fmt']) ; 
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

   function ajax_return_values()
   {
          $this->ajax_return_values_cod();
          $this->ajax_return_values_cliente();
          $this->ajax_return_values_placa();
          $this->ajax_return_values_ingreso();
          $this->ajax_return_values_salida();
          $this->ajax_return_values_resolucion_venta();
          $this->ajax_return_values_tiempo_tra();
          $this->ajax_return_values_monto();
          $this->ajax_return_values_tipo_tarifa();
          $this->ajax_return_values_iva();
          $this->ajax_return_values_dscto();
          $this->ajax_return_values_total();
          $this->ajax_return_values_v_pagado();
          $this->ajax_return_values_v_cambio();
          $this->ajax_return_values_referencia_anter();
          $this->ajax_return_values_iva_porcentaje();
          $this->ajax_return_values_cantidad();
          $this->ajax_return_values_max_dscto();
          $this->ajax_return_values_tipo_vehiculo();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          }
   } // ajax_return_values

          //----- cod
   function ajax_return_values_cod($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_cliente = $this->cliente;
   $old_value_monto = $this->monto;
   $old_value_iva = $this->iva;
   $old_value_dscto = $this->dscto;
   $old_value_total = $this->total;
   $old_value_v_pagado = $this->v_pagado;
   $old_value_v_cambio = $this->v_cambio;
   $old_value_iva_porcentaje = $this->iva_porcentaje;
   $old_value_cantidad = $this->cantidad;
   $old_value_max_dscto = $this->max_dscto;
   $old_value_tipo_vehiculo = $this->tipo_vehiculo;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cliente");

   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto = $this->dscto;
   $unformatted_value_total = $this->total;
   $unformatted_value_v_pagado = $this->v_pagado;
   $unformatted_value_v_cambio = $this->v_cambio;
   $unformatted_value_iva_porcentaje = $this->iva_porcentaje;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_max_dscto = $this->max_dscto;
   $unformatted_value_tipo_vehiculo = $this->tipo_vehiculo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->cliente), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->cliente = $old_value_cliente;
   $this->monto = $old_value_monto;
   $this->iva = $old_value_iva;
   $this->dscto = $old_value_dscto;
   $this->total = $old_value_total;
   $this->v_pagado = $old_value_v_pagado;
   $this->v_cambio = $old_value_v_cambio;
   $this->iva_porcentaje = $old_value_iva_porcentaje;
   $this->cantidad = $old_value_cantidad;
   $this->max_dscto = $old_value_max_dscto;
   $this->tipo_vehiculo = $old_value_tipo_vehiculo;

   if ('' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente && '' != $this->cliente)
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
              $aLookup[] = array(control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_cliente'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['cliente'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_cliente),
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
          $val_output = isset($aLookup[0][control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cliente))]) ? $aLookup[0][control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_cliente))] : "";
          $this->NM_ajax_info['fldList']['cliente_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- placa
   function ajax_return_values_placa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("placa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->placa);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['placa'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- ingreso
   function ajax_return_values_ingreso($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ingreso", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ingreso);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ingreso'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- salida
   function ajax_return_values_salida($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("salida", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->salida);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['salida'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- resolucion_venta
   function ajax_return_values_resolucion_venta($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resolucion_venta", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resolucion_venta);
              $aLookup = array();
              $this->_tmp_lookup_resolucion_venta = $this->resolucion_venta;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'] = array(); 
}
$aLookup[] = array(control_flota_salida_parqueo_mob_pack_protect_string('') => str_replace('<', '&lt;',control_flota_salida_parqueo_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_cliente = $this->cliente;
   $old_value_monto = $this->monto;
   $old_value_iva = $this->iva;
   $old_value_dscto = $this->dscto;
   $old_value_total = $this->total;
   $old_value_v_pagado = $this->v_pagado;
   $old_value_v_cambio = $this->v_cambio;
   $old_value_iva_porcentaje = $this->iva_porcentaje;
   $old_value_cantidad = $this->cantidad;
   $old_value_max_dscto = $this->max_dscto;
   $old_value_tipo_vehiculo = $this->tipo_vehiculo;
   $this->nm_tira_formatacao();


   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto = $this->dscto;
   $unformatted_value_total = $this->total;
   $unformatted_value_v_pagado = $this->v_pagado;
   $unformatted_value_v_cambio = $this->v_cambio;
   $unformatted_value_iva_porcentaje = $this->iva_porcentaje;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_max_dscto = $this->max_dscto;
   $unformatted_value_tipo_vehiculo = $this->tipo_vehiculo;

   $nm_comando = "SELECT id_factp, concat(prefijo,' - ', 			CASE 				WHEN res_electronica = 1 THEN 'ELECTRONICA' 				WHEN res_electronica = 2 THEN 'POS' 				WHEN res_electronica = 4 THEN 'PAPEL' 				ELSE 'COMPUTADOR' 			END ) FROM factura_parametros  WHERE idcentrocosto IN (0," . $_SESSION['usr_centrocostos'] . ") ORDER BY id_factp";

   $this->cliente = $old_value_cliente;
   $this->monto = $old_value_monto;
   $this->iva = $old_value_iva;
   $this->dscto = $old_value_dscto;
   $this->total = $old_value_total;
   $this->v_pagado = $old_value_v_pagado;
   $this->v_cambio = $old_value_v_cambio;
   $this->iva_porcentaje = $old_value_iva_porcentaje;
   $this->cantidad = $old_value_cantidad;
   $this->max_dscto = $old_value_max_dscto;
   $this->tipo_vehiculo = $old_value_tipo_vehiculo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_flota_salida_parqueo_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resolucion_venta\"";
          if (isset($this->NM_ajax_info['select_html']['resolucion_venta']) && !empty($this->NM_ajax_info['select_html']['resolucion_venta']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['resolucion_venta'];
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

                  if ($this->resolucion_venta == $sValue)
                  {
                      $this->_tmp_lookup_resolucion_venta = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resolucion_venta'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resolucion_venta']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resolucion_venta']['valList'][$i] = control_flota_salida_parqueo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resolucion_venta']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resolucion_venta']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resolucion_venta']['labList'] = $aLabel;
          }
   }

          //----- tiempo_tra
   function ajax_return_values_tiempo_tra($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tiempo_tra", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tiempo_tra);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tiempo_tra'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- monto
   function ajax_return_values_monto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("monto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->monto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['monto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tipo_tarifa
   function ajax_return_values_tipo_tarifa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_tarifa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_tarifa);
              $aLookup = array();
              $this->_tmp_lookup_tipo_tarifa = $this->tipo_tarifa;

$aLookup[] = array(control_flota_salida_parqueo_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_flota_salida_parqueo_mob_pack_protect_string("Hora")));
$aLookup[] = array(control_flota_salida_parqueo_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_flota_salida_parqueo_mob_pack_protect_string("Día")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_tipo_tarifa'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_tipo_tarifa'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tipo_tarifa\"";
          if (isset($this->NM_ajax_info['select_html']['tipo_tarifa']) && !empty($this->NM_ajax_info['select_html']['tipo_tarifa']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo_tarifa'];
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

                  if ($this->tipo_tarifa == $sValue)
                  {
                      $this->_tmp_lookup_tipo_tarifa = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo_tarifa'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo_tarifa']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo_tarifa']['valList'][$i] = control_flota_salida_parqueo_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo_tarifa']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo_tarifa']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo_tarifa']['labList'] = $aLabel;
          }
   }

          //----- iva
   function ajax_return_values_iva($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("iva", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->iva);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['iva'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- dscto
   function ajax_return_values_dscto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dscto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dscto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dscto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- total
   function ajax_return_values_total($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("total", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->total);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['total'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- v_pagado
   function ajax_return_values_v_pagado($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("v_pagado", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->v_pagado);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['v_pagado'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- v_cambio
   function ajax_return_values_v_cambio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("v_cambio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->v_cambio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['v_cambio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- referencia_anter
   function ajax_return_values_referencia_anter($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("referencia_anter", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->referencia_anter);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['referencia_anter'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- iva_porcentaje
   function ajax_return_values_iva_porcentaje($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("iva_porcentaje", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->iva_porcentaje);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['iva_porcentaje'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cantidad
   function ajax_return_values_cantidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cantidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cantidad);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cantidad'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- max_dscto
   function ajax_return_values_max_dscto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("max_dscto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->max_dscto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['max_dscto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- tipo_vehiculo
   function ajax_return_values_tipo_vehiculo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo_vehiculo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo_vehiculo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['tipo_vehiculo'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['upload_dir'][$fieldName][] = $newName;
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
function calcular_totales()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$default = $this->get_default_config();

$tarifa = $this->get_tarifa($this->tipo_vehiculo , $this->tipo_tarifa , $this->cliente , $default['lista_precio']);
		
$this->referencia_anter  = $tarifa['referencia_anter'];
$this->iva_porcentaje  = $tarifa['articulo']['iva_porcentaje'];
$this->max_dscto  = $tarifa['max_descuento'];
$this->dscto  = 0;
$this->descuento_solo_lectura($this->max_dscto );

$this->cantidad  = $this->get_cantidad($this->tiempo_tra , $tarifa['fraccion'], $default['cobrar_primera_hora']);
$this->monto  = $tarifa['articulo']['valor_base'] * $this->cantidad ;

$this->iva  = ($this->monto  - $this->dscto ) * $this->iva_porcentaje ;

$total_pagar = (round($this->monto , 2) + round($this->iva , 2)) - $this->dscto ;
$this->total  = $this->redondear_total($total_pagar);

$this->v_pagado  = $this->total ;
$this->v_cambio  = 0;

$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function cliente_onChange()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$original_dscto = $this->dscto;
$original_v_pagado = $this->v_pagado;
$original_v_cambio = $this->v_cambio;
$original_tipo_vehiculo = $this->tipo_vehiculo;
$original_tipo_tarifa = $this->tipo_tarifa;
$original_cliente = $this->cliente;
$original_referencia_anter = $this->referencia_anter;
$original_iva_porcentaje = $this->iva_porcentaje;
$original_max_dscto = $this->max_dscto;
$original_cantidad = $this->cantidad;
$original_tiempo_tra = $this->tiempo_tra;
$original_monto = $this->monto;
$original_iva = $this->iva;
$original_total = $this->total;


$this->calcular_totales();


$modificado_dscto = $this->dscto;
$modificado_v_pagado = $this->v_pagado;
$modificado_v_cambio = $this->v_cambio;
$modificado_tipo_vehiculo = $this->tipo_vehiculo;
$modificado_tipo_tarifa = $this->tipo_tarifa;
$modificado_cliente = $this->cliente;
$modificado_referencia_anter = $this->referencia_anter;
$modificado_iva_porcentaje = $this->iva_porcentaje;
$modificado_max_dscto = $this->max_dscto;
$modificado_cantidad = $this->cantidad;
$modificado_tiempo_tra = $this->tiempo_tra;
$modificado_monto = $this->monto;
$modificado_iva = $this->iva;
$modificado_total = $this->total;
$this->nm_formatar_campos('dscto', 'v_pagado', 'v_cambio', 'tipo_vehiculo', 'tipo_tarifa', 'cliente', 'referencia_anter', 'iva_porcentaje', 'max_dscto', 'cantidad', 'tiempo_tra', 'monto', 'iva', 'total');
if ($original_dscto !== $modificado_dscto || isset($this->nmgp_cmp_readonly['dscto']) || (isset($bFlagRead_dscto) && $bFlagRead_dscto))
{
    $this->ajax_return_values_dscto(true);
}
if ($original_v_pagado !== $modificado_v_pagado || isset($this->nmgp_cmp_readonly['v_pagado']) || (isset($bFlagRead_v_pagado) && $bFlagRead_v_pagado))
{
    $this->ajax_return_values_v_pagado(true);
}
if ($original_v_cambio !== $modificado_v_cambio || isset($this->nmgp_cmp_readonly['v_cambio']) || (isset($bFlagRead_v_cambio) && $bFlagRead_v_cambio))
{
    $this->ajax_return_values_v_cambio(true);
}
if ($original_tipo_vehiculo !== $modificado_tipo_vehiculo || isset($this->nmgp_cmp_readonly['tipo_vehiculo']) || (isset($bFlagRead_tipo_vehiculo) && $bFlagRead_tipo_vehiculo))
{
    $this->ajax_return_values_tipo_vehiculo(true);
}
if ($original_tipo_tarifa !== $modificado_tipo_tarifa || isset($this->nmgp_cmp_readonly['tipo_tarifa']) || (isset($bFlagRead_tipo_tarifa) && $bFlagRead_tipo_tarifa))
{
    $this->ajax_return_values_tipo_tarifa(true);
}
if ($original_cliente !== $modificado_cliente || isset($this->nmgp_cmp_readonly['cliente']) || (isset($bFlagRead_cliente) && $bFlagRead_cliente))
{
    $this->ajax_return_values_cliente(true);
}
if ($original_referencia_anter !== $modificado_referencia_anter || isset($this->nmgp_cmp_readonly['referencia_anter']) || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter))
{
    $this->ajax_return_values_referencia_anter(true);
}
if ($original_iva_porcentaje !== $modificado_iva_porcentaje || isset($this->nmgp_cmp_readonly['iva_porcentaje']) || (isset($bFlagRead_iva_porcentaje) && $bFlagRead_iva_porcentaje))
{
    $this->ajax_return_values_iva_porcentaje(true);
}
if ($original_max_dscto !== $modificado_max_dscto || isset($this->nmgp_cmp_readonly['max_dscto']) || (isset($bFlagRead_max_dscto) && $bFlagRead_max_dscto))
{
    $this->ajax_return_values_max_dscto(true);
}
if ($original_cantidad !== $modificado_cantidad || isset($this->nmgp_cmp_readonly['cantidad']) || (isset($bFlagRead_cantidad) && $bFlagRead_cantidad))
{
    $this->ajax_return_values_cantidad(true);
}
if ($original_tiempo_tra !== $modificado_tiempo_tra || isset($this->nmgp_cmp_readonly['tiempo_tra']) || (isset($bFlagRead_tiempo_tra) && $bFlagRead_tiempo_tra))
{
    $this->ajax_return_values_tiempo_tra(true);
}
if ($original_monto !== $modificado_monto || isset($this->nmgp_cmp_readonly['monto']) || (isset($bFlagRead_monto) && $bFlagRead_monto))
{
    $this->ajax_return_values_monto(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_total !== $modificado_total || isset($this->nmgp_cmp_readonly['total']) || (isset($bFlagRead_total) && $bFlagRead_total))
{
    $this->ajax_return_values_total(true);
}
$this->NM_ajax_info['event_field'] = 'cliente';
control_flota_salida_parqueo_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function cod_onChange()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$original_cod = $this->cod;
$original_cliente = $this->cliente;
$original_tipo_vehiculo = $this->tipo_vehiculo;
$original_placa = $this->placa;
$original_salida = $this->salida;
$original_ingreso = $this->ingreso;
$original_tiempo_tra = $this->tiempo_tra;
$original_tipo_tarifa = $this->tipo_tarifa;
$original_referencia_anter = $this->referencia_anter;
$original_iva_porcentaje = $this->iva_porcentaje;
$original_max_dscto = $this->max_dscto;
$original_dscto = $this->dscto;
$original_cantidad = $this->cantidad;
$original_monto = $this->monto;
$original_iva = $this->iva;
$original_total = $this->total;
$original_v_pagado = $this->v_pagado;
$original_v_cambio = $this->v_cambio;

$this->ingreso = $this->get_ingreso($this->cod );

if (!empty($this->ingreso)) {
	
	if (!$this->ingreso['factura_id']) {
		
		$default_config = $this->get_default_config();
		$this->cliente  = $default_config['cliente'];
		
		$this->tipo_vehiculo  = $this->ingreso['tipo_vehiculo_id'];
		$this->placa  = $this->ingreso['placa'];
		$this->salida  = $this->ingreso['fecha_salida'] ? $this->ingreso['fecha_salida'] : date('Y-m-d H:i:s');
		$this->ingreso  = $this->ingreso['fecha_ingreso'];
		$this->tiempo_tra  = $this->resta($this->ingreso , $this->salida );	
		
		$this->calcular_totales();
	
	} else {
		$this->nm_mens_alert[] = "Este ingreso ya ha sido facturado."; $this->nm_params_alert[] = [
			'title' => 'Ingreso facturado',
			'type' => 'error',
		]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Este ingreso ya ha sido facturado.", [
			'title' => 'Ingreso facturado',
			'type' => 'error',
		]); }$this->reiniciar_campos();
	}
	
} else {
	$this->nm_mens_alert[] = "Verifique que sea un codigo de barra valido."; $this->nm_params_alert[] = [
		'title' => 'Ingreso no encontrado',
		'type' => 'error',
	]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Verifique que sea un codigo de barra valido.", [
		'title' => 'Ingreso no encontrado',
		'type' => 'error',
	]); }$this->reiniciar_campos();
}

$modificado_cod = $this->cod;
$modificado_cliente = $this->cliente;
$modificado_tipo_vehiculo = $this->tipo_vehiculo;
$modificado_placa = $this->placa;
$modificado_salida = $this->salida;
$modificado_ingreso = $this->ingreso;
$modificado_tiempo_tra = $this->tiempo_tra;
$modificado_tipo_tarifa = $this->tipo_tarifa;
$modificado_referencia_anter = $this->referencia_anter;
$modificado_iva_porcentaje = $this->iva_porcentaje;
$modificado_max_dscto = $this->max_dscto;
$modificado_dscto = $this->dscto;
$modificado_cantidad = $this->cantidad;
$modificado_monto = $this->monto;
$modificado_iva = $this->iva;
$modificado_total = $this->total;
$modificado_v_pagado = $this->v_pagado;
$modificado_v_cambio = $this->v_cambio;
$this->nm_formatar_campos('cod', 'cliente', 'tipo_vehiculo', 'placa', 'salida', 'ingreso', 'tiempo_tra', 'tipo_tarifa', 'referencia_anter', 'iva_porcentaje', 'max_dscto', 'dscto', 'cantidad', 'monto', 'iva', 'total', 'v_pagado', 'v_cambio');
if ($original_cod !== $modificado_cod || isset($this->nmgp_cmp_readonly['cod']) || (isset($bFlagRead_cod) && $bFlagRead_cod))
{
    $this->ajax_return_values_cod(true);
}
if ($original_cliente !== $modificado_cliente || isset($this->nmgp_cmp_readonly['cliente']) || (isset($bFlagRead_cliente) && $bFlagRead_cliente))
{
    $this->ajax_return_values_cliente(true);
}
if ($original_tipo_vehiculo !== $modificado_tipo_vehiculo || isset($this->nmgp_cmp_readonly['tipo_vehiculo']) || (isset($bFlagRead_tipo_vehiculo) && $bFlagRead_tipo_vehiculo))
{
    $this->ajax_return_values_tipo_vehiculo(true);
}
if ($original_placa !== $modificado_placa || isset($this->nmgp_cmp_readonly['placa']) || (isset($bFlagRead_placa) && $bFlagRead_placa))
{
    $this->ajax_return_values_placa(true);
}
if ($original_salida !== $modificado_salida || isset($this->nmgp_cmp_readonly['salida']) || (isset($bFlagRead_salida) && $bFlagRead_salida))
{
    $this->ajax_return_values_salida(true);
}
if ($original_ingreso !== $modificado_ingreso || isset($this->nmgp_cmp_readonly['ingreso']) || (isset($bFlagRead_ingreso) && $bFlagRead_ingreso))
{
    $this->ajax_return_values_ingreso(true);
}
if ($original_tiempo_tra !== $modificado_tiempo_tra || isset($this->nmgp_cmp_readonly['tiempo_tra']) || (isset($bFlagRead_tiempo_tra) && $bFlagRead_tiempo_tra))
{
    $this->ajax_return_values_tiempo_tra(true);
}
if ($original_tipo_tarifa !== $modificado_tipo_tarifa || isset($this->nmgp_cmp_readonly['tipo_tarifa']) || (isset($bFlagRead_tipo_tarifa) && $bFlagRead_tipo_tarifa))
{
    $this->ajax_return_values_tipo_tarifa(true);
}
if ($original_referencia_anter !== $modificado_referencia_anter || isset($this->nmgp_cmp_readonly['referencia_anter']) || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter))
{
    $this->ajax_return_values_referencia_anter(true);
}
if ($original_iva_porcentaje !== $modificado_iva_porcentaje || isset($this->nmgp_cmp_readonly['iva_porcentaje']) || (isset($bFlagRead_iva_porcentaje) && $bFlagRead_iva_porcentaje))
{
    $this->ajax_return_values_iva_porcentaje(true);
}
if ($original_max_dscto !== $modificado_max_dscto || isset($this->nmgp_cmp_readonly['max_dscto']) || (isset($bFlagRead_max_dscto) && $bFlagRead_max_dscto))
{
    $this->ajax_return_values_max_dscto(true);
}
if ($original_dscto !== $modificado_dscto || isset($this->nmgp_cmp_readonly['dscto']) || (isset($bFlagRead_dscto) && $bFlagRead_dscto))
{
    $this->ajax_return_values_dscto(true);
}
if ($original_cantidad !== $modificado_cantidad || isset($this->nmgp_cmp_readonly['cantidad']) || (isset($bFlagRead_cantidad) && $bFlagRead_cantidad))
{
    $this->ajax_return_values_cantidad(true);
}
if ($original_monto !== $modificado_monto || isset($this->nmgp_cmp_readonly['monto']) || (isset($bFlagRead_monto) && $bFlagRead_monto))
{
    $this->ajax_return_values_monto(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_total !== $modificado_total || isset($this->nmgp_cmp_readonly['total']) || (isset($bFlagRead_total) && $bFlagRead_total))
{
    $this->ajax_return_values_total(true);
}
if ($original_v_pagado !== $modificado_v_pagado || isset($this->nmgp_cmp_readonly['v_pagado']) || (isset($bFlagRead_v_pagado) && $bFlagRead_v_pagado))
{
    $this->ajax_return_values_v_pagado(true);
}
if ($original_v_cambio !== $modificado_v_cambio || isset($this->nmgp_cmp_readonly['v_cambio']) || (isset($bFlagRead_v_cambio) && $bFlagRead_v_cambio))
{
    $this->ajax_return_values_v_cambio(true);
}
$this->NM_ajax_info['event_field'] = 'cod';
control_flota_salida_parqueo_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function decimal($hora)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$desglose = explode(":", $hora);
$dec = $desglose[0] + $desglose[1] / 60;

return $dec;



$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function descuento_solo_lectura($max_descuento)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
if ($max_descuento == 0) {
	$this->sc_field_readonly("dscto", 'on');
} else {
	$this->sc_field_readonly("dscto", 'off');
}
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function dscto_onChange()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$original_monto = $this->monto;
$original_max_dscto = $this->max_dscto;
$original_iva_porcentaje = $this->iva_porcentaje;
$original_dscto = $this->dscto;
$original_iva = $this->iva;
$original_total = $this->total;
$original_v_cambio = $this->v_cambio;
$original_v_pagado = $this->v_pagado;

$valor_max_dscto = ($this->monto  * $this->max_dscto ) * ($this->iva_porcentaje  + 1);

if ($this->dscto  <= $valor_max_dscto) {
	$descuento = $this->dscto  / ($this->iva_porcentaje  + 1);
	$this->iva  = ($this->monto  - $descuento) * $this->iva_porcentaje ;
	$total_pagar = $this->monto  - $descuento + $this->iva ;
	$this->total  = $this->redondear_total($total_pagar);
	
	$this->v_cambio  = $this->v_pagado  > 0 ? $this->v_pagado  - $this->total  : '';
} else {
	$mxdscto = number_format($valor_max_dscto, 2);
	
	$this->nm_mens_alert[] = "El valor de descuento debe ser menor que $<strong>$mxdscto</strong>"; $this->nm_params_alert[] = [
		"title" => "Máximo valor de descuento superado",
		"type" => "error",
	]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El valor de descuento debe ser menor que $<strong>$mxdscto</strong>", [
		"title" => "Máximo valor de descuento superado",
		"type" => "error",
	]); }$this->dscto  = 0;
}

$modificado_monto = $this->monto;
$modificado_max_dscto = $this->max_dscto;
$modificado_iva_porcentaje = $this->iva_porcentaje;
$modificado_dscto = $this->dscto;
$modificado_iva = $this->iva;
$modificado_total = $this->total;
$modificado_v_cambio = $this->v_cambio;
$modificado_v_pagado = $this->v_pagado;
$this->nm_formatar_campos('monto', 'max_dscto', 'iva_porcentaje', 'dscto', 'iva', 'total', 'v_cambio', 'v_pagado');
if ($original_monto !== $modificado_monto || isset($this->nmgp_cmp_readonly['monto']) || (isset($bFlagRead_monto) && $bFlagRead_monto))
{
    $this->ajax_return_values_monto(true);
}
if ($original_max_dscto !== $modificado_max_dscto || isset($this->nmgp_cmp_readonly['max_dscto']) || (isset($bFlagRead_max_dscto) && $bFlagRead_max_dscto))
{
    $this->ajax_return_values_max_dscto(true);
}
if ($original_iva_porcentaje !== $modificado_iva_porcentaje || isset($this->nmgp_cmp_readonly['iva_porcentaje']) || (isset($bFlagRead_iva_porcentaje) && $bFlagRead_iva_porcentaje))
{
    $this->ajax_return_values_iva_porcentaje(true);
}
if ($original_dscto !== $modificado_dscto || isset($this->nmgp_cmp_readonly['dscto']) || (isset($bFlagRead_dscto) && $bFlagRead_dscto))
{
    $this->ajax_return_values_dscto(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_total !== $modificado_total || isset($this->nmgp_cmp_readonly['total']) || (isset($bFlagRead_total) && $bFlagRead_total))
{
    $this->ajax_return_values_total(true);
}
if ($original_v_cambio !== $modificado_v_cambio || isset($this->nmgp_cmp_readonly['v_cambio']) || (isset($bFlagRead_v_cambio) && $bFlagRead_v_cambio))
{
    $this->ajax_return_values_v_cambio(true);
}
if ($original_v_pagado !== $modificado_v_pagado || isset($this->nmgp_cmp_readonly['v_pagado']) || (isset($bFlagRead_v_pagado) && $bFlagRead_v_pagado))
{
    $this->ajax_return_values_v_pagado(true);
}
$this->NM_ajax_info['event_field'] = 'dscto';
control_flota_salida_parqueo_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_cantidad($tiempo, $fraccion, $cobrar_primera_hora)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
list($cifra_hora, $cifra_minutos) = explode(':', $tiempo);

if ($this->tipo_tarifa  == 1) {
	$hora = 60;
	
	if ($cobrar_primera_hora && $cifra_hora == 0) {
		return 1;
	}

	$cantidad_fraccion = ceil(($cifra_minutos + ($cifra_hora * $hora)) /  $fraccion);

	return $cantidad_fraccion / ($hora / $fraccion);
} else {
	$dia = 24;
	
	return $cifra_hora / $dia;
}

$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_default_config()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		cliente_default,
		lista_precio_id,
		cobrar_primera_hora
	FROM 
		flota_parqueadero_config 
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

$data = [];

if (!empty($this->ds_cliente )) {
	$data = [
		'cliente' => $this->ds_cliente[0][0],
		'lista_precio' => $this->ds_cliente[0][1],
		'cobrar_primera_hora' => $this->ds_cliente[0][2]
	];
}

return $data;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_ingreso($ingreso_id)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		tipo_vehiculo, 
		placa, 
		ingreso,
		salida,
		factura_id
	FROM 
		flota_ing_sal_vehiculo  
	WHERE 
		id = $ingreso_id
	ORDER BY id DESC
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ingreso = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ingreso[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ingreso = false;
          $this->ds_ingreso_erro = $this->Db->ErrorMsg();
      } 
; 

$data = [];

if (!empty($this->ds_ingreso )) {
	foreach ($this->ds_ingreso  as $value) {
		$data = [
			'tipo_vehiculo_id'	=> $value[0],
			'placa' => $value[1],
			'fecha_ingreso' => $value[2],
			'fecha_salida' => $value[3],
			'factura_id' => $value[4]
		]; 
		
	}
}

return $data;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_ptv_usuario()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
 
      $nm_select = "
	SELECT 
		resolucion_dian2
	FROM 
		ptv 
	WHERE 
		cajero = (SELECT name FROM sec_users WHERE login='$this->sc_temp_usr_login') AND estado = 1 AND centro_costo = $this->sc_temp_usr_centrocostos
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_caja = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_caja[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_caja = false;
          $this->ds_caja_erro = $this->Db->ErrorMsg();
      } 
;


return !empty($this->ds_caja ) ? $this->ds_caja[0][0] : [];
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_tarifa($tipo_vehiculo, $tipo_tarifa_id, $cliente_id, $lista_precio_id)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_centrocostos)) {$this->sc_temp_usr_centrocostos = (isset($_SESSION['usr_centrocostos'])) ? $_SESSION['usr_centrocostos'] : "";}
  
$tipo_tarifa_nombre = $this->get_tipo_tarifa($tipo_tarifa_id);

 
      $nm_select = "
	SELECT 
		$tipo_tarifa_nombre,
		(SELECT CONCAT(referencia_anter) FROM articulo WHERE idarticulo = $tipo_tarifa_nombre),
		fraccion_hora
	FROM 
		flota_tarifa_parqueadero ftp
	WHERE 
		ftp.tipo_vehiculo = $tipo_vehiculo
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_tarifa = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_tarifa[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_tarifa = false;
          $this->ds_tarifa_erro = $this->Db->ErrorMsg();
      } 
;

$data = [];

if (!empty($this->ds_tarifa )) {
	
	
	$valor_venta = $this->valor_venta_articulo($this->ds_tarifa[0][0], $this->sc_temp_usr_centrocostos, $lista_precio_id);
	$arr_articulo = $this->get_iva_articulo($cliente_id, $this->ds_tarifa[0][0], $valor_venta);
	
	$max_descuento = $this->max_porcentaje_descuento($this->ds_tarifa[0][0], $cliente_id);
	
	$data = [
		'articulo_id' => $this->ds_tarifa[0][0],
		'referencia_anter' => $this->ds_tarifa[0][1],
		'articulo' => $arr_articulo,
		'fraccion' => $this->ds_tarifa[0][2] == 0 ? 60 : $this->ds_tarifa[0][2],
		'max_descuento' => $max_descuento
	];
}

return $data;
if (isset($this->sc_temp_usr_centrocostos)) { $_SESSION['usr_centrocostos'] = $this->sc_temp_usr_centrocostos;}
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_tipo_tarifa($tipo_tarifa)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
switch ($this->tipo_tarifa) {
	case 1:
		return 'tarifa_hora';
	break;
	case 2:
		return 'tarifa_dias';
	break;
	case 3:
		return 'tarifa_mes';
	break;
}

$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function redondear_total($total_raw)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  
 
      $nm_select = "SELECT redondear FROM empresa WHERE codigoempresa = $this->sc_temp_usr_empresa"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_redon = array();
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
                      $this->ds_redon[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_redon = false;
          $this->ds_redon_erro = $this->Db->ErrorMsg();
      } 
;

$redondeo = $this->ds_redon[0][0];

$this->total = $total_raw;

if($redondeo > 0) {
	$valor_rendondeo = round($total_raw / $redondeo);

	$this->total = $valor_rendondeo * $redondeo ;
}

return $this->total;
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function reiniciar_campos()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$this->cod  = '';
$this->cliente  = '';
$this->placa  = '';
$this->ingreso  = '';
$this->salida  = '';
$this->tiempo_tra  = '';
$this->referencia_anter  = '';
$this->monto  = '';
$this->dscto  = '';
$this->iva  = '';
$this->total  = '';
$this->v_pagado  = '';
$this->v_cambio  = '';
$this->tipo_tarifa  = 1;

$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function resta($inicio, $fin)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$date1 = new DateTime("$inicio");
$date2 = $date1->diff(new DateTime("$fin"));
$diass = $date2->d;

if($diass > 0){
	$diass = $diass * 24;
} else {
	$diass = 0;
}

$dif = gmdate("H:i", strtotime($fin)-strtotime($inicio));
$desglose = explode(":", $dif);
$desglose[0] = $desglose[0] + $diass;
$dif = implode(":",$desglose);

return $dif;





$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function tipo_tarifa_onChange()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$original_dscto = $this->dscto;
$original_v_pagado = $this->v_pagado;
$original_v_cambio = $this->v_cambio;
$original_tipo_vehiculo = $this->tipo_vehiculo;
$original_tipo_tarifa = $this->tipo_tarifa;
$original_cliente = $this->cliente;
$original_referencia_anter = $this->referencia_anter;
$original_iva_porcentaje = $this->iva_porcentaje;
$original_max_dscto = $this->max_dscto;
$original_cantidad = $this->cantidad;
$original_tiempo_tra = $this->tiempo_tra;
$original_monto = $this->monto;
$original_iva = $this->iva;
$original_total = $this->total;

$this->dscto  = 0;
$this->v_pagado  = '';
$this->v_cambio  = '';

$this->calcular_totales();

$modificado_dscto = $this->dscto;
$modificado_v_pagado = $this->v_pagado;
$modificado_v_cambio = $this->v_cambio;
$modificado_tipo_vehiculo = $this->tipo_vehiculo;
$modificado_tipo_tarifa = $this->tipo_tarifa;
$modificado_cliente = $this->cliente;
$modificado_referencia_anter = $this->referencia_anter;
$modificado_iva_porcentaje = $this->iva_porcentaje;
$modificado_max_dscto = $this->max_dscto;
$modificado_cantidad = $this->cantidad;
$modificado_tiempo_tra = $this->tiempo_tra;
$modificado_monto = $this->monto;
$modificado_iva = $this->iva;
$modificado_total = $this->total;
$this->nm_formatar_campos('dscto', 'v_pagado', 'v_cambio', 'tipo_vehiculo', 'tipo_tarifa', 'cliente', 'referencia_anter', 'iva_porcentaje', 'max_dscto', 'cantidad', 'tiempo_tra', 'monto', 'iva', 'total');
if ($original_dscto !== $modificado_dscto || isset($this->nmgp_cmp_readonly['dscto']) || (isset($bFlagRead_dscto) && $bFlagRead_dscto))
{
    $this->ajax_return_values_dscto(true);
}
if ($original_v_pagado !== $modificado_v_pagado || isset($this->nmgp_cmp_readonly['v_pagado']) || (isset($bFlagRead_v_pagado) && $bFlagRead_v_pagado))
{
    $this->ajax_return_values_v_pagado(true);
}
if ($original_v_cambio !== $modificado_v_cambio || isset($this->nmgp_cmp_readonly['v_cambio']) || (isset($bFlagRead_v_cambio) && $bFlagRead_v_cambio))
{
    $this->ajax_return_values_v_cambio(true);
}
if ($original_tipo_vehiculo !== $modificado_tipo_vehiculo || isset($this->nmgp_cmp_readonly['tipo_vehiculo']) || (isset($bFlagRead_tipo_vehiculo) && $bFlagRead_tipo_vehiculo))
{
    $this->ajax_return_values_tipo_vehiculo(true);
}
if ($original_tipo_tarifa !== $modificado_tipo_tarifa || isset($this->nmgp_cmp_readonly['tipo_tarifa']) || (isset($bFlagRead_tipo_tarifa) && $bFlagRead_tipo_tarifa))
{
    $this->ajax_return_values_tipo_tarifa(true);
}
if ($original_cliente !== $modificado_cliente || isset($this->nmgp_cmp_readonly['cliente']) || (isset($bFlagRead_cliente) && $bFlagRead_cliente))
{
    $this->ajax_return_values_cliente(true);
}
if ($original_referencia_anter !== $modificado_referencia_anter || isset($this->nmgp_cmp_readonly['referencia_anter']) || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter))
{
    $this->ajax_return_values_referencia_anter(true);
}
if ($original_iva_porcentaje !== $modificado_iva_porcentaje || isset($this->nmgp_cmp_readonly['iva_porcentaje']) || (isset($bFlagRead_iva_porcentaje) && $bFlagRead_iva_porcentaje))
{
    $this->ajax_return_values_iva_porcentaje(true);
}
if ($original_max_dscto !== $modificado_max_dscto || isset($this->nmgp_cmp_readonly['max_dscto']) || (isset($bFlagRead_max_dscto) && $bFlagRead_max_dscto))
{
    $this->ajax_return_values_max_dscto(true);
}
if ($original_cantidad !== $modificado_cantidad || isset($this->nmgp_cmp_readonly['cantidad']) || (isset($bFlagRead_cantidad) && $bFlagRead_cantidad))
{
    $this->ajax_return_values_cantidad(true);
}
if ($original_tiempo_tra !== $modificado_tiempo_tra || isset($this->nmgp_cmp_readonly['tiempo_tra']) || (isset($bFlagRead_tiempo_tra) && $bFlagRead_tiempo_tra))
{
    $this->ajax_return_values_tiempo_tra(true);
}
if ($original_monto !== $modificado_monto || isset($this->nmgp_cmp_readonly['monto']) || (isset($bFlagRead_monto) && $bFlagRead_monto))
{
    $this->ajax_return_values_monto(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_total !== $modificado_total || isset($this->nmgp_cmp_readonly['total']) || (isset($bFlagRead_total) && $bFlagRead_total))
{
    $this->ajax_return_values_total(true);
}
$this->NM_ajax_info['event_field'] = 'tipo';
control_flota_salida_parqueo_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function v_pagado_onChange()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$original_v_pagado = $this->v_pagado;
$original_total = $this->total;
$original_v_cambio = $this->v_cambio;

if ($this->v_pagado  < $this->total ) {
	$this->nm_mens_alert[] = "El valor pagado no puede ser menor que el total."; $this->nm_params_alert[] = ["type" => "error"]; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El valor pagado no puede ser menor que el total.", ["type" => "error"]); }$this->v_pagado  = '';
	$this->v_cambio  = '';
} else {
	$this->v_cambio  = $this->v_pagado  - $this->total ;
}

$modificado_v_pagado = $this->v_pagado;
$modificado_total = $this->total;
$modificado_v_cambio = $this->v_cambio;
$this->nm_formatar_campos('v_pagado', 'total', 'v_cambio');
if ($original_v_pagado !== $modificado_v_pagado || isset($this->nmgp_cmp_readonly['v_pagado']) || (isset($bFlagRead_v_pagado) && $bFlagRead_v_pagado))
{
    $this->ajax_return_values_v_pagado(true);
}
if ($original_total !== $modificado_total || isset($this->nmgp_cmp_readonly['total']) || (isset($bFlagRead_total) && $bFlagRead_total))
{
    $this->ajax_return_values_total(true);
}
if ($original_v_cambio !== $modificado_v_cambio || isset($this->nmgp_cmp_readonly['v_cambio']) || (isset($bFlagRead_v_cambio) && $bFlagRead_v_cambio))
{
    $this->ajax_return_values_v_cambio(true);
}
$this->NM_ajax_info['event_field'] = 'v';
control_flota_salida_parqueo_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function scajaxbutton_cancelar_facturacion_onClick()
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
$original_cod = $this->cod;
$original_cliente = $this->cliente;
$original_placa = $this->placa;
$original_ingreso = $this->ingreso;
$original_salida = $this->salida;
$original_tiempo_tra = $this->tiempo_tra;
$original_referencia_anter = $this->referencia_anter;
$original_monto = $this->monto;
$original_dscto = $this->dscto;
$original_iva = $this->iva;
$original_total = $this->total;
$original_v_pagado = $this->v_pagado;
$original_v_cambio = $this->v_cambio;
$original_tipo_tarifa = $this->tipo_tarifa;

$this->reiniciar_campos();

$modificado_cod = $this->cod;
$modificado_cliente = $this->cliente;
$modificado_placa = $this->placa;
$modificado_ingreso = $this->ingreso;
$modificado_salida = $this->salida;
$modificado_tiempo_tra = $this->tiempo_tra;
$modificado_referencia_anter = $this->referencia_anter;
$modificado_monto = $this->monto;
$modificado_dscto = $this->dscto;
$modificado_iva = $this->iva;
$modificado_total = $this->total;
$modificado_v_pagado = $this->v_pagado;
$modificado_v_cambio = $this->v_cambio;
$modificado_tipo_tarifa = $this->tipo_tarifa;
$this->nm_formatar_campos('cod', 'cliente', 'placa', 'ingreso', 'salida', 'tiempo_tra', 'referencia_anter', 'monto', 'dscto', 'iva', 'total', 'v_pagado', 'v_cambio', 'tipo_tarifa');
if ($original_cod !== $modificado_cod || isset($this->nmgp_cmp_readonly['cod']) || (isset($bFlagRead_cod) && $bFlagRead_cod))
{
    $this->ajax_return_values_cod(true);
}
if ($original_cliente !== $modificado_cliente || isset($this->nmgp_cmp_readonly['cliente']) || (isset($bFlagRead_cliente) && $bFlagRead_cliente))
{
    $this->ajax_return_values_cliente(true);
}
if ($original_placa !== $modificado_placa || isset($this->nmgp_cmp_readonly['placa']) || (isset($bFlagRead_placa) && $bFlagRead_placa))
{
    $this->ajax_return_values_placa(true);
}
if ($original_ingreso !== $modificado_ingreso || isset($this->nmgp_cmp_readonly['ingreso']) || (isset($bFlagRead_ingreso) && $bFlagRead_ingreso))
{
    $this->ajax_return_values_ingreso(true);
}
if ($original_salida !== $modificado_salida || isset($this->nmgp_cmp_readonly['salida']) || (isset($bFlagRead_salida) && $bFlagRead_salida))
{
    $this->ajax_return_values_salida(true);
}
if ($original_tiempo_tra !== $modificado_tiempo_tra || isset($this->nmgp_cmp_readonly['tiempo_tra']) || (isset($bFlagRead_tiempo_tra) && $bFlagRead_tiempo_tra))
{
    $this->ajax_return_values_tiempo_tra(true);
}
if ($original_referencia_anter !== $modificado_referencia_anter || isset($this->nmgp_cmp_readonly['referencia_anter']) || (isset($bFlagRead_referencia_anter) && $bFlagRead_referencia_anter))
{
    $this->ajax_return_values_referencia_anter(true);
}
if ($original_monto !== $modificado_monto || isset($this->nmgp_cmp_readonly['monto']) || (isset($bFlagRead_monto) && $bFlagRead_monto))
{
    $this->ajax_return_values_monto(true);
}
if ($original_dscto !== $modificado_dscto || isset($this->nmgp_cmp_readonly['dscto']) || (isset($bFlagRead_dscto) && $bFlagRead_dscto))
{
    $this->ajax_return_values_dscto(true);
}
if ($original_iva !== $modificado_iva || isset($this->nmgp_cmp_readonly['iva']) || (isset($bFlagRead_iva) && $bFlagRead_iva))
{
    $this->ajax_return_values_iva(true);
}
if ($original_total !== $modificado_total || isset($this->nmgp_cmp_readonly['total']) || (isset($bFlagRead_total) && $bFlagRead_total))
{
    $this->ajax_return_values_total(true);
}
if ($original_v_pagado !== $modificado_v_pagado || isset($this->nmgp_cmp_readonly['v_pagado']) || (isset($bFlagRead_v_pagado) && $bFlagRead_v_pagado))
{
    $this->ajax_return_values_v_pagado(true);
}
if ($original_v_cambio !== $modificado_v_cambio || isset($this->nmgp_cmp_readonly['v_cambio']) || (isset($bFlagRead_v_cambio) && $bFlagRead_v_cambio))
{
    $this->ajax_return_values_v_cambio(true);
}
if ($original_tipo_tarifa !== $modificado_tipo_tarifa || isset($this->nmgp_cmp_readonly['tipo_tarifa']) || (isset($bFlagRead_tipo_tarifa) && $bFlagRead_tipo_tarifa))
{
    $this->ajax_return_values_tipo_tarifa(true);
}
$this->NM_ajax_info['event_field'] = 'scajaxbutton';
control_flota_salida_parqueo_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function valor_venta_articulo($articulo_id, $centro_costo, $lista = 1) 
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			valor_venta 
		FROM 
			lista_precios_venta 
		WHERE 
			maestro_id = $lista AND
			id_articulo = $articulo_id AND 
			centro_costo = $centro_costo
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_precio_art = array();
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
                      $this->ds_precio_art[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_precio_art = false;
          $this->ds_precio_art_erro = $this->Db->ErrorMsg();
      } 
;

	return !empty($this->ds_precio_art ) ? $this->ds_precio_art[0][0] : 0;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_iva_articulo($cliente_id, $articulo_id, $valor_con_iva) 
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT exento_iva FROM clientes WHERE id_cliente = $cliente_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_excento = array();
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
                      $this->ds_excento[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_excento = false;
          $this->ds_excento_erro = $this->Db->ErrorMsg();
      } 
;

	$es_excento = !empty($this->ds_excento ) ? $this->ds_excento[0][0] : 0;

	$grupo_art = $this->grupo_articulo($articulo_id);

	$iva_porc = $this->porcentaje_iva_articulo($articulo_id, 'iva_grupo') / 100;
	$iva_porc_compl = $this->get_base_articulo($grupo_art, 'V');

	if($es_excento == 1){
		$valor_sin_iva = $valor_con_iva / $iva_porc_compl;
		$iva_valor = 0;
	} else {
		$iva_valor = ($valor_con_iva / $iva_porc_compl) * $iva_porc;
		$valor_sin_iva = $valor_con_iva / $iva_porc_compl;
	}

	return [
        'valor_base' => $valor_sin_iva, 
        'iva_base' => $iva_valor,
        'iva_porcentaje' => $iva_porc
    ];
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function grupo_articulo($articulo_id)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT grupo FROM articulo WHERE idarticulo = $articulo_id"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_grupo = array();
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

	return !empty($this->ds_grupo ) ? $this->ds_grupo[0][0] : 0;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function porcentaje_iva_articulo($articulo_id, $iva_tipo) 
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
   
     
      $nm_select = "
    	SELECT 
    		porcentaje 
    	FROM 
    		tabla_iva 
    	WHERE 
    		id = (SELECT $iva_tipo 
				FROM grupo 
				WHERE idgrupo = (SELECT grupo FROM articulo WHERE idarticulo = $articulo_id))
    "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart = false;
          $this->ds_ivart_erro = $this->Db->ErrorMsg();
      } 
;

    return !empty($this->ds_ivart ) ? $this->ds_ivart[0][0] : 0;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function get_base_articulo($grup, $iva_tipo){
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
   

    switch($iva_tipo){ 
     
        case "V": 
             
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_grupo),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_ventas),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_ventas2),0)) 
            from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
; 

            $resultt=0; 
            if(!empty ($this->ds_ivart2 )){ 
                $resultt = ($this->ds_ivart2[0][0]/100) + 1; 
            } 
            return $resultt; 
        break; 
        case "DV": 
             
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_dev),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_dev),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=otros_imp_dev2),0)) 
            from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
; 

            $resultt=0; 
            if(!empty ($this->ds_ivart2 )){ 
                $resultt = ($this->ds_ivart2[0][0]/100) + 1; 
            } 
            return $resultt; 
        break; 
        case "C": 
             
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_compra),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=imp_consumo_compra),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=sob_tasa_devcompra),0)) 
            from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
; 

            $resultt=0; 
            if(!empty ($this->ds_ivart2 )){ 
                $resultt = ($this->ds_ivart2[0][0]/100) + 1; 
            } 
            return $resultt; 
        break; 
        case "DC": 
             
      $nm_select = "select (COALESCE((select porcentaje from tabla_iva where id=iva_dev_compra),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=imp_consumo_devcompra),0) + 
            COALESCE((select porcentaje from tabla_otros_impuestos where id=sob_tasa_devcompra),0)) 
            from grupo where idgrupo=$grup"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ivart2 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_ivart2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ivart2 = false;
          $this->ds_ivart2_erro = $this->Db->ErrorMsg();
      } 
; 

            $resultt=0; 
            if(!empty ($this->ds_ivart2 )){ 
                $resultt = ($this->ds_ivart2[0][0]/100) + 1; 
            } 
            return $resultt; 
        break; 
    }
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
}
function max_porcentaje_descuento($articulo, $cliente)
{
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  
	 
      $nm_select = "
		SELECT 
			descuento
		FROM
			lista_precios_x_art
		WHERE
			idarticulo = $articulo AND
			id_concepto = (SELECT tipo FROM clientes WHERE id_cliente = $this->cliente)
	"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_max = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_max[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_max = false;
          $this->ds_max_erro = $this->Db->ErrorMsg();
      } 
;
	
	return !empty($this->ds_max ) ? $this->ds_max[0][0] / 100 : 0;
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              control_flota_salida_parqueo_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit'] . "';";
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
    $_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'on';
  ?>
<script>
	$(document).ready(function(){
		$("#id_sc_field_placa").prop("readonly",true);
	});
	
	$(document).ready(function(){
		$("#id_sc_field_ingreso").prop("readonly",true);
	});
	
	$(document).ready(function(){
		$("#id_sc_field_salida").prop("readonly",true);
	});
	
	$(document).ready(function(){
		$("#id_sc_field_tiempo_tra").prop("readonly",true);
	});
	
	$(document).ready(function(){
		$("#id_sc_field_monto").prop("readonly",true);
	});
	
	$(document).ready(function(){
		$("#id_sc_field_iva").prop("readonly",true);
	});
	
	$(document).ready(function(){
		$("#id_sc_field_total").prop("readonly",true);
	});

	
	$(document).ready(function(){
		$("#id_sc_field_v_cambio").prop("readonly",true);
	});
</script>
<?php
$_SESSION['scriptcase']['control_flota_salida_parqueo_mob']['contr_erro'] = 'off'; 
    }
    if (!empty($this->Campos_Mens_erro)) 
    {
        $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
    }
    $this->nm_guardar_campos();
    $this->nm_formatar_campos();
        $this->initFormPages();
    include_once("control_flota_salida_parqueo_mob_form0.php");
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['csrf_token'];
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

   function Form_lookup_resolucion_venta()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'] = array(); 
    }

   $old_value_cliente = $this->cliente;
   $old_value_monto = $this->monto;
   $old_value_iva = $this->iva;
   $old_value_dscto = $this->dscto;
   $old_value_total = $this->total;
   $old_value_v_pagado = $this->v_pagado;
   $old_value_v_cambio = $this->v_cambio;
   $old_value_iva_porcentaje = $this->iva_porcentaje;
   $old_value_cantidad = $this->cantidad;
   $old_value_max_dscto = $this->max_dscto;
   $old_value_tipo_vehiculo = $this->tipo_vehiculo;
   $this->nm_tira_formatacao();


   $unformatted_value_cliente = $this->cliente;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto = $this->dscto;
   $unformatted_value_total = $this->total;
   $unformatted_value_v_pagado = $this->v_pagado;
   $unformatted_value_v_cambio = $this->v_cambio;
   $unformatted_value_iva_porcentaje = $this->iva_porcentaje;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_max_dscto = $this->max_dscto;
   $unformatted_value_tipo_vehiculo = $this->tipo_vehiculo;

   $nm_comando = "SELECT id_factp, concat(prefijo,' - ', 			CASE 				WHEN res_electronica = 1 THEN 'ELECTRONICA' 				WHEN res_electronica = 2 THEN 'POS' 				WHEN res_electronica = 4 THEN 'PAPEL' 				ELSE 'COMPUTADOR' 			END ) FROM factura_parametros  WHERE idcentrocosto IN (0," . $_SESSION['usr_centrocostos'] . ") ORDER BY id_factp";

   $this->cliente = $old_value_cliente;
   $this->monto = $old_value_monto;
   $this->iva = $old_value_iva;
   $this->dscto = $old_value_dscto;
   $this->total = $old_value_total;
   $this->v_pagado = $old_value_v_pagado;
   $this->v_cambio = $old_value_v_cambio;
   $this->iva_porcentaje = $old_value_iva_porcentaje;
   $this->cantidad = $old_value_cantidad;
   $this->max_dscto = $old_value_max_dscto;
   $this->tipo_vehiculo = $old_value_tipo_vehiculo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['Lookup_resolucion_venta'][] = $rs->fields[0];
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
   function Form_lookup_tipo_tarifa()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Hora?#?1?#?N?@?";
       $nmgp_def_dados .= "Día?#?2?#?N?@?";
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
       $nmgp_saida_form = "control_flota_salida_parqueo_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "control_flota_salida_parqueo_mob_fim.php";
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
       control_flota_salida_parqueo_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_flota_salida_parqueo_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           control_flota_salida_parqueo_mob_pack_ajax_response();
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
       control_flota_salida_parqueo_mob_pack_ajax_response();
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
    function sc_ajax_alert($sMessage, $params = array())
    {
        if ($this->NM_ajax_flag)
        {
            $this->NM_ajax_info['ajaxAlert']['message'] = NM_charset_to_utf8($sMessage);
            $this->NM_ajax_info['ajaxAlert']['params']  = $this->sc_ajax_alert_params($params);
        }
    } // sc_ajax_alert

    function sc_ajax_alert_params($params)
    {
        $paramList = array();
        foreach ($params as $paramName => $paramValue)
        {
            if (in_array($paramName, array('title', 'timer', 'confirmButtonText', 'confirmButtonFA', 'confirmButtonFAPos', 'cancelButtonText', 'cancelButtonFA', 'cancelButtonFAPos', 'footer', 'width', 'padding', 'position')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif (in_array($paramName, array('showConfirmButton', 'showCancelButton', 'toast')) && in_array($paramValue, array(true, false)))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('position' == $paramName && in_array($paramValue, array('top', 'top-start', 'top-end', 'center', 'center-start', 'center-end', 'bottom', 'bottom-start', 'bottom-end')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('type' == $paramName && in_array($paramValue, array('warning', 'error', 'success', 'info', 'question')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('background' == $paramName)
            {
                $paramList[$paramName] = $this->sc_ajax_alert_image(NM_charset_to_utf8($paramValue));
            }
        }
        return $paramList;
    } // sc_ajax_alert_params

    function sc_ajax_alert_image($background)
    {
        $image_param = $background;
        preg_match_all('/url\(([\s])?(["|\'])?(.*?)(["|\'])?([\s])?\)/i', $background, $matches, PREG_PATTERN_ORDER);
        if (isset($matches[3])) {
            foreach ($matches[3] as $match) {
                if ('http:' != substr($match, 0, 5) && 'https:' != substr($match, 0, 6) && '/' != substr($match, 0, 1)) {
                    $image_param = str_replace($match, "{$this->Ini->path_img_global}/{$match}", $image_param);
                }
            }
        }
        return $image_param;
    } // sc_ajax_alert_image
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

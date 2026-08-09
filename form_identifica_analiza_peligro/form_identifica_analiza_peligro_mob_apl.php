<?php
//
class form_identifica_analiza_peligro_mob_apl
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
   var $idanalisis;
   var $idcargo;
   var $idcargo_1;
   var $idfuncion;
   var $idfuncion_1;
   var $tipo;
   var $tipo_1;
   var $clase;
   var $clase_1;
   var $descripcion;
   var $descripcion_1;
   var $rutina;
   var $controles;
   var $controles_1;
   var $probabilidad;
   var $valoracion_riesgo;
   var $clasificacion_tarea;
   var $detalle_control;
   var $detalle_control_1;
   var $proceso;
   var $proceso_1;
   var $area;
   var $area_1;
   var $control_fuente;
   var $control_medio;
   var $control_persona;
   var $nivel_deficiencia;
   var $nivel_deficiencia_1;
   var $nivel_exposicion;
   var $nivel_exposicion_1;
   var $nivel_probabilidad;
   var $nivel_consecuencia;
   var $nivel_consecuencia_1;
   var $nivel_riesgo;
   var $num_expuestos;
   var $peor_consec;
   var $existencia_legal;
   var $existencia_legal_1;
   var $efectos;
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
          if (isset($this->NM_ajax_info['param']['area']))
          {
              $this->area = $this->NM_ajax_info['param']['area'];
          }
          if (isset($this->NM_ajax_info['param']['clase']))
          {
              $this->clase = $this->NM_ajax_info['param']['clase'];
          }
          if (isset($this->NM_ajax_info['param']['clasificacion_tarea']))
          {
              $this->clasificacion_tarea = $this->NM_ajax_info['param']['clasificacion_tarea'];
          }
          if (isset($this->NM_ajax_info['param']['control_fuente']))
          {
              $this->control_fuente = $this->NM_ajax_info['param']['control_fuente'];
          }
          if (isset($this->NM_ajax_info['param']['control_medio']))
          {
              $this->control_medio = $this->NM_ajax_info['param']['control_medio'];
          }
          if (isset($this->NM_ajax_info['param']['control_persona']))
          {
              $this->control_persona = $this->NM_ajax_info['param']['control_persona'];
          }
          if (isset($this->NM_ajax_info['param']['controles']))
          {
              $this->controles = $this->NM_ajax_info['param']['controles'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['descripcion']))
          {
              $this->descripcion = $this->NM_ajax_info['param']['descripcion'];
          }
          if (isset($this->NM_ajax_info['param']['detalle_control']))
          {
              $this->detalle_control = $this->NM_ajax_info['param']['detalle_control'];
          }
          if (isset($this->NM_ajax_info['param']['efectos']))
          {
              $this->efectos = $this->NM_ajax_info['param']['efectos'];
          }
          if (isset($this->NM_ajax_info['param']['existencia_legal']))
          {
              $this->existencia_legal = $this->NM_ajax_info['param']['existencia_legal'];
          }
          if (isset($this->NM_ajax_info['param']['idanalisis']))
          {
              $this->idanalisis = $this->NM_ajax_info['param']['idanalisis'];
          }
          if (isset($this->NM_ajax_info['param']['idcargo']))
          {
              $this->idcargo = $this->NM_ajax_info['param']['idcargo'];
          }
          if (isset($this->NM_ajax_info['param']['idfuncion']))
          {
              $this->idfuncion = $this->NM_ajax_info['param']['idfuncion'];
          }
          if (isset($this->NM_ajax_info['param']['nivel_consecuencia']))
          {
              $this->nivel_consecuencia = $this->NM_ajax_info['param']['nivel_consecuencia'];
          }
          if (isset($this->NM_ajax_info['param']['nivel_deficiencia']))
          {
              $this->nivel_deficiencia = $this->NM_ajax_info['param']['nivel_deficiencia'];
          }
          if (isset($this->NM_ajax_info['param']['nivel_exposicion']))
          {
              $this->nivel_exposicion = $this->NM_ajax_info['param']['nivel_exposicion'];
          }
          if (isset($this->NM_ajax_info['param']['nivel_probabilidad']))
          {
              $this->nivel_probabilidad = $this->NM_ajax_info['param']['nivel_probabilidad'];
          }
          if (isset($this->NM_ajax_info['param']['nivel_riesgo']))
          {
              $this->nivel_riesgo = $this->NM_ajax_info['param']['nivel_riesgo'];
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
          if (isset($this->NM_ajax_info['param']['nmgp_refresh_fields']))
          {
              $this->nmgp_refresh_fields = $this->NM_ajax_info['param']['nmgp_refresh_fields'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['num_expuestos']))
          {
              $this->num_expuestos = $this->NM_ajax_info['param']['num_expuestos'];
          }
          if (isset($this->NM_ajax_info['param']['peor_consec']))
          {
              $this->peor_consec = $this->NM_ajax_info['param']['peor_consec'];
          }
          if (isset($this->NM_ajax_info['param']['probabilidad']))
          {
              $this->probabilidad = $this->NM_ajax_info['param']['probabilidad'];
          }
          if (isset($this->NM_ajax_info['param']['proceso']))
          {
              $this->proceso = $this->NM_ajax_info['param']['proceso'];
          }
          if (isset($this->NM_ajax_info['param']['rutina']))
          {
              $this->rutina = $this->NM_ajax_info['param']['rutina'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['tipo']))
          {
              $this->tipo = $this->NM_ajax_info['param']['tipo'];
          }
          if (isset($this->NM_ajax_info['param']['valoracion_riesgo']))
          {
              $this->valoracion_riesgo = $this->NM_ajax_info['param']['valoracion_riesgo'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['embutida_parms']);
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
                 nm_limpa_str_form_identifica_analiza_peligro_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_identifica_analiza_peligro_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['initialize'])
          {
              $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 ?>
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
<style>
	*:not(i){
		font-family: 'Play', sans-serif !important;
	}
</style>
<?php
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_identifica_analiza_peligro_mob']['upload_field_info'] = array();

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_identifica_analiza_peligro_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_identifica_analiza_peligro_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_identifica_analiza_peligro_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_identifica_analiza_peligro_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_identifica_analiza_peligro_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_identifica_analiza_peligro_mob']['label'] = "Identificación del Riesgo";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_identifica_analiza_peligro_mob")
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


      $this->arr_buttons['group_group_2']= array(
          'value'            => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'hint'             => "" . $this->Ini->Nm_lang['lang_btns_options'] . "",
          'type'             => "button",
          'display'          => "text_img",
          'display_position' => "text_right",
          'image'            => "scriptcase__NM__gear.png",
          'style'            => "default",
      );


      $_SESSION['scriptcase']['error_icon']['form_identifica_analiza_peligro_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_identifica_analiza_peligro_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['goto']      = 'on';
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
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_identifica_analiza_peligro_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_identifica_analiza_peligro_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_identifica_analiza_peligro_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['insert'];
          $this->nmgp_botoes['copy']   = $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page] = $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['exit'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_form'];
          if (!isset($this->idanalisis)){$this->idanalisis = $this->nmgp_dados_form['idanalisis'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_identifica_analiza_peligro_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_identifica_analiza_peligro_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_identifica_analiza_peligro_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_identifica_analiza_peligro/form_identifica_analiza_peligro_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_identifica_analiza_peligro_mob_erro.class.php"); 
      }
      $this->Erro      = new form_identifica_analiza_peligro_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($this->nmgp_opcao == "fast_search")  
      {
          $this->SC_fast_search($this->nmgp_fast_search, $this->nmgp_cond_fast_search, $this->nmgp_arg_fast_search);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao'] = "inicio";
          $this->nmgp_opcao = "inicio";
          $this->proc_fast_search = true;
      } 
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao']))
         { 
             if ($this->idanalisis != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_identifica_analiza_peligro_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (isset($this->idcargo)) { $this->nm_limpa_alfa($this->idcargo); }
      if (isset($this->idfuncion)) { $this->nm_limpa_alfa($this->idfuncion); }
      if (isset($this->tipo)) { $this->nm_limpa_alfa($this->tipo); }
      if (isset($this->clase)) { $this->nm_limpa_alfa($this->clase); }
      if (isset($this->descripcion)) { $this->nm_limpa_alfa($this->descripcion); }
      if (isset($this->rutina)) { $this->nm_limpa_alfa($this->rutina); }
      if (isset($this->controles)) { $this->nm_limpa_alfa($this->controles); }
      if (isset($this->probabilidad)) { $this->nm_limpa_alfa($this->probabilidad); }
      if (isset($this->valoracion_riesgo)) { $this->nm_limpa_alfa($this->valoracion_riesgo); }
      if (isset($this->clasificacion_tarea)) { $this->nm_limpa_alfa($this->clasificacion_tarea); }
      if (isset($this->detalle_control)) { $this->nm_limpa_alfa($this->detalle_control); }
      if (isset($this->proceso)) { $this->nm_limpa_alfa($this->proceso); }
      if (isset($this->area)) { $this->nm_limpa_alfa($this->area); }
      if (isset($this->control_fuente)) { $this->nm_limpa_alfa($this->control_fuente); }
      if (isset($this->control_medio)) { $this->nm_limpa_alfa($this->control_medio); }
      if (isset($this->control_persona)) { $this->nm_limpa_alfa($this->control_persona); }
      if (isset($this->nivel_deficiencia)) { $this->nm_limpa_alfa($this->nivel_deficiencia); }
      if (isset($this->nivel_exposicion)) { $this->nm_limpa_alfa($this->nivel_exposicion); }
      if (isset($this->nivel_probabilidad)) { $this->nm_limpa_alfa($this->nivel_probabilidad); }
      if (isset($this->nivel_consecuencia)) { $this->nm_limpa_alfa($this->nivel_consecuencia); }
      if (isset($this->nivel_riesgo)) { $this->nm_limpa_alfa($this->nivel_riesgo); }
      if (isset($this->num_expuestos)) { $this->nm_limpa_alfa($this->num_expuestos); }
      if (isset($this->peor_consec)) { $this->nm_limpa_alfa($this->peor_consec); }
      if (isset($this->existencia_legal)) { $this->nm_limpa_alfa($this->existencia_legal); }
      if (isset($this->efectos)) { $this->nm_limpa_alfa($this->efectos); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- nivel_probabilidad
      $this->field_config['nivel_probabilidad']               = array();
      $this->field_config['nivel_probabilidad']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['nivel_probabilidad']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['nivel_probabilidad']['symbol_dec'] = '';
      $this->field_config['nivel_probabilidad']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['nivel_probabilidad']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- nivel_riesgo
      $this->field_config['nivel_riesgo']               = array();
      $this->field_config['nivel_riesgo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['nivel_riesgo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['nivel_riesgo']['symbol_dec'] = '';
      $this->field_config['nivel_riesgo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['nivel_riesgo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- num_expuestos
      $this->field_config['num_expuestos']               = array();
      $this->field_config['num_expuestos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['num_expuestos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['num_expuestos']['symbol_dec'] = '';
      $this->field_config['num_expuestos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['num_expuestos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- idanalisis
      $this->field_config['idanalisis']               = array();
      $this->field_config['idanalisis']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['idanalisis']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['idanalisis']['symbol_dec'] = '';
      $this->field_config['idanalisis']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['idanalisis']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Gera_log_access'] = false;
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
          if ('validate_proceso' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'proceso');
          }
          if ('validate_area' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'area');
          }
          if ('validate_idcargo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'idcargo');
          }
          if ('validate_idfuncion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'idfuncion');
          }
          if ('validate_rutina' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rutina');
          }
          if ('validate_descripcion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'descripcion');
          }
          if ('validate_tipo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tipo');
          }
          if ('validate_clase' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'clase');
          }
          if ('validate_efectos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'efectos');
          }
          if ('validate_control_fuente' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'control_fuente');
          }
          if ('validate_control_medio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'control_medio');
          }
          if ('validate_control_persona' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'control_persona');
          }
          if ('validate_nivel_deficiencia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nivel_deficiencia');
          }
          if ('validate_nivel_exposicion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nivel_exposicion');
          }
          if ('validate_nivel_probabilidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nivel_probabilidad');
          }
          if ('validate_probabilidad' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'probabilidad');
          }
          if ('validate_nivel_consecuencia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nivel_consecuencia');
          }
          if ('validate_nivel_riesgo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nivel_riesgo');
          }
          if ('validate_valoracion_riesgo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valoracion_riesgo');
          }
          if ('validate_clasificacion_tarea' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'clasificacion_tarea');
          }
          if ('validate_num_expuestos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'num_expuestos');
          }
          if ('validate_peor_consec' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'peor_consec');
          }
          if ('validate_existencia_legal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'existencia_legal');
          }
          if ('validate_controles' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'controles');
          }
          if ('validate_detalle_control' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'detalle_control');
          }
          form_identifica_analiza_peligro_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_clase_onchange' == $this->NM_ajax_opcao)
          {
              $this->clase_onChange();
          }
          if ('event_consecuencia_onchange' == $this->NM_ajax_opcao)
          {
              $this->consecuencia_onChange();
          }
          if ('event_idcargo_onchange' == $this->NM_ajax_opcao)
          {
              $this->idcargo_onChange();
          }
          if ('event_nivel_consecuencia_onchange' == $this->NM_ajax_opcao)
          {
              $this->nivel_consecuencia_onChange();
          }
          if ('event_nivel_deficiencia_onchange' == $this->NM_ajax_opcao)
          {
              $this->nivel_deficiencia_onChange();
          }
          if ('event_nivel_exposicion_onchange' == $this->NM_ajax_opcao)
          {
              $this->nivel_exposicion_onChange();
          }
          form_identifica_analiza_peligro_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->detalle_control))
          {
              $x = 0; 
              $this->detalle_control_1 = $this->detalle_control;
              $this->detalle_control = ""; 
              if ($this->detalle_control_1 != "") 
              { 
                  foreach ($this->detalle_control_1 as $dados_detalle_control_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->detalle_control .= ";";
                      } 
                      $this->detalle_control .= $dados_detalle_control_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->nm_tira_formatacao();
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select']['efectos']) && !isset($this->nmgp_refresh_fields))
          { 
              $this->efectos = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select']['efectos'];
          } 
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_identifica_analiza_peligro_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_identifica_analiza_peligro_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_identifica_analiza_peligro_mob_pack_ajax_response();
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
          form_identifica_analiza_peligro_mob_pack_ajax_response();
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_identifica_analiza_peligro_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_identifica_analiza_peligro_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_identifica_analiza_peligro_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_identifica_analiza_peligro_mob_pack_ajax_response();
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
           case 'proceso':
               return "PROCESO";
               break;
           case 'area':
               return "AREA";
               break;
           case 'idcargo':
               return "CARGO";
               break;
           case 'idfuncion':
               return "TAREA";
               break;
           case 'rutina':
               return "RUTINA";
               break;
           case 'descripcion':
               return "DESCRIPCION";
               break;
           case 'tipo':
               return "CLASE DE PELIGRO";
               break;
           case 'clase':
               return "PELIGRO";
               break;
           case 'efectos':
               return "EFECTOS POSIBLES";
               break;
           case 'control_fuente':
               return "CONTROL FUENTES";
               break;
           case 'control_medio':
               return "CONTROL MEDIO";
               break;
           case 'control_persona':
               return "CONTROL PERSONA";
               break;
           case 'nivel_deficiencia':
               return "NIVEL DE DEFICENCIA";
               break;
           case 'nivel_exposicion':
               return "NIVEL DE EXPOSICION";
               break;
           case 'nivel_probabilidad':
               return "NIVEL DE PROBABILIDAD";
               break;
           case 'probabilidad':
               return "INTERPRETACION DEL NIVEL DE PROBABILIDAD";
               break;
           case 'nivel_consecuencia':
               return "NIVEL DE CONSECUENCIA";
               break;
           case 'nivel_riesgo':
               return "NIVEL DEL RIESGO E INTERVENCION";
               break;
           case 'valoracion_riesgo':
               return "INTERPRETACION DEL NIVEL DEL RIESGO";
               break;
           case 'clasificacion_tarea':
               return "ACEPTABILIDAD DEL RIESGO";
               break;
           case 'num_expuestos':
               return "NUMERO DE EXPUESTOS";
               break;
           case 'peor_consec':
               return "PEOR CONSECUENCIA";
               break;
           case 'existencia_legal':
               return "EXISTENCIA DE REQUISITO LEGAL ESPECIFICO (SI O NO)";
               break;
           case 'controles':
               return "CONTROLES";
               break;
           case 'detalle_control':
               return "DETALLE DEL CONTROL";
               break;
           case 'idanalisis':
               return "Idanalisis";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_identifica_analiza_peligro_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_identifica_analiza_peligro_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_identifica_analiza_peligro_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_identifica_analiza_peligro_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'proceso' == $filtro)
        $this->ValidateField_proceso($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'area' == $filtro)
        $this->ValidateField_area($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'idcargo' == $filtro)
        $this->ValidateField_idcargo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'idfuncion' == $filtro)
        $this->ValidateField_idfuncion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rutina' == $filtro)
        $this->ValidateField_rutina($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'descripcion' == $filtro)
        $this->ValidateField_descripcion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tipo' == $filtro)
        $this->ValidateField_tipo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'clase' == $filtro)
        $this->ValidateField_clase($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'efectos' == $filtro)
        $this->ValidateField_efectos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'control_fuente' == $filtro)
        $this->ValidateField_control_fuente($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'control_medio' == $filtro)
        $this->ValidateField_control_medio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'control_persona' == $filtro)
        $this->ValidateField_control_persona($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nivel_deficiencia' == $filtro)
        $this->ValidateField_nivel_deficiencia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nivel_exposicion' == $filtro)
        $this->ValidateField_nivel_exposicion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nivel_probabilidad' == $filtro)
        $this->ValidateField_nivel_probabilidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'probabilidad' == $filtro)
        $this->ValidateField_probabilidad($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nivel_consecuencia' == $filtro)
        $this->ValidateField_nivel_consecuencia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nivel_riesgo' == $filtro)
        $this->ValidateField_nivel_riesgo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valoracion_riesgo' == $filtro)
        $this->ValidateField_valoracion_riesgo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'clasificacion_tarea' == $filtro)
        $this->ValidateField_clasificacion_tarea($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'num_expuestos' == $filtro)
        $this->ValidateField_num_expuestos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'peor_consec' == $filtro)
        $this->ValidateField_peor_consec($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'existencia_legal' == $filtro)
        $this->ValidateField_existencia_legal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'controles' == $filtro)
        $this->ValidateField_controles($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'detalle_control' == $filtro)
        $this->ValidateField_detalle_control($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_proceso(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->proceso == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['proceso']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['proceso'] == "on"))
      {
          $Campos_Falta[] = "PROCESO" ; 
          if (!isset($Campos_Erros['proceso']))
          {
              $Campos_Erros['proceso'] = array();
          }
          $Campos_Erros['proceso'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['proceso']) || !is_array($this->NM_ajax_info['errList']['proceso']))
          {
              $this->NM_ajax_info['errList']['proceso'] = array();
          }
          $this->NM_ajax_info['errList']['proceso'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->proceso) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']) && !in_array($this->proceso, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['proceso']))
              {
                  $Campos_Erros['proceso'] = array();
              }
              $Campos_Erros['proceso'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['proceso']) || !is_array($this->NM_ajax_info['errList']['proceso']))
              {
                  $this->NM_ajax_info['errList']['proceso'] = array();
              }
              $this->NM_ajax_info['errList']['proceso'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_proceso

    function ValidateField_area(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->area == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['area']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['area'] == "on"))
      {
          $Campos_Falta[] = "AREA" ; 
          if (!isset($Campos_Erros['area']))
          {
              $Campos_Erros['area'] = array();
          }
          $Campos_Erros['area'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['area']) || !is_array($this->NM_ajax_info['errList']['area']))
          {
              $this->NM_ajax_info['errList']['area'] = array();
          }
          $this->NM_ajax_info['errList']['area'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->area) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']) && !in_array($this->area, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['area']))
              {
                  $Campos_Erros['area'] = array();
              }
              $Campos_Erros['area'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['area']) || !is_array($this->NM_ajax_info['errList']['area']))
              {
                  $this->NM_ajax_info['errList']['area'] = array();
              }
              $this->NM_ajax_info['errList']['area'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_area

    function ValidateField_idcargo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->idcargo == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idcargo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idcargo'] == "on"))
      {
          $Campos_Falta[] = "CARGO" ; 
          if (!isset($Campos_Erros['idcargo']))
          {
              $Campos_Erros['idcargo'] = array();
          }
          $Campos_Erros['idcargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['idcargo']) || !is_array($this->NM_ajax_info['errList']['idcargo']))
          {
              $this->NM_ajax_info['errList']['idcargo'] = array();
          }
          $this->NM_ajax_info['errList']['idcargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->idcargo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']) && !in_array($this->idcargo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['idcargo']))
              {
                  $Campos_Erros['idcargo'] = array();
              }
              $Campos_Erros['idcargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['idcargo']) || !is_array($this->NM_ajax_info['errList']['idcargo']))
              {
                  $this->NM_ajax_info['errList']['idcargo'] = array();
              }
              $this->NM_ajax_info['errList']['idcargo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_idcargo

    function ValidateField_idfuncion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->idfuncion == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idfuncion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['idfuncion'] == "on"))
      {
          $Campos_Falta[] = "TAREA" ; 
          if (!isset($Campos_Erros['idfuncion']))
          {
              $Campos_Erros['idfuncion'] = array();
          }
          $Campos_Erros['idfuncion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['idfuncion']) || !is_array($this->NM_ajax_info['errList']['idfuncion']))
          {
              $this->NM_ajax_info['errList']['idfuncion'] = array();
          }
          $this->NM_ajax_info['errList']['idfuncion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->idfuncion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']) && !in_array($this->idfuncion, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['idfuncion']))
              {
                  $Campos_Erros['idfuncion'] = array();
              }
              $Campos_Erros['idfuncion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['idfuncion']) || !is_array($this->NM_ajax_info['errList']['idfuncion']))
              {
                  $this->NM_ajax_info['errList']['idfuncion'] = array();
              }
              $this->NM_ajax_info['errList']['idfuncion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_idfuncion

    function ValidateField_rutina(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->rutina == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['rutina']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['rutina'] == "on")
        { 
          $Campos_Falta[] = "RUTINA" ; 
          if (!isset($Campos_Erros['rutina']))
          {
              $Campos_Erros['rutina'] = array();
          }
          $Campos_Erros['rutina'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['rutina']) || !is_array($this->NM_ajax_info['errList']['rutina']))
                  {
                      $this->NM_ajax_info['errList']['rutina'] = array();
                  }
                  $this->NM_ajax_info['errList']['rutina'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->rutina != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_rutina']) && !in_array($this->rutina, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_rutina']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['rutina']))
              {
                  $Campos_Erros['rutina'] = array();
              }
              $Campos_Erros['rutina'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['rutina']) || !is_array($this->NM_ajax_info['errList']['rutina']))
              {
                  $this->NM_ajax_info['errList']['rutina'] = array();
              }
              $this->NM_ajax_info['errList']['rutina'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
    } // ValidateField_rutina

    function ValidateField_descripcion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->descripcion == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['descripcion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['descripcion'] == "on"))
      {
          $Campos_Falta[] = "DESCRIPCION" ; 
          if (!isset($Campos_Erros['descripcion']))
          {
              $Campos_Erros['descripcion'] = array();
          }
          $Campos_Erros['descripcion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['descripcion']) || !is_array($this->NM_ajax_info['errList']['descripcion']))
          {
              $this->NM_ajax_info['errList']['descripcion'] = array();
          }
          $this->NM_ajax_info['errList']['descripcion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->descripcion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']) && !in_array($this->descripcion, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['descripcion']))
              {
                  $Campos_Erros['descripcion'] = array();
              }
              $Campos_Erros['descripcion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['descripcion']) || !is_array($this->NM_ajax_info['errList']['descripcion']))
              {
                  $this->NM_ajax_info['errList']['descripcion'] = array();
              }
              $this->NM_ajax_info['errList']['descripcion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_descripcion

    function ValidateField_tipo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->tipo == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['tipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['tipo'] == "on"))
      {
          $Campos_Falta[] = "CLASE DE PELIGRO" ; 
          if (!isset($Campos_Erros['tipo']))
          {
              $Campos_Erros['tipo'] = array();
          }
          $Campos_Erros['tipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['tipo']) || !is_array($this->NM_ajax_info['errList']['tipo']))
          {
              $this->NM_ajax_info['errList']['tipo'] = array();
          }
          $this->NM_ajax_info['errList']['tipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->tipo) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']) && !in_array($this->tipo, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['tipo']))
              {
                  $Campos_Erros['tipo'] = array();
              }
              $Campos_Erros['tipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['tipo']) || !is_array($this->NM_ajax_info['errList']['tipo']))
              {
                  $this->NM_ajax_info['errList']['tipo'] = array();
              }
              $this->NM_ajax_info['errList']['tipo'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_tipo

    function ValidateField_clase(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->clase == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clase']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clase'] == "on"))
      {
          $Campos_Falta[] = "PELIGRO" ; 
          if (!isset($Campos_Erros['clase']))
          {
              $Campos_Erros['clase'] = array();
          }
          $Campos_Erros['clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['clase']) || !is_array($this->NM_ajax_info['errList']['clase']))
          {
              $this->NM_ajax_info['errList']['clase'] = array();
          }
          $this->NM_ajax_info['errList']['clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->clase) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']) && !in_array($this->clase, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['clase']))
              {
                  $Campos_Erros['clase'] = array();
              }
              $Campos_Erros['clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['clase']) || !is_array($this->NM_ajax_info['errList']['clase']))
              {
                  $this->NM_ajax_info['errList']['clase'] = array();
              }
              $this->NM_ajax_info['errList']['clase'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_clase

    function ValidateField_efectos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->efectos) > 32767) 
          { 
              $Campos_Crit .= "EFECTOS POSIBLES " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['efectos']))
              {
                  $Campos_Erros['efectos'] = array();
              }
              $Campos_Erros['efectos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['efectos']) || !is_array($this->NM_ajax_info['errList']['efectos']))
              {
                  $this->NM_ajax_info['errList']['efectos'] = array();
              }
              $this->NM_ajax_info['errList']['efectos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_efectos

    function ValidateField_control_fuente(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_fuente']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_fuente'] == "on")) 
      { 
          if ($this->control_fuente == "")  
          { 
              $Campos_Falta[] =  "CONTROL FUENTES" ; 
              if (!isset($Campos_Erros['control_fuente']))
              {
                  $Campos_Erros['control_fuente'] = array();
              }
              $Campos_Erros['control_fuente'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['control_fuente']) || !is_array($this->NM_ajax_info['errList']['control_fuente']))
                  {
                      $this->NM_ajax_info['errList']['control_fuente'] = array();
                  }
                  $this->NM_ajax_info['errList']['control_fuente'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->control_fuente) > 32767) 
          { 
              $Campos_Crit .= "CONTROL FUENTES " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['control_fuente']))
              {
                  $Campos_Erros['control_fuente'] = array();
              }
              $Campos_Erros['control_fuente'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['control_fuente']) || !is_array($this->NM_ajax_info['errList']['control_fuente']))
              {
                  $this->NM_ajax_info['errList']['control_fuente'] = array();
              }
              $this->NM_ajax_info['errList']['control_fuente'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_control_fuente

    function ValidateField_control_medio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_medio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_medio'] == "on")) 
      { 
          if ($this->control_medio == "")  
          { 
              $Campos_Falta[] =  "CONTROL MEDIO" ; 
              if (!isset($Campos_Erros['control_medio']))
              {
                  $Campos_Erros['control_medio'] = array();
              }
              $Campos_Erros['control_medio'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['control_medio']) || !is_array($this->NM_ajax_info['errList']['control_medio']))
                  {
                      $this->NM_ajax_info['errList']['control_medio'] = array();
                  }
                  $this->NM_ajax_info['errList']['control_medio'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->control_medio) > 32767) 
          { 
              $Campos_Crit .= "CONTROL MEDIO " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['control_medio']))
              {
                  $Campos_Erros['control_medio'] = array();
              }
              $Campos_Erros['control_medio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['control_medio']) || !is_array($this->NM_ajax_info['errList']['control_medio']))
              {
                  $this->NM_ajax_info['errList']['control_medio'] = array();
              }
              $this->NM_ajax_info['errList']['control_medio'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_control_medio

    function ValidateField_control_persona(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_persona']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['control_persona'] == "on")) 
      { 
          if ($this->control_persona == "")  
          { 
              $Campos_Falta[] =  "CONTROL PERSONA" ; 
              if (!isset($Campos_Erros['control_persona']))
              {
                  $Campos_Erros['control_persona'] = array();
              }
              $Campos_Erros['control_persona'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['control_persona']) || !is_array($this->NM_ajax_info['errList']['control_persona']))
                  {
                      $this->NM_ajax_info['errList']['control_persona'] = array();
                  }
                  $this->NM_ajax_info['errList']['control_persona'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->control_persona) > 32767) 
          { 
              $Campos_Crit .= "CONTROL PERSONA " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['control_persona']))
              {
                  $Campos_Erros['control_persona'] = array();
              }
              $Campos_Erros['control_persona'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['control_persona']) || !is_array($this->NM_ajax_info['errList']['control_persona']))
              {
                  $this->NM_ajax_info['errList']['control_persona'] = array();
              }
              $this->NM_ajax_info['errList']['control_persona'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_control_persona

    function ValidateField_nivel_deficiencia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nivel_deficiencia == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_deficiencia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_deficiencia'] == "on")
        { 
          $Campos_Falta[] = "NIVEL DE DEFICENCIA" ;
          if (!isset($Campos_Erros['nivel_deficiencia']))
          {
              $Campos_Erros['nivel_deficiencia'] = array();
          }
          $Campos_Erros['nivel_deficiencia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nivel_deficiencia']) || !is_array($this->NM_ajax_info['errList']['nivel_deficiencia']))
                  {
                      $this->NM_ajax_info['errList']['nivel_deficiencia'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_deficiencia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_nivel_deficiencia

    function ValidateField_nivel_exposicion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nivel_exposicion == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_exposicion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_exposicion'] == "on")
        { 
          $Campos_Falta[] = "NIVEL DE EXPOSICION" ;
          if (!isset($Campos_Erros['nivel_exposicion']))
          {
              $Campos_Erros['nivel_exposicion'] = array();
          }
          $Campos_Erros['nivel_exposicion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nivel_exposicion']) || !is_array($this->NM_ajax_info['errList']['nivel_exposicion']))
                  {
                      $this->NM_ajax_info['errList']['nivel_exposicion'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_exposicion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_nivel_exposicion

    function ValidateField_nivel_probabilidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->nivel_probabilidad, $this->field_config['nivel_probabilidad']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->nivel_probabilidad != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->nivel_probabilidad) > $iTestSize)  
              { 
                  $Campos_Crit .= "NIVEL DE PROBABILIDAD: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['nivel_probabilidad']))
                  {
                      $Campos_Erros['nivel_probabilidad'] = array();
                  }
                  $Campos_Erros['nivel_probabilidad'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['nivel_probabilidad']) || !is_array($this->NM_ajax_info['errList']['nivel_probabilidad']))
                  {
                      $this->NM_ajax_info['errList']['nivel_probabilidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_probabilidad'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->nivel_probabilidad, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "NIVEL DE PROBABILIDAD; " ; 
                  if (!isset($Campos_Erros['nivel_probabilidad']))
                  {
                      $Campos_Erros['nivel_probabilidad'] = array();
                  }
                  $Campos_Erros['nivel_probabilidad'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['nivel_probabilidad']) || !is_array($this->NM_ajax_info['errList']['nivel_probabilidad']))
                  {
                      $this->NM_ajax_info['errList']['nivel_probabilidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_probabilidad'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_probabilidad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_probabilidad'] == "on") 
           { 
              $Campos_Falta[] = "NIVEL DE PROBABILIDAD" ; 
              if (!isset($Campos_Erros['nivel_probabilidad']))
              {
                  $Campos_Erros['nivel_probabilidad'] = array();
              }
              $Campos_Erros['nivel_probabilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nivel_probabilidad']) || !is_array($this->NM_ajax_info['errList']['nivel_probabilidad']))
                  {
                      $this->NM_ajax_info['errList']['nivel_probabilidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_probabilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_nivel_probabilidad

    function ValidateField_probabilidad(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['probabilidad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['probabilidad'] == "on")) 
      { 
          if ($this->probabilidad == "")  
          { 
              $Campos_Falta[] =  "INTERPRETACION DEL NIVEL DE PROBABILIDAD" ; 
              if (!isset($Campos_Erros['probabilidad']))
              {
                  $Campos_Erros['probabilidad'] = array();
              }
              $Campos_Erros['probabilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['probabilidad']) || !is_array($this->NM_ajax_info['errList']['probabilidad']))
                  {
                      $this->NM_ajax_info['errList']['probabilidad'] = array();
                  }
                  $this->NM_ajax_info['errList']['probabilidad'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->probabilidad) > 11) 
          { 
              $Campos_Crit .= "INTERPRETACION DEL NIVEL DE PROBABILIDAD " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['probabilidad']))
              {
                  $Campos_Erros['probabilidad'] = array();
              }
              $Campos_Erros['probabilidad'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['probabilidad']) || !is_array($this->NM_ajax_info['errList']['probabilidad']))
              {
                  $this->NM_ajax_info['errList']['probabilidad'] = array();
              }
              $this->NM_ajax_info['errList']['probabilidad'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_probabilidad

    function ValidateField_nivel_consecuencia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nivel_consecuencia == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_consecuencia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_consecuencia'] == "on")
        { 
          $Campos_Falta[] = "NIVEL DE CONSECUENCIA" ;
          if (!isset($Campos_Erros['nivel_consecuencia']))
          {
              $Campos_Erros['nivel_consecuencia'] = array();
          }
          $Campos_Erros['nivel_consecuencia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nivel_consecuencia']) || !is_array($this->NM_ajax_info['errList']['nivel_consecuencia']))
                  {
                      $this->NM_ajax_info['errList']['nivel_consecuencia'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_consecuencia'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_nivel_consecuencia

    function ValidateField_nivel_riesgo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->nivel_riesgo, $this->field_config['nivel_riesgo']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->nivel_riesgo != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->nivel_riesgo) > $iTestSize)  
              { 
                  $Campos_Crit .= "NIVEL DEL RIESGO E INTERVENCION: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['nivel_riesgo']))
                  {
                      $Campos_Erros['nivel_riesgo'] = array();
                  }
                  $Campos_Erros['nivel_riesgo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['nivel_riesgo']) || !is_array($this->NM_ajax_info['errList']['nivel_riesgo']))
                  {
                      $this->NM_ajax_info['errList']['nivel_riesgo'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_riesgo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->nivel_riesgo, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "NIVEL DEL RIESGO E INTERVENCION; " ; 
                  if (!isset($Campos_Erros['nivel_riesgo']))
                  {
                      $Campos_Erros['nivel_riesgo'] = array();
                  }
                  $Campos_Erros['nivel_riesgo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['nivel_riesgo']) || !is_array($this->NM_ajax_info['errList']['nivel_riesgo']))
                  {
                      $this->NM_ajax_info['errList']['nivel_riesgo'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_riesgo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_riesgo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['nivel_riesgo'] == "on") 
           { 
              $Campos_Falta[] = "NIVEL DEL RIESGO E INTERVENCION" ; 
              if (!isset($Campos_Erros['nivel_riesgo']))
              {
                  $Campos_Erros['nivel_riesgo'] = array();
              }
              $Campos_Erros['nivel_riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['nivel_riesgo']) || !is_array($this->NM_ajax_info['errList']['nivel_riesgo']))
                  {
                      $this->NM_ajax_info['errList']['nivel_riesgo'] = array();
                  }
                  $this->NM_ajax_info['errList']['nivel_riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_nivel_riesgo

    function ValidateField_valoracion_riesgo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['valoracion_riesgo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['valoracion_riesgo'] == "on")) 
      { 
          if ($this->valoracion_riesgo == "")  
          { 
              $Campos_Falta[] =  "INTERPRETACION DEL NIVEL DEL RIESGO" ; 
              if (!isset($Campos_Erros['valoracion_riesgo']))
              {
                  $Campos_Erros['valoracion_riesgo'] = array();
              }
              $Campos_Erros['valoracion_riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['valoracion_riesgo']) || !is_array($this->NM_ajax_info['errList']['valoracion_riesgo']))
                  {
                      $this->NM_ajax_info['errList']['valoracion_riesgo'] = array();
                  }
                  $this->NM_ajax_info['errList']['valoracion_riesgo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->valoracion_riesgo) > 20) 
          { 
              $Campos_Crit .= "INTERPRETACION DEL NIVEL DEL RIESGO " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['valoracion_riesgo']))
              {
                  $Campos_Erros['valoracion_riesgo'] = array();
              }
              $Campos_Erros['valoracion_riesgo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['valoracion_riesgo']) || !is_array($this->NM_ajax_info['errList']['valoracion_riesgo']))
              {
                  $this->NM_ajax_info['errList']['valoracion_riesgo'] = array();
              }
              $this->NM_ajax_info['errList']['valoracion_riesgo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_valoracion_riesgo

    function ValidateField_clasificacion_tarea(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clasificacion_tarea']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['clasificacion_tarea'] == "on")) 
      { 
          if ($this->clasificacion_tarea == "")  
          { 
              $Campos_Falta[] =  "ACEPTABILIDAD DEL RIESGO" ; 
              if (!isset($Campos_Erros['clasificacion_tarea']))
              {
                  $Campos_Erros['clasificacion_tarea'] = array();
              }
              $Campos_Erros['clasificacion_tarea'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['clasificacion_tarea']) || !is_array($this->NM_ajax_info['errList']['clasificacion_tarea']))
                  {
                      $this->NM_ajax_info['errList']['clasificacion_tarea'] = array();
                  }
                  $this->NM_ajax_info['errList']['clasificacion_tarea'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->clasificacion_tarea) > 255) 
          { 
              $Campos_Crit .= "ACEPTABILIDAD DEL RIESGO " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['clasificacion_tarea']))
              {
                  $Campos_Erros['clasificacion_tarea'] = array();
              }
              $Campos_Erros['clasificacion_tarea'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['clasificacion_tarea']) || !is_array($this->NM_ajax_info['errList']['clasificacion_tarea']))
              {
                  $this->NM_ajax_info['errList']['clasificacion_tarea'] = array();
              }
              $this->NM_ajax_info['errList']['clasificacion_tarea'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_clasificacion_tarea

    function ValidateField_num_expuestos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      nm_limpa_numero($this->num_expuestos, $this->field_config['num_expuestos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->num_expuestos != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->num_expuestos) > $iTestSize)  
              { 
                  $Campos_Crit .= "NUMERO DE EXPUESTOS: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['num_expuestos']))
                  {
                      $Campos_Erros['num_expuestos'] = array();
                  }
                  $Campos_Erros['num_expuestos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['num_expuestos']) || !is_array($this->NM_ajax_info['errList']['num_expuestos']))
                  {
                      $this->NM_ajax_info['errList']['num_expuestos'] = array();
                  }
                  $this->NM_ajax_info['errList']['num_expuestos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->num_expuestos, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $Campos_Crit .= "NUMERO DE EXPUESTOS; " ; 
                  if (!isset($Campos_Erros['num_expuestos']))
                  {
                      $Campos_Erros['num_expuestos'] = array();
                  }
                  $Campos_Erros['num_expuestos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['num_expuestos']) || !is_array($this->NM_ajax_info['errList']['num_expuestos']))
                  {
                      $this->NM_ajax_info['errList']['num_expuestos'] = array();
                  }
                  $this->NM_ajax_info['errList']['num_expuestos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['num_expuestos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['num_expuestos'] == "on") 
           { 
              $Campos_Falta[] = "NUMERO DE EXPUESTOS" ; 
              if (!isset($Campos_Erros['num_expuestos']))
              {
                  $Campos_Erros['num_expuestos'] = array();
              }
              $Campos_Erros['num_expuestos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['num_expuestos']) || !is_array($this->NM_ajax_info['errList']['num_expuestos']))
                  {
                      $this->NM_ajax_info['errList']['num_expuestos'] = array();
                  }
                  $this->NM_ajax_info['errList']['num_expuestos'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
    } // ValidateField_num_expuestos

    function ValidateField_peor_consec(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['peor_consec']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['peor_consec'] == "on")) 
      { 
          if ($this->peor_consec == "")  
          { 
              $Campos_Falta[] =  "PEOR CONSECUENCIA" ; 
              if (!isset($Campos_Erros['peor_consec']))
              {
                  $Campos_Erros['peor_consec'] = array();
              }
              $Campos_Erros['peor_consec'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['peor_consec']) || !is_array($this->NM_ajax_info['errList']['peor_consec']))
                  {
                      $this->NM_ajax_info['errList']['peor_consec'] = array();
                  }
                  $this->NM_ajax_info['errList']['peor_consec'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->peor_consec) > 32767) 
          { 
              $Campos_Crit .= "PEOR CONSECUENCIA " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['peor_consec']))
              {
                  $Campos_Erros['peor_consec'] = array();
              }
              $Campos_Erros['peor_consec'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['peor_consec']) || !is_array($this->NM_ajax_info['errList']['peor_consec']))
              {
                  $this->NM_ajax_info['errList']['peor_consec'] = array();
              }
              $this->NM_ajax_info['errList']['peor_consec'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
    } // ValidateField_peor_consec

    function ValidateField_existencia_legal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->existencia_legal == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['existencia_legal']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['existencia_legal'] == "on")
        { 
          $Campos_Falta[] = "EXISTENCIA DE REQUISITO LEGAL ESPECIFICO (SI O NO)" ;
          if (!isset($Campos_Erros['existencia_legal']))
          {
              $Campos_Erros['existencia_legal'] = array();
          }
          $Campos_Erros['existencia_legal'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['existencia_legal']) || !is_array($this->NM_ajax_info['errList']['existencia_legal']))
                  {
                      $this->NM_ajax_info['errList']['existencia_legal'] = array();
                  }
                  $this->NM_ajax_info['errList']['existencia_legal'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
    } // ValidateField_existencia_legal

    function ValidateField_controles(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->controles == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['controles']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['controles'] == "on"))
      {
          $Campos_Falta[] = "CONTROLES" ; 
          if (!isset($Campos_Erros['controles']))
          {
              $Campos_Erros['controles'] = array();
          }
          $Campos_Erros['controles'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['controles']) || !is_array($this->NM_ajax_info['errList']['controles']))
          {
              $this->NM_ajax_info['errList']['controles'] = array();
          }
          $this->NM_ajax_info['errList']['controles'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->controles) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']) && !in_array($this->controles, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']))
          {
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['controles']))
              {
                  $Campos_Erros['controles'] = array();
              }
              $Campos_Erros['controles'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['controles']) || !is_array($this->NM_ajax_info['errList']['controles']))
              {
                  $this->NM_ajax_info['errList']['controles'] = array();
              }
              $this->NM_ajax_info['errList']['controles'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
    } // ValidateField_controles

    function ValidateField_detalle_control(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
      if ($this->detalle_control == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['detalle_control']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['php_cmp_required']['detalle_control'] == "on"))
      {
          $Campos_Falta[] = "DETALLE DEL CONTROL" ; 
          if (!isset($Campos_Erros['detalle_control']))
          {
              $Campos_Erros['detalle_control'] = array();
          }
          $Campos_Erros['detalle_control'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['detalle_control']) || !is_array($this->NM_ajax_info['errList']['detalle_control']))
          {
              $this->NM_ajax_info['errList']['detalle_control'] = array();
          }
          $this->NM_ajax_info['errList']['detalle_control'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
      else 
      {
          if ($this->detalle_control != "")
          {
              if (is_array($this->detalle_control))
              {
                  $this->detalle_control_1 = array(); 
                  foreach ($this->detalle_control as $ind => $dados_detalle_control_1 ) 
                  {
                      if ($dados_detalle_control_1 != "") 
                      {
                          $this->detalle_control_1[] = $dados_detalle_control_1;
                      } 
                  } 
                  $this->detalle_control = ""; 
                  $x = 0; 
                  foreach ($this->detalle_control_1 as $dados_detalle_control_1 ) 
                  {
                       if ($x != 0)
                       {
                           $this->detalle_control .= ";";
                       } 
                       $this->detalle_control .= $dados_detalle_control_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']) && !in_array($dados_detalle_control_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']))
                       {
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['detalle_control']))
                           {
                               $Campos_Erros['detalle_control'] = array();
                           }
                           $Campos_Erros['detalle_control'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['detalle_control']) || !is_array($this->NM_ajax_info['errList']['detalle_control']))
                           {
                               $this->NM_ajax_info['errList']['detalle_control'] = array();
                           }
                           $this->NM_ajax_info['errList']['detalle_control'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
                  } 
              } 
          } 
      } 
    } // ValidateField_detalle_control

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
    $this->nmgp_dados_form['proceso'] = $this->proceso;
    $this->nmgp_dados_form['area'] = $this->area;
    $this->nmgp_dados_form['idcargo'] = $this->idcargo;
    $this->nmgp_dados_form['idfuncion'] = $this->idfuncion;
    $this->nmgp_dados_form['rutina'] = $this->rutina;
    $this->nmgp_dados_form['descripcion'] = $this->descripcion;
    $this->nmgp_dados_form['tipo'] = $this->tipo;
    $this->nmgp_dados_form['clase'] = $this->clase;
    $this->nmgp_dados_form['efectos'] = $this->efectos;
    $this->nmgp_dados_form['control_fuente'] = $this->control_fuente;
    $this->nmgp_dados_form['control_medio'] = $this->control_medio;
    $this->nmgp_dados_form['control_persona'] = $this->control_persona;
    $this->nmgp_dados_form['nivel_deficiencia'] = $this->nivel_deficiencia;
    $this->nmgp_dados_form['nivel_exposicion'] = $this->nivel_exposicion;
    $this->nmgp_dados_form['nivel_probabilidad'] = $this->nivel_probabilidad;
    $this->nmgp_dados_form['probabilidad'] = $this->probabilidad;
    $this->nmgp_dados_form['nivel_consecuencia'] = $this->nivel_consecuencia;
    $this->nmgp_dados_form['nivel_riesgo'] = $this->nivel_riesgo;
    $this->nmgp_dados_form['valoracion_riesgo'] = $this->valoracion_riesgo;
    $this->nmgp_dados_form['clasificacion_tarea'] = $this->clasificacion_tarea;
    $this->nmgp_dados_form['num_expuestos'] = $this->num_expuestos;
    $this->nmgp_dados_form['peor_consec'] = $this->peor_consec;
    $this->nmgp_dados_form['existencia_legal'] = $this->existencia_legal;
    $this->nmgp_dados_form['controles'] = $this->controles;
    $this->nmgp_dados_form['detalle_control'] = $this->detalle_control;
    $this->nmgp_dados_form['idanalisis'] = $this->idanalisis;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->formatado = false;
      nm_limpa_numero($this->nivel_probabilidad, $this->field_config['nivel_probabilidad']['symbol_grp']) ; 
      nm_limpa_numero($this->nivel_riesgo, $this->field_config['nivel_riesgo']['symbol_grp']) ; 
      nm_limpa_numero($this->num_expuestos, $this->field_config['num_expuestos']['symbol_grp']) ; 
      nm_limpa_numero($this->idanalisis, $this->field_config['idanalisis']['symbol_grp']) ; 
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
      if ($Nome_Campo == "nivel_probabilidad")
      {
          nm_limpa_numero($this->nivel_probabilidad, $this->field_config['nivel_probabilidad']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "nivel_riesgo")
      {
          nm_limpa_numero($this->nivel_riesgo, $this->field_config['nivel_riesgo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "num_expuestos")
      {
          nm_limpa_numero($this->num_expuestos, $this->field_config['num_expuestos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "idanalisis")
      {
          nm_limpa_numero($this->idanalisis, $this->field_config['idanalisis']['symbol_grp']) ; 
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
      if ('' !== $this->nivel_probabilidad || (!empty($format_fields) && isset($format_fields['nivel_probabilidad'])))
      {
          nmgp_Form_Num_Val($this->nivel_probabilidad, $this->field_config['nivel_probabilidad']['symbol_grp'], $this->field_config['nivel_probabilidad']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['nivel_probabilidad']['symbol_fmt']) ; 
      }
      if ('' !== $this->nivel_riesgo || (!empty($format_fields) && isset($format_fields['nivel_riesgo'])))
      {
          nmgp_Form_Num_Val($this->nivel_riesgo, $this->field_config['nivel_riesgo']['symbol_grp'], $this->field_config['nivel_riesgo']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['nivel_riesgo']['symbol_fmt']) ; 
      }
      if ('' !== $this->num_expuestos || (!empty($format_fields) && isset($format_fields['num_expuestos'])))
      {
          nmgp_Form_Num_Val($this->num_expuestos, $this->field_config['num_expuestos']['symbol_grp'], $this->field_config['num_expuestos']['symbol_dec'], "0", "S", "", "", "", "-", $this->field_config['num_expuestos']['symbol_fmt']) ; 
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
          $this->ajax_return_values_proceso();
          $this->ajax_return_values_area();
          $this->ajax_return_values_idcargo();
          $this->ajax_return_values_idfuncion();
          $this->ajax_return_values_rutina();
          $this->ajax_return_values_descripcion();
          $this->ajax_return_values_tipo();
          $this->ajax_return_values_clase();
          $this->ajax_return_values_efectos();
          $this->ajax_return_values_control_fuente();
          $this->ajax_return_values_control_medio();
          $this->ajax_return_values_control_persona();
          $this->ajax_return_values_nivel_deficiencia();
          $this->ajax_return_values_nivel_exposicion();
          $this->ajax_return_values_nivel_probabilidad();
          $this->ajax_return_values_probabilidad();
          $this->ajax_return_values_nivel_consecuencia();
          $this->ajax_return_values_nivel_riesgo();
          $this->ajax_return_values_valoracion_riesgo();
          $this->ajax_return_values_clasificacion_tarea();
          $this->ajax_return_values_num_expuestos();
          $this->ajax_return_values_peor_consec();
          $this->ajax_return_values_existencia_legal();
          $this->ajax_return_values_controles();
          $this->ajax_return_values_detalle_control();
          $this->ajax_return_values_idanalisis();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['idanalisis']['keyVal'] = form_identifica_analiza_peligro_mob_pack_protect_string($this->nmgp_dados_form['idanalisis']);
          }
   } // ajax_return_values

          //----- proceso
   function ajax_return_values_proceso($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("proceso", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->proceso);
              $aLookup = array();
              $this->_tmp_lookup_proceso = $this->proceso;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM procesos  ORDER BY nombre";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'][] = $rs->fields[0];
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
          $sSelComp = "name=\"proceso\"";
          if (isset($this->NM_ajax_info['select_html']['proceso']) && !empty($this->NM_ajax_info['select_html']['proceso']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['proceso'];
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

                  if ($this->proceso == $sValue)
                  {
                      $this->_tmp_lookup_proceso = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['proceso'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['proceso']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['proceso']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['proceso']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['proceso']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['proceso']['labList'] = $aLabel;
          }
   }

          //----- area
   function ajax_return_values_area($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("area", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->area);
              $aLookup = array();
              $this->_tmp_lookup_area = $this->area;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM area_lugar_empresa  ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'][] = $rs->fields[0];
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
          $sSelComp = "name=\"area\"";
          if (isset($this->NM_ajax_info['select_html']['area']) && !empty($this->NM_ajax_info['select_html']['area']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['area'];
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

                  if ($this->area == $sValue)
                  {
                      $this->_tmp_lookup_area = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['area'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['area']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['area']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['area']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['area']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['area']['labList'] = $aLabel;
          }
   }

          //----- idcargo
   function ajax_return_values_idcargo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idcargo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idcargo);
              $aLookup = array();
              $this->_tmp_lookup_idcargo = $this->idcargo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"idcargo\"";
          if (isset($this->NM_ajax_info['select_html']['idcargo']) && !empty($this->NM_ajax_info['select_html']['idcargo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['idcargo'];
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

                  if ($this->idcargo == $sValue)
                  {
                      $this->_tmp_lookup_idcargo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['idcargo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['idcargo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['idcargo']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['idcargo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['idcargo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['idcargo']['labList'] = $aLabel;
          }
   }

          //----- idfuncion
   function ajax_return_values_idfuncion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idfuncion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idfuncion);
              $aLookup = array();
              $this->_tmp_lookup_idfuncion = $this->idfuncion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'][] = '';
if ($this->idcargo != "")
{ 
   $this->nm_clear_val("idcargo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $nm_comando = "SELECT iddetalle, (SELECT descripcion FROM funciones where id_funciones = id_funcion) FROM detalle_cargo_func  where id_cargo=$this->idcargo ORDER BY texto_funcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"idfuncion\"";
          if (isset($this->NM_ajax_info['select_html']['idfuncion']) && !empty($this->NM_ajax_info['select_html']['idfuncion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['idfuncion'];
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

                  if ($this->idfuncion == $sValue)
                  {
                      $this->_tmp_lookup_idfuncion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['idfuncion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['idfuncion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['idfuncion']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['idfuncion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['idfuncion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['idfuncion']['labList'] = $aLabel;
          }
   }

          //----- rutina
   function ajax_return_values_rutina($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rutina", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rutina);
              $aLookup = array();
              $this->_tmp_lookup_rutina = $this->rutina;

$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('1') => form_identifica_analiza_peligro_mob_pack_protect_string("RUTINARIA"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('2') => form_identifica_analiza_peligro_mob_pack_protect_string("NO RUTINARIA"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_rutina'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_rutina'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['rutina']) && !empty($this->NM_ajax_info['select_html']['rutina']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['rutina'];
          }
          $this->NM_ajax_info['fldList']['rutina'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['rutina']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['rutina']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['rutina']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['rutina']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['rutina']['labList'] = $aLabel;
          }
   }

          //----- descripcion
   function ajax_return_values_descripcion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("descripcion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->descripcion);
              $aLookup = array();
              $this->_tmp_lookup_descripcion = $this->descripcion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre_riesgo  FROM peligro_riesgos  ORDER BY nombre_riesgo";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"descripcion\"";
          if (isset($this->NM_ajax_info['select_html']['descripcion']) && !empty($this->NM_ajax_info['select_html']['descripcion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['descripcion'];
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

                  if ($this->descripcion == $sValue)
                  {
                      $this->_tmp_lookup_descripcion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['descripcion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['descripcion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['descripcion']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['descripcion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['descripcion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['descripcion']['labList'] = $aLabel;
          }
   }

          //----- tipo
   function ajax_return_values_tipo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tipo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tipo);
              $aLookup = array();
              $this->_tmp_lookup_tipo = $this->tipo;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_tipopeli, tipopeligro  FROM peligros_tipo  ORDER BY tipopeligro";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'][] = $rs->fields[0];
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
          $sSelComp = "name=\"tipo\"";
          if (isset($this->NM_ajax_info['select_html']['tipo']) && !empty($this->NM_ajax_info['select_html']['tipo']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['tipo'];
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

                  if ($this->tipo == $sValue)
                  {
                      $this->_tmp_lookup_tipo = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tipo'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tipo']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tipo']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tipo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tipo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tipo']['labList'] = $aLabel;
          }
   }

          //----- clase
   function ajax_return_values_clase($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("clase", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->clase);
              $aLookup = array();
              $this->_tmp_lookup_clase = $this->clase;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'][] = '';
if ($this->tipo != "")
{ 
   $this->nm_clear_val("tipo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $nm_comando = "SELECT id_peligro, descripcion  FROM peligros_clase  where id_tipopeligro=$this->tipo ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'][] = $rs->fields[0];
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
          $sSelComp = "name=\"clase\"";
          if (isset($this->NM_ajax_info['select_html']['clase']) && !empty($this->NM_ajax_info['select_html']['clase']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['clase'];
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

                  if ($this->clase == $sValue)
                  {
                      $this->_tmp_lookup_clase = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['clase'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['clase']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['clase']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['clase']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['clase']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['clase']['labList'] = $aLabel;
          }
   }

          //----- efectos
   function ajax_return_values_efectos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("efectos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->efectos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['efectos'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- control_fuente
   function ajax_return_values_control_fuente($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("control_fuente", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->control_fuente);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['control_fuente'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- control_medio
   function ajax_return_values_control_medio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("control_medio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->control_medio);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['control_medio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- control_persona
   function ajax_return_values_control_persona($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("control_persona", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->control_persona);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['control_persona'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- nivel_deficiencia
   function ajax_return_values_nivel_deficiencia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nivel_deficiencia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nivel_deficiencia);
              $aLookup = array();
              $this->_tmp_lookup_nivel_deficiencia = $this->nivel_deficiencia;

$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('2') => form_identifica_analiza_peligro_mob_pack_protect_string("2"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('6') => form_identifica_analiza_peligro_mob_pack_protect_string("6"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('10') => form_identifica_analiza_peligro_mob_pack_protect_string("10"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('0') => form_identifica_analiza_peligro_mob_pack_protect_string("No se asigna valor"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '6';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '10';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_deficiencia'][] = '0';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"nivel_deficiencia\"";
          if (isset($this->NM_ajax_info['select_html']['nivel_deficiencia']) && !empty($this->NM_ajax_info['select_html']['nivel_deficiencia']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['nivel_deficiencia'];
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

                  if ($this->nivel_deficiencia == $sValue)
                  {
                      $this->_tmp_lookup_nivel_deficiencia = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['nivel_deficiencia'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['nivel_deficiencia']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['nivel_deficiencia']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['nivel_deficiencia']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['nivel_deficiencia']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['nivel_deficiencia']['labList'] = $aLabel;
          }
   }

          //----- nivel_exposicion
   function ajax_return_values_nivel_exposicion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nivel_exposicion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nivel_exposicion);
              $aLookup = array();
              $this->_tmp_lookup_nivel_exposicion = $this->nivel_exposicion;

$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('1') => form_identifica_analiza_peligro_mob_pack_protect_string("1"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('2') => form_identifica_analiza_peligro_mob_pack_protect_string("2"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('3') => form_identifica_analiza_peligro_mob_pack_protect_string("3"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('4') => form_identifica_analiza_peligro_mob_pack_protect_string("4"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_exposicion'][] = '4';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"nivel_exposicion\"";
          if (isset($this->NM_ajax_info['select_html']['nivel_exposicion']) && !empty($this->NM_ajax_info['select_html']['nivel_exposicion']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['nivel_exposicion'];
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

                  if ($this->nivel_exposicion == $sValue)
                  {
                      $this->_tmp_lookup_nivel_exposicion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['nivel_exposicion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['nivel_exposicion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['nivel_exposicion']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['nivel_exposicion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['nivel_exposicion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['nivel_exposicion']['labList'] = $aLabel;
          }
   }

          //----- nivel_probabilidad
   function ajax_return_values_nivel_probabilidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nivel_probabilidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nivel_probabilidad);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nivel_probabilidad'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- probabilidad
   function ajax_return_values_probabilidad($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("probabilidad", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->probabilidad);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['probabilidad'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- nivel_consecuencia
   function ajax_return_values_nivel_consecuencia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nivel_consecuencia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nivel_consecuencia);
              $aLookup = array();
              $this->_tmp_lookup_nivel_consecuencia = $this->nivel_consecuencia;

$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('10') => form_identifica_analiza_peligro_mob_pack_protect_string("10"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('25') => form_identifica_analiza_peligro_mob_pack_protect_string("25"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('60') => form_identifica_analiza_peligro_mob_pack_protect_string("60"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('100') => form_identifica_analiza_peligro_mob_pack_protect_string("100"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '10';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '25';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '60';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_nivel_consecuencia'][] = '100';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"nivel_consecuencia\"";
          if (isset($this->NM_ajax_info['select_html']['nivel_consecuencia']) && !empty($this->NM_ajax_info['select_html']['nivel_consecuencia']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['nivel_consecuencia'];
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

                  if ($this->nivel_consecuencia == $sValue)
                  {
                      $this->_tmp_lookup_nivel_consecuencia = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['nivel_consecuencia'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['nivel_consecuencia']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['nivel_consecuencia']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['nivel_consecuencia']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['nivel_consecuencia']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['nivel_consecuencia']['labList'] = $aLabel;
          }
   }

          //----- nivel_riesgo
   function ajax_return_values_nivel_riesgo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nivel_riesgo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nivel_riesgo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nivel_riesgo'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valoracion_riesgo
   function ajax_return_values_valoracion_riesgo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valoracion_riesgo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valoracion_riesgo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valoracion_riesgo'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- clasificacion_tarea
   function ajax_return_values_clasificacion_tarea($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("clasificacion_tarea", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->clasificacion_tarea);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['clasificacion_tarea'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- num_expuestos
   function ajax_return_values_num_expuestos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("num_expuestos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->num_expuestos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['num_expuestos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- peor_consec
   function ajax_return_values_peor_consec($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("peor_consec", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->peor_consec);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['peor_consec'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- existencia_legal
   function ajax_return_values_existencia_legal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("existencia_legal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->existencia_legal);
              $aLookup = array();
              $this->_tmp_lookup_existencia_legal = $this->existencia_legal;

$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('1') => form_identifica_analiza_peligro_mob_pack_protect_string("SI"));
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('2') => form_identifica_analiza_peligro_mob_pack_protect_string("NO"));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_existencia_legal'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_existencia_legal'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"existencia_legal\"";
          if (isset($this->NM_ajax_info['select_html']['existencia_legal']) && !empty($this->NM_ajax_info['select_html']['existencia_legal']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['existencia_legal'];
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

                  if ($this->existencia_legal == $sValue)
                  {
                      $this->_tmp_lookup_existencia_legal = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['existencia_legal'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['existencia_legal']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['existencia_legal']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['existencia_legal']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['existencia_legal']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['existencia_legal']['labList'] = $aLabel;
          }
   }

          //----- controles
   function ajax_return_values_controles($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("controles", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->controles);
              $aLookup = array();
              $this->_tmp_lookup_controles = $this->controles;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array(); 
}
$aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string('') => form_identifica_analiza_peligro_mob_pack_protect_string(''));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_medidas, descripcion  FROM medidas_control  ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'][] = $rs->fields[0];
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
          $sSelComp = "name=\"controles\"";
          if (isset($this->NM_ajax_info['select_html']['controles']) && !empty($this->NM_ajax_info['select_html']['controles']))
          {
              $sSelComp = $this->NM_ajax_info['select_html']['controles'];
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

                  if ($this->controles == $sValue)
                  {
                      $this->_tmp_lookup_controles = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['controles'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['controles']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['controles']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['controles']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['controles']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['controles']['labList'] = $aLabel;
          }
   }

          //----- detalle_control
   function ajax_return_values_detalle_control($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("detalle_control", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->detalle_control);
              $aLookup = array();
              $this->_tmp_lookup_detalle_control = $this->detalle_control;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_detalle, descripcion  FROM medidas_de_control_detalle WHERE id_medida_control  IN ($controles_val_str) ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => form_identifica_analiza_peligro_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1])));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'][] = $rs->fields[0];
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
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['detalle_control']) && !empty($this->NM_ajax_info['select_html']['detalle_control']))
          {
              $sOptComp = $this->NM_ajax_info['select_html']['detalle_control'];
          }
          $this->NM_ajax_info['fldList']['detalle_control'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => false,
               'valList' => explode(';', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-detalle_control',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['detalle_control']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['detalle_control']['valList'][$i] = form_identifica_analiza_peligro_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['detalle_control']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['detalle_control']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['detalle_control']['labList'] = $aLabel;
          }
   }

          //----- idanalisis
   function ajax_return_values_idanalisis($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idanalisis", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idanalisis);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['idanalisis'] = array(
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro']='off';

$this->sc_ajax_javascript('nm_field_disabled', array("efectos=disabled", ""));
;
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off'; 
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
    if ("incluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro']='off';

$this->sc_ajax_javascript('nm_field_disabled', array("efectos=", ""));
;
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro']='off';

$this->sc_ajax_javascript('nm_field_disabled', array("efectos=", ""));
;
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['proceso'] = $this->proceso;
      $NM_val_form['area'] = $this->area;
      $NM_val_form['idcargo'] = $this->idcargo;
      $NM_val_form['idfuncion'] = $this->idfuncion;
      $NM_val_form['rutina'] = $this->rutina;
      $NM_val_form['descripcion'] = $this->descripcion;
      $NM_val_form['tipo'] = $this->tipo;
      $NM_val_form['clase'] = $this->clase;
      $NM_val_form['efectos'] = $this->efectos;
      $NM_val_form['control_fuente'] = $this->control_fuente;
      $NM_val_form['control_medio'] = $this->control_medio;
      $NM_val_form['control_persona'] = $this->control_persona;
      $NM_val_form['nivel_deficiencia'] = $this->nivel_deficiencia;
      $NM_val_form['nivel_exposicion'] = $this->nivel_exposicion;
      $NM_val_form['nivel_probabilidad'] = $this->nivel_probabilidad;
      $NM_val_form['probabilidad'] = $this->probabilidad;
      $NM_val_form['nivel_consecuencia'] = $this->nivel_consecuencia;
      $NM_val_form['nivel_riesgo'] = $this->nivel_riesgo;
      $NM_val_form['valoracion_riesgo'] = $this->valoracion_riesgo;
      $NM_val_form['clasificacion_tarea'] = $this->clasificacion_tarea;
      $NM_val_form['num_expuestos'] = $this->num_expuestos;
      $NM_val_form['peor_consec'] = $this->peor_consec;
      $NM_val_form['existencia_legal'] = $this->existencia_legal;
      $NM_val_form['controles'] = $this->controles;
      $NM_val_form['detalle_control'] = $this->detalle_control;
      $NM_val_form['idanalisis'] = $this->idanalisis;
      if ($this->idanalisis == "")  
      { 
          $this->idanalisis = 0;
      } 
      if ($this->idcargo == "")  
      { 
          $this->idcargo = 0;
          $this->sc_force_zero[] = 'idcargo';
      } 
      if ($this->idfuncion == "")  
      { 
          $this->idfuncion = 0;
          $this->sc_force_zero[] = 'idfuncion';
      } 
      if ($this->tipo == "")  
      { 
          $this->tipo = 0;
          $this->sc_force_zero[] = 'tipo';
      } 
      if ($this->clase == "")  
      { 
          $this->clase = 0;
          $this->sc_force_zero[] = 'clase';
      } 
      if ($this->rutina == "")  
      { 
          $this->rutina = 0;
          $this->sc_force_zero[] = 'rutina';
      } 
      if ($this->proceso == "")  
      { 
          $this->proceso = 0;
          $this->sc_force_zero[] = 'proceso';
      } 
      if ($this->area == "")  
      { 
          $this->area = 0;
          $this->sc_force_zero[] = 'area';
      } 
      if ($this->nivel_deficiencia == "")  
      { 
          $this->nivel_deficiencia = 0;
          $this->sc_force_zero[] = 'nivel_deficiencia';
      } 
      if ($this->nivel_exposicion == "")  
      { 
          $this->nivel_exposicion = 0;
          $this->sc_force_zero[] = 'nivel_exposicion';
      } 
      if ($this->nivel_probabilidad == "")  
      { 
          $this->nivel_probabilidad = 0;
          $this->sc_force_zero[] = 'nivel_probabilidad';
      } 
      if ($this->nivel_consecuencia == "")  
      { 
          $this->nivel_consecuencia = 0;
          $this->sc_force_zero[] = 'nivel_consecuencia';
      } 
      if ($this->nivel_riesgo == "")  
      { 
          $this->nivel_riesgo = 0;
          $this->sc_force_zero[] = 'nivel_riesgo';
      } 
      if ($this->num_expuestos == "")  
      { 
          $this->num_expuestos = 0;
          $this->sc_force_zero[] = 'num_expuestos';
      } 
      if ($this->existencia_legal == "")  
      { 
          $this->existencia_legal = 0;
          $this->sc_force_zero[] = 'existencia_legal';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql);
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->descripcion_before_qstr = $this->descripcion;
          $this->descripcion = substr($this->Db->qstr($this->descripcion), 1, -1); 
          if ($this->descripcion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->descripcion = "null"; 
              $NM_val_null[] = "descripcion";
          } 
          $this->controles_before_qstr = $this->controles;
          $this->controles = substr($this->Db->qstr($this->controles), 1, -1); 
          if ($this->controles == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->controles = "null"; 
              $NM_val_null[] = "controles";
          } 
          $this->probabilidad_before_qstr = $this->probabilidad;
          $this->probabilidad = substr($this->Db->qstr($this->probabilidad), 1, -1); 
          if ($this->probabilidad == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->probabilidad = "null"; 
              $NM_val_null[] = "probabilidad";
          } 
          $this->valoracion_riesgo_before_qstr = $this->valoracion_riesgo;
          $this->valoracion_riesgo = substr($this->Db->qstr($this->valoracion_riesgo), 1, -1); 
          if ($this->valoracion_riesgo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->valoracion_riesgo = "null"; 
              $NM_val_null[] = "valoracion_riesgo";
          } 
          $this->clasificacion_tarea_before_qstr = $this->clasificacion_tarea;
          $this->clasificacion_tarea = substr($this->Db->qstr($this->clasificacion_tarea), 1, -1); 
          if ($this->clasificacion_tarea == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->clasificacion_tarea = "null"; 
              $NM_val_null[] = "clasificacion_tarea";
          } 
          $this->detalle_control_before_qstr = $this->detalle_control;
          $this->detalle_control = substr($this->Db->qstr($this->detalle_control), 1, -1); 
          if ($this->detalle_control == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->detalle_control = "null"; 
              $NM_val_null[] = "detalle_control";
          } 
          $this->control_fuente_before_qstr = $this->control_fuente;
          $this->control_fuente = substr($this->Db->qstr($this->control_fuente), 1, -1); 
          if ($this->control_fuente == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->control_fuente = "null"; 
              $NM_val_null[] = "control_fuente";
          } 
          $this->control_medio_before_qstr = $this->control_medio;
          $this->control_medio = substr($this->Db->qstr($this->control_medio), 1, -1); 
          if ($this->control_medio == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->control_medio = "null"; 
              $NM_val_null[] = "control_medio";
          } 
          $this->control_persona_before_qstr = $this->control_persona;
          $this->control_persona = substr($this->Db->qstr($this->control_persona), 1, -1); 
          if ($this->control_persona == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->control_persona = "null"; 
              $NM_val_null[] = "control_persona";
          } 
          $this->peor_consec_before_qstr = $this->peor_consec;
          $this->peor_consec = substr($this->Db->qstr($this->peor_consec), 1, -1); 
          if ($this->peor_consec == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->peor_consec = "null"; 
              $NM_val_null[] = "peor_consec";
          } 
          $this->efectos_before_qstr = $this->efectos;
          $this->efectos = substr($this->Db->qstr($this->efectos), 1, -1); 
          if ($this->efectos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->efectos = "null"; 
              $NM_val_null[] = "efectos";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_ex_update = true; 
          $SC_ex_upd_or = true; 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_identifica_analiza_peligro_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcargo = $this->idcargo, idfuncion = $this->idfuncion, tipo = $this->tipo, clase = $this->clase, descripcion = '$this->descripcion', rutina = $this->rutina, controles = '$this->controles', probabilidad = '$this->probabilidad', valoracion_riesgo = '$this->valoracion_riesgo', clasificacion_tarea = '$this->clasificacion_tarea', detalle_control = '$this->detalle_control', proceso = $this->proceso, area = $this->area, control_fuente = '$this->control_fuente', control_medio = '$this->control_medio', control_persona = '$this->control_persona', nivel_deficiencia = $this->nivel_deficiencia, nivel_exposicion = $this->nivel_exposicion, nivel_probabilidad = $this->nivel_probabilidad, nivel_consecuencia = $this->nivel_consecuencia, nivel_riesgo = $this->nivel_riesgo, num_expuestos = $this->num_expuestos, peor_consec = '$this->peor_consec', existencia_legal = $this->existencia_legal, efectos = '$this->efectos'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcargo = $this->idcargo, idfuncion = $this->idfuncion, tipo = $this->tipo, clase = $this->clase, descripcion = '$this->descripcion', rutina = $this->rutina, controles = '$this->controles', probabilidad = '$this->probabilidad', valoracion_riesgo = '$this->valoracion_riesgo', clasificacion_tarea = '$this->clasificacion_tarea', detalle_control = '$this->detalle_control', proceso = $this->proceso, area = $this->area, control_fuente = '$this->control_fuente', control_medio = '$this->control_medio', control_persona = '$this->control_persona', nivel_deficiencia = $this->nivel_deficiencia, nivel_exposicion = $this->nivel_exposicion, nivel_probabilidad = $this->nivel_probabilidad, nivel_consecuencia = $this->nivel_consecuencia, nivel_riesgo = $this->nivel_riesgo, num_expuestos = $this->num_expuestos, peor_consec = '$this->peor_consec', existencia_legal = $this->existencia_legal, efectos = '$this->efectos'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcargo = $this->idcargo, idfuncion = $this->idfuncion, tipo = $this->tipo, clase = $this->clase, descripcion = '$this->descripcion', rutina = $this->rutina, controles = '$this->controles', probabilidad = '$this->probabilidad', valoracion_riesgo = '$this->valoracion_riesgo', clasificacion_tarea = '$this->clasificacion_tarea', detalle_control = '$this->detalle_control', proceso = $this->proceso, area = $this->area, control_fuente = '$this->control_fuente', control_medio = '$this->control_medio', control_persona = '$this->control_persona', nivel_deficiencia = $this->nivel_deficiencia, nivel_exposicion = $this->nivel_exposicion, nivel_probabilidad = $this->nivel_probabilidad, nivel_consecuencia = $this->nivel_consecuencia, nivel_riesgo = $this->nivel_riesgo, num_expuestos = $this->num_expuestos, peor_consec = '$this->peor_consec', existencia_legal = $this->existencia_legal, efectos = '$this->efectos'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcargo = $this->idcargo, idfuncion = $this->idfuncion, tipo = $this->tipo, clase = $this->clase, descripcion = '$this->descripcion', rutina = $this->rutina, controles = '$this->controles', probabilidad = '$this->probabilidad', valoracion_riesgo = '$this->valoracion_riesgo', clasificacion_tarea = '$this->clasificacion_tarea', detalle_control = '$this->detalle_control', proceso = $this->proceso, area = $this->area, control_fuente = '$this->control_fuente', control_medio = '$this->control_medio', control_persona = '$this->control_persona', nivel_deficiencia = $this->nivel_deficiencia, nivel_exposicion = $this->nivel_exposicion, nivel_probabilidad = $this->nivel_probabilidad, nivel_consecuencia = $this->nivel_consecuencia, nivel_riesgo = $this->nivel_riesgo, num_expuestos = $this->num_expuestos, peor_consec = '$this->peor_consec', existencia_legal = $this->existencia_legal, efectos = '$this->efectos'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcargo = $this->idcargo, idfuncion = $this->idfuncion, tipo = $this->tipo, clase = $this->clase, descripcion = '$this->descripcion', rutina = $this->rutina, controles = '$this->controles', probabilidad = '$this->probabilidad', valoracion_riesgo = '$this->valoracion_riesgo', clasificacion_tarea = '$this->clasificacion_tarea', detalle_control = '$this->detalle_control', proceso = $this->proceso, area = $this->area, control_fuente = '$this->control_fuente', control_medio = '$this->control_medio', control_persona = '$this->control_persona', nivel_deficiencia = $this->nivel_deficiencia, nivel_exposicion = $this->nivel_exposicion, nivel_probabilidad = $this->nivel_probabilidad, nivel_consecuencia = $this->nivel_consecuencia, nivel_riesgo = $this->nivel_riesgo, num_expuestos = $this->num_expuestos, peor_consec = '$this->peor_consec', existencia_legal = $this->existencia_legal, efectos = '$this->efectos'";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando_oracle = "UPDATE " . $this->Ini->nm_tabela . " SET idcargo = $this->idcargo, idfuncion = $this->idfuncion, tipo = $this->tipo, clase = $this->clase, descripcion = '$this->descripcion', rutina = $this->rutina, controles = '$this->controles', probabilidad = '$this->probabilidad', valoracion_riesgo = '$this->valoracion_riesgo', clasificacion_tarea = '$this->clasificacion_tarea', detalle_control = '$this->detalle_control', proceso = $this->proceso, area = $this->area, control_fuente = '$this->control_fuente', control_medio = '$this->control_medio', control_persona = '$this->control_persona', nivel_deficiencia = $this->nivel_deficiencia, nivel_exposicion = $this->nivel_exposicion, nivel_probabilidad = $this->nivel_probabilidad, nivel_consecuencia = $this->nivel_consecuencia, nivel_riesgo = $this->nivel_riesgo, num_expuestos = $this->num_expuestos, peor_consec = '$this->peor_consec', existencia_legal = $this->existencia_legal, efectos = '$this->efectos'";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET idcargo = $this->idcargo, idfuncion = $this->idfuncion, tipo = $this->tipo, clase = $this->clase, descripcion = '$this->descripcion', rutina = $this->rutina, controles = '$this->controles', probabilidad = '$this->probabilidad', valoracion_riesgo = '$this->valoracion_riesgo', clasificacion_tarea = '$this->clasificacion_tarea', detalle_control = '$this->detalle_control', proceso = $this->proceso, area = $this->area, control_fuente = '$this->control_fuente', control_medio = '$this->control_medio', control_persona = '$this->control_persona', nivel_deficiencia = $this->nivel_deficiencia, nivel_exposicion = $this->nivel_exposicion, nivel_probabilidad = $this->nivel_probabilidad, nivel_consecuencia = $this->nivel_consecuencia, nivel_riesgo = $this->nivel_riesgo, num_expuestos = $this->num_expuestos, peor_consec = '$this->peor_consec', existencia_legal = $this->existencia_legal, efectos = '$this->efectos'";  
              } 
              $aDoNotUpdate = array();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
                  $comando = $comando_oracle;  
                  $SC_ex_update = $SC_ex_upd_or;
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE idanalisis = $this->idanalisis ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE idanalisis = $this->idanalisis ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE idanalisis = $this->idanalisis ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE idanalisis = $this->idanalisis ";  
              }  
              else  
              {
                  $comando .= " WHERE idanalisis = $this->idanalisis ";  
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
                                  form_identifica_analiza_peligro_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
          $this->descripcion = $this->descripcion_before_qstr;
          $this->controles = $this->controles_before_qstr;
          $this->probabilidad = $this->probabilidad_before_qstr;
          $this->valoracion_riesgo = $this->valoracion_riesgo_before_qstr;
          $this->clasificacion_tarea = $this->clasificacion_tarea_before_qstr;
          $this->detalle_control = $this->detalle_control_before_qstr;
          $this->control_fuente = $this->control_fuente_before_qstr;
          $this->control_medio = $this->control_medio_before_qstr;
          $this->control_persona = $this->control_persona_before_qstr;
          $this->peor_consec = $this->peor_consec_before_qstr;
          $this->efectos = $this->efectos_before_qstr;
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
              $this->NM_gera_log_new();
              $this->NM_gera_log_compress();

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['db_changed'] = true;


              if     (isset($NM_val_form) && isset($NM_val_form['idanalisis'])) { $this->idanalisis = $NM_val_form['idanalisis']; }
              elseif (isset($this->idanalisis)) { $this->nm_limpa_alfa($this->idanalisis); }
              if     (isset($NM_val_form) && isset($NM_val_form['idcargo'])) { $this->idcargo = $NM_val_form['idcargo']; }
              elseif (isset($this->idcargo)) { $this->nm_limpa_alfa($this->idcargo); }
              if     (isset($NM_val_form) && isset($NM_val_form['idfuncion'])) { $this->idfuncion = $NM_val_form['idfuncion']; }
              elseif (isset($this->idfuncion)) { $this->nm_limpa_alfa($this->idfuncion); }
              if     (isset($NM_val_form) && isset($NM_val_form['tipo'])) { $this->tipo = $NM_val_form['tipo']; }
              elseif (isset($this->tipo)) { $this->nm_limpa_alfa($this->tipo); }
              if     (isset($NM_val_form) && isset($NM_val_form['clase'])) { $this->clase = $NM_val_form['clase']; }
              elseif (isset($this->clase)) { $this->nm_limpa_alfa($this->clase); }
              if     (isset($NM_val_form) && isset($NM_val_form['descripcion'])) { $this->descripcion = $NM_val_form['descripcion']; }
              elseif (isset($this->descripcion)) { $this->nm_limpa_alfa($this->descripcion); }
              if     (isset($NM_val_form) && isset($NM_val_form['rutina'])) { $this->rutina = $NM_val_form['rutina']; }
              elseif (isset($this->rutina)) { $this->nm_limpa_alfa($this->rutina); }
              if     (isset($NM_val_form) && isset($NM_val_form['controles'])) { $this->controles = $NM_val_form['controles']; }
              elseif (isset($this->controles)) { $this->nm_limpa_alfa($this->controles); }
              if     (isset($NM_val_form) && isset($NM_val_form['probabilidad'])) { $this->probabilidad = $NM_val_form['probabilidad']; }
              elseif (isset($this->probabilidad)) { $this->nm_limpa_alfa($this->probabilidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['valoracion_riesgo'])) { $this->valoracion_riesgo = $NM_val_form['valoracion_riesgo']; }
              elseif (isset($this->valoracion_riesgo)) { $this->nm_limpa_alfa($this->valoracion_riesgo); }
              if     (isset($NM_val_form) && isset($NM_val_form['clasificacion_tarea'])) { $this->clasificacion_tarea = $NM_val_form['clasificacion_tarea']; }
              elseif (isset($this->clasificacion_tarea)) { $this->nm_limpa_alfa($this->clasificacion_tarea); }
              if     (isset($NM_val_form) && isset($NM_val_form['detalle_control'])) { $this->detalle_control = $NM_val_form['detalle_control']; }
              elseif (isset($this->detalle_control)) { $this->nm_limpa_alfa($this->detalle_control); }
              if     (isset($NM_val_form) && isset($NM_val_form['proceso'])) { $this->proceso = $NM_val_form['proceso']; }
              elseif (isset($this->proceso)) { $this->nm_limpa_alfa($this->proceso); }
              if     (isset($NM_val_form) && isset($NM_val_form['area'])) { $this->area = $NM_val_form['area']; }
              elseif (isset($this->area)) { $this->nm_limpa_alfa($this->area); }
              if     (isset($NM_val_form) && isset($NM_val_form['control_fuente'])) { $this->control_fuente = $NM_val_form['control_fuente']; }
              elseif (isset($this->control_fuente)) { $this->nm_limpa_alfa($this->control_fuente); }
              if     (isset($NM_val_form) && isset($NM_val_form['control_medio'])) { $this->control_medio = $NM_val_form['control_medio']; }
              elseif (isset($this->control_medio)) { $this->nm_limpa_alfa($this->control_medio); }
              if     (isset($NM_val_form) && isset($NM_val_form['control_persona'])) { $this->control_persona = $NM_val_form['control_persona']; }
              elseif (isset($this->control_persona)) { $this->nm_limpa_alfa($this->control_persona); }
              if     (isset($NM_val_form) && isset($NM_val_form['nivel_deficiencia'])) { $this->nivel_deficiencia = $NM_val_form['nivel_deficiencia']; }
              elseif (isset($this->nivel_deficiencia)) { $this->nm_limpa_alfa($this->nivel_deficiencia); }
              if     (isset($NM_val_form) && isset($NM_val_form['nivel_exposicion'])) { $this->nivel_exposicion = $NM_val_form['nivel_exposicion']; }
              elseif (isset($this->nivel_exposicion)) { $this->nm_limpa_alfa($this->nivel_exposicion); }
              if     (isset($NM_val_form) && isset($NM_val_form['nivel_probabilidad'])) { $this->nivel_probabilidad = $NM_val_form['nivel_probabilidad']; }
              elseif (isset($this->nivel_probabilidad)) { $this->nm_limpa_alfa($this->nivel_probabilidad); }
              if     (isset($NM_val_form) && isset($NM_val_form['nivel_consecuencia'])) { $this->nivel_consecuencia = $NM_val_form['nivel_consecuencia']; }
              elseif (isset($this->nivel_consecuencia)) { $this->nm_limpa_alfa($this->nivel_consecuencia); }
              if     (isset($NM_val_form) && isset($NM_val_form['nivel_riesgo'])) { $this->nivel_riesgo = $NM_val_form['nivel_riesgo']; }
              elseif (isset($this->nivel_riesgo)) { $this->nm_limpa_alfa($this->nivel_riesgo); }
              if     (isset($NM_val_form) && isset($NM_val_form['num_expuestos'])) { $this->num_expuestos = $NM_val_form['num_expuestos']; }
              elseif (isset($this->num_expuestos)) { $this->nm_limpa_alfa($this->num_expuestos); }
              if     (isset($NM_val_form) && isset($NM_val_form['peor_consec'])) { $this->peor_consec = $NM_val_form['peor_consec']; }
              elseif (isset($this->peor_consec)) { $this->nm_limpa_alfa($this->peor_consec); }
              if     (isset($NM_val_form) && isset($NM_val_form['existencia_legal'])) { $this->existencia_legal = $NM_val_form['existencia_legal']; }
              elseif (isset($this->existencia_legal)) { $this->nm_limpa_alfa($this->existencia_legal); }
              if     (isset($NM_val_form) && isset($NM_val_form['efectos'])) { $this->efectos = $NM_val_form['efectos']; }
              elseif (isset($this->efectos)) { $this->nm_limpa_alfa($this->efectos); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('proceso', 'area', 'idcargo', 'idfuncion', 'rutina', 'descripcion', 'tipo', 'clase', 'efectos', 'control_fuente', 'control_medio', 'control_persona', 'nivel_deficiencia', 'nivel_exposicion', 'nivel_probabilidad', 'probabilidad', 'nivel_consecuencia', 'nivel_riesgo', 'valoracion_riesgo', 'clasificacion_tarea', 'num_expuestos', 'peor_consec', 'existencia_legal', 'controles', 'detalle_control'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key'] as $sFKName => $sFKValue)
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
              $NM_cmp_auto = "idanalisis, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_identifica_analiza_peligro_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos) VALUES ($this->idcargo, $this->idfuncion, $this->tipo, $this->clase, '$this->descripcion', $this->rutina, '$this->controles', '$this->probabilidad', '$this->valoracion_riesgo', '$this->clasificacion_tarea', '$this->detalle_control', $this->proceso, $this->area, '$this->control_fuente', '$this->control_medio', '$this->control_persona', $this->nivel_deficiencia, $this->nivel_exposicion, $this->nivel_probabilidad, $this->nivel_consecuencia, $this->nivel_riesgo, $this->num_expuestos, '$this->peor_consec', $this->existencia_legal, '$this->efectos')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos) VALUES (" . $NM_seq_auto . "$this->idcargo, $this->idfuncion, $this->tipo, $this->clase, '$this->descripcion', $this->rutina, '$this->controles', '$this->probabilidad', '$this->valoracion_riesgo', '$this->clasificacion_tarea', '$this->detalle_control', $this->proceso, $this->area, '$this->control_fuente', '$this->control_medio', '$this->control_persona', $this->nivel_deficiencia, $this->nivel_exposicion, $this->nivel_probabilidad, $this->nivel_consecuencia, $this->nivel_riesgo, $this->num_expuestos, '$this->peor_consec', $this->existencia_legal, '$this->efectos')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos) VALUES (" . $NM_seq_auto . "$this->idcargo, $this->idfuncion, $this->tipo, $this->clase, '$this->descripcion', $this->rutina, '$this->controles', '$this->probabilidad', '$this->valoracion_riesgo', '$this->clasificacion_tarea', '$this->detalle_control', $this->proceso, $this->area, '$this->control_fuente', '$this->control_medio', '$this->control_persona', $this->nivel_deficiencia, $this->nivel_exposicion, $this->nivel_probabilidad, $this->nivel_consecuencia, $this->nivel_riesgo, $this->num_expuestos, '$this->peor_consec', $this->existencia_legal, '$this->efectos')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos) VALUES (" . $NM_seq_auto . "$this->idcargo, $this->idfuncion, $this->tipo, $this->clase, '$this->descripcion', $this->rutina, '$this->controles', '$this->probabilidad', '$this->valoracion_riesgo', '$this->clasificacion_tarea', '$this->detalle_control', $this->proceso, $this->area, '$this->control_fuente', '$this->control_medio', '$this->control_persona', $this->nivel_deficiencia, $this->nivel_exposicion, $this->nivel_probabilidad, $this->nivel_consecuencia, $this->nivel_riesgo, $this->num_expuestos, '$this->peor_consec', $this->existencia_legal, '$this->efectos')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos) VALUES (" . $NM_seq_auto . "$this->idcargo, $this->idfuncion, $this->tipo, $this->clase, '$this->descripcion', $this->rutina, '$this->controles', '$this->probabilidad', '$this->valoracion_riesgo', '$this->clasificacion_tarea', '$this->detalle_control', $this->proceso, $this->area, '$this->control_fuente', '$this->control_medio', '$this->control_persona', $this->nivel_deficiencia, $this->nivel_exposicion, $this->nivel_probabilidad, $this->nivel_consecuencia, $this->nivel_riesgo, $this->num_expuestos, '$this->peor_consec', $this->existencia_legal, '$this->efectos')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos) VALUES (" . $NM_seq_auto . "$this->idcargo, $this->idfuncion, $this->tipo, $this->clase, '$this->descripcion', $this->rutina, '$this->controles', '$this->probabilidad', '$this->valoracion_riesgo', '$this->clasificacion_tarea', '$this->detalle_control', $this->proceso, $this->area, '$this->control_fuente', '$this->control_medio', '$this->control_persona', $this->nivel_deficiencia, $this->nivel_exposicion, $this->nivel_probabilidad, $this->nivel_consecuencia, $this->nivel_riesgo, $this->num_expuestos, '$this->peor_consec', $this->existencia_legal, '$this->efectos')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos) VALUES (" . $NM_seq_auto . "$this->idcargo, $this->idfuncion, $this->tipo, $this->clase, '$this->descripcion', $this->rutina, '$this->controles', '$this->probabilidad', '$this->valoracion_riesgo', '$this->clasificacion_tarea', '$this->detalle_control', $this->proceso, $this->area, '$this->control_fuente', '$this->control_medio', '$this->control_persona', $this->nivel_deficiencia, $this->nivel_exposicion, $this->nivel_probabilidad, $this->nivel_consecuencia, $this->nivel_riesgo, $this->num_expuestos, '$this->peor_consec', $this->existencia_legal, '$this->efectos')"; 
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
                              form_identifica_analiza_peligro_mob_pack_ajax_response();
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
                          form_identifica_analiza_peligro_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->idanalisis =  $rsy->fields[0];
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
                  $this->idanalisis = $rsy->fields[0];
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
                  $this->idanalisis = $rsy->fields[0];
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
                  $this->idanalisis = $rsy->fields[0];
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
                  $this->idanalisis = $rsy->fields[0];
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
                  $this->idanalisis = $rsy->fields[0];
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
                  $this->idanalisis = $rsy->fields[0];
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
                  $this->idanalisis = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->sc_insert_on = true; 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['return_edit'] = "new";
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
          $this->idanalisis = substr($this->Db->qstr($this->idanalisis), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where idanalisis = $this->idanalisis "); 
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
                          form_identifica_analiza_peligro_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']);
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
        $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcargo = $this->idcargo;
    $original_idfuncion = $this->idfuncion;
}
                  
      $nm_select = "SELECT descripcion FROM identifica_analiza_peligro WHERE idfuncion=$this->idfuncion  and idcargo=$this->idcargo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_riesgo = array();
     if ($this->idfuncion != "" && $this->idcargo != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_riesgo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_riesgo = false;
          $this->ds_riesgo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$array_riesgo = array();
for($i=0; $i < count($this->ds_riesgo ); $i++){
	$array_riesgo[$i] = $this->ds_riesgo[$i][0];
}
if(!empty($array_riesgo)){
	if(count($array_riesgo) > 1){
		$str_riesgo = implode(";",$array_riesgo);
	}else{
		$str_riesgo = $array_riesgo[0];
	}
	$sql_upd = "UPDATE detalle_cargo_func SET riesgo='".$str_riesgo."' WHERE id_cargo=$this->idcargo  and iddetalle = $this->idfuncion ";
	
     $nm_select = $sql_upd; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_identifica_analiza_peligro_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcargo != $this->idcargo || (isset($bFlagRead_idcargo) && $bFlagRead_idcargo)))
    {
        $this->ajax_return_values_idcargo(true);
    }
    if (($original_idfuncion != $this->idfuncion || (isset($bFlagRead_idfuncion) && $bFlagRead_idfuncion)))
    {
        $this->ajax_return_values_idfuncion(true);
    }
}
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_idcargo = $this->idcargo;
    $original_idfuncion = $this->idfuncion;
}
                  
      $nm_select = "SELECT descripcion FROM identifica_analiza_peligro WHERE idfuncion=$this->idfuncion  and idcargo=$this->idcargo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_riesgo = array();
     if ($this->idfuncion != "" && $this->idcargo != "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                      $this->ds_riesgo[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_riesgo = false;
          $this->ds_riesgo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$array_riesgo = array();
for($i=0; $i < count($this->ds_riesgo ); $i++){
	$array_riesgo[$i] = $this->ds_riesgo[$i][0];
}
if(!empty($array_riesgo)){
	if(count($array_riesgo) > 1){
		$str_riesgo = implode(";",$array_riesgo);
	}else{
		$str_riesgo = $array_riesgo[0];
	}
	$sql_upd = "UPDATE detalle_cargo_func SET riesgo='".$str_riesgo."' WHERE id_cargo=$this->idcargo  and iddetalle = $this->idfuncion ";
	
     $nm_select = $sql_upd; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                form_identifica_analiza_peligro_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_idcargo != $this->idcargo || (isset($bFlagRead_idcargo) && $bFlagRead_idcargo)))
    {
        $this->ajax_return_values_idcargo(true);
    }
    if (($original_idfuncion != $this->idfuncion || (isset($bFlagRead_idfuncion) && $bFlagRead_idfuncion)))
    {
        $this->ajax_return_values_idfuncion(true);
    }
}
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off'; 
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['parms'] = "idanalisis?#?$this->idanalisis?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->idanalisis = substr($this->Db->qstr($this->idanalisis), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->idanalisis)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->idanalisis) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_identifica_analiza_peligro_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total'] = $qt_geral_reg_form_identifica_analiza_peligro_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->idanalisis))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "idanalisis < $this->idanalisis "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "idanalisis < $this->idanalisis "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "idanalisis < $this->idanalisis "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "idanalisis < $this->idanalisis "; 
              }
              else  
              {
                  $Key_Where = "idanalisis < $this->idanalisis "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_identifica_analiza_peligro_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] > $qt_geral_reg_form_identifica_analiza_peligro_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] = $qt_geral_reg_form_identifica_analiza_peligro_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] = $qt_geral_reg_form_identifica_analiza_peligro_mob; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total'] + 1; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT idanalisis, idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT idanalisis, idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT idanalisis, idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT idanalisis, idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT idanalisis, idcargo, idfuncion, tipo, clase, descripcion, rutina, controles, probabilidad, valoracion_riesgo, clasificacion_tarea, detalle_control, proceso, area, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, nivel_consecuencia, nivel_riesgo, num_expuestos, peor_consec, existencia_legal, efectos from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "idanalisis = $this->idanalisis"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "idanalisis = $this->idanalisis"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "idanalisis = $this->idanalisis"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "idanalisis = $this->idanalisis"; 
              }  
              else  
              {
                  $aWhere[] = "idanalisis = $this->idanalisis"; 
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
          $sc_order_by = "idanalisis";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter'] = true;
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
              $this->idanalisis = $rs->fields[0] ; 
              $this->nmgp_dados_select['idanalisis'] = $this->idanalisis;
              $this->idcargo = $rs->fields[1] ; 
              $this->nmgp_dados_select['idcargo'] = $this->idcargo;
              $this->idfuncion = $rs->fields[2] ; 
              $this->nmgp_dados_select['idfuncion'] = $this->idfuncion;
              $this->tipo = $rs->fields[3] ; 
              $this->nmgp_dados_select['tipo'] = $this->tipo;
              $this->clase = $rs->fields[4] ; 
              $this->nmgp_dados_select['clase'] = $this->clase;
              $this->descripcion = $rs->fields[5] ; 
              $this->nmgp_dados_select['descripcion'] = $this->descripcion;
              $this->rutina = $rs->fields[6] ; 
              $this->nmgp_dados_select['rutina'] = $this->rutina;
              $this->controles = $rs->fields[7] ; 
              $this->nmgp_dados_select['controles'] = $this->controles;
              $this->probabilidad = $rs->fields[8] ; 
              $this->nmgp_dados_select['probabilidad'] = $this->probabilidad;
              $this->valoracion_riesgo = $rs->fields[9] ; 
              $this->nmgp_dados_select['valoracion_riesgo'] = $this->valoracion_riesgo;
              $this->clasificacion_tarea = $rs->fields[10] ; 
              $this->nmgp_dados_select['clasificacion_tarea'] = $this->clasificacion_tarea;
              $this->detalle_control = $rs->fields[11] ; 
              $this->nmgp_dados_select['detalle_control'] = $this->detalle_control;
              $this->proceso = $rs->fields[12] ; 
              $this->nmgp_dados_select['proceso'] = $this->proceso;
              $this->area = $rs->fields[13] ; 
              $this->nmgp_dados_select['area'] = $this->area;
              $this->control_fuente = $rs->fields[14] ; 
              $this->nmgp_dados_select['control_fuente'] = $this->control_fuente;
              $this->control_medio = $rs->fields[15] ; 
              $this->nmgp_dados_select['control_medio'] = $this->control_medio;
              $this->control_persona = $rs->fields[16] ; 
              $this->nmgp_dados_select['control_persona'] = $this->control_persona;
              $this->nivel_deficiencia = $rs->fields[17] ; 
              $this->nmgp_dados_select['nivel_deficiencia'] = $this->nivel_deficiencia;
              $this->nivel_exposicion = $rs->fields[18] ; 
              $this->nmgp_dados_select['nivel_exposicion'] = $this->nivel_exposicion;
              $this->nivel_probabilidad = $rs->fields[19] ; 
              $this->nmgp_dados_select['nivel_probabilidad'] = $this->nivel_probabilidad;
              $this->nivel_consecuencia = $rs->fields[20] ; 
              $this->nmgp_dados_select['nivel_consecuencia'] = $this->nivel_consecuencia;
              $this->nivel_riesgo = $rs->fields[21] ; 
              $this->nmgp_dados_select['nivel_riesgo'] = $this->nivel_riesgo;
              $this->num_expuestos = $rs->fields[22] ; 
              $this->nmgp_dados_select['num_expuestos'] = $this->num_expuestos;
              $this->peor_consec = $rs->fields[23] ; 
              $this->nmgp_dados_select['peor_consec'] = $this->peor_consec;
              $this->existencia_legal = $rs->fields[24] ; 
              $this->nmgp_dados_select['existencia_legal'] = $this->existencia_legal;
              $this->efectos = $rs->fields[25] ; 
              $this->nmgp_dados_select['efectos'] = $this->efectos;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->idanalisis = (string)$this->idanalisis; 
              $this->idcargo = (string)$this->idcargo; 
              $this->idfuncion = (string)$this->idfuncion; 
              $this->tipo = (string)$this->tipo; 
              $this->clase = (string)$this->clase; 
              $this->rutina = (string)$this->rutina; 
              $this->proceso = (string)$this->proceso; 
              $this->area = (string)$this->area; 
              $this->nivel_deficiencia = (string)$this->nivel_deficiencia; 
              $this->nivel_exposicion = (string)$this->nivel_exposicion; 
              $this->nivel_probabilidad = (string)$this->nivel_probabilidad; 
              $this->nivel_consecuencia = (string)$this->nivel_consecuencia; 
              $this->nivel_riesgo = (string)$this->nivel_riesgo; 
              $this->num_expuestos = (string)$this->num_expuestos; 
              $this->existencia_legal = (string)$this->existencia_legal; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['parms'] = "idanalisis?#?$this->idanalisis?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['reg_start'] < $qt_geral_reg_form_identifica_analiza_peligro_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opcao']   = '';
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
              $this->idanalisis = "";  
              $this->nmgp_dados_form["idanalisis"] = $this->idanalisis;
              $this->idcargo = "";  
              $this->nmgp_dados_form["idcargo"] = $this->idcargo;
              $this->idfuncion = "";  
              $this->nmgp_dados_form["idfuncion"] = $this->idfuncion;
              $this->tipo = "";  
              $this->nmgp_dados_form["tipo"] = $this->tipo;
              $this->clase = "";  
              $this->nmgp_dados_form["clase"] = $this->clase;
              $this->descripcion = "";  
              $this->nmgp_dados_form["descripcion"] = $this->descripcion;
              $this->rutina = "";  
              $this->nmgp_dados_form["rutina"] = $this->rutina;
              $this->controles = "";  
              $this->nmgp_dados_form["controles"] = $this->controles;
              $this->probabilidad = "";  
              $this->nmgp_dados_form["probabilidad"] = $this->probabilidad;
              $this->valoracion_riesgo = "";  
              $this->nmgp_dados_form["valoracion_riesgo"] = $this->valoracion_riesgo;
              $this->clasificacion_tarea = "";  
              $this->nmgp_dados_form["clasificacion_tarea"] = $this->clasificacion_tarea;
              $this->detalle_control = "";  
              $this->nmgp_dados_form["detalle_control"] = $this->detalle_control;
              $this->proceso = "";  
              $this->nmgp_dados_form["proceso"] = $this->proceso;
              $this->area = "";  
              $this->nmgp_dados_form["area"] = $this->area;
              $this->control_fuente = "";  
              $this->nmgp_dados_form["control_fuente"] = $this->control_fuente;
              $this->control_medio = "";  
              $this->nmgp_dados_form["control_medio"] = $this->control_medio;
              $this->control_persona = "";  
              $this->nmgp_dados_form["control_persona"] = $this->control_persona;
              $this->nivel_deficiencia = "";  
              $this->nmgp_dados_form["nivel_deficiencia"] = $this->nivel_deficiencia;
              $this->nivel_exposicion = "";  
              $this->nmgp_dados_form["nivel_exposicion"] = $this->nivel_exposicion;
              $this->nivel_probabilidad = "";  
              $this->nmgp_dados_form["nivel_probabilidad"] = $this->nivel_probabilidad;
              $this->nivel_consecuencia = "";  
              $this->nmgp_dados_form["nivel_consecuencia"] = $this->nivel_consecuencia;
              $this->nivel_riesgo = "";  
              $this->nmgp_dados_form["nivel_riesgo"] = $this->nivel_riesgo;
              $this->num_expuestos = "";  
              $this->nmgp_dados_form["num_expuestos"] = $this->num_expuestos;
              $this->peor_consec = "";  
              $this->nmgp_dados_form["peor_consec"] = $this->peor_consec;
              $this->existencia_legal = "";  
              $this->nmgp_dados_form["existencia_legal"] = $this->existencia_legal;
              $this->efectos = "";  
              $this->nmgp_dados_form["efectos"] = $this->efectos;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
              if ($this->nmgp_clone != "S")
              {
              }
              if ($this->nmgp_clone == "S" && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select']))
              {
                  $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select'];
                  $this->idcargo = $this->nmgp_dados_select['idcargo'];  
                  $this->idfuncion = $this->nmgp_dados_select['idfuncion'];  
                  $this->tipo = $this->nmgp_dados_select['tipo'];  
                  $this->clase = $this->nmgp_dados_select['clase'];  
                  $this->descripcion = $this->nmgp_dados_select['descripcion'];  
                  $this->rutina = $this->nmgp_dados_select['rutina'];  
                  $this->controles = $this->nmgp_dados_select['controles'];  
                  $this->probabilidad = $this->nmgp_dados_select['probabilidad'];  
                  $this->valoracion_riesgo = $this->nmgp_dados_select['valoracion_riesgo'];  
                  $this->clasificacion_tarea = $this->nmgp_dados_select['clasificacion_tarea'];  
                  $this->detalle_control = $this->nmgp_dados_select['detalle_control'];  
                  $this->proceso = $this->nmgp_dados_select['proceso'];  
                  $this->area = $this->nmgp_dados_select['area'];  
                  $this->control_fuente = $this->nmgp_dados_select['control_fuente'];  
                  $this->control_medio = $this->nmgp_dados_select['control_medio'];  
                  $this->control_persona = $this->nmgp_dados_select['control_persona'];  
                  $this->nivel_deficiencia = $this->nmgp_dados_select['nivel_deficiencia'];  
                  $this->nivel_exposicion = $this->nmgp_dados_select['nivel_exposicion'];  
                  $this->nivel_probabilidad = $this->nmgp_dados_select['nivel_probabilidad'];  
                  $this->nivel_consecuencia = $this->nmgp_dados_select['nivel_consecuencia'];  
                  $this->nivel_riesgo = $this->nmgp_dados_select['nivel_riesgo'];  
                  $this->num_expuestos = $this->nmgp_dados_select['num_expuestos'];  
                  $this->peor_consec = $this->nmgp_dados_select['peor_consec'];  
                  $this->existencia_legal = $this->nmgp_dados_select['existencia_legal'];  
                  $this->efectos = $this->nmgp_dados_select['efectos'];  
              }
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['foreign_key'] as $sFKName => $sFKValue)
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis < $this->idanalisis" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->idanalisis = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " where idanalisis > $this->idanalisis" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->idanalisis = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->idanalisis = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(idanalisis) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->idanalisis = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['idanalisis'] =  $this->idanalisis;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dados_select'];
           $this->SC_log_arr['fields']['idcargo']['0'] =  $nmgp_dados_select['idcargo'];
           $this->SC_log_arr['fields']['idfuncion']['0'] =  $nmgp_dados_select['idfuncion'];
           $this->SC_log_arr['fields']['tipo']['0'] =  $nmgp_dados_select['tipo'];
           $this->SC_log_arr['fields']['clase']['0'] =  $nmgp_dados_select['clase'];
           $this->SC_log_arr['fields']['descripcion']['0'] =  $nmgp_dados_select['descripcion'];
           $this->SC_log_arr['fields']['rutina']['0'] =  $nmgp_dados_select['rutina'];
           $this->SC_log_arr['fields']['controles']['0'] =  $nmgp_dados_select['controles'];
           $this->SC_log_arr['fields']['probabilidad']['0'] =  $nmgp_dados_select['probabilidad'];
           $this->SC_log_arr['fields']['valoracion_riesgo']['0'] =  $nmgp_dados_select['valoracion_riesgo'];
           $this->SC_log_arr['fields']['clasificacion_tarea']['0'] =  $nmgp_dados_select['clasificacion_tarea'];
           $this->SC_log_arr['fields']['detalle_control']['0'] =  $nmgp_dados_select['detalle_control'];
           $this->SC_log_arr['fields']['proceso']['0'] =  $nmgp_dados_select['proceso'];
           $this->SC_log_arr['fields']['area']['0'] =  $nmgp_dados_select['area'];
           $this->SC_log_arr['fields']['control_fuente']['0'] =  $nmgp_dados_select['control_fuente'];
           $this->SC_log_arr['fields']['control_medio']['0'] =  $nmgp_dados_select['control_medio'];
           $this->SC_log_arr['fields']['control_persona']['0'] =  $nmgp_dados_select['control_persona'];
           $this->SC_log_arr['fields']['nivel_deficiencia']['0'] =  $nmgp_dados_select['nivel_deficiencia'];
           $this->SC_log_arr['fields']['nivel_exposicion']['0'] =  $nmgp_dados_select['nivel_exposicion'];
           $this->SC_log_arr['fields']['nivel_probabilidad']['0'] =  $nmgp_dados_select['nivel_probabilidad'];
           $this->SC_log_arr['fields']['nivel_consecuencia']['0'] =  $nmgp_dados_select['nivel_consecuencia'];
           $this->SC_log_arr['fields']['nivel_riesgo']['0'] =  $nmgp_dados_select['nivel_riesgo'];
           $this->SC_log_arr['fields']['num_expuestos']['0'] =  $nmgp_dados_select['num_expuestos'];
           $this->SC_log_arr['fields']['peor_consec']['0'] =  $nmgp_dados_select['peor_consec'];
           $this->SC_log_arr['fields']['existencia_legal']['0'] =  $nmgp_dados_select['existencia_legal'];
           $this->SC_log_arr['fields']['efectos']['0'] =  $nmgp_dados_select['efectos'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['idcargo']['1'] =  $this->idcargo;
       $this->SC_log_arr['fields']['idfuncion']['1'] =  $this->idfuncion;
       $this->SC_log_arr['fields']['tipo']['1'] =  $this->tipo;
       $this->SC_log_arr['fields']['clase']['1'] =  $this->clase;
       $this->SC_log_arr['fields']['descripcion']['1'] =  $this->descripcion;
       $this->SC_log_arr['fields']['rutina']['1'] =  $this->rutina;
       $this->SC_log_arr['fields']['controles']['1'] =  $this->controles;
       $this->SC_log_arr['fields']['probabilidad']['1'] =  $this->probabilidad;
       $this->SC_log_arr['fields']['valoracion_riesgo']['1'] =  $this->valoracion_riesgo;
       $this->SC_log_arr['fields']['clasificacion_tarea']['1'] =  $this->clasificacion_tarea;
       $this->SC_log_arr['fields']['detalle_control']['1'] =  $this->detalle_control;
       $this->SC_log_arr['fields']['proceso']['1'] =  $this->proceso;
       $this->SC_log_arr['fields']['area']['1'] =  $this->area;
       $this->SC_log_arr['fields']['control_fuente']['1'] =  $this->control_fuente;
       $this->SC_log_arr['fields']['control_medio']['1'] =  $this->control_medio;
       $this->SC_log_arr['fields']['control_persona']['1'] =  $this->control_persona;
       $this->SC_log_arr['fields']['nivel_deficiencia']['1'] =  $this->nivel_deficiencia;
       $this->SC_log_arr['fields']['nivel_exposicion']['1'] =  $this->nivel_exposicion;
       $this->SC_log_arr['fields']['nivel_probabilidad']['1'] =  $this->nivel_probabilidad;
       $this->SC_log_arr['fields']['nivel_consecuencia']['1'] =  $this->nivel_consecuencia;
       $this->SC_log_arr['fields']['nivel_riesgo']['1'] =  $this->nivel_riesgo;
       $this->SC_log_arr['fields']['num_expuestos']['1'] =  $this->num_expuestos;
       $this->SC_log_arr['fields']['peor_consec']['1'] =  $this->peor_consec;
       $this->SC_log_arr['fields']['existencia_legal']['1'] =  $this->existencia_legal;
       $this->SC_log_arr['fields']['efectos']['1'] =  $this->efectos;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function calculo_consecuencia()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 
$this->nivel_riesgo =$this->nivel_probabilidad *$this->nivel_consecuencia ;

$resultado=$this->nivel_riesgo ;



if($resultado==20)
	{
		$this->valoracion_riesgo = "IV";
	    $this->clasificacion_tarea ="ACEPTABLE";
	}


if($resultado>=40 and $resultado<=120)
	{
		$this->valoracion_riesgo = "III";
	    $this->clasificacion_tarea ="ACEPTABLE";
	}



if($resultado>=150 and $resultado<=500)
	{
		 $this->valoracion_riesgo = "II";
	   $this->clasificacion_tarea ="NO ACEPTABLE O ACEPTABLE CON CONTROL ESPECIFICO";
	}


if($resultado>=600 and $resultado<=4000)
	{
 		$this->valoracion_riesgo = "I";
	   	$this->clasificacion_tarea ="NO ACEPTABLE";
	}





$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
}
function calculo_probabilidad()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 
$this->nivel_probabilidad =$this->nivel_deficiencia *$this->nivel_exposicion ;

$resultado=$this->nivel_probabilidad ;


switch ($resultado) {
	case 0:
        $this->probabilidad = "BAJO";
        break;
    case 2:
        $this->probabilidad = "BAJO";
        break;
    case 4:
        $this->probabilidad ="BAJO";
        break;
    case 6:
        $this->probabilidad ="MEDIO";
        break;
	 case 8:
        $this->probabilidad ="MEDIO";
        break;
	case 10:
        $this->probabilidad ="ALTO";
        break;
    case 12:
        $this->probabilidad ="ALTO";
        break;
    case 18:
        $this->probabilidad ="ALTO";
        break;
	 case 20:
        $this->probabilidad ="ALTO";
        break;
	case 24:
        $this->probabilidad ="MUY ALTO";
        break;
    case 30:
        $this->probabilidad ="MUY ALTO";
        break;
	 case 40:
        $this->probabilidad ="MUY ALTO";
        break;
}


$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
}
function clase_onChange()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 
$original_clase = $this->clase;
$original_efectos = $this->efectos;

$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro']='off';

 
      $nm_select = "select consecuencia from peligros_clase where id_peligro=$this->clase "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->clase != "")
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
		  
$this->efectos =$this->ds[0][0];  
		  

$modificado_clase = $this->clase;
$modificado_efectos = $this->efectos;
$this->nm_formatar_campos('clase', 'efectos');
if ($original_clase !== $modificado_clase || isset($this->nmgp_cmp_readonly['clase']) || (isset($bFlagRead_clase) && $bFlagRead_clase))
{
    $this->ajax_return_values_clase(true);
}
if ($original_efectos !== $modificado_efectos || isset($this->nmgp_cmp_readonly['efectos']) || (isset($bFlagRead_efectos) && $bFlagRead_efectos))
{
    $this->ajax_return_values_efectos(true);
}
form_identifica_analiza_peligro_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
}
function consecuencia_onChange()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 



$this->nm_formatar_campos();
form_identifica_analiza_peligro_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
}
function idcargo_onChange()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 
$original_idcargo = $this->idcargo;
$original_num_expuestos = $this->num_expuestos;

 
      $nm_select = "SELECT COUNT(Cargo) FROM empleados WHERE Cargo = $this->idcargo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->idcargo != "")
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

$this->num_expuestos =$this->ds[0][0];


$modificado_idcargo = $this->idcargo;
$modificado_num_expuestos = $this->num_expuestos;
$this->nm_formatar_campos('idcargo', 'num_expuestos');
if ($original_idcargo !== $modificado_idcargo || isset($this->nmgp_cmp_readonly['idcargo']) || (isset($bFlagRead_idcargo) && $bFlagRead_idcargo))
{
    $this->ajax_return_values_idcargo(true);
}
if ($original_num_expuestos !== $modificado_num_expuestos || isset($this->nmgp_cmp_readonly['num_expuestos']) || (isset($bFlagRead_num_expuestos) && $bFlagRead_num_expuestos))
{
    $this->ajax_return_values_num_expuestos(true);
}
form_identifica_analiza_peligro_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
}
function nivel_consecuencia_onChange()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 
$original_nivel_riesgo = $this->nivel_riesgo;
$original_nivel_probabilidad = $this->nivel_probabilidad;
$original_nivel_consecuencia = $this->nivel_consecuencia;
$original_valoracion_riesgo = $this->valoracion_riesgo;
$original_clasificacion_tarea = $this->clasificacion_tarea;
$this->calculo_consecuencia();

$modificado_nivel_riesgo = $this->nivel_riesgo;
$modificado_nivel_probabilidad = $this->nivel_probabilidad;
$modificado_nivel_consecuencia = $this->nivel_consecuencia;
$modificado_valoracion_riesgo = $this->valoracion_riesgo;
$modificado_clasificacion_tarea = $this->clasificacion_tarea;
$this->nm_formatar_campos('nivel_riesgo', 'nivel_probabilidad', 'nivel_consecuencia', 'valoracion_riesgo', 'clasificacion_tarea');
if ($original_nivel_riesgo !== $modificado_nivel_riesgo || isset($this->nmgp_cmp_readonly['nivel_riesgo']) || (isset($bFlagRead_nivel_riesgo) && $bFlagRead_nivel_riesgo))
{
    $this->ajax_return_values_nivel_riesgo(true);
}
if ($original_nivel_probabilidad !== $modificado_nivel_probabilidad || isset($this->nmgp_cmp_readonly['nivel_probabilidad']) || (isset($bFlagRead_nivel_probabilidad) && $bFlagRead_nivel_probabilidad))
{
    $this->ajax_return_values_nivel_probabilidad(true);
}
if ($original_nivel_consecuencia !== $modificado_nivel_consecuencia || isset($this->nmgp_cmp_readonly['nivel_consecuencia']) || (isset($bFlagRead_nivel_consecuencia) && $bFlagRead_nivel_consecuencia))
{
    $this->ajax_return_values_nivel_consecuencia(true);
}
if ($original_valoracion_riesgo !== $modificado_valoracion_riesgo || isset($this->nmgp_cmp_readonly['valoracion_riesgo']) || (isset($bFlagRead_valoracion_riesgo) && $bFlagRead_valoracion_riesgo))
{
    $this->ajax_return_values_valoracion_riesgo(true);
}
if ($original_clasificacion_tarea !== $modificado_clasificacion_tarea || isset($this->nmgp_cmp_readonly['clasificacion_tarea']) || (isset($bFlagRead_clasificacion_tarea) && $bFlagRead_clasificacion_tarea))
{
    $this->ajax_return_values_clasificacion_tarea(true);
}
form_identifica_analiza_peligro_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
}
function nivel_deficiencia_onChange()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 
$original_nivel_riesgo = $this->nivel_riesgo;
$original_nivel_probabilidad = $this->nivel_probabilidad;
$original_nivel_consecuencia = $this->nivel_consecuencia;
$original_valoracion_riesgo = $this->valoracion_riesgo;
$original_clasificacion_tarea = $this->clasificacion_tarea;
$original_nivel_deficiencia = $this->nivel_deficiencia;
$original_nivel_exposicion = $this->nivel_exposicion;
$original_probabilidad = $this->probabilidad;
$this->calculo_probabilidad();$this->calculo_consecuencia();



$modificado_nivel_riesgo = $this->nivel_riesgo;
$modificado_nivel_probabilidad = $this->nivel_probabilidad;
$modificado_nivel_consecuencia = $this->nivel_consecuencia;
$modificado_valoracion_riesgo = $this->valoracion_riesgo;
$modificado_clasificacion_tarea = $this->clasificacion_tarea;
$modificado_nivel_deficiencia = $this->nivel_deficiencia;
$modificado_nivel_exposicion = $this->nivel_exposicion;
$modificado_probabilidad = $this->probabilidad;
$this->nm_formatar_campos('nivel_riesgo', 'nivel_probabilidad', 'nivel_consecuencia', 'valoracion_riesgo', 'clasificacion_tarea', 'nivel_deficiencia', 'nivel_exposicion', 'probabilidad');
if ($original_nivel_riesgo !== $modificado_nivel_riesgo || isset($this->nmgp_cmp_readonly['nivel_riesgo']) || (isset($bFlagRead_nivel_riesgo) && $bFlagRead_nivel_riesgo))
{
    $this->ajax_return_values_nivel_riesgo(true);
}
if ($original_nivel_probabilidad !== $modificado_nivel_probabilidad || isset($this->nmgp_cmp_readonly['nivel_probabilidad']) || (isset($bFlagRead_nivel_probabilidad) && $bFlagRead_nivel_probabilidad))
{
    $this->ajax_return_values_nivel_probabilidad(true);
}
if ($original_nivel_consecuencia !== $modificado_nivel_consecuencia || isset($this->nmgp_cmp_readonly['nivel_consecuencia']) || (isset($bFlagRead_nivel_consecuencia) && $bFlagRead_nivel_consecuencia))
{
    $this->ajax_return_values_nivel_consecuencia(true);
}
if ($original_valoracion_riesgo !== $modificado_valoracion_riesgo || isset($this->nmgp_cmp_readonly['valoracion_riesgo']) || (isset($bFlagRead_valoracion_riesgo) && $bFlagRead_valoracion_riesgo))
{
    $this->ajax_return_values_valoracion_riesgo(true);
}
if ($original_clasificacion_tarea !== $modificado_clasificacion_tarea || isset($this->nmgp_cmp_readonly['clasificacion_tarea']) || (isset($bFlagRead_clasificacion_tarea) && $bFlagRead_clasificacion_tarea))
{
    $this->ajax_return_values_clasificacion_tarea(true);
}
if ($original_nivel_deficiencia !== $modificado_nivel_deficiencia || isset($this->nmgp_cmp_readonly['nivel_deficiencia']) || (isset($bFlagRead_nivel_deficiencia) && $bFlagRead_nivel_deficiencia))
{
    $this->ajax_return_values_nivel_deficiencia(true);
}
if ($original_nivel_exposicion !== $modificado_nivel_exposicion || isset($this->nmgp_cmp_readonly['nivel_exposicion']) || (isset($bFlagRead_nivel_exposicion) && $bFlagRead_nivel_exposicion))
{
    $this->ajax_return_values_nivel_exposicion(true);
}
if ($original_probabilidad !== $modificado_probabilidad || isset($this->nmgp_cmp_readonly['probabilidad']) || (isset($bFlagRead_probabilidad) && $bFlagRead_probabilidad))
{
    $this->ajax_return_values_probabilidad(true);
}
form_identifica_analiza_peligro_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
}
function nivel_exposicion_onChange()
{
$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'on';
                 
$original_nivel_riesgo = $this->nivel_riesgo;
$original_nivel_probabilidad = $this->nivel_probabilidad;
$original_nivel_consecuencia = $this->nivel_consecuencia;
$original_valoracion_riesgo = $this->valoracion_riesgo;
$original_clasificacion_tarea = $this->clasificacion_tarea;
$original_nivel_deficiencia = $this->nivel_deficiencia;
$original_nivel_exposicion = $this->nivel_exposicion;
$original_probabilidad = $this->probabilidad;
$this->calculo_probabilidad();$this->calculo_consecuencia();

$modificado_nivel_riesgo = $this->nivel_riesgo;
$modificado_nivel_probabilidad = $this->nivel_probabilidad;
$modificado_nivel_consecuencia = $this->nivel_consecuencia;
$modificado_valoracion_riesgo = $this->valoracion_riesgo;
$modificado_clasificacion_tarea = $this->clasificacion_tarea;
$modificado_nivel_deficiencia = $this->nivel_deficiencia;
$modificado_nivel_exposicion = $this->nivel_exposicion;
$modificado_probabilidad = $this->probabilidad;
$this->nm_formatar_campos('nivel_riesgo', 'nivel_probabilidad', 'nivel_consecuencia', 'valoracion_riesgo', 'clasificacion_tarea', 'nivel_deficiencia', 'nivel_exposicion', 'probabilidad');
if ($original_nivel_riesgo !== $modificado_nivel_riesgo || isset($this->nmgp_cmp_readonly['nivel_riesgo']) || (isset($bFlagRead_nivel_riesgo) && $bFlagRead_nivel_riesgo))
{
    $this->ajax_return_values_nivel_riesgo(true);
}
if ($original_nivel_probabilidad !== $modificado_nivel_probabilidad || isset($this->nmgp_cmp_readonly['nivel_probabilidad']) || (isset($bFlagRead_nivel_probabilidad) && $bFlagRead_nivel_probabilidad))
{
    $this->ajax_return_values_nivel_probabilidad(true);
}
if ($original_nivel_consecuencia !== $modificado_nivel_consecuencia || isset($this->nmgp_cmp_readonly['nivel_consecuencia']) || (isset($bFlagRead_nivel_consecuencia) && $bFlagRead_nivel_consecuencia))
{
    $this->ajax_return_values_nivel_consecuencia(true);
}
if ($original_valoracion_riesgo !== $modificado_valoracion_riesgo || isset($this->nmgp_cmp_readonly['valoracion_riesgo']) || (isset($bFlagRead_valoracion_riesgo) && $bFlagRead_valoracion_riesgo))
{
    $this->ajax_return_values_valoracion_riesgo(true);
}
if ($original_clasificacion_tarea !== $modificado_clasificacion_tarea || isset($this->nmgp_cmp_readonly['clasificacion_tarea']) || (isset($bFlagRead_clasificacion_tarea) && $bFlagRead_clasificacion_tarea))
{
    $this->ajax_return_values_clasificacion_tarea(true);
}
if ($original_nivel_deficiencia !== $modificado_nivel_deficiencia || isset($this->nmgp_cmp_readonly['nivel_deficiencia']) || (isset($bFlagRead_nivel_deficiencia) && $bFlagRead_nivel_deficiencia))
{
    $this->ajax_return_values_nivel_deficiencia(true);
}
if ($original_nivel_exposicion !== $modificado_nivel_exposicion || isset($this->nmgp_cmp_readonly['nivel_exposicion']) || (isset($bFlagRead_nivel_exposicion) && $bFlagRead_nivel_exposicion))
{
    $this->ajax_return_values_nivel_exposicion(true);
}
if ($original_probabilidad !== $modificado_probabilidad || isset($this->nmgp_cmp_readonly['probabilidad']) || (isset($bFlagRead_probabilidad) && $bFlagRead_probabilidad))
{
    $this->ajax_return_values_probabilidad(true);
}
form_identifica_analiza_peligro_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['form_identifica_analiza_peligro_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_identifica_analiza_peligro_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
    include_once("form_identifica_analiza_peligro_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['csrf_token'];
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

   function Form_lookup_proceso()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM procesos  ORDER BY nombre";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_proceso'][] = $rs->fields[0];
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
   function Form_lookup_area()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM area_lugar_empresa  ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_area'][] = $rs->fields[0];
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
   function Form_lookup_idcargo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idcargo'][] = $rs->fields[0];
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
   function Form_lookup_idfuncion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array(); 
}
if ($this->idcargo != "")
{ 
   $this->nm_clear_val("idcargo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $nm_comando = "SELECT iddetalle, (SELECT descripcion FROM funciones where id_funciones = id_funcion) FROM detalle_cargo_func  where id_cargo=$this->idcargo ORDER BY texto_funcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_idfuncion'][] = $rs->fields[0];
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
   function Form_lookup_rutina()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "RUTINARIA?#?1?#?N?@?";
       $nmgp_def_dados .= "NO RUTINARIA?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_descripcion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre_riesgo  FROM peligro_riesgos  ORDER BY nombre_riesgo";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_descripcion'][] = $rs->fields[0];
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
   function Form_lookup_tipo()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_tipopeli, tipopeligro  FROM peligros_tipo  ORDER BY tipopeligro";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_tipo'][] = $rs->fields[0];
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
   function Form_lookup_clase()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array(); 
}
if ($this->tipo != "")
{ 
   $this->nm_clear_val("tipo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $nm_comando = "SELECT id_peligro, descripcion  FROM peligros_clase  where id_tipopeligro=$this->tipo ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_clase'][] = $rs->fields[0];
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
   function Form_lookup_nivel_deficiencia()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "2?#?2?#?N?@?";
       $nmgp_def_dados .= "6?#?6?#?N?@?";
       $nmgp_def_dados .= "10?#?10?#?N?@?";
       $nmgp_def_dados .= "No se asigna valor?#?0?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_nivel_exposicion()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "1?#?1?#?N?@?";
       $nmgp_def_dados .= "2?#?2?#?N?@?";
       $nmgp_def_dados .= "3?#?3?#?N?@?";
       $nmgp_def_dados .= "4?#?4?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_nivel_consecuencia()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "10?#?10?#?N?@?";
       $nmgp_def_dados .= "25?#?25?#?N?@?";
       $nmgp_def_dados .= "60?#?60?#?N?@?";
       $nmgp_def_dados .= "100?#?100?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_existencia_legal()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_controles()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $controles_val_str = "''";
   if (!empty($this->controles))
   {
       if (is_array($this->controles))
       {
           $Tmp_array = $this->controles;
       }
       else
       {
           $Tmp_array = explode(";", $this->controles);
       }
       $controles_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $controles_val_str)
          {
             $controles_val_str .= ", ";
          }
          $controles_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_medidas, descripcion  FROM medidas_control  ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_controles'][] = $rs->fields[0];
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
   function Form_lookup_detalle_control()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'] = array(); 
    }

   $old_value_nivel_probabilidad = $this->nivel_probabilidad;
   $old_value_nivel_riesgo = $this->nivel_riesgo;
   $old_value_num_expuestos = $this->num_expuestos;
   $this->nm_tira_formatacao();


   $unformatted_value_nivel_probabilidad = $this->nivel_probabilidad;
   $unformatted_value_nivel_riesgo = $this->nivel_riesgo;
   $unformatted_value_num_expuestos = $this->num_expuestos;

   $detalle_control_val_str = "''";
   if (!empty($this->detalle_control))
   {
       if (is_array($this->detalle_control))
       {
           $Tmp_array = $this->detalle_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->detalle_control);
       }
       $detalle_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $detalle_control_val_str)
          {
             $detalle_control_val_str .= ", ";
          }
          $detalle_control_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_detalle, descripcion  FROM medidas_de_control_detalle WHERE id_medida_control  IN ($controles_val_str) ORDER BY descripcion";

   $this->nivel_probabilidad = $old_value_nivel_probabilidad;
   $this->nivel_riesgo = $old_value_nivel_riesgo;
   $this->num_expuestos = $old_value_num_expuestos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['Lookup_detalle_control'][] = $rs->fields[0];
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
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_identifica_analiza_peligro_mob_pack_ajax_response();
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
          $this->SC_monta_condicao($comando, "idanalisis", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_idcargo($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "idcargo", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_idfuncion($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "idfuncion", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_tipo($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "tipo", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_clase($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "clase", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_descripcion($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "descripcion", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "efectos", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_rutina($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "rutina", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $data_lookup = $this->SC_lookup_controles($arg_search, $data_search);
          if (is_array($data_lookup) && !empty($data_lookup)) 
          {
              $this->SC_monta_condicao($comando, "controles", $arg_search, $data_lookup);
          }
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "probabilidad", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "valoracion_riesgo", $arg_search, $data_search);
      }
      if ($field == "SC_all_Cmp") 
      {
          $this->SC_monta_condicao($comando, "clasificacion_tarea", $arg_search, $data_search);
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_identifica_analiza_peligro_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['total'] = $qt_geral_reg_form_identifica_analiza_peligro_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_identifica_analiza_peligro_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_identifica_analiza_peligro_mob_pack_ajax_response();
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
      $nm_numeric[] = "idanalisis";$nm_numeric[] = "idcargo";$nm_numeric[] = "idfuncion";$nm_numeric[] = "tipo";$nm_numeric[] = "clase";$nm_numeric[] = "rutina";$nm_numeric[] = "proceso";$nm_numeric[] = "area";$nm_numeric[] = "nivel_deficiencia";$nm_numeric[] = "nivel_exposicion";$nm_numeric[] = "nivel_probabilidad";$nm_numeric[] = "nivel_consecuencia";$nm_numeric[] = "nivel_riesgo";$nm_numeric[] = "num_expuestos";$nm_numeric[] = "existencia_legal";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['decimal_db'] == ".")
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
   function SC_lookup_idcargo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT Nombre, id_cargo FROM cargos WHERE (Nombre LIKE '%$campo%')" ; 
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
   function SC_lookup_idfuncion($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_tipo($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT tipopeligro, id_tipopeli FROM peligros_tipo WHERE (tipopeligro LIKE '%$campo%')" ; 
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
   function SC_lookup_clase($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_descripcion($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT nombre_riesgo, id FROM peligro_riesgos WHERE (nombre_riesgo LIKE '%$campo%')" ; 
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
   function SC_lookup_rutina($condicao, $campo)
   {
       $data_look = array();
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $data_look['1'] = "RUTINARIA";
       $data_look['2'] = "NO RUTINARIA";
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
   function SC_lookup_controles($condicao, $campo)
   {
       $result = array();
       $campo_orig = $campo;
       $campo  = substr($this->Db->qstr($campo), 1, -1);
       $nm_comando = "SELECT descripcion, id_medidas FROM medidas_control WHERE (descripcion LIKE '%$campo%')" ; 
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
       $nmgp_saida_form = "form_identifica_analiza_peligro_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_identifica_analiza_peligro_mob_fim.php";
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
       form_identifica_analiza_peligro_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_identifica_analiza_peligro_mob']['masterValue']);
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
}
?>

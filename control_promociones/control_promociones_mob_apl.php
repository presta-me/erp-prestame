<?php
//
class control_promociones_mob_apl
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
   var $promocion;
   var $promocion_1;
   var $busqueda;
   var $busqueda_1;
   var $dato1;
   var $dato1_1;
   var $dato2;
   var $dato2_1;
   var $dato3;
   var $valdes;
   var $tip_prom;
   var $tip_prom_1;
   var $dato_aux;
   var $dato_aux_1;
   var $archivo_plano;
   var $archivo_plano_scfile_name;
   var $archivo_plano_ul_name;
   var $archivo_plano_ul_type;
   var $archivo_plano_limpa;
   var $archivo_plano_salva;
   var $vc_busquedas;
   var $vc_articulos_2;
   var $vc_archivo_planos;
   var $vc_archivo_planos_scfile_name;
   var $vc_archivo_planos_ul_name;
   var $vc_archivo_planos_ul_type;
   var $vc_archivo_planos_limpa;
   var $vc_archivo_planos_salva;
   var $vc_articulos_2_valor;
   var $vc_articulos_1;
   var $archivo_plano_21;
   var $archivo_plano_21_scfile_name;
   var $archivo_plano_21_ul_name;
   var $archivo_plano_21_ul_type;
   var $archivo_plano_21_limpa;
   var $archivo_plano_21_salva;
   var $archivo_plano_costo;
   var $archivo_plano_costo_scfile_name;
   var $archivo_plano_costo_ul_name;
   var $archivo_plano_costo_ul_type;
   var $archivo_plano_costo_limpa;
   var $archivo_plano_costo_salva;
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
          if (isset($this->NM_ajax_info['param']['archivo_plano']))
          {
              $this->archivo_plano = $this->NM_ajax_info['param']['archivo_plano'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_21']))
          {
              $this->archivo_plano_21 = $this->NM_ajax_info['param']['archivo_plano_21'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_21_limpa']))
          {
              $this->archivo_plano_21_limpa = $this->NM_ajax_info['param']['archivo_plano_21_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_21_salva']))
          {
              $this->archivo_plano_21_salva = $this->NM_ajax_info['param']['archivo_plano_21_salva'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_21_ul_name']))
          {
              $this->archivo_plano_21_ul_name = $this->NM_ajax_info['param']['archivo_plano_21_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_21_ul_type']))
          {
              $this->archivo_plano_21_ul_type = $this->NM_ajax_info['param']['archivo_plano_21_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_costo']))
          {
              $this->archivo_plano_costo = $this->NM_ajax_info['param']['archivo_plano_costo'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_costo_limpa']))
          {
              $this->archivo_plano_costo_limpa = $this->NM_ajax_info['param']['archivo_plano_costo_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_costo_salva']))
          {
              $this->archivo_plano_costo_salva = $this->NM_ajax_info['param']['archivo_plano_costo_salva'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_costo_ul_name']))
          {
              $this->archivo_plano_costo_ul_name = $this->NM_ajax_info['param']['archivo_plano_costo_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_costo_ul_type']))
          {
              $this->archivo_plano_costo_ul_type = $this->NM_ajax_info['param']['archivo_plano_costo_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_limpa']))
          {
              $this->archivo_plano_limpa = $this->NM_ajax_info['param']['archivo_plano_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_salva']))
          {
              $this->archivo_plano_salva = $this->NM_ajax_info['param']['archivo_plano_salva'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_ul_name']))
          {
              $this->archivo_plano_ul_name = $this->NM_ajax_info['param']['archivo_plano_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['archivo_plano_ul_type']))
          {
              $this->archivo_plano_ul_type = $this->NM_ajax_info['param']['archivo_plano_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['busqueda']))
          {
              $this->busqueda = $this->NM_ajax_info['param']['busqueda'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['dato1']))
          {
              $this->dato1 = $this->NM_ajax_info['param']['dato1'];
          }
          if (isset($this->NM_ajax_info['param']['dato2']))
          {
              $this->dato2 = $this->NM_ajax_info['param']['dato2'];
          }
          if (isset($this->NM_ajax_info['param']['dato3']))
          {
              $this->dato3 = $this->NM_ajax_info['param']['dato3'];
          }
          if (isset($this->NM_ajax_info['param']['dato_aux']))
          {
              $this->dato_aux = $this->NM_ajax_info['param']['dato_aux'];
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
          if (isset($this->NM_ajax_info['param']['promocion']))
          {
              $this->promocion = $this->NM_ajax_info['param']['promocion'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['tip_prom']))
          {
              $this->tip_prom = $this->NM_ajax_info['param']['tip_prom'];
          }
          if (isset($this->NM_ajax_info['param']['valdes']))
          {
              $this->valdes = $this->NM_ajax_info['param']['valdes'];
          }
          if (isset($this->NM_ajax_info['param']['vc_archivo_planos']))
          {
              $this->vc_archivo_planos = $this->NM_ajax_info['param']['vc_archivo_planos'];
          }
          if (isset($this->NM_ajax_info['param']['vc_archivo_planos_limpa']))
          {
              $this->vc_archivo_planos_limpa = $this->NM_ajax_info['param']['vc_archivo_planos_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['vc_archivo_planos_salva']))
          {
              $this->vc_archivo_planos_salva = $this->NM_ajax_info['param']['vc_archivo_planos_salva'];
          }
          if (isset($this->NM_ajax_info['param']['vc_archivo_planos_ul_name']))
          {
              $this->vc_archivo_planos_ul_name = $this->NM_ajax_info['param']['vc_archivo_planos_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['vc_archivo_planos_ul_type']))
          {
              $this->vc_archivo_planos_ul_type = $this->NM_ajax_info['param']['vc_archivo_planos_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['vc_articulos_1']))
          {
              $this->vc_articulos_1 = $this->NM_ajax_info['param']['vc_articulos_1'];
          }
          if (isset($this->NM_ajax_info['param']['vc_articulos_2']))
          {
              $this->vc_articulos_2 = $this->NM_ajax_info['param']['vc_articulos_2'];
          }
          if (isset($this->NM_ajax_info['param']['vc_articulos_2_valor']))
          {
              $this->vc_articulos_2_valor = $this->NM_ajax_info['param']['vc_articulos_2_valor'];
          }
          if (isset($this->NM_ajax_info['param']['vc_busquedas']))
          {
              $this->vc_busquedas = $this->NM_ajax_info['param']['vc_busquedas'];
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
      if (isset($this->idd) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['idd'] = $this->idd;
      }
      if (isset($this->usr_empresa) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($this->idg) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['idg'] = $this->idg;
      }
      if (isset($this->busqueda3) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['busqueda3'] = $this->busqueda3;
      }
      if (isset($this->dls) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['dls'] = $this->dls;
      }
      if (isset($this->usr_login) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_POST["idd"]) && isset($this->idd)) 
      {
          $_SESSION['idd'] = $this->idd;
      }
      if (isset($_POST["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_POST["idg"]) && isset($this->idg)) 
      {
          $_SESSION['idg'] = $this->idg;
      }
      if (isset($_POST["busqueda3"]) && isset($this->busqueda3)) 
      {
          $_SESSION['busqueda3'] = $this->busqueda3;
      }
      if (isset($_POST["dls"]) && isset($this->dls)) 
      {
          $_SESSION['dls'] = $this->dls;
      }
      if (isset($_POST["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_GET["idd"]) && isset($this->idd)) 
      {
          $_SESSION['idd'] = $this->idd;
      }
      if (isset($_GET["usr_empresa"]) && isset($this->usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $this->usr_empresa;
      }
      if (isset($_GET["idg"]) && isset($this->idg)) 
      {
          $_SESSION['idg'] = $this->idg;
      }
      if (isset($_GET["busqueda3"]) && isset($this->busqueda3)) 
      {
          $_SESSION['busqueda3'] = $this->busqueda3;
      }
      if (isset($_GET["dls"]) && isset($this->dls)) 
      {
          $_SESSION['dls'] = $this->dls;
      }
      if (isset($_GET["usr_login"]) && isset($this->usr_login)) 
      {
          $_SESSION['usr_login'] = $this->usr_login;
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['embutida_parms']);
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
                 nm_limpa_str_control_promociones_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->idd)) 
          {
              $_SESSION['idd'] = $this->idd;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->idg)) 
          {
              $_SESSION['idg'] = $this->idg;
          }
          if (isset($this->busqueda3)) 
          {
              $_SESSION['busqueda3'] = $this->busqueda3;
          }
          if (isset($this->dls)) 
          {
              $_SESSION['dls'] = $this->dls;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (isset($this->idd)) 
          {
              $_SESSION['idd'] = $this->idd;
          }
          if (isset($this->usr_empresa)) 
          {
              $_SESSION['usr_empresa'] = $this->usr_empresa;
          }
          if (isset($this->idg)) 
          {
              $_SESSION['idg'] = $this->idg;
          }
          if (isset($this->busqueda3)) 
          {
              $_SESSION['busqueda3'] = $this->busqueda3;
          }
          if (isset($this->dls)) 
          {
              $_SESSION['dls'] = $this->dls;
          }
          if (isset($this->usr_login)) 
          {
              $_SESSION['usr_login'] = $this->usr_login;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new control_promociones_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_promociones'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['upload_field_info']['archivo_plano'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'control_promociones_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(xlsx|xls)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['upload_field_info']['archivo_plano_21'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'control_promociones_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N2',
      );

      $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['upload_field_info']['archivo_plano_costo'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'control_promociones_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N3',
      );

      $_SESSION['sc_session'][$script_case_init]['control_promociones_mob']['upload_field_info']['vc_archivo_planos'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'control_promociones_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/.+$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N1',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['control_promociones_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['control_promociones_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_promociones_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_promociones_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('control_promociones_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['control_promociones_mob']['label'] = "Agregar Productos ";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "control_promociones_mob")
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



      $_SESSION['scriptcase']['error_icon']['control_promociones_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['control_promociones_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['archivo_plano_ul_name']) && '' != $this->NM_ajax_info['param']['archivo_plano_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_ul_name]))
          {
              $this->NM_ajax_info['param']['archivo_plano_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_ul_name];
          }
          $this->archivo_plano = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['archivo_plano_ul_name'];
          $this->archivo_plano_scfile_name = substr($this->NM_ajax_info['param']['archivo_plano_ul_name'], 12);
          $this->archivo_plano_scfile_type = $this->NM_ajax_info['param']['archivo_plano_ul_type'];
          $this->archivo_plano_ul_name = $this->NM_ajax_info['param']['archivo_plano_ul_name'];
          $this->archivo_plano_ul_type = $this->NM_ajax_info['param']['archivo_plano_ul_type'];
      }
      elseif (isset($this->archivo_plano_ul_name) && '' != $this->archivo_plano_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_ul_name]))
          {
              $this->archivo_plano_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_ul_name];
          }
          $this->archivo_plano = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->archivo_plano_ul_name;
          $this->archivo_plano_scfile_name = substr($this->archivo_plano_ul_name, 12);
          $this->archivo_plano_scfile_type = $this->archivo_plano_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['vc_archivo_planos_ul_name']) && '' != $this->NM_ajax_info['param']['vc_archivo_planos_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->vc_archivo_planos_ul_name]))
          {
              $this->NM_ajax_info['param']['vc_archivo_planos_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->vc_archivo_planos_ul_name];
          }
          $this->vc_archivo_planos = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['vc_archivo_planos_ul_name'];
          $this->vc_archivo_planos_scfile_name = substr($this->NM_ajax_info['param']['vc_archivo_planos_ul_name'], 12);
          $this->vc_archivo_planos_scfile_type = $this->NM_ajax_info['param']['vc_archivo_planos_ul_type'];
          $this->vc_archivo_planos_ul_name = $this->NM_ajax_info['param']['vc_archivo_planos_ul_name'];
          $this->vc_archivo_planos_ul_type = $this->NM_ajax_info['param']['vc_archivo_planos_ul_type'];
      }
      elseif (isset($this->vc_archivo_planos_ul_name) && '' != $this->vc_archivo_planos_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->vc_archivo_planos_ul_name]))
          {
              $this->vc_archivo_planos_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->vc_archivo_planos_ul_name];
          }
          $this->vc_archivo_planos = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->vc_archivo_planos_ul_name;
          $this->vc_archivo_planos_scfile_name = substr($this->vc_archivo_planos_ul_name, 12);
          $this->vc_archivo_planos_scfile_type = $this->vc_archivo_planos_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['archivo_plano_21_ul_name']) && '' != $this->NM_ajax_info['param']['archivo_plano_21_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_21_ul_name]))
          {
              $this->NM_ajax_info['param']['archivo_plano_21_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_21_ul_name];
          }
          $this->archivo_plano_21 = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['archivo_plano_21_ul_name'];
          $this->archivo_plano_21_scfile_name = substr($this->NM_ajax_info['param']['archivo_plano_21_ul_name'], 12);
          $this->archivo_plano_21_scfile_type = $this->NM_ajax_info['param']['archivo_plano_21_ul_type'];
          $this->archivo_plano_21_ul_name = $this->NM_ajax_info['param']['archivo_plano_21_ul_name'];
          $this->archivo_plano_21_ul_type = $this->NM_ajax_info['param']['archivo_plano_21_ul_type'];
      }
      elseif (isset($this->archivo_plano_21_ul_name) && '' != $this->archivo_plano_21_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_21_ul_name]))
          {
              $this->archivo_plano_21_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_21_ul_name];
          }
          $this->archivo_plano_21 = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->archivo_plano_21_ul_name;
          $this->archivo_plano_21_scfile_name = substr($this->archivo_plano_21_ul_name, 12);
          $this->archivo_plano_21_scfile_type = $this->archivo_plano_21_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['archivo_plano_costo_ul_name']) && '' != $this->NM_ajax_info['param']['archivo_plano_costo_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_costo_ul_name]))
          {
              $this->NM_ajax_info['param']['archivo_plano_costo_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_costo_ul_name];
          }
          $this->archivo_plano_costo = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['archivo_plano_costo_ul_name'];
          $this->archivo_plano_costo_scfile_name = substr($this->NM_ajax_info['param']['archivo_plano_costo_ul_name'], 12);
          $this->archivo_plano_costo_scfile_type = $this->NM_ajax_info['param']['archivo_plano_costo_ul_type'];
          $this->archivo_plano_costo_ul_name = $this->NM_ajax_info['param']['archivo_plano_costo_ul_name'];
          $this->archivo_plano_costo_ul_type = $this->NM_ajax_info['param']['archivo_plano_costo_ul_type'];
      }
      elseif (isset($this->archivo_plano_costo_ul_name) && '' != $this->archivo_plano_costo_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_costo_ul_name]))
          {
              $this->archivo_plano_costo_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_field_ul_name'][$this->archivo_plano_costo_ul_name];
          }
          $this->archivo_plano_costo = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->archivo_plano_costo_ul_name;
          $this->archivo_plano_costo_scfile_name = substr($this->archivo_plano_costo_ul_name, 12);
          $this->archivo_plano_costo_scfile_type = $this->archivo_plano_costo_ul_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['goto']      = 'on';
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['control_promociones_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['control_promociones_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['control_promociones_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("control_promociones_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'control_promociones_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'control_promociones_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'control_promociones/control_promociones_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "control_promociones_mob_erro.class.php"); 
      }
      $this->Erro      = new control_promociones_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['control_promociones_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      include_once $this->Ini->path_third . '/phpexcel/PHPExcel.php';
      include_once $this->Ini->path_third . '/phpexcel/PHPExcel/IOFactory.php';
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($this->sc_temp_busqueda3)) {$this->sc_temp_busqueda3 = (isset($_SESSION['busqueda3'])) ? $_SESSION['busqueda3'] : "";}
if (!isset($this->sc_temp_idg)) {$this->sc_temp_idg = (isset($_SESSION['idg'])) ? $_SESSION['idg'] : "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
<script type="text/javascript" src="<?php echo sc_url_library('prj', 'estilos', 'js/loading.js'); ?>"></script>
<?php
$this->sc_temp_idg=0;


 
      $nm_select = "select group_id from sec_users_groups where login = '$this->sc_temp_usr_login'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsv = array();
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
                      $this->dsv[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsv = false;
          $this->dsv_erro = $this->Db->ErrorMsg();
      } 
;

if(!empty ($this->dsv )){
	$grup=$this->dsv[0][0];
	if($grup==1){
		$this->sc_temp_busqueda3 = '';
	}else{
		$this->sc_temp_busqueda3 = ' and centrocost = '.$this->sc_temp_usr_empresa;
	}
}
if (isset($this->sc_temp_usr_login)) { $_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_idg)) { $_SESSION['idg'] = $this->sc_temp_idg;}
if (isset($this->sc_temp_busqueda3)) { $_SESSION['busqueda3'] = $this->sc_temp_busqueda3;}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off'; 
      }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- dato3
      $this->field_config['dato3']               = array();
      $this->field_config['dato3']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dato3']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dato3']['symbol_dec'] = '';
      $this->field_config['dato3']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dato3']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valdes
      $this->field_config['valdes']               = array();
      $this->field_config['valdes']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['valdes']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['valdes']['symbol_dec'] = '';
      $this->field_config['valdes']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['valdes']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- vc_articulos_1
      $this->field_config['vc_articulos_1']               = array();
      $this->field_config['vc_articulos_1']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['vc_articulos_1']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['vc_articulos_1']['symbol_dec'] = '';
      $this->field_config['vc_articulos_1']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['vc_articulos_1']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- vc_articulos_2
      $this->field_config['vc_articulos_2']               = array();
      $this->field_config['vc_articulos_2']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['vc_articulos_2']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['vc_articulos_2']['symbol_dec'] = '';
      $this->field_config['vc_articulos_2']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['vc_articulos_2']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- vc_articulos_2_valor
      $this->field_config['vc_articulos_2_valor']               = array();
      $this->field_config['vc_articulos_2_valor']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['vc_articulos_2_valor']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['vc_articulos_2_valor']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['vc_articulos_2_valor']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['vc_articulos_2_valor']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
            $glo_senha_protect, $bok, $nm_apl_dependente, $nm_form_submit, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup, $nmgp_redir;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Gera_log_access'] = false;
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
          if ('validate_promocion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'promocion');
          }
          if ('validate_tip_prom' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'tip_prom');
          }
          if ('validate_busqueda' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'busqueda');
          }
          if ('validate_dato_aux' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dato_aux');
          }
          if ('validate_dato1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dato1');
          }
          if ('validate_dato2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dato2');
          }
          if ('validate_dato3' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dato3');
          }
          if ('validate_archivo_plano' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'archivo_plano');
          }
          if ('validate_valdes' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valdes');
          }
          if ('validate_archivo_plano_21' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'archivo_plano_21');
          }
          if ('validate_archivo_plano_costo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'archivo_plano_costo');
          }
          if ('validate_vc_busquedas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vc_busquedas');
          }
          if ('validate_vc_articulos_1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vc_articulos_1');
          }
          if ('validate_vc_articulos_2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vc_articulos_2');
          }
          if ('validate_vc_articulos_2_valor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vc_articulos_2_valor');
          }
          if ('validate_vc_archivo_planos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vc_archivo_planos');
          }
          control_promociones_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_busqueda_onchange' == $this->NM_ajax_opcao)
          {
              $this->busqueda_onChange();
          }
          if ('event_dato3_onchange' == $this->NM_ajax_opcao)
          {
              $this->dato3_onChange();
          }
          if ('event_vc_busquedas_onclick' == $this->NM_ajax_opcao)
          {
              $this->vc_busquedas_onClick();
          }
          control_promociones_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_dato3' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->dato3 = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->dato3 = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("dato3");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND Name_exp_2 LIKE '%" . substr($this->Db->qstr($this->dato3), 1, -1) . "%' ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3'][] = $rs->fields[0];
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
          if ('autocomp_vc_articulos_2' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->vc_articulos_2 = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->vc_articulos_2 = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_2");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND Name_exp_2 LIKE '%" . substr($this->Db->qstr($this->vc_articulos_2), 1, -1) . "%' ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2'][] = $rs->fields[0];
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
                      $aResponse[] = array('text' => $sLkpValue, 'id' => $sLkpIndex);
                  }
              }
              $oJson = new Services_JSON();
              echo $oJson->encode(array('results' => $aResponse));
              exit;
          }
          if ('autocomp_vc_articulos_1' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->vc_articulos_1 = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->vc_articulos_1 = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_1");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND Name_exp_2 LIKE '%" . substr($this->Db->qstr($this->vc_articulos_1), 1, -1) . "%' ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1'][] = $rs->fields[0];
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
                      $aResponse[] = array('text' => $sLkpValue, 'id' => $sLkpIndex);
                  }
              }
              $oJson = new Services_JSON();
              echo $oJson->encode(array('results' => $aResponse));
              exit;
          }
          control_promociones_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              control_promociones_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  control_promociones_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  control_promociones_mob_pack_ajax_response();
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
          $this->promocion = "" . $_SESSION['idd'] . "" ;  
          $this->busqueda = "" ;  
          $this->dato1 = "" ;  
          $this->dato2 = "" ;  
          $this->dato3 = "" ;  
          $this->valdes = "0" ;  
          $this->tip_prom = "" . $_SESSION['dls'] . "" ;  
          $this->dato_aux = "" ;  
          $this->archivo_plano = "" ;  
          $this->vc_busquedas = "" ;  
          $this->vc_articulos_2 = "" ;  
          $this->vc_archivo_planos = "" ;  
          $this->vc_articulos_2_valor = "0" ;  
          $this->vc_articulos_1 = "" ;  
          $this->archivo_plano_21 = "" ;  
          $this->archivo_plano_costo = "" ;  
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form'] as $NM_campo => $NM_valor)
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "" || $campos_erro != "" || !isset($this->bok) || $this->bok != "OK" || $this->nmgp_opcao == "recarga")
      {
          if ($Campos_Crit == "" && empty($Campos_Falta) && $this->Campos_Mens_erro == "" && !isset($this->bok) && $this->nmgp_opcao != "recarga")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos']))
              { 
                  $promocion = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][0]; 
                  $tip_prom = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][1]; 
                  $busqueda = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][2]; 
                  $dato_aux = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][3]; 
                  $dato1 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][4]; 
                  $dato2 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][5]; 
                  $dato3 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][6]; 
                  $archivo_plano = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][7]; 
                  $valdes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][8]; 
                  $archivo_plano_21 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][9]; 
                  $archivo_plano_costo = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][10]; 
                  $vc_busquedas = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][11]; 
                  $vc_articulos_1 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][12]; 
                  $vc_articulos_2 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][13]; 
                  $vc_articulos_2_valor = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][14]; 
                  $vc_archivo_planos = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][15]; 
              } 
          }
          $this->nm_gera_html();
          $this->NM_close_db(); 
      }
      elseif (isset($this->bok) && $this->bok == "OK")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'] = array(); 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][0] = $this->promocion; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][1] = $this->tip_prom; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][2] = $this->busqueda; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][3] = $this->dato_aux; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][4] = $this->dato1; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][5] = $this->dato2; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][6] = $this->dato3; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][7] = $this->archivo_plano; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][8] = $this->valdes; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][9] = $this->archivo_plano_21; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][10] = $this->archivo_plano_costo; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][11] = $this->vc_busquedas; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][12] = $this->vc_articulos_1; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][13] = $this->vc_articulos_2; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][14] = $this->vc_articulos_2_valor; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['campos'][15] = $this->vc_archivo_planos; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['redir'] == "redir")
          {
              $this->nmgp_redireciona(); 
          }
          else
          {
              $contr_menu = "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['iframe_menu'])
              {
                  $contr_menu = "glo_menu";
              }
              if (isset($_SESSION['scriptcase']['sc_ult_apl_menu']) && in_array("control_promociones_mob", $_SESSION['scriptcase']['sc_ult_apl_menu']))
              {
                  $this->NM_close_db(); 
                  $this->nmgp_redireciona_form("control_promociones_mob_fim.php", $this->nm_location, $contr_menu); 
              }
              else
              {
                  $this->nm_gera_html();
                  if (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['embutida_proc'])
                  { 
                      $this->NM_close_db(); 
                  } 
              }
          }
          $this->NM_close_db(); 
          if ($this->NM_ajax_flag)
          {
              control_promociones_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "control_promociones_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Agregar Productos ") ?></TITLE>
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
<form name="Fdown" method="get" action="control_promociones_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="control_promociones_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="control_promociones_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'control_promociones_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'control_promociones_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'control_promociones_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               control_promociones_mob_pack_ajax_response();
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
           case 'promocion':
               return "Promocion";
               break;
           case 'tip_prom':
               return "Tipo Promocion";
               break;
           case 'busqueda':
               return "Busqueda Articulo";
               break;
           case 'dato_aux':
               return "Categoria";
               break;
           case 'dato1':
               return "SubCategoria";
               break;
           case 'dato2':
               return "Marca";
               break;
           case 'dato3':
               return "Articulo";
               break;
           case 'archivo_plano':
               return "Archivo plano";
               break;
           case 'valdes':
               return "Vlr . Redimir";
               break;
           case 'archivo_plano_21':
               return "Archivo plano";
               break;
           case 'archivo_plano_costo':
               return "Archivo plano";
               break;
           case 'vc_busquedas':
               return "Busqueda por";
               break;
           case 'vc_articulos_1':
               return "Artículo";
               break;
           case 'vc_articulos_2':
               return "Artículo a redimir";
               break;
           case 'vc_articulos_2_valor':
               return "Valor del artículo a redimir";
               break;
           case 'vc_archivo_planos':
               return "Archivo plano";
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
              if (!isset($this->NM_ajax_info['errList']['geral_control_promociones_mob']) || !is_array($this->NM_ajax_info['errList']['geral_control_promociones_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_control_promociones_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_control_promociones_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'promocion' == $filtro)
        $this->ValidateField_promocion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'tip_prom' == $filtro)
        $this->ValidateField_tip_prom($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'busqueda' == $filtro)
        $this->ValidateField_busqueda($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dato_aux' == $filtro)
        $this->ValidateField_dato_aux($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dato1' == $filtro)
        $this->ValidateField_dato1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dato2' == $filtro)
        $this->ValidateField_dato2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dato3' == $filtro)
        $this->ValidateField_dato3($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'archivo_plano' == $filtro)
        $this->ValidateField_archivo_plano($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valdes' == $filtro)
        $this->ValidateField_valdes($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'archivo_plano_21' == $filtro)
        $this->ValidateField_archivo_plano_21($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'archivo_plano_costo' == $filtro)
        $this->ValidateField_archivo_plano_costo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vc_busquedas' == $filtro)
        $this->ValidateField_vc_busquedas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vc_articulos_1' == $filtro)
        $this->ValidateField_vc_articulos_1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vc_articulos_2' == $filtro)
        $this->ValidateField_vc_articulos_2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vc_articulos_2_valor' == $filtro)
        $this->ValidateField_vc_articulos_2_valor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vc_archivo_planos' == $filtro)
        $this->ValidateField_vc_archivo_planos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 

      if (empty($Campos_Crit) && empty($Campos_Falta))
      {
      if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
      {
      $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_archivo_plano = $this->archivo_plano;
    $original_busqueda = $this->busqueda;
    $original_dato1 = $this->dato1;
    $original_dato2 = $this->dato2;
    $original_dato3 = $this->dato3;
    $original_dato_aux = $this->dato_aux;
    $original_promocion = $this->promocion;
    $original_tip_prom = $this->tip_prom;
    $original_valdes = $this->valdes;
    $original_vc_articulos_1 = $this->vc_articulos_1;
    $original_vc_articulos_2 = $this->vc_articulos_2;
    $original_vc_articulos_2_valor = $this->vc_articulos_2_valor;
    $original_vc_busquedas = $this->vc_busquedas;
}
if (!isset($this->sc_temp_dls)) {$this->sc_temp_dls = (isset($_SESSION['dls'])) ? $_SESSION['dls'] : "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
  if ($this->tip_prom  == 8) {  
	if ($this->vc_busquedas  == 1) {
		if (empty($this->vc_articulos_1 )) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Artículo es requerido";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Artículo es requerido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		 
      $nm_select = "SELECT id FROM promociones_detalle WHERE id_pro = '" . $this->promocion  . "' AND (articulo = '" . $this->vc_articulos_1  . "' OR arts = '" . $this->vc_articulos_1  . "')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pr_art1 = array();
     if ($this->vc_articulos_1 != "" && $this->vc_articulos_1 != "")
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
                      $this->ds_pr_art1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pr_art1 = false;
          $this->ds_pr_art1_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		if (!empty($this->ds_pr_art1 )) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El Artículo ya se encuentra en la promoción";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El Artículo ya se encuentra en la promoción";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		
		$iddpromo = $this->promocion ;

		 
      $nm_select = "
			SELECT 
				p.fecha_inicio, 
				p.hora_inicio, 
				p.tip_promo, 
				p.tipo_promocion, 
				p.dias, 
				p.sede 
			FROM 
				promociones p 
			WHERE 
				id = $iddpromo
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->my_d3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d3 = false;
          $this->my_d3_erro = $this->Db->ErrorMsg();
      } 
;

		$f_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][0];
		$h_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][1];
		$tip_p = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][2];
		$tipo_promo = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][3]);
		$dias = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][4]));
		$sedess = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][5]));
		$dii = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][5]);

		$resul = 0;
		 
      $nm_select = "
			SELECT 
				m.id, 
				m.fecha_final, 
				m.tipo_promocion, 
				m.sede, 
				m.hora_final, 
				m.dias 
			FROM 
				promociones_detalle d 
				JOIN promociones m ON d.id_pro = m.id 
			WHERE 
				d.id_pro != $iddpromo AND 
				(d.articulo = '".$this->vc_articulos_1 ."' OR d.arts = '".$this->vc_articulos_1 ."')
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d1 = array();
     if ($this->vc_articulos_1 != "" && $this->vc_articulos_1 != "")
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
                      $this->my_d1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d1 = false;
          $this->my_d1_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		if(!empty($this->my_d1 )){
			foreach($this->my_d1  as $arr_m){

				$idd  = $arr_m[0];
				$tps  = explode(",",$arr_m[2]);
				$sedd = explode(",",$arr_m[3]);
				$disa = explode(",",$arr_m[5]);

				if($f_i <= $arr_m[1]){
					if($h_i <= $arr_m[4]){
						for($z3=0; $z3 < count($tipo_promo); $z3++){
							$tcl = $tipo_promo[$z3];
							if(in_array($tcl, $tps)){
								$resul = 1;
							}
						}

						if($resul == 1){

							$resul = 0;
							for($z2=0; $z2 < $sedess; $z2++){
								$idaa = $dii[$z2];
								if(in_array($idaa, $sedd)){
									$resul = 1;
								}
							}

							if($resul == 1){
								$resul = 0;
								$di = !empty($this->my_d3[0][4]) ? explode(",",$this->my_d3[0][4]) : [];
								for($z1=0; $z1 < $dias; $z1++){
									$ida = $di[$z1];
									if(in_array($ida, $disa)){
										$resul = 1;
									}
								}
							}

						}
					}
				}
			}
		}


		if ($resul) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El Artículo ya está en una promoción activa";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El Artículo ya está en una promoción activa";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		
		if (empty($this->vc_articulos_2 )) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Artículo a redimir es requerido";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Artículo a redimir es requerido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		 
      $nm_select = "SELECT id FROM promociones_detalle WHERE id_pro = '" . $this->promocion  . "' AND (articulo = '" . $this->vc_articulos_2  . "' OR arts = '" . $this->vc_articulos_2  . "')"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pr_art2 = array();
     if ($this->vc_articulos_2 != "" && $this->vc_articulos_2 != "")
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
                      $this->ds_pr_art2[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pr_art2 = false;
          $this->ds_pr_art2_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		if (!empty($this->ds_pr_art2 )) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El Artículo a redimir ya se encuentra en la promoción";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El Artículo a redimir ya se encuentra en la promoción";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		
		$resul = 0;
		 
      $nm_select = "
			SELECT 
				m.id, 
				m.fecha_final, 
				m.tipo_promocion, 
				m.sede, 
				m.hora_final, 
				m.dias 
			FROM 
				promociones_detalle d 
				JOIN promociones m ON d.id_pro = m.id 
			WHERE 
				d.id_pro != $iddpromo AND 
				(d.articulo = '".$this->vc_articulos_2 ."' OR d.arts = '".$this->vc_articulos_2 ."')
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d1 = array();
     if ($this->vc_articulos_2 != "" && $this->vc_articulos_2 != "")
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
                      $this->my_d1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d1 = false;
          $this->my_d1_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		if(!empty($this->my_d1 )){
			foreach($this->my_d1  as $arr_m){

				$idd  = $arr_m[0];
				$tps  = explode(",",$arr_m[2]);
				$sedd = explode(",",$arr_m[3]);
				$disa = explode(",",$arr_m[5]);

				if($f_i <= $arr_m[1]){
					if($h_i <= $arr_m[4]){
						for($z3=0; $z3 < count($tipo_promo); $z3++){
							$tcl = $tipo_promo[$z3];
							if(in_array($tcl, $tps)){
								$resul = 1;
							}
						}

						if($resul == 1){

							$resul = 0;
							for($z2=0; $z2 < $sedess; $z2++){
								$idaa = $dii[$z2];
								if(in_array($idaa, $sedd)){
									$resul = 1;
								}
							}

							if($resul == 1){
								$resul = 0;
								$di = !empty($this->my_d3[0][4]) ? explode(",",$this->my_d3[0][4]) : [];
								for($z1=0; $z1 < $dias; $z1++){
									$ida = $di[$z1];
									if(in_array($ida, $disa)){
										$resul = 1;
									}
								}
							}

						}
					}
				}
			}
		}


		if ($resul) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "El Artículo a redimir ya está en una promoción activa";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "El Artículo a redimir ya está en una promoción activa";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		
		if ($this->vc_articulos_1  == $this->vc_articulos_2 ) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Ambos artículos no puede ser iguales";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Ambos artículos no puede ser iguales";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		if ($this->vc_articulos_2_valor  <= 0) {
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Valor del artículo a redimir no valido";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Valor del artículo a redimir no valido";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		
		
		$insert_table  = 'promociones_detalle';
		$insert_fields = [
			 'id_pro' 	=> "'" . $this->promocion  . "'",
			 'articulo' => "'" . $this->vc_articulos_1  . "'",
			 'arts' 	=> "'" . $this->vc_articulos_2  . "'",
			 'valor' 	=> "'" . $this->vc_articulos_2_valor  . "'",
		 ];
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
                control_promociones_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
		
		 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_promociones') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
	}
	
	
	
}

if($this->tip_prom  == 6 ){
	
	if(empty($this->dato3 )){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Ingrese el articulo.";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Ingrese el articulo.";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
	
	if($this->valdes  == 0){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "falta valor a redimir (# de compras)";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "falta valor a redimir (# de compras)";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
}

if($this->tip_prom  == 1 && $this->busqueda  == 6){
	if (empty($this->archivo_plano )) {
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Debe subir un archivo plano con los artículos";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Debe subir un archivo plano con los artículos";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
}

if($this->busqueda  != 0 && $this->busqueda  != 6){
	$d_var = " centrocost = $this->sc_temp_usr_empresa AND estado = 0";
	if($this->busqueda  == 1){
		if($this->dato_aux  != ''){
			$groups_str = $this->dato_aux ;
			$groups_array = explode(";",$groups_str);
			if(count($groups_array) > 1){
				$groups_imp = implode(",",$groups_array);
				$d_var .= ' AND categoria in ('.$groups_imp.') ';
			}else{
				$d_var .= ' AND categoria = '.$this->dato_aux .' ';	
			}
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "falta escoger el grupo";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "falta escoger el grupo";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
	}
	if($this->busqueda  == 2){
		if($this->dato1  != ''){
			$subgroups_str = $this->dato1 ;
			$subgroups_array = explode(";",$subgroups_str);
			if(count($subgroups_array) > 1){
				$subgroups_imp = implode(",",$subgroups_array);
				$d_var .= ' AND subgrupo in ('.$subgroups_imp.') ';
			}else{
				$d_var .= ' AND subgrupo = '.$this->dato1 .' ';	
			}
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "falta escoger el subgrupo";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "falta escoger el subgrupo";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
	}
	if($this->busqueda  == 3){
		if($this->dato2  != ''){
			$marca_str = $this->dato2 ;
			$marca_array = explode(";",$marca_str);
			if(count($marca_array) > 1){
				$marca_imp = implode(",",$marca_array);
				$d_var .= ' AND marca in ('.$marca_imp.') ';
			}else{
				$d_var .= ' AND marca = '.$this->dato2 .' ';	
			}
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "falta escoger la marca";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "falta escoger la marca";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
	}
	if($this->busqueda  == 4){
		if($this->dato3  != ''){
			$d_var .= ' AND idarticulo = '.$this->dato3 .' ';
		}else{
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "falta escoger el articulo";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "falta escoger el articulo";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
	}

	if($this->sc_temp_dls == 1 or $this->sc_temp_dls == 6){
		if($this->valdes  == 0 and $this->tip_prom  != 6){
			
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "falta valor descuento porcentaje 1 - 100";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_control_promociones_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "falta valor descuento porcentaje 1 - 100";
 }
;
			if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
		$vald = $this->valdes ;
	}else{
		$vald = 0;	
	}
	$idd = $this->promocion ;

	 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('articulos_promo') . "/", $this->nm_location, "sqll?#?" . NM_encode_input($d_var) . "?@?" . "desc?#?" . NM_encode_input($vald) . "?@?" . "id_promo?#?" . NM_encode_input($idd) . "?@?" . "tart?#?" . NM_encode_input($this->dato3 ) . "?@?", "_self", "ret_self", 440, 630);
 };
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
 if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
 if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
    return;
}
}
if (isset($this->sc_temp_usr_empresa)) { $_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_archivo_plano != $this->archivo_plano || (isset($bFlagRead_archivo_plano) && $bFlagRead_archivo_plano)))
    {
        $this->ajax_return_values_archivo_plano(true);
    }
    if (($original_busqueda != $this->busqueda || (isset($bFlagRead_busqueda) && $bFlagRead_busqueda)))
    {
        $this->ajax_return_values_busqueda(true);
    }
    if (($original_dato1 != $this->dato1 || (isset($bFlagRead_dato1) && $bFlagRead_dato1)))
    {
        $this->ajax_return_values_dato1(true);
    }
    if (($original_dato2 != $this->dato2 || (isset($bFlagRead_dato2) && $bFlagRead_dato2)))
    {
        $this->ajax_return_values_dato2(true);
    }
    if (($original_dato3 != $this->dato3 || (isset($bFlagRead_dato3) && $bFlagRead_dato3)))
    {
        $this->ajax_return_values_dato3(true);
    }
    if (($original_dato_aux != $this->dato_aux || (isset($bFlagRead_dato_aux) && $bFlagRead_dato_aux)))
    {
        $this->ajax_return_values_dato_aux(true);
    }
    if (($original_promocion != $this->promocion || (isset($bFlagRead_promocion) && $bFlagRead_promocion)))
    {
        $this->ajax_return_values_promocion(true);
    }
    if (($original_tip_prom != $this->tip_prom || (isset($bFlagRead_tip_prom) && $bFlagRead_tip_prom)))
    {
        $this->ajax_return_values_tip_prom(true);
    }
    if (($original_valdes != $this->valdes || (isset($bFlagRead_valdes) && $bFlagRead_valdes)))
    {
        $this->ajax_return_values_valdes(true);
    }
    if (($original_vc_articulos_1 != $this->vc_articulos_1 || (isset($bFlagRead_vc_articulos_1) && $bFlagRead_vc_articulos_1)))
    {
        $this->ajax_return_values_vc_articulos_1(true);
    }
    if (($original_vc_articulos_2 != $this->vc_articulos_2 || (isset($bFlagRead_vc_articulos_2) && $bFlagRead_vc_articulos_2)))
    {
        $this->ajax_return_values_vc_articulos_2(true);
    }
    if (($original_vc_articulos_2_valor != $this->vc_articulos_2_valor || (isset($bFlagRead_vc_articulos_2_valor) && $bFlagRead_vc_articulos_2_valor)))
    {
        $this->ajax_return_values_vc_articulos_2_valor(true);
    }
    if (($original_vc_busquedas != $this->vc_busquedas || (isset($bFlagRead_vc_busquedas) && $bFlagRead_vc_busquedas)))
    {
        $this->ajax_return_values_vc_busquedas(true);
    }
}
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off'; 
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

      if (empty($Campos_Crit) && empty($Campos_Falta) && empty($this->Campos_Mens_erro))
      {
          if (!isset($this->NM_ajax_flag) || 'validate_' != substr($this->NM_ajax_opcao, 0, 9))
          {
              $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_archivo_plano = $this->archivo_plano;
    $original_archivo_plano_21 = $this->archivo_plano_21;
    $original_archivo_plano_costo = $this->archivo_plano_costo;
    $original_busqueda = $this->busqueda;
    $original_promocion = $this->promocion;
    $original_tip_prom = $this->tip_prom;
    $original_vc_archivo_planos = $this->vc_archivo_planos;
    $original_vc_busquedas = $this->vc_busquedas;
}
  ;

if ($this->tip_prom  == 1) { 
	$rutaXLS = $ubicacion = $this->Ini->path_doc."/".$this->archivo_plano ;

	if (!empty($this->archivo_plano )) {
		$iddpromo = $this->promocion ;

		 
      $nm_select = "
			SELECT 
				p.fecha_inicio, 
				p.hora_inicio, 
				p.tip_promo, 
				p.tipo_promocion, 
				p.dias, 
				p.sede 
			FROM 
				promociones p 
			WHERE 
				id = $iddpromo
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->my_d3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d3 = false;
          $this->my_d3_erro = $this->Db->ErrorMsg();
      } 
;

		$f_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][0];
		$h_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][1];
		$tip_p = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][2];
		$tipo_promo = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][3]);
		$dias = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][4]));
		$sedess = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][5]));
		$dii = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][5]);


		$objPHPExcel = PHPExcel_IOFactory::load($rutaXLS);
		$control = false;
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {

			$worksheetTitle = $worksheet->getTitle();
			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();

			if (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && !$this->Ini->sc_tem_trans_banco)
{
    $this->Ini->sc_tem_trans_banco = $this->Db->BeginTrans();
}


			for ($row = 2; $row <= $highestRow; ++$row) {

				$cell = $worksheet->getCellByColumnAndRow(0, $row); 
				$linea_negocio = $cell->getValue();

				$cell = $worksheet->getCellByColumnAndRow(1, $row); 
				$ref_articulo = $cell->getValue();

				$cell = $worksheet->getCellByColumnAndRow(2, $row); 
				$porcentaje_descuento = $cell->getValue();



				$control = false;

				if(empty($linea_negocio)) {
					$this->alerta_error("LINEA DE NEGOCIO", "A", $row);
					break;
				} elseif(empty($ref_articulo)) {
					$this->alerta_error("REF. ARTICULO", "B", $row);
					break;
				} elseif(empty($porcentaje_descuento)) {
					$this->alerta_error("PORCENTAJE DESCUENTO", "C", $row);
					break;
				} else {

					if($this->check_by(['linea_negocio' => $linea_negocio])) {
						$this->alerta_error("LINEA DE NEGOCIO", "A", $row, "tiene datos inválidos");
						break;
					} elseif($this->check_by(['procentaje_descuento' => $porcentaje_descuento])) {
						$this->alerta_error("PORCENTAJE DESCUENTO", "C", $row, "tiene datos inválidos");
						break;
					}

					 
      $nm_select = "
						SELECT 
							idarticulo 
						FROM 
							articulo 
						WHERE 
							referencia_anter = $ref_articulo AND 
							centrocost = $linea_negocio 
						LIMIT 1
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;
					
					if (empty($this->ds_articulo )) {
						$this->alerta_error("REF. ARTICULO " . $ref_articulo, "B", $row, "no encontrada en el sistema");
						break;
					}

					$id_articulo = !empty($this->ds_articulo[0][0]) ? $this->ds_articulo[0][0] : 0;

					 
      $nm_select = "
						SELECT
							count(id)
						FROM 
							promociones_detalle
						WHERE 
							id_pro = '".$iddpromo."' AND 
							articulo = $id_articulo
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verif_art_dupl = array();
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
                      $this->ds_verif_art_dupl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verif_art_dupl = false;
          $this->ds_verif_art_dupl_erro = $this->Db->ErrorMsg();
      } 
;

					$status_art_dupl = $this->ds_verif_art_dupl[0][0];

					if($status_art_dupl > 0) {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en la promoción"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en la promoción"); }break;
					}

					$resul = 0;
					 
      $nm_select = "
						SELECT 
							m.id, 
							m.fecha_final, 
							m.tipo_promocion, 
							m.sede, 
							m.hora_final, 
							m.dias 
						FROM 
							promociones_detalle d 
							JOIN promociones m ON d.id_pro = m.id 
						WHERE 
							d.id_pro != $iddpromo AND 
							(d.articulo = $id_articulo OR d.arts = $id_articulo)
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d1 = array();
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
                      $this->my_d1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d1 = false;
          $this->my_d1_erro = $this->Db->ErrorMsg();
      } 
;

					if(!empty($this->my_d1 )){
						foreach($this->my_d1  as $arr_m){

							$idd  = $arr_m[0];
							$tps  = explode(",",$arr_m[2]);
							$sedd = explode(",",$arr_m[3]);
							$disa = explode(",",$arr_m[5]);

							if($f_i <= $arr_m[1]){
								if($h_i <= $arr_m[4]){
									for($z3=0; $z3 < count($tipo_promo); $z3++){
										$tcl = $tipo_promo[$z3];
										if(in_array($tcl, $tps)){
											$resul = 1;
										}
									}

									if($resul == 1){

										$resul = 0;
										for($z2=0; $z2 < $sedess; $z2++){
											$idaa = $dii[$z2];
											if(in_array($idaa, $sedd)){
												$resul = 1;
											}
										}

										if($resul == 1){
											$resul = 0;
											$di = !empty($this->my_d3[0][4]) ? explode(",",$this->my_d3[0][4]) : [];
											for($z1=0; $z1 < $dias; $z1++){
												$ida = $di[$z1];
												if(in_array($ida, $disa)){
													$resul = 1;
												}
											}
										}

									}
								}
							}
						}
					}

					if ($resul == 0) {
						$sinvalo = "0";
						$insert_table  = 'promociones_detalle';
						$insert_fields = [
							'id_pro' 	=> "'" . $this->promocion  . "'",
							'articulo' 	=> "'" . $id_articulo . "'",
							'valor'		=> "'" . $porcentaje_descuento. "'",
							'arts'		=> "'".$sinvalo."'",
						];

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
                control_promociones_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

						$control = true;
					} else {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en una promoción activa"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en una promoción activa"); }break;
					}
				}
			}

			break;
		}

		unlink($rutaXLS);

		if ($control === true) {

			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

			$total = $highestRow - 1;

			echo "<script>alert('Archivo procesado correctamente. Total registros: ".$total."');</script>";

			 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_promociones') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
		} else {
			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->RollbackTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

		}
	}
}

if ($this->tip_prom  == 8 && $this->vc_busquedas  == 2) { 
	if (!empty($this->vc_archivo_planos )) {
		$rutaXLS = $ubicacion = $this->Ini->path_doc . "/" . $this->vc_archivo_planos ;
		$iddpromo = $this->promocion ;

		 
      $nm_select = "
			SELECT 
				p.fecha_inicio, 
				p.hora_inicio, 
				p.tip_promo, 
				p.tipo_promocion, 
				p.dias, 
				p.sede 
			FROM 
				promociones p 
			WHERE 
				id = $iddpromo
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->my_d3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d3 = false;
          $this->my_d3_erro = $this->Db->ErrorMsg();
      } 
;

		$f_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][0];
		$h_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][1];
		$tip_p = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][2];
		$tipo_promo = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][3]);
		$dias = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][4]));
		$sedess = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][5]));
		$dii = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][5]);


		$objPHPExcel = PHPExcel_IOFactory::load($rutaXLS);
		$control = false;
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {

			$worksheetTitle = $worksheet->getTitle();
			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();

			if (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && !$this->Ini->sc_tem_trans_banco)
{
    $this->Ini->sc_tem_trans_banco = $this->Db->BeginTrans();
}


			for ($row = 2; $row <= $highestRow; ++$row) {

				$cell = $worksheet->getCellByColumnAndRow(0, $row); 
				$linea_negocio = $cell->getValue();

				$cell = $worksheet->getCellByColumnAndRow(1, $row); 
				$ref_articulo = $cell->getValue();
				
				$cell = $worksheet->getCellByColumnAndRow(2, $row); 
				$ref_articulo_redimir = $cell->getValue();

				$cell = $worksheet->getCellByColumnAndRow(3, $row); 
				$valor_articulo_redimir = $cell->getValue();



				$control = false;

				if(empty($linea_negocio)) {
					$this->alerta_error("LINEA DE NEGOCIO", "A", $row);
					break;
				} elseif(empty($ref_articulo)) {
					$this->alerta_error("REF. ARTICULO", "B", $row);
					break;
				} elseif(empty($ref_articulo_redimir)) {
					$this->alerta_error("REF. ARTICULO A REDIMIR", "C", $row);
					break;
				} elseif(empty($valor_articulo_redimir)) {
					$this->alerta_error("VALOR DEL ARTICULO A REDIMIR", "D", $row);
					break;
				} else {

					if($this->check_by(['linea_negocio' => $linea_negocio])) {
						$this->alerta_error("LINEA DE NEGOCIO", "A", $row, "tiene datos inválidos");
						break;
					} elseif($this->check_by(['valor_articulo_redimir' => $valor_articulo_redimir])) {
						$this->alerta_error("VALOR DEL ARTICULO A REDIMIR", "D", $row, "tiene datos inválidos");
						break;
					}

					 
      $nm_select = "
						SELECT 
							idarticulo 
						FROM 
							articulo 
						WHERE 
							referencia_anter = $ref_articulo AND 
							centrocost = $linea_negocio 
						LIMIT 1
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;
					
					if (empty($this->ds_articulo )) {
						$this->alerta_error("REF. ARTICULO " . $ref_articulo, "B", $row, "no encontrada en el sistema");
						break;
					}

					$id_articulo = !empty($this->ds_articulo[0][0]) ? $this->ds_articulo[0][0] : 0;

					 
      $nm_select = "
						SELECT
							count(id)
						FROM 
							promociones_detalle
						WHERE 
							id_pro = '".$iddpromo."' AND 
							(articulo = $id_articulo OR arts = $id_articulo)
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verif_art_dupl = array();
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
                      $this->ds_verif_art_dupl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verif_art_dupl = false;
          $this->ds_verif_art_dupl_erro = $this->Db->ErrorMsg();
      } 
;

					$status_art_dupl = $this->ds_verif_art_dupl[0][0];

					if($status_art_dupl > 0) {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en la promoción"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en la promoción"); }break;
					}
					
					 
      $nm_select = "
						SELECT 
							idarticulo 
						FROM 
							articulo 
						WHERE 
							referencia_anter = $ref_articulo_redimir AND 
							centrocost = $linea_negocio 
						LIMIT 1
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo_redimir = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_articulo_redimir[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo_redimir = false;
          $this->ds_articulo_redimir_erro = $this->Db->ErrorMsg();
      } 
;
					
					if (empty($this->ds_articulo_redimir )) {
						$this->alerta_error("REF. ARTICULO A REDIMIR " . $ref_articulo_redimir, "C", $row, "no encontrada en el sistema");
						break;
					}

					$id_articulo_redimir = !empty($this->ds_articulo_redimir[0][0]) ? $this->ds_articulo_redimir[0][0] : 0;
					
					if ($id_articulo == $id_articulo_redimir) {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " no puede ser igual al articulo de la celda C". $row; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " no puede ser igual al articulo de la celda C". $row); }break;
					}

					 
      $nm_select = "
						SELECT
							count(id)
						FROM 
							promociones_detalle
						WHERE 
							id_pro = '".$iddpromo."' AND 
							(articulo = $id_articulo_redimir OR arts = $id_articulo_redimir)
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verif_art_dupl = array();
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
                      $this->ds_verif_art_dupl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verif_art_dupl = false;
          $this->ds_verif_art_dupl_erro = $this->Db->ErrorMsg();
      } 
;

					$status_art_dupl = $this->ds_verif_art_dupl[0][0];

					if($status_art_dupl > 0) {
						$this->nm_mens_alert[] = "El articulo de la celda C" . $row . " ya está en la promoción"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda C" . $row . " ya está en la promoción"); }break;
					}

					$resul = 0;
					 
      $nm_select = "
						SELECT 
							m.id, 
							m.fecha_final, 
							m.tipo_promocion, 
							m.sede, 
							m.hora_final, 
							m.dias 
						FROM 
							promociones_detalle d 
							JOIN promociones m ON d.id_pro = m.id 
						WHERE 
							d.id_pro != $iddpromo AND 
							(d.articulo = $id_articulo OR d.arts = $id_articulo)
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d1 = array();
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
                      $this->my_d1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d1 = false;
          $this->my_d1_erro = $this->Db->ErrorMsg();
      } 
;

					if(!empty($this->my_d1 )){
						foreach($this->my_d1  as $arr_m){

							$idd  = $arr_m[0];
							$tps  = explode(",",$arr_m[2]);
							$sedd = explode(",",$arr_m[3]);
							$disa = explode(",",$arr_m[5]);

							if($f_i <= $arr_m[1]){
								if($h_i <= $arr_m[4]){
									for($z3=0; $z3 < count($tipo_promo); $z3++){
										$tcl = $tipo_promo[$z3];
										if(in_array($tcl, $tps)){
											$resul = 1;
										}
									}

									if($resul == 1){

										$resul = 0;
										for($z2=0; $z2 < $sedess; $z2++){
											$idaa = $dii[$z2];
											if(in_array($idaa, $sedd)){
												$resul = 1;
											}
										}

										if($resul == 1){
											$resul = 0;
											$di = !empty($this->my_d3[0][4]) ? explode(",",$this->my_d3[0][4]) : [];
											for($z1=0; $z1 < $dias; $z1++){
												$ida = $di[$z1];
												if(in_array($ida, $disa)){
													$resul = 1;
												}
											}
										}

									}
								}
							}
						}
					}

					if ($resul) {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en una promoción activa"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en una promoción activa"); }break;
					}
					
					$resul1 = 0;
					 
      $nm_select = "
						SELECT 
							m.id, 
							m.fecha_final, 
							m.tipo_promocion, 
							m.sede, 
							m.hora_final, 
							m.dias 
						FROM 
							promociones_detalle d 
							JOIN promociones m ON d.id_pro = m.id 
						WHERE 
							d.id_pro != $iddpromo AND 
							(d.articulo = $id_articulo_redimir OR d.arts = $id_articulo_redimir)
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d11 = array();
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
                      $this->my_d11[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d11 = false;
          $this->my_d11_erro = $this->Db->ErrorMsg();
      } 
;

					if(!empty($this->my_d11 )){
						foreach($this->my_d11  as $arr_m){

							$idd  = $arr_m[0];
							$tps  = explode(",",$arr_m[2]);
							$sedd = explode(",",$arr_m[3]);
							$disa = explode(",",$arr_m[5]);

							if($f_i <= $arr_m[1]){
								if($h_i <= $arr_m[4]){
									for($z3=0; $z3 < count($tipo_promo); $z3++){
										$tcl = $tipo_promo[$z3];
										if(in_array($tcl, $tps)){
											$resul1 = 1;
										}
									}

									if($resul1 == 1){

										$resul1 = 0;
										for($z2=0; $z2 < $sedess; $z2++){
											$idaa = $dii[$z2];
											if(in_array($idaa, $sedd)){
												$resul1 = 1;
											}
										}

										if($resul1 == 1){
											$resul1 = 0;
											$di = !empty($this->my_d3[0][4]) ? explode(",",$this->my_d3[0][4]) : [];
											for($z1=0; $z1 < $dias; $z1++){
												$ida = $di[$z1];
												if(in_array($ida, $disa)){
													$resul1 = 1;
												}
											}
										}

									}
								}
							}
						}
					}
					
					if ($resul1) {
						$this->nm_mens_alert[] = "El articulo de la celda C" . $row . " ya está en una promoción activa"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda C" . $row . " ya está en una promoción activa"); }break;
					}
					
					$insert_table  = 'promociones_detalle';
					$insert_fields = [
						'id_pro' 	=> "'" . $this->promocion  . "'",
						'articulo' 	=> "'" . $id_articulo . "'",
						'valor'		=> "'" . $valor_articulo_redimir. "'",
						'arts'		=> "'" . $id_articulo_redimir . "'",
					];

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
                control_promociones_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

					$control = true;
				}
			}

			break;
		}

		unlink($rutaXLS);

		if ($control === true) {

			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

			$total = $highestRow - 1;

			echo "<script>alert('Archivo procesado correctamente. Total registros: ".$total."');</script>";

			 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_promociones') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
		} else {
			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->RollbackTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

		}
	}
}

if ($this->busqueda  == 6 && $this->tip_prom  == 7) { 
	$rutaXLS = $ubicacion = $this->Ini->path_doc."/".$this->archivo_plano_21 ;

	if (!empty($this->archivo_plano_21 )) {
		$iddpromo = $this->promocion ;
		
		 
      $nm_select = "
			SELECT 
				p.fecha_inicio, 
				p.hora_inicio, 
				p.tip_promo, 
				p.tipo_promocion, 
				p.dias, 
				p.sede 
			FROM 
				promociones p 
			WHERE 
				id = $iddpromo
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->my_d3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d3 = false;
          $this->my_d3_erro = $this->Db->ErrorMsg();
      } 
;

		$f_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][0];
		$h_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][1];
		$tip_p = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][2];
		$tipo_promo = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][3]);
		$dias = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][4]));
		$sedess = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][5]));
		$dii = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][5]);


		$objPHPExcel = PHPExcel_IOFactory::load($rutaXLS);
		$control = false;
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {

			$worksheetTitle = $worksheet->getTitle();
			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();

			if (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && !$this->Ini->sc_tem_trans_banco)
{
    $this->Ini->sc_tem_trans_banco = $this->Db->BeginTrans();
}


			for ($row = 2; $row <= $highestRow; ++$row) {

				$cell = $worksheet->getCellByColumnAndRow(0, $row); 
				$linea_negocio = $cell->getValue();

				$cell = $worksheet->getCellByColumnAndRow(1, $row); 
				$ref_articulo = $cell->getValue();



				$control = false;

				if(empty($linea_negocio)) {
					$this->alerta_error("LINEA DE NEGOCIO", "A", $row);
					break;
				} elseif(empty($ref_articulo)) {
					$this->alerta_error("REF. ARTICULO", "B", $row);
					break;
				} else {

					if($this->check_by(['linea_negocio' => $linea_negocio])) {
						$this->alerta_error("LINEA DE NEGOCIO", "A", $row, "tiene datos inválidos");
						break;
					} elseif ($this->check_by(['ref_articulo' => $ref_articulo])) {
						$this->alerta_error("REF. ARTICULO", "B", $row, "tiene datos inválidos");
						break;
					}

					 
      $nm_select = "
						SELECT 
							idarticulo 
						FROM 
							articulo 
						WHERE 
							referencia_anter = $ref_articulo AND 
							centrocost = $linea_negocio 
						LIMIT 1
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;
					
					if (empty($this->ds_articulo )) {
						$this->alerta_error("REF. ARTICULO " . $ref_articulo, "B", $row, "no encontrada en el sistema");
						break;
					}

					$id_articulo = !empty($this->ds_articulo[0][0]) ? $this->ds_articulo[0][0] : 0;

					 
      $nm_select = "
						SELECT
							count(id)
						FROM 
							promociones_detalle
						WHERE 
							id_pro = '".$iddpromo."' AND 
							articulo = $id_articulo
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verif_art_dupl = array();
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
                      $this->ds_verif_art_dupl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verif_art_dupl = false;
          $this->ds_verif_art_dupl_erro = $this->Db->ErrorMsg();
      } 
;

					$status_art_dupl = $this->ds_verif_art_dupl[0][0];

					if($status_art_dupl > 0) {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en la promoción"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en la promoción"); }break;
					}

					$resul = 0;
					 
      $nm_select = "
						SELECT 
							m.id, 
							m.fecha_final, 
							m.tipo_promocion, 
							m.sede, 
							m.hora_final, 
							m.dias 
						FROM 
							promociones_detalle d 
							JOIN promociones m ON d.id_pro = m.id 
						WHERE 
							d.id_pro != $iddpromo AND 
							(d.articulo = $id_articulo OR d.arts = $id_articulo)
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d1 = array();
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
                      $this->my_d1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d1 = false;
          $this->my_d1_erro = $this->Db->ErrorMsg();
      } 
;

					if(!empty($this->my_d1 )){
						foreach($this->my_d1  as $arr_m){

							$idd  = $arr_m[0];
							$tps  = explode(",",$arr_m[2]);
							$sedd = explode(",",$arr_m[3]);
							$disa = explode(",",$arr_m[5]);

							if($f_i <= $arr_m[1]){
								if($h_i <= $arr_m[4]){
									for($z3=0; $z3 < count($tipo_promo); $z3++){
										$tcl = $tipo_promo[$z3];
										if(in_array($tcl, $tps)){
											$resul = 1;
										}
									}

									if($resul == 1){

										$resul = 0;
										for($z2=0; $z2 < $sedess; $z2++){
											$idaa = $dii[$z2];
											if(in_array($idaa, $sedd)){
												$resul = 1;
											}
										}

										if($resul == 1){
											$resul = 0;
											$di = !empty($this->my_d3[0][4]) ? explode(",",$this->my_d3[0][4]) : [];
											for($z1=0; $z1 < $dias; $z1++){
												$ida = $di[$z1];
												if(in_array($ida, $disa)){
													$resul = 1;
												}
											}
										}

									}
								}
							}
						}
					}

					if ($resul == 0) {
						$sinvalor = "0";
						$insert_table  = 'promociones_detalle';
						$insert_fields = [
							'id_pro' 	=> "'" . $this->promocion  . "'",
							'articulo' 	=> "'" . $id_articulo . "'",
							'valor'		=> "'".$sinvalor."'",
							'arts'		=> "'".$sinvalor."'",
						];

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
                control_promociones_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

						$control = true;
					} else {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en una promoción activa"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en una promoción activa"); }break;
					}
				}
			}

			break;
		}

		unlink($rutaXLS);

		if ($control === true) {

			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

			$total = $highestRow - 1;

			echo "<script>alert('Archivo procesado correctamente. Total registros: ".$total."');</script>";

			 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_promociones') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
		} else {
			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->RollbackTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

		}
	}
}

if ($this->busqueda  == 6 && $this->tip_prom  == 4) { 
	$rutaXLS = $ubicacion = $this->Ini->path_doc."/".$this->archivo_plano_costo ;

	if (!empty($this->archivo_plano_costo )) {
		$iddpromo = $this->promocion ;

		 
      $nm_select = "
			SELECT 
				p.fecha_inicio, 
				p.hora_inicio, 
				p.tip_promo, 
				p.tipo_promocion, 
				p.dias, 
				p.sede 
			FROM 
				promociones p 
			WHERE 
				id = $iddpromo
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->my_d3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d3 = false;
          $this->my_d3_erro = $this->Db->ErrorMsg();
      } 
;

		$f_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][0];
		$h_i = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][1];
		$tip_p = (empty($this->my_d3 )) ? 0 : $this->my_d3[0][2];
		$tipo_promo = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][3]);
		$dias = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][4]));
		$sedess = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][5]));
		$dii = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][5]);


		$objPHPExcel = PHPExcel_IOFactory::load($rutaXLS);
		$control = false;
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {

			$worksheetTitle = $worksheet->getTitle();
			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();

			if (!in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access) && !$this->Ini->sc_tem_trans_banco)
{
    $this->Ini->sc_tem_trans_banco = $this->Db->BeginTrans();
}


			for ($row = 2; $row <= $highestRow; ++$row) {

				$cell = $worksheet->getCellByColumnAndRow(0, $row); 
				$linea_negocio = $cell->getValue();

				$cell = $worksheet->getCellByColumnAndRow(1, $row); 
				$ref_articulo = $cell->getValue();
				
				$cell = $worksheet->getCellByColumnAndRow(2, $row); 
				$valor_articulo = $cell->getValue();



				$control = false;

				if(empty($linea_negocio)) {
					$this->alerta_error("LINEA DE NEGOCIO", "A", $row);
					break;
				} elseif(empty($ref_articulo)) {
					$this->alerta_error("REF. ARTICULO", "B", $row);
					break;
				} else {

					if($this->check_by(['linea_negocio' => $linea_negocio])) {
						$this->alerta_error("LINEA DE NEGOCIO", "A", $row, "tiene datos inválidos");
						break;
					} elseif ($this->check_by(['ref_articulo' => $ref_articulo])) {
						$this->alerta_error("REF. ARTICULO", "B", $row, "tiene datos inválidos");
						break;
					} elseif ($this->check_by(['valor_articulo' => $valor_articulo])) {
						$this->alerta_error("PRECIO SUGERIDO", "C", $row, "tiene datos inválidos");
						break;
					}

					 
      $nm_select = "
						SELECT 
							idarticulo 
						FROM 
							articulo 
						WHERE 
							referencia_anter = $ref_articulo AND 
							centrocost = $linea_negocio 
						LIMIT 1
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_articulo = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_articulo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_articulo = false;
          $this->ds_articulo_erro = $this->Db->ErrorMsg();
      } 
;
					
					if (empty($this->ds_articulo )) {
						$this->alerta_error("REF. ARTICULO " . $ref_articulo, "B", $row, "no encontrada en el sistema");
						break;
					}

					$id_articulo = !empty($this->ds_articulo[0][0]) ? $this->ds_articulo[0][0] : 0;

					 
      $nm_select = "
						SELECT
							count(id)
						FROM 
							promociones_detalle
						WHERE 
							id_pro = '".$iddpromo."' AND 
							articulo = $id_articulo
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verif_art_dupl = array();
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
                      $this->ds_verif_art_dupl[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verif_art_dupl = false;
          $this->ds_verif_art_dupl_erro = $this->Db->ErrorMsg();
      } 
;

					$status_art_dupl = $this->ds_verif_art_dupl[0][0];

					if($status_art_dupl > 0) {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en la promoción"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en la promoción"); }break;
					}

					$resul = 0;
					 
      $nm_select = "
						SELECT 
							m.id, 
							m.fecha_final, 
							m.tipo_promocion, 
							m.sede, 
							m.hora_final, 
							m.dias 
						FROM 
							promociones_detalle d 
							JOIN promociones m ON d.id_pro = m.id 
						WHERE 
							d.id_pro != $iddpromo AND 
							(d.articulo = $id_articulo OR d.arts = $id_articulo)
					"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d1 = array();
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
                      $this->my_d1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d1 = false;
          $this->my_d1_erro = $this->Db->ErrorMsg();
      } 
;

					if(!empty($this->my_d1 )){
						foreach($this->my_d1  as $arr_m){

							$idd  = $arr_m[0];
							$tps  = explode(",",$arr_m[2]);
							$sedd = explode(",",$arr_m[3]);
							$disa = explode(",",$arr_m[5]);

							if($f_i <= $arr_m[1]){
								if($h_i <= $arr_m[4]){
									for($z3=0; $z3 < count($tipo_promo); $z3++){
										$tcl = $tipo_promo[$z3];
										if(in_array($tcl, $tps)){
											$resul = 1;
										}
									}

									if($resul == 1){

										$resul = 0;
										for($z2=0; $z2 < $sedess; $z2++){
											$idaa = $dii[$z2];
											if(in_array($idaa, $sedd)){
												$resul = 1;
											}
										}

										if($resul == 1){
											$resul = 0;
											$di = !empty($this->my_d3[0][4]) ? explode(",",$this->my_d3[0][4]) : [];
											for($z1=0; $z1 < $dias; $z1++){
												$ida = $di[$z1];
												if(in_array($ida, $disa)){
													$resul = 1;
												}
											}
										}

									}
								}
							}
						}
					}

					if ($resul == 0) {
						$sinvalor = "0";
						$insert_table  = 'promociones_detalle';
						$insert_fields = [
							'id_pro' 	=> "'" . $this->promocion  . "'",
							'articulo' 	=> "'" . $id_articulo . "'",
							'valor'		=> "'" . $valor_articulo . "'",
							'arts'		=> "'" . $sinvalor . "'",
						];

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
                control_promociones_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

						$control = true;
					} else {
						$this->nm_mens_alert[] = "El articulo de la celda B" . $row . " ya está en una promoción activa"; $this->nm_params_alert[] = array(); if ($this->NM_ajax_flag) { $this->sc_ajax_alert("El articulo de la celda B" . $row . " ya está en una promoción activa"); }break;
					}
				}
			}

			break;
		}

		unlink($rutaXLS);

		if ($control === true) {

			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->CommitTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

			$total = $highestRow - 1;

			echo "<script>alert('Archivo procesado correctamente. Total registros: ".$total."');</script>";

			 if (!isset($this->Campos_Mens_erro) || empty($this->Campos_Mens_erro))
 {
$this->nmgp_redireciona_form($this->Ini->path_link . "" . SC_dir_app_name('grid_promociones') . "/", $this->nm_location, "", "_self", "ret_self", 440, 630);
 };
		} else {
			if ($this->Ini->sc_tem_trans_banco)
{
    $this->Db->RollbackTrans();
    $this->Ini->sc_tem_trans_banco = false;
}

		}
	}
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_archivo_plano != $this->archivo_plano || (isset($bFlagRead_archivo_plano) && $bFlagRead_archivo_plano)))
    {
        $this->ajax_return_values_archivo_plano(true);
    }
    if (($original_archivo_plano_21 != $this->archivo_plano_21 || (isset($bFlagRead_archivo_plano_21) && $bFlagRead_archivo_plano_21)))
    {
        $this->ajax_return_values_archivo_plano_21(true);
    }
    if (($original_archivo_plano_costo != $this->archivo_plano_costo || (isset($bFlagRead_archivo_plano_costo) && $bFlagRead_archivo_plano_costo)))
    {
        $this->ajax_return_values_archivo_plano_costo(true);
    }
    if (($original_busqueda != $this->busqueda || (isset($bFlagRead_busqueda) && $bFlagRead_busqueda)))
    {
        $this->ajax_return_values_busqueda(true);
    }
    if (($original_promocion != $this->promocion || (isset($bFlagRead_promocion) && $bFlagRead_promocion)))
    {
        $this->ajax_return_values_promocion(true);
    }
    if (($original_tip_prom != $this->tip_prom || (isset($bFlagRead_tip_prom) && $bFlagRead_tip_prom)))
    {
        $this->ajax_return_values_tip_prom(true);
    }
    if (($original_vc_archivo_planos != $this->vc_archivo_planos || (isset($bFlagRead_vc_archivo_planos) && $bFlagRead_vc_archivo_planos)))
    {
        $this->ajax_return_values_vc_archivo_planos(true);
    }
    if (($original_vc_busquedas != $this->vc_busquedas || (isset($bFlagRead_vc_busquedas) && $bFlagRead_vc_busquedas)))
    {
        $this->ajax_return_values_vc_busquedas(true);
    }
}
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off'; 
          }
      }
   }

    function ValidateField_promocion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->promocion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']) && !in_array($this->promocion, $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['promocion']))
                   {
                       $Campos_Erros['promocion'] = array();
                   }
                   $Campos_Erros['promocion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['promocion']) || !is_array($this->NM_ajax_info['errList']['promocion']))
                   {
                       $this->NM_ajax_info['errList']['promocion'] = array();
                   }
                   $this->NM_ajax_info['errList']['promocion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'promocion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_promocion

    function ValidateField_tip_prom(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->tip_prom == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'tip_prom';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_tip_prom

    function ValidateField_busqueda(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->busqueda == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['php_cmp_required']['busqueda']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['php_cmp_required']['busqueda'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Busqueda Articulo" ;
          if (!isset($Campos_Erros['busqueda']))
          {
              $Campos_Erros['busqueda'] = array();
          }
          $Campos_Erros['busqueda'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['busqueda']) || !is_array($this->NM_ajax_info['errList']['busqueda']))
                  {
                      $this->NM_ajax_info['errList']['busqueda'] = array();
                  }
                  $this->NM_ajax_info['errList']['busqueda'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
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

    function ValidateField_dato_aux(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->dato_aux) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']) && !in_array($this->dato_aux, $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['dato_aux']))
                   {
                       $Campos_Erros['dato_aux'] = array();
                   }
                   $Campos_Erros['dato_aux'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['dato_aux']) || !is_array($this->NM_ajax_info['errList']['dato_aux']))
                   {
                       $this->NM_ajax_info['errList']['dato_aux'] = array();
                   }
                   $this->NM_ajax_info['errList']['dato_aux'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dato_aux';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dato_aux

    function ValidateField_dato1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->dato1) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']) && !in_array($this->dato1, $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['dato1']))
                   {
                       $Campos_Erros['dato1'] = array();
                   }
                   $Campos_Erros['dato1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['dato1']) || !is_array($this->NM_ajax_info['errList']['dato1']))
                   {
                       $this->NM_ajax_info['errList']['dato1'] = array();
                   }
                   $this->NM_ajax_info['errList']['dato1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dato1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dato1

    function ValidateField_dato2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->dato2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']) && !in_array($this->dato2, $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['dato2']))
                   {
                       $Campos_Erros['dato2'] = array();
                   }
                   $Campos_Erros['dato2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['dato2']) || !is_array($this->NM_ajax_info['errList']['dato2']))
                   {
                       $this->NM_ajax_info['errList']['dato2'] = array();
                   }
                   $this->NM_ajax_info['errList']['dato2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dato2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dato2

    function ValidateField_dato3(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dato3 === "" || is_null($this->dato3))  
      { 
          $this->dato3 = 0;
          $this->sc_force_zero[] = 'dato3';
      } 
      nm_limpa_numero($this->dato3, $this->field_config['dato3']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dato3 != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->dato3) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Articulo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dato3']))
                  {
                      $Campos_Erros['dato3'] = array();
                  }
                  $Campos_Erros['dato3'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dato3']) || !is_array($this->NM_ajax_info['errList']['dato3']))
                  {
                      $this->NM_ajax_info['errList']['dato3'] = array();
                  }
                  $this->NM_ajax_info['errList']['dato3'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dato3, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Articulo; " ; 
                  if (!isset($Campos_Erros['dato3']))
                  {
                      $Campos_Erros['dato3'] = array();
                  }
                  $Campos_Erros['dato3'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dato3']) || !is_array($this->NM_ajax_info['errList']['dato3']))
                  {
                      $this->NM_ajax_info['errList']['dato3'] = array();
                  }
                  $this->NM_ajax_info['errList']['dato3'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dato3';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dato3

    function ValidateField_archivo_plano(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->archivo_plano;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'control_promociones_mob_doc_name.php';
            }
            $this->archivo_plano = sc_upload_unprotect_chars($this->archivo_plano);
            $this->archivo_plano_scfile_name = sc_upload_unprotect_chars($this->archivo_plano_scfile_name);
            if ("" != $this->archivo_plano && "S" != $this->archivo_plano_limpa && !$teste_validade->ArqExtensao($this->archivo_plano, array('xlsx', 'xls')))
            {
                $hasError = true;
                $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['archivo_plano']))
                {
                    $Campos_Erros['archivo_plano'] = array();
                }
                $Campos_Erros['archivo_plano'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['archivo_plano']) || !is_array($this->NM_ajax_info['errList']['archivo_plano']))
                {
                    $this->NM_ajax_info['errList']['archivo_plano'] = array();
                }
                $this->NM_ajax_info['errList']['archivo_plano'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'archivo_plano';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_archivo_plano

    function ValidateField_valdes(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->valdes === "" || is_null($this->valdes))  
      { 
          $this->valdes = 0;
          $this->sc_force_zero[] = 'valdes';
      } 
      nm_limpa_numero($this->valdes, $this->field_config['valdes']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valdes != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->valdes) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vlr . Redimir: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valdes']))
                  {
                      $Campos_Erros['valdes'] = array();
                  }
                  $Campos_Erros['valdes'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valdes']) || !is_array($this->NM_ajax_info['errList']['valdes']))
                  {
                      $this->NM_ajax_info['errList']['valdes'] = array();
                  }
                  $this->NM_ajax_info['errList']['valdes'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valdes, 20, 0, -0, 100, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vlr . Redimir; " ; 
                  if (!isset($Campos_Erros['valdes']))
                  {
                      $Campos_Erros['valdes'] = array();
                  }
                  $Campos_Erros['valdes'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valdes']) || !is_array($this->NM_ajax_info['errList']['valdes']))
                  {
                      $this->NM_ajax_info['errList']['valdes'] = array();
                  }
                  $this->NM_ajax_info['errList']['valdes'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'valdes';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_valdes

    function ValidateField_archivo_plano_21(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->archivo_plano_21;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'control_promociones_mob_doc_name.php';
            }
            $this->archivo_plano_21 = sc_upload_unprotect_chars($this->archivo_plano_21);
            $this->archivo_plano_21_scfile_name = sc_upload_unprotect_chars($this->archivo_plano_21_scfile_name);
            if ("" != $this->archivo_plano_21 && "S" != $this->archivo_plano_21_limpa && !$teste_validade->ArqExtensao($this->archivo_plano_21, array()))
            {
                $hasError = true;
                $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['archivo_plano_21']))
                {
                    $Campos_Erros['archivo_plano_21'] = array();
                }
                $Campos_Erros['archivo_plano_21'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['archivo_plano_21']) || !is_array($this->NM_ajax_info['errList']['archivo_plano_21']))
                {
                    $this->NM_ajax_info['errList']['archivo_plano_21'] = array();
                }
                $this->NM_ajax_info['errList']['archivo_plano_21'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'archivo_plano_21';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_archivo_plano_21

    function ValidateField_archivo_plano_costo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->archivo_plano_costo;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'control_promociones_mob_doc_name.php';
            }
            $this->archivo_plano_costo = sc_upload_unprotect_chars($this->archivo_plano_costo);
            $this->archivo_plano_costo_scfile_name = sc_upload_unprotect_chars($this->archivo_plano_costo_scfile_name);
            if ("" != $this->archivo_plano_costo && "S" != $this->archivo_plano_costo_limpa && !$teste_validade->ArqExtensao($this->archivo_plano_costo, array()))
            {
                $hasError = true;
                $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['archivo_plano_costo']))
                {
                    $Campos_Erros['archivo_plano_costo'] = array();
                }
                $Campos_Erros['archivo_plano_costo'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['archivo_plano_costo']) || !is_array($this->NM_ajax_info['errList']['archivo_plano_costo']))
                {
                    $this->NM_ajax_info['errList']['archivo_plano_costo'] = array();
                }
                $this->NM_ajax_info['errList']['archivo_plano_costo'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'archivo_plano_costo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_archivo_plano_costo

    function ValidateField_vc_busquedas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->vc_busquedas == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['php_cmp_required']['vc_busquedas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['php_cmp_required']['vc_busquedas'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Busqueda por" ; 
          if (!isset($Campos_Erros['vc_busquedas']))
          {
              $Campos_Erros['vc_busquedas'] = array();
          }
          $Campos_Erros['vc_busquedas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vc_busquedas']) || !is_array($this->NM_ajax_info['errList']['vc_busquedas']))
                  {
                      $this->NM_ajax_info['errList']['vc_busquedas'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_busquedas'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->vc_busquedas != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_busquedas']) && !in_array($this->vc_busquedas, $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_busquedas']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['vc_busquedas']))
              {
                  $Campos_Erros['vc_busquedas'] = array();
              }
              $Campos_Erros['vc_busquedas'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['vc_busquedas']) || !is_array($this->NM_ajax_info['errList']['vc_busquedas']))
              {
                  $this->NM_ajax_info['errList']['vc_busquedas'] = array();
              }
              $this->NM_ajax_info['errList']['vc_busquedas'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vc_busquedas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vc_busquedas

    function ValidateField_vc_articulos_1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->vc_articulos_1 === "" || is_null($this->vc_articulos_1))  
      { 
          $this->vc_articulos_1 = 0;
          $this->sc_force_zero[] = 'vc_articulos_1';
      } 
      nm_limpa_numero($this->vc_articulos_1, $this->field_config['vc_articulos_1']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vc_articulos_1 != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->vc_articulos_1) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Artículo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vc_articulos_1']))
                  {
                      $Campos_Erros['vc_articulos_1'] = array();
                  }
                  $Campos_Erros['vc_articulos_1'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vc_articulos_1']) || !is_array($this->NM_ajax_info['errList']['vc_articulos_1']))
                  {
                      $this->NM_ajax_info['errList']['vc_articulos_1'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_articulos_1'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vc_articulos_1, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Artículo; " ; 
                  if (!isset($Campos_Erros['vc_articulos_1']))
                  {
                      $Campos_Erros['vc_articulos_1'] = array();
                  }
                  $Campos_Erros['vc_articulos_1'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vc_articulos_1']) || !is_array($this->NM_ajax_info['errList']['vc_articulos_1']))
                  {
                      $this->NM_ajax_info['errList']['vc_articulos_1'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_articulos_1'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vc_articulos_1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vc_articulos_1

    function ValidateField_vc_articulos_2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->vc_articulos_2 === "" || is_null($this->vc_articulos_2))  
      { 
          $this->vc_articulos_2 = 0;
          $this->sc_force_zero[] = 'vc_articulos_2';
      } 
      nm_limpa_numero($this->vc_articulos_2, $this->field_config['vc_articulos_2']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vc_articulos_2 != '')  
          { 
              $iTestSize = 20;
              if (strlen($this->vc_articulos_2) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Artículo a redimir: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vc_articulos_2']))
                  {
                      $Campos_Erros['vc_articulos_2'] = array();
                  }
                  $Campos_Erros['vc_articulos_2'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vc_articulos_2']) || !is_array($this->NM_ajax_info['errList']['vc_articulos_2']))
                  {
                      $this->NM_ajax_info['errList']['vc_articulos_2'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_articulos_2'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vc_articulos_2, 20, 0, -0, 1.0E+20, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Artículo a redimir; " ; 
                  if (!isset($Campos_Erros['vc_articulos_2']))
                  {
                      $Campos_Erros['vc_articulos_2'] = array();
                  }
                  $Campos_Erros['vc_articulos_2'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vc_articulos_2']) || !is_array($this->NM_ajax_info['errList']['vc_articulos_2']))
                  {
                      $this->NM_ajax_info['errList']['vc_articulos_2'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_articulos_2'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vc_articulos_2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vc_articulos_2

    function ValidateField_vc_articulos_2_valor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->vc_articulos_2_valor === "" || is_null($this->vc_articulos_2_valor))  
      { 
          $this->vc_articulos_2_valor = 0;
          $this->sc_force_zero[] = 'vc_articulos_2_valor';
      } 
      if (!empty($this->field_config['vc_articulos_2_valor']['symbol_dec']))
      {
          nm_limpa_valor($this->vc_articulos_2_valor, $this->field_config['vc_articulos_2_valor']['symbol_dec'], $this->field_config['vc_articulos_2_valor']['symbol_grp']) ; 
          if ('.' == substr($this->vc_articulos_2_valor, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vc_articulos_2_valor, 1)))
              {
                  $this->vc_articulos_2_valor = '';
              }
              else
              {
                  $this->vc_articulos_2_valor = '0' . $this->vc_articulos_2_valor;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vc_articulos_2_valor != '')  
          { 
              $iTestSize = 21;
              if ('-' == substr($this->vc_articulos_2_valor, 0, 1))
              {
                  $iTestSize++;
              }
              elseif ('-' == substr($this->vc_articulos_2_valor, -1))
              {
                  $iTestSize++;
                  $this->vc_articulos_2_valor = '-' . substr($this->vc_articulos_2_valor, 0, -1);
              }
              if (strlen($this->vc_articulos_2_valor) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor del artículo a redimir: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vc_articulos_2_valor']))
                  {
                      $Campos_Erros['vc_articulos_2_valor'] = array();
                  }
                  $Campos_Erros['vc_articulos_2_valor'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vc_articulos_2_valor']) || !is_array($this->NM_ajax_info['errList']['vc_articulos_2_valor']))
                  {
                      $this->NM_ajax_info['errList']['vc_articulos_2_valor'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_articulos_2_valor'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vc_articulos_2_valor, 20, 0, 0, 0, "S") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor del artículo a redimir; " ; 
                  if (!isset($Campos_Erros['vc_articulos_2_valor']))
                  {
                      $Campos_Erros['vc_articulos_2_valor'] = array();
                  }
                  $Campos_Erros['vc_articulos_2_valor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vc_articulos_2_valor']) || !is_array($this->NM_ajax_info['errList']['vc_articulos_2_valor']))
                  {
                      $this->NM_ajax_info['errList']['vc_articulos_2_valor'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_articulos_2_valor'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vc_articulos_2_valor';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vc_articulos_2_valor

    function ValidateField_vc_archivo_planos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->vc_archivo_planos;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'control_promociones_mob_doc_name.php';
            }
            $this->vc_archivo_planos = sc_upload_unprotect_chars($this->vc_archivo_planos);
            $this->vc_archivo_planos_scfile_name = sc_upload_unprotect_chars($this->vc_archivo_planos_scfile_name);
            if ("" != $this->vc_archivo_planos && "S" != $this->vc_archivo_planos_limpa && !$teste_validade->ArqExtensao($this->vc_archivo_planos, array()))
            {
                $hasError = true;
                $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['vc_archivo_planos']))
                {
                    $Campos_Erros['vc_archivo_planos'] = array();
                }
                $Campos_Erros['vc_archivo_planos'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['vc_archivo_planos']) || !is_array($this->NM_ajax_info['errList']['vc_archivo_planos']))
                {
                    $this->NM_ajax_info['errList']['vc_archivo_planos'] = array();
                }
                $this->NM_ajax_info['errList']['vc_archivo_planos'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vc_archivo_planos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vc_archivo_planos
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
          if ($this->archivo_plano == "none") 
          { 
              $this->archivo_plano = ""; 
          } 
          if ($this->archivo_plano != "") 
          { 
              if (is_file($this->archivo_plano))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_archivo_plano = $this->archivo_plano;
                  } 
                  else 
                  { 
                      $arq_archivo_plano = fopen($this->archivo_plano, "r") ; 
                      $reg_archivo_plano = fread($arq_archivo_plano, filesize($this->archivo_plano)) ; 
                      fclose($arq_archivo_plano) ;  
                  } 
                  $this->NM_size_docs[$this->archivo_plano_scfile_name] = $this->sc_file_size($this->archivo_plano);
                  $this->archivo_plano =  trim($this->archivo_plano_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->archivo_plano_scfile_name, $dir_doc, "archivo_plano");
                      if (trim($this->archivo_plano_scfile_name) != $_test_file)
                      {
                          $this->archivo_plano_scfile_name = $_test_file;
                          $this->archivo_plano = $_test_file;
                      }
                      $arq_archivo_plano = fopen($dir_doc . trim($this->archivo_plano_scfile_name), "w") ; 
                      fwrite($arq_archivo_plano, $reg_archivo_plano) ;  
                      fclose($arq_archivo_plano) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['archivo_plano']))
                      {
                          $Campos_Erros['archivo_plano'] = array();
                      }
                      $Campos_Erros['archivo_plano'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['archivo_plano']) || !is_array($this->NM_ajax_info['errList']['archivo_plano']))
                      {
                          $this->NM_ajax_info['errList']['archivo_plano'] = array();
                      }
                      $this->NM_ajax_info['errList']['archivo_plano'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "Archivo plano " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->archivo_plano = "";
                  if (!isset($Campos_Erros['archivo_plano']))
                  {
                      $Campos_Erros['archivo_plano'] = array();
                  }
                  $Campos_Erros['archivo_plano'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['archivo_plano']) || !is_array($this->NM_ajax_info['errList']['archivo_plano']))
                  {
                      $this->NM_ajax_info['errList']['archivo_plano'] = array();
                  }
                  $this->NM_ajax_info['errList']['archivo_plano'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->archivo_plano_salva) && $this->archivo_plano_limpa != "S")
          {
              $this->archivo_plano = $this->archivo_plano_salva;
          }
      } 
      elseif (!empty($this->archivo_plano_salva) && $this->archivo_plano_limpa != "S")
      {
          $this->archivo_plano = $this->archivo_plano_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->archivo_plano_21 == "none") 
          { 
              $this->archivo_plano_21 = ""; 
          } 
          if ($this->archivo_plano_21 != "") 
          { 
              if (is_file($this->archivo_plano_21))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_archivo_plano_21 = $this->archivo_plano_21;
                  } 
                  else 
                  { 
                      $arq_archivo_plano_21 = fopen($this->archivo_plano_21, "r") ; 
                      $reg_archivo_plano_21 = fread($arq_archivo_plano_21, filesize($this->archivo_plano_21)) ; 
                      fclose($arq_archivo_plano_21) ;  
                  } 
                  $this->NM_size_docs[$this->archivo_plano_21_scfile_name] = $this->sc_file_size($this->archivo_plano_21);
                  $this->archivo_plano_21 =  trim($this->archivo_plano_21_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->archivo_plano_21_scfile_name, $dir_doc, "archivo_plano_21");
                      if (trim($this->archivo_plano_21_scfile_name) != $_test_file)
                      {
                          $this->archivo_plano_21_scfile_name = $_test_file;
                          $this->archivo_plano_21 = $_test_file;
                      }
                      $arq_archivo_plano_21 = fopen($dir_doc . trim($this->archivo_plano_21_scfile_name), "w") ; 
                      fwrite($arq_archivo_plano_21, $reg_archivo_plano_21) ;  
                      fclose($arq_archivo_plano_21) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['archivo_plano_21']))
                      {
                          $Campos_Erros['archivo_plano_21'] = array();
                      }
                      $Campos_Erros['archivo_plano_21'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['archivo_plano_21']) || !is_array($this->NM_ajax_info['errList']['archivo_plano_21']))
                      {
                          $this->NM_ajax_info['errList']['archivo_plano_21'] = array();
                      }
                      $this->NM_ajax_info['errList']['archivo_plano_21'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "Archivo plano " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->archivo_plano_21 = "";
                  if (!isset($Campos_Erros['archivo_plano_21']))
                  {
                      $Campos_Erros['archivo_plano_21'] = array();
                  }
                  $Campos_Erros['archivo_plano_21'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['archivo_plano_21']) || !is_array($this->NM_ajax_info['errList']['archivo_plano_21']))
                  {
                      $this->NM_ajax_info['errList']['archivo_plano_21'] = array();
                  }
                  $this->NM_ajax_info['errList']['archivo_plano_21'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->archivo_plano_21_salva) && $this->archivo_plano_21_limpa != "S")
          {
              $this->archivo_plano_21 = $this->archivo_plano_21_salva;
          }
      } 
      elseif (!empty($this->archivo_plano_21_salva) && $this->archivo_plano_21_limpa != "S")
      {
          $this->archivo_plano_21 = $this->archivo_plano_21_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->archivo_plano_costo == "none") 
          { 
              $this->archivo_plano_costo = ""; 
          } 
          if ($this->archivo_plano_costo != "") 
          { 
              if (is_file($this->archivo_plano_costo))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_archivo_plano_costo = $this->archivo_plano_costo;
                  } 
                  else 
                  { 
                      $arq_archivo_plano_costo = fopen($this->archivo_plano_costo, "r") ; 
                      $reg_archivo_plano_costo = fread($arq_archivo_plano_costo, filesize($this->archivo_plano_costo)) ; 
                      fclose($arq_archivo_plano_costo) ;  
                  } 
                  $this->NM_size_docs[$this->archivo_plano_costo_scfile_name] = $this->sc_file_size($this->archivo_plano_costo);
                  $this->archivo_plano_costo =  trim($this->archivo_plano_costo_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->archivo_plano_costo_scfile_name, $dir_doc, "archivo_plano_costo");
                      if (trim($this->archivo_plano_costo_scfile_name) != $_test_file)
                      {
                          $this->archivo_plano_costo_scfile_name = $_test_file;
                          $this->archivo_plano_costo = $_test_file;
                      }
                      $arq_archivo_plano_costo = fopen($dir_doc . trim($this->archivo_plano_costo_scfile_name), "w") ; 
                      fwrite($arq_archivo_plano_costo, $reg_archivo_plano_costo) ;  
                      fclose($arq_archivo_plano_costo) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['archivo_plano_costo']))
                      {
                          $Campos_Erros['archivo_plano_costo'] = array();
                      }
                      $Campos_Erros['archivo_plano_costo'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['archivo_plano_costo']) || !is_array($this->NM_ajax_info['errList']['archivo_plano_costo']))
                      {
                          $this->NM_ajax_info['errList']['archivo_plano_costo'] = array();
                      }
                      $this->NM_ajax_info['errList']['archivo_plano_costo'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "Archivo plano " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->archivo_plano_costo = "";
                  if (!isset($Campos_Erros['archivo_plano_costo']))
                  {
                      $Campos_Erros['archivo_plano_costo'] = array();
                  }
                  $Campos_Erros['archivo_plano_costo'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['archivo_plano_costo']) || !is_array($this->NM_ajax_info['errList']['archivo_plano_costo']))
                  {
                      $this->NM_ajax_info['errList']['archivo_plano_costo'] = array();
                  }
                  $this->NM_ajax_info['errList']['archivo_plano_costo'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->archivo_plano_costo_salva) && $this->archivo_plano_costo_limpa != "S")
          {
              $this->archivo_plano_costo = $this->archivo_plano_costo_salva;
          }
      } 
      elseif (!empty($this->archivo_plano_costo_salva) && $this->archivo_plano_costo_limpa != "S")
      {
          $this->archivo_plano_costo = $this->archivo_plano_costo_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vc_archivo_planos == "none") 
          { 
              $this->vc_archivo_planos = ""; 
          } 
          if ($this->vc_archivo_planos != "") 
          { 
              if (is_file($this->vc_archivo_planos))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_vc_archivo_planos = $this->vc_archivo_planos;
                  } 
                  else 
                  { 
                      $arq_vc_archivo_planos = fopen($this->vc_archivo_planos, "r") ; 
                      $reg_vc_archivo_planos = fread($arq_vc_archivo_planos, filesize($this->vc_archivo_planos)) ; 
                      fclose($arq_vc_archivo_planos) ;  
                  } 
                  $this->NM_size_docs[$this->vc_archivo_planos_scfile_name] = $this->sc_file_size($this->vc_archivo_planos);
                  $this->vc_archivo_planos =  trim($this->vc_archivo_planos_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->vc_archivo_planos_scfile_name, $dir_doc, "vc_archivo_planos");
                      if (trim($this->vc_archivo_planos_scfile_name) != $_test_file)
                      {
                          $this->vc_archivo_planos_scfile_name = $_test_file;
                          $this->vc_archivo_planos = $_test_file;
                      }
                      $arq_vc_archivo_planos = fopen($dir_doc . trim($this->vc_archivo_planos_scfile_name), "w") ; 
                      fwrite($arq_vc_archivo_planos, $reg_vc_archivo_planos) ;  
                      fclose($arq_vc_archivo_planos) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Archivo plano: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['vc_archivo_planos']))
                      {
                          $Campos_Erros['vc_archivo_planos'] = array();
                      }
                      $Campos_Erros['vc_archivo_planos'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['vc_archivo_planos']) || !is_array($this->NM_ajax_info['errList']['vc_archivo_planos']))
                      {
                          $this->NM_ajax_info['errList']['vc_archivo_planos'] = array();
                      }
                      $this->NM_ajax_info['errList']['vc_archivo_planos'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "Archivo plano " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->vc_archivo_planos = "";
                  if (!isset($Campos_Erros['vc_archivo_planos']))
                  {
                      $Campos_Erros['vc_archivo_planos'] = array();
                  }
                  $Campos_Erros['vc_archivo_planos'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['vc_archivo_planos']) || !is_array($this->NM_ajax_info['errList']['vc_archivo_planos']))
                  {
                      $this->NM_ajax_info['errList']['vc_archivo_planos'] = array();
                  }
                  $this->NM_ajax_info['errList']['vc_archivo_planos'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->vc_archivo_planos_salva) && $this->vc_archivo_planos_limpa != "S")
          {
              $this->vc_archivo_planos = $this->vc_archivo_planos_salva;
          }
      } 
      elseif (!empty($this->vc_archivo_planos_salva) && $this->vc_archivo_planos_limpa != "S")
      {
          $this->vc_archivo_planos = $this->vc_archivo_planos_salva;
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
    $this->nmgp_dados_form['promocion'] = $this->promocion;
    $this->nmgp_dados_form['tip_prom'] = $this->tip_prom;
    $this->nmgp_dados_form['busqueda'] = $this->busqueda;
    $this->nmgp_dados_form['dato_aux'] = $this->dato_aux;
    $this->nmgp_dados_form['dato1'] = $this->dato1;
    $this->nmgp_dados_form['dato2'] = $this->dato2;
    $this->nmgp_dados_form['dato3'] = $this->dato3;
    if (empty($this->archivo_plano))
    {
        $this->archivo_plano = $this->nmgp_dados_form['archivo_plano'];
    }
    $this->nmgp_dados_form['archivo_plano'] = $this->archivo_plano;
    $this->nmgp_dados_form['archivo_plano_limpa'] = $this->archivo_plano_limpa;
    $this->nmgp_dados_form['valdes'] = $this->valdes;
    if (empty($this->archivo_plano_21))
    {
        $this->archivo_plano_21 = $this->nmgp_dados_form['archivo_plano_21'];
    }
    $this->nmgp_dados_form['archivo_plano_21'] = $this->archivo_plano_21;
    $this->nmgp_dados_form['archivo_plano_21_limpa'] = $this->archivo_plano_21_limpa;
    if (empty($this->archivo_plano_costo))
    {
        $this->archivo_plano_costo = $this->nmgp_dados_form['archivo_plano_costo'];
    }
    $this->nmgp_dados_form['archivo_plano_costo'] = $this->archivo_plano_costo;
    $this->nmgp_dados_form['archivo_plano_costo_limpa'] = $this->archivo_plano_costo_limpa;
    $this->nmgp_dados_form['vc_busquedas'] = $this->vc_busquedas;
    $this->nmgp_dados_form['vc_articulos_1'] = $this->vc_articulos_1;
    $this->nmgp_dados_form['vc_articulos_2'] = $this->vc_articulos_2;
    $this->nmgp_dados_form['vc_articulos_2_valor'] = $this->vc_articulos_2_valor;
    if (empty($this->vc_archivo_planos))
    {
        $this->vc_archivo_planos = $this->nmgp_dados_form['vc_archivo_planos'];
    }
    $this->nmgp_dados_form['vc_archivo_planos'] = $this->vc_archivo_planos;
    $this->nmgp_dados_form['vc_archivo_planos_limpa'] = $this->vc_archivo_planos_limpa;
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['dato3'] = $this->dato3;
      nm_limpa_numero($this->dato3, $this->field_config['dato3']['symbol_grp']) ; 
      $this->Before_unformat['valdes'] = $this->valdes;
      nm_limpa_numero($this->valdes, $this->field_config['valdes']['symbol_grp']) ; 
      $this->Before_unformat['vc_articulos_1'] = $this->vc_articulos_1;
      nm_limpa_numero($this->vc_articulos_1, $this->field_config['vc_articulos_1']['symbol_grp']) ; 
      $this->Before_unformat['vc_articulos_2'] = $this->vc_articulos_2;
      nm_limpa_numero($this->vc_articulos_2, $this->field_config['vc_articulos_2']['symbol_grp']) ; 
      $this->Before_unformat['vc_articulos_2_valor'] = $this->vc_articulos_2_valor;
      if (!empty($this->field_config['vc_articulos_2_valor']['symbol_dec']))
      {
         nm_limpa_valor($this->vc_articulos_2_valor, $this->field_config['vc_articulos_2_valor']['symbol_dec'], $this->field_config['vc_articulos_2_valor']['symbol_grp']);
      }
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
      if ($Nome_Campo == "dato3")
      {
          nm_limpa_numero($this->dato3, $this->field_config['dato3']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valdes")
      {
          nm_limpa_numero($this->valdes, $this->field_config['valdes']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "vc_articulos_1")
      {
          nm_limpa_numero($this->vc_articulos_1, $this->field_config['vc_articulos_1']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "vc_articulos_2")
      {
          nm_limpa_numero($this->vc_articulos_2, $this->field_config['vc_articulos_2']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "vc_articulos_2_valor")
      {
          if (!empty($this->field_config['vc_articulos_2_valor']['symbol_dec']))
          {
             nm_limpa_valor($this->vc_articulos_2_valor, $this->field_config['vc_articulos_2_valor']['symbol_dec'], $this->field_config['vc_articulos_2_valor']['symbol_grp']);
          }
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
      if ('' !== $this->dato3 || (!empty($format_fields) && isset($format_fields['dato3'])))
      {
          nmgp_Form_Num_Val($this->dato3, $this->field_config['dato3']['symbol_grp'], $this->field_config['dato3']['symbol_dec'], "0", "S", $this->field_config['dato3']['format_neg'], "", "", "-", $this->field_config['dato3']['symbol_fmt']) ; 
      }
      if ('' !== $this->valdes || (!empty($format_fields) && isset($format_fields['valdes'])))
      {
          nmgp_Form_Num_Val($this->valdes, $this->field_config['valdes']['symbol_grp'], $this->field_config['valdes']['symbol_dec'], "0", "S", $this->field_config['valdes']['format_neg'], "", "", "-", $this->field_config['valdes']['symbol_fmt']) ; 
      }
      if ('' !== $this->vc_articulos_1 || (!empty($format_fields) && isset($format_fields['vc_articulos_1'])))
      {
          nmgp_Form_Num_Val($this->vc_articulos_1, $this->field_config['vc_articulos_1']['symbol_grp'], $this->field_config['vc_articulos_1']['symbol_dec'], "0", "S", $this->field_config['vc_articulos_1']['format_neg'], "", "", "-", $this->field_config['vc_articulos_1']['symbol_fmt']) ; 
      }
      if ('' !== $this->vc_articulos_2 || (!empty($format_fields) && isset($format_fields['vc_articulos_2'])))
      {
          nmgp_Form_Num_Val($this->vc_articulos_2, $this->field_config['vc_articulos_2']['symbol_grp'], $this->field_config['vc_articulos_2']['symbol_dec'], "0", "S", $this->field_config['vc_articulos_2']['format_neg'], "", "", "-", $this->field_config['vc_articulos_2']['symbol_fmt']) ; 
      }
      if ('' !== $this->vc_articulos_2_valor || (!empty($format_fields) && isset($format_fields['vc_articulos_2_valor'])))
      {
          nmgp_Form_Num_Val($this->vc_articulos_2_valor, $this->field_config['vc_articulos_2_valor']['symbol_grp'], $this->field_config['vc_articulos_2_valor']['symbol_dec'], "0", "S", $this->field_config['vc_articulos_2_valor']['format_neg'], "", "", "-", $this->field_config['vc_articulos_2_valor']['symbol_fmt']) ; 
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
          $this->ajax_return_values_promocion();
          $this->ajax_return_values_tip_prom();
          $this->ajax_return_values_busqueda();
          $this->ajax_return_values_dato_aux();
          $this->ajax_return_values_dato1();
          $this->ajax_return_values_dato2();
          $this->ajax_return_values_dato3();
          $this->ajax_return_values_archivo_plano();
          $this->ajax_return_values_valdes();
          $this->ajax_return_values_archivo_plano_21();
          $this->ajax_return_values_archivo_plano_costo();
          $this->ajax_return_values_vc_busquedas();
          $this->ajax_return_values_vc_articulos_1();
          $this->ajax_return_values_vc_articulos_2();
          $this->ajax_return_values_vc_articulos_2_valor();
          $this->ajax_return_values_vc_archivo_planos();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
          }
   } // ajax_return_values

          //----- promocion
   function ajax_return_values_promocion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("promocion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->promocion);
              $aLookup = array();
              $this->_tmp_lookup_promocion = $this->promocion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'] = array(); 
}
$aLookup[] = array(control_promociones_mob_pack_protect_string('') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM promociones  ORDER BY descripcion";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"promocion\"";
          if (isset($this->NM_ajax_info['select_html']['promocion']) && !empty($this->NM_ajax_info['select_html']['promocion']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['promocion']);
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

                  if ($this->promocion == $sValue)
                  {
                      $this->_tmp_lookup_promocion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['promocion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['promocion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['promocion']['valList'][$i] = control_promociones_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['promocion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['promocion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['promocion']['labList'] = $aLabel;
          }
   }

          //----- tip_prom
   function ajax_return_values_tip_prom($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("tip_prom", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->tip_prom);
              $aLookup = array();
              $this->_tmp_lookup_tip_prom = $this->tip_prom;

$aLookup[] = array(control_promociones_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("PORCENTAJE")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("OBSEQUIO (COBRO DE IVA)")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('3') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("OBSEQUIO SIN IVA")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('7') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("2x1")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('8') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("VENTAS CRUZADAS")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('4') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("MENOR AL COSTO")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('6') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("FIDELIZACIÓN PRODUCTOS")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_tip_prom'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_tip_prom'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_tip_prom'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_tip_prom'][] = '7';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_tip_prom'][] = '8';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_tip_prom'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_tip_prom'][] = '6';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"tip_prom\"";
          if (isset($this->NM_ajax_info['select_html']['tip_prom']) && !empty($this->NM_ajax_info['select_html']['tip_prom']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['tip_prom']);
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

                  if ($this->tip_prom == $sValue)
                  {
                      $this->_tmp_lookup_tip_prom = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['tip_prom'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['tip_prom']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['tip_prom']['valList'][$i] = control_promociones_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['tip_prom']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['tip_prom']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['tip_prom']['labList'] = $aLabel;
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

$aLookup[] = array(control_promociones_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("CATEGORIAS")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("SUBCATEGORIA")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('3') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("MARCA")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('4') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("ARTICULO")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('5') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("TODOS")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('6') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("ARCHIVO PLANO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_busqueda'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_busqueda'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_busqueda'][] = '3';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_busqueda'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_busqueda'][] = '5';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_busqueda'][] = '6';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"busqueda\"";
          if (isset($this->NM_ajax_info['select_html']['busqueda']) && !empty($this->NM_ajax_info['select_html']['busqueda']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['busqueda']);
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

                  if ($this->busqueda == $sValue)
                  {
                      $this->_tmp_lookup_busqueda = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['busqueda'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['busqueda']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['busqueda']['valList'][$i] = control_promociones_mob_pack_protect_string($v);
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

          //----- dato_aux
   function ajax_return_values_dato_aux($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dato_aux", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dato_aux);
              $aLookup = array();
              $this->_tmp_lookup_dato_aux = $this->dato_aux;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'] = array(); 
}
$aLookup[] = array(control_promociones_mob_pack_protect_string('0') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'][] = '0';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'][] = $rs->fields[0];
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
          $sSelComp = "name=\"dato_aux\"";
          if (isset($this->NM_ajax_info['select_html']['dato_aux']) && !empty($this->NM_ajax_info['select_html']['dato_aux']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['dato_aux']);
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

                  if ($this->dato_aux == $sValue)
                  {
                      $this->_tmp_lookup_dato_aux = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['dato_aux'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['dato_aux']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['dato_aux']['valList'][$i] = control_promociones_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['dato_aux']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['dato_aux']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['dato_aux']['labList'] = $aLabel;
          }
   }

          //----- dato1
   function ajax_return_values_dato1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dato1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dato1);
              $aLookup = array();
              $this->_tmp_lookup_dato1 = $this->dato1;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  WHERE linea_negocio = " . $_SESSION['usr_empresa'] . " ORDER BY nombre";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'][] = $rs->fields[0];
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
          $sSelComp = "name=\"dato1\"";
          if (isset($this->NM_ajax_info['select_html']['dato1']) && !empty($this->NM_ajax_info['select_html']['dato1']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['dato1']);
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

                  if ($this->dato1 == $sValue)
                  {
                      $this->_tmp_lookup_dato1 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['dato1'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['dato1']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['dato1']['valList'][$i] = control_promociones_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['dato1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['dato1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['dato1']['labList'] = $aLabel;
          }
   }

          //----- dato2
   function ajax_return_values_dato2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dato2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dato2);
              $aLookup = array();
              $this->_tmp_lookup_dato2 = $this->dato2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'][] = $rs->fields[0];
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
          $sSelComp = "name=\"dato2\"";
          if (isset($this->NM_ajax_info['select_html']['dato2']) && !empty($this->NM_ajax_info['select_html']['dato2']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['dato2']);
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

                  if ($this->dato2 == $sValue)
                  {
                      $this->_tmp_lookup_dato2 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['dato2'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['dato2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['dato2']['valList'][$i] = control_promociones_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['dato2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['dato2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['dato2']['labList'] = $aLabel;
          }
   }

          //----- dato3
   function ajax_return_values_dato3($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dato3", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dato3);
              $aLookup = array();
              $this->_tmp_lookup_dato3 = $this->dato3;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("dato3");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->dato3), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->dato3)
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
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato3'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['dato3'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_dato3),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['dato3']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['dato3']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['dato3']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][control_promociones_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_dato3))]) ? $aLookup[0][control_promociones_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_dato3))] : "";
          $this->NM_ajax_info['fldList']['dato3_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- archivo_plano
   function ajax_return_values_archivo_plano($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("archivo_plano", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->archivo_plano);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->archivo_plano, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_archivo_plano_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile] = $this->archivo_plano;
              $tmp_file_archivo_plano = trim(NM_charset_to_utf8($this->archivo_plano));
              $tmp_icon_archivo_plano = '';
              if ('' != $tmp_file_archivo_plano)
              {
                  $tmp_icon_archivo_plano = $this->gera_icone($tmp_file_archivo_plano);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['archivo_plano'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('0', '" . $sTmpFile . "', 'control_promociones')\">" . $tmp_file_archivo_plano . "</a>",
               'docIcon' => $tmp_icon_archivo_plano,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['archivo_plano_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- valdes
   function ajax_return_values_valdes($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valdes", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valdes);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valdes'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- archivo_plano_21
   function ajax_return_values_archivo_plano_21($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("archivo_plano_21", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->archivo_plano_21);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->archivo_plano_21, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_archivo_plano_21_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile] = $this->archivo_plano_21;
              $tmp_file_archivo_plano_21 = trim(NM_charset_to_utf8($this->archivo_plano_21));
              $tmp_icon_archivo_plano_21 = '';
              if ('' != $tmp_file_archivo_plano_21)
              {
                  $tmp_icon_archivo_plano_21 = $this->gera_icone($tmp_file_archivo_plano_21);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['archivo_plano_21'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('2', '" . $sTmpFile . "', 'control_promociones')\">" . $tmp_file_archivo_plano_21 . "</a>",
               'docIcon' => $tmp_icon_archivo_plano_21,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['archivo_plano_21_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- archivo_plano_costo
   function ajax_return_values_archivo_plano_costo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("archivo_plano_costo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->archivo_plano_costo);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->archivo_plano_costo, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_archivo_plano_costo_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile] = $this->archivo_plano_costo;
              $tmp_file_archivo_plano_costo = trim(NM_charset_to_utf8($this->archivo_plano_costo));
              $tmp_icon_archivo_plano_costo = '';
              if ('' != $tmp_file_archivo_plano_costo)
              {
                  $tmp_icon_archivo_plano_costo = $this->gera_icone($tmp_file_archivo_plano_costo);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['archivo_plano_costo'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('3', '" . $sTmpFile . "', 'control_promociones')\">" . $tmp_file_archivo_plano_costo . "</a>",
               'docIcon' => $tmp_icon_archivo_plano_costo,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['archivo_plano_costo_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- vc_busquedas
   function ajax_return_values_vc_busquedas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vc_busquedas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vc_busquedas);
              $aLookup = array();
              $this->_tmp_lookup_vc_busquedas = $this->vc_busquedas;

$aLookup[] = array(control_promociones_mob_pack_protect_string('1') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("ARTÍCULO")));
$aLookup[] = array(control_promociones_mob_pack_protect_string('2') => str_replace('<', '&lt;',control_promociones_mob_pack_protect_string("ARCHIVO PLANO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_busquedas'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_busquedas'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['vc_busquedas']) && !empty($this->NM_ajax_info['select_html']['vc_busquedas']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['vc_busquedas']);
          }
          $this->NM_ajax_info['fldList']['vc_busquedas'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => false,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['vc_busquedas']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['vc_busquedas']['valList'][$i] = control_promociones_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['vc_busquedas']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['vc_busquedas']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['vc_busquedas']['labList'] = $aLabel;
          }
   }

          //----- vc_articulos_1
   function ajax_return_values_vc_articulos_1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vc_articulos_1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vc_articulos_1);
              $aLookup = array();
              $this->_tmp_lookup_vc_articulos_1 = $this->vc_articulos_1;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_1");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->vc_articulos_1), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->vc_articulos_1)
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
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_1'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['vc_articulos_1'] = array(
                       'row'    => '',
               'type'    => 'select2_ac',
               'valList' => array($unformatted_value_vc_articulos_1),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['vc_articulos_1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['vc_articulos_1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['vc_articulos_1']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][control_promociones_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_vc_articulos_1))]) ? $aLookup[0][control_promociones_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_vc_articulos_1))] : "";
          $this->NM_ajax_info['fldList']['vc_articulos_1_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- vc_articulos_2
   function ajax_return_values_vc_articulos_2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vc_articulos_2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vc_articulos_2);
              $aLookup = array();
              $this->_tmp_lookup_vc_articulos_2 = $this->vc_articulos_2;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("vc_articulos_2");

   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1  " . $_SESSION['busqueda3'] . ") AND idarticulo = " . substr($this->Db->qstr($this->vc_articulos_2), 1, -1) . " ORDER BY Name_exp_2";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

   if ('' != $this->vc_articulos_2)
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
              $aLookup[] = array(control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', control_promociones_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_vc_articulos_2'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['vc_articulos_2'] = array(
                       'row'    => '',
               'type'    => 'select2_ac',
               'valList' => array($unformatted_value_vc_articulos_2),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['vc_articulos_2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['vc_articulos_2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['vc_articulos_2']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][control_promociones_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_vc_articulos_2))]) ? $aLookup[0][control_promociones_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_vc_articulos_2))] : "";
          $this->NM_ajax_info['fldList']['vc_articulos_2_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- vc_articulos_2_valor
   function ajax_return_values_vc_articulos_2_valor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vc_articulos_2_valor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vc_articulos_2_valor);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['vc_articulos_2_valor'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- vc_archivo_planos
   function ajax_return_values_vc_archivo_planos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vc_archivo_planos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vc_archivo_planos);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->vc_archivo_planos, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_vc_archivo_planos_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile] = $this->vc_archivo_planos;
              $tmp_file_vc_archivo_planos = trim(NM_charset_to_utf8($this->vc_archivo_planos));
              $tmp_icon_vc_archivo_planos = '';
              if ('' != $tmp_file_vc_archivo_planos)
              {
                  $tmp_icon_vc_archivo_planos = $this->gera_icone($tmp_file_vc_archivo_planos);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['vc_archivo_planos'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('1', '" . $sTmpFile . "', 'control_promociones')\">" . $tmp_file_vc_archivo_planos . "</a>",
               'docIcon' => $tmp_icon_vc_archivo_planos,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['vc_archivo_planos_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['upload_dir'][$fieldName][] = $newName;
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
function alerta_error($columna, $letra, $numero, $texto='está vacía')
{
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
  
$celda = $letra."".$numero;

$this->nm_mens_alert[] = "La columna $columna <strong>$texto</strong> celda: <strong>$celda</strong>, se debe corregir la celda indicada."; $this->nm_params_alert[] = ['type' => 'error']; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("La columna $columna <strong>$texto</strong> celda: <strong>$celda</strong>, se debe corregir la celda indicada.", ['type' => 'error']); }
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
}
function busqueda_onChange()
{
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
  
$original_dato1 = $this->dato1;
$this->dato1 = str_replace("@?@", ";", $this->dato1);
$original_dato2 = $this->dato2;
$this->dato2 = str_replace("@?@", ";", $this->dato2);
$original_tip_prom = $this->tip_prom;
$original_dato3 = $this->dato3;
$original_dato_aux = $this->dato_aux;
$this->dato_aux = str_replace("@?@", ";", $this->dato_aux);
$original_busqueda = $this->busqueda;
$original_archivo_plano = $this->archivo_plano;
$original_valdes = $this->valdes;
$original_archivo_plano_21 = $this->archivo_plano_21;
$original_archivo_plano_costo = $this->archivo_plano_costo;

$this->nmgp_cmp_hidden["dato1"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato1'] = 'off';
$this->nmgp_cmp_hidden["dato2"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato2'] = 'off';
if($this->tip_prom !=6){
	$this->nmgp_cmp_hidden["dato3"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato3'] = 'off';
}
$this->nmgp_cmp_hidden["dato_aux"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato_aux'] = 'off';

if($this->busqueda  == 1){
	$this->nmgp_cmp_hidden["dato_aux"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato_aux'] = 'on';
}
if($this->busqueda  == 2){
	$this->nmgp_cmp_hidden["dato1"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato1'] = 'on';
}
if($this->busqueda  == 3){
	$this->nmgp_cmp_hidden["dato2"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato2'] = 'on';
}
if($this->busqueda  == 4){
	$this->nmgp_cmp_hidden["dato3"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato3'] = 'on';
}

$this->nmgp_cmp_hidden["archivo_plano"] = "off"; $this->NM_ajax_info['fieldDisplay']['archivo_plano'] = 'off';
if($this->busqueda  == 6 && $this->tip_prom  == 1){
	$this->nmgp_cmp_hidden["archivo_plano"] = "on"; $this->NM_ajax_info['fieldDisplay']['archivo_plano'] = 'on';
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
} else if ($this->tip_prom  == 1) {
	$this->nmgp_cmp_hidden["valdes"] = "on"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'on';
}

$this->nmgp_cmp_hidden["archivo_plano_21"] = "off"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_21'] = 'off';
if($this->busqueda  == 6 && $this->tip_prom  == 7){
	$this->nmgp_cmp_hidden["archivo_plano_21"] = "on"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_21'] = 'on';
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
} else if($this->tip_prom  == 7) {
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
}

$this->nmgp_cmp_hidden["archivo_plano_costo"] = "off"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_costo'] = 'off';
if($this->busqueda  == 6 && $this->tip_prom  == 4){
	$this->nmgp_cmp_hidden["archivo_plano_costo"] = "on"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_costo'] = 'on';
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
} else if ($this->tip_prom  == 4) {
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
}



$modificado_dato1 = $this->dato1;
$modificado_dato2 = $this->dato2;
$modificado_tip_prom = $this->tip_prom;
$modificado_dato3 = $this->dato3;
$modificado_dato_aux = $this->dato_aux;
$modificado_busqueda = $this->busqueda;
$modificado_archivo_plano = $this->archivo_plano;
$modificado_valdes = $this->valdes;
$modificado_archivo_plano_21 = $this->archivo_plano_21;
$modificado_archivo_plano_costo = $this->archivo_plano_costo;
$this->nm_formatar_campos('dato1', 'dato2', 'tip_prom', 'dato3', 'dato_aux', 'busqueda', 'archivo_plano', 'valdes', 'archivo_plano_21', 'archivo_plano_costo');
if ($original_dato1 !== $modificado_dato1 || isset($this->nmgp_cmp_readonly['dato1']) || (isset($bFlagRead_dato1) && $bFlagRead_dato1))
{
    $this->ajax_return_values_dato1(true);
}
if ($original_dato2 !== $modificado_dato2 || isset($this->nmgp_cmp_readonly['dato2']) || (isset($bFlagRead_dato2) && $bFlagRead_dato2))
{
    $this->ajax_return_values_dato2(true);
}
if ($original_tip_prom !== $modificado_tip_prom || isset($this->nmgp_cmp_readonly['tip_prom']) || (isset($bFlagRead_tip_prom) && $bFlagRead_tip_prom))
{
    $this->ajax_return_values_tip_prom(true);
}
if ($original_dato3 !== $modificado_dato3 || isset($this->nmgp_cmp_readonly['dato3']) || (isset($bFlagRead_dato3) && $bFlagRead_dato3))
{
    $this->ajax_return_values_dato3(true);
}
if ($original_dato_aux !== $modificado_dato_aux || isset($this->nmgp_cmp_readonly['dato_aux']) || (isset($bFlagRead_dato_aux) && $bFlagRead_dato_aux))
{
    $this->ajax_return_values_dato_aux(true);
}
if ($original_busqueda !== $modificado_busqueda || isset($this->nmgp_cmp_readonly['busqueda']) || (isset($bFlagRead_busqueda) && $bFlagRead_busqueda))
{
    $this->ajax_return_values_busqueda(true);
}
if ($original_archivo_plano !== $modificado_archivo_plano || isset($this->nmgp_cmp_readonly['archivo_plano']) || (isset($bFlagRead_archivo_plano) && $bFlagRead_archivo_plano))
{
    $this->ajax_return_values_archivo_plano(true);
}
if ($original_valdes !== $modificado_valdes || isset($this->nmgp_cmp_readonly['valdes']) || (isset($bFlagRead_valdes) && $bFlagRead_valdes))
{
    $this->ajax_return_values_valdes(true);
}
if ($original_archivo_plano_21 !== $modificado_archivo_plano_21 || isset($this->nmgp_cmp_readonly['archivo_plano_21']) || (isset($bFlagRead_archivo_plano_21) && $bFlagRead_archivo_plano_21))
{
    $this->ajax_return_values_archivo_plano_21(true);
}
if ($original_archivo_plano_costo !== $modificado_archivo_plano_costo || isset($this->nmgp_cmp_readonly['archivo_plano_costo']) || (isset($bFlagRead_archivo_plano_costo) && $bFlagRead_archivo_plano_costo))
{
    $this->ajax_return_values_archivo_plano_costo(true);
}
$this->NM_ajax_info['event_field'] = 'busqueda';
control_promociones_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
}
function check_by($dato)
{
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
  
$key = array_keys($dato)[0];
$value = array_values($dato)[0];

$es_invalido = false;

switch($key) {

	case 'linea_negocio':
		 
      $nm_select = "SELECT codigoempresa FROM empresa WHERE codigoempresa = $value"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_ln = array();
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
                      $this->ds_ln[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_ln = false;
          $this->ds_ln_erro = $this->Db->ErrorMsg();
      } 
;
		$es_invalido = empty($this->ds_ln ) ? true : false;
		break;

	case 'ref_articulo':
		 
      $nm_select = "SELECT idarticulo FROM articulo WHERE referencia_anter = '$value'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verif_ref = array();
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
                      $this->ds_verif_ref[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verif_ref = false;
          $this->ds_verif_ref_erro = $this->Db->ErrorMsg();
      } 
;
		$es_invalido = empty($this->ds_verif_ref ) ? true : false;
		break;
		
	case 'ref_articulo_redimir':
		 
      $nm_select = "SELECT idarticulo FROM articulo WHERE referencia_anter = '$value'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_verif_ref = array();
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
                      $this->ds_verif_ref[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_verif_ref = false;
          $this->ds_verif_ref_erro = $this->Db->ErrorMsg();
      } 
;
		$es_invalido = empty($this->ds_verif_ref ) ? true : false;
		break;
	
	case 'valor_articulo_redimir':
		$es_invalido = $value <= 0 ? true : false;
		break;
	case 'valor_articulo':
		$es_invalido = (!empty($value) && $value <= 0) ? true : false;
		break;

}

return $es_invalido;
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
}
function dato3_onChange()
{
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
  
$original_dato3 = $this->dato3;
$original_promocion = $this->promocion;

if(!empty($this->dato3 )){
	$idd = $this->promocion ;
	$idarti = $this->dato3 ;
	 
      $nm_select = "SELECT sede FROM promociones WHERE id = $idd"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->my_d3 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->my_d3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->my_d3 = false;
          $this->my_d3_erro = $this->Db->ErrorMsg();
      } 
;
	$sedess = (empty($this->my_d3 )) ? 0 : count(explode(",",$this->my_d3[0][0]));
	$dii = (empty($this->my_d3 )) ? "" : explode(",",$this->my_d3[0][0]);
	for($z2=0; $z2 < $sedess; $z2++){
		$idaa = $dii[$z2];
		 
      $nm_select = "SELECT d.articulo FROM promociones_detalle d join promociones p on(p.id=d.id_pro) 
		WHERE p.tip_promo=6 AND d.articulo = $idarti AND p.estado = 1 and FIND_IN_SET($idaa,p.sede) > 0 limit 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->p_arti = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->p_arti[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->p_arti = false;
          $this->p_arti_erro = $this->Db->ErrorMsg();
      } 
;
		if(!empty($this->p_arti )){
			$this->dato3  = '';
			break;
		}
	}
}

$modificado_dato3 = $this->dato3;
$modificado_promocion = $this->promocion;
$this->nm_formatar_campos('dato3', 'promocion');
if ($original_dato3 !== $modificado_dato3 || isset($this->nmgp_cmp_readonly['dato3']) || (isset($bFlagRead_dato3) && $bFlagRead_dato3))
{
    $this->ajax_return_values_dato3(true);
}
if ($original_promocion !== $modificado_promocion || isset($this->nmgp_cmp_readonly['promocion']) || (isset($bFlagRead_promocion) && $bFlagRead_promocion))
{
    $this->ajax_return_values_promocion(true);
}
$this->NM_ajax_info['event_field'] = 'dato3';
control_promociones_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
}
function vc_busquedas_onClick()
{
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
  
$original_vc_busquedas = $this->vc_busquedas;
$original_vc_articulos_1 = $this->vc_articulos_1;
$original_vc_articulos_2 = $this->vc_articulos_2;
$original_vc_articulos_2_valor = $this->vc_articulos_2_valor;
$original_vc_archivo_planos = $this->vc_archivo_planos;

if ($this->vc_busquedas  == 1) {
	$this->nmgp_cmp_hidden["vc_articulos_1"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_1'] = 'on';
	$this->nmgp_cmp_hidden["vc_articulos_2"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2'] = 'on';
	$this->nmgp_cmp_hidden["vc_articulos_2_valor"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2_valor'] = 'on';
	$this->nmgp_cmp_hidden["vc_archivo_planos"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_archivo_planos'] = 'off';
} else {
	$this->vc_articulos_1  = '';
	$this->vc_articulos_2  = '';
	$this->vc_articulos_2_valor  = 0;
	
	$this->nmgp_cmp_hidden["vc_articulos_1"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_1'] = 'off';
	$this->nmgp_cmp_hidden["vc_articulos_2"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2'] = 'off';
	$this->nmgp_cmp_hidden["vc_articulos_2_valor"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2_valor'] = 'off';
	$this->nmgp_cmp_hidden["vc_archivo_planos"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_archivo_planos'] = 'on';
}

$modificado_vc_busquedas = $this->vc_busquedas;
$modificado_vc_articulos_1 = $this->vc_articulos_1;
$modificado_vc_articulos_2 = $this->vc_articulos_2;
$modificado_vc_articulos_2_valor = $this->vc_articulos_2_valor;
$modificado_vc_archivo_planos = $this->vc_archivo_planos;
$this->nm_formatar_campos('vc_busquedas', 'vc_articulos_1', 'vc_articulos_2', 'vc_articulos_2_valor', 'vc_archivo_planos');
if ($original_vc_busquedas !== $modificado_vc_busquedas || isset($this->nmgp_cmp_readonly['vc_busquedas']) || (isset($bFlagRead_vc_busquedas) && $bFlagRead_vc_busquedas))
{
    $this->ajax_return_values_vc_busquedas(true);
}
if ($original_vc_articulos_1 !== $modificado_vc_articulos_1 || isset($this->nmgp_cmp_readonly['vc_articulos_1']) || (isset($bFlagRead_vc_articulos_1) && $bFlagRead_vc_articulos_1))
{
    $this->ajax_return_values_vc_articulos_1(true);
}
if ($original_vc_articulos_2 !== $modificado_vc_articulos_2 || isset($this->nmgp_cmp_readonly['vc_articulos_2']) || (isset($bFlagRead_vc_articulos_2) && $bFlagRead_vc_articulos_2))
{
    $this->ajax_return_values_vc_articulos_2(true);
}
if ($original_vc_articulos_2_valor !== $modificado_vc_articulos_2_valor || isset($this->nmgp_cmp_readonly['vc_articulos_2_valor']) || (isset($bFlagRead_vc_articulos_2_valor) && $bFlagRead_vc_articulos_2_valor))
{
    $this->ajax_return_values_vc_articulos_2_valor(true);
}
if ($original_vc_archivo_planos !== $modificado_vc_archivo_planos || isset($this->nmgp_cmp_readonly['vc_archivo_planos']) || (isset($bFlagRead_vc_archivo_planos) && $bFlagRead_vc_archivo_planos))
{
    $this->ajax_return_values_vc_archivo_planos(true);
}
$this->NM_ajax_info['event_field'] = 'vc';
control_promociones_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              control_promociones_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
     $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sub_dir'][0]  = "";
     $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sub_dir'][1]  = "";
     $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sub_dir'][2]  = "";
     $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sub_dir'][3]  = "";
//-- 
   if ($this->archivo_plano != "" && $this->archivo_plano != "none")   
   { 
       $sTmpExtension = pathinfo($this->archivo_plano, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_archivo_plano = 'sc_archivo_plano_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile_archivo_plano] = $this->archivo_plano;
   } 
   if ($this->archivo_plano_21 != "" && $this->archivo_plano_21 != "none")   
   { 
       $sTmpExtension = pathinfo($this->archivo_plano_21, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_archivo_plano_21 = 'sc_archivo_plano_21_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile_archivo_plano_21] = $this->archivo_plano_21;
   } 
   if ($this->archivo_plano_costo != "" && $this->archivo_plano_costo != "none")   
   { 
       $sTmpExtension = pathinfo($this->archivo_plano_costo, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_archivo_plano_costo = 'sc_archivo_plano_costo_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile_archivo_plano_costo] = $this->archivo_plano_costo;
   } 
   if ($this->vc_archivo_planos != "" && $this->vc_archivo_planos != "none")   
   { 
       $sTmpExtension = pathinfo($this->vc_archivo_planos, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_vc_archivo_planos = 'sc_vc_archivo_planos_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones']['download_filenames'][$sTmpFile_vc_archivo_planos] = $this->vc_archivo_planos;
   } 
      if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1) 
      { 
          $nm_saida_global = $_SESSION['scriptcase']['nm_sc_retorno']; 
      } 
    if (!$this->NM_ajax_flag || !isset($this->nmgp_refresh_fields)) {
    $_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_archivo_plano = $this->archivo_plano;
    $original_archivo_plano_21 = $this->archivo_plano_21;
    $original_archivo_plano_costo = $this->archivo_plano_costo;
    $original_busqueda = $this->busqueda;
    $original_dato1 = $this->dato1;
    $original_dato2 = $this->dato2;
    $original_dato3 = $this->dato3;
    $original_dato_aux = $this->dato_aux;
    $original_promocion = $this->promocion;
    $original_tip_prom = $this->tip_prom;
    $original_valdes = $this->valdes;
    $original_vc_archivo_planos = $this->vc_archivo_planos;
    $original_vc_articulos_1 = $this->vc_articulos_1;
    $original_vc_articulos_2 = $this->vc_articulos_2;
    $original_vc_articulos_2_valor = $this->vc_articulos_2_valor;
    $original_vc_busquedas = $this->vc_busquedas;
}
if (!isset($this->sc_temp_dls)) {$this->sc_temp_dls = (isset($_SESSION['dls'])) ? $_SESSION['dls'] : "";}
  if ($this->tip_prom  == 8) {
	$this->Ini->nm_hidden_blocos[1] = "off"; $this->NM_ajax_info['blockDisplay']['1'] = 'off';
	$this->Ini->nm_hidden_blocos[2] = "on"; $this->NM_ajax_info['blockDisplay']['2'] = 'on';
} else {
	$this->Ini->nm_hidden_blocos[1] = "on"; $this->NM_ajax_info['blockDisplay']['1'] = 'on';
	$this->Ini->nm_hidden_blocos[2] = "off"; $this->NM_ajax_info['blockDisplay']['2'] = 'off';
}

if (empty($this->vc_busquedas ) || $this->vc_busquedas  == 1) {
	$this->nmgp_cmp_hidden["vc_articulos_1"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_1'] = 'on';
	$this->nmgp_cmp_hidden["vc_articulos_2"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2'] = 'on';
	$this->nmgp_cmp_hidden["vc_articulos_2_valor"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2_valor'] = 'on';
	$this->nmgp_cmp_hidden["vc_archivo_planos"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_archivo_planos'] = 'off';
} else {
	$this->nmgp_cmp_hidden["vc_articulos_1"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_1'] = 'off';
	$this->nmgp_cmp_hidden["vc_articulos_2"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2'] = 'off';
	$this->nmgp_cmp_hidden["vc_articulos_2_valor"] = "off"; $this->NM_ajax_info['fieldDisplay']['vc_articulos_2_valor'] = 'off';
	$this->nmgp_cmp_hidden["vc_archivo_planos"] = "on"; $this->NM_ajax_info['fieldDisplay']['vc_archivo_planos'] = 'on';
}


$this->sc_field_readonly("promocion", 'on');
$this->sc_field_readonly("tip_prom", 'on');

$this->nmgp_cmp_hidden["dato1"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato1'] = 'off';
$this->nmgp_cmp_hidden["dato2"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato2'] = 'off';

if($this->sc_temp_dls != 6){
	$this->nmgp_cmp_hidden["dato3"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato3'] = 'off';
}
$this->nmgp_cmp_hidden["dato_aux"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato_aux'] = 'off';

if($this->sc_temp_dls == 1 || $this->sc_temp_dls == 6 || $this->busqueda  != 6){
	$this->nmgp_cmp_hidden["valdes"] = "on"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'on';
}else{
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
}


$this->nmgp_cmp_hidden["dato1"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato1'] = 'off';
$this->nmgp_cmp_hidden["dato2"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato2'] = 'off';

if($this->tip_prom  != 6){
	$this->nmgp_cmp_hidden["dato3"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato3'] = 'off';
}

$this->nmgp_cmp_hidden["dato_aux"] = "off"; $this->NM_ajax_info['fieldDisplay']['dato_aux'] = 'off';

if($this->busqueda  == 1){
	$this->nmgp_cmp_hidden["dato_aux"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato_aux'] = 'on';
}

if($this->busqueda  == 2){
	$this->nmgp_cmp_hidden["dato1"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato1'] = 'on';
}

if($this->busqueda  == 3){
	$this->nmgp_cmp_hidden["dato2"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato2'] = 'on';
}

if($this->busqueda  == 4){
	$this->nmgp_cmp_hidden["dato3"] = "on"; $this->NM_ajax_info['fieldDisplay']['dato3'] = 'on';
}

$this->nmgp_cmp_hidden["archivo_plano"] = "off"; $this->NM_ajax_info['fieldDisplay']['archivo_plano'] = 'off';
if($this->busqueda  == 6 && $this->tip_prom  == 1){
	$this->nmgp_cmp_hidden["archivo_plano"] = "on"; $this->NM_ajax_info['fieldDisplay']['archivo_plano'] = 'on';
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
} elseif ($this->tip_prom  == 1) {
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
}

$this->nmgp_cmp_hidden["archivo_plano_21"] = "off"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_21'] = 'off';
if($this->busqueda  == 6 && $this->tip_prom  == 7){
	$this->nmgp_cmp_hidden["archivo_plano_21"] = "on"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_21'] = 'on';
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
} elseif ($this->tip_prom  == 7) {
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
}

$this->nmgp_cmp_hidden["archivo_plano_costo"] = "off"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_costo'] = 'off';
if($this->busqueda  == 6 && $this->tip_prom  == 4){
	$this->nmgp_cmp_hidden["archivo_plano_costo"] = "on"; $this->NM_ajax_info['fieldDisplay']['archivo_plano_costo'] = 'on';
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
} elseif ($this->tip_prom  == 4) {
	$this->nmgp_cmp_hidden["valdes"] = "off"; $this->NM_ajax_info['fieldDisplay']['valdes'] = 'off';
}
if (isset($this->sc_temp_dls)) { $_SESSION['dls'] = $this->sc_temp_dls;}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_archivo_plano != $this->archivo_plano || (isset($bFlagRead_archivo_plano) && $bFlagRead_archivo_plano)))
    {
        $this->ajax_return_values_archivo_plano(true);
    }
    if (($original_archivo_plano_21 != $this->archivo_plano_21 || (isset($bFlagRead_archivo_plano_21) && $bFlagRead_archivo_plano_21)))
    {
        $this->ajax_return_values_archivo_plano_21(true);
    }
    if (($original_archivo_plano_costo != $this->archivo_plano_costo || (isset($bFlagRead_archivo_plano_costo) && $bFlagRead_archivo_plano_costo)))
    {
        $this->ajax_return_values_archivo_plano_costo(true);
    }
    if (($original_busqueda != $this->busqueda || (isset($bFlagRead_busqueda) && $bFlagRead_busqueda)))
    {
        $this->ajax_return_values_busqueda(true);
    }
    if (($original_dato1 != $this->dato1 || (isset($bFlagRead_dato1) && $bFlagRead_dato1)))
    {
        $this->ajax_return_values_dato1(true);
    }
    if (($original_dato2 != $this->dato2 || (isset($bFlagRead_dato2) && $bFlagRead_dato2)))
    {
        $this->ajax_return_values_dato2(true);
    }
    if (($original_dato3 != $this->dato3 || (isset($bFlagRead_dato3) && $bFlagRead_dato3)))
    {
        $this->ajax_return_values_dato3(true);
    }
    if (($original_dato_aux != $this->dato_aux || (isset($bFlagRead_dato_aux) && $bFlagRead_dato_aux)))
    {
        $this->ajax_return_values_dato_aux(true);
    }
    if (($original_promocion != $this->promocion || (isset($bFlagRead_promocion) && $bFlagRead_promocion)))
    {
        $this->ajax_return_values_promocion(true);
    }
    if (($original_tip_prom != $this->tip_prom || (isset($bFlagRead_tip_prom) && $bFlagRead_tip_prom)))
    {
        $this->ajax_return_values_tip_prom(true);
    }
    if (($original_valdes != $this->valdes || (isset($bFlagRead_valdes) && $bFlagRead_valdes)))
    {
        $this->ajax_return_values_valdes(true);
    }
    if (($original_vc_archivo_planos != $this->vc_archivo_planos || (isset($bFlagRead_vc_archivo_planos) && $bFlagRead_vc_archivo_planos)))
    {
        $this->ajax_return_values_vc_archivo_planos(true);
    }
    if (($original_vc_articulos_1 != $this->vc_articulos_1 || (isset($bFlagRead_vc_articulos_1) && $bFlagRead_vc_articulos_1)))
    {
        $this->ajax_return_values_vc_articulos_1(true);
    }
    if (($original_vc_articulos_2 != $this->vc_articulos_2 || (isset($bFlagRead_vc_articulos_2) && $bFlagRead_vc_articulos_2)))
    {
        $this->ajax_return_values_vc_articulos_2(true);
    }
    if (($original_vc_articulos_2_valor != $this->vc_articulos_2_valor || (isset($bFlagRead_vc_articulos_2_valor) && $bFlagRead_vc_articulos_2_valor)))
    {
        $this->ajax_return_values_vc_articulos_2_valor(true);
    }
    if (($original_vc_busquedas != $this->vc_busquedas || (isset($bFlagRead_vc_busquedas) && $bFlagRead_vc_busquedas)))
    {
        $this->ajax_return_values_vc_busquedas(true);
    }
}
$_SESSION['scriptcase']['control_promociones_mob']['contr_erro'] = 'off'; 
    }
    if (!empty($this->Campos_Mens_erro)) 
    {
        $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
    }
    $this->nm_guardar_campos();
    $this->nm_formatar_campos();
        $this->initFormPages();
    include_once("control_promociones_mob_form0.php");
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['csrf_token'];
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

   function Form_lookup_promocion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM promociones  ORDER BY descripcion";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_promocion'][] = $rs->fields[0];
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
   function Form_lookup_tip_prom()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "PORCENTAJE?#?1?#?N?@?";
       $nmgp_def_dados .= "OBSEQUIO (COBRO DE IVA)?#?2?#?N?@?";
       $nmgp_def_dados .= "OBSEQUIO SIN IVA?#?3?#?N?@?";
       $nmgp_def_dados .= "2x1?#?7?#?N?@?";
       $nmgp_def_dados .= "VENTAS CRUZADAS?#?8?#?N?@?";
       $nmgp_def_dados .= "MENOR AL COSTO?#?4?#?N?@?";
       $nmgp_def_dados .= "FIDELIZACIÓN PRODUCTOS?#?6?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_busqueda()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "CATEGORIAS?#?1?#?N?@?";
       $nmgp_def_dados .= "SUBCATEGORIA?#?2?#?N?@?";
       $nmgp_def_dados .= "MARCA?#?3?#?N?@?";
       $nmgp_def_dados .= "ARTICULO?#?4?#?N?@?";
       $nmgp_def_dados .= "TODOS?#?5?#?N?@?";
       $nmgp_def_dados .= "ARCHIVO PLANO?#?6?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_dato_aux()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato_aux'][] = $rs->fields[0];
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
   function Form_lookup_dato1()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  WHERE linea_negocio = " . $_SESSION['usr_empresa'] . " ORDER BY nombre";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato1'][] = $rs->fields[0];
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
   function Form_lookup_dato2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'] = array(); 
    }

   $old_value_dato3 = $this->dato3;
   $old_value_valdes = $this->valdes;
   $old_value_vc_articulos_1 = $this->vc_articulos_1;
   $old_value_vc_articulos_2 = $this->vc_articulos_2;
   $old_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;
   $this->nm_tira_formatacao();


   $unformatted_value_dato3 = $this->dato3;
   $unformatted_value_valdes = $this->valdes;
   $unformatted_value_vc_articulos_1 = $this->vc_articulos_1;
   $unformatted_value_vc_articulos_2 = $this->vc_articulos_2;
   $unformatted_value_vc_articulos_2_valor = $this->vc_articulos_2_valor;

   $dato1_val_str = "''";
   if (!empty($this->dato1))
   {
       if (is_array($this->dato1))
       {
           $Tmp_array = $this->dato1;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato1);
       }
       $dato1_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato1_val_str)
          {
             $dato1_val_str .= ", ";
          }
          $dato1_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato2_val_str = "''";
   if (!empty($this->dato2))
   {
       if (is_array($this->dato2))
       {
           $Tmp_array = $this->dato2;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato2);
       }
       $dato2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato2_val_str)
          {
             $dato2_val_str .= ", ";
          }
          $dato2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $dato_aux_val_str = "''";
   if (!empty($this->dato_aux))
   {
       if (is_array($this->dato_aux))
       {
           $Tmp_array = $this->dato_aux;
       }
       else
       {
           $Tmp_array = explode(";", $this->dato_aux);
       }
       $dato_aux_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dato_aux_val_str)
          {
             $dato_aux_val_str .= ", ";
          }
          $dato_aux_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->dato3 = $old_value_dato3;
   $this->valdes = $old_value_valdes;
   $this->vc_articulos_1 = $old_value_vc_articulos_1;
   $this->vc_articulos_2 = $old_value_vc_articulos_2;
   $this->vc_articulos_2_valor = $old_value_vc_articulos_2_valor;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['Lookup_dato2'][] = $rs->fields[0];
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
   function Form_lookup_vc_busquedas()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "ARTÍCULO?#?1?#?S?@?";
       $nmgp_def_dados .= "ARCHIVO PLANO?#?2?#?N?@?";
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
       $nmgp_saida_form = "control_promociones_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "control_promociones_mob_fim.php";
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
       control_promociones_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['masterValue']);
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
               $tmp_parms .= $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob'][substr($val, 1, -1)];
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
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opcao'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['opc_ant'] = "";
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_promociones_mob']['retorno_edit'] = "";
   }
   $nm_target_form = (empty($nm_target)) ? "_self" : $nm_target;
   if (strtolower(substr($nm_apl_dest, -4)) != ".php" && (strtolower(substr($nm_apl_dest, 0, 7)) == "http://" || strtolower(substr($nm_apl_dest, 0, 8)) == "https://" || strtolower(substr($nm_apl_dest, 0, 3)) == "../"))
   {
       if ($this->NM_ajax_flag)
       {
           $this->NM_ajax_info['redir']['metodo'] = 'location';
           $this->NM_ajax_info['redir']['action'] = $nm_apl_dest;
           $this->NM_ajax_info['redir']['target'] = $nm_target_form;
           control_promociones_mob_pack_ajax_response();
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
       control_promociones_mob_pack_ajax_response();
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

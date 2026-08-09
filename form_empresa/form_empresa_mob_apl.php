<?php
//
class form_empresa_mob_apl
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
   var $codigoempresa;
   var $razonsocial;
   var $nomcomercial;
   var $replegal;
   var $direccion;
   var $municipio;
   var $departamento;
   var $telempresa;
   var $correo;
   var $prefijo;
   var $pagina;
   var $logo;
   var $logo_scfile_name;
   var $logo_ul_name;
   var $logo_scfile_type;
   var $logo_ul_type;
   var $logo_limpa;
   var $logo_salva;
   var $out_logo;
   var $out1_logo;
   var $nombrecompra;
   var $correocompras;
   var $movil;
   var $compras_consumo;
   var $correcomprasconsumo;
   var $vigencia_coti;
   var $id_matriz;
   var $id_matriz_1;
   var $vig_fact_credito;
   var $actividad_economica;
   var $anticipo_cree;
   var $retencion_cree;
   var $retencion_cree_1;
   var $propina;
   var $redondear;
   var $redondear_1;
   var $pie_facturapdf;
   var $pie_facturapos;
   var $pie_cotizacion;
   var $calculo_rent;
   var $calculo_rent_1;
   var $traslado_sin_exi;
   var $traslado_sin_exi_1;
   var $precio_notadebito_prov;
   var $precio_notadebito_prov_1;
   var $parametro_devolucion;
   var $parametro_devolucion_1;
   var $param_inv_manual;
   var $param_inv_manual_1;
   var $refe_art;
   var $refe_art_1;
   var $pvp_x_sede;
   var $pvp_x_sede_1;
   var $resp_causacion1;
   var $resp_causacion1_1;
   var $resp_causacion2;
   var $resp_causacion2_1;
   var $lista_proveedor;
   var $lista_proveedor_1;
   var $deo_elect_formato_pdf;
   var $rentabilidad_con_impuestos;
   var $rentabilidad_con_impuestos_1;
   var $inv_precio_venta_unico;
   var $inv_precio_venta_unico_1;
   var $sol_bodegasal;
   var $sol_bodegasal_1;
   var $firma_salida;
   var $firma_salida_1;
   var $cont_manual;
   var $cont_manual_1;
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
          if (isset($this->NM_ajax_info['param']['actividad_economica']))
          {
              $this->actividad_economica = $this->NM_ajax_info['param']['actividad_economica'];
          }
          if (isset($this->NM_ajax_info['param']['anticipo_cree']))
          {
              $this->anticipo_cree = $this->NM_ajax_info['param']['anticipo_cree'];
          }
          if (isset($this->NM_ajax_info['param']['calculo_rent']))
          {
              $this->calculo_rent = $this->NM_ajax_info['param']['calculo_rent'];
          }
          if (isset($this->NM_ajax_info['param']['codigoempresa']))
          {
              $this->codigoempresa = $this->NM_ajax_info['param']['codigoempresa'];
          }
          if (isset($this->NM_ajax_info['param']['compras_consumo']))
          {
              $this->compras_consumo = $this->NM_ajax_info['param']['compras_consumo'];
          }
          if (isset($this->NM_ajax_info['param']['cont_manual']))
          {
              $this->cont_manual = $this->NM_ajax_info['param']['cont_manual'];
          }
          if (isset($this->NM_ajax_info['param']['correcomprasconsumo']))
          {
              $this->correcomprasconsumo = $this->NM_ajax_info['param']['correcomprasconsumo'];
          }
          if (isset($this->NM_ajax_info['param']['correo']))
          {
              $this->correo = $this->NM_ajax_info['param']['correo'];
          }
          if (isset($this->NM_ajax_info['param']['correocompras']))
          {
              $this->correocompras = $this->NM_ajax_info['param']['correocompras'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['deo_elect_formato_pdf']))
          {
              $this->deo_elect_formato_pdf = $this->NM_ajax_info['param']['deo_elect_formato_pdf'];
          }
          if (isset($this->NM_ajax_info['param']['departamento']))
          {
              $this->departamento = $this->NM_ajax_info['param']['departamento'];
          }
          if (isset($this->NM_ajax_info['param']['direccion']))
          {
              $this->direccion = $this->NM_ajax_info['param']['direccion'];
          }
          if (isset($this->NM_ajax_info['param']['firma_salida']))
          {
              $this->firma_salida = $this->NM_ajax_info['param']['firma_salida'];
          }
          if (isset($this->NM_ajax_info['param']['id_matriz']))
          {
              $this->id_matriz = $this->NM_ajax_info['param']['id_matriz'];
          }
          if (isset($this->NM_ajax_info['param']['inv_precio_venta_unico']))
          {
              $this->inv_precio_venta_unico = $this->NM_ajax_info['param']['inv_precio_venta_unico'];
          }
          if (isset($this->NM_ajax_info['param']['lista_proveedor']))
          {
              $this->lista_proveedor = $this->NM_ajax_info['param']['lista_proveedor'];
          }
          if (isset($this->NM_ajax_info['param']['logo']))
          {
              $this->logo = $this->NM_ajax_info['param']['logo'];
          }
          if (isset($this->NM_ajax_info['param']['logo_limpa']))
          {
              $this->logo_limpa = $this->NM_ajax_info['param']['logo_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['logo_salva']))
          {
              $this->logo_salva = $this->NM_ajax_info['param']['logo_salva'];
          }
          if (isset($this->NM_ajax_info['param']['logo_ul_name']))
          {
              $this->logo_ul_name = $this->NM_ajax_info['param']['logo_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['logo_ul_type']))
          {
              $this->logo_ul_type = $this->NM_ajax_info['param']['logo_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['movil']))
          {
              $this->movil = $this->NM_ajax_info['param']['movil'];
          }
          if (isset($this->NM_ajax_info['param']['municipio']))
          {
              $this->municipio = $this->NM_ajax_info['param']['municipio'];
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
          if (isset($this->NM_ajax_info['param']['nombrecompra']))
          {
              $this->nombrecompra = $this->NM_ajax_info['param']['nombrecompra'];
          }
          if (isset($this->NM_ajax_info['param']['nomcomercial']))
          {
              $this->nomcomercial = $this->NM_ajax_info['param']['nomcomercial'];
          }
          if (isset($this->NM_ajax_info['param']['pagina']))
          {
              $this->pagina = $this->NM_ajax_info['param']['pagina'];
          }
          if (isset($this->NM_ajax_info['param']['param_inv_manual']))
          {
              $this->param_inv_manual = $this->NM_ajax_info['param']['param_inv_manual'];
          }
          if (isset($this->NM_ajax_info['param']['parametro_devolucion']))
          {
              $this->parametro_devolucion = $this->NM_ajax_info['param']['parametro_devolucion'];
          }
          if (isset($this->NM_ajax_info['param']['pie_cotizacion']))
          {
              $this->pie_cotizacion = $this->NM_ajax_info['param']['pie_cotizacion'];
          }
          if (isset($this->NM_ajax_info['param']['pie_facturapdf']))
          {
              $this->pie_facturapdf = $this->NM_ajax_info['param']['pie_facturapdf'];
          }
          if (isset($this->NM_ajax_info['param']['pie_facturapos']))
          {
              $this->pie_facturapos = $this->NM_ajax_info['param']['pie_facturapos'];
          }
          if (isset($this->NM_ajax_info['param']['precio_notadebito_prov']))
          {
              $this->precio_notadebito_prov = $this->NM_ajax_info['param']['precio_notadebito_prov'];
          }
          if (isset($this->NM_ajax_info['param']['prefijo']))
          {
              $this->prefijo = $this->NM_ajax_info['param']['prefijo'];
          }
          if (isset($this->NM_ajax_info['param']['propina']))
          {
              $this->propina = $this->NM_ajax_info['param']['propina'];
          }
          if (isset($this->NM_ajax_info['param']['pvp_x_sede']))
          {
              $this->pvp_x_sede = $this->NM_ajax_info['param']['pvp_x_sede'];
          }
          if (isset($this->NM_ajax_info['param']['razonsocial']))
          {
              $this->razonsocial = $this->NM_ajax_info['param']['razonsocial'];
          }
          if (isset($this->NM_ajax_info['param']['redondear']))
          {
              $this->redondear = $this->NM_ajax_info['param']['redondear'];
          }
          if (isset($this->NM_ajax_info['param']['refe_art']))
          {
              $this->refe_art = $this->NM_ajax_info['param']['refe_art'];
          }
          if (isset($this->NM_ajax_info['param']['rentabilidad_con_impuestos']))
          {
              $this->rentabilidad_con_impuestos = $this->NM_ajax_info['param']['rentabilidad_con_impuestos'];
          }
          if (isset($this->NM_ajax_info['param']['replegal']))
          {
              $this->replegal = $this->NM_ajax_info['param']['replegal'];
          }
          if (isset($this->NM_ajax_info['param']['resp_causacion1']))
          {
              $this->resp_causacion1 = $this->NM_ajax_info['param']['resp_causacion1'];
          }
          if (isset($this->NM_ajax_info['param']['resp_causacion2']))
          {
              $this->resp_causacion2 = $this->NM_ajax_info['param']['resp_causacion2'];
          }
          if (isset($this->NM_ajax_info['param']['retencion_cree']))
          {
              $this->retencion_cree = $this->NM_ajax_info['param']['retencion_cree'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['sol_bodegasal']))
          {
              $this->sol_bodegasal = $this->NM_ajax_info['param']['sol_bodegasal'];
          }
          if (isset($this->NM_ajax_info['param']['telempresa']))
          {
              $this->telempresa = $this->NM_ajax_info['param']['telempresa'];
          }
          if (isset($this->NM_ajax_info['param']['traslado_sin_exi']))
          {
              $this->traslado_sin_exi = $this->NM_ajax_info['param']['traslado_sin_exi'];
          }
          if (isset($this->NM_ajax_info['param']['vig_fact_credito']))
          {
              $this->vig_fact_credito = $this->NM_ajax_info['param']['vig_fact_credito'];
          }
          if (isset($this->NM_ajax_info['param']['vigencia_coti']))
          {
              $this->vigencia_coti = $this->NM_ajax_info['param']['vigencia_coti'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['embutida_parms']);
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
                 nm_limpa_str_form_empresa_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new form_empresa_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empresa'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['form_empresa_mob']['upload_field_info']['logo'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'form_empresa_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(png)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '250',
          'upload_file_width'  => '250',
          'upload_file_aspect' => 'S',
          'upload_file_type'   => 'I',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_empresa_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['form_empresa_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_empresa_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_empresa_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('form_empresa_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['form_empresa_mob']['label'] = "ACTUALIZAR LINEA DE NEGOCIO";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "form_empresa_mob")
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



      $_SESSION['scriptcase']['error_icon']['form_empresa_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['form_empresa_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['logo_ul_name']) && '' != $this->NM_ajax_info['param']['logo_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_field_ul_name'][$this->logo_ul_name]))
          {
              $this->NM_ajax_info['param']['logo_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_field_ul_name'][$this->logo_ul_name];
          }
          $this->logo = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['logo_ul_name'];
          $this->logo_scfile_name = substr($this->NM_ajax_info['param']['logo_ul_name'], 12);
          $this->logo_scfile_type = $this->NM_ajax_info['param']['logo_ul_type'];
          $this->logo_ul_name = $this->NM_ajax_info['param']['logo_ul_name'];
          $this->logo_ul_type = $this->NM_ajax_info['param']['logo_ul_type'];
      }
      elseif (isset($this->logo_ul_name) && '' != $this->logo_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_field_ul_name'][$this->logo_ul_name]))
          {
              $this->logo_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_field_ul_name'][$this->logo_ul_name];
          }
          $this->logo = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->logo_ul_name;
          $this->logo_scfile_name = substr($this->logo_ul_name, 12);
          $this->logo_scfile_type = $this->logo_ul_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['goto']      = 'on';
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['form_empresa_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_empresa_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['form_empresa_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_form'];
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("form_empresa_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'form_empresa_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'form_empresa_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'form_empresa/form_empresa_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "form_empresa_mob_erro.class.php"); 
      }
      $this->Erro      = new form_empresa_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao']))
         { 
             if ($this->codigoempresa != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['form_empresa_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_form'];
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
      if (isset($this->codigoempresa)) { $this->nm_limpa_alfa($this->codigoempresa); }
      if (isset($this->razonsocial)) { $this->nm_limpa_alfa($this->razonsocial); }
      if (isset($this->nomcomercial)) { $this->nm_limpa_alfa($this->nomcomercial); }
      if (isset($this->replegal)) { $this->nm_limpa_alfa($this->replegal); }
      if (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
      if (isset($this->municipio)) { $this->nm_limpa_alfa($this->municipio); }
      if (isset($this->departamento)) { $this->nm_limpa_alfa($this->departamento); }
      if (isset($this->telempresa)) { $this->nm_limpa_alfa($this->telempresa); }
      if (isset($this->correo)) { $this->nm_limpa_alfa($this->correo); }
      if (isset($this->prefijo)) { $this->nm_limpa_alfa($this->prefijo); }
      if (isset($this->pagina)) { $this->nm_limpa_alfa($this->pagina); }
      if (isset($this->nombrecompra)) { $this->nm_limpa_alfa($this->nombrecompra); }
      if (isset($this->correocompras)) { $this->nm_limpa_alfa($this->correocompras); }
      if (isset($this->movil)) { $this->nm_limpa_alfa($this->movil); }
      if (isset($this->compras_consumo)) { $this->nm_limpa_alfa($this->compras_consumo); }
      if (isset($this->correcomprasconsumo)) { $this->nm_limpa_alfa($this->correcomprasconsumo); }
      if (isset($this->vigencia_coti)) { $this->nm_limpa_alfa($this->vigencia_coti); }
      if (isset($this->id_matriz)) { $this->nm_limpa_alfa($this->id_matriz); }
      if (isset($this->vig_fact_credito)) { $this->nm_limpa_alfa($this->vig_fact_credito); }
      if (isset($this->actividad_economica)) { $this->nm_limpa_alfa($this->actividad_economica); }
      if (isset($this->anticipo_cree)) { $this->nm_limpa_alfa($this->anticipo_cree); }
      if (isset($this->retencion_cree)) { $this->nm_limpa_alfa($this->retencion_cree); }
      if (isset($this->propina)) { $this->nm_limpa_alfa($this->propina); }
      if (isset($this->redondear)) { $this->nm_limpa_alfa($this->redondear); }
      if (isset($this->pie_facturapdf)) { $this->nm_limpa_alfa($this->pie_facturapdf); }
      if (isset($this->pie_facturapos)) { $this->nm_limpa_alfa($this->pie_facturapos); }
      if (isset($this->pie_cotizacion)) { $this->nm_limpa_alfa($this->pie_cotizacion); }
      if (isset($this->calculo_rent)) { $this->nm_limpa_alfa($this->calculo_rent); }
      if (isset($this->traslado_sin_exi)) { $this->nm_limpa_alfa($this->traslado_sin_exi); }
      if (isset($this->precio_notadebito_prov)) { $this->nm_limpa_alfa($this->precio_notadebito_prov); }
      if (isset($this->parametro_devolucion)) { $this->nm_limpa_alfa($this->parametro_devolucion); }
      if (isset($this->param_inv_manual)) { $this->nm_limpa_alfa($this->param_inv_manual); }
      if (isset($this->refe_art)) { $this->nm_limpa_alfa($this->refe_art); }
      if (isset($this->pvp_x_sede)) { $this->nm_limpa_alfa($this->pvp_x_sede); }
      if (isset($this->resp_causacion1)) { $this->nm_limpa_alfa($this->resp_causacion1); }
      if (isset($this->resp_causacion2)) { $this->nm_limpa_alfa($this->resp_causacion2); }
      if (isset($this->lista_proveedor)) { $this->nm_limpa_alfa($this->lista_proveedor); }
      if (isset($this->deo_elect_formato_pdf)) { $this->nm_limpa_alfa($this->deo_elect_formato_pdf); }
      if (isset($this->rentabilidad_con_impuestos)) { $this->nm_limpa_alfa($this->rentabilidad_con_impuestos); }
      if (isset($this->inv_precio_venta_unico)) { $this->nm_limpa_alfa($this->inv_precio_venta_unico); }
      if (isset($this->sol_bodegasal)) { $this->nm_limpa_alfa($this->sol_bodegasal); }
      if (isset($this->firma_salida)) { $this->nm_limpa_alfa($this->firma_salida); }
      if (isset($this->cont_manual)) { $this->nm_limpa_alfa($this->cont_manual); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- actividad_economica
      $this->field_config['actividad_economica']               = array();
      $this->field_config['actividad_economica']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['actividad_economica']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['actividad_economica']['symbol_dec'] = '';
      $this->field_config['actividad_economica']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['actividad_economica']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- departamento
      $this->field_config['departamento']               = array();
      $this->field_config['departamento']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['departamento']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['departamento']['symbol_dec'] = '';
      $this->field_config['departamento']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['departamento']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- municipio
      $this->field_config['municipio']               = array();
      $this->field_config['municipio']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['municipio']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['municipio']['symbol_dec'] = '';
      $this->field_config['municipio']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['municipio']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- vigencia_coti
      $this->field_config['vigencia_coti']               = array();
      $this->field_config['vigencia_coti']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['vigencia_coti']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['vigencia_coti']['symbol_dec'] = '';
      $this->field_config['vigencia_coti']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['vigencia_coti']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- vig_fact_credito
      $this->field_config['vig_fact_credito']               = array();
      $this->field_config['vig_fact_credito']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['vig_fact_credito']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['vig_fact_credito']['symbol_dec'] = '';
      $this->field_config['vig_fact_credito']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['vig_fact_credito']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- propina
      $this->field_config['propina']               = array();
      $this->field_config['propina']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['propina']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['propina']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_num'];
      $this->field_config['propina']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['propina']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- nombrecompra
      $this->field_config['nombrecompra']               = array();
      $this->field_config['nombrecompra']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['nombrecompra']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['nombrecompra']['symbol_dec'] = '';
      $this->field_config['nombrecompra']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['nombrecompra']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- compras_consumo
      $this->field_config['compras_consumo']               = array();
      $this->field_config['compras_consumo']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['compras_consumo']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['compras_consumo']['symbol_dec'] = '';
      $this->field_config['compras_consumo']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['compras_consumo']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- anticipo_cree
      $this->field_config['anticipo_cree']               = array();
      $this->field_config['anticipo_cree']['symbol_grp'] = '';
      $this->field_config['anticipo_cree']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['anticipo_cree']['symbol_dec'] = '';
      $this->field_config['anticipo_cree']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['anticipo_cree']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- codigoempresa
      $this->field_config['codigoempresa']               = array();
      $this->field_config['codigoempresa']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['codigoempresa']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['codigoempresa']['symbol_dec'] = '';
      $this->field_config['codigoempresa']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['codigoempresa']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Gera_log_access'] = false;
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
          if ('validate_id_matriz' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'id_matriz');
          }
          if ('validate_actividad_economica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'actividad_economica');
          }
          if ('validate_razonsocial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'razonsocial');
          }
          if ('validate_nomcomercial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nomcomercial');
          }
          if ('validate_direccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'direccion');
          }
          if ('validate_telempresa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'telempresa');
          }
          if ('validate_movil' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'movil');
          }
          if ('validate_replegal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'replegal');
          }
          if ('validate_correo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'correo');
          }
          if ('validate_pagina' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pagina');
          }
          if ('validate_departamento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'departamento');
          }
          if ('validate_municipio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'municipio');
          }
          if ('validate_prefijo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'prefijo');
          }
          if ('validate_logo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'logo');
          }
          if ('validate_vigencia_coti' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vigencia_coti');
          }
          if ('validate_vig_fact_credito' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vig_fact_credito');
          }
          if ('validate_pie_cotizacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pie_cotizacion');
          }
          if ('validate_pie_facturapdf' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pie_facturapdf');
          }
          if ('validate_pie_facturapos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pie_facturapos');
          }
          if ('validate_redondear' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'redondear');
          }
          if ('validate_pvp_x_sede' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pvp_x_sede');
          }
          if ('validate_refe_art' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'refe_art');
          }
          if ('validate_calculo_rent' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'calculo_rent');
          }
          if ('validate_rentabilidad_con_impuestos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'rentabilidad_con_impuestos');
          }
          if ('validate_traslado_sin_exi' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'traslado_sin_exi');
          }
          if ('validate_parametro_devolucion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'parametro_devolucion');
          }
          if ('validate_param_inv_manual' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'param_inv_manual');
          }
          if ('validate_precio_notadebito_prov' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'precio_notadebito_prov');
          }
          if ('validate_inv_precio_venta_unico' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'inv_precio_venta_unico');
          }
          if ('validate_propina' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'propina');
          }
          if ('validate_deo_elect_formato_pdf' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'deo_elect_formato_pdf');
          }
          if ('validate_sol_bodegasal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'sol_bodegasal');
          }
          if ('validate_firma_salida' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'firma_salida');
          }
          if ('validate_cont_manual' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cont_manual');
          }
          if ('validate_nombrecompra' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nombrecompra');
          }
          if ('validate_correocompras' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'correocompras');
          }
          if ('validate_lista_proveedor' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'lista_proveedor');
          }
          if ('validate_compras_consumo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'compras_consumo');
          }
          if ('validate_correcomprasconsumo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'correcomprasconsumo');
          }
          if ('validate_anticipo_cree' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'anticipo_cree');
          }
          if ('validate_retencion_cree' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'retencion_cree');
          }
          if ('validate_codigoempresa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codigoempresa');
          }
          if ('validate_resp_causacion1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_causacion1');
          }
          if ('validate_resp_causacion2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_causacion2');
          }
          form_empresa_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_compras_consumo_onchange' == $this->NM_ajax_opcao)
          {
              $this->compras_consumo_onChange();
          }
          if ('event_nombrecompra_onchange' == $this->NM_ajax_opcao)
          {
              $this->nombrecompra_onChange();
          }
          form_empresa_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('autocomp_municipio' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->municipio = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->municipio = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND nombremunicipio LIKE '%" . substr($this->Db->qstr($this->municipio), 1, -1) . "%' ORDER BY nombremunicipio";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio'][] = $rs->fields[0];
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
          if ('autocomp_departamento' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->departamento = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->departamento = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE nombre LIKE '%" . substr($this->Db->qstr($this->departamento), 1, -1) . "%' ORDER BY nombre";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento'][] = $rs->fields[0];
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
          if ('autocomp_nombrecompra' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->nombrecompra = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->nombrecompra = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("nombrecompra");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->nombrecompra), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) LIKE '%" . substr($this->Db->qstr($this->nombrecompra), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido LIKE '%" . substr($this->Db->qstr($this->nombrecompra), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->nombrecompra), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->nombrecompra), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->nombrecompra), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->nombrecompra), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'][] = $rs->fields[0];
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
          if ('autocomp_compras_consumo' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->compras_consumo = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->compras_consumo = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("compras_consumo");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->compras_consumo), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) LIKE '%" . substr($this->Db->qstr($this->compras_consumo), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido LIKE '%" . substr($this->Db->qstr($this->compras_consumo), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->compras_consumo), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido LIKE '%" . substr($this->Db->qstr($this->compras_consumo), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->compras_consumo), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido LIKE '%" . substr($this->Db->qstr($this->compras_consumo), 1, -1) . "%' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'][] = $rs->fields[0];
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
          if ('autocomp_actividad_economica' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->actividad_economica = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->actividad_economica = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("actividad_economica");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE codigo_ciiu + ' ' + descripcion_ciiu LIKE '%" . substr($this->Db->qstr($this->actividad_economica), 1, -1) . "%' ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' ', descripcion_ciiu) FROM actividad_economica WHERE concat(codigo_ciiu,' ', descripcion_ciiu) LIKE '%" . substr($this->Db->qstr($this->actividad_economica), 1, -1) . "%' ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu&' '&descripcion_ciiu FROM actividad_economica WHERE codigo_ciiu&' '&descripcion_ciiu LIKE '%" . substr($this->Db->qstr($this->actividad_economica), 1, -1) . "%' ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE codigo_ciiu||' '||descripcion_ciiu LIKE '%" . substr($this->Db->qstr($this->actividad_economica), 1, -1) . "%' ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE codigo_ciiu + ' ' + descripcion_ciiu LIKE '%" . substr($this->Db->qstr($this->actividad_economica), 1, -1) . "%' ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE codigo_ciiu||' '||descripcion_ciiu LIKE '%" . substr($this->Db->qstr($this->actividad_economica), 1, -1) . "%' ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   else
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE codigo_ciiu||' '||descripcion_ciiu LIKE '%" . substr($this->Db->qstr($this->actividad_economica), 1, -1) . "%' ORDER BY codigo_ciiu, descripcion_ciiu";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica'][] = $rs->fields[0];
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
          form_empresa_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->traslado_sin_exi))
          {
              $x = 0; 
              $this->traslado_sin_exi_1 = $this->traslado_sin_exi;
              $this->traslado_sin_exi = ""; 
              if ($this->traslado_sin_exi_1 != "") 
              { 
                  foreach ($this->traslado_sin_exi_1 as $dados_traslado_sin_exi_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->traslado_sin_exi .= ";";
                      } 
                      $this->traslado_sin_exi .= $dados_traslado_sin_exi_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->precio_notadebito_prov))
          {
              $x = 0; 
              $this->precio_notadebito_prov_1 = $this->precio_notadebito_prov;
              $this->precio_notadebito_prov = ""; 
              if ($this->precio_notadebito_prov_1 != "") 
              { 
                  foreach ($this->precio_notadebito_prov_1 as $dados_precio_notadebito_prov_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->precio_notadebito_prov .= ";";
                      } 
                      $this->precio_notadebito_prov .= $dados_precio_notadebito_prov_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->parametro_devolucion))
          {
              $x = 0; 
              $this->parametro_devolucion_1 = $this->parametro_devolucion;
              $this->parametro_devolucion = ""; 
              if ($this->parametro_devolucion_1 != "") 
              { 
                  foreach ($this->parametro_devolucion_1 as $dados_parametro_devolucion_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->parametro_devolucion .= ",";
                      } 
                      $this->parametro_devolucion .= $dados_parametro_devolucion_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->refe_art))
          {
              $x = 0; 
              $this->refe_art_1 = $this->refe_art;
              $this->refe_art = ""; 
              if ($this->refe_art_1 != "") 
              { 
                  foreach ($this->refe_art_1 as $dados_refe_art_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->refe_art .= ";";
                      } 
                      $this->refe_art .= $dados_refe_art_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->lista_proveedor))
          {
              $x = 0; 
              $this->lista_proveedor_1 = $this->lista_proveedor;
              $this->lista_proveedor = ""; 
              if ($this->lista_proveedor_1 != "") 
              { 
                  foreach ($this->lista_proveedor_1 as $dados_lista_proveedor_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->lista_proveedor .= ";";
                      } 
                      $this->lista_proveedor .= $dados_lista_proveedor_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->rentabilidad_con_impuestos))
          {
              $x = 0; 
              $this->rentabilidad_con_impuestos_1 = $this->rentabilidad_con_impuestos;
              $this->rentabilidad_con_impuestos = ""; 
              if ($this->rentabilidad_con_impuestos_1 != "") 
              { 
                  foreach ($this->rentabilidad_con_impuestos_1 as $dados_rentabilidad_con_impuestos_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->rentabilidad_con_impuestos .= ";";
                      } 
                      $this->rentabilidad_con_impuestos .= $dados_rentabilidad_con_impuestos_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->inv_precio_venta_unico))
          {
              $x = 0; 
              $this->inv_precio_venta_unico_1 = $this->inv_precio_venta_unico;
              $this->inv_precio_venta_unico = ""; 
              if ($this->inv_precio_venta_unico_1 != "") 
              { 
                  foreach ($this->inv_precio_venta_unico_1 as $dados_inv_precio_venta_unico_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->inv_precio_venta_unico .= ";";
                      } 
                      $this->inv_precio_venta_unico .= $dados_inv_precio_venta_unico_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->sol_bodegasal))
          {
              $x = 0; 
              $this->sol_bodegasal_1 = $this->sol_bodegasal;
              $this->sol_bodegasal = ""; 
              if ($this->sol_bodegasal_1 != "") 
              { 
                  foreach ($this->sol_bodegasal_1 as $dados_sol_bodegasal_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->sol_bodegasal .= ";";
                      } 
                      $this->sol_bodegasal .= $dados_sol_bodegasal_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->firma_salida))
          {
              $x = 0; 
              $this->firma_salida_1 = $this->firma_salida;
              $this->firma_salida = ""; 
              if ($this->firma_salida_1 != "") 
              { 
                  foreach ($this->firma_salida_1 as $dados_firma_salida_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->firma_salida .= ";";
                      } 
                      $this->firma_salida .= $dados_firma_salida_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->cont_manual))
          {
              $x = 0; 
              $this->cont_manual_1 = $this->cont_manual;
              $this->cont_manual = ""; 
              if ($this->cont_manual_1 != "") 
              { 
                  foreach ($this->cont_manual_1 as $dados_cont_manual_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->cont_manual .= ";";
                      } 
                      $this->cont_manual .= $dados_cont_manual_1;
                      $x++ ; 
                  } 
              } 
          } 
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              form_empresa_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  form_empresa_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          form_empresa_mob_pack_ajax_response();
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
          form_empresa_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "form_empresa_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("ACTUALIZAR LINEA DE NEGOCIO") ?></TITLE>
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
<form name="Fdown" method="get" action="form_empresa_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="form_empresa_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="form_empresa_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_empresa_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'form_empresa_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'form_empresa_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               form_empresa_mob_pack_ajax_response();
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
           case 'id_matriz':
               return "Empresa matriz";
               break;
           case 'actividad_economica':
               return "Actividad Económica";
               break;
           case 'razonsocial':
               return "Razón Social";
               break;
           case 'nomcomercial':
               return "Nombre Comercial";
               break;
           case 'direccion':
               return "Dirección";
               break;
           case 'telempresa':
               return "Teléfono";
               break;
           case 'movil':
               return "Móvil";
               break;
           case 'replegal':
               return "Responsable";
               break;
           case 'correo':
               return "E-mail";
               break;
           case 'pagina':
               return "Pagina";
               break;
           case 'departamento':
               return "Departamento";
               break;
           case 'municipio':
               return "Municipio";
               break;
           case 'prefijo':
               return "Prefijo";
               break;
           case 'logo':
               return "Logo";
               break;
           case 'vigencia_coti':
               return "Vigencia cotización (días)";
               break;
           case 'vig_fact_credito':
               return "Vigencia Factura a Crédito (días)";
               break;
           case 'pie_cotizacion':
               return "Texto pie cotización";
               break;
           case 'pie_facturapdf':
               return "Texto pie de factura pdf";
               break;
           case 'pie_facturapos':
               return "Texto pie de factura pos (tirilla)";
               break;
           case 'redondear':
               return "Aprox. Precios de Venta";
               break;
           case 'pvp_x_sede':
               return "Precio de venta al publico";
               break;
           case 'refe_art':
               return "Opciones Tirilla de venta";
               break;
           case 'calculo_rent':
               return "Calculo Rentabilidad";
               break;
           case 'rentabilidad_con_impuestos':
               return "";
               break;
           case 'traslado_sin_exi':
               return "Opciones de Traslado de Mercancía";
               break;
           case 'parametro_devolucion':
               return "Tipo devolución venta";
               break;
           case 'param_inv_manual':
               return "Método de contabilizar ajuste inventario manual";
               break;
           case 'precio_notadebito_prov':
               return "Deshabilitar campo Valor en  Nota Debito Factura  Proveedor";
               break;
           case 'inv_precio_venta_unico':
               return "¿Precio Venta unico para todas las sedes?";
               break;
           case 'propina':
               return "Porcentaje de propina (%)";
               break;
           case 'deo_elect_formato_pdf':
               return "Usar formato PDF de:";
               break;
           case 'sol_bodegasal':
               return "Solicitud Obligatoria en salida de materiales";
               break;
           case 'firma_salida':
               return "Nombre y Firma  obligatoria en salida de materiales";
               break;
           case 'cont_manual':
               return "Causación - Contabilidad  Manual ";
               break;
           case 'nombrecompra':
               return "Responsable";
               break;
           case 'correocompras':
               return "E-mail";
               break;
           case 'lista_proveedor':
               return "";
               break;
           case 'compras_consumo':
               return "Responsable";
               break;
           case 'correcomprasconsumo':
               return "E-mail";
               break;
           case 'anticipo_cree':
               return "Cuenta Anticipo Renta";
               break;
           case 'retencion_cree':
               return "Cuenta Retención Renta";
               break;
           case 'codigoempresa':
               return "Codigo";
               break;
           case 'resp_causacion1':
               return "Resp Causación 1";
               break;
           case 'resp_causacion2':
               return "Resp Causación 2";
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
              if (!isset($this->NM_ajax_info['errList']['geral_form_empresa_mob']) || !is_array($this->NM_ajax_info['errList']['geral_form_empresa_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_form_empresa_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_form_empresa_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'id_matriz' == $filtro)
        $this->ValidateField_id_matriz($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'actividad_economica' == $filtro)
        $this->ValidateField_actividad_economica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'razonsocial' == $filtro)
        $this->ValidateField_razonsocial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nomcomercial' == $filtro)
        $this->ValidateField_nomcomercial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'direccion' == $filtro)
        $this->ValidateField_direccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'telempresa' == $filtro)
        $this->ValidateField_telempresa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'movil' == $filtro)
        $this->ValidateField_movil($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'replegal' == $filtro)
        $this->ValidateField_replegal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'correo' == $filtro)
        $this->ValidateField_correo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pagina' == $filtro)
        $this->ValidateField_pagina($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'departamento' == $filtro)
        $this->ValidateField_departamento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'municipio' == $filtro)
        $this->ValidateField_municipio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'prefijo' == $filtro)
        $this->ValidateField_prefijo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'logo' == $filtro)
        $this->ValidateField_logo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vigencia_coti' == $filtro)
        $this->ValidateField_vigencia_coti($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vig_fact_credito' == $filtro)
        $this->ValidateField_vig_fact_credito($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pie_cotizacion' == $filtro)
        $this->ValidateField_pie_cotizacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pie_facturapdf' == $filtro)
        $this->ValidateField_pie_facturapdf($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pie_facturapos' == $filtro)
        $this->ValidateField_pie_facturapos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'redondear' == $filtro)
        $this->ValidateField_redondear($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pvp_x_sede' == $filtro)
        $this->ValidateField_pvp_x_sede($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'refe_art' == $filtro)
        $this->ValidateField_refe_art($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'calculo_rent' == $filtro)
        $this->ValidateField_calculo_rent($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'rentabilidad_con_impuestos' == $filtro)
        $this->ValidateField_rentabilidad_con_impuestos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'traslado_sin_exi' == $filtro)
        $this->ValidateField_traslado_sin_exi($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'parametro_devolucion' == $filtro)
        $this->ValidateField_parametro_devolucion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'param_inv_manual' == $filtro)
        $this->ValidateField_param_inv_manual($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'precio_notadebito_prov' == $filtro)
        $this->ValidateField_precio_notadebito_prov($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'inv_precio_venta_unico' == $filtro)
        $this->ValidateField_inv_precio_venta_unico($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'propina' == $filtro)
        $this->ValidateField_propina($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'deo_elect_formato_pdf' == $filtro)
        $this->ValidateField_deo_elect_formato_pdf($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'sol_bodegasal' == $filtro)
        $this->ValidateField_sol_bodegasal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'firma_salida' == $filtro)
        $this->ValidateField_firma_salida($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cont_manual' == $filtro)
        $this->ValidateField_cont_manual($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nombrecompra' == $filtro)
        $this->ValidateField_nombrecompra($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'correocompras' == $filtro)
        $this->ValidateField_correocompras($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'lista_proveedor' == $filtro)
        $this->ValidateField_lista_proveedor($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'compras_consumo' == $filtro)
        $this->ValidateField_compras_consumo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'correcomprasconsumo' == $filtro)
        $this->ValidateField_correcomprasconsumo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'anticipo_cree' == $filtro)
        $this->ValidateField_anticipo_cree($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'retencion_cree' == $filtro)
        $this->ValidateField_retencion_cree($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'codigoempresa' == $filtro)
        $this->ValidateField_codigoempresa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_causacion1' == $filtro)
        $this->ValidateField_resp_causacion1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_causacion2' == $filtro)
        $this->ValidateField_resp_causacion2($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_id_matriz(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->id_matriz == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['id_matriz']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['id_matriz'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Empresa matriz" ; 
          if (!isset($Campos_Erros['id_matriz']))
          {
              $Campos_Erros['id_matriz'] = array();
          }
          $Campos_Erros['id_matriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['id_matriz']) || !is_array($this->NM_ajax_info['errList']['id_matriz']))
          {
              $this->NM_ajax_info['errList']['id_matriz'] = array();
          }
          $this->NM_ajax_info['errList']['id_matriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->id_matriz) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']) && !in_array($this->id_matriz, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['id_matriz']))
              {
                  $Campos_Erros['id_matriz'] = array();
              }
              $Campos_Erros['id_matriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['id_matriz']) || !is_array($this->NM_ajax_info['errList']['id_matriz']))
              {
                  $this->NM_ajax_info['errList']['id_matriz'] = array();
              }
              $this->NM_ajax_info['errList']['id_matriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'id_matriz';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_id_matriz

    function ValidateField_actividad_economica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->actividad_economica, $this->field_config['actividad_economica']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->actividad_economica != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->actividad_economica) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Actividad Económica: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['actividad_economica']))
                  {
                      $Campos_Erros['actividad_economica'] = array();
                  }
                  $Campos_Erros['actividad_economica'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['actividad_economica']) || !is_array($this->NM_ajax_info['errList']['actividad_economica']))
                  {
                      $this->NM_ajax_info['errList']['actividad_economica'] = array();
                  }
                  $this->NM_ajax_info['errList']['actividad_economica'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->actividad_economica, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Actividad Económica; " ; 
                  if (!isset($Campos_Erros['actividad_economica']))
                  {
                      $Campos_Erros['actividad_economica'] = array();
                  }
                  $Campos_Erros['actividad_economica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['actividad_economica']) || !is_array($this->NM_ajax_info['errList']['actividad_economica']))
                  {
                      $this->NM_ajax_info['errList']['actividad_economica'] = array();
                  }
                  $this->NM_ajax_info['errList']['actividad_economica'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['actividad_economica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['actividad_economica'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Actividad Económica" ; 
              if (!isset($Campos_Erros['actividad_economica']))
              {
                  $Campos_Erros['actividad_economica'] = array();
              }
              $Campos_Erros['actividad_economica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['actividad_economica']) || !is_array($this->NM_ajax_info['errList']['actividad_economica']))
                  {
                      $this->NM_ajax_info['errList']['actividad_economica'] = array();
                  }
                  $this->NM_ajax_info['errList']['actividad_economica'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'actividad_economica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_actividad_economica

    function ValidateField_razonsocial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['razonsocial']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['razonsocial'] == "on")) 
      { 
          if ($this->razonsocial == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Razón Social" ; 
              if (!isset($Campos_Erros['razonsocial']))
              {
                  $Campos_Erros['razonsocial'] = array();
              }
              $Campos_Erros['razonsocial'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['razonsocial']) || !is_array($this->NM_ajax_info['errList']['razonsocial']))
                  {
                      $this->NM_ajax_info['errList']['razonsocial'] = array();
                  }
                  $this->NM_ajax_info['errList']['razonsocial'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->razonsocial) > 100) 
          { 
              $hasError = true;
              $Campos_Crit .= "Razón Social " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['razonsocial']))
              {
                  $Campos_Erros['razonsocial'] = array();
              }
              $Campos_Erros['razonsocial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['razonsocial']) || !is_array($this->NM_ajax_info['errList']['razonsocial']))
              {
                  $this->NM_ajax_info['errList']['razonsocial'] = array();
              }
              $this->NM_ajax_info['errList']['razonsocial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 100 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'razonsocial';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_razonsocial

    function ValidateField_nomcomercial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nomcomercial) > 40) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre Comercial " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nomcomercial']))
              {
                  $Campos_Erros['nomcomercial'] = array();
              }
              $Campos_Erros['nomcomercial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nomcomercial']) || !is_array($this->NM_ajax_info['errList']['nomcomercial']))
              {
                  $this->NM_ajax_info['errList']['nomcomercial'] = array();
              }
              $this->NM_ajax_info['errList']['nomcomercial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nomcomercial';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nomcomercial

    function ValidateField_direccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['direccion'] == "on")) 
      { 
          if ($this->direccion == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Dirección" ; 
              if (!isset($Campos_Erros['direccion']))
              {
                  $Campos_Erros['direccion'] = array();
              }
              $Campos_Erros['direccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['direccion']) || !is_array($this->NM_ajax_info['errList']['direccion']))
                  {
                      $this->NM_ajax_info['errList']['direccion'] = array();
                  }
                  $this->NM_ajax_info['errList']['direccion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->direccion) > 40) 
          { 
              $hasError = true;
              $Campos_Crit .= "Dirección " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['direccion']))
              {
                  $Campos_Erros['direccion'] = array();
              }
              $Campos_Erros['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['direccion']) || !is_array($this->NM_ajax_info['errList']['direccion']))
              {
                  $this->NM_ajax_info['errList']['direccion'] = array();
              }
              $this->NM_ajax_info['errList']['direccion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'direccion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_direccion

    function ValidateField_telempresa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['telempresa']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['telempresa'] == "on")) 
      { 
          if ($this->telempresa == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Teléfono" ; 
              if (!isset($Campos_Erros['telempresa']))
              {
                  $Campos_Erros['telempresa'] = array();
              }
              $Campos_Erros['telempresa'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['telempresa']) || !is_array($this->NM_ajax_info['errList']['telempresa']))
                  {
                      $this->NM_ajax_info['errList']['telempresa'] = array();
                  }
                  $this->NM_ajax_info['errList']['telempresa'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->telempresa) > 12) 
          { 
              $hasError = true;
              $Campos_Crit .= "Teléfono " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 12 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['telempresa']))
              {
                  $Campos_Erros['telempresa'] = array();
              }
              $Campos_Erros['telempresa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 12 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['telempresa']) || !is_array($this->NM_ajax_info['errList']['telempresa']))
              {
                  $this->NM_ajax_info['errList']['telempresa'] = array();
              }
              $this->NM_ajax_info['errList']['telempresa'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 12 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
      $Teste_trab = "01234567890123456789";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8")
      {
          $Teste_trab = NM_conv_charset($Teste_trab, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
;
      $Teste_trab = $Teste_trab . chr(10) . chr(13) ; 
      $Teste_compara = $this->telempresa ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $Teste_critica = 0 ; 
          for ($x = 0; $x < mb_strlen($this->telempresa, $_SESSION['scriptcase']['charset']); $x++) 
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
              $Campos_Crit .= "Teléfono " . $this->Ini->Nm_lang['lang_errm_ivch']; 
              if (!isset($Campos_Erros['telempresa']))
              {
                  $Campos_Erros['telempresa'] = array();
              }
              $Campos_Erros['telempresa'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
              if (!isset($this->NM_ajax_info['errList']['telempresa']) || !is_array($this->NM_ajax_info['errList']['telempresa']))
              {
                  $this->NM_ajax_info['errList']['telempresa'] = array();
              }
              $this->NM_ajax_info['errList']['telempresa'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'telempresa';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_telempresa

    function ValidateField_movil(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->movil) > 15) 
          { 
              $hasError = true;
              $Campos_Crit .= "Móvil " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['movil']))
              {
                  $Campos_Erros['movil'] = array();
              }
              $Campos_Erros['movil'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['movil']) || !is_array($this->NM_ajax_info['errList']['movil']))
              {
                  $this->NM_ajax_info['errList']['movil'] = array();
              }
              $this->NM_ajax_info['errList']['movil'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'movil';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_movil

    function ValidateField_replegal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->replegal = sc_strtoupper($this->replegal); 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->replegal) > 255) 
          { 
              $hasError = true;
              $Campos_Crit .= "Responsable " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['replegal']))
              {
                  $Campos_Erros['replegal'] = array();
              }
              $Campos_Erros['replegal'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['replegal']) || !is_array($this->NM_ajax_info['errList']['replegal']))
              {
                  $this->NM_ajax_info['errList']['replegal'] = array();
              }
              $this->NM_ajax_info['errList']['replegal'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 255 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'replegal';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_replegal

    function ValidateField_correo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->correo) != "")  
          { 
              if ($teste_validade->Email($this->correo) == false)  
              { 
                  $hasError = true;
                      $Campos_Crit .= "E-mail; " ; 
                  if (!isset($Campos_Erros['correo']))
                  {
                      $Campos_Erros['correo'] = array();
                  }
                  $Campos_Erros['correo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                      if (!isset($this->NM_ajax_info['errList']['correo']) || !is_array($this->NM_ajax_info['errList']['correo']))
                      {
                          $this->NM_ajax_info['errList']['correo'] = array();
                      }
                      $this->NM_ajax_info['errList']['correo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['correo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['correo'] == "on") 
          { 
              $hasError = true;
              $Campos_Falta[] = "E-mail" ; 
              if (!isset($Campos_Erros['correo']))
              {
                  $Campos_Erros['correo'] = array();
              }
              $Campos_Erros['correo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['correo']) || !is_array($this->NM_ajax_info['errList']['correo']))
                  {
                      $this->NM_ajax_info['errList']['correo'] = array();
                  }
                  $this->NM_ajax_info['errList']['correo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'correo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_correo

    function ValidateField_pagina(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->pagina) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'pagina';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_pagina

    function ValidateField_departamento(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->departamento, $this->field_config['departamento']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->departamento != '')  
          { 
              $iTestSize = 40;
              if (strlen($this->departamento) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Departamento: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['departamento']))
                  {
                      $Campos_Erros['departamento'] = array();
                  }
                  $Campos_Erros['departamento'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['departamento']) || !is_array($this->NM_ajax_info['errList']['departamento']))
                  {
                      $this->NM_ajax_info['errList']['departamento'] = array();
                  }
                  $this->NM_ajax_info['errList']['departamento'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->departamento, 40, 0, -0, 1.0E+40, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Departamento; " ; 
                  if (!isset($Campos_Erros['departamento']))
                  {
                      $Campos_Erros['departamento'] = array();
                  }
                  $Campos_Erros['departamento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['departamento']) || !is_array($this->NM_ajax_info['errList']['departamento']))
                  {
                      $this->NM_ajax_info['errList']['departamento'] = array();
                  }
                  $this->NM_ajax_info['errList']['departamento'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['departamento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['departamento'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Departamento" ; 
              if (!isset($Campos_Erros['departamento']))
              {
                  $Campos_Erros['departamento'] = array();
              }
              $Campos_Erros['departamento'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['departamento']) || !is_array($this->NM_ajax_info['errList']['departamento']))
                  {
                      $this->NM_ajax_info['errList']['departamento'] = array();
                  }
                  $this->NM_ajax_info['errList']['departamento'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'departamento';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_departamento

    function ValidateField_municipio(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->municipio, $this->field_config['municipio']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->municipio != '')  
          { 
              $iTestSize = 40;
              if (strlen($this->municipio) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Municipio: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['municipio']))
                  {
                      $Campos_Erros['municipio'] = array();
                  }
                  $Campos_Erros['municipio'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['municipio']) || !is_array($this->NM_ajax_info['errList']['municipio']))
                  {
                      $this->NM_ajax_info['errList']['municipio'] = array();
                  }
                  $this->NM_ajax_info['errList']['municipio'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->municipio, 40, 0, -0, 1.0E+40, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Municipio; " ; 
                  if (!isset($Campos_Erros['municipio']))
                  {
                      $Campos_Erros['municipio'] = array();
                  }
                  $Campos_Erros['municipio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['municipio']) || !is_array($this->NM_ajax_info['errList']['municipio']))
                  {
                      $this->NM_ajax_info['errList']['municipio'] = array();
                  }
                  $this->NM_ajax_info['errList']['municipio'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['municipio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['municipio'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Municipio" ; 
              if (!isset($Campos_Erros['municipio']))
              {
                  $Campos_Erros['municipio'] = array();
              }
              $Campos_Erros['municipio'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['municipio']) || !is_array($this->NM_ajax_info['errList']['municipio']))
                  {
                      $this->NM_ajax_info['errList']['municipio'] = array();
                  }
                  $this->NM_ajax_info['errList']['municipio'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'municipio';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_municipio

    function ValidateField_prefijo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      $this->prefijo = sc_strtoupper($this->prefijo); 
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['prefijo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['prefijo'] == "on")) 
      { 
          if ($this->prefijo == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Prefijo" ; 
              if (!isset($Campos_Erros['prefijo']))
              {
                  $Campos_Erros['prefijo'] = array();
              }
              $Campos_Erros['prefijo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['prefijo']) || !is_array($this->NM_ajax_info['errList']['prefijo']))
                  {
                      $this->NM_ajax_info['errList']['prefijo'] = array();
                  }
                  $this->NM_ajax_info['errList']['prefijo'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          } 
      } 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->prefijo) > 2) 
          { 
              $hasError = true;
              $Campos_Crit .= "Prefijo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 2 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['prefijo']))
              {
                  $Campos_Erros['prefijo'] = array();
              }
              $Campos_Erros['prefijo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 2 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['prefijo']) || !is_array($this->NM_ajax_info['errList']['prefijo']))
              {
                  $this->NM_ajax_info['errList']['prefijo'] = array();
              }
              $this->NM_ajax_info['errList']['prefijo'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 2 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
      $Teste_trab = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8")
      {
          $Teste_trab = NM_conv_charset($Teste_trab, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
;
      $Teste_trab = $Teste_trab . chr(10) . chr(13) ; 
      $Teste_compara = $this->prefijo ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          $Teste_critica = 0 ; 
          for ($x = 0; $x < mb_strlen($this->prefijo, $_SESSION['scriptcase']['charset']); $x++) 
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
              $Campos_Crit .= "Prefijo " . $this->Ini->Nm_lang['lang_errm_ivch']; 
              if (!isset($Campos_Erros['prefijo']))
              {
                  $Campos_Erros['prefijo'] = array();
              }
              $Campos_Erros['prefijo'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
              if (!isset($this->NM_ajax_info['errList']['prefijo']) || !is_array($this->NM_ajax_info['errList']['prefijo']))
              {
                  $this->NM_ajax_info['errList']['prefijo'] = array();
              }
              $this->NM_ajax_info['errList']['prefijo'][] = $this->Ini->Nm_lang['lang_errm_ivch'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'prefijo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_prefijo

    function ValidateField_logo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->logo;
            if ("" != $this->logo && "S" != $this->logo_limpa && !$teste_validade->ArqExtensao($this->logo, array('png')))
            {
                $hasError = true;
                $Campos_Crit .= "Logo: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['logo']))
                {
                    $Campos_Erros['logo'] = array();
                }
                $Campos_Erros['logo'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['logo']) || !is_array($this->NM_ajax_info['errList']['logo']))
                {
                    $this->NM_ajax_info['errList']['logo'] = array();
                }
                $this->NM_ajax_info['errList']['logo'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'logo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_logo

    function ValidateField_vigencia_coti(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->vigencia_coti, $this->field_config['vigencia_coti']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vigencia_coti != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->vigencia_coti) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vigencia cotización (días): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vigencia_coti']))
                  {
                      $Campos_Erros['vigencia_coti'] = array();
                  }
                  $Campos_Erros['vigencia_coti'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vigencia_coti']) || !is_array($this->NM_ajax_info['errList']['vigencia_coti']))
                  {
                      $this->NM_ajax_info['errList']['vigencia_coti'] = array();
                  }
                  $this->NM_ajax_info['errList']['vigencia_coti'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vigencia_coti, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vigencia cotización (días); " ; 
                  if (!isset($Campos_Erros['vigencia_coti']))
                  {
                      $Campos_Erros['vigencia_coti'] = array();
                  }
                  $Campos_Erros['vigencia_coti'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vigencia_coti']) || !is_array($this->NM_ajax_info['errList']['vigencia_coti']))
                  {
                      $this->NM_ajax_info['errList']['vigencia_coti'] = array();
                  }
                  $this->NM_ajax_info['errList']['vigencia_coti'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vigencia_coti']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vigencia_coti'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Vigencia cotización (días)" ; 
              if (!isset($Campos_Erros['vigencia_coti']))
              {
                  $Campos_Erros['vigencia_coti'] = array();
              }
              $Campos_Erros['vigencia_coti'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vigencia_coti']) || !is_array($this->NM_ajax_info['errList']['vigencia_coti']))
                  {
                      $this->NM_ajax_info['errList']['vigencia_coti'] = array();
                  }
                  $this->NM_ajax_info['errList']['vigencia_coti'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vigencia_coti';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vigencia_coti

    function ValidateField_vig_fact_credito(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      nm_limpa_numero($this->vig_fact_credito, $this->field_config['vig_fact_credito']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vig_fact_credito != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->vig_fact_credito) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vigencia Factura a Crédito (días): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vig_fact_credito']))
                  {
                      $Campos_Erros['vig_fact_credito'] = array();
                  }
                  $Campos_Erros['vig_fact_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vig_fact_credito']) || !is_array($this->NM_ajax_info['errList']['vig_fact_credito']))
                  {
                      $this->NM_ajax_info['errList']['vig_fact_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['vig_fact_credito'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vig_fact_credito, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Vigencia Factura a Crédito (días); " ; 
                  if (!isset($Campos_Erros['vig_fact_credito']))
                  {
                      $Campos_Erros['vig_fact_credito'] = array();
                  }
                  $Campos_Erros['vig_fact_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vig_fact_credito']) || !is_array($this->NM_ajax_info['errList']['vig_fact_credito']))
                  {
                      $this->NM_ajax_info['errList']['vig_fact_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['vig_fact_credito'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
           elseif (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vig_fact_credito']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vig_fact_credito'] == "on") 
           { 
              $hasError = true;
              $Campos_Falta[] = "Vigencia Factura a Crédito (días)" ; 
              if (!isset($Campos_Erros['vig_fact_credito']))
              {
                  $Campos_Erros['vig_fact_credito'] = array();
              }
              $Campos_Erros['vig_fact_credito'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['vig_fact_credito']) || !is_array($this->NM_ajax_info['errList']['vig_fact_credito']))
                  {
                      $this->NM_ajax_info['errList']['vig_fact_credito'] = array();
                  }
                  $this->NM_ajax_info['errList']['vig_fact_credito'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
           } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vig_fact_credito';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vig_fact_credito

    function ValidateField_pie_cotizacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->pie_cotizacion) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Texto pie cotización " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['pie_cotizacion']))
              {
                  $Campos_Erros['pie_cotizacion'] = array();
              }
              $Campos_Erros['pie_cotizacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['pie_cotizacion']) || !is_array($this->NM_ajax_info['errList']['pie_cotizacion']))
              {
                  $this->NM_ajax_info['errList']['pie_cotizacion'] = array();
              }
              $this->NM_ajax_info['errList']['pie_cotizacion'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'pie_cotizacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_pie_cotizacion

    function ValidateField_pie_facturapdf(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->pie_facturapdf) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Texto pie de factura pdf " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['pie_facturapdf']))
              {
                  $Campos_Erros['pie_facturapdf'] = array();
              }
              $Campos_Erros['pie_facturapdf'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['pie_facturapdf']) || !is_array($this->NM_ajax_info['errList']['pie_facturapdf']))
              {
                  $this->NM_ajax_info['errList']['pie_facturapdf'] = array();
              }
              $this->NM_ajax_info['errList']['pie_facturapdf'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'pie_facturapdf';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_pie_facturapdf

    function ValidateField_pie_facturapos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->pie_facturapos) > 32767) 
          { 
              $hasError = true;
              $Campos_Crit .= "Texto pie de factura pos (tirilla) " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['pie_facturapos']))
              {
                  $Campos_Erros['pie_facturapos'] = array();
              }
              $Campos_Erros['pie_facturapos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['pie_facturapos']) || !is_array($this->NM_ajax_info['errList']['pie_facturapos']))
              {
                  $this->NM_ajax_info['errList']['pie_facturapos'] = array();
              }
              $this->NM_ajax_info['errList']['pie_facturapos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 32767 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'pie_facturapos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_pie_facturapos

    function ValidateField_redondear(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->redondear == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'redondear';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_redondear

    function ValidateField_pvp_x_sede(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->pvp_x_sede == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->pvp_x_sede === "" || is_null($this->pvp_x_sede))  
      { 
          $this->pvp_x_sede = 0;
          $this->sc_force_zero[] = 'pvp_x_sede';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'pvp_x_sede';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_pvp_x_sede

    function ValidateField_refe_art(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->refe_art == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->refe_art))
          {
              $x = 0; 
              $this->refe_art_1 = array(); 
              foreach ($this->refe_art as $ind => $dados_refe_art_1 ) 
              {
                  if ($dados_refe_art_1 != "") 
                  {
                      $this->refe_art_1[] = $dados_refe_art_1;
                  } 
              } 
              $this->refe_art = ""; 
              foreach ($this->refe_art_1 as $dados_refe_art_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->refe_art .= ";";
                   } 
                   $this->refe_art .= $dados_refe_art_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'refe_art';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_refe_art

    function ValidateField_calculo_rent(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->calculo_rent == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['calculo_rent']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['calculo_rent'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "Calculo Rentabilidad" ;
          if (!isset($Campos_Erros['calculo_rent']))
          {
              $Campos_Erros['calculo_rent'] = array();
          }
          $Campos_Erros['calculo_rent'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['calculo_rent']) || !is_array($this->NM_ajax_info['errList']['calculo_rent']))
                  {
                      $this->NM_ajax_info['errList']['calculo_rent'] = array();
                  }
                  $this->NM_ajax_info['errList']['calculo_rent'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'calculo_rent';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_calculo_rent

    function ValidateField_rentabilidad_con_impuestos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->rentabilidad_con_impuestos == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->rentabilidad_con_impuestos))
          {
              $x = 0; 
              $this->rentabilidad_con_impuestos_1 = array(); 
              foreach ($this->rentabilidad_con_impuestos as $ind => $dados_rentabilidad_con_impuestos_1 ) 
              {
                  if ($dados_rentabilidad_con_impuestos_1 != "") 
                  {
                      $this->rentabilidad_con_impuestos_1[] = $dados_rentabilidad_con_impuestos_1;
                  } 
              } 
              $this->rentabilidad_con_impuestos = ""; 
              foreach ($this->rentabilidad_con_impuestos_1 as $dados_rentabilidad_con_impuestos_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->rentabilidad_con_impuestos .= ";";
                   } 
                   $this->rentabilidad_con_impuestos .= $dados_rentabilidad_con_impuestos_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->rentabilidad_con_impuestos === "" || is_null($this->rentabilidad_con_impuestos))  
      { 
          $this->rentabilidad_con_impuestos = 0;
          $this->sc_force_zero[] = 'rentabilidad_con_impuestos';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'rentabilidad_con_impuestos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_rentabilidad_con_impuestos

    function ValidateField_traslado_sin_exi(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->traslado_sin_exi == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->traslado_sin_exi))
          {
              $x = 0; 
              $this->traslado_sin_exi_1 = array(); 
              foreach ($this->traslado_sin_exi as $ind => $dados_traslado_sin_exi_1 ) 
              {
                  if ($dados_traslado_sin_exi_1 != "") 
                  {
                      $this->traslado_sin_exi_1[] = $dados_traslado_sin_exi_1;
                  } 
              } 
              $this->traslado_sin_exi = ""; 
              foreach ($this->traslado_sin_exi_1 as $dados_traslado_sin_exi_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->traslado_sin_exi .= ";";
                   } 
                   $this->traslado_sin_exi .= $dados_traslado_sin_exi_1;
                   $x++ ; 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'traslado_sin_exi';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_traslado_sin_exi

    function ValidateField_parametro_devolucion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->parametro_devolucion == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['parametro_devolucion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['parametro_devolucion'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Tipo devolución venta" ; 
          if (!isset($Campos_Erros['parametro_devolucion']))
          {
              $Campos_Erros['parametro_devolucion'] = array();
          }
          $Campos_Erros['parametro_devolucion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['parametro_devolucion']) || !is_array($this->NM_ajax_info['errList']['parametro_devolucion']))
          {
              $this->NM_ajax_info['errList']['parametro_devolucion'] = array();
          }
          $this->NM_ajax_info['errList']['parametro_devolucion'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
      else 
      {
          if ($this->parametro_devolucion != "")
          {
              if (is_array($this->parametro_devolucion))
              {
                  $this->parametro_devolucion_1 = array(); 
                  foreach ($this->parametro_devolucion as $ind => $dados_parametro_devolucion_1 ) 
                  {
                      if ($dados_parametro_devolucion_1 != "") 
                      {
                          $this->parametro_devolucion_1[] = $dados_parametro_devolucion_1;
                      } 
                  } 
                  $this->parametro_devolucion = ""; 
                  $x = 0; 
                  foreach ($this->parametro_devolucion_1 as $dados_parametro_devolucion_1 ) 
                  {
                       if ($x != 0)
                       {
                           $this->parametro_devolucion .= ",";
                       } 
                       $this->parametro_devolucion .= $dados_parametro_devolucion_1;
                       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']) && !in_array($dados_parametro_devolucion_1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']))
                       {
                           $hasError = true;
                           $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($Campos_Erros['parametro_devolucion']))
                           {
                               $Campos_Erros['parametro_devolucion'] = array();
                           }
                           $Campos_Erros['parametro_devolucion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           if (!isset($this->NM_ajax_info['errList']['parametro_devolucion']) || !is_array($this->NM_ajax_info['errList']['parametro_devolucion']))
                           {
                               $this->NM_ajax_info['errList']['parametro_devolucion'] = array();
                           }
                           $this->NM_ajax_info['errList']['parametro_devolucion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                           breack;
                       }
                       $x++ ; 
                  } 
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'parametro_devolucion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_parametro_devolucion

    function ValidateField_param_inv_manual(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->param_inv_manual == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'param_inv_manual';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_param_inv_manual

    function ValidateField_precio_notadebito_prov(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->precio_notadebito_prov == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->precio_notadebito_prov))
          {
              $x = 0; 
              $this->precio_notadebito_prov_1 = array(); 
              foreach ($this->precio_notadebito_prov as $ind => $dados_precio_notadebito_prov_1 ) 
              {
                  if ($dados_precio_notadebito_prov_1 != "") 
                  {
                      $this->precio_notadebito_prov_1[] = $dados_precio_notadebito_prov_1;
                  } 
              } 
              $this->precio_notadebito_prov = ""; 
              foreach ($this->precio_notadebito_prov_1 as $dados_precio_notadebito_prov_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->precio_notadebito_prov .= ";";
                   } 
                   $this->precio_notadebito_prov .= $dados_precio_notadebito_prov_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->precio_notadebito_prov === "" || is_null($this->precio_notadebito_prov))  
      { 
          $this->precio_notadebito_prov = 0;
          $this->sc_force_zero[] = 'precio_notadebito_prov';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'precio_notadebito_prov';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_precio_notadebito_prov

    function ValidateField_inv_precio_venta_unico(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->inv_precio_venta_unico == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->inv_precio_venta_unico))
          {
              $x = 0; 
              $this->inv_precio_venta_unico_1 = array(); 
              foreach ($this->inv_precio_venta_unico as $ind => $dados_inv_precio_venta_unico_1 ) 
              {
                  if ($dados_inv_precio_venta_unico_1 != "") 
                  {
                      $this->inv_precio_venta_unico_1[] = $dados_inv_precio_venta_unico_1;
                  } 
              } 
              $this->inv_precio_venta_unico = ""; 
              foreach ($this->inv_precio_venta_unico_1 as $dados_inv_precio_venta_unico_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->inv_precio_venta_unico .= ";";
                   } 
                   $this->inv_precio_venta_unico .= $dados_inv_precio_venta_unico_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->inv_precio_venta_unico === "" || is_null($this->inv_precio_venta_unico))  
      { 
          $this->inv_precio_venta_unico = 0;
          $this->sc_force_zero[] = 'inv_precio_venta_unico';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'inv_precio_venta_unico';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_inv_precio_venta_unico

    function ValidateField_propina(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->propina === "" || is_null($this->propina))  
      { 
          $this->propina = 0;
          $this->sc_force_zero[] = 'propina';
      } 
      if (!empty($this->field_config['propina']['symbol_dec']))
      {
          nm_limpa_valor($this->propina, $this->field_config['propina']['symbol_dec'], $this->field_config['propina']['symbol_grp']) ; 
          if ('.' == substr($this->propina, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->propina, 1)))
              {
                  $this->propina = '';
              }
              else
              {
                  $this->propina = '0' . $this->propina;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->propina != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->propina) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Porcentaje de propina (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['propina']))
                  {
                      $Campos_Erros['propina'] = array();
                  }
                  $Campos_Erros['propina'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['propina']) || !is_array($this->NM_ajax_info['errList']['propina']))
                  {
                      $this->NM_ajax_info['errList']['propina'] = array();
                  }
                  $this->NM_ajax_info['errList']['propina'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->propina, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Porcentaje de propina (%); " ; 
                  if (!isset($Campos_Erros['propina']))
                  {
                      $Campos_Erros['propina'] = array();
                  }
                  $Campos_Erros['propina'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['propina']) || !is_array($this->NM_ajax_info['errList']['propina']))
                  {
                      $this->NM_ajax_info['errList']['propina'] = array();
                  }
                  $this->NM_ajax_info['errList']['propina'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'propina';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_propina

    function ValidateField_deo_elect_formato_pdf(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->deo_elect_formato_pdf == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->deo_elect_formato_pdf === "" || is_null($this->deo_elect_formato_pdf))  
      { 
          $this->deo_elect_formato_pdf = 0;
          $this->sc_force_zero[] = 'deo_elect_formato_pdf';
      } 
      if ($this->deo_elect_formato_pdf != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_deo_elect_formato_pdf']) && !in_array($this->deo_elect_formato_pdf, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_deo_elect_formato_pdf']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['deo_elect_formato_pdf']))
              {
                  $Campos_Erros['deo_elect_formato_pdf'] = array();
              }
              $Campos_Erros['deo_elect_formato_pdf'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['deo_elect_formato_pdf']) || !is_array($this->NM_ajax_info['errList']['deo_elect_formato_pdf']))
              {
                  $this->NM_ajax_info['errList']['deo_elect_formato_pdf'] = array();
              }
              $this->NM_ajax_info['errList']['deo_elect_formato_pdf'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'deo_elect_formato_pdf';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_deo_elect_formato_pdf

    function ValidateField_sol_bodegasal(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->sol_bodegasal == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->sol_bodegasal))
          {
              $x = 0; 
              $this->sol_bodegasal_1 = array(); 
              foreach ($this->sol_bodegasal as $ind => $dados_sol_bodegasal_1 ) 
              {
                  if ($dados_sol_bodegasal_1 != "") 
                  {
                      $this->sol_bodegasal_1[] = $dados_sol_bodegasal_1;
                  } 
              } 
              $this->sol_bodegasal = ""; 
              foreach ($this->sol_bodegasal_1 as $dados_sol_bodegasal_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->sol_bodegasal .= ";";
                   } 
                   $this->sol_bodegasal .= $dados_sol_bodegasal_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->sol_bodegasal === "" || is_null($this->sol_bodegasal))  
      { 
          $this->sol_bodegasal = 0;
          $this->sc_force_zero[] = 'sol_bodegasal';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'sol_bodegasal';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_sol_bodegasal

    function ValidateField_firma_salida(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->firma_salida == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->firma_salida))
          {
              $x = 0; 
              $this->firma_salida_1 = array(); 
              foreach ($this->firma_salida as $ind => $dados_firma_salida_1 ) 
              {
                  if ($dados_firma_salida_1 != "") 
                  {
                      $this->firma_salida_1[] = $dados_firma_salida_1;
                  } 
              } 
              $this->firma_salida = ""; 
              foreach ($this->firma_salida_1 as $dados_firma_salida_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->firma_salida .= ";";
                   } 
                   $this->firma_salida .= $dados_firma_salida_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->firma_salida === "" || is_null($this->firma_salida))  
      { 
          $this->firma_salida = 0;
          $this->sc_force_zero[] = 'firma_salida';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'firma_salida';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_firma_salida

    function ValidateField_cont_manual(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->cont_manual == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->cont_manual))
          {
              $x = 0; 
              $this->cont_manual_1 = array(); 
              foreach ($this->cont_manual as $ind => $dados_cont_manual_1 ) 
              {
                  if ($dados_cont_manual_1 != "") 
                  {
                      $this->cont_manual_1[] = $dados_cont_manual_1;
                  } 
              } 
              $this->cont_manual = ""; 
              foreach ($this->cont_manual_1 as $dados_cont_manual_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->cont_manual .= ";";
                   } 
                   $this->cont_manual .= $dados_cont_manual_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->cont_manual === "" || is_null($this->cont_manual))  
      { 
          $this->cont_manual = 0;
          $this->sc_force_zero[] = 'cont_manual';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cont_manual';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cont_manual

    function ValidateField_nombrecompra(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nombrecompra === "" || is_null($this->nombrecompra))  
      { 
          $this->nombrecompra = 0;
          $this->sc_force_zero[] = 'nombrecompra';
      } 
      nm_limpa_numero($this->nombrecompra, $this->field_config['nombrecompra']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->nombrecompra != '')  
          { 
              $iTestSize = 45;
              if (strlen($this->nombrecompra) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Responsable: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['nombrecompra']))
                  {
                      $Campos_Erros['nombrecompra'] = array();
                  }
                  $Campos_Erros['nombrecompra'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['nombrecompra']) || !is_array($this->NM_ajax_info['errList']['nombrecompra']))
                  {
                      $this->NM_ajax_info['errList']['nombrecompra'] = array();
                  }
                  $this->NM_ajax_info['errList']['nombrecompra'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->nombrecompra, 45, 0, -0, 1.0E+45, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Responsable; " ; 
                  if (!isset($Campos_Erros['nombrecompra']))
                  {
                      $Campos_Erros['nombrecompra'] = array();
                  }
                  $Campos_Erros['nombrecompra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['nombrecompra']) || !is_array($this->NM_ajax_info['errList']['nombrecompra']))
                  {
                      $this->NM_ajax_info['errList']['nombrecompra'] = array();
                  }
                  $this->NM_ajax_info['errList']['nombrecompra'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nombrecompra';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nombrecompra

    function ValidateField_correocompras(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->correocompras) != "")  
          { 
              if ($teste_validade->Email($this->correocompras) == false)  
              { 
                  $hasError = true;
                      $Campos_Crit .= "E-mail; " ; 
                  if (!isset($Campos_Erros['correocompras']))
                  {
                      $Campos_Erros['correocompras'] = array();
                  }
                  $Campos_Erros['correocompras'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                      if (!isset($this->NM_ajax_info['errList']['correocompras']) || !is_array($this->NM_ajax_info['errList']['correocompras']))
                      {
                          $this->NM_ajax_info['errList']['correocompras'] = array();
                      }
                      $this->NM_ajax_info['errList']['correocompras'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'correocompras';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_correocompras

    function ValidateField_lista_proveedor(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->lista_proveedor == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->lista_proveedor))
          {
              $x = 0; 
              $this->lista_proveedor_1 = array(); 
              foreach ($this->lista_proveedor as $ind => $dados_lista_proveedor_1 ) 
              {
                  if ($dados_lista_proveedor_1 != "") 
                  {
                      $this->lista_proveedor_1[] = $dados_lista_proveedor_1;
                  } 
              } 
              $this->lista_proveedor = ""; 
              foreach ($this->lista_proveedor_1 as $dados_lista_proveedor_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->lista_proveedor .= ";";
                   } 
                   $this->lista_proveedor .= $dados_lista_proveedor_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->lista_proveedor === "" || is_null($this->lista_proveedor))  
      { 
          $this->lista_proveedor = 0;
          $this->sc_force_zero[] = 'lista_proveedor';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'lista_proveedor';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_lista_proveedor

    function ValidateField_compras_consumo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->compras_consumo === "" || is_null($this->compras_consumo))  
      { 
          $this->compras_consumo = 0;
          $this->sc_force_zero[] = 'compras_consumo';
      } 
      nm_limpa_numero($this->compras_consumo, $this->field_config['compras_consumo']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->compras_consumo != '')  
          { 
              $iTestSize = 45;
              if (strlen($this->compras_consumo) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Responsable: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['compras_consumo']))
                  {
                      $Campos_Erros['compras_consumo'] = array();
                  }
                  $Campos_Erros['compras_consumo'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['compras_consumo']) || !is_array($this->NM_ajax_info['errList']['compras_consumo']))
                  {
                      $this->NM_ajax_info['errList']['compras_consumo'] = array();
                  }
                  $this->NM_ajax_info['errList']['compras_consumo'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->compras_consumo, 45, 0, -0, 1.0E+45, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Responsable; " ; 
                  if (!isset($Campos_Erros['compras_consumo']))
                  {
                      $Campos_Erros['compras_consumo'] = array();
                  }
                  $Campos_Erros['compras_consumo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['compras_consumo']) || !is_array($this->NM_ajax_info['errList']['compras_consumo']))
                  {
                      $this->NM_ajax_info['errList']['compras_consumo'] = array();
                  }
                  $this->NM_ajax_info['errList']['compras_consumo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'compras_consumo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_compras_consumo

    function ValidateField_correcomprasconsumo(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->correcomprasconsumo) != "")  
          { 
              if ($teste_validade->Email($this->correcomprasconsumo) == false)  
              { 
                  $hasError = true;
                      $Campos_Crit .= "E-mail; " ; 
                  if (!isset($Campos_Erros['correcomprasconsumo']))
                  {
                      $Campos_Erros['correcomprasconsumo'] = array();
                  }
                  $Campos_Erros['correcomprasconsumo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                      if (!isset($this->NM_ajax_info['errList']['correcomprasconsumo']) || !is_array($this->NM_ajax_info['errList']['correcomprasconsumo']))
                      {
                          $this->NM_ajax_info['errList']['correcomprasconsumo'] = array();
                      }
                      $this->NM_ajax_info['errList']['correcomprasconsumo'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'correcomprasconsumo';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_correcomprasconsumo

    function ValidateField_anticipo_cree(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->anticipo_cree === "" || is_null($this->anticipo_cree))  
      { 
          $this->anticipo_cree = 0;
          $this->sc_force_zero[] = 'anticipo_cree';
      } 
      nm_limpa_numero($this->anticipo_cree, $this->field_config['anticipo_cree']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->anticipo_cree != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->anticipo_cree) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta Anticipo Renta: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['anticipo_cree']))
                  {
                      $Campos_Erros['anticipo_cree'] = array();
                  }
                  $Campos_Erros['anticipo_cree'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['anticipo_cree']) || !is_array($this->NM_ajax_info['errList']['anticipo_cree']))
                  {
                      $this->NM_ajax_info['errList']['anticipo_cree'] = array();
                  }
                  $this->NM_ajax_info['errList']['anticipo_cree'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->anticipo_cree, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Cuenta Anticipo Renta; " ; 
                  if (!isset($Campos_Erros['anticipo_cree']))
                  {
                      $Campos_Erros['anticipo_cree'] = array();
                  }
                  $Campos_Erros['anticipo_cree'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['anticipo_cree']) || !is_array($this->NM_ajax_info['errList']['anticipo_cree']))
                  {
                      $this->NM_ajax_info['errList']['anticipo_cree'] = array();
                  }
                  $this->NM_ajax_info['errList']['anticipo_cree'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'anticipo_cree';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_anticipo_cree

    function ValidateField_retencion_cree(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->retencion_cree) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']) && !in_array($this->retencion_cree, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['retencion_cree']))
                   {
                       $Campos_Erros['retencion_cree'] = array();
                   }
                   $Campos_Erros['retencion_cree'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['retencion_cree']) || !is_array($this->NM_ajax_info['errList']['retencion_cree']))
                   {
                       $this->NM_ajax_info['errList']['retencion_cree'] = array();
                   }
                   $this->NM_ajax_info['errList']['retencion_cree'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'retencion_cree';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_retencion_cree

    function ValidateField_codigoempresa(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->codigoempresa === "" || is_null($this->codigoempresa))  
      { 
          $this->codigoempresa = 0;
      } 
      nm_limpa_numero($this->codigoempresa, $this->field_config['codigoempresa']['symbol_grp']) ; 
      if ($this->nmgp_opcao == "incluir")
      { 
          if ($this->codigoempresa != '')  
          { 
              $iTestSize = 6;
              if (strlen($this->codigoempresa) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Codigo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['codigoempresa']))
                  {
                      $Campos_Erros['codigoempresa'] = array();
                  }
                  $Campos_Erros['codigoempresa'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['codigoempresa']) || !is_array($this->NM_ajax_info['errList']['codigoempresa']))
                  {
                      $this->NM_ajax_info['errList']['codigoempresa'] = array();
                  }
                  $this->NM_ajax_info['errList']['codigoempresa'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->codigoempresa, 6, 0, 0, 0, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Codigo; " ; 
                  if (!isset($Campos_Erros['codigoempresa']))
                  {
                      $Campos_Erros['codigoempresa'] = array();
                  }
                  $Campos_Erros['codigoempresa'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['codigoempresa']) || !is_array($this->NM_ajax_info['errList']['codigoempresa']))
                  {
                      $this->NM_ajax_info['errList']['codigoempresa'] = array();
                  }
                  $this->NM_ajax_info['errList']['codigoempresa'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'codigoempresa';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_codigoempresa

    function ValidateField_resp_causacion1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resp_causacion1) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']) && !in_array($this->resp_causacion1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resp_causacion1']))
                   {
                       $Campos_Erros['resp_causacion1'] = array();
                   }
                   $Campos_Erros['resp_causacion1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resp_causacion1']) || !is_array($this->NM_ajax_info['errList']['resp_causacion1']))
                   {
                       $this->NM_ajax_info['errList']['resp_causacion1'] = array();
                   }
                   $this->NM_ajax_info['errList']['resp_causacion1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_causacion1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_causacion1

    function ValidateField_resp_causacion2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resp_causacion2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']) && !in_array($this->resp_causacion2, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resp_causacion2']))
                   {
                       $Campos_Erros['resp_causacion2'] = array();
                   }
                   $Campos_Erros['resp_causacion2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resp_causacion2']) || !is_array($this->NM_ajax_info['errList']['resp_causacion2']))
                   {
                       $this->NM_ajax_info['errList']['resp_causacion2'] = array();
                   }
                   $this->NM_ajax_info['errList']['resp_causacion2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_causacion2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_causacion2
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
          if ($this->logo == "none") 
          { 
              $this->logo = ""; 
          } 
          if ($this->logo != "") 
          { 
              if (!function_exists('sc_upload_unprotect_chars'))
              {
                  include_once 'form_empresa_mob_doc_name.php';
              }
              $this->logo = sc_upload_unprotect_chars($this->logo);
              $this->logo_scfile_name = sc_upload_unprotect_chars($this->logo_scfile_name);
              if ($nm_browser == "Opera")  
              { 
                  $this->logo_scfile_type = substr($this->logo_scfile_type, 0, strpos($this->logo_scfile_type, ";")) ; 
              } 
              if ($this->logo_scfile_type == "image/pjpeg" || $this->logo_scfile_type == "image/jpeg" || $this->logo_scfile_type == "image/gif" ||  
                  $this->logo_scfile_type == "image/png" || $this->logo_scfile_type == "image/x-png" || $this->logo_scfile_type == "image/bmp")  
              { 
                  if (is_file($this->logo))  
                  { 
                      $this->NM_size_docs[$this->logo_scfile_name] = $this->sc_file_size($this->logo);
                      if ($this->nmgp_opcao == "incluir")
                      { 
                          $this->SC_IMG_logo = $this->logo;
                      } 
                      else 
                      { 
                          $arq_logo = fopen($this->logo, "r") ; 
                          $reg_logo = fread($arq_logo, filesize($this->logo)) ; 
                          fclose($arq_logo) ;  
                      } 
                      $this->logo =  trim($this->logo_scfile_name) ;  
                      $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                     if ($this->nmgp_opcao != "incluir")
                     { 
                      if (nm_mkdir($dir_img))  
                      { 
                          $_test_file = $this->fetchUniqueUploadName($this->logo_scfile_name, $dir_img, "logo");
                          if (trim($this->logo_scfile_name) != $_test_file)
                          {
                              $this->logo_scfile_name = $_test_file;
                              $this->logo = $_test_file;
                          }
                          $arq_logo = fopen($dir_img . trim($this->logo_scfile_name), "w") ; 
                          fwrite($arq_logo, $reg_logo) ;  
                          fclose($arq_logo) ;  
                      } 
                      else 
                      { 
                          $Campos_Crit .= "Logo: " . $this->Ini->Nm_lang['lang_errm_ivdr']; 
                          $this->logo = "";
                          if (!isset($Campos_Erros['logo']))
                          {
                              $Campos_Erros['logo'] = array();
                          }
                          $Campos_Erros['logo'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                          if (!isset($this->NM_ajax_info['errList']['logo']) || !is_array($this->NM_ajax_info['errList']['logo']))
                          {
                              $this->NM_ajax_info['errList']['logo'] = array();
                          }
                          $this->NM_ajax_info['errList']['logo'][] = $this->Ini->Nm_lang['lang_errm_ivdr'];
                      } 
                     } 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Logo " . $this->Ini->Nm_lang['lang_errm_upld']; 
                      $this->logo = "";
                      if (!isset($Campos_Erros['logo']))
                      {
                          $Campos_Erros['logo'] = array();
                      }
                      $Campos_Erros['logo'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                      if (!isset($this->NM_ajax_info['errList']['logo']) || !is_array($this->NM_ajax_info['errList']['logo']))
                      {
                          $this->NM_ajax_info['errList']['logo'] = array();
                      }
                      $this->NM_ajax_info['errList']['logo'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  } 
              } 
              else 
              { 
                  if ($nm_browser == "Konqueror")  
                  { 
                      $this->logo = "" ; 
                  } 
                  else 
                  { 
                      $Campos_Crit .= "Logo " . $this->Ini->Nm_lang['lang_errm_ivtp']; 
                      if (!isset($Campos_Erros['logo']))
                      {
                          $Campos_Erros['logo'] = array();
                      }
                      $Campos_Erros['logo'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                      if (!isset($this->NM_ajax_info['errList']['logo']) || !is_array($this->NM_ajax_info['errList']['logo']))
                      {
                          $this->NM_ajax_info['errList']['logo'] = array();
                      }
                      $this->NM_ajax_info['errList']['logo'][] = $this->Ini->Nm_lang['geracao_tp_inval'];
                  } 
              } 
          } 
          elseif (!empty($this->logo_salva) && $this->logo_limpa != "S")
          {
              $this->logo = $this->logo_salva;
          }
      } 
      elseif (!empty($this->logo_salva) && $this->logo_limpa != "S")
      {
          $this->logo = $this->logo_salva;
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
    $this->nmgp_dados_form['id_matriz'] = $this->id_matriz;
    $this->nmgp_dados_form['actividad_economica'] = $this->actividad_economica;
    $this->nmgp_dados_form['razonsocial'] = $this->razonsocial;
    $this->nmgp_dados_form['nomcomercial'] = $this->nomcomercial;
    $this->nmgp_dados_form['direccion'] = $this->direccion;
    $this->nmgp_dados_form['telempresa'] = $this->telempresa;
    $this->nmgp_dados_form['movil'] = $this->movil;
    $this->nmgp_dados_form['replegal'] = $this->replegal;
    $this->nmgp_dados_form['correo'] = $this->correo;
    $this->nmgp_dados_form['pagina'] = $this->pagina;
    $this->nmgp_dados_form['departamento'] = $this->departamento;
    $this->nmgp_dados_form['municipio'] = $this->municipio;
    $this->nmgp_dados_form['prefijo'] = $this->prefijo;
    if (empty($this->logo))
    {
        $this->logo = $this->nmgp_dados_form['logo'];
    }
    $this->nmgp_dados_form['logo'] = $this->logo;
    $this->nmgp_dados_form['logo_limpa'] = $this->logo_limpa;
    $this->nmgp_dados_form['vigencia_coti'] = $this->vigencia_coti;
    $this->nmgp_dados_form['vig_fact_credito'] = $this->vig_fact_credito;
    $this->nmgp_dados_form['pie_cotizacion'] = $this->pie_cotizacion;
    $this->nmgp_dados_form['pie_facturapdf'] = $this->pie_facturapdf;
    $this->nmgp_dados_form['pie_facturapos'] = $this->pie_facturapos;
    $this->nmgp_dados_form['redondear'] = $this->redondear;
    $this->nmgp_dados_form['pvp_x_sede'] = $this->pvp_x_sede;
    $this->nmgp_dados_form['refe_art'] = $this->refe_art;
    $this->nmgp_dados_form['calculo_rent'] = $this->calculo_rent;
    $this->nmgp_dados_form['rentabilidad_con_impuestos'] = $this->rentabilidad_con_impuestos;
    $this->nmgp_dados_form['traslado_sin_exi'] = $this->traslado_sin_exi;
    $this->nmgp_dados_form['parametro_devolucion'] = $this->parametro_devolucion;
    $this->nmgp_dados_form['param_inv_manual'] = $this->param_inv_manual;
    $this->nmgp_dados_form['precio_notadebito_prov'] = $this->precio_notadebito_prov;
    $this->nmgp_dados_form['inv_precio_venta_unico'] = $this->inv_precio_venta_unico;
    $this->nmgp_dados_form['propina'] = $this->propina;
    $this->nmgp_dados_form['deo_elect_formato_pdf'] = $this->deo_elect_formato_pdf;
    $this->nmgp_dados_form['sol_bodegasal'] = $this->sol_bodegasal;
    $this->nmgp_dados_form['firma_salida'] = $this->firma_salida;
    $this->nmgp_dados_form['cont_manual'] = $this->cont_manual;
    $this->nmgp_dados_form['nombrecompra'] = $this->nombrecompra;
    $this->nmgp_dados_form['correocompras'] = $this->correocompras;
    $this->nmgp_dados_form['lista_proveedor'] = $this->lista_proveedor;
    $this->nmgp_dados_form['compras_consumo'] = $this->compras_consumo;
    $this->nmgp_dados_form['correcomprasconsumo'] = $this->correcomprasconsumo;
    $this->nmgp_dados_form['anticipo_cree'] = $this->anticipo_cree;
    $this->nmgp_dados_form['retencion_cree'] = $this->retencion_cree;
    $this->nmgp_dados_form['codigoempresa'] = $this->codigoempresa;
    $this->nmgp_dados_form['resp_causacion1'] = $this->resp_causacion1;
    $this->nmgp_dados_form['resp_causacion2'] = $this->resp_causacion2;
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['actividad_economica'] = $this->actividad_economica;
      nm_limpa_numero($this->actividad_economica, $this->field_config['actividad_economica']['symbol_grp']) ; 
      $this->Before_unformat['departamento'] = $this->departamento;
      nm_limpa_numero($this->departamento, $this->field_config['departamento']['symbol_grp']) ; 
      $this->Before_unformat['municipio'] = $this->municipio;
      nm_limpa_numero($this->municipio, $this->field_config['municipio']['symbol_grp']) ; 
      $this->Before_unformat['vigencia_coti'] = $this->vigencia_coti;
      nm_limpa_numero($this->vigencia_coti, $this->field_config['vigencia_coti']['symbol_grp']) ; 
      $this->Before_unformat['vig_fact_credito'] = $this->vig_fact_credito;
      nm_limpa_numero($this->vig_fact_credito, $this->field_config['vig_fact_credito']['symbol_grp']) ; 
      $this->Before_unformat['propina'] = $this->propina;
      if (!empty($this->field_config['propina']['symbol_dec']))
      {
         nm_limpa_valor($this->propina, $this->field_config['propina']['symbol_dec'], $this->field_config['propina']['symbol_grp']);
      }
      $this->Before_unformat['nombrecompra'] = $this->nombrecompra;
      nm_limpa_numero($this->nombrecompra, $this->field_config['nombrecompra']['symbol_grp']) ; 
      $this->Before_unformat['compras_consumo'] = $this->compras_consumo;
      nm_limpa_numero($this->compras_consumo, $this->field_config['compras_consumo']['symbol_grp']) ; 
      $this->Before_unformat['anticipo_cree'] = $this->anticipo_cree;
      nm_limpa_numero($this->anticipo_cree, $this->field_config['anticipo_cree']['symbol_grp']) ; 
      $this->Before_unformat['codigoempresa'] = $this->codigoempresa;
      nm_limpa_numero($this->codigoempresa, $this->field_config['codigoempresa']['symbol_grp']) ; 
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
      if ($Nome_Campo == "actividad_economica")
      {
          nm_limpa_numero($this->actividad_economica, $this->field_config['actividad_economica']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "departamento")
      {
          nm_limpa_numero($this->departamento, $this->field_config['departamento']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "municipio")
      {
          nm_limpa_numero($this->municipio, $this->field_config['municipio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "vigencia_coti")
      {
          nm_limpa_numero($this->vigencia_coti, $this->field_config['vigencia_coti']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "vig_fact_credito")
      {
          nm_limpa_numero($this->vig_fact_credito, $this->field_config['vig_fact_credito']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "propina")
      {
          if (!empty($this->field_config['propina']['symbol_dec']))
          {
             nm_limpa_valor($this->propina, $this->field_config['propina']['symbol_dec'], $this->field_config['propina']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "nombrecompra")
      {
          nm_limpa_numero($this->nombrecompra, $this->field_config['nombrecompra']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "compras_consumo")
      {
          nm_limpa_numero($this->compras_consumo, $this->field_config['compras_consumo']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "anticipo_cree")
      {
          nm_limpa_numero($this->anticipo_cree, $this->field_config['anticipo_cree']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "codigoempresa")
      {
          nm_limpa_numero($this->codigoempresa, $this->field_config['codigoempresa']['symbol_grp']) ; 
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
      if ('' !== $this->actividad_economica || (!empty($format_fields) && isset($format_fields['actividad_economica'])))
      {
          nmgp_Form_Num_Val($this->actividad_economica, $this->field_config['actividad_economica']['symbol_grp'], $this->field_config['actividad_economica']['symbol_dec'], "0", "S", $this->field_config['actividad_economica']['format_neg'], "", "", "-", $this->field_config['actividad_economica']['symbol_fmt']) ; 
      }
      if ('' !== $this->departamento || (!empty($format_fields) && isset($format_fields['departamento'])))
      {
          nmgp_Form_Num_Val($this->departamento, $this->field_config['departamento']['symbol_grp'], $this->field_config['departamento']['symbol_dec'], "0", "S", $this->field_config['departamento']['format_neg'], "", "", "-", $this->field_config['departamento']['symbol_fmt']) ; 
      }
      if ('' !== $this->municipio || (!empty($format_fields) && isset($format_fields['municipio'])))
      {
          nmgp_Form_Num_Val($this->municipio, $this->field_config['municipio']['symbol_grp'], $this->field_config['municipio']['symbol_dec'], "0", "S", $this->field_config['municipio']['format_neg'], "", "", "-", $this->field_config['municipio']['symbol_fmt']) ; 
      }
      if ('' !== $this->vigencia_coti || (!empty($format_fields) && isset($format_fields['vigencia_coti'])))
      {
          nmgp_Form_Num_Val($this->vigencia_coti, $this->field_config['vigencia_coti']['symbol_grp'], $this->field_config['vigencia_coti']['symbol_dec'], "0", "S", $this->field_config['vigencia_coti']['format_neg'], "", "", "-", $this->field_config['vigencia_coti']['symbol_fmt']) ; 
      }
      if ('' !== $this->vig_fact_credito || (!empty($format_fields) && isset($format_fields['vig_fact_credito'])))
      {
          nmgp_Form_Num_Val($this->vig_fact_credito, $this->field_config['vig_fact_credito']['symbol_grp'], $this->field_config['vig_fact_credito']['symbol_dec'], "0", "S", $this->field_config['vig_fact_credito']['format_neg'], "", "", "-", $this->field_config['vig_fact_credito']['symbol_fmt']) ; 
      }
      if ('' !== $this->propina || (!empty($format_fields) && isset($format_fields['propina'])))
      {
          nmgp_Form_Num_Val($this->propina, $this->field_config['propina']['symbol_grp'], $this->field_config['propina']['symbol_dec'], "2", "S", $this->field_config['propina']['format_neg'], "", "", "-", $this->field_config['propina']['symbol_fmt']) ; 
      }
      if ('' !== $this->nombrecompra || (!empty($format_fields) && isset($format_fields['nombrecompra'])))
      {
          nmgp_Form_Num_Val($this->nombrecompra, $this->field_config['nombrecompra']['symbol_grp'], $this->field_config['nombrecompra']['symbol_dec'], "0", "S", $this->field_config['nombrecompra']['format_neg'], "", "", "-", $this->field_config['nombrecompra']['symbol_fmt']) ; 
      }
      if ('' !== $this->compras_consumo || (!empty($format_fields) && isset($format_fields['compras_consumo'])))
      {
          nmgp_Form_Num_Val($this->compras_consumo, $this->field_config['compras_consumo']['symbol_grp'], $this->field_config['compras_consumo']['symbol_dec'], "0", "S", $this->field_config['compras_consumo']['format_neg'], "", "", "-", $this->field_config['compras_consumo']['symbol_fmt']) ; 
      }
      if ('' !== $this->anticipo_cree || (!empty($format_fields) && isset($format_fields['anticipo_cree'])))
      {
          nmgp_Form_Num_Val($this->anticipo_cree, $this->field_config['anticipo_cree']['symbol_grp'], $this->field_config['anticipo_cree']['symbol_dec'], "0", "S", $this->field_config['anticipo_cree']['format_neg'], "", "", "-", $this->field_config['anticipo_cree']['symbol_fmt']) ; 
      }
      if ('' !== $this->codigoempresa || (!empty($format_fields) && isset($format_fields['codigoempresa'])))
      {
          nmgp_Form_Num_Val($this->codigoempresa, $this->field_config['codigoempresa']['symbol_grp'], $this->field_config['codigoempresa']['symbol_dec'], "0", "S", $this->field_config['codigoempresa']['format_neg'], "", "", "-", $this->field_config['codigoempresa']['symbol_fmt']) ; 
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
          $this->ajax_return_values_id_matriz();
          $this->ajax_return_values_actividad_economica();
          $this->ajax_return_values_razonsocial();
          $this->ajax_return_values_nomcomercial();
          $this->ajax_return_values_direccion();
          $this->ajax_return_values_telempresa();
          $this->ajax_return_values_movil();
          $this->ajax_return_values_replegal();
          $this->ajax_return_values_correo();
          $this->ajax_return_values_pagina();
          $this->ajax_return_values_departamento();
          $this->ajax_return_values_municipio();
          $this->ajax_return_values_prefijo();
          $this->ajax_return_values_logo();
          $this->ajax_return_values_vigencia_coti();
          $this->ajax_return_values_vig_fact_credito();
          $this->ajax_return_values_pie_cotizacion();
          $this->ajax_return_values_pie_facturapdf();
          $this->ajax_return_values_pie_facturapos();
          $this->ajax_return_values_redondear();
          $this->ajax_return_values_pvp_x_sede();
          $this->ajax_return_values_refe_art();
          $this->ajax_return_values_calculo_rent();
          $this->ajax_return_values_rentabilidad_con_impuestos();
          $this->ajax_return_values_traslado_sin_exi();
          $this->ajax_return_values_parametro_devolucion();
          $this->ajax_return_values_param_inv_manual();
          $this->ajax_return_values_precio_notadebito_prov();
          $this->ajax_return_values_inv_precio_venta_unico();
          $this->ajax_return_values_propina();
          $this->ajax_return_values_deo_elect_formato_pdf();
          $this->ajax_return_values_sol_bodegasal();
          $this->ajax_return_values_firma_salida();
          $this->ajax_return_values_cont_manual();
          $this->ajax_return_values_nombrecompra();
          $this->ajax_return_values_correocompras();
          $this->ajax_return_values_lista_proveedor();
          $this->ajax_return_values_compras_consumo();
          $this->ajax_return_values_correcomprasconsumo();
          $this->ajax_return_values_anticipo_cree();
          $this->ajax_return_values_retencion_cree();
          $this->ajax_return_values_codigoempresa();
          $this->ajax_return_values_resp_causacion1();
          $this->ajax_return_values_resp_causacion2();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['codigoempresa']['keyVal'] = form_empresa_mob_pack_protect_string($this->nmgp_dados_form['codigoempresa']);
          }
   } // ajax_return_values

          //----- id_matriz
   function ajax_return_values_id_matriz($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("id_matriz", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->id_matriz);
              $aLookup = array();
              $this->_tmp_lookup_id_matriz = $this->id_matriz;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'] = array(); 
}
$aLookup[] = array(form_empresa_mob_pack_protect_string('') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM empresa_matriz  ORDER BY razonsocial";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'][] = $rs->fields[0];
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
          $sSelComp = "name=\"id_matriz\"";
          if (isset($this->NM_ajax_info['select_html']['id_matriz']) && !empty($this->NM_ajax_info['select_html']['id_matriz']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['id_matriz']);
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

                  if ($this->id_matriz == $sValue)
                  {
                      $this->_tmp_lookup_id_matriz = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['id_matriz'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['id_matriz']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['id_matriz']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['id_matriz']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['id_matriz']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['id_matriz']['labList'] = $aLabel;
          }
   }

          //----- actividad_economica
   function ajax_return_values_actividad_economica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("actividad_economica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->actividad_economica);
              $aLookup = array();
              $this->_tmp_lookup_actividad_economica = $this->actividad_economica;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("actividad_economica");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' ', descripcion_ciiu) FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu&' '&descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   else
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica)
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
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_actividad_economica'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['actividad_economica'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_actividad_economica),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['actividad_economica']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['actividad_economica']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['actividad_economica']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_actividad_economica))]) ? $aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_actividad_economica))] : "";
          $this->NM_ajax_info['fldList']['actividad_economica_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- razonsocial
   function ajax_return_values_razonsocial($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("razonsocial", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->razonsocial);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['razonsocial'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- nomcomercial
   function ajax_return_values_nomcomercial($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nomcomercial", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nomcomercial);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nomcomercial'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- direccion
   function ajax_return_values_direccion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("direccion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->direccion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['direccion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- telempresa
   function ajax_return_values_telempresa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("telempresa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->telempresa);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['telempresa'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- movil
   function ajax_return_values_movil($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("movil", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->movil);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['movil'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- replegal
   function ajax_return_values_replegal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("replegal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->replegal);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['replegal'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- correo
   function ajax_return_values_correo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("correo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->correo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['correo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- pagina
   function ajax_return_values_pagina($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pagina", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pagina);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['pagina'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- departamento
   function ajax_return_values_departamento($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("departamento", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->departamento);
              $aLookup = array();
              $this->_tmp_lookup_departamento = $this->departamento;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = '" . substr($this->Db->qstr($this->departamento), 1, -1) . "' ORDER BY nombre";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_departamento'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['departamento'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_departamento),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['departamento']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['departamento']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['departamento']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_departamento))]) ? $aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_departamento))] : "";
          $this->NM_ajax_info['fldList']['departamento_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- municipio
   function ajax_return_values_municipio($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("municipio", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->municipio);
              $aLookup = array();
              $this->_tmp_lookup_municipio = $this->municipio;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = '" . substr($this->Db->qstr($this->municipio), 1, -1) . "' ORDER BY nombremunicipio";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_municipio'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['municipio'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_municipio),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['municipio']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['municipio']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['municipio']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_municipio))]) ? $aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_municipio))] : "";
          $this->NM_ajax_info['fldList']['municipio_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- prefijo
   function ajax_return_values_prefijo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("prefijo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->prefijo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['prefijo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- logo
   function ajax_return_values_logo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("logo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->logo);
              $aLookup = array();
   $out_logo = '';
   $out1_logo = '';
   if ($this->logo != "" && $this->logo != "none")   
   { 
       $path_logo = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->logo;
       $md5_logo  = md5("" . $_SESSION['nit_emp'] . $this->logo);
       if (is_file($path_logo))  
       { 
           $NM_ler_img = true;
           $out_logo = $this->Ini->path_imag_temp . "/sc_logo_" . $md5_logo . ".gif" ;  
           $out1_logo = $out_logo; 
           if (is_file($this->Ini->root . $out_logo))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_logo) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_logo = fopen($path_logo, "r") ; 
               $reg_logo = fread($tmp_logo, filesize($path_logo)) ; 
               fclose($tmp_logo) ;  
               $arq_logo = fopen($this->Ini->root . $out_logo, "w") ;  
               fwrite($arq_logo, $reg_logo) ;  
               fclose($arq_logo) ;  
           } 
           $sc_obj_img = new nm_trata_img($this->Ini->root . $out_logo, true);
           $this->nmgp_return_img['logo'][0] = $sc_obj_img->getHeight();
           $this->nmgp_return_img['logo'][1] = $sc_obj_img->getWidth();
           $NM_redim_img = true;
           $md5_logo  = md5($this->logo);
           $out_logo = $this->Ini->path_imag_temp . "/sc_logo_250250" . $md5_logo . ".gif" ;  
           if (is_file($this->Ini->root . $out_logo))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_logo) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_redim_img = false;
               } 
           } 
           if ($NM_redim_img) 
           { 
               if (!$this->Ini->Gd_missing)
               { 
                   $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_logo, true);
                   $sc_obj_img->setWidth(250);
                   $sc_obj_img->setHeight(250);
                   $sc_obj_img->setManterAspecto(true);
                   $sc_obj_img->createImg($this->Ini->root . $out_logo);
               } 
               else 
               { 
                   $out_logo = $out1_logo;
               } 
           } 
       } 
   } 
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['logo'] = array(
                       'row'    => '',
               'type'    => 'imagem',
               'valList' => array($sTmpValue),
               'imgFile' => $out_logo,
               'imgOrig' => $out1_logo,
               'keepImg' => $sKeepImage,
               'hideName' => 'S',
              );
          }
   }

          //----- vigencia_coti
   function ajax_return_values_vigencia_coti($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vigencia_coti", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vigencia_coti);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['vigencia_coti'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- vig_fact_credito
   function ajax_return_values_vig_fact_credito($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vig_fact_credito", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vig_fact_credito);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['vig_fact_credito'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- pie_cotizacion
   function ajax_return_values_pie_cotizacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pie_cotizacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pie_cotizacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['pie_cotizacion'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- pie_facturapdf
   function ajax_return_values_pie_facturapdf($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pie_facturapdf", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pie_facturapdf);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['pie_facturapdf'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- pie_facturapos
   function ajax_return_values_pie_facturapos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pie_facturapos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pie_facturapos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['pie_facturapos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- redondear
   function ajax_return_values_redondear($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("redondear", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->redondear);
              $aLookup = array();
              $this->_tmp_lookup_redondear = $this->redondear;

$aLookup[] = array(form_empresa_mob_pack_protect_string('10') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Decima")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('100') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Centésima")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('1000') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Milésima")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_redondear'][] = '10';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_redondear'][] = '100';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_redondear'][] = '1000';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"redondear\"";
          if (isset($this->NM_ajax_info['select_html']['redondear']) && !empty($this->NM_ajax_info['select_html']['redondear']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['redondear']);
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

                  if ($this->redondear == $sValue)
                  {
                      $this->_tmp_lookup_redondear = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['redondear'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['redondear']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['redondear']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['redondear']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['redondear']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['redondear']['labList'] = $aLabel;
          }
   }

          //----- pvp_x_sede
   function ajax_return_values_pvp_x_sede($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("pvp_x_sede", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->pvp_x_sede);
              $aLookup = array();
              $this->_tmp_lookup_pvp_x_sede = $this->pvp_x_sede;

$aLookup[] = array(form_empresa_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("PVP. DIFERENTE X SEDE")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("PVP. IGUAL EN TODAS LAS SEDES")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_pvp_x_sede'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_pvp_x_sede'][] = '1';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"pvp_x_sede\"";
          if (isset($this->NM_ajax_info['select_html']['pvp_x_sede']) && !empty($this->NM_ajax_info['select_html']['pvp_x_sede']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['pvp_x_sede']);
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

                  if ($this->pvp_x_sede == $sValue)
                  {
                      $this->_tmp_lookup_pvp_x_sede = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['pvp_x_sede'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['pvp_x_sede']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['pvp_x_sede']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['pvp_x_sede']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['pvp_x_sede']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['pvp_x_sede']['labList'] = $aLabel;
          }
   }

          //----- refe_art
   function ajax_return_values_refe_art($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("refe_art", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->refe_art);
              $aLookup = array();
              $this->_tmp_lookup_refe_art = $this->refe_art;

$aLookup[] = array(form_empresa_mob_pack_protect_string('AC') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("NOMBRE COMPLETO ARTICULO")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('PN') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("MOSTRAR PARTE NUMERO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_refe_art'][] = 'AC';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_refe_art'][] = 'PN';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['refe_art']) && !empty($this->NM_ajax_info['select_html']['refe_art']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['refe_art']);
          }
          $this->NM_ajax_info['fldList']['refe_art'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-refe_art',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['refe_art']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['refe_art']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['refe_art']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['refe_art']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['refe_art']['labList'] = $aLabel;
          }
   }

          //----- calculo_rent
   function ajax_return_values_calculo_rent($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("calculo_rent", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->calculo_rent);
              $aLookup = array();
              $this->_tmp_lookup_calculo_rent = $this->calculo_rent;

$aLookup[] = array(form_empresa_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("NO APLICA")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("RENTABILIDAD SOBRE COSTO")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("RENTABILIDAD SOBRE VENTA")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_calculo_rent'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_calculo_rent'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_calculo_rent'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"calculo_rent\"";
          if (isset($this->NM_ajax_info['select_html']['calculo_rent']) && !empty($this->NM_ajax_info['select_html']['calculo_rent']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['calculo_rent']);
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

                  if ($this->calculo_rent == $sValue)
                  {
                      $this->_tmp_lookup_calculo_rent = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['calculo_rent'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['calculo_rent']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['calculo_rent']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['calculo_rent']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['calculo_rent']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['calculo_rent']['labList'] = $aLabel;
          }
   }

          //----- rentabilidad_con_impuestos
   function ajax_return_values_rentabilidad_con_impuestos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("rentabilidad_con_impuestos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->rentabilidad_con_impuestos);
              $aLookup = array();
              $this->_tmp_lookup_rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("RENTABILIDAD CON IMPUESTOS EN REPORTES")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_rentabilidad_con_impuestos'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['rentabilidad_con_impuestos']) && !empty($this->NM_ajax_info['select_html']['rentabilidad_con_impuestos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['rentabilidad_con_impuestos']);
          }
          $this->NM_ajax_info['fldList']['rentabilidad_con_impuestos'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-rentabilidad_con_impuestos',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['rentabilidad_con_impuestos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['rentabilidad_con_impuestos']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['rentabilidad_con_impuestos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['rentabilidad_con_impuestos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['rentabilidad_con_impuestos']['labList'] = $aLabel;
          }
   }

          //----- traslado_sin_exi
   function ajax_return_values_traslado_sin_exi($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("traslado_sin_exi", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->traslado_sin_exi);
              $aLookup = array();
              $this->_tmp_lookup_traslado_sin_exi = $this->traslado_sin_exi;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Traslado Sin Existencia")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Editar Costo")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('4') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Códigos de Barra")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('5') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Costos en PDF")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('6') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Mostrar Costo + Impuestos")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '2';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '4';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '5';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '6';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['traslado_sin_exi']) && !empty($this->NM_ajax_info['select_html']['traslado_sin_exi']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['traslado_sin_exi']);
          }
          $this->NM_ajax_info['fldList']['traslado_sin_exi'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 5,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-traslado_sin_exi',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['traslado_sin_exi']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['traslado_sin_exi']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['traslado_sin_exi']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['traslado_sin_exi']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['traslado_sin_exi']['labList'] = $aLabel;
          }
   }

          //----- parametro_devolucion
   function ajax_return_values_parametro_devolucion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("parametro_devolucion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->parametro_devolucion);
              $aLookup = array();
              $this->_tmp_lookup_parametro_devolucion = $this->parametro_devolucion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM devolucion_venta_tipo  ORDER BY descripcion";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'][] = $rs->fields[0];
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
          if (isset($this->NM_ajax_info['select_html']['parametro_devolucion']) && !empty($this->NM_ajax_info['select_html']['parametro_devolucion']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['parametro_devolucion']);
          }
          $this->NM_ajax_info['fldList']['parametro_devolucion'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(',', $sTmpValue),
               'optList' => $aLookup,
               'colNum'  => 4,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-parametro_devolucion',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['parametro_devolucion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['parametro_devolucion']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['parametro_devolucion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['parametro_devolucion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['parametro_devolucion']['labList'] = $aLabel;
          }
   }

          //----- param_inv_manual
   function ajax_return_values_param_inv_manual($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("param_inv_manual", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->param_inv_manual);
              $aLookup = array();
              $this->_tmp_lookup_param_inv_manual = $this->param_inv_manual;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("CUENTA CONTABLE DEL GRUPO")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('2') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("CUENTA CONTABLE DEL MODELO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_param_inv_manual'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_param_inv_manual'][] = '2';
          $aLookupOrig = $aLookup;
          $sSelComp = "name=\"param_inv_manual\"";
          if (isset($this->NM_ajax_info['select_html']['param_inv_manual']) && !empty($this->NM_ajax_info['select_html']['param_inv_manual']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['param_inv_manual']);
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

                  if ($this->param_inv_manual == $sValue)
                  {
                      $this->_tmp_lookup_param_inv_manual = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['param_inv_manual'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['param_inv_manual']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['param_inv_manual']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['param_inv_manual']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['param_inv_manual']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['param_inv_manual']['labList'] = $aLabel;
          }
   }

          //----- precio_notadebito_prov
   function ajax_return_values_precio_notadebito_prov($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("precio_notadebito_prov", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->precio_notadebito_prov);
              $aLookup = array();
              $this->_tmp_lookup_precio_notadebito_prov = $this->precio_notadebito_prov;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_precio_notadebito_prov'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['precio_notadebito_prov']) && !empty($this->NM_ajax_info['select_html']['precio_notadebito_prov']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['precio_notadebito_prov']);
          }
          $this->NM_ajax_info['fldList']['precio_notadebito_prov'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-precio_notadebito_prov',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['precio_notadebito_prov']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['precio_notadebito_prov']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['precio_notadebito_prov']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['precio_notadebito_prov']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['precio_notadebito_prov']['labList'] = $aLabel;
          }
   }

          //----- inv_precio_venta_unico
   function ajax_return_values_inv_precio_venta_unico($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("inv_precio_venta_unico", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->inv_precio_venta_unico);
              $aLookup = array();
              $this->_tmp_lookup_inv_precio_venta_unico = $this->inv_precio_venta_unico;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_inv_precio_venta_unico'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['inv_precio_venta_unico']) && !empty($this->NM_ajax_info['select_html']['inv_precio_venta_unico']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['inv_precio_venta_unico']);
          }
          $this->NM_ajax_info['fldList']['inv_precio_venta_unico'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-inv_precio_venta_unico',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['inv_precio_venta_unico']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['inv_precio_venta_unico']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['inv_precio_venta_unico']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['inv_precio_venta_unico']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['inv_precio_venta_unico']['labList'] = $aLabel;
          }
   }

          //----- propina
   function ajax_return_values_propina($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("propina", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->propina);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['propina'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- deo_elect_formato_pdf
   function ajax_return_values_deo_elect_formato_pdf($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("deo_elect_formato_pdf", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->deo_elect_formato_pdf);
              $aLookup = array();
              $this->_tmp_lookup_deo_elect_formato_pdf = $this->deo_elect_formato_pdf;

$aLookup[] = array(form_empresa_mob_pack_protect_string('0') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Proveedor tecnológico")));
$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("T-ONE ERP")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_deo_elect_formato_pdf'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_deo_elect_formato_pdf'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['deo_elect_formato_pdf']) && !empty($this->NM_ajax_info['select_html']['deo_elect_formato_pdf']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['deo_elect_formato_pdf']);
          }
          $this->NM_ajax_info['fldList']['deo_elect_formato_pdf'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['deo_elect_formato_pdf']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['deo_elect_formato_pdf']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['deo_elect_formato_pdf']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['deo_elect_formato_pdf']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['deo_elect_formato_pdf']['labList'] = $aLabel;
          }
   }

          //----- sol_bodegasal
   function ajax_return_values_sol_bodegasal($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sol_bodegasal", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sol_bodegasal);
              $aLookup = array();
              $this->_tmp_lookup_sol_bodegasal = $this->sol_bodegasal;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_sol_bodegasal'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['sol_bodegasal']) && !empty($this->NM_ajax_info['select_html']['sol_bodegasal']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['sol_bodegasal']);
          }
          $this->NM_ajax_info['fldList']['sol_bodegasal'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-sol_bodegasal',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['sol_bodegasal']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['sol_bodegasal']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['sol_bodegasal']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['sol_bodegasal']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['sol_bodegasal']['labList'] = $aLabel;
          }
   }

          //----- firma_salida
   function ajax_return_values_firma_salida($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("firma_salida", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->firma_salida);
              $aLookup = array();
              $this->_tmp_lookup_firma_salida = $this->firma_salida;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_firma_salida'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['firma_salida']) && !empty($this->NM_ajax_info['select_html']['firma_salida']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['firma_salida']);
          }
          $this->NM_ajax_info['fldList']['firma_salida'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-firma_salida',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['firma_salida']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['firma_salida']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['firma_salida']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['firma_salida']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['firma_salida']['labList'] = $aLabel;
          }
   }

          //----- cont_manual
   function ajax_return_values_cont_manual($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cont_manual", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cont_manual);
              $aLookup = array();
              $this->_tmp_lookup_cont_manual = $this->cont_manual;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_cont_manual'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['cont_manual']) && !empty($this->NM_ajax_info['select_html']['cont_manual']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['cont_manual']);
          }
          $this->NM_ajax_info['fldList']['cont_manual'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-cont_manual',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['cont_manual']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['cont_manual']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['cont_manual']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['cont_manual']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['cont_manual']['labList'] = $aLabel;
          }
   }

          //----- nombrecompra
   function ajax_return_values_nombrecompra($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nombrecompra", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nombrecompra);
              $aLookup = array();
              $this->_tmp_lookup_nombrecompra = $this->nombrecompra;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("nombrecompra");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->nombrecompra), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra && '' != $this->nombrecompra)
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
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_nombrecompra'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['nombrecompra'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_nombrecompra),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['nombrecompra']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['nombrecompra']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['nombrecompra']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_nombrecompra))]) ? $aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_nombrecompra))] : "";
          $this->NM_ajax_info['fldList']['nombrecompra_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- correocompras
   function ajax_return_values_correocompras($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("correocompras", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->correocompras);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['correocompras'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- lista_proveedor
   function ajax_return_values_lista_proveedor($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("lista_proveedor", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->lista_proveedor);
              $aLookup = array();
              $this->_tmp_lookup_lista_proveedor = $this->lista_proveedor;

$aLookup[] = array(form_empresa_mob_pack_protect_string('1') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string("Utiliza lista de precios en la OC")));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_lista_proveedor'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['lista_proveedor']) && !empty($this->NM_ajax_info['select_html']['lista_proveedor']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['lista_proveedor']);
          }
          $this->NM_ajax_info['fldList']['lista_proveedor'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-lista_proveedor',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['lista_proveedor']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['lista_proveedor']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['lista_proveedor']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['lista_proveedor']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['lista_proveedor']['labList'] = $aLabel;
          }
   }

          //----- compras_consumo
   function ajax_return_values_compras_consumo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("compras_consumo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->compras_consumo);
              $aLookup = array();
              $this->_tmp_lookup_compras_consumo = $this->compras_consumo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("compras_consumo");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ', segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->compras_consumo), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo && '' != $this->compras_consumo)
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
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_compras_consumo'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['compras_consumo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_compras_consumo),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['compras_consumo']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['compras_consumo']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['compras_consumo']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_compras_consumo))]) ? $aLookup[0][form_empresa_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_compras_consumo))] : "";
          $this->NM_ajax_info['fldList']['compras_consumo_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- correcomprasconsumo
   function ajax_return_values_correcomprasconsumo($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("correcomprasconsumo", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->correcomprasconsumo);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['correcomprasconsumo'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- anticipo_cree
   function ajax_return_values_anticipo_cree($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("anticipo_cree", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->anticipo_cree);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['anticipo_cree'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- retencion_cree
   function ajax_return_values_retencion_cree($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("retencion_cree", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->retencion_cree);
              $aLookup = array();
              $this->_tmp_lookup_retencion_cree = $this->retencion_cree;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array(); 
}
$aLookup[] = array(form_empresa_mob_pack_protect_string('') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT id, concat(descripcion,' ', porcentaje,' - ',(select cuenta from puc where id_puc=cta_contable))  FROM tipo_retenciones  ORDER BY descripcion, porcentaje, cta_contable";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'][] = $rs->fields[0];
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
          $sSelComp = "name=\"retencion_cree\"";
          if (isset($this->NM_ajax_info['select_html']['retencion_cree']) && !empty($this->NM_ajax_info['select_html']['retencion_cree']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['retencion_cree']);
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

                  if ($this->retencion_cree == $sValue)
                  {
                      $this->_tmp_lookup_retencion_cree = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['retencion_cree'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['retencion_cree']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['retencion_cree']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['retencion_cree']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['retencion_cree']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['retencion_cree']['labList'] = $aLabel;
          }
   }

          //----- codigoempresa
   function ajax_return_values_codigoempresa($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("codigoempresa", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->codigoempresa);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['codigoempresa'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("codigoempresa", $this->form_encode_input($sTmpValue))),
              );
          }
   }

          //----- resp_causacion1
   function ajax_return_values_resp_causacion1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_causacion1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_causacion1);
              $aLookup = array();
              $this->_tmp_lookup_resp_causacion1 = $this->resp_causacion1;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array(); 
}
$aLookup[] = array(form_empresa_mob_pack_protect_string('') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resp_causacion1\"";
          if (isset($this->NM_ajax_info['select_html']['resp_causacion1']) && !empty($this->NM_ajax_info['select_html']['resp_causacion1']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resp_causacion1']);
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

                  if ($this->resp_causacion1 == $sValue)
                  {
                      $this->_tmp_lookup_resp_causacion1 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resp_causacion1'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resp_causacion1']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resp_causacion1']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_causacion1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_causacion1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_causacion1']['labList'] = $aLabel;
          }
   }

          //----- resp_causacion2
   function ajax_return_values_resp_causacion2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_causacion2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_causacion2);
              $aLookup = array();
              $this->_tmp_lookup_resp_causacion2 = $this->resp_causacion2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array(); 
}
$aLookup[] = array(form_empresa_mob_pack_protect_string('') => str_replace('<', '&lt;',form_empresa_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', form_empresa_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resp_causacion2\"";
          if (isset($this->NM_ajax_info['select_html']['resp_causacion2']) && !empty($this->NM_ajax_info['select_html']['resp_causacion2']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resp_causacion2']);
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

                  if ($this->resp_causacion2 == $sValue)
                  {
                      $this->_tmp_lookup_resp_causacion2 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resp_causacion2'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resp_causacion2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resp_causacion2']['valList'][$i] = form_empresa_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_causacion2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_causacion2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_causacion2']['labList'] = $aLabel;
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['upload_dir'][$fieldName][] = $newName;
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
      $this->propina = str_replace($sc_parm1, $sc_parm2, $this->propina); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->propina = "'" . $this->propina . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->propina = str_replace("'", "", $this->propina); 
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
    if ("excluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codigoempresa = $this->codigoempresa;
}
   
      $nm_select = "SELECT a.codigoempresa FROM centrocostos as a  WHERE a.idmatriz=$this->codigoempresa "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsc = array();
     if ($this->codigoempresa != "")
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
                      $this->dsc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsc = false;
          $this->dsc_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if(!empty($this->dsc )){
	
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "NO SE PUEDE ELIMINAR,EXISTEN SEDES QUE DEPENDEN DE ESTA LINEA DE NEGOCIO";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_form_empresa_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "NO SE PUEDE ELIMINAR,EXISTEN SEDES QUE DEPENDEN DE ESTA LINEA DE NEGOCIO";
 }
;
	if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
        form_empresa_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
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
    if (($original_codigoempresa != $this->codigoempresa || (isset($bFlagRead_codigoempresa) && $bFlagRead_codigoempresa)))
    {
        $this->ajax_return_values_codigoempresa(true);
    }
}
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['id_matriz'] = $this->id_matriz;
      $NM_val_form['actividad_economica'] = $this->actividad_economica;
      $NM_val_form['razonsocial'] = $this->razonsocial;
      $NM_val_form['nomcomercial'] = $this->nomcomercial;
      $NM_val_form['direccion'] = $this->direccion;
      $NM_val_form['telempresa'] = $this->telempresa;
      $NM_val_form['movil'] = $this->movil;
      $NM_val_form['replegal'] = $this->replegal;
      $NM_val_form['correo'] = $this->correo;
      $NM_val_form['pagina'] = $this->pagina;
      $NM_val_form['departamento'] = $this->departamento;
      $NM_val_form['municipio'] = $this->municipio;
      $NM_val_form['prefijo'] = $this->prefijo;
      $NM_val_form['logo'] = $this->logo;
      $NM_val_form['vigencia_coti'] = $this->vigencia_coti;
      $NM_val_form['vig_fact_credito'] = $this->vig_fact_credito;
      $NM_val_form['pie_cotizacion'] = $this->pie_cotizacion;
      $NM_val_form['pie_facturapdf'] = $this->pie_facturapdf;
      $NM_val_form['pie_facturapos'] = $this->pie_facturapos;
      $NM_val_form['redondear'] = $this->redondear;
      $NM_val_form['pvp_x_sede'] = $this->pvp_x_sede;
      $NM_val_form['refe_art'] = $this->refe_art;
      $NM_val_form['calculo_rent'] = $this->calculo_rent;
      $NM_val_form['rentabilidad_con_impuestos'] = $this->rentabilidad_con_impuestos;
      $NM_val_form['traslado_sin_exi'] = $this->traslado_sin_exi;
      $NM_val_form['parametro_devolucion'] = $this->parametro_devolucion;
      $NM_val_form['param_inv_manual'] = $this->param_inv_manual;
      $NM_val_form['precio_notadebito_prov'] = $this->precio_notadebito_prov;
      $NM_val_form['inv_precio_venta_unico'] = $this->inv_precio_venta_unico;
      $NM_val_form['propina'] = $this->propina;
      $NM_val_form['deo_elect_formato_pdf'] = $this->deo_elect_formato_pdf;
      $NM_val_form['sol_bodegasal'] = $this->sol_bodegasal;
      $NM_val_form['firma_salida'] = $this->firma_salida;
      $NM_val_form['cont_manual'] = $this->cont_manual;
      $NM_val_form['nombrecompra'] = $this->nombrecompra;
      $NM_val_form['correocompras'] = $this->correocompras;
      $NM_val_form['lista_proveedor'] = $this->lista_proveedor;
      $NM_val_form['compras_consumo'] = $this->compras_consumo;
      $NM_val_form['correcomprasconsumo'] = $this->correcomprasconsumo;
      $NM_val_form['anticipo_cree'] = $this->anticipo_cree;
      $NM_val_form['retencion_cree'] = $this->retencion_cree;
      $NM_val_form['codigoempresa'] = $this->codigoempresa;
      $NM_val_form['resp_causacion1'] = $this->resp_causacion1;
      $NM_val_form['resp_causacion2'] = $this->resp_causacion2;
      if ($this->codigoempresa === "" || is_null($this->codigoempresa))  
      { 
          $this->codigoempresa = 0;
      } 
      if ($this->nombrecompra === "" || is_null($this->nombrecompra))  
      { 
          $this->nombrecompra = 0;
          $this->sc_force_zero[] = 'nombrecompra';
      } 
      if ($this->compras_consumo === "" || is_null($this->compras_consumo))  
      { 
          $this->compras_consumo = 0;
          $this->sc_force_zero[] = 'compras_consumo';
      } 
      if ($this->vigencia_coti === "" || is_null($this->vigencia_coti))  
      { 
          $this->vigencia_coti = 0;
          $this->sc_force_zero[] = 'vigencia_coti';
      } 
      if ($this->id_matriz === "" || is_null($this->id_matriz))  
      { 
          $this->id_matriz = 0;
          $this->sc_force_zero[] = 'id_matriz';
      } 
      if ($this->vig_fact_credito === "" || is_null($this->vig_fact_credito))  
      { 
          $this->vig_fact_credito = 0;
          $this->sc_force_zero[] = 'vig_fact_credito';
      } 
      if ($this->actividad_economica === "" || is_null($this->actividad_economica))  
      { 
          $this->actividad_economica = 0;
          $this->sc_force_zero[] = 'actividad_economica';
      } 
      if ($this->anticipo_cree === "" || is_null($this->anticipo_cree))  
      { 
          $this->anticipo_cree = 0;
          $this->sc_force_zero[] = 'anticipo_cree';
      } 
      if ($this->retencion_cree === "" || is_null($this->retencion_cree))  
      { 
          $this->retencion_cree = 0;
          $this->sc_force_zero[] = 'retencion_cree';
      } 
      if ($this->propina === "" || is_null($this->propina))  
      { 
          $this->propina = 0;
          $this->sc_force_zero[] = 'propina';
      } 
      if ($this->redondear === "" || is_null($this->redondear))  
      { 
          $this->redondear = 0;
          $this->sc_force_zero[] = 'redondear';
      } 
      if ($this->calculo_rent === "" || is_null($this->calculo_rent))  
      { 
          $this->calculo_rent = 0;
          $this->sc_force_zero[] = 'calculo_rent';
      } 
      if ($this->precio_notadebito_prov === "" || is_null($this->precio_notadebito_prov))  
      { 
          $this->precio_notadebito_prov = 0;
          $this->sc_force_zero[] = 'precio_notadebito_prov';
      } 
      if ($this->param_inv_manual === "" || is_null($this->param_inv_manual))  
      { 
          $this->param_inv_manual = 0;
          $this->sc_force_zero[] = 'param_inv_manual';
      } 
      if ($this->pvp_x_sede === "" || is_null($this->pvp_x_sede))  
      { 
          $this->pvp_x_sede = 0;
          $this->sc_force_zero[] = 'pvp_x_sede';
      } 
      if ($this->lista_proveedor === "" || is_null($this->lista_proveedor))  
      { 
          $this->lista_proveedor = 0;
          $this->sc_force_zero[] = 'lista_proveedor';
      } 
      if ($this->deo_elect_formato_pdf === "" || is_null($this->deo_elect_formato_pdf))  
      { 
          $this->deo_elect_formato_pdf = 0;
          $this->sc_force_zero[] = 'deo_elect_formato_pdf';
      } 
      if ($this->rentabilidad_con_impuestos === "" || is_null($this->rentabilidad_con_impuestos))  
      { 
          $this->rentabilidad_con_impuestos = 0;
          $this->sc_force_zero[] = 'rentabilidad_con_impuestos';
      } 
      if ($this->inv_precio_venta_unico === "" || is_null($this->inv_precio_venta_unico))  
      { 
          $this->inv_precio_venta_unico = 0;
          $this->sc_force_zero[] = 'inv_precio_venta_unico';
      } 
      if ($this->sol_bodegasal === "" || is_null($this->sol_bodegasal))  
      { 
          $this->sol_bodegasal = 0;
          $this->sc_force_zero[] = 'sol_bodegasal';
      } 
      if ($this->firma_salida === "" || is_null($this->firma_salida))  
      { 
          $this->firma_salida = 0;
          $this->sc_force_zero[] = 'firma_salida';
      } 
      if ($this->cont_manual === "" || is_null($this->cont_manual))  
      { 
          $this->cont_manual = 0;
          $this->sc_force_zero[] = 'cont_manual';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->razonsocial_before_qstr = $this->razonsocial;
          $this->razonsocial = substr($this->Db->qstr($this->razonsocial), 1, -1); 
          if ($this->razonsocial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->razonsocial = "null"; 
              $NM_val_null[] = "razonsocial";
          } 
          $this->nomcomercial_before_qstr = $this->nomcomercial;
          $this->nomcomercial = substr($this->Db->qstr($this->nomcomercial), 1, -1); 
          if ($this->nomcomercial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nomcomercial = "null"; 
              $NM_val_null[] = "nomcomercial";
          } 
          $this->replegal_before_qstr = $this->replegal;
          $this->replegal = substr($this->Db->qstr($this->replegal), 1, -1); 
          if ($this->replegal == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->replegal = "null"; 
              $NM_val_null[] = "replegal";
          } 
          $this->direccion_before_qstr = $this->direccion;
          $this->direccion = substr($this->Db->qstr($this->direccion), 1, -1); 
          if ($this->direccion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->direccion = "null"; 
              $NM_val_null[] = "direccion";
          } 
          $this->municipio_before_qstr = $this->municipio;
          $this->municipio = substr($this->Db->qstr($this->municipio), 1, -1); 
          if ($this->municipio == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->municipio = "null"; 
              $NM_val_null[] = "municipio";
          } 
          $this->departamento_before_qstr = $this->departamento;
          $this->departamento = substr($this->Db->qstr($this->departamento), 1, -1); 
          if ($this->departamento == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->departamento = "null"; 
              $NM_val_null[] = "departamento";
          } 
          $this->telempresa_before_qstr = $this->telempresa;
          $this->telempresa = substr($this->Db->qstr($this->telempresa), 1, -1); 
          if ($this->telempresa == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->telempresa = "null"; 
              $NM_val_null[] = "telempresa";
          } 
          $this->correo_before_qstr = $this->correo;
          $this->correo = substr($this->Db->qstr($this->correo), 1, -1); 
          if ($this->correo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->correo = "null"; 
              $NM_val_null[] = "correo";
          } 
          $this->prefijo_before_qstr = $this->prefijo;
          $this->prefijo = substr($this->Db->qstr($this->prefijo), 1, -1); 
          if ($this->prefijo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->prefijo = "null"; 
              $NM_val_null[] = "prefijo";
          } 
          $this->pagina_before_qstr = $this->pagina;
          $this->pagina = substr($this->Db->qstr($this->pagina), 1, -1); 
          if ($this->pagina == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pagina = "null"; 
              $NM_val_null[] = "pagina";
          } 
          $this->logo_before_qstr = $this->logo;
          $this->logo = substr($this->Db->qstr($this->logo), 1, -1); 
          if ($this->logo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->logo = "null"; 
              $NM_val_null[] = "logo";
          } 
          $this->correocompras_before_qstr = $this->correocompras;
          $this->correocompras = substr($this->Db->qstr($this->correocompras), 1, -1); 
          if ($this->correocompras == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->correocompras = "null"; 
              $NM_val_null[] = "correocompras";
          } 
          $this->movil_before_qstr = $this->movil;
          $this->movil = substr($this->Db->qstr($this->movil), 1, -1); 
          if ($this->movil == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->movil = "null"; 
              $NM_val_null[] = "movil";
          } 
          $this->correcomprasconsumo_before_qstr = $this->correcomprasconsumo;
          $this->correcomprasconsumo = substr($this->Db->qstr($this->correcomprasconsumo), 1, -1); 
          if ($this->correcomprasconsumo == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->correcomprasconsumo = "null"; 
              $NM_val_null[] = "correcomprasconsumo";
          } 
          $this->pie_facturapdf_before_qstr = $this->pie_facturapdf;
          $this->pie_facturapdf = substr($this->Db->qstr($this->pie_facturapdf), 1, -1); 
          if ($this->pie_facturapdf == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pie_facturapdf = "null"; 
              $NM_val_null[] = "pie_facturapdf";
          } 
          $this->pie_facturapos_before_qstr = $this->pie_facturapos;
          $this->pie_facturapos = substr($this->Db->qstr($this->pie_facturapos), 1, -1); 
          if ($this->pie_facturapos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pie_facturapos = "null"; 
              $NM_val_null[] = "pie_facturapos";
          } 
          $this->pie_cotizacion_before_qstr = $this->pie_cotizacion;
          $this->pie_cotizacion = substr($this->Db->qstr($this->pie_cotizacion), 1, -1); 
          if ($this->pie_cotizacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pie_cotizacion = "null"; 
              $NM_val_null[] = "pie_cotizacion";
          } 
          $this->traslado_sin_exi_before_qstr = $this->traslado_sin_exi;
          $this->traslado_sin_exi = substr($this->Db->qstr($this->traslado_sin_exi), 1, -1); 
          if ($this->traslado_sin_exi == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->traslado_sin_exi = "null"; 
              $NM_val_null[] = "traslado_sin_exi";
          } 
          $this->parametro_devolucion_before_qstr = $this->parametro_devolucion;
          $this->parametro_devolucion = substr($this->Db->qstr($this->parametro_devolucion), 1, -1); 
          if ($this->parametro_devolucion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->parametro_devolucion = "null"; 
              $NM_val_null[] = "parametro_devolucion";
          } 
          $this->refe_art_before_qstr = $this->refe_art;
          $this->refe_art = substr($this->Db->qstr($this->refe_art), 1, -1); 
          if ($this->refe_art == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->refe_art = "null"; 
              $NM_val_null[] = "refe_art";
          } 
          $this->resp_causacion1_before_qstr = $this->resp_causacion1;
          $this->resp_causacion1 = substr($this->Db->qstr($this->resp_causacion1), 1, -1); 
          if ($this->resp_causacion1 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resp_causacion1 = "null"; 
              $NM_val_null[] = "resp_causacion1";
          } 
          $this->resp_causacion2_before_qstr = $this->resp_causacion2;
          $this->resp_causacion2 = substr($this->Db->qstr($this->resp_causacion2), 1, -1); 
          if ($this->resp_causacion2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resp_causacion2 = "null"; 
              $NM_val_null[] = "resp_causacion2";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 form_empresa_mob_pack_ajax_response();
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
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where (prefijo = '" . $this->prefijo . "') AND (codigoempresa <> $this->codigoempresa)";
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
                          form_empresa_mob_pack_ajax_response();
                      }
                      exit;
                  }
              }
              elseif (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_ukey'] . " Prefijo"); 
                  $this->nmgp_opcao = "nada"; 
                  $aUpdateOk[] = 'prefijo';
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
                  $SC_fields_update[] = "razonsocial = '$this->razonsocial', nomcomercial = '$this->nomcomercial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', correo = '$this->correo', prefijo = '$this->prefijo', pagina = '$this->pagina', nombrecompra = $this->nombrecompra, correocompras = '$this->correocompras', movil = '$this->movil', compras_consumo = $this->compras_consumo, correcomprasconsumo = '$this->correcomprasconsumo', vigencia_coti = $this->vigencia_coti, id_matriz = $this->id_matriz, vig_fact_credito = $this->vig_fact_credito, actividad_economica = $this->actividad_economica, anticipo_cree = $this->anticipo_cree, retencion_cree = $this->retencion_cree, propina = $this->propina, redondear = $this->redondear, pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', calculo_rent = $this->calculo_rent, traslado_sin_exi = '$this->traslado_sin_exi', precio_notadebito_prov = $this->precio_notadebito_prov, parametro_devolucion = '$this->parametro_devolucion', param_inv_manual = $this->param_inv_manual, refe_art = '$this->refe_art', pvp_x_sede = $this->pvp_x_sede, resp_causacion1 = '$this->resp_causacion1', resp_causacion2 = '$this->resp_causacion2', lista_proveedor = $this->lista_proveedor, deo_elect_formato_pdf = $this->deo_elect_formato_pdf, rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos, inv_precio_venta_unico = $this->inv_precio_venta_unico, sol_bodegasal = $this->sol_bodegasal, firma_salida = $this->firma_salida, cont_manual = $this->cont_manual"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "razonsocial = '$this->razonsocial', nomcomercial = '$this->nomcomercial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', correo = '$this->correo', prefijo = '$this->prefijo', pagina = '$this->pagina', nombrecompra = $this->nombrecompra, correocompras = '$this->correocompras', movil = '$this->movil', compras_consumo = $this->compras_consumo, correcomprasconsumo = '$this->correcomprasconsumo', vigencia_coti = $this->vigencia_coti, id_matriz = $this->id_matriz, vig_fact_credito = $this->vig_fact_credito, actividad_economica = $this->actividad_economica, anticipo_cree = $this->anticipo_cree, retencion_cree = $this->retencion_cree, propina = $this->propina, redondear = $this->redondear, pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', calculo_rent = $this->calculo_rent, traslado_sin_exi = '$this->traslado_sin_exi', precio_notadebito_prov = $this->precio_notadebito_prov, parametro_devolucion = '$this->parametro_devolucion', param_inv_manual = $this->param_inv_manual, refe_art = '$this->refe_art', pvp_x_sede = $this->pvp_x_sede, resp_causacion1 = '$this->resp_causacion1', resp_causacion2 = '$this->resp_causacion2', lista_proveedor = $this->lista_proveedor, deo_elect_formato_pdf = $this->deo_elect_formato_pdf, rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos, inv_precio_venta_unico = $this->inv_precio_venta_unico, sol_bodegasal = $this->sol_bodegasal, firma_salida = $this->firma_salida, cont_manual = $this->cont_manual"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "razonsocial = '$this->razonsocial', nomcomercial = '$this->nomcomercial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', correo = '$this->correo', prefijo = '$this->prefijo', pagina = '$this->pagina', nombrecompra = $this->nombrecompra, correocompras = '$this->correocompras', movil = '$this->movil', compras_consumo = $this->compras_consumo, correcomprasconsumo = '$this->correcomprasconsumo', vigencia_coti = $this->vigencia_coti, id_matriz = $this->id_matriz, vig_fact_credito = $this->vig_fact_credito, actividad_economica = $this->actividad_economica, anticipo_cree = $this->anticipo_cree, retencion_cree = $this->retencion_cree, propina = $this->propina, redondear = $this->redondear, pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', calculo_rent = $this->calculo_rent, traslado_sin_exi = '$this->traslado_sin_exi', precio_notadebito_prov = $this->precio_notadebito_prov, parametro_devolucion = '$this->parametro_devolucion', param_inv_manual = $this->param_inv_manual, refe_art = '$this->refe_art', pvp_x_sede = $this->pvp_x_sede, resp_causacion1 = '$this->resp_causacion1', resp_causacion2 = '$this->resp_causacion2', lista_proveedor = $this->lista_proveedor, deo_elect_formato_pdf = $this->deo_elect_formato_pdf, rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos, inv_precio_venta_unico = $this->inv_precio_venta_unico, sol_bodegasal = $this->sol_bodegasal, firma_salida = $this->firma_salida, cont_manual = $this->cont_manual"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "razonsocial = '$this->razonsocial', nomcomercial = '$this->nomcomercial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', correo = '$this->correo', prefijo = '$this->prefijo', pagina = '$this->pagina', nombrecompra = $this->nombrecompra, correocompras = '$this->correocompras', movil = '$this->movil', compras_consumo = $this->compras_consumo, correcomprasconsumo = '$this->correcomprasconsumo', vigencia_coti = $this->vigencia_coti, id_matriz = $this->id_matriz, vig_fact_credito = $this->vig_fact_credito, actividad_economica = $this->actividad_economica, anticipo_cree = $this->anticipo_cree, retencion_cree = $this->retencion_cree, propina = $this->propina, redondear = $this->redondear, pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', calculo_rent = $this->calculo_rent, traslado_sin_exi = '$this->traslado_sin_exi', precio_notadebito_prov = $this->precio_notadebito_prov, parametro_devolucion = '$this->parametro_devolucion', param_inv_manual = $this->param_inv_manual, refe_art = '$this->refe_art', pvp_x_sede = $this->pvp_x_sede, resp_causacion1 = '$this->resp_causacion1', resp_causacion2 = '$this->resp_causacion2', lista_proveedor = $this->lista_proveedor, deo_elect_formato_pdf = $this->deo_elect_formato_pdf, rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos, inv_precio_venta_unico = $this->inv_precio_venta_unico, sol_bodegasal = $this->sol_bodegasal, firma_salida = $this->firma_salida, cont_manual = $this->cont_manual"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "razonsocial = '$this->razonsocial', nomcomercial = '$this->nomcomercial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', correo = '$this->correo', prefijo = '$this->prefijo', pagina = '$this->pagina', nombrecompra = $this->nombrecompra, correocompras = '$this->correocompras', movil = '$this->movil', compras_consumo = $this->compras_consumo, correcomprasconsumo = '$this->correcomprasconsumo', vigencia_coti = $this->vigencia_coti, id_matriz = $this->id_matriz, vig_fact_credito = $this->vig_fact_credito, actividad_economica = $this->actividad_economica, anticipo_cree = $this->anticipo_cree, retencion_cree = $this->retencion_cree, propina = $this->propina, redondear = $this->redondear, pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', calculo_rent = $this->calculo_rent, traslado_sin_exi = '$this->traslado_sin_exi', precio_notadebito_prov = $this->precio_notadebito_prov, parametro_devolucion = '$this->parametro_devolucion', param_inv_manual = $this->param_inv_manual, refe_art = '$this->refe_art', pvp_x_sede = $this->pvp_x_sede, resp_causacion1 = '$this->resp_causacion1', resp_causacion2 = '$this->resp_causacion2', lista_proveedor = $this->lista_proveedor, deo_elect_formato_pdf = $this->deo_elect_formato_pdf, rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos, inv_precio_venta_unico = $this->inv_precio_venta_unico, sol_bodegasal = $this->sol_bodegasal, firma_salida = $this->firma_salida, cont_manual = $this->cont_manual"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "razonsocial = '$this->razonsocial', nomcomercial = '$this->nomcomercial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', correo = '$this->correo', prefijo = '$this->prefijo', pagina = '$this->pagina', nombrecompra = $this->nombrecompra, correocompras = '$this->correocompras', movil = '$this->movil', compras_consumo = $this->compras_consumo, correcomprasconsumo = '$this->correcomprasconsumo', vigencia_coti = $this->vigencia_coti, id_matriz = $this->id_matriz, vig_fact_credito = $this->vig_fact_credito, actividad_economica = $this->actividad_economica, anticipo_cree = $this->anticipo_cree, retencion_cree = $this->retencion_cree, propina = $this->propina, redondear = $this->redondear, pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', calculo_rent = $this->calculo_rent, traslado_sin_exi = '$this->traslado_sin_exi', precio_notadebito_prov = $this->precio_notadebito_prov, parametro_devolucion = '$this->parametro_devolucion', param_inv_manual = $this->param_inv_manual, refe_art = '$this->refe_art', pvp_x_sede = $this->pvp_x_sede, resp_causacion1 = '$this->resp_causacion1', resp_causacion2 = '$this->resp_causacion2', lista_proveedor = $this->lista_proveedor, deo_elect_formato_pdf = $this->deo_elect_formato_pdf, rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos, inv_precio_venta_unico = $this->inv_precio_venta_unico, sol_bodegasal = $this->sol_bodegasal, firma_salida = $this->firma_salida, cont_manual = $this->cont_manual"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "razonsocial = '$this->razonsocial', nomcomercial = '$this->nomcomercial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', correo = '$this->correo', prefijo = '$this->prefijo', pagina = '$this->pagina', nombrecompra = $this->nombrecompra, correocompras = '$this->correocompras', movil = '$this->movil', compras_consumo = $this->compras_consumo, correcomprasconsumo = '$this->correcomprasconsumo', vigencia_coti = $this->vigencia_coti, id_matriz = $this->id_matriz, vig_fact_credito = $this->vig_fact_credito, actividad_economica = $this->actividad_economica, anticipo_cree = $this->anticipo_cree, retencion_cree = $this->retencion_cree, propina = $this->propina, redondear = $this->redondear, pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', calculo_rent = $this->calculo_rent, traslado_sin_exi = '$this->traslado_sin_exi', precio_notadebito_prov = $this->precio_notadebito_prov, parametro_devolucion = '$this->parametro_devolucion', param_inv_manual = $this->param_inv_manual, refe_art = '$this->refe_art', pvp_x_sede = $this->pvp_x_sede, resp_causacion1 = '$this->resp_causacion1', resp_causacion2 = '$this->resp_causacion2', lista_proveedor = $this->lista_proveedor, deo_elect_formato_pdf = $this->deo_elect_formato_pdf, rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos, inv_precio_venta_unico = $this->inv_precio_venta_unico, sol_bodegasal = $this->sol_bodegasal, firma_salida = $this->firma_salida, cont_manual = $this->cont_manual"; 
              } 
              $aDoNotUpdate = array();
              $aEraseFiles  = array();
              $temp_cmd_sql = "";
              if ($this->logo_limpa == "S")
              {
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/";
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['logo']);
                  if ($this->logo != "null")
                  {
                      $this->logo = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "logo = '" . $this->logo . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "logo = '" . $this->logo . "'";
                  }
                  $this->logo = "";
              }
              else
              {
                  if ($this->logo != "none" && $this->logo != "")
                  {
                      $NM_conteudo =  $this->logo;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " logo = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " logo = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "logo";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE codigoempresa = $this->codigoempresa ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE codigoempresa = $this->codigoempresa ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE codigoempresa = $this->codigoempresa ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE codigoempresa = $this->codigoempresa ";  
              }  
              else  
              {
                  $comando .= " WHERE codigoempresa = $this->codigoempresa ";  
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
                                  form_empresa_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              $this->razonsocial = $this->razonsocial_before_qstr;
              $this->nomcomercial = $this->nomcomercial_before_qstr;
              $this->replegal = $this->replegal_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->municipio = $this->municipio_before_qstr;
              $this->departamento = $this->departamento_before_qstr;
              $this->telempresa = $this->telempresa_before_qstr;
              $this->correo = $this->correo_before_qstr;
              $this->prefijo = $this->prefijo_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->logo = $this->logo_before_qstr;
              $this->correocompras = $this->correocompras_before_qstr;
              $this->movil = $this->movil_before_qstr;
              $this->correcomprasconsumo = $this->correcomprasconsumo_before_qstr;
              $this->pie_facturapdf = $this->pie_facturapdf_before_qstr;
              $this->pie_facturapos = $this->pie_facturapos_before_qstr;
              $this->pie_cotizacion = $this->pie_cotizacion_before_qstr;
              $this->traslado_sin_exi = $this->traslado_sin_exi_before_qstr;
              $this->parametro_devolucion = $this->parametro_devolucion_before_qstr;
              $this->refe_art = $this->refe_art_before_qstr;
              $this->resp_causacion1 = $this->resp_causacion1_before_qstr;
              $this->resp_causacion2 = $this->resp_causacion2_before_qstr;
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              if ($this->logo_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['logo_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if (!empty($aEraseFiles))
              {
                  foreach ($aEraseFiles as $aEraseData)
                  {
                      $sEraseFile = $aEraseData['dir'] . $aEraseData['file'];
                      if (@is_file($sEraseFile))
                      {
                          @unlink($sEraseFile);
                      }
                  }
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
                  $this->NM_ajax_info['fldList']['logo_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }


              if     (isset($NM_val_form) && isset($NM_val_form['codigoempresa'])) { $this->codigoempresa = $NM_val_form['codigoempresa']; }
              elseif (isset($this->codigoempresa)) { $this->nm_limpa_alfa($this->codigoempresa); }
              if     (isset($NM_val_form) && isset($NM_val_form['razonsocial'])) { $this->razonsocial = $NM_val_form['razonsocial']; }
              elseif (isset($this->razonsocial)) { $this->nm_limpa_alfa($this->razonsocial); }
              if     (isset($NM_val_form) && isset($NM_val_form['nomcomercial'])) { $this->nomcomercial = $NM_val_form['nomcomercial']; }
              elseif (isset($this->nomcomercial)) { $this->nm_limpa_alfa($this->nomcomercial); }
              if     (isset($NM_val_form) && isset($NM_val_form['replegal'])) { $this->replegal = $NM_val_form['replegal']; }
              elseif (isset($this->replegal)) { $this->nm_limpa_alfa($this->replegal); }
              if     (isset($NM_val_form) && isset($NM_val_form['direccion'])) { $this->direccion = $NM_val_form['direccion']; }
              elseif (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
              if     (isset($NM_val_form) && isset($NM_val_form['municipio'])) { $this->municipio = $NM_val_form['municipio']; }
              elseif (isset($this->municipio)) { $this->nm_limpa_alfa($this->municipio); }
              if     (isset($NM_val_form) && isset($NM_val_form['departamento'])) { $this->departamento = $NM_val_form['departamento']; }
              elseif (isset($this->departamento)) { $this->nm_limpa_alfa($this->departamento); }
              if     (isset($NM_val_form) && isset($NM_val_form['telempresa'])) { $this->telempresa = $NM_val_form['telempresa']; }
              elseif (isset($this->telempresa)) { $this->nm_limpa_alfa($this->telempresa); }
              if     (isset($NM_val_form) && isset($NM_val_form['correo'])) { $this->correo = $NM_val_form['correo']; }
              elseif (isset($this->correo)) { $this->nm_limpa_alfa($this->correo); }
              if     (isset($NM_val_form) && isset($NM_val_form['prefijo'])) { $this->prefijo = $NM_val_form['prefijo']; }
              elseif (isset($this->prefijo)) { $this->nm_limpa_alfa($this->prefijo); }
              if     (isset($NM_val_form) && isset($NM_val_form['pagina'])) { $this->pagina = $NM_val_form['pagina']; }
              elseif (isset($this->pagina)) { $this->nm_limpa_alfa($this->pagina); }
              if     (isset($NM_val_form) && isset($NM_val_form['nombrecompra'])) { $this->nombrecompra = $NM_val_form['nombrecompra']; }
              elseif (isset($this->nombrecompra)) { $this->nm_limpa_alfa($this->nombrecompra); }
              if     (isset($NM_val_form) && isset($NM_val_form['correocompras'])) { $this->correocompras = $NM_val_form['correocompras']; }
              elseif (isset($this->correocompras)) { $this->nm_limpa_alfa($this->correocompras); }
              if     (isset($NM_val_form) && isset($NM_val_form['movil'])) { $this->movil = $NM_val_form['movil']; }
              elseif (isset($this->movil)) { $this->nm_limpa_alfa($this->movil); }
              if     (isset($NM_val_form) && isset($NM_val_form['compras_consumo'])) { $this->compras_consumo = $NM_val_form['compras_consumo']; }
              elseif (isset($this->compras_consumo)) { $this->nm_limpa_alfa($this->compras_consumo); }
              if     (isset($NM_val_form) && isset($NM_val_form['correcomprasconsumo'])) { $this->correcomprasconsumo = $NM_val_form['correcomprasconsumo']; }
              elseif (isset($this->correcomprasconsumo)) { $this->nm_limpa_alfa($this->correcomprasconsumo); }
              if     (isset($NM_val_form) && isset($NM_val_form['vigencia_coti'])) { $this->vigencia_coti = $NM_val_form['vigencia_coti']; }
              elseif (isset($this->vigencia_coti)) { $this->nm_limpa_alfa($this->vigencia_coti); }
              if     (isset($NM_val_form) && isset($NM_val_form['id_matriz'])) { $this->id_matriz = $NM_val_form['id_matriz']; }
              elseif (isset($this->id_matriz)) { $this->nm_limpa_alfa($this->id_matriz); }
              if     (isset($NM_val_form) && isset($NM_val_form['vig_fact_credito'])) { $this->vig_fact_credito = $NM_val_form['vig_fact_credito']; }
              elseif (isset($this->vig_fact_credito)) { $this->nm_limpa_alfa($this->vig_fact_credito); }
              if     (isset($NM_val_form) && isset($NM_val_form['actividad_economica'])) { $this->actividad_economica = $NM_val_form['actividad_economica']; }
              elseif (isset($this->actividad_economica)) { $this->nm_limpa_alfa($this->actividad_economica); }
              if     (isset($NM_val_form) && isset($NM_val_form['anticipo_cree'])) { $this->anticipo_cree = $NM_val_form['anticipo_cree']; }
              elseif (isset($this->anticipo_cree)) { $this->nm_limpa_alfa($this->anticipo_cree); }
              if     (isset($NM_val_form) && isset($NM_val_form['retencion_cree'])) { $this->retencion_cree = $NM_val_form['retencion_cree']; }
              elseif (isset($this->retencion_cree)) { $this->nm_limpa_alfa($this->retencion_cree); }
              if     (isset($NM_val_form) && isset($NM_val_form['propina'])) { $this->propina = $NM_val_form['propina']; }
              elseif (isset($this->propina)) { $this->nm_limpa_alfa($this->propina); }
              if     (isset($NM_val_form) && isset($NM_val_form['redondear'])) { $this->redondear = $NM_val_form['redondear']; }
              elseif (isset($this->redondear)) { $this->nm_limpa_alfa($this->redondear); }
              if     (isset($NM_val_form) && isset($NM_val_form['pie_facturapdf'])) { $this->pie_facturapdf = $NM_val_form['pie_facturapdf']; }
              elseif (isset($this->pie_facturapdf)) { $this->nm_limpa_alfa($this->pie_facturapdf); }
              if     (isset($NM_val_form) && isset($NM_val_form['pie_facturapos'])) { $this->pie_facturapos = $NM_val_form['pie_facturapos']; }
              elseif (isset($this->pie_facturapos)) { $this->nm_limpa_alfa($this->pie_facturapos); }
              if     (isset($NM_val_form) && isset($NM_val_form['pie_cotizacion'])) { $this->pie_cotizacion = $NM_val_form['pie_cotizacion']; }
              elseif (isset($this->pie_cotizacion)) { $this->nm_limpa_alfa($this->pie_cotizacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['calculo_rent'])) { $this->calculo_rent = $NM_val_form['calculo_rent']; }
              elseif (isset($this->calculo_rent)) { $this->nm_limpa_alfa($this->calculo_rent); }
              if     (isset($NM_val_form) && isset($NM_val_form['traslado_sin_exi'])) { $this->traslado_sin_exi = $NM_val_form['traslado_sin_exi']; }
              elseif (isset($this->traslado_sin_exi)) { $this->nm_limpa_alfa($this->traslado_sin_exi); }
              if     (isset($NM_val_form) && isset($NM_val_form['precio_notadebito_prov'])) { $this->precio_notadebito_prov = $NM_val_form['precio_notadebito_prov']; }
              elseif (isset($this->precio_notadebito_prov)) { $this->nm_limpa_alfa($this->precio_notadebito_prov); }
              if     (isset($NM_val_form) && isset($NM_val_form['parametro_devolucion'])) { $this->parametro_devolucion = $NM_val_form['parametro_devolucion']; }
              elseif (isset($this->parametro_devolucion)) { $this->nm_limpa_alfa($this->parametro_devolucion); }
              if     (isset($NM_val_form) && isset($NM_val_form['param_inv_manual'])) { $this->param_inv_manual = $NM_val_form['param_inv_manual']; }
              elseif (isset($this->param_inv_manual)) { $this->nm_limpa_alfa($this->param_inv_manual); }
              if     (isset($NM_val_form) && isset($NM_val_form['refe_art'])) { $this->refe_art = $NM_val_form['refe_art']; }
              elseif (isset($this->refe_art)) { $this->nm_limpa_alfa($this->refe_art); }
              if     (isset($NM_val_form) && isset($NM_val_form['pvp_x_sede'])) { $this->pvp_x_sede = $NM_val_form['pvp_x_sede']; }
              elseif (isset($this->pvp_x_sede)) { $this->nm_limpa_alfa($this->pvp_x_sede); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_causacion1'])) { $this->resp_causacion1 = $NM_val_form['resp_causacion1']; }
              elseif (isset($this->resp_causacion1)) { $this->nm_limpa_alfa($this->resp_causacion1); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_causacion2'])) { $this->resp_causacion2 = $NM_val_form['resp_causacion2']; }
              elseif (isset($this->resp_causacion2)) { $this->nm_limpa_alfa($this->resp_causacion2); }
              if     (isset($NM_val_form) && isset($NM_val_form['lista_proveedor'])) { $this->lista_proveedor = $NM_val_form['lista_proveedor']; }
              elseif (isset($this->lista_proveedor)) { $this->nm_limpa_alfa($this->lista_proveedor); }
              if     (isset($NM_val_form) && isset($NM_val_form['deo_elect_formato_pdf'])) { $this->deo_elect_formato_pdf = $NM_val_form['deo_elect_formato_pdf']; }
              elseif (isset($this->deo_elect_formato_pdf)) { $this->nm_limpa_alfa($this->deo_elect_formato_pdf); }
              if     (isset($NM_val_form) && isset($NM_val_form['rentabilidad_con_impuestos'])) { $this->rentabilidad_con_impuestos = $NM_val_form['rentabilidad_con_impuestos']; }
              elseif (isset($this->rentabilidad_con_impuestos)) { $this->nm_limpa_alfa($this->rentabilidad_con_impuestos); }
              if     (isset($NM_val_form) && isset($NM_val_form['inv_precio_venta_unico'])) { $this->inv_precio_venta_unico = $NM_val_form['inv_precio_venta_unico']; }
              elseif (isset($this->inv_precio_venta_unico)) { $this->nm_limpa_alfa($this->inv_precio_venta_unico); }
              if     (isset($NM_val_form) && isset($NM_val_form['sol_bodegasal'])) { $this->sol_bodegasal = $NM_val_form['sol_bodegasal']; }
              elseif (isset($this->sol_bodegasal)) { $this->nm_limpa_alfa($this->sol_bodegasal); }
              if     (isset($NM_val_form) && isset($NM_val_form['firma_salida'])) { $this->firma_salida = $NM_val_form['firma_salida']; }
              elseif (isset($this->firma_salida)) { $this->nm_limpa_alfa($this->firma_salida); }
              if     (isset($NM_val_form) && isset($NM_val_form['cont_manual'])) { $this->cont_manual = $NM_val_form['cont_manual']; }
              elseif (isset($this->cont_manual)) { $this->nm_limpa_alfa($this->cont_manual); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('id_matriz', 'actividad_economica', 'razonsocial', 'nomcomercial', 'direccion', 'telempresa', 'movil', 'replegal', 'correo', 'pagina', 'departamento', 'municipio', 'prefijo', 'logo', 'vigencia_coti', 'vig_fact_credito', 'pie_cotizacion', 'pie_facturapdf', 'pie_facturapos', 'redondear', 'pvp_x_sede', 'refe_art', 'calculo_rent', 'rentabilidad_con_impuestos', 'traslado_sin_exi', 'parametro_devolucion', 'param_inv_manual', 'precio_notadebito_prov', 'inv_precio_venta_unico', 'propina', 'deo_elect_formato_pdf', 'sol_bodegasal', 'firma_salida', 'cont_manual', 'nombrecompra', 'correocompras', 'lista_proveedor', 'compras_consumo', 'correcomprasconsumo', 'anticipo_cree', 'retencion_cree', 'codigoempresa', 'resp_causacion1', 'resp_causacion2'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['decimal_db'] == ",") 
          {
              $this->nm_poe_aspas_decimal();
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
          { 
              $NM_seq_auto = "NULL, ";
              $NM_cmp_auto = "codigoempresa, ";
          } 
          $bInsertOk = true;
          $aInsertOk = array(); 
              $Cmd_Unique = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where prefijo = '" . $this->prefijo . "'";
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
                          form_empresa_mob_pack_ajax_response();
                          exit;
                      }
                  }
              }
              elseif (0 < $rsUni->fields[0])
              {
                  $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_inst_uniq'] . " Prefijo"); 
                  $this->nmgp_opcao = "nada"; 
                  $GLOBALS["erro_incl"] = 1; 
                  $aInsertOk[] = 'prefijo';
                  $rsUni->Close();
              }
              else
              {
                  $rsUni->Close();
              }
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      form_empresa_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $dir_file = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->logo_scfile_name, $dir_file, "logo");
              if (trim($this->logo_scfile_name) != $_test_file)
              {
                  $this->logo_scfile_name = $_test_file;
                  $this->logo = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES ('$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual) VALUES (" . $NM_seq_auto . "'$this->razonsocial', '$this->nomcomercial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', '$this->correo', '$this->prefijo', '$this->pagina', '$this->logo', $this->nombrecompra, '$this->correocompras', '$this->movil', $this->compras_consumo, '$this->correcomprasconsumo', $this->vigencia_coti, $this->id_matriz, $this->vig_fact_credito, $this->actividad_economica, $this->anticipo_cree, $this->retencion_cree, $this->propina, $this->redondear, '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->calculo_rent, '$this->traslado_sin_exi', $this->precio_notadebito_prov, '$this->parametro_devolucion', $this->param_inv_manual, '$this->refe_art', $this->pvp_x_sede, '$this->resp_causacion1', '$this->resp_causacion2', $this->lista_proveedor, $this->deo_elect_formato_pdf, $this->rentabilidad_con_impuestos, $this->inv_precio_venta_unico, $this->sol_bodegasal, $this->firma_salida, $this->cont_manual)"; 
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
                              form_empresa_mob_pack_ajax_response();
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
                          form_empresa_mob_pack_ajax_response();
                      }
                      exit; 
                  } 
                  $this->codigoempresa =  $rsy->fields[0];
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
                  $this->codigoempresa = $rsy->fields[0];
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
                  $this->codigoempresa = $rsy->fields[0];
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
                  $this->codigoempresa = $rsy->fields[0];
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
                  $this->codigoempresa = $rsy->fields[0];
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
                  $this->codigoempresa = $rsy->fields[0];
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
                  $this->codigoempresa = $rsy->fields[0];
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
                  $this->codigoempresa = $rsy->fields[0];
                  $rsy->Close(); 
              } 
              $this->razonsocial = $this->razonsocial_before_qstr;
              $this->nomcomercial = $this->nomcomercial_before_qstr;
              $this->replegal = $this->replegal_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->municipio = $this->municipio_before_qstr;
              $this->departamento = $this->departamento_before_qstr;
              $this->telempresa = $this->telempresa_before_qstr;
              $this->correo = $this->correo_before_qstr;
              $this->prefijo = $this->prefijo_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->logo = $this->logo_before_qstr;
              $this->correocompras = $this->correocompras_before_qstr;
              $this->movil = $this->movil_before_qstr;
              $this->correcomprasconsumo = $this->correcomprasconsumo_before_qstr;
              $this->pie_facturapdf = $this->pie_facturapdf_before_qstr;
              $this->pie_facturapos = $this->pie_facturapos_before_qstr;
              $this->pie_cotizacion = $this->pie_cotizacion_before_qstr;
              $this->traslado_sin_exi = $this->traslado_sin_exi_before_qstr;
              $this->parametro_devolucion = $this->parametro_devolucion_before_qstr;
              $this->refe_art = $this->refe_art_before_qstr;
              $this->resp_causacion1 = $this->resp_causacion1_before_qstr;
              $this->resp_causacion2 = $this->resp_causacion2_before_qstr;
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql)) 
              { 
              }   
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']);
              }

              $dir_img = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
              if (nm_mkdir($dir_img))  
              { 
                  $arq_logo = fopen($this->SC_IMG_logo, "r") ; 
                  $reg_logo = fread($arq_logo, filesize($this->SC_IMG_logo)) ; 
                  fclose($arq_logo) ;  
                  $arq_logo = fopen($dir_img . trim($this->logo_scfile_name), "w") ; 
                  fwrite($arq_logo, $reg_logo) ;  
                  fclose($arq_logo) ;  
              } 
              $this->sc_evento = "insert"; 
              $this->razonsocial = $this->razonsocial_before_qstr;
              $this->nomcomercial = $this->nomcomercial_before_qstr;
              $this->replegal = $this->replegal_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->municipio = $this->municipio_before_qstr;
              $this->departamento = $this->departamento_before_qstr;
              $this->telempresa = $this->telempresa_before_qstr;
              $this->correo = $this->correo_before_qstr;
              $this->prefijo = $this->prefijo_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->logo = $this->logo_before_qstr;
              $this->correocompras = $this->correocompras_before_qstr;
              $this->movil = $this->movil_before_qstr;
              $this->correcomprasconsumo = $this->correcomprasconsumo_before_qstr;
              $this->pie_facturapdf = $this->pie_facturapdf_before_qstr;
              $this->pie_facturapos = $this->pie_facturapos_before_qstr;
              $this->pie_cotizacion = $this->pie_cotizacion_before_qstr;
              $this->traslado_sin_exi = $this->traslado_sin_exi_before_qstr;
              $this->parametro_devolucion = $this->parametro_devolucion_before_qstr;
              $this->refe_art = $this->refe_art_before_qstr;
              $this->resp_causacion1 = $this->resp_causacion1_before_qstr;
              $this->resp_causacion2 = $this->resp_causacion2_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['decimal_db'] == ",") 
      {
          $this->nm_tira_aspas_decimal();
      }
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->codigoempresa = substr($this->Db->qstr($this->codigoempresa), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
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
          $aEraseFiles = array();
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
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where codigoempresa = $this->codigoempresa "); 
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
                          form_empresa_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
                  $sDirErase     = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/"; 
                  $aEraseFiles[] = array('dir' => $sDirErase, 'file' => $this->nmgp_dados_form['logo']);
              if (!empty($aEraseFiles))
              {
                  foreach ($aEraseFiles as $aEraseData)
                  {
                      $sEraseFile = $aEraseData['dir'] . $aEraseData['file'];
                      if (@is_file($sEraseFile))
                      {
                          @unlink($sEraseFile);
                      }
                  }
              }
              $this->sc_evento = "delete"; 
              if (empty($this->sc_erro_delete)) {
                  $this->record_delete_ok = true;
              }
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']);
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codigoempresa = $this->codigoempresa;
    $original_correo = $this->correo;
    $original_departamento = $this->departamento;
    $original_direccion = $this->direccion;
    $original_municipio = $this->municipio;
    $original_razonsocial = $this->razonsocial;
    $original_telempresa = $this->telempresa;
}
  $created_sede_id = $this->create_sede();
$created_centro_costo_id = $this->create_centro_costo($created_sede_id);
$this->create_sub_centro_costo($created_sede_id, $created_centro_costo_id);

if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_codigoempresa != $this->codigoempresa || (isset($bFlagRead_codigoempresa) && $bFlagRead_codigoempresa)))
    {
        $this->ajax_return_values_codigoempresa(true);
    }
    if (($original_correo != $this->correo || (isset($bFlagRead_correo) && $bFlagRead_correo)))
    {
        $this->ajax_return_values_correo(true);
    }
    if (($original_departamento != $this->departamento || (isset($bFlagRead_departamento) && $bFlagRead_departamento)))
    {
        $this->ajax_return_values_departamento(true);
    }
    if (($original_direccion != $this->direccion || (isset($bFlagRead_direccion) && $bFlagRead_direccion)))
    {
        $this->ajax_return_values_direccion(true);
    }
    if (($original_municipio != $this->municipio || (isset($bFlagRead_municipio) && $bFlagRead_municipio)))
    {
        $this->ajax_return_values_municipio(true);
    }
    if (($original_razonsocial != $this->razonsocial || (isset($bFlagRead_razonsocial) && $bFlagRead_razonsocial)))
    {
        $this->ajax_return_values_razonsocial(true);
    }
    if (($original_telempresa != $this->telempresa || (isset($bFlagRead_telempresa) && $bFlagRead_telempresa)))
    {
        $this->ajax_return_values_telempresa(true);
    }
}
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['parms'] = "codigoempresa?#?$this->codigoempresa?@?"; 
      }
      $this->nmgp_dados_form['logo'] = ""; 
      $this->logo_limpa = ""; 
      $this->logo_salva = ""; 
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->codigoempresa = null === $this->codigoempresa ? null : substr($this->Db->qstr($this->codigoempresa), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['iframe_evento'] = $this->sc_evento; 
      } 
      if (!isset($this->nmgp_opcao) || empty($this->nmgp_opcao)) 
      { 
          if (empty($this->codigoempresa)) 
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
      if ($this->nmgp_opcao != "nada" && (trim($this->codigoempresa) == "")) 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_form_empresa_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total'] = $qt_geral_reg_form_empresa_mob;
          $rt->Close(); 
          if ($this->nmgp_opcao == "igual" && isset($this->NM_btn_navega) && 'S' == $this->NM_btn_navega && !empty($this->codigoempresa))
          {
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $Key_Where = "codigoempresa < $this->codigoempresa "; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $Key_Where = "codigoempresa < $this->codigoempresa "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $Key_Where = "codigoempresa < $this->codigoempresa "; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $Key_Where = "codigoempresa < $this->codigoempresa "; 
              }
              else  
              {
                  $Key_Where = "codigoempresa < $this->codigoempresa "; 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_form_empresa_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] > $qt_geral_reg_form_empresa_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = $qt_geral_reg_form_empresa_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = $qt_geral_reg_form_empresa_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_form_empresa_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT codigoempresa, razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT codigoempresa, razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT codigoempresa, razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT codigoempresa, razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT codigoempresa, razonsocial, nomcomercial, replegal, direccion, municipio, departamento, telempresa, correo, prefijo, pagina, logo, nombrecompra, correocompras, movil, compras_consumo, correcomprasconsumo, vigencia_coti, id_matriz, vig_fact_credito, actividad_economica, anticipo_cree, retencion_cree, propina, redondear, pie_facturapdf, pie_facturapos, pie_cotizacion, calculo_rent, traslado_sin_exi, precio_notadebito_prov, parametro_devolucion, param_inv_manual, refe_art, pvp_x_sede, resp_causacion1, resp_causacion2, lista_proveedor, deo_elect_formato_pdf, rentabilidad_con_impuestos, inv_precio_venta_unico, sol_bodegasal, firma_salida, cont_manual from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_adm_clientes']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $aWhere[] = "codigoempresa = $this->codigoempresa"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $aWhere[] = "codigoempresa = $this->codigoempresa"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $aWhere[] = "codigoempresa = $this->codigoempresa"; 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $aWhere[] = "codigoempresa = $this->codigoempresa"; 
              }  
              else  
              {
                  $aWhere[] = "codigoempresa = $this->codigoempresa"; 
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
          $sc_order_by = "codigoempresa";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter'] = true;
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
              $this->codigoempresa = $rs->fields[0] ; 
              $this->nmgp_dados_select['codigoempresa'] = $this->codigoempresa;
              $this->razonsocial = $rs->fields[1] ; 
              $this->nmgp_dados_select['razonsocial'] = $this->razonsocial;
              $this->nomcomercial = $rs->fields[2] ; 
              $this->nmgp_dados_select['nomcomercial'] = $this->nomcomercial;
              $this->replegal = $rs->fields[3] ; 
              $this->nmgp_dados_select['replegal'] = $this->replegal;
              $this->direccion = $rs->fields[4] ; 
              $this->nmgp_dados_select['direccion'] = $this->direccion;
              $this->municipio = $rs->fields[5] ; 
              $this->nmgp_dados_select['municipio'] = $this->municipio;
              $this->departamento = $rs->fields[6] ; 
              $this->nmgp_dados_select['departamento'] = $this->departamento;
              $this->telempresa = $rs->fields[7] ; 
              $this->nmgp_dados_select['telempresa'] = $this->telempresa;
              $this->correo = $rs->fields[8] ; 
              $this->nmgp_dados_select['correo'] = $this->correo;
              $this->prefijo = $rs->fields[9] ; 
              $this->nmgp_dados_select['prefijo'] = $this->prefijo;
              $this->pagina = $rs->fields[10] ; 
              $this->nmgp_dados_select['pagina'] = $this->pagina;
              $this->logo = $rs->fields[11] ; 
              $this->nmgp_dados_select['logo'] = $this->logo;
              $this->nombrecompra = $rs->fields[12] ; 
              $this->nmgp_dados_select['nombrecompra'] = $this->nombrecompra;
              $this->correocompras = $rs->fields[13] ; 
              $this->nmgp_dados_select['correocompras'] = $this->correocompras;
              $this->movil = $rs->fields[14] ; 
              $this->nmgp_dados_select['movil'] = $this->movil;
              $this->compras_consumo = $rs->fields[15] ; 
              $this->nmgp_dados_select['compras_consumo'] = $this->compras_consumo;
              $this->correcomprasconsumo = $rs->fields[16] ; 
              $this->nmgp_dados_select['correcomprasconsumo'] = $this->correcomprasconsumo;
              $this->vigencia_coti = $rs->fields[17] ; 
              $this->nmgp_dados_select['vigencia_coti'] = $this->vigencia_coti;
              $this->id_matriz = $rs->fields[18] ; 
              $this->nmgp_dados_select['id_matriz'] = $this->id_matriz;
              $this->vig_fact_credito = $rs->fields[19] ; 
              $this->nmgp_dados_select['vig_fact_credito'] = $this->vig_fact_credito;
              $this->actividad_economica = $rs->fields[20] ; 
              $this->nmgp_dados_select['actividad_economica'] = $this->actividad_economica;
              $this->anticipo_cree = $rs->fields[21] ; 
              $this->nmgp_dados_select['anticipo_cree'] = $this->anticipo_cree;
              $this->retencion_cree = $rs->fields[22] ; 
              $this->nmgp_dados_select['retencion_cree'] = $this->retencion_cree;
              $this->propina = trim($rs->fields[23]) ; 
              $this->nmgp_dados_select['propina'] = $this->propina;
              $this->redondear = $rs->fields[24] ; 
              $this->nmgp_dados_select['redondear'] = $this->redondear;
              $this->pie_facturapdf = $rs->fields[25] ; 
              $this->nmgp_dados_select['pie_facturapdf'] = $this->pie_facturapdf;
              $this->pie_facturapos = $rs->fields[26] ; 
              $this->nmgp_dados_select['pie_facturapos'] = $this->pie_facturapos;
              $this->pie_cotizacion = $rs->fields[27] ; 
              $this->nmgp_dados_select['pie_cotizacion'] = $this->pie_cotizacion;
              $this->calculo_rent = $rs->fields[28] ; 
              $this->nmgp_dados_select['calculo_rent'] = $this->calculo_rent;
              $this->traslado_sin_exi = $rs->fields[29] ; 
              $this->nmgp_dados_select['traslado_sin_exi'] = $this->traslado_sin_exi;
              $this->precio_notadebito_prov = $rs->fields[30] ; 
              $this->nmgp_dados_select['precio_notadebito_prov'] = $this->precio_notadebito_prov;
              $this->parametro_devolucion = $rs->fields[31] ; 
              $this->nmgp_dados_select['parametro_devolucion'] = $this->parametro_devolucion;
              $this->param_inv_manual = $rs->fields[32] ; 
              $this->nmgp_dados_select['param_inv_manual'] = $this->param_inv_manual;
              $this->refe_art = $rs->fields[33] ; 
              $this->nmgp_dados_select['refe_art'] = $this->refe_art;
              $this->pvp_x_sede = $rs->fields[34] ; 
              $this->nmgp_dados_select['pvp_x_sede'] = $this->pvp_x_sede;
              $this->resp_causacion1 = $rs->fields[35] ; 
              $this->nmgp_dados_select['resp_causacion1'] = $this->resp_causacion1;
              $this->resp_causacion2 = $rs->fields[36] ; 
              $this->nmgp_dados_select['resp_causacion2'] = $this->resp_causacion2;
              $this->lista_proveedor = $rs->fields[37] ; 
              $this->nmgp_dados_select['lista_proveedor'] = $this->lista_proveedor;
              $this->deo_elect_formato_pdf = $rs->fields[38] ; 
              $this->nmgp_dados_select['deo_elect_formato_pdf'] = $this->deo_elect_formato_pdf;
              $this->rentabilidad_con_impuestos = $rs->fields[39] ; 
              $this->nmgp_dados_select['rentabilidad_con_impuestos'] = $this->rentabilidad_con_impuestos;
              $this->inv_precio_venta_unico = $rs->fields[40] ; 
              $this->nmgp_dados_select['inv_precio_venta_unico'] = $this->inv_precio_venta_unico;
              $this->sol_bodegasal = $rs->fields[41] ; 
              $this->nmgp_dados_select['sol_bodegasal'] = $this->sol_bodegasal;
              $this->firma_salida = $rs->fields[42] ; 
              $this->nmgp_dados_select['firma_salida'] = $this->firma_salida;
              $this->cont_manual = $rs->fields[43] ; 
              $this->nmgp_dados_select['cont_manual'] = $this->cont_manual;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->codigoempresa = (string)$this->codigoempresa; 
              $this->nombrecompra = (string)$this->nombrecompra; 
              $this->compras_consumo = (string)$this->compras_consumo; 
              $this->vigencia_coti = (string)$this->vigencia_coti; 
              $this->id_matriz = (string)$this->id_matriz; 
              $this->vig_fact_credito = (string)$this->vig_fact_credito; 
              $this->actividad_economica = (string)$this->actividad_economica; 
              $this->anticipo_cree = (string)$this->anticipo_cree; 
              $this->retencion_cree = (string)$this->retencion_cree; 
              $this->propina = (strpos(strtolower($this->propina), "e")) ? (float)$this->propina : $this->propina; 
              $this->propina = (string)$this->propina; 
              $this->redondear = (string)$this->redondear; 
              $this->calculo_rent = (string)$this->calculo_rent; 
              $this->precio_notadebito_prov = (string)$this->precio_notadebito_prov; 
              $this->param_inv_manual = (string)$this->param_inv_manual; 
              $this->pvp_x_sede = (string)$this->pvp_x_sede; 
              $this->lista_proveedor = (string)$this->lista_proveedor; 
              $this->deo_elect_formato_pdf = (string)$this->deo_elect_formato_pdf; 
              $this->rentabilidad_con_impuestos = (string)$this->rentabilidad_con_impuestos; 
              $this->inv_precio_venta_unico = (string)$this->inv_precio_venta_unico; 
              $this->sol_bodegasal = (string)$this->sol_bodegasal; 
              $this->firma_salida = (string)$this->firma_salida; 
              $this->cont_manual = (string)$this->cont_manual; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['parms'] = "codigoempresa?#?$this->codigoempresa?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sub_dir'][0]  = "" . $_SESSION['nit_emp'];
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] < $qt_geral_reg_form_empresa_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opcao']   = '';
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
              $this->codigoempresa = "";  
              $this->nmgp_dados_form["codigoempresa"] = $this->codigoempresa;
              $this->razonsocial = "";  
              $this->nmgp_dados_form["razonsocial"] = $this->razonsocial;
              $this->nomcomercial = "";  
              $this->nmgp_dados_form["nomcomercial"] = $this->nomcomercial;
              $this->replegal = "";  
              $this->nmgp_dados_form["replegal"] = $this->replegal;
              $this->direccion = "";  
              $this->nmgp_dados_form["direccion"] = $this->direccion;
              $this->municipio = "";  
              $this->nmgp_dados_form["municipio"] = $this->municipio;
              $this->departamento = "";  
              $this->nmgp_dados_form["departamento"] = $this->departamento;
              $this->telempresa = "";  
              $this->nmgp_dados_form["telempresa"] = $this->telempresa;
              $this->correo = "";  
              $this->nmgp_dados_form["correo"] = $this->correo;
              $this->prefijo = "";  
              $this->nmgp_dados_form["prefijo"] = $this->prefijo;
              $this->pagina = "";  
              $this->nmgp_dados_form["pagina"] = $this->pagina;
              $this->logo = "";  
              $this->logo_ul_name = "" ;  
              $this->logo_ul_type = "" ;  
              $this->nmgp_dados_form["logo"] = $this->logo;
              $this->nombrecompra = "";  
              $this->nmgp_dados_form["nombrecompra"] = $this->nombrecompra;
              $this->correocompras = "";  
              $this->nmgp_dados_form["correocompras"] = $this->correocompras;
              $this->movil = "";  
              $this->nmgp_dados_form["movil"] = $this->movil;
              $this->compras_consumo = "";  
              $this->nmgp_dados_form["compras_consumo"] = $this->compras_consumo;
              $this->correcomprasconsumo = "";  
              $this->nmgp_dados_form["correcomprasconsumo"] = $this->correcomprasconsumo;
              $this->vigencia_coti = "";  
              $this->nmgp_dados_form["vigencia_coti"] = $this->vigencia_coti;
              $this->id_matriz = "";  
              $this->nmgp_dados_form["id_matriz"] = $this->id_matriz;
              $this->vig_fact_credito = "";  
              $this->nmgp_dados_form["vig_fact_credito"] = $this->vig_fact_credito;
              $this->actividad_economica = "";  
              $this->nmgp_dados_form["actividad_economica"] = $this->actividad_economica;
              $this->anticipo_cree = "";  
              $this->nmgp_dados_form["anticipo_cree"] = $this->anticipo_cree;
              $this->retencion_cree = "";  
              $this->nmgp_dados_form["retencion_cree"] = $this->retencion_cree;
              $this->propina = "";  
              $this->nmgp_dados_form["propina"] = $this->propina;
              $this->redondear = "";  
              $this->nmgp_dados_form["redondear"] = $this->redondear;
              $this->pie_facturapdf = "";  
              $this->nmgp_dados_form["pie_facturapdf"] = $this->pie_facturapdf;
              $this->pie_facturapos = "";  
              $this->nmgp_dados_form["pie_facturapos"] = $this->pie_facturapos;
              $this->pie_cotizacion = "";  
              $this->nmgp_dados_form["pie_cotizacion"] = $this->pie_cotizacion;
              $this->calculo_rent = "";  
              $this->nmgp_dados_form["calculo_rent"] = $this->calculo_rent;
              $this->traslado_sin_exi = "";  
              $this->nmgp_dados_form["traslado_sin_exi"] = $this->traslado_sin_exi;
              $this->precio_notadebito_prov = "";  
              $this->nmgp_dados_form["precio_notadebito_prov"] = $this->precio_notadebito_prov;
              $this->parametro_devolucion = "";  
              $this->nmgp_dados_form["parametro_devolucion"] = $this->parametro_devolucion;
              $this->param_inv_manual = "";  
              $this->nmgp_dados_form["param_inv_manual"] = $this->param_inv_manual;
              $this->refe_art = "";  
              $this->nmgp_dados_form["refe_art"] = $this->refe_art;
              $this->pvp_x_sede = "";  
              $this->nmgp_dados_form["pvp_x_sede"] = $this->pvp_x_sede;
              $this->resp_causacion1 = "";  
              $this->nmgp_dados_form["resp_causacion1"] = $this->resp_causacion1;
              $this->resp_causacion2 = "";  
              $this->nmgp_dados_form["resp_causacion2"] = $this->resp_causacion2;
              $this->lista_proveedor = "";  
              $this->nmgp_dados_form["lista_proveedor"] = $this->lista_proveedor;
              $this->deo_elect_formato_pdf = "";  
              $this->nmgp_dados_form["deo_elect_formato_pdf"] = $this->deo_elect_formato_pdf;
              $this->rentabilidad_con_impuestos = "";  
              $this->nmgp_dados_form["rentabilidad_con_impuestos"] = $this->rentabilidad_con_impuestos;
              $this->inv_precio_venta_unico = "";  
              $this->nmgp_dados_form["inv_precio_venta_unico"] = $this->inv_precio_venta_unico;
              $this->sol_bodegasal = "";  
              $this->nmgp_dados_form["sol_bodegasal"] = $this->sol_bodegasal;
              $this->firma_salida = "";  
              $this->nmgp_dados_form["firma_salida"] = $this->firma_salida;
              $this->cont_manual = "";  
              $this->nmgp_dados_form["cont_manual"] = $this->cont_manual;
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['foreign_key'] as $sFKName => $sFKValue)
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa < $this->codigoempresa" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->codigoempresa = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " where codigoempresa > $this->codigoempresa" . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (isset($rs->fields[0]) && $rs->fields[0] != "") 
     { 
         $this->codigoempresa = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select min(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
     { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
     }  
     if (!isset($rs->fields[0]) || $rs->EOF) 
     { 
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter']))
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
     $this->codigoempresa = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
     }  
     else  
     {
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter; 
         $rs = $this->Db->Execute("select max(codigoempresa) from " . $this->Ini->nm_tabela . " " . $str_where_filter); 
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
     $this->codigoempresa = substr($this->Db->qstr($rs->fields[0]), 1, -1); 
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
       $this->SC_log_arr['keys']['codigoempresa'] =  $this->codigoempresa;
   }
// 
   function NM_gera_log_old() 
   {
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dados_select'];
           $this->SC_log_arr['fields']['razonsocial']['0'] =  $nmgp_dados_select['razonsocial'];
           $this->SC_log_arr['fields']['nomcomercial']['0'] =  $nmgp_dados_select['nomcomercial'];
           $this->SC_log_arr['fields']['replegal']['0'] =  $nmgp_dados_select['replegal'];
           $this->SC_log_arr['fields']['direccion']['0'] =  $nmgp_dados_select['direccion'];
           $this->SC_log_arr['fields']['municipio']['0'] =  $nmgp_dados_select['municipio'];
           $this->SC_log_arr['fields']['departamento']['0'] =  $nmgp_dados_select['departamento'];
           $this->SC_log_arr['fields']['telempresa']['0'] =  $nmgp_dados_select['telempresa'];
           $this->SC_log_arr['fields']['correo']['0'] =  $nmgp_dados_select['correo'];
           $this->SC_log_arr['fields']['prefijo']['0'] =  $nmgp_dados_select['prefijo'];
           $this->SC_log_arr['fields']['pagina']['0'] =  $nmgp_dados_select['pagina'];
           $this->SC_log_arr['fields']['logo']['0'] =  $nmgp_dados_select['logo'];
           $this->SC_log_arr['fields']['nombrecompra']['0'] =  $nmgp_dados_select['nombrecompra'];
           $this->SC_log_arr['fields']['correocompras']['0'] =  $nmgp_dados_select['correocompras'];
           $this->SC_log_arr['fields']['movil']['0'] =  $nmgp_dados_select['movil'];
           $this->SC_log_arr['fields']['compras_consumo']['0'] =  $nmgp_dados_select['compras_consumo'];
           $this->SC_log_arr['fields']['correcomprasconsumo']['0'] =  $nmgp_dados_select['correcomprasconsumo'];
           $this->SC_log_arr['fields']['vigencia_coti']['0'] =  $nmgp_dados_select['vigencia_coti'];
           $this->SC_log_arr['fields']['id_matriz']['0'] =  $nmgp_dados_select['id_matriz'];
           $this->SC_log_arr['fields']['vig_fact_credito']['0'] =  $nmgp_dados_select['vig_fact_credito'];
           $this->SC_log_arr['fields']['actividad_economica']['0'] =  $nmgp_dados_select['actividad_economica'];
           $this->SC_log_arr['fields']['anticipo_cree']['0'] =  $nmgp_dados_select['anticipo_cree'];
           $this->SC_log_arr['fields']['retencion_cree']['0'] =  $nmgp_dados_select['retencion_cree'];
           $this->SC_log_arr['fields']['propina']['0'] =  $nmgp_dados_select['propina'];
           $this->SC_log_arr['fields']['redondear']['0'] =  $nmgp_dados_select['redondear'];
           $this->SC_log_arr['fields']['pie_facturapdf']['0'] =  $nmgp_dados_select['pie_facturapdf'];
           $this->SC_log_arr['fields']['pie_facturapos']['0'] =  $nmgp_dados_select['pie_facturapos'];
           $this->SC_log_arr['fields']['pie_cotizacion']['0'] =  $nmgp_dados_select['pie_cotizacion'];
           $this->SC_log_arr['fields']['calculo_rent']['0'] =  $nmgp_dados_select['calculo_rent'];
           $this->SC_log_arr['fields']['traslado_sin_exi']['0'] =  $nmgp_dados_select['traslado_sin_exi'];
           $this->SC_log_arr['fields']['precio_notadebito_prov']['0'] =  $nmgp_dados_select['precio_notadebito_prov'];
           $this->SC_log_arr['fields']['parametro_devolucion']['0'] =  $nmgp_dados_select['parametro_devolucion'];
           $this->SC_log_arr['fields']['param_inv_manual']['0'] =  $nmgp_dados_select['param_inv_manual'];
           $this->SC_log_arr['fields']['refe_art']['0'] =  $nmgp_dados_select['refe_art'];
           $this->SC_log_arr['fields']['pvp_x_sede']['0'] =  $nmgp_dados_select['pvp_x_sede'];
           $this->SC_log_arr['fields']['resp_causacion1']['0'] =  $nmgp_dados_select['resp_causacion1'];
           $this->SC_log_arr['fields']['resp_causacion2']['0'] =  $nmgp_dados_select['resp_causacion2'];
           $this->SC_log_arr['fields']['lista_proveedor']['0'] =  $nmgp_dados_select['lista_proveedor'];
           $this->SC_log_arr['fields']['deo_elect_formato_pdf']['0'] =  $nmgp_dados_select['deo_elect_formato_pdf'];
           $this->SC_log_arr['fields']['rentabilidad_con_impuestos']['0'] =  $nmgp_dados_select['rentabilidad_con_impuestos'];
           $this->SC_log_arr['fields']['inv_precio_venta_unico']['0'] =  $nmgp_dados_select['inv_precio_venta_unico'];
           $this->SC_log_arr['fields']['sol_bodegasal']['0'] =  $nmgp_dados_select['sol_bodegasal'];
           $this->SC_log_arr['fields']['firma_salida']['0'] =  $nmgp_dados_select['firma_salida'];
           $this->SC_log_arr['fields']['cont_manual']['0'] =  $nmgp_dados_select['cont_manual'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['razonsocial']['1'] =  $this->razonsocial;
       $this->SC_log_arr['fields']['nomcomercial']['1'] =  $this->nomcomercial;
       $this->SC_log_arr['fields']['replegal']['1'] =  $this->replegal;
       $this->SC_log_arr['fields']['direccion']['1'] =  $this->direccion;
       $this->SC_log_arr['fields']['municipio']['1'] =  $this->municipio;
       $this->SC_log_arr['fields']['departamento']['1'] =  $this->departamento;
       $this->SC_log_arr['fields']['telempresa']['1'] =  $this->telempresa;
       $this->SC_log_arr['fields']['correo']['1'] =  $this->correo;
       $this->SC_log_arr['fields']['prefijo']['1'] =  $this->prefijo;
       $this->SC_log_arr['fields']['pagina']['1'] =  $this->pagina;
       $this->SC_log_arr['fields']['logo']['1'] =  $this->logo;
       $this->SC_log_arr['fields']['nombrecompra']['1'] =  $this->nombrecompra;
       $this->SC_log_arr['fields']['correocompras']['1'] =  $this->correocompras;
       $this->SC_log_arr['fields']['movil']['1'] =  $this->movil;
       $this->SC_log_arr['fields']['compras_consumo']['1'] =  $this->compras_consumo;
       $this->SC_log_arr['fields']['correcomprasconsumo']['1'] =  $this->correcomprasconsumo;
       $this->SC_log_arr['fields']['vigencia_coti']['1'] =  $this->vigencia_coti;
       $this->SC_log_arr['fields']['id_matriz']['1'] =  $this->id_matriz;
       $this->SC_log_arr['fields']['vig_fact_credito']['1'] =  $this->vig_fact_credito;
       $this->SC_log_arr['fields']['actividad_economica']['1'] =  $this->actividad_economica;
       $this->SC_log_arr['fields']['anticipo_cree']['1'] =  $this->anticipo_cree;
       $this->SC_log_arr['fields']['retencion_cree']['1'] =  $this->retencion_cree;
       $this->SC_log_arr['fields']['propina']['1'] =  $this->propina;
       $this->SC_log_arr['fields']['redondear']['1'] =  $this->redondear;
       $this->SC_log_arr['fields']['pie_facturapdf']['1'] =  $this->pie_facturapdf;
       $this->SC_log_arr['fields']['pie_facturapos']['1'] =  $this->pie_facturapos;
       $this->SC_log_arr['fields']['pie_cotizacion']['1'] =  $this->pie_cotizacion;
       $this->SC_log_arr['fields']['calculo_rent']['1'] =  $this->calculo_rent;
       $this->SC_log_arr['fields']['traslado_sin_exi']['1'] =  $this->traslado_sin_exi;
       $this->SC_log_arr['fields']['precio_notadebito_prov']['1'] =  $this->precio_notadebito_prov;
       $this->SC_log_arr['fields']['parametro_devolucion']['1'] =  $this->parametro_devolucion;
       $this->SC_log_arr['fields']['param_inv_manual']['1'] =  $this->param_inv_manual;
       $this->SC_log_arr['fields']['refe_art']['1'] =  $this->refe_art;
       $this->SC_log_arr['fields']['pvp_x_sede']['1'] =  $this->pvp_x_sede;
       $this->SC_log_arr['fields']['resp_causacion1']['1'] =  $this->resp_causacion1;
       $this->SC_log_arr['fields']['resp_causacion2']['1'] =  $this->resp_causacion2;
       $this->SC_log_arr['fields']['lista_proveedor']['1'] =  $this->lista_proveedor;
       $this->SC_log_arr['fields']['deo_elect_formato_pdf']['1'] =  $this->deo_elect_formato_pdf;
       $this->SC_log_arr['fields']['rentabilidad_con_impuestos']['1'] =  $this->rentabilidad_con_impuestos;
       $this->SC_log_arr['fields']['inv_precio_venta_unico']['1'] =  $this->inv_precio_venta_unico;
       $this->SC_log_arr['fields']['sol_bodegasal']['1'] =  $this->sol_bodegasal;
       $this->SC_log_arr['fields']['firma_salida']['1'] =  $this->firma_salida;
       $this->SC_log_arr['fields']['cont_manual']['1'] =  $this->cont_manual;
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
       $Log_labels['razonsocial'] =  "Razón Social";
       $Log_labels['nomcomercial'] =  "Nombre Comercial";
       $Log_labels['replegal'] =  "Responsable";
       $Log_labels['direccion'] =  "Dirección";
       $Log_labels['municipio'] =  "Municipio";
       $Log_labels['departamento'] =  "Departamento";
       $Log_labels['telempresa'] =  "Teléfono";
       $Log_labels['correo'] =  "E-mail";
       $Log_labels['prefijo'] =  "Prefijo";
       $Log_labels['pagina'] =  "Pagina";
       $Log_labels['logo'] =  "Logo";
       $Log_labels['nombrecompra'] =  "Responsable";
       $Log_labels['correocompras'] =  "E-mail";
       $Log_labels['movil'] =  "Móvil";
       $Log_labels['compras_consumo'] =  "Responsable";
       $Log_labels['correcomprasconsumo'] =  "E-mail";
       $Log_labels['vigencia_coti'] =  "Vigencia cotización (días)";
       $Log_labels['id_matriz'] =  "Empresa matriz";
       $Log_labels['vig_fact_credito'] =  "Vigencia Factura a Crédito (días)";
       $Log_labels['actividad_economica'] =  "Actividad Económica";
       $Log_labels['anticipo_cree'] =  "Cuenta Anticipo Renta";
       $Log_labels['retencion_cree'] =  "Cuenta Retención Renta";
       $Log_labels['propina'] =  "Porcentaje de propina (%)";
       $Log_labels['redondear'] =  "Aprox. Precios de Venta";
       $Log_labels['pie_facturapdf'] =  "Texto pie de factura pdf";
       $Log_labels['pie_facturapos'] =  "Texto pie de factura pos (tirilla)";
       $Log_labels['pie_cotizacion'] =  "Texto pie cotización";
       $Log_labels['calculo_rent'] =  "Calculo Rentabilidad";
       $Log_labels['traslado_sin_exi'] =  "Opciones de Traslado de Mercancía";
       $Log_labels['precio_notadebito_prov'] =  "Deshabilitar campo Valor en  Nota Debito Factura  Proveedor";
       $Log_labels['parametro_devolucion'] =  "Tipo devolución venta";
       $Log_labels['param_inv_manual'] =  "Método de contabilizar ajuste inventario manual";
       $Log_labels['refe_art'] =  "Opciones Tirilla de venta";
       $Log_labels['pvp_x_sede'] =  "Precio de venta al publico";
       $Log_labels['resp_causacion1'] =  "Resp Causación 1";
       $Log_labels['resp_causacion2'] =  "Resp Causación 2";
       $Log_labels['lista_proveedor'] =  "";
       $Log_labels['deo_elect_formato_pdf'] =  "Usar formato PDF de:";
       $Log_labels['rentabilidad_con_impuestos'] =  "";
       $Log_labels['inv_precio_venta_unico'] =  "¿Precio Venta unico para todas las sedes?";
       $Log_labels['sol_bodegasal'] =  "Solicitud Obligatoria en salida de materiales";
       $Log_labels['firma_salida'] =  "Nombre y Firma  obligatoria en salida de materiales";
       $Log_labels['cont_manual'] =  "Causación - Contabilidad  Manual ";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function compras_consumo_onChange()
{
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
  
$original_compras_consumo = $this->compras_consumo;
$original_correcomprasconsumo = $this->correcomprasconsumo;

$_SESSION['scriptcase']['form_empresa_mob']['contr_erro']='off';

 
      $nm_select = "select mail from empleados where id_t=$this->compras_consumo "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds1 = array();
     if ($this->compras_consumo != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds1[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds1 = false;
          $this->ds1_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->correcomprasconsumo =$this->ds1[0][0];



$modificado_compras_consumo = $this->compras_consumo;
$modificado_correcomprasconsumo = $this->correcomprasconsumo;
$this->nm_formatar_campos('compras_consumo', 'correcomprasconsumo');
if ($original_compras_consumo !== $modificado_compras_consumo || isset($this->nmgp_cmp_readonly['compras_consumo']) || (isset($bFlagRead_compras_consumo) && $bFlagRead_compras_consumo))
{
    $this->ajax_return_values_compras_consumo(true);
}
if ($original_correcomprasconsumo !== $modificado_correcomprasconsumo || isset($this->nmgp_cmp_readonly['correcomprasconsumo']) || (isset($bFlagRead_correcomprasconsumo) && $bFlagRead_correcomprasconsumo))
{
    $this->ajax_return_values_correcomprasconsumo(true);
}
$this->NM_ajax_info['event_field'] = 'compras';
form_empresa_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
}
function create_centro_costo($sede_id)
{
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
  
$insert_table  = 'empresa_centrocosto';
$insert_fields = array(
     'idalmacen' => "'".$sede_id."'",
     'nombre' 	 => "'CC ".$this->razonsocial ."'",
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
                form_empresa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_empresa_centrocosto_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_empresa_centrocosto_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_empresa_centrocosto_id = false;
          $this->ds_empresa_centrocosto_id_erro = $this->Db->ErrorMsg();
      } 
;

return $this->ds_empresa_centrocosto_id[0][0];
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
}
function create_sede()
{
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
  
$insert_table  = 'centrocostos';
$insert_fields = array(
     'razonsocial' 	=> "'".$this->razonsocial ."'",
     'es_bodega' 	=> "'1'",
     'reporte' 		=> "'1'",
     'idmatriz' 	=> "'".$this->codigoempresa ."'",
     'departamento' => "'".$this->departamento ."'",
     'cod_dane_dpto'=> "(SELECT codigo_dane FROM departamento WHERE iddepartamento = ".$this->departamento .")",
     'municipio' 	=> "'".$this->municipio ."'",
     'cod_dane_mun' => "(SELECT cod_dane_mun FROM municipio WHERE idmunicipios = ".$this->municipio .")",
     'direccion' 	=> "'".$this->direccion ."'",
     'telempresa' 	=> "'".$this->telempresa ."'",
     'correo' 		=> "'".$this->correo ."'",
     'centrocostos' => "'".$this->generate_prefijo_sede()."'",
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
                form_empresa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

 
      $nm_select = "SELECT LAST_INSERT_ID()"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_centrocostos_id = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_centrocostos_id[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_centrocostos_id = false;
          $this->ds_centrocostos_id_erro = $this->Db->ErrorMsg();
      } 
;

return $this->ds_centrocostos_id[0][0];
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
}
function create_sub_centro_costo($sede_id, $centro_costo_id)
{
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
  
$insert_table  = 'empresa_subcentrocosto';
$insert_fields = array(
     'idempresacentro' => "'".$centro_costo_id."'",
     'nombre' => "'SUBCC ".$this->razonsocial ."'",
     'id_sede' => "'".$sede_id."'",
     'estado' => "'0'",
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
                form_empresa_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
}
function generate_prefijo_sede()
{
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
  
 
      $nm_select = "
	SELECT 
		centrocostos 
	FROM 
		centrocostos 
	WHERE 
		idmatriz = $this->codigoempresa  
	ORDER BY codigoempresa DESC 
	LIMIT 1
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_consecutivo = array();
     if ($this->codigoempresa != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_consecutivo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_consecutivo = false;
          $this->ds_consecutivo_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$centro = !empty($this->ds_consecutivo ) ? $this->ds_consecutivo[0][0] : 0;;

$resultado = preg_replace("[^0-9]", "", $centro);

$conse = $resultado + 1;

 
      $nm_select = "SELECT prefijo FROM empresa WHERE codigoempresa = $this->codigoempresa "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_empresa_prefijo = array();
     if ($this->codigoempresa != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds_empresa_prefijo[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_empresa_prefijo = false;
          $this->ds_empresa_prefijo_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		  
$pre = $this->ds_empresa_prefijo[0][0];		  

$ref = $pre . "" . $conse;
$refsinespacio = str_replace(" ", "", "$ref");	
	
return $refsinespacio;
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
}
function nombrecompra_onChange()
{
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'on';
  
$original_nombrecompra = $this->nombrecompra;
$original_correocompras = $this->correocompras;

$_SESSION['scriptcase']['form_empresa_mob']['contr_erro']='off';

 
      $nm_select = "select mail from empleados where id_t=$this->nombrecompra "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->nombrecompra != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->correocompras =$this->ds[0][0];




$modificado_nombrecompra = $this->nombrecompra;
$modificado_correocompras = $this->correocompras;
$this->nm_formatar_campos('nombrecompra', 'correocompras');
if ($original_nombrecompra !== $modificado_nombrecompra || isset($this->nmgp_cmp_readonly['nombrecompra']) || (isset($bFlagRead_nombrecompra) && $bFlagRead_nombrecompra))
{
    $this->ajax_return_values_nombrecompra(true);
}
if ($original_correocompras !== $modificado_correocompras || isset($this->nmgp_cmp_readonly['correocompras']) || (isset($bFlagRead_correocompras) && $bFlagRead_correocompras))
{
    $this->ajax_return_values_correocompras(true);
}
$this->NM_ajax_info['event_field'] = 'nombrecompra';
form_empresa_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['form_empresa_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              form_empresa_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
//-- 
   if ($this->nmgp_opcao == "novo")
   { 
       $out_logo = "";  
   } 
   else 
   { 
       $out_logo = $this->logo;  
   } 
   if ($this->logo != "" && $this->logo != "none")   
   { 
       $path_logo = $this->Ini->root . $this->Ini->path_imagens . "" . $_SESSION['nit_emp'] . "/" . $this->logo;
       $md5_logo  = md5("" . $_SESSION['nit_emp'] . $this->logo);
       if (is_file($path_logo))  
       { 
           $NM_ler_img = true;
           $out_logo = $this->Ini->path_imag_temp . "/sc_logo_" . $md5_logo . ".gif" ;  
           if (is_file($this->Ini->root . $out_logo))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_logo) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_ler_img = false;
               } 
           } 
           if ($NM_ler_img) 
           { 
               $tmp_logo = fopen($path_logo, "r") ; 
               $reg_logo = fread($tmp_logo, filesize($path_logo)) ; 
               fclose($tmp_logo) ;  
               $arq_logo = fopen($this->Ini->root . $out_logo, "w") ;  
               fwrite($arq_logo, $reg_logo) ;  
               fclose($arq_logo) ;  
           } 
           $sc_obj_img = new nm_trata_img($this->Ini->root . $out_logo, true);
           $this->nmgp_return_img['logo'][0] = $sc_obj_img->getHeight();
           $this->nmgp_return_img['logo'][1] = $sc_obj_img->getWidth();
           $NM_redim_img = true;
           $out1_logo = $out_logo; 
           $md5_logo  = md5("" . $_SESSION['nit_emp'] . $this->logo);
           $out_logo = $this->Ini->path_imag_temp . "/sc_logo_250250" . $md5_logo . ".gif" ;  
           if (is_file($this->Ini->root . $out_logo))  
           { 
               $NM_img_time = filemtime($this->Ini->root . $out_logo) + 0; 
               if ($this->Ini->nm_timestamp < $NM_img_time)  
               { 
                   $NM_redim_img = false;
               } 
           } 
           if ($NM_redim_img) 
           { 
               if (!$this->Ini->Gd_missing)
               { 
                   $sc_obj_img = new nm_trata_img($this->Ini->root . $out1_logo, true);
                   $sc_obj_img->setWidth(250);
                   $sc_obj_img->setHeight(250);
                   $sc_obj_img->setManterAspecto(true);
                   $sc_obj_img->createImg($this->Ini->root . $out_logo);
               } 
               else 
               { 
                   $out_logo = $out1_logo;
               } 
           } 
       if ($this->Ini->Export_img_zip) {
           $this->Ini->Img_export_zip[] = $this->Ini->root . $out_logo;
           $out_logo = str_replace($this->Ini->path_imag_temp . "/", "", $out_logo);
       } 
       } 
   } 
   if (isset($_POST['nmgp_opcao']) && 'excluir' == $_POST['nmgp_opcao'] && $this->sc_evento != "delete" && (!isset($this->sc_evento_old) || 'delete' != $this->sc_evento_old))
   {
       global $temp_out_logo;
       if (isset($temp_out_logo))
       {
           $out_logo = $temp_out_logo;
       }
       global $temp_out1_logo;
       if (isset($temp_out1_logo))
       {
           $out1_logo = $temp_out1_logo;
       }
   }
        $this->initFormPages();
        include_once("form_empresa_mob_form0.php");
        include_once("form_empresa_mob_form1.php");
        include_once("form_empresa_mob_form2.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'pag4' => '1',
                        'pag2' => '2',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                        ),
                        'pag4' => array(
                                3 => 'on',
                                4 => 'on',
                                5 => 'on',
                                6 => 'on',
                                7 => 'on',
                                8 => 'on',
                                9 => 'on',
                                10 => 'on',
                                11 => 'on',
                                12 => 'on',
                        ),
                        'pag2' => array(
                                13 => 'on',
                                14 => 'on',
                                15 => 'on',
                                16 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'pag4',
                        4 => 'pag4',
                        5 => 'pag4',
                        6 => 'pag4',
                        7 => 'pag4',
                        8 => 'pag4',
                        9 => 'pag4',
                        10 => 'pag4',
                        11 => 'pag4',
                        12 => 'pag4',
                        13 => 'pag2',
                        14 => 'pag2',
                        15 => 'pag2',
                        16 => 'pag2',
                );

                if (!empty($this->Ini->nm_hidden_blocos)) {
                        foreach ($this->Ini->nm_hidden_blocos as $blockNo => $blockStatus) {
                                if ('off' == $blockStatus) {
                                        $this->Ini->nm_page_blocks[ $this->Ini->nm_block_page[$blockNo] ][$blockNo] = 'off';
                                }
                        }
                }

                foreach ($this->Ini->nm_page_blocks as $pageName => $pageBlocks) {
                        $hasDisplayedBlock = false;

                        foreach ($pageBlocks as $blockNo => $blockStatus) {
                                if ('on' == $blockStatus) {
                                        $hasDisplayedBlock = true;
                                }
                        }

                        if (!$hasDisplayedBlock) {
                                $this->Ini->nm_hidden_pages[$pageName] = 'off';
                        }
                }
        } // initFormPages

        function hideFormPages() {
                if (!empty($this->Ini->nm_hidden_pages)) {
?>
<script type="text/javascript">
$(function() {
        scResetPagesDisplay();
<?php
                        foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                                if ('off' == $pageStatus) {
?>
        scHidePage("<?php echo $this->Ini->nm_page_names[$pageName]; ?>");
<?php
                                }
                        }
?>
        scCheckNoPageSelected();
});
</script>
<?php
                }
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
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("codigoempresa", "razonsocial", "nit", "replegal", "direccion", "municipio", "departamento", "telempresa", "correo", "prefijo", "pagina"))) {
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['csrf_token'];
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

   function Form_lookup_id_matriz()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM empresa_matriz  ORDER BY razonsocial";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_id_matriz'][] = $rs->fields[0];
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
   function Form_lookup_redondear()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Decima?#?10?#?N?@?";
       $nmgp_def_dados .= "Centésima?#?100?#?N?@?";
       $nmgp_def_dados .= "Milésima?#?1000?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_pvp_x_sede()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "PVP. DIFERENTE X SEDE?#?0?#?S?@?";
       $nmgp_def_dados .= "PVP. IGUAL EN TODAS LAS SEDES?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_refe_art()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NOMBRE COMPLETO ARTICULO?#?AC?#?N?@?";
       $nmgp_def_dados .= "MOSTRAR PARTE NUMERO?#?PN?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_calculo_rent()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO APLICA?#?0?#?N?@?";
       $nmgp_def_dados .= "RENTABILIDAD SOBRE COSTO?#?1?#?N?@?";
       $nmgp_def_dados .= "RENTABILIDAD SOBRE VENTA?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_rentabilidad_con_impuestos()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "RENTABILIDAD CON IMPUESTOS EN REPORTES?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_traslado_sin_exi()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Traslado Sin Existencia?#?1?#?N?@?";
       $nmgp_def_dados .= "Editar Costo?#?2?#??@?";
       $nmgp_def_dados .= "Códigos de Barra?#?4?#?N?@?";
       $nmgp_def_dados .= "Costos en PDF?#?5?#?N?@?";
       $nmgp_def_dados .= "Mostrar Costo + Impuestos?#?6?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_parametro_devolucion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM devolucion_venta_tipo  ORDER BY descripcion";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'][] = $rs->fields[0];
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
   function Form_lookup_param_inv_manual()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "CUENTA CONTABLE DEL GRUPO?#?1?#?N?@?";
       $nmgp_def_dados .= "CUENTA CONTABLE DEL MODELO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_precio_notadebito_prov()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_inv_precio_venta_unico()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_deo_elect_formato_pdf()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Proveedor tecnológico?#?0?#?N?@?";
       $nmgp_def_dados .= "T-ONE ERP?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_sol_bodegasal()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_firma_salida()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_cont_manual()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_lista_proveedor()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Utiliza lista de precios en la OC?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_retencion_cree()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT id, concat(descripcion,' ', porcentaje,' - ',(select cuenta from puc where id_puc=cta_contable))  FROM tipo_retenciones  ORDER BY descripcion, porcentaje, cta_contable";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_retencion_cree'][] = $rs->fields[0];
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
   function Form_lookup_resp_causacion1()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion1'][] = $rs->fields[0];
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
   function Form_lookup_resp_causacion2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_resp_causacion2'][] = $rs->fields[0];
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
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              form_empresa_mob_pack_ajax_response();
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
              $this->SC_monta_condicao($comando, "codigoempresa", $arg_search, str_replace(",", ".", $data_search));
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "razonsocial", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "replegal", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "direccion", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_municipio($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "municipio", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $data_lookup = $this->SC_lookup_departamento($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "departamento", $arg_search, $data_lookup);
              }
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "telempresa", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "correo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "prefijo", $arg_search, $data_search);
          }
          if ($field == "SC_all_Cmp") 
          {
              $this->SC_monta_condicao($comando, "pagina", $arg_search, $data_search);
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_form_empresa_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['total'] = $qt_geral_reg_form_empresa_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_empresa_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          form_empresa_mob_pack_ajax_response();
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
      $nm_numeric[] = "codigoempresa";$nm_numeric[] = "nombrecompra";$nm_numeric[] = "compras_consumo";$nm_numeric[] = "vigencia_coti";$nm_numeric[] = "id_matriz";$nm_numeric[] = "vig_fact_credito";$nm_numeric[] = "actividad_economica";$nm_numeric[] = "anticipo_cree";$nm_numeric[] = "retencion_cree";$nm_numeric[] = "propina";$nm_numeric[] = "redondear";$nm_numeric[] = "calculo_rent";$nm_numeric[] = "precio_notadebito_prov";$nm_numeric[] = "param_inv_manual";$nm_numeric[] = "pvp_x_sede";$nm_numeric[] = "lista_proveedor";$nm_numeric[] = "deo_elect_formato_pdf";$nm_numeric[] = "rentabilidad_con_impuestos";$nm_numeric[] = "inv_precio_venta_unico";$nm_numeric[] = "sol_bodegasal";$nm_numeric[] = "firma_salida";$nm_numeric[] = "cont_manual";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['decimal_db'] == ".")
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
   function SC_lookup_municipio($condicao, $campo)
   {
       return $campo;
   }
   function SC_lookup_departamento($condicao, $campo)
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
       $nmgp_saida_form = "form_empresa_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "form_empresa_mob_fim.php";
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
       form_empresa_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['masterValue']);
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

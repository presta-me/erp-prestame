<?php
//
class centros_de_costos_mob_apl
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
   var $centrocostos;
   var $razonsocial;
   var $replegal;
   var $replegal_1;
   var $direccion;
   var $municipio;
   var $departamento;
   var $telempresa;
   var $ext;
   var $correo;
   var $pagina;
   var $idmatriz;
   var $idmatriz_1;
   var $bodega_inv;
   var $bodega_con;
   var $movil;
   var $cod_dane_dpto;
   var $cod_dane_mun;
   var $num_personas;
   var $vlr_max_inv;
   var $margen_inv;
   var $distribuir;
   var $distribuir_1;
   var $es_bodega;
   var $nit_oculto;
   var $razon_oculto;
   var $cod_autoriza;
   var $pie_facturapdf;
   var $pie_facturapos;
   var $pie_cotizacion;
   var $piepdf;
   var $piepos;
   var $piecoti;
   var $resp_autorizacion;
   var $resp_autorizacion_1;
   var $resp_autorizacion1;
   var $resp_autorizacion1_1;
   var $resp_dev;
   var $resp_dev1;
   var $resp_cupos;
   var $resp_cupos1;
   var $reporte;
   var $logo_op;
   var $resolucion_compra;
   var $resolucion_compra_1;
   var $whatsapp;
   var $auto_turno;
   var $auto_turno_1;
   var $dscto_gen;
   var $valor_consignacion;
   var $crea_req;
   var $crea_req_1;
   var $personal_compras;
   var $personal_compras_1;
   var $autoriza_req;
   var $autoriza_req_1;
   var $autoriza;
   var $autoriza_1;
   var $permiso_crear_req;
   var $permiso_crear_req_1;
   var $aprobador_rq;
   var $aprobador_rq_1;
   var $zona_id;
   var $zona_id_1;
   var $autoica;
   var $resp_inv1;
   var $resp_inv1_1;
   var $resp_inv2;
   var $resp_inv2_1;
   var $cen;
   var $cod;
   var $ip_permitids;
   var $presu;
   var $subcentro;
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
          if (isset($this->NM_ajax_info['param']['aprobador_rq']))
          {
              $this->aprobador_rq = $this->NM_ajax_info['param']['aprobador_rq'];
          }
          if (isset($this->NM_ajax_info['param']['auto_turno']))
          {
              $this->auto_turno = $this->NM_ajax_info['param']['auto_turno'];
          }
          if (isset($this->NM_ajax_info['param']['autoica']))
          {
              $this->autoica = $this->NM_ajax_info['param']['autoica'];
          }
          if (isset($this->NM_ajax_info['param']['autoriza']))
          {
              $this->autoriza = $this->NM_ajax_info['param']['autoriza'];
          }
          if (isset($this->NM_ajax_info['param']['autoriza_req']))
          {
              $this->autoriza_req = $this->NM_ajax_info['param']['autoriza_req'];
          }
          if (isset($this->NM_ajax_info['param']['bodega_con']))
          {
              $this->bodega_con = $this->NM_ajax_info['param']['bodega_con'];
          }
          if (isset($this->NM_ajax_info['param']['bodega_inv']))
          {
              $this->bodega_inv = $this->NM_ajax_info['param']['bodega_inv'];
          }
          if (isset($this->NM_ajax_info['param']['cen']))
          {
              $this->cen = $this->NM_ajax_info['param']['cen'];
          }
          if (isset($this->NM_ajax_info['param']['centrocostos']))
          {
              $this->centrocostos = $this->NM_ajax_info['param']['centrocostos'];
          }
          if (isset($this->NM_ajax_info['param']['cod']))
          {
              $this->cod = $this->NM_ajax_info['param']['cod'];
          }
          if (isset($this->NM_ajax_info['param']['cod_autoriza']))
          {
              $this->cod_autoriza = $this->NM_ajax_info['param']['cod_autoriza'];
          }
          if (isset($this->NM_ajax_info['param']['cod_dane_dpto']))
          {
              $this->cod_dane_dpto = $this->NM_ajax_info['param']['cod_dane_dpto'];
          }
          if (isset($this->NM_ajax_info['param']['cod_dane_mun']))
          {
              $this->cod_dane_mun = $this->NM_ajax_info['param']['cod_dane_mun'];
          }
          if (isset($this->NM_ajax_info['param']['codigoempresa']))
          {
              $this->codigoempresa = $this->NM_ajax_info['param']['codigoempresa'];
          }
          if (isset($this->NM_ajax_info['param']['correo']))
          {
              $this->correo = $this->NM_ajax_info['param']['correo'];
          }
          if (isset($this->NM_ajax_info['param']['crea_req']))
          {
              $this->crea_req = $this->NM_ajax_info['param']['crea_req'];
          }
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['departamento']))
          {
              $this->departamento = $this->NM_ajax_info['param']['departamento'];
          }
          if (isset($this->NM_ajax_info['param']['direccion']))
          {
              $this->direccion = $this->NM_ajax_info['param']['direccion'];
          }
          if (isset($this->NM_ajax_info['param']['distribuir']))
          {
              $this->distribuir = $this->NM_ajax_info['param']['distribuir'];
          }
          if (isset($this->NM_ajax_info['param']['dscto_gen']))
          {
              $this->dscto_gen = $this->NM_ajax_info['param']['dscto_gen'];
          }
          if (isset($this->NM_ajax_info['param']['es_bodega']))
          {
              $this->es_bodega = $this->NM_ajax_info['param']['es_bodega'];
          }
          if (isset($this->NM_ajax_info['param']['ext']))
          {
              $this->ext = $this->NM_ajax_info['param']['ext'];
          }
          if (isset($this->NM_ajax_info['param']['idmatriz']))
          {
              $this->idmatriz = $this->NM_ajax_info['param']['idmatriz'];
          }
          if (isset($this->NM_ajax_info['param']['margen_inv']))
          {
              $this->margen_inv = $this->NM_ajax_info['param']['margen_inv'];
          }
          if (isset($this->NM_ajax_info['param']['movil']))
          {
              $this->movil = $this->NM_ajax_info['param']['movil'];
          }
          if (isset($this->NM_ajax_info['param']['municipio']))
          {
              $this->municipio = $this->NM_ajax_info['param']['municipio'];
          }
          if (isset($this->NM_ajax_info['param']['nit_oculto']))
          {
              $this->nit_oculto = $this->NM_ajax_info['param']['nit_oculto'];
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
          if (isset($this->NM_ajax_info['param']['num_personas']))
          {
              $this->num_personas = $this->NM_ajax_info['param']['num_personas'];
          }
          if (isset($this->NM_ajax_info['param']['pagina']))
          {
              $this->pagina = $this->NM_ajax_info['param']['pagina'];
          }
          if (isset($this->NM_ajax_info['param']['permiso_crear_req']))
          {
              $this->permiso_crear_req = $this->NM_ajax_info['param']['permiso_crear_req'];
          }
          if (isset($this->NM_ajax_info['param']['personal_compras']))
          {
              $this->personal_compras = $this->NM_ajax_info['param']['personal_compras'];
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
          if (isset($this->NM_ajax_info['param']['piecoti']))
          {
              $this->piecoti = $this->NM_ajax_info['param']['piecoti'];
          }
          if (isset($this->NM_ajax_info['param']['piepdf']))
          {
              $this->piepdf = $this->NM_ajax_info['param']['piepdf'];
          }
          if (isset($this->NM_ajax_info['param']['piepos']))
          {
              $this->piepos = $this->NM_ajax_info['param']['piepos'];
          }
          if (isset($this->NM_ajax_info['param']['presu']))
          {
              $this->presu = $this->NM_ajax_info['param']['presu'];
          }
          if (isset($this->NM_ajax_info['param']['razon_oculto']))
          {
              $this->razon_oculto = $this->NM_ajax_info['param']['razon_oculto'];
          }
          if (isset($this->NM_ajax_info['param']['razonsocial']))
          {
              $this->razonsocial = $this->NM_ajax_info['param']['razonsocial'];
          }
          if (isset($this->NM_ajax_info['param']['replegal']))
          {
              $this->replegal = $this->NM_ajax_info['param']['replegal'];
          }
          if (isset($this->NM_ajax_info['param']['reporte']))
          {
              $this->reporte = $this->NM_ajax_info['param']['reporte'];
          }
          if (isset($this->NM_ajax_info['param']['resolucion_compra']))
          {
              $this->resolucion_compra = $this->NM_ajax_info['param']['resolucion_compra'];
          }
          if (isset($this->NM_ajax_info['param']['resp_autorizacion']))
          {
              $this->resp_autorizacion = $this->NM_ajax_info['param']['resp_autorizacion'];
          }
          if (isset($this->NM_ajax_info['param']['resp_autorizacion1']))
          {
              $this->resp_autorizacion1 = $this->NM_ajax_info['param']['resp_autorizacion1'];
          }
          if (isset($this->NM_ajax_info['param']['resp_cupos']))
          {
              $this->resp_cupos = $this->NM_ajax_info['param']['resp_cupos'];
          }
          if (isset($this->NM_ajax_info['param']['resp_cupos1']))
          {
              $this->resp_cupos1 = $this->NM_ajax_info['param']['resp_cupos1'];
          }
          if (isset($this->NM_ajax_info['param']['resp_dev']))
          {
              $this->resp_dev = $this->NM_ajax_info['param']['resp_dev'];
          }
          if (isset($this->NM_ajax_info['param']['resp_dev1']))
          {
              $this->resp_dev1 = $this->NM_ajax_info['param']['resp_dev1'];
          }
          if (isset($this->NM_ajax_info['param']['resp_inv1']))
          {
              $this->resp_inv1 = $this->NM_ajax_info['param']['resp_inv1'];
          }
          if (isset($this->NM_ajax_info['param']['resp_inv2']))
          {
              $this->resp_inv2 = $this->NM_ajax_info['param']['resp_inv2'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['subcentro']))
          {
              $this->subcentro = $this->NM_ajax_info['param']['subcentro'];
          }
          if (isset($this->NM_ajax_info['param']['telempresa']))
          {
              $this->telempresa = $this->NM_ajax_info['param']['telempresa'];
          }
          if (isset($this->NM_ajax_info['param']['valor_consignacion']))
          {
              $this->valor_consignacion = $this->NM_ajax_info['param']['valor_consignacion'];
          }
          if (isset($this->NM_ajax_info['param']['vlr_max_inv']))
          {
              $this->vlr_max_inv = $this->NM_ajax_info['param']['vlr_max_inv'];
          }
          if (isset($this->NM_ajax_info['param']['whatsapp']))
          {
              $this->whatsapp = $this->NM_ajax_info['param']['whatsapp'];
          }
          if (isset($this->NM_ajax_info['param']['zona_id']))
          {
              $this->zona_id = $this->NM_ajax_info['param']['zona_id'];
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
      if (isset($_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['embutida_parms']);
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
                 nm_limpa_str_centros_de_costos_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['total']);
          }
          if (!isset($_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['total']))
          {
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['total']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['parms']);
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
          $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new centros_de_costos_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("es");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['initialize'];
          $this->Db = $this->Ini->Db; 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['initialize']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['initialize'])
          {
              $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php

$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob'][$I_conf]  = $Conf_opt;
              }
          }
          }
          $this->Ini->init2();
      } 
      else 
      { 
         $this->nm_data = new nm_data("es");
      } 
      $_SESSION['sc_session'][$script_case_init]['centros_de_costos_mob']['upload_field_info'] = array();

      $this->Ini->Init_apl_lig = array();
      $this->List_apl_lig = array('grid_centrocodbar'=>array('type'=>'cons', 'lab'=>'Cod. Autorización', 'hint'=>'', 'img_on'=>'', 'img_off'=>''));
      if (isset($_SESSION['scriptcase']['menu_atual']) && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_outra_jan'] || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_modal']))
      {
          foreach ($this->List_apl_lig as $apl_name => $Lig_parms)
          {
              if (!isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name]))
              {
                  $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name] = rand(2, 10000);
              }
              $this->Ini->Init_apl_lig[$apl_name]['ini']     = "&script_case_init=" . $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init'][$apl_name];
              $this->Ini->Init_apl_lig[$apl_name]['type']    = $Lig_parms['type'];
              $this->Ini->Init_apl_lig[$apl_name]['lab']     = $Lig_parms['lab'];
              $this->Ini->Init_apl_lig[$apl_name]['hint']    = $Lig_parms['hint'];
              $this->Ini->Init_apl_lig[$apl_name]['img_on']  = $Lig_parms['img_on'];
              $this->Ini->Init_apl_lig[$apl_name]['img_off'] = $Lig_parms['img_off'];
          }
      }
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['centros_de_costos_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['centros_de_costos_mob'];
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
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['centros_de_costos_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['centros_de_costos_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('centros_de_costos_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['centros_de_costos_mob']['label'] = "ACTUALIZAR SEDE";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "centros_de_costos_mob")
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



      $_SESSION['scriptcase']['error_icon']['centros_de_costos_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__icnMensagemAlerta.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['centros_de_costos_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_call'] : $this->Embutida_call;

       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['goto']      = 'on';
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_orig'] = "";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_pesq'] = "";
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['centros_de_costos_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['centros_de_costos_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['centros_de_costos_mob'];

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

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_form'];
          if (!isset($this->logo_op)){$this->logo_op = $this->nmgp_dados_form['logo_op'];} 
          if (!isset($this->ip_permitids)){$this->ip_permitids = $this->nmgp_dados_form['ip_permitids'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("centros_de_costos_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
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

      if (is_file($this->Ini->path_aplicacao . 'centros_de_costos_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'centros_de_costos_mob_help.txt');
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
          require_once($this->Ini->path_embutida . 'centros_de_costos/centros_de_costos_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "centros_de_costos_mob_erro.class.php"); 
      }
      $this->Erro      = new centros_de_costos_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ($nm_opc_lookup != "lookup" && $nm_opc_php != "formphp")
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao']))
         { 
             if ($this->codigoempresa != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['centros_de_costos_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opc_ant'];
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_form'];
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
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_empresa_centrocosto_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_empresa_centrocosto_mob') . "/form_empresa_centrocosto_mob_apl.php");
          $this->form_empresa_centrocosto_mob = new form_empresa_centrocosto_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_empresa_subcentrocosto_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_empresa_subcentrocosto_mob') . "/form_empresa_subcentrocosto_mob_apl.php");
          $this->form_empresa_subcentrocosto_mob = new form_empresa_subcentrocosto_mob_apl;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['embutida_form'] = false;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['embutida_proc'] = true;
          $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['reg_start'] = "";
          unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['total']);
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_presupuesto_inventario_mob') . "/index.php");
          require_once($this->Ini->root . $this->Ini->path_link  . SC_dir_app_name('form_presupuesto_inventario_mob') . "/form_presupuesto_inventario_mob_apl.php");
          $this->form_presupuesto_inventario_mob = new form_presupuesto_inventario_mob_apl;
      }
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
      if (!isset($this->NM_ajax_flag) || ('validate_' != substr($this->NM_ajax_opcao, 0, 9) && 'add_new_line' != $this->NM_ajax_opcao && 'autocomp_' != substr($this->NM_ajax_opcao, 0, 9)))
      {
      $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />

<?php

$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off'; 
      }
      if (isset($this->codigoempresa)) { $this->nm_limpa_alfa($this->codigoempresa); }
      if (isset($this->centrocostos)) { $this->nm_limpa_alfa($this->centrocostos); }
      if (isset($this->razonsocial)) { $this->nm_limpa_alfa($this->razonsocial); }
      if (isset($this->replegal)) { $this->nm_limpa_alfa($this->replegal); }
      if (isset($this->direccion)) { $this->nm_limpa_alfa($this->direccion); }
      if (isset($this->municipio)) { $this->nm_limpa_alfa($this->municipio); }
      if (isset($this->departamento)) { $this->nm_limpa_alfa($this->departamento); }
      if (isset($this->telempresa)) { $this->nm_limpa_alfa($this->telempresa); }
      if (isset($this->ext)) { $this->nm_limpa_alfa($this->ext); }
      if (isset($this->correo)) { $this->nm_limpa_alfa($this->correo); }
      if (isset($this->pagina)) { $this->nm_limpa_alfa($this->pagina); }
      if (isset($this->idmatriz)) { $this->nm_limpa_alfa($this->idmatriz); }
      if (isset($this->bodega_inv)) { $this->nm_limpa_alfa($this->bodega_inv); }
      if (isset($this->bodega_con)) { $this->nm_limpa_alfa($this->bodega_con); }
      if (isset($this->movil)) { $this->nm_limpa_alfa($this->movil); }
      if (isset($this->cod_dane_dpto)) { $this->nm_limpa_alfa($this->cod_dane_dpto); }
      if (isset($this->cod_dane_mun)) { $this->nm_limpa_alfa($this->cod_dane_mun); }
      if (isset($this->num_personas)) { $this->nm_limpa_alfa($this->num_personas); }
      if (isset($this->vlr_max_inv)) { $this->nm_limpa_alfa($this->vlr_max_inv); }
      if (isset($this->margen_inv)) { $this->nm_limpa_alfa($this->margen_inv); }
      if (isset($this->distribuir)) { $this->nm_limpa_alfa($this->distribuir); }
      if (isset($this->es_bodega)) { $this->nm_limpa_alfa($this->es_bodega); }
      if (isset($this->nit_oculto)) { $this->nm_limpa_alfa($this->nit_oculto); }
      if (isset($this->razon_oculto)) { $this->nm_limpa_alfa($this->razon_oculto); }
      if (isset($this->cod_autoriza)) { $this->nm_limpa_alfa($this->cod_autoriza); }
      if (isset($this->pie_facturapdf)) { $this->nm_limpa_alfa($this->pie_facturapdf); }
      if (isset($this->pie_facturapos)) { $this->nm_limpa_alfa($this->pie_facturapos); }
      if (isset($this->pie_cotizacion)) { $this->nm_limpa_alfa($this->pie_cotizacion); }
      if (isset($this->piepdf)) { $this->nm_limpa_alfa($this->piepdf); }
      if (isset($this->piepos)) { $this->nm_limpa_alfa($this->piepos); }
      if (isset($this->piecoti)) { $this->nm_limpa_alfa($this->piecoti); }
      if (isset($this->resp_autorizacion)) { $this->nm_limpa_alfa($this->resp_autorizacion); }
      if (isset($this->resp_autorizacion1)) { $this->nm_limpa_alfa($this->resp_autorizacion1); }
      if (isset($this->resp_dev)) { $this->nm_limpa_alfa($this->resp_dev); }
      if (isset($this->resp_dev1)) { $this->nm_limpa_alfa($this->resp_dev1); }
      if (isset($this->resp_cupos)) { $this->nm_limpa_alfa($this->resp_cupos); }
      if (isset($this->resp_cupos1)) { $this->nm_limpa_alfa($this->resp_cupos1); }
      if (isset($this->reporte)) { $this->nm_limpa_alfa($this->reporte); }
      if (isset($this->resolucion_compra)) { $this->nm_limpa_alfa($this->resolucion_compra); }
      if (isset($this->whatsapp)) { $this->nm_limpa_alfa($this->whatsapp); }
      if (isset($this->auto_turno)) { $this->nm_limpa_alfa($this->auto_turno); }
      if (isset($this->dscto_gen)) { $this->nm_limpa_alfa($this->dscto_gen); }
      if (isset($this->valor_consignacion)) { $this->nm_limpa_alfa($this->valor_consignacion); }
      if (isset($this->crea_req)) { $this->nm_limpa_alfa($this->crea_req); }
      if (isset($this->personal_compras)) { $this->nm_limpa_alfa($this->personal_compras); }
      if (isset($this->autoriza_req)) { $this->nm_limpa_alfa($this->autoriza_req); }
      if (isset($this->autoriza)) { $this->nm_limpa_alfa($this->autoriza); }
      if (isset($this->permiso_crear_req)) { $this->nm_limpa_alfa($this->permiso_crear_req); }
      if (isset($this->aprobador_rq)) { $this->nm_limpa_alfa($this->aprobador_rq); }
      if (isset($this->zona_id)) { $this->nm_limpa_alfa($this->zona_id); }
      if (isset($this->autoica)) { $this->nm_limpa_alfa($this->autoica); }
      if (isset($this->resp_inv1)) { $this->nm_limpa_alfa($this->resp_inv1); }
      if (isset($this->resp_inv2)) { $this->nm_limpa_alfa($this->resp_inv2); }
      if (isset($this->cen)) { $this->nm_limpa_alfa($this->cen); }
      if (isset($this->presu)) { $this->nm_limpa_alfa($this->presu); }
      if (isset($this->subcentro)) { $this->nm_limpa_alfa($this->subcentro); }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- dscto_gen
      $this->field_config['dscto_gen']               = array();
      $this->field_config['dscto_gen']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['dscto_gen']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['dscto_gen']['symbol_dec'] = '';
      $this->field_config['dscto_gen']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['dscto_gen']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- valor_consignacion
      $this->field_config['valor_consignacion']               = array();
      $this->field_config['valor_consignacion']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['valor_consignacion']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['valor_consignacion']['symbol_dec'] = '';
      $this->field_config['valor_consignacion']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['valor_consignacion']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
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
      //-- ext
      $this->field_config['ext']               = array();
      $this->field_config['ext']['symbol_grp'] = '';
      $this->field_config['ext']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['ext']['symbol_dec'] = '';
      $this->field_config['ext']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['ext']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- num_personas
      $this->field_config['num_personas']               = array();
      $this->field_config['num_personas']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['num_personas']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['num_personas']['symbol_dec'] = '';
      $this->field_config['num_personas']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['num_personas']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- bodega_inv
      $this->field_config['bodega_inv']               = array();
      $this->field_config['bodega_inv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['bodega_inv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['bodega_inv']['symbol_dec'] = '';
      $this->field_config['bodega_inv']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['bodega_inv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- bodega_con
      $this->field_config['bodega_con']               = array();
      $this->field_config['bodega_con']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['bodega_con']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['bodega_con']['symbol_dec'] = '';
      $this->field_config['bodega_con']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['bodega_con']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- resp_dev
      $this->field_config['resp_dev']               = array();
      $this->field_config['resp_dev']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['resp_dev']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['resp_dev']['symbol_dec'] = '';
      $this->field_config['resp_dev']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['resp_dev']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- resp_dev1
      $this->field_config['resp_dev1']               = array();
      $this->field_config['resp_dev1']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['resp_dev1']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['resp_dev1']['symbol_dec'] = '';
      $this->field_config['resp_dev1']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['resp_dev1']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- resp_cupos
      $this->field_config['resp_cupos']               = array();
      $this->field_config['resp_cupos']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['resp_cupos']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['resp_cupos']['symbol_dec'] = '';
      $this->field_config['resp_cupos']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['resp_cupos']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- resp_cupos1
      $this->field_config['resp_cupos1']               = array();
      $this->field_config['resp_cupos1']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['resp_cupos1']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['resp_cupos1']['symbol_dec'] = '';
      $this->field_config['resp_cupos1']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['resp_cupos1']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- vlr_max_inv
      $this->field_config['vlr_max_inv']               = array();
      $this->field_config['vlr_max_inv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['vlr_max_inv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['vlr_max_inv']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['vlr_max_inv']['symbol_mon'] = '';
      $this->field_config['vlr_max_inv']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['vlr_max_inv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
      //-- margen_inv
      $this->field_config['margen_inv']               = array();
      $this->field_config['margen_inv']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_val'];
      $this->field_config['margen_inv']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit'];
      $this->field_config['margen_inv']['symbol_dec'] = $_SESSION['scriptcase']['reg_conf']['dec_val'];
      $this->field_config['margen_inv']['symbol_mon'] = '';
      $this->field_config['margen_inv']['format_pos'] = $_SESSION['scriptcase']['reg_conf']['monet_f_pos'];
      $this->field_config['margen_inv']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['monet_f_neg'];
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Gera_log_access'])
      {
          $this->NM_gera_log_insert("Scriptcase", "access");
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Gera_log_access'] = false;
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
          if ('validate_centrocostos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'centrocostos');
          }
          if ('validate_idmatriz' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'idmatriz');
          }
          if ('validate_razonsocial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'razonsocial');
          }
          if ('validate_es_bodega' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'es_bodega');
          }
          if ('validate_reporte' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'reporte');
          }
          if ('validate_auto_turno' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'auto_turno');
          }
          if ('validate_dscto_gen' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'dscto_gen');
          }
          if ('validate_valor_consignacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'valor_consignacion');
          }
          if ('validate_departamento' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'departamento');
          }
          if ('validate_cod_dane_dpto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod_dane_dpto');
          }
          if ('validate_municipio' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'municipio');
          }
          if ('validate_cod_dane_mun' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod_dane_mun');
          }
          if ('validate_direccion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'direccion');
          }
          if ('validate_telempresa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'telempresa');
          }
          if ('validate_ext' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'ext');
          }
          if ('validate_movil' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'movil');
          }
          if ('validate_replegal' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'replegal');
          }
          if ('validate_num_personas' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'num_personas');
          }
          if ('validate_cod_autoriza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod_autoriza');
          }
          if ('validate_zona_id' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'zona_id');
          }
          if ('validate_cod' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cod');
          }
          if ('validate_autoriza' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'autoriza');
          }
          if ('validate_permiso_crear_req' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'permiso_crear_req');
          }
          if ('validate_autoica' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'autoica');
          }
          if ('validate_correo' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'correo');
          }
          if ('validate_pagina' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pagina');
          }
          if ('validate_whatsapp' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'whatsapp');
          }
          if ('validate_crea_req' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'crea_req');
          }
          if ('validate_personal_compras' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'personal_compras');
          }
          if ('validate_aprobador_rq' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'aprobador_rq');
          }
          if ('validate_autoriza_req' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'autoriza_req');
          }
          if ('validate_bodega_inv' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'bodega_inv');
          }
          if ('validate_bodega_con' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'bodega_con');
          }
          if ('validate_resolucion_compra' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resolucion_compra');
          }
          if ('validate_piecoti' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'piecoti');
          }
          if ('validate_piepos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'piepos');
          }
          if ('validate_piepdf' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'piepdf');
          }
          if ('validate_pie_cotizacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pie_cotizacion');
          }
          if ('validate_pie_facturapos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pie_facturapos');
          }
          if ('validate_pie_facturapdf' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'pie_facturapdf');
          }
          if ('validate_resp_autorizacion' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_autorizacion');
          }
          if ('validate_resp_autorizacion1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_autorizacion1');
          }
          if ('validate_resp_dev' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_dev');
          }
          if ('validate_resp_dev1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_dev1');
          }
          if ('validate_resp_cupos' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_cupos');
          }
          if ('validate_resp_cupos1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_cupos1');
          }
          if ('validate_resp_inv1' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_inv1');
          }
          if ('validate_resp_inv2' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'resp_inv2');
          }
          if ('validate_cen' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'cen');
          }
          if ('validate_subcentro' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'subcentro');
          }
          if ('validate_nit_oculto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'nit_oculto');
          }
          if ('validate_razon_oculto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'razon_oculto');
          }
          if ('validate_distribuir' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'distribuir');
          }
          if ('validate_vlr_max_inv' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'vlr_max_inv');
          }
          if ('validate_margen_inv' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'margen_inv');
          }
          if ('validate_presu' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'presu');
          }
          if ('validate_codigoempresa' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'codigoempresa');
          }
          centros_de_costos_mob_pack_ajax_response();
          exit;
      }
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6))
      {
          $this->nm_tira_formatacao();
          if ('event_departamento_onchange' == $this->NM_ajax_opcao)
          {
              $this->departamento_onChange();
          }
          if ('event_es_bodega_onchange' == $this->NM_ajax_opcao)
          {
              $this->es_bodega_onChange();
          }
          if ('event_es_bodega_onclick' == $this->NM_ajax_opcao)
          {
              $this->es_bodega_onClick();
          }
          if ('event_municipio_onchange' == $this->NM_ajax_opcao)
          {
              $this->municipio_onChange();
          }
          centros_de_costos_mob_pack_ajax_response();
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND nombremunicipio LIKE '%" . substr($this->Db->qstr($this->municipio), 1, -1) . "%' ORDER BY nombremunicipio";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio'][] = $rs->fields[0];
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE nombre LIKE '%" . substr($this->Db->qstr($this->departamento), 1, -1) . "%' ORDER BY nombre";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento'][] = $rs->fields[0];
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
          if ('autocomp_bodega_inv' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->bodega_inv = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->bodega_inv = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_inv");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE razonsocial LIKE '%" . substr($this->Db->qstr($this->bodega_inv), 1, -1) . "%' ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'][] = $rs->fields[0];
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
          if ('autocomp_bodega_con' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->bodega_con = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->bodega_con = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_con");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE razonsocial LIKE '%" . substr($this->Db->qstr($this->bodega_con), 1, -1) . "%' ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'][] = $rs->fields[0];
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
          if ('autocomp_resp_dev' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->resp_dev = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->resp_dev = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) LIKE '%" . substr($this->Db->qstr($this->resp_dev), 1, -1) . "%'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'][] = $rs->fields[0];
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
          if ('autocomp_resp_dev1' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->resp_dev1 = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->resp_dev1 = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) LIKE '%" . substr($this->Db->qstr($this->resp_dev1), 1, -1) . "%'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'][] = $rs->fields[0];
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
          if ('autocomp_resp_cupos' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->resp_cupos = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->resp_cupos = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) LIKE '%" . substr($this->Db->qstr($this->resp_cupos), 1, -1) . "%'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'][] = $rs->fields[0];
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
          if ('autocomp_resp_cupos1' == $this->NM_ajax_opcao)
          {
              if (isset($_GET['term'])) {
                  $this->resp_cupos1 = ($_SESSION['scriptcase']['charset'] != "UTF-8") ? NM_utf8_decode(sc_convert_encoding($_GET['term'], $_SESSION['scriptcase']['charset'], 'UTF-8')) : $_GET['term'];
              } else {
                  $this->resp_cupos1 = '';
              }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) LIKE '%" . substr($this->Db->qstr($this->resp_cupos1), 1, -1) . "%'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'][] = $rs->fields[0];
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
          centros_de_costos_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          if (is_array($this->distribuir))
          {
              $x = 0; 
              $this->distribuir_1 = $this->distribuir;
              $this->distribuir = ""; 
              if ($this->distribuir_1 != "") 
              { 
                  foreach ($this->distribuir_1 as $dados_distribuir_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->distribuir .= ";";
                      } 
                      $this->distribuir .= $dados_distribuir_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->auto_turno))
          {
              $x = 0; 
              $this->auto_turno_1 = $this->auto_turno;
              $this->auto_turno = ""; 
              if ($this->auto_turno_1 != "") 
              { 
                  foreach ($this->auto_turno_1 as $dados_auto_turno_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->auto_turno .= ";";
                      } 
                      $this->auto_turno .= $dados_auto_turno_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->autoriza))
          {
              $x = 0; 
              $this->autoriza_1 = $this->autoriza;
              $this->autoriza = ""; 
              if ($this->autoriza_1 != "") 
              { 
                  foreach ($this->autoriza_1 as $dados_autoriza_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->autoriza .= ";";
                      } 
                      $this->autoriza .= $dados_autoriza_1;
                      $x++ ; 
                  } 
              } 
          } 
          if (is_array($this->permiso_crear_req))
          {
              $x = 0; 
              $this->permiso_crear_req_1 = $this->permiso_crear_req;
              $this->permiso_crear_req = ""; 
              if ($this->permiso_crear_req_1 != "") 
              { 
                  foreach ($this->permiso_crear_req_1 as $dados_permiso_crear_req_1 ) 
                  { 
                      if ($x != 0)
                      { 
                          $this->permiso_crear_req .= ";";
                      } 
                      $this->permiso_crear_req .= $dados_permiso_crear_req_1;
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
              centros_de_costos_mob_pack_ajax_response();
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
          $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  centros_de_costos_mob_pack_ajax_response();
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          centros_de_costos_mob_pack_ajax_response();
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
          centros_de_costos_mob_pack_ajax_response();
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
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "centros_de_costos_mob.zip";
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("ACTUALIZAR SEDE") ?></TITLE>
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
<form name="Fdown" method="get" action="centros_de_costos_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="centros_de_costos_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="centros_de_costos_mob.php" target="_self" style="display: none"> 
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['SC_sep_date']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['SC_sep_date']))
       {
           $delim  = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['SC_sep_date'];
           $delim1 = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['SC_sep_date1'];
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
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, `action`, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'centros_de_costos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       elseif (in_array(strtolower($_SESSION['scriptcase']['glo_tpbanco']), $this->Ini->nm_bases_sqlite))
       { 
           $comando = "INSERT INTO sc_log (id, inserted_date, username, application, creator, ip_user, action, description) VALUES (NULL, $dt, " . $this->Db->qstr($usr) . ", 'centros_de_costos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       else
       { 
           $comando = "INSERT INTO sc_log (inserted_date, username, application, creator, ip_user, action, description) VALUES ($dt, " . $this->Db->qstr($usr) . ", 'centros_de_costos_mob', '$orig', '" . $_SERVER['REMOTE_ADDR'] . "', '$evento', " . $this->Db->qstr($texto) . ")"; 
       } 
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
       $rlog = $this->Db->Execute($comando); 
       if ($rlog === false)  
       { 
           $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $this->Db->ErrorMsg()); 
           if ($this->NM_ajax_flag)
           {
               centros_de_costos_mob_pack_ajax_response();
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
           case 'centrocostos':
               return "Codigo";
               break;
           case 'idmatriz':
               return "Linea de Negocio";
               break;
           case 'razonsocial':
               return "Nombre";
               break;
           case 'es_bodega':
               return "¿Maneja Inventario?";
               break;
           case 'reporte':
               return "¿Aplica Para Reporte?";
               break;
           case 'auto_turno':
               return "Autorizacion de Caja";
               break;
           case 'dscto_gen':
               return "Max Dscto General (%)";
               break;
           case 'valor_consignacion':
               return "Valor Max en Caja";
               break;
           case 'departamento':
               return "Departamento";
               break;
           case 'cod_dane_dpto':
               return "Cod Dane Dpto";
               break;
           case 'municipio':
               return "Municipio";
               break;
           case 'cod_dane_mun':
               return "Cod Dane Mun";
               break;
           case 'direccion':
               return "Dirección";
               break;
           case 'telempresa':
               return "Telefono";
               break;
           case 'ext':
               return "Ext";
               break;
           case 'movil':
               return "Movil";
               break;
           case 'replegal':
               return "Persona Responsable";
               break;
           case 'num_personas':
               return "No. Personas";
               break;
           case 'cod_autoriza':
               return "Código de autorización";
               break;
           case 'zona_id':
               return "Zona";
               break;
           case 'cod':
               return "Imprimir código de autorización";
               break;
           case 'autoriza':
               return "Requiere autorización para requisicion";
               break;
           case 'permiso_crear_req':
               return "Permiso para crear requisiciones";
               break;
           case 'autoica':
               return "AUTORETENEDOR ICA";
               break;
           case 'correo':
               return "E-mail";
               break;
           case 'pagina':
               return "Pagina";
               break;
           case 'whatsapp':
               return "Whatsapp";
               break;
           case 'crea_req':
               return "Personal encargado de crear requisiciones";
               break;
           case 'personal_compras':
               return " Personal encargado para realizar compras";
               break;
           case 'aprobador_rq':
               return "Aprobador Requisiciones";
               break;
           case 'autoriza_req':
               return " Personal autorizado para requisiciones";
               break;
           case 'bodega_inv':
               return "Bodega de Inventario";
               break;
           case 'bodega_con':
               return "Bodega de Consumo";
               break;
           case 'resolucion_compra':
               return "Res. Doc. Soporte DIAN";
               break;
           case 'piecoti':
               return "Seleccionar texto:";
               break;
           case 'piepos':
               return "Seleccionar texto:";
               break;
           case 'piepdf':
               return "Seleccionar texto:";
               break;
           case 'pie_cotizacion':
               return "Texto pie cotización";
               break;
           case 'pie_facturapos':
               return "Texto pie de factura pos (tirilla)";
               break;
           case 'pie_facturapdf':
               return "Texto pie de factura pdf";
               break;
           case 'resp_autorizacion':
               return "Resp. Autorización 1";
               break;
           case 'resp_autorizacion1':
               return "Resp. Autorizacion 2";
               break;
           case 'resp_dev':
               return "Resp. Devolución 1";
               break;
           case 'resp_dev1':
               return "Resp. Devolución  2";
               break;
           case 'resp_cupos':
               return "Resp. ExtraCupos 1";
               break;
           case 'resp_cupos1':
               return "Resp ExtraCupos 2";
               break;
           case 'resp_inv1':
               return "Responsable1 Ajuste de inventario manual";
               break;
           case 'resp_inv2':
               return "Responsable2 Ajuste de inventario manual";
               break;
           case 'cen':
               return "";
               break;
           case 'subcentro':
               return "";
               break;
           case 'nit_oculto':
               return "Nit";
               break;
           case 'razon_oculto':
               return "Razon";
               break;
           case 'distribuir':
               return "Adicionar presupuesto distribuido:";
               break;
           case 'vlr_max_inv':
               return "Inventario Máximo periodo actual: ";
               break;
           case 'margen_inv':
               return "Margen Inv";
               break;
           case 'presu':
               return "";
               break;
           case 'codigoempresa':
               return "Codigo";
               break;
           case 'logo_op':
               return "Logo Op";
               break;
           case 'ip_permitids':
               return "ip_permitids";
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
              if (!isset($this->NM_ajax_info['errList']['geral_centros_de_costos_mob']) || !is_array($this->NM_ajax_info['errList']['geral_centros_de_costos_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_centros_de_costos_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_centros_de_costos_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ('' == $filtro || 'centrocostos' == $filtro)
        $this->ValidateField_centrocostos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'idmatriz' == $filtro)
        $this->ValidateField_idmatriz($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'razonsocial' == $filtro)
        $this->ValidateField_razonsocial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'es_bodega' == $filtro)
        $this->ValidateField_es_bodega($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'reporte' == $filtro)
        $this->ValidateField_reporte($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'auto_turno' == $filtro)
        $this->ValidateField_auto_turno($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'dscto_gen' == $filtro)
        $this->ValidateField_dscto_gen($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'valor_consignacion' == $filtro)
        $this->ValidateField_valor_consignacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'departamento' == $filtro)
        $this->ValidateField_departamento($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod_dane_dpto' == $filtro)
        $this->ValidateField_cod_dane_dpto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'municipio' == $filtro)
        $this->ValidateField_municipio($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod_dane_mun' == $filtro)
        $this->ValidateField_cod_dane_mun($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'direccion' == $filtro)
        $this->ValidateField_direccion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'telempresa' == $filtro)
        $this->ValidateField_telempresa($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'ext' == $filtro)
        $this->ValidateField_ext($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'movil' == $filtro)
        $this->ValidateField_movil($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'replegal' == $filtro)
        $this->ValidateField_replegal($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'num_personas' == $filtro)
        $this->ValidateField_num_personas($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod_autoriza' == $filtro)
        $this->ValidateField_cod_autoriza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'zona_id' == $filtro)
        $this->ValidateField_zona_id($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cod' == $filtro)
        $this->ValidateField_cod($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'autoriza' == $filtro)
        $this->ValidateField_autoriza($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'permiso_crear_req' == $filtro)
        $this->ValidateField_permiso_crear_req($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'autoica' == $filtro)
        $this->ValidateField_autoica($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'correo' == $filtro)
        $this->ValidateField_correo($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pagina' == $filtro)
        $this->ValidateField_pagina($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'whatsapp' == $filtro)
        $this->ValidateField_whatsapp($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'crea_req' == $filtro)
        $this->ValidateField_crea_req($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'personal_compras' == $filtro)
        $this->ValidateField_personal_compras($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'aprobador_rq' == $filtro)
        $this->ValidateField_aprobador_rq($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'autoriza_req' == $filtro)
        $this->ValidateField_autoriza_req($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'bodega_inv' == $filtro)
        $this->ValidateField_bodega_inv($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'bodega_con' == $filtro)
        $this->ValidateField_bodega_con($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resolucion_compra' == $filtro)
        $this->ValidateField_resolucion_compra($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'piecoti' == $filtro)
        $this->ValidateField_piecoti($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'piepos' == $filtro)
        $this->ValidateField_piepos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'piepdf' == $filtro)
        $this->ValidateField_piepdf($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pie_cotizacion' == $filtro)
        $this->ValidateField_pie_cotizacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pie_facturapos' == $filtro)
        $this->ValidateField_pie_facturapos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'pie_facturapdf' == $filtro)
        $this->ValidateField_pie_facturapdf($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_autorizacion' == $filtro)
        $this->ValidateField_resp_autorizacion($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_autorizacion1' == $filtro)
        $this->ValidateField_resp_autorizacion1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_dev' == $filtro)
        $this->ValidateField_resp_dev($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_dev1' == $filtro)
        $this->ValidateField_resp_dev1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_cupos' == $filtro)
        $this->ValidateField_resp_cupos($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_cupos1' == $filtro)
        $this->ValidateField_resp_cupos1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_inv1' == $filtro)
        $this->ValidateField_resp_inv1($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'resp_inv2' == $filtro)
        $this->ValidateField_resp_inv2($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'cen' == $filtro)
        $this->ValidateField_cen($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'subcentro' == $filtro)
        $this->ValidateField_subcentro($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'nit_oculto' == $filtro)
        $this->ValidateField_nit_oculto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'razon_oculto' == $filtro)
        $this->ValidateField_razon_oculto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'distribuir' == $filtro)
        $this->ValidateField_distribuir($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'vlr_max_inv' == $filtro)
        $this->ValidateField_vlr_max_inv($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'margen_inv' == $filtro)
        $this->ValidateField_margen_inv($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'presu' == $filtro)
        $this->ValidateField_presu($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ('' == $filtro || 'codigoempresa' == $filtro)
        $this->ValidateField_codigoempresa($Campos_Crit, $Campos_Falta, $Campos_Erros);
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

    function ValidateField_centrocostos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->centrocostos) > 10) 
          { 
              $hasError = true;
              $Campos_Crit .= "Codigo " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['centrocostos']))
              {
                  $Campos_Erros['centrocostos'] = array();
              }
              $Campos_Erros['centrocostos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['centrocostos']) || !is_array($this->NM_ajax_info['errList']['centrocostos']))
              {
                  $this->NM_ajax_info['errList']['centrocostos'] = array();
              }
              $this->NM_ajax_info['errList']['centrocostos'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 10 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'centrocostos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_centrocostos

    function ValidateField_idmatriz(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->idmatriz == "" && $this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['php_cmp_required']['idmatriz']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['php_cmp_required']['idmatriz'] == "on"))
      {
          $hasError = true;
          $Campos_Falta[] = "Linea de Negocio" ; 
          if (!isset($Campos_Erros['idmatriz']))
          {
              $Campos_Erros['idmatriz'] = array();
          }
          $Campos_Erros['idmatriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
          if (!isset($this->NM_ajax_info['errList']['idmatriz']) || !is_array($this->NM_ajax_info['errList']['idmatriz']))
          {
              $this->NM_ajax_info['errList']['idmatriz'] = array();
          }
          $this->NM_ajax_info['errList']['idmatriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
      }
          if (!empty($this->idmatriz) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']) && !in_array($this->idmatriz, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['idmatriz']))
              {
                  $Campos_Erros['idmatriz'] = array();
              }
              $Campos_Erros['idmatriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['idmatriz']) || !is_array($this->NM_ajax_info['errList']['idmatriz']))
              {
                  $this->NM_ajax_info['errList']['idmatriz'] = array();
              }
              $this->NM_ajax_info['errList']['idmatriz'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'idmatriz';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_idmatriz

    function ValidateField_razonsocial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir" && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['php_cmp_required']['razonsocial']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['php_cmp_required']['razonsocial'] == "on")) 
      { 
          if ($this->razonsocial == "")  
          { 
              $hasError = true;
              $Campos_Falta[] =  "Nombre" ; 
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
          if (NM_utf8_strlen($this->razonsocial) > 40) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nombre " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['razonsocial']))
              {
                  $Campos_Erros['razonsocial'] = array();
              }
              $Campos_Erros['razonsocial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['razonsocial']) || !is_array($this->NM_ajax_info['errList']['razonsocial']))
              {
                  $this->NM_ajax_info['errList']['razonsocial'] = array();
              }
              $this->NM_ajax_info['errList']['razonsocial'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 40 " . $this->Ini->Nm_lang['lang_errm_nchr'];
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

    function ValidateField_es_bodega(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->es_bodega == "" && $this->nmgp_opcao != "excluir")
      { 
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['php_cmp_required']['es_bodega']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['php_cmp_required']['es_bodega'] == "on")
        { 
          $hasError = true;
          $Campos_Falta[] = "¿Maneja Inventario?" ; 
          if (!isset($Campos_Erros['es_bodega']))
          {
              $Campos_Erros['es_bodega'] = array();
          }
          $Campos_Erros['es_bodega'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
                  if (!isset($this->NM_ajax_info['errList']['es_bodega']) || !is_array($this->NM_ajax_info['errList']['es_bodega']))
                  {
                      $this->NM_ajax_info['errList']['es_bodega'] = array();
                  }
                  $this->NM_ajax_info['errList']['es_bodega'][] = $this->Ini->Nm_lang['lang_errm_ajax_rqrd'];
        } 
      } 
      if ($this->es_bodega != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_es_bodega']) && !in_array($this->es_bodega, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_es_bodega']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['es_bodega']))
              {
                  $Campos_Erros['es_bodega'] = array();
              }
              $Campos_Erros['es_bodega'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['es_bodega']) || !is_array($this->NM_ajax_info['errList']['es_bodega']))
              {
                  $this->NM_ajax_info['errList']['es_bodega'] = array();
              }
              $this->NM_ajax_info['errList']['es_bodega'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'es_bodega';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_es_bodega

    function ValidateField_reporte(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->reporte == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->reporte === "" || is_null($this->reporte))  
      { 
          $this->reporte = 0;
          $this->sc_force_zero[] = 'reporte';
      } 
      if ($this->reporte != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_reporte']) && !in_array($this->reporte, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_reporte']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['reporte']))
              {
                  $Campos_Erros['reporte'] = array();
              }
              $Campos_Erros['reporte'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['reporte']) || !is_array($this->NM_ajax_info['errList']['reporte']))
              {
                  $this->NM_ajax_info['errList']['reporte'] = array();
              }
              $this->NM_ajax_info['errList']['reporte'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'reporte';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_reporte

    function ValidateField_auto_turno(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->auto_turno == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->auto_turno))
          {
              $x = 0; 
              $this->auto_turno_1 = array(); 
              foreach ($this->auto_turno as $ind => $dados_auto_turno_1 ) 
              {
                  if ($dados_auto_turno_1 != "") 
                  {
                      $this->auto_turno_1[] = $dados_auto_turno_1;
                  } 
              } 
              $this->auto_turno = ""; 
              foreach ($this->auto_turno_1 as $dados_auto_turno_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->auto_turno .= ";";
                   } 
                   $this->auto_turno .= $dados_auto_turno_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->auto_turno === "" || is_null($this->auto_turno))  
      { 
          $this->auto_turno = 0;
          $this->sc_force_zero[] = 'auto_turno';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'auto_turno';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_auto_turno

    function ValidateField_dscto_gen(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->dscto_gen === "" || is_null($this->dscto_gen))  
      { 
          $this->dscto_gen = 0;
          $this->sc_force_zero[] = 'dscto_gen';
      } 
      nm_limpa_numero($this->dscto_gen, $this->field_config['dscto_gen']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->dscto_gen != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->dscto_gen) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Max Dscto General (%): " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['dscto_gen']))
                  {
                      $Campos_Erros['dscto_gen'] = array();
                  }
                  $Campos_Erros['dscto_gen'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['dscto_gen']) || !is_array($this->NM_ajax_info['errList']['dscto_gen']))
                  {
                      $this->NM_ajax_info['errList']['dscto_gen'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_gen'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->dscto_gen, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Max Dscto General (%); " ; 
                  if (!isset($Campos_Erros['dscto_gen']))
                  {
                      $Campos_Erros['dscto_gen'] = array();
                  }
                  $Campos_Erros['dscto_gen'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['dscto_gen']) || !is_array($this->NM_ajax_info['errList']['dscto_gen']))
                  {
                      $this->NM_ajax_info['errList']['dscto_gen'] = array();
                  }
                  $this->NM_ajax_info['errList']['dscto_gen'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'dscto_gen';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_dscto_gen

    function ValidateField_valor_consignacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->valor_consignacion === "" || is_null($this->valor_consignacion))  
      { 
          $this->valor_consignacion = 0;
          $this->sc_force_zero[] = 'valor_consignacion';
      } 
      nm_limpa_numero($this->valor_consignacion, $this->field_config['valor_consignacion']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->valor_consignacion != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->valor_consignacion) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor Max en Caja: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['valor_consignacion']))
                  {
                      $Campos_Erros['valor_consignacion'] = array();
                  }
                  $Campos_Erros['valor_consignacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['valor_consignacion']) || !is_array($this->NM_ajax_info['errList']['valor_consignacion']))
                  {
                      $this->NM_ajax_info['errList']['valor_consignacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_consignacion'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->valor_consignacion, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Valor Max en Caja; " ; 
                  if (!isset($Campos_Erros['valor_consignacion']))
                  {
                      $Campos_Erros['valor_consignacion'] = array();
                  }
                  $Campos_Erros['valor_consignacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['valor_consignacion']) || !is_array($this->NM_ajax_info['errList']['valor_consignacion']))
                  {
                      $this->NM_ajax_info['errList']['valor_consignacion'] = array();
                  }
                  $this->NM_ajax_info['errList']['valor_consignacion'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'valor_consignacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_valor_consignacion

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

    function ValidateField_cod_dane_dpto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod_dane_dpto) > 11) 
          { 
              $hasError = true;
              $Campos_Crit .= "Cod Dane Dpto " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod_dane_dpto']))
              {
                  $Campos_Erros['cod_dane_dpto'] = array();
              }
              $Campos_Erros['cod_dane_dpto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod_dane_dpto']) || !is_array($this->NM_ajax_info['errList']['cod_dane_dpto']))
              {
                  $this->NM_ajax_info['errList']['cod_dane_dpto'] = array();
              }
              $this->NM_ajax_info['errList']['cod_dane_dpto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cod_dane_dpto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cod_dane_dpto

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

    function ValidateField_cod_dane_mun(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod_dane_mun) > 11) 
          { 
              $hasError = true;
              $Campos_Crit .= "Cod Dane Mun " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod_dane_mun']))
              {
                  $Campos_Erros['cod_dane_mun'] = array();
              }
              $Campos_Erros['cod_dane_mun'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod_dane_mun']) || !is_array($this->NM_ajax_info['errList']['cod_dane_mun']))
              {
                  $this->NM_ajax_info['errList']['cod_dane_mun'] = array();
              }
              $this->NM_ajax_info['errList']['cod_dane_mun'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 11 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cod_dane_mun';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cod_dane_mun

    function ValidateField_direccion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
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
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->telempresa) > 12) 
          { 
              $hasError = true;
              $Campos_Crit .= "Telefono " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 12 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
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
              $Campos_Crit .= "Telefono " . $this->Ini->Nm_lang['lang_errm_ivch']; 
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

    function ValidateField_ext(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->ext === "" || is_null($this->ext))  
      { 
          $this->ext = 0;
          $this->sc_force_zero[] = 'ext';
      } 
      nm_limpa_numero($this->ext, $this->field_config['ext']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->ext != '')  
          { 
              $iTestSize = 4;
              if (strlen($this->ext) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ext: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['ext']))
                  {
                      $Campos_Erros['ext'] = array();
                  }
                  $Campos_Erros['ext'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['ext']) || !is_array($this->NM_ajax_info['errList']['ext']))
                  {
                      $this->NM_ajax_info['errList']['ext'] = array();
                  }
                  $this->NM_ajax_info['errList']['ext'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->ext, 4, 0, -0, 9999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Ext; " ; 
                  if (!isset($Campos_Erros['ext']))
                  {
                      $Campos_Erros['ext'] = array();
                  }
                  $Campos_Erros['ext'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['ext']) || !is_array($this->NM_ajax_info['errList']['ext']))
                  {
                      $this->NM_ajax_info['errList']['ext'] = array();
                  }
                  $this->NM_ajax_info['errList']['ext'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'ext';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_ext

    function ValidateField_movil(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->movil) > 30) 
          { 
              $hasError = true;
              $Campos_Crit .= "Movil " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['movil']))
              {
                  $Campos_Erros['movil'] = array();
              }
              $Campos_Erros['movil'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['movil']) || !is_array($this->NM_ajax_info['errList']['movil']))
              {
                  $this->NM_ajax_info['errList']['movil'] = array();
              }
              $this->NM_ajax_info['errList']['movil'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 30 " . $this->Ini->Nm_lang['lang_errm_nchr'];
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
               if (!empty($this->replegal) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']) && !in_array($this->replegal, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['replegal']))
                   {
                       $Campos_Erros['replegal'] = array();
                   }
                   $Campos_Erros['replegal'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['replegal']) || !is_array($this->NM_ajax_info['errList']['replegal']))
                   {
                       $this->NM_ajax_info['errList']['replegal'] = array();
                   }
                   $this->NM_ajax_info['errList']['replegal'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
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

    function ValidateField_num_personas(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->num_personas === "" || is_null($this->num_personas))  
      { 
          $this->num_personas = 0;
          $this->sc_force_zero[] = 'num_personas';
      } 
      nm_limpa_numero($this->num_personas, $this->field_config['num_personas']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->num_personas != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->num_personas) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "No. Personas: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['num_personas']))
                  {
                      $Campos_Erros['num_personas'] = array();
                  }
                  $Campos_Erros['num_personas'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['num_personas']) || !is_array($this->NM_ajax_info['errList']['num_personas']))
                  {
                      $this->NM_ajax_info['errList']['num_personas'] = array();
                  }
                  $this->NM_ajax_info['errList']['num_personas'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->num_personas, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "No. Personas; " ; 
                  if (!isset($Campos_Erros['num_personas']))
                  {
                      $Campos_Erros['num_personas'] = array();
                  }
                  $Campos_Erros['num_personas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['num_personas']) || !is_array($this->NM_ajax_info['errList']['num_personas']))
                  {
                      $this->NM_ajax_info['errList']['num_personas'] = array();
                  }
                  $this->NM_ajax_info['errList']['num_personas'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'num_personas';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_num_personas

    function ValidateField_cod_autoriza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->cod_autoriza) > 15) 
          { 
              $hasError = true;
              $Campos_Crit .= "Código de autorización " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['cod_autoriza']))
              {
                  $Campos_Erros['cod_autoriza'] = array();
              }
              $Campos_Erros['cod_autoriza'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['cod_autoriza']) || !is_array($this->NM_ajax_info['errList']['cod_autoriza']))
              {
                  $this->NM_ajax_info['errList']['cod_autoriza'] = array();
              }
              $this->NM_ajax_info['errList']['cod_autoriza'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 15 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cod_autoriza';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cod_autoriza

    function ValidateField_zona_id(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->zona_id) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']) && !in_array($this->zona_id, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['zona_id']))
                   {
                       $Campos_Erros['zona_id'] = array();
                   }
                   $Campos_Erros['zona_id'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['zona_id']) || !is_array($this->NM_ajax_info['errList']['zona_id']))
                   {
                       $this->NM_ajax_info['errList']['zona_id'] = array();
                   }
                   $this->NM_ajax_info['errList']['zona_id'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'zona_id';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_zona_id

    function ValidateField_cod(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->cod) != "")  
          { 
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

    function ValidateField_autoriza(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->autoriza == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->autoriza))
          {
              $x = 0; 
              $this->autoriza_1 = array(); 
              foreach ($this->autoriza as $ind => $dados_autoriza_1 ) 
              {
                  if ($dados_autoriza_1 != "") 
                  {
                      $this->autoriza_1[] = $dados_autoriza_1;
                  } 
              } 
              $this->autoriza = ""; 
              foreach ($this->autoriza_1 as $dados_autoriza_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->autoriza .= ";";
                   } 
                   $this->autoriza .= $dados_autoriza_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->autoriza === "" || is_null($this->autoriza))  
      { 
          $this->autoriza = 0;
          $this->sc_force_zero[] = 'autoriza';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'autoriza';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_autoriza

    function ValidateField_permiso_crear_req(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->permiso_crear_req == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->permiso_crear_req))
          {
              $x = 0; 
              $this->permiso_crear_req_1 = array(); 
              foreach ($this->permiso_crear_req as $ind => $dados_permiso_crear_req_1 ) 
              {
                  if ($dados_permiso_crear_req_1 != "") 
                  {
                      $this->permiso_crear_req_1[] = $dados_permiso_crear_req_1;
                  } 
              } 
              $this->permiso_crear_req = ""; 
              foreach ($this->permiso_crear_req_1 as $dados_permiso_crear_req_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->permiso_crear_req .= ";";
                   } 
                   $this->permiso_crear_req .= $dados_permiso_crear_req_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->permiso_crear_req === "" || is_null($this->permiso_crear_req))  
      { 
          $this->permiso_crear_req = 0;
          $this->sc_force_zero[] = 'permiso_crear_req';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'permiso_crear_req';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_permiso_crear_req

    function ValidateField_autoica(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->autoica == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->autoica === "" || is_null($this->autoica))  
      { 
          $this->autoica = 0;
          $this->sc_force_zero[] = 'autoica';
      } 
      if ($this->autoica != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoica']) && !in_array($this->autoica, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoica']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['autoica']))
              {
                  $Campos_Erros['autoica'] = array();
              }
              $Campos_Erros['autoica'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['autoica']) || !is_array($this->NM_ajax_info['errList']['autoica']))
              {
                  $this->NM_ajax_info['errList']['autoica'] = array();
              }
              $this->NM_ajax_info['errList']['autoica'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'autoica';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_autoica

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

    function ValidateField_whatsapp(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->whatsapp) > 20) 
          { 
              $hasError = true;
              $Campos_Crit .= "Whatsapp " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['whatsapp']))
              {
                  $Campos_Erros['whatsapp'] = array();
              }
              $Campos_Erros['whatsapp'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['whatsapp']) || !is_array($this->NM_ajax_info['errList']['whatsapp']))
              {
                  $this->NM_ajax_info['errList']['whatsapp'] = array();
              }
              $this->NM_ajax_info['errList']['whatsapp'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 20 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'whatsapp';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_whatsapp

    function ValidateField_crea_req(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->crea_req) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']) && !in_array($this->crea_req, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['crea_req']))
                   {
                       $Campos_Erros['crea_req'] = array();
                   }
                   $Campos_Erros['crea_req'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['crea_req']) || !is_array($this->NM_ajax_info['errList']['crea_req']))
                   {
                       $this->NM_ajax_info['errList']['crea_req'] = array();
                   }
                   $this->NM_ajax_info['errList']['crea_req'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'crea_req';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_crea_req

    function ValidateField_personal_compras(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->personal_compras) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']) && !in_array($this->personal_compras, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['personal_compras']))
                   {
                       $Campos_Erros['personal_compras'] = array();
                   }
                   $Campos_Erros['personal_compras'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['personal_compras']) || !is_array($this->NM_ajax_info['errList']['personal_compras']))
                   {
                       $this->NM_ajax_info['errList']['personal_compras'] = array();
                   }
                   $this->NM_ajax_info['errList']['personal_compras'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'personal_compras';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_personal_compras

    function ValidateField_aprobador_rq(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->aprobador_rq) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']) && !in_array($this->aprobador_rq, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['aprobador_rq']))
                   {
                       $Campos_Erros['aprobador_rq'] = array();
                   }
                   $Campos_Erros['aprobador_rq'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['aprobador_rq']) || !is_array($this->NM_ajax_info['errList']['aprobador_rq']))
                   {
                       $this->NM_ajax_info['errList']['aprobador_rq'] = array();
                   }
                   $this->NM_ajax_info['errList']['aprobador_rq'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'aprobador_rq';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_aprobador_rq

    function ValidateField_autoriza_req(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->autoriza_req) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']) && !in_array($this->autoriza_req, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['autoriza_req']))
                   {
                       $Campos_Erros['autoriza_req'] = array();
                   }
                   $Campos_Erros['autoriza_req'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['autoriza_req']) || !is_array($this->NM_ajax_info['errList']['autoriza_req']))
                   {
                       $this->NM_ajax_info['errList']['autoriza_req'] = array();
                   }
                   $this->NM_ajax_info['errList']['autoriza_req'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'autoriza_req';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_autoriza_req

    function ValidateField_bodega_inv(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->bodega_inv === "" || is_null($this->bodega_inv))  
      { 
          $this->bodega_inv = 0;
          $this->sc_force_zero[] = 'bodega_inv';
      } 
      nm_limpa_numero($this->bodega_inv, $this->field_config['bodega_inv']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->bodega_inv != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->bodega_inv) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Bodega de Inventario: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['bodega_inv']))
                  {
                      $Campos_Erros['bodega_inv'] = array();
                  }
                  $Campos_Erros['bodega_inv'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['bodega_inv']) || !is_array($this->NM_ajax_info['errList']['bodega_inv']))
                  {
                      $this->NM_ajax_info['errList']['bodega_inv'] = array();
                  }
                  $this->NM_ajax_info['errList']['bodega_inv'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->bodega_inv, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Bodega de Inventario; " ; 
                  if (!isset($Campos_Erros['bodega_inv']))
                  {
                      $Campos_Erros['bodega_inv'] = array();
                  }
                  $Campos_Erros['bodega_inv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['bodega_inv']) || !is_array($this->NM_ajax_info['errList']['bodega_inv']))
                  {
                      $this->NM_ajax_info['errList']['bodega_inv'] = array();
                  }
                  $this->NM_ajax_info['errList']['bodega_inv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'bodega_inv';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_bodega_inv

    function ValidateField_bodega_con(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->bodega_con === "" || is_null($this->bodega_con))  
      { 
          $this->bodega_con = 0;
          $this->sc_force_zero[] = 'bodega_con';
      } 
      nm_limpa_numero($this->bodega_con, $this->field_config['bodega_con']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->bodega_con != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->bodega_con) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Bodega de Consumo: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['bodega_con']))
                  {
                      $Campos_Erros['bodega_con'] = array();
                  }
                  $Campos_Erros['bodega_con'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['bodega_con']) || !is_array($this->NM_ajax_info['errList']['bodega_con']))
                  {
                      $this->NM_ajax_info['errList']['bodega_con'] = array();
                  }
                  $this->NM_ajax_info['errList']['bodega_con'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->bodega_con, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Bodega de Consumo; " ; 
                  if (!isset($Campos_Erros['bodega_con']))
                  {
                      $Campos_Erros['bodega_con'] = array();
                  }
                  $Campos_Erros['bodega_con'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['bodega_con']) || !is_array($this->NM_ajax_info['errList']['bodega_con']))
                  {
                      $this->NM_ajax_info['errList']['bodega_con'] = array();
                  }
                  $this->NM_ajax_info['errList']['bodega_con'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'bodega_con';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_bodega_con

    function ValidateField_resolucion_compra(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resolucion_compra) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']) && !in_array($this->resolucion_compra, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resolucion_compra']))
                   {
                       $Campos_Erros['resolucion_compra'] = array();
                   }
                   $Campos_Erros['resolucion_compra'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resolucion_compra']) || !is_array($this->NM_ajax_info['errList']['resolucion_compra']))
                   {
                       $this->NM_ajax_info['errList']['resolucion_compra'] = array();
                   }
                   $this->NM_ajax_info['errList']['resolucion_compra'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resolucion_compra';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resolucion_compra

    function ValidateField_piecoti(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->piecoti == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->piecoti === "" || is_null($this->piecoti))  
      { 
          $this->piecoti = 0;
          $this->sc_force_zero[] = 'piecoti';
      } 
      if ($this->piecoti != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piecoti']) && !in_array($this->piecoti, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piecoti']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['piecoti']))
              {
                  $Campos_Erros['piecoti'] = array();
              }
              $Campos_Erros['piecoti'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['piecoti']) || !is_array($this->NM_ajax_info['errList']['piecoti']))
              {
                  $this->NM_ajax_info['errList']['piecoti'] = array();
              }
              $this->NM_ajax_info['errList']['piecoti'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'piecoti';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_piecoti

    function ValidateField_piepos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->piepos == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->piepos === "" || is_null($this->piepos))  
      { 
          $this->piepos = 0;
          $this->sc_force_zero[] = 'piepos';
      } 
      if ($this->piepos != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepos']) && !in_array($this->piepos, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepos']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['piepos']))
              {
                  $Campos_Erros['piepos'] = array();
              }
              $Campos_Erros['piepos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['piepos']) || !is_array($this->NM_ajax_info['errList']['piepos']))
              {
                  $this->NM_ajax_info['errList']['piepos'] = array();
              }
              $this->NM_ajax_info['errList']['piepos'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'piepos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_piepos

    function ValidateField_piepdf(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->piepdf == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      if ($this->piepdf === "" || is_null($this->piepdf))  
      { 
          $this->piepdf = 0;
          $this->sc_force_zero[] = 'piepdf';
      } 
      if ($this->piepdf != "")
      { 
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepdf']) && !in_array($this->piepdf, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepdf']))
          {
              $hasError = true;
              $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($Campos_Erros['piepdf']))
              {
                  $Campos_Erros['piepdf'] = array();
              }
              $Campos_Erros['piepdf'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
              if (!isset($this->NM_ajax_info['errList']['piepdf']) || !is_array($this->NM_ajax_info['errList']['piepdf']))
              {
                  $this->NM_ajax_info['errList']['piepdf'] = array();
              }
              $this->NM_ajax_info['errList']['piepdf'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
          }
      }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'piepdf';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_piepdf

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

    function ValidateField_resp_autorizacion(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resp_autorizacion) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']) && !in_array($this->resp_autorizacion, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resp_autorizacion']))
                   {
                       $Campos_Erros['resp_autorizacion'] = array();
                   }
                   $Campos_Erros['resp_autorizacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resp_autorizacion']) || !is_array($this->NM_ajax_info['errList']['resp_autorizacion']))
                   {
                       $this->NM_ajax_info['errList']['resp_autorizacion'] = array();
                   }
                   $this->NM_ajax_info['errList']['resp_autorizacion'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_autorizacion';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_autorizacion

    function ValidateField_resp_autorizacion1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resp_autorizacion1) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']) && !in_array($this->resp_autorizacion1, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resp_autorizacion1']))
                   {
                       $Campos_Erros['resp_autorizacion1'] = array();
                   }
                   $Campos_Erros['resp_autorizacion1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resp_autorizacion1']) || !is_array($this->NM_ajax_info['errList']['resp_autorizacion1']))
                   {
                       $this->NM_ajax_info['errList']['resp_autorizacion1'] = array();
                   }
                   $this->NM_ajax_info['errList']['resp_autorizacion1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_autorizacion1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_autorizacion1

    function ValidateField_resp_dev(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->resp_dev === "" || is_null($this->resp_dev))  
      { 
          $this->resp_dev = 0;
          $this->sc_force_zero[] = 'resp_dev';
      } 
      nm_limpa_numero($this->resp_dev, $this->field_config['resp_dev']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->resp_dev != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->resp_dev) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp. Devolución 1: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['resp_dev']))
                  {
                      $Campos_Erros['resp_dev'] = array();
                  }
                  $Campos_Erros['resp_dev'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['resp_dev']) || !is_array($this->NM_ajax_info['errList']['resp_dev']))
                  {
                      $this->NM_ajax_info['errList']['resp_dev'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_dev'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->resp_dev, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp. Devolución 1; " ; 
                  if (!isset($Campos_Erros['resp_dev']))
                  {
                      $Campos_Erros['resp_dev'] = array();
                  }
                  $Campos_Erros['resp_dev'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['resp_dev']) || !is_array($this->NM_ajax_info['errList']['resp_dev']))
                  {
                      $this->NM_ajax_info['errList']['resp_dev'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_dev'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_dev';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_dev

    function ValidateField_resp_dev1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->resp_dev1 === "" || is_null($this->resp_dev1))  
      { 
          $this->resp_dev1 = 0;
          $this->sc_force_zero[] = 'resp_dev1';
      } 
      nm_limpa_numero($this->resp_dev1, $this->field_config['resp_dev1']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->resp_dev1 != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->resp_dev1) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp. Devolución  2: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['resp_dev1']))
                  {
                      $Campos_Erros['resp_dev1'] = array();
                  }
                  $Campos_Erros['resp_dev1'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['resp_dev1']) || !is_array($this->NM_ajax_info['errList']['resp_dev1']))
                  {
                      $this->NM_ajax_info['errList']['resp_dev1'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_dev1'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->resp_dev1, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp. Devolución  2; " ; 
                  if (!isset($Campos_Erros['resp_dev1']))
                  {
                      $Campos_Erros['resp_dev1'] = array();
                  }
                  $Campos_Erros['resp_dev1'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['resp_dev1']) || !is_array($this->NM_ajax_info['errList']['resp_dev1']))
                  {
                      $this->NM_ajax_info['errList']['resp_dev1'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_dev1'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_dev1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_dev1

    function ValidateField_resp_cupos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->resp_cupos === "" || is_null($this->resp_cupos))  
      { 
          $this->resp_cupos = 0;
          $this->sc_force_zero[] = 'resp_cupos';
      } 
      nm_limpa_numero($this->resp_cupos, $this->field_config['resp_cupos']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->resp_cupos != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->resp_cupos) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp. ExtraCupos 1: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['resp_cupos']))
                  {
                      $Campos_Erros['resp_cupos'] = array();
                  }
                  $Campos_Erros['resp_cupos'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['resp_cupos']) || !is_array($this->NM_ajax_info['errList']['resp_cupos']))
                  {
                      $this->NM_ajax_info['errList']['resp_cupos'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_cupos'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->resp_cupos, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp. ExtraCupos 1; " ; 
                  if (!isset($Campos_Erros['resp_cupos']))
                  {
                      $Campos_Erros['resp_cupos'] = array();
                  }
                  $Campos_Erros['resp_cupos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['resp_cupos']) || !is_array($this->NM_ajax_info['errList']['resp_cupos']))
                  {
                      $this->NM_ajax_info['errList']['resp_cupos'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_cupos'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_cupos';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_cupos

    function ValidateField_resp_cupos1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->resp_cupos1 === "" || is_null($this->resp_cupos1))  
      { 
          $this->resp_cupos1 = 0;
          $this->sc_force_zero[] = 'resp_cupos1';
      } 
      nm_limpa_numero($this->resp_cupos1, $this->field_config['resp_cupos1']['symbol_grp']) ; 
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->resp_cupos1 != '')  
          { 
              $iTestSize = 11;
              if (strlen($this->resp_cupos1) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp ExtraCupos 2: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['resp_cupos1']))
                  {
                      $Campos_Erros['resp_cupos1'] = array();
                  }
                  $Campos_Erros['resp_cupos1'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['resp_cupos1']) || !is_array($this->NM_ajax_info['errList']['resp_cupos1']))
                  {
                      $this->NM_ajax_info['errList']['resp_cupos1'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_cupos1'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->resp_cupos1, 11, 0, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Resp ExtraCupos 2; " ; 
                  if (!isset($Campos_Erros['resp_cupos1']))
                  {
                      $Campos_Erros['resp_cupos1'] = array();
                  }
                  $Campos_Erros['resp_cupos1'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['resp_cupos1']) || !is_array($this->NM_ajax_info['errList']['resp_cupos1']))
                  {
                      $this->NM_ajax_info['errList']['resp_cupos1'] = array();
                  }
                  $this->NM_ajax_info['errList']['resp_cupos1'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_cupos1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_cupos1

    function ValidateField_resp_inv1(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resp_inv1) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']) && !in_array($this->resp_inv1, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resp_inv1']))
                   {
                       $Campos_Erros['resp_inv1'] = array();
                   }
                   $Campos_Erros['resp_inv1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resp_inv1']) || !is_array($this->NM_ajax_info['errList']['resp_inv1']))
                   {
                       $this->NM_ajax_info['errList']['resp_inv1'] = array();
                   }
                   $this->NM_ajax_info['errList']['resp_inv1'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_inv1';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_inv1

    function ValidateField_resp_inv2(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
               if (!empty($this->resp_inv2) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']) && !in_array($this->resp_inv2, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']))
               {
                   $hasError = true;
                   $Campos_Crit .= $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($Campos_Erros['resp_inv2']))
                   {
                       $Campos_Erros['resp_inv2'] = array();
                   }
                   $Campos_Erros['resp_inv2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
                   if (!isset($this->NM_ajax_info['errList']['resp_inv2']) || !is_array($this->NM_ajax_info['errList']['resp_inv2']))
                   {
                       $this->NM_ajax_info['errList']['resp_inv2'] = array();
                   }
                   $this->NM_ajax_info['errList']['resp_inv2'][] = $this->Ini->Nm_lang['lang_errm_ajax_data'];
               }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'resp_inv2';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_resp_inv2

    function ValidateField_cen(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->cen) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'cen';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_cen

    function ValidateField_subcentro(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->subcentro) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'subcentro';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_subcentro

    function ValidateField_nit_oculto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->nit_oculto) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Nit " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['nit_oculto']))
              {
                  $Campos_Erros['nit_oculto'] = array();
              }
              $Campos_Erros['nit_oculto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['nit_oculto']) || !is_array($this->NM_ajax_info['errList']['nit_oculto']))
              {
                  $this->NM_ajax_info['errList']['nit_oculto'] = array();
              }
              $this->NM_ajax_info['errList']['nit_oculto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'nit_oculto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_nit_oculto

    function ValidateField_razon_oculto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (NM_utf8_strlen($this->razon_oculto) > 50) 
          { 
              $hasError = true;
              $Campos_Crit .= "Razon " . $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr']; 
              if (!isset($Campos_Erros['razon_oculto']))
              {
                  $Campos_Erros['razon_oculto'] = array();
              }
              $Campos_Erros['razon_oculto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
              if (!isset($this->NM_ajax_info['errList']['razon_oculto']) || !is_array($this->NM_ajax_info['errList']['razon_oculto']))
              {
                  $this->NM_ajax_info['errList']['razon_oculto'] = array();
              }
              $this->NM_ajax_info['errList']['razon_oculto'][] = $this->Ini->Nm_lang['lang_errm_mxch'] . " 50 " . $this->Ini->Nm_lang['lang_errm_nchr'];
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'razon_oculto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_razon_oculto

    function ValidateField_distribuir(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->distribuir == "" && $this->nmgp_opcao != "excluir")
      { 
      } 
      else 
      { 
          if (is_array($this->distribuir))
          {
              $x = 0; 
              $this->distribuir_1 = array(); 
              foreach ($this->distribuir as $ind => $dados_distribuir_1 ) 
              {
                  if ($dados_distribuir_1 != "") 
                  {
                      $this->distribuir_1[] = $dados_distribuir_1;
                  } 
              } 
              $this->distribuir = ""; 
              foreach ($this->distribuir_1 as $dados_distribuir_1 ) 
              { 
                   if ($x != 0)
                   { 
                       $this->distribuir .= ";";
                   } 
                   $this->distribuir .= $dados_distribuir_1;
                   $x++ ; 
              } 
          } 
      } 
      if ($this->distribuir === "" || is_null($this->distribuir))  
      { 
          $this->distribuir = 0;
          $this->sc_force_zero[] = 'distribuir';
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'distribuir';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_distribuir

    function ValidateField_vlr_max_inv(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->vlr_max_inv === "" || is_null($this->vlr_max_inv))  
      { 
          $this->vlr_max_inv = 0;
          $this->sc_force_zero[] = 'vlr_max_inv';
      } 
      if (!empty($this->field_config['vlr_max_inv']['symbol_dec']))
      {
          $this->sc_remove_currency($this->vlr_max_inv, $this->field_config['vlr_max_inv']['symbol_dec'], $this->field_config['vlr_max_inv']['symbol_grp'], $this->field_config['vlr_max_inv']['symbol_mon']); 
          nm_limpa_valor($this->vlr_max_inv, $this->field_config['vlr_max_inv']['symbol_dec'], $this->field_config['vlr_max_inv']['symbol_grp']) ; 
          if ('.' == substr($this->vlr_max_inv, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->vlr_max_inv, 1)))
              {
                  $this->vlr_max_inv = '';
              }
              else
              {
                  $this->vlr_max_inv = '0' . $this->vlr_max_inv;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->vlr_max_inv != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->vlr_max_inv) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Inventario Máximo periodo actual: : " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['vlr_max_inv']))
                  {
                      $Campos_Erros['vlr_max_inv'] = array();
                  }
                  $Campos_Erros['vlr_max_inv'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['vlr_max_inv']) || !is_array($this->NM_ajax_info['errList']['vlr_max_inv']))
                  {
                      $this->NM_ajax_info['errList']['vlr_max_inv'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_max_inv'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->vlr_max_inv, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Inventario Máximo periodo actual: ; " ; 
                  if (!isset($Campos_Erros['vlr_max_inv']))
                  {
                      $Campos_Erros['vlr_max_inv'] = array();
                  }
                  $Campos_Erros['vlr_max_inv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['vlr_max_inv']) || !is_array($this->NM_ajax_info['errList']['vlr_max_inv']))
                  {
                      $this->NM_ajax_info['errList']['vlr_max_inv'] = array();
                  }
                  $this->NM_ajax_info['errList']['vlr_max_inv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'vlr_max_inv';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_vlr_max_inv

    function ValidateField_margen_inv(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->margen_inv === "" || is_null($this->margen_inv))  
      { 
          $this->margen_inv = 0;
          $this->sc_force_zero[] = 'margen_inv';
      } 
      if (!empty($this->field_config['margen_inv']['symbol_dec']))
      {
          $this->sc_remove_currency($this->margen_inv, $this->field_config['margen_inv']['symbol_dec'], $this->field_config['margen_inv']['symbol_grp'], $this->field_config['margen_inv']['symbol_mon']); 
          nm_limpa_valor($this->margen_inv, $this->field_config['margen_inv']['symbol_dec'], $this->field_config['margen_inv']['symbol_grp']) ; 
          if ('.' == substr($this->margen_inv, 0, 1))
          {
              if ('' == str_replace('0', '', substr($this->margen_inv, 1)))
              {
                  $this->margen_inv = '';
              }
              else
              {
                  $this->margen_inv = '0' . $this->margen_inv;
              }
          }
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->margen_inv != '')  
          { 
              $iTestSize = 12;
              if (strlen($this->margen_inv) > $iTestSize)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Margen Inv: " . $this->Ini->Nm_lang['lang_errm_size']; 
                  if (!isset($Campos_Erros['margen_inv']))
                  {
                      $Campos_Erros['margen_inv'] = array();
                  }
                  $Campos_Erros['margen_inv'][] = $this->Ini->Nm_lang['lang_errm_size'];
                  if (!isset($this->NM_ajax_info['errList']['margen_inv']) || !is_array($this->NM_ajax_info['errList']['margen_inv']))
                  {
                      $this->NM_ajax_info['errList']['margen_inv'] = array();
                  }
                  $this->NM_ajax_info['errList']['margen_inv'][] = $this->Ini->Nm_lang['lang_errm_size'];
              } 
              if ($teste_validade->Valor($this->margen_inv, 9, 2, -0, 99999999999, "N") == false)  
              { 
                  $hasError = true;
                  $Campos_Crit .= "Margen Inv; " ; 
                  if (!isset($Campos_Erros['margen_inv']))
                  {
                      $Campos_Erros['margen_inv'] = array();
                  }
                  $Campos_Erros['margen_inv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
                  if (!isset($this->NM_ajax_info['errList']['margen_inv']) || !is_array($this->NM_ajax_info['errList']['margen_inv']))
                  {
                      $this->NM_ajax_info['errList']['margen_inv'] = array();
                  }
                  $this->NM_ajax_info['errList']['margen_inv'][] = "" . $this->Ini->Nm_lang['lang_errm_ajax_data'] . "";
              } 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'margen_inv';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_margen_inv

    function ValidateField_presu(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
      if ($this->nmgp_opcao != "excluir") 
      { 
          if (trim($this->presu) != "")  
          { 
          } 
      } 
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'presu';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_presu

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
    $this->nmgp_dados_form['centrocostos'] = $this->centrocostos;
    $this->nmgp_dados_form['idmatriz'] = $this->idmatriz;
    $this->nmgp_dados_form['razonsocial'] = $this->razonsocial;
    $this->nmgp_dados_form['es_bodega'] = $this->es_bodega;
    $this->nmgp_dados_form['reporte'] = $this->reporte;
    $this->nmgp_dados_form['auto_turno'] = $this->auto_turno;
    $this->nmgp_dados_form['dscto_gen'] = $this->dscto_gen;
    $this->nmgp_dados_form['valor_consignacion'] = $this->valor_consignacion;
    $this->nmgp_dados_form['departamento'] = $this->departamento;
    $this->nmgp_dados_form['cod_dane_dpto'] = $this->cod_dane_dpto;
    $this->nmgp_dados_form['municipio'] = $this->municipio;
    $this->nmgp_dados_form['cod_dane_mun'] = $this->cod_dane_mun;
    $this->nmgp_dados_form['direccion'] = $this->direccion;
    $this->nmgp_dados_form['telempresa'] = $this->telempresa;
    $this->nmgp_dados_form['ext'] = $this->ext;
    $this->nmgp_dados_form['movil'] = $this->movil;
    $this->nmgp_dados_form['replegal'] = $this->replegal;
    $this->nmgp_dados_form['num_personas'] = $this->num_personas;
    $this->nmgp_dados_form['cod_autoriza'] = $this->cod_autoriza;
    $this->nmgp_dados_form['zona_id'] = $this->zona_id;
    $this->nmgp_dados_form['cod'] = $this->cod;
    $this->nmgp_dados_form['autoriza'] = $this->autoriza;
    $this->nmgp_dados_form['permiso_crear_req'] = $this->permiso_crear_req;
    $this->nmgp_dados_form['autoica'] = $this->autoica;
    $this->nmgp_dados_form['correo'] = $this->correo;
    $this->nmgp_dados_form['pagina'] = $this->pagina;
    $this->nmgp_dados_form['whatsapp'] = $this->whatsapp;
    $this->nmgp_dados_form['crea_req'] = $this->crea_req;
    $this->nmgp_dados_form['personal_compras'] = $this->personal_compras;
    $this->nmgp_dados_form['aprobador_rq'] = $this->aprobador_rq;
    $this->nmgp_dados_form['autoriza_req'] = $this->autoriza_req;
    $this->nmgp_dados_form['bodega_inv'] = $this->bodega_inv;
    $this->nmgp_dados_form['bodega_con'] = $this->bodega_con;
    $this->nmgp_dados_form['resolucion_compra'] = $this->resolucion_compra;
    $this->nmgp_dados_form['piecoti'] = $this->piecoti;
    $this->nmgp_dados_form['piepos'] = $this->piepos;
    $this->nmgp_dados_form['piepdf'] = $this->piepdf;
    $this->nmgp_dados_form['pie_cotizacion'] = $this->pie_cotizacion;
    $this->nmgp_dados_form['pie_facturapos'] = $this->pie_facturapos;
    $this->nmgp_dados_form['pie_facturapdf'] = $this->pie_facturapdf;
    $this->nmgp_dados_form['resp_autorizacion'] = $this->resp_autorizacion;
    $this->nmgp_dados_form['resp_autorizacion1'] = $this->resp_autorizacion1;
    $this->nmgp_dados_form['resp_dev'] = $this->resp_dev;
    $this->nmgp_dados_form['resp_dev1'] = $this->resp_dev1;
    $this->nmgp_dados_form['resp_cupos'] = $this->resp_cupos;
    $this->nmgp_dados_form['resp_cupos1'] = $this->resp_cupos1;
    $this->nmgp_dados_form['resp_inv1'] = $this->resp_inv1;
    $this->nmgp_dados_form['resp_inv2'] = $this->resp_inv2;
    $this->nmgp_dados_form['cen'] = $this->cen;
    $this->nmgp_dados_form['subcentro'] = $this->subcentro;
    $this->nmgp_dados_form['nit_oculto'] = $this->nit_oculto;
    $this->nmgp_dados_form['razon_oculto'] = $this->razon_oculto;
    $this->nmgp_dados_form['distribuir'] = $this->distribuir;
    $this->nmgp_dados_form['vlr_max_inv'] = $this->vlr_max_inv;
    $this->nmgp_dados_form['margen_inv'] = $this->margen_inv;
    $this->nmgp_dados_form['presu'] = $this->presu;
    $this->nmgp_dados_form['codigoempresa'] = $this->codigoempresa;
    $this->nmgp_dados_form['logo_op'] = $this->logo_op;
    $this->nmgp_dados_form['ip_permitids'] = $this->ip_permitids;
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['dscto_gen'] = $this->dscto_gen;
      nm_limpa_numero($this->dscto_gen, $this->field_config['dscto_gen']['symbol_grp']) ; 
      $this->Before_unformat['valor_consignacion'] = $this->valor_consignacion;
      nm_limpa_numero($this->valor_consignacion, $this->field_config['valor_consignacion']['symbol_grp']) ; 
      $this->Before_unformat['departamento'] = $this->departamento;
      nm_limpa_numero($this->departamento, $this->field_config['departamento']['symbol_grp']) ; 
      $this->Before_unformat['municipio'] = $this->municipio;
      nm_limpa_numero($this->municipio, $this->field_config['municipio']['symbol_grp']) ; 
      $this->Before_unformat['ext'] = $this->ext;
      nm_limpa_numero($this->ext, $this->field_config['ext']['symbol_grp']) ; 
      $this->Before_unformat['num_personas'] = $this->num_personas;
      nm_limpa_numero($this->num_personas, $this->field_config['num_personas']['symbol_grp']) ; 
      $this->Before_unformat['bodega_inv'] = $this->bodega_inv;
      nm_limpa_numero($this->bodega_inv, $this->field_config['bodega_inv']['symbol_grp']) ; 
      $this->Before_unformat['bodega_con'] = $this->bodega_con;
      nm_limpa_numero($this->bodega_con, $this->field_config['bodega_con']['symbol_grp']) ; 
      $this->Before_unformat['resp_dev'] = $this->resp_dev;
      nm_limpa_numero($this->resp_dev, $this->field_config['resp_dev']['symbol_grp']) ; 
      $this->Before_unformat['resp_dev1'] = $this->resp_dev1;
      nm_limpa_numero($this->resp_dev1, $this->field_config['resp_dev1']['symbol_grp']) ; 
      $this->Before_unformat['resp_cupos'] = $this->resp_cupos;
      nm_limpa_numero($this->resp_cupos, $this->field_config['resp_cupos']['symbol_grp']) ; 
      $this->Before_unformat['resp_cupos1'] = $this->resp_cupos1;
      nm_limpa_numero($this->resp_cupos1, $this->field_config['resp_cupos1']['symbol_grp']) ; 
      $this->Before_unformat['vlr_max_inv'] = $this->vlr_max_inv;
      if (!empty($this->field_config['vlr_max_inv']['symbol_dec']))
      {
         $this->sc_remove_currency($this->vlr_max_inv, $this->field_config['vlr_max_inv']['symbol_dec'], $this->field_config['vlr_max_inv']['symbol_grp'], $this->field_config['vlr_max_inv']['symbol_mon']);
         nm_limpa_valor($this->vlr_max_inv, $this->field_config['vlr_max_inv']['symbol_dec'], $this->field_config['vlr_max_inv']['symbol_grp']);
      }
      $this->Before_unformat['margen_inv'] = $this->margen_inv;
      if (!empty($this->field_config['margen_inv']['symbol_dec']))
      {
         $this->sc_remove_currency($this->margen_inv, $this->field_config['margen_inv']['symbol_dec'], $this->field_config['margen_inv']['symbol_grp'], $this->field_config['margen_inv']['symbol_mon']);
         nm_limpa_valor($this->margen_inv, $this->field_config['margen_inv']['symbol_dec'], $this->field_config['margen_inv']['symbol_grp']);
      }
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
      if ($Nome_Campo == "dscto_gen")
      {
          nm_limpa_numero($this->dscto_gen, $this->field_config['dscto_gen']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "valor_consignacion")
      {
          nm_limpa_numero($this->valor_consignacion, $this->field_config['valor_consignacion']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "departamento")
      {
          nm_limpa_numero($this->departamento, $this->field_config['departamento']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "municipio")
      {
          nm_limpa_numero($this->municipio, $this->field_config['municipio']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "ext")
      {
          nm_limpa_numero($this->ext, $this->field_config['ext']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "num_personas")
      {
          nm_limpa_numero($this->num_personas, $this->field_config['num_personas']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "bodega_inv")
      {
          nm_limpa_numero($this->bodega_inv, $this->field_config['bodega_inv']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "bodega_con")
      {
          nm_limpa_numero($this->bodega_con, $this->field_config['bodega_con']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "resp_dev")
      {
          nm_limpa_numero($this->resp_dev, $this->field_config['resp_dev']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "resp_dev1")
      {
          nm_limpa_numero($this->resp_dev1, $this->field_config['resp_dev1']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "resp_cupos")
      {
          nm_limpa_numero($this->resp_cupos, $this->field_config['resp_cupos']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "resp_cupos1")
      {
          nm_limpa_numero($this->resp_cupos1, $this->field_config['resp_cupos1']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "vlr_max_inv")
      {
          if (!empty($this->field_config['vlr_max_inv']['symbol_dec']))
          {
             $this->sc_remove_currency($this->vlr_max_inv, $this->field_config['vlr_max_inv']['symbol_dec'], $this->field_config['vlr_max_inv']['symbol_grp'], $this->field_config['vlr_max_inv']['symbol_mon']);
             nm_limpa_valor($this->vlr_max_inv, $this->field_config['vlr_max_inv']['symbol_dec'], $this->field_config['vlr_max_inv']['symbol_grp']);
          }
      }
      if ($Nome_Campo == "margen_inv")
      {
          if (!empty($this->field_config['margen_inv']['symbol_dec']))
          {
             $this->sc_remove_currency($this->margen_inv, $this->field_config['margen_inv']['symbol_dec'], $this->field_config['margen_inv']['symbol_grp'], $this->field_config['margen_inv']['symbol_mon']);
             nm_limpa_valor($this->margen_inv, $this->field_config['margen_inv']['symbol_dec'], $this->field_config['margen_inv']['symbol_grp']);
          }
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
      if ('' !== $this->dscto_gen || (!empty($format_fields) && isset($format_fields['dscto_gen'])))
      {
          nmgp_Form_Num_Val($this->dscto_gen, $this->field_config['dscto_gen']['symbol_grp'], $this->field_config['dscto_gen']['symbol_dec'], "0", "S", $this->field_config['dscto_gen']['format_neg'], "", "", "-", $this->field_config['dscto_gen']['symbol_fmt']) ; 
      }
      if ('' !== $this->valor_consignacion || (!empty($format_fields) && isset($format_fields['valor_consignacion'])))
      {
          nmgp_Form_Num_Val($this->valor_consignacion, $this->field_config['valor_consignacion']['symbol_grp'], $this->field_config['valor_consignacion']['symbol_dec'], "0", "S", $this->field_config['valor_consignacion']['format_neg'], "", "", "-", $this->field_config['valor_consignacion']['symbol_fmt']) ; 
      }
      if ('' !== $this->departamento || (!empty($format_fields) && isset($format_fields['departamento'])))
      {
          nmgp_Form_Num_Val($this->departamento, $this->field_config['departamento']['symbol_grp'], $this->field_config['departamento']['symbol_dec'], "0", "S", $this->field_config['departamento']['format_neg'], "", "", "-", $this->field_config['departamento']['symbol_fmt']) ; 
      }
      if ('' !== $this->municipio || (!empty($format_fields) && isset($format_fields['municipio'])))
      {
          nmgp_Form_Num_Val($this->municipio, $this->field_config['municipio']['symbol_grp'], $this->field_config['municipio']['symbol_dec'], "0", "S", $this->field_config['municipio']['format_neg'], "", "", "-", $this->field_config['municipio']['symbol_fmt']) ; 
      }
      if ('' !== $this->ext || (!empty($format_fields) && isset($format_fields['ext'])))
      {
          nmgp_Form_Num_Val($this->ext, $this->field_config['ext']['symbol_grp'], $this->field_config['ext']['symbol_dec'], "0", "S", $this->field_config['ext']['format_neg'], "", "", "-", $this->field_config['ext']['symbol_fmt']) ; 
      }
      if ('' !== $this->num_personas || (!empty($format_fields) && isset($format_fields['num_personas'])))
      {
          nmgp_Form_Num_Val($this->num_personas, $this->field_config['num_personas']['symbol_grp'], $this->field_config['num_personas']['symbol_dec'], "0", "S", $this->field_config['num_personas']['format_neg'], "", "", "-", $this->field_config['num_personas']['symbol_fmt']) ; 
      }
      if ('' !== $this->bodega_inv || (!empty($format_fields) && isset($format_fields['bodega_inv'])))
      {
          nmgp_Form_Num_Val($this->bodega_inv, $this->field_config['bodega_inv']['symbol_grp'], $this->field_config['bodega_inv']['symbol_dec'], "0", "S", $this->field_config['bodega_inv']['format_neg'], "", "", "-", $this->field_config['bodega_inv']['symbol_fmt']) ; 
      }
      if ('' !== $this->bodega_con || (!empty($format_fields) && isset($format_fields['bodega_con'])))
      {
          nmgp_Form_Num_Val($this->bodega_con, $this->field_config['bodega_con']['symbol_grp'], $this->field_config['bodega_con']['symbol_dec'], "0", "S", $this->field_config['bodega_con']['format_neg'], "", "", "-", $this->field_config['bodega_con']['symbol_fmt']) ; 
      }
      if ('' !== $this->resp_dev || (!empty($format_fields) && isset($format_fields['resp_dev'])))
      {
          nmgp_Form_Num_Val($this->resp_dev, $this->field_config['resp_dev']['symbol_grp'], $this->field_config['resp_dev']['symbol_dec'], "0", "S", $this->field_config['resp_dev']['format_neg'], "", "", "-", $this->field_config['resp_dev']['symbol_fmt']) ; 
      }
      if ('' !== $this->resp_dev1 || (!empty($format_fields) && isset($format_fields['resp_dev1'])))
      {
          nmgp_Form_Num_Val($this->resp_dev1, $this->field_config['resp_dev1']['symbol_grp'], $this->field_config['resp_dev1']['symbol_dec'], "0", "S", $this->field_config['resp_dev1']['format_neg'], "", "", "-", $this->field_config['resp_dev1']['symbol_fmt']) ; 
      }
      if ('' !== $this->resp_cupos || (!empty($format_fields) && isset($format_fields['resp_cupos'])))
      {
          nmgp_Form_Num_Val($this->resp_cupos, $this->field_config['resp_cupos']['symbol_grp'], $this->field_config['resp_cupos']['symbol_dec'], "0", "S", $this->field_config['resp_cupos']['format_neg'], "", "", "-", $this->field_config['resp_cupos']['symbol_fmt']) ; 
      }
      if ('' !== $this->resp_cupos1 || (!empty($format_fields) && isset($format_fields['resp_cupos1'])))
      {
          nmgp_Form_Num_Val($this->resp_cupos1, $this->field_config['resp_cupos1']['symbol_grp'], $this->field_config['resp_cupos1']['symbol_dec'], "0", "S", $this->field_config['resp_cupos1']['format_neg'], "", "", "-", $this->field_config['resp_cupos1']['symbol_fmt']) ; 
      }
      if ('' !== $this->vlr_max_inv || (!empty($format_fields) && isset($format_fields['vlr_max_inv'])))
      {
          nmgp_Form_Num_Val($this->vlr_max_inv, $this->field_config['vlr_max_inv']['symbol_grp'], $this->field_config['vlr_max_inv']['symbol_dec'], "2", "S", $this->field_config['vlr_max_inv']['format_neg'], "", "", "-", $this->field_config['vlr_max_inv']['symbol_fmt']) ; 
      }
      if ('' !== $this->margen_inv || (!empty($format_fields) && isset($format_fields['margen_inv'])))
      {
          nmgp_Form_Num_Val($this->margen_inv, $this->field_config['margen_inv']['symbol_grp'], $this->field_config['margen_inv']['symbol_dec'], "2", "S", $this->field_config['margen_inv']['format_neg'], "", "", "-", $this->field_config['margen_inv']['symbol_fmt']) ; 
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
          $this->ajax_return_values_centrocostos();
          $this->ajax_return_values_idmatriz();
          $this->ajax_return_values_razonsocial();
          $this->ajax_return_values_es_bodega();
          $this->ajax_return_values_reporte();
          $this->ajax_return_values_auto_turno();
          $this->ajax_return_values_dscto_gen();
          $this->ajax_return_values_valor_consignacion();
          $this->ajax_return_values_departamento();
          $this->ajax_return_values_cod_dane_dpto();
          $this->ajax_return_values_municipio();
          $this->ajax_return_values_cod_dane_mun();
          $this->ajax_return_values_direccion();
          $this->ajax_return_values_telempresa();
          $this->ajax_return_values_ext();
          $this->ajax_return_values_movil();
          $this->ajax_return_values_replegal();
          $this->ajax_return_values_num_personas();
          $this->ajax_return_values_cod_autoriza();
          $this->ajax_return_values_zona_id();
          $this->ajax_return_values_cod();
          $this->ajax_return_values_autoriza();
          $this->ajax_return_values_permiso_crear_req();
          $this->ajax_return_values_autoica();
          $this->ajax_return_values_correo();
          $this->ajax_return_values_pagina();
          $this->ajax_return_values_whatsapp();
          $this->ajax_return_values_crea_req();
          $this->ajax_return_values_personal_compras();
          $this->ajax_return_values_aprobador_rq();
          $this->ajax_return_values_autoriza_req();
          $this->ajax_return_values_bodega_inv();
          $this->ajax_return_values_bodega_con();
          $this->ajax_return_values_resolucion_compra();
          $this->ajax_return_values_piecoti();
          $this->ajax_return_values_piepos();
          $this->ajax_return_values_piepdf();
          $this->ajax_return_values_pie_cotizacion();
          $this->ajax_return_values_pie_facturapos();
          $this->ajax_return_values_pie_facturapdf();
          $this->ajax_return_values_resp_autorizacion();
          $this->ajax_return_values_resp_autorizacion1();
          $this->ajax_return_values_resp_dev();
          $this->ajax_return_values_resp_dev1();
          $this->ajax_return_values_resp_cupos();
          $this->ajax_return_values_resp_cupos1();
          $this->ajax_return_values_resp_inv1();
          $this->ajax_return_values_resp_inv2();
          $this->ajax_return_values_cen();
          $this->ajax_return_values_subcentro();
          $this->ajax_return_values_nit_oculto();
          $this->ajax_return_values_razon_oculto();
          $this->ajax_return_values_distribuir();
          $this->ajax_return_values_vlr_max_inv();
          $this->ajax_return_values_margen_inv();
          $this->ajax_return_values_presu();
          $this->ajax_return_values_codigoempresa();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['codigoempresa']['keyVal'] = centros_de_costos_mob_pack_protect_string($this->nmgp_dados_form['codigoempresa']);
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['foreign_key']['idalmacen'] = $this->nmgp_dados_form['codigoempresa'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['where_filter'] = "idalmacen = " . $this->nmgp_dados_form['codigoempresa'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['where_detal']  = "idalmacen = " . $this->nmgp_dados_form['codigoempresa'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['foreign_key']['maestro_id'] = $this->nmgp_dados_form['codigoempresa'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['where_filter'] = "maestro_id = " . $this->nmgp_dados_form['codigoempresa'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['where_detal']  = "maestro_id = " . $this->nmgp_dados_form['codigoempresa'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_sec_ips_permitidas_mob_script_case_init'] ]['form_sec_ips_permitidas_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['foreign_key']['idcentro'] = $this->nmgp_dados_form['codigoempresa'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['where_filter'] = "idcentro = " . $this->nmgp_dados_form['codigoempresa'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['where_detal']  = "idcentro = " . $this->nmgp_dados_form['codigoempresa'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_presupuesto_inventario_mob_script_case_init'] ]['form_presupuesto_inventario_mob']['total']);
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['foreign_key']['id_sede'] = $this->nmgp_dados_form['codigoempresa'];
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['where_filter'] = "id_sede = " . $this->nmgp_dados_form['codigoempresa'] . "";
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['where_detal']  = "id_sede = " . $this->nmgp_dados_form['codigoempresa'] . "";
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] < 0)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['where_filter'] = "1 <> 1";
              }
              $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['reg_start'] = "";
              unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['total']);
              foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob'] as $i => $v)
              {
                  $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto'][$i] = $v;
              }
              if (isset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['total']))
              {
                  unset($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['total']);
              }
          }
   } // ajax_return_values

          //----- centrocostos
   function ajax_return_values_centrocostos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("centrocostos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->centrocostos);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['centrocostos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- idmatriz
   function ajax_return_values_idmatriz($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("idmatriz", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->idmatriz);
              $aLookup = array();
              $this->_tmp_lookup_idmatriz = $this->idmatriz;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial FROM empresa  ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'][] = $rs->fields[0];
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
          $sSelComp = "name=\"idmatriz\"";
          if (isset($this->NM_ajax_info['select_html']['idmatriz']) && !empty($this->NM_ajax_info['select_html']['idmatriz']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['idmatriz']);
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

                  if ($this->idmatriz == $sValue)
                  {
                      $this->_tmp_lookup_idmatriz = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['idmatriz'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['idmatriz']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['idmatriz']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['idmatriz']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['idmatriz']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['idmatriz']['labList'] = $aLabel;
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

          //----- es_bodega
   function ajax_return_values_es_bodega($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("es_bodega", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->es_bodega);
              $aLookup = array();
              $this->_tmp_lookup_es_bodega = $this->es_bodega;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("Si")));
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('2') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("NO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_es_bodega'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_es_bodega'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['es_bodega']) && !empty($this->NM_ajax_info['select_html']['es_bodega']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['es_bodega']);
          }
          $this->NM_ajax_info['fldList']['es_bodega'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['es_bodega']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['es_bodega']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['es_bodega']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['es_bodega']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['es_bodega']['labList'] = $aLabel;
          }
   }

          //----- reporte
   function ajax_return_values_reporte($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("reporte", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->reporte);
              $aLookup = array();
              $this->_tmp_lookup_reporte = $this->reporte;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("SI")));
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('0') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("NO")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_reporte'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_reporte'][] = '0';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['reporte']) && !empty($this->NM_ajax_info['select_html']['reporte']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['reporte']);
          }
          $this->NM_ajax_info['fldList']['reporte'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['reporte']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['reporte']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['reporte']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['reporte']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['reporte']['labList'] = $aLabel;
          }
   }

          //----- auto_turno
   function ajax_return_values_auto_turno($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("auto_turno", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->auto_turno);
              $aLookup = array();
              $this->_tmp_lookup_auto_turno = $this->auto_turno;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_auto_turno'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['auto_turno']) && !empty($this->NM_ajax_info['select_html']['auto_turno']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['auto_turno']);
          }
          $this->NM_ajax_info['fldList']['auto_turno'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-auto_turno',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['auto_turno']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['auto_turno']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['auto_turno']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['auto_turno']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['auto_turno']['labList'] = $aLabel;
          }
   }

          //----- dscto_gen
   function ajax_return_values_dscto_gen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("dscto_gen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->dscto_gen);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['dscto_gen'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- valor_consignacion
   function ajax_return_values_valor_consignacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("valor_consignacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->valor_consignacion);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['valor_consignacion'] = array(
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = '" . substr($this->Db->qstr($this->departamento), 1, -1) . "' ORDER BY nombre";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_departamento'][] = $rs->fields[0];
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
               'type'    => 'select2_ac',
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
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_departamento))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_departamento))] : "";
          $this->NM_ajax_info['fldList']['departamento_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- cod_dane_dpto
   function ajax_return_values_cod_dane_dpto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod_dane_dpto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod_dane_dpto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod_dane_dpto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = '" . substr($this->Db->qstr($this->municipio), 1, -1) . "' ORDER BY nombremunicipio";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_municipio'][] = $rs->fields[0];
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
               'type'    => 'select2_ac',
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
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_municipio))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_municipio))] : "";
          $this->NM_ajax_info['fldList']['municipio_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- cod_dane_mun
   function ajax_return_values_cod_dane_mun($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod_dane_mun", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod_dane_mun);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod_dane_mun'] = array(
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

          //----- ext
   function ajax_return_values_ext($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("ext", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->ext);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['ext'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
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
              $this->_tmp_lookup_replegal = $this->replegal;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'][] = $rs->fields[0];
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
          $sSelComp = "name=\"replegal\"";
          if (isset($this->NM_ajax_info['select_html']['replegal']) && !empty($this->NM_ajax_info['select_html']['replegal']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['replegal']);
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

                  if ($this->replegal == $sValue)
                  {
                      $this->_tmp_lookup_replegal = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['replegal'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['replegal']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['replegal']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['replegal']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['replegal']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['replegal']['labList'] = $aLabel;
          }
   }

          //----- num_personas
   function ajax_return_values_num_personas($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("num_personas", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->num_personas);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['num_personas'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- cod_autoriza
   function ajax_return_values_cod_autoriza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod_autoriza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod_autoriza);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod_autoriza'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- zona_id
   function ajax_return_values_zona_id($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("zona_id", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->zona_id);
              $aLookup = array();
              $this->_tmp_lookup_zona_id = $this->zona_id;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string('Elige una zona')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM sede_zonas  ORDER BY nombre";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'][] = $rs->fields[0];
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
          $sSelComp = "name=\"zona_id\"";
          if (isset($this->NM_ajax_info['select_html']['zona_id']) && !empty($this->NM_ajax_info['select_html']['zona_id']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['zona_id']);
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

                  if ($this->zona_id == $sValue)
                  {
                      $this->_tmp_lookup_zona_id = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['zona_id'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['zona_id']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['zona_id']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['zona_id']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['zona_id']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['zona_id']['labList'] = $aLabel;
          }
   }

          //----- cod
   function ajax_return_values_cod($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cod", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cod);
              $aLookup = array();
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__ico__NM__Barcode.png"))
          { 
              $cod = "&nbsp;" ;  
          } 
          else 
          { 
              $cod = "<img border=\"\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__ico__NM__Barcode.png\"/>" ; 
          } 
    $sTmpImgHtml = "<a href=\"javascript:nm_gp_submit('" . $this->Ini->link_grid_centrocodbar_cons . "', '$this->nm_location', 'varbar*scin" . $this->nmgp_dados_form['codigoempresa'] . "*scout', 'inicio', '_blank', '0', '0', 'grid_centrocodbar')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $cod . "</font></a>";
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cod'] = array(
                       'row'    => '',
               'type'    => 'imagehtml',
               'valList' => array($sTmpValue),
               'imgHtml' => $sTmpImgHtml,
              );
          }
   }

          //----- autoriza
   function ajax_return_values_autoriza($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("autoriza", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->autoriza);
              $aLookup = array();
              $this->_tmp_lookup_autoriza = $this->autoriza;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['autoriza']) && !empty($this->NM_ajax_info['select_html']['autoriza']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['autoriza']);
          }
          $this->NM_ajax_info['fldList']['autoriza'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-autoriza',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['autoriza']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['autoriza']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['autoriza']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['autoriza']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['autoriza']['labList'] = $aLabel;
          }
   }

          //----- permiso_crear_req
   function ajax_return_values_permiso_crear_req($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("permiso_crear_req", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->permiso_crear_req);
              $aLookup = array();
              $this->_tmp_lookup_permiso_crear_req = $this->permiso_crear_req;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_permiso_crear_req'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['permiso_crear_req']) && !empty($this->NM_ajax_info['select_html']['permiso_crear_req']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['permiso_crear_req']);
          }
          $this->NM_ajax_info['fldList']['permiso_crear_req'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-permiso_crear_req',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['permiso_crear_req']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['permiso_crear_req']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['permiso_crear_req']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['permiso_crear_req']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['permiso_crear_req']['labList'] = $aLabel;
          }
   }

          //----- autoica
   function ajax_return_values_autoica($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("autoica", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->autoica);
              $aLookup = array();
              $this->_tmp_lookup_autoica = $this->autoica;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('0') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("NO APLICA")));
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("AUTORETENEDOR ICA")));
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('2') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("RETENEDOR ICA")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoica'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoica'][] = '1';
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoica'][] = '2';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['autoica']) && !empty($this->NM_ajax_info['select_html']['autoica']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['autoica']);
          }
          $this->NM_ajax_info['fldList']['autoica'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['autoica']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['autoica']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['autoica']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['autoica']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['autoica']['labList'] = $aLabel;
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

          //----- whatsapp
   function ajax_return_values_whatsapp($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("whatsapp", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->whatsapp);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['whatsapp'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- crea_req
   function ajax_return_values_crea_req($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("crea_req", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->crea_req);
              $aLookup = array();
              $this->_tmp_lookup_crea_req = $this->crea_req;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'][] = $rs->fields[0];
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
          $sSelComp = "name=\"crea_req\"";
          if (isset($this->NM_ajax_info['select_html']['crea_req']) && !empty($this->NM_ajax_info['select_html']['crea_req']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['crea_req']);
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

                  if ($this->crea_req == $sValue)
                  {
                      $this->_tmp_lookup_crea_req = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['crea_req'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['crea_req']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['crea_req']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['crea_req']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['crea_req']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['crea_req']['labList'] = $aLabel;
          }
   }

          //----- personal_compras
   function ajax_return_values_personal_compras($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("personal_compras", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->personal_compras);
              $aLookup = array();
              $this->_tmp_lookup_personal_compras = $this->personal_compras;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'][] = $rs->fields[0];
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
          $sSelComp = "name=\"personal_compras\"";
          if (isset($this->NM_ajax_info['select_html']['personal_compras']) && !empty($this->NM_ajax_info['select_html']['personal_compras']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['personal_compras']);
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

                  if ($this->personal_compras == $sValue)
                  {
                      $this->_tmp_lookup_personal_compras = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['personal_compras'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['personal_compras']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['personal_compras']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['personal_compras']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['personal_compras']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['personal_compras']['labList'] = $aLabel;
          }
   }

          //----- aprobador_rq
   function ajax_return_values_aprobador_rq($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("aprobador_rq", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->aprobador_rq);
              $aLookup = array();
              $this->_tmp_lookup_aprobador_rq = $this->aprobador_rq;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'][] = $rs->fields[0];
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
          $sSelComp = "name=\"aprobador_rq\"";
          if (isset($this->NM_ajax_info['select_html']['aprobador_rq']) && !empty($this->NM_ajax_info['select_html']['aprobador_rq']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['aprobador_rq']);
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

                  if ($this->aprobador_rq == $sValue)
                  {
                      $this->_tmp_lookup_aprobador_rq = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['aprobador_rq'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['aprobador_rq']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['aprobador_rq']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['aprobador_rq']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['aprobador_rq']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['aprobador_rq']['labList'] = $aLabel;
          }
   }

          //----- autoriza_req
   function ajax_return_values_autoriza_req($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("autoriza_req", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->autoriza_req);
              $aLookup = array();
              $this->_tmp_lookup_autoriza_req = $this->autoriza_req;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'][] = $rs->fields[0];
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
          $sSelComp = "name=\"autoriza_req\"";
          if (isset($this->NM_ajax_info['select_html']['autoriza_req']) && !empty($this->NM_ajax_info['select_html']['autoriza_req']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['autoriza_req']);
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

                  if ($this->autoriza_req == $sValue)
                  {
                      $this->_tmp_lookup_autoriza_req = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['autoriza_req'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['autoriza_req']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['autoriza_req']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['autoriza_req']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['autoriza_req']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['autoriza_req']['labList'] = $aLabel;
          }
   }

          //----- bodega_inv
   function ajax_return_values_bodega_inv($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("bodega_inv", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->bodega_inv);
              $aLookup = array();
              $this->_tmp_lookup_bodega_inv = $this->bodega_inv;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_inv");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->bodega_inv), 1, -1) . " ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->bodega_inv)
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_inv'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['bodega_inv'] = array(
                       'row'    => '',
               'type'    => 'select2_ac',
               'valList' => array($unformatted_value_bodega_inv),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['bodega_inv']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['bodega_inv']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['bodega_inv']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_bodega_inv))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_bodega_inv))] : "";
          $this->NM_ajax_info['fldList']['bodega_inv_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- bodega_con
   function ajax_return_values_bodega_con($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("bodega_con", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->bodega_con);
              $aLookup = array();
              $this->_tmp_lookup_bodega_con = $this->bodega_con;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("bodega_con");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->bodega_con), 1, -1) . " ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->bodega_con)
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_bodega_con'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['bodega_con'] = array(
                       'row'    => '',
               'type'    => 'select2_ac',
               'valList' => array($unformatted_value_bodega_con),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['bodega_con']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['bodega_con']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['bodega_con']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_bodega_con))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_bodega_con))] : "";
          $this->NM_ajax_info['fldList']['bodega_con_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- resolucion_compra
   function ajax_return_values_resolucion_compra($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resolucion_compra", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resolucion_compra);
              $aLookup = array();
              $this->_tmp_lookup_resolucion_compra = $this->resolucion_compra;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'][] = '';
if ($this->codigoempresa != "")
{ 
   $this->nm_clear_val("codigoempresa");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resolucion_compra\"";
          if (isset($this->NM_ajax_info['select_html']['resolucion_compra']) && !empty($this->NM_ajax_info['select_html']['resolucion_compra']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resolucion_compra']);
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

                  if ($this->resolucion_compra == $sValue)
                  {
                      $this->_tmp_lookup_resolucion_compra = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resolucion_compra'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resolucion_compra']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resolucion_compra']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resolucion_compra']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resolucion_compra']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resolucion_compra']['labList'] = $aLabel;
          }
   }

          //----- piecoti
   function ajax_return_values_piecoti($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("piecoti", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->piecoti);
              $aLookup = array();
              $this->_tmp_lookup_piecoti = $this->piecoti;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('0') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("Llinea de negocio")));
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("Sede")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piecoti'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piecoti'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['piecoti']) && !empty($this->NM_ajax_info['select_html']['piecoti']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['piecoti']);
          }
          $this->NM_ajax_info['fldList']['piecoti'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['piecoti']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['piecoti']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['piecoti']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['piecoti']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['piecoti']['labList'] = $aLabel;
          }
   }

          //----- piepos
   function ajax_return_values_piepos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("piepos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->piepos);
              $aLookup = array();
              $this->_tmp_lookup_piepos = $this->piepos;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('0') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("Linea de negocio")));
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("Sede")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepos'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepos'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['piepos']) && !empty($this->NM_ajax_info['select_html']['piepos']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['piepos']);
          }
          $this->NM_ajax_info['fldList']['piepos'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['piepos']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['piepos']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['piepos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['piepos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['piepos']['labList'] = $aLabel;
          }
   }

          //----- piepdf
   function ajax_return_values_piepdf($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("piepdf", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->piepdf);
              $aLookup = array();
              $this->_tmp_lookup_piepdf = $this->piepdf;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('0') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("Linea de negocio")));
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("Sede")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepdf'][] = '0';
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_piepdf'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['piepdf']) && !empty($this->NM_ajax_info['select_html']['piepdf']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['piepdf']);
          }
          $this->NM_ajax_info['fldList']['piepdf'] = array(
                       'row'    => '',
               'type'    => 'radio',
               'switch'  => true,
               'valList' => array($sTmpValue),
               'colNum'  => 2,
               'optComp'  => $sOptComp,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['piepdf']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['piepdf']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['piepdf']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['piepdf']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['piepdf']['labList'] = $aLabel;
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

          //----- resp_autorizacion
   function ajax_return_values_resp_autorizacion($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_autorizacion", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_autorizacion);
              $aLookup = array();
              $this->_tmp_lookup_resp_autorizacion = $this->resp_autorizacion;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0] . " --> " . $rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[0] . " --> " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resp_autorizacion\"";
          if (isset($this->NM_ajax_info['select_html']['resp_autorizacion']) && !empty($this->NM_ajax_info['select_html']['resp_autorizacion']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resp_autorizacion']);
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

                  if ($this->resp_autorizacion == $sValue)
                  {
                      $this->_tmp_lookup_resp_autorizacion = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resp_autorizacion'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resp_autorizacion']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resp_autorizacion']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_autorizacion']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_autorizacion']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_autorizacion']['labList'] = $aLabel;
          }
   }

          //----- resp_autorizacion1
   function ajax_return_values_resp_autorizacion1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_autorizacion1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_autorizacion1);
              $aLookup = array();
              $this->_tmp_lookup_resp_autorizacion1 = $this->resp_autorizacion1;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0] . " --> " . $rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[0] . " --> " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resp_autorizacion1\"";
          if (isset($this->NM_ajax_info['select_html']['resp_autorizacion1']) && !empty($this->NM_ajax_info['select_html']['resp_autorizacion1']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resp_autorizacion1']);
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

                  if ($this->resp_autorizacion1 == $sValue)
                  {
                      $this->_tmp_lookup_resp_autorizacion1 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resp_autorizacion1'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resp_autorizacion1']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resp_autorizacion1']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_autorizacion1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_autorizacion1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_autorizacion1']['labList'] = $aLabel;
          }
   }

          //----- resp_dev
   function ajax_return_values_resp_dev($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_dev", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_dev);
              $aLookup = array();
              $this->_tmp_lookup_resp_dev = $this->resp_dev;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_dev), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_dev)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['resp_dev'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_resp_dev),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_dev']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_dev']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_dev']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_dev))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_dev))] : "";
          $this->NM_ajax_info['fldList']['resp_dev_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- resp_dev1
   function ajax_return_values_resp_dev1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_dev1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_dev1);
              $aLookup = array();
              $this->_tmp_lookup_resp_dev1 = $this->resp_dev1;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_dev1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_dev1), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_dev1)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_dev1'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['resp_dev1'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_resp_dev1),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_dev1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_dev1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_dev1']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_dev1))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_dev1))] : "";
          $this->NM_ajax_info['fldList']['resp_dev1_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- resp_cupos
   function ajax_return_values_resp_cupos($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_cupos", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_cupos);
              $aLookup = array();
              $this->_tmp_lookup_resp_cupos = $this->resp_cupos;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_cupos), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_cupos)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['resp_cupos'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_resp_cupos),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_cupos']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_cupos']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_cupos']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_cupos))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_cupos))] : "";
          $this->NM_ajax_info['fldList']['resp_cupos_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- resp_cupos1
   function ajax_return_values_resp_cupos1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_cupos1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_cupos1);
              $aLookup = array();
              $this->_tmp_lookup_resp_cupos1 = $this->resp_cupos1;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("resp_cupos1");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "select name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) from (SELECT name, (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1)  FROM sec_users where name >=1 ORDER BY name) nm_sel_esp  WHERE name = " . substr($this->Db->qstr($this->resp_cupos1), 1, -1) . "";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->resp_cupos1)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_cupos1'][] = $rs->fields[0];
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
          $this->NM_ajax_info['fldList']['resp_cupos1'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($unformatted_value_resp_cupos1),
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_cupos1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_cupos1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_cupos1']['labList'] = $aLabel;
          $val_output = isset($aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_cupos1))]) ? $aLookup[0][centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($unformatted_value_resp_cupos1))] : "";
          $this->NM_ajax_info['fldList']['resp_cupos1_autocomp'] = array(
               'type'    => 'text',
               'valList' => array($val_output),
              );
          }
   }

          //----- resp_inv1
   function ajax_return_values_resp_inv1($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_inv1", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_inv1);
              $aLookup = array();
              $this->_tmp_lookup_resp_inv1 = $this->resp_inv1;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0] . " - " . $rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resp_inv1\"";
          if (isset($this->NM_ajax_info['select_html']['resp_inv1']) && !empty($this->NM_ajax_info['select_html']['resp_inv1']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resp_inv1']);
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

                  if ($this->resp_inv1 == $sValue)
                  {
                      $this->_tmp_lookup_resp_inv1 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resp_inv1'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resp_inv1']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resp_inv1']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_inv1']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_inv1']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_inv1']['labList'] = $aLabel;
          }
   }

          //----- resp_inv2
   function ajax_return_values_resp_inv2($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("resp_inv2", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->resp_inv2);
              $aLookup = array();
              $this->_tmp_lookup_resp_inv2 = $this->resp_inv2;

 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array(); 
}
$aLookup[] = array(centros_de_costos_mob_pack_protect_string('') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string(' ')));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'][] = '';
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array(centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0])) => str_replace('<', '&lt;', centros_de_costos_mob_pack_protect_string(NM_charset_to_utf8($rs->fields[0] . " - " . $rs->fields[1]))));
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'][] = $rs->fields[0];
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
          $sSelComp = "name=\"resp_inv2\"";
          if (isset($this->NM_ajax_info['select_html']['resp_inv2']) && !empty($this->NM_ajax_info['select_html']['resp_inv2']))
          {
              $sSelComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['resp_inv2']);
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

                  if ($this->resp_inv2 == $sValue)
                  {
                      $this->_tmp_lookup_resp_inv2 = $sLabel;
                  }

                  $sOpt     = ($sValue !== $sLabel) ? $sValue : $sLabel;
                  $sLookup .= "<option value=\"" . $sOpt . "\">" . $sLabel . "</option>";
              }
          }
          $aLookup  = $sLookup;
          $this->NM_ajax_info['fldList']['resp_inv2'] = array(
                       'row'    => '',
               'type'    => 'select',
               'valList' => array($sTmpValue),
               'optList' => $aLookup,
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['resp_inv2']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['resp_inv2']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['resp_inv2']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['resp_inv2']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['resp_inv2']['labList'] = $aLabel;
          }
   }

          //----- cen
   function ajax_return_values_cen($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("cen", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->cen);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['cen'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- subcentro
   function ajax_return_values_subcentro($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("subcentro", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->subcentro);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['subcentro'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- nit_oculto
   function ajax_return_values_nit_oculto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("nit_oculto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->nit_oculto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['nit_oculto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- razon_oculto
   function ajax_return_values_razon_oculto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("razon_oculto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->razon_oculto);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['razon_oculto'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($this->form_encode_input($sTmpValue)),
              );
          }
   }

          //----- distribuir
   function ajax_return_values_distribuir($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("distribuir", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->distribuir);
              $aLookup = array();
              $this->_tmp_lookup_distribuir = $this->distribuir;

$aLookup[] = array(centros_de_costos_mob_pack_protect_string('1') => str_replace('<', '&lt;',centros_de_costos_mob_pack_protect_string("SI")));
$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_distribuir'][] = '1';
          $aLookupOrig = $aLookup;
          $sOptComp = "";
          if (isset($this->NM_ajax_info['select_html']['distribuir']) && !empty($this->NM_ajax_info['select_html']['distribuir']))
          {
              $sOptComp = str_replace('{SC_100PERC_CLASS_INPUT}', $this->classes_100perc_fields['input'], $this->NM_ajax_info['select_html']['distribuir']);
          }
          $this->NM_ajax_info['fldList']['distribuir'] = array(
                       'row'    => '',
               'type'    => 'checkbox',
               'switch'  => true,
               'valList' => explode(';', $sTmpValue),
               'colNum'  => 1,
               'optComp'  => $sOptComp,
               'optClass' => 'sc-ui-checkbox-distribuir',
              );
          $aLabel     = array();
          $aLabelTemp = array();
          foreach ($this->NM_ajax_info['fldList']['distribuir']['valList'] as $i => $v)
          {
              $this->NM_ajax_info['fldList']['distribuir']['valList'][$i] = centros_de_costos_mob_pack_protect_string($v);
          }
          foreach ($aLookupOrig as $aValData)
          {
              if (in_array(key($aValData), $this->NM_ajax_info['fldList']['distribuir']['valList']))
              {
                  $aLabelTemp[key($aValData)] = current($aValData);
              }
          }
          foreach ($this->NM_ajax_info['fldList']['distribuir']['valList'] as $iIndex => $sValue)
          {
              $aLabel[$iIndex] = (isset($aLabelTemp[$sValue])) ? $aLabelTemp[$sValue] : $sValue;
          }
          $this->NM_ajax_info['fldList']['distribuir']['labList'] = $aLabel;
          }
   }

          //----- vlr_max_inv
   function ajax_return_values_vlr_max_inv($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("vlr_max_inv", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->vlr_max_inv);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['vlr_max_inv'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- margen_inv
   function ajax_return_values_margen_inv($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("margen_inv", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->margen_inv);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['margen_inv'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
          }
   }

          //----- presu
   function ajax_return_values_presu($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("presu", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->presu);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['presu'] = array(
                       'row'    => '',
               'type'    => 'text',
               'valList' => array($sTmpValue),
              );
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['upload_dir'][$fieldName][] = $newName;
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
      $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_cod = $this->cod;
    $original_cod_autoriza = $this->cod_autoriza;
}
  
if($this->cod_autoriza  == ''){
	$this->nmgp_cmp_hidden["cod"] = "off"; $this->NM_ajax_info['fieldDisplay']['cod'] = 'off';

}else{
	$this->nmgp_cmp_hidden["cod"] = "on"; $this->NM_ajax_info['fieldDisplay']['cod'] = 'on';
}

?>
<script>
	$(document).ready(function(){
	$("#id_sc_field_cod_dane_dpto").prop("readonly",true);
	});
	
	$(document).ready(function(){
	$("#id_sc_field_cod_dane_mun").prop("readonly",true);
	});
	

	
	
</script>
<?php
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_cod != $this->cod || (isset($bFlagRead_cod) && $bFlagRead_cod)))
    {
        $this->ajax_return_values_cod(true);
    }
    if (($original_cod_autoriza != $this->cod_autoriza || (isset($bFlagRead_cod_autoriza) && $bFlagRead_cod_autoriza)))
    {
        $this->ajax_return_values_cod_autoriza(true);
    }
}
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off'; 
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
      $this->vlr_max_inv = str_replace($sc_parm1, $sc_parm2, $this->vlr_max_inv); 
      $this->margen_inv = str_replace($sc_parm1, $sc_parm2, $this->margen_inv); 
   } 
   function nm_poe_aspas_decimal() 
   { 
      $this->vlr_max_inv = "'" . $this->vlr_max_inv . "'";
      $this->margen_inv = "'" . $this->margen_inv . "'";
   } 
   function nm_tira_aspas_decimal() 
   { 
      $this->vlr_max_inv = str_replace("'", "", $this->vlr_max_inv); 
      $this->margen_inv = str_replace("'", "", $this->margen_inv); 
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
    if ("incluir" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_autoriza = $this->autoriza;
    $original_centrocostos = $this->centrocostos;
    $original_cod_autoriza = $this->cod_autoriza;
    $original_idmatriz = $this->idmatriz;
    $original_replegal = $this->replegal;
}
  $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro']='off';



if($this->autoriza  == 1){
	
	if(empty($this->replegal )){
		
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Si la casilla Requiere autorización para requisicion está seleccionada, Usted debe escoger la Persona Responsable";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_centros_de_costos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Si la casilla Requiere autorización para requisicion está seleccionada, Usted debe escoger la Persona Responsable";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
        centros_de_costos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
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

if($this->cod_autoriza  != ''){
	$cant_str=strlen($this->cod_autoriza );

	if($cant_str < 8){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Codigo de autorización, minimo de 8 carateres";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_centros_de_costos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Codigo de autorización, minimo de 8 carateres";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
        centros_de_costos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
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

if($this->centrocostos ==''){
	 
      $nm_select = "Select codigoempresa,centrocostos from centrocostos where idmatriz=$this->idmatriz  order 
by codigoempresa DESC LIMIT 1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds3 = array();
     if ($this->idmatriz != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds3[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds3 = false;
          $this->ds3_erro = $this->Db->ErrorMsg();
      } 
     } 
;


	$consecutivo=($this->ds3[0][0]);
	$centro=($this->ds3[0][1]);

	$resultado = preg_replace("[^0-9]", "", $centro); 

	$conse=$resultado+$consecutivo+1;

	 
      $nm_select = "Select prefijo from empresa where codigoempresa=$this->idmatriz "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
     if ($this->idmatriz != "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                      $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
     } 
;

	$pre=($this->ds4[0][0]);		  

	$ref="$pre$conse";
	$refsinespacio=str_replace(" ", "", "$ref");	

	$this->centrocostos =$refsinespacio;
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_autoriza != $this->autoriza || (isset($bFlagRead_autoriza) && $bFlagRead_autoriza)))
    {
        $this->ajax_return_values_autoriza(true);
    }
    if (($original_centrocostos != $this->centrocostos || (isset($bFlagRead_centrocostos) && $bFlagRead_centrocostos)))
    {
        $this->ajax_return_values_centrocostos(true);
    }
    if (($original_cod_autoriza != $this->cod_autoriza || (isset($bFlagRead_cod_autoriza) && $bFlagRead_cod_autoriza)))
    {
        $this->ajax_return_values_cod_autoriza(true);
    }
    if (($original_idmatriz != $this->idmatriz || (isset($bFlagRead_idmatriz) && $bFlagRead_idmatriz)))
    {
        $this->ajax_return_values_idmatriz(true);
    }
    if (($original_replegal != $this->replegal || (isset($bFlagRead_replegal) && $bFlagRead_replegal)))
    {
        $this->ajax_return_values_replegal(true);
    }
}
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off'; 
    }
    if ("alterar" == $this->nmgp_opcao) {
      $this->sc_evento = $this->nmgp_opcao;
      $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_autoriza = $this->autoriza;
    $original_cod_autoriza = $this->cod_autoriza;
    $original_codigoempresa = $this->codigoempresa;
    $original_es_bodega = $this->es_bodega;
    $original_replegal = $this->replegal;
}
  $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro']='off';

if($this->autoriza  == 1){
	
	if(empty($this->replegal )){
		
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Si la casilla Requiere autorización para requisicion está seleccionada, Usted debe escoger la Persona Responsable";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_centros_de_costos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Si la casilla Requiere autorización para requisicion está seleccionada, Usted debe escoger la Persona Responsable";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
        centros_de_costos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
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


if($this->cod_autoriza  != ''){
	$cant_str=strlen($this->cod_autoriza );
	
	if($cant_str < 8){
		
 if (!isset($this->Campos_Mens_erro)){$this->Campos_Mens_erro = "";}
 if (!empty($this->Campos_Mens_erro)){$this->Campos_Mens_erro .= "<br>";}$this->Campos_Mens_erro .= "Codigo de autorización, minimo de 8 carateres";
 if ('submit_form' == $this->NM_ajax_opcao || 'event_' == substr($this->NM_ajax_opcao, 0, 6))
 {
  $sErrorIndex = ('submit_form' == $this->NM_ajax_opcao) ? 'geral_centros_de_costos_mob' : substr(substr($this->NM_ajax_opcao, 0, strrpos($this->NM_ajax_opcao, '_')), 6);
  $this->NM_ajax_info['errList'][$sErrorIndex][] = "Codigo de autorización, minimo de 8 carateres";
 }
;
		if (isset($this->Campos_Mens_erro) && !empty($this->Campos_Mens_erro))
{
    if ($this->NM_ajax_flag)
    {
        $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
        centros_de_costos_mob_pack_ajax_response();
        exit;
    }
    $Sc_Lixo = ob_get_clean();
    $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro);
    $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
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


 
      $nm_select = "SELECT es_bodega FROM centrocostos WHERE codigoempresa = $this->codigoempresa "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->maneja_inventario = array();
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
                      $this->maneja_inventario[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->maneja_inventario = false;
          $this->maneja_inventario_erro = $this->Db->ErrorMsg();
      } 
     } 
;

if($this->maneja_inventario[0][0] != $this->es_bodega ){
	
	if($this->es_bodega  == 2){

		
     $nm_select ="UPDATE empresa_subcentrocosto SET mov_inv = 1 WHERE id_sede = $this->codigoempresa "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                centros_de_costos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}

	if($this->es_bodega  == 1){

		
     $nm_select ="UPDATE empresa_subcentrocosto SET mov_inv = 0 WHERE id_sede = $this->codigoempresa "; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             $this->NM_rollback_db(); 
             if ($this->NM_ajax_flag)
             {
                centros_de_costos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
	}

}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_autoriza != $this->autoriza || (isset($bFlagRead_autoriza) && $bFlagRead_autoriza)))
    {
        $this->ajax_return_values_autoriza(true);
    }
    if (($original_cod_autoriza != $this->cod_autoriza || (isset($bFlagRead_cod_autoriza) && $bFlagRead_cod_autoriza)))
    {
        $this->ajax_return_values_cod_autoriza(true);
    }
    if (($original_codigoempresa != $this->codigoempresa || (isset($bFlagRead_codigoempresa) && $bFlagRead_codigoempresa)))
    {
        $this->ajax_return_values_codigoempresa(true);
    }
    if (($original_es_bodega != $this->es_bodega || (isset($bFlagRead_es_bodega) && $bFlagRead_es_bodega)))
    {
        $this->ajax_return_values_es_bodega(true);
    }
    if (($original_replegal != $this->replegal || (isset($bFlagRead_replegal) && $bFlagRead_replegal)))
    {
        $this->ajax_return_values_replegal(true);
    }
}
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off'; 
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
      $NM_val_form['centrocostos'] = $this->centrocostos;
      $NM_val_form['idmatriz'] = $this->idmatriz;
      $NM_val_form['razonsocial'] = $this->razonsocial;
      $NM_val_form['es_bodega'] = $this->es_bodega;
      $NM_val_form['reporte'] = $this->reporte;
      $NM_val_form['auto_turno'] = $this->auto_turno;
      $NM_val_form['dscto_gen'] = $this->dscto_gen;
      $NM_val_form['valor_consignacion'] = $this->valor_consignacion;
      $NM_val_form['departamento'] = $this->departamento;
      $NM_val_form['cod_dane_dpto'] = $this->cod_dane_dpto;
      $NM_val_form['municipio'] = $this->municipio;
      $NM_val_form['cod_dane_mun'] = $this->cod_dane_mun;
      $NM_val_form['direccion'] = $this->direccion;
      $NM_val_form['telempresa'] = $this->telempresa;
      $NM_val_form['ext'] = $this->ext;
      $NM_val_form['movil'] = $this->movil;
      $NM_val_form['replegal'] = $this->replegal;
      $NM_val_form['num_personas'] = $this->num_personas;
      $NM_val_form['cod_autoriza'] = $this->cod_autoriza;
      $NM_val_form['zona_id'] = $this->zona_id;
      $NM_val_form['cod'] = $this->cod;
      $NM_val_form['autoriza'] = $this->autoriza;
      $NM_val_form['permiso_crear_req'] = $this->permiso_crear_req;
      $NM_val_form['autoica'] = $this->autoica;
      $NM_val_form['correo'] = $this->correo;
      $NM_val_form['pagina'] = $this->pagina;
      $NM_val_form['whatsapp'] = $this->whatsapp;
      $NM_val_form['crea_req'] = $this->crea_req;
      $NM_val_form['personal_compras'] = $this->personal_compras;
      $NM_val_form['aprobador_rq'] = $this->aprobador_rq;
      $NM_val_form['autoriza_req'] = $this->autoriza_req;
      $NM_val_form['bodega_inv'] = $this->bodega_inv;
      $NM_val_form['bodega_con'] = $this->bodega_con;
      $NM_val_form['resolucion_compra'] = $this->resolucion_compra;
      $NM_val_form['piecoti'] = $this->piecoti;
      $NM_val_form['piepos'] = $this->piepos;
      $NM_val_form['piepdf'] = $this->piepdf;
      $NM_val_form['pie_cotizacion'] = $this->pie_cotizacion;
      $NM_val_form['pie_facturapos'] = $this->pie_facturapos;
      $NM_val_form['pie_facturapdf'] = $this->pie_facturapdf;
      $NM_val_form['resp_autorizacion'] = $this->resp_autorizacion;
      $NM_val_form['resp_autorizacion1'] = $this->resp_autorizacion1;
      $NM_val_form['resp_dev'] = $this->resp_dev;
      $NM_val_form['resp_dev1'] = $this->resp_dev1;
      $NM_val_form['resp_cupos'] = $this->resp_cupos;
      $NM_val_form['resp_cupos1'] = $this->resp_cupos1;
      $NM_val_form['resp_inv1'] = $this->resp_inv1;
      $NM_val_form['resp_inv2'] = $this->resp_inv2;
      $NM_val_form['cen'] = $this->cen;
      $NM_val_form['subcentro'] = $this->subcentro;
      $NM_val_form['nit_oculto'] = $this->nit_oculto;
      $NM_val_form['razon_oculto'] = $this->razon_oculto;
      $NM_val_form['distribuir'] = $this->distribuir;
      $NM_val_form['vlr_max_inv'] = $this->vlr_max_inv;
      $NM_val_form['margen_inv'] = $this->margen_inv;
      $NM_val_form['presu'] = $this->presu;
      $NM_val_form['codigoempresa'] = $this->codigoempresa;
      $NM_val_form['logo_op'] = $this->logo_op;
      $NM_val_form['ip_permitids'] = $this->ip_permitids;
      if ($this->codigoempresa === "" || is_null($this->codigoempresa))  
      { 
          $this->codigoempresa = 0;
      } 
      if ($this->ext === "" || is_null($this->ext))  
      { 
          $this->ext = 0;
          $this->sc_force_zero[] = 'ext';
      } 
      if ($this->idmatriz === "" || is_null($this->idmatriz))  
      { 
          $this->idmatriz = 0;
          $this->sc_force_zero[] = 'idmatriz';
      } 
      if ($this->bodega_inv === "" || is_null($this->bodega_inv))  
      { 
          $this->bodega_inv = 0;
          $this->sc_force_zero[] = 'bodega_inv';
      } 
      if ($this->bodega_con === "" || is_null($this->bodega_con))  
      { 
          $this->bodega_con = 0;
          $this->sc_force_zero[] = 'bodega_con';
      } 
      if ($this->num_personas === "" || is_null($this->num_personas))  
      { 
          $this->num_personas = 0;
          $this->sc_force_zero[] = 'num_personas';
      } 
      if ($this->vlr_max_inv === "" || is_null($this->vlr_max_inv))  
      { 
          $this->vlr_max_inv = 0;
          $this->sc_force_zero[] = 'vlr_max_inv';
      } 
      if ($this->margen_inv === "" || is_null($this->margen_inv))  
      { 
          $this->margen_inv = 0;
          $this->sc_force_zero[] = 'margen_inv';
      } 
      if ($this->distribuir === "" || is_null($this->distribuir))  
      { 
          $this->distribuir = 0;
          $this->sc_force_zero[] = 'distribuir';
      } 
      if ($this->es_bodega === "" || is_null($this->es_bodega))  
      { 
          $this->es_bodega = 0;
          $this->sc_force_zero[] = 'es_bodega';
      } 
      if ($this->piepdf === "" || is_null($this->piepdf))  
      { 
          $this->piepdf = 0;
          $this->sc_force_zero[] = 'piepdf';
      } 
      if ($this->piepos === "" || is_null($this->piepos))  
      { 
          $this->piepos = 0;
          $this->sc_force_zero[] = 'piepos';
      } 
      if ($this->piecoti === "" || is_null($this->piecoti))  
      { 
          $this->piecoti = 0;
          $this->sc_force_zero[] = 'piecoti';
      } 
      if ($this->resp_dev === "" || is_null($this->resp_dev))  
      { 
          $this->resp_dev = 0;
          $this->sc_force_zero[] = 'resp_dev';
      } 
      if ($this->resp_dev1 === "" || is_null($this->resp_dev1))  
      { 
          $this->resp_dev1 = 0;
          $this->sc_force_zero[] = 'resp_dev1';
      } 
      if ($this->resp_cupos === "" || is_null($this->resp_cupos))  
      { 
          $this->resp_cupos = 0;
          $this->sc_force_zero[] = 'resp_cupos';
      } 
      if ($this->resp_cupos1 === "" || is_null($this->resp_cupos1))  
      { 
          $this->resp_cupos1 = 0;
          $this->sc_force_zero[] = 'resp_cupos1';
      } 
      if ($this->reporte === "" || is_null($this->reporte))  
      { 
          $this->reporte = 0;
          $this->sc_force_zero[] = 'reporte';
      } 
      if ($this->resolucion_compra === "" || is_null($this->resolucion_compra))  
      { 
          $this->resolucion_compra = 0;
          $this->sc_force_zero[] = 'resolucion_compra';
      } 
      if ($this->auto_turno === "" || is_null($this->auto_turno))  
      { 
          $this->auto_turno = 0;
          $this->sc_force_zero[] = 'auto_turno';
      } 
      if ($this->dscto_gen === "" || is_null($this->dscto_gen))  
      { 
          $this->dscto_gen = 0;
          $this->sc_force_zero[] = 'dscto_gen';
      } 
      if ($this->valor_consignacion === "" || is_null($this->valor_consignacion))  
      { 
          $this->valor_consignacion = 0;
          $this->sc_force_zero[] = 'valor_consignacion';
      } 
      if ($this->autoriza === "" || is_null($this->autoriza))  
      { 
          $this->autoriza = 0;
          $this->sc_force_zero[] = 'autoriza';
      } 
      if ($this->permiso_crear_req === "" || is_null($this->permiso_crear_req))  
      { 
          $this->permiso_crear_req = 0;
          $this->sc_force_zero[] = 'permiso_crear_req';
      } 
      if ($this->zona_id === "" || is_null($this->zona_id))  
      { 
          $this->zona_id = 0;
          $this->sc_force_zero[] = 'zona_id';
      } 
      if ($this->autoica === "" || is_null($this->autoica))  
      { 
          $this->autoica = 0;
          $this->sc_force_zero[] = 'autoica';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['decimal_db'] == ",") 
      {
          $this->nm_troca_decimal(".", ",");
      }
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->centrocostos_before_qstr = $this->centrocostos;
          $this->centrocostos = substr($this->Db->qstr($this->centrocostos), 1, -1); 
          if ($this->centrocostos == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->centrocostos = "null"; 
              $NM_val_null[] = "centrocostos";
          } 
          $this->razonsocial_before_qstr = $this->razonsocial;
          $this->razonsocial = substr($this->Db->qstr($this->razonsocial), 1, -1); 
          if ($this->razonsocial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->razonsocial = "null"; 
              $NM_val_null[] = "razonsocial";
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
          $this->pagina_before_qstr = $this->pagina;
          $this->pagina = substr($this->Db->qstr($this->pagina), 1, -1); 
          if ($this->pagina == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->pagina = "null"; 
              $NM_val_null[] = "pagina";
          } 
          $this->movil_before_qstr = $this->movil;
          $this->movil = substr($this->Db->qstr($this->movil), 1, -1); 
          if ($this->movil == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->movil = "null"; 
              $NM_val_null[] = "movil";
          } 
          $this->cod_dane_dpto_before_qstr = $this->cod_dane_dpto;
          $this->cod_dane_dpto = substr($this->Db->qstr($this->cod_dane_dpto), 1, -1); 
          if ($this->cod_dane_dpto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cod_dane_dpto = "null"; 
              $NM_val_null[] = "cod_dane_dpto";
          } 
          $this->cod_dane_mun_before_qstr = $this->cod_dane_mun;
          $this->cod_dane_mun = substr($this->Db->qstr($this->cod_dane_mun), 1, -1); 
          if ($this->cod_dane_mun == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cod_dane_mun = "null"; 
              $NM_val_null[] = "cod_dane_mun";
          } 
          $this->nit_oculto_before_qstr = $this->nit_oculto;
          $this->nit_oculto = substr($this->Db->qstr($this->nit_oculto), 1, -1); 
          if ($this->nit_oculto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->nit_oculto = "null"; 
              $NM_val_null[] = "nit_oculto";
          } 
          $this->razon_oculto_before_qstr = $this->razon_oculto;
          $this->razon_oculto = substr($this->Db->qstr($this->razon_oculto), 1, -1); 
          if ($this->razon_oculto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->razon_oculto = "null"; 
              $NM_val_null[] = "razon_oculto";
          } 
          $this->cod_autoriza_before_qstr = $this->cod_autoriza;
          $this->cod_autoriza = substr($this->Db->qstr($this->cod_autoriza), 1, -1); 
          if ($this->cod_autoriza == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cod_autoriza = "null"; 
              $NM_val_null[] = "cod_autoriza";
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
          $this->resp_autorizacion_before_qstr = $this->resp_autorizacion;
          $this->resp_autorizacion = substr($this->Db->qstr($this->resp_autorizacion), 1, -1); 
          if ($this->resp_autorizacion == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resp_autorizacion = "null"; 
              $NM_val_null[] = "resp_autorizacion";
          } 
          $this->resp_autorizacion1_before_qstr = $this->resp_autorizacion1;
          $this->resp_autorizacion1 = substr($this->Db->qstr($this->resp_autorizacion1), 1, -1); 
          if ($this->resp_autorizacion1 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resp_autorizacion1 = "null"; 
              $NM_val_null[] = "resp_autorizacion1";
          } 
          $this->logo_op_before_qstr = $this->logo_op;
          $this->logo_op = substr($this->Db->qstr($this->logo_op), 1, -1); 
          if ($this->logo_op == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->logo_op = "null"; 
              $NM_val_null[] = "logo_op";
          } 
          $this->whatsapp_before_qstr = $this->whatsapp;
          $this->whatsapp = substr($this->Db->qstr($this->whatsapp), 1, -1); 
          if ($this->whatsapp == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->whatsapp = "null"; 
              $NM_val_null[] = "whatsapp";
          } 
          $this->crea_req_before_qstr = $this->crea_req;
          $this->crea_req = substr($this->Db->qstr($this->crea_req), 1, -1); 
          if ($this->crea_req == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->crea_req = "null"; 
              $NM_val_null[] = "crea_req";
          } 
          $this->personal_compras_before_qstr = $this->personal_compras;
          $this->personal_compras = substr($this->Db->qstr($this->personal_compras), 1, -1); 
          if ($this->personal_compras == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->personal_compras = "null"; 
              $NM_val_null[] = "personal_compras";
          } 
          $this->autoriza_req_before_qstr = $this->autoriza_req;
          $this->autoriza_req = substr($this->Db->qstr($this->autoriza_req), 1, -1); 
          if ($this->autoriza_req == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->autoriza_req = "null"; 
              $NM_val_null[] = "autoriza_req";
          } 
          $this->aprobador_rq_before_qstr = $this->aprobador_rq;
          $this->aprobador_rq = substr($this->Db->qstr($this->aprobador_rq), 1, -1); 
          if ($this->aprobador_rq == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->aprobador_rq = "null"; 
              $NM_val_null[] = "aprobador_rq";
          } 
          $this->resp_inv1_before_qstr = $this->resp_inv1;
          $this->resp_inv1 = substr($this->Db->qstr($this->resp_inv1), 1, -1); 
          if ($this->resp_inv1 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resp_inv1 = "null"; 
              $NM_val_null[] = "resp_inv1";
          } 
          $this->resp_inv2_before_qstr = $this->resp_inv2;
          $this->resp_inv2 = substr($this->Db->qstr($this->resp_inv2), 1, -1); 
          if ($this->resp_inv2 == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->resp_inv2 = "null"; 
              $NM_val_null[] = "resp_inv2";
          } 
          $this->cen_before_qstr = $this->cen;
          $this->cen = substr($this->Db->qstr($this->cen), 1, -1); 
          if ($this->cen == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->cen = "null"; 
              $NM_val_null[] = "cen";
          } 
          $this->ip_permitids_before_qstr = $this->ip_permitids;
          $this->ip_permitids = substr($this->Db->qstr($this->ip_permitids), 1, -1); 
          if ($this->ip_permitids == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->ip_permitids = "null"; 
              $NM_val_null[] = "ip_permitids";
          } 
          $this->presu_before_qstr = $this->presu;
          $this->presu = substr($this->Db->qstr($this->presu), 1, -1); 
          if ($this->presu == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->presu = "null"; 
              $NM_val_null[] = "presu";
          } 
          $this->subcentro_before_qstr = $this->subcentro;
          $this->subcentro = substr($this->Db->qstr($this->subcentro), 1, -1); 
          if ($this->subcentro == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->subcentro = "null"; 
              $NM_val_null[] = "subcentro";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['decimal_db'] == ",") 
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
                 centros_de_costos_mob_pack_ajax_response();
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
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "centrocostos = '$this->centrocostos', razonsocial = '$this->razonsocial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', ext = $this->ext, correo = '$this->correo', pagina = '$this->pagina', idmatriz = $this->idmatriz, bodega_inv = $this->bodega_inv, bodega_con = $this->bodega_con, movil = '$this->movil', cod_dane_dpto = '$this->cod_dane_dpto', cod_dane_mun = '$this->cod_dane_mun', num_personas = $this->num_personas, vlr_max_inv = $this->vlr_max_inv, margen_inv = $this->margen_inv, distribuir = $this->distribuir, es_bodega = $this->es_bodega, nit_oculto = '$this->nit_oculto', razon_oculto = '$this->razon_oculto', cod_autoriza = '$this->cod_autoriza', pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', piepdf = $this->piepdf, piepos = $this->piepos, piecoti = $this->piecoti, resp_autorizacion = '$this->resp_autorizacion', resp_autorizacion1 = '$this->resp_autorizacion1', resp_dev = $this->resp_dev, resp_dev1 = $this->resp_dev1, resp_cupos = $this->resp_cupos, resp_cupos1 = $this->resp_cupos1, reporte = $this->reporte, resolucion_compra = $this->resolucion_compra, whatsapp = '$this->whatsapp', auto_turno = $this->auto_turno, dscto_gen = $this->dscto_gen, valor_consignacion = $this->valor_consignacion, crea_req = '$this->crea_req', personal_compras = '$this->personal_compras', autoriza_req = '$this->autoriza_req', autoriza = $this->autoriza, permiso_crear_req = $this->permiso_crear_req, aprobador_rq = '$this->aprobador_rq', zona_id = $this->zona_id, AUTOICA = $this->autoica, resp_inv1 = '$this->resp_inv1', resp_inv2 = '$this->resp_inv2'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "centrocostos = '$this->centrocostos', razonsocial = '$this->razonsocial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', ext = $this->ext, correo = '$this->correo', pagina = '$this->pagina', idmatriz = $this->idmatriz, bodega_inv = $this->bodega_inv, bodega_con = $this->bodega_con, movil = '$this->movil', cod_dane_dpto = '$this->cod_dane_dpto', cod_dane_mun = '$this->cod_dane_mun', num_personas = $this->num_personas, vlr_max_inv = $this->vlr_max_inv, margen_inv = $this->margen_inv, distribuir = $this->distribuir, es_bodega = $this->es_bodega, nit_oculto = '$this->nit_oculto', razon_oculto = '$this->razon_oculto', cod_autoriza = '$this->cod_autoriza', pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', piepdf = $this->piepdf, piepos = $this->piepos, piecoti = $this->piecoti, resp_autorizacion = '$this->resp_autorizacion', resp_autorizacion1 = '$this->resp_autorizacion1', resp_dev = $this->resp_dev, resp_dev1 = $this->resp_dev1, resp_cupos = $this->resp_cupos, resp_cupos1 = $this->resp_cupos1, reporte = $this->reporte, resolucion_compra = $this->resolucion_compra, whatsapp = '$this->whatsapp', auto_turno = $this->auto_turno, dscto_gen = $this->dscto_gen, valor_consignacion = $this->valor_consignacion, crea_req = '$this->crea_req', personal_compras = '$this->personal_compras', autoriza_req = '$this->autoriza_req', autoriza = $this->autoriza, permiso_crear_req = $this->permiso_crear_req, aprobador_rq = '$this->aprobador_rq', zona_id = $this->zona_id, AUTOICA = $this->autoica, resp_inv1 = '$this->resp_inv1', resp_inv2 = '$this->resp_inv2'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "centrocostos = '$this->centrocostos', razonsocial = '$this->razonsocial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', ext = $this->ext, correo = '$this->correo', pagina = '$this->pagina', idmatriz = $this->idmatriz, bodega_inv = $this->bodega_inv, bodega_con = $this->bodega_con, movil = '$this->movil', cod_dane_dpto = '$this->cod_dane_dpto', cod_dane_mun = '$this->cod_dane_mun', num_personas = $this->num_personas, vlr_max_inv = $this->vlr_max_inv, margen_inv = $this->margen_inv, distribuir = $this->distribuir, es_bodega = $this->es_bodega, nit_oculto = '$this->nit_oculto', razon_oculto = '$this->razon_oculto', cod_autoriza = '$this->cod_autoriza', pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', piepdf = $this->piepdf, piepos = $this->piepos, piecoti = $this->piecoti, resp_autorizacion = '$this->resp_autorizacion', resp_autorizacion1 = '$this->resp_autorizacion1', resp_dev = $this->resp_dev, resp_dev1 = $this->resp_dev1, resp_cupos = $this->resp_cupos, resp_cupos1 = $this->resp_cupos1, reporte = $this->reporte, resolucion_compra = $this->resolucion_compra, whatsapp = '$this->whatsapp', auto_turno = $this->auto_turno, dscto_gen = $this->dscto_gen, valor_consignacion = $this->valor_consignacion, crea_req = '$this->crea_req', personal_compras = '$this->personal_compras', autoriza_req = '$this->autoriza_req', autoriza = $this->autoriza, permiso_crear_req = $this->permiso_crear_req, aprobador_rq = '$this->aprobador_rq', zona_id = $this->zona_id, AUTOICA = $this->autoica, resp_inv1 = '$this->resp_inv1', resp_inv2 = '$this->resp_inv2'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "centrocostos = '$this->centrocostos', razonsocial = '$this->razonsocial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', ext = $this->ext, correo = '$this->correo', pagina = '$this->pagina', idmatriz = $this->idmatriz, bodega_inv = $this->bodega_inv, bodega_con = $this->bodega_con, movil = '$this->movil', cod_dane_dpto = '$this->cod_dane_dpto', cod_dane_mun = '$this->cod_dane_mun', num_personas = $this->num_personas, vlr_max_inv = $this->vlr_max_inv, margen_inv = $this->margen_inv, distribuir = $this->distribuir, es_bodega = $this->es_bodega, nit_oculto = '$this->nit_oculto', razon_oculto = '$this->razon_oculto', cod_autoriza = '$this->cod_autoriza', pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', piepdf = $this->piepdf, piepos = $this->piepos, piecoti = $this->piecoti, resp_autorizacion = '$this->resp_autorizacion', resp_autorizacion1 = '$this->resp_autorizacion1', resp_dev = $this->resp_dev, resp_dev1 = $this->resp_dev1, resp_cupos = $this->resp_cupos, resp_cupos1 = $this->resp_cupos1, reporte = $this->reporte, resolucion_compra = $this->resolucion_compra, whatsapp = '$this->whatsapp', auto_turno = $this->auto_turno, dscto_gen = $this->dscto_gen, valor_consignacion = $this->valor_consignacion, crea_req = '$this->crea_req', personal_compras = '$this->personal_compras', autoriza_req = '$this->autoriza_req', autoriza = $this->autoriza, permiso_crear_req = $this->permiso_crear_req, aprobador_rq = '$this->aprobador_rq', zona_id = $this->zona_id, AUTOICA = $this->autoica, resp_inv1 = '$this->resp_inv1', resp_inv2 = '$this->resp_inv2'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "centrocostos = '$this->centrocostos', razonsocial = '$this->razonsocial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', ext = $this->ext, correo = '$this->correo', pagina = '$this->pagina', idmatriz = $this->idmatriz, bodega_inv = $this->bodega_inv, bodega_con = $this->bodega_con, movil = '$this->movil', cod_dane_dpto = '$this->cod_dane_dpto', cod_dane_mun = '$this->cod_dane_mun', num_personas = $this->num_personas, vlr_max_inv = $this->vlr_max_inv, margen_inv = $this->margen_inv, distribuir = $this->distribuir, es_bodega = $this->es_bodega, nit_oculto = '$this->nit_oculto', razon_oculto = '$this->razon_oculto', cod_autoriza = '$this->cod_autoriza', pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', piepdf = $this->piepdf, piepos = $this->piepos, piecoti = $this->piecoti, resp_autorizacion = '$this->resp_autorizacion', resp_autorizacion1 = '$this->resp_autorizacion1', resp_dev = $this->resp_dev, resp_dev1 = $this->resp_dev1, resp_cupos = $this->resp_cupos, resp_cupos1 = $this->resp_cupos1, reporte = $this->reporte, resolucion_compra = $this->resolucion_compra, whatsapp = '$this->whatsapp', auto_turno = $this->auto_turno, dscto_gen = $this->dscto_gen, valor_consignacion = $this->valor_consignacion, crea_req = '$this->crea_req', personal_compras = '$this->personal_compras', autoriza_req = '$this->autoriza_req', autoriza = $this->autoriza, permiso_crear_req = $this->permiso_crear_req, aprobador_rq = '$this->aprobador_rq', zona_id = $this->zona_id, AUTOICA = $this->autoica, resp_inv1 = '$this->resp_inv1', resp_inv2 = '$this->resp_inv2'"; 
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "centrocostos = '$this->centrocostos', razonsocial = '$this->razonsocial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', ext = $this->ext, correo = '$this->correo', pagina = '$this->pagina', idmatriz = $this->idmatriz, bodega_inv = $this->bodega_inv, bodega_con = $this->bodega_con, movil = '$this->movil', cod_dane_dpto = '$this->cod_dane_dpto', cod_dane_mun = '$this->cod_dane_mun', num_personas = $this->num_personas, vlr_max_inv = $this->vlr_max_inv, margen_inv = $this->margen_inv, distribuir = $this->distribuir, es_bodega = $this->es_bodega, nit_oculto = '$this->nit_oculto', razon_oculto = '$this->razon_oculto', cod_autoriza = '$this->cod_autoriza', pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', piepdf = $this->piepdf, piepos = $this->piepos, piecoti = $this->piecoti, resp_autorizacion = '$this->resp_autorizacion', resp_autorizacion1 = '$this->resp_autorizacion1', resp_dev = $this->resp_dev, resp_dev1 = $this->resp_dev1, resp_cupos = $this->resp_cupos, resp_cupos1 = $this->resp_cupos1, reporte = $this->reporte, resolucion_compra = $this->resolucion_compra, whatsapp = '$this->whatsapp', auto_turno = $this->auto_turno, dscto_gen = $this->dscto_gen, valor_consignacion = $this->valor_consignacion, crea_req = '$this->crea_req', personal_compras = '$this->personal_compras', autoriza_req = '$this->autoriza_req', autoriza = $this->autoriza, permiso_crear_req = $this->permiso_crear_req, aprobador_rq = '$this->aprobador_rq', zona_id = $this->zona_id, AUTOICA = $this->autoica, resp_inv1 = '$this->resp_inv1', resp_inv2 = '$this->resp_inv2'"; 
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
                  $SC_fields_update[] = "centrocostos = '$this->centrocostos', razonsocial = '$this->razonsocial', replegal = '$this->replegal', direccion = '$this->direccion', municipio = '$this->municipio', departamento = '$this->departamento', telempresa = '$this->telempresa', ext = $this->ext, correo = '$this->correo', pagina = '$this->pagina', idmatriz = $this->idmatriz, bodega_inv = $this->bodega_inv, bodega_con = $this->bodega_con, movil = '$this->movil', cod_dane_dpto = '$this->cod_dane_dpto', cod_dane_mun = '$this->cod_dane_mun', num_personas = $this->num_personas, vlr_max_inv = $this->vlr_max_inv, margen_inv = $this->margen_inv, distribuir = $this->distribuir, es_bodega = $this->es_bodega, nit_oculto = '$this->nit_oculto', razon_oculto = '$this->razon_oculto', cod_autoriza = '$this->cod_autoriza', pie_facturapdf = '$this->pie_facturapdf', pie_facturapos = '$this->pie_facturapos', pie_cotizacion = '$this->pie_cotizacion', piepdf = $this->piepdf, piepos = $this->piepos, piecoti = $this->piecoti, resp_autorizacion = '$this->resp_autorizacion', resp_autorizacion1 = '$this->resp_autorizacion1', resp_dev = $this->resp_dev, resp_dev1 = $this->resp_dev1, resp_cupos = $this->resp_cupos, resp_cupos1 = $this->resp_cupos1, reporte = $this->reporte, resolucion_compra = $this->resolucion_compra, whatsapp = '$this->whatsapp', auto_turno = $this->auto_turno, dscto_gen = $this->dscto_gen, valor_consignacion = $this->valor_consignacion, crea_req = '$this->crea_req', personal_compras = '$this->personal_compras', autoriza_req = '$this->autoriza_req', autoriza = $this->autoriza, permiso_crear_req = $this->permiso_crear_req, aprobador_rq = '$this->aprobador_rq', zona_id = $this->zona_id, AUTOICA = $this->autoica, resp_inv1 = '$this->resp_inv1', resp_inv2 = '$this->resp_inv2'"; 
              } 
              if (isset($NM_val_form['logo_op']) && $NM_val_form['logo_op'] != $this->nmgp_dados_select['logo_op']) 
              { 
                  $SC_fields_update[] = "logo_op = '$this->logo_op'"; 
              } 
              $aDoNotUpdate = array();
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
                                  centros_de_costos_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->centrocostos = $this->centrocostos_before_qstr;
              $this->razonsocial = $this->razonsocial_before_qstr;
              $this->replegal = $this->replegal_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->municipio = $this->municipio_before_qstr;
              $this->departamento = $this->departamento_before_qstr;
              $this->telempresa = $this->telempresa_before_qstr;
              $this->correo = $this->correo_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->movil = $this->movil_before_qstr;
              $this->cod_dane_dpto = $this->cod_dane_dpto_before_qstr;
              $this->cod_dane_mun = $this->cod_dane_mun_before_qstr;
              $this->nit_oculto = $this->nit_oculto_before_qstr;
              $this->razon_oculto = $this->razon_oculto_before_qstr;
              $this->cod_autoriza = $this->cod_autoriza_before_qstr;
              $this->pie_facturapdf = $this->pie_facturapdf_before_qstr;
              $this->pie_facturapos = $this->pie_facturapos_before_qstr;
              $this->pie_cotizacion = $this->pie_cotizacion_before_qstr;
              $this->resp_autorizacion = $this->resp_autorizacion_before_qstr;
              $this->resp_autorizacion1 = $this->resp_autorizacion1_before_qstr;
              $this->logo_op = $this->logo_op_before_qstr;
              $this->whatsapp = $this->whatsapp_before_qstr;
              $this->crea_req = $this->crea_req_before_qstr;
              $this->personal_compras = $this->personal_compras_before_qstr;
              $this->autoriza_req = $this->autoriza_req_before_qstr;
              $this->aprobador_rq = $this->aprobador_rq_before_qstr;
              $this->resp_inv1 = $this->resp_inv1_before_qstr;
              $this->resp_inv2 = $this->resp_inv2_before_qstr;
              $this->cen = $this->cen_before_qstr;
              $this->ip_permitids = $this->ip_permitids_before_qstr;
              $this->presu = $this->presu_before_qstr;
              $this->subcentro = $this->subcentro_before_qstr;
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

              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
              }


              if     (isset($NM_val_form) && isset($NM_val_form['codigoempresa'])) { $this->codigoempresa = $NM_val_form['codigoempresa']; }
              elseif (isset($this->codigoempresa)) { $this->nm_limpa_alfa($this->codigoempresa); }
              if     (isset($NM_val_form) && isset($NM_val_form['centrocostos'])) { $this->centrocostos = $NM_val_form['centrocostos']; }
              elseif (isset($this->centrocostos)) { $this->nm_limpa_alfa($this->centrocostos); }
              if     (isset($NM_val_form) && isset($NM_val_form['razonsocial'])) { $this->razonsocial = $NM_val_form['razonsocial']; }
              elseif (isset($this->razonsocial)) { $this->nm_limpa_alfa($this->razonsocial); }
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
              if     (isset($NM_val_form) && isset($NM_val_form['ext'])) { $this->ext = $NM_val_form['ext']; }
              elseif (isset($this->ext)) { $this->nm_limpa_alfa($this->ext); }
              if     (isset($NM_val_form) && isset($NM_val_form['correo'])) { $this->correo = $NM_val_form['correo']; }
              elseif (isset($this->correo)) { $this->nm_limpa_alfa($this->correo); }
              if     (isset($NM_val_form) && isset($NM_val_form['pagina'])) { $this->pagina = $NM_val_form['pagina']; }
              elseif (isset($this->pagina)) { $this->nm_limpa_alfa($this->pagina); }
              if     (isset($NM_val_form) && isset($NM_val_form['idmatriz'])) { $this->idmatriz = $NM_val_form['idmatriz']; }
              elseif (isset($this->idmatriz)) { $this->nm_limpa_alfa($this->idmatriz); }
              if     (isset($NM_val_form) && isset($NM_val_form['bodega_inv'])) { $this->bodega_inv = $NM_val_form['bodega_inv']; }
              elseif (isset($this->bodega_inv)) { $this->nm_limpa_alfa($this->bodega_inv); }
              if     (isset($NM_val_form) && isset($NM_val_form['bodega_con'])) { $this->bodega_con = $NM_val_form['bodega_con']; }
              elseif (isset($this->bodega_con)) { $this->nm_limpa_alfa($this->bodega_con); }
              if     (isset($NM_val_form) && isset($NM_val_form['movil'])) { $this->movil = $NM_val_form['movil']; }
              elseif (isset($this->movil)) { $this->nm_limpa_alfa($this->movil); }
              if     (isset($NM_val_form) && isset($NM_val_form['cod_dane_dpto'])) { $this->cod_dane_dpto = $NM_val_form['cod_dane_dpto']; }
              elseif (isset($this->cod_dane_dpto)) { $this->nm_limpa_alfa($this->cod_dane_dpto); }
              if     (isset($NM_val_form) && isset($NM_val_form['cod_dane_mun'])) { $this->cod_dane_mun = $NM_val_form['cod_dane_mun']; }
              elseif (isset($this->cod_dane_mun)) { $this->nm_limpa_alfa($this->cod_dane_mun); }
              if     (isset($NM_val_form) && isset($NM_val_form['num_personas'])) { $this->num_personas = $NM_val_form['num_personas']; }
              elseif (isset($this->num_personas)) { $this->nm_limpa_alfa($this->num_personas); }
              if     (isset($NM_val_form) && isset($NM_val_form['vlr_max_inv'])) { $this->vlr_max_inv = $NM_val_form['vlr_max_inv']; }
              elseif (isset($this->vlr_max_inv)) { $this->nm_limpa_alfa($this->vlr_max_inv); }
              if     (isset($NM_val_form) && isset($NM_val_form['margen_inv'])) { $this->margen_inv = $NM_val_form['margen_inv']; }
              elseif (isset($this->margen_inv)) { $this->nm_limpa_alfa($this->margen_inv); }
              if     (isset($NM_val_form) && isset($NM_val_form['distribuir'])) { $this->distribuir = $NM_val_form['distribuir']; }
              elseif (isset($this->distribuir)) { $this->nm_limpa_alfa($this->distribuir); }
              if     (isset($NM_val_form) && isset($NM_val_form['es_bodega'])) { $this->es_bodega = $NM_val_form['es_bodega']; }
              elseif (isset($this->es_bodega)) { $this->nm_limpa_alfa($this->es_bodega); }
              if     (isset($NM_val_form) && isset($NM_val_form['nit_oculto'])) { $this->nit_oculto = $NM_val_form['nit_oculto']; }
              elseif (isset($this->nit_oculto)) { $this->nm_limpa_alfa($this->nit_oculto); }
              if     (isset($NM_val_form) && isset($NM_val_form['razon_oculto'])) { $this->razon_oculto = $NM_val_form['razon_oculto']; }
              elseif (isset($this->razon_oculto)) { $this->nm_limpa_alfa($this->razon_oculto); }
              if     (isset($NM_val_form) && isset($NM_val_form['cod_autoriza'])) { $this->cod_autoriza = $NM_val_form['cod_autoriza']; }
              elseif (isset($this->cod_autoriza)) { $this->nm_limpa_alfa($this->cod_autoriza); }
              if     (isset($NM_val_form) && isset($NM_val_form['pie_facturapdf'])) { $this->pie_facturapdf = $NM_val_form['pie_facturapdf']; }
              elseif (isset($this->pie_facturapdf)) { $this->nm_limpa_alfa($this->pie_facturapdf); }
              if     (isset($NM_val_form) && isset($NM_val_form['pie_facturapos'])) { $this->pie_facturapos = $NM_val_form['pie_facturapos']; }
              elseif (isset($this->pie_facturapos)) { $this->nm_limpa_alfa($this->pie_facturapos); }
              if     (isset($NM_val_form) && isset($NM_val_form['pie_cotizacion'])) { $this->pie_cotizacion = $NM_val_form['pie_cotizacion']; }
              elseif (isset($this->pie_cotizacion)) { $this->nm_limpa_alfa($this->pie_cotizacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['piepdf'])) { $this->piepdf = $NM_val_form['piepdf']; }
              elseif (isset($this->piepdf)) { $this->nm_limpa_alfa($this->piepdf); }
              if     (isset($NM_val_form) && isset($NM_val_form['piepos'])) { $this->piepos = $NM_val_form['piepos']; }
              elseif (isset($this->piepos)) { $this->nm_limpa_alfa($this->piepos); }
              if     (isset($NM_val_form) && isset($NM_val_form['piecoti'])) { $this->piecoti = $NM_val_form['piecoti']; }
              elseif (isset($this->piecoti)) { $this->nm_limpa_alfa($this->piecoti); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_autorizacion'])) { $this->resp_autorizacion = $NM_val_form['resp_autorizacion']; }
              elseif (isset($this->resp_autorizacion)) { $this->nm_limpa_alfa($this->resp_autorizacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_autorizacion1'])) { $this->resp_autorizacion1 = $NM_val_form['resp_autorizacion1']; }
              elseif (isset($this->resp_autorizacion1)) { $this->nm_limpa_alfa($this->resp_autorizacion1); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_dev'])) { $this->resp_dev = $NM_val_form['resp_dev']; }
              elseif (isset($this->resp_dev)) { $this->nm_limpa_alfa($this->resp_dev); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_dev1'])) { $this->resp_dev1 = $NM_val_form['resp_dev1']; }
              elseif (isset($this->resp_dev1)) { $this->nm_limpa_alfa($this->resp_dev1); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_cupos'])) { $this->resp_cupos = $NM_val_form['resp_cupos']; }
              elseif (isset($this->resp_cupos)) { $this->nm_limpa_alfa($this->resp_cupos); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_cupos1'])) { $this->resp_cupos1 = $NM_val_form['resp_cupos1']; }
              elseif (isset($this->resp_cupos1)) { $this->nm_limpa_alfa($this->resp_cupos1); }
              if     (isset($NM_val_form) && isset($NM_val_form['reporte'])) { $this->reporte = $NM_val_form['reporte']; }
              elseif (isset($this->reporte)) { $this->nm_limpa_alfa($this->reporte); }
              if     (isset($NM_val_form) && isset($NM_val_form['resolucion_compra'])) { $this->resolucion_compra = $NM_val_form['resolucion_compra']; }
              elseif (isset($this->resolucion_compra)) { $this->nm_limpa_alfa($this->resolucion_compra); }
              if     (isset($NM_val_form) && isset($NM_val_form['whatsapp'])) { $this->whatsapp = $NM_val_form['whatsapp']; }
              elseif (isset($this->whatsapp)) { $this->nm_limpa_alfa($this->whatsapp); }
              if     (isset($NM_val_form) && isset($NM_val_form['auto_turno'])) { $this->auto_turno = $NM_val_form['auto_turno']; }
              elseif (isset($this->auto_turno)) { $this->nm_limpa_alfa($this->auto_turno); }
              if     (isset($NM_val_form) && isset($NM_val_form['dscto_gen'])) { $this->dscto_gen = $NM_val_form['dscto_gen']; }
              elseif (isset($this->dscto_gen)) { $this->nm_limpa_alfa($this->dscto_gen); }
              if     (isset($NM_val_form) && isset($NM_val_form['valor_consignacion'])) { $this->valor_consignacion = $NM_val_form['valor_consignacion']; }
              elseif (isset($this->valor_consignacion)) { $this->nm_limpa_alfa($this->valor_consignacion); }
              if     (isset($NM_val_form) && isset($NM_val_form['crea_req'])) { $this->crea_req = $NM_val_form['crea_req']; }
              elseif (isset($this->crea_req)) { $this->nm_limpa_alfa($this->crea_req); }
              if     (isset($NM_val_form) && isset($NM_val_form['personal_compras'])) { $this->personal_compras = $NM_val_form['personal_compras']; }
              elseif (isset($this->personal_compras)) { $this->nm_limpa_alfa($this->personal_compras); }
              if     (isset($NM_val_form) && isset($NM_val_form['autoriza_req'])) { $this->autoriza_req = $NM_val_form['autoriza_req']; }
              elseif (isset($this->autoriza_req)) { $this->nm_limpa_alfa($this->autoriza_req); }
              if     (isset($NM_val_form) && isset($NM_val_form['autoriza'])) { $this->autoriza = $NM_val_form['autoriza']; }
              elseif (isset($this->autoriza)) { $this->nm_limpa_alfa($this->autoriza); }
              if     (isset($NM_val_form) && isset($NM_val_form['permiso_crear_req'])) { $this->permiso_crear_req = $NM_val_form['permiso_crear_req']; }
              elseif (isset($this->permiso_crear_req)) { $this->nm_limpa_alfa($this->permiso_crear_req); }
              if     (isset($NM_val_form) && isset($NM_val_form['aprobador_rq'])) { $this->aprobador_rq = $NM_val_form['aprobador_rq']; }
              elseif (isset($this->aprobador_rq)) { $this->nm_limpa_alfa($this->aprobador_rq); }
              if     (isset($NM_val_form) && isset($NM_val_form['zona_id'])) { $this->zona_id = $NM_val_form['zona_id']; }
              elseif (isset($this->zona_id)) { $this->nm_limpa_alfa($this->zona_id); }
              if     (isset($NM_val_form) && isset($NM_val_form['autoica'])) { $this->autoica = $NM_val_form['autoica']; }
              elseif (isset($this->autoica)) { $this->nm_limpa_alfa($this->autoica); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_inv1'])) { $this->resp_inv1 = $NM_val_form['resp_inv1']; }
              elseif (isset($this->resp_inv1)) { $this->nm_limpa_alfa($this->resp_inv1); }
              if     (isset($NM_val_form) && isset($NM_val_form['resp_inv2'])) { $this->resp_inv2 = $NM_val_form['resp_inv2']; }
              elseif (isset($this->resp_inv2)) { $this->nm_limpa_alfa($this->resp_inv2); }
              if     (isset($NM_val_form) && isset($NM_val_form['cen'])) { $this->cen = $NM_val_form['cen']; }
              elseif (isset($this->cen)) { $this->nm_limpa_alfa($this->cen); }
              if     (isset($NM_val_form) && isset($NM_val_form['presu'])) { $this->presu = $NM_val_form['presu']; }
              elseif (isset($this->presu)) { $this->nm_limpa_alfa($this->presu); }
              if     (isset($NM_val_form) && isset($NM_val_form['subcentro'])) { $this->subcentro = $NM_val_form['subcentro']; }
              elseif (isset($this->subcentro)) { $this->nm_limpa_alfa($this->subcentro); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('centrocostos', 'idmatriz', 'razonsocial', 'es_bodega', 'reporte', 'auto_turno', 'dscto_gen', 'valor_consignacion', 'departamento', 'cod_dane_dpto', 'municipio', 'cod_dane_mun', 'direccion', 'telempresa', 'ext', 'movil', 'replegal', 'num_personas', 'cod_autoriza', 'zona_id', 'cod', 'autoriza', 'permiso_crear_req', 'autoica', 'correo', 'pagina', 'whatsapp', 'crea_req', 'personal_compras', 'aprobador_rq', 'autoriza_req', 'bodega_inv', 'bodega_con', 'resolucion_compra', 'piecoti', 'piepos', 'piepdf', 'pie_cotizacion', 'pie_facturapos', 'pie_facturapdf', 'resp_autorizacion', 'resp_autorizacion1', 'resp_dev', 'resp_dev1', 'resp_cupos', 'resp_cupos1', 'resp_inv1', 'resp_inv2', 'cen', 'subcentro', 'nit_oculto', 'razon_oculto', 'distribuir', 'vlr_max_inv', 'margen_inv', 'presu', 'codigoempresa'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['decimal_db'] == ",") 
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
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      centros_de_costos_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES ('$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2) VALUES (" . $NM_seq_auto . "'$this->centrocostos', '$this->razonsocial', '$this->replegal', '$this->direccion', '$this->municipio', '$this->departamento', '$this->telempresa', $this->ext, '$this->correo', '$this->pagina', $this->idmatriz, $this->bodega_inv, $this->bodega_con, '$this->movil', '$this->cod_dane_dpto', '$this->cod_dane_mun', $this->num_personas, $this->vlr_max_inv, $this->margen_inv, $this->distribuir, $this->es_bodega, '$this->nit_oculto', '$this->razon_oculto', '$this->cod_autoriza', '$this->pie_facturapdf', '$this->pie_facturapos', '$this->pie_cotizacion', $this->piepdf, $this->piepos, $this->piecoti, '$this->resp_autorizacion', '$this->resp_autorizacion1', $this->resp_dev, $this->resp_dev1, $this->resp_cupos, $this->resp_cupos1, $this->reporte, '$this->logo_op', $this->resolucion_compra, '$this->whatsapp', $this->auto_turno, $this->dscto_gen, $this->valor_consignacion, '$this->crea_req', '$this->personal_compras', '$this->autoriza_req', $this->autoriza, $this->permiso_crear_req, '$this->aprobador_rq', $this->zona_id, $this->autoica, '$this->resp_inv1', '$this->resp_inv2')"; 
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
                              centros_de_costos_mob_pack_ajax_response();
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
                          centros_de_costos_mob_pack_ajax_response();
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
              $this->centrocostos = $this->centrocostos_before_qstr;
              $this->razonsocial = $this->razonsocial_before_qstr;
              $this->replegal = $this->replegal_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->municipio = $this->municipio_before_qstr;
              $this->departamento = $this->departamento_before_qstr;
              $this->telempresa = $this->telempresa_before_qstr;
              $this->correo = $this->correo_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->movil = $this->movil_before_qstr;
              $this->cod_dane_dpto = $this->cod_dane_dpto_before_qstr;
              $this->cod_dane_mun = $this->cod_dane_mun_before_qstr;
              $this->nit_oculto = $this->nit_oculto_before_qstr;
              $this->razon_oculto = $this->razon_oculto_before_qstr;
              $this->cod_autoriza = $this->cod_autoriza_before_qstr;
              $this->pie_facturapdf = $this->pie_facturapdf_before_qstr;
              $this->pie_facturapos = $this->pie_facturapos_before_qstr;
              $this->pie_cotizacion = $this->pie_cotizacion_before_qstr;
              $this->resp_autorizacion = $this->resp_autorizacion_before_qstr;
              $this->resp_autorizacion1 = $this->resp_autorizacion1_before_qstr;
              $this->logo_op = $this->logo_op_before_qstr;
              $this->whatsapp = $this->whatsapp_before_qstr;
              $this->crea_req = $this->crea_req_before_qstr;
              $this->personal_compras = $this->personal_compras_before_qstr;
              $this->autoriza_req = $this->autoriza_req_before_qstr;
              $this->aprobador_rq = $this->aprobador_rq_before_qstr;
              $this->resp_inv1 = $this->resp_inv1_before_qstr;
              $this->resp_inv2 = $this->resp_inv2_before_qstr;
              $this->cen = $this->cen_before_qstr;
              $this->ip_permitids = $this->ip_permitids_before_qstr;
              $this->presu = $this->presu_before_qstr;
              $this->subcentro = $this->subcentro_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']);
              }

              $this->sc_evento = "insert"; 
              $this->centrocostos = $this->centrocostos_before_qstr;
              $this->razonsocial = $this->razonsocial_before_qstr;
              $this->replegal = $this->replegal_before_qstr;
              $this->direccion = $this->direccion_before_qstr;
              $this->municipio = $this->municipio_before_qstr;
              $this->departamento = $this->departamento_before_qstr;
              $this->telempresa = $this->telempresa_before_qstr;
              $this->correo = $this->correo_before_qstr;
              $this->pagina = $this->pagina_before_qstr;
              $this->movil = $this->movil_before_qstr;
              $this->cod_dane_dpto = $this->cod_dane_dpto_before_qstr;
              $this->cod_dane_mun = $this->cod_dane_mun_before_qstr;
              $this->nit_oculto = $this->nit_oculto_before_qstr;
              $this->razon_oculto = $this->razon_oculto_before_qstr;
              $this->cod_autoriza = $this->cod_autoriza_before_qstr;
              $this->pie_facturapdf = $this->pie_facturapdf_before_qstr;
              $this->pie_facturapos = $this->pie_facturapos_before_qstr;
              $this->pie_cotizacion = $this->pie_cotizacion_before_qstr;
              $this->resp_autorizacion = $this->resp_autorizacion_before_qstr;
              $this->resp_autorizacion1 = $this->resp_autorizacion1_before_qstr;
              $this->logo_op = $this->logo_op_before_qstr;
              $this->whatsapp = $this->whatsapp_before_qstr;
              $this->crea_req = $this->crea_req_before_qstr;
              $this->personal_compras = $this->personal_compras_before_qstr;
              $this->autoriza_req = $this->autoriza_req_before_qstr;
              $this->aprobador_rq = $this->aprobador_rq_before_qstr;
              $this->resp_inv1 = $this->resp_inv1_before_qstr;
              $this->resp_inv2 = $this->resp_inv2_before_qstr;
              $this->cen = $this->cen_before_qstr;
              $this->ip_permitids = $this->ip_permitids_before_qstr;
              $this->presu = $this->presu_before_qstr;
              $this->subcentro = $this->subcentro_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              $this->NM_gera_log_key("incluir");
              $this->NM_gera_log_new();
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao   = "igual"; 
              $this->nmgp_opc_ant = "igual"; 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['decimal_db'] == ",") 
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
              $sDetailWhere = "idalmacen = " . $this->codigoempresa . "";
              $this->form_empresa_centrocosto_mob->ini_controle();
              if ($this->form_empresa_centrocosto_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "idcentro = " . $this->codigoempresa . "";
              $this->form_presupuesto_inventario_mob->ini_controle();
              if ($this->form_presupuesto_inventario_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }
          if ($bDelecaoOk)
          {
              $sDetailWhere = "id_sede = " . $this->codigoempresa . "";
              $this->form_empresa_subcentrocosto_mob->ini_controle();
              if ($this->form_empresa_subcentrocosto_mob->temRegistros($sDetailWhere))
              {
                  $bDelecaoOk = false;
                  $sMsgErro   = $this->Ini->Nm_lang['lang_errm_fkvi'];
              }
          }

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
                          centros_de_costos_mob_pack_ajax_response();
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']);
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
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['decimal_db'] == ",")
        {
            $this->nm_troca_decimal(",", ".");
        }
        $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codigoempresa = $this->codigoempresa;
    $original_distribuir = $this->distribuir;
    $original_razonsocial = $this->razonsocial;
    $original_vlr_max_inv = $this->vlr_max_inv;
}
  
$create_centrocosto_id = $this->create_centro_costo();
$this->create_sub_centro_costo($create_centrocosto_id);


 
      $nm_select = "
	SELECT id_pre 
	FROM presupuesto_inventario 
	WHERE YEAR(periodo) = YEAR(CURDATE()) AND idcentro = $this->codigoempresa 
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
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

if (empty($this->ds )) {
	
	if ($this->distribuir  == 1) {
		$vardistr = $this->vlr_max_inv  / 12;
					
		$insert_table  = 'presupuesto_inventario';
		$insert_fields = array(
			'idcentro' => "'$this->codigoempresa'",
			'periodo' => "CURDATE()", 
			'ene' => "'$vardistr'",
			'feb' => "'$vardistr'",
			'mar' => "'$vardistr'",
			'abr' => "'$vardistr'",
			'may' => "'$vardistr'",
			'jun' => "'$vardistr'",
			'jul' => "'$vardistr'",
			'ago' => "'$vardistr'",
			'sep' => "'$vardistr'",
			'oct' => "'$vardistr'",
			'nov' => "'$vardistr'",
			'dic' => "'$vardistr'",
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
                centros_de_costos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

		$javascript_function   = 'recargar_detalle';
		$javascript_parameters = array();

		$this->sc_ajax_javascript($javascript_function, $javascript_parameters);
	}
	
}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_codigoempresa != $this->codigoempresa || (isset($bFlagRead_codigoempresa) && $bFlagRead_codigoempresa)))
    {
        $this->ajax_return_values_codigoempresa(true);
    }
    if (($original_distribuir != $this->distribuir || (isset($bFlagRead_distribuir) && $bFlagRead_distribuir)))
    {
        $this->ajax_return_values_distribuir(true);
    }
    if (($original_razonsocial != $this->razonsocial || (isset($bFlagRead_razonsocial) && $bFlagRead_razonsocial)))
    {
        $this->ajax_return_values_razonsocial(true);
    }
    if (($original_vlr_max_inv != $this->vlr_max_inv || (isset($bFlagRead_vlr_max_inv) && $bFlagRead_vlr_max_inv)))
    {
        $this->ajax_return_values_vlr_max_inv(true);
    }
}
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off'; 
    }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    $original_codigoempresa = $this->codigoempresa;
    $original_distribuir = $this->distribuir;
    $original_vlr_max_inv = $this->vlr_max_inv;
}
  $momento_actual=date('Y-m-d');

 
      $nm_select = "select id_pre from presupuesto_inventario where YEAR(periodo)= YEAR('$momento_actual') and idcentro=$this->codigoempresa "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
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
if(empty ($this->ds ))
	{
			if($this->distribuir ==1)
				{

					$vardistr=$this->vlr_max_inv /12;
					$insert_table  = 'presupuesto_inventario';      
					$insert_fields = array(   
						 'idcentro' => "'$this->codigoempresa'",
						 'periodo' => "'$momento_actual'", 
						 'ene' => "'$vardistr'",
						 'feb' => "'$vardistr'",
						 'mar' => "'$vardistr'",
						 'abr' => "'$vardistr'",
						 'may' => "'$vardistr'",
						 'jun' => "'$vardistr'",
						 'jul' => "'$vardistr'",
						 'ago' => "'$vardistr'",
						 'sep' => "'$vardistr'",
						 'oct' => "'$vardistr'",
						 'nov' => "'$vardistr'",
						 'dic' => "'$vardistr'",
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
                centros_de_costos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;

					

					$javascript_function   = 'recargar_detalle';  
					$javascript_parameters = array( 
													
					 );

					$this->sc_ajax_javascript($javascript_function, $javascript_parameters);
									}
	
	}
if (isset($this->NM_ajax_flag) && $this->NM_ajax_flag)
{
    if (($original_codigoempresa != $this->codigoempresa || (isset($bFlagRead_codigoempresa) && $bFlagRead_codigoempresa)))
    {
        $this->ajax_return_values_codigoempresa(true);
    }
    if (($original_distribuir != $this->distribuir || (isset($bFlagRead_distribuir) && $bFlagRead_distribuir)))
    {
        $this->ajax_return_values_distribuir(true);
    }
    if (($original_vlr_max_inv != $this->vlr_max_inv || (isset($bFlagRead_vlr_max_inv) && $bFlagRead_vlr_max_inv)))
    {
        $this->ajax_return_values_vlr_max_inv(true);
    }
}
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off'; 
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
   if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['decimal_db'] == ",")
   {
       $this->nm_troca_decimal(".", ",");
   }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['parms'] = "codigoempresa?#?$this->codigoempresa?@?"; 
      }
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->codigoempresa = null === $this->codigoempresa ? null : substr($this->Db->qstr($this->codigoempresa), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter'] . ")";
          }
      }
//------------ 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "R")
      {
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['iframe_evento'] == "insert") 
          { 
               $this->nmgp_opcao = "novo"; 
               $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['select'] = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['iframe_evento'] = $this->sc_evento; 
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "F" && $this->sc_evento == "insert")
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
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']))
      { 
          $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
          $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
          $rt = $this->Db->Execute($nmgp_select) ; 
          if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          $qt_geral_reg_centros_de_costos_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] = $qt_geral_reg_centros_de_costos_mob;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = $rt->fields[0];
              $rt->Close(); 
          }
      } 
      else 
      { 
          $qt_geral_reg_centros_de_costos_mob = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'];
      } 
      if ($this->nmgp_opcao == "inicio") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = 0; 
      } 
      if ($this->nmgp_opcao == "avanca")  
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']++; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] > $qt_geral_reg_centros_de_costos_mob)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = $qt_geral_reg_centros_de_costos_mob; 
          }
      } 
      if ($this->nmgp_opcao == "retorna") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']--; 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] < 0)
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = 0; 
          }
      } 
      if ($this->nmgp_opcao == "final") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = $qt_geral_reg_centros_de_costos_mob; 
      } 
      if ($this->nmgp_opcao == "navpage" && ($this->nmgp_ordem - 1) <= $qt_geral_reg_centros_de_costos_mob) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = $this->nmgp_ordem - 1; 
      } 
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']) || empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] = 0;
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] + 1;
      $this->NM_ajax_info['navSummary']['reg_ini'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] + 1; 
      $this->NM_ajax_info['navSummary']['reg_qtd'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_qtd']; 
      $this->NM_ajax_info['navSummary']['reg_tot'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] + 1; 
      $this->NM_gera_nav_page(); 
      $this->NM_ajax_info['navPage'] = $this->SC_nav_page; 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT codigoempresa, centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2 from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT codigoempresa, centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2 from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT codigoempresa, centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2 from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT codigoempresa, centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2 from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT codigoempresa, centrocostos, razonsocial, replegal, direccion, municipio, departamento, telempresa, ext, correo, pagina, idmatriz, bodega_inv, bodega_con, movil, cod_dane_dpto, cod_dane_mun, num_personas, vlr_max_inv, margen_inv, distribuir, es_bodega, nit_oculto, razon_oculto, cod_autoriza, pie_facturapdf, pie_facturapos, pie_cotizacion, piepdf, piepos, piecoti, resp_autorizacion, resp_autorizacion1, resp_dev, resp_dev1, resp_cupos, resp_cupos1, reporte, logo_op, resolucion_compra, whatsapp, auto_turno, dscto_gen, valor_consignacion, crea_req, personal_compras, autoriza_req, autoriza, permiso_crear_req, aprobador_rq, zona_id, AUTOICA, resp_inv1, resp_inv2 from " . $this->Ini->nm_tabela ; 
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
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start']) ;  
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
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter'] = true;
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
              $this->centrocostos = $rs->fields[1] ; 
              $this->nmgp_dados_select['centrocostos'] = $this->centrocostos;
              $this->razonsocial = $rs->fields[2] ; 
              $this->nmgp_dados_select['razonsocial'] = $this->razonsocial;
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
              $this->ext = $rs->fields[8] ; 
              $this->nmgp_dados_select['ext'] = $this->ext;
              $this->correo = $rs->fields[9] ; 
              $this->nmgp_dados_select['correo'] = $this->correo;
              $this->pagina = $rs->fields[10] ; 
              $this->nmgp_dados_select['pagina'] = $this->pagina;
              $this->idmatriz = $rs->fields[11] ; 
              $this->nmgp_dados_select['idmatriz'] = $this->idmatriz;
              $this->bodega_inv = $rs->fields[12] ; 
              $this->nmgp_dados_select['bodega_inv'] = $this->bodega_inv;
              $this->bodega_con = $rs->fields[13] ; 
              $this->nmgp_dados_select['bodega_con'] = $this->bodega_con;
              $this->movil = $rs->fields[14] ; 
              $this->nmgp_dados_select['movil'] = $this->movil;
              $this->cod_dane_dpto = $rs->fields[15] ; 
              $this->nmgp_dados_select['cod_dane_dpto'] = $this->cod_dane_dpto;
              $this->cod_dane_mun = $rs->fields[16] ; 
              $this->nmgp_dados_select['cod_dane_mun'] = $this->cod_dane_mun;
              $this->num_personas = $rs->fields[17] ; 
              $this->nmgp_dados_select['num_personas'] = $this->num_personas;
              $this->vlr_max_inv = trim($rs->fields[18]) ; 
              $this->nmgp_dados_select['vlr_max_inv'] = $this->vlr_max_inv;
              $this->margen_inv = trim($rs->fields[19]) ; 
              $this->nmgp_dados_select['margen_inv'] = $this->margen_inv;
              $this->distribuir = $rs->fields[20] ; 
              $this->nmgp_dados_select['distribuir'] = $this->distribuir;
              $this->es_bodega = $rs->fields[21] ; 
              $this->nmgp_dados_select['es_bodega'] = $this->es_bodega;
              $this->nit_oculto = $rs->fields[22] ; 
              $this->nmgp_dados_select['nit_oculto'] = $this->nit_oculto;
              $this->razon_oculto = $rs->fields[23] ; 
              $this->nmgp_dados_select['razon_oculto'] = $this->razon_oculto;
              $this->cod_autoriza = $rs->fields[24] ; 
              $this->nmgp_dados_select['cod_autoriza'] = $this->cod_autoriza;
              $this->pie_facturapdf = $rs->fields[25] ; 
              $this->nmgp_dados_select['pie_facturapdf'] = $this->pie_facturapdf;
              $this->pie_facturapos = $rs->fields[26] ; 
              $this->nmgp_dados_select['pie_facturapos'] = $this->pie_facturapos;
              $this->pie_cotizacion = $rs->fields[27] ; 
              $this->nmgp_dados_select['pie_cotizacion'] = $this->pie_cotizacion;
              $this->piepdf = $rs->fields[28] ; 
              $this->nmgp_dados_select['piepdf'] = $this->piepdf;
              $this->piepos = $rs->fields[29] ; 
              $this->nmgp_dados_select['piepos'] = $this->piepos;
              $this->piecoti = $rs->fields[30] ; 
              $this->nmgp_dados_select['piecoti'] = $this->piecoti;
              $this->resp_autorizacion = $rs->fields[31] ; 
              $this->nmgp_dados_select['resp_autorizacion'] = $this->resp_autorizacion;
              $this->resp_autorizacion1 = $rs->fields[32] ; 
              $this->nmgp_dados_select['resp_autorizacion1'] = $this->resp_autorizacion1;
              $this->resp_dev = $rs->fields[33] ; 
              $this->nmgp_dados_select['resp_dev'] = $this->resp_dev;
              $this->resp_dev1 = $rs->fields[34] ; 
              $this->nmgp_dados_select['resp_dev1'] = $this->resp_dev1;
              $this->resp_cupos = $rs->fields[35] ; 
              $this->nmgp_dados_select['resp_cupos'] = $this->resp_cupos;
              $this->resp_cupos1 = $rs->fields[36] ; 
              $this->nmgp_dados_select['resp_cupos1'] = $this->resp_cupos1;
              $this->reporte = $rs->fields[37] ; 
              $this->nmgp_dados_select['reporte'] = $this->reporte;
              $this->logo_op = $rs->fields[38] ; 
              $this->nmgp_dados_select['logo_op'] = $this->logo_op;
              $this->resolucion_compra = $rs->fields[39] ; 
              $this->nmgp_dados_select['resolucion_compra'] = $this->resolucion_compra;
              $this->whatsapp = $rs->fields[40] ; 
              $this->nmgp_dados_select['whatsapp'] = $this->whatsapp;
              $this->auto_turno = $rs->fields[41] ; 
              $this->nmgp_dados_select['auto_turno'] = $this->auto_turno;
              $this->dscto_gen = $rs->fields[42] ; 
              $this->nmgp_dados_select['dscto_gen'] = $this->dscto_gen;
              $this->valor_consignacion = $rs->fields[43] ; 
              $this->nmgp_dados_select['valor_consignacion'] = $this->valor_consignacion;
              $this->crea_req = $rs->fields[44] ; 
              $this->nmgp_dados_select['crea_req'] = $this->crea_req;
              $this->personal_compras = $rs->fields[45] ; 
              $this->nmgp_dados_select['personal_compras'] = $this->personal_compras;
              $this->autoriza_req = $rs->fields[46] ; 
              $this->nmgp_dados_select['autoriza_req'] = $this->autoriza_req;
              $this->autoriza = $rs->fields[47] ; 
              $this->nmgp_dados_select['autoriza'] = $this->autoriza;
              $this->permiso_crear_req = $rs->fields[48] ; 
              $this->nmgp_dados_select['permiso_crear_req'] = $this->permiso_crear_req;
              $this->aprobador_rq = $rs->fields[49] ; 
              $this->nmgp_dados_select['aprobador_rq'] = $this->aprobador_rq;
              $this->zona_id = $rs->fields[50] ; 
              $this->nmgp_dados_select['zona_id'] = $this->zona_id;
              $this->autoica = $rs->fields[51] ; 
              $this->nmgp_dados_select['autoica'] = $this->autoica;
              $this->resp_inv1 = $rs->fields[52] ; 
              $this->nmgp_dados_select['resp_inv1'] = $this->resp_inv1;
              $this->resp_inv2 = $rs->fields[53] ; 
              $this->nmgp_dados_select['resp_inv2'] = $this->resp_inv2;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->nm_troca_decimal(",", ".");
              $this->codigoempresa = (string)$this->codigoempresa; 
              $this->ext = (string)$this->ext; 
              $this->idmatriz = (string)$this->idmatriz; 
              $this->bodega_inv = (string)$this->bodega_inv; 
              $this->bodega_con = (string)$this->bodega_con; 
              $this->num_personas = (string)$this->num_personas; 
              $this->vlr_max_inv = (strpos(strtolower($this->vlr_max_inv), "e")) ? (float)$this->vlr_max_inv : $this->vlr_max_inv; 
              $this->vlr_max_inv = (string)$this->vlr_max_inv; 
              $this->margen_inv = (strpos(strtolower($this->margen_inv), "e")) ? (float)$this->margen_inv : $this->margen_inv; 
              $this->margen_inv = (string)$this->margen_inv; 
              $this->distribuir = (string)$this->distribuir; 
              $this->es_bodega = (string)$this->es_bodega; 
              $this->piepdf = (string)$this->piepdf; 
              $this->piepos = (string)$this->piepos; 
              $this->piecoti = (string)$this->piecoti; 
              $this->resp_dev = (string)$this->resp_dev; 
              $this->resp_dev1 = (string)$this->resp_dev1; 
              $this->resp_cupos = (string)$this->resp_cupos; 
              $this->resp_cupos1 = (string)$this->resp_cupos1; 
              $this->reporte = (string)$this->reporte; 
              $this->resolucion_compra = (string)$this->resolucion_compra; 
              $this->auto_turno = (string)$this->auto_turno; 
              $this->dscto_gen = (string)$this->dscto_gen; 
              $this->valor_consignacion = (string)$this->valor_consignacion; 
              $this->autoriza = (string)$this->autoriza; 
              $this->permiso_crear_req = (string)$this->permiso_crear_req; 
              $this->zona_id = (string)$this->zona_id; 
              $this->autoica = (string)$this->autoica; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['parms'] = "codigoempresa?#?$this->codigoempresa?@?";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] < $qt_geral_reg_centros_de_costos_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opcao']   = '';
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
              $this->centrocostos = "";  
              $this->nmgp_dados_form["centrocostos"] = $this->centrocostos;
              $this->razonsocial = "";  
              $this->nmgp_dados_form["razonsocial"] = $this->razonsocial;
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
              $this->ext = "";  
              $this->nmgp_dados_form["ext"] = $this->ext;
              $this->correo = "";  
              $this->nmgp_dados_form["correo"] = $this->correo;
              $this->pagina = "";  
              $this->nmgp_dados_form["pagina"] = $this->pagina;
              $this->idmatriz = "";  
              $this->nmgp_dados_form["idmatriz"] = $this->idmatriz;
              $this->bodega_inv = "";  
              $this->nmgp_dados_form["bodega_inv"] = $this->bodega_inv;
              $this->bodega_con = "";  
              $this->nmgp_dados_form["bodega_con"] = $this->bodega_con;
              $this->movil = "";  
              $this->nmgp_dados_form["movil"] = $this->movil;
              $this->cod_dane_dpto = "";  
              $this->nmgp_dados_form["cod_dane_dpto"] = $this->cod_dane_dpto;
              $this->cod_dane_mun = "";  
              $this->nmgp_dados_form["cod_dane_mun"] = $this->cod_dane_mun;
              $this->num_personas = "";  
              $this->nmgp_dados_form["num_personas"] = $this->num_personas;
              $this->vlr_max_inv = "";  
              $this->nmgp_dados_form["vlr_max_inv"] = $this->vlr_max_inv;
              $this->margen_inv = "";  
              $this->nmgp_dados_form["margen_inv"] = $this->margen_inv;
              $this->distribuir = "";  
              $this->nmgp_dados_form["distribuir"] = $this->distribuir;
              $this->es_bodega = "";  
              $this->nmgp_dados_form["es_bodega"] = $this->es_bodega;
              $this->nit_oculto = "";  
              $this->nmgp_dados_form["nit_oculto"] = $this->nit_oculto;
              $this->razon_oculto = "";  
              $this->nmgp_dados_form["razon_oculto"] = $this->razon_oculto;
              $this->cod_autoriza = "";  
              $this->nmgp_dados_form["cod_autoriza"] = $this->cod_autoriza;
              $this->pie_facturapdf = "";  
              $this->nmgp_dados_form["pie_facturapdf"] = $this->pie_facturapdf;
              $this->pie_facturapos = "";  
              $this->nmgp_dados_form["pie_facturapos"] = $this->pie_facturapos;
              $this->pie_cotizacion = "";  
              $this->nmgp_dados_form["pie_cotizacion"] = $this->pie_cotizacion;
              $this->piepdf = "";  
              $this->nmgp_dados_form["piepdf"] = $this->piepdf;
              $this->piepos = "";  
              $this->nmgp_dados_form["piepos"] = $this->piepos;
              $this->piecoti = "";  
              $this->nmgp_dados_form["piecoti"] = $this->piecoti;
              $this->resp_autorizacion = "";  
              $this->nmgp_dados_form["resp_autorizacion"] = $this->resp_autorizacion;
              $this->resp_autorizacion1 = "";  
              $this->nmgp_dados_form["resp_autorizacion1"] = $this->resp_autorizacion1;
              $this->resp_dev = "";  
              $this->nmgp_dados_form["resp_dev"] = $this->resp_dev;
              $this->resp_dev1 = "";  
              $this->nmgp_dados_form["resp_dev1"] = $this->resp_dev1;
              $this->resp_cupos = "";  
              $this->nmgp_dados_form["resp_cupos"] = $this->resp_cupos;
              $this->resp_cupos1 = "";  
              $this->nmgp_dados_form["resp_cupos1"] = $this->resp_cupos1;
              $this->reporte = "";  
              $this->nmgp_dados_form["reporte"] = $this->reporte;
              $this->logo_op = "";  
              $this->nmgp_dados_form["logo_op"] = $this->logo_op;
              $this->resolucion_compra = "";  
              $this->nmgp_dados_form["resolucion_compra"] = $this->resolucion_compra;
              $this->whatsapp = "";  
              $this->nmgp_dados_form["whatsapp"] = $this->whatsapp;
              $this->auto_turno = "";  
              $this->nmgp_dados_form["auto_turno"] = $this->auto_turno;
              $this->dscto_gen = "";  
              $this->nmgp_dados_form["dscto_gen"] = $this->dscto_gen;
              $this->valor_consignacion = "";  
              $this->nmgp_dados_form["valor_consignacion"] = $this->valor_consignacion;
              $this->crea_req = "";  
              $this->nmgp_dados_form["crea_req"] = $this->crea_req;
              $this->personal_compras = "";  
              $this->nmgp_dados_form["personal_compras"] = $this->personal_compras;
              $this->autoriza_req = "";  
              $this->nmgp_dados_form["autoriza_req"] = $this->autoriza_req;
              $this->autoriza = "";  
              $this->nmgp_dados_form["autoriza"] = $this->autoriza;
              $this->permiso_crear_req = "";  
              $this->nmgp_dados_form["permiso_crear_req"] = $this->permiso_crear_req;
              $this->aprobador_rq = "";  
              $this->nmgp_dados_form["aprobador_rq"] = $this->aprobador_rq;
              $this->zona_id = "";  
              $this->nmgp_dados_form["zona_id"] = $this->zona_id;
              $this->autoica = "";  
              $this->nmgp_dados_form["autoica"] = $this->autoica;
              $this->resp_inv1 = "";  
              $this->nmgp_dados_form["resp_inv1"] = $this->resp_inv1;
              $this->resp_inv2 = "";  
              $this->nmgp_dados_form["resp_inv2"] = $this->resp_inv2;
              $this->cen = "";  
              $this->nmgp_dados_form["cen"] = $this->cen;
              $this->cod = "";  
              $this->nmgp_dados_form["cod"] = $this->cod;
              $this->ip_permitids = "";  
              $this->nmgp_dados_form["ip_permitids"] = $this->ip_permitids;
              $this->presu = "";  
              $this->nmgp_dados_form["presu"] = $this->presu;
              $this->subcentro = "";  
              $this->nmgp_dados_form["subcentro"] = $this->subcentro;
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['foreign_key'] as $sFKName => $sFKValue)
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
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_centrocosto_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinS*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_subcentrocosto_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
      $_SESSION['sc_session'][$this->Ini->sc_page]['form_presupuesto_inventario_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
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
         if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter']))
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
       if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_select']))
       {
           $nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dados_select'];
           $this->SC_log_arr['fields']['centrocostos']['0'] =  $nmgp_dados_select['centrocostos'];
           $this->SC_log_arr['fields']['razonsocial']['0'] =  $nmgp_dados_select['razonsocial'];
           $this->SC_log_arr['fields']['replegal']['0'] =  $nmgp_dados_select['replegal'];
           $this->SC_log_arr['fields']['direccion']['0'] =  $nmgp_dados_select['direccion'];
           $this->SC_log_arr['fields']['municipio']['0'] =  $nmgp_dados_select['municipio'];
           $this->SC_log_arr['fields']['departamento']['0'] =  $nmgp_dados_select['departamento'];
           $this->SC_log_arr['fields']['telempresa']['0'] =  $nmgp_dados_select['telempresa'];
           $this->SC_log_arr['fields']['ext']['0'] =  $nmgp_dados_select['ext'];
           $this->SC_log_arr['fields']['correo']['0'] =  $nmgp_dados_select['correo'];
           $this->SC_log_arr['fields']['pagina']['0'] =  $nmgp_dados_select['pagina'];
           $this->SC_log_arr['fields']['idmatriz']['0'] =  $nmgp_dados_select['idmatriz'];
           $this->SC_log_arr['fields']['bodega_inv']['0'] =  $nmgp_dados_select['bodega_inv'];
           $this->SC_log_arr['fields']['bodega_con']['0'] =  $nmgp_dados_select['bodega_con'];
           $this->SC_log_arr['fields']['movil']['0'] =  $nmgp_dados_select['movil'];
           $this->SC_log_arr['fields']['cod_dane_dpto']['0'] =  $nmgp_dados_select['cod_dane_dpto'];
           $this->SC_log_arr['fields']['cod_dane_mun']['0'] =  $nmgp_dados_select['cod_dane_mun'];
           $this->SC_log_arr['fields']['num_personas']['0'] =  $nmgp_dados_select['num_personas'];
           $this->SC_log_arr['fields']['vlr_max_inv']['0'] =  $nmgp_dados_select['vlr_max_inv'];
           $this->SC_log_arr['fields']['margen_inv']['0'] =  $nmgp_dados_select['margen_inv'];
           $this->SC_log_arr['fields']['distribuir']['0'] =  $nmgp_dados_select['distribuir'];
           $this->SC_log_arr['fields']['es_bodega']['0'] =  $nmgp_dados_select['es_bodega'];
           $this->SC_log_arr['fields']['nit_oculto']['0'] =  $nmgp_dados_select['nit_oculto'];
           $this->SC_log_arr['fields']['razon_oculto']['0'] =  $nmgp_dados_select['razon_oculto'];
           $this->SC_log_arr['fields']['cod_autoriza']['0'] =  $nmgp_dados_select['cod_autoriza'];
           $this->SC_log_arr['fields']['pie_facturapdf']['0'] =  $nmgp_dados_select['pie_facturapdf'];
           $this->SC_log_arr['fields']['pie_facturapos']['0'] =  $nmgp_dados_select['pie_facturapos'];
           $this->SC_log_arr['fields']['pie_cotizacion']['0'] =  $nmgp_dados_select['pie_cotizacion'];
           $this->SC_log_arr['fields']['piepdf']['0'] =  $nmgp_dados_select['piepdf'];
           $this->SC_log_arr['fields']['piepos']['0'] =  $nmgp_dados_select['piepos'];
           $this->SC_log_arr['fields']['piecoti']['0'] =  $nmgp_dados_select['piecoti'];
           $this->SC_log_arr['fields']['resp_autorizacion']['0'] =  $nmgp_dados_select['resp_autorizacion'];
           $this->SC_log_arr['fields']['resp_autorizacion1']['0'] =  $nmgp_dados_select['resp_autorizacion1'];
           $this->SC_log_arr['fields']['resp_dev']['0'] =  $nmgp_dados_select['resp_dev'];
           $this->SC_log_arr['fields']['resp_dev1']['0'] =  $nmgp_dados_select['resp_dev1'];
           $this->SC_log_arr['fields']['resp_cupos']['0'] =  $nmgp_dados_select['resp_cupos'];
           $this->SC_log_arr['fields']['resp_cupos1']['0'] =  $nmgp_dados_select['resp_cupos1'];
           $this->SC_log_arr['fields']['reporte']['0'] =  $nmgp_dados_select['reporte'];
           $this->SC_log_arr['fields']['logo_op']['0'] =  $nmgp_dados_select['logo_op'];
           $this->SC_log_arr['fields']['resolucion_compra']['0'] =  $nmgp_dados_select['resolucion_compra'];
           $this->SC_log_arr['fields']['whatsapp']['0'] =  $nmgp_dados_select['whatsapp'];
           $this->SC_log_arr['fields']['auto_turno']['0'] =  $nmgp_dados_select['auto_turno'];
           $this->SC_log_arr['fields']['dscto_gen']['0'] =  $nmgp_dados_select['dscto_gen'];
           $this->SC_log_arr['fields']['valor_consignacion']['0'] =  $nmgp_dados_select['valor_consignacion'];
           $this->SC_log_arr['fields']['crea_req']['0'] =  $nmgp_dados_select['crea_req'];
           $this->SC_log_arr['fields']['personal_compras']['0'] =  $nmgp_dados_select['personal_compras'];
           $this->SC_log_arr['fields']['autoriza_req']['0'] =  $nmgp_dados_select['autoriza_req'];
           $this->SC_log_arr['fields']['autoriza']['0'] =  $nmgp_dados_select['autoriza'];
           $this->SC_log_arr['fields']['permiso_crear_req']['0'] =  $nmgp_dados_select['permiso_crear_req'];
           $this->SC_log_arr['fields']['aprobador_rq']['0'] =  $nmgp_dados_select['aprobador_rq'];
           $this->SC_log_arr['fields']['zona_id']['0'] =  $nmgp_dados_select['zona_id'];
           $this->SC_log_arr['fields']['AUTOICA']['0'] =  $nmgp_dados_select['autoica'];
           $this->SC_log_arr['fields']['resp_inv1']['0'] =  $nmgp_dados_select['resp_inv1'];
           $this->SC_log_arr['fields']['resp_inv2']['0'] =  $nmgp_dados_select['resp_inv2'];
           $this->SC_log_arr['fields']['cen']['0'] =  $nmgp_dados_select['cen'];
           $this->SC_log_arr['fields']['ip_permitids']['0'] =  $nmgp_dados_select['ip_permitids'];
           $this->SC_log_arr['fields']['presu']['0'] =  $nmgp_dados_select['presu'];
           $this->SC_log_arr['fields']['subcentro']['0'] =  $nmgp_dados_select['subcentro'];
       }
   }
// 
   function NM_gera_log_new() 
   {
       $this->SC_log_arr['fields']['centrocostos']['1'] =  $this->centrocostos;
       $this->SC_log_arr['fields']['razonsocial']['1'] =  $this->razonsocial;
       $this->SC_log_arr['fields']['replegal']['1'] =  $this->replegal;
       $this->SC_log_arr['fields']['direccion']['1'] =  $this->direccion;
       $this->SC_log_arr['fields']['municipio']['1'] =  $this->municipio;
       $this->SC_log_arr['fields']['departamento']['1'] =  $this->departamento;
       $this->SC_log_arr['fields']['telempresa']['1'] =  $this->telempresa;
       $this->SC_log_arr['fields']['ext']['1'] =  $this->ext;
       $this->SC_log_arr['fields']['correo']['1'] =  $this->correo;
       $this->SC_log_arr['fields']['pagina']['1'] =  $this->pagina;
       $this->SC_log_arr['fields']['idmatriz']['1'] =  $this->idmatriz;
       $this->SC_log_arr['fields']['bodega_inv']['1'] =  $this->bodega_inv;
       $this->SC_log_arr['fields']['bodega_con']['1'] =  $this->bodega_con;
       $this->SC_log_arr['fields']['movil']['1'] =  $this->movil;
       $this->SC_log_arr['fields']['cod_dane_dpto']['1'] =  $this->cod_dane_dpto;
       $this->SC_log_arr['fields']['cod_dane_mun']['1'] =  $this->cod_dane_mun;
       $this->SC_log_arr['fields']['num_personas']['1'] =  $this->num_personas;
       $this->SC_log_arr['fields']['vlr_max_inv']['1'] =  $this->vlr_max_inv;
       $this->SC_log_arr['fields']['margen_inv']['1'] =  $this->margen_inv;
       $this->SC_log_arr['fields']['distribuir']['1'] =  $this->distribuir;
       $this->SC_log_arr['fields']['es_bodega']['1'] =  $this->es_bodega;
       $this->SC_log_arr['fields']['nit_oculto']['1'] =  $this->nit_oculto;
       $this->SC_log_arr['fields']['razon_oculto']['1'] =  $this->razon_oculto;
       $this->SC_log_arr['fields']['cod_autoriza']['1'] =  $this->cod_autoriza;
       $this->SC_log_arr['fields']['pie_facturapdf']['1'] =  $this->pie_facturapdf;
       $this->SC_log_arr['fields']['pie_facturapos']['1'] =  $this->pie_facturapos;
       $this->SC_log_arr['fields']['pie_cotizacion']['1'] =  $this->pie_cotizacion;
       $this->SC_log_arr['fields']['piepdf']['1'] =  $this->piepdf;
       $this->SC_log_arr['fields']['piepos']['1'] =  $this->piepos;
       $this->SC_log_arr['fields']['piecoti']['1'] =  $this->piecoti;
       $this->SC_log_arr['fields']['resp_autorizacion']['1'] =  $this->resp_autorizacion;
       $this->SC_log_arr['fields']['resp_autorizacion1']['1'] =  $this->resp_autorizacion1;
       $this->SC_log_arr['fields']['resp_dev']['1'] =  $this->resp_dev;
       $this->SC_log_arr['fields']['resp_dev1']['1'] =  $this->resp_dev1;
       $this->SC_log_arr['fields']['resp_cupos']['1'] =  $this->resp_cupos;
       $this->SC_log_arr['fields']['resp_cupos1']['1'] =  $this->resp_cupos1;
       $this->SC_log_arr['fields']['reporte']['1'] =  $this->reporte;
       $this->SC_log_arr['fields']['logo_op']['1'] =  $this->logo_op;
       $this->SC_log_arr['fields']['resolucion_compra']['1'] =  $this->resolucion_compra;
       $this->SC_log_arr['fields']['whatsapp']['1'] =  $this->whatsapp;
       $this->SC_log_arr['fields']['auto_turno']['1'] =  $this->auto_turno;
       $this->SC_log_arr['fields']['dscto_gen']['1'] =  $this->dscto_gen;
       $this->SC_log_arr['fields']['valor_consignacion']['1'] =  $this->valor_consignacion;
       $this->SC_log_arr['fields']['crea_req']['1'] =  $this->crea_req;
       $this->SC_log_arr['fields']['personal_compras']['1'] =  $this->personal_compras;
       $this->SC_log_arr['fields']['autoriza_req']['1'] =  $this->autoriza_req;
       $this->SC_log_arr['fields']['autoriza']['1'] =  $this->autoriza;
       $this->SC_log_arr['fields']['permiso_crear_req']['1'] =  $this->permiso_crear_req;
       $this->SC_log_arr['fields']['aprobador_rq']['1'] =  $this->aprobador_rq;
       $this->SC_log_arr['fields']['zona_id']['1'] =  $this->zona_id;
       $this->SC_log_arr['fields']['AUTOICA']['1'] =  $this->autoica;
       $this->SC_log_arr['fields']['resp_inv1']['1'] =  $this->resp_inv1;
       $this->SC_log_arr['fields']['resp_inv2']['1'] =  $this->resp_inv2;
       $this->SC_log_arr['fields']['cen']['1'] =  $this->cen;
       $this->SC_log_arr['fields']['ip_permitids']['1'] =  $this->ip_permitids;
       $this->SC_log_arr['fields']['presu']['1'] =  $this->presu;
       $this->SC_log_arr['fields']['subcentro']['1'] =  $this->subcentro;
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
       $Log_labels['centrocostos'] =  "Codigo";
       $Log_labels['razonsocial'] =  "Nombre";
       $Log_labels['replegal'] =  "Persona Responsable";
       $Log_labels['direccion'] =  "Dirección";
       $Log_labels['municipio'] =  "Municipio";
       $Log_labels['departamento'] =  "Departamento";
       $Log_labels['telempresa'] =  "Telefono";
       $Log_labels['ext'] =  "Ext";
       $Log_labels['correo'] =  "E-mail";
       $Log_labels['pagina'] =  "Pagina";
       $Log_labels['idmatriz'] =  "Linea de Negocio";
       $Log_labels['bodega_inv'] =  "Bodega de Inventario";
       $Log_labels['bodega_con'] =  "Bodega de Consumo";
       $Log_labels['movil'] =  "Movil";
       $Log_labels['cod_dane_dpto'] =  "Cod Dane Dpto";
       $Log_labels['cod_dane_mun'] =  "Cod Dane Mun";
       $Log_labels['num_personas'] =  "No. Personas";
       $Log_labels['vlr_max_inv'] =  "Inventario Máximo periodo actual: ";
       $Log_labels['margen_inv'] =  "Margen Inv";
       $Log_labels['distribuir'] =  "Adicionar presupuesto distribuido:";
       $Log_labels['es_bodega'] =  "¿Maneja Inventario?";
       $Log_labels['nit_oculto'] =  "Nit";
       $Log_labels['razon_oculto'] =  "Razon";
       $Log_labels['cod_autoriza'] =  "Código de autorización";
       $Log_labels['pie_facturapdf'] =  "Texto pie de factura pdf";
       $Log_labels['pie_facturapos'] =  "Texto pie de factura pos (tirilla)";
       $Log_labels['pie_cotizacion'] =  "Texto pie cotización";
       $Log_labels['piepdf'] =  "Seleccionar texto:";
       $Log_labels['piepos'] =  "Seleccionar texto:";
       $Log_labels['piecoti'] =  "Seleccionar texto:";
       $Log_labels['resp_autorizacion'] =  "Resp. Autorización 1";
       $Log_labels['resp_autorizacion1'] =  "Resp. Autorizacion 2";
       $Log_labels['resp_dev'] =  "Resp. Devolución 1";
       $Log_labels['resp_dev1'] =  "Resp. Devolución  2";
       $Log_labels['resp_cupos'] =  "Resp. ExtraCupos 1";
       $Log_labels['resp_cupos1'] =  "Resp ExtraCupos 2";
       $Log_labels['reporte'] =  "¿Aplica Para Reporte?";
       $Log_labels['logo_op'] =  "Logo Op";
       $Log_labels['resolucion_compra'] =  "Res. Doc. Soporte DIAN";
       $Log_labels['whatsapp'] =  "Whatsapp";
       $Log_labels['auto_turno'] =  "Autorizacion de Caja";
       $Log_labels['dscto_gen'] =  "Max Dscto General (%)";
       $Log_labels['valor_consignacion'] =  "Valor Max en Caja";
       $Log_labels['crea_req'] =  "Personal encargado de crear requisiciones";
       $Log_labels['personal_compras'] =  " Personal encargado para realizar compras";
       $Log_labels['autoriza_req'] =  " Personal autorizado para requisiciones";
       $Log_labels['autoriza'] =  "Requiere autorización para requisicion";
       $Log_labels['permiso_crear_req'] =  "Permiso para crear requisiciones";
       $Log_labels['aprobador_rq'] =  "Aprobador Requisiciones";
       $Log_labels['zona_id'] =  "Zona";
       $Log_labels['AUTOICA'] =  "AUTORETENEDOR ICA";
       $Log_labels['resp_inv1'] =  "Responsable1 Ajuste de inventario manual";
       $Log_labels['resp_inv2'] =  "Responsable2 Ajuste de inventario manual";
       $Log_labels['cen'] =  "";
       $Log_labels['ip_permitids'] =  "ip_permitids";
       $Log_labels['presu'] =  "";
       $Log_labels['subcentro'] =  "";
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
       $rec_tot    = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] + 1;
       $rec_fim    = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['reg_start'] + 1;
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
                $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

//
function create_centro_costo()
{
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  
$insert_table  = 'empresa_centrocosto';
$insert_fields = array(
     'idalmacen' => "'".$this->codigoempresa ."'",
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
                centros_de_costos_mob_pack_ajax_response();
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
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
}
function create_sub_centro_costo($centro_costo_id)
{
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  
$insert_table  = 'empresa_subcentrocosto';
$insert_fields = array(
     'idempresacentro' => "'".$centro_costo_id."'",
     'nombre' => "'SUBCC ".$this->razonsocial ."'",
     'id_sede' => "'".$this->codigoempresa ."'",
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
                centros_de_costos_mob_pack_ajax_response();
             }
             exit;
         }
         $rf->Close();
      ;
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
}
function departamento_onChange()
{
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  
$original_departamento = $this->departamento;
$original_cod_dane_dpto = $this->cod_dane_dpto;

$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro']='off';

 
      $nm_select = "select codigo_dane from departamento where iddepartamento=$this->departamento  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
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
;

$this->cod_dane_dpto =$this->ds[0][0];



$modificado_departamento = $this->departamento;
$modificado_cod_dane_dpto = $this->cod_dane_dpto;
$this->nm_formatar_campos('departamento', 'cod_dane_dpto');
if ($original_departamento !== $modificado_departamento || isset($this->nmgp_cmp_readonly['departamento']) || (isset($bFlagRead_departamento) && $bFlagRead_departamento))
{
    $this->ajax_return_values_departamento(true);
}
if ($original_cod_dane_dpto !== $modificado_cod_dane_dpto || isset($this->nmgp_cmp_readonly['cod_dane_dpto']) || (isset($bFlagRead_cod_dane_dpto) && $bFlagRead_cod_dane_dpto))
{
    $this->ajax_return_values_cod_dane_dpto(true);
}
$this->NM_ajax_info['event_field'] = 'departamento';
centros_de_costos_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
}
function es_bodega_onChange()
{
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  



$this->nm_formatar_campos();
$this->NM_ajax_info['event_field'] = 'es';
centros_de_costos_mob_pack_ajax_response();
exit;


$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
}
function es_bodega_onClick()
{
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  
$original_es_bodega = $this->es_bodega;
$original_direccion = $this->direccion;
$original_telempresa = $this->telempresa;
$original_ext = $this->ext;
$original_movil = $this->movil;
$original_num_personas = $this->num_personas;
$original_replegal = $this->replegal;
$original_departamento = $this->departamento;
$original_municipio = $this->municipio;
$original_cod_dane_dpto = $this->cod_dane_dpto;
$original_correo = $this->correo;
$original_pagina = $this->pagina;

if($this->es_bodega  != 1){
	$this->sc_field_readonly("direccion", 'on');
	$this->sc_field_readonly("telempresa", 'on');
	$this->sc_field_readonly("ext", 'on');
	$this->sc_field_readonly("movil", 'on');
	$this->sc_field_readonly("num_personas", 'on');
	$this->sc_field_readonly("replegal", 'on');
	$this->sc_field_readonly("departamento", 'on');
	$this->sc_field_readonly("municipio", 'on');
	$this->sc_field_readonly("cod_dane_dpto", 'on');
	$this->sc_field_readonly("cod_dane_num", 'on');
	$this->sc_field_readonly("correo", 'on');
	$this->sc_field_readonly("pagina", 'on');
}else{
	$this->sc_field_readonly("direccion", 'off');
	$this->sc_field_readonly("telempresa", 'off');
	$this->sc_field_readonly("ext", 'off');
	$this->sc_field_readonly("movil", 'off');
	$this->sc_field_readonly("num_personas", 'off');
	$this->sc_field_readonly("replegal", 'off');
	$this->sc_field_readonly("departamento", 'off');
	$this->sc_field_readonly("municipio", 'off');
	$this->sc_field_readonly("cod_dane_dpto", 'off');
	$this->sc_field_readonly("cod_dane_num", 'off');
	$this->sc_field_readonly("correo", 'off');
	$this->sc_field_readonly("pagina", 'off');
}

$modificado_es_bodega = $this->es_bodega;
$modificado_direccion = $this->direccion;
$modificado_telempresa = $this->telempresa;
$modificado_ext = $this->ext;
$modificado_movil = $this->movil;
$modificado_num_personas = $this->num_personas;
$modificado_replegal = $this->replegal;
$modificado_departamento = $this->departamento;
$modificado_municipio = $this->municipio;
$modificado_cod_dane_dpto = $this->cod_dane_dpto;
$modificado_correo = $this->correo;
$modificado_pagina = $this->pagina;
$this->nm_formatar_campos('es_bodega', 'direccion', 'telempresa', 'ext', 'movil', 'num_personas', 'replegal', 'departamento', 'municipio', 'cod_dane_dpto', 'correo', 'pagina');
if ($original_es_bodega !== $modificado_es_bodega || isset($this->nmgp_cmp_readonly['es_bodega']) || (isset($bFlagRead_es_bodega) && $bFlagRead_es_bodega))
{
    $this->ajax_return_values_es_bodega(true);
}
if ($original_direccion !== $modificado_direccion || isset($this->nmgp_cmp_readonly['direccion']) || (isset($bFlagRead_direccion) && $bFlagRead_direccion))
{
    $this->ajax_return_values_direccion(true);
}
if ($original_telempresa !== $modificado_telempresa || isset($this->nmgp_cmp_readonly['telempresa']) || (isset($bFlagRead_telempresa) && $bFlagRead_telempresa))
{
    $this->ajax_return_values_telempresa(true);
}
if ($original_ext !== $modificado_ext || isset($this->nmgp_cmp_readonly['ext']) || (isset($bFlagRead_ext) && $bFlagRead_ext))
{
    $this->ajax_return_values_ext(true);
}
if ($original_movil !== $modificado_movil || isset($this->nmgp_cmp_readonly['movil']) || (isset($bFlagRead_movil) && $bFlagRead_movil))
{
    $this->ajax_return_values_movil(true);
}
if ($original_num_personas !== $modificado_num_personas || isset($this->nmgp_cmp_readonly['num_personas']) || (isset($bFlagRead_num_personas) && $bFlagRead_num_personas))
{
    $this->ajax_return_values_num_personas(true);
}
if ($original_replegal !== $modificado_replegal || isset($this->nmgp_cmp_readonly['replegal']) || (isset($bFlagRead_replegal) && $bFlagRead_replegal))
{
    $this->ajax_return_values_replegal(true);
}
if ($original_departamento !== $modificado_departamento || isset($this->nmgp_cmp_readonly['departamento']) || (isset($bFlagRead_departamento) && $bFlagRead_departamento))
{
    $this->ajax_return_values_departamento(true);
}
if ($original_municipio !== $modificado_municipio || isset($this->nmgp_cmp_readonly['municipio']) || (isset($bFlagRead_municipio) && $bFlagRead_municipio))
{
    $this->ajax_return_values_municipio(true);
}
if ($original_cod_dane_dpto !== $modificado_cod_dane_dpto || isset($this->nmgp_cmp_readonly['cod_dane_dpto']) || (isset($bFlagRead_cod_dane_dpto) && $bFlagRead_cod_dane_dpto))
{
    $this->ajax_return_values_cod_dane_dpto(true);
}
if ($original_correo !== $modificado_correo || isset($this->nmgp_cmp_readonly['correo']) || (isset($bFlagRead_correo) && $bFlagRead_correo))
{
    $this->ajax_return_values_correo(true);
}
if ($original_pagina !== $modificado_pagina || isset($this->nmgp_cmp_readonly['pagina']) || (isset($bFlagRead_pagina) && $bFlagRead_pagina))
{
    $this->ajax_return_values_pagina(true);
}
$this->NM_ajax_info['event_field'] = 'es';
centros_de_costos_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
}
function municipio_onChange()
{
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'on';
  
$original_municipio = $this->municipio;
$original_cod_dane_mun = $this->cod_dane_mun;

$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro']='off';

 
      $nm_select = "select cod_dane_mun from municipio where idmunicipios=$this->municipio  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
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
;

$this->cod_dane_mun =$this->ds[0][0];


$modificado_municipio = $this->municipio;
$modificado_cod_dane_mun = $this->cod_dane_mun;
$this->nm_formatar_campos('municipio', 'cod_dane_mun');
if ($original_municipio !== $modificado_municipio || isset($this->nmgp_cmp_readonly['municipio']) || (isset($bFlagRead_municipio) && $bFlagRead_municipio))
{
    $this->ajax_return_values_municipio(true);
}
if ($original_cod_dane_mun !== $modificado_cod_dane_mun || isset($this->nmgp_cmp_readonly['cod_dane_mun']) || (isset($bFlagRead_cod_dane_mun) && $bFlagRead_cod_dane_mun))
{
    $this->ajax_return_values_cod_dane_mun(true);
}
$this->NM_ajax_info['event_field'] = 'municipio';
centros_de_costos_mob_pack_ajax_response();
exit;
$_SESSION['scriptcase']['centros_de_costos_mob']['contr_erro'] = 'off';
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
     $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opc_ant'] = $this->nmgp_opcao;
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
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              centros_de_costos_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
        $this->initFormPages();
        include_once("centros_de_costos_mob_form0.php");
        include_once("centros_de_costos_mob_form1.php");
        include_once("centros_de_costos_mob_form2.php");
        include_once("centros_de_costos_mob_form3.php");
        include_once("centros_de_costos_mob_form4.php");
        $this->hideFormPages();
 }

        function initFormPages() {
                $this->Ini->nm_page_names = array(
                        'Pag1' => '0',
                        'pag2' => '1',
                        'Pag5' => '2',
                        'Pag6' => '3',
                        'Pag7' => '4',
                );

                $this->Ini->nm_page_blocks = array(
                        'Pag1' => array(
                                0 => 'on',
                                1 => 'on',
                                2 => 'on',
                                3 => 'on',
                                4 => 'on',
                                5 => 'on',
                                6 => 'on',
                        ),
                        'pag2' => array(
                                7 => 'on',
                                8 => 'on',
                                9 => 'on',
                                10 => 'on',
                                11 => 'on',
                                12 => 'on',
                        ),
                        'Pag5' => array(
                                13 => 'on',
                        ),
                        'Pag6' => array(
                                14 => 'on',
                        ),
                        'Pag7' => array(
                                15 => 'on',
                                16 => 'on',
                        ),
                );

                $this->Ini->nm_block_page = array(
                        0 => 'Pag1',
                        1 => 'Pag1',
                        2 => 'Pag1',
                        3 => 'Pag1',
                        4 => 'Pag1',
                        5 => 'Pag1',
                        6 => 'Pag1',
                        7 => 'pag2',
                        8 => 'pag2',
                        9 => 'pag2',
                        10 => 'pag2',
                        11 => 'pag2',
                        12 => 'pag2',
                        13 => 'Pag5',
                        14 => 'Pag6',
                        15 => 'Pag7',
                        16 => 'Pag7',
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
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['table_refresh'])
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
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['csrf_token'];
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

   function Form_lookup_idmatriz()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial FROM empresa  ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_idmatriz'][] = $rs->fields[0];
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
   function Form_lookup_es_bodega()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Si?#?1?#??@?";
       $nmgp_def_dados .= "NO?#?2?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_reporte()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#?N?@?";
       $nmgp_def_dados .= "NO?#?0?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_auto_turno()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_replegal()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_replegal'][] = $rs->fields[0];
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
   function Form_lookup_zona_id()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM sede_zonas  ORDER BY nombre";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_zona_id'][] = $rs->fields[0];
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
   function Form_lookup_autoriza()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_permiso_crear_req()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_autoica()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "NO APLICA?#?0?#?S?@?";
       $nmgp_def_dados .= "AUTORETENEDOR ICA?#?1?#??@?";
       $nmgp_def_dados .= "RETENEDOR ICA?#?2?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_crea_req()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_crea_req'][] = $rs->fields[0];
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
   function Form_lookup_personal_compras()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_personal_compras'][] = $rs->fields[0];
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
   function Form_lookup_aprobador_rq()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_aprobador_rq'][] = $rs->fields[0];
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
   function Form_lookup_autoriza_req()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_autoriza_req'][] = $rs->fields[0];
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
   function Form_lookup_resolucion_compra()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array(); 
}
if ($this->codigoempresa != "")
{ 
   $this->nm_clear_val("codigoempresa");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->codigoempresa) and movimiento in (8) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resolucion_compra'][] = $rs->fields[0];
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
   function Form_lookup_piecoti()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Llinea de negocio?#?0?#?S?@?";
       $nmgp_def_dados .= "Sede?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_piepos()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Linea de negocio?#?0?#?S?@?";
       $nmgp_def_dados .= "Sede?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_piepdf()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "Linea de negocio?#?0?#?S?@?";
       $nmgp_def_dados .= "Sede?#?1?#?N?@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function Form_lookup_resp_autorizacion()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " --> " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion'][] = $rs->fields[0];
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
   function Form_lookup_resp_autorizacion1()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " --> " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_autorizacion1'][] = $rs->fields[0];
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
   function Form_lookup_resp_inv1()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv1'][] = $rs->fields[0];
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
   function Form_lookup_resp_inv2()
   {
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT login, if (int_ext>0, (SELECT razonsocial FROM terceros where id=nom_ext) , (SELECT concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido,' ',segundo_apellido) FROM empleados where id_t=name and activo = 1) ) FROM sec_users where active ='Y' AND login != 'admin'";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['Lookup_resp_inv2'][] = $rs->fields[0];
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
   function Form_lookup_distribuir()
   {
       $nmgp_def_dados  = "";
       $nmgp_def_dados .= "SI?#?1?#??@?";
       $todo = explode("?@?", $nmgp_def_dados);
       return $todo;

   }
   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              centros_de_costos_mob_pack_ajax_response();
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
              $data_lookup = $this->SC_lookup_replegal($arg_search, $data_search);
              if (is_array($data_lookup) && !empty($data_lookup)) 
              {
                  $this->SC_monta_condicao($comando, "replegal", $arg_search, $data_lookup);
              }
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
              $this->SC_monta_condicao($comando, "pagina", $arg_search, $data_search);
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter_form'] . " and (" . $comando . ")";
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
      $qt_geral_reg_centros_de_costos_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['total'] = $qt_geral_reg_centros_de_costos_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          centros_de_costos_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          centros_de_costos_mob_pack_ajax_response();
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
      $nm_numeric[] = "codigoempresa";$nm_numeric[] = "ext";$nm_numeric[] = "idmatriz";$nm_numeric[] = "bodega_inv";$nm_numeric[] = "bodega_con";$nm_numeric[] = "num_personas";$nm_numeric[] = "vlr_max_inv";$nm_numeric[] = "margen_inv";$nm_numeric[] = "distribuir";$nm_numeric[] = "es_bodega";$nm_numeric[] = "piepdf";$nm_numeric[] = "piepos";$nm_numeric[] = "piecoti";$nm_numeric[] = "resp_dev";$nm_numeric[] = "resp_dev1";$nm_numeric[] = "resp_cupos";$nm_numeric[] = "resp_cupos1";$nm_numeric[] = "reporte";$nm_numeric[] = "resolucion_compra";$nm_numeric[] = "auto_turno";$nm_numeric[] = "dscto_gen";$nm_numeric[] = "valor_consignacion";$nm_numeric[] = "autoriza";$nm_numeric[] = "permiso_crear_req";$nm_numeric[] = "zona_id";$nm_numeric[] = "autoica";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['decimal_db'] == ".")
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
   function SC_lookup_replegal($condicao, $campo)
   {
       return false;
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
       $nmgp_saida_form = "centros_de_costos_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "centros_de_costos_mob_fim.php";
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
       centros_de_costos_mob_pack_ajax_response();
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
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['masterValue']);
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
